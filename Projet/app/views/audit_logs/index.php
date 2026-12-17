<?php

$rows = $audit_logs;


$columns = [
    ['key' => 'audit_id', 'label' => 'ID'],
    ['key' => 'user_name', 'label' => 'Utilisateur'],
    ['key' => 'action', 'label' => 'Action'],
    ['key' => 'entity_type', 'label' => 'Type entité'],
    ['key' => 'entity_id', 'label' => 'ID entité'],
    ['key' => 'details', 'label' => 'Détails'],
    ['key' => 'created_at', 'label' => 'Date création']
];

?>

<!DOCTYPE html>

<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Liste des produits\</title>
</head>

<body>


    <h1>Liste des clients</h1>

    <?php require __DIR__ . '/../components/list.php'; ?>


</body> \

</html>