<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Atividades - Sports</title>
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
        main.container {
          margin-top: 30px;
          margin-bottom: 50px;
        }
        h2 {
          color: var(--cinza-escuro);
          margin-bottom: 25px;
          font-weight: 700;
        }
        .card-subtitle {
          font-weight: 600;
          color: #0d6efd; /* azul bootstrap */
        }
        .card-section {
          min-height: 120px;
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
            <!-- Home agora aponta para inicial.php -->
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

          <!-- Menu Mais NÃO existe aqui -->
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

<!-- Conteúdo da página -->
<main class="container my-5">

  <!-- Seção Corrida -->
  <section id="corrida" class="mb-5">
    <h2 class="mb-4">Corrida</h2>
    <p>
      A corrida é uma das atividades físicas mais populares e acessíveis. Além de melhorar a resistência cardiovascular,
      fortalece os músculos das pernas e auxilia no controle do peso corporal. Pode ser praticada em diferentes ambientes,
      como parques, ruas, pistas de atletismo ou trilhas. No nosso site, você encontra treinos para iniciantes e corredores avançados,
      além de informações sobre eventos e competições locais.
    </p>

    <div class="row g-3">
      <div class="col-md-4">
        <div class="card border-primary card-section">
          <div class="card-body">
            <h5 class="card-subtitle mb-2">Benefícios</h5>
            <p class="card-text">
              Melhora da saúde cardiovascular, perda de peso, redução do estresse.
            </p>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card border-success card-section">
          <div class="card-body">
            <h5 class="card-subtitle mb-2">Equipamento básico</h5>
            <p class="card-text">
              Tênis apropriado para corrida, roupas leves e confortáveis.
            </p>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card border-warning card-section">
          <div class="card-body">
            <h5 class="card-subtitle mb-2">Dicas</h5>
            <p class="card-text">
              Comece devagar, respeite os limites do corpo e aumente gradualmente a intensidade.
            </p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Seção Ciclismo -->
  <section id="ciclismo" class="mb-5">
    <h2 class="mb-4">Ciclismo</h2>
    <p>
      O ciclismo é excelente para quem busca um exercício de baixo impacto nas articulações, ideal para todos os níveis de condicionamento.
      Além de fortalecer as pernas, melhora o equilíbrio, a coordenação motora e o sistema cardiovascular. Pode ser praticado em estradas,
      ciclovias e trilhas, e também é uma forma sustentável de transporte.
    </p>

    <div class="row g-3">
      <div class="col-md-4">
        <div class="card border-primary card-section">
          <div class="card-body">
            <h5 class="card-subtitle mb-2">Benefícios</h5>
            <p class="card-text">
              Melhora da resistência, fortalecimento muscular, saúde mental e redução da poluição.
            </p>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card border-success card-section">
          <div class="card-body">
            <h5 class="card-subtitle mb-2">Equipamento básico</h5>
            <p class="card-text">
              Bicicleta adequada ao terreno, capacete, roupas refletivas para segurança.
            </p>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card border-warning card-section">
          <div class="card-body">
            <h5 class="card-subtitle mb-2">Dicas</h5>
            <p class="card-text">
              Sempre use equipamentos de proteção e respeite as regras de trânsito.
            </p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Seção Vôlei -->
  <section id="volei" class="mb-5">
    <h2 class="mb-4">Vôlei</h2>
    <p>
      O vôlei é um esporte coletivo que estimula a agilidade, reflexos rápidos e trabalho em equipe. Além disso, é uma ótima forma de socialização
      e promoção do bem-estar. Pode ser praticado em quadras cobertas, ao ar livre ou na praia.
    </p>

    <div class="row g-3">
      <div class="col-md-4">
        <div class="card border-primary card-section">
          <div class="card-body">
            <h5 class="card-subtitle mb-2">Benefícios</h5>
            <p class="card-text">
              Melhora da coordenação motora, resistência física e interação social.
            </p>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card border-success card-section">
          <div class="card-body">
            <h5 class="card-subtitle mb-2">Equipamento básico</h5>
            <p class="card-text">
              Bola de vôlei, rede e tênis apropriado para o tipo de quadra.
            </p>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card border-warning card-section">
          <div class="card-body">
            <h5 class="card-subtitle mb-2">Dicas</h5>
            <p class="card-text">
              Aqueça bem antes de jogar e pratique exercícios para evitar lesões.
            </p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Seção Caminhada/Trilha -->
  <section id="caminhada" class="mb-5">
    <h2 class="mb-4">Caminhada / Trilha</h2>
    <p>
      A caminhada é uma atividade simples, acessível e que pode ser adaptada para todos os níveis de condicionamento físico. 
      As trilhas oferecem contato com a natureza, sendo uma forma de exercício que também promove relaxamento mental e redução do estresse.
    </p>

    <div class="row g-3">
      <div class="col-md-4">
        <div class="card border-primary card-section">
          <div class="card-body">
            <h5 class="card-subtitle mb-2">Benefícios</h5>
            <p class="card-text">
              Melhora da saúde cardiovascular, controle do peso e estímulo à saúde mental.
            </p>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card border-success card-section">
          <div class="card-body">
            <h5 class="card-subtitle mb-2">Equipamento básico</h5>
            <p class="card-text">
              Calçado confortável, roupas adequadas ao clima e mochila leve com água e itens essenciais.
            </p>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card border-warning card-section">
          <div class="card-body">
            <h5 class="card-subtitle mb-2">Dicas</h5>
            <p class="card-text">
              Escolha rotas seguras, informe alguém sobre seu percurso e leve sempre um celular para emergências.
            </p>
          </div>
        </div>
      </div>
    </div>
  </section>

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
