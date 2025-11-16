<?php
/*
Template Name: Search – All Posts Grid
Description: แสดงผลการค้นหาทั้งหมดในรูปแบบกริด (Tailwind)
*/
get_header();
?>

<section class="py-4 border-t border-[#4B1A55]">
  <div class="max-w-7xl mx-auto px-4">

    <!-- ปุ่ม Top Tabs -->
    <div class="flex justify-center flex-wrap gap-3 mb-4 mt-5">
      <a href="<?php echo esc_url(home_url()); ?>"
        class="flex items-center gap-2 rounded-md bg-[#3A1046] px-5 py-3 text-xl font-semibold text-white hover:bg-[#4E1861]">
        <span class="text-yellow-400">⭐</span> คลิปหลุดมาใหม่
      </a>
      <a href="<?php echo esc_url(home_url('/category/popular/')); ?>"
        class="flex items-center gap-2 rounded-md bg-[#4E0E2C] px-5 py-3 text-xl font-semibold text-white hover:bg-[#5C1337]">
        <span class="text-red-400">🔥</span> คลิปหลุดยอดนิยม
      </a>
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


<section>
  <div class="container mx-auto px-4 pt-4 pb-8 rounded-xl shadow-[0_0_60px_#2b0d2e99,0_0_20px_#ffffff66]">
    <div class="max-w-7xl mx-auto px-4">
      <h1 class="text-2xl font-bold text-white mb-4">
        🔍 ผลการค้นหาสำหรับ: "<?php echo esc_html(get_search_query()); ?>"
      </h1>

      <?php if (have_posts()) : ?>
      <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-6">
        <?php while (have_posts()) : the_post(); ?>
        <div class="rounded-xl overflow-hidden transition hover:shadow-lg hover:-translate-y-1 duration-300">
          <a href="<?php the_permalink(); ?>" class="block relative">
            <!-- Thumbnail -->
            <div class="aspect-w-16 aspect-h-9 overflow-hidden relative">
              <?php if (has_post_thumbnail()) : ?>
              <?php the_post_thumbnail('medium_large', ['class' => 'w-full h-full object-cover']); ?>
              <!-- Badge: Views (ถ้ามี field) -->
              <?php $views = get_post_meta(get_the_ID(), 'views', true);
                    if ($views) :
                  ?>
              <div
                class="absolute bottom-2 left-2 flex items-center text-xs bg-black/70 text-white px-2 py-0.5 rounded-full">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 mr-1" fill="none" viewBox="0 0 24 24"
                  stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M1.5 12s4.5-7.5 10.5-7.5S22.5 12 22.5 12s-4.5 7.5-10.5 7.5S1.5 12 1.5 12z" />
                  <circle cx="12" cy="12" r="3" stroke-width="2" />
                </svg>
                <?php echo esc_html($views); ?> views
              </div>
              <?php endif; ?>
              <?php else : ?>
              <div class="bg-gray-700 w-full h-[140px] flex items-center justify-center text-gray-300">
                No Image
              </div>
              <?php endif; ?>
            </div>

            <!-- Title -->
            <h3 class="pt-3 text-[#b5b5b5] line-clamp-2 text-sm md:text-base">
              <?php the_title(); ?>
            </h3>
          </a>
        </div>
        <?php endwhile; ?>
      </div>

      <!-- Pagination -->
      <div class="mt-10 flex justify-center">
        <?php
        $pages = paginate_links([
          'type' => 'array',
          'prev_text' => 'ย้อนกลับ',
          'next_text' => 'หน้าถัดไป',
        ]);
        if ($pages) :
          echo '<div class="flex items-center justify-center gap-2 text-sm">';
          foreach ($pages as $page) {
            if (strpos($page, 'current') !== false) {
              echo '<span class="bg-pink-500 text-white font-semibold px-3 py-2 rounded-md">' . strip_tags($page) . '</span>';
            } else {
              echo str_replace(
                ['<a', '</a>'],
                ['<a class="border border-pink-700 text-gray-200 hover:bg-pink-500 hover:text-white px-3 py-2 rounded-md transition"', '</a>'],
                $page
              );
            }
          }
          echo '</div>';
        endif;
        ?>
      </div>

      <?php else : ?>
      <p class="text-center text-gray-400 mt-10">ไม่พบผลการค้นหาที่ตรงกับ "<?php echo esc_html(get_search_query()); ?>"
      </p>
      <?php endif; ?>
    </div>
  </div>
</section>

<?php get_footer(); ?>
