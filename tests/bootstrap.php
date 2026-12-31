<?php
/**
 * Prepara os testes. O WordPress não é carregado: o Brain Monkey simula as funções dele.
 *
 * @package Pragmatico
 */

defined( 'ABSPATH' ) || define( 'ABSPATH', dirname( __DIR__ ) . '/' ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedConstantFound -- Constante do WordPress.

require_once dirname( __DIR__ ) . '/vendor/autoload.php';
