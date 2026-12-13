create table role (
	id_role integer primary key autoincrement,
	libelle varchar(20) not null
);

create table compte (
	id_compte integer primary key autoincrement,
	pseudo varchar(20) not null unique,
	mail varchar(255) not null unique,
	mdp varchar(255) not null,
	id_role integer not null,
	constraint compte_id_role_fk foreign key (id_role) references role(id_role) ON DELETE RESTRICT
);

create table theme (
	id_theme integer primary key autoincrement,
	nom varchar(20) not null
);

CREATE TABLE tag (
	id_tag integer primary key autoincrement,
	libelle varchar(20) not null
);

create table idee (
	id_idee integer primary key autoincrement,
	titre varchar(50) not null,
	description text not null,
	est_public boolean not null DEFAULT false,
	createur integer,
	id_theme integer not null,
	constraint idee_createur_fk foreign key (createur) references compte(id_compte) ON DELETE SET NULL,
	constraint idee_id_theme_fk foreign key (id_theme) references theme(id_theme) ON DELETE RESTRICT
);

CREATE TABLE liste (
	id_liste integer primary key autoincrement,
	libelle varchar(50) not null,
	date_creation timestamp default current_timestamp,
	date_modification timestamp default current_timestamp,
	id_compte integer not null,
	constraint liste_id_compte_fk foreign key (id_compte) references compte(id_compte) ON DELETE CASCADE
);

CREATE TABLE signalement (
	id_compte integer not null,
	id_idee integer not null,
	motif text,
	statut varchar(255) default 'En attente',
	date_signalement timestamp default current_timestamp,
	primary key (id_compte, id_idee),
	constraint signalement_id_compte_fk foreign key (id_compte) references compte(id_compte) ON DELETE CASCADE,
	constraint signalement_id_idee_fk foreign key (id_idee) references idee(id_idee) ON DELETE CASCADE
);

CREATE TABLE avis (
	id_compte integer not null,
	id_idee integer not null,
	commentaire text,
	note integer not null check (note between 0 and 10),
	primary key (id_compte, id_idee),
	constraint avis_id_compte_fk foreign key (id_compte) references compte(id_compte) ON DELETE CASCADE,
	constraint avis_id_idee_fk foreign key (id_idee) references idee(id_idee) ON DELETE CASCADE
);

CREATE TABLE contenu (
	id_liste integer not null,
	id_idee integer not null,
	date_ajout timestamp default current_timestamp,
	primary key (id_liste, id_idee),
	constraint contenu_id_liste_fk foreign key (id_liste) references liste(id_liste) ON DELETE CASCADE,
	constraint contenu_id_idee_fk foreign key (id_idee) references idee(id_idee) ON DELETE CASCADE
);

CREATE TABLE etiquette (
	id_idee integer not null,
	id_tag integer not null,
	primary key (id_idee, id_tag),
	constraint etiquette_id_idee_fk foreign key (id_idee) references idee(id_idee) ON DELETE CASCADE,
	constraint etiquette_id_tag_fk foreign key (id_tag) references tag(id_tag) ON DELETE CASCADE
);

CREATE TABLE caracteristique (
 	id_tag integer not null,
	id_theme integer not null,
	primary key (id_tag, id_theme),
	constraint caracteristique_id_tag_fk foreign key (id_tag) references tag(id_tag) ON DELETE CASCADE,
	constraint caracteristique_id_theme_fk foreign key (id_theme) references theme(id_theme) ON DELETE CASCADE
);

CREATE TABLE partage (
	id_idee integer not null,
	expediteur integer not null,
	destinataire integer not null,
	date_partage timestamp default current_timestamp,
	PRIMARY KEY (id_idee, expediteur, destinataire),
	constraint partage_id_idee_fk foreign key (id_idee) references idee(id_idee) ON DELETE CASCADE,
	constraint partage_expediteur_fk foreign key (expediteur) references compte(id_compte) ON DELETE CASCADE,
	constraint partage_destinataire_fk foreign key (destinataire) references compte(id_compte) ON DELETE CASCADE
);

CREATE TRIGGER suppression_idees_privees
BEFORE DELETE ON compte
FOR EACH ROW
BEGIN
	DELETE FROM idee
	WHERE createur = OLD.id_compte
	  AND est_public = false;
END;
