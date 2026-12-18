<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="tolstenko-df-panel" data-panel="services_terms_slider" data-group="post_sliders">
			<?php $sts = $all['services_terms_slider'] ?? array(); ?>

			<div class="muted"><?php esc_html_e( 'Надзаголовок', 'tolstenko-theme' ); ?></div>
			<div class="row"><input type="text" name="tolstenko_block_defaults[services_terms_slider][subtitle]" value="<?php echo esc_attr( $sts['subtitle'] ?? '' ); ?>" style="width:100%" placeholder="Услуги"></div>

			<div class="muted"><?php esc_html_e( 'Заголовок (HTML, акцентная часть — в <span>)', 'tolstenko-theme' ); ?></div>
			<div class="row"><textarea name="tolstenko_block_defaults[services_terms_slider][title]" rows="2" style="width:100%" placeholder="Выберите <span>направление</span>"><?php echo esc_textarea( $sts['title'] ?? '' ); ?></textarea></div>

			<div class="muted"><?php esc_html_e( 'Текст под заголовком', 'tolstenko-theme' ); ?></div>
			<div class="row"><textarea name="tolstenko_block_defaults[services_terms_slider][text]" rows="3" style="width:100%"><?php echo esc_textarea( $sts['text'] ?? '' ); ?></textarea></div>

			<div class="muted"><?php esc_html_e( 'Количество услуг при выборе рубрики в фильтре (-1 = выводятся все)', 'tolstenko-theme' ); ?></div>
			<div class="row"><input type="number" min="-1" name="tolstenko_block_defaults[services_terms_slider][posts_per_page]" value="<?php echo esc_attr( (string) ( $sts['posts_per_page'] ?? 6 ) ); ?>" style="width:100%" placeholder="6"></div>
		</div>
