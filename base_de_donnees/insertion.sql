INSERT INTO role (libelle) VALUES
('Administrateur'),
('Utilisateur');

INSERT INTO compte (pseudo, mail, mdp, id_role) VALUES
('admin',  'admin@ideept.fr', '$2y$12$5uOI/xNta77K8LZhuECmzOxQCRt1uyNMsCrmRCndJqha.kePS2HjG', 1);

INSERT INTO theme (nom) VALUES
('Projet SAÉ'),
('Sortie'),
('Repas'),
('Activité'),
('Achat');

INSERT INTO tag (libelle) VALUES
('Web'),
('Facile'),
('Difficile'),
('Budget faible'),
('Entre amis'),
('Rapide'),
('Végétarien'),
('Plein air'),
('Gratuit'),
('Créatif');

INSERT INTO caracteristique (id_tag, id_theme) VALUES
(1, 1), (2, 1), (3, 1), (4, 1),
(4, 2), (5, 2), (8, 2), (9, 2),
(2, 3), (4, 3), (6, 3), (7, 3),
(4, 4), (5, 4), (9, 4), (10, 4),
(4, 5), (6, 5), (9, 5);

INSERT INTO idee (titre, description, est_public, createur, id_theme) VALUES
('Site de recettes collaboratif',
     'Un site web où les étudiants partagent des recettes économiques, avec notation et recherche par ingrédient.', true, 1, 1),
('Application de suivi de budget étudiant',
     'Une application qui catégorise les dépenses et affiche des graphiques mensuels.', true, 1, 1),
('Jeu de quiz en ligne',
     'Un quiz multijoueur avec classement en temps réel et plusieurs catégories de questions.', true, 1, 1),
('Escape game en ville',
     'Une enquête en équipe dans les rues du centre-ville, durée environ 2 heures.', true, 1, 2),
('Pique-nique au parc',
     'Chacun apporte un plat à partager, idéal pour une journée ensoleillée.', true, 1, 2),
('Bowling entre amis',
     'Une soirée bowling suivie d''un verre, parfaite pour un groupe de 4 à 8 personnes.', true, 1, 4),
('Pâtes au pesto maison',
     'Un repas prêt en 20 minutes avec basilic, ail, parmesan et pignons.', true, 1, 3),
('Curry de légumes',
     'Un curry végétarien au lait de coco, économique et facile à préparer pour plusieurs personnes.', true, 1, 3),
('Soirée jeux de société',
     'Une soirée à la maison avec des jeux de cartes et de plateau.', true, 1, 4),
('Atelier poterie',
     'Une initiation à la poterie pour découvrir une activité créative en petit groupe.', true, 1, 4);

INSERT INTO etiquette (id_idee, id_tag) VALUES
(1, 1), (1, 2), (1, 4),
(2, 1), (2, 3),
(3, 1), (3, 3),
(4, 5),
(5, 4), (5, 5), (5, 8), (5, 9),
(6, 5),
(7, 2), (7, 4), (7, 6),
(8, 2), (8, 4), (8, 7),
(9, 4), (9, 5), (9, 9),
(10, 5), (10, 10);
