<?php
session_start();
include 'db_connect.php';

// Só ADMIN pode excluir usuários
if (!isset($_SESSION['usuario_tipo']) || $_SESSION['usuario_tipo'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// Pega o ID pela URL
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id <= 0) {
    $_SESSION['msg_admin'] = "❌ ID de usuário inválido.";
    header("Location: painel_admin.php");
    exit;
}

// Opcional: impedir que o admin delete a si mesmo
if (isset($_SESSION['usuario_id']) && $id === (int) $_SESSION['usuario_id']) {
    $_SESSION['msg_admin'] = "❌ Você não pode excluir o próprio usuário logado.";
    header("Location: painel_admin.php");
    exit;
}

// Buscar foto para apagar depois (se houver)
$foto = null;
$sql = "SELECT foto FROM usuarios WHERE id = ?";
$stmt = $conn->prepare($sql);
if ($stmt === false) {
    $_SESSION['msg_admin'] = "❌ Erro ao preparar consulta: " . $conn->error;
    header("Location: painel_admin.php");
    exit;
}
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    $stmt->close();
    $_SESSION['msg_admin'] = "❌ Usuário não encontrado.";
    header("Location: painel_admin.php");
    exit;
}

$row  = $result->fetch_assoc();
$foto = $row['foto'] ?? null;
$stmt->close();

// Excluir usuário
$sql = "DELETE FROM usuarios WHERE id = ?";
$stmt = $conn->prepare($sql);
if ($stmt === false) {
    $_SESSION['msg_admin'] = "❌ Erro ao preparar exclusão: " . $conn->error;
    header("Location: painel_admin.php");
    exit;
}
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    $_SESSION['msg_admin'] = "✅ Usuário excluído com sucesso!";

    // Se tiver foto, tenta apagar o arquivo
    if (!empty($foto)) {
        $caminhoFoto = 'uploads/' . $foto;
        if (file_exists($caminhoFoto)) {
            @unlink($caminhoFoto);
        }
    }

} else {
    $_SESSION['msg_admin'] = "❌ Erro ao excluir usuário: " . $stmt->error;
}

$stmt->close();

// Voltar para o painel
header("Location: painel_admin.php");
exit;
