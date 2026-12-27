<?php
declare(strict_types=1);
require_once __DIR__ . '/../services/LegacyTransition.php';

mqTest('Le service normal ne vérifie pas les autres salons', static function (): void {
    mqAssertSame(null, LegacyTransition::status('createLobby', false, false, fn () => throw new Exception()));
});

mqTest('Une partie commencée conserve ses joueurs, ses manches et ses scores', static function (): void {
    foreach (['joinLobby','getRoundState','startRound','submitAnswer','voteNextRound','finishRound',
        'getScoreboard','getTvState','leaveLobby','deleteLobby'] as $action) {
        mqAssertSame(null, LegacyTransition::status($action, false, true, fn () => true));
    }
    foreach (['createLobby','resetLobbyForReplay','applySuggestion','updateTrack'] as $action) {
        mqAssertSame(409, LegacyTransition::status($action, false, true, fn () => true));
    }
});

mqTest('Le dernier salon fermé et l’archive PostgreSQL ne reçoivent plus de jeu', static function (): void {
    foreach (['createLobby','submitAnswer','getTvState'] as $action) {
        mqAssertSame(410, LegacyTransition::status($action, false, true, fn () => false));
        mqAssertSame(410, LegacyTransition::status($action, true, false, fn () => throw new Exception()));
    }
});
