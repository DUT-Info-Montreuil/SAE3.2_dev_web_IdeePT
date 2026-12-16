<?php

require_once __DIR__ . '/../../Commun/BDD.php';
require_once __DIR__ . '/Liste.php';

class ListeRepository extends BDD
{
	public const LISTES_PAR_DEFAUT = ['Like', 'Dislike', 'Favori'];

	public const LISTE_PROPOSITIONS = 'Propositions';

	public static function estListeParDefaut(string $libelle): bool
	{
		$systeme = array_map('strtolower', [...self::LISTES_PAR_DEFAUT, self::LISTE_PROPOSITIONS]);
		return in_array(strtolower($libelle), $systeme, true);
	}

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

	public function findByLibelle(int $idCompte, string $libelle): ?Liste
	{
		$requete = self::$pdo->prepare('SELECT * FROM Liste WHERE id_compte = :compte AND libelle = :libelle COLLATE NOCASE');
		$requete->execute(['compte' => $idCompte, 'libelle' => $libelle]);
		$ligne = $requete->fetch(PDO::FETCH_ASSOC);
		return $ligne === false ? null : self::versListe($ligne);
	}

	public function creerListesParDefaut(int $idCompte): void
	{
		foreach (self::LISTES_PAR_DEFAUT as $libelle) {
			if ($this->findByLibelle($idCompte, $libelle) === null) {
				$this->creer($idCompte, $libelle);
			}
		}
	}

	public function creerListePropositions(int $idCompte): int
	{
		$liste = $this->findByLibelle($idCompte, self::LISTE_PROPOSITIONS);
		return $liste !== null ? $liste->getId() : $this->creer($idCompte, self::LISTE_PROPOSITIONS);
	}

	public function listesDuCompte(int $idCompte): array
	{
		$requete = self::$pdo->prepare('SELECT * FROM Liste WHERE id_compte = :compte ORDER BY libelle');
		$requete->execute(['compte' => $idCompte]);
		$listes = [];
		while ($ligne = $requete->fetch(PDO::FETCH_ASSOC)) {
			$listes[] = self::versListe($ligne);
		}
		$rang = function (Liste $liste): int {
			$ordre = array_map('strtolower', [...self::LISTES_PAR_DEFAUT, self::LISTE_PROPOSITIONS]);
			$position = array_search(strtolower($liste->getLibelle()), $ordre, true);
			return $position === false ? 1000 : $position;
		};
		usort($listes, fn(Liste $a, Liste $b) => $rang($a) <=> $rang($b));
		return $listes;
	}

	public function compterIdeesParListe(int $idCompte): array
	{
		$requete = self::$pdo->prepare(
			'SELECT l.id_liste, COUNT(c.id_idee) AS nb
			 FROM Liste l
			 LEFT JOIN Contenu c ON c.id_liste = l.id_liste
			 WHERE l.id_compte = :compte
			 GROUP BY l.id_liste'
		);
		$requete->execute(['compte' => $idCompte]);
		$nombres = [];
		while ($ligne = $requete->fetch(PDO::FETCH_ASSOC)) {
			$nombres[(int) $ligne['id_liste']] = (int) $ligne['nb'];
		}
		return $nombres;
	}

	public function verifierProprietaire(int $idListe, int $idCompte): ?Liste
	{
		$requete = self::$pdo->prepare('SELECT * FROM Liste WHERE id_liste = :liste AND id_compte = :compte');
		$requete->execute(['liste' => $idListe, 'compte' => $idCompte]);
		$ligne = $requete->fetch(PDO::FETCH_ASSOC);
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
		$requete = self::$pdo->prepare('UPDATE Liste SET libelle = :libelle, date_modification = CURRENT_TIMESTAMP WHERE id_liste = :liste');
		$requete->execute(['libelle' => $libelle, 'liste' => $idListe]);
	}

	public function supprimer(int $idListe): void
	{
		$requete = self::$pdo->prepare('DELETE FROM Contenu WHERE id_liste = :liste');
		$requete->execute(['liste' => $idListe]);
		$requete = self::$pdo->prepare('DELETE FROM Liste WHERE id_liste = :liste');
		$requete->execute(['liste' => $idListe]);
	}

	public function findIdee(int $idIdee): ?array
	{
		$requete = self::$pdo->prepare('SELECT id_idee, titre FROM Idee WHERE id_idee = :id');
		$requete->execute(['id' => $idIdee]);
		$ligne = $requete->fetch(PDO::FETCH_ASSOC);
		return $ligne === false ? null : $ligne;
	}

	public function idees(int $idListe): array
	{
		$requete = self::$pdo->prepare(
			'SELECT i.id_idee, i.titre, i.description, c.date_ajout AS ajoute_le
			 FROM Contenu c
			 JOIN Idee i ON i.id_idee = c.id_idee
			 WHERE c.id_liste = :liste
			 ORDER BY c.date_ajout DESC'
		);
		$requete->execute(['liste' => $idListe]);
		return $requete->fetchAll(PDO::FETCH_ASSOC);
	}

	public function contientIdee(int $idListe, int $idIdee): bool
	{
		$requete = self::$pdo->prepare('SELECT COUNT(*) FROM Contenu WHERE id_liste = :liste AND id_idee = :idee');
		$requete->execute(['liste' => $idListe, 'idee' => $idIdee]);
		return (int) $requete->fetchColumn() > 0;
	}

	public function nbIdee(int $idListe): int
	{
		$requete = self::$pdo->prepare('SELECT COUNT(*) FROM Contenu WHERE id_liste = :liste');
		$requete->execute(['liste' => $idListe]);
		return (int) $requete->fetchColumn();
	}

	public function listesNePossedantPasIdee(int $idCompte, int $idIdee): array
	{
		$requete = self::$pdo->prepare(
			'SELECT * FROM Liste l
			 WHERE l.id_compte = :compte
			   AND NOT EXISTS (SELECT 1 FROM Contenu c WHERE c.id_liste = l.id_liste AND c.id_idee = :idee)
			 ORDER BY l.libelle'
		);
		$requete->execute(['compte' => $idCompte, 'idee' => $idIdee]);
		$listes = [];
		while ($ligne = $requete->fetch(PDO::FETCH_ASSOC)) {
			$listes[] = self::versListe($ligne);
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
