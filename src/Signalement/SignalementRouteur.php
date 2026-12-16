<?php

require_once __DIR__ . '/Controller/SignalementController.php';

class SignalementRouteur
{
	public function __construct(private SignalementController $controller) {}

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
		$route = $_GET['route'] ?? 'liste';

		switch ($route) {
			case 'formulaire':
				$this->controller->formulaire();
				break;
			case 'liste':
				$this->controller->liste();
				break;
			case 'mes_signalements':
				$this->controller->mesSignalements();
				break;


			case 'signaler':
				$this->methode('POST');
				$this->controller->signaler();
				break;
			case 'changer_statut':
				$this->methode('POST');
				$this->controller->changerStatut();
				break;

			default:
				http_response_code(404);
				echo 'Page introuvable';
				break;
		}
	}
}
