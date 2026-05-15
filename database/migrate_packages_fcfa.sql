-- Met à jour les offres avec des tarifs FCFA (à exécuter si la base contient encore les anciens libellés / prix décimaux anciens).

-- Dans phpMyAdmin : ouvrir gym_app → importer ce fichier OU coller puis exécuter.



UPDATE packages SET

    name = 'Mensuel illimité',

    price = 50000.00,

    sessions_count = 9999,

    duration_days = 30

WHERE name IN ('Mensuel Illimité', 'Mensuel illimité')

LIMIT 1;



UPDATE packages SET

    name = 'Carnet 10 séances',

    price = 20000.00,

    sessions_count = 10,

    duration_days = 90

WHERE name IN ('Pack 10 séances', 'Carnet 10 séances')

LIMIT 1;



UPDATE packages SET

    name = 'Carnet 30 séances',

    price = 45000.00,

    sessions_count = 30,

    duration_days = 120

WHERE name IN ('Pack 30 séances', 'Carnet 30 séances')

LIMIT 1;



UPDATE packages SET

    name = 'Découverte 3 séances',

    price = 10000.00,

    sessions_count = 3,

    duration_days = 14

WHERE name IN ('Découverte 3 séances')

LIMIT 1;



-- À utiliser uniquement si la ligne précédente n’a jamais existé :

-- INSERT IGNORE ... (évité ici pour ne pas créer des doublons)


