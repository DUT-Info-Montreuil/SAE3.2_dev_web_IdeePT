<?php
require_once __DIR__ . '/../Model/IdeeRepository.php';
require_once __DIR__ . '/../View/IdeeView.php';



class IdeeController
{
    public function __construct(private IdeeRepository $repository, private IdeeView $vue) {}

    public function afficherRecherche(){
        if (isset($_POST['theme'])){
            $this->repository->findByThemeAndTag($_POST['theme'],[]);
        }
        $this->vue->afficherRecherche($this->repository->getThemeTag(), $this->repository->pacourirTheme());
    }

    public function detaille(){
        $this->vue->ficheDetailleIdee($this->repository->findById(1), []);
    }
}