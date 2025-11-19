<?php
session_start();
include 'db_connect.php'; // assegure que aqui $conn é mysqli conectado

$msg = "";

// LOGIN
if (isset($_POST['entrar'])) {
    $email = trim($_POST['email']);
    $senha = $_POST['senha'];

    $sql = "SELECT id, nome, email, senha, tipo FROM usuarios WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $usuario = $result->fetch_assoc();

        // comparação simples de senha (sem hash)
        if ($senha === $usuario['senha']) {
            // salva sessão
            $_SESSION['usuario_id']   = $usuario['id'];
            $_SESSION['usuario_nome'] = $usuario['nome'];
            $_SESSION['usuario_tipo'] = $usuario['tipo']; // 'usuario' ou 'admin'

            // redireciona
            if ($usuario['tipo'] === 'admin') {
                header("Location: painel_admin.php");
            } else {
                header("Location: inicial.php");
            }
            exit;
        } else {
            $msg = "❌ Senha incorreta!";
        }
    } else {
        $msg = "❌ Usuário não encontrado!";
    }

    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="style.css">
</head>
<body class="bg-light">
<div class="container">
  <div class="row justify-content-center align-items-center vh-100">
    <div class="col-md-4">
      <div class="text-center mb-4">
        <h2>Entrar</h2>
      </div>

      <?php if (!empty($msg)): ?>
      <div class="alert alert-danger text-center" role="alert">
        <?php echo $msg; ?>
      </div>
      <?php endif; ?>

      <form method="POST" action="">
        <div class="mb-3">
          <label for="email" class="form-label">E-mail:</label>
          <input type="email" id="email" name="email" class="form-control" required>
        </div>

        <div class="mb-3">
          <label for="senha" class="form-label">Senha:</label>
          <input type="password" id="senha" name="senha" class="form-control" required>
        </div>

        <button type="submit" name="entrar" class="btn btn-primary w-100">Entrar</button>
      </form>

      <div class="text-center mt-3">
        <a href="cadastro.php">Não tem conta? Cadastre-se</a>
      </div>

    </div>
  </div>
</div>
</body>
</html>
