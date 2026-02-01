<?php
/**
 * Title: Activités — 3 blocs (WOW)
 * Slug: cap-eloquence/activites
 * Categories: cap-eloquence
 * Description: Activités premium : 3 cartes visuelles + déroulé + repères + CTA.
 */
$atelier  = esc_url( get_template_directory_uri() . '/assets/img/Orateur.PNG' );
$concours = esc_url( get_template_directory_uri() . '/assets/img/concourselo.PNG' );
$coaching = esc_url( get_template_directory_uri() . '/assets/img/Coatching.PNG' );

return array(
  'title'      => 'Activités — 3 blocs (WOW)',
  'categories' => array( 'cap-eloquence' ),
  'content'    => '
<!-- wp:group {"className":"ce-section ce-activities","anchor":"activites","layout":{"type":"constrained"}} -->
<div class="wp-block-group ce-section ce-activities" id="activites">

  <!-- wp:group {"className":"ce-container","layout":{"type":"constrained"}} -->
  <div class="wp-block-group ce-container">

    <!-- ====== HEAD ====== -->
    <!-- wp:group {"align":"wide","className":"ce-card ce-reveal ce-activities-head","style":{"spacing":{"padding":{"top":"28px","right":"28px","bottom":"28px","left":"28px"}},"border":{"radius":"28px"}},"layout":{"type":"constrained"}} -->
    <div class="wp-block-group alignwide ce-card ce-reveal ce-activities-head" style="border-radius:28px;padding-top:28px;padding-right:28px;padding-bottom:28px;padding-left:28px">

      <!-- wp:group {"className":"ce-activities-top","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
      <div class="wp-block-group ce-activities-top">

        <!-- wp:group {"className":"ce-pill ce-reveal","layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
        <div class="wp-block-group ce-pill ce-reveal">
          <span class="ce-badge-dot"></span>
          <p style="margin:0;">⚡ Ateliers • Concours • Coaching</p>
        </div>
        <!-- /wp:group -->

        <!-- wp:paragraph {"className":"ce-activities-mini ce-reveal"} -->
        <p class="ce-activities-mini ce-reveal">🎯 Du concret. Du feedback. Une progression visible.</p>
        <!-- /wp:paragraph -->

      </div>
      <!-- /wp:group -->

      <!-- wp:heading {"level":2,"className":"ce-title-gradient","style":{"spacing":{"margin":{"top":"10px","bottom":"10px"}}}} -->
      <h2 class="wp-block-heading ce-title-gradient" style="margin-top:10px;margin-bottom:10px">Nos activités</h2>
      <!-- /wp:heading -->

      <!-- wp:paragraph {"className":"ce-lead","style":{"spacing":{"margin":{"top":"0px","bottom":"16px"}}}} -->
      <p class="ce-lead" style="margin-top:0;margin-bottom:16px">Trois axes qui se complètent : <strong>technique</strong>, <strong>confiance</strong>, <strong>impact</strong>. On progresse avec une méthode, du feedback clair, et un cadre bienveillant… mais exigeant.</p>
      <!-- /wp:paragraph -->

      <!-- wp:buttons {"layout":{"type":"flex","justifyContent":"left","flexWrap":"wrap"},"style":{"spacing":{"blockGap":"12px"}}} -->
      <div class="wp-block-buttons">
        <!-- wp:button {"className":"ce-btn ce-btn--primary"} -->
        <div class="wp-block-button ce-btn ce-btn--primary"><a class="wp-block-button__link wp-element-button" href="#contact">🚀 Demander une séance</a></div>
        <!-- /wp:button -->
        <!-- wp:button {"className":"ce-btn ce-btn--ghost"} -->
        <div class="wp-block-button ce-btn ce-btn--ghost"><a class="wp-block-button__link wp-element-button" href="#faq">👀 Voir la FAQ</a></div>
        <!-- /wp:button -->
      </div>
      <!-- /wp:buttons -->

    </div>
    <!-- /wp:group -->

    <!-- wp:spacer {"height":"18px"} /-->

    <!-- ====== 3 CARDS ====== -->
    <!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"18px","left":"18px"}}}} -->
    <div class="wp-block-columns alignwide">

      <!-- ================= CARD 1 ================= -->
      <!-- wp:column -->
      <div class="wp-block-column">

        <!-- wp:group {"className":"ce-card ce-reveal ce-activity-card","style":{"spacing":{"padding":{"top":"0px","right":"0px","bottom":"18px","left":"0px"}},"border":{"radius":"28px"}},"layout":{"type":"constrained"}} -->
        <div class="wp-block-group ce-card ce-reveal ce-activity-card" style="border-radius:28px;padding-top:0;padding-right:0;padding-bottom:18px;padding-left:0">

          <!-- wp:cover {"url":"' . $atelier . '","dimRatio":18,"overlayColor":"cap-bg","minHeight":220,"minHeightUnit":"px","isDark":true,"style":{"border":{"radius":"18px"}},"className":"ce-activity-media"} -->
          <div class="wp-block-cover is-dark ce-activity-media" style="border-radius:18px;min-height:220px">
            <span aria-hidden="true" class="wp-block-cover__background has-cap-bg-background-color has-background-dim-20 has-background-dim"></span>
            <img class="wp-block-cover__image-background" alt="Atelier Tous Orateurs" src="' . $atelier . '" data-object-fit="cover"/>
            <div class="wp-block-cover__inner-container">

              <!-- wp:group {"className":"ce-activity-badge","layout":{"type":"constrained"}} -->
              <div class="wp-block-group ce-activity-badge">
                <p>🗣️ Atelier</p>
              </div>
              <!-- /wp:group -->

            </div>
          </div>
          <!-- /wp:cover -->

          <!-- wp:group {"style":{"spacing":{"padding":{"top":"16px","right":"22px","bottom":"0px","left":"22px"}}},"layout":{"type":"constrained"}} -->
          <div class="wp-block-group" style="padding-top:16px;padding-right:22px;padding-bottom:0px;padding-left:22px">

            <!-- wp:heading {"level":3,"style":{"spacing":{"margin":{"top":"0px","bottom":"8px"}}}} -->
            <h3 class="wp-block-heading" style="margin-top:0;margin-bottom:8px">TOUS ORATEURS</h3>
            <!-- /wp:heading -->

            <!-- wp:paragraph -->
            <p>Des ateliers interactifs pour maîtriser la <strong>structure</strong>, la <strong>voix</strong>, le <strong>regard</strong> et l’aisance. Exercices guidés + retours clairs + progrès mesurable.</p>
            <!-- /wp:paragraph -->

            <!-- wp:list {"className":"ce-activity-list"} -->
            <ul class="ce-activity-list">
              <li>Échauffement voix & présence</li>
              <li>Structure (accroche → idée → impact)</li>
              <li>Feedback précis & bienveillant</li>
            </ul>
            <!-- /wp:list -->

            <!-- wp:buttons {"layout":{"type":"flex","flexWrap":"wrap"},"style":{"spacing":{"blockGap":"10px"}}} -->
            <div class="wp-block-buttons">
              <!-- wp:button {"className":"ce-btn ce-btn--primary ce-activity-cta"} -->
              <div class="wp-block-button ce-btn ce-btn--primary ce-activity-cta"><a class="wp-block-button__link wp-element-button" href="#contact">Réserver</a></div>
              <!-- /wp:button -->
              <!-- wp:button {"className":"ce-btn ce-btn--ghost ce-activity-cta"} -->
              <div class="wp-block-button ce-btn ce-btn--ghost ce-activity-cta"><a class="wp-block-button__link wp-element-button" href="#faq">Détails</a></div>
              <!-- /wp:button -->
            </div>
            <!-- /wp:buttons -->

          </div>
          <!-- /wp:group -->

        </div>
        <!-- /wp:group -->

      </div>
      <!-- /wp:column -->

      <!-- ================= CARD 2 ================= -->
      <!-- wp:column -->
      <div class="wp-block-column">

        <!-- wp:group {"className":"ce-card ce-reveal ce-activity-card","style":{"spacing":{"padding":{"top":"0px","right":"0px","bottom":"18px","left":"0px"}},"border":{"radius":"28px"}},"layout":{"type":"constrained"}} -->
        <div class="wp-block-group ce-card ce-reveal ce-activity-card" style="border-radius:28px;padding-top:0;padding-right:0;padding-bottom:18px;padding-left:0">

          <!-- wp:cover {"url":"' . $concours . '","dimRatio":18,"overlayColor":"cap-bg","minHeight":220,"minHeightUnit":"px","isDark":true,"style":{"border":{"radius":"18px"}},"className":"ce-activity-media"} -->
          <div class="wp-block-cover is-dark ce-activity-media" style="border-radius:18px;min-height:220px">
            <span aria-hidden="true" class="wp-block-cover__background has-cap-bg-background-color has-background-dim-20 has-background-dim"></span>
            <img class="wp-block-cover__image-background" alt="Concours d\'éloquence" src="' . $concours . '" data-object-fit="cover"/>
            <div class="wp-block-cover__inner-container">

              <!-- wp:group {"className":"ce-activity-badge","layout":{"type":"constrained"}} -->
              <div class="wp-block-group ce-activity-badge">
                <p>🏆 Concours</p>
              </div>
              <!-- /wp:group -->

            </div>
          </div>
          <!-- /wp:cover -->

          <!-- wp:group {"style":{"spacing":{"padding":{"top":"16px","right":"22px","bottom":"0px","left":"22px"}}},"layout":{"type":"constrained"}} -->
          <div class="wp-block-group" style="padding-top:16px;padding-right:22px;padding-bottom:0px;padding-left:22px">

            <!-- wp:heading {"level":3,"style":{"spacing":{"margin":{"top":"0px","bottom":"8px"}}}} -->
            <h3 class="wp-block-heading" style="margin-top:0;margin-bottom:8px">CONCOURS D’ÉLOQUENCE</h3>
            <!-- /wp:heading -->

            <!-- wp:paragraph -->
            <p>Des compétitions stimulantes pour apprendre à <strong>convaincre</strong>, gérer la pression, et performer avec élégance. Préparation + coaching scénique + progression réelle.</p>
            <!-- /wp:paragraph -->

            <!-- wp:list {"className":"ce-activity-list"} -->
            <ul class="ce-activity-list">
              <li>Prépa + posture de scène</li>
              <li>Argumentation & punchlines</li>
              <li>Jury, chrono, maîtrise</li>
            </ul>
            <!-- /wp:list -->

            <!-- wp:buttons {"layout":{"type":"flex","flexWrap":"wrap"},"style":{"spacing":{"blockGap":"10px"}}} -->
            <div class="wp-block-buttons">
              <!-- wp:button {"className":"ce-btn ce-btn--primary ce-activity-cta"} -->
              <div class="wp-block-button ce-btn ce-btn--primary ce-activity-cta"><a class="wp-block-button__link wp-element-button" href="#contact">Participer</a></div>
              <!-- /wp:button -->
              <!-- wp:button {"className":"ce-btn ce-btn--ghost ce-activity-cta"} -->
              <div class="wp-block-button ce-btn ce-btn--ghost ce-activity-cta"><a class="wp-block-button__link wp-element-button" href="#faq">Règles</a></div>
              <!-- /wp:button -->
            </div>
            <!-- /wp:buttons -->

          </div>
          <!-- /wp:group -->

        </div>
        <!-- /wp:group -->

      </div>
      <!-- /wp:column -->

      <!-- ================= CARD 3 ================= -->
      <!-- wp:column -->
      <div class="wp-block-column">

        <!-- wp:group {"className":"ce-card ce-reveal ce-activity-card","style":{"spacing":{"padding":{"top":"0px","right":"0px","bottom":"18px","left":"0px"}},"border":{"radius":"28px"}},"layout":{"type":"constrained"}} -->
        <div class="wp-block-group ce-card ce-reveal ce-activity-card" style="border-radius:28px;padding-top:0;padding-right:0;padding-bottom:18px;padding-left:0">

          <!-- wp:cover {"url":"' . $coaching . '","dimRatio":18,"overlayColor":"cap-bg","minHeight":220,"minHeightUnit":"px","isDark":true,"style":{"border":{"radius":"18px"}},"className":"ce-activity-media"} -->
          <div class="wp-block-cover is-dark ce-activity-media" style="border-radius:18px;min-height:220px">
            <span aria-hidden="true" class="wp-block-cover__background has-cap-bg-background-color has-background-dim-20 has-background-dim"></span>
            <img class="wp-block-cover__image-background" alt="Coaching personnalisé" src="' . $coaching . '" data-object-fit="cover"/>
            <div class="wp-block-cover__inner-container">

              <!-- wp:group {"className":"ce-activity-badge","layout":{"type":"constrained"}} -->
              <div class="wp-block-group ce-activity-badge">
                <p>🎯 Coaching</p>
              </div>
              <!-- /wp:group -->

            </div>
          </div>
          <!-- /wp:cover -->

          <!-- wp:group {"style":{"spacing":{"padding":{"top":"16px","right":"22px","bottom":"0px","left":"22px"}}},"layout":{"type":"constrained"}} -->
          <div class="wp-block-group" style="padding-top:16px;padding-right:22px;padding-bottom:0px;padding-left:22px">

            <!-- wp:heading {"level":3,"style":{"spacing":{"margin":{"top":"0px","bottom":"8px"}}}} -->
            <h3 class="wp-block-heading" style="margin-top:0;margin-bottom:8px">COACHING PERSONNALISÉ</h3>
            <!-- /wp:heading -->

            <!-- wp:paragraph -->
            <p>Un accompagnement individuel : prise de parole pro, entretien, pitch, conférences, leadership. On cible tes blocages et on construit une stratégie.</p>
            <!-- /wp:paragraph -->

            <!-- wp:list {"className":"ce-activity-list"} -->
            <ul class="ce-activity-list">
              <li>Diagnostic + plan clair</li>
              <li>Exercices adaptés à toi</li>
              <li>Objectifs concrets + suivi</li>
            </ul>
            <!-- /wp:list -->

            <!-- wp:buttons {"layout":{"type":"flex","flexWrap":"wrap"},"style":{"spacing":{"blockGap":"10px"}}} -->
            <div class="wp-block-buttons">
              <!-- wp:button {"className":"ce-btn ce-btn--primary ce-activity-cta"} -->
              <div class="wp-block-button ce-btn ce-btn--primary ce-activity-cta"><a class="wp-block-button__link wp-element-button" href="#contact">Commencer</a></div>
              <!-- /wp:button -->
              <!-- wp:button {"className":"ce-btn ce-btn--ghost ce-activity-cta"} -->
              <div class="wp-block-button ce-btn ce-btn--ghost ce-activity-cta"><a class="wp-block-button__link wp-element-button" href="#faq">Questions</a></div>
              <!-- /wp:button -->
            </div>
            <!-- /wp:buttons -->

          </div>
          <!-- /wp:group -->

        </div>
        <!-- /wp:group -->

      </div>
      <!-- /wp:column -->

    </div>
    <!-- /wp:columns -->

    <!-- wp:spacer {"height":"18px"} /-->

    <!-- ====== BOTTOM: DÉROULÉ + REPÈRES ====== -->
    <!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"18px","left":"18px"}}}} -->
    <div class="wp-block-columns alignwide">

      <!-- wp:column {"width":"60%"} -->
      <div class="wp-block-column" style="flex-basis:60%">

        <!-- wp:group {"className":"ce-card ce-reveal ce-activities-flow","style":{"spacing":{"padding":{"top":"22px","right":"22px","bottom":"22px","left":"22px"}},"border":{"radius":"28px"}},"layout":{"type":"constrained"}} -->
        <div class="wp-block-group ce-card ce-reveal ce-activities-flow" style="border-radius:28px;padding-top:22px;padding-right:22px;padding-bottom:22px;padding-left:22px">

          <!-- wp:heading {"level":3,"style":{"spacing":{"margin":{"top":"0px","bottom":"10px"}}}} -->
          <h3 class="wp-block-heading" style="margin-top:0;margin-bottom:10px">Comment se déroule une séance ?</h3>
          <!-- /wp:heading -->

          <!-- wp:list {"ordered":true,"className":"ce-flow"} -->
          <ol class="ce-flow">
            <li><strong>Échauffement</strong> : respiration, voix, présence.</li>
            <li><strong>Exercice</strong> : improvisation / argumentation / storytelling.</li>
            <li><strong>Feedback</strong> : points forts + axes d’amélioration.</li>
            <li><strong>Défi</strong> : objectif simple pour la semaine.</li>
          </ol>
          <!-- /wp:list -->

          <!-- wp:separator {"opacity":"css"} -->
          <hr class="wp-block-separator has-css-opacity"/>
          <!-- /wp:separator -->

          <!-- wp:paragraph -->
          <p><strong>Objectif :</strong> repartir avec une méthode claire et une progression visible, séance après séance.</p>
          <!-- /wp:paragraph -->

        </div>
        <!-- /wp:group -->

      </div>
      <!-- /wp:column -->

      <!-- wp:column {"width":"40%"} -->
      <div class="wp-block-column" style="flex-basis:40%">

        <!-- wp:group {"className":"ce-card ce-reveal ce-activities-meta","style":{"spacing":{"padding":{"top":"22px","right":"22px","bottom":"22px","left":"22px"}},"border":{"radius":"28px"}},"layout":{"type":"constrained"}} -->
        <div class="wp-block-group ce-card ce-reveal ce-activities-meta" style="border-radius:28px;padding-top:22px;padding-right:22px;padding-bottom:22px;padding-left:22px">

          <!-- wp:heading {"level":3,"style":{"spacing":{"margin":{"top":"0px","bottom":"10px"}}}} -->
          <h3 class="wp-block-heading" style="margin-top:0;margin-bottom:10px">Repères & formats</h3>
          <!-- /wp:heading -->

          <!-- wp:table {"hasFixedLayout":true,"className":"ce-table"} -->
          <figure class="wp-block-table ce-table"><table>
            <tbody>
              <tr><td><strong>Durée</strong></td><td>60–90 min</td></tr>
              <tr><td><strong>Niveau</strong></td><td>Débutant → avancé</td></tr>
              <tr><td><strong>Cadre</strong></td><td>Groupe + individuel</td></tr>
              <tr><td><strong>Focus</strong></td><td>Voix, structure, impact</td></tr>
            </tbody>
          </table></figure>
          <!-- /wp:table -->

          <!-- wp:spacer {"height":"10px"} /-->

          <!-- wp:quote {"className":"ce-quote"} -->
          <blockquote class="wp-block-quote ce-quote"><p>On ne cherche pas à “parler plus”. On apprend à parler <em>juste</em>.</p></blockquote>
          <!-- /wp:quote -->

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
