<?php
$attrs = get_block_wrapper_attributes(['class' => 'agi-about']);
$title = get_field('title') ?: 'About AGI';
$desc  = get_field('desc') ?: 'We build tools and solutions for modern creators.';
$btn_text = get_field('button_text') ?: 'Learn more';
$btn_link = get_field('button_link') ?: home_url('/about-agi/');
$image = get_field('image'); // ACF image field array
?>
<section <?php echo $attrs; ?>>
  <div class="agi-container agi-about__grid">
    <div class="agi-about__content">
      <h2 class="agi-h2"><?php echo esc_html($title); ?></h2>
      <p class="agi-desc"><?php echo esc_html($desc); ?></p>
      <a class="agi-btn" href="<?php echo esc_url($btn_link); ?>">
        <?php echo esc_html($btn_text); ?>
      </a>
    </div>

    <div class="agi-about__media">
      <?php if ($image): ?>
        <img src="<?php echo esc_url($image['url']); ?>"
             alt="<?php echo esc_attr($image['alt'] ?? ''); ?>">
      <?php endif; ?>
    </div>
  </div>
</section>