<?php
/**
 * Карточка услуги для секции service-section.
 *
 * @var array $args {
 *   @type string $selected_category Slug категории для приоритетного отображения тега.
 *   @type string $taxonomy          Таксономия тегов. По умолчанию service_cat.
 * }
 */

$post_id = get_the_ID();
$taxonomy = isset($args['taxonomy']) ? $args['taxonomy'] : 'service_cat';
$selected_category = isset($args['selected_category'])
  ? $args['selected_category']
  : (isset($_POST['category']) ? sanitize_text_field(wp_unslash($_POST['category'])) : '');

// Проверяем ИМЕННО то, что выводит the_content() для поста карточки.
$has_content = false;
$service_post = get_post($post_id);
if ($service_post instanceof WP_Post) {
    global $post;
    $__saved_post = $post;
    $post = $service_post;
    setup_postdata($post);

    ob_start();
    the_content();
    $__rendered = ob_get_clean();

    wp_reset_postdata();
    $post = $__saved_post;

    $has_content = trim($__rendered) !== '';
}
?>
<article class="service-section__item service-card fade-in-element splide__slide">
  <?php if (has_post_thumbnail()) : ?>
    <?php if ($has_content) : ?>
      <a class="service-card__image" href="<?= get_permalink(); ?>">
    <?php else : ?>
      <div class="service-card__image">
    <?php endif; ?>
      <?= get_the_post_thumbnail($post_id); ?>

      <?php
      $tags = get_the_terms($post_id, $taxonomy);

      if ($tags && !is_wp_error($tags)) :
        if (!empty($selected_category)) {
          $selected_term = null;
          $other_terms = [];

          foreach ($tags as $tag) {
            if ($tag->slug === $selected_category) {
              $selected_term = $tag;
            } else {
              $other_terms[] = $tag;
            }
          }

          if ($selected_term) {
            $tags = array_merge([$selected_term], $other_terms);
          }
        } elseif ($taxonomy === 'service_cat' && function_exists('theme_get_primary_term')) {
          // Без фильтра в метке — основная категория (правая колонка редактора).
          $primary_term = theme_get_primary_term($post_id, $taxonomy);
          if ($primary_term) {
            $tags = [$primary_term];
          }
        }

        $tags = array_slice($tags, 0, 1);
        foreach ($tags as $tag) : ?>
          <span class="service-card__tag caption-8-10">
            <?= esc_html($tag->name); ?>
          </span>
        <?php endforeach;
        endif; ?>

      <span class="service-card__hit caption-8-10">
        хит

        <?php if (theme_get_field('single_service_hit', $post_id) && theme_get_field('single_service_action', $post_id)) : ?>
          <span><?= theme_get_field('single_service_action', $post_id); ?>%</span>
        <?php endif; ?>
      </span>
    <?php if ($has_content) : ?>
      </a>
    <?php else : ?>
      </div>
    <?php endif; ?>
  <?php endif; ?>

  <div class="service-card__wrapper">
    <?php if ($has_content) : ?>
      <a class="service-card__title paragraph-15-15" href="<?= get_permalink(); ?>"><?= get_the_title(); ?></a>
    <?php else : ?>
      <span class="service-card__title paragraph-15-15"><?= get_the_title(); ?></span>
    <?php endif; ?>

    <div class="service-card__text line-13-15"><?= theme_get_field('single_service_description', $post_id); ?></div>

    <div class="service-card__cost line-13-15">
      Цена от <?= theme_get_field('single_service_same_cost', $post_id); ?>₽
      <?php if (theme_get_field('single_service_cost', $post_id)) : ?>
        <span><?= theme_get_field('single_service_cost', $post_id); ?>₽</span>
      <?php endif; ?>
    </div>
  </div>

  <div class="service-card__btns">
    <?php if ($has_content) : ?>
      <a class="service-card__btn default-btn" href="<?= get_permalink(); ?>">
        Подробнее
      </a>
    <?php endif; ?>
    <a class="service-card__btn default-btn" href="#modal">
      Консультация
    </a>
  </div>
</article>