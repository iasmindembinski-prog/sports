<?php
session_start();
include 'db_connect.php'; 

// CORRIGIDO: usar o nome certo da sessão
if (!isset($_SESSION['usuario_id'])) {
    header("Location: cadastro.php");
    exit;
}

$usuario_id = $_SESSION['usuario_id'];

// Carregar dados do usuário
$stmt = $conn->prepare("SELECT nome, plano_id FROM usuarios WHERE id=?");
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$result = $stmt->get_result();
$usuario = $result->fetch_assoc();
$stmt->close();

$nome = $usuario['nome'];
$plano = $usuario['plano_id'];

// Carregar serviços do plano
$servicos = [];
if (!is_null($plano)) {
    $stmt = $conn->prepare("SELECT nome FROM servicos WHERE plano_id=?");
    $stmt->bind_param("i", $plano);
    $stmt->execute();
    $result = $stmt->get_result();
    $servicos = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Meu Perfil</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h2>Meu Perfil</h2>

    <p><strong>Nome:</strong> <?= htmlspecialchars($nome) ?></p>

    <h4 class="mt-4">Serviços do Plano:</h4>

    <?php if (empty($servicos)): ?>
        <p>Nenhum serviço disponível para este plano.</p>
    <?php else: ?>
        <ul>
        <?php foreach ($servicos as $s): ?>
            <li><?= htmlspecialchars($s['nome']) ?></li>
        <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</div>

</body>
</html>



