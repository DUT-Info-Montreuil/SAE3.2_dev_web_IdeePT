<?php
require_once __DIR__ . '/../../Commun/Vue.php';

class AccueilView extends Vue
{
    public function afficher(string $zoneAvis = '', array $contexte = [], ?string $info = null): void
    {
        $this->debutContenu();
        if ($info !== null) {
            echo '<p class="message-info" role="status">' . e($info) . '</p>';
        }
        echo '<section class="accueil-intro">
            <h1>IdéePT</h1>
            <p>IdéePT est un site qui répond au problème de la page blanche : lorsqu’une personne ne sait pas quoi faire, quoi manger, quoi acheter, elle peut trouver des idées selon plusieurs thèmes.
L’application transforme une demande selon un formulaire d’un utilisateur en une véritable suggestion intéressante et facile à réaliser.
Une idée appartient à un thème principal et elle peut recevoir des tags complémentaires.
Après une recherche, le compte de l’utilisateur conserve le thème et les tags utilisés.
L’objectif du site est de permettre à différents profils d’utilisateurs de trouver rapidement des idées classées par thèmes (projets de SAÉ, activités, sorties, repas, etc.) en renseignant des critères adaptés à leur recherche. Les résultats sont issus d’une base de données préremplie.</p>
        </section>';
        echo $zoneAvis;
        $this->afficherPage('IdéePT', $contexte);
    }
}
