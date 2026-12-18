<?php

declare(strict_types=1);

namespace App;

final class PrixReservation
{
    public static function calculer(
        int $couverts,
        int $nombreJours,
        int $prixCouvert,
        int $ecartJours
    ): int {
        $repas = $couverts * $nombreJours;
        $montant = $repas * $prixCouvert;

        if ($ecartJours >= 2 && $ecartJours <= 4) {
            $montant += intdiv($montant, 10);
        }

        if ($repas >= 100) {
            $montant -= intdiv($montant, 10);
        }

        $reste = $montant % 100;

        return $reste === 0 ? $montant : $montant + 100 - $reste;
    }
}
