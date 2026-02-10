# 🗄️ Schema Resumido - Bebá do Din Din

Este documento serve como referência rápida para o Agente PHP entender a estrutura do banco de dados `db_beabadodindin`.

## 🔑 Entidades de Acesso e Usuários
*   **users**: Cadastro principal de acesso.
    *   `id`, `name`, `email`, `password_hash`.
    *   `role`: enum('admin', 'gestor_escola', 'responsavel', 'professor').
*   **teachers**: Professores vinculados a escolas.
    *   Relaciona `user_id` e `school_id`.
*   **guardians**: Responsáveis pelos alunos.
    *   Relaciona `user_id` e `student_id`. Unique por `email` + `student_id`.

## 🏫 Estrutura Escolar
*   **schools**: Cadastro de Instituições (id, name).
*   **classrooms**: Turmas vinculadas a escolas.
    *   `school_id`, `name`, `grade_year`.
*   **students**: Alunos (id, school_id, classroom_id, name).
*   **school_user**: Tabela pivot que vincula usuários (Gestores/Admins) a escolas.

## 📚 Conteúdo Pedagógico
*   **tracks**: Trilhas de aprendizado (id, name).
*   **modules**: Módulos dentro de trilhas.
    *   `track_id`, `title`, `ordination`, `reward` (D$).
*   **lessons**: Aulas.
    *   `module_id`, `title`, `video_url`, `pdf_url`, `ord`.
*   **dynamics**: Dinâmicas de aula vinculadas a `lessons`.
*   **lesson_completions**: Log de conclusão de aulas por aluno.

## 📝 Avaliações e Progresso
*   **tests**: Questões vinculadas aos módulos.
    *   `answers`: Coluna **JSON** contendo as alternativas e flag `is_correct`.
*   **test_attempts**: Tentativas de realização de testes.
    *   `score`, `percentage`, `passed`, `answers` (JSON das respostas dadas).
*   **progress_snapshots**: Tabela de cache para progresso percentual do aluno por módulo.
*   **progress_events**: Log detalhado de eventos de progresso.

## 💰 Economia e Gamificação (D$)
*   **wallets**: Saldo atual do aluno (`balance_ds`).
*   **transactions**: Histórico financeiro (D$).
    *   `type`: enum('earned', 'spent').
    *   `reason`: enum('lesson_complete', 'exam_pass', 'mission_reward', 'purchase_item', etc).
*   **missions**: Missões configuradas pela escola.
    *   `rules`: Coluna **JSON** com as metas.
*   **mission_completions**: Log de missões concluídas.

## 🎮 Game de Investimento (Tabuleiro)
*   **invest_sessions**: Estado atual do jogo do aluno.
    *   `current_position`, `balance_ds`, `investment_total`, `game_state` (JSON).
*   **invest_assets**: Ativos comprados no tabuleiro (Fones, Bike, etc).
*   **invest_board_config**: Configuração estática das casas do tabuleiro (preços e rendimentos).
*   **invest_funds_config**: Regras dos fundos (Renda Fixa, Variável, etc).
*   **invest_progress**: Log de cada jogada/transação dentro do game.

## 🛠️ Suporte e Comunicação
*   **support_tickets**: Chamados de suporte.
    *   `messages`: Coluna **JSON** com o histórico de mensagens e autores.
*   **news**: Mural de avisos.
    *   `audience`: enum('all', 'responsavel', 'aluno', 'gestor_escola').
*   **faqs**: Perguntas frequentes por público.

---
**Nota para o Agente:** Ao realizar queries, priorize o uso dos IDs para relacionamentos (Foreign Keys) e sempre verifique o campo `deleted_at` para tabelas que utilizam Soft Deletes (students, lessons, classrooms).