<?php
// Fetch ACF fields
$block_title = get_field('block_title') ?: '';
$opportunities = get_field('sponsorship_options') ?: [];
$quotes = get_field('quotes') ?: [];

$background_color = get_field('background_color') ?: '#FFFFFF';
$text_color = get_field('text_color') ?: '#121212';
$accent_color = get_field('accent_color') ?: '#121212';

// Count the number of items in each array
$quote_count = count($quotes);
$opportunity_count = count($opportunities);

// Calculate flex values
$total_items = $quote_count + $opportunity_count;
$quote_flex = $total_items > 0 ? $quote_count : 1; // Prevent division by zero
$opportunity_flex = $total_items > 0 ? $opportunity_count : 1;
?>

<section class="sponsor-tout-module-wrapper" style="--module-background-color: <?php echo esc_attr($background_color) ?>; --module-text-color: <?php echo esc_attr($text_color) ?>; --module-accent-color: <?php echo esc_attr($accent_color) ?>;">
    <div class="sponsor-tout-content-wrapper">
        <h1 class="sponsor-tout-title"><?php echo esc_html($block_title) ?></h1>
        <div class="sponsor-tout-items-wrapper">
            <div class="sponsor-tout-item-quotes-wrapper" style="flex: <?php echo esc_attr($quote_flex); ?>;">
                <!-- loop through quotes -->
                <?php 
                // loop through repeating sponsor options? 
                foreach ($quotes as $index => $quote) :
                    $sponsor_quote = $quote['sponsor_testimonial_quote'] ?: '';
                    $sponsor_quote_headshot = $quote['headshot_image'] ?: '';
                    $sponsor_quote_name = $quote['quote_source_name'] ?: '';
                    $sponsor_quote_job = $quote['quote_source_job'] ?: '';
                    $sponsor_quote_company = $quote['quote_source_company'] ?: '';
                    $sponsor_quote_company_logo = $quote['quote_source_company_logo'] ?: '';
                ?>
                <div class="sponsor-tout-item quote">
                    <div class="sponsor-tout-quote-svg">
                        <svg xmlns="http://www.w3.org/2000/svg" width="83" height="61" viewBox="0 0 83 61" fill="none">
                            <g clip-path="url(#clip0_2147_745)">
                                <path d="M0 61V29.5029L15.8181 0H31.2103L22.3957 26.6169H33.8988V61H0ZM49.1012 61V29.5029L64.9193 0H80.1217L71.4969 26.6169H83V61H49.1012Z" fill="<?php echo esc_attr($accent_color) ?>"/>
                            </g>
                            <defs>
                                <clipPath id="clip0_2147_745">
                                    <rect width="83" height="61" fill="white"/>
                                </clipPath>
                            </defs>
                        </svg>
                    </div>
                    <div class="sponsor-tout-quote"><?php echo esc_html($sponsor_quote) ?></div>
                    <div class="sponsor-tout-quote-source-wrapper">
                        <?php if ($sponsor_quote_headshot): ?><img src="<?php echo esc_url($sponsor_quote_headshot) ?>" /><?php endif; ?>
                        <div class="sponsor-tout-quote-source-info-wrapper">
                            <?php if ($sponsor_quote_name): ?>
                            <div class="sponsor-tout-quote-source-name"><?php echo esc_html($sponsor_quote_name) ?></div>
                            <?php endif; ?>
                            <?php if ($sponsor_quote_job || $sponsor_quote_company): ?>
                            <div class="sponsor-tout-quote-source-pro-wrapper"><?php echo !empty($sponsor_quote_job) ? esc_html($sponsor_quote_job) . ', ' : ''; ?><?php echo !empty($sponsor_quote_company) ? esc_html($sponsor_quote_company) : ''; ?></div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php if ($sponsor_quote_company_logo): ?>
                    <div class="sponsor-tout-quote-source-company-logo-wrapper">
                        <img src="<?php echo esc_url($sponsor_quote_company_logo) ?>" >
                    </div>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
                <!-- end loop -->
            </div>
            <div class="sponsor-tout-item-options-wrapper" style="flex: <?php echo esc_attr($opportunity_flex); ?>;">
                <?php 
                // loop through repeating sponsor options? 
                foreach ($opportunities as $index => $opportunity) :
                    $sponsor_prompt_background_asset_type = $opportunity['background_asset_type'] ?? 'image';

                    if ($sponsor_prompt_background_asset_type === 'image') {
                        $image_url = esc_url($opportunity['background_image'] ?? '');
                        $sponsor_prompt_background_asset = $image_url ? "url('$image_url') center no-repeat" : '#000';
                    } elseif ($sponsor_prompt_background_asset_type === 'gradient_color') {
                        $raw_colors = $opportunity['gradient_background_colors'] ?? [];

                        // Extract and sanitize all color values from the repeater
                        $gradient_colors = array_filter(array_map(
                            fn($item) => sanitize_hex_color($item['gradient_color_option'] ?? ''),
                            $raw_colors
                        ));

                        // Always output a linear gradient, even if only one color exists
                        $sponsor_prompt_background_asset = 'linear-gradient(135deg, ' . implode(', ', $gradient_colors) . ')';
                    } else {
                        $sponsor_prompt_background_asset = sanitize_hex_color($opportunity['static_background_color'] ?? '#000');
                    }

                    $sponsor_prompt_text = $opportunity['title'] ?: '';
                    $sponsor_prompt_subtitle = $opportunity['subtitle'] ?: '';
                    $sponsor_prompt_cta_text = $opportunity['cta_text'] ?: '';
                    $cta_link = get_acf_link($opportunity['cta_link']);

                    //BUTTON CSS
                    $btn_style = $opportunity['button_style'] ?: 'default';
                    $btn_class = '';
                    $btn_inline_styles = '';
                    if ($btn_style === 'custom') {
                        
                        $custom_bg     = $opportunity['button_color'] ?: '#121212';
                        $custom_border = $opportunity['button_border_color'] ?: '#121212';
                        $custom_text   = $opportunity['button_text_color'] ?: '#FFFFFF';

                        $btn_class = 'btn--custom';

                        $btn_inline_styles .= 'background-color: ' . esc_attr($custom_bg) . ';';
                        $btn_inline_styles .= 'border: 1px solid ' . esc_attr($custom_border) . ';';
                        $btn_inline_styles .= 'color: ' . esc_attr($custom_text) . ';';
                            
                    } elseif ($btn_style) {
                        $btn_class = 'btn--' . $btn_style;
                    }
                ?>
                <div class="sponsor-tout-item option" style="background: <?php echo esc_attr($sponsor_prompt_background_asset) ?>;">
                    <div class="sponsor-tout-item-title"><?php echo esc_html($sponsor_prompt_text) ?></div>
                    <div class="sponsor-tout-item-subtitle"><?php echo esc_html($sponsor_prompt_subtitle) ?></div>
                    <?php if ($cta_link): ?>
                    <div class="sponsor-tout-item-cta-wrapper">
                        <a class="<?php echo esc_attr($btn_class); ?>"  
                        href="<?php echo $cta_link['url']; ?>" 
                        target="<?php echo $cta_link['target']; ?>" 
                        <?php if (!empty($btn_inline_styles)): ?>
                        style="<?php echo esc_attr($btn_inline_styles); ?>"
                        <?php endif; ?>>
                            <?php echo esc_html($sponsor_prompt_cta_text) ?>
                        </a>
                    </div>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>
