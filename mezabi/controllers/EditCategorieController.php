<?php
namespace controllers;

use yasmf\HttpHelper;
use yasmf\View;
use services\MezabiService;


class EditCategorieController {

    private MezabiService $mezabiService;

    public function __construct(MezabiService $mezabiService)
    {
        $this->mezabiService = $mezabiService;
    }

    public function index($pdo) {
        $codeCategorie = HttpHelper::getParam('code_categorie');
        $designationCategorie = HttpHelper::getParam('categorie');
        $modeEdition = (bool)HttpHelper::getParam('edition');
        $message = null;
        
        $view = new View("/views/edit-categorie");

        if ($modeEdition) {
            $message = "Catégorie modifiée !";
            $searchStmt = $this->mezabiService->editCategorieAction($pdo, $codeCategorie, $designationCategorie);
            $view->setVar('searchStmt',$searchStmt);
        }
        
        $view->setVar('codeCategorie', $codeCategorie);
        $view->setVar('categorie', $designationCategorie);
        $view->setVar('message',$message);
        return $view;
        
    }

}