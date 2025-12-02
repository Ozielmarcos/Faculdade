<div class="container pt-5 pb-5">
  
  <h1 class="text-center mt-5 mb-5">Filmes em Destaque:</h1>

  <div class="row">
    <?php 
      $filmes = "https://api.themoviedb.org/3/movie/now_playing?language=pt-BR&page=1&api_key={$api_key}";
      $dados_filmes = file_get_contents($filmes);
      $dados_filmes = json_decode($dados_filmes);
      
      foreach($dados_filmes->results as $film) {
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
  
  <h2 class="text-center mt-5 mb-5">Séries em Destaque:</h2>
  
  <div class="row">
    <?php 
      $series = "https://api.themoviedb.org/3/tv/top_rated?language=en-US&page=1&api_key={$api_key}";
      $dados_series = file_get_contents($series);
      $dados_series = json_decode($dados_series);
      
      foreach($dados_series->results as $serie) {
        ?>
          <div class="col-12 col-md-3 mb-4">
            <a href="series/<?=$serie->id?>" class="card-link text-center">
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