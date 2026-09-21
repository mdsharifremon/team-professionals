<?php
namespace TeamProfessionals;

defined('ABSPATH') || exit;

final class PostTypes
{
	public const CPT = 'tp_professional';
	public const TAX = 'tp_department';

	public static function register(): void
	{
		register_post_type(self::CPT, [
			'labels' => [
				'name'          => 'Professionals',
				'singular_name' => 'Professional',
				'menu_name'     => 'Professionals',
				'add_new_item'  => 'Add New Professional',
				'edit_item'     => 'Edit Professional',
				'all_items'     => 'All Professionals',
			],
			'public'             => true,
			'show_ui'            => true,
			'show_in_rest'       => true,
			'menu_icon'          => 'dashicons-businessperson',
			'supports'           => ['title', 'editor', 'thumbnail', 'page-attributes'],
			'has_archive'        => false,
			'exclude_from_search'=> true,
			'rewrite'            => ['slug' => 'professionals', 'with_front' => false],
		]);

		register_taxonomy(self::TAX, [self::CPT], [
			'label'             => 'Departments',
			'hierarchical'      => true,
			'public'            => true,
			'show_ui'           => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'rewrite'           => ['slug' => 'department', 'with_front' => false],
		]);
	}
}