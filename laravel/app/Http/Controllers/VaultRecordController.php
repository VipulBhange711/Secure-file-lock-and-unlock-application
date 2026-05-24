<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreVaultRecordRequest;
use App\Http\Requests\UpdateVaultRecordRequest;
use App\Models\SecurityEvent;
use App\Models\User;
use App\Models\VaultRecord;
use App\Services\VaultCryptoService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class VaultRecordController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        $query = VaultRecord::query()->with('owner');

        if ($user?->role?->name !== 'admin') {
            $query->where('owner_user_id', $user->id);
        }

        if ($request->filled('classification')) {
            $query->where('classification', $request->string('classification'));
        }

        if ($request->filled('q')) {
            $q = $request->string('q')->toString();
            $query->where(function ($builder) use ($q) {
                $builder->where('label', 'like', "%{$q}%")
                    ->orWhereHas('owner', function ($ownerBuilder) use ($q) {
                        $ownerBuilder->where('email', 'like', "%{$q}%")
                            ->orWhere('name', 'like', "%{$q}%");
                    });
            });
        }

        $records = $query->latest()->paginate(10)->withQueryString();

        return view('pages.data-management', [
            'records' => $records,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreVaultRecordRequest $request): RedirectResponse|JsonResponse
    {
        $actor = $request->user();

        $owner = $actor;
        if ($actor?->can('manage-users')) {
            $owner = User::where('email', $request->validated('owner_email'))->first();
        }

        if (!$owner) {
            return back()->withErrors(['owner_email' => 'Owner email was not found.'])->withInput();
        }

        if (!$actor->can('manage-users') && $owner->id !== $actor->id) {
            abort(403);
        }

        $record = VaultRecord::create([
            'owner_user_id' => $owner->id,
            'label' => $request->validated('label'),
            'classification' => $request->validated('classification'),
            'is_locked' => (bool) $request->validated('is_locked'),
            'metadata_hash' => hash('sha256', implode('|', [
                $owner->id,
                $request->validated('label'),
                $request->validated('classification'),
                (string) (int) $request->validated('is_locked'),
            ])),
        ]);

        SecurityEvent::create([
            'user_id' => $actor->id,
            'vault_record_id' => $record->id,
            'event_type' => $record->is_locked ? 'vault_record_locked' : 'vault_record_unlocked',
            'success' => true,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'metadata' => [
                'owner_user_id' => $owner->id,
            ],
        ]);

        if ($request->expectsJson()) {
            $record->load('owner');

            return new JsonResponse([
                'ok' => true,
                'message' => 'Record saved successfully.',
                'record' => [
                    'id' => $record->id,
                    'label' => $record->label,
                    'owner_email' => $record->owner?->email,
                    'classification' => $record->classification,
                    'is_locked' => (bool) $record->is_locked,
                    'metadata_hash' => $record->metadata_hash,
                    'created_date' => $record->created_at?->format('Y-m-d'),
                    'updated_date' => $record->updated_at?->format('Y-m-d'),
                ],
            ]);
        }

        return redirect('data-management.html')->with('status', 'Record saved successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateVaultRecordRequest $request, VaultRecord $vaultRecord): RedirectResponse|JsonResponse
    {
        $actor = $request->user();

        if ($actor?->role?->name !== 'admin' && $vaultRecord->owner_user_id !== $actor->id) {
            abort(403);
        }

        $wasLocked = (bool) $vaultRecord->is_locked;

        $owner = $vaultRecord->owner;
        if ($actor?->can('manage-users')) {
            $owner = User::where('email', $request->validated('owner_email'))->first();
        }

        if (!$owner) {
            return back()->withErrors(['owner_email' => 'Owner email was not found.'])->withInput();
        }

        if (!$actor->can('manage-users') && $owner->id !== $actor->id) {
            abort(403);
        }

        $vaultRecord->fill([
            'owner_user_id' => $owner->id,
            'label' => $request->validated('label'),
            'classification' => $request->validated('classification'),
            'is_locked' => (bool) $request->validated('is_locked'),
            'metadata_hash' => hash('sha256', implode('|', [
                $owner->id,
                $request->validated('label'),
                $request->validated('classification'),
                (string) (int) $request->validated('is_locked'),
            ])),
        ])->save();

        $isLocked = (bool) $vaultRecord->is_locked;
        $eventType = match (true) {
            $wasLocked !== $isLocked && $isLocked => 'vault_record_locked',
            $wasLocked !== $isLocked && !$isLocked => 'vault_record_unlocked',
            default => 'vault_record_updated',
        };

        SecurityEvent::create([
            'user_id' => $actor->id,
            'vault_record_id' => $vaultRecord->id,
            'event_type' => $eventType,
            'success' => true,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        if ($request->expectsJson()) {
            $vaultRecord->load('owner');

            return new JsonResponse([
                'ok' => true,
                'message' => 'Record updated successfully.',
                'record' => [
                    'id' => $vaultRecord->id,
                    'label' => $vaultRecord->label,
                    'owner_email' => $vaultRecord->owner?->email,
                    'classification' => $vaultRecord->classification,
                    'is_locked' => (bool) $vaultRecord->is_locked,
                    'metadata_hash' => $vaultRecord->metadata_hash,
                    'created_date' => $vaultRecord->created_at?->format('Y-m-d'),
                    'updated_date' => $vaultRecord->updated_at?->format('Y-m-d'),
                ],
            ]);
        }

        return redirect('data-management.html')->with('status', 'Record updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, VaultRecord $vaultRecord): RedirectResponse|JsonResponse
    {
        $actor = $request->user();

        if ($actor?->role?->name !== 'admin' && $vaultRecord->owner_user_id !== $actor->id) {
            abort(403);
        }

        SecurityEvent::create([
            'user_id' => $actor->id,
            'vault_record_id' => null,
            'event_type' => 'vault_record_deleted',
            'success' => true,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'metadata' => [
                'deleted_vault_record_id' => $vaultRecord->id,
                'label' => $vaultRecord->label,
                'owner_user_id' => $vaultRecord->owner_user_id,
                'stored_path' => $vaultRecord->stored_path,
            ],
        ]);

        if ($vaultRecord->stored_path) {
            Storage::disk('local')->delete($vaultRecord->stored_path);
        }

        $deletedId = $vaultRecord->id;
        $vaultRecord->delete();

        if ($request->expectsJson()) {
            return new JsonResponse([
                'ok' => true,
                'message' => 'Record deleted successfully.',
                'deleted_id' => $deletedId,
            ]);
        }

        return redirect('data-management.html')->with('status', 'Record deleted successfully.');
    }

    public function bulkUpload(Request $request, VaultCryptoService $crypto): RedirectResponse
    {
        $request->validate([
            'files' => ['required', 'array', 'min:1', 'max:10'],
            'files.*' => ['file', 'max:10240'],
        ]);

        $actor = $request->user();
        $created = 0;

        foreach ($request->file('files', []) as $file) {
            $payload = $crypto->encryptAndStoreUploadedFile($file);

            $record = VaultRecord::create([
                'owner_user_id' => $actor->id,
                'label' => pathinfo($payload['original_filename'], PATHINFO_FILENAME) ?: $payload['original_filename'],
                'classification' => 'work',
                'is_locked' => true,
                'metadata_hash' => hash('sha256', implode('|', [
                    $actor->id,
                    $payload['original_filename'],
                    $payload['checksum'],
                    'work',
                    '1',
                ])),
                ...$payload,
            ]);

            SecurityEvent::create([
                'user_id' => $actor->id,
                'vault_record_id' => $record->id,
                'event_type' => 'vault_bulk_upload',
                'success' => true,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            $created++;
        }

        return redirect('data-management.html')->with('status', "{$created} file(s) uploaded and encrypted successfully.");
    }
}
