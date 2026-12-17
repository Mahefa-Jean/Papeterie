<?php

$rows = $orders;

$rows = $orders;

$columns = [
    ['key' => 'order_id', 'label' => 'ID'],
    ['key' => 'order_number', 'label' => 'N° Commande'],
    ['key' => 'customer_name', 'label' => 'Client'],
    ['key' => 'user_name', 'label' => 'Utilisateur'],
    ['key' => 'status_name', 'label' => 'Statut'],
    ['key' => 'total_amount', 'label' => 'Montant total'],
    ['key' => 'ordered_at', 'label' => 'Date commande'],
    ['key' => 'product_name', 'label' => 'Produit'],
    ['key' => 'quantity', 'label' => 'Quantité'],
    ['key' => 'unit_price', 'label' => 'Prix unitaire'],
    ['key' => 'line_total', 'label' => 'Total ligne']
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