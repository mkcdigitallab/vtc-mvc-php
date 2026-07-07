<?php
/**
 * CONTROLLER - Scénario 4 : "Payer une course"
 * Déclenché automatiquement après la fin d'une course (voir Scénario 3, RG4)
 */

require_once __DIR__ . '/../models/Course.php';
require_once __DIR__ . '/../models/Chauffeur.php';
require_once __DIR__ . '/../models/Paiement.php';
require_once __DIR__ . '/../models/Evaluation.php';
require_once __DIR__ . '/../views/paiementView.php';

class PaiementController
{
    public static function payerCourse(?array $course): void
    {
        if ($course === null) return;

        echo "\nDéclenchement automatique de la facturation...\n";
        echo "Connexion au Système Bancaire...\n";

        // RG1/RG2 : transmission + validation du paiement
        $paiement = Paiement::effectuerPaiement($course['id'], $course['montantFinal']);
        echo "✔ Transaction validée\n";

        // RG3 : génère le reçu numérique
        $recu = Paiement::genererRecu($course, $paiement);
        Chauffeur::ajouterGain($course['chauffeurId'], $course['montantFinal']);

        afficherRecu($recu);

        // RG4 : invite le passager à évaluer le chauffeur
        echo "\nNoter le chauffeur (1 à 5) : > ";
        $note = (int) trim(fgets(STDIN));

        echo "Commentaire (optionnel) : > ";
        $commentaire = trim(fgets(STDIN));

        Evaluation::noter($course['id'], $course['chauffeurId'], $note, $commentaire);
        afficherMerci();
    }
}
