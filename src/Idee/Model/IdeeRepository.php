<?php
require_once __DIR__ . '/../../Commun/BDD.php';
require_once __DIR__ . '/Idee.php';

class IdeeRepository extends BDD
{
    private $requete;
    private $themeTag;

    public function __construct(){
        parent::__construct();
        $this->requete = NULL;
        $this->themeTag = self::tagParTheme();
    }

    public function getThemeTag(){return $this->themeTag;}
    

    public function findByThemeAndTag(string $theme, array $tag)
    {
        if (empty($tag)){
            $this->requete = self::$pdo->prepare('SELECT idee.id_idee, titre, description From idee Join theme on idee.id_theme = theme.id_theme Where nom = :theme Order By random();');
            $this->requete->execute(['theme' => $theme]);
        } else{
            $placeholder = [];
            foreach ($tag as $i => $valeur){
                $placeholder[] = ':tag'.$i;
            }
            $list = implode(",",$placeholder) ;
            $this->requete = self::$pdo->prepare('SELECT idee.id_idee, titre, description From idee Join theme on idee.id_theme = theme.id_theme Join etiquette on idee.id_idee = etiquette.id_idee Where nom = :theme And id_tag in ('.$list.') Group by idee.id_idee Order By count(*) Desc, random();' );
            $param = ['theme' => $theme];
            foreach ($tag as $i => $valeur){
                $param['tag'.$i] = $valeur;
            }
            $this->requete->execute($param);
        }
    }

     public function pacourirTheme(){
        if ($this->requete === NULL){
            $ligne = false;
        }else{
            $ligne = $this->requete->fetch(PDO::FETCH_ASSOC);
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

}