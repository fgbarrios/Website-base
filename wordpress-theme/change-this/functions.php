<?php
// Exit if accessed directly
if ( !defined( 'ABSPATH' ) ) exit;
/* REMOVE COMMENTS API */
add_filter('rest_endpoints', function($endpoints) {
    $endpointsToRemove = [
        'comments',
        '/wp/v2/comments',
        '/wp/v2/comments/(?P<id>[\d]+)',
    ];

    foreach ($endpointsToRemove as $endpoint) {
        if (isset($endpoints[$endpoint])) {
            unset($endpoints[$endpoint]);
        }
    }

    return $endpoints;
});

/* ANTI DUMMY FIX TO PREVENT DELETING THE MENU AND MEGA MENU ( IT HAS HAPPENED :P ) */
add_action('admin_enqueue_scripts', function() {
    global $pagenow;

    // Check if we are on the menu management page
    if (is_admin() && $pagenow === 'nav-menus.php') {
        // Output inline CSS directly
        echo '<style>#nav-menu-footer .major-publishing-actions { justify-content: space-between; }</style>';
    }
});

/* HEAD CODE */
// Add custom code to headere
/* function head_code() {
	
    ?>
    CODE HERE
    <?php
	
}
add_action('wp_head', 'head_code');
*/
/* If you are using custom WooCommerce 
* template overrides in your theme you need 
* to declare WooCommerce support using the add_theme_support function.  
*/

function enqueue_jquery() {
    wp_enqueue_script('jquery');
}
add_action('wp_enqueue_scripts', 'enqueue_jquery');

/* hide top bar in the front end */
add_filter('show_admin_bar', '__return_false');
/* Speculative loading */
add_filter('wp_speculation_rules_configuration', function ($config) {
    if (!is_user_logged_in() && is_array($config)) {
        $config['eagerness'] = 'eager';
    }
    return $config;
});


function my_child_theme_local_scripts() {
    $theme_uri = get_stylesheet_directory_uri();

    // GSAP core
    wp_enqueue_script(
        'gsap',
        $theme_uri . '/assets/gsap/gsap.min.js',
        array(),
        null,
        true
    );

    // ScrollTrigger plugin
    wp_enqueue_script(
        'gsap-scrolltrigger',
        $theme_uri . '/assets/gsap/ScrollTrigger.min.js',
        array('gsap'),
        null,
        true
    );

    // SplitText plugin
    wp_enqueue_script(
        'gsap-splittext',
        $theme_uri . '/assets/gsap/SplitText.min.js',
        array('gsap'),
        null,
        true
    );

    
    // ScrollTo plugin
    wp_enqueue_script(
        'gsap-scrolltoplugin',
        $theme_uri . '/assets/gsap/ScrollToPlugin.min.js',
        array('gsap'),
        null,
        true
    );

    // Lenis
    wp_enqueue_script(
        'lenis',
        $theme_uri . '/assets/lenis/lenis.min.js',
        array(),
        null,
        true
    );

    //Flickity
    wp_enqueue_script(
        'flickity',
        $theme_uri . '/assets/flickity/flickity.pkgd.min.js',
        array(),
        null,
        true
    );

    wp_enqueue_style(
        'flickity',
        $theme_uri . '/assets/flickity/flickity.min.css',
        array(),
        null,
        'all'
    );

    //flickity fade
    wp_enqueue_script(
        'flickity-fade',
        $theme_uri . '/assets/flickity/flickity-fade.js',
        array('flickity'),
        null,
        true
    );

    //fade css
    wp_enqueue_style(
        'flickity-fade',
        $theme_uri . '/assets/flickity/flickity-fade.css',
        array(),
        null,
        'all'
    );

    //Lity
    wp_enqueue_script(
        'lity',
        $theme_uri . '/assets/lity/lity.min.js',
        array(),
        null,
        true
    );

    wp_enqueue_style(
        'lity',
        $theme_uri . '/assets/lity/lity.min.css',
        array(),
        null,
        'all'
    );

    wp_enqueue_script(
        'js-init', 
        $theme_uri . '/assets/js/init.js', 
        ['gsap', 'gsap-scrolltrigger', 'gsap-splittext', 'gsap-scrolltoplugin', 'lenis'], 
        null, 
        true
    );

}
add_action('wp_enqueue_scripts', 'my_child_theme_local_scripts');

/* add thumbnail support */
add_theme_support('post-thumbnails');

/* Register navigation menus */
function register_site_menus() {
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'site'),
        'footer' => __('Footer Menu', 'site'),
    ));
}
add_action('init', 'register_site_menus');