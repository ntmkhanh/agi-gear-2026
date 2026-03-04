<?php
$attrs = get_block_wrapper_attributes([
  'class' => 'agi-compat relative isolate overflow-hidden'
]);

$bg_url   = get_field('image_background'); // URL
$bg_word  = get_field('bg_word') ?: 'COMPATIBILITY';

$title     = get_field('title') ?: 'Compatibility';
$highlight = get_field('title_highlight') ?: 'Search';
$desc      = get_field('desc') ?: 'Verify product compatibility with supported motherboard models.';

$pill1_text = get_field('pill_1_text') ?: 'SSD';
$pill1_url  = get_field('pill_1_url') ?: '#';

$pill2_text = get_field('pill_2_text') ?: 'DRAM';
$pill2_url  = get_field('pill_2_url') ?: '#';
?>

<section <?php echo $attrs; ?> style="background: transparent !important; height:500px;">

<?php
$attrs = get_block_wrapper_attributes([
  'class' => 'agi-compat relative isolate overflow-hidden'
]);

$bg_url   = get_field('image_background'); // URL
$bg_word  = get_field('bg_word') ?: 'COMPATIBILITY';

$title     = get_field('title') ?: 'Compatibility';
$highlight = get_field('title_highlight') ?: 'Search';
$desc      = get_field('desc') ?: 'Verify product compatibility with supported motherboard models.';

$pill1_text = get_field('pill_1_text') ?: 'SSD';
$pill1_url  = get_field('pill_1_url') ?: '#';

$pill2_text = get_field('pill_2_text') ?: 'DRAM';
$pill2_url  = get_field('pill_2_url') ?: '#';
?>

<section <?php echo $attrs; ?> style="background: transparent !important; height:500px;">

  <!-- BG IMAGE (optional) -->
  <?php if ($bg_url): ?>
    <div class="absolute inset-0 z-0 pointer-events-none"
         style="
           background-image: url('<?php echo esc_url($bg_url); ?>');
           background-size: cover;
           background-repeat: no-repeat;
           background-position: center 78%;
           opacity: .40;
         ">
    </div>
  <?php endif; ?>

  <!-- Mint overlay -->
  <div class="absolute inset-0 z-[1] pointer-events-none"
       style="background: linear-gradient(
         to bottom,
         rgba(214,235,228,.88) 0%,
         rgba(232,244,240,.68) 45%,
         rgba(255,255,255,.40) 100%
       );">
  </div>

  <!-- BIG WORD -->
  <div class="absolute inset-x-0 top-12 z-[2] flex justify-center pointer-events-none">
    <div class="select-none text-center font-extrabold uppercase leading-none
                tracking-[0.18em]
                text-[clamp(64px,8vw,170px)]
                opacity-30"
         style="color:#bfc6c9;">
      <?php echo esc_html($bg_word); ?>
    </div>
  </div>

  <!-- CONTENT (padding theo Figma, nhưng section đã fixed 500px) -->
  <div class="relative z-[3] h-full">
    <div class="agi-container h-full pt-[160px] pb-[180px] text-center">

      <h2 class="text-[clamp(28px,3vw,44px)]
                 font-extrabold tracking-tight text-slate-900">
        <?php echo esc_html($title); ?>
        <span class="text-emerald-500"><?php echo esc_html($highlight); ?></span>
      </h2>

      <p class="mx-auto mt-4 max-w-2xl text-slate-600 text-sm md:text-base">
        <?php echo esc_html($desc); ?>
      </p>

      <div class="mt-6 flex items-center justify-center gap-3">
        <a href="<?php echo esc_url($pill1_url); ?>"
           class="group inline-flex items-center gap-2 rounded-full
                  bg-slate-900 px-5 py-2 text-white text-sm font-semibold
                  shadow-sm ring-1 ring-black/10 transition
                  hover:-translate-y-0.5 hover:bg-slate-800">
          <span><?php echo esc_html($pill1_text); ?></span>
          <span class="transition group-hover:translate-x-0.5">→</span>
        </a>

        <a href="<?php echo esc_url($pill2_url); ?>"
           class="group inline-flex items-center gap-2 rounded-full
                  bg-slate-900 px-5 py-2 text-white text-sm font-semibold
                  shadow-sm ring-1 ring-black/10 transition
                  hover:-translate-y-0.5 hover:bg-slate-800">
          <span><?php echo esc_html($pill2_text); ?></span>
          <span class="transition group-hover:translate-x-0.5">→</span>
        </a>
      </div>

    </div>
  </div>

</section>