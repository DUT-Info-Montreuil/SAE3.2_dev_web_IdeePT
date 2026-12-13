<?php

require_once __DIR__ . '/../../Commun/Csrf.php';

class Controller
{
	protected function erreur(int $code, string $message): void
	{
		http_response_code($code);
		exit($message);
	}
	protected function url(string $route, array $params = []): string
	{
		return 'index.php?module=signalement&route=' . $route
			. ($params ? '&' . http_build_query($params) : '');
	}
	protected function rediriger(string $url): void
	{
		header('Location: ' . $url);
		exit;
	}
	protected function verifierCsrf(): void
	{
		if (!Csrf::verifier($_POST['jeton'] ?? null)) {
			$this->erreur(403, 'Jeton CSRF invalide');
		}
	}
	protected function lireId(int $type, string $nom): ?int
	{
		$id = filter_input($type, $nom, FILTER_VALIDATE_INT);
		return ($id === false || $id === null || $id <= 0) ? null : $id;
	}
}
