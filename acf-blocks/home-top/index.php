<?php

$sliders = get_field('sliders') ?: [];
$align = $block['align'] ?? 'full';
$align_class = $align ? 'align' . $align : '';
?>

<style>
    .wp-block-post-title { display: none; }
    .wp-block-post-content:has(.wp-block-refine-lab-home-top) ~ .wp-block-group.is-layout-flex.wp-block-group-is-layout-flex { display: none; }
    .wp-block-refine-lab-home-top h1 mark {
        background: none;
        color: var(--color-primary-500);
        font-weight: inherit;
    }
    @keyframes slideUpFade {
        from { opacity: 0; transform: translateY(24px); }
        to   { opacity: 1; transform: translateY(0); }
    }
    .slide-animate {
        opacity: 0;
        animation: slideUpFade 0.7s cubic-bezier(0.22, 1, 0.36, 1) forwards;
    }
    .slide-animate-1 { animation-delay: 0.1s; }
    .slide-animate-2 { animation-delay: 0.3s; }
    .slide-animate-3 { animation-delay: 0.5s; }
    .slide-animate-4 { animation-delay: 0.7s; }
</style>

<section x-data class="wp-block-refine-lab-home-top relative left-1/2 -translate-x-1/2 w-screen overflow-x-hidden <?php echo esc_attr($align_class); ?>">
    <!-- Slider main container -->
    <div class="swiper" x-slider>
        <!-- Additional required wrapper -->
        <div class="swiper-wrapper h-full">
            <!-- Slides -->
            <?php foreach ($sliders as $slider) {
                $image_desktop = $slider['image_desktop'] ?: '';
                $image_mobile = $slider['image_mobile'] ?: '';
                $title = $slider['title'] ?: '';
                $text = $slider['text'] ?: '';
                $subtext = $slider['subtext'] ?: '';
                $link = $slider['button'] ?: '';
                ?>
                <div class="swiper-slide relative">
                    <picture>
                        <source media="(max-width: 500px)" srcset="<?php echo esc_url($image_mobile['url'] ?? ''); ?>">
                        <img src="<?php echo esc_url($image_desktop['url'] ?? ''); ?>"
                             alt="<?php echo esc_attr($title); ?>">
                    </picture>

                    <!-- Absolute overlay: content only -->
                    <div class="absolute inset-0 z-10 flex flex-col pointer-events-none">

                        <!-- Row 1: text + button -->
                        <div class="flex-1 flex items-end sm:items-center pb-[60px] sm:pb-[20px]">
                            <div class="w-full max-w-[1440px] mx-auto px-[20px] md:px-[40px] pointer-events-auto">
                                <div class="w-full md:w-1/2 flex flex-col gap-[24px]">
                                    <div class="flex flex-col gap-[12px]">
                                        <?php if ($title): ?>
                                        <h1 class="slide-animate slide-animate-1 display-2 text-neutral-950"><?php echo $title; ?></h1>
                                        <?php endif; ?>
                                        <?php if ($text): ?>
                                        <p class="slide-animate slide-animate-2 heading-6 text-neutral-950"><?php echo esc_html($text); ?></p>
                                        <?php endif; ?>
                                        <?php if ($subtext): ?>
                                        <span class="slide-animate slide-animate-3 body-def text-neutral-400"><?php echo esc_html($subtext); ?></span>
                                        <?php endif; ?>
                                    </div>
                                    <?php if ($link): ?>
                                    <a href="<?php echo esc_url($link['url']); ?>"
                                       target="<?php echo esc_attr($link['target'] ?: '_self'); ?>"
                                       class="slide-animate slide-animate-4 group btn inline-flex items-center btn-responsive self-start bg-primary-500 hover:bg-primary-600 duration-300">
                                        <?php echo esc_html($link['title']); ?>
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="transition-transform duration-300 group-hover:translate-x-0.5">
                                            <path d="M11.5056 5.20491C11.7789 4.93175 12.2221 4.93164 12.4953 5.20491L18.7949 11.5047C18.926 11.6359 18.9999 11.8142 19 11.9996C18.9999 12.1851 18.9261 12.3634 18.7949 12.4946L12.4953 18.7953C12.2221 19.0683 11.7789 19.0682 11.5056 18.7953C11.2323 18.522 11.2324 18.0788 11.5056 17.8055L16.6103 12.6996H5.69995C5.31351 12.6996 5.00017 12.3861 5 11.9996C5.00019 11.6132 5.31352 11.2997 5.69995 11.2997H16.6103L11.5056 6.19473C11.2323 5.92143 11.2324 5.47828 11.5056 5.20491Z" fill="white"/>
                                        </svg>
                                    </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <!-- Row 2: spacer to match nav bar height -->
                        <div class="pb-[20px] md:pb-[40px]" style="height: calc(40px + 20px)"></div>

                    </div>
                </div>
            <?php } ?>
        </div>

        <!-- Shared nav: single element outside swiper-wrapper so Swiper binds correctly -->
        <div class="absolute bottom-40 xl:bottom-80 left-0 right-0 z-20 w-full max-w-[1440px] mx-auto px-[20px] md:px-[40px] pb-0 flex justify-center md:justify-start lg:justify-end">
            <div class="flex items-center gap-[14px]">
                <div class="agi-button-prev hidden md:block cursor-pointer hover:opacity-80 transition-opacity duration-200">
                    <button class="cursor-pointer size-[40px] rounded-full bg-neutral-800 text-white flex items-center justify-center">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M11.5047 5.20458C11.7778 4.93172 12.2211 4.93189 12.4944 5.20458C12.7677 5.47785 12.7675 5.92103 12.4944 6.19441L7.38969 11.3003H18.3C18.6864 11.3003 18.9997 11.614 19 12.0003C18.9998 12.3867 18.6865 12.7003 18.3 12.7003H7.38969L12.4944 17.8053C12.7677 18.0785 12.7675 18.5217 12.4944 18.7951C12.2211 19.0683 11.7779 19.0684 11.5047 18.7951L5.20506 12.4952C5.07405 12.364 5.00009 12.1857 5 12.0003C5.00015 11.8149 5.07399 11.6365 5.20506 11.5054L11.5047 5.20458Z" fill="currentColor"/>
                        </svg>
                    </button>
                </div>
                <div class="agi-pagination flex gap-[8px] items-center"></div>
                <div class="agi-button-next hidden md:block cursor-pointer hover:opacity-80 transition-opacity duration-200">
                    <button class="cursor-pointer size-[40px] rounded-full bg-neutral-800 text-white flex items-center justify-center">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M11.5056 5.20491C11.7789 4.93175 12.2221 4.93164 12.4953 5.20491L18.7949 11.5047C18.926 11.6359 18.9999 11.8142 19 11.9996C18.9999 12.1851 18.9261 12.3634 18.7949 12.4946L12.4953 18.7953C12.2221 19.0683 11.7789 19.0682 11.5056 18.7953C11.2323 18.522 11.2324 18.0788 11.5056 17.8055L16.6103 12.6996H5.69995C5.31351 12.6996 5.00017 12.3861 5 11.9996C5.00019 11.6132 5.31352 11.2997 5.69995 11.2997H16.6103L11.5056 6.19473C11.2323 5.92143 11.2324 5.47828 11.5056 5.20491Z" fill="currentColor"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- If we need scrollbar -->
        <!-- <div class="swiper-scrollbar"></div> -->
    </div>
</section>