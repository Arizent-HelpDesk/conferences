<?php
// Fetch the announcements repeater field
$announcements = get_field('announcements');
$background_color = get_field('background_color') ?: '#FFFFFF';
$text_color = get_field('text_color') ?: '#121212';
$accent_color = get_field('accent_color') ?: "#121212";

// Check if there are announcements
if (!empty($announcements)) :
    ?>
    <section class="announcements-module-wrapper" style="--module-background-color:<?php echo esc_attr($background_color) ?>; --module-text-color: <?php echo esc_attr($text_color) ?>; --module-accent-color: <?php echo esc_attr($accent_color) ?>">
        <div class="announcements-content-wrapper">
            <?php foreach ($announcements as $index => $announcement) : ?>
                <div class="announcement-item <?php echo $index === 0 ? 'active' : ''; ?>" data-index="<?php echo $index; ?>">
                    <div class="announcements-eyebrow mobile">Announcements</div>
                    <?php if (!empty($announcement['image'])) : ?>
                        <div class="announcements-img-wrapper">
                            <img src="<?php echo esc_url($announcement['image']); ?>" style="width: 100%;">
                        </div>
                    <?php endif; ?>

                    <div class="announcements-copy-wrapper">
                        <div class="announcements-eyebrow desktop">Announcements</div>
                        
                        <?php if (!empty($announcement['title'])) : ?>
                            <h2 class="announcements-title">
                                <?php echo esc_html($announcement['title']); ?>
                            </h2>
                        <?php endif; ?>

                        <?php if (!empty($announcement['description'])) : ?>
                            <p class="announcements-description">
                                <?php echo wp_kses_post($announcement['description']); ?>
                            </p>
                        <?php endif; ?>

                        <?php 
                        // Handling ACF Link Field Properly
                        if (!empty($announcement['cta_text']) && !empty($announcement['cta_link'])) : 
                            $cta_link = $announcement['cta_link']; // Assuming this is already fetched via the repeater
                            error_log($cta_link);
                            // If ACF returns an array (it will when configured to return an array)
                            if (is_array($cta_link)) {
                                $cta_url = $cta_link['url'] ?? ''; 
                                $cta_target = !empty($cta_link['target']) ? ' target="' . esc_attr($cta_link['target']) . '"' : '';
                            } else {
                                // If only the URL is returned
                                $cta_url = $cta_link;
                                $cta_target = ' target="_blank"'; // Default to opening in a new tab
                            }
                        ?>
                            <a class="announcements-link" href="<?php echo esc_url($cta_url); ?>" <?php echo $cta_target; ?>>
                                <?php echo esc_html($announcement['cta_text']); ?>
                            </a>
                        <?php endif; ?>

                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="announcements-dots-wrapper">
            <?php foreach ($announcements as $index => $announcement) : ?>
                <div class="announcement-dot <?php echo $index === 0 ? 'active' : ''; ?>" data-index="<?php echo $index; ?>"></div>
            <?php endforeach; ?>
        </div>
        <div class="announcements-controls-wrapper">
            <div class="announcements-timer-wrapper">
                <div class="circular-timer">
                    <svg class="progress-circle" width="40" height="40">
                        <circle class="progress" cx="20" cy="20" r="18" fill="<?php echo esc_attr($text_color) ?>"></circle>
                    </svg>
                    <button class="pause-play-button pause"></button>
                </div>
            </div>
            <div class="announcements-arrows-wrapper">
                <div class="announcements-arrow-svg-wrapper back">
                <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 40 40" fill="none">
                    <path d="M19.9997 26.2778L21.9443 24.3333L18.9997 21.3887H26.3884V18.6112H18.9997L21.9443 15.6666L19.9997 13.722L13.7218 19.9999L19.9997 26.2778ZM19.9997 36.6666C17.7127 36.6666 15.5554 36.2291 13.5276 35.3541C11.4998 34.4791 9.7312 33.287 8.22176 31.7778C6.71259 30.2684 5.52051 28.4998 4.64551 26.472C3.77051 24.4442 3.33301 22.2869 3.33301 19.9999C3.33301 17.6944 3.77051 15.5277 4.64551 13.4999C5.52051 11.4721 6.71259 9.70825 8.22176 8.20825C9.7312 6.70825 11.4998 5.52075 13.5276 4.64575C15.5554 3.77075 17.7127 3.33325 19.9997 3.33325C22.3052 3.33325 24.4719 3.77075 26.4997 4.64575C28.5275 5.52075 30.2913 6.70825 31.7913 8.20825C33.2913 9.70825 34.4788 11.4721 35.3538 13.4999C36.2288 15.5277 36.6663 17.6944 36.6663 19.9999C36.6663 22.2869 36.2288 24.4442 35.3538 26.472C34.4788 28.4998 33.2913 30.2684 31.7913 31.7778C30.2913 33.287 28.5275 34.4791 26.4997 35.3541C24.4719 36.2291 22.3052 36.6666 19.9997 36.6666ZM19.9997 33.8887C23.87 33.8887 27.1523 32.5369 29.8468 29.8333C32.5412 27.1296 33.8884 23.8519 33.8884 19.9999C33.8884 16.1296 32.5412 12.8473 29.8468 10.1528C27.1523 7.45839 23.87 6.11117 19.9997 6.11117C16.1477 6.11117 12.87 7.45839 10.1663 10.1528C7.46273 12.8473 6.11092 16.1296 6.11092 19.9999C6.11092 23.8519 7.46273 27.1296 10.1663 29.8333C12.87 32.5369 16.1477 33.8887 19.9997 33.8887Z" fill="<?php echo esc_attr($text_color) ?>"/>
                </svg>
                </div>
                <div class="announcements-arrow-svg-wrapper forward">
                    <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 40 40" fill="none">
                        <path d="M19.9997 26.2778L26.2776 19.9999L19.9997 13.722L18.0551 15.6666L20.9997 18.6112H13.6109V21.3887H20.9997L18.0551 24.3333L19.9997 26.2778ZM19.9997 36.6666C17.7127 36.6666 15.5554 36.2291 13.5276 35.3541C11.4998 34.4791 9.7312 33.287 8.22176 31.7778C6.71259 30.2684 5.52051 28.4998 4.64551 26.472C3.77051 24.4442 3.33301 22.2869 3.33301 19.9999C3.33301 17.6944 3.77051 15.5277 4.64551 13.4999C5.52051 11.4721 6.71259 9.70825 8.22176 8.20825C9.7312 6.70825 11.4998 5.52075 13.5276 4.64575C15.5554 3.77075 17.7127 3.33325 19.9997 3.33325C22.3052 3.33325 24.4719 3.77075 26.4997 4.64575C28.5275 5.52075 30.2913 6.70825 31.7913 8.20825C33.2913 9.70825 34.4788 11.4721 35.3538 13.4999C36.2288 15.5277 36.6663 17.6944 36.6663 19.9999C36.6663 22.2869 36.2288 24.4442 35.3538 26.472C34.4788 28.4998 33.2913 30.2684 31.7913 31.7778C30.2913 33.287 28.5275 34.4791 26.4997 35.3541C24.4719 36.2291 22.3052 36.6666 19.9997 36.6666ZM19.9997 33.8887C23.87 33.8887 27.1523 32.5369 29.8468 29.8333C32.5412 27.1296 33.8884 23.8519 33.8884 19.9999C33.8884 16.1296 32.5412 12.8473 29.8468 10.1528C27.1523 7.45839 23.87 6.11117 19.9997 6.11117C16.1477 6.11117 12.87 7.45839 10.1663 10.1528C7.46273 12.8473 6.11092 16.1296 6.11092 19.9999C6.11092 23.8519 7.46273 27.1296 10.1663 29.8333C12.87 32.5369 16.1477 33.8887 19.9997 33.8887Z" fill="<?php echo esc_attr($text_color) ?>"/>
                    </svg>
                </div>
            </div>
        </div>
    </section>
<?php
else :
    echo '<p>No announcements available at the moment.</p>';
endif;
?>
