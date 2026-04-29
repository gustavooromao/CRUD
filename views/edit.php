<?php
require_once "../config/database.php";
require_once "../models/Usuario.php";

$usuario = new Usuario($conn);
$dado = $usuario->getById($_GET['id']);
?>

<form method="POST" action="../controllers/UsuarioController.php">
    <input type="hidden" name="id" value="<?= $dado['id'] ?>">

    Nome: <input type="text" name="nome" value="<?= $dado['nome'] ?>"><br>
    Email: <input type="email" name="email" value="<?= $dado['email'] ?>"><br>

    <button type="submit" name="update">Atualizar</button>
</form>