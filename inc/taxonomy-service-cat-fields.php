<?php
/**
 * Категории услуг (service_cat): дефолты блоков на уровне термина.
 *
 * Регистрирует хуки:
 *   service_cat_edit_form_fields  — табы с полями блоков на странице редактирования рубрики.
 *   edited_term                   — сохранение терм-мета _tolstenko_sc_<блок> с nonce-проверкой.
 *
 * На фронте терм-мета читается через get_term_meta() и подставляется в атрибуты блоков
 * перед рендером секций (см. taxonomy-service_cat.php).
 *
 * Все HTML-поля санитизируются через tolstenko_kses_html() в save.php каждого блока.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Блоки, доступные для настройки на уровне категории услуг.
// Ключи совпадают с папками в inc/block-defaults/sections/.
$tolstenko_service_cat_fields = array(
    'main_hero'      => 'Главный баннер',
    'hero_stats'     => 'Цифры под hero',
    'situations'     => 'Ситуации',
    'goals'          => 'С какой целью нужен ВНЖ',
    'flagship'       => 'Флагманские программы',
    'programs'       => 'Сравнение программ',
    'compare'        => 'Сравнение',
    'result'         => 'Результат',
    'why_us'         => 'Почему именно мы',
    'cases'          => 'Кейсы',
    'quiz'           => 'Квиз',
    'documents'      => 'Документы',
    'team'           => 'Команда',
    'reviews'        => 'Отзывы',
    'seo_section'    => 'SEO-наполнение',
    'faq'            => 'FAQ',
    'consult'        => 'Начните с бесплатной консультации',
);

/**
 * Ключ терм-мета для блока.
 *
 * @param string $block_key Ключ блока (main_hero, hero_stats и т.д.).
 * @return string
 */
function tolstenko_sc_term_meta_key( $block_key ) {
    return '_tolstenko_sc_' . $block_key;
}

/**
 * Читает дефолты блока + терм-мета категории услуг.
 * Терм-мета перекрывает дефолты.
 *
 * @param string $block_key Ключ блока.
 * @param int    $term_id   ID термина (по умолчанию текущий).
 * @return array
 */
function tolstenko_sc_block_data( $block_key, $term_id = 0 ) {
    if ( $term_id === 0 ) {
        $term = get_queried_object();
        if ( ! $term || ! isset( $term->term_id ) ) {
            return array();
        }
        $term_id = (int) $term->term_id;
    }

    $defaults = array();
    $schema_file = tolstenko_block_defaults_section_file( $block_key, 'schema.php' );
    if ( $schema_file ) {
        $defaults = (array) include $schema_file;
    }

    $term_meta = array();
    if ( $term_id > 0 ) {
        $term_meta = (array) get_term_meta( $term_id, tolstenko_sc_term_meta_key( $block_key ), true );
    }

    return theme_section_merge_defaults( $defaults, $term_meta );
}

/**
 * Рендерит табы редактирования рубрики service_cat.
 * Каждый блок — отдельная вкладка с полями из panel.php блока-defaults.
 */
function tolstenko_sc_render_edit_form_fields( $term, $taxonomy ) {
    global $tolstenko_service_cat_fields;

    if ( $taxonomy !== 'service_cat' ) {
        return;
    }

    $term_id = (int) ( $term->term_id ?? 0 );

    // Собираем данные всех блоков для panel.php (они ожидают $all[ключ]).
    $all = array();
    foreach ( $tolstenko_service_cat_fields as $block_key => $block_label ) {
        $all[ $block_key ] = (array) get_term_meta( $term_id, tolstenko_sc_term_meta_key( $block_key ), true );
    }

    wp_nonce_field( 'tolstenko_sc_save', 'tolstenko_sc_nonce' );
    ?>
    <style>
        #edittag {
            max-width: unset;
        }
    </style>
    <table class="form-table">
        <h3><?php esc_html_e( 'Дефолты блоков для категории услуг', 'tolstenko-theme' ); ?></h3>
        <p class="description"><?php esc_html_e( 'Настройте дефолтные значения блоков для этой категории услуг. Они используются на странице архива категории, если на ней нет своих блоков Gutenberg.', 'tolstenko-theme' ); ?></p>

        <div class="tolstenko-sc-tabs" style="margin-bottom: 20px;">
            <?php $first = true; foreach ( $tolstenko_service_cat_fields as $block_key => $block_label ) : ?>
                <button type="button" class="tolstenko-sc-tab<?php echo $first ? ' active' : ''; ?>" data-panel="<?php echo esc_attr( $block_key ); ?>" style="margin-right: 8px; padding: 6px 14px; border: 1px solid #ccc; background: <?php echo $first ? '#fff' : '#f5f5f5'; ?>; cursor: pointer; border-bottom: none; margin-bottom: -1px;">
                    <?php echo esc_html( $block_label ); ?>
                </button>
                <?php $first = false; ?>
            <?php endforeach; ?>
        </div>

        <div class="tolstenko-sc-panels">
            <?php $first = true; foreach ( $tolstenko_service_cat_fields as $block_key => $block_label ) : ?>
                <div class="tolstenko-sc-panel" data-panel="<?php echo esc_attr( $block_key ); ?>" style="padding: 15px; border: 1px solid #ddd; border-top: none; display: <?php echo $first ? 'block' : 'none'; ?>; margin-bottom: 20px;">
                    <?php
                    $panel_file = tolstenko_block_defaults_section_file( $block_key, 'panel.php' );
                    if ( $panel_file ) {
                        include $panel_file;
                    }
                    ?>
                </div>
                <?php $first = false; ?>
            <?php endforeach; ?>
        </div>

        <input type="hidden" name="action" value="update">
        <input type="hidden" name="taxonomy" value="<?php echo esc_attr( $taxonomy ); ?>">
        <input type="hidden" name="tag_ID" value="<?php echo esc_attr( $term_id ); ?>">

        <script>
        jQuery(function($) {
            $('.tolstenko-sc-tabs .tolstenko-sc-tab').on('click', function() {
                var panel = $(this).data('panel');
                $('.tolstenko-sc-tabs .tolstenko-sc-tab').removeClass('active').css('background', '#f5f5f5');
                $(this).addClass('active').css('background', '#fff');
                $('.tolstenko-sc-panels .tolstenko-sc-panel').hide();
                $('.tolstenko-sc-panels .tolstenko-sc-panel[data-panel="' + panel + '"]').show();
            });
        });
        </script>
    </table>
    <?php
}

/**
 * Сохраняет терм-мета для блоков категории услуг.
 * Использует save.php каждого блока (как в блок-дефолтах), результат записывается в term meta.
 */
function tolstenko_sc_save_term_meta( $term_id, $tt_id, $taxonomy ) {
    global $tolstenko_service_cat_fields;

    if ( $taxonomy !== 'service_cat' ) {
        return;
    }
    if ( ! current_user_can( 'manage_categories' ) ) {
        return;
    }

    // Проверяем нонс WordPress (уже проверен ядром до edited_term) и свой кастомный.
    $nonce_ok = isset( $_POST['_wpnonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['_wpnonce'] ) ), 'update-term_' . $term_id );
    $nonce_ok = $nonce_ok || ( isset( $_POST['tolstenko_sc_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['tolstenko_sc_nonce'] ) ), 'tolstenko_sc_save' ) );
    if ( ! $nonce_ok ) {
        // Логируем отладку
        if ( defined( 'WP_DEBUG' ) && WP_DEBUG ) {
            error_log( 'tolstenko_sc_save_term_meta: nonce failed for term_id=' . $term_id );
            error_log( 'tolstenko_sc_save_term_meta: POST keys=' . implode( ',', array_keys( $_POST ) ) );
        }
        return;
    }

    $raw = isset( $_POST['tolstenko_block_defaults'] ) ? wp_unslash( $_POST['tolstenko_block_defaults'] ) : array();
    if ( ! is_array( $raw ) ) {
        $raw = array();
    }

    if ( defined( 'WP_DEBUG' ) && WP_DEBUG ) {
        error_log( 'tolstenko_sc_save_term_meta: saving term_id=' . $term_id . ', blocks=' . count( $raw ) );
    }

    foreach ( $tolstenko_service_cat_fields as $block_key => $block_label ) {
        $save_file = tolstenko_block_defaults_section_file( $block_key, 'save.php' );
        if ( ! $save_file ) {
            continue;
        }

        $block_raw = isset( $raw[ $block_key ] ) ? $raw[ $block_key ] : array();
        if ( ! is_array( $block_raw ) ) {
            $block_raw = array();
        }

        $out = array();
        @include $save_file;

        $meta_key = tolstenko_sc_term_meta_key( $block_key );
        if ( ! empty( $out ) ) {
            update_term_meta( $term_id, $meta_key, $out );
        } else {
            delete_term_meta( $term_id, $meta_key );
        }
    }

    if ( defined( 'WP_DEBUG' ) && WP_DEBUG ) {
        error_log( 'tolstenko_sc_save_term_meta: done for term_id=' . $term_id );
    }
}

add_action( 'service_cat_edit_form_fields', 'tolstenko_sc_render_edit_form_fields', 10, 2 );
add_action( 'edited_term', 'tolstenko_sc_save_term_meta', 10, 3 );
