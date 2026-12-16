<?php

require_once __DIR__ . '/../../Commun/BDD.php';
require_once __DIR__ . '/Avis.php';

class AvisRepository extends BDD
{
	private static function versAvis(array $ligne): Avis
	{
		return new Avis(
			(int) $ligne['id_compte'],
			(int) $ligne['id_idee'],
			(string) ($ligne['commentaire'] ?? ''),
			(int) $ligne['note'],
			$ligne['pseudo'] ?? null,
			$ligne['titre'] ?? null
		);
	}

	/** Tous les avis, les plus récents d'abord (la table n'a pas de date : on utilise le rowid). */
	public function findAll(): array
	{
		$requete = self::$pdo->query(
			'SELECT a.id_compte, a.id_idee, a.commentaire, a.note, c.pseudo, i.titre
			 FROM avis a
			 LEFT JOIN compte c ON c.id_compte = a.id_compte
			 LEFT JOIN idee i ON i.id_idee = a.id_idee
			 ORDER BY a.rowid DESC'
		);
		$avis = [];
		while ($ligne = $requete->fetch(PDO::FETCH_ASSOC)) {
			$avis[] = self::versAvis($ligne);
		}
		return $avis;
	}

	/** Idées publiques sur lesquelles le compte n'a pas encore donné d'avis. */
	public function ideesDisponibles(int $idCompte): array
	{
		$requete = self::$pdo->prepare(
			'SELECT i.id_idee, i.titre
			 FROM idee i
			 WHERE i.est_public = 1
			   AND NOT EXISTS (SELECT 1 FROM avis a WHERE a.id_idee = i.id_idee AND a.id_compte = :compte)
			 ORDER BY i.titre'
		);
		$requete->execute(['compte' => $idCompte]);
		return $requete->fetchAll(PDO::FETCH_ASSOC);
	}

	public function ideePublique(int $idIdee): bool
	{
		$requete = self::$pdo->prepare('SELECT COUNT(*) FROM idee WHERE id_idee = :id AND est_public = 1');
		$requete->execute(['id' => $idIdee]);
		return (int) $requete->fetchColumn() > 0;
	}

	public function dejaPoste(int $idCompte, int $idIdee): bool
	{
		$requete = self::$pdo->prepare('SELECT COUNT(*) FROM avis WHERE id_compte = :compte AND id_idee = :idee');
		$requete->execute(['compte' => $idCompte, 'idee' => $idIdee]);
		return (int) $requete->fetchColumn() > 0;
	}

	public function creer(int $idCompte, int $idIdee, string $commentaire, int $note): void
	{
		$requete = self::$pdo->prepare(
			'INSERT INTO avis (id_compte, id_idee, commentaire, note) VALUES (:compte, :idee, :commentaire, :note)'
		);
		$requete->execute([
			'compte' => $idCompte,
			'idee' => $idIdee,
			'commentaire' => $commentaire,
			'note' => $note,
		]);
	}

	/** Retourne le nombre de lignes supprimées (0 si l'avis n'existe pas). */
	public function supprimer(int $idCompte, int $idIdee): int
	{
		$requete = self::$pdo->prepare('DELETE FROM avis WHERE id_compte = :compte AND id_idee = :idee');
		$requete->execute(['compte' => $idCompte, 'idee' => $idIdee]);
		return $requete->rowCount();
	}
}
