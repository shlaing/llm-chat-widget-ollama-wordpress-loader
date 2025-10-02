<?php
/**
 * Plugin Name: LLM Chat Widget Ollama Wordpress Loader
 * Description: Adds a llm-chat-widget-ollama-wordpress-loader chat widget script and CSS into the site head.
 * Version: 1.0
 */

if ( ! defined( 'ABSPATH' ) ) exit; // No direct access

// Enqueue JS + CSS in <head>
add_action('wp_enqueue_scripts', function() {
    // Enqueue CSS
    wp_enqueue_style(
        'chat-widget-css',
        plugin_dir_url(__FILE__) . 'assets/css/cw.0a207818.css',
        [],
        '1.0'
    );

    // Enqueue JS
    wp_enqueue_script(
        'chat-widget-js',
        plugin_dir_url(__FILE__) . 'assets/js/cw.696a0118.js',
        [],
        '1.0',
        true // load in footer
    );
});

// Add inline script to init widget after load
add_action('wp_footer', function() {
    ?>
    <script>
      window.onload = function() {
        if (window.initChatWidget) {
          window.initChatWidget();
          /*
          // Example with options:
          window.initChatWidget({
            apiKey: "YOUR_API_KEY_HERE",
            theme: "dark",
            userId: "user-123"
          });
          */
        }
      }
    </script>
    <?php
});
