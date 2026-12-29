<?php 

defined('ABSPATH') || exit;

add_filter('upload_mimes', 'svg_upload_allow');

# Добавляет SVG в список разрешенных для загрузки файлов (только администраторам).
function svg_upload_allow($mimes)
{
	if (current_user_can('manage_options')) {
		$mimes['svg'] = 'image/svg+xml';
	} else {
		unset($mimes['svg'], $mimes['svgz']);
	}

	return $mimes;
}

/**
 * Базовая проверка содержимого загружаемого SVG: наличие корневого <svg> и отсутствие
 * скриптов/событий/XXE/foreignObject.
 *
 * @param string $file Путь к временному файлу.
 * @return bool
 */
function theme_is_safe_svg_file($file)
{
	if (!is_string($file) || $file === '' || !is_readable($file)) {
		return false;
	}

	$content = file_get_contents($file);
	if (!is_string($content) || $content === '') {
		return false;
	}

	if (!preg_match('/<svg\b/i', $content)) {
		return false;
	}

	// Отклоняем потенциально опасные конструкции (XSS / XXE).
	if (preg_match('/<\s*script\b|<\s*foreignObject\b|<!ENTITY\b|\bon[a-z]+\s*=|javascript\s*:/i', $content)) {
		return false;
	}

	return true;
}

add_filter('wp_check_filetype_and_ext', 'fix_svg_mime_type', 10, 5);

# Исправление MIME типа и строгая проверка прав для SVG файлов (включая среды без fileinfo).
function fix_svg_mime_type($data, $file, $filename, $mimes, $real_mime = '')
{
	$ext_is_svg  = ('.svg' === strtolower(substr((string) $filename, -4)));
	$mime_is_svg = in_array($real_mime, ['image/svg', 'image/svg+xml'], true)
		|| (($data['ext'] ?? '') === 'svg')
		|| (($data['type'] ?? '') === 'image/svg+xml');

	if ($ext_is_svg || $mime_is_svg) {
		if (current_user_can('manage_options') && theme_is_safe_svg_file($file)) {
			$data['ext']  = 'svg';
			$data['type'] = 'image/svg+xml';
		} else {
			$data['ext']  = false;
			$data['type'] = false;
		}
	}

	return $data;
}

