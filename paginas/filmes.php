<div class="container pt-5 pb-5">
  <h2 class="text-center mt-5 mb-4">Nos Cinemas:</h2>

  <div class="row">
    <?php
      $movie_url = "https://api.themoviedb.org/3/movie/";
      $cinema = file_get_contents($movie_url . "now_playing?api_key={$api_key}&language=pt-BR&page=1&pageSize=8");
      $dados_cinema = json_decode($cinema);

      foreach($dados_cinema->results as $film) {
        ?>
          <div class="col-12 col-md-3 mb-4">
            <a href="movie/<?=$film->id?>" class="card-link text-center p-0">
              <div class="card h-100 bg-white">
                <img src="<?=$base_url?>/<?= $film->poster_path ?>" alt="<?php $film->title ?>" class="img-fluid">
                <p class="title p-3"><strong><?php echo $film->title ?></strong></p>
              </div>
            </a>
          </div>
          <?php
      }
    ?>
  </div>

  <h2 class="text-center mt-5 mb-4">Mais Populares:</h2>

  <div class="row">
    <?php
      $movie_url = "https://api.themoviedb.org/3/movie/";
      $cinema = file_get_contents($movie_url . "popular?api_key={$api_key}&language=pt-BR&page=1&pageSize=8");
      $dados = json_decode($cinema);

      foreach($dados->results as $film) {
        ?>
          <div class="col-12 col-md-3 mb-4">
            <a href="movie/<?=$film->id?>" class="card-link text-center p-0">
              <div class="card h-100 bg-white">
                <img src="<?=$base_url?>/<?= $film->poster_path ?>" alt="<?php $film->title ?>" class="img-fluid">
                <p class="title p-3"><strong><?php echo $film->title ?></strong></p>
              </div>
            </a>
          </div>
          <?php
      }
    ?>
  </div>

  <h2 class="text-center mt-5 mb-4">Em breve:</h2>

  <div class="row">
    <?php
      $movie_url = "https://api.themoviedb.org/3/movie/";
      $cinema = file_get_contents($movie_url . "upcoming?api_key={$api_key}&language=pt-BR&page=1&pageSize=8");
      $dadosa = json_decode($cinema);

      foreach($dados->results as $film) {
        ?>
          <div class="col-12 col-md-3 mb-4">
            <a href="movie/<?=$film->id?>" class="card-link text-center p-0">
              <div class="card h-100 bg-white">
                <img src="<?=$base_url?>/<?= $film->poster_path ?>" alt="<?php $film->title ?>" class="img-fluid">
                <p class="title p-3"><strong><?php echo $film->title ?></strong></p>
              </div>
            </a>
          </div>
          <?php
      }
    ?>
  </div>
</div>