<?php

namespace Source\Controllers\Web;

use Source\Core\Controller;
use Source\Support\Email;

class Registration extends Controller
{

    public function __construct()
    {
        $theme_path = __DIR__ . "/../../../themes/" . CONF_VIEW_WEB . "/";
        parent::__construct($theme_path);
    }

    /**
     * Recebe e processa o formulário de contato
     *
     * @return void
     */
    public function sendContact(): void
    {
        // Validação de método POST
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode([
                'status' => 'error',
                'message' => 'Método não permitido'
            ]);
            return;
        }

        // Captura dos dados do formulário
        $data = filter_var_array($_POST, [
            'nome' => FILTER_SANITIZE_SPECIAL_CHARS,
            'email' => FILTER_VALIDATE_EMAIL,
            'telefone' => FILTER_SANITIZE_SPECIAL_CHARS,
            'mensagem' => FILTER_SANITIZE_SPECIAL_CHARS
        ]);

        // Validações
        if (empty($data['nome']) || strlen($data['nome']) < 3) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Por favor, informe seu nome completo'
            ]);
            return;
        }

        if (empty($data['email'])) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Por favor, informe um e-mail válido'
            ]);
            return;
        }

        if (empty($data['telefone']) || strlen($data['telefone']) < 10) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Por favor, informe um telefone válido'
            ]);
            return;
        }

        // Prepara o corpo do email usando View separada para templates compartilhados
        $emailView = new \Source\Core\View(__DIR__ . "/../../../shared/views/");
        $emailBody = $emailView->render("email/contact", [
            "nome" => $data['nome'],
            "email" => $data['email'],
            "telefone" => $data['telefone'],
            "mensagem" => $data['mensagem'] ?? 'Nenhuma mensagem adicional'
        ]);

        // Envia o email
        $mail = new Email();
        $emailSubject = "Novo Contato - " . $data['nome'];

        $sent = $mail->bootstrap(
            $emailSubject,
            $emailBody,
            "contato@beabadodindin.com.br",
            "Beabá do DinDin"
        )->send($data['email'], $data['nome']);

        if ($sent) {
            echo json_encode([
                'status' => 'success',
                'message' => 'Mensagem enviada com sucesso! Entraremos em contato em breve.'
            ]);
        } else {
            echo json_encode([
                'status' => 'error',
                'message' => 'Erro ao enviar mensagem. Tente novamente ou entre em contato pelo WhatsApp.'
            ]);
        }
    }
}
