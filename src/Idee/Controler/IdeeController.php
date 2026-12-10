<?php
require_once __DIR__ . '/../Model/IdeeRepository.php';
require_once __DIR__ . '/../View/IdeeView.php';



class IdeeController
{
    public function __construct(private IdeeRepository $repository, private IdeeView $vue) {}

    public function afficher(){
        if (isset($_POST['theme'])){
            $this->repository->findByThemeAndTag($_POST['theme'],[]);
        }
        $this->vue->afficher($this->repository->getThemeTag(), $this->repository->pacourirTheme());
    }

    public function like() {

        if (isset($_POST['id'])) {

            $this->repository->liker($_POST['id']);

        }

        header('Location: index.php');
        exit;
    }

}