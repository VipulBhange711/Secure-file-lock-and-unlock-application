<?php

namespace Database\Factories;

use App\Models\SecurityEvent;
use App\Models\User;
use App\Models\VaultRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

class SecurityEventFactory extends Factory
{
    protected $model = SecurityEvent::class;

    public function definition(): array
    {
        $eventType = fake()->randomElement([
            'login_success',
            'login_failed',
            'logout',
            'vault_record_locked',
            'vault_record_unlocked',
            'vault_record_updated',
            'vault_record_deleted',
            'vault_bulk_upload',
            'user_created',
            'user_updated',
            'user_deleted',
        ]);

        return [
            'user_id' => User::factory(),
            'vault_record_id' => fake()->boolean(60) ? VaultRecord::factory() : null,
            'event_type' => $eventType,
            'success' => !in_array($eventType, ['login_failed'], true),
            'ip_address' => fake()->ipv4(),
            'user_agent' => fake()->userAgent(),
            'metadata' => [
                'source' => fake()->randomElement(['web', 'system', 'admin']),
            ],
        ];
    }
}

