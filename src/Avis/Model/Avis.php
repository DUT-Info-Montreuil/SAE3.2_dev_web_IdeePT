<?php

class Avis
{
	public const NOTE_MIN = 0;
	public const NOTE_MAX = 10;
	public const COMMENTAIRE_MAX = 500;

	public function __construct(
		private int $idCompte,
		private int $idIdee,
		private string $commentaire,
		private int $note,
		private ?string $pseudo = null,
		private ?string $titreIdee = null,
	) {}

	public function getIdCompte(): int { return $this->idCompte; }
	public function getIdIdee(): int { return $this->idIdee; }
	public function getCommentaire(): string { return $this->commentaire; }
	public function getNote(): int { return $this->note; }
	public function getPseudo(): ?string { return $this->pseudo; }
	public function getTitreIdee(): ?string { return $this->titreIdee; }
}
