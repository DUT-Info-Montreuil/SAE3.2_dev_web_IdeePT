<?php

require_once __DIR__ . '/Controller/AvisController.php';

class AvisRouteur
{
	public function __construct(private AvisController $controller) {}

	private function methode(string $methode): void
	{
		if ($_SERVER['REQUEST_METHOD'] !== $methode) {
			http_response_code(405);
			header('Allow: ' . $methode);
			exit('Méthode non autorisée');
		}
	}

	public function router(): void
	{
		$route = $_GET['route'] ?? '';

		switch ($route) {
			case 'poster':
				$this->methode('POST');
				$this->controller->poster();
				break;
			case 'supprimer':
				$this->methode('POST');
				$this->controller->supprimer();
				break;
			default:
				http_response_code(404);
				echo 'Page introuvable';
				break;
		}
	}
}
