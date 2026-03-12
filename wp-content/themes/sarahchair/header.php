
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">

<?php wp_head(); ?>
</head>

<body>
<header class="bg-blue-500 text-white shadow-md sticky top-0 z-50">
  <div class="max-w-6xl mx-auto flex justify-between items-center px-6 py-4">

    <!-- Logo / Site Title -->
    <h1 class="text-2xl font-bold tracking-wide hover:opacity-80 transition">
      <a href="<?php echo home_url(); ?>">
        <?php bloginfo('name'); ?>
      </a>
    </h1>

    <!-- Navigation -->
    <nav class="text-lg font-medium">
      <?php
      wp_nav_menu(array(
        'theme_location' => 'primary',
        'menu_class' => 'flex items-center space-x-8',
        'container' => false
      ));
      ?>
    </nav>

  </div>
</header>

</body>