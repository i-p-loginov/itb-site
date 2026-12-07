<?php
/**
 * Title: Цифровая логистика (возможности, вкладки, галерея)
 * Slug: itb/logistics
 * Categories: itb
 *
 * @package itb
 */

$itb_caps = array(
	array(
		'title' => 'Тендеры на перевозки',
		'text'  => 'Полный цикл процедуры: черновик, публикация, сбор заявок, изменение условий, переторжка, досрочное завершение и экспорт.',
		'list'  => array( 'Маршрут, груз, требования к транспорту (авто / ЖД)', 'Типы процедур: мониторинг и доставка', 'Копирование тендеров и вложения к процедуре' ),
	),
	array(
		'title' => 'Заявки перевозчиков',
		'text'  => 'Транспортные компании видят доступные тендеры по типу транспорта и подают ценовые предложения.',
		'list'  => array( 'Подача, редактирование и отзыв заявки до дедлайна', 'Стоимость, валюта, НДС и комментарии', 'Фильтры по статусу заявки и инициатору' ),
	),
	array(
		'title' => 'Согласование и выбор победителя',
		'text'  => 'Многоступенчатый контур согласования с гибкой ролевой моделью: права и этапы настраиваются под оргструктуру предприятия — от менеджера отдела логистики до начальника отдела логистики, финансовой экспертизы и коллегиального решения.',
		'list'  => array( 'Роли и доступы под подразделения и должности заказчика', 'Статусы процедуры от черновика до завершения', 'Экспорт заявок и контроль договоров контрагентов' ),
	),
	array(
		'title' => 'Комиссии, контроль и администрирование',
		'text'  => 'Коллегиальное голосование с протоколами, контроль контрагентов и аудит процедур, а также управление организациями и пользователями.',
		'list'  => array( 'Шаблоны комиссий, голосование и выгрузка протокола', 'Контрагенты, журнал аудита, подозрительные процедуры', 'Юрлица, пользователи и справочник типов транспорта' ),
	),
);

$itb_shots = array(
	array( 'logistics-tenders.png', 'Список тендеров в системе Тендер.Логистика', 'Реестр тендеров', 'Фильтры, статусы процедур и управление перевозками' ),
	array( 'logistics-audit.png', 'Журнал аудита в системе Тендер.Логистика', 'Журнал аудита', 'Глобальный лог действий пользователей в системе' ),
);

$itb_b2b = array(
	array(
		'title' => 'SaaS-модель',
		'text'  => 'Мгновенное развёртывание в облаке ИТБ. Поддержка, обновления и безопасность включены в стоимость подписки.',
		'list'  => array( 'Быстрый старт без инфраструктуры на стороне заказчика', 'Централизованные обновления и мониторинг', 'Единая точка доступа для филиалов холдинга' ),
	),
	array(
		'title' => 'On-Premise',
		'text'  => 'Установка в закрытый контур вашей компании. Полный контроль над данными и глубокая интеграция с локальными ERP.',
		'list'  => array( 'Размещение во внутреннем контуре безопасности', 'Интеграция с корпоративными ERP и справочниками', 'Полный контроль политик доступа и хранения данных' ),
	),
);
?>
<!-- wp:group {"tagName":"section","anchor":"logistics","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<section id="logistics" class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:heading {"textAlign":"center","className":"is-style-itb-underline"} -->
<h2 class="wp-block-heading has-text-align-center is-style-itb-underline">Цифровая логистика</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center","className":"itb-lead"} -->
<p class="has-text-align-center itb-lead">Платформа «Тендер.Логистика» — закупка авто- и железнодорожных перевозок с гибкой ролевой моделью под оргструктуру предприятия, согласованием и контролем процедур.</p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"itb-cells itb-cells--2","layout":{"type":"default"}} -->
<div class="wp-block-group itb-cells itb-cells--2">
<?php foreach ( $itb_caps as $itb_c ) : ?>
<!-- wp:group {"tagName":"article","className":"itb-cell","backgroundColor":"light","layout":{"type":"default"}} -->
<article class="wp-block-group itb-cell has-light-background-color has-background"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo esc_html( $itb_c['title'] ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"itb-muted"} -->
<p class="itb-muted"><?php echo esc_html( $itb_c['text'] ); ?></p>
<!-- /wp:paragraph -->

<?php echo itb_check_list( $itb_c['list'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></article>
<!-- /wp:group -->
<?php endforeach; ?>
</div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-itb-tabs","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-itb-tabs"><!-- wp:group {"className":"itb-tab","layout":{"type":"default"}} -->
<div class="wp-block-group itb-tab"><!-- wp:heading {"level":3,"className":"itb-tab__title"} -->
<h3 class="wp-block-heading itb-tab__title">Интерфейс системы</h3>
<!-- /wp:heading -->

<!-- wp:columns {"className":"itb-gallery"} -->
<div class="wp-block-columns itb-gallery">
<?php foreach ( $itb_shots as $itb_g ) : ?>
<!-- wp:column -->
<div class="wp-block-column"><!-- wp:image {"lightbox":{"enabled":true},"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo itb_img( $itb_g[0] ); ?>" alt="<?php echo esc_attr( $itb_g[1] ); ?>"/><figcaption class="wp-element-caption"><strong><?php echo esc_html( $itb_g[2] ); ?></strong><br><?php echo esc_html( $itb_g[3] ); ?></figcaption></figure>
<!-- /wp:image --></div>
<!-- /wp:column -->
<?php endforeach; ?>
</div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"itb-tab","layout":{"type":"default"}} -->
<div class="wp-block-group itb-tab"><!-- wp:heading {"level":3,"className":"itb-tab__title"} -->
<h3 class="wp-block-heading itb-tab__title">Варианты продажи</h3>
<!-- /wp:heading -->

<!-- wp:columns {"className":"itb-b2b"} -->
<div class="wp-block-columns itb-b2b">
<?php foreach ( $itb_b2b as $itb_b ) : ?>
<!-- wp:column {"className":"itb-b2b__card","backgroundColor":"light"} -->
<div class="wp-block-column itb-b2b__card has-light-background-color has-background"><!-- wp:heading {"level":4} -->
<h4 class="wp-block-heading"><?php echo esc_html( $itb_b['title'] ); ?></h4>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"itb-muted"} -->
<p class="itb-muted"><?php echo esc_html( $itb_b['text'] ); ?></p>
<!-- /wp:paragraph -->

<?php echo itb_check_list( $itb_b['list'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
<!-- /wp:column -->
<?php endforeach; ?>
</div>
<!-- /wp:columns --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
