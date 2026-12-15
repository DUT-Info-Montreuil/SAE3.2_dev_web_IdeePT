<?php

class Liste
{
	public function __construct(
		private int $id,
		private string $libelle,
		private string $date_creation,
		private string $date_modification,
		private int $id_compte
	) {}

	public function getId(): int { return $this->id; }
	public function getLibelle(): string { return $this->libelle; }
	public function getDateCreation(): string { return $this->date_creation; }
	public function getDateModification(): string { return $this->date_modification; }
	public function getIdCompte(): int { return $this->id_compte; }
}
