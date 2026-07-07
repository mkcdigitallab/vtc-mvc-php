<?php
/**
 * MODEL : Paiement
 */

class Paiement
{
    private static array $paiements = [];
    private static int $prochainId = 1;

    // Scénario 4 - RG1/RG2 : transmission au système bancaire (simulé) + validation
    public static function effectuerPaiement(int $courseId, float $montant): array
    {
        $paiement = [
            'id' => self::$prochainId++,
            'courseId' => $courseId,
            'montant' => $montant,
            'statut' => 'Validé',
            'date' => date('c')
        ];
        self::$paiements[] = $paiement;
        return $paiement;
    }

    // Scénario 4 - RG3 : génère un reçu numérique
    public static function genererRecu(array $course, array $paiement): string
    {
        return "--- REÇU NUMÉRIQUE ---\n"
            . "Course #{$course['id']}\n"
            . "Trajet : {$course['depart']} -> {$course['arrivee']}\n"
            . "Montant : {$paiement['montant']} FCFA\n"
            . "Statut : {$paiement['statut']}\n"
            . "Date : {$paiement['date']}";
    }
}
