<?php
/**
 * Title: Наши продукты
 * Slug: itb/products
 * Categories: itb
 *
 * @package itb
 */

$itb_products = array(
	array(
		'id'     => 'product-logistics',
		'icon'   => 'icon-truck.svg',
		'title'  => 'Тендер.Логистика',
		'text'   => 'Тендерная площадка на логистические услуги: закупка авто- и железнодорожных перевозок с гибкой ролевой моделью, согласованием и контролем процедур.',
		'list'   => array( 'Тендеры, заявки перевозчиков и переторжка', 'Гибкая ролевая модель под оргструктуру предприятия', 'SaaS или On-Premise, аудит и контроль процедур' ),
		'button' => '<!-- wp:button {"className":"itb-btn-sm"} -->' . "\n" . '<div class="wp-block-button itb-btn-sm"><a class="wp-block-button__link wp-element-button" href="#logistics">Подробнее о платформе</a></div>' . "\n" . '<!-- /wp:button -->',
		'shot'   => 'logistics-tenders.png',
		'alt'    => 'Список тендеров в системе Тендер.Логистика',
	),
	array(
		'id'     => 'product-grs',
		'icon'   => 'icon-layers.svg',
		'title'  => 'Решения для ГРС',
		'text'   => 'Автоматизация сметной части работ на объектах газораспределительных станций и ИИ-распознавание товарно-транспортных накладных для ускорения учёта поставок.',
		'list'   => array( 'Автоматическое формирование смет', 'ИИ-распознавание ТТН (товарно-транспортных накладных)', 'Сокращение ручного ввода и ошибок в документообороте' ),
		'button' => '<!-- wp:button {"className":"itb-btn-sm"} -->' . "\n" . '<div class="wp-block-button itb-btn-sm"><a class="wp-block-button__link wp-element-button" href="#contact">Обсудить внедрение</a></div>' . "\n" . '<!-- /wp:button -->',
		'shot'   => 'mock-grs.svg',
		'alt'    => '',
	),
	array(
		'id'     => 'product-scpi',
		'icon'   => 'icon-shield.svg',
		'title'  => 'СЦПИ',
		'text'   => 'Система Цифровой Паспортизации Изделий. Полный трекинг каждой единицы продукции, гарантирующий защиту от контрафакта и прозрачность цепочки поставок.',
		'list'   => array( 'Генерация криптозащищённых цифровых паспортов на партию или изделие', 'Сквозной трекинг перемещений через RFID-метки и QR-кодирование', 'Бесшовная интеграция с государственными системами прослеживаемости' ),
		'button' => '<!-- wp:button {"className":"itb-btn-sm is-style-itb-ghost","linkTarget":"_blank","rel":"noopener noreferrer"} -->' . "\n" . '<div class="wp-block-button itb-btn-sm is-style-itb-ghost"><a class="wp-block-button__link wp-element-button" href="https://ankf.ru" target="_blank" rel="noopener noreferrer">Открыть портал системы</a></div>' . "\n" . '<!-- /wp:button -->',
		'shot'   => 'mock-scpi.svg',
		'alt'    => '',
	),
);
?>
<!-- wp:group {"tagName":"section","anchor":"products","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"backgroundColor":"light","layout":{"type":"constrained"}} -->
<section id="products" class="wp-block-group alignfull has-light-background-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:heading {"textAlign":"center","className":"is-style-itb-underline"} -->
<h2 class="wp-block-heading has-text-align-center is-style-itb-underline">Наши продукты</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center","className":"itb-lead"} -->
<p class="has-text-align-center itb-lead">Тендерная площадка на логистические услуги, решения для смет и документов на объектах ГРС и система цифровой паспортизации изделий.</p>
<!-- /wp:paragraph -->
<?php foreach ( $itb_products as $itb_p ) : ?>

<!-- wp:group {"anchor":"<?php echo esc_attr( $itb_p['id'] ); ?>","className":"itb-product","backgroundColor":"white","layout":{"type":"default"}} -->
<div id="<?php echo esc_attr( $itb_p['id'] ); ?>" class="wp-block-group itb-product has-white-background-color has-background"><!-- wp:columns {"verticalAlignment":"center","className":"itb-product__cols"} -->
<div class="wp-block-columns are-vertically-aligned-center itb-product__cols"><!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:group {"className":"itb-product__head","layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group itb-product__head"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"itb-icon"} -->
<figure class="wp-block-image size-full itb-icon"><img src="<?php echo itb_img( $itb_p['icon'] ); ?>" alt=""/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3,"className":"itb-product__title"} -->
<h3 class="wp-block-heading itb-product__title"><?php echo esc_html( $itb_p['title'] ); ?></h3>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"itb-muted"} -->
<p class="itb-muted"><?php echo esc_html( $itb_p['text'] ); ?></p>
<!-- /wp:paragraph -->

<?php echo itb_check_list( $itb_p['list'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?>

<!-- wp:buttons {"className":"itb-product__actions"} -->
<div class="wp-block-buttons itb-product__actions"><?php echo $itb_p['button']; // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
<!-- /wp:buttons --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:group {"className":"is-style-itb-window","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-itb-window"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo itb_img( $itb_p['shot'] ); ?>" alt="<?php echo esc_attr( $itb_p['alt'] ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
<?php endforeach; ?>
</section>
<!-- /wp:group -->
