<?php
declare(strict_types=1);

/** Le mode de fin de service est configuré côté serveur, jamais par une requête HTTP. */
final class LegacyTransition
{
    public static function postgres(): bool
    {
        return is_dir('/run/secrets/shinede') || DB_TYPE === 'pgsql';
    }

    public static function status(string $action, bool $archive, bool $drain, callable $hasOpenLobby): ?int
    {
        if ($archive) return 410;
        if (!$drain) return null;
        if (!$hasOpenLobby()) return 410;
        if (in_array($action, [
            'createLobby', 'resetLobbyForReplay', 'createCategory', 'updateCategory', 'deleteCategory',
            'createFamily', 'updateFamily', 'deleteFamily', 'addFamilyAlias', 'createTrack', 'updateTrack',
            'validateTrack', 'unvalidateTrack', 'deleteTrack', 'applySuggestion',
        ], true)) return 409;
        return null;
    }

    public static function apply(string $action): void
    {
        $drain = ($_ENV['MQ_LEGACY_DRAIN'] ?? getenv('MQ_LEGACY_DRAIN')) === '1';
        $status = self::status($action, self::postgres(), $drain, static fn () =>
            DatabaseService::getInstance()->query(
                "SELECT 1 FROM mq_lobbies WHERE status IN ('waiting','playing','finished') LIMIT 1"
            )->fetchColumn() !== false);
        if ($status === null) return;
        header('Cache-Control: no-store');
        json_error(
            $status === 410
                ? 'Cette version est archivée. Ouvre MelodyQuest Next pour jouer.'
                : 'Les parties en cours peuvent se terminer. Crée ta prochaine partie dans MelodyQuest Next.',
            $status,
            ['migration' => 'melodyquest-next']
        );
    }
}
