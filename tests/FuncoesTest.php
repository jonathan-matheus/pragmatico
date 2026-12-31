<?php
/**
 * Testes do functions.php.
 *
 * @package Pragmatico
 */

namespace Pragmatico\Tests;

use Brain\Monkey\Functions;
use PHPUnit\Framework\Attributes\RunInSeparateProcess;

/**
 * Confere os ganchos e o que cada função pede ao WordPress.
 */
final class FuncoesTest extends CasoDeTeste {

	/**
	 * Carrega o arquivo com os ganchos simulados.
	 */
	protected function setUp(): void {
		parent::setUp();
		require_once self::TEMA . '/functions.php';
	}

	/**
	 * As funções precisam estar ligadas aos ganchos certos.
	 *
	 * Roda em processo separado porque os add_action só executam na primeira carga do arquivo.
	 */
	#[RunInSeparateProcess]
	public function test_registra_os_ganchos(): void {
		self::assertNotFalse( has_action( 'after_setup_theme', 'pragmatico_configurar_editor' ) );
		self::assertNotFalse( has_action( 'wp_enqueue_scripts', 'pragmatico_carregar_estilos' ) );
		self::assertNotFalse( has_action( 'init', 'pragmatico_registrar_categoria_de_padroes' ) );
	}

	/**
	 * O editor usa o mesmo CSS do site.
	 */
	public function test_editor_recebe_o_css_do_tema(): void {
		Functions\expect( 'add_editor_style' )->once()->with( 'style.css' );

		pragmatico_configurar_editor();
	}

	/**
	 * A versão do CSS muda quando o arquivo muda, para o navegador não usar uma cópia antiga.
	 */
	public function test_css_usa_a_data_do_arquivo_como_versao(): void {
		Functions\when( 'get_stylesheet_uri' )->justReturn( self::SITE . '/style.css' );
		Functions\when( 'get_stylesheet_directory' )->justReturn( self::TEMA );
		Functions\expect( 'wp_enqueue_style' )
			->once()
			->with( 'pragmatico', self::SITE . '/style.css', array(), (string) filemtime( self::TEMA . '/style.css' ) );

		pragmatico_carregar_estilos();
	}

	/**
	 * Os padrões aparecem agrupados no editor.
	 */
	public function test_cria_a_categoria_de_padroes(): void {
		Functions\expect( 'register_block_pattern_category' )
			->once()
			->with( 'pragmatico', array( 'label' => 'Pragmatico' ) );

		pragmatico_registrar_categoria_de_padroes();
	}
}
