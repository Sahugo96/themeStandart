<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Заводские дефолты секции. Перезаписано «Зарезервировать данные»
// из формы настроек (09.12.2026 20:20).
return array (
  'badge' => 'Сравнение программ',
  'title' => '<span>ВНЖ ОАЭ</span> и популярная альтернатива',
  'lead' => 'Подбираем банк под ваш профиль. Ниже — стоимость и срок открытия.<br>Точный список готовим индивидуально.',
  'columns' => 
  array (
    0 => 
    array (
      'name' => 'Категория',
      'flag' => 0,
      'accent' => '',
    ),
    1 => 
    array (
      'name' => 'ОАЭ',
      'flag' => 146,
      'accent' => '',
    ),
    2 => 
    array (
      'name' => 'Испания',
      'flag' => 212,
      'accent' => '',
    ),
    3 => 
    array (
      'name' => 'Португалия',
      'flag' => 211,
      'accent' => '',
    ),
    4 => 
    array (
      'name' => 'Мальта',
      'flag' => 213,
      'accent' => '',
    ),
  ),
  'rows' => 
  array (
    0 => 
    array (
      'criterion' => 'Срок оформления',
      'values' => 
      array (
        0 => 
        array (
          'text' => 'от 2 недель',
        ),
        1 => 
        array (
          'text' => '1,5 месяца',
        ),
        2 => 
        array (
          'text' => 'от 6 мес',
        ),
        3 => 
        array (
          'text' => 'от 2 мес',
        ),
      ),
    ),
    1 => 
    array (
      'criterion' => 'Стоимость',
      'values' => 
      array (
        0 => 
        array (
          'text' => 'от 3 000 $',
        ),
        1 => 
        array (
          'text' => 'от 3 000 €',
        ),
        2 => 
        array (
          'text' => 'от 250 000 €',
        ),
        3 => 
        array (
          'text' => 'от 150 000 €',
        ),
      ),
    ),
    2 => 
    array (
      'criterion' => 'Налог на мировой доход',
      'values' => 
      array (
        0 => 
        array (
          'text' => '0%',
        ),
        1 => 
        array (
          'text' => 'от 19%',
        ),
        2 => 
        array (
          'text' => 'от 20%',
        ),
        3 => 
        array (
          'text' => 'от 15%',
        ),
      ),
    ),
    3 => 
    array (
      'criterion' => 'Налог на наследство',
      'values' => 
      array (
        0 => 
        array (
          'text' => '0%',
        ),
        1 => 
        array (
          'text' => 'от 7,65%',
        ),
        2 => 
        array (
          'text' => '10%',
        ),
        3 => 
        array (
          'text' => '0%',
        ),
      ),
    ),
    4 => 
    array (
      'criterion' => 'Требование проживания',
      'values' => 
      array (
        0 => 
        array (
          'text' => 'Не требуется',
        ),
        1 => 
        array (
          'text' => 'Есть',
        ),
        2 => 
        array (
          'text' => 'Минимальное',
        ),
        3 => 
        array (
          'text' => 'Минимальное',
        ),
      ),
    ),
  ),
  'btn_text' => 'Открыть ВНЖ в ОАЭ',
  'btn_url' => '#modal',
);
