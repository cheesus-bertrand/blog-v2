<?php
namespace App\Controllers;

use App\Providers\View;

class BaseController 
{
	public function __construct() { }

	protected function checkSessionMessage() {
		if (isset($_SESSION['message'])) {
			$message = $_SESSION['message'];
			unset($_SESSION['message']);
			return $message;
		}
		return null;
	}
	
	protected function redirectWithMessage($type, $text, $location) {
		$_SESSION['message'] = [
			'type' => $type, 
			'text' => $text
		];
		
		View::redirect(ltrim($location, '/'));
		exit();
	}

	protected function render(string $template, array $data = []) {
		// merge flash message
		$message = $this->checkSessionMessage();
		if ($message) {
			$data['message'] = $message;
		}

		// delegate rendering
		View::render($template, $data);
	}
}