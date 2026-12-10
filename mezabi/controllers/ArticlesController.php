<?php
namespace controllers;

use yasmf\HttpHelper;
use yasmf\View;
use services\MezabiService;

class ArticlesController {

    private MezabiService $mezabiService;

    public function __construct(MezabiService $mezabiService)
    {
        $this->mezabiService = $mezabiService;
    }


    public function index($pdo) {
        try {
            $codeCategorie = HttpHelper::getParam("code_categorie");
            $designationCategorie = HttpHelper::getParam("categorie");
            $searchStmt = $this->mezabiService->articleAction($pdo, $codeCategorie);
            $view = new View("/views/all_articles");
            $view->setVar('searchStmt',$searchStmt);
            $view->setVar('categorie', $designationCategorie);
            return $view;
        } catch(PDOException $exception) {
            throw new PDOException($exception->getMessage(), (int)$exception->getCode());
        }
    }

}


