<?php
/**
 * Title: Contact — Formulaire réel + Adresses (anti-spam)
 * Slug: cap-eloquence/contact
 * Categories: cap-eloquence
 */
return array(
  'title'      => 'Contact — Formulaire réel + Adresses (anti-spam)',
  'categories' => array('cap-eloquence'),
  'content'    => '
<!-- wp:group {"className":"ce-section","anchor":"contact","layout":{"type":"constrained"}} -->
<div class="wp-block-group ce-section" id="contact">

  <!-- wp:group {"className":"ce-container","layout":{"type":"constrained"}} -->
  <div class="wp-block-group ce-container">

    <!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"22px","left":"22px"}}}} -->
    <div class="wp-block-columns alignwide">

      <!-- wp:column -->
      <div class="wp-block-column">

        <!-- wp:group {"className":"ce-card ce-reveal","style":{"border":{"radius":"26px"},"spacing":{"padding":{"top":"24px","right":"24px","bottom":"24px","left":"24px"}}},"layout":{"type":"constrained"}} -->
        <div class="wp-block-group ce-card ce-reveal" style="border-radius:26px;padding-top:24px;padding-right:24px;padding-bottom:24px;padding-left:24px">

          <!-- wp:heading {"level":2,"style":{"spacing":{"margin":{"top":"0px","bottom":"8px"}}}} -->
          <h2 class="wp-block-heading" style="margin-top:0;margin-bottom:8px">Nous contacter</h2>
          <!-- /wp:heading -->

          <!-- wp:paragraph {"className":"ce-lead","style":{"spacing":{"margin":{"top":"0px","bottom":"14px"}}}} -->
          <p class="ce-lead" style="margin-top:0;margin-bottom:14px">Une question, une envie de rejoindre le club, ou un besoin de coaching ? Écris-nous, on répond vite.</p>
          <!-- /wp:paragraph -->

          <!-- wp:html -->
<div class="ce-contact-form-mount" data-ce-form="1"></div>
<!-- /wp:html -->


        </div>
        <!-- /wp:group -->

      </div>
      <!-- /wp:column -->

      <!-- wp:column -->
      <div class="wp-block-column">

        <!-- wp:group {"className":"ce-card ce-reveal","style":{"border":{"radius":"26px"},"spacing":{"padding":{"top":"24px","right":"24px","bottom":"24px","left":"24px"}}},"layout":{"type":"constrained"}} -->
        <div class="wp-block-group ce-card ce-reveal" style="border-radius:26px;padding-top:24px;padding-right:24px;padding-bottom:24px;padding-left:24px">

          <!-- wp:heading {"level":2,"style":{"spacing":{"margin":{"top":"0px","bottom":"10px"}}}} -->
          <h2 class="wp-block-heading" style="margin-top:0;margin-bottom:10px">Coordonnées</h2>
          <!-- /wp:heading -->

          <!-- wp:paragraph -->
          <p><strong>📩 Email :</strong> contact@cap-eloquence.com</p>
          <!-- /wp:paragraph -->

          <!-- wp:paragraph -->
          <p><strong>📍 Lieux :</strong> Paris & Lyon (sessions en soirée, événements réguliers)</p>
          <!-- /wp:paragraph -->

          <!-- wp:separator {"style":{"spacing":{"margin":{"top":"14px","bottom":"14px"}}}} -->
          <hr class="wp-block-separator has-alpha-channel-opacity" style="margin-top:14px;margin-bottom:14px"/>
          <!-- /wp:separator -->

          <!-- wp:paragraph -->
          <p><strong>🕒 Horaires :</strong><br/>Lun–Ven : 18h–21h<br/>Mar–Jeu : 17h–20h</p>
          <!-- /wp:paragraph -->

          <!-- wp:spacer {"height":"10px"} /-->

          <!-- wp:buttons {"layout":{"type":"flex","justifyContent":"left"}} -->
          <div class="wp-block-buttons">
            <!-- wp:button {"className":"ce-btn ce-btn--ghost"} -->
            <div class="wp-block-button ce-btn ce-btn--ghost"><a class="wp-block-button__link wp-element-button" href="#faq">Voir la FAQ</a></div>
            <!-- /wp:button -->
          </div>
          <!-- /wp:buttons -->

        </div>
        <!-- /wp:group -->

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
