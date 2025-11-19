<?php
session_start();
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Mais Vida - Sports | Planos</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
          integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="style.css">

    <!-- Bootstrap JS + Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <style>
        :root {
          --verde: #28a745;
          --cinza-escuro: #343a40;
          --cinza-claro: #f8f9fa;
          --cinza-medio: #dee2e6;
        }
        body {
          background-color: var(--cinza-claro);
          font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        header.navbar {
          background-color: var(--cinza-escuro);
        }
        .navbar-brand, .navbar-nav .nav-link {
          color: #fff !important;
        }
        .navbar-nav .nav-link.active,
        .navbar-nav .nav-link:hover {
          color: var(--verde) !important;
          font-weight: bold;
        }
    </style>
</head>

<body>

<!-- Header com Menu -->
<header class="bg-dark text-white">
    <nav class="navbar navbar-expand-lg navbar-dark container">
      <a class="navbar-brand" href="#">
        <img src="sports.jpg" width="40" height="32" class="d-inline-block align-top" alt="">
        Mais Vida!
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
        data-bs-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false"
        aria-label="Alternar navegação">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navbarNavDropdown">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0">

          <li class="nav-item">
            <a class="nav-link" href="inicial.php">Home</a>
          </li>

          <!-- Dropdown Sobre -->
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle text-secondary" href="#" id="sobreDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              Sobre
            </a>
            <ul class="dropdown-menu" aria-labelledby="sobreDropdown">
              <li><a class="dropdown-item" href="sobre.html#nossa-empresa">Nossa Empresa / Equipe</a></li>
              <li><a class="dropdown-item" href="sobre.html#contate-nos">Contate-nos</a></li>
              <li><a class="dropdown-item" href="sobre.html#depoimentos">Depoimentos</a></li>
            </ul>
          </li>

          <!-- Dropdown Atividades -->
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle text-secondary" href="#" id="atividadesDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              Atividades
            </a>
            <ul class="dropdown-menu" aria-labelledby="atividadesDropdown">
              <li><a class="dropdown-item" href="atividades.html#corrida">Corrida</a></li>
              <li><a class="dropdown-item" href="atividades.html#ciclismo">Ciclismo</a></li>
              <li><a class="dropdown-item" href="atividades.html#volei">Vôlei</a></li>
              <li><a class="dropdown-item" href="atividades.html#caminhada">Caminhada/Trilha</a></li>
            </ul>
          </li>

          <!-- Outros links -->
          <li class="nav-item"><a class="nav-link" href="assistencias.php">Assistências</a></li>
          <li class="nav-item"><a class="nav-link active" href="planos.php">Planos</a></li>

          <!-- Dropdown Mais – só logado -->
          <?php if (isset($_SESSION['usuario_id'])): ?>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle text-secondary" href="#" id="maisDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              Mais
            </a>
            <ul class="dropdown-menu" aria-labelledby="maisDropdown">
              <li><a class="dropdown-item" href="desempenho.html">Desempenho</a></li>
              <li><a class="dropdown-item" href="eventos.html">Eventos</a></li>
              <li><a class="dropdown-item" href="chat.html">Chat</a></li>
            </ul>
          </li>
          <?php endif; ?>

        </ul>

        <!-- Busca e Ações -->
        <form class="d-flex me-3" role="search">
          <input class="form-control form-control-dark text-bg-dark" type="search" placeholder="Buscar...">
        </form>

        <button class="btn btn-outline-light me-2" onclick="window.location.href='login.php'">Login</button>
        <button class="btn btn-warning" onclick="window.location.href='cadastro.php'">Cadastrar-se</button>

        <!-- Meu Perfil – só logado -->
        <?php if (isset($_SESSION['usuario_id'])): ?>
          <a class="nav-link text-white ms-2" href="meuperfil.php">Meu Perfil</a>
        <?php endif; ?>

      </div>
    </nav>
</header>

<!-- CONTEÚDO DA PÁGINA -->
<header>
    <div class="pricing-header p-3 pb-md-4 mx-auto text-center">
        <h1 class="display-4 fw-normal text-body-emphasis">Planos</h1>
        <p class="fs-5 text-body-secondary">
            "Venha fazer parte de Sports Mais Vida!"
        </p>
    </div>
</header>

<main>
    <div class ="row row-cols-1 row-cols-md-3 mb-3 text-center">
        <div class="col">
            <div class="card mb-4 rounded-3 shadow-sm">
                <div class="card-header py-3">
                    <h4 class="my-0 fw-normal">Plano Bronze</h4>
                </div>
                <div class="card-body">
                    <h1 class="card-title pricing-card-title">
                        "$0"
                        <small class="text-body-secondary fw-light">/mês</small>
                    </h1>
                    <ul class="list-unstyled mt-3 mb-4">
                        <li>Inclui:</li>
                        <li>Uniforme</li>
                        <li>Comida</li>
                        <li>Alojamento</li>
                        <li>Suporte ao Usuário</li>
                        <li>Chat</li>
                    </ul>
                    <button type="button" class="w-100 btn btn-lg btn-outline-primary">Entrar Gratuitamente</button>
                </div>
            </div>
        </div>

        <div class="col">
            <div class="card mb-4 rounded-3 shadow-sm">
                <div class="card-header py-3">
                    <h4 class="my-0 fw-normal">Plano Prata</h4>
                </div>
                <div class="card-body">
                    <h1 class="card-title pricing-card-title">
                        "$50"
                        <small class="text-body-secondary fw-light">/mês</small>
                    </h1>
                    <ul class="list-unstyled mt-3 mb-4">
                        <li>Inclui:</li>
                        <li>Academia</li>
                        <li>Uniformes</li>
                        <li>Alojamento</li>
                        <li>Comida</li>
                        <li>Suporte ao Usuário</li>
                        <li>Chat</li>
                    </ul>
                    <button type="button" class="w-100 btn btn-lg btn-outline-primary">Assinar Plano Prata</button>
                </div>
            </div>
        </div>

        <div class="col">
            <div class="card mb-4 rounded-3 shadow-sm">
                <div class="card-header py-3">
                    <h4 class="my-0 fw-normal">Plano Ouro</h4>
                </div>
                <div class="card-body">
                    <h1 class="card-title pricing-card-title">
                        "$290"
                        <small class="text-body-secondary fw-light">/mês</small>
                    </h1>
                    <ul class="list-unstyled mt-3 mb-4">
                        <li>Inclui:</li>
                        <li>Academia</li>
                        <li>Fisioterapia</li>
                        <li>Nutricionista</li>
                        <li>Psicólogo</li>
                        <li>Uniformes</li>
                        <li>Alojamento</li>
                        <li>Viagens</li>
                        <li>Comida</li>
                        <li>Suporte ao Usuário</li>
                        <li>Ferramenta Exclusivas de Chat</li>
                    </ul>
                    <button type="button" class="w-100 btn btn-lg btn-outline-primary">Assinar Plano Ouro</button>
                </div>
            </div>
        </div>
    </div>
</main>

</body>
</html>
