<?php

$rows = $products;

$columns = [
    ['key' => 'id', 'label' => 'ID'],
    ['key' => 'sku', 'label' => 'sku'],
    ['key' => 'category_id', 'label' => 'category_id'],
    ['key' => 'name', 'label' => 'Nom'],
    ['key' => 'image', 'label' => 'image'],
    ['key' => 'unit_price', 'label' => 'unit_price'],
    ['key' => 'stock_quantity', 'label' => 'stock_quantity'],
    ['key' => 'reorder_threshold', 'label' => 'reorder_threshold'],
    ['key' => 'is_active', 'label' => 'is_active'],
    ['key' => 'created_at', 'label' => 'created_at'],
    ['key' => 'updated_at', 'label' => 'updated_at'],
    ['key' => 'category_name', 'label' => 'category_name']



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