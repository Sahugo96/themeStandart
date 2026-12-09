<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Сохранение «Дефолтов блоков» (основной язык и вкладки перевода).
 *
 * Обработчик общий для нескольких страниц настроек («Дефолты блоков»,
 * «Дефолты блоков контактов»), а форма каждой страницы содержит только
 * свои секции. Поэтому:
 * - $out стартует с ранее сохранённых данных: секции, которых нет в этой
 *   форме, не затираются (контакты, «Блоки для статей», video_bubble,
 *   schema-only ключи);
 * - переписываются только секции, пришедшие в POST (у каждой панели есть
 *   хотя бы одно всегда отправляемое поле, так что наличие ключа секции
 *   в $_POST означает «панель была в форме»);
 * - для перевода хранятся только секции этой формы: остальные при чтении
 *   берутся из основного языка (theme_settings_overlay).
 */
function tolstenko_save_block_defaults_from_request() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$lang = function_exists( 'theme_settings_admin_lang' ) ? theme_settings_admin_lang() : '';
	$is_translation = function_exists( 'theme_settings_is_translation' ) && theme_settings_is_translation( $lang );

	$raw = array();
	if ( isset( $_POST['tolstenko_block_defaults_json'] ) && is_string( $_POST['tolstenko_block_defaults_json'] ) && $_POST['tolstenko_block_defaults_json'] !== '' ) {
		$decoded = json_decode( wp_unslash( $_POST['tolstenko_block_defaults_json'] ), true );
		if ( is_array( $decoded ) ) {
			$raw = $decoded;
		}
	} elseif ( isset( $_POST['tolstenko_block_defaults'] ) ) {
		$raw = wp_unslash( $_POST['tolstenko_block_defaults'] );
	}
	if ( ! is_array( $raw ) ) {
		$raw = array();
	}

	// Явный список секций, присутствовавших в отправленной форме (позволяет сохранить
	// секцию с полностью удалённым повторителем, например hero_stats, когда в $raw нет ключа).
	$submitted_sections = array();
	if ( isset( $_POST['tolstenko_block_defaults_sections'] ) && is_array( $_POST['tolstenko_block_defaults_sections'] ) ) {
		foreach ( wp_unslash( $_POST['tolstenko_block_defaults_sections'] ) as $sec_key ) {
			$sec_key = sanitize_key( (string) $sec_key );
			if ( $sec_key !== '' ) {
				$submitted_sections[ $sec_key ] = true;
			}
		}
	}

	$section_keys = tolstenko_block_defaults_section_keys();

	$prev = get_option( 'tolstenko_block_defaults', array() );
	$out  = is_array( $prev ) ? $prev : array();

	// Секции, реально перезаписанные из этой формы (в них был save.php).
	$processed = array();

	foreach ( $section_keys as $section_key ) {
		// Секции нет в отправленной форме — оставляем её сохранённые значения.
		if ( ! array_key_exists( $section_key, $raw ) && ! isset( $submitted_sections[ $section_key ] ) ) {
			continue;
		}
		if ( ! array_key_exists( $section_key, $raw ) || ! is_array( $raw[ $section_key ] ) ) {
			$raw[ $section_key ] = array();
		}
		$save_file = tolstenko_block_defaults_section_file( $section_key, 'save.php' );
		if ( $save_file ) {
			// Секция строится с нуля: save.php может писать как целиком
			// ($out['key'] = array(...)), так и по-субключево
			// ($out['key']['field'] = ...), поэтому прежние субключи
			// не должны протекать в новое сохранение.
			$out[ $section_key ] = array();
			include $save_file;
			$processed[] = $section_key;
		}
	}

	// Перевод: обновляем только секции текущей формы, сохраняя переводы остальных страниц.
	if ( $is_translation ) {
		$form_out = array();
		foreach ( $processed as $section_key ) {
			if ( isset( $out[ $section_key ] ) ) {
				$form_out[ $section_key ] = $out[ $section_key ];
			}
		}
		theme_settings_save_translation( 'tolstenko_block_defaults', $lang, $form_out, theme_settings_post_id_keys(), true );
		return;
	}

	update_option( 'tolstenko_block_defaults', $out, false );

	// «Зарезервировать данные»: schema.php секций формы ← текущие значения
	// (только основной язык: schema — заводские дефолты основного языка).
	if ( ! empty( $_POST['tolstenko_defaults_snapshot'] ) ) {
		$GLOBALS['tolstenko_block_defaults_snapshot_report'] = tolstenko_block_defaults_write_schema(
			$out,
			$processed
		);
	}
}
