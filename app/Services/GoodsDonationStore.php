<?php

namespace App\Services;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class GoodsDonationStore
{
    private string $path;

    public function __construct()
    {
        $this->path = Storage::disk('local')->path('donasi-barang.json');
    }

    public function forPanti(int $pantiId): array
    {
        return $this->withRecords(fn (array &$records) => array_values(array_filter(
            $records,
            fn (array $record) => (int) $record['panti_id'] === $pantiId
        )));
    }

    public function create(array $attributes): array
    {
        $record = array_merge([
            'id' => (string) Str::uuid(),
            'status' => 'pending',
            'created_at' => now()->toIso8601String(),
            'received_at' => null,
            'verified_by' => null,
        ], $attributes);

        $this->withRecords(function (array &$records) use ($record): void {
            $records[] = $record;
        }, true);

        return $record;
    }

    public function verifyReceived(int $pantiId, string $donationId, int $userId): bool
    {
        return $this->withRecords(function (array &$records) use ($pantiId, $donationId, $userId): bool {
            foreach ($records as &$record) {
                if ($record['id'] !== $donationId || (int) $record['panti_id'] !== $pantiId || $record['status'] !== 'pending') {
                    continue;
                }

                $record['status'] = 'received';
                $record['received_at'] = now()->toIso8601String();
                $record['verified_by'] = $userId;

                return true;
            }

            return false;
        }, true);
    }

    private function withRecords(callable $callback, bool $persist = false): mixed
    {
        File::ensureDirectoryExists(dirname($this->path));
        $handle = fopen($this->path, 'c+');

        if ($handle === false) {
            throw new RuntimeException('Pengajuan donasi barang tidak dapat diakses.');
        }

        if (! flock($handle, LOCK_EX)) {
            fclose($handle);
            throw new RuntimeException('Pengajuan donasi barang tidak dapat dikunci.');
        }

        try {
            rewind($handle);
            $contents = stream_get_contents($handle);
            $records = $contents === '' ? [] : json_decode($contents, true, 512, JSON_THROW_ON_ERROR);
            $result = $callback($records);

            if ($persist) {
                rewind($handle);
                ftruncate($handle, 0);
                fwrite($handle, json_encode($records, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR));
                fflush($handle);
            }

            return $result;
        } finally {
            flock($handle, LOCK_UN);
            fclose($handle);
        }
    }
}