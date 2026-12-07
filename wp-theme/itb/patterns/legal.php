<?php
/**
 * Title: Реквизиты
 * Slug: itb/legal
 * Categories: itb
 *
 * @package itb
 */

$itb_legal = array(
	'Наименование' => 'ООО «Информационные Технологии Бизнеса»',
	'ИНН/КПП'      => '3311023060 / 781001001',
	'ОГРН'         => '1213300004543',
	'Юр. адрес'    => '196128, г. Санкт-Петербург, Московский пр-кт, д. 151, корп. 2, лит. А',
	'Банк'         => 'АО «Газпромбанк», г. Москва',
	'Р/С'          => '40702810900000005818',
);
?>
<!-- wp:group {"tagName":"section","anchor":"legal","align":"full","className":"itb-legal","style":{"spacing":{"padding":{"top":"60px","bottom":"60px"}}},"backgroundColor":"light-2","layout":{"type":"constrained"}} -->
<section id="legal" class="wp-block-group alignfull itb-legal has-light-2-background-color has-background" style="padding-top:60px;padding-bottom:60px"><!-- wp:heading {"textAlign":"center","className":"is-style-itb-underline itb-legal__title"} -->
<h2 class="wp-block-heading has-text-align-center is-style-itb-underline itb-legal__title">Реквизиты</h2>
<!-- /wp:heading -->

<!-- wp:group {"className":"itb-legal__card","backgroundColor":"white","layout":{"type":"default"}} -->
<div class="wp-block-group itb-legal__card has-white-background-color has-background">
<?php foreach ( $itb_legal as $itb_label => $itb_value ) : ?>
<!-- wp:group {"className":"itb-legal__item","layout":{"type":"default"}} -->
<div class="wp-block-group itb-legal__item"><!-- wp:paragraph {"className":"itb-label"} -->
<p class="itb-label"><?php echo esc_html( $itb_label ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php echo esc_html( $itb_value ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<?php endforeach; ?>
</div>
<!-- /wp:group --></section>
<!-- /wp:group -->
