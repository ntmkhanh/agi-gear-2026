<?php
$logo         = get_field('footer_logo'); 
$slogan       = get_field('footer_slogan') ?: 'Preserve Your Uniqniess';
?>

<footer class="wp-block-group" <?php echo $attrs; ?>>
    <div class="relative flex flex-col w-full">
        <div class="py-24 px-12 md:py-40 md:px-24 xl:px-40 ">
            <div class="flex flex-col md:flex-row gap-20 md:gap-24 md:justify-between">
                <div class="flex flex-col gap-12 md:gap-24">
                    <?php $main_logo = get_field('footer_logo'); ?>
                    <a href="<?php echo esc_url(home_url()); ?>" class="inline-block">
                        <?php if ($main_logo): ?>
                        <img src="<?php echo esc_url($main_logo['url']); ?>" alt="Logo" class="max-h-24 md:h-10 object-contain">
                        <?php else: ?>
                        <span class="text-xl text-neutral-400">AGI LOGO</span>
                        <?php endif; ?>
                    </a>

                    <div class="gap-12 md:h-[522px] xl:h-[67px]">
                        <?php $slogan = get_field('footer_slogan') ?: 'Slogan'; ?>
                        <h2 class="body-def"><?php echo esc_html($slogan); ?></h2>
                    </div>

                    <div class="flex flex-row gap-12">
                        <?php 
                      $social_links = get_field('socials_repeater'); 
                      if ($social_links):
                          foreach ($social_links as $link):
                              // Lấy dữ liệu từ sub-fields của repeater
                              $s_icon = $link['social_footer_logo']; 
                              $s_url  = $link['link']; 
                              
                              if ($s_icon): // Kiểm tra nếu có icon mới render thẻ
                      ?>
                        <a href="<?php echo esc_url($s_url); ?>" target="_blank" rel="nofollow">
                            <img src="<?php echo esc_url($s_icon['url']); ?>"
                                alt="<?php echo esc_attr($s_icon['alt'] ?: 'social icon'); ?>"
                                class="w-9 h-9 object-contain">
                        </a>
                        <?php 
                              endif;
                          endforeach;
                      endif;
                      ?>
                    </div>
                </div>

                <!-- get menu location 'footer_menu' and display with hierarchy -->
                <?php
                  function get_nav_menu_hierarchy($location) {
                      $locations = get_nav_menu_locations();
                      if (!isset($locations[$location])) return [];
                      
                      $menu = wp_get_nav_menu_object($locations[$location]);
                      $menu_items = wp_get_nav_menu_items($menu->term_id);
                      
                      $child_items = [];
                      foreach ($menu_items as $item) {
                          if ($item->menu_item_parent) {
                              $child_items[$item->menu_item_parent][] = $item;
                          }
                      }

                      $hierarchical_menu = [];
                      foreach ($menu_items as $item) {
                          if (!$item->menu_item_parent) {
                              $item->children = $child_items[$item->ID] ?? [];
                              $hierarchical_menu[] = $item;
                          }
                      }
                      return $hierarchical_menu;
                  }
                ?>
                <div class="flex flex-col xl:flex-row gap-20 md:gap-24">
                  <?php 
                        $menu_hierarchy = get_nav_menu_hierarchy('footer-menu'); 
                        
                        if ($menu_hierarchy):
                            $menu_chunks = array_chunk($menu_hierarchy, 2);

                            foreach ($menu_chunks as $chunk): ?>
                                <div class="flex flex-row gap-12 w-[351px] xl:w-auto"> <?php foreach ($chunk as $parent): ?>
                                        <div class="flex flex-col gap-4 w-[169.5px] xl:w-[147.6px] 2xl:w-[179.6px] 3xl:w-[195.6px]"> 
                                          <h3 class="body-md text-primary-500">
                                                <?php echo esc_html($parent->title); ?>
                                          </h3>
                                            <?php if (!empty($parent->children)): ?>
                                                <ul class="flex flex-col">
                                                    <?php foreach ($parent->children as $child): ?>
                                                        <li>
                                                            <a href="<?php echo esc_url($child->url); ?>" 
                                                              class="body-sm text-neutral-950 hover:text-neutral-300 transition-colors">
                                                                <?php echo esc_html($child->title); ?>
                                                            </a>
                                                        </li>
                                                    <?php endforeach; ?>
                                                </ul>
                                            <?php endif; ?>
                                        </div>
                                    <?php endforeach; ?>
                                    
                                </div>
                            <?php endforeach; 
                        endif; ?>
                </div>
            </div>
        </div>

        <div class="border-t border-neutral-200 py-16 px-12 md:py-16 md:px-24 full-width">
            <div class="flex flex-col md:flex-row justify-between items-center gap-12 md:gap-24">
                <div class="flex flex-row gap-12 md:gap-24">
                    <p><a href="<?php echo esc_url(home_url('/disclaimer')); ?>"
                            class="body-sm text-neutral-400 hover:opacity-70 transition">Disclaimer</a></p>
                    <p><a href="<?php echo esc_url(home_url('/privacy')); ?>"
                            class="body-sm text-neutral-400 hover:opacity-70 transition">Privacy Policy</a></p>
                </div>
                <div class="flex flex-col md:flex-row gap-4 md:gap-24">
                    <p class="body-sm text-neutral-400 text-center">
                        <?php echo get_field('copyright_text') ?: '© 2026 AGI TECHNOLOGY CO., LTD. All Rights Reserved.' ?>
                    </p>
                    <p class="body-sm text-neutral-400 text-center">
                        <?php echo get_field('design_by_text') ?: 'Design by RefineLab Studio' ?></p>
                </div>
            </div>
        </div>
    </div>
</footer>