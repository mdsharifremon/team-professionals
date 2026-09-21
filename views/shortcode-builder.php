<?php
defined('ABSPATH') || exit;

/** @var WP_Term[] $departments */
?>
<h1>Shortcode Builder</h1>
<p>Pick your options — the shortcode below updates as you go. Copy it into any page, post, or builder text/code module.</p>

<table class="form-table" role="presentation">
	<tr>
		<th scope="row"><label for="tp-sb-department">Department</label></th>
		<td>
			<select id="tp-sb-department">
				<option value="all">All Professionals</option>
				<?php foreach ($departments as $term): ?>
					<option value="<?php echo esc_attr($term->slug); ?>">
						<?php echo esc_html($term->name); ?>
					</option>
				<?php endforeach; ?>
			</select>
			<p class="description">"All Professionals" uses <code>department="all"</code>.</p>
		</td>
	</tr>
	<tr>
		<th scope="row">Layout</th>
		<td>
			<label><input type="radio" name="tp-sb-layout" value="default" checked> Default — name, role, red CTA bar</label><br>
			<label><input type="radio" name="tp-sb-layout" value="circle"> Circle — round photo, name links to modal</label>
		</td>
	</tr>
	<tr>
		<th scope="row">Options</th>
		<td>
			<label><input type="checkbox" id="tp-sb-social" checked> Show social icons</label><br>
			<label><input type="checkbox" id="tp-sb-button" checked> Show "Learn more" bar</label><br>
			<label><input type="checkbox" id="tp-sb-modal" checked> Enable popup modal</label>
		</td>
	</tr>
</table>

<h2>Your shortcode</h2>
<p>
	<input type="text" id="tp-sb-output" readonly
		style="width:100%;max-width:640px;font-family:Consolas,Monaco,monospace;padding:8px;">
	<button type="button" class="button button-primary" id="tp-sb-copy">Copy</button>
	<span id="tp-sb-copied" style="display:none;color:#1a7f37;margin-left:8px;">Copied!</span>
</p>
