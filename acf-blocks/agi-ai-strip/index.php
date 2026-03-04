<?php
$attrs = get_block_wrapper_attributes(['class' => 'agi-ai-strip']);
$text  = get_field('text') ?: 'Ask AI for Help';
$link  = get_field('link') ?: home_url('/ask-ai-for-help/');
?>
<section <?php echo $attrs; ?>>
  <div class="agi-container agi-ai-strip__row">
    <div class="agi-ai-strip__text"><?php echo esc_html($text); ?></div>
    <a class="agi-ai-strip__cta" href="<?php echo esc_url($link); ?>" aria-label="Ask AI">
      <span aria-hidden="true">→</span>
    </a>
  </div>
</section>