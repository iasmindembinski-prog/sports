<?php
require 'db_connect.php';
$result = $conn->query("SELECT * FROM usuarios");
?>

<h2>Lista de Usuários</h2>
<table border="1" cellpadding="5">
<tr>
  <th>ID</th><th>Nome</th><th>Email</th><th>Ações</th>
</tr>

<?php while($row = $result->fetch_assoc()): ?>
<tr>
  <td><?= $row['id'] ?></td>
  <td><?= htmlspecialchars($row['nome']) ?></td>
  <td><?= htmlspecialchars($row['email']) ?></td>
  <td>
    <a href="editar.php?id=<?= $row['id'] ?>">Editar</a> |
    <a href="excluir.php?id=<?= $row['id'] ?>" onclick="return confirm('Excluir este usuário?')">Excluir</a>
  </td>
</tr>
<?php endwhile; ?>
</table>
