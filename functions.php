<?php
if ( ! defined( 'ABSPATH' ) ){
    exit;
}

add_action( 'wp_enqueue_scripts', function() {
  wp_enqueue_style(
    'tailwindcss',
    get_template_directory_uri() . '/dist/css/app.css',
    array(),
    filemtime( get_template_directory() . '/dist/css/app.css' )
  );
   wp_enqueue_script('hubvideo-theme', get_template_directory_uri() . '/dist/js/app.js', [], 'v1.3' . date('YmdHs'));

});

add_theme_support('post-thumbnails');
add_theme_support('page-templates');
add_theme_support('title-tag');

function hub_force_classic_editor_for_video($use_block_editor, $post_type) {
    if ($post_type === 'video') {
        return false; // ปิด Gutenberg
    }
    return $use_block_editor;
}
add_filter('use_block_editor_for_post_type', 'hub_force_classic_editor_for_video', 10, 2);
add_filter('use_block_editor_for_post', '__return_false', 10);


register_nav_menus( array(
  'primary' => __( 'Primary Menu', 'cotactic-theme' ),
  'footer'  => __( 'Footer Menu', 'cotactic-theme' ),
) );


// ---------- Admin Menu: Banner Settings ----------
add_action('admin_menu', function() {
    add_menu_page(
        'Banner Settings',
        'Banner Settings',
        'manage_options',
        'cgsd-banner',
        'cgsd_banner_page',
        'dashicons-format-image',
        25
    );
});

// ---------- Settings Page ----------
function cgsd_banner_page() {
    ?>
<div class="wrap">
  <h1>Banner Settings</h1>
  <p>อัปโหลดรูป Banner และใส่ลิงก์ของแต่ละรูป จากนั้นกด Save</p>
  <form method="post" action="options.php">
    <?php
            settings_fields('cgsd_banner_group');
            do_settings_sections('cgsd-banner');
            submit_button('Save Banners');
            ?>
  </form>
</div>
<?php
}

// ---------- Register Options ----------
add_action('admin_init', function() {
    // Register 4 options: image1, link1, image2, link2
    register_setting('cgsd_banner_group', 'cgsd_banner_image1');
    register_setting('cgsd_banner_group', 'cgsd_banner_link1');
    register_setting('cgsd_banner_group', 'cgsd_banner_image2');
    register_setting('cgsd_banner_group', 'cgsd_banner_link2');

    add_settings_section('cgsd_banner_section', '', null, 'cgsd-banner');

    // Banner 1
    add_settings_field('cgsd_banner_image1', 'Banner 1', function() {
        $img = esc_url(get_option('cgsd_banner_image1'));
        $link = esc_url(get_option('cgsd_banner_link1'));
        echo '<p><strong>Image:</strong></p>';
        echo '<input type="text" id="cgsd_banner_image1" name="cgsd_banner_image1" value="' . $img . '" class="regular-text" />';
        echo ' <input type="button" class="button" value="Upload" id="cgsd_banner_image1_btn" />';
        if ($img) echo '<div><img src="' . $img . '" style="max-width:300px;margin-top:10px;border-radius:6px;"></div>';
        echo '<p style="margin-top:10px;"><strong>Link:</strong></p>';
        echo '<input type="url" name="cgsd_banner_link1" value="' . $link . '" class="regular-text" placeholder="https://example.com" />';
    }, 'cgsd-banner', 'cgsd_banner_section');

    // Banner 2
    add_settings_field('cgsd_banner_image2', 'Banner 2', function() {
        $img = esc_url(get_option('cgsd_banner_image2'));
        $link = esc_url(get_option('cgsd_banner_link2'));
        echo '<p><strong>Image:</strong></p>';
        echo '<input type="text" id="cgsd_banner_image2" name="cgsd_banner_image2" value="' . $img . '" class="regular-text" />';
        echo ' <input type="button" class="button" value="Upload" id="cgsd_banner_image2_btn" />';
        if ($img) echo '<div><img src="' . $img . '" style="max-width:300px;margin-top:10px;border-radius:6px;"></div>';
        echo '<p style="margin-top:10px;"><strong>Link:</strong></p>';
        echo '<input type="url" name="cgsd_banner_link2" value="' . $link . '" class="regular-text" placeholder="https://example.com" />';
    }, 'cgsd-banner', 'cgsd_banner_section');
});

// ---------- JS Media Uploader ----------
add_action('admin_footer', function() {
    $screen = get_current_screen();
    if ($screen->id !== 'toplevel_page_cgsd-banner') return;
    ?>
<script>
  jQuery(document).ready(function ($) {
    function bindUploader(inputId, buttonId) {
      let frame;
      $('#' + buttonId).on('click', function (e) {
        e.preventDefault();
        if (frame) {
          frame.open();
          return;
        }
        frame = wp.media({
          title: 'Select or Upload Banner',
          button: {
            text: 'Use this image'
          },
          multiple: false
        });
        frame.on('select', function () {
          const attachment = frame.state().get('selection').first().toJSON();
          $('#' + inputId).val(attachment.url);
        });
        frame.open();
      });
    }
    bindUploader('cgsd_banner_image1', 'cgsd_banner_image1_btn');
    bindUploader('cgsd_banner_image2', 'cgsd_banner_image2_btn');
  });
</script>
<?php
});

function add_video_view_count() {
  if (is_singular('post')) {
    $post_id = get_the_ID();
    $views = get_post_meta($post_id, 'views', true);
    $views = $views ? intval($views) + 1 : 1;
    update_post_meta($post_id, 'views', $views);
  }
}
add_action('wp_head', 'add_video_view_count');

function ajax_increase_like() {
  $post_id = intval($_POST['post_id']);
  $likes = (int) get_post_meta($post_id, 'likes', true);
  $new_likes = $likes + 1;
  update_post_meta($post_id, 'likes', $new_likes);
  wp_send_json_success(['new_likes' => $new_likes]); // ✅ ต้องมี
}
add_action('wp_ajax_increase_like', 'ajax_increase_like');
add_action('wp_ajax_nopriv_increase_like', 'ajax_increase_like');

// --- สร้างเมนูใน Settings สำหรับจัดการรูปและลิงก์ ---
function mytheme_register_slider_menu() {
  add_menu_page(
    'หน้าเลื่อนรูป',
    'หน้าเลื่อนรูป',
    'manage_options',
    'mytheme-slider-settings',
    'mytheme_slider_settings_page',
    'dashicons-images-alt2',
    25
  );
}
add_action('admin_menu', 'mytheme_register_slider_menu');


// --- สร้างฟังก์ชันหน้า Settings ---
function mytheme_slider_settings_page() {
  if (isset($_POST['mytheme_save_slider'])) {
    update_option('mytheme_slider_data', $_POST['slider']);
    echo '<div class="updated"><p>บันทึกข้อมูลเรียบร้อยแล้ว ✅</p></div>';
  }

  $slider = get_option('mytheme_slider_data', []);
  ?>
<div class="wrap">
  <h1>จัดการรูปและลิงก์หน้าเลื่อน (Frontend Slider)</h1>
  <form method="post">
    <table class="form-table" id="slider-table">
      <thead>
        <tr>
          <th>รูปภาพ URL</th>
          <th>ลิงก์</th>
          <th>ลบ</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($slider)) : foreach ($slider as $i => $item) : ?>
        <tr>
          <td><input type="text" name="slider[<?php echo $i; ?>][image]" value="<?php echo esc_attr($item['image']); ?>"
              class="regular-text" /></td>
          <td><input type="text" name="slider[<?php echo $i; ?>][link]" value="<?php echo esc_attr($item['link']); ?>"
              class="regular-text" /></td>
          <td><button type="buttoหn" class="button remove-row">ลบ</button></td>
        </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>

    <button type="button" class="button add-row">+ เพิ่มแถว</button>
    <p><input type="submit" name="mytheme_save_slider" class="button-primary" value="บันทึกการเปลี่ยนแปลง"></p>
  </form>

  <script>
    document.addEventListener('DOMContentLoaded', function () {
      const table = document.querySelector('#slider-table tbody');
      document.querySelector('.add-row').addEventListener('click', function () {
        const index = table.rows.length;
        const row = document.createElement('tr');
        row.innerHTML = `
          <td><input type="text" name="slider[${index}][image]" class="regular-text" /></td>
          <td><input type="text" name="slider[${index}][link]" class="regular-text" /></td>
          <td><button type="button" class="button remove-row">ลบ</button></td>
        `;
        table.appendChild(row);
      });

      table.addEventListener('click', e => {
        if (e.target.classList.contains('remove-row')) {
          e.target.closest('tr').remove();
        }
      });
    });
  </script>
</div>
<?php
}

// ====== เพิ่มเมนูตั้งค่า Title & Description หน้าแรก ======
function heeding_homepage_settings_menu() {
  add_menu_page(
    'ตั้งค่าข้อความหน้าแรก',     // ชื่อบนเมนู
    'ข้อความหน้าแรก',              // Label ใน Dashboard
    'manage_options',               // สิทธิ์
    'heeding-homepage-settings',    // slug URL
    'heeding_homepage_settings_page', // callback function
    'dashicons-edit-large',         // ไอคอนในเมนู
    21                              // ตำแหน่งในเมนู
  );
}
add_action('admin_menu', 'heeding_homepage_settings_menu');

// ====== สร้างหน้า Settings ในหลังบ้าน ======
function heeding_homepage_settings_page() {
  ?>
<div class="wrap">
  <h1>ตั้งค่าข้อความหน้าแรก (Title & Description)</h1>
  <form method="post" action="options.php">
    <?php
        settings_fields('heeding_homepage_settings_group');
        do_settings_sections('heeding-homepage-settings');
        submit_button('บันทึกการตั้งค่า');
      ?>
  </form>
</div>
<?php
}

// ====== Register fields ======
function heeding_register_homepage_settings() {
  register_setting('heeding_homepage_settings_group', 'heeding_homepage_title');
  register_setting('heeding_homepage_settings_group', 'heeding_homepage_description');

  add_settings_section('heeding_homepage_main', 'ข้อความหน้าแรก', '', 'heeding-homepage-settings');

  add_settings_field('heeding_homepage_title', 'หัวข้อ (Title)', 'heeding_title_field', 'heeding-homepage-settings', 'heeding_homepage_main');
  add_settings_field('heeding_homepage_description', 'คำอธิบาย (Description)', 'heeding_description_field', 'heeding-homepage-settings', 'heeding_homepage_main');
}
add_action('admin_init', 'heeding_register_homepage_settings');

// ====== Field Inputs ======
function heeding_title_field() {
  $title = get_option('heeding_homepage_title');
  echo '<input type="text" name="heeding_homepage_title" value="' . esc_attr($title) . '" class="regular-text" style="width:100%;max-width:600px">';
}

function heeding_description_field() {
  $desc = get_option('heeding_homepage_description');
  echo '<textarea name="heeding_homepage_description" rows="10" class="large-text" style="width:100%;max-width:800px;">' . esc_textarea($desc) . '</textarea>';
}

function DateThai($strDate) {
  $strYear = date("Y",strtotime($strDate))+543;
  $strMonth= date("n",strtotime($strDate));
  $strDay= date("j",strtotime($strDate));
  $strHour= date("H",strtotime($strDate));
  $strMinute= date("i",strtotime($strDate));
  $strSeconds= date("s",strtotime($strDate));
 $strMonthCut = array("","มกราคม","กุมภาพันธ์","มีนาคม","เมษายน","พฤษภาคม","มิถุนายน","กรกฎาคม","สิงหาคม","กันยายน","ตุลาคม","พฤศจิกายน","ธันวาคม");
  $strMonthThai=$strMonthCut[$strMonth];
  return "$strDay $strMonthThai $strYear";
}

// 🔧 ปิดการโหลด Gutenberg block library CSS ในทุกหน้า
function remove_wp_block_library_css() {
  wp_dequeue_style('wp-block-library');
  wp_dequeue_style('wp-block-library-theme');
  wp_dequeue_style('wc-blocks-style'); // ถ้ามี WooCommerce
}
add_action('wp_enqueue_scripts', 'remove_wp_block_library_css', 100);

function theme_custom_logo_setup() {
    add_theme_support('custom-logo', array(
        'height'      => 100, // ความสูงโลโก้ (px)
        'width'       => 400, // ความกว้างโลโก้ (px)
        'flex-height' => true,
        'flex-width'  => true,
        'header-text' => array('site-title', 'site-description'),
    ));
}
add_action('after_setup_theme', 'theme_custom_logo_setup');

// --- สร้างเมนูใน Settings สำหรับจัดการปุ่มหน้าแรก ---
function mytheme_register_homebuttons_menu() {
  add_menu_page(
    'ปุ่มหน้าแรก',
    'ปุ่มหน้าแรก',
    'manage_options',
    'mytheme-homebuttons-settings',
    'mytheme_homebuttons_settings_page',
    'dashicons-admin-links',
    26
  );
}
add_action('admin_menu', 'mytheme_register_homebuttons_menu');


// --- Register Settings ---
add_action('admin_init', function() {
    register_setting('mytheme_homebuttons_group', 'home_button1_text');
    register_setting('mytheme_homebuttons_group', 'home_button1_link');
    register_setting('mytheme_homebuttons_group', 'home_button2_text');
    register_setting('mytheme_homebuttons_group', 'home_button2_link');

    // เพิ่มข้อความแจ้งเตือนเมื่อบันทึกสำเร็จ
    if (isset($_GET['settings-updated']) && $_GET['settings-updated']) {
        add_settings_error('mytheme_homebuttons_messages', 'mytheme_homebuttons_message', '✅ บันทึกการเปลี่ยนแปลงเรียบร้อยแล้ว!', 'updated');
    }
});


// --- สร้างหน้า Settings page ---
function mytheme_homebuttons_settings_page() {
    ?>
<div class="wrap">
  <h1>ตั้งค่าปุ่มหน้าแรก</h1>
  <p>จัดการข้อความและลิงก์สำหรับปุ่ม “คลิปหลุดมาใหม่” และ “คลิปหลุดยอดนิยม”</p>

  <?php settings_errors('mytheme_homebuttons_messages'); ?>

  <form method="post" action="options.php">
    <?php
            settings_fields('mytheme_homebuttons_group');
            do_settings_sections('mytheme_homebuttons_group');
            ?>

    <table class="form-table" style="max-width:600px;">
      <tr valign="top">
        <th scope="row">ข้อความปุ่ม 1</th>
        <td><input type="text" name="home_button1_text"
            value="<?php echo esc_attr(get_option('home_button1_text', '⭐ คลิปหลุดมาใหม่')); ?>" class="regular-text" />
        </td>
      </tr>
      <tr valign="top">
        <th scope="row">ลิงก์ปุ่ม 1</th>
        <td><input type="url" name="home_button1_link"
            value="<?php echo esc_url(get_option('home_button1_link', home_url())); ?>" class="regular-text" /></td>
      </tr>
      <tr valign="top">
        <th scope="row">ข้อความปุ่ม 2</th>
        <td><input type="text" name="home_button2_text"
            value="<?php echo esc_attr(get_option('home_button2_text', '🔥 คลิปหลุดยอดนิยม')); ?>"
            class="regular-text" /></td>
      </tr>
      <tr valign="top">
        <th scope="row">ลิงก์ปุ่ม 2</th>
        <td><input type="url" name="home_button2_link"
            value="<?php echo esc_url(get_option('home_button2_link', home_url('/category/popular/'))); ?>"
            class="regular-text" /></td>
      </tr>
    </table>

    <?php submit_button('บันทึกการเปลี่ยนแปลง'); ?>
  </form>
</div>
<?php
}


?>
