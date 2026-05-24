<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SecurityEvent extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'vault_record_id',
        'event_type',
        'success',
        'ip_address',
        'user_agent',
        'metadata',
    ];

    protected function casts(): array
    {
        return [
            'success' => 'boolean',
            'metadata' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function vaultRecord(): BelongsTo
    {
        return $this->belongsTo(VaultRecord::class);
    }

    public function getOperationLabelAttribute(): string
    {
        return match ($this->event_type) {
            'login_success' => 'Login',
            'login_failed' => 'Login Attempt',
            'logout' => 'Logout',
            'vault_record_locked' => 'File Encryption',
            'vault_record_unlocked' => 'Decryption',
            'vault_record_updated' => 'Record Updated',
            'vault_record_deleted' => 'Record Deleted',
            'vault_bulk_upload' => 'Bulk Upload',
            default => str($this->event_type)->replace('_', ' ')->title(),
        };
    }
}
