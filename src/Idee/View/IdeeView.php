<?php
require_once __DIR__ . '/../../Commun/Xss.php';
require_once __DIR__ . '/../../Compte/Model/Compte.php';
require_once __DIR__ . '/../../Commun/Vue.php';


class IdeeView extends Vue
{
    public function afficherRecherche(array $themeTag, ?Idee $idee, int $emplacement, array $contexte = []){

		  $this->debutContenu();

      if (empty($_SESSION['id_compte'])) {
        echo "Vide ou invalide";
      } else {
        echo "Id : " . $_SESSION['id_compte'];
      }
      
      $this->afficherFormulaireCritere($themeTag);
        echo'


        </div>



        
        <table>
          <tr>
            <td>
              
            </td>
            <td>';
               if ($idee != null) {
                  $this->afficherFavori($idee);
               }
     echo  '</td>
            <td>
              
            </td>
          </tr>
          <tr>
            <td>
              <table>
                <tr>
                  <td>';
                     if ($idee != null) {
                        $this->afficherDislike($idee);
                     }
            echo  '</td>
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
              <input type="hidden" id="emplacement" name="emplacement" value="'.$emplacement.'"/>';
                $this->afficherIdee($idee);
              }

        echo '
              </form>
            </td>
            <td>';

        if ($idee != null) {
          $this->afficherLike($idee);
        }

        echo  '</td>
          </tr>
        </table>
        
        
        
        ';
		$this->afficherPage('Trouver une idée', $contexte);
  }

  private function afficherFormulaireCritere(array $themeTag){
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

          </form>';
  }

  private function afficherBouton(Idee $idee, string $action, string $image, string $imageActive, bool $isactive){
    echo '
        <form action="index.php?module=idee" method="POST">

            <input type="hidden" name="jeton" value="'.e($_SESSION["jeton"]).'">

            <input type="hidden" name="id" value="'.e($idee->getId()).'">

            <input type="hidden" name="theme" value="'.e($_POST["theme"] ?? "").'">

            <input type="hidden" name="action" value="'.e($action).'">';
    if(!$isactive){
          echo'<input
                  type="image"
                  src="../ressource/img/'.e($image).'"
                  alt="'.e($action).'"
                  width="35"
              >';
    }else{
          echo'<input
                  type="image"
                  src="../ressource/img/'.e($imageActive).'"
                  alt="'.e($action).'"
                  width="35"
                >';
    }
       echo '</form>';
  }

  private function afficherLike(Idee $idee){
      $this->afficherBouton($idee, "like", "like.png","like-actif.png", $idee->getisLike() === 1);
  }

  private function afficherDislike(Idee $idee){
      $this->afficherBouton($idee,"dislike","dislike.png","dislike-actif.png",$idee->getisLike() === -1);
  }

  private function afficherFavori(Idee $idee){
      $this->afficherBouton($idee,"favori","favori.png","favori-actif.png",$idee->getisFavori());
  }
  


  private function afficherIdee(Idee $idee){
    echo '<article class="idee" onclick="document.getElementById(\'formIdee\').submit()">';
    echo '<h1>'.e($idee->getTitre()).'</h1>';
    echo '<h3>'.e($idee->getDescription()).'</h3>';
    echo '</article>';
  }

  public function ficheDetailleIdee(Idee $idee, array $avis){
      $this->afficherIdee($idee);
      $emplacement = isset($_POST['emplacement'])? $_POST['emplacement']: 0;
      echo '<a href="index.php?module=idee&route=recherche&emplacement='.$emplacement.'"> retour </a>';
  }

  public function ajouterIdee(int $compte, array $themeTag){
    $this->communView->debutHtml();
      echo
      '<div class="formulaireDiv">
        <form action="index.php?module=idee&route=ajouter" method="post">
            <label for="theme">Choisir un thème :</label>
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
              <input type="hidden" id="createur" name="createur" value="'.e($compte).'"/> 
              <input type="hidden" id="jeton" name="jeton" value="'.e($_SESSION['jeton']).'"/>
              <input type="submit"/>
      </div>'  ;
    $this->communView->finHtml();
  }

  public function ideeCree(array $idees){
    $this->communView->debutHtml();
    echo '
      <div>
        <a href="index.php?module=idee&route=formulaireAjout"> Nouvelle Idee </a>';
        foreach($idees as $idee){
           $this->afficherIdee($idee);
        }
    echo '
      </div>';
      $this->communView->finHtml();
  }

}

