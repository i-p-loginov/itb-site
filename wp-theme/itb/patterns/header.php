<?php
/**
 * Title: Шапка сайта
 * Slug: itb/header
 * Categories: header
 * Block Types: core/template-part/header
 * Inserter: no
 *
 * @package itb
 */
?>
<!-- wp:group {"className":"itb-header","layout":{"type":"constrained"}} -->
<div class="wp-block-group itb-header"><!-- wp:group {"className":"itb-header__inner","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group itb-header__inner"><!-- wp:group {"className":"itb-brand","layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group itb-brand"><!-- wp:image {"sizeSlug":"full","linkDestination":"custom","className":"itb-logo"} -->
<figure class="wp-block-image size-full itb-logo"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><img src="<?php echo itb_img( 'logo.svg' ); ?>" alt="Информационные технологии бизнеса — на главную"/></a></figure>
<!-- /wp:image -->

<!-- wp:site-title {"level":0} /--></div>
<!-- /wp:group -->

<!-- wp:navigation {"overlayMenu":"mobile","className":"itb-nav","layout":{"type":"flex","justifyContent":"right"}} -->
<!-- wp:navigation-link {"label":"О нас","url":"<?php echo esc_url( home_url( '/#about' ) ); ?>","kind":"custom","isTopLevelLink":true} /-->
<!-- wp:navigation-link {"label":"Услуги","url":"<?php echo esc_url( home_url( '/#services' ) ); ?>","kind":"custom","isTopLevelLink":true} /-->
<!-- wp:navigation-link {"label":"Продукты","url":"<?php echo esc_url( home_url( '/#products' ) ); ?>","kind":"custom","isTopLevelLink":true} /-->
<!-- wp:navigation-link {"label":"Логистика","url":"<?php echo esc_url( home_url( '/#logistics' ) ); ?>","kind":"custom","isTopLevelLink":true} /-->
<!-- wp:navigation-link {"label":"Контакты","url":"<?php echo esc_url( home_url( '/#contact' ) ); ?>","kind":"custom","isTopLevelLink":true} /-->
<!-- /wp:navigation --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
