<?php
session_start();
include 'db_connect.php'; // $conn (mysqli) deve estar aqui

$msg = "";

// CADASTRO via formulário
if (isset($_POST['cadastrar'])) {
    $nome  = trim($_POST['nome']  ?? '');
    $email = trim($_POST['email'] ?? '');
    // senha SIMPLES (em texto), para bater com o login.php
    $senha = $_POST['senha'] ?? '';

    // validação básica
    if ($nome === '' || $email === '' || $senha === '') {
        $msg = "❌ Preencha todos os campos.";
    } else {

        // Verificar se email já existe
        $sql  = "SELECT id FROM usuarios WHERE email = ?";
        $stmt = $conn->prepare($sql);

        if ($stmt === false) {
            $msg = "❌ Erro na preparação da consulta: " . $conn->error;
        } else {
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $stmt->store_result();

            if ($stmt->num_rows > 0) {
                $msg = "❌ Este e-mail já está cadastrado. Tente outro.";
            } else {
                $stmt->close();

                // Inserir usuário com tipo 'usuario'
                $sql = "INSERT INTO usuarios (nome, email, senha, tipo)
                        VALUES (?, ?, ?, 'usuario')";
                $stmt = $conn->prepare($sql);

                if ($stmt === false) {
                    $msg = "❌ Erro na preparação do INSERT: " . $conn->error;
                } else {
                    $stmt->bind_param("sss", $nome, $email, $senha);

                    if ($stmt->execute()) {
                        $msg = "✅ Cadastro realizado com sucesso! Você será redirecionado para o login.";
                        // redireciona para login em 2 segundos
                        header("refresh:2;url=login.php");
                    } else {
                        $msg = "❌ Erro ao cadastrar usuário: " . $stmt->error;
                    }
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body class="bg-light">
<div class="container">
  <div class="row justify-content-center align-items-center vh-100">
    <div class="col-md-4">

      <div class="text-center mb-4">
        <h2>Cadastro</h2>
      </div>

      <?php if (!empty($msg)): ?>
        <div class="alert alert-info text-center">
          <?php echo htmlspecialchars($msg); ?>
        </div>
      <?php endif; ?>

      <form method="POST" action="">
        <div class="mb-3">
          <label class="form-label">Nome:</label>
          <input type="text" name="nome" class="form-control" required>
        </div>

        <div class="mb-3">
          <label class="form-label">E-mail:</label>
          <input type="email" name="email" class="form-control" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Senha:</label>
          <input type="password" name="senha" class="form-control" required>
        </div>

        <button type="submit" name="cadastrar" class="btn btn-primary w-100">
          Cadastrar
        </button>
      </form>

      <div class="text-center mt-3">
        <a href="login.php">Já tem conta? Faça login</a>
      </div>

    </div>
  </div>
</div>
</body>
</html>
