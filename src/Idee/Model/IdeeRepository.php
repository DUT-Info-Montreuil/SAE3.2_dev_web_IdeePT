<?php
require_once __DIR__ . '/../../Commun/BDD.php';
require_once __DIR__ . '/Idee.php';
require_once __DIR__ . '/../../Liste/Model/ListeRepository.php';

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
            $request = self::$pdo->prepare('SELECT idee.id_idee, idee.titre, description From idee Join theme on idee.id_theme = theme.id_theme Where theme.nom = :theme and (idee.est_public = 1 or idee.createur = :moi) Order By random();');
            $request->execute(['theme' => $theme, 'moi' => (int) ($_SESSION['id_compte'] ?? 0)]);
        } else{
            $placeholder = [];
            foreach ($tag as $i => $valeur){
                $placeholder[] = ':tag'.$i;
            }
            $list = implode(",",$placeholder) ;
            $request = self::$pdo->prepare('SELECT idee.id_idee, titre, description From idee Join theme on idee.id_theme = theme.id_theme Join etiquette on idee.id_idee = etiquette.id_idee Where nom = :theme and (idee.est_public = 1 or idee.createur = :moi) And id_tag in ('.$list.') Group by idee.id_idee Order By count(*) Desc, random();' );
            $param = ['theme' => $theme, 'moi' => (int) ($_SESSION['id_compte'] ?? 0)];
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
        $requeste =  self::$pdo->prepare('SELECT id_idee, titre, description From idee where id_idee = :id and (est_public = 1 or createur = :moi);');
        $requeste->execute(['id' => $id, 'moi' => (int) ($_SESSION['id_compte'] ?? 0)]);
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

  
    private function sqlEstProposee(string $i = 'i'): string
    {
        return 'EXISTS (select 1 from contenu pc inner join liste using(id_liste) inner join compte using(id_compte) where id_idee = ' . $i . '.id_idee and libelle = \'' . ListeRepository::LISTE_PROPOSITIONS . '\' COLLATE NOCASE and id_role = 1)';
    }
    
    public function ideesDuCreateur(int $idCompte): array
    {
        $request = self::$pdo->prepare(
            'SELECT i.id_idee, i.titre, i.description, i.est_public, t.nom AS theme,' . $this->sqlEstProposee('i') . ' AS proposee
             from idee i inner join theme t ON t.id_theme = i.id_theme where i.createur = :createur order by i.id_idee DESC'
        );
        $request->execute(['createur' => $idCompte]);
        return $request->fetchAll(PDO::FETCH_ASSOC);
    }

    public function estCreateur(int $idIdee, int $idCompte): ?array
    {
        $request = self::$pdo->prepare('SELECT id_idee, titre, est_public FROM idee WHERE id_idee = :id AND createur = :createur');
        $request->execute(['id' => $idIdee, 'createur' => $idCompte]);
        $ligne = $request->fetch(PDO::FETCH_ASSOC);
        return $ligne === false ? null : $ligne;
    }

    public function proposer(int $idIdee): int
    {
        $listes = new ListeRepository();
        $admins = self::$pdo->query('SELECT id_compte FROM compte WHERE id_role = 1')->fetchAll(PDO::FETCH_COLUMN);
        foreach ($admins as $idAdmin) {
            $idListe = $listes->creerListePropositions((int) $idAdmin);
            $request = self::$pdo->prepare('INSERT OR IGNORE INTO contenu (id_liste, id_idee) VALUES (:liste, :idee)');
            $request->execute(['liste' => $idListe, 'idee' => $idIdee]);
        }
        return count($admins);
    }

    public function ideeExiste(int $idIdee): ?array
    {
        $request = self::$pdo->prepare('SELECT id_idee, titre, est_public FROM idee WHERE id_idee = :id');
        $request->execute(['id' => $idIdee]);
        $ligne = $request->fetch(PDO::FETCH_ASSOC);
        return $ligne === false ? null : $ligne;
    }

    public function ideesPubliques(): array
    {
        $request = self::$pdo->query(
            'SELECT i.id_idee, i.titre, i.description, t.nom AS theme, c.pseudo AS createur
             FROM idee i
             JOIN theme t ON t.id_theme = i.id_theme
             LEFT JOIN compte c ON c.id_compte = i.createur
             WHERE i.est_public = 1
             ORDER BY i.id_idee DESC'
        );
        return $request->fetchAll(PDO::FETCH_ASSOC);
    }


    public function propositions(): array
    {
        $request = self::$pdo->query(
            'SELECT i.id_idee, i.titre, i.description, t.nom AS theme, c.pseudo AS createur,
                    (SELECT MIN(pc.date_ajout) FROM contenu pc
                       JOIN liste pl ON pl.id_liste = pc.id_liste
                      WHERE pc.id_idee = i.id_idee AND pl.libelle = \'' . ListeRepository::LISTE_PROPOSITIONS . '\' COLLATE NOCASE) AS date_proposition
             FROM idee i
             JOIN theme t ON t.id_theme = i.id_theme
             LEFT JOIN compte c ON c.id_compte = i.createur
             WHERE i.est_public = 0 AND ' . $this->sqlEstProposee('i') . '
             ORDER BY date_proposition ASC'
        );
        return $request->fetchAll(PDO::FETCH_ASSOC);
    }

    public function estProposee(int $idIdee): bool
    {
        $request = self::$pdo->prepare(
            'SELECT COUNT(*) FROM idee i WHERE i.id_idee = :id AND i.est_public = 0 AND ' . $this->sqlEstProposee('i')
        );
        $request->execute(['id' => $idIdee]);
        return (int) $request->fetchColumn() > 0;
    }

    public function accepterProposition(int $idIdee): void
    {
        $request = self::$pdo->prepare('UPDATE idee SET est_public = 1 WHERE id_idee = :id');
        $request->execute(['id' => $idIdee]);
        $this->retirerDesPropositions($idIdee);
    }


    private function retirerDesPropositions(int $idIdee): void
    {
        $request = self::$pdo->prepare(
            'DELETE FROM contenu
             WHERE id_idee = :id
               AND id_liste IN (SELECT l.id_liste FROM liste l
                                JOIN compte a ON a.id_compte = l.id_compte
                                WHERE l.libelle = :libelle COLLATE NOCASE AND a.id_role = 1)'
        );
        $request->execute(['id' => $idIdee, 'libelle' => ListeRepository::LISTE_PROPOSITIONS]);
    }


    public function refuserProposition(int $idIdee): void
    {
        $this->retirerDesPropositions($idIdee);
    }

    public function rendrePrivee(int $idIdee): void
    {
        $request = self::$pdo->prepare('UPDATE idee SET est_public = 0 WHERE id_idee = :id');
        $request->execute(['id' => $idIdee]);
    }

 
    public function supprimerIdee(int $idIdee): void
    {
        foreach (['contenu', 'signalement', 'avis', 'etiquette', 'partage', 'idee'] as $table) {
            $request = self::$pdo->prepare('DELETE FROM ' . $table . ' WHERE id_idee = :id');
            $request->execute(['id' => $idIdee]);
        }
    }
}