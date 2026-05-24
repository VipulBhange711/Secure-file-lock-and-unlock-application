<?php

namespace App\Services;

use App\Models\VaultRecord;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class VaultCryptoService
{
    public function encryptAndStoreUploadedFile(UploadedFile $file): array
    {
        $plaintext = file_get_contents($file->getRealPath());

        if ($plaintext === false) {
            throw new \RuntimeException('Unable to read uploaded file.');
        }

        $key = random_bytes(32);
        $iv = random_bytes(16);
        $cipher = 'AES-256-CBC';

        $ciphertext = openssl_encrypt($plaintext, $cipher, $key, OPENSSL_RAW_DATA, $iv);

        if ($ciphertext === false) {
            throw new \RuntimeException('Unable to encrypt file.');
        }

        $storedPath = 'vault/'.Str::uuid()->toString().'.bin';
        Storage::disk('local')->put($storedPath, $ciphertext);

        return [
            'original_filename' => $file->getClientOriginalName(),
            'stored_path' => $storedPath,
            'mime_type' => $file->getClientMimeType(),
            'size_bytes' => strlen($plaintext),
            'cipher' => $cipher,
            'encrypted_key' => Crypt::encryptString(base64_encode($key)),
            'iv' => base64_encode($iv),
            'checksum' => hash('sha256', $plaintext),
        ];
    }

    public function decrypt(VaultRecord $record): string
    {
        if (!$record->stored_path || !$record->encrypted_key || !$record->iv) {
            throw new \RuntimeException('Record has no stored encrypted content.');
        }

        $ciphertext = Storage::disk('local')->get($record->stored_path);

        $keyB64 = Crypt::decryptString($record->encrypted_key);
        $key = base64_decode($keyB64, true);
        $iv = base64_decode((string) $record->iv, true);

        if ($key === false || $iv === false) {
            throw new DecryptException('Invalid key material.');
        }

        $plaintext = openssl_decrypt($ciphertext, $record->cipher ?: 'AES-256-CBC', $key, OPENSSL_RAW_DATA, $iv);

        if ($plaintext === false) {
            throw new DecryptException('Unable to decrypt content.');
        }

        return $plaintext;
    }
}
