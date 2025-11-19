<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Assistências - Sports</title>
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

        .section-title {
          font-weight: 700;
          margin-bottom: 30px;
        }

        .assist-card {
          background-color: #ffffff;
          border-radius: 10px;
          padding: 20px;
          box-shadow: 0 4px 10px rgba(0,0,0,0.08);
          height: 100%;
        }

        .assist-icon {
          font-size: 2.5rem;
          margin-bottom: 10px;
        }

        .assist-card h4 {
          margin-bottom: 10px;
          font-weight: 600;
          color: var(--cinza-escuro);
        }

        .assist-card p {
          margin-bottom: 0;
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
  
          <!-- Home -> inicial.php -->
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
          <li class="nav-item"><a class="nav-link active" href="assistencias.php">Assistências</a></li>
          <li class="nav-item"><a class="nav-link" href="planos.php">Planos</a></li>

          <!-- Menu “Mais” NÃO aparece aqui -->
        </ul>
  
        <!-- Busca e Ações -->
        <form class="d-flex me-3" role="search">
          <input class="form-control form-control-dark text-bg-dark" type="search" placeholder="Buscar...">
        </form>
  
        <button class="btn btn-outline-light me-2" onclick="window.location.href='login.php'">Login</button>
        <button class="btn btn-warning" onclick="window.location.href='cadastro.php'">Cadastrar-se</button>
      </div>
    </nav>
</header>

<!-- CONTEÚDO DA PÁGINA -->
<main class="py-5">
  <div class="container">
    <h2 class="text-center section-title text-success">Assistências Disponíveis</h2>

    <div class="row g-4">
      <!-- Nutrição -->
      <div class="col-md-4">
        <div class="assist-card text-center">
          <div class="assist-icon">🥗</div>
          <h4>Nutrição</h4>
          <p>
            Orientação nutricional para melhorar a alimentação, desempenho físico
            e qualidade de vida, respeitando suas necessidades e objetivos.
          </p>
        </div>
      </div>

      <!-- Psicologia Esportiva -->
      <div class="col-md-4">
        <div class="assist-card text-center">
          <div class="assist-icon">🧠</div>
          <h4>Psicologia Esportiva</h4>
          <p>
            Suporte emocional e motivacional para lidar com ansiedade, foco,
            autoconfiança e preparo mental antes e depois das atividades.
          </p>
        </div>
      </div>

      <!-- Fisioterapia -->
      <div class="col-md-4">
        <div class="assist-card text-center">
          <div class="assist-icon">💪</div>
          <h4>Fisioterapia</h4>
          <p>
            Prevenção e reabilitação de lesões, com acompanhamento especializado
            para retorno seguro às atividades físicas.
          </p>
        </div>
      </div>
    </div>

    <div class="row g-4 mt-4">
      <!-- Educação Física / Personal -->
      <div class="col-md-4">
        <div class="assist-card text-center">
          <div class="assist-icon">🏃</div>
          <h4>Orientação Física</h4>
          <p>
            Treinos personalizados com profissionais de Educação Física para
            diferentes níveis: iniciante, intermediário e avançado.
          </p>
        </div>
      </div>

      <!-- Avaliação Física -->
      <div class="col-md-4">
        <div class="assist-card text-center">
          <div class="assist-icon">📊</div>
          <h4>Avaliação Física</h4>
          <p>
            Avaliações periódicas para acompanhar evolução, composição corporal
            e desempenho, ajustando os treinos conforme os resultados.
          </p>
        </div>
      </div>

      <!-- Suporte Online -->
      <div class="col-md-4">
        <div class="assist-card text-center">
          <div class="assist-icon">📱</div>
          <h4>Suporte Online</h4>
          <p>
            Acompanhamento por canais digitais para tirar dúvidas, revisar
            treinos e manter a motivação no dia a dia.
          </p>
        </div>
      </div>
    </div>
  </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
