<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="tolstenko-df-panel" data-panel="services_terms_slider" data-group="post_sliders">
			<?php $sts = $all['services_terms_slider'] ?? array(); ?>
			<p class="description"><?php esc_html_e( 'Секция «Слайдер рубрик услуг»: рубрики услуг карточками, 1в1 со «Слайдером услуг». Заголовок карточки — название рубрики, «Подробнее» — страница рубрики. Текст, стоимость и изображение карточки — на странице редактирования рубрики (вкладка «Карточка рубрики»).', 'tolstenko-theme' ); ?></p>

			<div class="muted"><?php esc_html_e( '1. Надзаголовок', 'tolstenko-theme' ); ?></div>
			<div class="row"><input type="text" name="tolstenko_block_defaults[services_terms_slider][subtitle]" value="<?php echo esc_attr( $sts['subtitle'] ?? '' ); ?>" style="width:100%" placeholder="Услуги"></div>

			<div class="muted"><?php esc_html_e( '2. Заголовок (HTML, акцентная часть — в <span>)', 'tolstenko-theme' ); ?></div>
			<div class="row"><textarea name="tolstenko_block_defaults[services_terms_slider][title]" rows="2" style="width:100%" placeholder="Выберите <span>направление</span>"><?php echo esc_textarea( $sts['title'] ?? '' ); ?></textarea></div>

			<div class="muted"><?php esc_html_e( '3. Текст под заголовком', 'tolstenko-theme' ); ?></div>
			<div class="row"><textarea name="tolstenko_block_defaults[services_terms_slider][text]" rows="3" style="width:100%"><?php echo esc_textarea( $sts['text'] ?? '' ); ?></textarea></div>
		</div>
