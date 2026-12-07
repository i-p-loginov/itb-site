<?php
/**
 * Title: Подвал сайта
 * Slug: itb/footer
 * Categories: footer
 * Block Types: core/template-part/footer
 * Inserter: no
 *
 * @package itb
 */
?>
<!-- wp:group {"className":"itb-footer","style":{"spacing":{"padding":{"top":"80px","bottom":"30px"}}},"backgroundColor":"dark","textColor":"white","layout":{"type":"constrained"}} -->
<div class="wp-block-group itb-footer has-white-color has-dark-background-color has-text-color has-background" style="padding-top:80px;padding-bottom:30px"><!-- wp:columns {"className":"itb-footer__cols"} -->
<div class="wp-block-columns itb-footer__cols"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"itb-footer__brand","layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group itb-footer__brand"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"itb-logo itb-logo--sm"} -->
<figure class="wp-block-image size-full itb-logo itb-logo--sm"><img src="<?php echo itb_img( 'logo-light.svg' ); ?>" alt=""/></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"className":"itb-footer__name"} -->
<p class="itb-footer__name">ООО «ИТБ»</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"itb-footer__muted"} -->
<p class="itb-footer__muted">Проектируем будущее промышленной логистики сегодня.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"className":"itb-footer__links"} -->
<div class="wp-block-column itb-footer__links"><!-- wp:heading {"level":4,"textColor":"white"} -->
<h4 class="wp-block-heading has-white-color has-text-color">Связь</h4>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><a href="tel:+74952563264">+7 (495) 256-32-64</a><br><a href="mailto:info@ankf.ru">info@ankf.ru</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"className":"itb-footer__links"} -->
<div class="wp-block-column itb-footer__links"><!-- wp:heading {"level":4,"textColor":"white"} -->
<h4 class="wp-block-heading has-white-color has-text-color">Навигация</h4>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><a href="<?php echo esc_url( home_url( '/#services' ) ); ?>">Услуги</a><br><a href="<?php echo esc_url( home_url( '/#contact' ) ); ?>">Контакты</a><br><a href="<?php echo esc_url( home_url( '/#legal' ) ); ?>">Реквизиты</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:paragraph {"align":"center","className":"itb-footer__bottom"} -->
<p class="has-text-align-center itb-footer__bottom">© 2026 ООО «ИТБ». Все права защищены.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
