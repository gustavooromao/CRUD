<?php
require_once "../config/database.php";
require_once "../models/Usuario.php";

$usuario = new Usuario($conn);

if ($_POST) {
    if (isset($_POST['create'])) {
        $usuario->create($_POST['nome'], $_POST['email']);
    }

    if (isset($_POST['update'])) {
        $usuario->update($_POST['id'], $_POST['nome'], $_POST['email']);
    }
}

if (isset($_GET['delete'])) {
    $usuario->delete($_GET['delete']);
}

header("Location: ../index.php");
?>