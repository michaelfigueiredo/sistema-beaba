<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Beabá do DinDin – Em Construção</title>
  <meta name="description" content="Site em construção. Em breve você terá acesso à plataforma de educação financeira." />

  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

  <style>
    :root {
      --color-primary: #E95F1F;
      --color-secondary: #168A72;
      --color-light: #F5F5F5;
      --color-dark: #282828;
      --color-white: #FFFFFF;
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Poppins', system-ui, -apple-system, sans-serif;
      background: linear-gradient(135deg, var(--color-light) 0%, #ffffff 100%);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      overflow: hidden;
      position: relative;
    }

    /* Animated background blobs */
    .decoration-blob {
      position: absolute;
      border-radius: 50%;
      filter: blur(80px);
      opacity: 0.3;
      animation: float 6s ease-in-out infinite;
    }

    .blob-1 {
      width: 300px;
      height: 300px;
      background: var(--color-primary);
      top: -150px;
      right: -150px;
      animation-delay: 0s;
    }

    .blob-2 {
      width: 400px;
      height: 400px;
      background: var(--color-secondary);
      bottom: -200px;
      left: -200px;
      animation-delay: 2s;
    }

    @keyframes float {
      0%, 100% {
        transform: translateY(0px) scale(1);
      }
      50% {
        transform: translateY(-30px) scale(1.1);
      }
    }

    .container {
      text-align: center;
      padding: 40px 20px;
      position: relative;
      z-index: 10;
      max-width: 800px;
    }

    .icon-wrapper {
      margin-bottom: 30px;
      animation: bounce 2s ease-in-out infinite;
    }

    @keyframes bounce {
      0%, 100% {
        transform: translateY(0);
      }
      50% {
        transform: translateY(-20px);
      }
    }

    .construction-icon {
      font-size: 100px;
      line-height: 1;
    }

    h1 {
      font-size: 3rem;
      font-weight: 800;
      color: var(--color-dark);
      margin-bottom: 20px;
      line-height: 1.2;
    }

    h1 .highlight {
      color: var(--color-primary);
      background: linear-gradient(135deg, var(--color-primary), var(--color-secondary));
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }

    .subtitle {
      font-size: 1.25rem;
      color: #666;
      margin-bottom: 40px;
      line-height: 1.6;
    }

    .message-box {
      background: var(--color-white);
      border-radius: 20px;
      padding: 30px;
      box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
      margin-bottom: 30px;
    }

    .message-box p {
      font-size: 1rem;
      color: #555;
      line-height: 1.8;
      margin: 0;
    }

    .progress-bar {
      width: 100%;
      height: 6px;
      background: #e0e0e0;
      border-radius: 10px;
      overflow: hidden;
      margin-top: 20px;
    }

    .progress-bar-fill {
      height: 100%;
      background: linear-gradient(90deg, var(--color-primary), var(--color-secondary));
      width: 65%;
      animation: progress 2s ease-in-out infinite;
    }

    @keyframes progress {
      0%, 100% {
        transform: translateX(0);
      }
      50% {
        transform: translateX(10px);
      }
    }

    .footer-note {
      font-size: 0.9rem;
      color: #999;
      margin-top: 30px;
    }

    /* Responsive */
    @media (max-width: 768px) {
      h1 {
        font-size: 2rem;
      }

      .subtitle {
        font-size: 1rem;
      }

      .construction-icon {
        font-size: 70px;
      }

      .message-box {
        padding: 20px;
      }
    }
  </style>
</head>
<body>
  <!-- Animated background blobs -->
  <div class="decoration-blob blob-1"></div>
  <div class="decoration-blob blob-2"></div>

  <div class="container">
    <div class="icon-wrapper">
      <div class="construction-icon">🚧</div>
    </div>

    <h1>
      Site em <span class="highlight">Construção</span>
    </h1>

    <p class="subtitle">
      Estamos trabalhando para trazer algo incrível para você!
    </p>

    <div class="message-box">
      <p>
        Nossa equipe está dedicada a criar a melhor experiência possível.
        Em breve, você terá acesso à plataforma <strong>Beabá do DinDin</strong> -
        uma solução completa de educação financeira para transformar o futuro das crianças.
      </p>
      <div class="progress-bar">
        <div class="progress-bar-fill"></div>
      </div>
    </div>

    <p class="footer-note">
      Obrigado pela sua paciência. Voltaremos em breve!
    </p>
  </div>
</body>
</html>
