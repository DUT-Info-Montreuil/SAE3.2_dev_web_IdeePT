<?php
require_once __DIR__ . '/../../Commun/BDD.php';
require_once __DIR__ . '/Idee.php';

class IdeeRepository extends BDD
{
    private $themeTag;

    public function __construct(){
        parent::__construct();
        $this->themeTag = self::tagParTheme();
    }

    public function getThemeTag(){return $this->themeTag;}

    public function findIdTheme(String $nomTheme){
        $request = self::$pdo->prepare('SELECT id_theme FROM theme WHERE nom = :nomTheme;');
        $request->execute(['nomTheme' => $nomTheme]);
        $result = $request->fetch(PDO::FETCH_ASSOC);
        return $result === false ? null : $result['id_theme']; 
    }
    

    public function findByThemeAndTag(string $theme, array $tag)
    {
        if (empty($tag)){
            $request = self::$pdo->prepare('SELECT idee.id_idee, idee.titre, description From idee Join theme on idee.id_theme = theme.id_theme Where theme.nom = :theme Order By random();');
            $request->execute(['theme' => $theme]);
        } else{
            $placeholder = [];
            foreach ($tag as $i => $valeur){
                $placeholder[] = ':tag'.$i;
            }
            $list = implode(",",$placeholder) ;
            $request = self::$pdo->prepare('SELECT idee.id_idee, titre, description From idee Join theme on idee.id_theme = theme.id_theme Join etiquette on idee.id_idee = etiquette.id_idee Where nom = :theme And id_tag in ('.$list.') Group by idee.id_idee Order By count(*) Desc, random();' );
            $param = ['theme' => $theme];
            foreach ($tag as $i => $valeur){
                $param['tag'.$i] = $valeur;
            }
            $request->execute($param);
        }
        $_SESSION['resultaIdee'] = $request->fetchall(PDO::FETCH_ASSOC);
    }

     public function pacourirTheme(){

        $listeDesIdees = null;
        if (!isset($_SESSION['resultaIdee']) || empty($_SESSION['resultaIdee'])){
            $ligne = false;
        }else{
            $nbAParcourir = count($_SESSION['resultaIdee']);
            for ($index = 0; $index < $nbAParcourir; $index++) {
                $ligne = $_SESSION['resultaIdee'][$index];
                if ($ligne !== false && isset($ligne['id_idee'])) {
                    $listeDesIdees[] = Idee::ligne(
                        $ligne,
                        $this->likeOudisLike($ligne['id_idee']),
                        $this->pressentDansListe($ligne['id_idee'], "Favori")
                    );
                }
            }
        }
        return empty($listeDesIdees) ? null : $listeDesIdees;
    }


    public function findById(int $id){
        $requeste =  self::$pdo->prepare('SELECT id_idee, titre, description From idee where id_idee = :id;');
        $requeste->execute(['id' => $id]);
        $ligne = $requeste->fetch(PDO::FETCH_ASSOC);
        return $ligne === false ? null : Idee::ligne($ligne,$this->likeOudisLike($id),$this->pressentDansListe($id, "Favori"));
    }

    public function likeOudisLike(int $idIdee){
        if ($this->pressentDansListe($idIdee, "Like")) {
            return 1;
        } elseif ($this->pressentDansListe($idIdee, "Dislike")) {
            return -1;
        }
        return 0;
    }

   
    private function tagParTheme(){
        $themetag = [];
        $request = self::$pdo->prepare('SELECT nom, libelle From theme Natural Join caracteristique Natural Join tag');
        $request->execute();
        $ligne = $request->fetch(PDO::FETCH_ASSOC);
        while ($ligne !== false){
            $themetag[$ligne['nom']][] = $ligne['libelle'];
            $ligne = $request->fetch(PDO::FETCH_ASSOC);
        }
        return $themetag;
    }


    public function pressentDansListe(int $idDeLidee, String $liste){
        if (!isset($_SESSION["id_compte"])) {
            return false;
        }
        $request = self::$pdo->prepare('SELECT liste.id_liste FROM contenu INNER JOIN liste ON contenu.id_liste = liste.id_liste WHERE id_compte = :idcompte AND libelle = :libelle AND id_idee =:id_idee '); //Faut mettre la requete pour ajouter à la liste des like de l'utilisiateur
        $request->execute(["idcompte" => $_SESSION["id_compte"], "libelle"=>$liste, "id_idee"=>$idDeLidee]);
        $dedant = $request->fetchAll(PDO::FETCH_ASSOC);
        return !empty($dedant);
    }


    public function ajouterDansListe(int $idDeLidee, String $liste){ // faut voir si y'a un moyen de le recup hors parametre
        
        $dejaDedant = $this->pressentDansListe($idDeLidee, $liste);
        $request = self::$pdo->prepare('SELECT liste.id_liste FROM liste WHERE id_compte = :idcompte AND libelle = :libelle '); //Faut mettre la requete pour ajouter à la liste des like de l'utilisiateur
        $request->execute(["idcompte" => $_SESSION["id_compte"], "libelle"=>$liste]);
        $id_liste= $request->fetch(PDO::FETCH_ASSOC);


        if(!$id_liste){
            $request = self::$pdo->prepare(
                'INSERT INTO liste (libelle,id_compte) VALUES (:libelle,:id_compte)'
            );
            $request->execute(["libelle"=>$liste,"id_compte" => $_SESSION["id_compte"]]);

            $request = self::$pdo->prepare('SELECT liste.id_liste FROM liste WHERE id_compte = :idcompte AND libelle = :libelle '); //Faut mettre la requete pour ajouter à la liste des like de l'utilisiateur
            $request->execute(["idcompte" => $_SESSION["id_compte"], "libelle"=>$liste]);
            $id_liste = $request->fetch(PDO::FETCH_ASSOC);

        }

        if (!$dejaDedant){ //si pas like
            $request = self::$pdo->prepare(
                'INSERT INTO contenu (id_liste,id_idee) VALUES (:id_liste,:id_idee)'
            );

            $request->execute([
                'id_liste' => $id_liste['id_liste'],
                'id_idee' => $idDeLidee
            ]);


        }else{ //si déjà like il faut enlevé le like

                $request = self::$pdo->prepare('DELETE FROM contenu WHERE id_liste = :id_liste AND id_idee = :id_idee '); //Faut mettre la requete pour ajouter à la liste des like de l'utilisiateur
                $request->execute([
                    'id_liste' => $id_liste['id_liste'],
                    'id_idee' => $idDeLidee
                ]);
               

        }
    }
    

    public function ajout(String $titre, String $descr,  int $createur, int $theme){
         $request = self::$pdo->prepare('INSERT INTO Idee(titre, description, createur, id_theme) VALUES (:titre, :descr, :createur, :theme); ');
         $request->execute(['titre'=>$titre,'descr'=>$descr,'createur'=>$createur,'theme'=>$theme]);
    }

    public function findByCreateur(int $createur){
        $idees = [];
        $requeste =  self::$pdo->prepare('SELECT id_idee, titre, description From idee where createur = :createur;');
        $requeste->execute(['createur' => $createur]);
        $ligne = $requeste->fetch(PDO::FETCH_ASSOC);
        while($ligne != false){
            $idees[] = Idee::ligne($ligne,$this->likeOudisLike($ligne['id_idee']),$this->pressentDansListe($ligne['id_idee'], "Favori"));
            $ligne = $requeste->fetch(PDO::FETCH_ASSOC);
        }
        return $idees;
    }

}