<?php
defined('ABSPATH') || exit;

/** @var string $dept */
/** @var WP_Query $q */
/** @var string|null $layout */
/** @var bool|null $social_links */
/** @var bool|null $button */
/** @var bool|null $modal */

$layout = (!empty($layout) && is_string($layout)) ? $layout : 'default';

// Defensive defaults (in case view is rendered without flags)
$social_links = isset($social_links) ? (bool) $social_links : true;
$button       = isset($button) ? (bool) $button : true;
$modal        = isset($modal) ? (bool) $modal : true;
?>
<div class="tp-grid"
	data-department="<?php echo esc_attr($dept); ?>"
	data-layout="<?php echo esc_attr($layout); ?>">
	<?php while ($q->have_posts()): $q->the_post();
		$id    = get_the_ID();
		$name  = get_the_title();
		$first = strtok((string) $name, ' ');
		$role  = (string) get_post_meta($id, \TeamProfessionals\MetaBox::META_ROLE, true);

		$email    = (string) get_post_meta($id, \TeamProfessionals\MetaBox::META_EMAIL, true);
		$facebook = (string) get_post_meta($id, \TeamProfessionals\MetaBox::META_FACEBOOK, true);
		$linkedin = (string) get_post_meta($id, \TeamProfessionals\MetaBox::META_LINKEDIN, true);
		$website  = (string) get_post_meta($id, \TeamProfessionals\MetaBox::META_WEBSITE, true);

		$thumb = get_the_post_thumbnail($id, 'large', ['alt' => esc_attr($name)]);
	?>
		<article class="tp-card">
			<div class="tp-img">
				<?php if ($modal && !$button): ?>
					<a href="#" class="tp-open" data-id="<?php echo esc_attr($id); ?>">
						<?php echo $thumb ? $thumb : ''; ?>
					</a>
				<?php else: ?>
					<?php echo $thumb ? $thumb : ''; ?>
				<?php endif; ?>
				
			</div>

			<h3 class="tp-name">
				<?php if ($modal && $layout === 'circle'): ?>
					<a href="#" class="tp-open" data-id="<?php echo esc_attr($id); ?>">
						<?php echo esc_html($name); ?>
					</a>
				<?php else: ?>
					<?php echo esc_html($name); ?>
				<?php endif; ?>
			</h3>

			<?php if ($role): ?>
				<div class="tp-role"><?php echo esc_html($role); ?></div>
			<?php endif; ?>

			<?php if ($social_links): ?>
				<div class="tp-icons">
					<?php if ($linkedin): ?>
						<a class="tp-ic tp-li" href="<?php echo esc_url($linkedin); ?>" target="_blank" rel="noopener" aria-label="LinkedIn"></a>
					<?php endif; ?>
					<?php if ($facebook): ?>
						<a class="tp-ic tp-fb" href="<?php echo esc_url($facebook); ?>" target="_blank" rel="noopener" aria-label="Facebook"></a>
					<?php endif; ?>
					<?php if ($email): ?>
						<a class="tp-ic tp-em" href="mailto:<?php echo esc_attr($email); ?>" aria-label="Email"></a>
					<?php endif; ?>
					<?php if ($website): ?>
						<a class="tp-ic tp-web" href="<?php echo esc_url($website); ?>" target="_blank" rel="noopener" aria-label="Website"></a>
					<?php endif; ?>
				</div>
			<?php endif; ?>

			<?php if ($button): ?>
				<div class="tp-bar">
					<?php if ($modal): ?>
						<a href="#" class="tp-open tp-open-text" data-id="<?php echo esc_attr($id); ?>">
							LEARN MORE ABOUT <?php echo esc_html(strtoupper((string) $first)); ?>
						</a>
						<button class="tp-plus tp-open" type="button" data-id="<?php echo esc_attr($id); ?>" aria-label="Learn more">+</button>
					<?php else: ?>
						<span class="tp-open-text">
							LEARN MORE ABOUT <?php echo esc_html(strtoupper((string) $first)); ?>
						</span>
					<?php endif; ?>
				</div>
			<?php endif; ?>

		</article>
	<?php endwhile; ?>
</div>