<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\VaultRecord;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class VaultRecordFactory extends Factory
{
    protected $model = VaultRecord::class;

    public function definition(): array
    {
        $label = fake()->words(3, true);
        $classification = fake()->randomElement(['public', 'internal', 'confidential', 'restricted']);
        $originalFilename = fake()->randomElement([
            'report.pdf',
            'proposal.docx',
            'budget.xlsx',
            'photo.jpg',
            'archive.zip',
            'notes.txt',
        ]);
        $storedPath = 'vault/'.Str::uuid().'.bin';
        $sizeBytes = fake()->numberBetween(50_000, 8_000_000);

        return [
            'owner_user_id' => User::factory(),
            'label' => $label,
            'classification' => $classification,
            'is_locked' => fake()->boolean(70),
            'metadata_hash' => hash('sha256', $label.'|'.$classification),
            'original_filename' => $originalFilename,
            'stored_path' => $storedPath,
            'mime_type' => fake()->mimeType(),
            'size_bytes' => $sizeBytes,
            'cipher' => 'AES-256-CBC',
            'encrypted_key' => fake()->sha256(),
            'iv' => base64_encode(random_bytes(16)),
            'checksum' => hash('sha256', $storedPath.'|'.$sizeBytes),
        ];
    }
}

