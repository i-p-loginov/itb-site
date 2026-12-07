<?php
/**
 * Title: Услуги и решения
 * Slug: itb/services
 * Categories: itb
 *
 * @package itb
 */

$itb_services = array(
	array(
		'num'   => '01',
		'title' => 'Цифровая логистика и тендеры',
		'text'  => 'Платформа «Тендер.Логистика»: полный цикл закупки перевозок — от публикации тендера до согласования, голосования и контроля контрагентов.',
		'list'  => array( 'Тендеры, заявки перевозчиков и переторжка', 'Гибкая ролевая модель под оргструктуру предприятия', 'SaaS или On-Premise, аудит и контроль процедур' ),
		'link'  => '#logistics',
	),
	array(
		'num'   => '02',
		'title' => 'Автоматизация смет для ГРС',
		'text'  => 'Решения для газораспределительных станций: автоматическое формирование смет и ИИ-распознавание товарно-транспортных накладных.',
		'list'  => array( 'Автоматическое формирование смет', 'ИИ-распознавание ТТН', 'Ускорение документооборота на объектах ГРС' ),
		'link'  => '#product-grs',
	),
	array(
		'num'   => '03',
		'title' => 'СЦПИ — цифровая паспортизация',
		'text'  => 'Система цифровой паспортизации изделий: трекинг каждой единицы продукции, защита от контрафакта и прозрачность цепочки поставок.',
		'list'  => array( 'Криптозащищённые цифровые паспорта', 'Трекинг через RFID и QR-кодирование', 'Интеграция с госсистемами прослеживаемости' ),
		'link'  => '#product-scpi',
	),
);
?>
<!-- wp:group {"tagName":"section","anchor":"services","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"backgroundColor":"light","layout":{"type":"constrained"}} -->
<section id="services" class="wp-block-group alignfull has-light-background-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:heading {"textAlign":"center","className":"is-style-itb-underline"} -->
<h2 class="wp-block-heading has-text-align-center is-style-itb-underline">Услуги и решения</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center","className":"itb-lead"} -->
<p class="has-text-align-center itb-lead">Три направления, на которых строится работа ООО «ИТБ»: транспортная логистика, автоматизация смет и документов для ГРС и цифровая паспортизация изделий.</p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"itb-cells itb-cells--3","layout":{"type":"default"}} -->
<div class="wp-block-group itb-cells itb-cells--3">
<?php foreach ( $itb_services as $itb_s ) : ?>
<!-- wp:group {"tagName":"article","className":"itb-cell","backgroundColor":"white","layout":{"type":"default"}} -->
<article class="wp-block-group itb-cell has-white-background-color has-background"><!-- wp:paragraph {"className":"itb-num"} -->
<p class="itb-num"><?php echo esc_html( $itb_s['num'] ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo esc_html( $itb_s['title'] ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"itb-muted"} -->
<p class="itb-muted"><?php echo esc_html( $itb_s['text'] ); ?></p>
<!-- /wp:paragraph -->

<?php echo itb_check_list( $itb_s['list'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?>

<!-- wp:paragraph {"className":"itb-more"} -->
<p class="itb-more"><a href="<?php echo esc_attr( $itb_s['link'] ); ?>">Подробнее</a></p>
<!-- /wp:paragraph --></article>
<!-- /wp:group -->
<?php endforeach; ?>
</div>
<!-- /wp:group --></section>
<!-- /wp:group -->
