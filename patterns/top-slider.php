<?php
/**
 * Title: Top Slider — Accueil (Full Screen)
 * Slug: cap-eloquence/top-slider
 * Categories: cap-eloquence
 * Description: Grand slider plein écran avec titre + flèches + dots + autoplay.
 */

$base = get_template_directory_uri() . '/assets/img/';

$images = array(
  'banière.png',
  'groupe2.png',
  'img-20251101-wa0257-E499l8IGHFS4P78c.png',
  'img-20251101-wa0568-FM2oow33kOiOmAc7.png',
  'img-20251101-wa0652-KVdPfovt7TLMjA3g.png',
  'img-20251101-wa0750-XY0gnaDMDYY7i6Xu.png',
  'photo-1571645163064-77faa9676a46.png',
  'photo-1672563164235-f4e523ed3b1b.png',
  '20240312_174416_0000-BHtbEWQcAHlirAVt.png',
  '20250906_225031-Lu7Kh99oOmIVCbms.png',
  '20251126_121818-d3ArYZLq9TztvW3i.png',
);

$slides_html = '';
foreach ($images as $i => $file) {
  $src = esc_url($base . $file);
  $active = $i === 0 ? ' is-active' : '';
  $slides_html .= '
    <div class="ce-slide' . $active . '">
      <img src="' . $src . '" alt="" loading="' . ($i === 0 ? 'eager' : 'lazy') . '">
    </div>
  ';
}

return array(
  'title'      => 'Top Slider — Accueil (Full Screen)',
  'categories' => array('cap-eloquence'),
  'content'    => '
<!-- wp:group {"align":"full","className":"ce-top-slider-section","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull ce-top-slider-section">

  <div class="ce-top-slider" data-autoplay="true" data-interval="2800" aria-label="Slider d\'accueil">

    <div class="ce-slides">
      ' . $slides_html . '
    </div>

    <!-- ✅ TITRE (magnifique mais pas flood) -->
    <div class="ce-top-slider-overlay">
      <div class="ce-top-slider-titlewrap">
        <div class="ce-top-slider-kicker">✨ Cap Éloquence</div>
        <h1 class="ce-top-slider-title">Le pouvoir calme de la parole</h1>
        <p class="ce-top-slider-sub">Art oratoire • Leadership • Impact</p>
      </div>
    </div>

    <!-- flèches -->
    <button class="ce-slider-btn ce-prev" type="button" aria-label="Photo précédente">‹</button>
    <button class="ce-slider-btn ce-next" type="button" aria-label="Photo suivante">›</button>

    <!-- dots -->
    <div class="ce-slider-dots" aria-hidden="true"></div>

  </div>

</div>
<!-- /wp:group -->
',
);
