<?php
namespace controllers;

use yasmf\View;
use services\MezabiService;

class HomeController {

    private MezabiService $mezabiService;

    public function __construct(MezabiService $mezabiService)
    {
        $this->mezabiService = $mezabiService;
    }

    public function index($pdo) {
        try {
            $searchStmt = $this->mezabiService->homeAction($pdo);
            $view = new View("/views/all_categories");
            $view->setVar('searchStmt',$searchStmt);
            return $view;
        } catch(PDOException $exception) {
            throw new PDOException($exception->getMessage(), (int)$exception->getCode());
        }
    }

}


