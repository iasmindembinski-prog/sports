<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['id'])) {
    header("Location: cadastro.php");
    exit;
}

$usuario_id = $_SESSION['id'];

$quantidade = $conn->query("
    SELECT COUNT(*) AS total FROM atividades WHERE usuario_id=$usuario_id
")->fetch_assoc()['total'];

$atividades = $conn->query("
    SELECT * FROM atividades WHERE usuario_id=$usuario_id ORDER BY data DESC LIMIT 10
");
?>

<!DOCTYPE html>
<html>
<body>

<h2>Relatórios</h2>

<p>Total de atividades registradas: <b><?= $quantidade ?></b></p>

<h3>Últimas atividades</h3>

<ul>
<?php while($a = $atividades->fetch_assoc()): ?>
    <li><?= $a['data'] ?> - <?= $a['atividade'] ?></li>
<?php endwhile; ?>
</ul>

<a href="perfil.php">Voltar</a>

</body>
</html>
