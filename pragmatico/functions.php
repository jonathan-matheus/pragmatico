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

/**
 * Usa a bolinha vermelha do tema como ícone do site, no lugar do logo do WordPress.
 *
 * O ícone escolhido no painel tem prioridade.
 *
 * @param string $url     Endereço do ícone atual.
 * @param int    $tamanho Tamanho pedido, em pixels.
 */
function pragmatico_definir_icone( $url, $tamanho ): string {
	if ( $url && get_option( 'site_icon' ) ) {
		return $url;
	}

	// Celulares (180) e blocos do Windows (270) não lidam bem com transparência.
	$arquivo = in_array( (int) $tamanho, array( 180, 270 ), true ) ? 'icone-aplicativo.png' : 'icone.png';

	return get_theme_file_uri( 'assets/images/' . $arquivo );
}
add_filter( 'get_site_icon_url', 'pragmatico_definir_icone', 10, 2 );
