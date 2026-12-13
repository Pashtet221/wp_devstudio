<?php
/**
 * Основной шаблон темы (Fallback)
 * Используется, если нет более специфичных шаблонов
 */

if (!is_singular()) {
    require __DIR__ . '/archive.php';
    return;
}

get_header();
?>

<main id="primary" class="site-main site-main--spaced">
  <div class="container container--narrow">

    <?php if ( have_posts() ) : ?>
      <?php while ( have_posts() ) : the_post(); ?>

        <article id="post-<?php the_ID(); ?>" <?php post_class('page'); ?>>

          <header class="page__header">
            <h1 class="page__title"><?php the_title(); ?></h1>
          </header>

          <div class="page__content">
            <?php
              the_content();

              // Пагинация, если используется <!--nextpage-->
              wp_link_pages([
                'before' => '<nav class="page-links">',
                'after'  => '</nav>',
              ]);
            ?>
          </div>

        </article>

      <?php endwhile; ?>
    <?php else : ?>
      <p>Страница не найдена.</p>
    <?php endif; ?>

  </div>
</main>

<style>
	/* Вертикальные отступы страницы */
.site-main--spaced {
  padding-top: 80px;
  padding-bottom: 80px;
}

/* Узкий контейнер для текстовых страниц */
.container--narrow {
  max-width: 1290px;
}

/* Контент политики / страниц */
.page__content {
  line-height: 1.7;
}

.page__content h2 {
  margin-top: 36px;
}

.page__content p {
  margin: 14px 0;
}

/* Адаптив */
@media (max-width: 768px) {
  .site-main--spaced {
    padding-top: 48px;
    padding-bottom: 48px;
  }
}

</style>

<?php get_footer(); ?>
