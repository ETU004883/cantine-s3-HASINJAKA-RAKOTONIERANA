<?php

declare(strict_types=1);

namespace App;

use DateTime;
use PDO;

final class Regles
{
    private static function date(string $t): ?DateTime
    {
        $d = DateTime::createFromFormat('!Y-m-d', $t);
        return $d !== false && $d->format('Y-m-d') === $t ? $d : null;
    }

    public static function r1(PDO $pdo, string $client, string $couverts, string $menu): ?string
    {
        $n = mb_strlen($client);
        if ($n < 1 || $n > 40) {
            return 'R1 : le nom du client doit avoir de 1 à 40 caractères.';
        }
        if (!ctype_digit($couverts) || (int) $couverts < 1 || (int) $couverts > 50) {
            return 'R1 : les couverts doivent être un entier de 1 à 50.';
        }
        $s = $pdo->prepare('SELECT COUNT(*) FROM menus WHERE code = :c');
        $s->execute([':c' => $menu]);
        if ((int) $s->fetchColumn() === 0) {
            return 'R1 : menu inconnu.';
        }
        return null;
    }

    public static function r2(string $debut, string $fin): ?string
    {
        $d = self::date($debut);
        $f = self::date($fin);
        if ($d === null || $f === null) {
            return 'R2 : date invalide (format AAAA-MM-JJ).';
        }
        $ecart = (int) $d->diff($f)->format('%r%a');
        if ($ecart < 0) {
            return 'R2 : la date de fin est avant la date de début.';
        }
        if ($ecart + 1 > 5) {
            return 'R2 : la durée maximale est de 5 jours.';
        }
        return null;
    }

    public static function r3(string $dateJour, string $debut): ?string
    {
        $j = self::date($dateJour);
        $d = self::date($debut);
        if ($j === null || $d === null) {
            return 'R3 : date du jour invalide.';
        }
        if ((int) $j->diff($d)->format('%r%a') < 2) {
            return 'R3 : le premier jour doit être au moins 2 jours après la date du jour.';
        }
        return null;
    }

    public static function r4(PDO $pdo, string $debut, string $fin, int $couverts): ?string
    {
        $s = $pdo->prepare(
            "SELECT COALESCE(SUM(couverts), 0) FROM reservations
             WHERE statut = 'confirmee' AND date_debut <= :j AND date_fin >= :j"
        );
        $jour = self::date($debut);
        $dernier = self::date($fin);
        while ($jour <= $dernier) {
            $j = $jour->format('Y-m-d');
            $s->execute([':j' => $j]);
            $deja = (int) $s->fetchColumn();
            if ($deja + $couverts > 120) {
                return "R4 : capacité dépassée le $j ($deja déjà réservés, $couverts demandés, max 120).";
            }
            $jour->modify('+1 day');
        }
        return null;
    }

    public static function r5(PDO $pdo, string $menu, int $couverts, string $debut, string $fin, string $dateJour): int
    {
        $s = $pdo->prepare('SELECT prix FROM menus WHERE code = :c');
        $s->execute([':c' => $menu]);
        $prix = (int) $s->fetchColumn();

        $jours = (int) self::date($debut)->diff(self::date($fin))->format('%a') + 1;
        $repas = $couverts * $jours;
        $montant = $repas * $prix;

        $ecart = (int) self::date($dateJour)->diff(self::date($debut))->format('%r%a');
        if ($ecart >= 2 && $ecart <= 4) {
            $montant += intdiv($montant * 10, 100);
        }

        if ($repas >= 100) {
            $montant -= intdiv($montant * 10, 100);
        }

        return $montant;
    }


}