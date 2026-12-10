<?php

class AccueilView
{ public function afficher(){
    echo '<!DOCTYPE html>
    <html lang="fr">
      <head>
        <meta charset="utf-8">
        <title>IdeePT</title>
        <link rel="stylesheet" href="../CSS/header.css" />
        <link rel="stylesheet" href="../CSS/body.css" />
        <link rel="stylesheet" href="../CSS/main.css">
        <link rel="stylesheet" href="../CSS/recherche.css">
      </head>
      <body>
        <header>
          <table>
            <tr>
              <td>
                <a href="index.php?module=Accueil" ><img src="../ressource/img/gptlogo.png" alt="logo" height="50" class="logo" ></a>
              </td>
              <td>
                <a href="index.php?module=Accueil" >Accueil</a>
              </td>
              <td>
                <a href="index.php?module=idee" >Trouver Une Idée</a>
              </td>
              <td>
                <a href="favorie.php">Mes Favories</a>
              </td>
              <td>
                <a href="mesPropositions.php">Mes Propositions</a>
              </td>
              <td>
                <a href="login.php">Se connecter/profile[actuel login]</a>
              </td>
              <td>
                <a href="profil.php">Se connecter/profile</a>
              </td>
            </tr>
          </table>
        </header>
        <h1>IdéePT est un site qui répond au problème de la page blanche : lorsqu’une personne ne sait pas quoi faire, quoi manger, quoi acheter, elle peut trouver des idées selon plusieurs thèmes.
L’application transforme une demande selon un formulaire d’un utilisateur en une véritable suggestion intéressante et facile à réaliser.
Une idée appartient à un thème principal et elle peut recevoir des tags complémentaires.
Après une recherche, le compte de l’utilisateur conserve le thème et les tags utilisés.
L’objectif du site est de permettre à différents profils d’utilisateurs de trouver rapidement des idées classées par thèmes (projets de SAÉ, activités, sorties, repas, etc.) en renseignant des critères adaptés à leur recherche. Les résultats sont issus d’une base de données préremplie.
</h1>
        </body>';}
}