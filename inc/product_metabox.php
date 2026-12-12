<?php
if (!defined('ABSPATH'))
	exit;  // Exit if accessed directly

// Register meta box for food_locker post type
function gvtryon_set_frame_upload_metabox()
{
	add_meta_box('gvtryon_frame_upload_meta_box', __('GFit Virtual Frames', 'gfit-virtual-tryon'), 'gvtryon_frame_uplod_meta_box_callback', 'product', 'normal', 'low');
}

add_action('add_meta_boxes', 'gvtryon_set_frame_upload_metabox');

// Add Content for nutrition metabox
function gvtryon_frame_uplod_meta_box_callback($post)
{
	$url = get_post_meta($post->ID, 'gvtryon_frame_image', true);
	$gvtryon_frame_width = get_post_meta($post->ID, 'gvtryon_frame_width', true);
	$gvtryon_frame_width = $gvtryon_frame_width ? $gvtryon_frame_width : 130;

	$gvtryon_standard_face_width = get_post_meta($post->ID, 'gvtryon_standard_face_width', true);
	$gvtryon_standard_face_width = $gvtryon_standard_face_width ? $gvtryon_standard_face_width : 130;

	$diffY = get_post_meta($post->ID, 'gvtryon_diffY', true);
	wp_nonce_field('gvtryon_save_product_meta', 'gvtryon_product_meta_nonce');
	?>
	<div class="gvtryon-metabox-card">
		<!-- Card Header -->
		<div class="gvtryon-card-header">
			<div class="gvtryon-header-text">
				<h3 class="gvtryon-card-main-title"><?php echo esc_html(__('GFit Virtual Frames', 'gfit-virtual-tryon')); ?></h3>
				<p class="gvtryon-card-subtitle"><?php echo esc_html(__('Set real-world sizes, then position the frame on the model face.', 'gfit-virtual-tryon')); ?></p>
			</div>
			<button type="button" class="gvtryon-card-toggle" aria-label="<?php echo esc_attr__('Toggle Card', 'gfit-virtual-tryon'); ?>">
				<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
					<polyline points="18 15 12 9 6 15"></polyline>
				</svg>
			</button>
		</div>

		<!-- Card Body (50% / 50% split) -->
		<div class="gvtryon-card-body">
			<div class="gvtryon-grid-50-50">
				<!-- Left Column (50%) -->
				<div class="gvtryon-col-left">
					<!-- Size inputs row -->
					<div class="gvtryon-inputs-row">
						<div class="gvtryon-form-group">
							<label for="gvtryon_frame_width" class="gvtryon-form-label"><?php echo esc_html(__('Frame width', 'gfit-virtual-tryon')); ?></label>
							<div class="gvtryon-input-wrapper">
								<input id="gvtryon_frame_width" name="gvtryon_frame_width" type="number" min="80" max="250"
									value="<?php echo esc_attr($gvtryon_frame_width); ?>" class="gvtryon-number-input" />
								<span class="gvtryon-input-unit"><?php echo esc_html(__('mm', 'gfit-virtual-tryon')); ?></span>
							</div>
						</div>

						<div class="gvtryon-form-group">
							<label for="gvtryon_standard_face_width" class="gvtryon-form-label"><?php echo esc_html(__('Standard face width', 'gfit-virtual-tryon')); ?></label>
							<div class="gvtryon-input-wrapper">
								<input id="gvtryon_standard_face_width" name="gvtryon_standard_face_width" type="number"
									value="<?php echo esc_attr($gvtryon_standard_face_width); ?>" class="gvtryon-number-input" />
								<span class="gvtryon-input-unit"><?php echo esc_html(__('mm', 'gfit-virtual-tryon')); ?></span>
							</div>
						</div>
					</div>

					<!-- Frame image upload group -->
					<div class="gvtryon-form-group gvtryon-image-group">
						<label for="gvtryon_frame_image" class="gvtryon-form-label"><?php echo esc_html(__('Frame image', 'gfit-virtual-tryon')); ?></label>
						<div class="gvtryon-upload-row">
							<input id="gvtryon_frame_image" name="gvtryon_frame_image" type="text"
								value="<?php echo esc_url($url); ?>" placeholder="<?php echo esc_attr__('Image URL', 'gfit-virtual-tryon'); ?>" class="gvtryon-text-input" />
							<button id="gvtryon_upl_button" type="button" class="gvtryon-btn-upload">
								<?php echo esc_html(__('Upload', 'gfit-virtual-tryon')); ?>
							</button>
						</div>
						<p class="gvtryon-note"><?php echo esc_html(__('PNG with a transparent background.', 'gfit-virtual-tryon')); ?></p>
						<p id="gvtryon_reload_message" class="gvtryon-reload-alert" style="display: none;">
							<?php echo esc_html(__('Please Save/Update Product to view/Edit frame position', 'gfit-virtual-tryon')); ?>
						</p>
					</div>

					<!-- Frame image preview box -->
					<div class="gvtryon-frame-preview-card">
						<img src="<?php echo esc_url($url); ?>" id="gvtryon_picsrc_img" alt=""
							style="<?php echo empty($url) ? 'display: none;' : ''; ?>" />
						<span id="gvtryon_no_frame_text" class="gvtryon-no-frame-text" style="<?php echo !empty($url) ? 'display: none;' : ''; ?>">
							<?php echo esc_html(__('No frame uploaded', 'gfit-virtual-tryon')); ?>
						</span>
					</div>
				</div>

				<!-- Right Column (50%) -->
				<div class="gvtryon-col-right">
					<div class="gvtryon-preview-header">
						<span class="gvtryon-preview-title"><?php echo esc_html(__('Fit preview', 'gfit-virtual-tryon')); ?></span>
						<span class="gvtryon-preview-hint"><?php echo esc_html(__('Drag to position', 'gfit-virtual-tryon')); ?></span>
					</div>

					<div class="gvtryon_edit_virtual" data-isEdit="true">
						<div id="gvtryon_admin_canvas_container">
							<div id="gvtryon_admin_tryon_modal" width="400" height="300"></div>
							<canvas id="gvtryon_admin_tryon_canvas" width="400" height="300"></canvas>
						</div>

						<!-- Hidden inputs for script processing -->
						<div class="gvtryon_admin_canvas_variables" style="display: none !important;">
							<div class="gvtryon_edit_buttons">
								<button type="button" id="gvtryon_edit_changes">Edit</button>
								<button type="button" id="gvtryon_done_changes">Done</button>
							</div>
							<div class="gvtryon_hidden_inputs">
								<input id="frameWidthO" name="frameWidthO" placeholder="Frame width in px" />
								<input id="frameHeightO" name="frameHeightO" placeholder="Frame height in px" />
								<input id="frameMiddelPointX" name="frameMiddelPointX" placeholder="Frame left position" disabled="true" />
								<input id="frameMiddelPointY" name="frameMiddelPointY" placeholder="Frame top position" />
								<input id="StandardEyeLine" name="StandardEyeLine" placeholder="StandardEyeLine" disabled="true" />
								<input id="diffY" name="gvtryon_diffY" placeholder="diffY" value="<?php echo esc_attr($diffY); ?>" />
							</div>
						</div>
					</div>
				</div>
			</div>

			<!-- Card Footer -->
			<div class="gvtryon-card-footer">
				<span class="gvtryon-footer-note"><?php echo esc_html(__('Changes apply to the product page after saving.', 'gfit-virtual-tryon')); ?></span>
				<input type="submit" name="gvtryon_save_product" id="gvtryon_save_product" class="gvtryon-btn-update" value="<?php echo esc_attr__('Update', 'gfit-virtual-tryon'); ?>" />
			</div>
		</div>
	</div>

	<script>
		jQuery(document).ready(function ($) {
			$('#gvtryon_upl_button').on('click', function (e) {
				e.preventDefault();
				window.send_to_editor = function (html) {
					var imgurl = $(html).attr('src') || $('img', html).attr('src') || html;
					if (typeof imgurl === 'string' && imgurl.indexOf('src=') !== -1) {
						var m = imgurl.match(/src=["'](.*?)["']/);
						if (m) imgurl = m[1];
					}
					$('#gvtryon_frame_image').val(imgurl).trigger('change');
					$('#gvtryon_picsrc_img').attr("src", imgurl).show();
					$('#gvtryon_no_frame_text').hide();
					tb_remove();
					$('#gvtryon_reload_message').show();
				};

				formfield = $('#gvtryon_frame_image').attr('name');
				tb_show('Select Frame Image', 'media-upload.php?type=image&amp;TB_iframe=true');
				return false;
			});

			$(document).on('click', '.gvtryon-card-toggle', function (e) {
				e.preventDefault();
				var $card = $(this).closest('.gvtryon-metabox-card');
				var $body = $card.find('.gvtryon-card-body');
				var $svg = $(this).find('svg');
				$body.slideToggle(200, function () {
					if ($body.is(':visible')) {
						$svg.css('transform', 'rotate(0deg)');
					} else {
						$svg.css('transform', 'rotate(180deg)');
					}
				});
			});
		});
	</script>
	<?php
}

function gvtryon_save_product_meta_fields($post_id)
{
	if (!isset($_POST['gvtryon_product_meta_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['gvtryon_product_meta_nonce'])), 'gvtryon_save_product_meta')) {
		return;
	}

	if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
		return;
	}

	if (!current_user_can('edit_post', $post_id)) {
		return;
	}

	if (isset($_POST['gvtryon_frame_image'])) {
		update_post_meta($post_id, 'gvtryon_frame_image', sanitize_text_field(wp_unslash($_POST['gvtryon_frame_image'])));
	}
	if (isset($_POST['gvtryon_frame_width'])) {
		update_post_meta($post_id, 'gvtryon_frame_width', sanitize_text_field(wp_unslash($_POST['gvtryon_frame_width'])));
	}
	if (isset($_POST['gvtryon_standard_face_width'])) {
		update_post_meta($post_id, 'gvtryon_standard_face_width', sanitize_text_field(wp_unslash($_POST['gvtryon_standard_face_width'])));
	}
	if (isset($_POST['gvtryon_diffY'])) {
		update_post_meta($post_id, 'gvtryon_diffY', sanitize_text_field(wp_unslash($_POST['gvtryon_diffY'])));
	}
}

add_action('save_post', 'gvtryon_save_product_meta_fields');