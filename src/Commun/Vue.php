<?php
require_once __DIR__ . '/Template.php';

abstract class Vue
{
	/** Ouvre le tampon : à appeler juste avant le contenu principal de la page. */
	protected function debutContenu(): void
	{
		ob_start();
	}

	protected function afficherPage(string $titre, array $contexte = []): void
	{
		$contenu = ob_get_clean();
		Template::afficher($titre, $contenu, $contexte);
	}

	public function afficherErreur(string $message, string $urlRetour, array $contexte = []): void
	{
		$titre = 'Erreur';
		$this->debutContenu();
		echo '<h1>' . e($titre) . '</h1>';
		echo '<p>' . e($message) . '</p>';
		echo '<p><a href="' . e($urlRetour) . '">Retour</a></p>';
		$this->afficherPage($titre, $contexte);
	}

	public function afficherMessage(
		string $titre,
		string $message,
		string $urlRetour,
		array $contexte = [],
		string $texteRetour = 'Retour'
	): void {
		$this->debutContenu();
		echo '<h1>' . e($titre) . '</h1>';
		echo '<p>' . e($message) . '</p>';
		echo '<p><a href="' . e($urlRetour) . '">' . e($texteRetour) . '</a></p>';
		$this->afficherPage($titre, $contexte);
	}
}
