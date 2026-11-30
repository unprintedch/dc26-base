<?php
/**
 * Garde-fou parent/enfant.
 *
 * - Définit DC26_BASE_VERSION (version de dc26-base lue dans son style.css), utilisable
 *   par un enfant : if ( version_compare( DC26_BASE_VERSION, '2.1.0', '<' ) ) { ... }
 * - Compare cette version au fichier `base-version` de l'enfant actif (la base qu'il vise)
 *   et affiche une notice aux administrateurs si la base installée est d'une autre
 *   version majeure, ou plus ancienne que celle visée. N'agit jamais sur le front.
 *
 * Contrat : 00_PILOTAGE/docs/contrat-parent-enfant.md
 *
 * @package dc26
 */

declare(strict_types=1);

if ( ! defined( 'DC26_BASE_VERSION' ) ) {
	define( 'DC26_BASE_VERSION', (string) wp_get_theme( get_template() )->get( 'Version' ) );
}

/**
 * Version visée par l'enfant (contenu de `base-version`, ex. « v2.0.0 »), ou '' si absente.
 */
function dc26_child_target_base_version(): string {
	if ( ! is_child_theme() ) {
		return '';
	}
	$file = get_stylesheet_directory() . '/base-version';
	if ( ! is_readable( $file ) ) {
		return '';
	}
	$raw = trim( (string) file_get_contents( $file ) );
	return preg_match( '/^v?(\d+\.\d+\.\d+)/', $raw, $m ) ? $m[1] : '';
}

add_action( 'admin_notices', function (): void {
	if ( ! current_user_can( 'switch_themes' ) ) {
		return;
	}
	$target = dc26_child_target_base_version();
	if ( '' === $target || ! preg_match( '/^(\d+\.\d+\.\d+)/', DC26_BASE_VERSION, $m ) ) {
		return;
	}
	$installed = $m[1];

	$problem = '';
	if ( (int) explode( '.', $installed )[0] !== (int) explode( '.', $target )[0] ) {
		$problem = sprintf(
			/* translators: 1: installed base version, 2: version targeted by the child */
			__( 'dc26-base %1$s est installée, mais le thème enfant vise la version %2$s (version majeure différente : le site peut s\'afficher mal).', 'dc26-base' ),
			$installed,
			$target
		);
	} elseif ( version_compare( $installed, $target, '<' ) ) {
		$problem = sprintf(
			/* translators: 1: installed base version, 2: version targeted by the child */
			__( 'dc26-base %1$s est installée, mais le thème enfant exige au moins la version %2$s.', 'dc26-base' ),
			$installed,
			$target
		);
	}

	if ( '' !== $problem ) {
		printf( '<div class="notice notice-warning"><p>%s</p></div>', esc_html( $problem ) );
	}
} );
