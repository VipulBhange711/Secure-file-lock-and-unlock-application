<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class VaultRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'owner_user_id',
        'label',
        'classification',
        'is_locked',
        'metadata_hash',
        'original_filename',
        'stored_path',
        'mime_type',
        'size_bytes',
        'cipher',
        'encrypted_key',
        'iv',
        'checksum',
    ];

    protected function casts(): array
    {
        return [
            'is_locked' => 'boolean',
            'size_bytes' => 'integer',
        ];
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_user_id');
    }

    public function securityEvents(): HasMany
    {
        return $this->hasMany(SecurityEvent::class);
    }
}
