<?php
require_once __DIR__ . "/config/database.php";
require_once __DIR__ . "/models/Usuario.php";

$usuario = new Usuario($conn);
$dados = $usuario->read();
?>
<link rel="stylesheet" href="style.css">
<h1>Lista de Usuários</h1>

<div class="container">
<a href="views/create.php" class="btn-novo">Novo Usuário</a>


<table border="1">
<tr>
    <th>ID</th>
    <th>Nome</th>
    <th>Email</th>
    <th>Ações</th>
</tr>

<?php while($row = $dados->fetch_assoc()): ?>
<tr>
    <td><?= $row['id'] ?></td>
    <td><?= $row['nome'] ?></td>
    <td><?= $row['email'] ?></td>
    <td>
        <a href="views/edit.php?id=<?= $row['id'] ?>">Editar</a>
        <a href="controllers/UsuarioController.php?delete=<?= $row['id'] ?>" onclick="return confirm('Tem certeza que deseja excluir?')">Excluir</a>
    </td>
</tr>
<?php endwhile; ?>

</table>
</div>