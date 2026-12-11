<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Заводские дефолты секции. Перезаписано «Зарезервировать данные»
// из формы настроек (09.12.2026 20:20).
return array (
  'badge' => 'Банки-партнёры',
  'title' => 'Где открываем <span>счёт</span>',
  'lead' => 'Подбираем банк под ваш профиль. Ниже — стоимость и срок открытия.<br>Точный список готовим индивидуально.',
  'items' => 
  array (
    0 => 
    array (
      'title' => 'Личный счёт для нерезидентов',
      'logo' => 131,
      'type_text' => 'Открытие личного счёта',
      'fact_1_label' => 'Стоимость',
      'fact_1_value' => '0 AED',
      'fact_2_label' => 'Срок',
      'fact_2_value' => '6 дней',
      'link_text' => 'Открыть счёт',
      'link_url' => '#modal',
    ),
    1 => 
    array (
      'title' => 'Корпоративный счёт',
      'logo' => 132,
      'type_text' => 'Открытие корпоративного счёта',
      'fact_1_label' => 'Стоимость',
      'fact_1_value' => '0 AED',
      'fact_2_label' => 'Срок',
      'fact_2_value' => '10 дней',
      'link_text' => 'Открыть счёт',
      'link_url' => '#modal',
    ),
    2 => 
    array (
      'title' => 'Личный счёт для нерезидентов',
      'logo' => 130,
      'type_text' => 'Открытие личного счёта',
      'fact_1_label' => 'Стоимость',
      'fact_1_value' => '0 AED',
      'fact_2_label' => 'Срок',
      'fact_2_value' => '2 дня',
      'link_text' => 'Открыть счёт',
      'link_url' => '#modal',
    ),
    3 => 
    array (
      'title' => 'Корпоративный счёт',
      'logo' => 133,
      'type_text' => 'Открытие корпоративного счёта',
      'fact_1_label' => 'Стоимость',
      'fact_1_value' => '0 AED',
      'fact_2_label' => 'Срок',
      'fact_2_value' => '35 дней',
      'link_text' => 'Открыть счёт',
      'link_url' => '#modal',
    ),
  ),
  'btn_text' => 'Открыть счёт в ОАЭ',
  'btn_url' => '#modal',
);
