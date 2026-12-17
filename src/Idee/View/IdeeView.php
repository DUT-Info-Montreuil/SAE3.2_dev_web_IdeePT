<?php
require_once __DIR__ . '/../../Commun/Xss.php';
require_once __DIR__ . '/../../Compte/Model/Compte.php';
require_once __DIR__ . '/../../Commun/Vue.php';
require_once __DIR__ . '/../../Signalement/View/SignalementView.php';


class IdeeView extends Vue
{

    public function afficherRecherche(array $themeTag, array $idees, int $emplacement, array $contexte = [], ?string $info = null){

		  $this->debutContenu();

      if ($info !== null) {
        echo '<p class="message-info" role="status">' . e($info) . '</p>';
      }

      $this->afficherFormulaireCritere($themeTag);

      echo'<div class="listeIdee" id="listeIdee">';
      foreach($idees as $idee){
            $this->afficherIdeeScrollable($idee);
      }
      echo '</div>';

      $this->afficherPage('Trouver une idée', $contexte);
  }


  private function boutonSignaler(?Idee $idee): string
  {
      if ($idee === null) {
          return '';
      }
      $image = '<img class="buttonReaction" src="../ressource/img/signaler.png" alt="Signaler cette idée" width="35">';
      if (empty($_SESSION['id_compte'])) {
          return '<a href="index.php?module=compte&amp;route=formulaire_connexion" title="Connectez-vous pour signaler">' . $image . '</a>';
      }
      return '<button type="button" class="btn-signaler" title="Signaler cette idée"
                  onclick="document.getElementById(\'dialogSignaler\').showModal()">' . $image . '</button>'
          . (new SignalementView())->blocSignalement($idee->getId(), $idee->getTitre(), 0);
  }

  private function afficherFormulaireCritere(array $themeTag){
      echo '<div class="formulaireDiv" >

          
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


        </div>';
  }

  private function afficherBouton(Idee $idee, string $action, string $image, string $imageActive, bool $isactive){
    echo '
        <form action="index.php?module=idee#idee-' . e($idee->getId()) . '" method="POST">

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
              class="buttonReaction">';
    }else{
          echo'<input
                  type="image"
                  src="../ressource/img/'.e($imageActive).'"
                  alt="'.e($action).'"
                  width="35"
                class="buttonReaction">';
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

   private function afficherSignaler(Idee $idee){
         echo $this->boutonSignaler($idee);
   }


  private function afficherIdeeScrollable(Idee $idee){
      echo'
        <table class="postIdee" id="idee-' . e($idee->getId()) . '">
          <tr>
            <td>

            </td>
            <td>';
                 if ($idee != null) {
                        $this->afficherFavori($idee);
                                          }
                 echo'</td>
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
                  echo'</td>
                </tr>
                <tr>
                  <td>';
                    if ($idee != null) {
                         $this->afficherSignaler($idee);
                         }
                  echo'</td>
                </tr>
              </table>

            </td>
            <td>';
      if ($idee !== NULL){
          echo '
            <form action="index.php?module=idee&route=detaille" method="post" id="formIdee">
              <input type="hidden" id="id" name="id" value="'.$idee->getId().'"/>
              <article class="idee" onclick="document.getElementById(\'formIdee\').submit()">';

          echo '<h1>'.e($idee->getTitre()).'</h1>';
          echo '<h3>'.e($idee->getDescription()).'</h3>';
      }

      echo '</article>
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

  public function ajouterIdee(int $compte, array $themeTag){
    $this->debutContenu();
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
    $this->afficherPage('crée idée');
  }



  private function formulaireIdee(string $route, string $texte, int $idIdee, string $classe = '', string $confirmation = ''): string
  {
      $onsubmit = $confirmation === '' ? '' : ' onsubmit="return confirm(\'' . e($confirmation) . '\');"';
      return '<form action="index.php?module=idee&amp;route=' . e($route) . '" method="post"' . $onsubmit . '>
                <input type="hidden" name="jeton" value="' . e($_SESSION['jeton'] ?? '') . '">
                <input type="hidden" name="id_idee" value="' . $idIdee . '">
                <button type="submit"' . ($classe === '' ? '' : ' class="' . e($classe) . '"') . '>' . e($texte) . '</button>
              </form>';
  }

  private function badgeStatut(array $idee): string
  {
      if ((int) $idee['est_public'] === 1) {
          return '<span class="badge badge-public">Publique</span>';
      }
      if ((int) $idee['proposee'] === 1) {
          return '<span class="badge badge-attente">Proposition en attente</span>';
      }
      return '<span class="badge badge-prive">Privée</span>';
  }

  public function ideeCree(array $idees, array $contexte = []): void
  {
      $this->debutContenu();
      echo '<h1>Mes idées créées</h1>';
      if ($idees === []) {
          echo '<p>Vous n\'avez pas encore créé d\'idée.</p>';
      }
      foreach ($idees as $idee) {
          echo '<section class="carte-ligne">
                  <div>
                      <p><strong>' . e($idee['titre']) . '</strong> ' . $this->badgeStatut($idee) . '</p>
                      <p>' . e($idee['description']) . '</p>
                      <p class="discret">Thème : ' . e($idee['theme']) . '</p>
                  </div>
                  <div class="carte-actions">';
          if ((int) $idee['est_public'] === 0 && (int) $idee['proposee'] === 0) {
              echo $this->formulaireIdee('proposer', 'Proposer au public', (int) $idee['id_idee']);
          }
          echo '</div>
              </section>';
      }
      echo '<p><a href="index.php?module=idee&amp;route=formulaireAjout">Créer une nouvelle idée</a></p>';
      $this->afficherPage('Mes idées créées', $contexte);
  }

  public function afficherGestionIdees(array $idees, array $contexte = []): void
  {
      $this->debutContenu();
      echo '<h1>Gérer les idées</h1>
            <p>Idées publiques (' . count($idees) . '). Les idées privées ne sont pas affichées.</p>';
      if ($idees === []) {
          echo '<p>Aucune idée publique.</p>';
      }
      foreach ($idees as $idee) {
          echo '<section class="carte-ligne">
                  <div>
                      <p><strong>' . e($idee['titre']) . '</strong></p>
                      <p>' . e($idee['description']) . '</p>
                      <p class="discret">Thème : ' . e($idee['theme']) . ' · Créée par ' . e($idee['createur'] ?? 'compte supprimé') . '</p>
                  </div>
                  <div class="carte-actions">'
                  . $this->formulaireIdee('rendre_privee', 'Rendre privée', (int) $idee['id_idee'], '', 'Rendre cette idée privée ?')
                  . $this->formulaireIdee('supprimer', 'Supprimer', (int) $idee['id_idee'], 'danger', 'Supprimer définitivement cette idée ?')
                  . '</div>
              </section>';
      }
      $this->afficherPage('Gérer les idées', $contexte);
  }

  public function afficherPropositions(array $propositions, array $contexte = []): void
  {
      $this->debutContenu();
      echo '<h1>Propositions d\'idées</h1>
            <p>Idées privées que leur créateur propose de rendre publiques (' . count($propositions) . ').</p>';
      if ($propositions === []) {
          echo '<p>Aucune proposition en attente.</p>';
      }
      foreach ($propositions as $idee) {
          echo '<section class="carte-ligne">
                  <div>
                      <p><strong>' . e($idee['titre']) . '</strong></p>
                      <p>' . e($idee['description']) . '</p>
                      <p class="discret">Thème : ' . e($idee['theme']) . ' · Proposée par ' . e($idee['createur'] ?? 'compte supprimé') . ' le ' . e($idee['date_proposition']) . '</p>
                  </div>
                  <div class="carte-actions">'
                  . $this->formulaireIdee('accepter', 'Accepter', (int) $idee['id_idee'])
                  . $this->formulaireIdee('refuser', 'Refuser', (int) $idee['id_idee'], 'danger')
                  . '</div>
              </section>';
      }
      $this->afficherPage('Propositions d\'idées', $contexte);
  }

}

