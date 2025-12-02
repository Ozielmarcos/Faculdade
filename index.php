<?php 
  $api_key = "c27e7b58955a492f9704fd72737255e6";
  $base_url = "https://image.tmdb.org/t/p/original/";
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Meus Filmes</title>

  <base href="http://localhost/meus-filmes/">

  <link rel="stylesheet" href="css/style.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
 <link rel="shortcut icon" href="imagens/logo-filmes.png" type="image/x-icon">
</head>

<body data-bs-theme="dark">
  <nav class="navbar navbar-expand-lg fixed-top" >
  <div class="container-fluid">
    <a class="navbar-brand" href="home">
      <img class="header-logo" src="imagens/meus-filmes.png" alt="Meus Filmes">
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse right" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="home">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="seriados">Seriados</a>
        </li>
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="filmes">Filmes</a>
        </li>        
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="contato">Contato</a>
        </li>        
      </ul>
    </div>
  </div>
</nav>

<main>
  <?php 
    if(isset($_GET['param'])) {
      $p = explode("/", $_GET["param"]);
    }

    $page = $p[0] ?? 'home';

    $pagina = "paginas/{$page}.php";

    if (file_exists($pagina)) {
      include $pagina;
    } else {
      include "paginas/error.php";
    }
  ?>
</main>

<footer class="footer mb-0">
  <p class="text-center">Desenvolvido por Oziel Marcos</p>
</footer>

<script src="js/bootstrap.bundle.js"></script>
<script src="js/fslightbox.js"></script>

</body>

</html>