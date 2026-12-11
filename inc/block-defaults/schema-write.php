<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * «Зарезервировать данные»: перезаписывает schema.php секций текущими
 * значениями формы настроек — они становятся новыми заводскими дефолтами.
 *
 * Вызывается из tolstenko_save_block_defaults_from_request() после сохранения
 * опции, только для секций, пришедших в POST, и только для основного языка
 * (schema.php — языконезависимые заводские значения основного языка).
 *
 * Данные перед этим прошли санитизацию в save.php секций, а var_export()
 * выдаёт безопасные PHP-литералы (строки в кавычках с экранированием),
 * поэтому инъекция кода в файл невозможна.
 *
 * @param array    $out          Санитизированные данные всех секций (handler).
 * @param string[] $section_keys Секции, которые были в отправленной форме.
 * @return array{written: string[], failed: string[]}
 */
function tolstenko_block_defaults_write_schema( array $out, array $section_keys ) {
	$report = array(
		'written' => array(),
		'failed'  => array(),
	);

	foreach ( $section_keys as $section_key ) {
		$schema_file = tolstenko_block_defaults_section_file( $section_key, 'schema.php' );
		if ( ! $schema_file || ! isset( $out[ $section_key ] ) || ! is_array( $out[ $section_key ] ) ) {
			continue;
		}

		$code = "<?php\n"
			. "if ( ! defined( 'ABSPATH' ) ) {\n"
			. "\texit;\n"
			. "}\n\n"
			. "// Заводские дефолты секции. Перезаписано «Зарезервировать данные»\n"
			. "// из формы настроек (" . date_i18n( 'd.m.Y H:i' ) . ").\n"
			. 'return ' . var_export( $out[ $section_key ], true ) . ";\n";

		// Атомарная запись: сначала во временный файл, затем rename.
		// Обрыв записи не оставит побитый schema.php. Ошибки файловой
		// системы не всплывают ворнингами — попадают в отчёт failed.
		$tmp_file = $schema_file . '.tmp';
		$written  = false;

		if ( false !== @file_put_contents( $tmp_file, $code ) ) {
			$written = @rename( $tmp_file, $schema_file );
			if ( ! $written ) {
				@unlink( $tmp_file );
				// Фолбэк: rename не сработал (например, на Windows-хостинге) — пишем напрямую.
				$written = false !== @file_put_contents( $schema_file, $code );
			}
		}

		if ( $written ) {
			$report['written'][] = $section_key;
		} else {
			$report['failed'][] = $section_key;
		}
	}

	return $report;
<<<<<<< HEAD
}
=======
}
>>>>>>> 2c84c89c9fe7e5e3f405c92a5795d92174d606ba
