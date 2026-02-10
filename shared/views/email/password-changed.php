<?php $this->layout("_theme"); ?>

<h2 style="text-align: left;">Sua senha foi alterada, <?= $first_name; ?>!</h2>

<p style="text-align: left;">
    Confirmamos que sua senha foi alterada com sucesso em <strong><?= $change_date; ?></strong>.
</p>

<div style="background-color: #fef3c7; border: 1px solid #fbbf24; border-radius: 8px; padding: 20px; margin: 24px 0;">
    <h3 style="margin: 0 0 16px 0; color: #92400e; font-size: 18px; text-align: left;">
        <span style="font-size: 24px;">⚠️</span> Alerta de Segurança
    </h3>
    <p style="margin: 0; color: #92400e; text-align: left;">
        Se você <strong>não solicitou</strong> esta alteração de senha, entre em contato com nosso suporte <strong>imediatamente</strong>, pois sua conta pode estar comprometida.
    </p>
</div>

<div style="background-color: #f9fafb; border: 1px solid #e5e7eb; border-radius: 8px; padding: 20px; margin: 24px 0;">
    <h3 style="margin: 0 0 16px 0; color: #111827; font-size: 18px; text-align: left;">Suas Novas Credenciais</h3>

    <table style="width: 100%; text-align: left;">
        <tr>
            <td style="padding: 8px 0; color: #6b7280; font-weight: 600;">Perfil:</td>
            <td style="padding: 8px 0; color: #111827;"><?= $role_name; ?></td>
        </tr>
        <tr>
            <td style="padding: 8px 0; color: #6b7280; font-weight: 600;">E-mail:</td>
            <td style="padding: 8px 0; color: #111827;"><?= $email; ?></td>
        </tr>
        <tr>
            <td style="padding: 8px 0; color: #6b7280; font-weight: 600;">Nova Senha:</td>
            <td style="padding: 8px 0; color: #111827; font-family: monospace; background-color: #fff; padding: 12px; border: 1px solid #e5e7eb; border-radius: 4px;">
                <?= $new_password; ?>
            </td>
        </tr>
    </table>
</div>

<p style="text-align: left;">
    <a href="<?= $login_url; ?>" class="btn" title="Acessar Sistema">Acessar o Sistema</a>
</p>

<div class="note">
    <strong>Dica de Segurança:</strong> Por motivos de segurança, recomendamos que você memorize sua senha e não a compartilhe com ninguém. Se preferir, você pode alterá-la novamente através das configurações do seu perfil.
</div>

<p style="text-align: left; font-size: 14px; color: #6b7280; margin-top: 24px;">
    Se você não reconhece esta atividade ou tem dúvidas, entre em contato com nosso suporte imediatamente.
</p>
