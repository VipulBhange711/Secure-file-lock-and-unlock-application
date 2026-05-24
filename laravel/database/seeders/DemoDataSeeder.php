<?php

namespace Database\Seeders;

use App\Models\ContactMessage;
use App\Models\SecurityEvent;
use App\Models\User;
use App\Models\VaultRecord;
use Faker\Factory as FakerFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $faker = FakerFactory::create();

        $users = User::query()->where('status', 'active')->get();
        if ($users->isEmpty()) {
            return;
        }

        Model::unguarded(function () use ($users, $faker) {
            ContactMessage::factory()->count(8)->create();

            $nonAdminUsers = $users->filter(fn (User $u) => $u->role?->name !== 'admin')->values();
            if ($nonAdminUsers->isEmpty()) {
                $nonAdminUsers = $users->values();
            }

            $records = collect();
            for ($i = 0; $i < 28; $i++) {
                $owner = $nonAdminUsers->random();
                $records->push(VaultRecord::factory()->create([
                    'owner_user_id' => $owner->id,
                    'original_filename' => $faker->randomElement([
                        'report.pdf',
                        'proposal.docx',
                        'budget.xlsx',
                        'photo.jpg',
                        'design.png',
                        'archive.zip',
                        'notes.txt',
                    ]),
                    'stored_path' => 'vault/'.Str::uuid().'.bin',
                ]));
            }

            $start = now()->subMonths(6)->startOfMonth();
            $end = now();

            foreach ($records as $record) {
                $owner = $users->firstWhere('id', $record->owner_user_id) ?? $users->random();

                $lockedAt = $faker->dateTimeBetween($start, $end);
                SecurityEvent::query()->create([
                    'user_id' => $owner->id,
                    'vault_record_id' => $record->id,
                    'event_type' => 'vault_record_locked',
                    'success' => true,
                    'ip_address' => $faker->ipv4(),
                    'user_agent' => $faker->userAgent(),
                    'metadata' => ['resource' => $record->label],
                    'created_at' => $lockedAt,
                    'updated_at' => $lockedAt,
                ]);

                if (!$record->is_locked) {
                    $unlockedAt = $faker->dateTimeBetween($lockedAt, $end);
                    SecurityEvent::query()->create([
                        'user_id' => $owner->id,
                        'vault_record_id' => $record->id,
                        'event_type' => 'vault_record_unlocked',
                        'success' => true,
                        'ip_address' => $faker->ipv4(),
                        'user_agent' => $faker->userAgent(),
                        'metadata' => ['resource' => $record->label],
                        'created_at' => $unlockedAt,
                        'updated_at' => $unlockedAt,
                    ]);
                }

                if ($faker->boolean(35)) {
                    $uploadAt = $faker->dateTimeBetween($start, $end);
                    SecurityEvent::query()->create([
                        'user_id' => $owner->id,
                        'vault_record_id' => $record->id,
                        'event_type' => 'vault_bulk_upload',
                        'success' => true,
                        'ip_address' => $faker->ipv4(),
                        'user_agent' => $faker->userAgent(),
                        'metadata' => ['resource' => $record->label],
                        'created_at' => $uploadAt,
                        'updated_at' => $uploadAt,
                    ]);
                }
            }

            for ($i = 6; $i >= 0; $i--) {
                $day = now()->subDays($i);
                $successCount = $faker->numberBetween(1, 7);
                $failedCount = $faker->numberBetween(0, 4);

                for ($j = 0; $j < $successCount; $j++) {
                    $when = $faker->dateTimeBetween($day->copy()->startOfDay(), $day->copy()->endOfDay());
                    $u = $users->random();

                    SecurityEvent::query()->create([
                        'user_id' => $u->id,
                        'event_type' => 'login_success',
                        'success' => true,
                        'ip_address' => $faker->ipv4(),
                        'user_agent' => $faker->userAgent(),
                        'metadata' => ['source' => 'seed'],
                        'created_at' => $when,
                        'updated_at' => $when,
                    ]);
                }

                for ($j = 0; $j < $failedCount; $j++) {
                    $when = $faker->dateTimeBetween($day->copy()->startOfDay(), $day->copy()->endOfDay());
                    SecurityEvent::query()->create([
                        'user_id' => null,
                        'event_type' => 'login_failed',
                        'success' => false,
                        'ip_address' => $faker->ipv4(),
                        'user_agent' => $faker->userAgent(),
                        'metadata' => ['source' => 'seed'],
                        'created_at' => $when,
                        'updated_at' => $when,
                    ]);
                }
            }
        });
    }
}
