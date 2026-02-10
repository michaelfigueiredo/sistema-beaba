<?php

namespace Source\Controllers\Company;

use Source\Core\Cookie;
use Source\Models\System\News\ModelNews;

/**
 * Class News
 * Controlador para gerenciamento de notícias
 * 
 * @package Source\Controllers\Company
 */
class News extends Company
{
    /**
     * Construtor
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Lista de notícias (tabela DataTables)
     * 
     * @param array|null $data Dados da requisição
     * @return void
     */
    public function list(?array $data): void
    {
        $data = filter_var_array($data, FILTER_SANITIZE_SPECIAL_CHARS);

        // Busca todas as notícias
        $news = (new ModelNews())
            ->find("school_id = :school_id", "school_id={$this->school->id}")
            ->fetch(true);

        $news_data = [];
        if (!empty($news)) {

            /** @var ModelNews $item */
            foreach ($news as $item) {
                $item_data = $item->data();
                $item_data->is_active = $item->isActive();
                $item_data->audience_label = ModelNews::getAudienceList()[$item->audience] ?? 'N/A';
                $news_data[] = $item_data;
            }
        }

        $params = [];
        $params["head"] = $this->seo->render(
            CONF_SITE_NAME . " - Notícias",
            CONF_SITE_DESC,
            url(),
            theme("/assets/images/share.jpg", CONF_VIEW_APP),
        );

        $params["lgpd"] = Cookie::has($this->lgpd_key);
        $params["template"] = $this->template;
        $params["permissions"] = $this->permission;
        $params["user"] = $this->user;
        $params["news"] = $news_data;
        $params["audience_list"] = ModelNews::getAudienceList();
        $params["page"] = "news";
        $params["app"] = "news/list";
        $params["message"] = flash();

        echo $this->view->render("news", $params);
    }

    /**
     * Carrega uma notícia para edição
     * 
     * @param array $data Dados da requisição (id)
     * @return void
     */
    public function load(array $data): void
    {
        $data = filter_var_array($data, FILTER_SANITIZE_SPECIAL_CHARS);

        $id = filter_var($data["id"] ?? null, FILTER_VALIDATE_INT);
        $news_item = (new ModelNews())->findById($id);

        if (!$news_item) {
            echo json_encode(["success" => false, "message" => "Notícia não encontrada"]);
            return;
        }

        $item = $news_item->data();
        
        // Formatar datas para exibição no formulário
        if (!empty($item->starts_at)) {
            $item->starts_at_formatted = date("Y-m-d\TH:i", strtotime($item->starts_at));
        }
        if (!empty($item->ends_at)) {
            $item->ends_at_formatted = date("Y-m-d\TH:i", strtotime($item->ends_at));
        }
        
        $item->created_at_formatted = date_fmt_br($item->created_at);
        
        echo json_encode(["success" => true, "news" => $item]);
    }

    /**
     * Criação de comunicado
     *
     * @param array $data Dados do formulário
     * @return void
     */
    public function create(array $data): void
    {
        $data = filter_var_array($data, FILTER_SANITIZE_SPECIAL_CHARS);
        if (!parent::csrfValidate($data)) exit();

        // Converter datetime-local para Y-m-d H:i:s
        $starts_at = null;
        $ends_at = null;

        if (!empty($data["starts_at"])) {
            $dt = \DateTime::createFromFormat("Y-m-d\TH:i", $data["starts_at"]);
            $starts_at = $dt ? $dt->format("Y-m-d H:i:s") : null;
            $data["starts_at"] = $starts_at;
        }

        if (!empty($data["ends_at"])) {
            $dt = \DateTime::createFromFormat("Y-m-d\TH:i", $data["ends_at"]);
            $ends_at = $dt ? $dt->format("Y-m-d H:i:s") : null;
            $data["ends_at"] = $ends_at;
        }

        $validation = ModelNews::validateData($data, "insert");
        if ($validation) {
            echo json_encode(["success" => false, "message" => $validation]);
            return;
        }

        $news_item = (new ModelNews())->bootstrap(
            $this->school->id,
            $data["title"],
            $data["body"],
            $data["audience"],
            $starts_at,
            $ends_at
        );

        if (!$news_item || !$news_item->save()) {
            echo json_encode([
                "success" => false,
                "message" => $news_item?->message()->getText() ?? "Falha ao criar comunicado"
            ]);
            return;
        }

        // Processar upload de imagem
        if (!empty($_FILES["image"]) && $_FILES["image"]["error"] === UPLOAD_ERR_OK) {
            $upload = $this->processImageUpload($_FILES["image"], $news_item->id);
            if ($upload["success"]) {
                $news_item->path = $upload["path"];
                $news_item->save();
            }
        }

        $this->message->success("Comunicado criado com sucesso")->flash();
        echo json_encode(["success" => true]);
    }

    /**
     * Atualização de comunicado
     *
     * @param array $data Dados do formulário
     * @return void
     */
    public function edit(array $data): void
    {
        $data = filter_var_array($data, FILTER_SANITIZE_SPECIAL_CHARS);
        if (!parent::csrfValidate($data)) exit();

        $id = filter_var($data["id"] ?? null, FILTER_VALIDATE_INT);
        $news_item = (new ModelNews())->findById($id);

        if (!$news_item) {
            echo json_encode(["success" => false, "message" => "Comunicado não encontrado"]);
            return;
        }

        // Converter datetime-local para Y-m-d H:i:s
        $starts_at = null;
        $ends_at = null;

        if (!empty($data["starts_at"])) {
            $dt = \DateTime::createFromFormat("Y-m-d\TH:i", $data["starts_at"]);
            $starts_at = $dt ? $dt->format("Y-m-d H:i:s") : null;
            $data["starts_at"] = $starts_at;
        }

        if (!empty($data["ends_at"])) {
            $dt = \DateTime::createFromFormat("Y-m-d\TH:i", $data["ends_at"]);
            $ends_at = $dt ? $dt->format("Y-m-d H:i:s") : null;
            $data["ends_at"] = $ends_at;
        }

        $validation = ModelNews::validateData($data, "update");
        if ($validation) {
            echo json_encode(["success" => false, "message" => $validation]);
            return;
        }

        $old_path = $news_item->path;

        $news_item->title = $data["title"];
        $news_item->body = $data["body"];
        $news_item->audience = $data["audience"];
        $news_item->starts_at = $starts_at;
        $news_item->ends_at = $ends_at;

        // Processar upload de nova imagem
        if (!empty($_FILES["image"]) && $_FILES["image"]["error"] === UPLOAD_ERR_OK) {
            // Remover imagem antiga se existir
            if (!empty($old_path) && file_exists(__DIR__ . "/../../../" . $old_path)) {
                unlink(__DIR__ . "/../../../" . $old_path);
            }

            $upload = $this->processImageUpload($_FILES["image"], $news_item->id);
            if ($upload["success"]) {
                $news_item->path = $upload["path"];
            }
        }

        // Verificar se deve remover a imagem
        if (isset($data["remove_image"]) && $data["remove_image"] === "1") {
            if (!empty($old_path) && file_exists(__DIR__ . "/../../../" . $old_path)) {
                unlink(__DIR__ . "/../../../" . $old_path);
            }
            $news_item->path = null;
        }

        if (!$news_item->save()) {
            echo json_encode([
                "success" => false,
                "message" => $news_item->message()->getText()
            ]);
            return;
        }

        $this->message->success("Comunicado atualizado com sucesso")->flash();
        echo json_encode(["success" => true]);
    }

    /**
     * Exclusão de comunicado
     *
     * @param array $data Dados da requisição (id)
     * @return void
     */
    public function delete(array $data): void
    {
        $data = filter_var_array($data, FILTER_SANITIZE_SPECIAL_CHARS);

        $id = filter_var($data["id"] ?? null, FILTER_VALIDATE_INT);
        $news_item = (new ModelNews())->findById($id);

        if (!$news_item) {
            echo json_encode(["success" => false, "message" => "Comunicado não encontrado"]);
            return;
        }

        // Remover imagem se existir
        if (!empty($news_item->path) && file_exists(__DIR__ . "/../../../" . $news_item->path)) {
            unlink(__DIR__ . "/../../../" . $news_item->path);
        }

        if (!$news_item->destroy()) {
            echo json_encode(["success" => false, "message" => "Falha ao excluir comunicado"]);
            return;
        }

        $this->message->success("Comunicado excluído com sucesso")->flash();
        echo json_encode(["success" => true]);
    }

    /**
     * Processa upload de imagem
     *
     * @param array $file Arquivo do $_FILES
     * @param int $news_id ID do comunicado
     * @return array Array com success e path
     */
    private function processImageUpload(array $file, int $news_id): array
    {
        // Validar tipo de arquivo
        $allowed_types = ["image/jpeg", "image/jpg", "image/png", "image/gif"];
        if (!in_array($file["type"], $allowed_types)) {
            return ["success" => false, "message" => "Tipo de arquivo não permitido"];
        }

        // Validar tamanho (2MB)
        if ($file["size"] > 2 * 1024 * 1024) {
            return ["success" => false, "message" => "Arquivo muito grande. Máximo: 2MB"];
        }

        // Criar diretório se não existir
        $upload_dir = __DIR__ . "/../../../storage/images/news/";
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }

        // Gerar nome único para o arquivo
        $extension = pathinfo($file["name"], PATHINFO_EXTENSION);
        $filename = "news_" . $news_id . "_" . time() . "." . $extension;
        $filepath = $upload_dir . $filename;

        // Mover arquivo
        if (move_uploaded_file($file["tmp_name"], $filepath)) {
            return [
                "success" => true,
                "path" => "storage/images/news/" . $filename
            ];
        }

        return ["success" => false, "message" => "Falha ao fazer upload"];
    }
}