<?php
/**
 * Testes dos padrões de blocos.
 *
 * @package Pragmatico
 */

namespace Pragmatico\Tests;

use PHPUnit\Framework\Attributes\DataProvider;

/**
 * Confere o cabeçalho, a marcação e os links de cada padrão.
 */
final class PadroesTest extends CasoDeTeste {

	/**
	 * Todos os padrões do tema.
	 *
	 * @return array<string, array{string}>
	 */
	public static function padroes(): array {
		return self::listar( 'patterns/*.php' );
	}

	/**
	 * Sem título ou com slug errado, o WordPress ignora o padrão.
	 *
	 * @param string $nome Nome do padrão.
	 */
	#[DataProvider( 'padroes' )]
	public function test_cabecalho( string $nome ): void {
		$codigo = self::arquivo( "patterns/$nome.php" );

		self::assertMatchesRegularExpression( '/^ \* Title: \S+/m', $codigo );
		self::assertMatchesRegularExpression( '/^ \* Slug: pragmatico\/' . preg_quote( $nome, '/' ) . '$/m', $codigo );
	}

	/**
	 * Bloco malformado aparece como erro no editor.
	 *
	 * @param string $nome Nome do padrão.
	 */
	#[DataProvider( 'padroes' )]
	public function test_blocos_validos( string $nome ): void {
		self::assertBlocosValidos( self::padrao( $nome ) );
	}

	/**
	 * O endereço do site não pode ficar fixo no código.
	 *
	 * @param string $nome Nome do padrão.
	 */
	#[DataProvider( 'padroes' )]
	public function test_nao_tem_endereco_fixo( string $nome ): void {
		self::assertDoesNotMatchRegularExpression( '#https?://(localhost|pragmatico\.dev)#', self::arquivo( "patterns/$nome.php" ) );
	}

	/**
	 * O menu aponta para seções que existem na página inicial.
	 */
	public function test_menu_aponta_para_secoes_existentes(): void {
		$inicial = self::montar( self::arquivo( 'templates/front-page.html' ) );
		preg_match_all( '/"url":"' . preg_quote( self::SITE, '/' ) . '\/#([\w-]+)"/', self::padrao( 'lateral' ), $ancoras );

		self::assertSame( array( 'projetos', 'experiencia' ), $ancoras[1] );
		foreach ( $ancoras[1] as $ancora ) {
			self::assertStringContainsString( "id=\"$ancora\"", $inicial );
		}
	}

	/**
	 * O botão e os links de contato abrem um e-mail.
	 */
	public function test_contato_por_email(): void {
		self::assertStringContainsString( 'href="mailto:john@pragmatico.dev?subject=Contato%20pelo%20site">Falar comigo</a>', self::padrao( 'lateral' ) );
		self::assertStringContainsString( 'href="mailto:john@pragmatico.dev"', self::padrao( 'contato' ) );
	}

	/**
	 * O ano do rodapé acompanha a data atual.
	 */
	public function test_rodape_mostra_o_ano_atual(): void {
		self::assertStringContainsString( '© 2030 Pragmatico', self::padrao( 'rodape' ) );
	}
}
