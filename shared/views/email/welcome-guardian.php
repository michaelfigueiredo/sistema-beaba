<?php $this->layout("_theme"); ?>

<h2 style="text-align: left;">Bem-vindo ao <?= CONF_SITE_NAME; ?>, <?= $first_name; ?>!</h2>

<p style="text-align: left;">
    Você foi cadastrado como <strong>responsável</strong> pelo aluno(a) <strong><?= $student_name; ?></strong> na escola <strong><?= $school_name; ?></strong>.
</p>

<p style="text-align: left;">
    Agora você pode acompanhar o progresso e as atividades do seu aluno através da nossa plataforma.
</p>

<div style="background-color: #f9fafb; border: 1px solid #e5e7eb; border-radius: 8px; padding: 20px; margin: 24px 0;">
    <h3 style="margin: 0 0 16px 0; color: #111827; font-size: 18px; text-align: left;">Seus Dados de Acesso</h3>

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
            <td style="padding: 8px 0; color: #6b7280; font-weight: 600;">Senha:</td>
            <td style="padding: 8px 0; color: #111827; font-family: monospace;"><?= $password; ?></td>
        </tr>
        <tr>
            <td style="padding: 8px 0; color: #6b7280; font-weight: 600;">Aluno(a):</td>
            <td style="padding: 8px 0; color: #111827;"><?= $student_name; ?></td>
        </tr>
    </table>
</div>

<p style="text-align: left;">
    <a href="<?= $login_url; ?>" class="btn" title="Acessar Sistema">Acessar o Sistema</a>
</p>

<div class="note">
    <strong>Dica de Segurança:</strong> Recomendamos que você altere sua senha no primeiro acesso através das configurações do seu perfil.
</div>

<p style="text-align: left; font-size: 14px; color: #6b7280; margin-top: 24px;">
    Através do painel você poderá:
</p>
<ul style="text-align: left; font-size: 14px; color: #6b7280;">
    <li>Acompanhar o progresso do aluno nos módulos</li>
    <li>Ver as notas e resultados dos testes</li>
    <li>Receber notificações sobre atividades importantes</li>
</ul>

<p style="text-align: left; font-size: 14px; color: #6b7280; margin-top: 16px;">
    Se tiver qualquer dúvida ou precisar de ajuda, entre em contato com a escola ou nosso suporte.
</p>
