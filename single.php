<?php
get_header();
?>

<style>
  .video-embed iframe {
    width: 100%;
    height: 480px;
    border: 0;
    border-radius: 0.75rem;
  }
</style>

<div class="container max-w-7xl mx-auto">
  <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
  <!-- Breadcrumb -->
  <?php
    $categories = get_the_terms(get_the_ID(), 'category');
    $video_tag = get_the_terms(get_the_ID(), 'post_tag');
?>
  <nav class="text-sm text-gray-300 py-5 flex items-center font-bold flex-wrap gap-1">
    <!-- หน้าแรก -->
    <a href="<?php echo esc_url(home_url('/')); ?>"
      class="flex items-center gap-1 text-[#ce69c8] hover:text-pink-300 font-bold transition">
      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
        class="w-4 h-4">
        <path stroke-linecap="round" stroke-linejoin="round"
          d="M3 9.75L12 4.5l9 5.25M4.5 10.5V19.5a.75.75 0 0 0 .75.75H9v-3.75a.75.75 0 0 1 .75-.75h4.5a.75.75 0 0 1 .75.75V20.25h3.75a.75.75 0 0 0 .75-.75V10.5" />
      </svg>
      หน้าแรก
    </a>

    <!-- ลูกศรคั่น -->
    <span class="text-gray-500">›</span>

    <!-- หมวดหมู่ / แท็ก -->
    <?php if ($categories && !is_wp_error($categories)) : ?>
    <?php
      $first_cat = $categories[0];
      echo '<a href="' . esc_url(get_term_link($first_cat)) . '" class="text-[#ce69c8] hover:text-pink-200 transition">';
      echo esc_html($first_cat->name);
      echo '</a>';
    ?>
    <span class="text-gray-500">›</span>
    <?php endif; ?>

    <!-- ชื่อโพสต์ -->
    <span class="text-pink-300 line-clamp-1"><?php the_title(); ?></span>
  </nav>

  <div class="shadow-[0_0_60px_#2b0d2e99,0_0_20px_#ffffff66] rounded-2xl p-6 md:p-8 text-[#ce69c8]">

    <?php if ($categories && !is_wp_error($categories)) : ?>
    <?php
      $total = count($categories);
      $i = 0;
      echo '<div class="flex flex-row justify-start gap-5 pb-2">';
      foreach ($categories as $cat) :
        $i++;
        echo '<a href="' . esc_url(get_category_link($cat->term_id)) . '" class="text-sm text-black rounded-md transition bg-[#ffb710] hover:bg-opacity-95 px-3 py-1">';
        echo esc_html($cat->name);
        echo '</a>';
      endforeach;
      echo '</div>';
    ?>
    <?php endif; ?>
    <!-- Title -->
    <h1 class="text-2xl md:text-xl font-bold text-[#abb2bf] leading-snug text-center md:text-left">
      <?php the_title(); ?>
    </h1>
    <?php
      $slider_items = get_option('mytheme_slider_data', []);
      if ($slider_items):
    ?>
    <section class="py-6">
      <div class="overflow-x-auto no-scrollbar grid grid-cols-1 md:grid-cols-2 gap-1">
        <?php foreach ($slider_items as $item): ?>
        <div>
          <a href="<?php echo esc_url($item['link']); ?>" target="_blank" class="flex-none w-48 md:w-56 group">
            <img src="<?php echo esc_url($item['image']); ?>" alt="<?php echo esc_attr($item['title']); ?>"
              class="w-full h-full object-cover" />
            <p class="text-center text-sm text-pink-300 mt-2 group-hover:text-pink-400">
              <?php echo esc_html($item['title']); ?></p>
          </a>
        </div>
        <?php endforeach; ?>
      </div>
    </section>
    <?php endif; ?>

    <!-- Iframe Video -->
    <?php
      $iframe = get_post_meta(get_the_ID(), '_video_iframe', true);
      if (!empty($iframe)) :
    ?>
    <div class="video-embed mb-6 overflow-hidden rounded-xl shadow-lg border border-[#53265C]/50">
      <?php echo $iframe; ?>
    </div>
    <?php endif; ?>

    <!-- Content -->
    <div class="prose max-w-none text-gray-300 prose-invert leading-relaxed mb-8">
      <?php the_content(); ?>
    </div>

    <?php
      $post_id = get_the_ID();

      // ดึงค่า likes และ views จาก post meta
      $likes = (int) get_post_meta($post_id, 'likes', true);
      $views = (int) get_post_meta($post_id, 'views', true);

      // ถ้าไม่มีค่า ให้กำหนดเริ่มต้น
      $likes = $likes ? $likes : 0;
      $views = $views ? $views : 0;

      if ($likes === '') {
        $likes = 0;
        update_post_meta($post_id, 'likes', 0); // สร้าง meta ถ้ายังไม่มี
      }
    ?>
    <!-- Like & Share Section -->
    <div
      class="flex flex-wrap items-center justify-between  text-gray-100 mt-8 p-4 rounded-xl border border-[#53265C]/50">

      <!-- Like / Views -->
      <div class="flex items-center gap-6 text-sm">
        <div class="flex items-center gap-2">
          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-5 h-5 text-pink-400">
            <path
              d="M12 4.248C8.852-1.57 0 1.74 0 8.7c0 4.66 4.188 8.14 10.313 13.28L12 23.25l1.688-1.27C19.813 16.84 24 13.36 24 8.7 24 1.74 15.148-1.57 12 4.248z" />
          </svg>
          <span class="text-pink-300">ถูกใจ :</span>
          <span id="like-count" class="font-semibold text-white"><?php echo number_format($likes); ?></span>
        </div>

        <div class="flex items-center gap-2">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
            class="w-5 h-5 text-pink-400">
            <path stroke-linecap="round" stroke-linejoin="round"
              d="M1.5 12s4.5-7.5 10.5-7.5S22.5 12 22.5 12s-4.5 7.5-10.5 7.5S1.5 12 1.5 12z" />
            <circle cx="12" cy="12" r="3" />
          </svg>
          <span class="text-pink-300">ยอดวิว :</span>
          <span class="font-semibold text-white"><?php echo number_format($views); ?></span>
        </div>
      </div>

      <!-- Buttons -->
      <div class="flex items-center gap-2 mt-4 md:mt-0">
        <!-- Like Button -->
        <?php
          $post_id = get_the_ID();
          $likes = get_post_meta($post_id, 'likes', true) ?: 0;
        ?>
        <button id="like-btn" data-post-id="<?php echo $post_id; ?>"
          class="px-4 py-2 bg-pink-400 rounded-lg text-white hover:bg-pink-500 transition">
          💗 ถูกใจ
        </button>

        <!-- Share Buttons -->
        <a href="https://social-plugins.line.me/lineit/share?url=<?php echo urlencode(get_permalink()); ?>"
          target="_blank" class="bg-[#00B900] hover:opacity-90 p-2 rounded-lg">
          <img src="https://cdn.jsdelivr.net/npm/simple-icons@v5/icons/line.svg" class="w-5 h-5 invert" alt="LINE">
        </a>
        <a href="https://twitter.com/share?url=<?php echo urlencode(get_permalink()); ?>&text=<?php echo urlencode(get_the_title()); ?>"
          target="_blank" class="bg-[#1DA1F2] hover:opacity-90 p-2 rounded-lg">
          <img src="https://cdn.jsdelivr.net/npm/simple-icons@v5/icons/twitter.svg" class="w-5 h-5 invert"
            alt="Twitter">
        </a>
        <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode(get_permalink()); ?>" target="_blank"
          class="bg-[#1877F2] hover:opacity-90 p-2 rounded-lg">
          <img src="https://cdn.jsdelivr.net/npm/simple-icons@v5/icons/facebook.svg" class="w-5 h-5 invert"
            alt="Facebook">
        </a>
        <a href="https://t.me/share/url?url=<?php echo urlencode(get_permalink()); ?>&text=<?php echo urlencode(get_the_title()); ?>"
          target="_blank" class="bg-[#229ED9] hover:opacity-90 p-2 rounded-lg">
          <img src="https://cdn.jsdelivr.net/npm/simple-icons@v5/icons/telegram.svg" class="w-5 h-5 invert"
            alt="Telegram">
        </a>
        <a href="https://vk.com/share.php?url=<?php echo urlencode(get_permalink()); ?>" target="_blank"
          class="bg-[#4C75A3] hover:opacity-90 p-2 rounded-lg">
          <img src="https://cdn.jsdelivr.net/npm/simple-icons@v5/icons/vk.svg" class="w-5 h-5 invert" alt="VK">
        </a>
      </div>
    </div>
    <!-- Tags & Actors -->
    <div class="shadow-[0_0_40px_#2b0d2e99,0_0_15px_#ffffff66] px-5 py-4 rounded-xl">
      <div class="flex flex-col gap-2">
        <div class="text-[#abb1bf] flex flex-row">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-pink-400 pr-2" fill="none" viewBox="0 0 24 24"
            stroke-width="2" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round"
              d="M15.75 7.5a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.5 20.25a8.25 8.25 0 1 1 15 0v.75H4.5v-.75Z" />
          </svg> ลงโดย : <a href="<?php echo get_site_url().'/author/'.get_the_author() ?>"
            class="text-[#ce69c8] hover:opacity-80 transition-all pl-2"><?php echo get_the_author(); ?></a>
        </div>
        <div class="flex items-center text-[#abb1bf] ">
          <!-- icon ปฏิทิน -->
          <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-pink-400 pr-2" fill="none" viewBox="0 0 24 24"
            stroke-width="2" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round"
              d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2Z" />
          </svg>
          <span>เผยแพร่เมื่อ :</span>
          <span class="text-gray-200 pl-2"><?php echo DateThai(get_the_date('j M Y')); ?></span>
        </div>
      </div>


      <?php
      $tags = get_the_terms(get_the_ID(), 'post_tag');
      if ($tags && !is_wp_error($tags)) :
    ?>
      <div class="mt-6">
        <h3 class="font-semibold text-pink-300 mb-2">แท็กที่เกี่ยวข้อง:</h3>
        <div class="flex flex-wrap gap-2">
          <?php foreach ($tags as $tag) : ?>
          <a href="<?php echo esc_url(get_term_link($tag)); ?>"
            class="bg-[#3A1046] hover:bg-[#5B1A66] text-[#ce69c8] px-3 py-1 rounded-full text-sm transition">
            #<?php echo esc_html($tag->name); ?>
          </a>
          <?php endforeach; ?>
        </div>
      </div>
      <?php endif; ?>
    </div>
    <div>
      <h1 class="text-xl font-bold text-white text-center my-10">คลิปที่น่าสนใจ</h1>
      <div>
        <?php
          $args = [
            'post_type' => 'post',
            'posts_per_page' => 15,
          ];
          $videos = new WP_Query($args);
        ?>
        <?php if ($videos->have_posts()) : ?>
        <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-5 gap-4 md:gap-6">
          <?php while ($videos->have_posts()) : $videos->the_post(); ?>
          <div class="relative rounded-lg overflow-hidden shadow hover:shadow-lg transition">

            <!-- ลิงก์ -->
            <a href="<?php the_permalink(); ?>" class="block group">

              <!-- Thumbnail -->
              <div class="relative aspect-[16/9] overflow-hidden">
                <?php if (has_post_thumbnail()) : ?>
                <?php the_post_thumbnail('medium_large', ['class' => 'w-full h-[170px] object-cover group-hover:scale-105 transition duration-300']); ?>
                <!-- Views -->
                <?php
                  $views = get_post_meta(get_the_ID(), 'views', true);
                  $views = $views ? number_format($views) : '0';
                ?>
                <div
                  class="absolute left-2 bottom-2 flex items-center gap-1 bg-black/70 text-gray-100 text-xs px-2 py-1 rounded">
                  <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-pink-400" fill="none" viewBox="0 0 24 24"
                    stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round"
                      d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.008 9.963 7.178.07.207.07.432 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.639 0-8.574-3.008-9.964-7.178Z" />
                    <circle cx="12" cy="12" r="3" />
                  </svg>
                  <?php echo $views; ?>
                </div>
                <?php else : ?>
                <div class="bg-gray-800 w-full h-full flex items-center justify-center text-gray-400">
                  No Thumbnail
                </div>
                <?php endif; ?>

                <!-- Badge -->
                <?php
                    // แสดง taxonomy แรกของ category_name หรือ text fallback
                    $badge = '';
                    $terms = get_the_terms(get_the_ID(), 'category_name');
                    if ($terms && !is_wp_error($terms)) {
                        $badge = esc_html($terms[0]->name);
                    }
                    if ($badge) :
                ?>
                <span class="absolute top-2 right-2 bg-[#2b0d2e] text-white text-xs px-2 py-1 rounded font-semibold">
                  <?php echo $badge; ?>
                </span>
                <?php endif; ?>



                <!-- Duration (meta field) -->
                <?php
                  $duration = get_post_meta(get_the_ID(), 'duration', true);
                  if ($duration) :
                ?>
                <span class="absolute bottom-2 right-2 bg-black/70 text-gray-100 text-xs px-2 py-1 rounded">
                  <?php echo esc_html($duration); ?>
                </span>
                <?php endif; ?>
              </div>

              <!-- Title -->
              <div class="pt-3">
                <h2
                  class="text-gray-200 text-sm font-semibold leading-tight line-clamp-2 group-hover:text-pink-400 transition">
                  <?php the_title(); ?>
                </h2>
              </div>

            </a>
          </div>
          <?php endwhile; ?>
        </div>

        <div class="flex justify-center mt-10">
          <a href="<?php echo get_site_url().'/category/'.esc_html($first_cat->slug); ?>"
            class="text-white border border-solid rounded border-[#592155] hover:bg-[#431a40] py-2 px-6" />ดูเพิ่มเติม</a>
        </div>
        <?php wp_reset_postdata(); ?>
        <?php else : ?>
        <p class=" text-gray-300">ยังไม่มีวิดีโอในขณะนี้</p>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <?php endwhile; endif; ?>
</div>

<?php get_footer(); ?>
