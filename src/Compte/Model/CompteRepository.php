<?php

require_once __DIR__ . '/../../Commun/BDD.php';
require_once __DIR__ . '/Compte.php';

class CompteRepository extends BDD
{
	public function findById(int $id): ?Compte {
		$requete = self::$pdo->prepare('SELECT * FROM Compte WHERE id_compte = :id');
		$requete->execute(['id' => $id]);
		$ligne = $requete->fetch(PDO::FETCH_ASSOC);
		return $ligne === false ? null : self::versCompte($ligne);
	}

	public function findByPseudo(string $pseudo): ?Compte {
		$requete = self::$pdo->prepare('SELECT * FROM Compte WHERE pseudo = :pseudo');
		$requete->execute(['pseudo' => $pseudo]);
		$ligne = $requete->fetch(PDO::FETCH_ASSOC);
		return $ligne === false ? null : self::versCompte($ligne);
	}

	public function findByMail(string $mail): ?Compte {
		$requete = self::$pdo->prepare('SELECT * FROM Compte WHERE mail = :mail');
		$requete->execute(['mail' => $mail]);
		$ligne = $requete->fetch(PDO::FETCH_ASSOC);
		return $ligne === false ? null : self::versCompte($ligne);
	}

	private static function versCompte(array $ligne): Compte {
		return new Compte((int) $ligne['id_compte'], $ligne['pseudo'], $ligne['mail'], $ligne['mdp'], $ligne['id_role']);
	}
    
	public function inscrire(Compte $compte): int {
		$mdp = password_hash($compte->getMDP(), PASSWORD_DEFAULT);
		$requete = self::$pdo->prepare('INSERT INTO Compte(pseudo, mail, mdp, id_role) VALUES (:pseudo, :mail, :mdp, 2)');
		$requete->execute(['pseudo' => $compte->getPseudo(),'mail' => $compte->getMail(),'mdp' =>$mdp]);
		return (int) self::$pdo->lastInsertId();
	}

	public function modifier(int $id,string $pseudo,string $mail,?string $mdp): void {
		$compteMail = $this->findByMail($mail);
		if ($compteMail !== null && $compteMail->getId() !== $id) {
			die('Cette adresse e-mail est déjà utilisée.');
		}
		if ($mdp === null) {
			$requete = self::$pdo->prepare('UPDATE Compte SET pseudo = :pseudo,mail = :mail WHERE id_compte = :id');
			$requete->execute(['pseudo' => $pseudo,'mail' => $mail,'id' => $id]);
			return;
		}
		$requete = self::$pdo->prepare('UPDATE Compte SET pseudo = :pseudo,mail = :mail,mdp = :mdp WHERE id_compte = :id');
		$requete->execute(['pseudo' => $pseudo,'mail' => $mail,'mdp' => password_hash($mdp, PASSWORD_DEFAULT),'id' => $id]);
	}

	public function supprimer(int $id): void {
		$requete = self::$pdo->prepare('DELETE FROM Compte WHERE id_compte = :id');
		$requete->execute(['id' => $id]);
	}

	public function findAll(): array {
		$requete = self::$pdo->query('SELECT id_compte, pseudo, mail, mdp, id_role FROM Compte ORDER BY pseudo');
		$comptes = [];
		while ($ligne = $requete->fetch(PDO::FETCH_ASSOC)) {
			$comptes[] = $this->versCompte($ligne);
		}
		return $comptes;
	}

	public function changerRole(int $id_compte, int $id_role): void {
		$requete = self::$pdo->prepare('UPDATE Compte SET id_role = :role WHERE id_compte = :id');
		$requete->execute(['role' => $id_role,'id' => $id_compte]);
	}
}
