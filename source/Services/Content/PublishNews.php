<?php

declare(strict_types=1);

namespace Source\Services\Content;

use Exception;
use Source\Core\Connect;
use Source\Models\System\News\ModelNews;
use Source\Services\Content\DTO\PublishNewsCommand;
use Source\Services\Content\DTO\PublishNewsResult;
use Source\Services\Content\Exceptions\PublishNewsException;
use Source\Integrations\Mail\Mailer;
use Source\Integrations\WhatsApp\WhatsAppProvider;

/**
 * Service PublishNews
 *
 * Publica uma notícia/evento e notifica a audiência (e-mail/WhatsApp).
 */
final class PublishNews
{
    private ModelNews $news;
    private ?Mailer $mailer;
    private ?WhatsAppProvider $whatsapp;

    public function __construct(
        ModelNews $news,
        ?Mailer $mailer = null,
        ?WhatsAppProvider $whatsapp = null
    ) {
        $this->news     = $news;
        $this->mailer   = $mailer;
        $this->whatsapp = $whatsapp;
    }

    public function handle(PublishNewsCommand $command): PublishNewsResult
    {
        $pdo = Connect::getInstance();

        try {
            $pdo->beginTransaction();

            // converter datas (se existirem) para string
            $startsAt = $command->startsAt?->format("Y-m-d H:i:s");
            $endsAt   = $command->endsAt?->format("Y-m-d H:i:s");

            // criar notícia (ordem correta dos parâmetros)
            $news = (new ModelNews())->bootstrap(
                $command->title,
                $command->body,
                $startsAt,
                $endsAt,
                $command->audience
            );

            if (!$news || !$news->save()) {
                $errorMsg = $news?->message()?->getText() ?? "Erro desconhecido.";
                throw new PublishNewsException("Erro ao salvar notícia: {$errorMsg}");
            }

            $newsId = (int) $news->id;
            $notified = 0;

            // envio opcional
            if ($this->mailer || $this->whatsapp) {
                $message = "[Beabá do DinDin] {$command->title}\n\n{$command->body}";

                if ($this->mailer) {
                    $this->mailer->send("audience@beaba.com", $command->title, $command->body);
                    $notified++;
                }

                if ($this->whatsapp) {
                    $this->whatsapp->send("audience-group", $message);
                    $notified++;
                }
            }

            $pdo->commit();

            return new PublishNewsResult(
                true,
                $newsId,
                $notified,
                "Notícia publicada com sucesso."
            );
        } catch (Exception $e) {
            $pdo->rollBack();
            throw new PublishNewsException($e->getMessage(), (int)$e->getCode(), $e);
        }
    }
}
