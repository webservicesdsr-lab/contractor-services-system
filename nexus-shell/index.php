<?php
/**
 * Nexus Shell — Index template
 *
 * Fallback template for posts/archives when no more specific template exists.
 * Also safe for Pages if page.php is missing (we ship page.php).
 */

get_header();
?>

<main id="primary" class="site-main" role="main">
  <?php if ( have_posts() ) : ?>

    <?php while ( have_posts() ) : the_post(); ?>
      <article id="post-<?php the_ID(); ?>" <?php post_class('entry'); ?>>
        <?php if ( is_singular() ) : ?>
          <header class="entry-header">
            <h1 class="entry-title"><?php the_title(); ?></h1>
          </header>
        <?php else : ?>
          <header class="entry-header">
            <h2 class="entry-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
          </header>
        <?php endif; ?>

        <div class="entry-content">
          <?php
          if ( is_singular() ) {
            the_content();
          } else {
            the_excerpt();
          }
          ?>
        </div>
      </article>
    <?php endwhile; ?>

    <nav class="pagination" aria-label="Posts">
      <?php the_posts_pagination(); ?>
    </nav>

  <?php else : ?>

    <div class="nexus-wrap">
      <div class="nexus-card">
        <h1>System online</h1>
        <p>This environment is operating under controlled conditions.</p>
        <div class="actions">
          <a class="home" href="<?php echo esc_url( home_url('/') ); ?>">Go Home</a>
          <a class="back" href="javascript:history.back()">Go Back</a>
        </div>
      </div>
    </div>

  <?php endif; ?>
</main>

<?php
get_footer();
