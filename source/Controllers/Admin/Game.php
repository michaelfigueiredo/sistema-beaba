<?php

namespace Source\Controllers\Admin;

use Source\Core\Cookie;
use Source\Models\System\Game\ModelGameBoard;
use Source\Models\System\Game\ModelGameFundConfig;
use Source\Models\System\Game\ModelGameProgress;
use Source\Models\System\Game\ModelGameAsset;
use Source\Models\System\Game\ModelGameSession;

/**
 * Class Game
 * Controla a administração do Game Beabá Invest
 */
class Game extends Admin
{
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Lista de ativos do tabuleiro (DataTables)
     *
     * @param array|null $data
     * @return void
     */
    public function assets(?array $data): void
    {
        $data = filter_var_array($data ?? [], FILTER_SANITIZE_SPECIAL_CHARS);

        // Busca todos os ativos do tabuleiro
        $boardModel = new ModelGameBoard();
        $assets = $boardModel->find()->order("position ASC")->fetch(true);

        $assets_data = [];
        if (!empty($assets)) {
            foreach ($assets as $asset) {
                $asset_data = $asset->data();
                $assets_data[] = $asset_data;
            }
        }

        // Busca configuração dos fundos
        $fundModel = new ModelGameFundConfig();
        $funds = $fundModel->getAllFunds();

        $funds_data = [];
        if (!empty($funds)) {
            foreach ($funds as $fund) {
                $funds_data[] = $fund->data();
            }
        }

        $params = [];
        $params["head"] = $this->seo->render(
            CONF_SITE_NAME . " - Game Beabá Invest",
            CONF_SITE_DESC,
            url(),
            theme("/assets/images/share.jpg", CONF_VIEW_APP)
        );

        $params["lgpd"] = Cookie::has($this->lgpd_key);
        $params["template"] = $this->template;
        $params["permissions"] = $this->permission;
        $params["user"] = $this->user;
        $params["assets"] = $assets_data;
        $params["funds"] = $funds_data;
        $params["page"] = "game";
        $params["app"] = "game/assets";
        $params["message"] = flash();

        echo $this->view->render("game", $params);
    }

    /**
     * Carrega um ativo pelo ID (position)
     *
     * @param array $data
     * @return void
     */
    public function loadAsset(array $data): void
    {
        $data = filter_var_array($data, FILTER_SANITIZE_SPECIAL_CHARS);

        $position = filter_var($data["id"] ?? null, FILTER_VALIDATE_INT);
        $asset = (new ModelGameBoard())->find("position = :pos", "pos={$position}")->fetch();

        if (!$asset) {
            echo json_encode(["error" => "Ativo não encontrado"]);
            return;
        }

        $assetData = $asset->data();

        echo json_encode(["success" => true, "asset" => $assetData]);
    }

    /**
     * Cria um novo ativo no tabuleiro
     *
     * @param array $data
     * @return void
     */
    public function createAsset(array $data): void
    {
        $data = filter_var_array($data, FILTER_SANITIZE_SPECIAL_CHARS);
        if (!parent::csrfValidate($data)) {
            exit();
        }

        // Validação dos campos obrigatórios
        $validation = $this->validateAssetData($data);
        if ($validation) {
            echo json_encode(["error" => $validation]);
            return;
        }

        // Verifica se a posição já existe
        $existing = (new ModelGameBoard())->find("position = :pos", "pos={$data['position']}")->fetch();
        if ($existing) {
            echo json_encode(["error" => "Já existe um ativo com esta posição"]);
            return;
        }

        $asset = new ModelGameBoard();
        $asset->position = (int)$data["position"];
        $asset->type = $data["type"];
        $asset->name = $data["name"];
        $asset->icon = $data["icon"] ?? "";
        $asset->category = $data["category"] ?? "";
        $asset->purchase_price = !empty($data["purchase_price"]) ? (float)$data["purchase_price"] : null;
        $asset->weekly_yield_percent = !empty($data["weekly_yield_percent"]) ? (float)$data["weekly_yield_percent"] : null;

        if (!$asset->save()) {
            echo json_encode(["error" => $asset->message()->getText() ?? "Falha ao criar ativo"]);
            return;
        }

        $this->message->success("Ativo criado com sucesso")->flash();
        echo json_encode(["success" => true, "message" => "Ativo criado com sucesso"]);
    }

    /**
     * Atualiza um ativo existente
     *
     * @param array $data
     * @return void
     */
    public function editAsset(array $data): void
    {
        $data = filter_var_array($data, FILTER_SANITIZE_SPECIAL_CHARS);
        if (!parent::csrfValidate($data)) {
            exit();
        }

        $position = filter_var($data["id"] ?? null, FILTER_VALIDATE_INT);
        $asset = (new ModelGameBoard())->find("position = :pos", "pos={$position}")->fetch();

        if (!$asset) {
            echo json_encode(["error" => "Ativo não encontrado"]);
            return;
        }

        // Validação dos campos
        $validation = $this->validateAssetData($data, "update");
        if ($validation) {
            echo json_encode(["error" => $validation]);
            return;
        }

        $asset->type = $data["type"];
        $asset->name = $data["name"];
        $asset->icon = $data["icon"] ?? "";
        $asset->category = $data["category"] ?? "";
        $asset->purchase_price = !empty($data["purchase_price"]) ? (float)$data["purchase_price"] : null;
        $asset->weekly_yield_percent = !empty($data["weekly_yield_percent"]) ? (float)$data["weekly_yield_percent"] : null;

        if (!$asset->save()) {
            echo json_encode(["error" => $asset->message()->getText() ?? "Falha ao atualizar ativo"]);
            return;
        }

        $this->message->success("Ativo atualizado com sucesso")->flash();
        echo json_encode(["success" => true, "message" => "Ativo atualizado com sucesso"]);
    }

    /**
     * Exclui um ativo do tabuleiro
     *
     * @param array $data
     * @return void
     */
    public function deleteAsset(array $data): void
    {
        $data = filter_var_array($data, FILTER_SANITIZE_SPECIAL_CHARS);

        $position = filter_var($data["id"] ?? null, FILTER_VALIDATE_INT);
        $asset = (new ModelGameBoard())->find("position = :pos", "pos={$position}")->fetch();

        if (!$asset) {
            echo json_encode(["error" => "Ativo não encontrado"]);
            return;
        }

        // Verifica se tem algum aluno utilizando este ativo
        $assetInUse = (new ModelGameAsset())->find("board_position_id = :pos", "pos={$position}")->count();
        if ($assetInUse > 0) {
            echo json_encode(["error" => "Este ativo não pode ser excluído pois está sendo utilizado por {$assetInUse} aluno(s)"]);
            return;
        }

        if (!$asset->destroy()) {
            echo json_encode(["error" => "Falha ao excluir ativo"]);
            return;
        }

        $this->message->success("Ativo excluído com sucesso")->flash();
        echo json_encode(["success" => true, "message" => "Ativo excluído com sucesso"]);
    }

    /**
     * Carrega um fundo pelo ID
     *
     * @param array $data
     * @return void
     */
    public function loadFund(array $data): void
    {
        $data = filter_var_array($data, FILTER_SANITIZE_SPECIAL_CHARS);

        $fundId = filter_var($data["id"] ?? null, FILTER_VALIDATE_INT);
        $fund = (new ModelGameFundConfig())->findById($fundId);

        if (!$fund) {
            echo json_encode(["error" => "Fundo não encontrado"]);
            return;
        }

        echo json_encode(["success" => true, "fund" => $fund->data()]);
    }

    /**
     * Atualiza configuração de um fundo
     *
     * @param array $data
     * @return void
     */
    public function editFund(array $data): void
    {
        $data = filter_var_array($data, FILTER_SANITIZE_SPECIAL_CHARS);
        if (!parent::csrfValidate($data)) {
            exit();
        }

        $fundId = filter_var($data["id"] ?? null, FILTER_VALIDATE_INT);
        $fund = (new ModelGameFundConfig())->findById($fundId);

        if (!$fund) {
            echo json_encode(["error" => "Fundo não encontrado"]);
            return;
        }

        // Validação
        if (empty($data["name"])) {
            echo json_encode(["error" => "O nome do fundo é obrigatório"]);
            return;
        }

        if (!isset($data["min_yield_percent"]) || $data["min_yield_percent"] === "") {
            echo json_encode(["error" => "O rendimento mínimo é obrigatório"]);
            return;
        }

        if (!isset($data["max_yield_percent"]) || $data["max_yield_percent"] === "") {
            echo json_encode(["error" => "O rendimento máximo é obrigatório"]);
            return;
        }

        $minYield = (float)$data["min_yield_percent"];
        $maxYield = (float)$data["max_yield_percent"];

        if ($minYield > $maxYield) {
            echo json_encode(["error" => "O rendimento mínimo não pode ser maior que o máximo"]);
            return;
        }

        $fund->name = $data["name"];
        $fund->description = $data["description"] ?? "";
        $fund->min_yield_percent = $minYield;
        $fund->max_yield_percent = $maxYield;
        $fund->risk_level = (int)($data["risk_level"] ?? 1);

        if (!$fund->save()) {
            echo json_encode(["error" => $fund->message()->getText() ?? "Falha ao atualizar fundo"]);
            return;
        }

        $this->message->success("Fundo atualizado com sucesso")->flash();
        echo json_encode(["success" => true, "message" => "Fundo atualizado com sucesso"]);
    }

    /**
     * Histórico de rendimentos
     *
     * @param array|null $data
     * @return void
     */
    public function history(?array $data): void
    {
        $data = filter_var_array($data ?? [], FILTER_SANITIZE_SPECIAL_CHARS);

        // Filtros
        $eventType = $data["event_type"] ?? null;
        $dateStart = $data["date_start"] ?? null;
        $dateEnd = $data["date_end"] ?? null;

        // Monta a query
        $progressModel = new ModelGameProgress();
        $conditions = [];
        $params = [];

        // Filtra apenas eventos de rendimento
        if ($eventType) {
            $conditions[] = "event_type = :et";
            $params[] = "et={$eventType}";
        }

        if ($dateStart) {
            $conditions[] = "created_at >= :ds";
            $params[] = "ds={$dateStart} 00:00:00";
        }

        if ($dateEnd) {
            $conditions[] = "created_at <= :de";
            $params[] = "de={$dateEnd} 23:59:59";
        }

        $where = !empty($conditions) ? implode(" AND ", $conditions) : null;
        $paramStr = !empty($params) ? implode("&", $params) : null;

        $history = $progressModel->find($where, $paramStr)
            ->order("created_at DESC")
            ->limit(500)
            ->fetch(true);

        $history_data = [];
        if (!empty($history)) {
            foreach ($history as $item) {
                $item_data = $item->data();
                // Decodifica o meta se existir
                if (!empty($item_data->meta)) {
                    $item_data->meta_decoded = json_decode($item_data->meta, true);
                }
                $history_data[] = $item_data;
            }
        }

        // Se for requisição AJAX, retorna JSON
        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
            echo json_encode(["success" => true, "history" => $history_data]);
            return;
        }

        $params = [];
        $params["head"] = $this->seo->render(
            CONF_SITE_NAME . " - Histórico de Rendimentos",
            CONF_SITE_DESC,
            url(),
            theme("/assets/images/share.jpg", CONF_VIEW_APP)
        );

        $params["lgpd"] = Cookie::has($this->lgpd_key);
        $params["template"] = $this->template;
        $params["permissions"] = $this->permission;
        $params["user"] = $this->user;
        $params["history"] = $history_data;
        $params["filters"] = [
            "event_type" => $eventType,
            "date_start" => $dateStart,
            "date_end" => $dateEnd
        ];
        $params["page"] = "game";
        $params["app"] = "game/history";
        $params["message"] = flash();

        echo $this->view->render("game_history", $params);
    }

    /**
     * Valida dados do ativo
     *
     * @param array $data
     * @param string $action
     * @return string|null
     */
    private function validateAssetData(array $data, string $action = "insert"): ?string
    {
        if ($action === "insert" && empty($data["position"])) {
            return "A posição do ativo é obrigatória";
        }

        if (empty($data["type"])) {
            return "O tipo do ativo é obrigatório";
        }

        $validTypes = ["inicio", "ativo", "sorte", "reves", "banco", "neutro"];
        if (!in_array($data["type"], $validTypes)) {
            return "Tipo de ativo inválido";
        }

        if (empty($data["name"])) {
            return "O nome do ativo é obrigatório";
        }

        // Se for tipo 'ativo', preço e rendimento são obrigatórios
        if ($data["type"] === "ativo") {
            if (empty($data["purchase_price"]) || (float)$data["purchase_price"] <= 0) {
                return "O preço de compra é obrigatório para ativos";
            }
            if (!isset($data["weekly_yield_percent"]) || $data["weekly_yield_percent"] === "") {
                return "O rendimento semanal é obrigatório para ativos";
            }
        }

        return null;
    }
}
