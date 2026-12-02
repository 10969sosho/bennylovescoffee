<?php

namespace App\Services;

class ShopClosure
{
    private string $path;

    public function __construct()
    {
        $this->path = storage_path('app/shop-closure.json');
    }

    public function isClosed(): bool
    {
        return $this->withSharedStatus(fn (bool $closed) => $closed);
    }

    /** Keep the shared lock for the full checkout request so a closure toggle cannot race an order. */
    public function withSharedStatus(callable $callback)
    {
        $handle = @fopen($this->path, 'c+');
        if ($handle === false) {
            return $callback(true);
        }

        if (!flock($handle, LOCK_SH)) {
            fclose($handle);
            return $callback(true);
        }

        try {
            rewind($handle);
            $contents = stream_get_contents($handle);
            $status = $contents === '' ? ['closed' => false] : json_decode($contents, true);
            $closed = is_array($status) && array_key_exists('closed', $status)
                ? (bool) $status['closed']
                : $contents !== '';

            return $callback($closed);
        } finally {
            flock($handle, LOCK_UN);
            fclose($handle);
        }
    }

    public function setClosed(bool $closed): void
    {
        $handle = @fopen($this->path, 'c+');
        if ($handle === false) {
            throw new \RuntimeException('Status toko tidak dapat disimpan. Periksa izin folder storage.');
        }

        try {
            if (!flock($handle, LOCK_EX)) {
                throw new \RuntimeException('Status toko sedang dipakai. Silakan coba lagi.');
            }

            $payload = json_encode(['closed' => $closed], JSON_THROW_ON_ERROR);
            rewind($handle);
            if (!ftruncate($handle, 0) || fwrite($handle, $payload) === false || !fflush($handle)) {
                throw new \RuntimeException('Status toko gagal disimpan. Silakan coba lagi.');
            }
        } finally {
            if (is_resource($handle)) {
                flock($handle, LOCK_UN);
                fclose($handle);
            }
        }
    }
}
