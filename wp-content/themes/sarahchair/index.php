<?php get_header(); ?>

<main class="container mx-auto p-6">

<?php
if (have_posts()) :
  while (have_posts()) : the_post();
?>

<h2><?php the_title(); ?></h2>
<?php the_content(); ?>

<?php endwhile; endif; ?>

</main>
