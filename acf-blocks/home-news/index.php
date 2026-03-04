<?php
$block_id = $block['id'] ?? '';

$section_title = get_field('section_title') ?: '';
$read_more     = get_field('read_more_link') ?: '';

$latest_posts = get_posts([
    'post_type'   => 'post',
    'post_status' => 'publish',
    'numberposts' => 3,
    'orderby'     => 'date',
    'order'       => 'DESC',
    'category_name' => 'news',
]);

$total_news_posts = wp_count_posts('post')->publish;
$news_cat = get_category_by_slug('news');
$news_count = $news_cat ? $news_cat->count : 0;

$post1 = $latest_posts[0] ?? null;
$post2 = $latest_posts[1] ?? null;
$post3 = $latest_posts[2] ?? null;

preg_match('/<mark[^>]*>(.*?)<\/mark>/is', $section_title, $mark_matches);
$watermark_text = $mark_matches[1] ?? '';
?>

<style>
.home-news h1 mark {
    background: none;
    color: var(--color-primary-500);
    font-weight: inherit;
    display: inline-block;
    position: relative;
    overflow: hidden;
    vertical-align: bottom;
    line-height: inherit;
}
.home-news-bg-text {
    -webkit-mask-image: linear-gradient(to top, transparent 0%, black 70%);
    mask-image: linear-gradient(to top, transparent 0%, black 70%);
}
.home-news-bg-text span {
    color: var(--color-neutral-100);
}

</style>

<section class="home-news py-[80px] md:py-[120px] lg:py-[160px] relative overflow-hidden">
    <!-- Background watermark text -->
    <?php if( $watermark_text ): ?>
    <div class="home-news-bg-text absolute top-0 left-0 w-full pointer-events-none select-none overflow-hidden leading-none flex justify-center" aria-hidden="true">
        <span class="block uppercase opacity-[0.3] text-[clamp(80px,15vw,220px)] leading-none tracking-tight display-1"><?php echo strip_tags($watermark_text); ?></span>
    </div>
    <?php endif; ?>
    <div class="w-full max-w-[1440px] mx-auto px-[20px] md:px-[40px] relative z-[1]">

        <!-- Header -->
        <div class="flex items-center justify-between mb-[32px] md:mb-[40px]">
            <h1 class="heading-1 text-neutral-950">
                <?php echo $section_title; ?>
            </h1>
            <?php if( $read_more && $news_count > 3 ): ?>
                <a href="<?php echo esc_url($read_more['url']); ?>"
                    target="<?php echo esc_attr($read_more['target'] ?: '_self'); ?>"
                    class="hidden lg:inline-flex items-center group btn-responsive bg-neutral-800 hover:bg-neutral-900 duration-200">
                    <?php echo esc_html($read_more['title'] ?: 'Read More'); ?>
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" class="transition-transform duration-200 group-hover:translate-x-0.5">
                        <path d="M11.5056 5.20491C11.7789 4.93175 12.2221 4.93164 12.4953 5.20491L18.7949 11.5047C18.926 11.6359 18.9999 11.8142 19 11.9996C18.9999 12.1851 18.9261 12.3634 18.7949 12.4946L12.4953 18.7953C12.2221 19.0683 11.7789 19.0682 11.5056 18.7953C11.2323 18.522 11.2324 18.0788 11.5056 17.8055L16.6103 12.6996H5.69995C5.31351 12.6996 5.00017 12.3861 5 11.9996C5.00019 11.6132 5.31352 11.2997 5.69995 11.2997H16.6103L11.5056 6.19473C11.2323 5.92143 11.2324 5.47828 11.5056 5.20491Z" fill="white"/>
                    </svg>
                </a>
            <?php endif; ?>
        </div>

        <!-- Grid -->
        <?php if( $latest_posts ): ?>
        <div class="grid grid-cols-1 xl:grid-cols-[2fr_3fr] gap-[16px] xl:gap-[24px]">

            <!-- Post 1 -->
            <?php if( $post1 ): ?>
            <article class="flex flex-col gap-[16px] md:grid md:grid-cols-[1fr_1fr] md:gap-[24px] xl:flex xl:flex-col xl:gap-[12px]">

                <?php if( has_post_thumbnail($post1) ): ?>
                <a href="<?php echo esc_url(get_permalink($post1)); ?>" class="block overflow-hidden group relative aspect-[4/3]">
                    <img src="<?php echo esc_url(get_the_post_thumbnail_url($post1, 'large')); ?>"
                         alt="<?php echo esc_attr(get_the_title($post1)); ?>"
                         class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                    <div class="absolute inset-0 bg-neutral-950 opacity-0 group-hover:opacity-20 transition-opacity duration-500"></div>
                </a>
                <?php endif; ?>

                <div class="flex flex-col gap-[8px] md:gap-[12px]">
                    <?php $tags1 = get_the_tags($post1->ID); if( $tags1 ): ?>
                    <div class="flex flex-wrap gap-[6px]">
                        <?php foreach( $tags1 as $tag ):
                            $tag_color = get_term_meta($tag->term_id, 'color', true) ?: 'var(--color-primary-500)';
                        ?>
                        <a href="<?php echo esc_url(get_tag_link($tag->term_id)); ?>"
                           style="background-color: <?php echo esc_attr($tag_color); ?>"
                           class="body-def px-[10px] py-[4px] text-white no-underline hover:opacity-80 transition-opacity duration-200">
                            <?php echo esc_html($tag->name); ?>
                        </a>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                    <h6 class="heading-6">
                        <a href="<?php echo esc_url(get_permalink($post1)); ?>" class="text-neutral-950 no-underline hover:text-primary-500 transition-colors duration-200">
                            <?php echo esc_html(get_the_title($post1)); ?>
                        </a>
                    </h6>
                    <p class="body-def text-neutral-400"><?php echo esc_html(get_the_date('Y-m-d', $post1)); ?></p>
                </div>

            </article>
            <?php endif; ?>

            <!-- Posts 2 & 3: [image | text] × 2 rows -->
            <div class="grid grid-cols-1 gap-[16px] md:grid-cols-[1fr_1fr] md:grid-rows-2 md:gap-[24px]">
                <?php foreach( [$post2, $post3] as $p ): if( !$p ) continue; ?>

                <!-- Image -->
                <div class="overflow-hidden aspect-[4/3]">
                    <?php if( has_post_thumbnail($p) ): ?>
                    <a href="<?php echo esc_url(get_permalink($p)); ?>" class="block h-full group relative">
                        <img src="<?php echo esc_url(get_the_post_thumbnail_url($p, 'large')); ?>"
                             alt="<?php echo esc_attr(get_the_title($p)); ?>"
                             class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                        <div class="absolute inset-0 bg-neutral-950 opacity-0 group-hover:opacity-20 transition-opacity duration-500"></div>
                    </a>
                    <?php endif; ?>
                </div>

                <!-- Text -->
                <div class="flex flex-col gap-[4px] md:gap-[12px]">
                    <?php $tags = get_the_tags($p->ID); if( $tags ): ?>
                    <div class="flex flex-wrap gap-[6px]">
                        <?php foreach( $tags as $tag ):
                            $tag_color = get_term_meta($tag->term_id, 'color', true) ?: 'var(--color-primary-500)';
                        ?>
                        <a href="<?php echo esc_url(get_tag_link($tag->term_id)); ?>"
                           style="background-color: <?php echo esc_attr($tag_color); ?>"
                           class="body-def px-[10px] py-[4px] text-white no-underline hover:opacity-80 transition-opacity duration-200">
                            <?php echo esc_html($tag->name); ?>
                        </a>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                    <h6 class="heading-6">
                        <a href="<?php echo esc_url(get_permalink($p)); ?>" class="text-neutral-950 no-underline hover:text-primary-500 transition-colors duration-200">
                            <?php echo esc_html(get_the_title($p)); ?>
                        </a>
                    </h6>
                    <p class="body-def text-neutral-400"><?php echo esc_html(get_the_date('Y-m-d', $p)); ?></p>
                </div>

                <?php endforeach; ?>
            </div>

        </div>

        <?php if( $read_more && $news_count > 3 ): ?>
        <div class="flex justify-center mt-[24px] lg:hidden">
            <a href="<?php echo esc_url($read_more['url']); ?>"
               target="<?php echo esc_attr($read_more['target'] ?: '_self'); ?>"
               class="group inline-flex items-center btn-responsive bg-neutral-800 hover:bg-neutral-900 duration-200">
                <?php echo esc_html($read_more['title'] ?: 'Read More'); ?>
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" class="transition-transform duration-200 group-hover:translate-x-0.5">
                    <path d="M11.5056 5.20491C11.7789 4.93175 12.2221 4.93164 12.4953 5.20491L18.7949 11.5047C18.926 11.6359 18.9999 11.8142 19 11.9996C18.9999 12.1851 18.9261 12.3634 18.7949 12.4946L12.4953 18.7953C12.2221 19.0683 11.7789 19.0682 11.5056 18.7953C11.2323 18.522 11.2324 18.0788 11.5056 17.8055L16.6103 12.6996H5.69995C5.31351 12.6996 5.00017 12.3861 5 11.9996C5.00019 11.6132 5.31352 11.2997 5.69995 11.2997H16.6103L11.5056 6.19473C11.2323 5.92143 11.2324 5.47828 11.5056 5.20491Z" fill="white"/>
                </svg>
            </a>
        </div>
        <?php endif; ?>

        <?php endif; ?>

    </div>
</section>