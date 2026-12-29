<?php
/**
 * Выводит скрытый H1 первым на странице, если заполнено мета-поле page_h1.
 * Только для страниц (post_type = page), страницы записей не затрагиваются.
 *
 * @var int $post_id Опционально: ID страницы (по умолчанию текущая).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$page_h1 = theme_get_page_h1();
if ( $page_h1 !== '' ) : ?>
	<h1 class="theme-hidden-h1"><?php echo esc_html( $page_h1 ); ?></h1>
<?php endif;
