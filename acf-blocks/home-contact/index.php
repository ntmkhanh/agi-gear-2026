<?php
$attrs = get_block_wrapper_attributes(['class' => 'agi-contact']);

$title     = get_field('title') ?: 'Contact Us';
$subtitle  = get_field('subtitle') ?: 'To make an enquiry or apply for a free trial, please fill out the form below.';
$shortcode = get_field('shortcode') ?: '';
?>
<section <?php echo $attrs; ?>>
  <div class="agi-contact__bg" aria-hidden="true">
    <span class="agi-contact__bg-text">CONTACT</span>
    <span class="agi-contact__bg-orb agi-contact__bg-orb--1"></span>
    <span class="agi-contact__bg-orb agi-contact__bg-orb--2"></span>
  </div>

  <div class="agi-container agi-contact__inner">
    <div class="agi-contact__card">
      <header class="agi-contact__header">
        <h2 class="agi-contact__title"><?php echo esc_html($title); ?></h2>
        <?php if (!empty($subtitle)) : ?>
          <p class="agi-contact__subtitle"><?php echo esc_html($subtitle); ?></p>
        <?php endif; ?>
      </header>

      <div class="agi-contact__form">
        <?php
          echo $shortcode
            ? do_shortcode($shortcode)
            : '<p class="agi-contact__empty">Add a form shortcode in block settings.</p>';
        ?>
      </div>
    </div>
  </div>
</section>