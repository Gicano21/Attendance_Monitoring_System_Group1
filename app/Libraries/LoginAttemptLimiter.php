<?php

namespace App\Libraries;

class LoginAttemptLimiter
{
    private const LOCK_SECONDS = 30;
    private const INITIAL_FAILURE_LIMIT = 5;
    private const COOLDOWN_FAILURE_LIMIT = 3;

    public function remainingSeconds(): int
    {
        $key = $this->key();
        $state = cache()->get($key);

        if (!is_array($state) || ($state['locked_until'] ?? 0) <= time()) {
            if (is_array($state) && !empty($state['locked_until'])) {
                $state['locked_until'] = 0;
                $state['failures'] = 0;
                $state['cycles'] = max(1, (int) ($state['cycles'] ?? 1));
                cache()->save($key, $state, 3600);
            }

            return 0;
        }

        return (int) $state['locked_until'] - time();
    }

    public function recordFailure(): int
    {
        $key = $this->key();
        $state = cache()->get($key);
        $state = is_array($state) ? $state : ['failures' => 0, 'cycles' => 0, 'locked_until' => 0];

        if (($state['locked_until'] ?? 0) > time()) {
            return (int) $state['locked_until'] - time();
        }

        $state['locked_until'] = 0;
        $state['failures'] = (int) ($state['failures'] ?? 0) + 1;
        $limit = ((int) ($state['cycles'] ?? 0) === 0)
            ? self::INITIAL_FAILURE_LIMIT
            : self::COOLDOWN_FAILURE_LIMIT;

        if ($state['failures'] >= $limit) {
            $state['locked_until'] = time() + self::LOCK_SECONDS;
            $state['failures'] = 0;
            $state['cycles'] = (int) ($state['cycles'] ?? 0) + 1;
            cache()->save($key, $state, 3600);

            return self::LOCK_SECONDS;
        }

        cache()->save($key, $state, 3600);

        return 0;
    }

    public function clear(): void
    {
        cache()->delete($this->key());
    }

    private function key(): string
    {
        $ip = (string) service('request')->getIPAddress();

        return 'login_attempt_' . hash('sha256', $ip);
    }
}
