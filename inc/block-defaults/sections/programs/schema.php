<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return array(
	'badge' => 'Сравнение программ',
	'title' => '<span>ВНЖ ОАЭ</span> и популярная альтернатива',
	'lead'  => 'Подбираем банк под ваш профиль. Ниже — стоимость и срок открытия.<br>Точный список готовим индивидуально.',
	'columns' => array(
		array( 'name' => 'Категория', 'flag' => 0, 'accent' => '' ),
		array( 'name' => 'ОАЭ', 'flag' => 0, 'accent' => '1' ),
		array( 'name' => 'Испания', 'flag' => 0, 'accent' => '' ),
		array( 'name' => 'Португалия', 'flag' => 0, 'accent' => '' ),
		array( 'name' => 'Мальта', 'flag' => 0, 'accent' => '' ),
	),
	'rows' => array(
		array(
			'criterion' => 'Срок оформления',
			'values' => array(
				array( 'text' => 'от 2 недель' ),
				array( 'text' => '1,5 месяца' ),
				array( 'text' => 'от 6 мес' ),
				array( 'text' => 'от 2 мес' ),
			),
		),
		array(
			'criterion' => 'Стоимость',
			'values' => array(
				array( 'text' => 'от 3 000 $' ),
				array( 'text' => 'от 3 000 €' ),
				array( 'text' => 'от 250 000 €' ),
				array( 'text' => 'от 150 000 €' ),
			),
		),
		array(
			'criterion' => 'Налог на мировой доход',
			'values' => array(
				array( 'text' => '0%' ),
				array( 'text' => 'от 19%' ),
				array( 'text' => 'от 20%' ),
				array( 'text' => 'от 15%' ),
			),
		),
		array(
			'criterion' => 'Налог на наследство',
			'values' => array(
				array( 'text' => '0%' ),
				array( 'text' => 'от 7,65%' ),
				array( 'text' => '10%' ),
				array( 'text' => '0%' ),
			),
		),
		array(
			'criterion' => 'Требование проживания',
			'values' => array(
				array( 'text' => 'Не требуется' ),
				array( 'text' => 'Есть' ),
				array( 'text' => 'Минимальное' ),
				array( 'text' => 'Минимальное' ),
			),
		),
	),
	'btn_text' => 'Открыть ВНЖ в ОАЭ',
	'btn_url'  => '#modal',
);
