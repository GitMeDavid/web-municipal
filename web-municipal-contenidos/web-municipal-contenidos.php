<?php
/**
 * Plugin Name: Web Municipal Contenidos
 * Description: Gestiona los tipos de contenido de la web municipal.
 * Version: 0.1.0
 */

defined( 'ABSPATH' ) || exit;

function web_municipal_registrar_actividades() {
    register_post_type(
        'actividad',
        array(
            'labels' => array(
                'name'          => 'Actividades',
                'singular_name' => 'Actividad',
                'add_new_item'  => 'Añadir actividad',
                'edit_item'     => 'Editar actividad',
            ),
            'public'       => true,
            'show_in_rest' => true,
            'rest_base'    => 'actividades',
            'supports'     => array( 'title', 'editor', 'thumbnail' ),
        )
    );
}
add_action( 'init', 'web_municipal_registrar_actividades' );

function web_municipal_registrar_publicaciones() {
    register_post_type(
        'publi_municipal',
        array(
            'labels' => array(
                'name'          => 'Publicaciones municipales',
                'singular_name' => 'Publicación municipal',
                'add_new_item'  => 'Añadir publicación municipal',
                'edit_item'     => 'Editar publicación municipal',
            ),
            'public'       => true,
            'show_in_rest' => true,
            'rest_base'    => 'publicaciones-municipales',
            'supports'     => array( 'title', 'editor', 'thumbnail' ),
        )
    );
}
add_action( 'init', 'web_municipal_registrar_publicaciones' );

function web_municipal_registrar_categorias() {
    register_taxonomy(
        'categoria_municipal',
        'publi_municipal',
        array(
            'labels' => array(
                'name'          => 'Categorías municipales',
                'singular_name' => 'Categoría municipal',
            ),
            'hierarchical' => true,
            'show_in_rest' => true,
        )
    );
}
add_action( 'init', 'web_municipal_registrar_categorias' );