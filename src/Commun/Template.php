<?php
require_once __DIR__ . '/Xss.php';
require_once __DIR__ . '/Csrf.php';

class Template
{
	public static function afficher(
		string $titre, string $contenu, array $contexte = []
	): void {
		require __DIR__ . '/templates/page.php';
	}
}
