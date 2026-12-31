<?php
/**
 * Funções do tema Pragmatico.
 *
 * @package Pragmatico
 */

defined( 'ABSPATH' ) || exit;

/**
 * Aplica o CSS do tema também no editor.
 */
function pragmatico_configurar_editor(): void {
	add_editor_style( 'style.css' );
}
add_action( 'after_setup_theme', 'pragmatico_configurar_editor' );

/**
 * Carrega o CSS do tema, com a data do arquivo como versão para renovar o cache.
 */
function pragmatico_carregar_estilos(): void {
	wp_enqueue_style(
		'pragmatico',
		get_stylesheet_uri(),
		array(),
		(string) filemtime( get_stylesheet_directory() . '/style.css' )
	);
}
add_action( 'wp_enqueue_scripts', 'pragmatico_carregar_estilos' );

/**
 * Cria a categoria dos padrões do tema no editor.
 */
function pragmatico_registrar_categoria_de_padroes(): void {
	register_block_pattern_category( 'pragmatico', array( 'label' => 'Pragmatico' ) );
}
add_action( 'init', 'pragmatico_registrar_categoria_de_padroes' );
