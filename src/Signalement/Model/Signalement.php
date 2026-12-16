<?php

class Signalement
{
	public const MOTIFS = [
		'inapproprie' => 'Contenu inapproprié',
		'incorrect' => 'Information incorrecte',
		'doublon' => 'Doublon',
		'spam' => 'Spam ou publicité',
		'autre' => 'Autre (précisez)',
	];

	public const STATUTS = [
		'en_attente' => 'En attente',
		'traite' => 'Traité',
		'rejete' => 'Rejeté',
	];

	public function __construct(
		private int $idCompte,
		private int $idIdee,
		private string $motif,
		private string $statut,
		private string $date_signalement,
		private ?string $titreIdee = null,
		private ?string $pseudo = null,
	) {}
	public function getIdCompte(): int { return $this->idCompte; }
	public function getIdIdee(): int { return $this->idIdee; }
	public function getMotif(): string { return $this->motif; }
	public function getStatut(): string { return $this->statut; }
	public function getDate(): string { return $this->date_signalement; }
	public function getTitreIdee(): ?string { return $this->titreIdee; }
	public function getPseudo(): ?string { return $this->pseudo; }
}
