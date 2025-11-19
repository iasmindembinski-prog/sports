<?php
session_start();
include 'db_connect.php';

// Só permite acessar se estiver logado
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

$usuario_id = (int) $_SESSION['usuario_id'];

// Buscar dados do usuário + plano
$sql = "SELECT u.nome,
               u.email,
               u.idade,
               u.peso,
               u.altura,
               u.telefone,
               u.foto,
               u.plano_id,
               p.nome AS plano_nome,
               p.descricao AS plano_descricao
        FROM usuarios u
        LEFT JOIN planos p ON u.plano_id = p.id
        WHERE u.id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    $stmt->close();
    die("Usuário não encontrado.");
}

$usuario = $result->fetch_assoc();
$stmt->close();

// Buscar serviços do plano (se tiver plano associado)
$servicos = [];
if (!empty($usuario['plano_id'])) {
    $sql = "SELECT nome FROM servicos WHERE plano_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $usuario['plano_id']);
    $stmt->execute();
    $resServ = $stmt->get_result();

    while ($row = $resServ->fetch_assoc()) {
        $servicos[] = $row['nome'];
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Meu Perfil</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="inicial.php">Sports</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
            data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false"
            aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="inicial.php">Início</a></li>
        <li class="nav-item"><a class="nav-link active" href="meuperfil.php">Meu Perfil</a></li>
        <li class="nav-item"><a class="nav-link" href="logout.php">Sair</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card shadow-sm">
                <div class="card-header text-center">
                    <h4>Meu Perfil</h4>
                </div>
                <div class="card-body">

                    <div class="row mb-4">
                        <div class="col-md-4 text-center">
                            <?php if (!empty($usuario['foto']) && file_exists('uploads/'.$usuario['foto'])): ?>
                                <img src="<?='uploads/'.htmlspecialchars($usuario['foto']);?>"
                                     class="img-thumbnail mb-2" alt="Foto de perfil">
                            <?php else: ?>
                                <div class="rounded-circle bg-secondary text-white d-flex align-items-center justify-content-center"
                                     style="width:120px;height:120px;font-size:48px;margin:0 auto;">
                                    <?php echo strtoupper(substr($usuario['nome'], 0, 1)); ?>
                                </div>
                            <?php endif; ?>
                            <p class="mt-2 mb-0 fw-bold">
                                <?php echo htmlspecialchars($usuario['nome']); ?>
                            </p>
                            <small class="text-muted">
                                <?php echo htmlspecialchars($usuario['email']); ?>
                            </small>
                        </div>

                        <div class="col-md-8">
                            <h5>Dados pessoais</h5>
                            <ul class="list-group">
                                <li class="list-group-item">
                                    <strong>Idade:</strong>
                                    <?php echo $usuario['idade'] !== null ? (int)$usuario['idade']." anos" : "—"; ?>
                                </li>
                                <li class="list-group-item">
                                    <strong>Peso:</strong>
                                    <?php echo $usuario['peso'] !== null ? $usuario['peso']." kg" : "—"; ?>
                                </li>
                                <li class="list-group-item">
                                    <strong>Altura:</strong>
                                    <?php echo $usuario['altura'] !== null ? $usuario['altura']." m" : "—"; ?>
                                </li>
                                <li class="list-group-item">
                                    <strong>Telefone:</strong>
                                    <?php echo !empty($usuario['telefone']) ? htmlspecialchars($usuario['telefone']) : "—"; ?>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <hr>

                    <h5>Plano contratado</h5>
                    <?php if (!empty($usuario['plano_id'])): ?>
                        <p><strong>Plano:</strong> <?= htmlspecialchars($usuario['plano_nome'] ?? '—'); ?></p>
                        <p><?= nl2br(htmlspecialchars($usuario['plano_descricao'] ?? '')); ?></p>

                        <h6>Serviços incluídos:</h6>
                        <?php if (count($servicos) === 0): ?>
                            <p class="text-muted">Nenhum serviço cadastrado para este plano.</p>
                        <?php else: ?>
                            <ul>
                                <?php foreach ($servicos as $s): ?>
                                    <li><?= htmlspecialchars($s); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                    <?php else: ?>
                        <p class="text-muted">Nenhum plano selecionado para este usuário.</p>
                    <?php endif; ?>

                    <div class="mt-4 text-end">
                        <a href="inicial.php" class="btn btn-secondary">Voltar</a>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
