<?php
/**
 * CONTROLLER - Scénario 3 : "Démarrer et Terminer une course"
 */

require_once __DIR__ . '/../models/Course.php';
require_once __DIR__ . '/../views/trajetView.php';

class TrajetController
{
    public static function gererTrajet(): ?array
    {
        $enRoute = Course::trouverParStatut('Chauffeur en route');

        if (empty($enRoute)) {
            echo "\nAucune course en attente de démarrage.\n";
            return null;
        }

        afficherCoursesEnRoute($enRoute);

        echo "\nSélectionnez une course : > ";
        $courseId = (int) trim(fgets(STDIN));

        echo "Signaler la récupération du passager ? (o/n) > ";
        $rep = strtolower(trim(fgets(STDIN)));
        if ($rep !== 'o') return null;

        // RG1 : statut -> "En cours"
        Course::demarrer($courseId);
        afficherDemarrage($courseId);

        echo "\nSignaler la fin de la course ? (o/n) > ";
        $repFin = strtolower(trim(fgets(STDIN)));

        if ($repFin === 'o') {
            // RG3 : statut -> "Terminée" + calcul montant définitif
            $course = Course::terminer($courseId);
            afficherFin($course);
            // RG4 : déclenche automatiquement la facturation (voir PaiementController)
            return $course;
        }

        return null;
    }
}
