<?php

require_once __DIR__ . '/../../Commun/BDD.php';
require_once __DIR__ . '/Signalement.php';

class SignalementRepository extends BDD
{
	private static function versSignalement(array $ligne): Signalement
	{
		return new Signalement(
			(int) $ligne['id_compte'],
			(int) $ligne['id_idee'],
			$ligne['motif'],
			$ligne['statut'],
			$ligne['cree_le']
		);
	}

	public function findIdee(int $idIdee): ?array
	{
		$requete = self::$pdo->prepare('SELECT id_idee, titre FROM Idee WHERE id_idee = :id');
		$requete->execute(['id' => $idIdee]);
		$ligne = $requete->fetch(PDO::FETCH_ASSOC);
		return $ligne === false ? null : $ligne;
	}

	public function dejaSignale(int $idCompte, int $idIdee): bool
	{
		$requete = self::$pdo->prepare(
			'SELECT COUNT(*) FROM Signalement WHERE id_compte = :compte AND id_idee = :idee'
		);
		$requete->execute(['compte' => $idCompte, 'idee' => $idIdee]);
		return (int) $requete->fetchColumn() > 0;
	}

	public function creer(int $idCompte, int $idIdee, string $motif): void
	{
		$requete = self::$pdo->prepare(
			'INSERT INTO Signalement (id_compte, id_idee, motif)
			 VALUES (:compte, :idee, :motif)'
		);
		$requete->execute([
			'compte' => $idCompte,
			'idee' => $idIdee,
			'motif' => $motif
		]);
	}

	public function findAll(?string $statut = null): array
	{
		$requete = self::$pdo->query('SELECT * FROM Signalement ORDER BY date');
		$signalments = [];
		while ($ligne = $requete->fetch(PDO::FETCH_ASSOC)) {
			$signalments[] = $this->versSignalement($ligne);
		}
		return $signalments;
	}

	public function changerStatut(int $id_compte, int $id_idee, string $statut): void
	{
		$requete = self::$pdo->prepare('UPDATE Signalement SET statut = :statut WHERE id_compte = :id_compte and id_idee = :id_idee');
		$requete->execute(['statut' => $statut, 'id_compte' => $id_compte, 'id_idee' => $id_idee]);
	}

	public function compterParStatut(string $statut): int
	{
		$requete = self::$pdo->prepare('SELECT COUNT(*) FROM Signalement WHERE statut = :statut');
		$requete->execute(['statut' => $statut]);
		return (int) $requete->fetchColumn();
	}
	
	public function mesSignalements(int $idCompte): array
	{
		$requete = self::$pdo->prepare(
			'SELECT s.id_idee, i.titre, s.motif, s.statut, s.date_signalement
			 FROM Signalement s
			 LEFT JOIN Idee i ON i.id_idee = s.id_idee
			 WHERE s.id_compte = :compte
			 ORDER BY s.date_signalement DESC'
		);
		$requete->execute(['compte' => $idCompte]);
		return $requete->fetchAll(PDO::FETCH_ASSOC);
	}
}
