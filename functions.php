<?php
/**
 * Cap Éloquence Theme functions
 *
 * @package cap-eloquence
 */

if (!defined('ABSPATH')) exit;

define('CE_THEME_VERSION', '1.0.0');
define('CE_THEME_DIR', get_template_directory());
define('CE_THEME_URI', get_template_directory_uri());

/* =========================================================
   Theme setup
   ========================================================= */

function ce_theme_setup() {
	add_theme_support('title-tag');
	add_theme_support('post-thumbnails');
	add_theme_support('automatic-feed-links');

	add_theme_support('html5', array(
		'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'script', 'style',
	));

	add_theme_support('custom-logo', array(
		'height' => 120, 'width' => 420, 'flex-height' => true, 'flex-width' => true,
	));

	add_theme_support('wp-block-styles');
	add_theme_support('align-wide');
	add_theme_support('responsive-embeds');
	add_theme_support('editor-styles');

	register_nav_menus(array(
		'primary' => __('Menu Principal', 'cap-eloquence'),
		'footer'  => __('Menu Footer', 'cap-eloquence'),
	));
}
add_action('after_setup_theme', 'ce_theme_setup');

function ce_content_width() {
	$GLOBALS['content_width'] = apply_filters('ce_content_width', 1200);
}
add_action('after_setup_theme', 'ce_content_width', 0);

/* =========================================================
   Assets
   ========================================================= */

function ce_enqueue_assets() {
	wp_enqueue_style('cap-eloquence-style', get_stylesheet_uri(), array(), CE_THEME_VERSION);

	$extra_css_path = CE_THEME_DIR . '/assets/css/theme.css';
	if (file_exists($extra_css_path)) {
		wp_enqueue_style(
			'cap-eloquence-theme',
			CE_THEME_URI . '/assets/css/theme.css',
			array('cap-eloquence-style'),
			filemtime($extra_css_path)
		);
	}

	$js_path = CE_THEME_DIR . '/assets/js/theme.js';
	if (file_exists($js_path)) {
		wp_enqueue_script(
			'cap-eloquence-theme',
			CE_THEME_URI . '/assets/js/theme.js',
			array(),
			filemtime($js_path),
			true
		);

		wp_add_inline_script(
			'cap-eloquence-theme',
			'window.CE_HOME_URL = ' . wp_json_encode(home_url('/')) . ';',
			'before'
		);

		wp_add_inline_script(
			'cap-eloquence-theme',
			'window.CE_SOCIALS = ' . wp_json_encode(ce_get_social_links()) . ';',
			'before'
		);
	}

	if (is_singular() && comments_open() && get_option('thread_comments')) {
		wp_enqueue_script('comment-reply');
	}
	
	$slider_js = CE_THEME_DIR . '/assets/js/ce-top-slider.js';
if (file_exists($slider_js)) {
  wp_enqueue_script(
    'ce-top-slider',
    CE_THEME_URI . '/assets/js/ce-top-slider.js',
    array(),
    filemtime($slider_js),
    true
  );
}

}
add_action('wp_enqueue_scripts', 'ce_enqueue_assets');

function ce_enqueue_editor_assets() {
	$editor_css = CE_THEME_DIR . '/assets/css/editor-style.css';
	if (file_exists($editor_css)) {
		wp_enqueue_style(
			'cap-eloquence-editor',
			CE_THEME_URI . '/assets/css/editor-style.css',
			array(),
			filemtime($editor_css)
		);
	}
}
add_action('enqueue_block_editor_assets', 'ce_enqueue_editor_assets');

/* =========================================================
   Misc
   ========================================================= */

function ce_body_classes($classes) {
	$classes[] = 'cap-eloquence';
	if (is_front_page()) $classes[] = 'cap-eloquence--front';
	return $classes;
}
add_filter('body_class', 'ce_body_classes');

function ce_register_pattern_category() {
	if (function_exists('register_block_pattern_category')) {
		register_block_pattern_category('cap-eloquence', array(
			'label' => __('Cap Éloquence', 'cap-eloquence'),
		));
	}
}
add_action('init', 'ce_register_pattern_category');

/**
 * Register Block Patterns (one-time, no duplicates)
 */
add_action('init', function () {
	if (!function_exists('register_block_pattern')) return;

	static $done = false;
	if ($done) return;
	$done = true;

	$base = get_template_directory() . '/patterns/';
	$patterns = array(
		'cap-eloquence/hero-cap'      => $base . 'hero-cap.php',
		'cap-eloquence/activites'     => $base . 'activites.php',
		'cap-eloquence/mission'       => $base . 'mission.php',
		'cap-eloquence/valeurs'       => $base . 'valeurs.php',
		'cap-eloquence/grande-photo'  => $base . 'grande-photo.php',
		'cap-eloquence/temoignages'   => $base . 'temoignages.php',
		'cap-eloquence/objectifs'     => $base . 'objectifs.php',
		'cap-eloquence/programmes'    => $base . 'programmes.php',
		'cap-eloquence/faq'           => $base . 'faq.php',
		'cap-eloquence/contact'       => $base . 'contact.php',
	);

	$registry = \WP_Block_Patterns_Registry::get_instance();

	foreach ($patterns as $slug => $file) {
		if (!file_exists($file)) continue;

		$args = require $file;
		if (!is_array($args) || empty($args['content'])) continue;

		if (method_exists($registry, 'is_registered') && $registry->is_registered($slug)) {
			continue;
		}

		register_block_pattern($slug, array_merge(array(
			'title' => $slug,
			'categories' => array('cap-eloquence'),
			'viewportWidth' => 1440,
		), $args));
	}
}, 20);

remove_action('wp_head', 'wp_generator');

/* =========================================================
   Auto-create pages on theme activation
   ========================================================= */

function ce_after_switch_theme_setup_site() {
	if (get_option('ce_site_installed') === '1') return;

	$pages = array(
		'Accueil'      => array('slug' => 'accueil',     'template' => ''),
		'Activités'    => array('slug' => 'activites',   'template' => 'page'),
		'Ateliers'     => array('slug' => 'ateliers',    'template' => 'page'),
		'Mission'      => array('slug' => 'mission',     'template' => 'page'),
		'Témoignages'  => array('slug' => 'temoignages', 'template' => 'page'),
		'Programmes'   => array('slug' => 'programmes',  'template' => 'page'),
		'FAQ'          => array('slug' => 'faq',         'template' => 'page'),
		'Contact'      => array('slug' => 'contact',     'template' => 'page'),
		'Blog'         => array('slug' => 'blog',        'template' => 'home'),
		'Objectifs'   => array('slug' => 'objectifs',   'template' => 'page'),
	);

	$created_ids = array();

	foreach ($pages as $title => $data) {
		$existing = get_page_by_path($data['slug']);
		if ($existing && $existing->ID) {
			$created_ids[$title] = $existing->ID;
			continue;
		}

		$page_id = wp_insert_post(array(
			'post_title'   => $title,
			'post_name'    => $data['slug'],
			'post_status'  => 'publish',
			'post_type'    => 'page',
			'post_content' => '',
		));

		if (!is_wp_error($page_id) && $page_id) {
			$created_ids[$title] = $page_id;
			if (!empty($data['template'])) {
				update_post_meta($page_id, '_wp_page_template', $data['template']);
			}
		}
	}

	$front_id = isset($created_ids['Accueil']) ? (int)$created_ids['Accueil'] : 0;
	$blog_id  = isset($created_ids['Blog']) ? (int)$created_ids['Blog'] : 0;

	if ($front_id) {
		update_option('show_on_front', 'page');
		update_option('page_on_front', $front_id);
	}
	if ($blog_id) {
		update_option('page_for_posts', $blog_id);
	}

	update_option('ce_site_installed', '1');
}
add_action('after_switch_theme', 'ce_after_switch_theme_setup_site');

/* =========================================================
   Pattern rendering helper
   ========================================================= */

function ce_render_pattern_file($file) {
	if (!$file || !file_exists($file)) return '';
	$args = require $file;
	if (!is_array($args) || empty($args['content'])) return '';
	return (string) $args['content'];
}

/* =========================================================
   ✅ DYNAMIC INJECTION - NETTOYÉ (sans doublons)
   ========================================================= */

/* =========================================================
   ✅ DYNAMIC INJECTION (FIX SHORTCODES + BLOCKS)
   ========================================================= */

add_filter('the_content', function ($content) {

  static $is_filtering = false;
  if ($is_filtering) return $content;

  if (!is_page() || !in_the_loop() || !is_main_query()) return $content;
  if (is_home()) return $content;

  $marker = '<!-- ce-injected -->';
  if (strpos($content, $marker) !== false) return $content;

  $post = get_post();
  if (!$post) return $content;

  $base = get_template_directory() . '/patterns/';
  $slug = $post->post_name;

  $is_filtering = true;

  // ✅ ACCUEIL
  if (is_front_page()) {

    $files = array(
      $base . 'top-slider.php',
      $base . 'hero-cap.php',
      $base . 'activites.php',
      $base . 'grande-photo.php',
      $base . 'mission.php',
      $base . 'valeurs.php',
      $base . 'temoignages.php',
      $base . 'objectifs.php',
      $base . 'programmes.php',
      $base . 'faq.php',
      $base . 'contact.php',
    );

    $out = '';
    foreach ($files as $f) {
      $out .= ce_render_pattern_file($f);
    }

    $is_filtering = false;

    // ✅ IMPORTANT: exécute les blocs + shortcodes
    return $marker . do_blocks($out);
  }

  // ✅ PAGES INTERNES
  $map = array(
    'activites'   => $base . 'activites.php',
    'ateliers'    => $base . 'activites.php',
    'mission'     => $base . 'mission.php',
    'valeurs'     => $base . 'valeurs.php',
    'temoignages' => $base . 'temoignages.php',
    'objectifs'   => $base . 'objectifs.php',
    'programmes'  => $base . 'programmes.php',
    'faq'         => $base . 'faq.php',
    'contact'     => $base . 'contact.php',
  );

  if (empty($map[$slug]) || !file_exists($map[$slug])) {
    $is_filtering = false;
    return $content;
  }

  $pattern = ce_render_pattern_file($map[$slug]);

  $is_filtering = false;

  // ✅ IMPORTANT: exécute les blocs + shortcodes
  return $marker . do_blocks($pattern);

}, 20);


/* =========================================================
   ✅ BOUTON ADMIN : Voir la structure de la homepage
   ========================================================= */

add_action('admin_init', function() {
	if (!isset($_GET['ce_debug_home']) || !current_user_can('manage_options')) {
		return;
	}

	$base = get_template_directory() . '/patterns/';
	$files = array(
		'hero-cap.php',
		'activites.php',
		'grande-photo.php',
		'mission.php',
		'valeurs.php',
		'faq.php',
		'contact.php',
	);

	echo '<pre style="background:#1e1e1e;color:#fff;padding:20px;margin:20px;">';
	echo "=== STRUCTURE HOMEPAGE ===\n\n";
	
	foreach ($files as $f) {
		$path = $base . $f;
		if (file_exists($path)) {
			$content = ce_render_pattern_file($path);
			$length = strlen($content);
			echo "✅ {$f} ({$length} chars)\n";
			
			// Extraire les titres H2/H3
			preg_match_all('/<h[23][^>]*>(.*?)<\/h[23]>/i', $content, $matches);
			if (!empty($matches[1])) {
				foreach ($matches[1] as $title) {
					echo "   → " . strip_tags($title) . "\n";
				}
			}
			echo "\n";
		} else {
			echo "❌ {$f} (missing)\n\n";
		}
	}
	echo '</pre>';
	exit;
});

/* =========================================================
   ✅ BOUTON ADMIN : Enregistrer le contenu en BDD
   ========================================================= */

function ce_build_homepage_blocks() {
	$base = get_template_directory() . '/patterns/';
	// ✅ Même ordre que l'injection dynamique
	$files = array(
		$base . 'hero-cap.php',
		$base . 'activites.php',
		$base . 'grande-photo.php',
		$base . 'mission.php',
		$base . 'valeurs.php',
		$base . 'faq.php',
		$base . 'contact.php',
	);

	$out = '';
	foreach ($files as $f) {
		$content = ce_render_pattern_file($f);
		if ($content) {
			$out .= $content . "\n\n";
		}
	}
	
	return trim($out);
}

add_action('admin_init', function() {
	if (!isset($_GET['ce_force_seed']) || !current_user_can('manage_options')) {
		return;
	}

	$base = get_template_directory() . '/patterns/';
	
	// ✅ HOME
	$front_id = (int) get_option('page_on_front');
	if ($front_id) {
		$homepage_blocks = ce_build_homepage_blocks();
		wp_update_post(array(
			'ID'           => $front_id,
			'post_content' => "<!-- ce-seeded-home -->\n" . $homepage_blocks,
		));
	}

	// ✅ Pages internes
	$map = array(
		'activites'   => $base . 'activites.php',
		'ateliers'    => $base . 'activites.php',
		'mission'     => $base . 'mission.php',
		'valeurs'     => $base . 'valeurs.php',
		'temoignages' => $base . 'temoignages.php',
		'objectifs'   => $base . 'objectifs.php',
		'programmes'  => $base . 'programmes.php',
		'faq'         => $base . 'faq.php',
		'bannière'     => $base . 'top-slider.php',
		'contact'     => $base . 'contact.php',
	);

	foreach ($map as $slug => $file) {
		$page = get_page_by_path($slug);
		if (!$page || empty($page->ID)) continue;

		$blocks = ce_render_pattern_file($file);
		if ($blocks) {
			wp_update_post(array(
				'ID'           => (int) $page->ID,
				'post_content' => "<!-- ce-seeded-{$slug} -->\n" . $blocks,
			));
		}
	}

	update_option('ce_content_seeded', '1');
	
	wp_redirect(admin_url('?ce_seed_done=1'));
	exit;
});

add_action('admin_notices', function() {
	if (isset($_GET['ce_seed_done'])) {
		echo '<div class="notice notice-success is-dismissible"><p><strong>✅ Contenu enregistré!</strong> Vos pages sont maintenant éditables dans Gutenberg.</p></div>';
		return;
	}
	
	// Boutons d'action
	if (current_user_can('manage_options')) {
		$debug_url = admin_url('?ce_debug_home=1');
		$seed_url = admin_url('?ce_force_seed=1');
		
		echo '<div class="notice notice-info">';
		echo '<p><strong>🎨 Cap Éloquence</strong> — Gestion du contenu :</p>';
		echo '<p>';
		echo '<a href="' . esc_url($debug_url) . '" class="button" target="_blank">🔍 Voir la structure</a> ';
		echo '<a href="' . esc_url($seed_url) . '" class="button button-primary">💾 Enregistrer en BDD</a>';
		echo '</p>';
		echo '</div>';
	}
});

/* =========================================================
   Social links + contact settings
   ========================================================= */

add_action('customize_register', function ($wp_customize) {

  $wp_customize->add_section('ce_social', array(
    'title'    => __('Cap Éloquence — Réseaux & Contact', 'cap-eloquence'),
    'priority' => 30,
  ));

  $fields = array(
    'ce_social_instagram' => array('label' => 'Instagram URL', 'default' => 'https://instagram.com/'),
    'ce_social_tiktok'    => array('label' => 'TikTok URL',    'default' => 'https://www.tiktok.com/@'),
    'ce_social_youtube'   => array('label' => 'YouTube URL',   'default' => 'https://www.youtube.com/'),
    'ce_social_facebook'  => array('label' => 'Facebook URL',  'default' => 'https://facebook.com/'),
    'ce_social_linkedin'  => array('label' => 'LinkedIn URL',  'default' => 'https://www.linkedin.com/'),
    'ce_social_x'         => array('label' => 'X URL',         'default' => 'https://x.com/'),
  );

  foreach ($fields as $key => $data) {
    $wp_customize->add_setting($key, array(
      'default'           => $data['default'],
      'sanitize_callback' => 'esc_url_raw',
    ));

    $wp_customize->add_control($key, array(
      'type'    => 'url',
      'section' => 'ce_social',
      'label'   => $data['label'],
    ));
  }

  $wp_customize->add_setting('ce_contact_email', array(
    'default'           => 'contact@cap-eloquence.com',
    'sanitize_callback' => 'sanitize_email',
  ));
  $wp_customize->add_control('ce_contact_email', array(
    'type'    => 'text',
    'section' => 'ce_social',
    'label'   => 'Email contact',
  ));

  $wp_customize->add_setting('ce_contact_phone', array(
    'default'           => '+33 6 00 00 00 00',
    'sanitize_callback' => function ($v) { return preg_replace('/[^0-9+ ]/', '', (string)$v); },
  ));
  $wp_customize->add_control('ce_contact_phone', array(
    'type'    => 'text',
    'section' => 'ce_social',
    'label'   => 'Téléphone (affiché)',
  ));

  $wp_customize->add_setting('ce_contact_whatsapp', array(
    'default'           => '33600000000',
    'sanitize_callback' => function ($v) { return preg_replace('/[^0-9]/', '', (string)$v); },
  ));
  $wp_customize->add_control('ce_contact_whatsapp', array(
    'type'    => 'text',
    'section' => 'ce_social',
    'label'   => 'WhatsApp (numéro sans espaces)',
  ));
});

function ce_get_social_links() {
  $defaults = array(
    'instagram' => 'https://instagram.com/',
    'tiktok'    => 'https://www.tiktok.com/@',
    'youtube'   => 'https://www.youtube.com/',
    'facebook'  => 'https://facebook.com/',
    'linkedin'  => 'https://www.linkedin.com/',
    'x'         => 'https://x.com/',
  );

  return array(
    'instagram' => get_theme_mod('ce_social_instagram', $defaults['instagram']),
    'tiktok'    => get_theme_mod('ce_social_tiktok', $defaults['tiktok']),
    'youtube'   => get_theme_mod('ce_social_youtube', $defaults['youtube']),
    'facebook'  => get_theme_mod('ce_social_facebook', $defaults['facebook']),
    'linkedin'  => get_theme_mod('ce_social_linkedin', $defaults['linkedin']),
    'x'         => get_theme_mod('ce_social_x', $defaults['x']),
  );
}

/* =========================================================
   Open Graph / Twitter cards
   ========================================================= */

add_action('wp_head', function () {

	if (is_admin()) return;

	$title = wp_get_document_title();
	$desc  = get_bloginfo('description');

	$req = isset($_SERVER['REQUEST_URI']) ? (string) $_SERVER['REQUEST_URI'] : '/';
	$url = home_url($req);

	$img = get_site_icon_url(512);

	echo "\n<!-- Cap Eloquence Social Meta -->\n";
	echo '<meta property="og:title" content="' . esc_attr($title) . '">' . "\n";
	echo '<meta property="og:description" content="' . esc_attr($desc) . '">' . "\n";
	echo '<meta property="og:url" content="' . esc_url($url) . '">' . "\n";
	echo '<meta property="og:type" content="website">' . "\n";
	if ($img) echo '<meta property="og:image" content="' . esc_url($img) . '">' . "\n";

	echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
	echo '<meta name="twitter:title" content="' . esc_attr($title) . '">' . "\n";
	echo '<meta name="twitter:description" content="' . esc_attr($desc) . '">' . "\n";
	if ($img) echo '<meta name="twitter:image" content="' . esc_url($img) . '">' . "\n";

}, 5);

/* =========================================================
   Logo management
   ========================================================= */

function ce_set_default_logo_on_activation() {

	if (get_theme_mod('custom_logo')) {
		return;
	}

	$logo_path = get_template_directory() . '/assets/img/capeloquence.jpg';
	if (!file_exists($logo_path)) {
		error_log('CE LOGO missing: ' . $logo_path);
		return;
	}

	$logo_data = @file_get_contents($logo_path);
	if (!$logo_data) {
		error_log('CE LOGO unreadable: ' . $logo_path);
		return;
	}

	$filename = 'cap-eloquence-logo.jpg';
	$upload = wp_upload_bits($filename, null, $logo_data);

	if (!empty($upload['error'])) {
		error_log('CE LOGO upload error: ' . $upload['error']);
		return;
	}

	$filetype = wp_check_filetype($filename, null);

	$attachment = array(
		'post_mime_type' => $filetype['type'],
		'post_title'     => 'Cap Éloquence - Logo',
		'post_status'    => 'inherit',
	);

	$attach_id = wp_insert_attachment($attachment, $upload['file']);
	if (is_wp_error($attach_id) || !$attach_id) {
		error_log('CE LOGO attach failed');
		return;
	}

	require_once ABSPATH . 'wp-admin/includes/image.php';
	$attach_data = wp_generate_attachment_metadata($attach_id, $upload['file']);
	wp_update_attachment_metadata($attach_id, $attach_data);

	set_theme_mod('custom_logo', $attach_id);
}
add_action('after_switch_theme', 'ce_set_default_logo_on_activation', 20);

/* =========================================================
   Logo size customizer
   ========================================================= */

add_action('customize_register', function ($wp_customize) {

  if (!$wp_customize->get_section('ce_branding')) {
    $wp_customize->add_section('ce_branding', array(
      'title'    => __('Cap Éloquence — Branding', 'cap-eloquence'),
      'priority' => 25,
    ));
  }

  $wp_customize->add_setting('ce_logo_size', array(
    'default'           => 88,
    'sanitize_callback' => 'absint',
  ));

  $wp_customize->add_control('ce_logo_size', array(
    'type'        => 'range',
    'section'     => 'ce_branding',
    'label'       => __('Taille du logo (px)', 'cap-eloquence'),
    'description' => __('Ajuste la largeur du logo. Ex: 72–120 px.', 'cap-eloquence'),
    'input_attrs' => array(
      'min'  => 48,
      'max'  => 160,
      'step' => 2,
    ),
  ));
});

add_action('wp_head', function () {
  $size = absint(get_theme_mod('ce_logo_size', 88));
  if ($size < 48) $size = 48;
  if ($size > 220) $size = 220;

  echo "<style>:root{--ce-logo-size: {$size}px;}</style>\n";
}, 30);

/* =========================================================
   ✅ CONTACT FORM (SANS PLUGIN) — SHORTCODE + HANDLER
========================================================= */

function ce_math_sig($a, $b) {
  $key = wp_salt('nonce');
  return hash_hmac('sha256', $a . ':' . $b, $key);
}

add_shortcode('ce_contact_form', function () {

  $a = rand(2, 9);
  $b = rand(2, 9);
  $sig = ce_math_sig($a, $b);

  $success = isset($_GET['ce_sent']) && $_GET['ce_sent'] === '1';
  $error   = isset($_GET['ce_err']) ? sanitize_text_field($_GET['ce_err']) : '';

  ob_start(); ?>

  <?php if ($success): ?>
    <div class="ce-form-alert ce-form-ok">
      ✅ Message envoyé. Merci, on revient vers vous rapidement.
    </div>
  <?php elseif ($error): ?>
    <div class="ce-form-alert ce-form-err">
      ❌ <?php echo esc_html($error); ?>
    </div>
  <?php endif; ?>

  <form class="ce-form" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
    <input type="hidden" name="action" value="ce_send_contact">
    <?php wp_nonce_field('ce_contact_send', 'ce_nonce'); ?>

    <input type="hidden" name="ce_a" value="<?php echo esc_attr($a); ?>">
    <input type="hidden" name="ce_b" value="<?php echo esc_attr($b); ?>">
    <input type="hidden" name="ce_sig" value="<?php echo esc_attr($sig); ?>">

    <div class="ce-form-row ce-form-row--2">
      <div class="ce-form-field">
        <label class="ce-form-label">Prénom</label>
        <input class="ce-form-input" name="ce_name" type="text" required placeholder="Votre prénom" autocomplete="given-name">
      </div>
      <div class="ce-form-field">
        <label class="ce-form-label">Email</label>
        <input class="ce-form-input" name="ce_email" type="email" required placeholder="Votre email" autocomplete="email">
      </div>
    </div>

    <div class="ce-form-field">
      <label class="ce-form-label">Votre demande concerne</label>
      <select class="ce-form-select" name="ce_topic" required>
        <option value="" selected disabled>Choisir…</option>
        <option value="Demande générale">Demande générale</option>
        <option value="Atelier mensuel">Atelier mensuel</option>
        <option value="Formation avancée">Formation avancée</option>
        <option value="Coaching privé">Coaching privé</option>
      </select>
    </div>

    <div class="ce-form-field">
      <label class="ce-form-label">Message</label>
      <textarea class="ce-form-textarea" name="ce_message" rows="6" required placeholder="Explique-nous en quelques lignes…"></textarea>
    </div>

    <div class="ce-form-row ce-form-row--2">
      <div class="ce-form-field">
        <label class="ce-form-label">Anti-spam</label>
        <div class="ce-captcha">
          <span class="ce-captcha-q"><?php echo esc_html($a); ?> + <?php echo esc_html($b); ?> =</span>
          <input class="ce-form-input" name="ce_captcha" type="text" required placeholder="?" inputmode="numeric" pattern="[0-9]*" autocomplete="off">
        </div>
        <div class="ce-form-help">Astuce : c’est juste une vérification anti-bot 🙂</div>
      </div>

      <div class="ce-form-field ce-form-actions">
        <button class="ce-btn ce-btn--primary ce-form-submit" type="submit" style="border:none;">Envoyer</button>
      </div>
    </div>

  </form>

  <?php
  return ob_get_clean();
});


add_action('admin_post_nopriv_ce_send_contact', 'ce_handle_contact_form');
add_action('admin_post_ce_send_contact', 'ce_handle_contact_form');

function ce_handle_contact_form() {

  $fallback = home_url('/#contact');
  $referer = wp_get_referer();
  $back = $referer ? $referer : $fallback;

  if (!isset($_POST['ce_nonce']) || !wp_verify_nonce($_POST['ce_nonce'], 'ce_contact_send')) {
    wp_safe_redirect(add_query_arg('ce_err', rawurlencode('Session expirée. Réessayez.'), $back));
    exit;
  }

  $name    = isset($_POST['ce_name']) ? sanitize_text_field($_POST['ce_name']) : '';
  $email   = isset($_POST['ce_email']) ? sanitize_email($_POST['ce_email']) : '';
  $message = isset($_POST['ce_message']) ? wp_kses_post($_POST['ce_message']) : '';
  $topic = isset($_POST['ce_topic']) ? sanitize_text_field($_POST['ce_topic']) : '';


  $a = isset($_POST['ce_a']) ? absint($_POST['ce_a']) : 0;
  $b = isset($_POST['ce_b']) ? absint($_POST['ce_b']) : 0;
  $sig = isset($_POST['ce_sig']) ? sanitize_text_field($_POST['ce_sig']) : '';
  $captcha_raw = isset($_POST['ce_captcha']) ? (string) $_POST['ce_captcha'] : '';
$captcha_raw = preg_replace('/[^0-9]/', '', $captcha_raw); // garde uniquement les chiffres
$captcha = ($captcha_raw === '') ? null : intval($captcha_raw);


  if ($sig !== ce_math_sig($a, $b)) {
    wp_safe_redirect(add_query_arg('ce_err', rawurlencode('Anti-spam invalide. Réessayez.'), $back));
    exit;
  }
  if ($captcha !== ($a + $b)) {
    wp_safe_redirect(add_query_arg('ce_err', rawurlencode('Mauvaise réponse anti-spam.'), $back));
    exit;
  }

  if (!$name || !$email || !$message || !$topic || !is_email($email)) {
    wp_safe_redirect(add_query_arg('ce_err', rawurlencode('Merci de remplir tous les champs correctement.'), $back));
    exit;
  }

  $to = get_theme_mod('ce_contact_email');
  if (!$to || !is_email($to)) $to = get_option('admin_email');

  $subject = 'Nouveau message — Cap Éloquence';
  $body = "Nom : {$name}\nEmail : {$email}\nDemande : {$topic}\n\nMessage :\n{$message}\n";
  $headers = array(
    'Content-Type: text/plain; charset=UTF-8',
    'Reply-To: ' . $name . ' <' . $email . '>',
  );

  $sent = wp_mail($to, $subject, $body, $headers);

  if (!$sent) {
    wp_safe_redirect(add_query_arg('ce_err', rawurlencode('Erreur d’envoi. Vérifiez le SMTP.'), $back));
    exit;
  }

  wp_safe_redirect(add_query_arg('ce_sent', '1', $back));
  exit;
}
add_filter('the_content', function($content){
  // Remplace le placeholder par le vrai rendu du shortcode
  if (strpos($content, 'data-ce-form="1"') !== false) {
    $content = str_replace(
      '<div class="ce-contact-form-mount" data-ce-form="1"></div>',
      do_shortcode('[ce_contact_form]'),
      $content
    );
  }
  return $content;
}, 999);
