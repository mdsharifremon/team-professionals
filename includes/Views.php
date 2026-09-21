<?php
namespace TeamProfessionals;

defined('ABSPATH') || exit;

final class Views
{
	public static function render(string $view, array $data = []): void
	{
		$file = TP_PROFESSIONALS_DIR . 'views/' . $view . '.php';
		if (!file_exists($file)) {
			return;
		}

		// Make $data keys available as variables in view scope
		extract($data, EXTR_SKIP);
		include $file;
	}
}