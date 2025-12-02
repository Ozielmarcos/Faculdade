<div class="container pt-5 pb-5">
  <h2 class="text-center mt-5 mb-4">Exibidos hoje:</h2>

  <div class="row">
    <?php
      $serie_url = "https://api.themoviedb.org/3/tv/";
      $series = file_get_contents($serie_url . "airing_today?api_key={$api_key}&language=pt-BR&page=1&pageSize=8");
      $dados = json_decode($series);

      foreach($dados->results as $serie) {
        ?>
          <div class="col-12 col-md-3 mb-4">
            <a href="movie/<?=$serie->id?>" class="card-link text-center p-0">
              <div class="card h-100 bg-white">
                <img src="<?=$base_url?>/<?= $serie->poster_path ?>" alt="<?php $serie->name ?>" class="img-fluid">
                <p class="title p-3"><strong><?php echo $serie->name ?></strong></p>
              </div>
            </a>
          </div>
          <?php
      }
    ?>
  </div>

  <h2 class="text-center mt-5 mb-4">No ar:</h2>

  <div class="row">
    <?php
      $serie_url = "https://api.themoviedb.org/3/tv/";
      $series = file_get_contents($serie_url . "on_the_air?api_key={$api_key}&language=pt-BR&page=1&pageSize=8");
      $dados = json_decode($series);

      foreach($dados->results as $serie) {
        ?>
          <div class="col-12 col-md-3 mb-4">
            <a href="movie/<?=$serie->id?>" class="card-link text-center p-0">
              <div class="card h-100 bg-white">
                <img src="<?=$base_url?>/<?= $serie->poster_path ?>" alt="<?php $serie->name ?>" class="img-fluid">
                <p class="title p-3"><strong><?php echo $serie->name ?></strong></p>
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
      $serie_url = "https://api.themoviedb.org/3/tv/";
      $series = file_get_contents($serie_url . "popular?api_key={$api_key}&language=pt-BR&page=1&pageSize=8");
      $dados = json_decode($series);

      foreach($dados->results as $serie) {
        ?>
          <div class="col-12 col-md-3 mb-4">
            <a href="movie/<?=$serie->id?>" class="card-link text-center p-0">
              <div class="card h-100 bg-white">
                <img src="<?=$base_url?>/<?= $serie->poster_path ?>" alt="<?php $serie->name ?>" class="img-fluid">
                <p class="title p-3"><strong><?php echo $serie->name ?></strong></p>
              </div>
            </a>
          </div>
          <?php
      }
    ?>
  </div>
</div>