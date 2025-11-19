<?php
session_start();
include 'db_connect.php'; // conexão com o banco

// QUALQUER usuário logado pode registrar atividade.
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

// Só aceita POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    // volta para o painel ou página inicial
    if (isset($_SESSION['usuario_tipo']) && $_SESSION['usuario_tipo'] === 'admin') {
        header("Location: painel_admin.php");
    } else {
        header("Location: inicial.php");
    }
    exit;
}

// ========================================
//   PEGAR DADOS ENVIADOS PELO FORMULÁRIO
// ========================================

// Tentar pegar o ID do usuário a partir de vários nomes possíveis
if (isset($_POST['usuario_id'])) {
    $usuario_id = (int) $_POST['usuario_id'];
} elseif (isset($_POST['id_usuario'])) {
    $usuario_id = (int) $_POST['id_usuario'];
} elseif (isset($_POST['atleta_id'])) {
    $usuario_id = (int) $_POST['atleta_id'];
} else {
    // se não veio nada no POST, usa o próprio usuário logado
    $usuario_id = (int) $_SESSION['usuario_id'];
}

$atividade = trim($_POST['atividade'] ?? '');
$data      = trim($_POST['data']      ?? '');

// Validação simples
if ($usuario_id <= 0 || $atividade === '' || $data === '') {
    $_SESSION['msg_atividade'] = "❌ Preencha todos os campos para registrar a atividade.";
} else {
    // ==========================
    //   INSERIR NA TABELA
    //   atividades(id, usuario_id, atividade, data)
    // ==========================
    $sql = "INSERT INTO atividades (usuario_id, atividade, data) 
            VALUES (?, ?, ?)";

    $stmt = $conn->prepare($sql);
    if ($stmt === false) {
        $_SESSION['msg_atividade'] = "❌ Erro na preparação da query: " . $conn->error;
    } else {
        $stmt->bind_param("iss", $usuario_id, $atividade, $data);

        if ($stmt->execute()) {
            $_SESSION['msg_atividade'] = "✅ Atividade registrada com sucesso!";
        } else {
            $_SESSION['msg_atividade'] = "❌ Erro ao salvar atividade: " . $stmt->error;
        }

        $stmt->close();
    }
}

// Redireciona de volta
if (isset($_SESSION['usuario_tipo']) && $_SESSION['usuario_tipo'] === 'admin') {
    header("Location: painel_admin.php");
} else {
    // se for um usuário comum, manda para a página inicial 
    header("Location: inicial.php");
}
exit;
