# 🎯 Tarefa
Você é um **arquiteto PHP** responsável por gerar **todas as classes da camada de Serviços (Application/Use Cases)** do projeto **Beabá do DinDin**.

## Regras Globais
- Linguagem: **PHP 8.2+**, `declare(strict_types=1);`, **PSR-12**.
- **Namespace base:** `Source\Services\{Contexto}` (ex.: `Source\Services\Learning`).
- **Padrão dos casos de uso:** classe `final`, método público `handle(<CommandDTO>): <ResultDTO>`.
- **Entrada/Saída:** sempre via **DTOs** (`DTO\*Command.php`, `DTO\*Result.php`).
- **Exceções específicas** por caso (`Exceptions\*Exception.php`).
- **Sem acesso direto a SQL** nem renderização de views. Persistência via **Repositórios (interfaces)**.
- **Transações**: onde indicado abaixo, encapsular no service (abrir/commit/rollback).
- **Idempotência** quando aplicável (não duplicar conclusão/lançamento).
- **Eventos de domínio**: expor um `DomainEventBus` (interface) e disparar quando indicado.
- **Injeção por construtor** de todas as dependências (repositórios, integrações, event bus).
- **Mensageria/Logs**: retornar mensagens no ResultDTO; logar falhas via interface `Logger` (se existir) sem acoplar a implementação.

## Pastas e Arquivos
Para cada serviço: criar **4 arquivos** (Service, CommandDTO, ResultDTO, Exception) no caminho:

source/Services/{Contexto}/{NomeCaso}.php
source/Services/{Contexto}/DTO/{NomeCaso}Command.php
source/Services/{Contexto}/DTO/{NomeCaso}Result.php
source/Services/{Contexto}/Exceptions/{NomeCaso}Exception.php


## Convenções de Tipos e Dependências
- Repositórios (interfaces) em:
  - `Source\Models\App\Repositories\*Repository`
  - `Source\Models\System\Repositories\*Repository`
- Integrações (interfaces) em:
  - `Source\Integrations\{IA|Mail|WhatsApp|Storage}\*`
- Exemplos de utilitários (se existirem): `Source\Support\Log`, `Source\Support\Message`.
- Para transações, use o **abstrator do projeto** (ex.: `Source\Core\Connect` → `PDO`). Se não existir um `TransactionManager`, defina um pequeno wrapper de transação no próprio service, sempre protegendo `rollback()` em caso de exceção.

---

## Catálogo de Serviços a Gerar

### 1) Learning (Aulas/Módulos)
**1.1 `CompleteLesson`**
- **Objetivo:** concluir aula, **criar Transaction(earned)**, atualizar progresso/previsão, emitir evento.
- **Command:** `{ lessonId:int, studentId:int }`
- **Result:** `{ success:bool, earnedDs:int, walletBalance:int, moduleProgress:int, forecastEndAt:?DateTimeInterface, message:string }`
- **Repos:** `LessonRepository`, `WalletRepository`, `ProgressRepository`
- **Evento:** `LessonCompleted`
- **Transação:** **Sim**
- **Regras:** idempotência (se já concluída, não gerar nova transação).

**1.2 `UnlockExamGate`**
- **Objetivo:** verificar/liberar prova do módulo (100% aulas concluídas).
- **Command:** `{ moduleId:int, studentId:int }`
- **Result:** `{ unlocked:bool, missingLessons:int[] }`
- **Repos:** `ModuleRepository`, `LessonRepository`
- **Transação:** Não

**1.3 `RecordMaterialDownload`**
- **Objetivo:** registrar download/engajamento de material da aula.
- **Command:** `{ lessonId:int, studentId:int }`
- **Result:** `{ recorded:bool }`
- **Repos:** `EngagementRepository`
- **Transação:** Não

---

### 2) Exams (Provas/Tentativas)
**2.1 `StartExam`**
- **Objetivo:** iniciar tentativa se gate liberado.
- **Command:** `{ examId:int, studentId:int }`
- **Result:** `{ allowed:bool, attemptId:?int, startedAt:?DateTimeInterface, reason:?string }`
- **Repos:** `ExamRepository`, `AttemptRepository`, `LessonRepository`
- **Transação:** **Sim**

**2.2 `SubmitExam`**
- **Objetivo:** corrigir, salvar tentativa, **creditar D$ se aprovado**, gerar feedback.
- **Command:** `{ attemptId:int, answers:array }`
- **Result:** `{ score:int, passed:bool, earnedDs:int, walletBalance:int, feedback:array }`
- **Repos:** `AttemptRepository`, `ExamRepository`, `WalletRepository`
- **Eventos:** `ExamSubmitted`, `ExamPassed`
- **Transação:** **Sim**

---

### 3) Wallet (DinDins)
**3.1 `ConvertToIACredits`**
- **Objetivo:** converter **D$ → créditos IA** conforme taxa configurada.
- **Command:** `{ studentId:int, amountDs:int }`
- **Result:** `{ creditsAdded:int, walletBalance:int, iaBalance:int }`
- **Repos:** `WalletRepository`, `IACreditRepository`, `ConfigRepository`
- **Evento:** `WalletConvertedToIA`
- **Transação:** **Sim**
- **Regras:** validar saldo suficiente; atomicidade (débito + crédito).

**3.2 `AdjustBalance`** *(Admin)*
- **Objetivo:** ajuste administrativo de DinDins.
- **Command:** `{ studentId:int, deltaDs:int, reason:string }`
- **Result:** `{ newBalance:int }`
- **Repos:** `WalletRepository`
- **Transação:** **Sim**

---

### 4) IA (Mentor Financeiro)
**4.1 `Interact`**
- **Objetivo:** registrar interação, consumir créditos, chamar provedor IA, aplicar guardrails.
- **Command:** `{ studentId:int, mode:string, prompt:string }`
- **Result:** `{ interactionId:int, creditsSpent:int, status:string, responsePreview:string }`
- **Repos:** `IACreditRepository`, `IAInteractionRepository`
- **Integração:** `IAClient`
- **Evento:** `IAInteractionCreated`
- **Transação:** **Sim**
- **Regras:** checar saldo; normalizar prompt; registrar flags de segurança.

**4.2 `ApproveForRewards`** *(Fase 3)*
- **Objetivo:** aprovar interação elegível e **conceder D$**.
- **Command:** `{ interactionId:int, reviewerId:int }`
- **Result:** `{ earnedDs:int, walletBalance:int }`
- **Repos:** `IAInteractionRepository`, `WalletRepository`
- **Transação:** **Sim**

---

### 5) School (Gestão da Escola)
**5.1 `GrantIACredits`**
- **Objetivo:** conceder créditos IA a alunos (lote).
- **Command:** `{ schoolId:int, items:[{studentId:int, credits:int}] }`
- **Result:** `{ processed:int, failures:[{studentId:int, reason:string}] }`
- **Repos:** `StudentRepository`, `IACreditRepository`, `AuditRepository`
- **Evento:** `IACreditsGranted`
- **Transação:** **Sim**
- **Regras:** validar se `student.school_id == schoolId`.

**5.2 `ImportStudents`**
- **Objetivo:** importar alunos de CSV/XLSX.
- **Command:** `{ schoolId:int, filePath:string, mapping:array }`
- **Result:** `{ created:int, updated:int, rejected:int }`
- **Repos:** `StudentRepository`, `ClassroomRepository`
- **Transação:** **Sim**

---

### 6) Reports (Relatórios)
**6.1 `GenerateEngagement`**
- **Objetivo:** calcular agregados (diário/semanal/mensal).
- **Command:** `{ period:string, dateFrom:DateTimeInterface, dateTo:DateTimeInterface, schoolId:?int }`
- **Result:** `{ rows:int }`
- **Repo:** `EngagementRepository`
- **Transação:** Não

**6.2 `GenerateBNCC`**
- **Objetivo:** consolidar BNCC/ENEF por período e escola.
- **Command:** `{ schoolId:int, dateFrom:DateTimeInterface, dateTo:DateTimeInterface }`
- **Result:** `{ fileUrl:string }`
- **Repos:** `ModuleRepository`, `ProgressRepository`
- **Integrações:** `StorageClient`, `PdfGenerator`
- **Transação:** Não

**6.3 `GenerateParentMonthly`**
- **Objetivo:** gerar e enviar relatório mensal aos responsáveis.
- **Command:** `{ month:string(YYYY-MM), schoolId:?int }`
- **Result:** `{ generated:int, sent:int }`
- **Repos:** `ParentReportRepository`, `StudentRepository`
- **Integrações:** `Mailer`, `WhatsAppProvider`, `StorageClient`
- **Transação:** **Sim**

---

### 7) Ranking
**7.1 `BuildSnapshot`**
- **Objetivo:** gerar snapshot de ranking (classe/escola/municipal).
- **Command:** `{ scope:string, period:string|DateTimeInterface, schoolId:?int, classroomId:?int }`
- **Result:** `{ snapshotId:int, count:int }`
- **Repos:** `RankingSnapshotRepository`, `WalletRepository`, `AttemptsReadModel`
- **Transação:** **Sim**

---

### 8) Content
**8.1 `PublishNews`**
- **Objetivo:** publicar novidade/evento e notificar audiência.
- **Command:** `{ title:string, body:string, audience:string, startsAt:?DateTimeInterface, endsAt:?DateTimeInterface }`
- **Result:** `{ newsId:int, notified:int }`
- **Repo:** `NewsRepository`
- **Integrações:** `Mailer`/`WhatsAppProvider` (opcional fila)
- **Transação:** **Sim**

---

### 9) Support
**9.1 `OpenTicket`**
- **Objetivo:** abrir chamado.
- **Command:** `{ schoolId:int, requesterRole:string, subject:string, message:string }`
- **Result:** `{ ticketId:int }`
- **Repo:** `SupportTicketRepository`
- **Transação:** **Sim**

**9.2 `ReplyTicket`**
- **Objetivo:** responder e atualizar status.
- **Command:** `{ ticketId:int, authorId:int, message:string, status:?string }`
- **Result:** `{ status:string }`
- **Repo:** `SupportTicketRepository`
- **Transação:** **Sim**

---

### 10) System
**10.1 `PruneOldStuff`**
- **Objetivo:** limpeza (logs/sessions/tmp).
- **Command:** `{ keepDays:int }`
- **Result:** `{ removed:int }`
- **Repo:** `SystemHousekeepingRepository`
- **Transação:** Não

**10.2 `NotifyUpcomingRenewals`**
- **Objetivo:** alertar renovações de licença.
- **Command:** `{ horizonDays:int }`
- **Result:** `{ notified:int }`
- **Repos:** `LicenseRepository`, `SchoolRepository`
- **Integrações:** `Mailer`/`WhatsAppProvider`
- **Transação:** Não

---

## Requisitos de Qualidade por Classe
- Docblocks breves no service e DTOs.
- Tipagem estrita em todos os parâmetros/retornos.
- **Validações** de pré-condição no início do `handle()`.
- **Rollback garantido** em catch; nunca deixar transação aberta.
- **Mensagens claras** no `ResultDTO` para UI.
- **Sem dependência circular** entre Services.
- **Sem lógica de apresentação** (nada de HTML/strings de view).

## Entrega
- Criar todos os arquivos listados acima nos **caminhos corretos**.
- Garantir que *use statements* apontem para os **namespaces reais** do projeto.
- Ao finalizar, exibir um **resumo** com: serviços criados, dependências usadas e pontos onde a aplicação precisa de **interfaces ausentes** para compilar (se houver).

> **Importante:** Se algum repositório/integração citado não existir, **defina apenas a interface e os métodos esperados** no `use`/docblock e prossiga com o service (não mude o contrato).
