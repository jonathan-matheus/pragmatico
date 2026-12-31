<?php
/**
 * Base dos testes do tema.
 *
 * @package Pragmatico
 */

namespace Pragmatico\Tests;

use Brain\Monkey;
use Brain\Monkey\Functions;
use Mockery\Adapter\Phpunit\MockeryPHPUnitIntegration;
use PHPUnit\Framework\TestCase;

/**
 * Simula o WordPress e oferece leitores para os arquivos do tema.
 */
abstract class CasoDeTeste extends TestCase {

	use MockeryPHPUnitIntegration;

	protected const TEMA = __DIR__ . '/../pragmatico';
	protected const SITE = 'https://exemplo.test';

	/**
	 * Simula as funções do WordPress que os padrões usam.
	 */
	protected function setUp(): void {
		parent::setUp();
		Monkey\setUp();
		Functions\stubEscapeFunctions();
		Functions\stubs(
			array(
				'home_url'           => static fn( string $caminho = '' ): string => self::SITE . $caminho,
				'get_theme_file_uri' => static fn( string $arquivo ): string => self::SITE . '/tema/' . $arquivo,
				'wp_date'            => static fn( string $formato ): string => gmdate( $formato, 1893456000 ), // Ano de 2030.
			)
		);
	}

	/**
	 * Desfaz as simulações.
	 */
	protected function tearDown(): void {
		Monkey\tearDown();
		parent::tearDown();
	}

	/**
	 * Executa um padrão e devolve a marcação gerada.
	 *
	 * @param string $nome Nome do arquivo, sem extensão.
	 */
	protected static function padrao( string $nome ): string {
		ob_start();
		include self::TEMA . "/patterns/$nome.php";
		return (string) ob_get_clean();
	}

	/**
	 * Lê um arquivo do tema.
	 *
	 * @param string $caminho Caminho a partir da pasta do tema.
	 */
	protected static function arquivo( string $caminho ): string {
		return (string) file_get_contents( self::TEMA . '/' . $caminho );
	}

	/**
	 * Monta a página como o WordPress faria, trocando partes e padrões pelo conteúdo.
	 *
	 * @param string $marcacao Marcação de um modelo ou parte.
	 */
	protected static function montar( string $marcacao ): string {
		$marcacao = preg_replace_callback(
			'/<!-- wp:template-part \{"slug":"([\w-]+)".*?\/-->/',
			static fn( array $m ): string => self::arquivo( "parts/$m[1].html" ),
			$marcacao
		);

		return (string) preg_replace_callback(
			'/<!-- wp:pattern \{"slug":"pragmatico\/([\w-]+)"\} \/-->/',
			static fn( array $m ): string => self::padrao( $m[1] ),
			(string) $marcacao
		);
	}

	/**
	 * Lista os arquivos de uma pasta do tema, no formato de provedor de dados.
	 *
	 * @param string $busca Padrão de busca, como "templates/*.html".
	 * @return array<string, array{string}>
	 */
	protected static function listar( string $busca ): array {
		$casos = array();
		foreach ( (array) glob( self::TEMA . '/' . $busca ) as $arquivo ) {
			$nome           = pathinfo( (string) $arquivo, PATHINFO_FILENAME );
			$casos[ $nome ] = array( $nome );
		}
		return $casos;
	}

	/**
	 * Confere se todo bloco aberto é fechado na ordem certa e se os atributos são JSON válido.
	 *
	 * @param string $marcacao Marcação de blocos.
	 */
	protected static function assertBlocosValidos( string $marcacao ): void {
		preg_match_all( '/<!--\s*(\/?)wp:([a-z0-9\/-]+)\s*(\{.*?\})?\s*(\/?)-->/s', $marcacao, $blocos, PREG_SET_ORDER );
		self::assertNotEmpty( $blocos, 'Nenhum bloco encontrado.' );
		self::assertSame( substr_count( $marcacao, '<!--' ), count( $blocos ), 'Há comentário que não é um bloco válido.' );

		$abertos = array();
		foreach ( $blocos as $bloco ) {
			list( , $fecha, $nome, $atributos, $sozinho ) = $bloco;

			if ( '' !== $atributos ) {
				self::assertTrue( json_validate( $atributos ), "Atributos inválidos em $nome: $atributos" );
			}
			if ( '/' === $fecha ) {
				self::assertSame( array_pop( $abertos ), $nome, "O bloco $nome foi fechado fora de ordem." );
			} elseif ( '' === $sozinho ) {
				$abertos[] = $nome;
			}
		}
		self::assertSame( array(), $abertos, 'Há blocos que não foram fechados.' );
	}
}
