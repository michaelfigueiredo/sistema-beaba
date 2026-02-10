<?php $this->layout("email/_theme", ["title" => "Novo Contato - Beaba do DinDin"]); ?>

<h2 style="color: #111827; font-size: 20px; font-weight: 700; margin: 0 0 24px 0;">Novo Contato Recebido</h2>

<p style="font-size: 16px; color: #374151; margin: 0 0 24px 0;">
    Voce recebeu uma nova mensagem de contato atraves do site Beaba do DinDin.
</p>

<div style="background-color: #f9fafb; border-left: 4px solid #E95F1F; padding: 20px; border-radius: 8px; margin-bottom: 24px;">
    <h3 style="font-size: 16px; font-weight: 700; color: #111827; margin: 0 0 16px 0;">Dados do Contato:</h3>

    <table style="width: 100%; border-collapse: collapse;">
        <tr>
            <td style="padding: 8px 0; font-weight: 600; color: #374151; width: 120px;">Nome:</td>
            <td style="padding: 8px 0; color: #1f2937;"><?= $nome; ?></td>
        </tr>
        <tr>
            <td style="padding: 8px 0; font-weight: 600; color: #374151;">E-mail:</td>
            <td style="padding: 8px 0; color: #1f2937;">
                <a href="mailto:<?= $email; ?>" style="color: #E95F1F; text-decoration: none;"><?= $email; ?></a>
            </td>
        </tr>
        <tr>
            <td style="padding: 8px 0; font-weight: 600; color: #374151;">Telefone:</td>
            <td style="padding: 8px 0; color: #1f2937;"><?= $telefone; ?></td>
        </tr>
    </table>
</div>

<?php if (!empty($mensagem)): ?>
<div style="background-color: #ffffff; border: 1px solid #e5e7eb; padding: 20px; border-radius: 8px; margin-bottom: 24px;">
    <h3 style="font-size: 16px; font-weight: 700; color: #111827; margin: 0 0 12px 0;">Mensagem:</h3>
    <p style="font-size: 15px; color: #374151; line-height: 1.6; margin: 0; white-space: pre-wrap;"><?= nl2br($mensagem); ?></p>
</div>
<?php endif; ?>

<div style="background-color: #eff6ff; border: 1px solid #bfdbfe; padding: 16px; border-radius: 8px; margin-bottom: 24px;">
    <p style="font-size: 14px; color: #1e40af; margin: 0;">
        <strong>Acao recomendada:</strong> Responda este contato o mais rapido possivel para garantir um atendimento de qualidade.
    </p>
</div>

<p style="font-size: 14px; color: #6b7280; margin: 0;">
    <strong>Data/Hora:</strong> <?= date('d/m/Y H:i:s'); ?>
</p>
