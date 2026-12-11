<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Заводские дефолты секции. Перезаписано «Зарезервировать данные»
// из формы настроек (09.12.2026 17:32).
return array (
  'badge' => 'Реквизиты',
  'title' => 'Юридическая <span>информация</span>',
  'items' => 
  array (
    0 => 
    array (
      'text' => '<p><strong>Компания:</strong></p>',
    ),
    1 => 
    array (
      'text' => '<p><strong>ИНН / КПП:</strong></p>',
    ),
    2 => 
    array (
      'text' => '<p><strong>ОГРН:</strong></p>',
    ),
    3 => 
    array (
      'text' => '<p><strong>Юридический адрес:</strong></p>',
    ),
  ),
  'form_title' => 'Свяжитесь с нами',
  'form_text' => 'Оставьте заявку — мы перезвоним и ответим на вопросы',
  'form_shortcode' => '[contact-form-7 id="a5143be" title="Модалка"]',
);
