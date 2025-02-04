<?php
// Fetch ACF fields
$title = get_field('block_title') ?: 'TITLE';
$cards = get_field('cards');
/* Cards Sub Fields

'title'
'card_image'
'backside_content'
*/

if (!empty($cards)) :
?>
<div class="flip-cards-module-wrapper">
    <div class="flip-cards-module-content-wrapper">
        <div class="flip-cards-title"><?php echo esc_html($title); ?></div>
        <div class="flip-cards-wrapper">
            <!-- loop through number of rows added to the block editor -->
            <?php foreach ($cards as $index => $card) : 
                $card_image = !empty($card['card_image']) ? esc_url($card['card_image']) : '';
            ?>
                <div class="flip-card-item">
                    <div class="flip-card-inner">
                        <div class="flip-card-front"  style="background-image: url('<?php echo $card_image; ?>');">
                            <div class="flip-card-title"><?php echo esc_html($card['title']); ?></div>
                        </div>
                        <div class="flip-card-back">
                            <div class="flip-card-back-content-wrapper">
                                <div class="flip-card-back-title"><?php echo esc_html($card['title']); ?></div>
                                <div class="flip-card-back-subtitle-wrapper">
                                    <?php echo wp_kses_post($card['backside_content']); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <!-- end loop -->
            <?php endforeach; ?>
        </div>
    </div>
</div>
<?php
else :
    echo '<p>No card information available at the moment.</p>';
endif;
?>