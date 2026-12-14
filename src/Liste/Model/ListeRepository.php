<?php

require_once __DIR__ . '/../../Commun/BDD.php';
require_once __DIR__ . '/Liste.php';

class ListeRepository extends BDD
{
	private static function versListe(array $ligne): Liste
	{
		return new Liste(
			(int) $ligne['id_liste'],
			$ligne['libelle'],
			$ligne['date_creation'],
			$ligne['date_modification'],
			(int) $ligne['id_compte']
		);
	}

	public function findByLibelle(int $libelle): ?Liste {
		$requete = self::$pdo->prepare('SELECT * FROM Compte WHERE libelle = :libelle');
		$requete->execute(['libelle' => $libelle]);
		$ligne = $requete->fetch(PDO::FETCH_ASSOC);
		return $ligne === false ? null : self::versListe($ligne);
	}

	public function listesDuCompte(int $idCompte): array
	{
		$requete = self::$pdo->prepare('SELECT * FROM Liste WHERE id_compte = :compte');
		$requete->execute(['compte' => $idCompte]);
		$listes = [];
		while ($ligne = $requete->fetch(PDO::FETCH_ASSOC)) {
			$listes[] = $this->versListe($ligne);
		}
		return $listes;
	}

	public function verifierProprietaire(int $idListe, int $idCompte): ?Liste
	{
		$requete = self::$pdo->prepare('SELECT * FROM Liste WHERE id_liste = :liste AND id_compte = :compte'
		);
		$requete->execute(['liste' => $idListe, 'compte' => $idCompte]);
		$ligne = $requete->fetch();
		return $ligne === false ? null : self::versListe($ligne);
	}

	public function compterListes(int $idCompte): int
	{
		$requete = self::$pdo->prepare('SELECT COUNT(*) FROM Liste WHERE id_compte = :compte');
		$requete->execute(['compte' => $idCompte]);
		return (int) $requete->fetchColumn();
	}

	public function creer(int $idCompte, string $libelle): int
	{
		$requete = self::$pdo->prepare('INSERT INTO Liste (id_compte, libelle) VALUES (:compte, :libelle)');
		$requete->execute(['compte' => $idCompte, 'libelle' => $libelle]);
		return (int) self::$pdo->lastInsertId();
	}

	public function renommer(int $idListe, string $libelle): void
	{
		$requete = self::$pdo->prepare('UPDATE Liste SET libelle = :libelle WHERE id_liste = :liste');
		$requete->execute(['libelle' => $libelle, 'liste' => $idListe]);
	}

	public function supprimer(int $idListe): void
	{
		$requete = self::$pdo->prepare('DELETE FROM Liste WHERE id_liste = :liste');
		$requete->execute(['liste' => $idListe]);
	}

	public function findIdee(int $idIdee): ?array
	{
		$requete = self::$pdo->prepare('SELECT id_idee, titre FROM Idee WHERE id_idee = :id');
		$requete->execute(['id' => $idIdee]);
		$ligne = $requete->fetch();
		return $ligne === false ? null : $ligne;
	}

	public function idees(int $idListe): array
	{
		$requete = self::$pdo->prepare(
			'SELECT i.id_idee, i.titre, i.description, c.ajoute_le
			 FROM Contenu c
			 JOIN Idee i ON i.id_idee = c.id_idee
			 WHERE c.id_liste = :liste
			 ORDER BY c.ajoute_le DESC'
		);
		$requete->execute(['liste' => $idListe]);
		return $requete->fetchAll();
	}

	public function contientIdee(int $idListe, int $idIdee): bool
	{
		$requete = self::$pdo->prepare(
			'SELECT COUNT(*) FROM Contenu WHERE id_liste = :liste AND id_idee = :idee'
		);
		$requete->execute(['liste' => $idListe, 'idee' => $idIdee]);
		return (int) $requete->fetchColumn() > 0;
	}

	public function nbIdee(int $idListe): int
	{
		$requete = self::$pdo->prepare(
			'SELECT COUNT(*) FROM Contenu WHERE id_liste = :liste');
		$requete->execute(['liste' => $idListe]);
		return (int) $requete->fetchColumn();
	}

	/** @return Liste[] listes du compte qui ne contiennent pas encore cette idée */
	public function listesNePossedantPasIdee(int $idCompte, int $idIdee): array
	{
		$requete = self::$pdo->prepare('SELECT * FROM Liste l WHERE id_compte = :compte AND :idIdee NOT IN (SELECT id_idee FROM Contenu c WHERE c.id_liste = l.id_liste) ORDER BY l.libelle');
		$requete->execute(['compte' => $idCompte, 'idee' => $idIdee]);
		$listes = [];
		while ($ligne = $requete->fetch(PDO::FETCH_ASSOC)) {
			$listes[] = $this->versListe($ligne);
		}
		return $listes;
	}

	public function ajouterIdee(int $idListe, int $idIdee): void
	{
		$requete = self::$pdo->prepare('INSERT INTO Contenu (id_liste, id_idee) VALUES (:liste, :idee)');
		$requete->execute(['liste' => $idListe, 'idee' => $idIdee]);
	}

	public function retirerIdee(int $idListe, int $idIdee): void
	{
		$requete = self::$pdo->prepare('DELETE FROM Contenu WHERE id_liste = :liste AND id_idee = :idee');
		$requete->execute(['liste' => $idListe, 'idee' => $idIdee]);
	}
}
