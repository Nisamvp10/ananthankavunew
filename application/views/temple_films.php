<?php
if (empty($films)) return;
$filmEscape = static function($value){return htmlspecialchars($value,ENT_QUOTES,'UTF-8');};
?>
<section class="temple-films" aria-labelledby="films-heading">
<h2 id="films-heading">Videos from Ananthankavu</h2>
<div class="film-rail" id="temple-videos">
<?php foreach ($films as $number=>$film):
    $isVideo = Temple_video_model::videoId($film['url']) !== null;
    $cover = is_file(FCPATH.$film['cover']) ? $film['cover'] : 'images/temple0.webp';
?>
<a class="film" <?=$isVideo?'data-video aria-haspopup="dialog"':''?> href="<?=$filmEscape($film['url'])?>" target="_blank" rel="noopener noreferrer">
<img loading="lazy" src="<?=$root.$filmEscape($cover)?>" alt="">
<span class="film-tag"><?=$isVideo?'Video':'Community'?></span>
<span class="film-info"><span class="film-name"><small><?=sprintf('%02d',$number+1)?></small><span><?=$filmEscape($film['title'])?></span></span>
<span class="film-action"><?=$isVideo?'Play video':'Visit Ananthankavu on Facebook'?></span><span class="film-icon" aria-hidden="true"><?=$isVideo?'▶':'↗'?></span></span>
</a>
<?php endforeach ?>
</div>
<div class="film-controls" hidden>
<output aria-live="polite"></output>
<button type="button" aria-controls="temple-videos">Prev</button>
<button type="button" aria-controls="temple-videos">Next</button>
</div>
<dialog class="film-player" aria-labelledby="film-title">
<h3 id="film-title"></h3><button type="button" aria-label="Close video" class="film-close">×</button>
<div class="film-screen"></div>
<a target="_blank" rel="noopener noreferrer">Watch on Facebook ↗</a>
</dialog>
</section>
