<?php
namespace App\Core;

class RateLimiter
{
    private string $storageDir;
    private int $maxAttempts = 5;
    private int $windowSeconds = 900; // 15 minutes

    public function __construct()
    {
        $this->storageDir = dirname(__DIR__, 2) . '/storage/ratelimit/';
        if (!is_dir($this->storageDir)) {
            mkdir($this->storageDir, 0775, true);
        }
    }

    private function getFilePath(string $ip): string
    {
        $safeKey = hash('sha256', $ip);
        return $this->storageDir . $safeKey . '.json';
    }

    private function readData(string $ip): array
    {
        $file = $this->getFilePath($ip);
        if (!is_file($file)) {
            return ['attempts' => [], 'locked_until' => 0];
        }
        $data = json_decode((string)file_get_contents($file), true);
        if (!is_array($data)) {
            return ['attempts' => [], 'locked_until' => 0];
        }
        $now = time();
        $data['attempts'] = array_values(array_filter(
            $data['attempts'] ?? [],
            fn($ts) => ($now - (int)$ts) < $this->windowSeconds
        ));
        return $data;
    }

    private function writeData(string $ip, array $data): void
    {
        file_put_contents($this->getFilePath($ip), json_encode($data), LOCK_EX);
    }

    public function isBlocked(string $ip): ?int
    {
        $data = $this->readData($ip);
        $now = time();
        if (($data['locked_until'] ?? 0) > $now) {
            return (int)ceil(($data['locked_until'] - $now) / 60);
        }
        return null;
    }

    public function recordFailure(string $ip): void
    {
        $data = $this->readData($ip);
        $now = time();
        $data['attempts'][] = $now;

        if (count($data['attempts']) >= $this->maxAttempts) {
            $data['locked_until'] = $now + $this->windowSeconds;
        }
        $this->writeData($ip, $data);
    }

    public function clear(string $ip): void
    {
        $file = $this->getFilePath($ip);
        if (is_file($file)) {
            unlink($file);
        }
    }
}