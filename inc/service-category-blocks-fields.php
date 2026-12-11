<?php
/**
 * Поля таксономии «Рубрики услуг» (service_cat): контент блоков страницы-хаба.
 *
 * По образцу koritan (acf-service-category-fields.php):
 *  - хук service_cat_edit_form_fields — табы + панели полей блока;
 *  - хук edited_service_cat — сохранение в терм-мету _tolstenko_sc_blocks;
 *  - фронт: theme_sc_merge_term_data() подставляет терм-мету в данные блока
 *    перед set_query_var() в blocks/{slug}/template.php.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const TOLSTENKO_SC_BLOCKS_META = '_tolstenko_sc_blocks';
const TOLSTENKO_SC_CARD_META = '_tolstenko_service_cat_card';

add_action( 'service_cat_edit_form_fields', 'theme_service_category_blocks_fields', 20 );
add_action( 'edited_service_cat', 'theme_save_service_category_blocks_fields', 20 );
add_action( 'admin_enqueue_scripts', 'theme_service_category_blocks_assets' );

/**
 * Конфиг блоков: slug блока → заголовок таба + поля.
 * Имена полей совпадают с ключами {slug}_data в blocks/{slug}/template.php —
 * слияние на фронте идёт по ним напрямую.
 *
 * Типы полей: text (однострочный, HTML), textarea (HTML), image (ID вложения),
 * rows (повторитель; subfields: text/textarea/image).
 */
function theme_sc_category_blocks_config(): array {
	$icon_item = [
		'icon'  => [ 'type' => 'image', 'label' => 'Иконка' ],
		'title' => [ 'type' => 'text', 'label' => 'Заголовок' ],
		'text'  => [ 'type' => 'textarea', 'label' => 'Текст' ],
	];

	return [
		'main-hero'       => [
			'title'  => 'Главный баннер',
			'fields' => [
				'badge'            => [ 'type' => 'text', 'label' => 'Бейдж (HTML)' ],
				'title'            => [ 'type' => 'textarea', 'label' => 'Заголовок (HTML)' ],
				'text'             => [ 'type' => 'textarea', 'label' => 'Текст (HTML)' ],
				'btn_text'         => [ 'type' => 'text', 'label' => 'Текст кнопки' ],
				'btn_subtext'      => [ 'type' => 'text', 'label' => 'Подпись под кнопкой' ],
				'promo_text'       => [ 'type' => 'textarea', 'label' => 'Промо-текст (HTML)' ],
				'person_name'      => [ 'type' => 'text', 'label' => 'Имя персоны' ],
				'person_position'  => [ 'type' => 'text', 'label' => 'Должность персоны' ],
				'present_image_id' => [ 'type' => 'image', 'label' => 'Картинка подарка' ],
				'image_id'         => [ 'type' => 'image', 'label' => 'Основное изображение' ],
				'items'            => [
					'type'      => 'rows',
					'label'     => 'Пункты списка',
					'subfields' => [
						'title' => [ 'type' => 'text', 'label' => 'Заголовок' ],
						'text'  => [ 'type' => 'textarea', 'label' => 'Текст' ],
					],
				],
			],
		],
		'hero-stats'      => [
			'title'  => 'Цифры под hero',
			'fields' => [
				'items' => [
					'type'      => 'rows',
					'label'     => 'Цифры',
					'subfields' => [
						'num'   => [ 'type' => 'text', 'label' => 'Число' ],
						'label' => [ 'type' => 'text', 'label' => 'Подпись' ],
					],
				],
			],
		],
		'situations'      => [
			'title'  => 'Ситуации',
			'fields' => [
				'badge' => [ 'type' => 'text', 'label' => 'Бейдж (HTML)' ],
				'title' => [ 'type' => 'textarea', 'label' => 'Заголовок (HTML)' ],
				'items' => [
					'type'      => 'rows',
					'label'     => 'Карточки ситуаций',
					'subfields' => [
						'title' => [ 'type' => 'text', 'label' => 'Заголовок' ],
						'text'  => [ 'type' => 'textarea', 'label' => 'Текст' ],
					],
				],
			],
		],
		'goals'           => [
			'title'  => 'Цели (с какой целью нужен ВНЖ)',
			'fields' => [
				'badge' => [ 'type' => 'text', 'label' => 'Бейдж (HTML)' ],
				'title' => [ 'type' => 'textarea', 'label' => 'Заголовок (HTML)' ],
				'text'  => [ 'type' => 'textarea', 'label' => 'Текст (HTML)' ],
				'items' => [ 'type' => 'rows', 'label' => 'Пункты', 'subfields' => $icon_item ],
			],
		],
		'flagship'        => [
			'title'  => 'Флагманские программы',
			'fields' => [
				'badge'        => [ 'type' => 'text', 'label' => 'Бейдж (HTML)' ],
				'title'        => [ 'type' => 'textarea', 'label' => 'Заголовок (HTML)' ],
				'table_title'  => [ 'type' => 'text', 'label' => 'Заголовок таблицы «Другие программы»' ],
				'row_btn_text' => [ 'type' => 'text', 'label' => 'Текст кнопки строки таблицы' ],
				'foot_text'    => [ 'type' => 'textarea', 'label' => 'Текст под таблицей (HTML)' ],
				'btn_text'     => [ 'type' => 'text', 'label' => 'Текст кнопки' ],
				'btn_url'      => [ 'type' => 'text', 'label' => 'Ссылка кнопки' ],
			],
		],
		'programs'        => [
			'title'  => 'Сравнение программ',
			'fields' => [
				'badge'    => [ 'type' => 'text', 'label' => 'Бейдж (HTML)' ],
				'title'    => [ 'type' => 'textarea', 'label' => 'Заголовок (HTML)' ],
				'lead'     => [ 'type' => 'textarea', 'label' => 'Текст под заголовком (HTML)' ],
				'btn_text' => [ 'type' => 'text', 'label' => 'Текст кнопки' ],
				'btn_url'  => [ 'type' => 'text', 'label' => 'Ссылка кнопки' ],
			],
		],
		'compare'         => [
			'title'  => 'Сравнение',
			'fields' => [
				'subtitle'  => [ 'type' => 'text', 'label' => 'Бейдж (HTML)' ],
				'title'     => [ 'type' => 'textarea', 'label' => 'Заголовок (HTML)' ],
				'text'      => [ 'type' => 'textarea', 'label' => 'Текст (HTML)' ],
				'foot_text' => [ 'type' => 'textarea', 'label' => 'Текст под таблицей (HTML)' ],
				'btn_text'  => [ 'type' => 'text', 'label' => 'Текст кнопки' ],
			],
		],
		'result'          => [
			'title'  => 'Результат',
			'fields' => [
				'subtitle' => [ 'type' => 'text', 'label' => 'Бейдж (HTML)' ],
				'title'    => [ 'type' => 'textarea', 'label' => 'Заголовок (HTML)' ],
				'items'    => [ 'type' => 'rows', 'label' => 'Пункты', 'subfields' => $icon_item ],
			],
		],
		'why-us'          => [
			'title'  => 'Почему мы',
			'fields' => [
				'subtitle' => [ 'type' => 'text', 'label' => 'Бейдж (HTML)' ],
				'title'    => [ 'type' => 'textarea', 'label' => 'Заголовок (HTML)' ],
				'items'    => [ 'type' => 'rows', 'label' => 'Пункты', 'subfields' => $icon_item ],
			],
		],
		'cases'           => [
			'title'  => 'Кейсы',
			'fields' => [
				'badge'     => [ 'type' => 'text', 'label' => 'Бейдж (HTML)' ],
				'title'     => [ 'type' => 'textarea', 'label' => 'Заголовок (HTML)' ],
				'all_text'  => [ 'type' => 'text', 'label' => 'Текст ссылки «Все кейсы»' ],
				'all_url'   => [ 'type' => 'text', 'label' => 'Ссылка «Все кейсы»' ],
				'foot_text' => [ 'type' => 'textarea', 'label' => 'Текст внизу (HTML)' ],
				'btn_text'  => [ 'type' => 'text', 'label' => 'Текст кнопки' ],
				'btn_url'   => [ 'type' => 'text', 'label' => 'Ссылка кнопки' ],
			],
		],
		'quiz'            => [
			'title'  => 'Квиз',
			'fields' => [
				'badge'        => [ 'type' => 'text', 'label' => 'Бейдж (HTML)' ],
				'title'        => [ 'type' => 'textarea', 'label' => 'Заголовок (HTML)' ],
				'text'         => [ 'type' => 'textarea', 'label' => 'Текст (HTML)' ],
				'final_thanks' => [ 'type' => 'text', 'label' => 'Финал: слово благодарности' ],
				'final_title'  => [ 'type' => 'text', 'label' => 'Финал: заголовок' ],
				'final_text'   => [ 'type' => 'textarea', 'label' => 'Финал: текст (HTML)' ],
				'form_shortcode' => [ 'type' => 'text', 'label' => 'Шорткод формы' ],
				'btn_text'     => [ 'type' => 'text', 'label' => 'Текст кнопки' ],
				'final_note'   => [ 'type' => 'text', 'label' => 'Финал: примечание' ],
			],
		],
		'documents'       => [
			'title'  => 'Документы',
			'fields' => [
				'subtitle' => [ 'type' => 'text', 'label' => 'Бейдж (HTML)' ],
				'title'    => [ 'type' => 'textarea', 'label' => 'Заголовок (HTML)' ],
				'items'    => [
					'type'      => 'rows',
					'label'     => 'Документы',
					'subfields' => [
						'image'      => [ 'type' => 'image', 'label' => 'Изображение' ],
						'title'      => [ 'type' => 'text', 'label' => 'Заголовок' ],
						'text'       => [ 'type' => 'textarea', 'label' => 'Текст (HTML)' ],
						'attributes' => [ 'type' => 'textarea', 'label' => 'Метки (по одной в строке)' ],
					],
				],
			],
		],
		'team'            => [
			'title'  => 'Команда',
			'fields' => [
				'badge' => [ 'type' => 'text', 'label' => 'Бейдж (HTML)' ],
				'title' => [ 'type' => 'textarea', 'label' => 'Заголовок (HTML)' ],
				'text'  => [ 'type' => 'textarea', 'label' => 'Текст (HTML)' ],
			],
		],
		'reviews-section' => [
			'title'  => 'Отзывы',
			'fields' => [
				'title' => [ 'type' => 'textarea', 'label' => 'Заголовок (HTML)' ],
			],
		],
		'seo-section'     => [
			'title'  => 'SEO-наполнение',
			'fields' => [
				'badge'     => [ 'type' => 'text', 'label' => 'Бейдж (HTML)' ],
				'title'     => [ 'type' => 'textarea', 'label' => 'Заголовок (HTML)' ],
				'more_text' => [ 'type' => 'text', 'label' => 'Текст кнопки «Читать полностью»' ],
			],
		],
		'faq'             => [
			'title'  => 'FAQ',
			'fields' => [
				'badge'      => [ 'type' => 'text', 'label' => 'Бейдж (HTML)' ],
				'title'      => [ 'type' => 'textarea', 'label' => 'Заголовок (HTML)' ],
				'form_title' => [ 'type' => 'text', 'label' => 'Заголовок формы' ],
				'form_text'  => [ 'type' => 'textarea', 'label' => 'Текст формы (HTML)' ],
				'items'      => [
					'type'      => 'rows',
					'label'     => 'Вопросы и ответы',
					'subfields' => [
						'quest'  => [ 'type' => 'text', 'label' => 'Вопрос' ],
						'unswer' => [ 'type' => 'textarea', 'label' => 'Ответ (HTML)' ],
					],
				],
			],
		],
		'consult'         => [
			'title'  => 'Консультация',
			'fields' => [
				'subtitle'      => [ 'type' => 'text', 'label' => 'Бейдж (HTML)' ],
				'title'         => [ 'type' => 'textarea', 'label' => 'Заголовок (HTML)' ],
				'text'          => [ 'type' => 'textarea', 'label' => 'Текст (HTML)' ],
				'contact_label' => [ 'type' => 'text', 'label' => 'Подпись контакта' ],
				'phone'         => [ 'type' => 'text', 'label' => 'Телефон' ],
			],
		],
		'banks'           => [
			'title'  => 'Банки-партнёры',
			'fields' => [
				'badge'    => [ 'type' => 'text', 'label' => 'Бейдж (HTML)' ],
				'title'    => [ 'type' => 'textarea', 'label' => 'Заголовок (HTML)' ],
				'lead'     => [ 'type' => 'textarea', 'label' => 'Текст под заголовком (HTML)' ],
				'btn_text' => [ 'type' => 'text', 'label' => 'Текст кнопки' ],
				'btn_url'  => [ 'type' => 'text', 'label' => 'Ссылка кнопки' ],
			],
		],
		'about'           => [
			'title'  => 'О нас',
			'fields' => [
				'subtitle' => [ 'type' => 'text', 'label' => 'Бейдж (HTML)' ],
				'title'    => [ 'type' => 'textarea', 'label' => 'Заголовок (HTML)' ],
				'text'     => [ 'type' => 'textarea', 'label' => 'Текст (HTML)' ],
				'stats'    => [
					'type'      => 'rows',
					'label'     => 'Цифры',
					'subfields' => [
						'num'   => [ 'type' => 'text', 'label' => 'Число' ],
						'label' => [ 'type' => 'text', 'label' => 'Подпись' ],
					],
				],
			],
		],
		'process'         => [
			'title'  => 'Процесс',
			'fields' => [
				'badge' => [ 'type' => 'text', 'label' => 'Бейдж (HTML)' ],
				'title' => [ 'type' => 'textarea', 'label' => 'Заголовок (HTML)' ],
				'items' => [
					'type'      => 'rows',
					'label'     => 'Шаги',
					'subfields' => [
						'title' => [ 'type' => 'text', 'label' => 'Заголовок' ],
						'text'  => [ 'type' => 'textarea', 'label' => 'Текст (HTML)' ],
					],
				],
			],
		],
		'europe'          => [
			'title'  => 'Таблица (Европа)',
			'fields' => [
				'title'     => [ 'type' => 'textarea', 'label' => 'Заголовок (HTML)' ],
				'link_text' => [ 'type' => 'text', 'label' => 'Текст ссылки' ],
				'link_url'  => [ 'type' => 'text', 'label' => 'Ссылка' ],
				'foot_text' => [ 'type' => 'textarea', 'label' => 'Текст под таблицей (HTML)' ],
				'btn_text'  => [ 'type' => 'text', 'label' => 'Текст кнопки' ],
				'btn_url'   => [ 'type' => 'text', 'label' => 'Ссылка кнопки' ],
			],
		],
		'cost'            => [
			'title'  => 'Стоимость',
			'fields' => [
				'badge'      => [ 'type' => 'text', 'label' => 'Бейдж (HTML)' ],
				'title'      => [ 'type' => 'textarea', 'label' => 'Заголовок (HTML)' ],
				'lead'       => [ 'type' => 'textarea', 'label' => 'Текст под заголовком (HTML)' ],
				'card_title' => [ 'type' => 'text', 'label' => 'Заголовок карточки' ],
				'card_text'  => [ 'type' => 'textarea', 'label' => 'Текст карточки (HTML)' ],
				'btn_text'   => [ 'type' => 'text', 'label' => 'Текст кнопки' ],
			],
		],
		'infra'           => [
			'title'  => 'Инфраструктура',
			'fields' => [
				'subtitle' => [ 'type' => 'text', 'label' => 'Бейдж (HTML)' ],
				'title'    => [ 'type' => 'textarea', 'label' => 'Заголовок (HTML)' ],
				'text'     => [ 'type' => 'textarea', 'label' => 'Текст (HTML)' ],
				'btn_text' => [ 'type' => 'text', 'label' => 'Текст кнопки' ],
				'items'    => [
					'type'      => 'rows',
					'label'     => 'Пункты',
					'subfields' => [
						'text' => [ 'type' => 'text', 'label' => 'Текст' ],
					],
				],
			],
		],
		'reviews-slider'  => [
			'title'  => 'Отзывы (слайдер)',
			'fields' => [
				'title' => [ 'type' => 'textarea', 'label' => 'Заголовок (HTML)' ],
			],
		],
		'reviews-tiles'   => [
			'title'  => 'Отзывы (плитка)',
			'fields' => [
				'title' => [ 'type' => 'textarea', 'label' => 'Заголовок (HTML)' ],
			],
		],
		'services-slider' => [
			'title'  => 'Слайдер услуг (фильтры)',
			'fields' => [
				'subtitle' => [ 'type' => 'text', 'label' => 'Бейдж (HTML)' ],
				'title'    => [ 'type' => 'textarea', 'label' => 'Заголовок (HTML)' ],
				'text'     => [ 'type' => 'textarea', 'label' => 'Текст (HTML)' ],
			],
		],
		'service-section' => [
			'title'  => 'Плитка услуг',
			'fields' => [
				'subtitle' => [ 'type' => 'text', 'label' => 'Бейдж (HTML)' ],
				'title'    => [ 'type' => 'textarea', 'label' => 'Заголовок (HTML)' ],
				'text'     => [ 'type' => 'textarea', 'label' => 'Текст (HTML)' ],
			],
		],
		'services-slider-simple' => [
			'title'  => 'Слайдер услуг (простой)',
			'fields' => [
				'title' => [ 'type' => 'textarea', 'label' => 'Заголовок (HTML)' ],
				'text'  => [ 'type' => 'textarea', 'label' => 'Текст (HTML)' ],
			],
		],
		'blog-section'    => [
			'title'  => 'Статьи',
			'fields' => [
				'badge'    => [ 'type' => 'text', 'label' => 'Бейдж (HTML)' ],
				'title'    => [ 'type' => 'textarea', 'label' => 'Заголовок (HTML)' ],
				'btn_text' => [ 'type' => 'text', 'label' => 'Текст кнопки' ],
			],
		],
		'blog-more'       => [
			'title'  => 'Кнопка «Ещё статьи»',
			'fields' => [
				'text' => [ 'type' => 'text', 'label' => 'Текст' ],
				'url'  => [ 'type' => 'text', 'label' => 'Ссылка' ],
			],
		],
		'comments-cta'    => [
			'title'  => 'Это ещё не конец',
			'fields' => [
				'title'    => [ 'type' => 'textarea', 'label' => 'Заголовок (HTML)' ],
				'text'     => [ 'type' => 'textarea', 'label' => 'Текст (HTML)' ],
				'btn_text' => [ 'type' => 'text', 'label' => 'Текст кнопки' ],
				'btn_url'  => [ 'type' => 'text', 'label' => 'Ссылка кнопки' ],
			],
		],
	];
}

/**
 * Медиа-библиотека на странице редактирования рубрики услуг.
 */
function theme_service_category_blocks_assets( $hook ) {
	if ( $hook !== 'term.php' ) {
		return;
	}
	if ( empty( $_GET['taxonomy'] ) || sanitize_key( wp_unslash( $_GET['taxonomy'] ) ) !== 'service_cat' ) {
		return;
	}
	wp_enqueue_media();
}

/**
 * Слаги блоков my-theme/*, реально присутствующие в контенте страницы «Услуги»
 * (шаблон archive-service.php — её контент рендерится на странице рубрики).
 * Вложенные блоки (innerBlocks) учитываются. Пустой результат — страница не найдена.
 */
function theme_sc_get_service_page_block_slugs(): array {
	$slugs = [];

	$page_id = function_exists( 'theme_get_service_page_id' ) ? theme_get_service_page_id() : 0;
	if ( ! $page_id ) {
		return $slugs;
	}

	$post = get_post( $page_id );
	if ( ! $post instanceof WP_Post ) {
		return $slugs;
	}

	$walk = static function ( array $blocks ) use ( &$walk, &$slugs ) {
		foreach ( $blocks as $block ) {
			$name = (string) ( $block['blockName'] ?? '' );
			if ( strpos( $name, 'my-theme/' ) === 0 ) {
				$slugs[] = substr( $name, strlen( 'my-theme/' ) );
			}
			if ( ! empty( $block['innerBlocks'] ) && is_array( $block['innerBlocks'] ) ) {
				$walk( $block['innerBlocks'] );
			}
		}
	};

	$walk( parse_blocks( $post->post_content ) );

	return array_values( array_unique( $slugs ) );
}

/**
 * Рендер табов и панелей полей на странице редактирования терма.
 */
function theme_service_category_blocks_fields( $term ) {
	if ( ! $term instanceof WP_Term ) {
		return;
	}

	$saved = get_term_meta( $term->term_id, TOLSTENKO_SC_BLOCKS_META, true );
	$saved = is_array( $saved ) ? $saved : [];

	$config = theme_sc_category_blocks_config();

	// Показываем только табы блоков, которые есть на странице «Услуги».
	// Если страницу не удалось определить — показываем все (безопасный fallback).
	$available = theme_sc_get_service_page_block_slugs();
	if ( $available ) {
		$config = array_intersect_key( $config, array_flip( $available ) );
	}

	// Названия табов — из block.json зарегистрированных блоков («Что вы получаете»,
	// а не внутренний ярлык «Результат»). Фолбэк — конфиг.
	$registry = WP_Block_Type_Registry::get_instance();
	foreach ( array_keys( $config ) as $slug ) {
		$block_type = $registry->get_registered( 'my-theme/' . $slug );
		if ( $block_type && ! empty( $block_type->title ) ) {
			$config[ $slug ]['title'] = (string) $block_type->title;
		}
	}
	?>
	<tr class="form-field">
		<th scope="row"><label><?php esc_html_e( 'Карточка рубрики', 'tolstenko-theme' ); ?></label></th>
		<td>
			<?php wp_nonce_field( 'theme_sc_blocks_save', 'theme_sc_blocks_nonce' ); ?>
			<?php
			$card_meta    = get_term_meta( $term->term_id, TOLSTENKO_SC_CARD_META, true );
			$card_meta    = is_array( $card_meta ) ? $card_meta : [];
			$card_img_id  = (int) ( $card_meta['image'] ?? 0 );
			$card_img_url = $card_img_id ? wp_get_attachment_image_url( $card_img_id, 'medium' ) : '';
			?>

			<div class="theme-sc-field">
				<label><strong><?php esc_html_e( 'Изображение', 'tolstenko-theme' ); ?></strong></label>
				<input type="hidden" id="theme-sc-card-image" name="tolstenko_sc_card[image]" value="<?php echo (int) $card_img_id; ?>">
				<p><button type="button" class="button theme-sc-pick" data-input="theme-sc-card-image" data-preview="theme-sc-card-image-preview"><?php esc_html_e( 'Выбрать изображение', 'tolstenko-theme' ); ?></button></p>
				<div id="theme-sc-card-image-preview"><?php if ( $card_img_url ) : ?><img src="<?php echo esc_url( $card_img_url ); ?>" alt=""><?php endif; ?></div>
			</div>

			<div class="theme-sc-field">
				<label for="theme-sc-card-text"><strong><?php esc_html_e( 'Текст на карточке', 'tolstenko-theme' ); ?></strong></label>
				<textarea id="theme-sc-card-text" name="tolstenko_sc_card[text]" rows="3"><?php echo esc_textarea( (string) ( $card_meta['text'] ?? '' ) ); ?></textarea>
			</div>

			<?php
			$card_price            = (string) ( $card_meta['price'] ?? '' );
			$card_default_prefix   = function_exists( 'theme_get_service_card_default_price_prefix' )
				? theme_get_service_card_default_price_prefix()
				: 'от';
			$card_has_price_prefix = array_key_exists( 'price_prefix', $card_meta );
			$card_price_prefix     = $card_has_price_prefix
				? (string) $card_meta['price_prefix']
				: ( trim( $card_price ) !== '' ? $card_default_prefix : '' );
			?>
			<div class="theme-sc-field">
				<label for="theme-sc-card-price"><strong><?php esc_html_e( 'Выделенная цена', 'tolstenko-theme' ); ?></strong></label>
				<input type="text" id="theme-sc-card-price" name="tolstenko_sc_card[price]" value="<?php echo esc_attr( $card_price ); ?>" placeholder="12 000 $">
				<p class="description"><?php esc_html_e( 'Выводится акцентным цветом (например «12 000 $» или «по запросу»). Если пусто и текст до выделения пуст — строка не выводится.', 'tolstenko-theme' ); ?></p>
			</div>

			<div class="theme-sc-field">
				<label for="theme-sc-card-price-prefix"><strong><?php esc_html_e( 'Текст до выделения', 'tolstenko-theme' ); ?></strong></label>
				<input type="text" id="theme-sc-card-price-prefix" name="tolstenko_sc_card[price_prefix]" value="<?php echo esc_attr( $card_price_prefix ); ?>" placeholder="<?php echo esc_attr( $card_default_prefix ); ?>">
				<p class="description"><?php esc_html_e( 'Выводится перед выделенной ценой (например «от»). Оставьте пустым, чтобы не выводить текст перед ценой.', 'tolstenko-theme' ); ?></p>
			</div>

			<div class="theme-sc-field">
				<label for="theme-sc-card-consult-url"><strong><?php esc_html_e( 'Ссылка кнопки «Консультация»', 'tolstenko-theme' ); ?></strong></label>
				<input type="text" id="theme-sc-card-consult-url" name="tolstenko_sc_card[consult_url]" value="<?php echo esc_attr( (string) ( $card_meta['consult_url'] ?? '' ) ); ?>" placeholder="#modal">
				<p class="description"><?php esc_html_e( 'Пусто = открывается форма заявки (#modal). Можно указать URL или якорь.', 'tolstenko-theme' ); ?></p>
			</div>
		</td>
	</tr>
	<tr class="form-field">
		<th scope="row"><label><?php esc_html_e( 'Блоки страницы рубрики', 'tolstenko-theme' ); ?></label></th>
		<td>
			<div class="theme-sc-wrap">
				<div class="theme-sc-tabs">
					<?php $first = true; ?>
					<?php foreach ( $config as $slug => $block ) : ?>
						<button type="button" class="theme-sc-tab<?php echo $first ? ' is-active' : ''; ?>" data-target="<?php echo esc_attr( $slug ); ?>"><?php echo esc_html( $block['title'] ); ?></button>
						<?php $first = false; ?>
					<?php endforeach; ?>
				</div>
				<?php $first = true; ?>
				<?php foreach ( $config as $slug => $block ) : ?>
					<div class="theme-sc-panel<?php echo $first ? ' is-active' : ''; ?>" data-panel="<?php echo esc_attr( $slug ); ?>">
						<input type="hidden" name="tolstenko_sc_present_blocks[]" value="<?php echo esc_attr( $slug ); ?>">
						<?php theme_sc_render_block_fields( $slug, $block['fields'], theme_sc_normalize_block_saved( $slug, $saved[ $slug ] ?? [] ) ); ?>
					</div>
					<?php $first = false; ?>
				<?php endforeach; ?>
			</div>
		</td>
	</tr>
	<style>
	#edittag{max-width:none}
	.theme-sc-wrap{border:1px solid #dcdcde;background:#fff}
	.theme-sc-tabs{display:flex;flex-wrap:wrap;gap:0;border-bottom:1px solid #dcdcde;background:#f6f7f7}
	.theme-sc-tab{border:0;border-right:1px solid #dcdcde;background:transparent;padding:8px 12px;cursor:pointer}
	.theme-sc-tab.is-active{background:#fff;font-weight:600}
	.theme-sc-panel{display:none;padding:12px}
	.theme-sc-panel.is-active{display:block}
	.theme-sc-field{margin-bottom:12px}
	.theme-sc-field>label{display:block;margin-bottom:4px}
	.theme-sc-field input[type=text],.theme-sc-field textarea{width:100%}
	.theme-sc-row{margin-bottom:8px;padding:8px;border:1px solid #ddd;background:#fafafa}
	.theme-sc-row-head{display:flex;justify-content:space-between;align-items:center;margin-bottom:6px}
	.theme-sc-row-remove{color:#b32d2e;cursor:pointer;border:0;background:transparent;text-decoration:underline}
	.theme-sc-row .theme-sc-sub{margin-bottom:6px}
	.theme-sc-row .theme-sc-sub>label{display:block;margin-bottom:2px}
	.theme-sc-row img{max-width:80px;height:auto;vertical-align:middle}
	</style>
	<script>
	(function(){
		var tabButtons = document.querySelectorAll('.theme-sc-tab');
		var panels = document.querySelectorAll('.theme-sc-panel');
		tabButtons.forEach(function(btn){
			btn.addEventListener('click', function(){
				var target = btn.getAttribute('data-target');
				tabButtons.forEach(function(b){ b.classList.remove('is-active'); });
				panels.forEach(function(p){ p.classList.remove('is-active'); });
				btn.classList.add('is-active');
				var panel = document.querySelector('.theme-sc-panel[data-panel="' + target + '"]');
				if (panel) panel.classList.add('is-active');
			});
		});

		function bindPick(btn){
			btn.addEventListener('click', function(e){
				e.preventDefault();
				if (typeof wp === 'undefined' || !wp.media) return;
				var input = document.getElementById(btn.getAttribute('data-input'));
				var preview = document.getElementById(btn.getAttribute('data-preview'));
				var frame = wp.media({ title: 'Изображение', button: { text: 'Использовать' }, multiple: false, library: { type: 'image' } });
				frame.on('select', function(){
					var sel = frame.state().get('selection').first();
					if (!sel) return;
					var json = sel.toJSON();
					if (input) input.value = json.id || 0;
					var img = (json.sizes && json.sizes.thumbnail && json.sizes.thumbnail.url) || json.url || '';
					if (preview) preview.innerHTML = img ? '<img src="' + img + '" alt="">' : '';
				});
				frame.open();
			});
		}
		document.querySelectorAll('.theme-sc-pick').forEach(bindPick);

		// Повторители: добавление строки из template, удаление по кнопке.
		document.querySelectorAll('.theme-sc-rows').forEach(function(wrap){
			var list = wrap.querySelector('.theme-sc-rows-list');
			var tpl = wrap.querySelector('template.theme-sc-row-template');
			var add = wrap.querySelector('.theme-sc-rows-add');
			if (!add || !tpl || !list) return;
			add.addEventListener('click', function(){
				var idx = 'n' + Date.now();
				var row = document.createElement('div');
				row.className = 'theme-sc-row';
				row.innerHTML = tpl.innerHTML.replace(/__i__/g, idx);
				list.appendChild(row);
				row.querySelectorAll('.theme-sc-pick').forEach(bindPick);
			});
		});
		document.addEventListener('click', function(e){
			var btn = e.target.closest('.theme-sc-row-remove');
			if (btn) {
				e.preventDefault();
				var row = btn.closest('.theme-sc-row');
				if (row) row.remove();
			}
		});
	})();
	</script>
	<?php
}

/**
 * Рендер полей одного блока.
 */
function theme_sc_render_block_fields( string $slug, array $fields, array $values ) {
	foreach ( $fields as $key => $field ) {
		$value = $values[ $key ] ?? '';
		$name  = 'tolstenko_sc_blocks[' . $slug . '][' . $key . ']';
		$id    = 'theme-sc-' . $slug . '-' . $key;
		echo '<div class="theme-sc-field">';
		if ( $field['type'] === 'rows' ) {
			echo '<label><strong>' . esc_html( $field['label'] ) . '</strong></label>';
			echo '<div class="theme-sc-rows" data-rows="' . esc_attr( $key ) . '">';
			echo '<div class="theme-sc-rows-list">';
			$rows = is_array( $value ) ? array_values( $value ) : [];
			foreach ( $rows as $ri => $row ) {
				theme_sc_render_row( $slug, $key, (string) $ri, $field['subfields'], is_array( $row ) ? $row : [], false );
			}
			echo '</div>';
			// Шаблон новой строки.
			echo '<template class="theme-sc-row-template">';
			theme_sc_render_row( $slug, $key, '__i__', $field['subfields'], [], true );
			echo '</template>';
			echo '<p><button type="button" class="button theme-sc-rows-add">Добавить</button></p>';
			echo '</div>';
		} else {
			echo '<label for="' . esc_attr( $id ) . '"><strong>' . esc_html( $field['label'] ) . '</strong></label>';
			if ( $field['type'] === 'textarea' ) {
				echo '<textarea name="' . esc_attr( $name ) . '" id="' . esc_attr( $id ) . '" rows="4">' . esc_textarea( (string) $value ) . '</textarea>';
			} elseif ( $field['type'] === 'image' ) {
				$image_id  = (int) $value;
				$image_url = $image_id ? wp_get_attachment_image_url( $image_id, 'thumbnail' ) : '';
				echo '<input type="hidden" name="' . esc_attr( $name ) . '" id="' . esc_attr( $id ) . '" value="' . (int) $image_id . '">';
				echo '<p><button type="button" class="button theme-sc-pick" data-input="' . esc_attr( $id ) . '" data-preview="' . esc_attr( $id ) . '-preview">Выбрать изображение</button></p>';
				echo '<div id="' . esc_attr( $id ) . '-preview">' . ( $image_url ? '<img src="' . esc_url( $image_url ) . '" alt="">' : '' ) . '</div>';
			} else {
				echo '<input type="text" name="' . esc_attr( $name ) . '" id="' . esc_attr( $id ) . '" value="' . esc_attr( (string) $value ) . '">';
			}
		}
		echo '</div>';
	}
}

/**
 * Рендер одной строки повторителя.
 */
function theme_sc_render_row( string $slug, string $key, string $index, array $subfields, array $row, bool $is_template ) {
	echo '<div class="theme-sc-row">';
	echo '<div class="theme-sc-row-head"><strong>Пункт</strong><button type="button" class="theme-sc-row-remove">Удалить</button></div>';
	foreach ( $subfields as $sub_key => $sub ) {
		$sub_value = $row[ $sub_key ] ?? '';
		$sub_name  = 'tolstenko_sc_blocks[' . $slug . '][' . $key . '][' . $index . '][' . $sub_key . ']';
		$sub_id    = 'theme-sc-' . $slug . '-' . $key . '-' . $index . '-' . $sub_key;
		echo '<div class="theme-sc-sub">';
		echo '<label for="' . esc_attr( $sub_id ) . '">' . esc_html( $sub['label'] ) . '</label>';
		if ( $sub['type'] === 'textarea' ) {
			echo '<textarea name="' . esc_attr( $sub_name ) . '" id="' . esc_attr( $sub_id ) . '" rows="3">' . esc_textarea( (string) $sub_value ) . '</textarea>';
		} elseif ( $sub['type'] === 'image' ) {
			$image_id  = (int) $sub_value;
			$image_url = $image_id ? wp_get_attachment_image_url( $image_id, 'thumbnail' ) : '';
			echo '<input type="hidden" name="' . esc_attr( $sub_name ) . '" id="' . esc_attr( $sub_id ) . '" value="' . (int) $image_id . '">';
			echo '<p><button type="button" class="button theme-sc-pick" data-input="' . esc_attr( $sub_id ) . '" data-preview="' . esc_attr( $sub_id ) . '-preview">Выбрать</button></p>';
			echo '<div id="' . esc_attr( $sub_id ) . '-preview">' . ( $image_url ? '<img src="' . esc_url( $image_url ) . '" alt="">' : '' ) . '</div>';
		} else {
			echo '<input type="text" name="' . esc_attr( $sub_name ) . '" id="' . esc_attr( $sub_id ) . '" value="' . esc_attr( (string) $sub_value ) . '">';
		}
		echo '</div>';
	}
	echo '</div>';
}

/**
 * Сохранение полей терма.
 */
/**
 * Нормализация сохранённых данных блока терма: переносит устаревшие ключи FAQ
 * question/answer в quest/unswer, которые читает pages/sections/faq.php.
 */
function theme_sc_normalize_block_saved( string $slug, $block_data ): array {
	if ( ! is_array( $block_data ) ) {
		return [];
	}

	if ( $slug === 'faq' && ! empty( $block_data['items'] ) && is_array( $block_data['items'] ) ) {
		foreach ( $block_data['items'] as $idx => $row ) {
			if ( ! is_array( $row ) ) {
				continue;
			}
			if ( ! isset( $row['quest'] ) && isset( $row['question'] ) ) {
				$row['quest'] = $row['question'];
			}
			if ( ! isset( $row['unswer'] ) && isset( $row['answer'] ) ) {
				$row['unswer'] = $row['answer'];
			}
			unset( $row['question'], $row['answer'] );
			$block_data['items'][ $idx ] = $row;
		}
	}

	return $block_data;
}

function theme_save_service_category_blocks_fields( $term_id ) {
	if ( ! current_user_can( 'manage_categories' ) ) {
		return;
	}
	if ( ! isset( $_POST['theme_sc_blocks_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['theme_sc_blocks_nonce'] ) ), 'theme_sc_blocks_save' ) ) {
		return;
	}

	$raw      = isset( $_POST['tolstenko_sc_blocks'] ) && is_array( $_POST['tolstenko_sc_blocks'] ) ? wp_unslash( $_POST['tolstenko_sc_blocks'] ) : [];
	$config   = theme_sc_category_blocks_config();
	$existing = get_term_meta( $term_id, TOLSTENKO_SC_BLOCKS_META, true );
	$out      = is_array( $existing ) ? $existing : [];

	if ( isset( $_POST['tolstenko_sc_present_blocks'] ) && is_array( $_POST['tolstenko_sc_present_blocks'] ) ) {
		$present_slugs = array_map( 'sanitize_key', wp_unslash( $_POST['tolstenko_sc_present_blocks'] ) );
		$present_map   = array_flip( array_filter( $present_slugs ) );
	} else {
		$available   = theme_sc_get_service_page_block_slugs();
		$fallback    = $available ? array_unique( array_merge( $available, array_keys( $raw ) ) ) : array_keys( $config );
		$present_map = array_flip( $fallback );
	}

	foreach ( $config as $slug => $block ) {
		if ( ! isset( $present_map[ $slug ] ) ) {
			continue;
		}

		$values    = isset( $raw[ $slug ] ) && is_array( $raw[ $slug ] ) ? $raw[ $slug ] : [];
		$block_out = [];

		foreach ( $block['fields'] as $key => $field ) {
			if ( $field['type'] === 'rows' ) {
				$rows_out = [];
				$rows_raw = isset( $values[ $key ] ) && is_array( $values[ $key ] ) ? $values[ $key ] : [];
				foreach ( $rows_raw as $row ) {
					if ( ! is_array( $row ) ) {
						continue;
					}
					$row_out = [];
					$has_any = false;
					foreach ( $field['subfields'] as $sub_key => $sub ) {
						$sub_raw = $row[ $sub_key ] ?? '';
						if ( $sub['type'] === 'image' ) {
							$row_out[ $sub_key ] = (int) $sub_raw;
							if ( (int) $sub_raw > 0 ) {
								$has_any = true;
							}
						} else {
							$txt = tolstenko_kses_html( $sub_raw );
							$row_out[ $sub_key ] = $txt;
							if ( trim( wp_strip_all_tags( $txt ) ) !== '' ) {
								$has_any = true;
							}
						}
					}
					if ( $has_any ) {
						$rows_out[] = $row_out;
					}
				}
				if ( $rows_out ) {
					$block_out[ $key ] = $rows_out;
				}
			} elseif ( $field['type'] === 'image' ) {
				$image_id = (int) ( $values[ $key ] ?? 0 );
				if ( $image_id > 0 ) {
					$block_out[ $key ] = $image_id;
				}
			} else {
				$value_raw = isset( $values[ $key ] ) ? $values[ $key ] : '';
				$value     = tolstenko_kses_html( $value_raw );
				if ( trim( wp_strip_all_tags( $value ) ) !== '' ) {
					$block_out[ $key ] = $value;
				}
			}
		}

		if ( $block_out ) {
			$out[ $slug ] = $block_out;
		} else {
			unset( $out[ $slug ] );
		}
	}

	if ( $out ) {
		update_term_meta( $term_id, TOLSTENKO_SC_BLOCKS_META, $out );
	} else {
		delete_term_meta( $term_id, TOLSTENKO_SC_BLOCKS_META );
	}

	// Карточка рубрики (слайдер рубрик услуг) — те же поля, что в метабоксе «Карточка услуги».
	$card_raw = isset( $_POST['tolstenko_sc_card'] ) && is_array( $_POST['tolstenko_sc_card'] ) ? wp_unslash( $_POST['tolstenko_sc_card'] ) : [];
	$card_out = array(
		'image'        => isset( $card_raw['image'] ) ? (int) $card_raw['image'] : 0,
		'text'         => sanitize_textarea_field( $card_raw['text'] ?? '' ),
		'price'        => sanitize_text_field( $card_raw['price'] ?? '' ),
		'price_prefix' => sanitize_text_field( $card_raw['price_prefix'] ?? '' ),
		'consult_url'  => function_exists( 'tolstenko_service_sanitize_link' )
			? tolstenko_service_sanitize_link( $card_raw['consult_url'] ?? '' )
			: esc_url_raw( trim( (string) ( $card_raw['consult_url'] ?? '' ) ) ),
	);

	$card_has_any = false;
	foreach ( $card_out as $card_value ) {
		if ( ( is_string( $card_value ) && $card_value !== '' ) || ( is_int( $card_value ) && $card_value > 0 ) ) {
			$card_has_any = true;
			break;
		}
	}

	if ( $card_has_any ) {
		update_term_meta( $term_id, TOLSTENKO_SC_CARD_META, $card_out );
	} else {
		delete_term_meta( $term_id, TOLSTENKO_SC_CARD_META );
	}
}

/**
 * ФРОНТ: данные карточки рубрики услуг (для «Слайдера рубрик услуг»).
 * Поля — те же, что в метабоксе «Карточка услуги»: текст, цена, изображение;
 * заголовок — название рубрики, ссылка «Подробнее» — страница рубрики.
 *
 * @param int|WP_Term $term_id Терм или его ID.
 * @return array{title: string, text: string, price: string, price_prefix: string, has_price_prefix: bool, image_id: int, link: string, consult_url: string}|array{}
 */
function theme_get_service_term_card_data( $term_id ): array {
	$term = $term_id instanceof WP_Term ? $term_id : get_term( (int) $term_id );
	if ( ! $term instanceof WP_Term ) {
		return [];
	}

	$meta = get_term_meta( $term->term_id, TOLSTENKO_SC_CARD_META, true );
	$meta = is_array( $meta ) ? $meta : [];

	$link = get_term_link( $term );
	$link = is_wp_error( $link ) ? '' : (string) $link;

	$consult_url = trim( (string) ( $meta['consult_url'] ?? '' ) );

	$has_price_prefix = array_key_exists( 'price_prefix', $meta );

	return array(
		'title'            => (string) $term->name,
		'text'             => trim( (string) ( $meta['text'] ?? '' ) ),
		'price'            => trim( (string) ( $meta['price'] ?? '' ) ),
		'price_prefix'     => $has_price_prefix ? trim( (string) $meta['price_prefix'] ) : '',
		'has_price_prefix' => $has_price_prefix,
		'image_id'         => (int) ( $meta['image'] ?? 0 ),
		'link'             => $link,
		'consult_url'      => $consult_url !== '' ? $consult_url : '#modal',
	);
}

/**
 * ФРОНТ: слияние терм-меты с данными блока.
 * Вызывается в blocks/{slug}/template.php вокруг set_query_var('{slug}_data', ...).
 * Заполненные поля терма перекрывают значения блока/дефолтов.
 *
 * @param string $slug Слаг блока (ключ в _tolstenko_sc_blocks).
 * @param array  $data Данные блока (собранные из атрибутов и дефолтов).
 */
function theme_sc_merge_term_data( string $slug, array $data ): array {
	$term = get_query_var( 'tolstenko_service_category_term' );
	if ( ! $term instanceof WP_Term ) {
		return $data;
	}

	$meta = get_term_meta( $term->term_id, TOLSTENKO_SC_BLOCKS_META, true );
	if ( ! is_array( $meta ) || empty( $meta[ $slug ] ) || ! is_array( $meta[ $slug ] ) ) {
		return $data;
	}

	$block_meta = theme_sc_normalize_block_saved( $slug, $meta[ $slug ] );

	foreach ( $block_meta as $key => $value ) {
		if ( is_array( $value ) ) {
			if ( $value !== [] ) {
				$data[ $key ] = $value;
			}
		} elseif ( is_string( $value ) ) {
			if ( trim( wp_strip_all_tags( $value ) ) !== '' ) {
				$data[ $key ] = $value;
			}
		} elseif ( is_numeric( $value ) ) {
			if ( (int) $value > 0 ) {
				$data[ $key ] = (int) $value;
			}
		}
	}

	return $data;
}
/**
 * Разрешаем в стандартном поле «Описание» рубрик услуг (service_cat) безопасный
 * пост-HTML (заголовки, абзацы, списки, таблицы, изображения), сохраняя штатный
 * wp_filter_kses для остальных таксономий.
 *
 * @param string $value    Текст описания терма.
 * @param string $taxonomy Слаг таксономии.
 * @return string
 */
function theme_sc_pre_term_description_kses( $value, $taxonomy = '' ) {
	if ( $taxonomy === 'service_cat' ) {
		return wp_filter_post_kses( $value );
	}

	return wp_filter_kses( $value );
}

function theme_sc_setup_term_description_kses(): void {
	if ( has_filter( 'pre_term_description', 'wp_filter_kses' ) !== false ) {
		remove_filter( 'pre_term_description', 'wp_filter_kses' );
		add_filter( 'pre_term_description', 'theme_sc_pre_term_description_kses', 10, 2 );
	}
}
add_action( 'init', 'theme_sc_setup_term_description_kses', 20 );
add_action( 'set_current_user', 'theme_sc_setup_term_description_kses', 20 );

/**
 * Текущий терм хабовой страницы рубрики услуг (service_cat) или null вне хаба.
 */
function theme_sc_get_current_hub_term(): ?WP_Term {
	$term = get_query_var( 'tolstenko_service_category_term' );
	if ( $term instanceof WP_Term && $term->taxonomy === 'service_cat' ) {
		return $term;
	}

	if ( function_exists( 'is_tax' ) && is_tax( 'service_cat' ) ) {
		$queried = get_queried_object();
		if ( $queried instanceof WP_Term && $queried->taxonomy === 'service_cat' ) {
			return $queried;
		}
	}

	return null;
}

/**
 * HTML-контент стандартного поля «Описание» рубрики услуг (service_cat).
 * Поддерживает обычный текст (с абзацами), HTML и Gutenberg-блоки без
 * прогона через the_content (чтобы сторонние плагины вроде wp-ulike не
 * примешивали кнопки к описанию хаба).
 */
function theme_sc_get_hub_description_html( ?WP_Term $term = null ): string {
	$term = $term instanceof WP_Term ? $term : theme_sc_get_current_hub_term();
	if ( ! $term instanceof WP_Term || $term->taxonomy !== 'service_cat' ) {
		return '';
	}

	$raw = trim( (string) $term->description );
	if ( $raw === '' ) {
		return '';
	}

	$is_blocks = function_exists( 'has_blocks' ) && function_exists( 'do_blocks' ) && has_blocks( $raw );
	$html      = $is_blocks ? (string) do_blocks( $raw ) : $raw;

	if ( function_exists( 'wptexturize' ) ) {
		$html = (string) wptexturize( $html );
	}

	if ( ! $is_blocks && function_exists( 'wpautop' ) ) {
		$html = (string) wpautop( $html );
	}

	if ( ! $is_blocks && function_exists( 'shortcode_unautop' ) ) {
		$html = (string) shortcode_unautop( $html );
	}

	if ( function_exists( 'do_shortcode' ) ) {
		$html = (string) do_shortcode( $html );
	}

	$html = function_exists( 'tolstenko_kses_html' ) ? (string) tolstenko_kses_html( $html ) : wp_kses_post( $html );

	return trim( $html );
}

/**
 * Выводит контейнер с описанием хаба (как контент статьи) один раз на терм.
 * Вызывается в blocks/faq/template.php прямо перед секцией «FAQ» (и как
 * фолбэк в taxonomy-service_cat.php, если блока FAQ нет на странице «Услуги»).
 */
function theme_render_service_hub_description( ?WP_Term $term = null ): void {
	static $rendered_terms = [];

	$term = $term instanceof WP_Term ? $term : theme_sc_get_current_hub_term();
	if ( ! $term instanceof WP_Term || $term->taxonomy !== 'service_cat' ) {
		return;
	}

	$term_id = (int) $term->term_id;
	if ( $term_id <= 0 || ! empty( $rendered_terms[ $term_id ] ) ) {
		return;
	}

	$rendered_terms[ $term_id ] = true;

	$html      = theme_sc_get_hub_description_html( $term );
	$has_text  = trim( wp_strip_all_tags( $html, true ) ) !== '';
	$has_media = (bool) preg_match( '/<(?:img|iframe|video)\b/i', $html );

	if ( ! $has_text && ! $has_media ) {
		return;
	}

	get_template_part(
		'pages/sections/service-hub-description',
		null,
		[
			'description_html' => $html,
			'term'             => $term,
		]
	);
}
