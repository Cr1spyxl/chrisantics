<?php

namespace App\Libraries;

final class ThrottlePolicy
{
    /** @return array{attempts:int,window_started:int,locked_until:int} */
    public static function next(?array $previous, int $now): array
    {
        $sameWindow = $previous && $now - (int) $previous['window_started'] < 900;
        $attempts = $sameWindow ? (int) $previous['attempts'] + 1 : 1;
        return [
            'attempts' => $attempts,
            'window_started' => $sameWindow ? (int) $previous['window_started'] : $now,
            'locked_until' => $attempts >= 5 ? $now + 900 : 0,
        ];
    }
}
