<?php
session_start();
include 'db_connect.php';

// Só ADMIN pode editar usuários
if (!isset($_SESSION['usuario_tipo']) || $_SESSION['usuario_tipo'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// ================================
//  SE FOR POST: ATUALIZAR USUÁRIO
// ================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id          = isset($_POST['id']) ? (int) $_POST['id'] : 0;
    $nome        = trim($_POST['nome'] ?? '');
    $email       = trim($_POST['email'] ?? '');
    $senha_nova  = $_POST['senha'] ?? '';
    $senha_atual = $_POST['senha_atual'] ?? '';  // vem escondida
    $idade       = $_POST['idade']  !== '' ? (int) $_POST['idade']  : null;
    $peso        = $_POST['peso']   !== '' ? (float) str_replace(',', '.', $_POST['peso']) : null;
    $altura      = $_POST['altura'] !== '' ? (float) str_replace(',', '.', $_POST['altura']) : null;
    $telefone    = trim($_POST['telefone'] ?? '');
    $tipo        = $_POST['tipo'] ?? 'usuario';
    $plano_id    = $_POST['plano_id'] !== '' ? (int) $_POST['plano_id'] : null;

    // Senha: se o campo veio vazio, mantém a atual
    if (trim($senha_nova) === '') {
        $senha = $senha_atual;   // mantém
    } else {
        $senha = $senha_nova;    // substitui (simples, sem hash)
    }

    // FOTO
    $foto_atual = $_POST['foto_atual'] ?? null;
    $fotoNome   = $foto_atual;

    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
        $ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
        $ext = strtolower($ext);

        $fotoNome = uniqid('foto_', true) . '.' . $ext;

        if (!is_dir('uploads')) {
            mkdir('uploads', 0777, true);
        }

        $destino = 'uploads/' . $fotoNome;
        if (!move_uploaded_file($_FILES['foto']['tmp_name'], $destino)) {
            // se falhar, mantém a foto antiga
            $fotoNome = $foto_atual;
        }
    }

    // UPDATE no banco
    $sql = "UPDATE usuarios 
            SET nome = ?, 
                email = ?, 
                senha = ?, 
                idade = ?, 
                peso = ?, 
                altura = ?, 
                telefone = ?, 
                foto = ?, 
                plano_id = ?, 
                tipo = ?
            WHERE id = ?";

    $stmt = $conn->prepare($sql);
    if ($stmt === false) {
        $_SESSION['msg_admin'] = "❌ Erro na preparação do UPDATE: " . $conn->error;
        header("Location: painel_admin.php");
        exit;
    }

    // sssiddssisi -> 11 parâmetros
    $stmt->bind_param(
        "sssiddssisi",
        $nome,
        $email,
        $senha,
        $idade,
        $peso,
        $altura,
        $telefone,
        $fotoNome,
        $plano_id,
        $tipo,
        $id
    );

    if ($stmt->execute()) {
        $_SESSION['msg_admin'] = "✅ Usuário atualizado com sucesso!";
    } else {
        $_SESSION['msg_admin'] = "❌ Erro ao atualizar usuário: " . $stmt->error;
    }

    $stmt->close();
    header("Location: painel_admin.php");
    exit;
}

// ====================================
//  SE FOR GET: CARREGAR DADOS NO FORM
// ====================================
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id <= 0) {
    header("Location: painel_admin.php");
    exit;
}

$sql = "SELECT * FROM usuarios WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    $stmt->close();
    $_SESSION['msg_admin'] = "❌ Usuário não encontrado.";
    header("Location: painel_admin.php");
    exit;
}

$usuario = $result->fetch_assoc();
$stmt->close();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Usuário</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body class="bg-light">
<div class="container py-5">
    <a href="painel_admin.php" class="btn btn-secondary mb-3">&larr; Voltar ao Painel</a>

    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header text-center">
                    <h4>Editar Usuário</h4>
                </div>
                <div class="card-body">

                    <form method="POST" action="" enctype="multipart/form-data">
                        <input type="hidden" name="id" value="<?php echo $usuario['id']; ?>">
                        <input type="hidden" name="senha_atual" value="<?php echo htmlspecialchars($usuario['senha']); ?>">
                        <input type="hidden" name="foto_atual" value="<?php echo htmlspecialchars($usuario['foto']); ?>">

                        <div class="mb-3">
                            <label class="form-label">Nome:</label>
                            <input type="text" name="nome" class="form-control" 
                                   value="<?php echo htmlspecialchars($usuario['nome']); ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">E-mail:</label>
                            <input type="email" name="email" class="form-control" 
                                   value="<?php echo htmlspecialchars($usuario['email']); ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Senha (deixe em branco para manter a atual):</label>
                            <input type="password" name="senha" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Idade:</label>
                            <input type="number" name="idade" class="form-control"
                                   value="<?php echo htmlspecialchars($usuario['idade']); ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Peso (kg):</label>
                            <input type="text" name="peso" class="form-control"
                                   value="<?php echo htmlspecialchars($usuario['peso']); ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Altura (m):</label>
                            <input type="text" name="altura" class="form-control"
                                   value="<?php echo htmlspecialchars($usuario['altura']); ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Telefone:</label>
                            <input type="text" name="telefone" class="form-control"
                                   value="<?php echo htmlspecialchars($usuario['telefone']); ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Plano (ID numérico, se estiver usando):</label>
                            <input type="number" name="plano_id" class="form-control"
                                   value="<?php echo htmlspecialchars($usuario['plano_id']); ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Tipo de usuário:</label>
                            <select name="tipo" class="form-select">
                                <option value="usuario" <?php echo ($usuario['tipo'] === 'usuario') ? 'selected' : ''; ?>>
                                    Usuário
                                </option>
                                <option value="admin" <?php echo ($usuario['tipo'] === 'admin') ? 'selected' : ''; ?>>
                                    Admin
                                </option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Foto (opcional):</label>
                            <input type="file" name="foto" class="form-control">
                            <?php if (!empty($usuario['foto'])): ?>
                                <small class="text-muted d-block mt-1">
                                    Foto atual: <?php echo htmlspecialchars($usuario['foto']); ?>
                                </small>
                            <?php endif; ?>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            Salvar alterações
                        </button>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
