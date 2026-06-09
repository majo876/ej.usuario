<?php 
include("../DB/conexion.php");ç

if (!isset($_POST['id']) || empty($_POST['id']) || !is_numeric($_POST['id'])) {
    die("ID de usuario no válido.");

$id = $_POST['id'];
$sql = "SELECT * FROM usuarios WHERE id = $id";
$result = $pdo->query($sql);
$usuarios = $result->fetchALL();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>actualizar</title>
</head>
<body>

</body>
</html>