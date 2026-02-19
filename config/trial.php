<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Durée de l'essai gratuit (en jours)
    |--------------------------------------------------------------------------
    | Nombre de jours d'essai gratuit pour chaque nouvelle boutique (compte).
    | La date de fin est enregistrée dans users.trial_ends_at à l'inscription.
    */

    'days' => (int) env('TRIAL_DAYS', 3),

];
