<?php 
session_start();
include "db_connect.php";

// BLOQUEAR QUEM NÃO É ADMIN
if (!isset($_SESSION['usuario_tipo']) || $_SESSION['usuario_tipo'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// =============================
//      LISTAR USUÁRIOS
// =============================
$busca = $_GET['buscar'] ?? "";

// Consulta segura
$stmt = $conn->prepare("
    SELECT u.*, p.nome AS plano_nome,
           TIMESTAMPDIFF(DAY, u.data_cadastro, NOW()) AS dias_cadastrado
    FROM usuarios u
    LEFT JOIN planos p ON u.plano_id = p.id
    WHERE u.nome LIKE ? OR u.email LIKE ?
    ORDER BY u.id DESC
");

$like = "%$busca%";
$stmt->bind_param("ss", $like, $like);
$stmt->execute();
$usuarios = $stmt->get_result();

// =============================
//      LISTAR ATIVIDADES
// =============================
$sqlAtividades = "
    SELECT a.*, u.nome 
    FROM atividades a 
    INNER JOIN usuarios u ON a.usuario_id = u.id
    ORDER BY a.id DESC
";
$atividades = $conn->query($sqlAtividades);

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Painel do Administrador</title>

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">

<style>
body { background: #f1f5f9; }
.card { margin-bottom: 20px; }
table img { width: 40px; height: 40px; border-radius: 50%; object-fit: cover; }
</style>
</head>
<body>

<div class="container mt-4">

<h2 class="text-center mb-4">📊 Painel Administrativo</h2>

<!-- MENU SUPERIOR -->
<div class="text-end mb-3">
    <a href="gerar_relatorio_pdf.php" class="btn btn-danger">📄 Gerar Relatório PDF</a>
    <a href="inicial.php" class="btn btn-secondary">🏠 Voltar</a>
</div>

<!-- BUSCA -->
<form class="input-group mb-3" method="GET">
    <input type="text" name="buscar" class="form-control" placeholder="Buscar por nome ou email..." value="<?= htmlspecialchars($busca) ?>">
    <button class="btn btn-primary">Buscar</button>
</form>

<!-- ADICIONAR USUÁRIO -->
<div class="card">
    <div class="card-header bg-primary text-white">➕ Adicionar Atleta (Usuário)</div>
    <div class="card-body">
        <form method="POST" action="salvar_usuario.php" enctype="multipart/form-data">
            <div class="row">
                <div class="col-md-4"><input type="text" name="nome" class="form-control" placeholder="Nome" required></div>
                <div class="col-md-4"><input type="email" name="email" class="form-control" placeholder="Email" required></div>
                <div class="col-md-4"><input type="password" name="senha" class="form-control" placeholder="Senha" required></div>
            </div>

            <div class="row mt-2">
                <div class="col-md-2"><input type="number" name="idade" class="form-control" placeholder="Idade"></div>
                <div class="col-md-2"><input type="number" step="0.01" name="peso" class="form-control" placeholder="Peso (kg)"></div>
                <div class="col-md-2"><input type="number" step="0.01" name="altura" class="form-control" placeholder="Altura (m)"></div>
                <div class="col-md-3"><input type="text" name="telefone" class="form-control" placeholder="Telefone"></div>
                <div class="col-md-3">
                    <input type="file" name="foto" class="form-control">
                </div>
            </div>

            <button class="btn btn-success mt-3">Salvar Usuário</button>
        </form>
    </div>
</div>

<!-- ADICIONAR ATIVIDADE -->
<div class="card">
    <div class="card-header bg-success text-white">📝 Registrar Atividade</div>
    <div class="card-body">
        <form method="POST" action="salvar_atividade.php">
            <div class="row">
                <div class="col-md-3">
                    <select name="usuario_id" class="form-control" required>
                        <option value="">Selecione o atleta</option>
                        <?php
                        $res = $conn->query("SELECT id, nome FROM usuarios ORDER BY nome");
                        while ($u = $res->fetch_assoc()) {
                            echo "<option value='{$u['id']}'>{$u['nome']}</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <input type="text" name="atividade" class="form-control" placeholder="Descrição da atividade" required>
                </div>
                <div class="col-md-3">
                    <input type="date" name="data" class="form-control" required>
                </div>
            </div>
            <button class="btn btn-success mt-3">Registrar</button>
        </form>
    </div>
</div>

<!-- LISTA DE USUÁRIOS -->
<div class="card">
    <div class="card-header bg-dark text-white">👤 Usuários Cadastrados</div>
    <div class="card-body">
        <table class="table table-bordered table-striped">
            <tr class="table-dark">
                <th>Foto</th>
                <th>Nome</th>
                <th>Email</th>
                <th>Telefone</th>
                <th>Plano</th>
                <th>Dias Cadastrado</th>
                <th>Ações</th>
            </tr>

            <?php while ($u = $usuarios->fetch_assoc()) { ?>
            <tr>
                <td>
                    <?php if (!empty($u['foto']) && file_exists("uploads/" . $u['foto'])) { ?>
                        <img src="uploads/<?= $u['foto'] ?>">
                    <?php } else { ?>
                        -
                    <?php } ?>
                </td>

                <td><?= htmlspecialchars($u['nome']) ?></td>
                <td><?= htmlspecialchars($u['email']) ?></td>
                <td><?= htmlspecialchars($u['telefone']) ?></td>
                <td><?= htmlspecialchars($u['plano_nome'] ?? 'Nenhum') ?></td>
                <td><?= $u['dias_cadastrado'] ?> dias</td>

                <td>
                    <a href="editar_usuario.php?id=<?= $u['id'] ?>" class="btn btn-warning btn-sm">Editar</a>
                    <a href="excluir_usuario.php?id=<?= $u['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Tem certeza que deseja excluir?')">Excluir</a>
                </td>
            </tr>
            <?php } ?>
        </table>
    </div>
</div>

<!-- LISTA DE ATIVIDADES -->
<div class="card">
    <div class="card-header bg-secondary text-white">🏃 Atividades Registradas</div>
    <div class="card-body">
        <table class="table table-bordered">
            <tr class="table-secondary">
                <th>Atleta</th>
                <th>Atividade</th>
                <th>Data</th>
            </tr>

            <?php while ($a = $atividades->fetch_assoc()) { ?>
            <tr>
                <td><?= htmlspecialchars($a['nome']) ?></td>
                <td><?= htmlspecialchars($a['atividade']) ?></td>
                <td><?= date("d/m/Y", strtotime($a['data'])) ?></td>
            </tr>
            <?php } ?>
        </table>
    </div>
</div>

</div>

</body>
</html>
