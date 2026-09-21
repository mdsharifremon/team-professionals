<?php
namespace TeamProfessionals;

defined('ABSPATH') || exit;

final class Shortcode
{
	private static bool $used = false;
	private static bool $modal_printed = false;

	/**
	 * Runtime flags derived from shortcode usage on this request.
	 * Used by render_modal_once().
	 */
	private static array $runtime = [
		'modal' => false,
	];

	public static function was_used(): bool
	{
		return self::$used;
	}

	/**
	 * Parse boolean-like shortcode attribute values.
	 * Accepts: true/false, 1/0, yes/no, on/off (case-insensitive).
	 */
	private static function parse_bool($value, bool $default): bool
	{
		if ($value === null) {
			return $default;
		}

		$v = strtolower(trim((string) $value));
		if ($v === '') {
			return $default;
		}

		if (in_array($v, ['1', 'true', 'yes', 'on'], true)) {
			return true;
		}

		if (in_array($v, ['0', 'false', 'no', 'off'], true)) {
			return false;
		}

		return $default;
	}

	public static function render(array $atts): string
	{
		// Fallback asset loader (guaranteed)
		Assets::force_enqueue_front();

		self::$used = true;

		$atts = shortcode_atts([
			'department'   => '',        // required slug; supports "all"
			'layout'       => 'default', // "default" | "circle"
			'social_links' => 'true',
			'button'       => 'true',
			'modal'        => 'true',
		], $atts, 'team_professionals');

		$dept = sanitize_title(trim((string) $atts['department']));
		if ($dept === '') {
			// Safe default: do nothing if attribute missing.
			return '';
		}

		// Layout allowlist (future-proof extension)
		$allowed_layouts = apply_filters(
			'tp_professionals_allowed_layouts',
			['default', 'circle']
		);

		$layout_raw = strtolower(trim((string) $atts['layout']));
		$layout = in_array($layout_raw, $allowed_layouts, true)
			? $layout_raw
			: 'default';

		// Feature flags (independent, no forced coupling)
		$social_links = self::parse_bool($atts['social_links'], true);
		$button       = self::parse_bool($atts['button'], true);
		$modal        = self::parse_bool($atts['modal'], true);

		// Track modal usage across multiple shortcodes on same page.
		// If any shortcode enables modal, modal should render once.
		if ($modal) {
			self::$runtime['modal'] = true;
		}

		$args = [
			'post_type'      => PostTypes::CPT,
			'posts_per_page' => -1,
			'orderby'        => 'menu_order',
			'order'          => 'ASC',
		];

		// department="all" shows all professionals
		if ($dept !== 'all') {
			$args['tax_query'] = [[
				'taxonomy'         => PostTypes::TAX,
				'field'            => 'slug',
				'terms'            => [$dept],
				'operator'         => 'IN',
				'include_children' => false,
			]];
		}

		$args = apply_filters('tp_professionals_query_args', $args, $atts);

		$q = new \WP_Query($args);
		if (!$q->have_posts()) {
			return '';
		}

		ob_start();

		Views::render('grid', [
			'dept'         => $dept,
			'layout'       => $layout,
			'social_links' => $social_links,
			'button'       => $button,
			'modal'        => $modal,
			'q'            => $q,
		]);

		wp_reset_postdata();

		return (string) ob_get_clean();
	}

	public static function render_modal_once(): void
	{
		// Only render modal if:
		// - shortcode was used
		// - modal enabled in at least one shortcode instance
		// - not already printed
		if (!self::$used || self::$modal_printed || empty(self::$runtime['modal'])) {
			return;
		}

		self::$modal_printed = true;

		Views::render('modal', []);
	}
}