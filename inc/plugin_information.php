<?php
/**
 * Plugin Information View.
 *
 * @package GVTRYON_PLUGIN_SETTINGS
 */

defined('ABSPATH') || exit;
?>

<div class="gvtryon-dashboard">
    <!-- About Section -->
    <div class="gvtryon-card gvtryon-card--about">
        <h2 class="gvtryon-card-title"><?php echo esc_html__('About GFit Virtual Tryon plugin', 'gfit-virtual-tryon'); ?></h2>
        <div class="gvtryon-card-text">
            <p><?php echo esc_html__("GFit Virtual Tryon plugin allows your customer to virtually experience your product by using the camera on customer's device.", 'gfit-virtual-tryon'); ?></p>
            <p><?php echo esc_html__('with a simple step, anyone can user this plugin without having coding knowledge', 'gfit-virtual-tryon'); ?></p>
        </div>
    </div>

    <!-- Features Section -->
    <div class="gvtryon-card gvtryon-card--features">
        <h2 class="gvtryon-card-title"><?php echo esc_html__('Features', 'gfit-virtual-tryon'); ?></h2>
        <p class="gvtryon-card-notice"><?php echo esc_html__('We are Actively working on plugins existing and new features new updates will soon be released.', 'gfit-virtual-tryon'); ?></p>

        <div class="gvtryon-pricing-grid">
            <!-- STARTER -->
            <div class="gvtryon-pricing-card">
                <div class="gvtryon-pricing-header">
                    <h3><?php echo esc_html__('STARTER', 'gfit-virtual-tryon'); ?></h3>
                </div>
                <ul class="gvtryon-feature-list">
                    <li><span class="dashicons dashicons-yes-alt"></span> <?php echo esc_html__('Check live movement by video mode', 'gfit-virtual-tryon'); ?></li>
                    <li><span class="dashicons dashicons-yes-alt"></span> <?php echo esc_html__('Two option in mobile: 1) Real camera 2) Front camera', 'gfit-virtual-tryon'); ?></li>
                    <li><span class="dashicons dashicons-yes-alt"></span> <?php echo esc_html__('FullScreen mode for view properly', 'gfit-virtual-tryon'); ?></li>
                    <li><span class="dashicons dashicons-yes-alt"></span> <?php echo esc_html__('Responsive Design', 'gfit-virtual-tryon'); ?></li>
                    <li><span class="dashicons dashicons-yes-alt"></span> <?php echo esc_html__('Refresh button for clear and reset product view', 'gfit-virtual-tryon'); ?></li>
                    <li><span class="dashicons dashicons-yes-alt"></span> <?php echo esc_html__('180-degree view', 'gfit-virtual-tryon'); ?></li>
                    <li><span class="dashicons dashicons-yes-alt"></span> <?php echo esc_html__('Download image while trying frame', 'gfit-virtual-tryon'); ?></li>
                </ul>
            </div>

            <!-- STANDARD -->
            <div class="gvtryon-pricing-card gvtryon-pricing-card--popular">
                <div class="gvtryon-pricing-header">
                    <h3><?php echo esc_html__('STANDARD', 'gfit-virtual-tryon'); ?></h3>
                </div>
                <ul class="gvtryon-feature-list">
                    <li><span class="dashicons dashicons-yes-alt"></span> <?php echo esc_html__('All features from free version', 'gfit-virtual-tryon'); ?></li>
                    <li><span class="dashicons dashicons-yes-alt"></span> <?php echo esc_html__('Use theme for different view', 'gfit-virtual-tryon'); ?></li>
                    <li><span class="dashicons dashicons-yes-alt"></span> <?php echo esc_html__('Facetype selection option', 'gfit-virtual-tryon'); ?></li>
                    <li><span class="dashicons dashicons-yes-alt"></span> <?php echo esc_html__('Different option for size of glasses frame', 'gfit-virtual-tryon'); ?></li>
                    <li><span class="dashicons dashicons-yes-alt"></span> <?php echo esc_html__('Filter and sorting options', 'gfit-virtual-tryon'); ?></li>
                    <li><span class="dashicons dashicons-yes-alt"></span> <?php echo esc_html__('Global virtual tryon modal', 'gfit-virtual-tryon'); ?></li>
                    <li><span class="dashicons dashicons-yes-alt"></span> <?php echo esc_html__('Checkout directly from preview modal', 'gfit-virtual-tryon'); ?></li>
                </ul>
            </div>

            <!-- CUSTOMIZATION -->
            <div class="gvtryon-pricing-card">
                <div class="gvtryon-pricing-header">
                    <h3><?php echo esc_html__('CUSTOMIZATION', 'gfit-virtual-tryon'); ?></h3>
                </div>
                <ul class="gvtryon-feature-list">
                    <li><span class="dashicons dashicons-yes-alt"></span> <?php echo esc_html__('All features from free version', 'gfit-virtual-tryon'); ?></li>
                    <li><span class="dashicons dashicons-yes-alt"></span> <?php echo esc_html__('All features from Premium version', 'gfit-virtual-tryon'); ?></li>
                    <li><span class="dashicons dashicons-yes-alt"></span> <?php echo esc_html__('Add customization based on your unique requirements', 'gfit-virtual-tryon'); ?></li>
                </ul>
            </div>
        </div>

        <div class="gvtryon-more-details">
            <a target="_blank" rel="noopener noreferrer" href="https://gvtechnolab.in/gfit-virtual-tryon" class="gvtryon-btn-action">
                <?php echo esc_html__('View More Details', 'gfit-virtual-tryon'); ?> &rarr;
            </a>
        </div>
    </div>

    <!-- How to enable tryon for product -->
    <div class="gvtryon-card gvtryon-card--guide">
        <h2 class="gvtryon-card-title"><?php echo esc_html__('How to enable tryon for product', 'gfit-virtual-tryon'); ?></h2>
        <div class="gvtryon-guide-split">
            <div class="gvtryon-guide-list-wrap">
                <ul class="gvtryon-steps-list">
                    <li><?php echo esc_html__('Go to Products Edit/New product page', 'gfit-virtual-tryon'); ?></li>
                    <li><?php echo esc_html__('Scroll down to metabox(fields group) titled with "GFit Virtual Frames"', 'gfit-virtual-tryon'); ?></li>
                    <li><?php echo esc_html__('Here upload frame image by pressing upload image button', 'gfit-virtual-tryon'); ?></li>
                    <li><?php echo esc_html__('Once image is selected and uploaded Save product once so system can process calculations.', 'gfit-virtual-tryon'); ?></li>
                    <li><?php echo esc_html__('Once you Save product again check in GFit Virtual Frames metabox you can see dummy face will have frame on that you have just uploaded.', 'gfit-virtual-tryon'); ?></li>
                    <li><?php echo esc_html__("If you feel the frame is not at exact position on dummy face you can drag it to currect it's position and save product again", 'gfit-virtual-tryon'); ?></li>
                    <li><?php echo esc_html__("That's it your frame is ready to make happy your customers.", 'gfit-virtual-tryon'); ?></li>
                </ul>
            </div>
            <div class="gvtryon-guide-image-wrap">
                <a href="<?php echo esc_url(GVTRYON_PLUGIN_URL); ?>assets/img/product_edit_frame_metabox.png" target="_blank" rel="noopener noreferrer" class="gvtryon-preview-link">
                    <img src="<?php echo esc_url(GVTRYON_PLUGIN_URL); ?>assets/img/product_edit_frame_metabox.png" alt="" />
                </a>
            </div>
        </div>
    </div>

    <!-- Contact Us -->
    <div class="gvtryon-card gvtryon-card--contact">
        <h2 class="gvtryon-card-title"><?php echo esc_html__('Have a new Idea, Contact Us !', 'gfit-virtual-tryon'); ?></h2>
        <div class="gvtryon-contact-split">
            <div class="gvtryon-contact-desc">
                <p><?php echo esc_html__('If you require assistance with customizations or wish to hire a developer, please feel free to contact us via email.', 'gfit-virtual-tryon'); ?></p>
            </div>
            <div class="gvtryon-contact-methods">
                <div class="gvtryon-contact-row">
                    <span class="gvtryon-contact-icon dashicons dashicons-email-alt"></span>
                    <div class="gvtryon-contact-detail">
                        <strong><?php echo esc_html__('Email:', 'gfit-virtual-tryon'); ?></strong>
                        <div class="gvtryon-email-links">
                            <em><a href="mailto:contact@gvtechnolab.in">contact@gvtechnolab.in</a></em> <?php echo esc_html__('or', 'gfit-virtual-tryon'); ?>
                            <em><a href="mailto:gvgohil232@gmail.com">gvgohil232@gmail.com</a></em>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>