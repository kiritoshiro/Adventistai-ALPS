<?php

/**
 * Do not edit anything in this file unless you know what you're doing
 */

use Roots\Sage\Config;
use Roots\Sage\Container;

/**
 * Helper function for prettying up errors
 * @param string $message
 * @param string $subtitle
 * @param string $title
 */
$sage_error = function ($message, $subtitle = '', $title = '') {
    $title = $title ?: __('Sage &rsaquo; Error', 'alps');
    $footer = '<a href="https://roots.io/sage/docs/">roots.io/sage/docs/</a>';
    $message = sprintf(
        '<h1>%1$s<br><small>%2$s</small></h1><p>%3$s</p><p>%4$s</p>',
        esc_html($title),
        esc_html($subtitle),
        wp_kses_post($message),
        wp_kses_post($footer)
    );
    wp_die(wp_kses_post($message), esc_html($title));
};

/**
 * Sage required files
 *
 * The mapped array determines the code library included in your theme.
 * Add or remove files to the array as needed. Supports child theme overrides.
 */
array_map(function ($file) use ($sage_error) {
    $file = "./app/{$file}.php";
    if (!locate_template($file, true, true)) {
        $sage_error(sprintf(__('Error locating <code>%s</code> for inclusion.', 'alps'), $file), 'File not found');
    }
}, ['helpers', 'setup', 'filters', 'admin', 'template-helpers', 'ContentHelpers', 'Breadcrumbs', 'SeoDefaults', 'UploadImages', 'ImageDelivery', 'ContentImages', 'OriginalImageRetention', 'RetainedOriginalsPage', 'AccountAccess', 'ThemeCache', 'InlineStyles', 'ScriptLoading', 'LogoImage', 'SecurityHeaders']);

\App\SeoDefaults::register();
\App\UploadImages::register();
\App\ImageDelivery::register();
\App\ContentImages::register();
\App\OriginalImageRetention::register();
\App\RetainedOriginalsPage::register();
\App\AccountAccess::register();
\App\ThemeCache::register();
\App\InlineStyles::register();
\App\ScriptLoading::register();
\App\SecurityHeaders::register();
/*
|--------------------------------------------------------------------------
| Register The Auto Loader
|--------------------------------------------------------------------------
|
| Composer provides a convenient, automatically generated class loader for
| our theme. We will simply require it into the script here so that we
| don't have to worry about manually loading any of our classes later on.
|
*/

if (! file_exists($composer = __DIR__ . '/vendor/autoload.php')) {
    wp_die(wp_kses_post(__('Error locating autoloader. Please run <code>composer install</code>.', 'sage')));
}

require $composer;

require_once __DIR__ . '/defaults-themes.php';
require_once __DIR__ . '/app/AdventistaiAlpsUpdater.php';
require_once __DIR__ . '/inc/search/bootstrap.php';

add_action('init', [\App\LatestPostSliderBlock::class, 'register']);
add_action('wp_head', [\App\LatestPostSlider::class, 'printHeadPreload'], 2);
// After WordPress adds "auto" to lazy images (wp_img_tag_add_auto_sizes, 10).
add_filter('wp_content_img_tag', [\App\LatestPostSlider::class, 'contentImageSizes'], 20);
add_action('wp_footer', [\App\DeferredImages::class, 'printScript'], 20);
\App\SidebarImages::register();
\App\SideSections::register();
\App\Fields\Store::register();
\App\ThemePalette::register();
\App\Fields\SettingsPage::register();
\App\Fields\PostPanels::register();
\App\Authors\Taxonomy::register();
\App\Authors\Accounts::register();
\App\Authors\AdminPage::register();
\App\Authors\EditorPanel::register();
\App\Authors\Output::register();
\App\Authors\Cli::register();
\App\SidebarPosition::register();
add_action('widgets_init', [\App\Widgets\AlpsWidget::class, 'registerAll']);
add_action('init', [\App\WrappedImageTextBlock::class, 'register']);
add_action('init', [\App\CardScrollerBlock::class, 'register']);
\App\PostMediaPriority::register();

Adventistai_Alps_GitHub_Updater::bootstrap();

add_editor_style('/resources/styles/editor.css');

/*
 * Legacy constants inherited from upstream ALPS, where they fed the ALPS CDN
 * updater. ALPS_THEME_VERSION tracked the alps-wordpress-v3 package version
 * (3.15.3.8) rather than the theme's own, and was already adrift from the
 * theme's 3.19.5 when this fork was imported. Nothing here reads them, but a
 * child theme or companion plugin still might, so they are kept and derived
 * from style.css -- the single source of truth for the theme version.
 */
define('ALPS_THEME_VERSION', wp_get_theme(get_template())->get('Version'));
define('ALPS_THEME_NAME', 'alps-gutenberg-blocks');

// Detached from the ALPS CDN updater (local fork - updates are managed manually).

/*
|--------------------------------------------------------------------------
| Register The Bootloader
|--------------------------------------------------------------------------
|
| The first thing we will do is schedule a new Acorn application container
| to boot when WordPress is finished loading the theme. The application
| serves as the "glue" for all the components of Laravel and is
| the IoC container for the system binding all of the various parts.
|
*/

try {
    // Providers come from extra.acorn.providers in composer.json.
    \Roots\Acorn\Application::configure()->boot();
} catch (Throwable $e) {
    wp_die(
        esc_html__('You need to install Acorn to use this theme.', 'sage'),
        '',
        [
            'link_url' => 'https://roots.io/acorn/docs/installation/',
            'link_text' => esc_html__('Acorn Docs: Installation', 'sage'),
        ]
    );
}

/*
|--------------------------------------------------------------------------
| Register Sage Theme Files
|--------------------------------------------------------------------------
|
| Out of the box, Sage ships with categorically named theme files
| containing common functionality and setup to be bootstrapped with your
| theme. Simply add (or remove) files from the array below to change what
| is registered alongside Sage.
|
*/

collect(['setup', 'filters'])
    ->each(function ($file) {
        if (! locate_template($file = "app/{$file}.php", true, true)) {
            wp_die(
                /* translators: %s is replaced with the relative file path */
                wp_kses_post(sprintf(__('Error locating <code>%s</code> for inclusion.', 'sage'), esc_html($file)))
            );
        }
    });

/*
|--------------------------------------------------------------------------
| Enable Sage Theme Support
|--------------------------------------------------------------------------
|
| Once our theme files are registered and available for use, we are almost
| ready to boot our application. But first, we need to signal to Acorn
| that we will need to initialize the necessary service providers built in
| for Sage when booting.
|
*/

// HELPER FUNCTION TO PULL CUSTOM FIELDS FROM EITHER CF or PL
function get_alps_field( $field, $id = NULL ) {
    global $post;
    if ( empty( $id ) ) {
        $id = get_queried_object_id();
    }

    $field_data = \App\Fields\Store::post( $id, $field );
    if ( !empty( $field_data ) ) {
        if ( is_array( $field_data ) ) {
            if ( count( $field_data ) === 1 ) {
                return $field_data[0];
            } else {
                // RETURN COMPLETE ARRAY
                return $field_data;
            }
        }
    }
    else {
        return $field_data;
    }
}

function get_alps_option( $field ) {
    global $post;
    $option = '';
    $option = \App\Fields\Store::option( $field );

    if ( is_array( $option ) ) {
        // RETURN SINGLE KEY/VAL ARRAY AS VAL (IMAGES)
        if ( count( $option ) == 1 ) {
            return $option[0];
        } else {
            // RETURN COMPLETE ARRAY
            return $option;
        }
    } else {
        return $option;
    }
}

/**
 * Menu Autocreation
 */


/**
 * On theme switch settings
 */
function alps_setup_options () {
  $run_menu_maker_once = get_option('menu_check');

  if ( !$run_menu_maker_once ) {
    include 'defaults.php';

    auto_nav_creation_primary();
    auto_nav_creation_secondary();
    auto_nav_creation_social();

    auto_nav_creation_footer();
    auto_nav_creation_learn_more();
  }
  add_action('admin_notices', 'my_update_notice');
}
add_action('after_switch_theme', 'alps_setup_options');

/**
 * Save settings notice
 */
function my_update_notice() {
  ?>
    <div class="notice-warning notice is-dismissible">
      <p><?php esc_html_e( 'On theme activation, go to Appearance > Settings and save the settings to display the footer default information.', 'alps' ); ?></p>
    </div>
  <?php
}


/**
 * Required/recommended plugin notices (TGM Plugin Activation). Only wp-admin
 * uses them, so visitor requests do not load the library. SVG uploads are
 * left to the required SVG Support plugin, which can sanitize them.
 */
if (is_admin()) {
    require_once __DIR__.'/app/plugin-activation.php';
}


/**
 * Require plugins on theme install
 */
add_action('tgmpa_register', 'adventist_register_required_plugins');
function adventist_register_required_plugins() {
    $plugins = array(
      // SVG Support
      array(
        'name'              => 'SVG Support',
        'slug'              => 'svg-support',
        'required'          => true,
        'force_activation'  => true,
      ),

// Guidebook - Removed by request
    // array(
    //   'name'               => 'SimpleTOC',
    //   'slug'               => 'simpletoc',
    //   'required'           => false,
    // ),

// This plugin provides some functionality in breadcrumbs.blade.php
    //       array(
    //         'name'              => 'WordPress SEO by Yoast',
    //         'slug'              => 'wordpress-seo',
    //         'required'          => false,
    //       ),

      // Stackable components (blocks for gutenberg editor) plugin
      array(
        'name'              => 'Stackable – Page Builder Gutenberg Blocks',
        'slug'              => 'stackable-ultimate-gutenberg-blocks',
        'required'          => false,
      ),

      // Spectra components (blocks for gutenberg editor) plugin
      array(
        'name'              => 'Spectra – WordPress Gutenberg Blocks',
        'slug'              => 'ultimate-addons-for-gutenberg',
        'required'          => false,
      ),

      // SEO plugin
      array(
        'name'              => 'Rank Math SEO',
        'slug'              => 'seo-by-rank-math',
        'required'          => false,
      ),
  );

  if ( version_compare( get_bloginfo( 'version' ), '5.0.0', '>=' ) ) {
    // ADD IF WP IS V5 OR GREATER
    // Our fork (latest-posts block only), not upstream's kernl.us package. Once
    // installed, the plugin updates itself from the fork's GitHub releases;
    // 'version' makes TGMPA offer an update to sites still on upstream 2.x.
    array_push( $plugins,  array(
      'name'               => 'ALPS Gutenberg Blocks',
      'slug'               => 'alps-gutenberg-blocks',
      'source'             => 'https://github.com/kiritoshiro/adventistai-alps-gutenberg-blocks/releases/download/v3.0.0/alps-gutenberg-blocks-v3.0.0.zip',
      'version'            => '3.0.0',
      'required'           => true,
      'force_activation'   => true,
      'force_deactivation' => false,
    ) );
  }
  $config = array(
    'id'           => 'adventist',             // Unique ID for hashing notices for multiple instances of TGMPA.
    'default_path' => '',                      // Default absolute path to bundled plugins.
    'menu'         => 'tgmpa-install-plugins', // Menu slug.
    'parent_slug'  => 'themes.php',            // Parent menu slug.
    'capability'   => 'edit_theme_options',    // Capability needed to view plugin install page, should be a capability associated with the parent menu used.
    'has_notices'  => true,                    // Show admin notices or not.
    'dismissable'  => true,                    // If false, a user cannot dismiss the nag message.
    'dismiss_msg'  => '',                      // If 'dismissable' is false, this message will be output at top of nag.
    'is_automatic' => false,                   // Automatically activate plugins after installation or not.
    'message'      => '',                      // Message to output right before the plugins table.
  );
  tgmpa($plugins, $config);
}

/**
 * Adds excerpts to pages
 */
add_post_type_support( 'page', 'excerpt' );

/**
 * ALPS Gutenberg Blocks
 */

// Remove colors and text styles from Gutenberg
add_theme_support('disable-custom-colors');
add_theme_support('editor-color-palette');
add_theme_support('editor-text-styles');
add_theme_support('wp-block-styles');

// Only allow the following blocks in Gutenberg
// REMOVED TO ALLOW PAGE BUILDER FUNCTIONALITY. TO BE REVIEWED/EXPANDED IF NEEDED.
/*
add_filter('allowed_block_types', function () {
  return [
    'core/heading',
    'core/image',
    'core/block',
    'core/embed',
    'core/spacer',
    'core/button', // WP <=5.3
    'core/buttons', // WP >= 5.4
    'core/list',
    'core/shortcode',
    'core/video',
    'core/html',
    'core/embed',
    'core/columns',
    'core/table',
    'core/paragraph',
    'core/separator',
    'alps-gutenberg-blocks/accordion',
    'alps-gutenberg-blocks/blockquote',
    'alps-gutenberg-blocks/content-block',
    'alps-gutenberg-blocks/content-show-more',
    'alps-gutenberg-blocks/content-expand',
    'alps-gutenberg-blocks/gallery',
    'alps-gutenberg-blocks/highlighted-paragraph',
    'alps-gutenberg-blocks/image-2up',
    'alps-gutenberg-blocks/image-breakout',
    'alps-gutenberg-blocks/inline-sidebar',
    'alps-gutenberg-blocks/latest-posts',
    'alps-gutenberg-blocks/media-block',
    'alps-gutenberg-blocks/media-testimonies',
    'alps-gutenberg-blocks/media-testimony',
    'alps-gutenberg-blocks/cta',
    'alps-gutenberg-blocks/content-read-more',
    'alps-gutenberg-blocks/highlight-blocks',
    'alps-gutenberg-blocks/split-content',
    'alps-gutenberg-blocks/content-step',
    'sbb/guidepost',
    'sortabrilliant/guidepost',
    'simpletoc/toc',
    'nextgenthemes/arve-block',
    'gutentor/m4',
    'gutentor/m4-col',
    'gutentor/m3',
    'gutentor/e1',
    'kadence/infobox',
    'kadence/accordion',
    'kadence/advancedbtn',
    'kioken/advancedbtn',
    'kioken/imagebox',
    'kioken/wrapper',
    'uagb/content-timeline',
    'uagb/table-of-contents',
    'gt3-photo-video-gallery/gallery',
    'gt3pg-pro/grid',
    'epyt/youtube',
  ];
});
*/

/**
 * Pagination
 */
function pagination_nav() {
    if (is_singular())
        return;

    global $wp_query;

    /** Stop execution if there's only 1 page */
    if ($wp_query->max_num_pages <= 1)
        return;

    $paged = get_query_var('paged') ? absint(get_query_var('paged')) : 1;
    $max = intval($wp_query->max_num_pages);

    /** Add current page to the array */
    if ($paged >= 1)
        $links[] = $paged;

    /** Add the pages around the current page to the array */
    if ($paged >= 3) {
        $links[] = $paged - 1;
        $links[] = $paged - 2;
    }

    if (($paged + 2) <= $max ) {
        $links[] = $paged + 2;
        $links[] = $paged + 1;
    }

    echo '<nav class="pagination u-center-block u-text-align--center u-space--double--top">' . "\n";

    /** Previous Post Link */
    if (get_previous_posts_link()) {
        echo wp_kses_post(get_previous_posts_link('<span class="u-icon u-icon--m u-theme--path-fill--dark u-space--half--left"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 10 10"><title>Left arrow bracket</title><path d="M3.25,6.41l3.5,3.5L8.16,8.5,4.66,5l3.5-3.5L6.75.09l-3.5,3.5L1.84,5Z" fill="#9b9b9b"></path></svg>
</span>'));
        echo "\n";
    }

    /** Link to first page, plus ellipses if necessary */
    if (!in_array(1, $links)) {
        $class = 1 == $paged ? 'pagination__page--current u-theme--color--base' : '';

        printf('<span class="%1$s"><a class="pagination__page u-padding--quarter u-theme--color--darker u-font-weight--bold" href="%2$s">%3$d</a></span>' . "\n", esc_attr($class), esc_url(get_pagenum_link(1)), 1);

        if (!in_array(2, $links))
            echo '<span class="pagination__divide">…</span>';
    }

    /** Link to current page, plus 2 pages in either direction if necessary */
    sort($links);
    foreach ((array) $links as $link) {
        $class = $paged == $link ? 'pagination__page--current u-theme--color--base' : '';
        printf('<span class="%1$s"><a class="pagination__page u-padding--quarter u-theme--color--darker u-font-weight--bold" href="%2$s">%3$d</a></span>' . "\n", esc_attr($class), esc_url(get_pagenum_link($link)), absint($link));
    }

    /** Link to last page, plus ellipses if necessary */
    if (!in_array($max, $links)) {
        if (!in_array($max - 1, $links))
            echo '<span class="pagination__divide">…</span>' . "\n";

        $class = $paged == $max ? 'pagination__page--current u-theme--color--base' : '';
        printf('<span class="%1$s"><a class="pagination__page u-padding--quarter u-theme--color--darker u-font-weight--bold" href="%2$s">%3$d</a></span>' . "\n", esc_attr($class), esc_url(get_pagenum_link($max)), absint($max));
    }

    /** Next Post Link */
    if (get_next_posts_link()) {
        echo wp_kses_post(get_next_posts_link('<span class="u-icon u-icon--m u-theme--path-fill--dark u-space--half--right"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 10 10"><title>Right arrow bracket</title><path d="M6.75,3.59,3.25.09,1.84,1.5,5.34,5,1.84,8.5,3.25,9.91l3.5-3.5L8.16,5Z" fill="#9b9b9b"></path></svg>
</span>'));
        echo "\n";
    }

    echo '</nav>' . "\n";
}

add_theme_support('sage');

require_once('app/autoloader.php');
(new \App\CronScheduler())->init();
(new \App\Integrations\CustomSidebars())->init();

/**
 * The following css URL needs to be confirmed/implemented before release.
 */
add_action( 'enqueue_block_assets', function() {
     if ( ! is_admin() ) {
          return; // Editor stylesheet is not needed on the public site.
     }
     $alps_editor_css = get_template_directory() . '/app/local/alps/css/wp-editor.css';
     wp_enqueue_style( 'alps_builder', get_template_directory_uri().'/app/local/alps/css/wp-editor.css', array(), is_readable( $alps_editor_css ) ? (string) filemtime( $alps_editor_css ) : '1.0', 'all' );
 } );

function crb_get_i18n_suffix() {
    $suffix = '';
    if ( ! defined( 'ICL_LANGUAGE_CODE' ) ) {
        return $suffix;
    }
    $suffix = '_' . ICL_LANGUAGE_CODE;
    return $suffix;
}

function crb_get_i18n_theme_option( $option_name ) {
    $suffix = crb_get_i18n_suffix();
    if (!isset( get_alps_option( $option_name )[ $option_name . $suffix ] ) ) {
        return '';
    }
    return get_alps_option( $option_name )[ $option_name . $suffix ];
}

/**
 * Cache-busting version query string for local theme assets.
 * Accepts an asset URI within this theme, returns "?v=<filemtime>" or ''.
 */
function alps_asset_version( $asset_url ) {
    if ( ! is_string( $asset_url ) || $asset_url === '' ) {
        return '';
    }
    $theme_uri  = get_template_directory_uri();
    $theme_path = get_template_directory();
    if ( strpos( $asset_url, $theme_uri ) !== 0 ) {
        return '';
    }
    $relative = substr( $asset_url, strlen( $theme_uri ) );
    // Prevent path traversal.
    $relative = str_replace( array( '..', "\0" ), '', $relative );
    $file = $theme_path . $relative;
    if ( is_readable( $file ) ) {
        return '?v=' . filemtime( $file );
    }
    return '';
}

/**
 * Site overrides stylesheet.
 * Enqueued from functions.php (never Blade-cached) so it loads even if the
 * compiled view cache is stale. All rules use !important, so load order
 * relative to the ALPS stylesheet does not matter.
 */
add_action( 'wp_enqueue_scripts', function () {
    // The minified copy (scripts/minify-assets.mjs, kept in step by CI),
    // or the readable file under SCRIPT_DEBUG or when the copy is missing.
    $rel  = '/assets/css/site-overrides.min.css';
    if ( ( defined( 'SCRIPT_DEBUG' ) && SCRIPT_DEBUG ) || ! is_readable( get_template_directory() . $rel ) ) {
        $rel = '/assets/css/site-overrides.css';
    }
    $file = get_template_directory() . $rel;
    if ( is_readable( $file ) ) {
        wp_enqueue_style(
            'adventistai-overrides',
            get_template_directory_uri() . $rel,
            array(),
            (string) filemtime( $file )
        );
    }
}, 999 );
