<?php

namespace Source\Controllers\Admin;

use Source\Core\Cookie;
use Source\Models\System\School\ModelSchool;
use Source\Models\System\Support\ModelSupportTicket;

/**
 * Controlador administrativo para "tickets de suporte".
 *
 * CRUD completo + auxiliares para mensagens e alteração de status.
 * Todos os comentários e textos estão em português.
 */
class SupportTickets extends Admin
{
    /**
     * Construtor padrão: aplica proteções do painel Admin.
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Lista de tickets com filtros opcionais (?school_id, ?status, ?requester_role).
     *
     * @param array|null $data
     * @return void
     */
    public function list(?array $data): void
    {
        $data = filter_var_array($data ?? [], FILTER_SANITIZE_SPECIAL_CHARS);

        $schoolId = isset($data["school_id"]) ? filter_var($data["school_id"], FILTER_VALIDATE_INT) : null;
        $status = isset($data["status"]) ? trim((string)$data["status"]) : null;
        $requesterRole = isset($data["requester_role"]) ? trim((string)$data["requester_role"]) : null;

        $ticketModel = new ModelSupportTicket();

        // Construção dinâmica do WHERE
        $where = [];
        $bind = [];

        if ($schoolId) {
            $where[] = "school_id = :sid";
            $bind["sid"] = $schoolId;
        }
        if ($status && in_array($status, ModelSupportTicket::STATUSES, true)) {
            $where[] = "status = :st";
            $bind["st"] = $status;
        }
        if ($requesterRole && in_array($requesterRole, ModelSupportTicket::ROLES, true)) {
            $where[] = "requester_role = :rr";
            $bind["rr"] = $requesterRole;
        }

        $whereSql = $where ? implode(" AND ", $where) : "";
        $bindSql = http_build_query($bind, "", "&");


        $schools = (new ModelSchool())->find()->fetch(true);
        $schools_data = [];
        if(!empty($schools)) {
            foreach ($schools as $s) {
                $school_data = $s->data();

                $schools_data[] = $school_data;
            }
        }

        $tickets = $ticketModel->find($whereSql, $bindSql)
            ->order("id DESC")
            ->fetch(true);

        // Cabeçalho SEO e parâmetros para a view
        $params = [];
        $params["head"] = $this->seo->render(
            CONF_SITE_NAME . " - Tickets de Suporte",
            CONF_SITE_DESC,
            url(),
            theme("/assets/images/share.jpg", CONF_VIEW_APP)
        );

        $params["lgpd"] = Cookie::has($this->lgpd_key);
        $params["template"] = $this->template;
        $params["permissions"] = $this->permission;
        $params["user"] = $this->user;
        $params["tickets"] = $tickets ?? [];
        $params["schools"] = $schools_data ?? [];
        $params["filters"] = [
            "school_id" => $schoolId,
            "status" => $status,
            "requester_role" => $requesterRole
        ];
        $params["page"] = "support_tickets";
        $params["app"] = "support_tickets/list";
        $params["message"] = flash();

        echo $this->view->render("support_tickets", $params);
    }

    /**
     * Carrega um ticket específico por ID.
     *
     * @param array $data
     * @return void
     */
    public function load(array $data): void
    {
        $data = filter_var_array($data, FILTER_SANITIZE_SPECIAL_CHARS);

        $ticketId = filter_var($data["id"] ?? null, FILTER_VALIDATE_INT);
        $ticket = (new ModelSupportTicket())->findById($ticketId);

        if (!$ticket) {
            echo json_encode(["error" => "Ticket inválido"]);
            return;
        }

        $ticketData = $ticket->data();
        $ticketData->updated_at = date_fmt_br($ticketData->updated_at);
        $ticketData->messages = $ticket->messagesArray() ?? [];

        unset($ticketData->created_at);
        
        echo json_encode(["success" => true, "ticket" => $ticketData]);
    }

    /**
     * Cria um novo ticket de suporte.
     * Espera: school_id, requester_role, status (opcional),
     * messages (JSON ou array) OU message_text + message_meta.
     *
     * @param array $data
     * @return void
     */
    public function create(array $data): void
    {
        $messagesRaw = $data["messages"] ?? null;
        $initialText = $data["message_text"] ?? null;
        $initialMeta = $data["message_meta"] ?? null;

        unset($data["messages"], $data["message_text"], $data["message_meta"]);
        $data = filter_var_array($data, FILTER_SANITIZE_SPECIAL_CHARS);

        if (!parent::csrfValidate($data)) {
            exit();
        }

        $messages = $this->parseMessagesToArray($messagesRaw);

        if (empty($messages) && is_string($initialText) && trim($initialText) !== "") {
            $metaArr = $this->parseMaybeJsonArray($initialMeta);
            $messages[] = [
                "author_role" => (string)($data["requester_role"] ?? ""),
                "text" => trim((string)$initialText),
                "meta" => $metaArr,
                "created_at" => gmdate("c")
            ];
        }

        $payload = [
            "school_id" => (int)($data["school_id"] ?? 0),
            "requester_role" => (string)($data["requester_role"] ?? ""),
            "status" => (string)($data["status"] ?? ModelSupportTicket::DEFAULT_STATUS),
            "messages" => $messages
        ];

        $validation = ModelSupportTicket::validateData($payload);
        if ($validation) {
            echo json_encode(["error" => $validation]);
            return;
        }

        $ticket = (new ModelSupportTicket())->bootstrap(
            $payload["school_id"],
            $this->user->id,
            $payload["requester_role"],
            $payload["messages"],
            $payload["status"]
        );

        if (!$ticket || !$ticket->save()) {
            echo json_encode(["error" => ($ticket ? $ticket->message()->getText() : "Falha ao criar ticket")]);
            return;
        }

        $this->message->success("Ticket criado com sucesso")->flash();
        echo json_encode(["success" => true, "id" => $ticket->id]);
    }

    /**
     * Edita um ticket existente.
     *
     * @param array $data
     * @return void
     */
    public function edit(array $data): void
    {
        $messagesRaw = $data["messages"] ?? null;
        unset($data["messages"]);

        $data = filter_var_array($data, FILTER_SANITIZE_SPECIAL_CHARS);

        if (!parent::csrfValidate($data)) {
            exit();
        }

        $ticketId = filter_var($data["id"] ?? null, FILTER_VALIDATE_INT);
        $ticket = (new ModelSupportTicket())->findById($ticketId);
        if (!$ticket) {
            echo json_encode(["error" => "Ticket não encontrado"]);
            return;
        }

        $messages = $this->parseMessagesToArray($messagesRaw);
        if (empty($messages)) {
            $messages = $ticket->messagesArray() ?? [];
        }

        $payload = [
            "school_id" => (int)($data["school_id"] ?? $ticket->school_id),
            "requester_role" => (string)($data["requester_role"] ?? $ticket->requester_role),
            "status" => (string)($data["status"] ?? $ticket->status),
            "messages" => $messages
        ];

        $validation = ModelSupportTicket::validateData($payload);
        if ($validation) {
            echo json_encode(["error" => $validation]);
            return;
        }

        $ticket->school_id = $payload["school_id"];
        $ticket->requester_role = $payload["requester_role"];
        $ticket->status = $payload["status"];
        $ticket->messages = $messages;

        if (!$ticket->save()) {
            echo json_encode(["error" => $ticket->message()->getText()]);
            return;
        }

        $this->message->success("Ticket atualizado com sucesso")->flash();
        echo json_encode(["success" => true]);
    }

    /**
     * Acrescenta uma nova mensagem em um ticket.
     * Espera: id, author_role, text, meta (opcional).
     *
     * @param array $data
     * @return void
     */
    public function addMessage(array $data): void
    {
        $rawMeta = $data["meta"] ?? null;
        unset($data["meta"]);

        $data = filter_var_array($data, FILTER_SANITIZE_SPECIAL_CHARS);

        // if (!parent::csrfValidate($data)) {
        //     exit();
        // }

        $ticketId = filter_var($data["id"] ?? null, FILTER_VALIDATE_INT);
        $authorRole = (string)$this->user->role;
        $text = (string)($data["text"] ?? "");

        if(empty($rawMeta)) {
            $rawMeta = [
                "user_id" => $this->user->id,
                "user_name" => $this->user->name
            ]; 
        }

        $ticket = (new ModelSupportTicket())->findById($ticketId);
        if (!$ticket) {
            echo json_encode(["error" => "Ticket não encontrado"]);
            return;
        }

        $metaArr = $this->parseMaybeJsonArray($rawMeta);

        if (!$ticket->addMessage($authorRole, $text, $metaArr)) {
            echo json_encode(["error" => $ticket->message()->getText()]);
            return;
        }

        if (!$ticket->save()) {
            echo json_encode(["error" => $ticket->message()->getText()]);
            return;
        }

        echo json_encode(["success" => true, "messages" => $ticket->messagesArray()]);
    }

    /**
     * Altera o status de um ticket.
     * Espera: id, status (open|pending|closed).
     *
     * @param array $data
     * @return void
     */
    public function setStatus(array $data): void
    {
        $data = filter_var_array($data, FILTER_SANITIZE_SPECIAL_CHARS);

        // if (!parent::csrfValidate($data)) {
        //     exit();
        // }

        $ticketId = filter_var($data["id"] ?? null, FILTER_VALIDATE_INT);
        $status = (string)($data["status"] ?? "");

        if (!in_array($status, ModelSupportTicket::STATUSES, true)) {
            echo json_encode(["error" => "Status inválido"]);
            return;
        }

        $ticket = (new ModelSupportTicket())->findById($ticketId);
        if (!$ticket) {
            echo json_encode(["error" => "Ticket não encontrado"]);
            return;
        }

        $ticket->status = $status;

        if (!$ticket->save()) {
            echo json_encode(["error" => $ticket->message()->getText()]);
            return;
        }

        echo json_encode(["success" => true]);
    }

    /**
     * Exclui um ticket por ID.
     *
     * @param array $data
     * @return void
     */
    public function delete(array $data): void
    {
        $data = filter_var_array($data, FILTER_SANITIZE_SPECIAL_CHARS);

        $ticketId = filter_var($data["id"] ?? null, FILTER_VALIDATE_INT);
        $ticket = (new ModelSupportTicket())->findById($ticketId);

        if (!$ticket) {
            echo json_encode(["error" => "Ticket não encontrado"]);
            return;
        }

        if (!$ticket->destroy()) {
            echo json_encode(["error" => "Falha ao excluir ticket"]);
            return;
        }

        $this->message->success("Ticket excluído com sucesso")->flash();
        echo json_encode(["success" => true]);
    }

    /**
     * Converte o campo messages (string/array) para array normalizado.
     *
     * @param mixed $raw
     * @return array
     */
    private function parseMessagesToArray($raw): array
    {
        if (is_array($raw)) {
            return $raw;
        }

        $str = (string)($raw ?? "");
        if ($str === "") {
            return [];
        }

        $str = html_entity_decode($str, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8");
        $str = trim($str);

        if (
            (strlen($str) >= 2) &&
            (
                ($str[0] === '"' && substr($str, -1) === '"') ||
                ($str[0] === "'" && substr($str, -1) === "'")
            )
        ) {
            $str = substr($str, 1, -1);
        }

        $decoded = json_decode($str, true);
        return is_array($decoded) ? $decoded : [];
    }

    /**
     * Tenta converter um valor para array JSON; retorna [] se inválido.
     *
     * @param mixed $raw
     * @return array
     */
    private function parseMaybeJsonArray($raw): array
    {
        if (is_array($raw)) {
            return $raw;
        }
        if (!is_string($raw) || trim($raw) === "") {
            return [];
        }
        $decoded = json_decode($raw, true);
        return is_array($decoded) ? $decoded : [];
    }
}

