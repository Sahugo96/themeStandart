<?php
/**
 * Нативное мета-поле «H1» для страниц (page).
 *
 * Используются нативные мета-поля WordPress (get_post_meta / update_post_meta),
 * без ACF. Поле добавляется только на страницы (post_type = page),
 * страницы записей (single.php, single-blog.php, single-service.php) не затрагиваются.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Регистрирует метабокс H1 для страниц.
 */
add_action( 'add_meta_boxes', 'tolstenko_page_h1_add_metabox' );
add_action( 'save_post_page', 'tolstenko_page_h1_save_metabox', 10, 2 );

function tolstenko_page_h1_add_metabox() {
	add_meta_box(
		'tolstenko_page_h1_field',
		__( 'Заголовок H1 (скрытый)', 'tolstenko-theme' ),
		'tolstenko_page_h1_render_metabox',
		'page',
		'normal',
		'default'
	);
}

/**
 * Возвращает значение мета-поля H1 для страницы.
 *
 * @param int $post_id Post ID (0 = текущая запись).
 * @return string
 */
function theme_get_page_h1( $post_id = 0 ) {
	$post_id = $post_id ? (int) $post_id : (int) get_the_ID();

	return $post_id ? trim( (string) get_post_meta( $post_id, 'page_h1', true ) ) : '';
}

/**
 * Отображает метабокс H1 на странице редактирования.
 *
 * @param WP_Post $post Post.
 */
function tolstenko_page_h1_render_metabox( $post ) {
	wp_nonce_field( 'tolstenko_page_h1_save', 'tolstenko_page_h1_nonce' );

	$h1 = theme_get_page_h1( $post->ID );
	?>
	<style>
		.tolstenko-page-h1-box .tolstenko-page-h1-field{margin:0 0 14px}
		.tolstenko-page-h1-box .tolstenko-page-h1-field input[type=text]{width:100%}
		.tolstenko-page-h1-box .description{color:#646970;margin:4px 0 0}
	</style>

	<div class="tolstenko-page-h1-box">
		<p class="tolstenko-page-h1-field">
			<label for="tolstenko_page_h1"><strong><?php esc_html_e( 'Заголовок H1 (скрытый на странице)', 'tolstenko-theme' ); ?></strong></label><br>
			<input type="text" id="tolstenko_page_h1" name="tolstenko_page_h1" value="<?php echo esc_attr( $h1 ); ?>" placeholder="<?php esc_attr_e( 'Пусто = не выводить скрытый H1', 'tolstenko-theme' ); ?>">
			<span class="description"> </span>
		</p>
	</div>
	<?php
}

/**
 * Сохраняет значение мета-поля H1.
 *
 * @param int     $post_id Post ID.
 * @param WP_Post $post    Post.
 */
function tolstenko_page_h1_save_metabox( $post_id, $post ) {
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! isset( $_POST['tolstenko_page_h1_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['tolstenko_page_h1_nonce'] ) ), 'tolstenko_page_h1_save' ) ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$h1 = isset( $_POST['tolstenko_page_h1'] ) ? sanitize_text_field( wp_unslash( $_POST['tolstenko_page_h1'] ) ) : '';
	if ( $h1 !== '' ) {
		update_post_meta( $post_id, 'page_h1', $h1 );
	} else {
		delete_post_meta( $post_id, 'page_h1' );
	}
}
