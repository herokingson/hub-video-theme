<?php
/**
 * The template for displaying the footer
 *
 * @package Hub_Video_Theme
 */
?>

<footer class="text-gray-300 mt-24 bg-[#290f27] pt-[60px] pb-[30px]">

  <!-- เมนูส่วนท้าย -->
  <nav class="flex flex-wrap justify-center gap-x-10 gap-y-3 mb-4 text-md">
    <?php
      // ตรวจสอบว่ามีเมนูตำแหน่ง 'footer' หรือไม่
      if (has_nav_menu('footer')) {
        wp_nav_menu(array(
          'theme_location' => 'footer',
          'container'      => false,
          'items_wrap'     => '%3$s', // แสดงเฉพาะ <li>
          'depth'          => 1,
          'link_before'    => '',
          'link_after'     => '',
          'menu_class'     => 'inline-flex',
          'walker'         => new class extends Walker_Nav_Menu {
            function start_el(&$output, $item, $depth = 0, $args = null, $id = 0) {
              $title = esc_html($item->title);
              $url   = esc_url($item->url);
              $output .= "<a href='{$url}' class='text-pink-400 hover:text-pink-300 transition'>{$title}</a>";
            }
          }
        ));
      } else {
        // ถ้าไม่มีเมนู ให้ใส่ลิงก์ตัวอย่าง
        echo '
          <a href="#" class="text-pink-400 hover:text-pink-300 transition">คลิปล่าสุด</a>
          <a href="#" class="text-pink-400 hover:text-pink-300 transition">Onlyfans</a>
          <a href="#" class="text-pink-400 hover:text-pink-300 transition">Mlive</a>
          <a href="#" class="text-pink-400 hover:text-pink-300 transition">THlive</a>
          <a href="#" class="text-pink-400 hover:text-pink-300 transition">คลิปหลุดนักศึกษา</a>
          <a href="#" class="text-pink-400 hover:text-pink-300 transition">หนังโป๊ไทย</a>
          <a href="#" class="text-pink-400 hover:text-pink-300 transition">ห้องเชือด</a>
        ';
      }
      ?>
  </nav>

  <!-- Copyright -->
  <p class="text-sm text-center text-gray-400">
    © <?php echo date('Y'); ?> <?php bloginfo('name'); ?>. All rights reserved.
  </p>
  </>
</footer>

<?php wp_footer(); ?>
</body>

</html>
