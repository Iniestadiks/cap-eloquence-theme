<?php
/**
 * Title: FAQ — Questions fréquentes (WOW)
 * Slug: cap-eloquence/faq
 * Categories: cap-eloquence
 * Description: FAQ premium : accordéon stylé + 2 colonnes + CTA.
 */
return array(
  'title'      => 'FAQ — Questions fréquentes (WOW)',
  'categories' => array( 'cap-eloquence' ),
  'content'    => '
<!-- wp:group {"className":"ce-section ce-faq","anchor":"faq","layout":{"type":"constrained"}} -->
<div class="wp-block-group ce-section ce-faq" id="faq">

  <!-- wp:group {"className":"ce-container","layout":{"type":"constrained"}} -->
  <div class="wp-block-group ce-container">

    <!-- wp:group {"align":"wide","className":"ce-card ce-reveal ce-faq-head","style":{"spacing":{"padding":{"top":"26px","right":"26px","bottom":"26px","left":"26px"}},"border":{"radius":"28px"}},"layout":{"type":"constrained"}} -->
    <div class="wp-block-group alignwide ce-card ce-reveal ce-faq-head" style="border-radius:28px;padding-top:26px;padding-right:26px;padding-bottom:26px;padding-left:26px">

      <!-- wp:group {"className":"ce-pill ce-reveal","layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
      <div class="wp-block-group ce-pill ce-reveal">
        <span class="ce-badge-dot"></span>
        <p style="margin:0;">❓ Clarté • Cadre • Réassurance</p>
      </div>
      <!-- /wp:group -->

      <!-- wp:heading {"level":2,"className":"ce-title-gradient","style":{"spacing":{"margin":{"top":"12px","bottom":"10px"}}}} -->
      <h2 class="wp-block-heading ce-title-gradient" style="margin-top:12px;margin-bottom:10px">FAQ – Questions fréquentes</h2>
      <!-- /wp:heading -->

      <!-- wp:paragraph {"className":"ce-lead","style":{"spacing":{"margin":{"top":"0px","bottom":"0px"}}}} -->
      <p class="ce-lead" style="margin-top:0;margin-bottom:0">Tu hésites encore ? C’est normal. Voici les réponses les plus utiles pour comprendre le club, le niveau attendu, et comment on progresse.</p>
      <!-- /wp:paragraph -->

    </div>
    <!-- /wp:group -->

    <!-- wp:spacer {"height":"16px"} /-->

    <!-- wp:group {"align":"wide","className":"ce-card ce-reveal ce-faq-panel","style":{"spacing":{"padding":{"top":"22px","right":"22px","bottom":"22px","left":"22px"}},"border":{"radius":"28px"}},"layout":{"type":"constrained"}} -->
    <div class="wp-block-group alignwide ce-card ce-reveal ce-faq-panel" style="border-radius:28px;padding-top:22px;padding-right:22px;padding-bottom:22px;padding-left:22px">

      <!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"14px","left":"14px"}}}} -->
      <div class="wp-block-columns">

        <!-- COL 1 -->
        <!-- wp:column -->
        <div class="wp-block-column">

          <details class="wp-block-details ce-faq-item">
            <summary>Qui peut participer ?</summary>
            <p>Tout le monde. Si tu veux gagner en confiance, en structure, et en impact à l’oral, tu es au bon endroit — quel que soit ton âge ou ton parcours.</p>
          </details>

          <details class="wp-block-details ce-faq-item">
            <summary>Faut-il être déjà expérimenté ?</summary>
            <p>Non. On accueille débutants et confirmés. La méthode s’adapte : on travaille les bases, puis on renforce la maîtrise (voix, posture, rythme, argumentation).</p>
          </details>

          <details class="wp-block-details ce-faq-item">
            <summary>Comment se passe une séance ?</summary>
            <p>Échauffement → exercice (impro, argumentation, storytelling) → feedback clair → défi simple à appliquer. L’idée : progresser sans se juger, mais sans tricher.</p>
          </details>

          <details class="wp-block-details ce-faq-item">
            <summary>Combien de temps avant de voir des résultats ?</summary>
            <p>Souvent dès les premières séances : on corrige vite les “fuites” (souffle, posture, structure). Les gros changements viennent avec la régularité.</p>
          </details>

        </div>
        <!-- /wp:column -->

        <!-- COL 2 -->
        <!-- wp:column -->
        <div class="wp-block-column">

          <details class="wp-block-details ce-faq-item">
            <summary>Quand ont lieu les sessions ?</summary>
            <p>Chaque semaine (souvent en soirée). Les horaires précis dépendent du calendrier du club et des événements (ateliers, concours, invités).</p>
          </details>

          <details class="wp-block-details ce-faq-item">
            <summary>Où se déroulent les activités ?</summary>
            <p>Selon le format : en présentiel (club / événement) et parfois en sessions dédiées (coaching). Si besoin, on te donne la localisation après contact.</p>
          </details>

          <details class="wp-block-details ce-faq-item">
            <summary>Comment s’inscrire ?</summary>
            <p>Le plus simple : le formulaire en bas de page. Tu peux aussi nous écrire par email. On répond rapidement avec les prochaines dates.</p>
          </details>

          <details class="wp-block-details ce-faq-item">
            <summary>Organisez-vous des événements et concours ?</summary>
            <p>Oui. Ateliers, défis, concours d’éloquence, et parfois des invités. C’est là qu’on apprend à performer “pour de vrai”.</p>
          </details>

        </div>
        <!-- /wp:column -->

      </div>
      <!-- /wp:columns -->

      <!-- wp:separator {"opacity":"css"} -->
      <hr class="wp-block-separator has-css-opacity"/>
      <!-- /wp:separator -->

      <!-- wp:group {"className":"ce-faq-foot","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
      <div class="wp-block-group ce-faq-foot">

        <!-- wp:paragraph {"className":"ce-faq-note"} -->
        <p class="ce-faq-note">✅ Réponse rapide • ✅ Cadre bienveillant • ✅ Progression réelle</p>
        <!-- /wp:paragraph -->

        <!-- wp:buttons {"layout":{"type":"flex","flexWrap":"wrap"},"style":{"spacing":{"blockGap":"12px"}}} -->
        <div class="wp-block-buttons">
          <!-- wp:button {"className":"ce-btn ce-btn--primary"} -->
          <div class="wp-block-button ce-btn ce-btn--primary"><a class="wp-block-button__link wp-element-button" href="#contact">🚀 Poser une question</a></div>
          <!-- /wp:button -->
          <!-- wp:button {"className":"ce-btn ce-btn--ghost"} -->
          <div class="wp-block-button ce-btn ce-btn--ghost"><a class="wp-block-button__link wp-element-button" href="#rejoindre">⬆️ Revenir en haut</a></div>
          <!-- /wp:button -->
        </div>
        <!-- /wp:buttons -->

      </div>
      <!-- /wp:group -->

    </div>
    <!-- /wp:group -->

  </div>
  <!-- /wp:group -->

</div>
<!-- /wp:group -->
',
);
