<?php
/**
 * Title: Hero — Cap Éloquence (Accueil premium)
 * Slug: cap-eloquence/hero-cap
 * Categories: cap-eloquence
 * Description: Hero accueil premium : titres + CTA + preuves + grande photo pleine largeur (texte minimal dessus).
 */
$img = esc_url( get_template_directory_uri() . '/assets/img/banière.png' );

return array(
  'title'      => 'Hero — Cap Éloquence (Accueil premium)',
  'categories' => array( 'cap-eloquence' ),
  'content'    => '
<!-- wp:group {"align":"full","className":"ce-hero-full","anchor":"rejoindre","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull ce-hero-full">

  <!-- wp:group {"className":"ce-container ce-hero-inner","layout":{"type":"constrained"}} -->
  <div class="wp-block-group ce-container ce-hero-inner">

    <!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"18px","left":"18px"}}}} -->
    <div class="wp-block-columns alignwide">

      <!-- wp:column {"width":"52%"} -->
      <div class="wp-block-column" style="flex-basis:52%">

        <!-- wp:group {"className":"ce-pill ce-reveal","layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
        <div class="wp-block-group ce-pill ce-reveal">
          <span class="ce-badge-dot"></span>
          <p style="margin:0;">🎙️ Art oratoire • 🤝 Communauté • 🚀 Leadership</p>
        </div>
        <!-- /wp:group -->

        <!-- wp:heading {"level":1,"className":"ce-title-gradient ce-reveal","style":{"spacing":{"margin":{"top":"18px","bottom":"10px"}}}} -->
        <h1 class="wp-block-heading ce-title-gradient ce-reveal" style="margin-top:18px;margin-bottom:10px">Cap Éloquence : prendre la parole, prendre sa place.</h1>
        <!-- /wp:heading -->

        <!-- wp:paragraph {"className":"ce-lead ce-reveal","style":{"spacing":{"margin":{"top":"0px","bottom":"18px"}}}} -->
        <p class="ce-lead ce-reveal" style="margin-top:0;margin-bottom:18px">Un espace premium pour progresser à l’oral : confiance, structure, présence… et une énergie collective qui te tire vers le haut.</p>
        <!-- /wp:paragraph -->

        <!-- wp:group {"className":"ce-hero-bullets ce-reveal","layout":{"type":"constrained"}} -->
        <div class="wp-block-group ce-hero-bullets ce-reveal">
          <!-- wp:list {"className":"ce-hero-list"} -->
          <ul class="ce-hero-list">
            <li>✅ Ateliers interactifs (pratique + feedback)</li>
            <li>✅ Défis d’éloquence & préparation concours</li>
            <li>✅ Coaching pour pitch, entretien, scène</li>
          </ul>
          <!-- /wp:list -->
        </div>
        <!-- /wp:group -->

        <!-- wp:buttons {"layout":{"type":"flex","flexWrap":"wrap"},"style":{"spacing":{"blockGap":"12px"}}} -->
        <div class="wp-block-buttons">
          <!-- wp:button {"className":"ce-btn ce-btn-primary ce-reveal"} -->
          <div class="wp-block-button ce-btn ce-btn-primary ce-reveal"><a class="wp-block-button__link wp-element-button" href="#contact">🚀 Rejoindre la communauté</a></div>
          <!-- /wp:button -->
          <!-- wp:button {"className":"ce-btn ce-reveal"} -->
          <div class="wp-block-button ce-btn ce-reveal"><a class="wp-block-button__link wp-element-button" href="#activites">👀 Découvrir les activités</a></div>
          <!-- /wp:button -->
        </div>
        <!-- /wp:buttons -->

        <!-- wp:spacer {"height":"14px"} /-->

        <!-- wp:columns {"className":"ce-hero-proof","style":{"spacing":{"blockGap":{"top":"12px","left":"12px"}}}} -->
        <div class="wp-block-columns ce-hero-proof">

          <!-- wp:column -->
          <div class="wp-block-column">
            <!-- wp:group {"className":"ce-proof ce-reveal","style":{"border":{"radius":"18px"},"spacing":{"padding":{"top":"14px","right":"14px","bottom":"14px","left":"14px"}}},"layout":{"type":"constrained"}} -->
            <div class="wp-block-group ce-proof ce-reveal" style="border-radius:18px;padding-top:14px;padding-right:14px;padding-bottom:14px;padding-left:14px">
              <!-- wp:paragraph {"style":{"typography":{"fontSize":"22px","fontWeight":"900"},"spacing":{"margin":{"top":"0px","bottom":"4px"}}}} -->
              <p style="margin-top:0;margin-bottom:4px;font-size:22px;font-weight:900">⚡ Méthode</p>
              <!-- /wp:paragraph -->
              <!-- wp:paragraph {"style":{"spacing":{"margin":{"top":"0px","bottom":"0px"}}}} -->
              <p style="margin-top:0;margin-bottom:0px">Structure simple → impact immédiat.</p>
              <!-- /wp:paragraph -->
            </div>
            <!-- /wp:group -->
          </div>
          <!-- /wp:column -->

          <!-- wp:column -->
          <div class="wp-block-column">
            <!-- wp:group {"className":"ce-proof ce-reveal","style":{"border":{"radius":"18px"},"spacing":{"padding":{"top":"14px","right":"14px","bottom":"14px","left":"14px"}}},"layout":{"type":"constrained"}} -->
            <div class="wp-block-group ce-proof ce-reveal" style="border-radius:18px;padding-top:14px;padding-right:14px;padding-bottom:14px;padding-left:14px">
              <!-- wp:paragraph {"style":{"typography":{"fontSize":"22px","fontWeight":"900"},"spacing":{"margin":{"top":"0px","bottom":"4px"}}}} -->
              <p style="margin-top:0;margin-bottom:4px;font-size:22px;font-weight:900">🎯 Progrès</p>
              <!-- /wp:paragraph -->
              <!-- wp:paragraph {"style":{"spacing":{"margin":{"top":"0px","bottom":"0px"}}}} -->
              <p style="margin-top:0;margin-bottom:0px">Feedback clair, séance après séance.</p>
              <!-- /wp:paragraph -->
            </div>
            <!-- /wp:group -->
          </div>
          <!-- /wp:column -->

          <!-- wp:column -->
          <div class="wp-block-column">
            <!-- wp:group {"className":"ce-proof ce-reveal","style":{"border":{"radius":"18px"},"spacing":{"padding":{"top":"14px","right":"14px","bottom":"14px","left":"14px"}}},"layout":{"type":"constrained"}} -->
            <div class="wp-block-group ce-proof ce-reveal" style="border-radius:18px;padding-top:14px;padding-right:14px;padding-bottom:14px;padding-left:14px">
              <!-- wp:paragraph {"style":{"typography":{"fontSize":"22px","fontWeight":"900"},"spacing":{"margin":{"top":"0px","bottom":"4px"}}}} -->
              <p style="margin-top:0;margin-bottom:4px;font-size:22px;font-weight:900">🤝 Esprit</p>
              <!-- /wp:paragraph -->
              <!-- wp:paragraph {"style":{"spacing":{"margin":{"top":"0px","bottom":"0px"}}}} -->
              <p style="margin-top:0;margin-bottom:0px">Bienveillance + exigence (le bon mix).</p>
              <!-- /wp:paragraph -->
            </div>
            <!-- /wp:group -->
          </div>
          <!-- /wp:column -->

        </div>
        <!-- /wp:columns -->

      </div>
      <!-- /wp:column -->

      <!-- wp:column {"width":"48%"} -->
      <div class="wp-block-column" style="flex-basis:48%">

        <!-- ✅ GRANDE PHOTO (vraie photo de page, texte minimal) -->
        <!-- wp:cover {"url":"' . $img . '","dimRatio":22,"overlayColor":"cap-bg","minHeight":720,"minHeightUnit":"px","isDark":true,"align":"wide","className":"ce-hero-photo ce-reveal","style":{"border":{"radius":"28px"}}} -->
        <div class="wp-block-cover alignwide is-dark ce-hero-photo ce-reveal" style="border-radius:28px;min-height:720px">
          <span aria-hidden="true" class="wp-block-cover__background has-cap-bg-background-color has-background-dim-20 has-background-dim"></span>
          <img class="wp-block-cover__image-background" alt="" src="' . $img . '" data-object-fit="cover"/>
          <div class="wp-block-cover__inner-container">

            <!-- wp:group {"className":"ce-hero-photo-tag","layout":{"type":"constrained"}} -->
            <div class="wp-block-group ce-hero-photo-tag">
              <!-- wp:paragraph {"style":{"spacing":{"margin":{"top":"0px","bottom":"6px"}}}} -->
              <p style="margin-top:0;margin-bottom:6px">✨ Cap Éloquence</p>
              <!-- /wp:paragraph -->
              <!-- wp:heading {"level":3,"style":{"spacing":{"margin":{"top":"0px","bottom":"0px"}}}} -->
              <h3 class="wp-block-heading" style="margin-top:0;margin-bottom:0px">Une voix qui marque.</h3>
              <!-- /wp:heading -->
            </div>
            <!-- /wp:group -->

          </div>
        </div>
        <!-- /wp:cover -->

      </div>
      <!-- /wp:column -->

    </div>
    <!-- /wp:columns -->

  </div>
  <!-- /wp:group -->

</div>
<!-- /wp:group -->
',
);
