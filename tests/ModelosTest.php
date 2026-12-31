<?php
/**
 * Testes dos modelos e das partes.
 *
 * @package Pragmatico
 */

namespace Pragmatico\Tests;

use PHPUnit\Framework\Attributes\DataProvider;

/**
 * Confere a marcação e a estrutura de cada página.
 */
final class ModelosTest extends CasoDeTeste {

	/**
	 * Todos os modelos do tema.
	 *
	 * @return array<string, array{string}>
	 */
	public static function modelos(): array {
		return self::listar( 'templates/*.html' );
	}

	/**
	 * O modelo e tudo o que ele inclui precisam ter blocos válidos.
	 *
	 * @param string $nome Nome do modelo.
	 */
	#[DataProvider( 'modelos' )]
	public function test_blocos_validos( string $nome ): void {
		self::assertBlocosValidos( self::arquivo( "templates/$nome.html" ) );
		self::assertBlocosValidos( self::montar( self::arquivo( "templates/$nome.html" ) ) );
	}

	/**
	 * Partes e padrões citados precisam existir.
	 *
	 * @param string $nome Nome do modelo.
	 */
	#[DataProvider( 'modelos' )]
	public function test_referencias_existem( string $nome ): void {
		$modelo = self::arquivo( "templates/$nome.html" );
		preg_match_all( '/wp:template-part \{"slug":"([\w-]+)"/', $modelo, $partes );
		preg_match_all( '/wp:pattern \{"slug":"pragmatico\/([\w-]+)"/', $modelo, $padroes );

		self::assertSame( array( 'lateral', 'rodape' ), $partes[1] );
		foreach ( $partes[1] as $parte ) {
			self::assertFileExists( self::TEMA . "/parts/$parte.html" );
		}
		foreach ( $padroes[1] as $padrao ) {
			self::assertFileExists( self::TEMA . "/patterns/$padrao.php" );
		}
	}

	/**
	 * Cada página tem um só título principal e uma só área de conteúdo.
	 *
	 * @param string $nome Nome do modelo.
	 */
	#[DataProvider( 'modelos' )]
	public function test_um_titulo_e_um_conteudo_principal( string $nome ): void {
		$pagina  = self::montar( self::arquivo( "templates/$nome.html" ) );
		$titulos = substr_count( $pagina, '<h1' )
			+ substr_count( $pagina, 'wp:post-title {"level":1}' )
			+ substr_count( $pagina, 'wp:query-title' );

		self::assertSame( 1, $titulos, 'A página deve ter exatamente um h1.' );
		self::assertSame( 1, substr_count( $pagina, '<main' ) );
	}
}
