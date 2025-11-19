<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <!-- Bootstrap CSS -->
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
    main.container {
      margin-top: 30px;
      margin-bottom: 50px;
    }
    h2 {
      color: var(--cinza-escuro);
      margin-bottom: 25px;
      font-weight: 700;
    }
    .card-evento {
      border-radius: 10px;
      box-shadow: 0 3px 8px rgba(0,0,0,0.1);
      transition: transform 0.2s ease;
      background-color: white;
    }
    .card-evento:hover {
      transform: translateY(-5px);
      box-shadow: 0 6px 15px rgba(0,0,0,0.15);
    }
    .card-evento .card-header {
      background-color: var(--verde);
      color: white;
      font-weight: 600;
      border-radius: 10px 10px 0 0;
      text-align: center;
    }
    .filtros {
      margin-bottom: 25px;
    }
    .filtros label {
      font-weight: 600;
      color: var(--cinza-escuro);
    }
    .btn-filtrar {
      background-color: var(--verde);
      color: white;
      border-radius: 25px;
      border: none;
      padding: 6px 20px;
      font-weight: 600;
      transition: background-color 0.3s ease;
    }
    .btn-filtrar:hover {
      background-color: #218838;
    }
  </style>
</head>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Mais Vida - Sports</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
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
              <li><a class="dropdown-item" href="atividades.php#corrida">Corrida</a></li>
              <li><a class="dropdown-item" href="atividades.php#ciclismo">Ciclismo</a></li>
              <li><a class="dropdown-item" href="atividades.php#volei">Vôlei</a></li>
              <li><a class="dropdown-item" href="atividades.php#caminhada">Caminhada/Trilha</a></li>
            </ul>
          </li>
          
          <!-- Outros links -->
          <li class="nav-item"><a class="nav-link" href="assistencias.php">Assistências</a></li>
          <li class="nav-item"><a class="nav-link" href="planos.php">Planos</a></li>
    
          <!-- Dropdown Mais – só aparece se estiver logado -->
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
  
        <!-- Busca e Ações -->
        <form class="d-flex me-3" role="search">
          <input class="form-control form-control-dark text-bg-dark" type="search" placeholder="Buscar...">
        </form>
  
        <button class="btn btn-outline-light me-2" onclick="window.location.href='login.php'">
          Login
      </button>
      
      <button class="btn btn-warning" onclick="window.location.href='cadastro.php'">
          Cadastrar-se
      </button>
      
        <!-- Meu Perfil -->
        <li class="nav-item"><a class="nav-link" href="meuperfil.php">Meu Perfil</a></li>

      </div>
    </nav>
  </header>
<!-- Bootstrap JS (essencial para dropdown funcionar) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  

<!-- Corpo da Página -->
<main>

    <!-- Hero Section -->
    <section class="py-5 text-center bg-light">
        <div class="container">
            <img src="sports.jpg" width="40" height="32" class="d-inline-block align-top" alt="">
            <h1 class="fw-light">Mais Vida!</h1>
            <p class="lead text-muted">"Transforme sua vida, mude seu corpo acabado!"</p>
            <p>
                <a href="cadastro.php" class="btn btn-primary my-2">Cadastrar-se</a>
                <a href="login.php" class="btn btn-secondary my-2">Fazer login</a>
            </p>
        </div>
    </section>

    <!-- Seção Quem Somos -->
    <section class="py-5 bg-dark text-light">
        <div class="container text-center">
            <h2 class="mb-4">Quem Somos?</h2>
            <p class="lead">
                Somos um site para fomentar diferentes tipos de <strong>atividades físicas</strong>, 
                compartilhar <strong>informações</strong> e conectar pessoas interessadas com 
                <strong>oportunidades, competições, amizades</strong> e interesses em comum.
            </p>
        </div>
    </section>

    <!-- Seção O Que Oferecemos -->
    <section class="py-5 bg-light text-dark">
        <div class="container">
            <h2 class="text-center mb-4">O Que Oferecemos</h2>
            <ul class="list-group list-group-flush">
                <li class="list-group-item">Apoio de <strong>psicólogos</strong> e orientadores físicos.</li>
                <li class="list-group-item">Atividades como <strong>corridas, ciclismo, vôlei</strong> e mais.</li>
                <li class="list-group-item">Planos de acesso com diferentes níveis e recursos exclusivos.</li>
                <li class="list-group-item">Acompanhamento do <strong>desempenho seu e de seus amigos</strong>.</li>
                <li class="list-group-item">Eventos e competições próximas da sua região.</li>
                <li class="list-group-item">Chat para trocar ideias, competir e se motivar.</li>
            </ul>
        </div>
    </section>

    <!-- Frase Motivacional -->
    <section class="py-5 bg-success text-white text-center">
        <div class="container">
            <blockquote class="blockquote">
                <p class="mb-0">“Transforme seu corpo, sua mente e sua vida — um passo por vez!”</p>
            </blockquote>
        </div>
    </section>

<!-- Fundadoras -->
<section class="py-5 bg-dark text-light">
  <div class="container">
    <h2 class="text-center mb-5">Nossas Fundadoras</h2>
    <div class="row justify-content-center g-4">

      <!-- Iasmin -->
<div class="col-md-4 text-center">
  <div class="card bg-secondary text-white border-0 shadow-sm">
    <img src="iasmin.jpeg" alt="Iasmin" 
         class="rounded-circle mx-auto mt-4"
         style="width: 280px; height: 280px; object-fit: cover; object-position: 60% 30%; border: 5px solid white;" />
    <div class="card-body">
      <h4 class="card-title">Iasmin</h4>
      <p class="card-text">
        Técnica em informática e especialista em criação de softwares, Iasmin Dembinski entrou de cabeça nesse projeto com o propósito de ajudar a melhorar a saúde de várias pessoas. Gaúcha de 18 anos, Iasmin tem como propósito de vida influenciar através de seu trabalho o bem-estar pessoal das pessoas.
      </p>
    </div>
  </div>
</div>


    <!-- Eduarda -->
<div class="col-md-4 text-center">
  <div class="card bg-secondary text-white border-0 shadow-sm">
    <img src="duda.jpeg" alt="Eduarda" 
         class="rounded-circle mx-auto mt-4"
         style="width: 280px; height: 280px; object-fit: cover; object-position: 50% 30%; border: 5px solid white;" />
    <div class="card-body" style="min-height: 213px;">
      <h4 class="card-title">Eduarda</h4>
      <p class="card-text">
        Formada em Educação Física, Eduarda Martins, através do esporte, tenta conscientizar as pessoas pelo caminho da vida saudável. Fanática por vôlei, entrou no projeto a fim de promover seu trabalho com crianças e idosos para uma melhor repercussão.
      </p>
    </div>
  </div>
</div>

      <!-- Laura -->
      <div class="col-md-4 text-center">
        <div class="card bg-secondary text-white border-0 shadow-sm">
          <img src="laura.jpeg" alt="Laura" 
               class="rounded-circle mx-auto mt-4"
               style="width: 280px; height: 280px; object-fit: cover; object-position: top; border: 5px solid white;" />
          <div class="card-body">
            <h4 class="card-title">Laura</h4>
            <p class="card-text">
              Especializada em psicologia orientada por esportes, Laura Duarte começou com o projeto em 2023 e logo após encontrou em Iasmin e Eduarda uma forma de tirar do papel. Tem como propósito, através do site, melhorar a prática de atividades físicas de crianças, jovens e idosos.
            </p>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

    <!-- Como Surgimos -->
    <section class="py-5 bg-light text-dark">
        <div class="container text-center">
            <h2 class="mb-4">Como Surgimos</h2>
            <p>
                O projeto nasceu da união de três amigas apaixonadas por saúde, esporte e bem-estar. 
                Vimos a necessidade de uma plataforma inclusiva para transformar vidas através da atividade física. 
                Assim nasceu o <strong>Mais Vida</strong>.
            </p>
        </div>
    </section>

    <!-- CTA Final -->
    <section class="py-5 bg-success text-white text-center">
        <div class="container">
            <h3>Acesse nossos melhores recursos ou faça parte da equipe Mais Vida!</h3>
            <a href="planos.php" class="btn btn-light m-2">Assinar Agora</a>
            <a href="cadastro.php" class="btn btn-outline-light m-2">Inscrever-se</a>
        </div>
    </section>

</main>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
