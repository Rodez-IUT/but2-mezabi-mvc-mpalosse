<?php
namespace services;

class MezabiService {

    public function homeAction($pdo) {
        try {
            $sql = "select code_categorie, designation
                from a_categories
                order by code_categorie";
            $searchStmt = $pdo->prepare($sql);
            $searchStmt->execute();
            return $searchStmt;
        } catch(PDOException $exception) {
            throw new PDOException($exception->getMessage(), (int)$exception->getCode());
        }
    }

    public function articleAction($pdo, $codeCategorie) {
        try {
            $sql = "select id_article, code_article, designation
                from articles
                where categorie = ?
                order by code_article";
            $searchStmt = $pdo->prepare($sql);
            $searchStmt->execute([$codeCategorie]);
            return $searchStmt;
        } catch(PDOException $exception) {
            throw new PDOException($exception->getMessage(), (int)$exception->getCode());
        }
    }

    public function editCategorieAction($pdo, $codeCategorie, $designationCategorie) {
        try {
            $sql = "update a_categories set designation = ? where code_categorie = ?";
            $searchStmt = $pdo->prepare($sql);
            $searchStmt->execute([$designationCategorie, $codeCategorie]);
            return $searchStmt;
        } catch(PDOException $exception) {
            throw new PDOException($exception->getMessage(), (int)$exception->getCode());
        }
    }
}