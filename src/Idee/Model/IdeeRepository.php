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

    public function verifSiLiker(int $id_idee)
    {
        $request = self::$pdo->prepare('SELECT * FROM liste INNER JOIN contenu using(id_liste) WHERE :idCompte = id_compte AND id_idee = :id_idee ');
        $request->execute([
            'idCompte' => $_SESSION['id_compte'],
            'id_idee' => $id_idee
        ]);
        $resulta = $request->fetchAll(PDO::FETCH_ASSOC);
        return Empty($resulta);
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

     public function pacourirTheme(int $nb){
        
        if (!isset($_SESSION['resultaIdee']) || empty($_SESSION['resultaIdee'])){
            var_dump($_SESSION['resultaIdee']);
            $ligne = false;
        }else{
            $ligne = $_SESSION['resultaIdee'][$nb];
        }
        return $ligne === false ? null : Idee::ligne($ligne,$this->verifSiLiker($ligne['id_idee']));
    }


    public function findById(int $id){
        $requeste =  self::$pdo->prepare('SELECT id_idee, titre, description From idee where id_idee = :id;');
        $requeste->execute(['id' => $id]);
        $ligne = $requeste->fetch(PDO::FETCH_ASSOC);
        return $ligne === false ? null : Idee::ligne($ligne,$this->verifSiLiker($id));
    }
    

   
    private static function tagParTheme(){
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


    public static function liker($idDeLidee){ // faut voir si y'a un moyen de le recup hors parametre


        if(isset($_SESSION["id_compte"])){

            $request = self::$pdo->prepare('SELECT liste.id_liste FROM contenu INNER JOIN liste WHERE id_compte = :idcompte AND libelle = :libelle AND id_idee =:id_idee '); //Faut mettre la requete pour ajouter à la liste des like de l'utilisiateur
            $request->execute(["idcompte" => $_SESSION["id_compte"], "libelle"=>"Like", "id_idee"=>$idDeLidee]);
            $estCeLike = $request->fetchAll(PDO::FETCH_ASSOC);

            $request = self::$pdo->prepare('SELECT liste.id_liste FROM liste WHERE id_compte = :idcompte AND libelle = :libelle '); //Faut mettre la requete pour ajouter à la liste des like de l'utilisiateur
            $request->execute(["idcompte" => $_SESSION["id_compte"], "libelle"=>"Like"]);
            $id_liste_like = $request->fetch(PDO::FETCH_ASSOC);

            var_dump($estCeLike);
            var_dump($id_liste_like);

            if(!$id_liste_like){
                $request = self::$pdo->prepare(
                    'INSERT INTO liste (libelle,id_compte) VALUES (:libelle,:id_compte)'
                );
                $request->execute(["libelle"=>"Like","id_compte" => $_SESSION["id_compte"]]);

                $request = self::$pdo->prepare('SELECT liste.id_liste FROM liste WHERE id_compte = :idcompte AND libelle = :libelle '); //Faut mettre la requete pour ajouter à la liste des like de l'utilisiateur
                $request->execute(["idcompte" => $_SESSION["id_compte"], "libelle"=>"Like"]);
                $id_liste_like = $request->fetch(PDO::FETCH_ASSOC);
            }

            var_dump(empty($estCeLike));
            var_dump($estCeLike);
            if (empty($estCeLike)){ //si pas like

                $request = self::$pdo->prepare(
                    'INSERT INTO contenu (id_liste,id_idee) VALUES (:$id_liste_like,:id_idee)'
                );

                $request->execute([
                    '$id_liste_like' => $id_liste_like['id_liste'],
                    'id_idee' => $idDeLidee
                ]);

                error_log("ça reussi à like !");

            }else{ //si déjà like il faut enlevé le like

                $request = self::$pdo->prepare('DELETE FROM contenu WHERE id_liste = :id_liste_like AND id_idee = :id_idee '); //Faut mettre la requete pour ajouter à la liste des like de l'utilisiateur
                $request->execute([
                    'id_liste_like' => $id_liste_like['id_liste'],
                    'id_idee' => $idDeLidee
                ]);
                error_log("ça enleve like !");

            }
        }else{ // faut envoyé l'utilisateur se connecter

        }
    }



        /*  rappel de la table list
        CREATE TABLE liste (
	    id_liste integer primary key autoincrement,
	    libelle varchar(50) not null,
	    id_compte integer,
	    constraint liste_id_compte_fk foreign key (id_compte) references compte(id_compte) ON DELETE CASCADE
        */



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
            $idees[] = Idee::ligne($ligne,$this->verifSiLiker($ligne['id_idee']));
            $ligne = $requeste->fetch(PDO::FETCH_ASSOC);
        }
        return $idees;
    }

}