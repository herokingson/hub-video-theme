<?php
/**
 * The header for our theme (Tailwind version)
 *
 * @package Hub_Video_Theme
 */
?>
<!doctype html>
<html <?php language_attributes(); ?> class="scroll-smooth">

<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="profile" href="https://gmpg.org/xfn/11">
  <?php wp_head(); ?>
</head>

<body <?php body_class('bg-[#30122e] text-gray-400 antialiased'); ?>>
  <?php wp_body_open(); ?>

  <div id="page" class="site min-h-screen flex flex-col">
    <a class="skip-link sr-only focus:not-sr-only absolute top-2 left-2 bg-blue-600 text-white px-3 py-1 rounded"
      href="#primary"><?php esc_html_e('Skip to content', 'hub-video-theme'); ?></a>

    <!-- HEADER -->
    <header>
      <div
        class="mx-auto max-w-7xl px-4 py-3 flex items-center justify-between sticky top-0 z-50 backdrop-blur mt-5 rounded-lg ] shadow-[0_0_60px_#2b0d2e99,0_0_20px_#ffffff66]">

        <!-- LOGO / SITE TITLE -->
        <div class="flex items-center gap-2 order-1">
          <?php if (has_custom_logo()) : ?>
          <div class="w-[85px] h-auto overflow-hidden rounded-lg md:mr-5">
            <?php the_custom_logo(); ?>
          </div>
          <?php else : ?>
          <a href="<?php echo esc_url(home_url('/')); ?>" class="font-extrabold text-xl text-white">
            <?php bloginfo('name'); ?>
          </a>
          <?php endif; ?>
        </div>
        <div class="w-full items-center gap-5 order-2 hidden md:flex overflow-hidden">

          <!-- MENU (Desktop) -->
          <nav class="hidden md:flex items-center space-x-3 order-1">
            <?php
              wp_nav_menu(array(
                'theme_location' => 'primary',
                'container' => false,
                'menu_class' => 'flex items-center gap-5 [&_a]:text-white',
                'fallback_cb' => false,
              ));
            ?>
          </nav>

          <!-- SEARCH FORM (Desktop) -->
          <div class="hidden md:flex ml-auto items-center md:order-2 w-full max-w-md">
            <form role="search" method="get" class="relative w-full group"
              action="<?php echo esc_url(home_url('/')); ?>">
              <input type="search" name="s" placeholder="ค้นหา..."
                class="w-full rounded-xl border border-[#4c314a] border-solid bg-transparent text-gray-100 placeholder-gray-400 px-4 py-2.5 text-sm focus:!border-[#bb86fc] focus:!ring-2 focus:!ring-[#bb86fc] focus:outline-none"
                value="<?php echo get_search_query(); ?>" />
              <button type="submit"
                class="absolute right-0 top-1/2 -translate-y-1/2 text-white hover:text-pink-400 transition"
                aria-label="Search">
                <!-- แว่นค้นหา -->
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                  stroke="currentColor">
                  <circle cx="11" cy="11" r="7" stroke="currentColor" stroke-width="2" />
                  <line x1="16.65" y1="16.65" x2="21" y2="21" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" />
                </svg>
              </button>
            </form>
          </div>
        </div>

        <!-- MENU BUTTON (Mobile) -->
        <button id="menuBtn"
          class="md:hidden flex items-center justify-center w-9 h-9 rounded-lg border border-gray-400 text-zinc-400 md:order-1">
          ☰
        </button>

        <button id="searchBtn" class="md:hidden flex items-center justify-center w-9 h-9 text-zinc-700 order-3 ">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" role="img"
            aria-label="Search icon">
            <circle cx="11" cy="11" r="7" stroke="currentColor" stroke-width="2" />
            <line x1="16.65" y1="16.65" x2="21" y2="21" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
          </svg>
        </button>
      </div>

      <!-- MOBILE MENU -->
      <nav id="mobileMenu" class="hidden border-t border-zinc-200 bg-white shadow-sm px-5">
        <?php
          wp_nav_menu(array(
            'theme_location' => 'primary',
            'container' => false,
            'menu_class' => 'flex flex-col py-2',
            'fallback_cb' => false,
          ));
        ?>

        <!-- Search (Mobile) -->
      </nav>
      <form id="serchall" role="search" method="get" class="px-4 py-3 border-t border-zinc-100 hidden md:hidden"
        action="<?php echo esc_url(home_url('/')); ?>">
        <input type="search" name="s" placeholder="ค้นหา..."
          class="w-full rounded-lg border border-zinc-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-zinc-500"
          value="<?php echo get_search_query(); ?>" />
      </form>
    </header>

    <!-- Main Content -->
    <main id="primary" class="site-main">
