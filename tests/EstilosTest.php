<?php
/**
 * Testes do theme.json e do style.css.
 *
 * @package Pragmatico
 */

namespace Pragmatico\Tests;

use PHPUnit\Framework\Attributes\DataProvider;

/**
 * Confere se cores, fontes e tamanhos usados existem no theme.json.
 */
final class EstilosTest extends CasoDeTeste {

	/**
	 * Lê o theme.json.
	 *
	 * @return array<string, mixed>
	 */
	private static function tema(): array {
		return json_decode( self::arquivo( 'theme.json' ), true, 512, JSON_THROW_ON_ERROR );
	}

	/**
	 * Arquivos de fonte citados no theme.json.
	 */
	public function test_arquivos_de_fonte_existem(): void {
		preg_match_all( '#file:\./([^"]+)#', self::arquivo( 'theme.json' ), $fontes );

		self::assertNotEmpty( $fontes[1] );
		foreach ( $fontes[1] as $fonte ) {
			self::assertFileExists( self::TEMA . '/' . $fonte );
		}
	}

	/**
	 * Tipos de predefinição e onde ficam no theme.json.
	 *
	 * @return array<string, array{string, string, string}>
	 */
	public static function predefinicoes(): array {
		return array(
			'cores'    => array( 'color', 'color', 'palette' ),
			'fontes'   => array( 'font-family', 'typography', 'fontFamilies' ),
			'tamanhos' => array( 'font-size', 'typography', 'fontSizes' ),
		);
	}

	/**
	 * Um nome errado não dá erro no navegador: o estilo só some.
	 *
	 * @param string $tipo  Tipo usado no nome da variável.
	 * @param string $grupo Grupo em settings.
	 * @param string $lista Lista dentro do grupo.
	 */
	#[DataProvider( 'predefinicoes' )]
	public function test_predefinicoes_usadas_existem( string $tipo, string $grupo, string $lista ): void {
		$existentes = array_column( self::tema()['settings'][ $grupo ][ $lista ], 'slug' );
		preg_match_all( "/--wp--preset--$tipo--([a-z]+)/", self::arquivo( 'style.css' ), $no_css );
		preg_match_all( "/var:preset\|$tipo\|([a-z]+)/", self::arquivo( 'theme.json' ), $no_json );

		$usadas = array_unique( array_merge( $no_css[1], $no_json[1] ) );
		self::assertNotEmpty( $usadas );
		self::assertSame( array(), array_values( array_diff( $usadas, $existentes ) ) );
	}
}
