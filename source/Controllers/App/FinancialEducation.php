<?php

namespace Source\Controllers\App;

class FinancialEducation extends App
{
    public function __construct()
    {
        parent::__construct();
    }

    public function index()
    {
        try {
            echo $this->view->render("financial-education", [
                "head" => "",
                "user" => $this->user,
                "student" => $this->student,
                "guardian" => $this->guardian,
                "student" => $this->student,
            ]);
        } catch (\Exception $e) {
            error_log("[FinancialEducation] Erro: " . $e->getMessage());

            if (defined('CONF_DEBUG') && CONF_DEBUG) {
                echo "<pre style='color: red; font-family: monospace; padding: 20px;'>";
                echo "ERRO NA PÁGINA DE EDUCAÇÃO FINANCEIRA:\\n\\n";
                echo $e->getMessage() . "\\n";
                echo "Arquivo: " . $e->getFile() . " (linha " . $e->getLine() . ")\\n\\n";
                echo $e->getTraceAsString();
                echo "</pre>";
                exit();
            }

            $this->message->error("Erro ao carregar página de educação financeira.")->flash();
            redirect("/app/");
            exit();
        }
    }
}
