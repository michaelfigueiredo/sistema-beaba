<?php

namespace Source\Controllers\Company;

use Source\Core\Cookie;
use Source\Models\System\Support\ModelSupportTicket;
use Source\Models\System\User\ModelUser;

/**
 * Class SupportTickets
 *
 * Gerencia tickets de suporte no painel da escola.
 * Regras de acesso:
 *  - Admin: vê todos os tickets
 *  - Gestor: tickets da sua escola
 *  - Responsável: tickets que ele criou
 */
class SupportTickets extends Company
{
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Lista de tickets (com filtros por status)
     *
     * @param array|null $data
     * @return void
     */
    public function list(?array $data): void
    {
        $data = filter_var_array($data ?? [], FILTER_SANITIZE_SPECIAL_CHARS);

        // Filtro de status (query string)
        $filterStatus = $data["status"] ?? null;

        // Buscar tickets conforme role do usuário
        /** @var ModelSupportTicket $model */
        $model = new ModelSupportTicket();

        if ($this->user->role === ModelUser::$ROLE_ADMIN) {
            // Admin vê todos
            $query = "1 = 1";
            $params = "";
        } else {
            // Gestor e Responsável veem apenas da escola logada
            $query = "school_id = :sid";
            $params = "sid={$this->school->id}";

            // Responsável vê apenas os próprios tickets
            if ($this->user->role === ModelUser::$ROLE_RESPONSAVEL) {
                $query .= " AND requester_role = :role";
                $params .= "&role=" . ModelUser::$ROLE_RESPONSAVEL;
            }
        }

        // Aplicar filtro de status se informado
        if ($filterStatus && in_array($filterStatus, ModelSupportTicket::STATUSES, true)) {
            $query .= " AND status = :status";
            $params .= "&status={$filterStatus}";
        }

        $tickets = $model->find($query, $params)
            ->order("created_at DESC")
            ->fetch(true);


        $tickets_data = [];
        if(!empty($tickets)){
            foreach ($tickets as $ticket){
                $ticket_data = $ticket->data();
                $ticket_data->user = (new ModelUser())->findById((int)$ticket_data->user_id)->name;
                $tickets_data[] = $ticket_data;
            }
        }

        // Preparar dados para view
        $params = [];
        $params["head"] = $this->seo->render(
            CONF_SITE_NAME . " - Chamados de Suporte",
            CONF_SITE_DESC,
            url(),
            theme("/assets/images/share.jpg", CONF_VIEW_APP),
        );

        $params["lgpd"] = Cookie::has($this->lgpd_key);
        $params["template"] = $this->template;
        $params["permissions"] = $this->permission;
        $params["user"] = $this->user;
        $params["tickets"] = $tickets_data;
        $params["statuses"] = ModelSupportTicket::STATUSES;
        $params["filter_status"] = $filterStatus;
        $params["page"] = "support-tickets";
        $params["app"] = "support-tickets/list";
        $params["message"] = flash();

        echo $this->view->render("support_tickets", $params);
    }

    /**
     * Exibe detalhes completos do ticket (histórico de mensagens)
     *
     * @param array $data
     * @return void
     */
    public function details(array $data): void
    {
        $data = filter_var_array($data, FILTER_SANITIZE_SPECIAL_CHARS);
        $ticketId = filter_var($data["id"] ?? 0, FILTER_VALIDATE_INT);

        /** @var ModelSupportTicket $ticket */
        $ticket = (new ModelSupportTicket())->findById($ticketId);

        if (!$ticket) {
            $this->message->error("Ticket não encontrado.")->flash();
            redirect("/painel/chamados");
            return;
        }

        // Verificar permissão de acesso
        if (!$this->canAccessTicket($ticket)) {
            $this->message->warning("Você não tem permissão para acessar este ticket.")->flash();
            redirect("/painel/chamados");
            return;
        }

        // Decodificar e processar mensagens
        $rawMessages = $ticket->messagesArray() ?? [];
        $messages = $this->processMessages($rawMessages);

        // Processar dados do ticket
        $ticketData = $this->processTicketData($ticket);

        // Preparar parâmetros para view
        $params = [];
        $params["head"] = $this->seo->render(
            "Ticket #{$ticket->id} - " . CONF_SITE_NAME,
            CONF_SITE_DESC,
            url(),
            theme("/assets/images/share.jpg", CONF_VIEW_APP),
        );

        $params["lgpd"] = Cookie::has($this->lgpd_key);
        $params["template"] = $this->template;
        $params["permissions"] = $this->permission;
        $params["user"] = $this->user;
        $params["ticket"] = $ticket;
        $params["ticket_data"] = $ticketData;
        $params["messages"] = $messages;
        $params["messages_count"] = count($messages);
        $params["can_reply"] = ($ticket->status !== "closed");
        $params["can_edit_status"] = in_array($this->user->role, [ModelUser::$ROLE_ADMIN, ModelUser::$ROLE_GESTOR_ESCOLA]);
        $params["page"] = "support-tickets";
        $params["app"] = "support-tickets/details";
        $params["message"] = flash();

        echo $this->view->render("support_tickets_details", $params);
    }

    /**
     * Processa dados do ticket para exibição
     *
     * @param ModelSupportTicket $ticket
     * @return array
     */
    private function processTicketData(ModelSupportTicket $ticket): array
    {
        $statusMap = [
            "open" => [
                "label" => "Aberto",
                "class" => "badge-success",
                "icon" => "check_circle"
            ],
            "pending" => [
                "label" => "Pendente",
                "class" => "badge-warning",
                "icon" => "schedule"
            ],
            "closed" => [
                "label" => "Fechado",
                "class" => "badge-secondary",
                "icon" => "lock"
            ]
        ];

        $roleMap = [
            "admin" => [
                "label" => "Administrador",
                "icon" => "admin_panel_settings",
                "color" => "danger"
            ],
            "gestor_escola" => [
                "label" => "Gestor",
                "icon" => "school",
                "color" => "primary"
            ],
            "responsavel" => [
                "label" => "Responsável",
                "icon" => "person",
                "color" => "success"
            ]
        ];

        $status = $statusMap[$ticket->status] ?? [
            "label" => ucfirst($ticket->status),
            "class" => "badge-info",
            "icon" => "help"
        ];

        $requester = $roleMap[$ticket->requester_role] ?? [
            "label" => ucfirst($ticket->requester_role),
            "icon" => "account_circle",
            "color" => "secondary"
        ];

        return [
            "id" => $ticket->id,
            "status" => $status,
            "requester" => $requester,
            "created_at" => date("d/m/Y H:i", strtotime($ticket->created_at)),
            "updated_at" => date("d/m/Y H:i", strtotime($ticket->updated_at)),
            "created_at_relative" => $this->getRelativeTime($ticket->created_at),
            "updated_at_relative" => $this->getRelativeTime($ticket->updated_at)
        ];
    }

    /**
     * Processa array de mensagens para exibição
     *
     * @param array $rawMessages
     * @return array
     */
    private function processMessages(array $rawMessages): array
    {
        $processed = [];
        $totalMessages = count($rawMessages);

        foreach ($rawMessages as $index => $msg) {
            $authorRole = $msg["author_role"] ?? "responsavel";
            
            $authorMap = [
                "admin" => [
                    "label" => "Administrador",
                    "icon" => "admin_panel_settings",
                    "color" => "danger"
                ],
                "gestor_escola" => [
                    "label" => "Gestor",
                    "icon" => "school",
                    "color" => "primary"
                ],
                "responsavel" => [
                    "label" => "Responsável",
                    "icon" => "person",
                    "color" => "success"
                ]
            ];

            $author = $authorMap[$authorRole] ?? [
                "label" => "Usuário",
                "icon" => "account_circle",
                "color" => "secondary"
            ];

            $processed[] = [
                "index" => $index,
                "is_first" => ($index === 0),
                "is_last" => ($index === $totalMessages - 1),
                "author_name" => $msg["meta"]["user_name"] ?? $author["label"],
                "author_label" => $author["label"],
                "author_icon" => $author["icon"],
                "author_color" => $author["color"],
                "text" => $msg["text"] ?? "",
                "created_at" => isset($msg["created_at"]) ? date("d/m/Y H:i", strtotime($msg["created_at"])) : "",
                "created_at_relative" => isset($msg["created_at"]) ? $this->getRelativeTime($msg["created_at"]) : "",
                "has_meta" => !empty($msg["meta"]) && count($msg["meta"]) > 2,
                "meta" => $msg["meta"] ?? []
            ];
        }

        return $processed;
    }

    /**
     * Retorna tempo relativo (ex: "há 2 horas")
     *
     * @param string $datetime
     * @return string
     */
    private function getRelativeTime(string $datetime): string
    {
        $timestamp = strtotime($datetime);
        $diff = time() - $timestamp;

        if ($diff < 60) {
            return "agora mesmo";
        } elseif ($diff < 3600) {
            $minutes = floor($diff / 60);
            return "há " . $minutes . ($minutes === 1 ? " minuto" : " minutos");
        } elseif ($diff < 86400) {
            $hours = floor($diff / 3600);
            return "há " . $hours . ($hours === 1 ? " hora" : " horas");
        } elseif ($diff < 604800) {
            $days = floor($diff / 86400);
            return "há " . $days . ($days === 1 ? " dia" : " dias");
        } else {
            return date("d/m/Y", $timestamp);
        }
    }

    /**
     * Cria novo ticket (primeira mensagem)
     *
     * @param array $data
     * @return void
     */
    public function create(array $data): void
    {
        $data = filter_var_array($data, FILTER_SANITIZE_SPECIAL_CHARS);
        // if (!parent::csrfValidate($data)) {
        //     exit();
        // }

        $text = trim($data["message"] ?? "");
        if (empty($text)) {
            echo json_encode(["success" => false,"message" => "A mensagem é obrigatória."]);
            return;
        }

        if (mb_strlen($text) < 10) {
            echo json_encode(["success" => false,"message" => "A mensagem deve ter no mínimo 10 caracteres."]);
            return;
        }

        // Criar ticket
        /** @var ModelSupportTicket $ticket */
        $ticket = (new ModelSupportTicket())->bootstrap(
            schoolId: $this->school->id,
            userId: $this->user->id,
            requesterRole: $this->user->role,
            messages: [
                [
                    "author_role" => $this->user->role,
                    "text" => $text,
                    "meta" => [
                        "user_id" => $this->user->id,
                        "user_name" => $this->user->name
                    ],
                    "created_at" => gmdate("c")
                ]
            ],
            status: ModelSupportTicket::DEFAULT_STATUS
        );

        if (!$ticket || !$ticket->save()) {
            $error = $ticket->message()->getText() ?: "Erro ao criar ticket.";
            echo json_encode(["success" => false,"message" => $error]);
            return;
        }

        echo json_encode(["success" => true,"message" => "Ticket criado com sucesso!"]);
    }

    /**
     * Adiciona resposta a um ticket existente
     *
     * @param array $data
     * @return void
     */
    public function addMessage(array $data): void
    {
        $data = filter_var_array($data, FILTER_SANITIZE_SPECIAL_CHARS);
        // if (!parent::csrfValidate($data)) {
        //     exit();
        // }

        $ticketId = filter_var($data["ticket_id"] ?? 0, FILTER_VALIDATE_INT);
        $text = trim($data["message"] ?? "");

        if (empty($text)) {
            echo json_encode(["success" => false,"message" => "A mensagem é obrigatória."]);
            return;
        }

        /** @var ModelSupportTicket $ticket */
        $ticket = (new ModelSupportTicket())->findById($ticketId);
        if (!$ticket) {
            echo json_encode(["success" => false,"message" => "Ticket não encontrado."]);
            return;
        }

        // Verificar permissão
        if (!$this->canAccessTicket($ticket)) {
            echo json_encode(["success" => false,"message" => "Você não tem permissão para responder este ticket."]);
            return;
        }

        // Adicionar mensagem
        $meta = [
            "user_id" => $this->user->id,
            "user_name" => $this->user->name
        ];

        if (!$ticket->addMessage($this->user->role, $text, $meta)) {
            echo json_encode(["success" => false,"message" => $ticket->message()->getText()]);
            return;
        }

        // Se era "closed", reabrir automaticamente
        if ($ticket->status === "closed") {
            $ticket->reopen();
        }

        if (!$ticket->save()) {
            echo json_encode(["success" => false,"message" => "Erro ao salvar resposta."]);
            return;
        }

        $this->message->success("Resposta adicionada!")->flash();
        echo json_encode(["reload" => true]);
    }

    /**
     * Atualiza status do ticket
     *
     * @param array $data
     * @return void
     */
    public function updateStatus(array $data): void
    {
        $data = filter_var_array($data, FILTER_SANITIZE_SPECIAL_CHARS);
        if (!parent::csrfValidate($data)) {
            exit();
        }

        $ticketId = filter_var($data["id"] ?? 0, FILTER_VALIDATE_INT);
        $newStatus = $data["status"] ?? "";

        if (!in_array($newStatus, ModelSupportTicket::STATUSES, true)) {
            echo json_encode(["success" => false,"message" => "Status inválido."]);
            return;
        }

        /** @var ModelSupportTicket $ticket */
        $ticket = (new ModelSupportTicket())->findById($ticketId);

        if (!$ticket) {
            echo json_encode(["success" => false,"message" => "Ticket não encontrado."]);
            return;
        }

        // Apenas admin e gestor podem alterar status
        if (!in_array($this->user->role, [ModelUser::$ROLE_ADMIN, ModelUser::$ROLE_GESTOR_ESCOLA], true)) {
            echo json_encode(["success" => false,"message" => "Você não tem permissão para alterar o status."]);
            return;
        }

        // Verificar permissão de acesso
        if (!$this->canAccessTicket($ticket)) {
            echo json_encode(["success" => false,"message" => "Você não tem permissão para alterar este ticket."]);
            return;
        }

        // Atualizar status
        $ticket->status = $newStatus;

        if (!$ticket->save()) {
            echo json_encode(["success" => false,"message" => "Erro ao atualizar status."]);
            return;
        }

        $this->message->success("Status atualizado!")->flash();
        echo json_encode(["reload" => true]);
    }

    /**
     * Verifica se o usuário atual pode acessar o ticket
     *
     * @param ModelSupportTicket $ticket
     * @return bool
     */
    private function canAccessTicket(ModelSupportTicket $ticket): bool
    {
        // Admin vê tudo
        if ($this->user->role === ModelUser::$ROLE_ADMIN) {
            return true;
        }

        // Gestor vê tickets da sua escola
        if ($this->user->role === ModelUser::$ROLE_GESTOR_ESCOLA) {
            return (int)$ticket->school_id === (int)$this->school->id;
        }

        // Responsável vê apenas tickets que ele criou
        if ($this->user->role === ModelUser::$ROLE_RESPONSAVEL) {
            return (int)$ticket->school_id === (int)$this->school->id
                && $ticket->requester_role === ModelUser::$ROLE_RESPONSAVEL;
        }

        return false;
    }
}