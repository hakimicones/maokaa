<?php

if (!function_exists('fatt_is_legacy_content')) {
    function fatt_is_legacy_content(string $text): bool
    {
        foreach ([
            'Noor Guide',
            'VEP',
            'Votre partenaire incontournable du laboratoire en Algérie',
            'Importation et distribution de matériels et consommables de laboratoire',
            'importateur et distributeur de matériels de laboratoire',
            'Page par défaut',
            'Ajoutez votre contenu',
        ] as $legacyText) {
            if (stripos($text, $legacyText) !== false) {
                return true;
            }
        }

        return false;
    }
}
