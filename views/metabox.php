<?php
defined('ABSPATH') || exit;
?>
<p>
	<label><strong>Role/Title</strong></label><br>
	<input type="text" name="tp_role" value="<?php echo esc_attr($role ?? ''); ?>" style="width:100%;">
</p>

<p>
	<label><strong>Short bio</strong></label><br>
	<input type="text" name="tp_short" value="<?php echo esc_attr($short ?? ''); ?>" style="width:100%;">
</p>

<hr>

<p>
	<label><strong>Email</strong></label><br>
	<input type="email" name="tp_email" value="<?php echo esc_attr($email ?? ''); ?>" style="width:100%;">
</p>

<p>
	<label><strong>Facebook URL</strong></label><br>
	<input type="url" name="tp_facebook" value="<?php echo esc_attr($facebook ?? ''); ?>" style="width:100%;">
</p>

<p>
	<label><strong>LinkedIn URL</strong></label><br>
	<input type="url" name="tp_linkedin" value="<?php echo esc_attr($linkedin ?? ''); ?>" style="width:100%;">
</p>

<p>
	<label><strong>Website URL</strong></label><br>
	<input type="url" name="tp_website" value="<?php echo esc_attr($website ?? ''); ?>" style="width:100%;">
</p>

<hr>

<p><strong>Modal Image (Optional. Different from the featured image)</strong></p>
<div class="tp-media" style="display:flex;gap:16px;align-items:flex-start;">
	<div class="tp-media-preview" style="min-width:220px;">
		<?php if (!empty($modal_img_url)): ?>
			<img src="<?php echo esc_url($modal_img_url); ?>" style="max-width:220px;height:auto;display:block;">
		<?php else: ?>
			<div style="width:220px;height:140px;background:#f2f2f2;display:flex;align-items:center;justify-content:center;color:#777;">
				No modal image
			</div>
		<?php endif; ?>
	</div>

	<div>
		<input type="hidden" name="tp_modal_img_id" value="<?php echo esc_attr((int) ($modal_img_id ?? 0)); ?>">
		<button type="button" class="button tp-media-select">Select / Upload</button>
		<button type="button" class="button tp-media-remove">Remove</button>
		<p style="margin-top:8px;color:#666;">Featured Image = card image. Modal Image = popup image.</p>
	</div>
</div>