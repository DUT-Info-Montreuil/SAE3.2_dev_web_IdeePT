<?php
require_once __DIR__ . '/../../Commun/BDD.php';
require_once __DIR__ . '/Idee.php';

class IdeeRepository extends BDD
{
    private $resulta;
    private $themeTag;

    public function __construct(){
        parent::__construct();
        $this->resulta = NULL;
        $this->themeTag = self::tagParTheme();
    }

    public function getThemeTag(){return $this->themeTag;}
    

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
            $requst->execute($param);
        }
        $this->resulta = $request->fetchall(PDO::FETCH_ASSOC);
    }

     public function pacourirTheme(int $nb){
        if ($this->resulta === NULL || empty($this->resulta)){
            $ligne = false;
        }else{
            $ligne = $this->resulta[$nb];
        }
        return $ligne === false ? null : Idee::ligne($ligne);
    }


    public function findById(int $id){
        $requeste =  self::$pdo->prepare('SELECT id_idee, titre, description From idee where id_idee = :id;');
        $requeste->execute(['id' => $id]);
        $ligne = $requeste->fetch(PDO::FETCH_ASSOC);
        return $ligne === false ? null : Idee::ligne($ligne);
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

        $request = self::$pdo->prepare('SELECT * FROM contenu INNER JOIN list WHERE id_compte = :idcompte AND libelle = "Like",:idIdee)'); //Faut mettre la requete pour ajouter à la liste des like de l'utilisiateur

        if ($request->execute(["idcompte" => $_SESSION["idCompte"], "idIdee"=>$idDeLidee]) == null ){ //si pas like
            $request = self::$pdo->prepare('INSERT INTO contenu VALUES (Select id_list From list where id_compte = :idcompte AND libelle = "Like",:idIdee)'); //Faut mettre la requete pour ajouter à la liste des like de l'utilisiateur
            $request->execute(["idcompte" => $_SESSION["idCompte"], "idIdee"=>$idDeLidee]);
        }else{ //si déjà like
            $request = self::$pdo->prepare('DELETE FROM contenu VALUES (Select id_list From list where id_compte = :idcompte AND libelle = "Like",:idIdee)'); //Faut mettre la requete pour ajouter à la liste des like de l'utilisiateur
            $request->execute(["idcompte" => $_SESSION["idCompte"], "idIdee"=>$idDeLidee]);
        }


        /*  rappel de la table list
        CREATE TABLE liste (
	    id_liste integer primary key autoincrement,
	    libelle varchar(50) not null,
	    id_compte integer,
	    constraint liste_id_compte_fk foreign key (id_compte) references compte(id_compte) ON DELETE CASCADE
        */


    }

}