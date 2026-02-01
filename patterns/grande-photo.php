<?php
/**
 * Title: Grande photo — Immersion (Full + WOW)
 * Slug: cap-eloquence/grande-photo
 * Categories: cap-eloquence
 * Description: Grande bannière immersive full width + stats + barres + CTA.
 */
$img = esc_url( get_template_directory_uri() . '/assets/img/groupe2.png' );

return array(
  'title'      => 'Grande photo — Immersion (Full + WOW)',
  'categories' => array('cap-eloquence'),
  'content'    => '
<!-- wp:group {"align":"full","className":"ce-section ce-immersive","anchor":"grande-photo","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull ce-section ce-immersive">

  <!-- wp:cover {"url":"' . $img . '","dimRatio":58,"overlayColor":"cap-bg","minHeight":700,"minHeightUnit":"px","isDark":true,"align":"full","className":"ce-reveal ce-immersive-cover","style":{"spacing":{"padding":{"top":"72px","right":"22px","bottom":"72px","left":"22px"}}}} -->
  <div class="wp-block-cover alignfull is-dark ce-reveal ce-immersive-cover" style="padding-top:72px;padding-right:22px;padding-bottom:72px;padding-left:22px;min-height:700px">
    <span aria-hidden="true" class="wp-block-cover__background has-cap-bg-background-color has-background-dim-60 has-background-dim"></span>
    <img class="wp-block-cover__image-background" alt="" src="' . $img . '" data-object-fit="cover"/>
    <div class="wp-block-cover__inner-container">

      <!-- wp:group {"align":"wide","className":"ce-card ce-reveal ce-immersive-panel","style":{"border":{"radius":"28px"},"spacing":{"padding":{"top":"34px","right":"34px","bottom":"34px","left":"34px"}}},"layout":{"type":"constrained"}} -->
      <div class="wp-block-group alignwide ce-card ce-reveal ce-immersive-panel" style="border-radius:28px;padding-top:34px;padding-right:34px;padding-bottom:34px;padding-left:34px">

        <!-- wp:paragraph {"className":"ce-pill ce-reveal","style":{"spacing":{"margin":{"top":"0px","bottom":"14px"}}}} -->
        <p class="ce-pill ce-reveal" style="margin-top:0;margin-bottom:14px">✨ Immersion • Impact • Leadership</p>
        <!-- /wp:paragraph -->

        <!-- wp:heading {"level":2,"className":"ce-title-gradient","style":{"spacing":{"margin":{"top":"0px","bottom":"10px"}}}} -->
        <h2 class="wp-block-heading ce-title-gradient" style="margin-top:0;margin-bottom:10px">Une expérience immersive</h2>
        <!-- /wp:heading -->

        <!-- wp:paragraph {"className":"ce-lead","style":{"spacing":{"margin":{"top":"0px","bottom":"14px"}}}} -->
        <p class="ce-lead" style="margin-top:0;margin-bottom:14px">🎤 Présence, impact, maîtrise : on transforme la parole en puissance calme. Ici, on ne “joue” pas à parler. On apprend à convaincre, à inspirer, et à tenir une scène — même quand le stress monte.</p>
        <!-- /wp:paragraph -->

        <!-- wp:separator {"opacity":"css"} -->
        <hr class="wp-block-separator has-css-opacity"/>
        <!-- /wp:separator -->

        <!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"14px","left":"14px"}}}} -->
        <div class="wp-block-columns alignwide">

          <!-- wp:column -->
          <div class="wp-block-column">
            <!-- wp:group {"className":"ce-stat ce-reveal","style":{"border":{"radius":"18px"},"spacing":{"padding":{"top":"16px","right":"16px","bottom":"16px","left":"16px"}}},"layout":{"type":"constrained"}} -->
            <div class="wp-block-group ce-stat ce-reveal" style="border-radius:18px;padding-top:16px;padding-right:16px;padding-bottom:16px;padding-left:16px">
              <!-- wp:paragraph {"style":{"typography":{"fontSize":"30px","fontWeight":"900"},"spacing":{"margin":{"top":"0px","bottom":"6px"}}}} -->
              <p style="margin-top:0;margin-bottom:6px;font-size:30px;font-weight:900">🔥 + Confiance</p>
              <!-- /wp:paragraph -->
              <!-- wp:paragraph {"style":{"spacing":{"margin":{"top":"0px","bottom":"0px"}}}} -->
              <p style="margin-top:0;margin-bottom:0px">Une méthode claire pour parler sans se trahir, avec une voix posée et une intention nette.</p>
              <!-- /wp:paragraph -->
            </div>
            <!-- /wp:group -->
          </div>
          <!-- /wp:column -->

          <!-- wp:column -->
          <div class="wp-block-column">
            <!-- wp:group {"className":"ce-stat ce-reveal","style":{"border":{"radius":"18px"},"spacing":{"padding":{"top":"16px","right":"16px","bottom":"16px","left":"16px"}}},"layout":{"type":"constrained"}} -->
            <div class="wp-block-group ce-stat ce-reveal" style="border-radius:18px;padding-top:16px;padding-right:16px;padding-bottom:16px;padding-left:16px">
              <!-- wp:paragraph {"style":{"typography":{"fontSize":"30px","fontWeight":"900"},"spacing":{"margin":{"top":"0px","bottom":"6px"}}}} -->
              <p style="margin-top:0;margin-bottom:6px;font-size:30px;font-weight:900">⚡ + Impact</p>
              <!-- /wp:paragraph -->
              <!-- wp:paragraph {"style":{"spacing":{"margin":{"top":"0px","bottom":"0px"}}}} -->
              <p style="margin-top:0;margin-bottom:0px">On structure tes idées pour que le public comprenne vite… et retienne longtemps.</p>
              <!-- /wp:paragraph -->
            </div>
            <!-- /wp:group -->
          </div>
          <!-- /wp:column -->

          <!-- wp:column -->
          <div class="wp-block-column">
            <!-- wp:group {"className":"ce-stat ce-reveal","style":{"border":{"radius":"18px"},"spacing":{"padding":{"top":"16px","right":"16px","bottom":"16px","left":"16px"}}},"layout":{"type":"constrained"}} -->
            <div class="wp-block-group ce-stat ce-reveal" style="border-radius:18px;padding-top:16px;padding-right:16px;padding-bottom:16px;padding-left:16px">
              <!-- wp:paragraph {"style":{"typography":{"fontSize":"30px","fontWeight":"900"},"spacing":{"margin":{"top":"0px","bottom":"6px"}}}} -->
              <p style="margin-top:0;margin-bottom:6px;font-size:30px;font-weight:900">🧠 + Maîtrise</p>
              <!-- /wp:paragraph -->
              <!-- wp:paragraph {"style":{"spacing":{"margin":{"top":"0px","bottom":"0px"}}}} -->
              <p style="margin-top:0;margin-bottom:0px">Respiration, posture, rythme : tu gardes le contrôle même quand la pression arrive.</p>
              <!-- /wp:paragraph -->
            </div>
            <!-- /wp:group -->
          </div>
          <!-- /wp:column -->

        </div>
        <!-- /wp:columns -->

        <!-- wp:spacer {"height":"12px"} /-->

        <!-- wp:heading {"level":3,"style":{"spacing":{"margin":{"top":"0px","bottom":"10px"}}}} -->
        <h3 class="wp-block-heading" style="margin-top:0;margin-bottom:10px">📊 Progression visible</h3>
        <!-- /wp:heading -->

        <!-- wp:group {"className":"ce-bars","layout":{"type":"constrained"}} -->
        <div class="wp-block-group ce-bars">

          <!-- wp:group {"className":"ce-bar-row","layout":{"type":"flex","justifyContent":"space-between"}} -->
          <div class="wp-block-group ce-bar-row">
            <!-- wp:paragraph {"style":{"spacing":{"margin":{"top":"0px","bottom":"0px"}}}} -->
            <p style="margin-top:0;margin-bottom:0px"><strong>🎙️ Voix</strong></p>
            <!-- /wp:paragraph -->
            <!-- wp:group {"className":"ce-bar","layout":{"type":"constrained"}} -->
            <div class="wp-block-group ce-bar"><span class="ce-bar-fill ce-bar-80"></span></div>
            <!-- /wp:group -->
          </div>
          <!-- /wp:group -->

          <!-- wp:group {"className":"ce-bar-row","layout":{"type":"flex","justifyContent":"space-between"}} -->
          <div class="wp-block-group ce-bar-row">
            <!-- wp:paragraph {"style":{"spacing":{"margin":{"top":"0px","bottom":"0px"}}}} -->
            <p style="margin-top:0;margin-bottom:0px"><strong>🧩 Structure</strong></p>
            <!-- /wp:paragraph -->
            <!-- wp:group {"className":"ce-bar","layout":{"type":"constrained"}} -->
            <div class="wp-block-group ce-bar"><span class="ce-bar-fill ce-bar-65"></span></div>
            <!-- /wp:group -->
          </div>
          <!-- /wp:group -->

          <!-- wp:group {"className":"ce-bar-row","layout":{"type":"flex","justifyContent":"space-between"}} -->
          <div class="wp-block-group ce-bar-row">
            <!-- wp:paragraph {"style":{"spacing":{"margin":{"top":"0px","bottom":"0px"}}}} -->
            <p style="margin-top:0;margin-bottom:0px"><strong>🎭 Scène</strong></p>
            <!-- /wp:paragraph -->
            <!-- wp:group {"className":"ce-bar","layout":{"type":"constrained"}} -->
            <div class="wp-block-group ce-bar"><span class="ce-bar-fill ce-bar-50"></span></div>
            <!-- /wp:group -->
          </div>
          <!-- /wp:group -->

        </div>
        <!-- /wp:group -->

        <!-- wp:spacer {"height":"18px"} /-->

        <!-- wp:buttons {"layout":{"type":"flex","flexWrap":"wrap"},"style":{"spacing":{"blockGap":"12px"}}} -->
        <div class="wp-block-buttons">
          <!-- wp:button {"className":"ce-btn ce-btn--primary"} -->
          <div class="wp-block-button ce-btn ce-btn--primary"><a class="wp-block-button__link wp-element-button" href="#contact">🚀 Réserver une séance découverte</a></div>
          <!-- /wp:button -->
          <!-- wp:button {"className":"ce-btn ce-btn--ghost"} -->
          <div class="wp-block-button ce-btn ce-btn--ghost"><a class="wp-block-button__link wp-element-button" href="#activites">👀 Voir les activités</a></div>
          <!-- /wp:button -->
        </div>
        <!-- /wp:buttons -->

      </div>
      <!-- /wp:group -->

    </div>
  </div>
  <!-- /wp:cover -->

</div>
<!-- /wp:group -->
',
);
