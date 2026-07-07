<?php
/**
 * MODEL : Chauffeur
 */

class Chauffeur
{
    private static array $chauffeurs = [
        1 => ['id' => 1, 'nom' => 'Ousmane Ba', 'vehicule' => 'Toyota Corolla - DK-2345-AB', 'noteMoyenne' => 4.8, 'gains' => 0],
        2 => ['id' => 2, 'nom' => 'Aissatou Sow', 'vehicule' => 'Hyundai Accent - DK-7788-CD', 'noteMoyenne' => 4.6, 'gains' => 0]
    ];

    public static function trouverParId(int $chauffeurId): ?array
    {
        return self::$chauffeurs[$chauffeurId] ?? null;
    }

    // Scénario 4 - ajoute le gain au chauffeur après paiement
    public static function ajouterGain(int $chauffeurId, float $montant): ?array
    {
        if (!isset(self::$chauffeurs[$chauffeurId])) return null;
        self::$chauffeurs[$chauffeurId]['gains'] += $montant;
        return self::$chauffeurs[$chauffeurId];
    }

    public static function tousLesChauffeurs(): array
    {
        return self::$chauffeurs;
    }
}
