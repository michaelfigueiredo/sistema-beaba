<?php
declare(strict_types=1);

namespace Source\Controllers\Company;

use Source\Models\System\Student\ModelStudent;
use Source\Models\System\Classroom\ModelClassroom;
use Source\Models\System\Wallet\ModelWallet;
use Source\Models\System\Game\ModelGameSession;
use Source\Models\System\Game\ModelGameAsset;
use Source\Models\System\Game\ModelGameProgress;
use Source\Models\System\Game\ModelGameBoard;
use Source\Models\System\Game\ModelGameFundConfig;

/**
 * Controlador responsável pela gestão do Game Beabá Invest no painel da escola
 */
class Game extends Company
{
    /**
     * Lista principal - carteiras dos alunos
     */
    public function index(): void
    {
        $params = [];
        $params["head"] = $this->seo->render(
            "Beabá Invest - Gestão",
            CONF_SITE_DESC,
            url("/painel/game"),
            theme("/assets/images/share.jpg", CONF_VIEW_APP)
        );

        $params["menu"] = "game";

        // Busca alunos da escola
        $students = (new ModelStudent())
            ->find("school_id = :school_id AND deleted_at IS NULL", "school_id={$this->school->id}")
            ->order("name ASC")
            ->fetch(true);

        $params["students"] = [];

        if ($students) {
            $walletModel = new ModelWallet();
            $sessionModel = new ModelGameSession();

            foreach ($students as $student) {
                $wallet = $walletModel->findByStudent((int)$student->id);
                $session = $sessionModel->findActiveByStudent((int)$student->id);

                // Busca turma
                $classroom = (new ModelClassroom())->findById($student->classroom_id);

                $params["students"][] = [
                    "id" => $student->id,
                    "name" => $student->name,
                    "classroom" => $classroom ? $classroom->name : "Sem turma",
                    "balance" => $wallet ? (float)$wallet->balance_ds : 0.00,
                    "invested" => $session ? (float)$session->investment_total : 0.00,
                    "pending_income" => $session ? (float)$session->pending_income : 0.00,
                    "current_week" => $session ? (int)$session->current_week : 0,
                    "has_session" => $session ? true : false
                ];
            }
        }

        // Busca turmas para filtro
        $params["classrooms"] = (new ModelClassroom())
            ->find("school_id = :school_id AND deleted_at IS NULL", "school_id={$this->school->id}")
            ->order("name ASC")
            ->fetch(true) ?? [];

        $params["message"] = flash();

        echo $this->view->render("game", $params);
    }

    /**
     * Detalhes do aluno - carteira, ativos, investimentos
     */
    public function student(array $data): void
    {
        $studentId = (int)($data["id"] ?? 0);

        if ($studentId <= 0) {
            $this->message->error("Aluno inválido.")->flash();
            redirect("/painel/game");
        }

        // Verifica se aluno pertence à escola
        $student = (new ModelStudent())
            ->find("id = :id AND school_id = :school_id AND deleted_at IS NULL", "id={$studentId}&school_id={$this->school->id}")
            ->fetch();

        if (!$student) {
            $this->message->error("Aluno não encontrado.")->flash();
            redirect("/painel/game");
        }

        $params = [];
        $params["head"] = $this->seo->render(
            "Beabá Invest - " . $student->name,
            CONF_SITE_DESC,
            url("/painel/game/aluno/{$studentId}"),
            theme("/assets/images/share.jpg", CONF_VIEW_APP)
        );

        $params["menu"] = "game";
        $params["student"] = $student;

        // Busca turma
        $classroom = (new ModelClassroom())->findById($student->classroom_id);
        $params["classroom"] = $classroom ? $classroom->name : "Sem turma";

        // Busca carteira
        $wallet = (new ModelWallet())->findByStudent($studentId);
        $params["wallet"] = $wallet;

        // Busca sessão ativa
        $session = (new ModelGameSession())->findActiveByStudent($studentId);
        $params["session"] = $session;

        // Busca ativos se houver sessão
        $params["assets"] = [];
        if ($session) {
            $assets = (new ModelGameAsset())->findBySession((int)$session->id);
            $params["assets"] = $assets;
        }

        // Busca histórico de transações
        $params["history"] = [];
        if ($session) {
            $params["history"] = (new ModelGameProgress())->getHistory((int)$session->id, 50);
        }

        // Busca configuração dos fundos
        $params["funds"] = (new ModelGameFundConfig())->getAllFunds();

        // Busca todos os alunos da escola para transferência
        $params["all_students"] = (new ModelStudent())
            ->find("school_id = :school_id AND deleted_at IS NULL AND id != :id", "school_id={$this->school->id}&id={$studentId}")
            ->order("name ASC")
            ->fetch(true) ?? [];

        // Busca casas do tabuleiro para adicionar ativos
        $params["board_items"] = (new ModelGameBoard())->find("type = 'ativo'")->order("name ASC")->fetch(true) ?? [];

        $params["message"] = flash();

        echo $this->view->render("game-student", $params);
    }

    /**
     * API: Creditar valor na carteira
     */
    public function creditWallet(): void
    {
        $data = filter_input_array(INPUT_POST, FILTER_SANITIZE_FULL_SPECIAL_CHARS);

        $studentId = (int)($data["student_id"] ?? 0);
        $amount = (float)($data["amount"] ?? 0);
        $reason = trim($data["reason"] ?? "Crédito administrativo");

        if ($studentId <= 0 || $amount <= 0) {
            $this->json(["error" => "Dados inválidos."]);
            return;
        }

        // Verifica se aluno pertence à escola
        $student = (new ModelStudent())
            ->find("id = :id AND school_id = :school_id AND deleted_at IS NULL", "id={$studentId}&school_id={$this->school->id}")
            ->fetch();

        if (!$student) {
            $this->json(["error" => "Aluno não encontrado."]);
            return;
        }

        $walletModel = new ModelWallet();
        $wallet = $walletModel->findByStudent($studentId);

        
        // Cria carteira se não existir
        if (!$wallet) {
            $wallet = $walletModel->bootstrap($studentId, 0);
            if (!$wallet || !$wallet->save()) {
                $this->json(["error" => "Erro ao criar carteira."]);
                return;
            }
            $wallet = $walletModel->findByStudent($studentId);
        }

        $balanceBefore = (float)$wallet->balance_ds;

        if (!$wallet->credit($amount)) {
            $this->json(["error" => $wallet->message()->getText()]);
            return;
        }

        
        // Registra no histórico se houver sessão ativa
        $session = (new ModelGameSession())->findActiveByStudent($studentId);
        if ($session) {
            $session->balance_ds = $wallet->balance_ds;
            $session->save();

            (new ModelGameProgress())->bootstrap(
                (int)$session->id,
                'admin_credit',
                "Crédito administrativo: {$reason}",
                (int)$session->current_week,
                $balanceBefore,
                (float)$wallet->balance_ds,
                $amount,
                ["admin_id" => $this->user->id, "reason" => $reason]
            )->save();
        }

        $this->json([
            "success" => true,
            "message" => "D$ " . number_format($amount, 2, ",", ".") . " creditado com sucesso!",
            "new_balance" => (float)$wallet->balance_ds
        ]);
    }

    /**
     * API: Debitar valor da carteira
     */
    public function debitWallet(): void
    {
        $data = filter_input_array(INPUT_POST, FILTER_SANITIZE_FULL_SPECIAL_CHARS);

        $studentId = (int)($data["student_id"] ?? 0);
        $amount = (float)($data["amount"] ?? 0);
        $reason = trim($data["reason"] ?? "Débito administrativo");

        if ($studentId <= 0 || $amount <= 0) {
            $this->json(["error" => "Dados inválidos."]);
            return;
        }

        // Verifica se aluno pertence à escola
        $student = (new ModelStudent())
            ->find("id = :id AND school_id = :school_id AND deleted_at IS NULL", "id={$studentId}&school_id={$this->school->id}")
            ->fetch();

        if (!$student) {
            $this->json(["error" => "Aluno não encontrado."]);
            return;
        }

        $wallet = (new ModelWallet())->findByStudent($studentId);

        if (!$wallet) {
            $this->json(["error" => "Aluno não possui carteira."]);
            return;
        }

        $balanceBefore = (float)$wallet->balance_ds;

        if (!$wallet->debit($amount)) {
            $this->json(["error" => $wallet->message()->getText()]);
            return;
        }

        // Registra no histórico se houver sessão ativa
        $session = (new ModelGameSession())->findActiveByStudent($studentId);
        if ($session) {
            $session->balance_ds = $wallet->balance_ds;
            $session->save();

            (new ModelGameProgress())->bootstrap(
                (int)$session->id,
                'admin_debit',
                "Débito administrativo: {$reason}",
                (int)$session->current_week,
                $balanceBefore,
                (float)$wallet->balance_ds,
                $amount,
                ["admin_id" => $this->user->id, "reason" => $reason]
            )->save();
        }

        $this->json([
            "success" => true,
            "message" => "D$ " . number_format($amount, 2, ",", ".") . " debitado com sucesso!",
            "new_balance" => (float)$wallet->balance_ds
        ]);
    }

    /**
     * API: Adicionar ativo ao aluno
     */
    public function addAsset(): void
    {
        $data = filter_input_array(INPUT_POST, FILTER_SANITIZE_FULL_SPECIAL_CHARS);

        $studentId = (int)($data["student_id"] ?? 0);
        $boardPositionId = (int)($data["board_position_id"] ?? 0);

        if ($studentId <= 0 || $boardPositionId <= 0) {
            $this->json(["error" => "Dados inválidos."]);
            return;
        }

        // Verifica se aluno pertence à escola
        $student = (new ModelStudent())
            ->find("id = :id AND school_id = :school_id AND deleted_at IS NULL", "id={$studentId}&school_id={$this->school->id}")
            ->fetch();

        if (!$student) {
            $this->json(["error" => "Aluno não encontrado."]);
            return;
        }

        // Busca sessão ativa ou cria uma
        $sessionModel = new ModelGameSession();
        $session = $sessionModel->findActiveByStudent($studentId);

        if (!$session) {
            // Cria carteira se não existir
            $walletModel = new ModelWallet();
            $wallet = $walletModel->findByStudent($studentId);
            if (!$wallet) {
                $wallet = $walletModel->bootstrap($studentId, 500.00);
                $wallet->save();
                $wallet = $walletModel->findByStudent($studentId);
            }

            $session = $sessionModel->bootstrap($studentId, (float)$wallet->balance_ds);
            if (!$session->save()) {
                $this->json(["error" => "Erro ao criar sessão do jogo."]);
                return;
            }
            $session = $sessionModel->findActiveByStudent($studentId);
        }

        // Busca dados do ativo no tabuleiro
        $boardItem = (new ModelGameBoard())->find("position = :pos", "pos={$boardPositionId}")->fetch();

        if (!$boardItem || $boardItem->type !== 'ativo') {
            $this->json(["error" => "Ativo inválido."]);
            return;
        }

        // Verifica se já possui este ativo
        $existingAsset = (new ModelGameAsset())
            ->find("session_id = :sid AND board_position_id = :bid", "sid={$session->id}&bid={$boardPositionId}")
            ->fetch();

        if ($existingAsset) {
            $this->json(["error" => "Aluno já possui este ativo."]);
            return;
        }

        // Cria o ativo
        $asset = (new ModelGameAsset())->bootstrap(
            (int)$session->id,
            $boardPositionId,
            $boardItem->name,
            (float)$boardItem->purchase_price,
            (float)$boardItem->weekly_yield_percent,
            (int)$session->current_week
        );

        if (!$asset->save()) {
            $this->json(["error" => "Erro ao adicionar ativo."]);
            return;
        }

        // Registra no histórico
        (new ModelGameProgress())->bootstrap(
            (int)$session->id,
            'admin_add_asset',
            "Ativo adicionado administrativamente: {$boardItem->name}",
            (int)$session->current_week,
            (float)$session->balance_ds,
            (float)$session->balance_ds,
            (float)$boardItem->purchase_price,
            ["admin_id" => $this->user->id, "asset_name" => $boardItem->name]
        )->save();

        $this->json([
            "success" => true,
            "message" => "Ativo '{$boardItem->name}' adicionado com sucesso!"
        ]);
    }

    /**
     * API: Remover ativo do aluno
     */
    public function removeAsset(): void
    {
        $data = filter_input_array(INPUT_POST, FILTER_SANITIZE_FULL_SPECIAL_CHARS);

        $assetId = (int)($data["asset_id"] ?? 0);
        $studentId = (int)($data["student_id"] ?? 0);

        if ($assetId <= 0 || $studentId <= 0) {
            $this->json(["error" => "Dados inválidos."]);
            return;
        }

        // Verifica se aluno pertence à escola
        $student = (new ModelStudent())
            ->find("id = :id AND school_id = :school_id AND deleted_at IS NULL", "id={$studentId}&school_id={$this->school->id}")
            ->fetch();

        if (!$student) {
            $this->json(["error" => "Aluno não encontrado."]);
            return;
        }

        // Busca sessão do aluno
        $session = (new ModelGameSession())->findActiveByStudent($studentId);

        if (!$session) {
            $this->json(["error" => "Aluno não possui sessão ativa."]);
            return;
        }

        // Busca ativo
        $asset = (new ModelGameAsset())
            ->find("id = :id AND session_id = :sid", "id={$assetId}&sid={$session->id}")
            ->fetch();

        if (!$asset) {
            $this->json(["error" => "Ativo não encontrado."]);
            return;
        }

        $assetName = $asset->asset_name;

        // Remove o ativo
        if (!$asset->destroy()) {
            $this->json(["error" => "Erro ao remover ativo."]);
            return;
        }

        // Registra no histórico
        (new ModelGameProgress())->bootstrap(
            (int)$session->id,
            'admin_remove_asset',
            "Ativo removido administrativamente: {$assetName}",
            (int)$session->current_week,
            (float)$session->balance_ds,
            (float)$session->balance_ds,
            0,
            ["admin_id" => $this->user->id, "asset_name" => $assetName]
        )->save();

        $this->json([
            "success" => true,
            "message" => "Ativo '{$assetName}' removido com sucesso!"
        ]);
    }

    /**
     * API: Transferir ativo para outro aluno
     */
    public function transferAsset(): void
    {
        $data = filter_input_array(INPUT_POST, FILTER_SANITIZE_FULL_SPECIAL_CHARS);

        $assetId = (int)($data["asset_id"] ?? 0);
        $fromStudentId = (int)($data["from_student_id"] ?? 0);
        $toStudentId = (int)($data["to_student_id"] ?? 0);

        if ($assetId <= 0 || $fromStudentId <= 0 || $toStudentId <= 0) {
            $this->json(["error" => "Dados inválidos."]);
            return;
        }

        if ($fromStudentId === $toStudentId) {
            $this->json(["error" => "Não é possível transferir para o mesmo aluno."]);
            return;
        }

        // Verifica se ambos alunos pertencem à escola
        $fromStudent = (new ModelStudent())
            ->find("id = :id AND school_id = :school_id AND deleted_at IS NULL", "id={$fromStudentId}&school_id={$this->school->id}")
            ->fetch();

        $toStudent = (new ModelStudent())
            ->find("id = :id AND school_id = :school_id AND deleted_at IS NULL", "id={$toStudentId}&school_id={$this->school->id}")
            ->fetch();

        if (!$fromStudent || !$toStudent) {
            $this->json(["error" => "Aluno não encontrado."]);
            return;
        }

        // Busca sessão do aluno origem
        $fromSession = (new ModelGameSession())->findActiveByStudent($fromStudentId);

        if (!$fromSession) {
            $this->json(["error" => "Aluno de origem não possui sessão ativa."]);
            return;
        }

        // Busca ou cria sessão do aluno destino
        $sessionModel = new ModelGameSession();
        $toSession = $sessionModel->findActiveByStudent($toStudentId);

        if (!$toSession) {
            // Cria carteira se não existir
            $walletModel = new ModelWallet();
            $wallet = $walletModel->findByStudent($toStudentId);
            if (!$wallet) {
                $wallet = $walletModel->bootstrap($toStudentId, 500.00);
                $wallet->save();
                $wallet = $walletModel->findByStudent($toStudentId);
            }

            $toSession = $sessionModel->bootstrap($toStudentId, (float)$wallet->balance_ds);
            if (!$toSession->save()) {
                $this->json(["error" => "Erro ao criar sessão para aluno destino."]);
                return;
            }
            $toSession = $sessionModel->findActiveByStudent($toStudentId);
        }

        // Busca ativo
        $asset = (new ModelGameAsset())
            ->find("id = :id AND session_id = :sid", "id={$assetId}&sid={$fromSession->id}")
            ->fetch();

        if (!$asset) {
            $this->json(["error" => "Ativo não encontrado."]);
            return;
        }

        // Verifica se aluno destino já possui este ativo
        $existingAsset = (new ModelGameAsset())
            ->find("session_id = :sid AND board_position_id = :bid", "sid={$toSession->id}&bid={$asset->board_position_id}")
            ->fetch();

        if ($existingAsset) {
            $this->json(["error" => "Aluno destino já possui este ativo."]);
            return;
        }

        $assetName = $asset->asset_name;

        // Transfere o ativo (atualiza session_id)
        $asset->session_id = $toSession->id;
        $asset->purchased_at_week = $toSession->current_week;

        if (!$asset->save()) {
            $this->json(["error" => "Erro ao transferir ativo."]);
            return;
        }

        // Registra no histórico do aluno origem
        (new ModelGameProgress())->bootstrap(
            (int)$fromSession->id,
            'admin_transfer_asset_out',
            "Ativo transferido para {$toStudent->name}: {$assetName}",
            (int)$fromSession->current_week,
            (float)$fromSession->balance_ds,
            (float)$fromSession->balance_ds,
            0,
            ["admin_id" => $this->user->id, "asset_name" => $assetName, "to_student_id" => $toStudentId]
        )->save();

        // Registra no histórico do aluno destino
        (new ModelGameProgress())->bootstrap(
            (int)$toSession->id,
            'admin_transfer_asset_in',
            "Ativo recebido de {$fromStudent->name}: {$assetName}",
            (int)$toSession->current_week,
            (float)$toSession->balance_ds,
            (float)$toSession->balance_ds,
            0,
            ["admin_id" => $this->user->id, "asset_name" => $assetName, "from_student_id" => $fromStudentId]
        )->save();

        $this->json([
            "success" => true,
            "message" => "Ativo '{$assetName}' transferido para {$toStudent->name} com sucesso!"
        ]);
    }

    /**
     * API: Atualizar investimentos do aluno
     */
    public function updateInvestments(): void
    {
        $data = filter_input_array(INPUT_POST, FILTER_SANITIZE_FULL_SPECIAL_CHARS);

        $studentId = (int)($data["student_id"] ?? 0);
        $rendaFixa = (float)($data["renda_fixa"] ?? 0);
        $multimercado = (float)($data["multimercado"] ?? 0);
        $rendaVariavel = (float)($data["renda_variavel"] ?? 0);
        $cambial = (float)($data["cambial"] ?? 0);

        if ($studentId <= 0) {
            $this->json(["error" => "Dados inválidos."]);
            return;
        }

        // Verifica valores negativos
        if ($rendaFixa < 0 || $multimercado < 0 || $rendaVariavel < 0 || $cambial < 0) {
            $this->json(["error" => "Valores de investimento não podem ser negativos."]);
            return;
        }

        // Verifica se aluno pertence à escola
        $student = (new ModelStudent())
            ->find("id = :id AND school_id = :school_id AND deleted_at IS NULL", "id={$studentId}&school_id={$this->school->id}")
            ->fetch();

        if (!$student) {
            $this->json(["error" => "Aluno não encontrado."]);
            return;
        }

        // Busca sessão do aluno
        $session = (new ModelGameSession())->findActiveByStudent($studentId);

        if (!$session) {
            $this->json(["error" => "Aluno não possui sessão ativa."]);
            return;
        }

        $oldTotal = (float)$session->investment_total;
        $newTotal = $rendaFixa + $multimercado + $rendaVariavel + $cambial;

        // Atualiza investimentos
        $session->investment_renda_fixa = $rendaFixa;
        $session->investment_multimercado = $multimercado;
        $session->investment_renda_variavel = $rendaVariavel;
        $session->investment_cambial = $cambial;
        $session->investment_total = $newTotal;

        if (!$session->save()) {
            $this->json(["error" => "Erro ao atualizar investimentos."]);
            return;
        }

        // Registra no histórico
        (new ModelGameProgress())->bootstrap(
            (int)$session->id,
            'admin_update_investments',
            "Investimentos atualizados administrativamente",
            (int)$session->current_week,
            (float)$session->balance_ds,
            (float)$session->balance_ds,
            abs($newTotal - $oldTotal),
            [
                "admin_id" => $this->user->id,
                "old_total" => $oldTotal,
                "new_total" => $newTotal,
                "renda_fixa" => $rendaFixa,
                "multimercado" => $multimercado,
                "renda_variavel" => $rendaVariavel,
                "cambial" => $cambial
            ]
        )->save();

        $this->json([
            "success" => true,
            "message" => "Investimentos atualizados com sucesso!",
            "new_total" => $newTotal
        ]);
    }

    /**
     * API: Buscar histórico de rendimentos (cron)
     */
    public function yieldsHistory(): void
    {
        $data = filter_input_array(INPUT_GET, FILTER_SANITIZE_FULL_SPECIAL_CHARS);

        $studentId = (int)($data["student_id"] ?? 0);
        $limit = (int)($data["limit"] ?? 30);

        if ($studentId <= 0) {
            $this->json(["error" => "Dados inválidos."]);
            return;
        }

        // Verifica se aluno pertence à escola
        $student = (new ModelStudent())
            ->find("id = :id AND school_id = :school_id AND deleted_at IS NULL", "id={$studentId}&school_id={$this->school->id}")
            ->fetch();

        if (!$student) {
            $this->json(["error" => "Aluno não encontrado."]);
            return;
        }

        // Busca sessão do aluno
        $session = (new ModelGameSession())->findActiveByStudent($studentId);

        if (!$session) {
            $this->json(["success" => true, "history" => []]);
            return;
        }

        // Busca histórico de rendimentos (week_advance)
        $history = (new ModelGameProgress())
            ->find("session_id = :sid AND event_type = :type", "sid={$session->id}&type=week_advance")
            ->order("created_at DESC")
            ->limit($limit)
            ->fetch(true);

        $result = [];
        if ($history) {
            foreach ($history as $item) {
                $meta = json_decode($item->meta ?? '{}', true);
                $result[] = [
                    "id" => $item->id,
                    "week" => $item->week_number,
                    "description" => $item->description,
                    "asset_income" => $meta["asset_income"] ?? 0,
                    "fund_income" => $meta["fund_income"] ?? 0,
                    "market_rates" => $meta["market_rates"] ?? [],
                    "created_at" => $item->created_at
                ];
            }
        }

        $this->json(["success" => true, "history" => $result]);
    }

    /**
     * API: Buscar histórico completo de transações
     */
    public function transactionHistory(): void
    {
        $data = filter_input_array(INPUT_GET, FILTER_SANITIZE_FULL_SPECIAL_CHARS);

        $studentId = (int)($data["student_id"] ?? 0);
        $type = trim($data["type"] ?? "");
        $limit = (int)($data["limit"] ?? 50);

        if ($studentId <= 0) {
            $this->json(["error" => "Dados inválidos."]);
            return;
        }

        // Verifica se aluno pertence à escola
        $student = (new ModelStudent())
            ->find("id = :id AND school_id = :school_id AND deleted_at IS NULL", "id={$studentId}&school_id={$this->school->id}")
            ->fetch();

        if (!$student) {
            $this->json(["error" => "Aluno não encontrado."]);
            return;
        }

        // Busca sessão do aluno
        $session = (new ModelGameSession())->findActiveByStudent($studentId);

        if (!$session) {
            $this->json(["success" => true, "history" => []]);
            return;
        }

        // Busca histórico
        $progressModel = new ModelGameProgress();
        if (!empty($type)) {
            $history = $progressModel
                ->find("session_id = :sid AND event_type = :type", "sid={$session->id}&type={$type}")
                ->order("created_at DESC")
                ->limit($limit)
                ->fetch(true);
        } else {
            $history = $progressModel
                ->find("session_id = :sid", "sid={$session->id}")
                ->order("created_at DESC")
                ->limit($limit)
                ->fetch(true);
        }

        $result = [];
        if ($history) {
            foreach ($history as $item) {
                $result[] = [
                    "id" => $item->id,
                    "type" => $item->event_type,
                    "description" => $item->description,
                    "week" => $item->week_number,
                    "balance_before" => (float)$item->balance_before,
                    "balance_after" => (float)$item->balance_after,
                    "amount" => (float)$item->amount_involved,
                    "meta" => json_decode($item->meta ?? '{}', true),
                    "created_at" => $item->created_at
                ];
            }
        }

        $this->json(["success" => true, "history" => $result]);
    }

    /**
     * Helper: Retorna JSON e encerra
     */
    private function json(array $data): void
    {
        header("Content-Type: application/json; charset=UTF-8");
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }
}
