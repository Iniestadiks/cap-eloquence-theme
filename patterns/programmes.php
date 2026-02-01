<?php
/**
 * Title: Programmes — 3 offres (premium)
 * Slug: cap-eloquence/programmes
 * Categories: cap-eloquence
 * Description: 3 offres premium + badge populaire + comparatif + CTA.
 */
return array(
  'title'      => 'Programmes — 3 offres (premium)',
  'categories' => array('cap-eloquence'),
  'content'    => '
<!-- wp:group {"className":"ce-section","anchor":"programmes","layout":{"type":"constrained"}} -->
<div class="wp-block-group ce-section" id="programmes">

  <!-- wp:group {"className":"ce-container","layout":{"type":"constrained"}} -->
  <div class="wp-block-group ce-container">

    <!-- wp:group {"align":"wide","className":"ce-card ce-reveal ce-programmes-head","style":{"border":{"radius":"26px"},"spacing":{"padding":{"top":"26px","right":"26px","bottom":"26px","left":"26px"}}},"layout":{"type":"constrained"}} -->
    <div class="wp-block-group alignwide ce-card ce-reveal ce-programmes-head" style="border-radius:26px;padding-top:26px;padding-right:26px;padding-bottom:26px;padding-left:26px">

      <!-- wp:paragraph {"className":"ce-pill ce-reveal","style":{"spacing":{"margin":{"top":"0px","bottom":"12px"}}}} -->
      <p class="ce-pill ce-reveal" style="margin-top:0;margin-bottom:12px">💎 Programmes • Progression • Résultats</p>
      <!-- /wp:paragraph -->

      <!-- wp:heading {"level":2,"className":"ce-title-gradient","style":{"spacing":{"margin":{"top":"0px","bottom":"10px"}}}} -->
      <h2 class="wp-block-heading ce-title-gradient" style="margin-top:0;margin-bottom:10px">Nos Programmes</h2>
      <!-- /wp:heading -->

      <!-- wp:paragraph {"className":"ce-lead","style":{"spacing":{"margin":{"top":"0px","bottom":"0px"}}}} -->
      <p class="ce-lead" style="margin-top:0;margin-bottom:0">Trois formats, une même promesse : <strong>une parole plus solide</strong>, une présence plus calme, et un impact qui se voit. Choisis selon ton rythme — on t’accompagne avec méthode.</p>
      <!-- /wp:paragraph -->

    </div>
    <!-- /wp:group -->

    <!-- wp:spacer {"height":"18px"} /-->

    <!-- wp:columns {"align":"wide","className":"ce-programmes-grid","style":{"spacing":{"blockGap":{"top":"18px","left":"18px"}}}} -->
    <div class="wp-block-columns alignwide ce-programmes-grid">

      <!-- ================== OFFRE 1 ================== -->
      <!-- wp:column -->
      <div class="wp-block-column">

        <!-- wp:group {"className":"ce-card ce-reveal ce-offer","style":{"border":{"radius":"26px"},"spacing":{"padding":{"top":"24px","right":"24px","bottom":"24px","left":"24px"}}},"layout":{"type":"constrained"}} -->
        <div class="wp-block-group ce-card ce-reveal ce-offer" style="border-radius:26px;padding-top:24px;padding-right:24px;padding-bottom:24px;padding-left:24px">

          <!-- wp:paragraph {"className":"ce-offer-kicker","style":{"spacing":{"margin":{"top":"0px","bottom":"10px"}}}} -->
          <p class="ce-offer-kicker" style="margin-top:0;margin-bottom:10px">📅 Format collectif</p>
          <!-- /wp:paragraph -->

          <!-- wp:heading {"level":3,"style":{"spacing":{"margin":{"top":"0px","bottom":"10px"}}}} -->
          <h3 class="wp-block-heading" style="margin-top:0;margin-bottom:10px">Atelier Mensuel</h3>
          <!-- /wp:heading -->

          <!-- wp:paragraph {"className":"ce-offer-desc","style":{"spacing":{"margin":{"top":"0px","bottom":"14px"}}}} -->
          <p class="ce-offer-desc" style="margin-top:0;margin-bottom:14px">Idéal pour démarrer, prendre confiance, et ancrer les bases (voix, structure, présence).</p>
          <!-- /wp:paragraph -->

          <!-- wp:group {"className":"ce-offer-price","layout":{"type":"flex","justifyContent":"space-between","verticalAlignment":"center"}} -->
          <div class="wp-block-group ce-offer-price">
            <p class="ce-price"><strong>30 €</strong></p>
            <p class="ce-price-note">/ atelier</p>
          </div>
          <!-- /wp:group -->

          <!-- wp:separator {"opacity":"css"} -->
          <hr class="wp-block-separator has-css-opacity"/>
          <!-- /wp:separator -->

          <!-- wp:list {"className":"ce-offer-list"} -->
          <ul class="ce-offer-list">
            <li>Échauffement voix & respiration</li>
            <li>Exercices guidés + retours clairs</li>
            <li>Défi simple pour la semaine</li>
            <li>Ambiance bienveillante et exigeante</li>
          </ul>
          <!-- /wp:list -->

          <!-- wp:buttons {"layout":{"type":"flex","flexWrap":"wrap"},"style":{"spacing":{"blockGap":"10px"}}} -->
          <div class="wp-block-buttons">
            <!-- wp:button {"className":"ce-btn ce-btn--primary"} -->
            <div class="wp-block-button ce-btn ce-btn--primary"><a class="wp-block-button__link wp-element-button" href="#contact">S’inscrire</a></div>
            <!-- /wp:button -->
            <!-- wp:button {"className":"ce-btn ce-btn--ghost"} -->
            <div class="wp-block-button ce-btn ce-btn--ghost"><a class="wp-block-button__link wp-element-button" href="#faq">Questions ?</a></div>
            <!-- /wp:button -->
          </div>
          <!-- /wp:buttons -->

        </div>
        <!-- /wp:group -->

      </div>
      <!-- /wp:column -->

      <!-- ================== OFFRE 2 (POPULAIRE) ================== -->
      <!-- wp:column -->
      <div class="wp-block-column">

        <!-- wp:group {"className":"ce-card ce-reveal ce-offer ce-offer--featured","style":{"border":{"radius":"26px"},"spacing":{"padding":{"top":"24px","right":"24px","bottom":"24px","left":"24px"}}},"layout":{"type":"constrained"}} -->
        <div class="wp-block-group ce-card ce-reveal ce-offer ce-offer--featured" style="border-radius:26px;padding-top:24px;padding-right:24px;padding-bottom:24px;padding-left:24px">

          <!-- badge -->
          <!-- wp:group {"className":"ce-offer-badge","layout":{"type":"constrained"}} -->
          <div class="wp-block-group ce-offer-badge"><p>⭐ Le plus choisi</p></div>
          <!-- /wp:group -->

          <!-- wp:paragraph {"className":"ce-offer-kicker","style":{"spacing":{"margin":{"top":"0px","bottom":"10px"}}}} -->
          <p class="ce-offer-kicker" style="margin-top:0;margin-bottom:10px">🚀 Progression accélérée</p>
          <!-- /wp:paragraph -->

          <!-- wp:heading {"level":3,"style":{"spacing":{"margin":{"top":"0px","bottom":"10px"}}}} -->
          <h3 class="wp-block-heading" style="margin-top:0;margin-bottom:10px">Formation Avancée</h3>
          <!-- /wp:heading -->

          <!-- wp:paragraph {"className":"ce-offer-desc","style":{"spacing":{"margin":{"top":"0px","bottom":"14px"}}}} -->
          <p class="ce-offer-desc" style="margin-top:0;margin-bottom:14px">Pour structurer tes idées, maîtriser ton message et tenir la scène avec une présence plus forte.</p>
          <!-- /wp:paragraph -->

          <!-- wp:group {"className":"ce-offer-price","layout":{"type":"flex","justifyContent":"space-between","verticalAlignment":"center"}} -->
          <div class="wp-block-group ce-offer-price">
            <p class="ce-price"><strong>75 €</strong></p>
            <p class="ce-price-note">/ session</p>
          </div>
          <!-- /wp:group -->

          <!-- wp:separator {"opacity":"css"} -->
          <hr class="wp-block-separator has-css-opacity"/>
          <!-- /wp:separator -->

          <!-- wp:list {"className":"ce-offer-list"} -->
          <ul class="ce-offer-list">
            <li>Techniques pro : structure, rythme, accroche</li>
            <li>Argumentation + storytelling (impact)</li>
            <li>Correction des tics, posture, regard</li>
            <li>Plan de progression + objectifs clairs</li>
          </ul>
          <!-- /wp:list -->

          <!-- wp:buttons {"layout":{"type":"flex","flexWrap":"wrap"},"style":{"spacing":{"blockGap":"10px"}}} -->
          <div class="wp-block-buttons">
            <!-- wp:button {"className":"ce-btn ce-btn--primary"} -->
            <div class="wp-block-button ce-btn ce-btn--primary"><a class="wp-block-button__link wp-element-button" href="#contact">Je veux progresser</a></div>
            <!-- /wp:button -->
            <!-- wp:button {"className":"ce-btn ce-btn--ghost"} -->
            <div class="wp-block-button ce-btn ce-btn--ghost"><a class="wp-block-button__link wp-element-button" href="#activites">Voir les activités</a></div>
            <!-- /wp:button -->
          </div>
          <!-- /wp:buttons -->

        </div>
        <!-- /wp:group -->

      </div>
      <!-- /wp:column -->

      <!-- ================== OFFRE 3 ================== -->
      <!-- wp:column -->
      <div class="wp-block-column">

        <!-- wp:group {"className":"ce-card ce-reveal ce-offer","style":{"border":{"radius":"26px"},"spacing":{"padding":{"top":"24px","right":"24px","bottom":"24px","left":"24px"}}},"layout":{"type":"constrained"}} -->
        <div class="wp-block-group ce-card ce-reveal ce-offer" style="border-radius:26px;padding-top:24px;padding-right:24px;padding-bottom:24px;padding-left:24px">

          <!-- wp:paragraph {"className":"ce-offer-kicker","style":{"spacing":{"margin":{"top":"0px","bottom":"10px"}}}} -->
          <p class="ce-offer-kicker" style="margin-top:0;margin-bottom:10px">🎯 Sur-mesure</p>
          <!-- /wp:paragraph -->

          <!-- wp:heading {"level":3,"style":{"spacing":{"margin":{"top":"0px","bottom":"10px"}}}} -->
          <h3 class="wp-block-heading" style="margin-top:0;margin-bottom:10px">Coaching Privé</h3>
          <!-- /wp:heading -->

          <!-- wp:paragraph {"className":"ce-offer-desc","style":{"spacing":{"margin":{"top":"0px","bottom":"14px"}}}} -->
          <p class="ce-offer-desc" style="margin-top:0;margin-bottom:14px">Pitch, entretien, prise de parole pro : on identifie tes blocages et on construit une stratégie adaptée à toi.</p>
          <!-- /wp:paragraph -->

          <!-- wp:group {"className":"ce-offer-price","layout":{"type":"flex","justifyContent":"space-between","verticalAlignment":"center"}} -->
          <div class="wp-block-group ce-offer-price">
            <p class="ce-price"><strong>120 €</strong></p>
            <p class="ce-price-note">/ séance</p>
          </div>
          <!-- /wp:group -->

          <!-- wp:separator {"opacity":"css"} -->
          <hr class="wp-block-separator has-css-opacity"/>
          <!-- /wp:separator -->

          <!-- wp:list {"className":"ce-offer-list"} -->
          <ul class="ce-offer-list">
            <li>Diagnostic + plan de progression</li>
            <li>Exercices ciblés (voix, stress, posture)</li>
            <li>Simulation (pitch, jury, Q/R)</li>
            <li>Suivi clair et priorités concrètes</li>
          </ul>
          <!-- /wp:list -->

          <!-- wp:buttons {"layout":{"type":"flex","flexWrap":"wrap"},"style":{"spacing":{"blockGap":"10px"}}} -->
          <div class="wp-block-buttons">
            <!-- wp:button {"className":"ce-btn ce-btn--primary"} -->
            <div class="wp-block-button ce-btn ce-btn--primary"><a class="wp-block-button__link wp-element-button" href="#contact">Réserver</a></div>
            <!-- /wp:button -->
            <!-- wp:button {"className":"ce-btn ce-btn--ghost"} -->
            <div class="wp-block-button ce-btn ce-btn--ghost"><a class="wp-block-button__link wp-element-button" href="#mission">Notre mission</a></div>
            <!-- /wp:button -->
          </div>
          <!-- /wp:buttons -->

        </div>
        <!-- /wp:group -->

      </div>
      <!-- /wp:column -->

    </div>
    <!-- /wp:columns -->

    <!-- wp:spacer {"height":"18px"} /-->

    <!-- wp:columns {"align":"wide","className":"ce-programmes-foot","style":{"spacing":{"blockGap":{"top":"18px","left":"18px"}}}} -->
    <div class="wp-block-columns alignwide ce-programmes-foot">

      <!-- wp:column {"width":"58%"} -->
      <div class="wp-block-column" style="flex-basis:58%">
        <!-- wp:group {"className":"ce-card ce-reveal ce-programmes-help","style":{"border":{"radius":"26px"},"spacing":{"padding":{"top":"22px","right":"22px","bottom":"22px","left":"22px"}}},"layout":{"type":"constrained"}} -->
        <div class="wp-block-group ce-card ce-reveal ce-programmes-help" style="border-radius:26px;padding:22px">
          <!-- wp:heading {"level":3,"style":{"spacing":{"margin":{"top":"0px","bottom":"10px"}}}} -->
          <h3 class="wp-block-heading" style="margin-top:0;margin-bottom:10px">Tu hésites ? Voilà comment choisir</h3>
          <!-- /wp:heading -->
          <!-- wp:list -->
          <ul>
            <li><strong>Tu débutes</strong> → Atelier Mensuel (bases + confiance).</li>
            <li><strong>Tu veux passer un cap</strong> → Formation Avancée (structure + impact).</li>
            <li><strong>Tu as un enjeu précis</strong> → Coaching Privé (sur-mesure).</li>
          </ul>
          <!-- /wp:list -->
          <!-- wp:paragraph {"style":{"spacing":{"margin":{"top":"10px","bottom":"0px"}}}} -->
          <p style="margin-top:10px;margin-bottom:0"><strong>Objectif :</strong> que tu ressortes avec une méthode claire — pas juste de la motivation.</p>
          <!-- /wp:paragraph -->
        </div>
        <!-- /wp:group -->
      </div>
      <!-- /wp:column -->

      <!-- wp:column {"width":"42%"} -->
      <div class="wp-block-column" style="flex-basis:42%">
        <!-- wp:group {"className":"ce-card ce-reveal ce-programmes-note","style":{"border":{"radius":"26px"},"spacing":{"padding":{"top":"22px","right":"22px","bottom":"22px","left":"22px"}}},"layout":{"type":"constrained"}} -->
        <div class="wp-block-group ce-card ce-reveal ce-programmes-note" style="border-radius:26px;padding:22px">
          <!-- wp:heading {"level":3,"style":{"spacing":{"margin":{"top":"0px","bottom":"10px"}}}} -->
          <h3 class="wp-block-heading" style="margin-top:0;margin-bottom:10px">Engagement & cadre</h3>
          <!-- /wp:heading -->
          <!-- wp:list -->
          <ul>
            <li><strong>Clarté</strong> : objectifs définis dès le début</li>
            <li><strong>Feedback</strong> : précis, utile, actionnable</li>
            <li><strong>Régularité</strong> : progression visible</li>
          </ul>
          <!-- /wp:list -->
          <!-- wp:separator {"opacity":"css"} -->
          <hr class="wp-block-separator has-css-opacity"/>
          <!-- /wp:separator -->
          <!-- wp:paragraph {"style":{"spacing":{"margin":{"top":"0px","bottom":"0px"}}}} -->
          <p style="margin-top:0;margin-bottom:0">💬 Une question avant de commencer ? <a href="#contact">Écris-nous</a>, on t’oriente.</p>
          <!-- /wp:paragraph -->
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
