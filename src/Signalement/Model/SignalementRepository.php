<?php

require_once __DIR__ . '/../../Commun/BDD.php';
require_once __DIR__ . '/Signalement.php';

class SignalementRepository extends BDD
{

	public const TRIS = ['date_signalement' => 'Date', 'statut' => 'Statut', 'motif' => 'Motif'];
	private const SQL_STATUT = "CASE WHEN s.statut IS NULL OR s.statut = '' OR s.statut = 'En attente' THEN 'en_attente' ELSE s.statut END";
	private static function versSignalement(array $ligne): Signalement
	{
		return new Signalement(
			(int) $ligne['id_compte'],
			(int) $ligne['id_idee'],
			$ligne['motif'],
			$ligne['statut'],
			$ligne['date_signalement'],
			$ligne['titre'] ?? null,
			$ligne['pseudo'] ?? null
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

	public function findAll(): array
	{
		$requete = self::$pdo->query('SELECT * FROM Signalement ORDER BY date_signalement');
		$signalments = [];
		while ($ligne = $requete->fetch(PDO::FETCH_ASSOC)) {
			$signalments[] = $this->versSignalement($ligne);
		}
		return $signalments;
	}

	public function findAllTrie(?string $statut = null, string $tri = 'date_signalement', string $ordre = 'desc'): array
	{
		$sql = 'SELECT s.id_compte, s.id_idee, s.motif, ' . self::SQL_STATUT . ' AS statut, s.date_signalement,
		               i.titre, c.pseudo
		        FROM Signalement s
		        LEFT JOIN Idee i ON i.id_idee = s.id_idee
		        LEFT JOIN Compte c ON c.id_compte = s.id_compte';
		if ($statut !== null) {
			$sql .= ' WHERE ' . self::SQL_STATUT . ' = :statut';
		}
		$sql .= ' ORDER BY ' . $tri . ' ' . $ordre . ', s.date_signalement DESC, s.id_idee, s.id_compte';

		$requete = self::$pdo->prepare($sql);
		if ($statut !== null) {
			$requete->bindValue(':statut', $statut);
		}
		$requete->execute();
		$signalements = [];
		while ($ligne = $requete->fetch(PDO::FETCH_ASSOC)) {
			$signalements[] = self::versSignalement($ligne);
		}
		return $signalements;
	}

	public function changerStatut(int $id_compte, int $id_idee, string $statut): int
	{
		$requete = self::$pdo->prepare('UPDATE Signalement SET statut = :statut WHERE id_compte = :id_compte and id_idee = :id_idee');
		$requete->execute(['statut' => $statut, 'id_compte' => $id_compte, 'id_idee' => $id_idee]);
		return $requete->rowCount();
	}

	public function compterParStatut(string $statut): int
	{
		$requete = self::$pdo->prepare('SELECT COUNT(*) FROM Signalement s WHERE ' . self::SQL_STATUT . ' = :statut');
		$requete->execute(['statut' => $statut]);
		return (int) $requete->fetchColumn();
	}
	
	public function mesSignalements(int $idCompte): array
	{
		$requete = self::$pdo->prepare(
			'SELECT s.id_compte, s.id_idee, i.titre, s.motif, ' . self::SQL_STATUT . ' AS statut, s.date_signalement
			 FROM Signalement s
			 LEFT JOIN Idee i ON i.id_idee = s.id_idee
			 WHERE s.id_compte = :compte
			 ORDER BY s.date_signalement DESC'
		);
		$requete->execute(['compte' => $idCompte]);
		$signalements = [];
		while ($ligne = $requete->fetch(PDO::FETCH_ASSOC)) {
			$signalements[] = self::versSignalement($ligne);
		}
		return $signalements;
	}
}
