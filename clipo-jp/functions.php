<?php
remove_action( 'wp_head', 'rest_output_link_wp_head', 10, 0 );
remove_action( 'wp_head', '_wp_render_title_tag', 1 );
// remove_action( 'wp_head', 'wp_enqueue_scripts', 1 );
remove_action( 'wp_head', 'wp_resource_hints', 2 );
remove_action( 'wp_head', 'wp_preload_resources', 1 );
remove_action( 'wp_head', 'feed_links', 2 );
remove_action( 'wp_head', 'feed_links_extra', 3 );
remove_action( 'wp_head', 'rsd_link' );
remove_action( 'wp_head', 'locale_stylesheet' );
remove_action( 'wp_head', 'wp_robots', 1 );
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_head', 'wp_print_styles', 8 );
remove_action( 'wp_head', 'wp_print_head_scripts', 9 );
remove_action( 'wp_head', 'wp_generator' );
remove_action( 'wp_head', 'rel_canonical' );
remove_action( 'wp_head', 'wp_shortlink_wp_head', 10, 0 );
remove_action( 'wp_head', 'wp_custom_css_cb', 101 );
remove_action( 'wp_head', 'wp_site_icon', 99 );
remove_action( 'wp_enqueue_scripts', 'wp_enqueue_emoji_styles' );
remove_action( 'wp_head', 'wp_post_preview_js', 1 );
remove_action( 'wp_head', '_custom_logo_header_styles' );
remove_action( 'wp_enqueue_scripts', 'wp_localize_jquery_ui_datepicker', 1000 );
remove_action( 'wp_enqueue_scripts', 'wp_common_block_scripts_and_styles' );
remove_action( 'wp_enqueue_scripts', 'wp_enqueue_classic_theme_styles' );
remove_action( 'wp_enqueue_scripts', 'wp_enqueue_global_styles' );
remove_action( 'wp_enqueue_scripts', 'wp_enqueue_stored_styles' );
remove_action( 'wp_head', 'wp_print_auto_sizes_contain_css_fix', 1 );
remove_action( 'wp_head', 'wp_maybe_inline_styles', 1 ); // Run for styles enqueued in <head>.
remove_action( 'wp_enqueue_scripts', 'wp_enqueue_admin_bar_bump_styles' );
remove_action( 'wp_enqueue_scripts', 'wp_enqueue_admin_bar_header_styles' );
remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );
remove_action( 'wp_head', 'wp_oembed_add_host_js' ); // Back-compat for sites disabling oEmbed host JS by removing action.
remove_action( 'wp_enqueue_scripts', 'wp_enqueue_block_template_skip_link' );
remove_action( 'wp_head', 'wp_print_font_faces', 50 );
remove_action( 'wp_enqueue_scripts', 'wp_enqueue_block_style_variation_styles', 1 );
remove_action( 'wp_enqueue_scripts', array( 'WP_Duotone', 'output_block_styles' ), 9 );
remove_action( 'wp_enqueue_scripts', array( 'WP_Duotone', 'output_global_styles' ), 11 );

function add_headers_htaccess() {
    $template = 'wp-content/themes/' . get_template();
    return <<< _EOT_
    RewriteEngine On
    RewriteRule .* - [E=HTTP_AUTHORIZATION:%{HTTP:Authorization}]
    RewriteBase /
    RewriteRule ^index\.php$ - [L]
    RewriteCond %{REQUEST_URI} !\.php$ [NC]
    RewriteCond %{DOCUMENT_ROOT}/$template%{REQUEST_URI} -f
    RewriteRule ^(.*)\$ $template/\$1 [L]
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteRule . / [R=302,L]
    _EOT_;
}
add_filter('mod_rewrite_rules', 'add_headers_htaccess');

function add_theme_color() {
    print <<< _EOT_
    <meta name="theme-color" content="#000">
    _EOT_;
}
add_action('wp_head', 'add_theme_color');

function add_apple_touch_icon() {
    print <<< _EOT_
    <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png" id="apple-touch-icon-png">
    _EOT_;
}
add_action('wp_head', 'add_apple_touch_icon');

function add_manifest_file() {
    print <<< _EOT_
    <link rel="manifest" href="/manifest.json" id="manifest-json" crossorigin="use-credentials">
    _EOT_;
}
add_action('wp_head', 'add_manifest_file');

function add_script_file() {
    print <<< _EOT_
    <script type="text/javascript" src="/build/pdf.js"></script>
    <script type="text/javascript">
        pdfjsLib.GlobalWorkerOptions.workerSrc = '/build/pdf.worker.js';
    </script>
    <script type="text/javascript" src="/script.js" id="script-js"></script>
    _EOT_;
}
add_action('wp_head', 'add_script_file');

function add_dialog_file() {
    print <<< _EOT_
    <script type="text/javascript" src="/dialog.js" id="dialog-js"></script>
    _EOT_;
}
add_action('wp_footer', 'add_dialog_file');

function add_stylesheet_file() {
    print <<< _EOT_
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/normalize/8.0.1/normalize.min.css" integrity="sha512-NhSC1YmyruXifcj/KFRWoC561YpHpc5Jtzgvbuzx5VozKpWvQ+4nXhPdFgmx8xqexRcpAglTj9sIBWINXa8x5w==" crossorigin="anonymous" referrerpolicy="no-referrer">
    <link rel="stylesheet" href="/fonts.css" id="fonts-css">
    <link rel="stylesheet" href="/style.css" id="style-css">
    <link rel="stylesheet" href="/print.css" id="print-css" media="print">
    _EOT_;
}
add_action('wp_head', 'add_stylesheet_file');

function add_font_file() {
    print <<< _EOT_
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin="anonymous">
    <link rel="preload" as="font" href="https://fonts.gstatic.com/s/bizudgothic/v12/daafSTouBF7RUjnbt8p3LuKttQ.ttf" crossorigin="anonymous">
    <link rel="preload" as="font" href="https://fonts.gstatic.com/s/bizudpgothic/v14/hES36X5pHAIBjmS84VL0Bue83nU.ttf" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer">
    _EOT_;
}
add_action('wp_head', 'add_font_file');

function add_enqueue_scripts() {
    wp_enqueue_script(
        'my-script-handle',
        plugins_url( '/main.js', __FILE__ ),
        [ 'wp-i18n' ]
    );
}
add_action( 'wp_enqueue_scripts', 'add_enqueue_scripts' );
?>
