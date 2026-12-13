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

     public function pacourirTheme(int $nb){
        
        if (!isset($_SESSION['resultaIdee']) || empty($_SESSION['resultaIdee'])){
            var_dump($_SESSION['resultaIdee']);
            $ligne = false;
        }else{
            $ligne = $_SESSION['resultaIdee'][$nb];
        }
        return $ligne === false ? null : Idee::ligne($ligne);
    }


    public function findById(int $id){
        $request =  self::$pdo->prepare('SELECT id_idee, titre, description From idee where id_idee = :id;');
        $request->execute(['id' => $id]);
        $ligne = $request->fetch(PDO::FETCH_ASSOC);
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

    public function ajout(String $titre, String $descr,  int $createur, int $theme){
         $request = self::$pdo->prepare('INSERT INTO Idee(titre, description, createur, id_theme) VALUES (:titre, :descr, :createur, :theme); ');
         $request->execute(['titre'=>$titre,'descr'=>$descr,'createur'=>$createur,'theme'=>$theme]);
    }

}