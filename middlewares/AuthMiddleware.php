<?php

require_once __DIR__ . '/../utils/request.php';
require_once __DIR__ . '/../utils/response.php';
require_once __DIR__ . '/../services/DatabaseService.php';

class AuthMiddleware
{
    public static function optional(): ?int
    {
        $sid = get_session_id();
        if (!$sid) {
            return null;
        }

        $base = dirname(__DIR__, 2);
        require_once (is_dir($base . '/core') ? $base . '/core' : $base . '/Module-ShinedeCore-PHP')
            . '/services/ShinedeSession.php';
        $account = \ShinedeSession::account(DatabaseService::getInstance(), $sid);
        return $account ? (int)$account['id'] : null;
    }

    public static function check(): int
    {
        $id = self::optional();
        if ($id === null) {
            json_error('Session invalide ou expiree', 401);
        }
        return $id;
    }
}
