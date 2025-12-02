<?php
  $id = $p[1] ?? NULL;
  $url = "https://api.themoviedb.org/3/tv/{$id}?api_key={$api_key}&language=pt-BR";
  $videos_url = "https://api.themoviedb.org/3/tv/{$id}/videos?api_key={$api_key}&language=pt-BR";

  $dados = file_get_contents($url);
  $series = json_decode($dados);

  $dados_v = file_get_contents($videos_url);
  $videos = json_decode($dados_v);

  $back_img = $base_url . $series->backdrop_path;
  $poster = $base_url . $series->poster_path;
?>

<div class="banner-film pt-5" style="background: url(<?=$back_img?>) center top">
  <div class="container pt-5">
    <div class="row align-itens-center">
      <div class="col-12 col-md-3">
        <img src="<?=$poster?>" alt="<?=$series->name?>" class="img-fluid movie-detail-img">
      </div>
      <div class="col-12 col-md-9 text-white overview">
        <h1 class="pb-0 mb-0"><?=$series->name?></h1>
        <?php 
          foreach($series->genres as $genre) {
            ?>
              <span class="badge text-bg-danger mt-0"><?=$genre->name?></span>
            <?php
          } 
        ?>
        <p class="lead m-0"><strong>Lançamento:</strong> <?php
          $data_obj = new DateTime($series->first_air_date);
          echo $data_obj->format('d/m/Y');
          ?>
        </p>
        <p class="lead m-0"><strong>Temporadas:</strong> <?= $series->number_of_seasons?></p>
        <p class="lead m-0"><strong>Total de episódios:</strong> <?= $series->number_of_episodes?></p>
        <p class="lead m-0"><strong>Ùltimo episódio lançado:</strong> <?= $series->last_episode_to_air->name?> 
          , em <?php
            $ep_data = new DateTime($series->last_episode_to_air->air_date);
            echo $ep_data->format('d/m/Y');
          ?>
        </p>
        <p class="lead mt-4"><strong><?=$series->overview?></strong></p>
        
      </div>
    </div>
  </div>

  <?php 
    $trailers = [];
    $yt_url = 'https://www.youtube.com/embed/';
    $item_counter = 0; // Contador para controlar o item 'active'

    if (!empty($videos->results)) {
        $trailers = array_filter($videos->results, fn($video) => $video->type === "Trailer");
    }
  ?>

  <div class="pt-5 mt-5 pb-5">
    <h2 class='text-center pb-4'>Trailers:</h2>
    
    <?php if (empty($trailers)): ?>
        <p class="text-center">Nenhum trailer encontrado.</p>
    <?php else: ?>
        
      <div id="trailerCarousel" class="carousel slide w-75 mx-auto">
        <div class="carousel-inner">
                
          <?php foreach ($trailers as $trailer): 
            $active_class = ($item_counter === 0) ? 'active' : '';
            $item_counter++; 
                  
            $url_video = $yt_url . $trailer->key;
          ?>
                
          <div class="carousel-item <?= $active_class ?>">
            <div class="d-flex justify-content-center">
                <iframe 
                    width="800" 
                    height="450" 
                    src="<?= $url_video ?>" 
                    style="border-radius: 10px;"
                    frameborder="0" 
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                    allowfullscreen>
                </iframe> 
            </div>
          </div>
                    
          <?php endforeach; ?>
                
        </div>
        
        <button class="carousel-control-prev" type="button" data-bs-target="#trailerCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Anterior</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#trailerCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Próximo</span>
        </button>
      </div>
    <?php endif; ?>
  </div>
</div>