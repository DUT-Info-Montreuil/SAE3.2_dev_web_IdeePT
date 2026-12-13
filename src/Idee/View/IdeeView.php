<?php
require_once __DIR__ . '/../../Commun/Xss.php';
require_once __DIR__ . '/../../Compte/Model/Compte.php';


class IdeeView 
{
  public function afficherRecherche(array $themeTag, ?Idee $idee, int $emplacement){
    echo '<!DOCTYPE html>
    <html lang="fr">
      <head>
        <meta charset="utf-8">
        <title>IdeePT</title>
        <link rel="stylesheet" href="../CSS/header.css" />
        <link rel="stylesheet" href="../CSS/body.css" />
        <link rel="stylesheet" href="../CSS/recherche.css" />
        <link rel="stylesheet" href="../CSS/main.css" />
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
                <a href="index.php?module=idee&amp;route=recherche" >Trouver Une Idée</a>
              </td>
              <td>
                <a href="favorie.php">Mes Favories</a>
              </td>
              <td>
                <a href="mesPropositions.php">Mes Propositions</a>
              </td>
              <td>
                <a href="index.php?module=compte&amp;route=formulaire_connexion">Se connecter/profile[actuel login]</a>
              </td>
              <td>
                <a href="index.php?module=compte&amp;route=formulaire_connexion">Se connecter/profile</a>
              </td>
            </tr>
          </table>
        </header>';

        

        echo '<div class="formulaireDiv">

          
          <form action="index.php?module=idee" method="post">

              <label for="theme">Choisir un thème :</label>

              <select id="theme" name="theme" required>
                  <option value="" disabled selected>-- Sélectionner un thème --</option>';
                  foreach($themeTag as $theme => $listetag){
                    echo '<option value="'.e($theme).'">'.e($theme).'</option>';
                  }
        echo '</select>

              <p>Choisir les critères :</p>

              <div>
                  <input type="checkbox" id="critere1" name="criteres" value="critere1">
                  <label for="critere1">Critère 1</label>
              </div>

              <div>
                  <input type="checkbox" id="critere2" name="criteres" value="critere2">
                  <label for="critere2">Critère 2</label>
              </div>

              <div>
                  <input type="checkbox" id="critere3" name="criteres" value="critere3">
                  <label for="critere3">Critère 3</label>
              </div>

              <div>
                  <input type="checkbox" id="critere4" name="criteres" value="critere4">
                  <label for="critere4">Critère 4</label>
              </div>

              <button type="submit">Valider le thème</button>

          </form>


        </div>



        
        <table>
          <tr>
            <td>
              
            </td>
            <td>
              <img class="buttonReaction" src="../ressource/img/favori.png" alt="mettre en favorie">   <!--jai généré les image avec claud faudra les changé surtous que je pense ça risque d être compiqué à cliquer dessus-->
            </td>
            <td>
              
            </td>
          </tr>
          <tr>
            <td>
              <table>
                <tr>
                  <td>
                    <img class="buttonReaction" src="../ressource/img/dislike.png" alt="dislike">
                  </td>
                </tr>
                <tr>
                  <td>
                    <img class="buttonReaction" src="../ressource/img/signaler.png" alt="dislike">
                  </td>
                </tr>
              </table>      
              
            </td>
            <td>';
            if ($idee !== NULL){
            echo '
              <form action="index.php?module=idee&route=detaille" method="post" id="formIdee">
              <input type="hidden" id="id" name="id" value="'.$idee->getId().'"/>
              <input type="hidden" id="emplacement" name="emplacement" value="'.$emplacement.'"/>
              <article class="idee" onclick="document.getElementById(\'formIdee\').submit()">';
              
                $this->afficherIdee($idee);
              }
              
        echo '</article>
              </form>
            </td>
            <td>
              <img class="buttonReaction" src="../ressource/img/like.png" alt="like">
            </td>
          </tr>
        </table>
        
        
        
      </body>
    </html>';
  }

  private function afficherIdee(Idee $idee){
    echo '<h1>'.e($idee->getTitre()).'</h1>';
    echo '<h3>'.e($idee->getDescription()).'</h3>';
  }

  public function ficheDetailleIdee(Idee $idee, array $avis){
      $this->afficherIdee($idee);
      $emplacement = isset($_POST['emplacement'])? $_POST['emplacement']: 0;
      echo '<a href="index.php?module=idee&route=recherche&emplacement='.$emplacement.'"> retour </a>';
  }

  public function ajouterIdee(Compte $compte, array $themeTag){
      echo
      '<form action="index.php?module=idee&route=ajouter" method="post">
            <select id="theme" name="theme" required>
                  <option value="" disabled selected>-- Sélectionner un thème --</option>';
                  foreach($themeTag as $theme => $listetag){
                    echo '<option value="'.e($theme).'">'.e($theme).'</option>';
                  }
      echo '</select>
              <label for="titre">Titre</label>
              <input type="text" id="titre" name="titre" required/>
              <label for="description">description</label>
              <textarea type="text" id="description" name="description" required/> </textarea>
              <input type="hidden" id="createur" name="createur" value="'.e($compte->getId()).'"/> 
              <input type="hidden" id="jeton" name="jeton" value="'.e($_SESSION['jeton']).'"/>
              <input type="submit"/>';
  }
}

