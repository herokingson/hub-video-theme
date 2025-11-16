<?php
/*
Template Name: Page – Video Gallery
Description: แสดงวิดีโอทั้งหมดในรูปแบบกริด (ใช้ Tailwind + Carousel)
*/
get_header();
?>


<!-- BLOG CATEGORY SECTION -->
<section class="py-4 border-t border-[#4B1A55]">
  <div class="max-w-7xl mx-auto px-4">

    <!-- ปุ่ม Top Tabs -->
    <div class="flex justify-center flex-wrap gap-3 mb-4 mt-5">
      <a href="<?php echo esc_url(get_option('home_button1_link', home_url())); ?>"
        class="flex items-center gap-2 rounded-md bg-[#3A1046] px-5 py-3 text-xl font-semibold text-white hover:bg-[#4E1861]">
        <?php echo esc_html(get_option('home_button1_text', '⭐ คลิปหลุดมาใหม่')); ?>
      </a>

      <a href="<?php echo esc_url(get_option('home_button2_link', home_url('/category/popular/'))); ?>"
        class="flex items-center gap-2 rounded-md bg-[#4E0E2C] px-5 py-3 text-xl font-semibold text-white hover:bg-[#5C1337]">
        <?php echo esc_html(get_option('home_button2_text', '🔥 คลิปหลุดยอดนิยม')); ?>
      </a>
    </div>


    <!-- หมวดหมู่เลื่อนแนวนอน -->
    <div class="relative">
      <div class="flex overflow-x-auto no-scrollbar gap-2 pb-2">
        <?php
        $categories = get_categories(array(
          'post_type'   => 'post',
          'orderby'     => 'name',
          'order'       => 'ASC',
          'hide_empty'  => false,
          'exclude'     => array( get_cat_ID('Uncategorized') ), // ❗ ตัดหมวด "Uncategorized" ออก
        ));

        foreach ($categories as $cat) :
        ?>
        <a href="<?php echo esc_url(get_category_link($cat->term_id)); ?>"
          class="whitespace-nowrap rounded-full border border-solid border-[#592255] px-4 py-2 text-sm text-pink-300 hover:bg-[#53265C] hover:text-pink-200 transition">
          <?php echo esc_html($cat->name); ?>
        </a>
        <?php endforeach; ?>
      </div>

      <!-- ปุ่ม Scroll (ซ้าย) -->
      <button id="scrollLeft" aria-label="เลื่อนซ้าย"
        class="absolute -left-14 top-1/2 -translate-y-1/2 bg-[#3A1046]/80 hover:bg-[#53265C] p-2 rounded-full backdrop-blur text-pink-300 md:block hidden">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"
          class="w-5 h-5 transform rotate-180">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
        </svg>
      </button>

      <!-- ปุ่ม Scroll (ขวา) -->
      <button id="scrollRight" aria-label="เลื่อนขวา"
        class="absolute -right-14 top-1/2 -translate-y-1/2 bg-[#3A1046]/80 hover:bg-[#53265C] p-2 rounded-full backdrop-blur text-pink-300 md:block hidden">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="w-5 h-5">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
        </svg>
      </button>
    </div>
  </div>
</section>

<!-- ADS BANNER -->
<section class="py-4">
  <div class="max-w-6xl mx-auto px-4">
    <div class="flex flex-row justify-center">
      <?php
              $banner1 = get_option('cgsd_banner_image1');
              $link1   = get_option('cgsd_banner_link1');
              $banner2 = get_option('cgsd_banner_image2');
              $link2   = get_option('cgsd_banner_link2');
          ?>
      <?php if ($banner1 || $banner2): ?>
      <div class="flex flex-row w-full max-w-4xl mx-auto">
        <?php if ($banner1): ?>
        <a href="<?php echo esc_url($link1 ?: '#'); ?>" target="_blank" class="base-[50%]">
          <img src="<?php echo esc_url($banner1); ?>" alt="Banner1"
            class="w-full h-full object-cover transition-all duration-500 group-hover:scale-105 shadow-[0_0_30px_#00000040] group-hover:shadow-[0_0_50px_#bb86fc70]" />
        </a>
        <?php endif; ?>
        <?php if ($banner2): ?>
        <a href="<?php echo esc_url($link2 ?: '#'); ?>" target="_blank" class="base-[50%]">
          <img src="<?php echo esc_url($banner2); ?>" alt="Banner 2"
            class="w-full h-full object-cover transition-all duration-500 group-hover:scale-105 shadow-[0_0_30px_#00000040] group-hover:shadow-[0_0_50px_#bb86fc70]" />
        </a>
        <?php endif; ?>
      </div>
      <?php endif; ?>

    </div>
  </div>
</section>


<h1 class=" text-xl font-bold text-white text-center my-10">หีเด้ง เว็บดูคลิปหลุด คลิปหลุดสาวสวย เบิ้มๆเด้งๆ</h1>
<div class="container mx-auto px-4 py-8 rounded-xl shadow-[0_0_60px_#2b0d2e99,0_0_20px_#ffffff66]">
  <!-- ส่วนที่ 1: คลิปหลุดคนดูเยอะ -->
  <h2 class=" text-xl font-bold text-pink-400 mb-4">คลิปหลุดคนดูเยอะ 🔥</h2>

  <?php
// Query โพสต์ยอดวิวสูงสุด 20 อันดับ
$popular_args = array(
  'post_type'      => 'post',
  'posts_per_page' => 20,
  'meta_key'       => 'views',
  'orderby'        => 'meta_value_num',
  'order'          => 'DESC',
);
$popular_query = new WP_Query($popular_args);
?>

  <?php if ($popular_query->have_posts()) : ?>
  <section class="py-6">
    <div class="max-w-7xl mx-auto px-4">
      <div id="popularScroll" class="flex overflow-x-auto gap-4 pb-3 no-scrollbar snap-x snap-mandatory scroll-smooth">
        <?php while ($popular_query->have_posts()) : $popular_query->the_post(); ?>
        <div
          class="w-full max-w-[300px] flex-shrink-0 rounded-xl overflow-hidden shadow-md hover:shadow-lg transition snap-start">
          <a href="<?php the_permalink(); ?>" class="block">
            <div class="aspect-w-16 aspect-h-9 relative overflow-hidden">
              <?php if (has_post_thumbnail()) : ?>
              <?php the_post_thumbnail('medium_large', ['class' => 'w-full object-cover h-[140px] rounded-md']); ?>
              <?php else : ?>
              <div class="bg-gray-700 flex items-center justify-center text-gray-300 h-[140px]">No Image</div>
              <?php endif; ?>

              <div
                class="absolute bottom-2 left-2 flex items-center text-xs bg-black/70 text-white px-2 py-0.5 rounded-full">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 mr-1" fill="none" viewBox="0 0 24 24"
                  stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M1.5 12s4.5-7.5 10.5-7.5S22.5 12 22.5 12s-4.5 7.5-10.5 7.5S1.5 12 1.5 12z" />
                  <circle cx="12" cy="12" r="3" stroke-width="2" />
                </svg>
                <?php echo esc_html(get_post_meta(get_the_ID(), 'views', true)) ?: '0'; ?> views
              </div>
            </div>
            <div class="pt-3 text-gray-100 text-md line-clamp-2"><?php the_title(); ?></div>
          </a>
        </div>
        <?php endwhile; ?>
      </div>
    </div>
  </section>

  <script>
    document.addEventListener("DOMContentLoaded", () => {
      const container = document.querySelector("#popularScroll");
      if (!container) return;

      const scrollStep = 250; // ระยะที่เลื่อนแต่ละครั้ง (px)
      const delay = 3000; // เวลาแต่ละรอบ (มิลลิวินาที)
      let direction = 1;

      setInterval(() => {
        if (container.scrollLeft + container.clientWidth >= container.scrollWidth) direction = -1;
        if (container.scrollLeft <= 0) direction = 1;
        container.scrollBy({
          left: scrollStep * direction,
          behavior: "smooth"
        });
      }, delay);
    });
  </script>

  <?php wp_reset_postdata(); endif; ?>

  <!-- ส่วนที่ 2: คลิปหลุดอัปเดตใหม่ -->
  <h2 class="text-xl font-bold text-pink-400 mt-10 mb-4">คลิปหลุดอัปเดตใหม่ 🆕</h2>

  <?php
  $paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
  $latest_args = array(
      'post_type'      => 'post',
      'posts_per_page' => 30,
      'paged' => $paged,
      'orderby' => 'date',
      'order' => 'DESC'
  );
  $latest_query = new WP_Query($latest_args);
  ?>

  <?php if ($latest_query->have_posts()) : ?>
  <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-6">
    <?php while ($latest_query->have_posts()) : $latest_query->the_post(); ?>
    <div class="rounded-xl overflow-hidden transition">
      <a href="<?php the_permalink(); ?>">
        <div class="aspect-w-16 aspect-h-9 overflow-hidden relative">
          <?php if (has_post_thumbnail()) : ?>
          <?php the_post_thumbnail('medium_large', ['class' => 'w-full object-cover h-[140px] rounded-md']); ?>
          <!-- Badge จำนวนวิว -->
          <div
            class="absolute bottom-2 left-2 flex items-center text-xs bg-black/70 text-white px-2 py-0.5 rounded-full">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 mr-1" fill="none" viewBox="0 0 24 24"
              stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M1.5 12s4.5-7.5 10.5-7.5S22.5 12 22.5 12s-4.5 7.5-10.5 7.5S1.5 12 1.5 12z" />
              <circle cx="12" cy="12" r="3" stroke-width="2" />
            </svg>
            <?php echo esc_html(get_post_meta(get_the_ID(), 'views', true)) ?: '0'; ?> views
          </div>
          <?php else : ?>
          <div class="bg-gray-700 flex items-center justify-center text-gray-300 h-[140px] object-cover rounded-sm">No
            Image</div>
          <?php endif; ?>
        </div>
        <h3 class="pt-3 text-[#b5b5b5] line-clamp-2"><?php the_title(); ?></h3>

      </a>
    </div>
    <?php endwhile; ?>
  </div>

  <!-- Pagination -->
  <div class="mt-8 flex justify-center">
    <?php
  $big = 999999999; // จำเป็นสำหรับ paginate_links
  $pages = paginate_links(array(
      'base' => str_replace($big, '%#%', esc_url(get_pagenum_link($big))),
      'format' => '?paged=%#%',
      'current' => max(1, get_query_var('paged')),
      'total' => $latest_query->max_num_pages,
      'prev_text' => 'ย้อนกลับ',
      'next_text' => 'หน้าถัดไป',
      'type' => 'array'
  ));

  if (is_array($pages)) :
      echo '<div class="flex items-center justify-center gap-2 text-sm">';
      foreach ($pages as $page) {
          // ตรวจว่าปุ่มไหนเป็นหน้าปัจจุบัน
          if (strpos($page, 'current') !== false) {
              echo '<span class="bg-pink-500 text-white font-semibold px-3 py-2 rounded-md">' . strip_tags($page) . '</span>';
          } elseif (strpos($page, 'prev') !== false || strpos($page, 'next') !== false) {
              // ปุ่มก่อนหน้า-ถัดไป
              echo str_replace(
                  array('<a', '</a>'),
                  array('<a class="border border-pink-600 text-pink-400 hover:bg-pink-500 hover:text-white px-4 py-2 rounded-md transition"', '</a>'),
                  $page
              );
          } else {
              // ปุ่มหมายเลขปกติ
              echo str_replace(
                  array('<a', '</a>'),
                  array('<a class="border border-pink-700 text-gray-200 hover:bg-pink-500 hover:text-white px-3 py-2 rounded-md transition"', '</a>'),
                  $page
              );
          }
      }
      echo '</div>';
  endif;
  ?>
  </div>

  <?php wp_reset_postdata(); else : ?>
  <p class="text-center text-gray-400">ยังไม่มีวิดีโอในขณะนี้</p>
  <?php endif; ?>

</div>

<div class="container mx-auto">
  <h3 class=" text-xl font-bold text-white text-center mt-10 mb-4">
    <?php echo esc_html(get_option('heeding_homepage_title')); ?></h3>
  <p class="!text-white text-sm">
    <?php echo strip_tags(get_option('heeding_homepage_description')); ?>
  </p>
</div>

<?php get_footer(); ?>
