<?php  

$rows = $customers;

$columns = [
    ['key' => 'id', 'label' => 'ID'],
    ['key' => 'name', 'label' => 'Nom'],
    ['key' => 'email', 'label' => 'Email'],
    ['key' => 'phone', 'label' => 'Téléphone'],
    ['key' => 'address', 'label' => 'Adresse'],
    ['key' => 'created_at', 'label' => 'Date création'],
    ['key' => 'customer_type_name', 'label' => 'Type client']
];

?>

<!DOCTYPE html>

<html lang="fr">

<head>
<meta charset="UTF-8">
<title>Liste des clients\</title>
</head>

<body>


<h1>Liste des clients</h1>

<?php require __DIR__ . '/../components/list.php'; ?>


</body> \</html>
