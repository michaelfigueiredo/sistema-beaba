<!doctype html>
<html lang="pt-BR">

<head>
  <meta name="viewport" content="width=device-width" />
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
  <title><?= CONF_SITE_NAME; ?></title>
  <style>
    /* ============ BASE ============ */
    body {
      margin: 0;
      padding: 0;
      background-color: #f3f4f6;
      font-family: "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
      -webkit-font-smoothing: antialiased;
      color: #1f2937;
      line-height: 1.5;
      text-align: left !important;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      text-align: left !important;
    }

    a {
      color: #a34012ff;
      text-decoration: none;
      text-align: left !important;
    }

    /* ============ CONTAINER ============ */
    .wrapper {
      padding: 48px 0;
      text-align: left !important;
    }

    .container {
      max-width: 560px;
      margin: 0 auto;
      background-color: #ffffff;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 4px 16px rgba(0, 0, 0, 0.05);
      border: 1px solid #e5e7eb;
      text-align: left !important;
    }

    /* ============ HEADER ============ */
    .header {
      text-align: left !important;
      padding: 32px 24px;
    }

    .header img {
      width: 96px;
      height: auto;
      margin-bottom: 16px;
    }

    .header h1 {
      font-size: 22px;
      font-weight: 600;
      color: #ffffff;
      margin: 0;
      text-align: left !important;
    }

    /* ============ BODY ============ */
    .content {
      padding: 40px 32px;
      text-align: left !important;
    }

    .content h2,
    .content h3,
    .content p {
      text-align: left !important;
    }

    .content h2 {
      font-size: 20px;
      font-weight: 700;
      color: #111827;
      margin: 0 0 16px 0;
    }

    .content p {
      font-size: 16px;
      color: #374151;
      margin: 0 0 24px 0;
    }

    /* ============ BOTÃO (8pt grid) ============ */
    .btn {
      display: inline-block;
      background-color: #E95F1F;
      color: #ffffff !important;
      padding: 12px 24px;
      font-weight: 600;
      font-size: 16px;
      border-radius: 8px;
      letter-spacing: 0.2px;
      margin: 16px 0 32px 0;
      text-align: left !important;
    }

    .btn:hover {
      background-color: #1e40af;
    }

    /* ============ INFO EXTRA ============ */
    .note {
      font-size: 14px;
      color: #6b7280;
      background-color: #f9fafb;
      border-left: 3px solid #E95F1F;
      padding: 12px 16px;
      border-radius: 4px;
      margin-bottom: 32px;
      text-align: left !important;
    }

    /* ============ FOOTER ============ */
    .footer {
      background-color: #f9fafb;
      border-top: 1px solid #e5e7eb;
      text-align: left !important;
      font-size: 13px;
      color: #9ca3af;
      padding: 24px;
    }

    .footer p {
      margin: 4px 0;
      text-align: left !important;
    }

    @media (max-width: 600px) {
      .content {
        padding: 32px 20px;
        text-align: left !important;
      }

      .header {
        padding: 24px 16px;
        text-align: left !important;
      }
    }
  </style>
</head>

<body>
  <table role="presentation" cellpadding="0" cellspacing="0" class="wrapper">
    <tr>
      <td align="center">
        <div class="container">

          <!-- Header -->
          <div class="header">
            <img src="<?= theme('assets/images/logotype.jpg', CONF_VIEW_DEFAULT); ?>" alt="Logo <?= CONF_SITE_NAME; ?>">
            <h1><?= CONF_SITE_NAME; ?></h1>
          </div>

          <!-- Corpo -->
          <div class="content">
            <?= $this->section("content"); ?>
            <p><strong>IMPORTANTE:</strong> Se não foi você que solicitou, ignore este e-mail. Seus dados permanecem seguros.</p>
            <p>Atenciosamente,<br>Equipe <?= CONF_SITE_NAME; ?>.</p>
          </div>

          <!-- Rodapé -->
          <div class="footer">
            <p><?= CONF_SITE_NAME; ?> - <?= CONF_SITE_TITLE; ?></p>
          </div>

        </div>
      </td>
    </tr>
  </table>
</body>

</html>
