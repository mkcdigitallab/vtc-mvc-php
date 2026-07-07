<?php
/**
 * MODEL : Évaluation
 */

class Evaluation
{
    private static array $evaluations = [];
    private static int $prochainId = 1;

    // Scénario 4 - RG4 : le passager attribue une note au chauffeur
    public static function noter(int $courseId, int $chauffeurId, int $note, string $commentaire): array
    {
        $evaluation = [
            'id' => self::$prochainId++,
            'courseId' => $courseId,
            'chauffeurId' => $chauffeurId,
            'note' => $note,
            'commentaire' => $commentaire
        ];
        self::$evaluations[] = $evaluation;
        return $evaluation;
    }

    public static function toutesLesEvaluations(): array
    {
        return self::$evaluations;
    }
}
