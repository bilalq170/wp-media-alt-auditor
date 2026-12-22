
<?php
/**
 * Plugin Name: WP Media Alt Auditor
 * Description: Audit missing image alt text in your WordPress media library.
 * Version: 1.0.0
 * Author: Bilal Qureshi
 * License: MIT
 * Text Domain: wp-media-alt-auditor
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

add_action( 'admin_menu', 'wmaa_register_menu' );

function wmaa_register_menu() {
    add_menu_page(
        'Media Alt Auditor',
        'Alt Auditor',
        'manage_options',
        'wp-media-alt-auditor',
        'wmaa_dashboard',
        'dashicons-images-alt2',
        80
    );
}

function wmaa_dashboard() {

    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }

    $images = new WP_Query( array(
        'post_type'      => 'attachment',
        'post_status'    => 'inherit',
        'post_mime_type' => 'image',
        'posts_per_page' => 20,
        'meta_query'     => array(
            'relation' => 'OR',
            array(
                'key'     => '_wp_attachment_image_alt',
                'compare' => 'NOT EXISTS',
            ),
            array(
                'key'     => '_wp_attachment_image_alt',
                'value'   => '',
                'compare' => '=',
            ),
        ),
    ) );

    echo '<div class="wrap">';
    echo '<h1>WP Media Alt Auditor</h1>';
    echo '<p>Find images that are missing alternative text.</p>';

    echo '<div class="card">';
    echo '<h2>Missing Alt Text</h2>';
    echo '<h1>' . esc_html( $images->found_posts ) . '</h1>';
    echo '<p>Images need attention.</p>';
    echo '</div>';

    if ( $images->have_posts() ) {

        echo '<h2>Images Without Alt Text</h2>';
        echo '<table class="widefat striped">';
        echo '<thead><tr>';
        echo '<th>Image</th>';
        echo '<th>File Name</th>';
        echo '<th>Action</th>';
        echo '</tr></thead><tbody>';

        while ( $images->have_posts() ) {
            $images->the_post();

            $id = get_the_ID();

            echo '<tr>';
            echo '<td>' . wp_get_attachment_image( $id, array( 60, 60 ) ) . '</td>';
            echo '<td>' . esc_html( get_the_title() ) . '</td>';
            echo '<td><a href="' .
                esc_url( get_edit_post_link( $id ) ) .
                '">Edit Alt Text</a></td>';
            echo '</tr>';
        }

        echo '</tbody></table>';

    } else {
        echo '<p>Great! No images with missing alt text were found.</p>';
    }

    wp_reset_postdata();

    echo '</div>';
}
