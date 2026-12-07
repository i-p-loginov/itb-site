<?php
/**
 * Тема «ИТБ»: стили, скрипты, стили блоков, категория паттернов.
 *
 * @package itb
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'ITB_VERSION', wp_get_theme()->get( 'Version' ) );

add_action(
	'after_setup_theme',
	function () {
		add_theme_support( 'editor-styles' );
		add_editor_style( 'assets/css/theme.css' );
	}
);

add_action(
	'wp_enqueue_scripts',
	function () {
		wp_enqueue_style( 'itb-theme', get_theme_file_uri( 'assets/css/theme.css' ), array(), ITB_VERSION );
		wp_enqueue_script(
			'itb-theme',
			get_theme_file_uri( 'assets/js/theme.js' ),
			array(),
			ITB_VERSION,
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);
	}
);

add_action(
	'init',
	function () {
		register_block_pattern_category( 'itb', array( 'label' => 'ИТБ: разделы сайта' ) );

		$styles = array(
			'core/heading' => array(
				'itb-underline' => 'С красной чертой',
			),
			'core/list'    => array(
				'itb-check' => 'Галочки',
			),
			'core/button'  => array(
				'itb-dark-outline' => 'Контур тёмный',
				'itb-ghost'        => 'Бледный красный',
			),
			'core/group'   => array(
				'itb-window' => 'Окно браузера',
				'itb-tabs'   => 'Вкладки',
			),
		);
		foreach ( $styles as $block => $list ) {
			foreach ( $list as $name => $label ) {
				register_block_style(
					$block,
					array(
						'name'  => $name,
						'label' => $label,
					)
				);
			}
		}
	}
);

/**
 * Фавикон по умолчанию — логотип темы (если в «Настройках» не задан значок сайта).
 */
add_action(
	'wp_head',
	function () {
		if ( ! has_site_icon() ) {
			printf( '<link rel="icon" type="image/svg+xml" href="%s">' . "\n", esc_url( get_theme_file_uri( 'assets/images/logo.svg' ) ) );
		}
	}
);

/**
 * URL картинки из assets/images темы (для паттернов).
 *
 * @param string $file Имя файла.
 * @return string
 */
function itb_img( $file ) {
	return esc_url( get_theme_file_uri( 'assets/images/' . $file ) );
}

/**
 * Разметка блока «Список» со стилем «Галочки».
 *
 * @param string[] $items Пункты списка.
 * @return string
 */
function itb_check_list( array $items ) {
	$out = '<!-- wp:list {"className":"is-style-itb-check"} -->' . "\n" . '<ul class="wp-block-list is-style-itb-check">';
	foreach ( $items as $item ) {
		$out .= '<!-- wp:list-item -->' . "\n" . '<li>' . esc_html( $item ) . '</li>' . "\n" . '<!-- /wp:list-item -->';
	}
	return $out . '</ul>' . "\n" . '<!-- /wp:list -->';
}
