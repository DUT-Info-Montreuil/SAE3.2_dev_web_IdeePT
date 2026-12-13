<?php
require_once __DIR__ . '/../Model/IdeeRepository.php';
require_once __DIR__ . '/../View/IdeeView.php';



class IdeeController
{
    public function __construct(private IdeeRepository $repository, private IdeeView $vue) {}

    public function afficherRecherche(){
        $emplacement = isset($_GET['emplacement'])? $_GET['emplacement'] : 0;
        if (isset($_POST['theme'])){
            $this->repository->findByThemeAndTag($_POST['theme'],[]);
        }
        $this->vue->afficherRecherche($this->repository->getThemeTag(), $this->repository->pacourirTheme($emplacement), $emplacement);
    }



    public function detaille(){
        if (isset($_POST['id'])){
            $this->vue->ficheDetailleIdee($this->repository->findById($_POST['id']), []);
        }
        else{
            echo 'idée non trouver';
        }
    }
    public function like() {

        if (isset($_POST['id'])) {

            $this->repository->liker($_POST['id']);

        }
    }

}