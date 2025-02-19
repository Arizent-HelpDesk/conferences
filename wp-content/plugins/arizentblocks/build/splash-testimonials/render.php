<?php
// Fetch ACF fields

?>

<div class="splash-testimonial-module-wrapper">
    <div class="splash-tesstimonial-content-wrapper">
        <h1 class="splash-testimonial-title"></h1>
        <div class="splash-testimonial-items-wrapper">
            <!-- Loop through testimonials -->
            <div class="splash-testimonial-item quote">
                <div class="splash-testimonial-quote-svg">
                    <svg xmlns="http://www.w3.org/2000/svg" width="83" height="61" viewBox="0 0 83 61" fill="none">
                        <g clip-path="url(#clip0_2147_745)">
                            <path d="M0 61V29.5029L15.8181 0H31.2103L22.3957 26.6169H33.8988V61H0ZM49.1012 61V29.5029L64.9193 0H80.1217L71.4969 26.6169H83V61H49.1012Z" fill="#ED1D74"/>
                        </g>
                        <defs>
                            <clipPath id="clip0_2147_745">
                                <rect width="83" height="61" fill="white"/>
                            </clipPath>
                        </defs>
                    </svg>
                </div>
                <div class="splash-testimonial-quote"><?php echo esc_html($sponsor_quote) ?></div>
                <div class="splash-testimonial-quote-source-name"><?php echo esc_html($sponsor_quote_name) ?></div>
                <div class="splash-testimonial-quote-source-pro-wrapper"><?php echo esc_html($sponsor_quote_job) ?>, <?php echo esc_html($sponsor_quote_company) ?></div>
                <div class="splash-testimonial-quote-source-company-logo-wrapper">
                    <img src="<?php echo esc_url($sponsor_quote_company_logo) ?>" >
                </div>
            </div>
        </div>
    </div>
</div>
