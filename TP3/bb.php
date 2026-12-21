<?php
// 1. Tableau d'adresses e-mail
$emails = [
    "alice.martin@gmail.com",
    "bob.durand@yahoo.fr",
    "claire.dupont@outlook.com",
    "david.leroy@gmail.com",
    "emma.bernard@orange.fr",
    "farid.benali@hotmail.com",
    "gaelle.petit@gmail.com",
    "hugo.moreau@yahoo.fr",
    "ines.roux@free.fr",
    "jean.fournier@outlook.com",
    "karim.said@gmail.com",
    "laura.girard@orange.fr",
    "marc.lambert@gmail.com",
    "nadia.haddad@hotmail.com",
    "olivier.faure@free.fr",
];

// 2. Extraction du nom de domaine (partie après le @)
$domaines = [];
foreach ($emails as $email) {
    $position = strrpos($email, '@');
    if ($position !== false) {
        $domaines[] = strtolower(substr($email, $position + 1));
    }
}

// 3. Comptage des occurrences de chaque fournisseur
$occurrences = array_count_values($domaines);
arsort($occurrences); // tri décroissant

// 4. Statistiques
$total = count($domaines);

echo "Nombre total d'adresses : $total\n";
echo "Nombre de fournisseurs différents : " . count($occurrences) . "\n\n";
echo str_pad("Fournisseur", 20) . str_pad("Occurrences", 14) . "Pourcentage\n";
echo str_repeat("-", 46) . "\n";

foreach ($occurrences as $domaine => $nb) {
    $pourcentage = round($nb / $total * 100, 1);
    echo str_pad($domaine, 20) . str_pad($nb, 14) . $pourcentage . " %\n";
}

// Fournisseur le plus utilisé
$top = array_key_first($occurrences);
echo "\nFournisseur le plus utilisé : $top ({$occurrences[$top]} adresses)\n";