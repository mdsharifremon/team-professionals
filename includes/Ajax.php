<?php
namespace TeamProfessionals;

defined('ABSPATH') || exit;

final class Ajax
{
	public static function fetch_professional(): void
	{
		check_ajax_referer('tp_nonce', 'nonce');

		$id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
		$post = $id ? get_post($id) : null;

		if (!$post || $post->post_type !== PostTypes::CPT || $post->post_status !== 'publish') {
			wp_send_json_error('Not found', 404);
		}

		$name  = get_the_title($id);
		$first = strtok($name, ' ');

		$role     = (string) get_post_meta($id, MetaBox::META_ROLE, true);
		$email    = (string) get_post_meta($id, MetaBox::META_EMAIL, true);
		$facebook = (string) get_post_meta($id, MetaBox::META_FACEBOOK, true);
		$linkedin = (string) get_post_meta($id, MetaBox::META_LINKEDIN, true);
		$website  = (string) get_post_meta($id, MetaBox::META_WEBSITE, true);

		$modal_img_id = (int) get_post_meta($id, MetaBox::META_MODAL_IMG_ID, true);
		$modal_img    = $modal_img_id ? wp_get_attachment_image_url($modal_img_id, 'large') : '';
		$card_img     = get_the_post_thumbnail_url($id, 'large') ?: '';

		$bio = apply_filters('the_content', $post->post_content);

		$data = [
			'title' => 'LEARN MORE ABOUT ' . strtoupper((string) $first),
			'name'  => $name,
			'role'  => $role,
			'image' => $modal_img ?: $card_img,
			'bio'   => wp_kses_post($bio),
			'links' => [
				'linkedin' => $linkedin,
				'facebook' => $facebook,
				'email'    => $email,
				'website'  => $website,
			],
		];

		$data = apply_filters('tp_professional_modal_data', $data, $id);

		wp_send_json_success($data);
	}
}