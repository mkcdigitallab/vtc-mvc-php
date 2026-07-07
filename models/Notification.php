<?php
/**
 * MODEL : Notification
 */

class Notification
{
    private static array $notifications = [];
    private static int $prochainId = 1;

    // Scénario 1 - RG4 : notifie les chauffeurs à proximité
    public static function notifierChauffeurs(int $courseId): void
    {
        $message = "Nouvelle course disponible (#{$courseId})";
        self::$notifications[] = [
            'id' => self::$prochainId++,
            'destinataire' => 'chauffeurs-proximite',
            'message' => $message,
            'dateEnvoi' => date('c')
        ];
        echo "\n[NOTIFICATION -> Chauffeurs à proximité] {$message}\n";
    }

    // Scénario 2 - RG4 : notifie le passager avec coordonnées chauffeur/véhicule
    public static function notifierPassager(int $passagerId, string $message): void
    {
        self::$notifications[] = [
            'id' => self::$prochainId++,
            'destinataire' => "passager-{$passagerId}",
            'message' => $message,
            'dateEnvoi' => date('c')
        ];
        echo "\n[NOTIFICATION -> Passager] {$message}\n";
    }

    public static function toutesLesNotifications(): array
    {
        return self::$notifications;
    }
}
