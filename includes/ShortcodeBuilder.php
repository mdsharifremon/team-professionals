<?php
namespace TeamProfessionals;

defined('ABSPATH') || exit;

final class ShortcodeBuilder
{
	public const HOOK = 'tp-shortcode-builder';

	public static function register_menu(): void
	{
		add_submenu_page(
			'edit.php?post_type=' . PostTypes::CPT,
			'Shortcode Builder',
			'Shortcode Builder',
			'edit_posts',
			self::HOOK,
			[self::class, 'render_page']
		);
	}

	/**
	 * True when $hook (as passed to admin_enqueue_scripts) is this screen.
	 * WP builds the hook suffix as "{cpt}_page_{menu_slug}" for a CPT submenu.
	 */
	public static function is_builder_screen(string $hook): bool
	{
		return $hook === PostTypes::CPT . '_page_' . self::HOOK;
	}

	public static function render_page(): void
	{
		$departments = get_terms([
			'taxonomy'   => PostTypes::TAX,
			'hide_empty' => false,
		]);

		if (is_wp_error($departments)) {
			$departments = [];
		}

		echo '<div class="wrap">';
		Views::render('shortcode-builder', [
			'departments' => $departments,
		]);
		echo '</div>';
	}
}
