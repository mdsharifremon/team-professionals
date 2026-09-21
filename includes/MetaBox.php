<?php
namespace TeamProfessionals;

defined('ABSPATH') || exit;

final class MetaBox
{
	// Meta keys (locked; don’t rename after v1)
	public const META_ROLE         = '_tp_role';
	public const META_SHORT        = '_tp_short';
	public const META_EMAIL        = '_tp_email';
	public const META_FACEBOOK     = '_tp_facebook';
	public const META_LINKEDIN     = '_tp_linkedin';
	public const META_WEBSITE      = '_tp_website';
	public const META_MODAL_IMG_ID = '_tp_modal_img_id';

	public static function register_metabox(): void
	{
		add_meta_box(
			'tp_professional_details',
			'Professional Details (Card + Modal)',
			[self::class, 'render_metabox'],
			PostTypes::CPT,
			'normal',
			'default'
		);
	}

	public static function render_metabox(\WP_Post $post): void
	{
		wp_nonce_field('tp_save_professional', 'tp_nonce');

		$data = [
			'role'         => (string) get_post_meta($post->ID, self::META_ROLE, true),
			'short'        => (string) get_post_meta($post->ID, self::META_SHORT, true),
			'email'        => (string) get_post_meta($post->ID, self::META_EMAIL, true),
			'facebook'     => (string) get_post_meta($post->ID, self::META_FACEBOOK, true),
			'linkedin'     => (string) get_post_meta($post->ID, self::META_LINKEDIN, true),
			'website'      => (string) get_post_meta($post->ID, self::META_WEBSITE, true),
			'modal_img_id' => (int) get_post_meta($post->ID, self::META_MODAL_IMG_ID, true),
		];

		$data['modal_img_url'] = $data['modal_img_id']
			? wp_get_attachment_image_url($data['modal_img_id'], 'large')
			: '';

		Views::render('metabox', $data);
	}

	public static function save_metabox(int $post_id): void
	{
		if (!isset($_POST['tp_nonce']) || !wp_verify_nonce($_POST['tp_nonce'], 'tp_save_professional')) {
			return;
		}
		if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
			return;
		}
		if (!current_user_can('edit_post', $post_id)) {
			return;
		}

		update_post_meta($post_id, self::META_ROLE, sanitize_text_field($_POST['tp_role'] ?? ''));
		update_post_meta($post_id, self::META_SHORT, sanitize_text_field($_POST['tp_short'] ?? ''));

		update_post_meta($post_id, self::META_EMAIL, sanitize_email($_POST['tp_email'] ?? ''));
		update_post_meta($post_id, self::META_FACEBOOK, esc_url_raw($_POST['tp_facebook'] ?? ''));
		update_post_meta($post_id, self::META_LINKEDIN, esc_url_raw($_POST['tp_linkedin'] ?? ''));
		update_post_meta($post_id, self::META_WEBSITE, esc_url_raw($_POST['tp_website'] ?? ''));

		update_post_meta($post_id, self::META_MODAL_IMG_ID, (int) ($_POST['tp_modal_img_id'] ?? 0));
	}
}