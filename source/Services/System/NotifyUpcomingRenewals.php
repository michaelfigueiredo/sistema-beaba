<?php

declare(strict_types=1);

namespace Source\Services\System;

use DateTimeImmutable;
use Exception;
use Source\Services\System\DTO\NotifyUpcomingRenewalsCommand;
use Source\Services\System\DTO\NotifyUpcomingRenewalsResult;
use Source\Services\System\Exceptions\NotifyUpcomingRenewalsException;
use Source\Models\System\License\ModelLicense;
use Source\Models\System\School\ModelSchool;
use Source\Integrations\Mail\Mailer;
use Source\Integrations\WhatsApp\WhatsAppProvider;

/**
 * Service: NotifyUpcomingRenewals
 *
 * Objetivo: alertar escolas sobre renovações de licença que expiram em breve
 */
final class NotifyUpcomingRenewals
{
    public function __construct(
        private ModelLicense $licenseModel,
        private ModelSchool $schoolModel,
        private Mailer $mailer,
        private WhatsAppProvider $whatsApp
    ) {
    }

    /**
     * Executa a notificação
     *
     * @throws NotifyUpcomingRenewalsException
     */
    public function handle(NotifyUpcomingRenewalsCommand $command): NotifyUpcomingRenewalsResult
    {
        try {
            $now = new DateTimeImmutable();
            $horizonDate = $now->modify("+{$command->horizonDays} days");

            // Buscar licenças que expiram até a data limite
            $licenses = $this->licenseModel
                ->find("expires_at <= :limit", "limit={$horizonDate->format('Y-m-d')}")
                ->fetch(true);

            $notified = 0;

            if ($licenses) {
                foreach ($licenses as $license) {
                    $school = $this->schoolModel->findById($license->school_id);
                    if (!$school) {
                        continue;
                    }

                    // Enviar notificação por e-mail
                    $this->mailer->send(
                        $school->email ?? "admin@school.local",
                        "Aviso: Renovação de Licença",
                        "Sua licença expira em {$license->expires_at}. Entre em contato para renovar."
                    );

                    // Enviar notificação por WhatsApp (se disponível)
                    if (!empty($school->whatsapp)) {
                        $this->whatsApp->send(
                            $school->whatsapp,
                            "⚠️ Sua licença expira em {$license->expires_at}. Por favor, providencie a renovação."
                        );
                    }

                    $notified++;
                }
            }

            return new NotifyUpcomingRenewalsResult($notified);
        } catch (Exception $e) {
            throw new NotifyUpcomingRenewalsException(
                "Erro ao notificar renovações: " . $e->getMessage(),
                500,
                $e
            );
        }
    }
}
