<?php

/**
 * Modules Icons Showcase
 * Página de demonstração de todos os ícones disponíveis
 *
 * Acesso: /app/icons-showcase (quando em desenvolvimento)
 */

// Load icons library
require_once __DIR__ . '/includes/modules-icons.php';

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Módulos Icons Showcase</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= __DIR__ ?>/assets/css/modules-icons.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #fafaf8 0%, #ffffff 100%);
            color: #1A202C;
            line-height: 1.6;
            padding: 40px 20px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        header {
            text-align: center;
            margin-bottom: 60px;
        }

        h1 {
            font-size: 2.5rem;
            font-weight: 900;
            margin-bottom: 12px;
            color: #F26522;
        }

        .subtitle {
            font-size: 1.125rem;
            color: #6B7280;
            max-width: 600px;
            margin: 0 auto;
        }

        .section {
            margin-bottom: 60px;
        }

        .section-title {
            font-size: 1.75rem;
            font-weight: 700;
            margin-bottom: 30px;
            padding-bottom: 12px;
            border-bottom: 3px solid #F26522;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 24px;
        }

        .icon-card {
            background: white;
            border: 2px solid #E5E7EB;
            border-radius: 12px;
            padding: 24px;
            text-align: center;
            transition: all 0.3s ease;
        }

        .icon-card:hover {
            border-color: #F26522;
            box-shadow: 0 8px 24px rgba(242, 101, 34, 0.15);
            transform: translateY(-4px);
        }

        .icon-card-preview {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 80px;
            margin-bottom: 16px;
        }

        .icon-card-name {
            font-weight: 600;
            font-size: 0.95rem;
            color: #1A202C;
            margin-bottom: 12px;
            word-break: break-word;
        }

        .icon-card-code {
            background: #F3F4F6;
            border: 1px solid #E5E7EB;
            border-radius: 6px;
            padding: 8px;
            font-size: 0.75rem;
            font-family: 'Courier New', monospace;
            color: #6B7280;
            overflow-x: auto;
        }

        .color-palette {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            gap: 16px;
            margin-top: 20px;
        }

        .color-swatch {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 12px;
        }

        .color-box {
            width: 60px;
            height: 60px;
            border-radius: 8px;
            border: 2px solid #E5E7EB;
            transition: all 0.3s ease;
        }

        .color-swatch:hover .color-box {
            transform: scale(1.1);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .color-name {
            font-size: 0.875rem;
            font-weight: 600;
            color: #4B5563;
            text-align: center;
        }

        .sizes {
            display: flex;
            justify-content: center;
            align-items: flex-end;
            gap: 20px;
            margin: 20px 0;
            flex-wrap: wrap;
        }

        .size-example {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
        }

        .size-label {
            font-size: 0.75rem;
            font-weight: 600;
            color: #6B7280;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .code-block {
            background: #1F2937;
            color: #E5E7EB;
            padding: 20px;
            border-radius: 8px;
            overflow-x: auto;
            font-family: 'Courier New', monospace;
            font-size: 0.875rem;
            margin: 20px 0;
            line-height: 1.5;
        }

        .code-keyword { color: #A78BFA; }
        .code-string { color: #34D399; }
        .code-property { color: #60A5FA; }

        footer {
            text-align: center;
            padding-top: 40px;
            border-top: 2px solid #E5E7EB;
            color: #6B7280;
            font-size: 0.875rem;
        }

        @media (max-width: 768px) {
            h1 {
                font-size: 1.875rem;
            }

            .grid {
                grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            }

            .sizes {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>

<div class="container">

    <!-- Header -->
    <header>
        <h1>🎨 Módulos Icons</h1>
        <p class="subtitle">Ícones SVG padronizados para o sistema de módulos Inshock</p>
    </header>

    <!-- Module Icons Section -->
    <section class="section">
        <h2 class="section-title">📚 Ícones de Módulos</h2>

        <div class="code-block">
            <span class="code-keyword">&lt;?=</span> <span class="code-property">icon_module</span>(<span class="code-string">'book'</span>, <span class="code-string">'lg'</span>, <span class="code-string">'orange'</span>) <span class="code-keyword">?&gt;</span>
        </div>

        <div class="grid">
            <?php
                $types = ['book', 'money', 'chart', 'goal', 'trophy', 'idea', 'savings', 'investment', 'planning', 'budgeting', 'credit'];
                $colors = ['orange', 'cyan', 'purple', 'blue', 'pink', 'yellow', 'green', 'indigo'];

                foreach ($types as $index => $type) {
                    $color = $colors[$index % count($colors)];
                    echo '<div class="icon-card">';
                    echo '<div class="icon-card-preview">';
                    echo icon_module($type, 'lg', $color);
                    echo '</div>';
                    echo '<div class="icon-card-name">' . ucfirst($type) . '</div>';
                    echo '<div class="icon-card-code">icon_module(\'' . $type . '\', \'lg\', \'' . $color . '\')</div>';
                    echo '</div>';
                }
            ?>
        </div>

        <!-- Sizes Example -->
        <h3 style="margin-top: 40px; margin-bottom: 20px; font-weight: 700;">Tamanhos Disponíveis</h3>
        <div class="sizes">
            <div class="size-example">
                <div class="icon-card-preview" style="height: 40px;">
                    <?= icon_module('book', 'xs', 'orange') ?>
                </div>
                <div class="size-label">XS (16px)</div>
            </div>
            <div class="size-example">
                <div class="icon-card-preview" style="height: 50px;">
                    <?= icon_module('book', 'sm', 'orange') ?>
                </div>
                <div class="size-label">SM (20px)</div>
            </div>
            <div class="size-example">
                <div class="icon-card-preview" style="height: 60px;">
                    <?= icon_module('book', 'md', 'orange') ?>
                </div>
                <div class="size-label">MD (24px)</div>
            </div>
            <div class="size-example">
                <div class="icon-card-preview" style="height: 70px;">
                    <?= icon_module('book', 'lg', 'orange') ?>
                </div>
                <div class="size-label">LG (32px)</div>
            </div>
            <div class="size-example">
                <div class="icon-card-preview" style="height: 90px;">
                    <?= icon_module('book', 'xl', 'orange') ?>
                </div>
                <div class="size-label">XL (48px)</div>
            </div>
            <div class="size-example">
                <div class="icon-card-preview" style="height: 110px;">
                    <?= icon_module('book', '2xl', 'orange') ?>
                </div>
                <div class="size-label">2XL (64px)</div>
            </div>
        </div>

        <!-- Colors Example -->
        <h3 style="margin-top: 40px; margin-bottom: 20px; font-weight: 700;">Cores Disponíveis</h3>
        <div class="color-palette">
            <div class="color-swatch">
                <div class="color-box" style="background: #F26522;"></div>
                <div class="color-name">Orange</div>
            </div>
            <div class="color-swatch">
                <div class="color-box" style="background: #00C853;"></div>
                <div class="color-name">Green</div>
            </div>
            <div class="color-swatch">
                <div class="color-box" style="background: #29C5C1;"></div>
                <div class="color-name">Cyan</div>
            </div>
            <div class="color-swatch">
                <div class="color-box" style="background: #A855F7;"></div>
                <div class="color-name">Purple</div>
            </div>
            <div class="color-swatch">
                <div class="color-box" style="background: #3B82F6;"></div>
                <div class="color-name">Blue</div>
            </div>
            <div class="color-swatch">
                <div class="color-box" style="background: #EC4899;"></div>
                <div class="color-name">Pink</div>
            </div>
            <div class="color-swatch">
                <div class="color-box" style="background: #FB923C;"></div>
                <div class="color-name">Yellow</div>
            </div>
            <div class="color-swatch">
                <div class="color-box" style="background: #6366F1;"></div>
                <div class="color-name">Indigo</div>
            </div>
        </div>
    </section>

    <!-- Status Icons Section -->
    <section class="section">
        <h2 class="section-title">🏷️ Ícones de Status</h2>

        <div class="code-block">
            <span class="code-keyword">&lt;?=</span> <span class="code-property">icon_status</span>(<span class="code-string">'completed'</span>, <span class="code-string">'md'</span>) <span class="code-keyword">?&gt;</span>
        </div>

        <div class="grid">
            <div class="icon-card">
                <div class="icon-card-preview">
                    <?= icon_status('completed', 'lg') ?>
                </div>
                <div class="icon-card-name">Completed</div>
                <div class="icon-card-code">icon_status('completed', 'lg')</div>
            </div>

            <div class="icon-card">
                <div class="icon-card-preview">
                    <?= icon_status('available', 'lg') ?>
                </div>
                <div class="icon-card-name">Available</div>
                <div class="icon-card-code">icon_status('available', 'lg')</div>
            </div>

            <div class="icon-card">
                <div class="icon-card-preview">
                    <?= icon_status('locked', 'lg') ?>
                </div>
                <div class="icon-card-name">Locked</div>
                <div class="icon-card-code">icon_status('locked', 'lg')</div>
            </div>
        </div>
    </section>

    <!-- Metadata Icons Section -->
    <section class="section">
        <h2 class="section-title">📌 Ícones de Metadados</h2>

        <div class="code-block">
            <span class="code-keyword">&lt;?=</span> <span class="code-property">icon_meta</span>(<span class="code-string">'lessons'</span>, <span class="code-string">'sm'</span>, <span class="code-string">'orange'</span>) <span class="code-keyword">?&gt;</span>
        </div>

        <div class="grid">
            <?php
                $metaTypes = ['lessons', 'time', 'reward', 'progress', 'difficulty'];

                foreach ($metaTypes as $index => $metaType) {
                    $color = $colors[$index % count($colors)];
                    echo '<div class="icon-card">';
                    echo '<div class="icon-card-preview">';
                    echo icon_meta($metaType, 'lg', $color);
                    echo '</div>';
                    echo '<div class="icon-card-name">' . ucfirst($metaType) . '</div>';
                    echo '<div class="icon-card-code">icon_meta(\'' . $metaType . '\', \'lg\', \'' . $color . '\')</div>';
                    echo '</div>';
                }
            ?>
        </div>
    </section>

    <!-- Action Icons Section -->
    <section class="section">
        <h2 class="section-title">➡️ Ícones de Ações</h2>

        <div class="code-block">
            <span class="code-keyword">&lt;?=</span> <span class="code-property">icon_action</span>(<span class="code-string">'start'</span>, <span class="code-string">'sm'</span>) <span class="code-keyword">?&gt;</span>
        </div>

        <div class="grid">
            <?php
                $actions = ['start', 'review', 'unlock', 'download', 'arrow-right'];

                foreach ($actions as $action) {
                    echo '<div class="icon-card">';
                    echo '<div class="icon-card-preview">';
                    echo icon_action($action, 'lg');
                    echo '</div>';
                    echo '<div class="icon-card-name">' . ucfirst(str_replace('-', ' ', $action)) . '</div>';
                    echo '<div class="icon-card-code">icon_action(\'' . $action . '\', \'lg\')</div>';
                    echo '</div>';
                }
            ?>
        </div>
    </section>

    <!-- Icon with Background Section -->
    <section class="section">
        <h2 class="section-title">🎨 Ícones com Background</h2>

        <div class="code-block">
            <span class="code-keyword">&lt;?=</span> <span class="code-property">icon_with_bg</span>(<span class="code-string">'book'</span>, <span class="code-string">'lg'</span>, <span class="code-string">'orange'</span>, <span class="code-string">'orange'</span>) <span class="code-keyword">?&gt;</span>
        </div>

        <div class="grid">
            <?php
                foreach (array_slice($types, 0, 6) as $index => $type) {
                    $color = $colors[$index % count($colors)];
                    echo '<div class="icon-card">';
                    echo '<div class="icon-card-preview" style="padding: 20px; background: #F9FAFB; border-radius: 8px;">';
                    echo icon_with_bg($type, 'lg', $color, $color);
                    echo '</div>';
                    echo '<div class="icon-card-name">' . ucfirst($type) . '</div>';
                    echo '<div class="icon-card-code">icon_with_bg(\'' . $type . '\', \'lg\', \'' . $color . '\')</div>';
                    echo '</div>';
                }
            ?>
        </div>
    </section>

    <!-- Status Badges Section -->
    <section class="section">
        <h2 class="section-title">🏷️ Status Badges</h2>

        <div class="code-block">
            <span class="code-keyword">&lt;?=</span> <span class="code-property">status_badge</span>(<span class="code-string">'completed'</span>, <span class="code-string">'Concluído'</span>) <span class="code-keyword">?&gt;</span>
        </div>

        <div style="display: flex; gap: 20px; flex-wrap: wrap; margin-top: 20px;">
            <?= status_badge('completed', 'Concluído') ?>
            <?= status_badge('available', 'Disponível') ?>
            <?= status_badge('locked', 'Bloqueado') ?>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <p>Ícones SVG padronizados para o sistema Inshock</p>
        <p style="margin-top: 8px; color: #9CA3AF;">
            Documentação: <strong>docs/modules-icons-guide.md</strong>
        </p>
    </footer>

</div>

</body>
</html>
