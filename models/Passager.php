<?php
/**
 * MODEL : Passager
 */

class Passager
{
    private static array $passagers = [
        1 => ['id' => 1, 'nom' => 'Malang', 'email' => 'malang@example.com']
    ];

    public static function trouverParId(int $passagerId): ?array
    {
        return self::$passagers[$passagerId] ?? null;
    }

    public static function tousLesPassagers(): array
    {
        return self::$passagers;
    }
}
