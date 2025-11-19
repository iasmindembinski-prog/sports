<?php
session_start();
include 'db_connect.php'; // conexão com o banco

// BLOQUEAR QUEM NÃO É ADMIN
if (!isset($_SESSION['usuario_tipo']) || $_SESSION['usuario_tipo'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// Só aceita POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: painel_admin.php");
    exit;
}

// =============================
//      DADOS DO FORMULÁRIO
// =============================
$nome     = trim($_POST['nome']     ?? '');
$email    = trim($_POST['email']    ?? '');
$senha    = $_POST['senha']         ?? '';
$idade    = $_POST['idade']   !== '' ? (int) $_POST['idade']   : null;
$peso     = $_POST['peso']    !== '' ? (float) str_replace(',', '.', $_POST['peso']) : null;
$altura   = $_POST['altura']  !== '' ? (float) str_replace(',', '.', $_POST['altura']) : null;
$telefone = trim($_POST['telefone'] ?? '');
$plano_id = null; // se no futuro tiver select de plano, é só preencher aqui

// =============================
//      TRATAR FOTO (OPCIONAL)
// =============================
$fotoNome = null;

if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
    $ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
    $ext = strtolower($ext);

    // nome único para evitar conflito
    $fotoNome = uniqid('foto_', true) . '.' . $ext;

    // garantir pasta uploads
    if (!is_dir('uploads')) {
        mkdir('uploads', 0777, true);
    }

    // mover arquivo enviado
    $destino = 'uploads/' . $fotoNome;
    if (!move_uploaded_file($_FILES['foto']['tmp_name'], $destino)) {
        // se der erro no upload, zera a foto
        $fotoNome = null;
    }
}

// =============================
//   VERIFICAR SE EMAIL EXISTE
// =============================
$stmt = $conn->prepare("SELECT id FROM usuarios WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    $stmt->close();
    $_SESSION['msg_admin'] = "❌ E-mail já cadastrado.";
    header("Location: painel_admin.php");
    exit;
}
$stmt->close();

// =============================
//   INSERIR USUÁRIO NOVO
//   (SENHA SIMPLES, SEM HASH)
// =============================
$sql = "INSERT INTO usuarios 
        (nome, email, senha, idade, peso, altura, telefone, foto, plano_id, tipo)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'usuario')";

$stmt = $conn->prepare($sql);

// tipos: sssiddssi
$stmt->bind_param(
    "sssiddssi",
    $nome,
    $email,
    $senha,      // senha em texto simples
    $idade,
    $peso,
    $altura,
    $telefone,
    $fotoNome,
    $plano_id
);

if ($stmt->execute()) {
    $_SESSION['msg_admin'] = "✅ Usuário cadastrado com sucesso!";
} else {
    $_SESSION['msg_admin'] = "❌ Erro ao salvar usuário: " . $stmt->error;
}

$stmt->close();

// Volta para o painel
header("Location: painel_admin.php");
exit;
