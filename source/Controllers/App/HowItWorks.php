<?php

namespace Source\Controllers\App;

use Source\Core\Controller;

/**
 * HowItWorks Controller
 *
 * Controlador para a página "Como Funciona" da plataforma Beabá do DinDin.
 * Página informativa pública que explica o funcionamento da plataforma.
 *
 * @package Source\Controllers\App
 */
class HowItWorks extends App
{
    /**
     * HowItWorks Constructor
     *
     * Inicializa o controller com acesso público (sem autenticação obrigatória).
     */
    public function __construct()
    {
        parent::__construct();
    }
    
    /**
     * Renderiza a página "Como Funciona"
     *
     * Página informativa que apresenta aos usuários como a plataforma funciona,
     * incluindo jornada do usuário, sistema de recompensas, dicas e FAQ.
     *
     * @return void
     */
    public function index(): void
    {
        // Dados estáticos da página
        $pageData = [
            'page_title' => 'Como Funciona - Beabá do DinDin',
            'page_description' => 'Entenda como a plataforma funciona e comece sua jornada de educação financeira',

            // Definição e Propósito
            'platform' => [
                'name' => 'Beabá do DinDin',
                'audience' => 'Crianças e adolescentes',
                'objective' => 'Plataforma de educação financeira desenhada para tornar o aprendizado divertido e recompensador através de aulas, provas e um sistema de gamificação com moeda virtual.',
                'promise' => 'Preparar a geração de hoje para conquistar os sonhos de amanhã'
            ],

            // Os 6 Pilares de Educação Financeira
            'pillars' => [
                [
                    'id' => 'educacao',
                    'title' => 'Educação Financeira',
                    'description' => 'Aprender conceitos fundamentais para tomar decisões conscientes sobre dinheiro.',
                    'icon' => 'book-open'
                ],
                [
                    'id' => 'futuro',
                    'title' => 'Construção de Futuro',
                    'description' => 'Planejar e construir um futuro financeiro saudável e próspero.',
                    'icon' => 'target'
                ],
                [
                    'id' => 'responsabilidade',
                    'title' => 'Responsabilidade e Consciência',
                    'description' => 'Desenvolver senso de responsabilidade nas decisões financeiras.',
                    'icon' => 'heart'
                ],
                [
                    'id' => 'planejamento',
                    'title' => 'Planejamento e Organização',
                    'description' => 'Organizar e planejar gastos e poupança de forma inteligente.',
                    'icon' => 'calendar'
                ],
                [
                    'id' => 'consumismo',
                    'title' => 'Evitar Consumismo',
                    'description' => 'Aprender a diferenciar necessidade de consumismo.',
                    'icon' => 'shopping-bag'
                ],
                [
                    'id' => 'patrimonio',
                    'title' => 'Preservação do Patrimônio',
                    'description' => 'Proteger e fazer crescer o patrimônio pessoal.',
                    'icon' => 'shield'
                ]
            ],

            // Guia Passo-a-Passo (Jornada do Usuário)
            'journey_steps' => [
                [
                    'number' => 1,
                    'title' => 'Acesse seu Dashboard',
                    'description' => 'Painel principal visualizado após o login, contendo módulos, progresso e carteira digital.',
                    'icon' => 'monitor'
                ],
                [
                    'number' => 2,
                    'title' => 'Escolha um Módulo',
                    'description' => 'Navegação por temas de interesse, variando do básico ao avançado.',
                    'icon' => 'list'
                ],
                [
                    'number' => 3,
                    'title' => 'Assista às Aulas',
                    'description' => 'Conteúdo didático que gera recompensa em "DinDins" ao ser finalizado.',
                    'icon' => 'video'
                ],
                [
                    'number' => 4,
                    'title' => 'Faça as Provas',
                    'description' => 'Testes de conhecimento realizados após as aulas de um módulo.',
                    'icon' => 'clipboard'
                ],
                [
                    'number' => 5,
                    'title' => 'Acumule DinDins',
                    'description' => 'O saldo é atualizado na carteira digital a cada atividade concluída.',
                    'icon' => 'coins'
                ]
            ],

            // Sistema de Recompensas
            'rewards' => [
                [
                    'title' => 'Aulas Concluídas',
                    'description' => 'Recompensa pelo esforço e dedicação imediata.'
                ],
                [
                    'title' => 'Provas Aprovadas',
                    'description' => 'Quantidade generosa de moedas pela demonstração de aprendizado.'
                ],
                [
                    'title' => 'Metas e Desafios',
                    'description' => 'Bônus extras concedidos ao completar módulos inteiros ou alcançar metas especiais.'
                ]
            ],

            // Recursos Tecnológicos
            'features' => [
                [
                    'title' => 'Carteira Digital',
                    'description' => 'Visualização do saldo acumulado em tempo real.',
                    'icon' => 'wallet'
                ],
                [
                    'title' => 'Acompanhamento de Progresso',
                    'description' => 'Registro detalhado de aulas completas e provas feitas.',
                    'icon' => 'trending-up'
                ],
                [
                    'title' => 'Perfil Personalizado',
                    'description' => 'Espaço para edição de informações e avatar customizado.',
                    'icon' => 'user'
                ],
                [
                    'title' => 'Acesso Multiplataforma',
                    'description' => 'Compatível com computadores, tablets e smartphones.',
                    'icon' => 'globe'
                ],
                [
                    'title' => 'Central de Notícias',
                    'description' => 'Atualizações sobre educação financeira e novidades do sistema.',
                    'icon' => 'bell'
                ],
                [
                    'title' => 'Segurança de Dados',
                    'description' => 'Proteção de dados com tecnologia de ponta.',
                    'icon' => 'lock'
                ]
            ],

            // Dicas de Aproveitamento
            'tips' => [
                [
                    'title' => 'Estabeleça uma rotina diária',
                    'content' => 'Defina um horário fixo para estudar todos os dias. Consistência é a chave para o aprendizado efetivo.'
                ],
                [
                    'title' => 'Faça anotações dos conceitos',
                    'content' => 'Registre os conceitos importantes em seus anotações. Isso ajuda na fixação do conhecimento.'
                ],
                [
                    'title' => 'Compartilhe o conhecimento',
                    'content' => 'Converse com os pais e a família sobre o que aprendeu. Compartilhar fortalece o entendimento.'
                ],
                [
                    'title' => 'Pratique em decisões reais',
                    'content' => 'Aplique os conceitos aprendidos em suas decisões financeiras do dia a dia.'
                ],
                [
                    'title' => 'Respeite seu ritmo',
                    'content' => 'Não tenha pressa. Foco é aprender bem, não correr. Cada pessoa tem seu próprio ritmo.'
                ],
                [
                    'title' => 'Revise aulas periodicamente',
                    'content' => 'Volta às aulas antigas periodicamente para revisar e consolidar o conhecimento aprendido.'
                ]
            ],

            // Perguntas Frequentes (FAQ)
            'faq' => [
                [
                    'question' => 'O que são DinDins?',
                    'answer' => 'DinDins (D$) é a moeda virtual da plataforma. Você ganha DinDins ao completar aulas, fazer provas e alcançar metas. Use-os para acompanhar seu progresso e ganhar recompensas.'
                ],
                [
                    'question' => 'Preciso seguir a ordem das aulas?',
                    'answer' => 'Recomenda-se seguir a ordem sugerida (progressiva) para melhor compreensão dos conceitos. Porém, há flexibilidade para explorar outros módulos conforme interesse.'
                ],
                [
                    'question' => 'Posso refazer uma prova se não passar?',
                    'answer' => 'Sim! É totalmente permitido revisar o conteúdo e tentar novamente sem penalidades definitivas. Cada tentativa é uma oportunidade de aprender mais.'
                ],
                [
                    'question' => 'Os pais conseguem acompanhar meu progresso?',
                    'answer' => 'Sim. Responsáveis têm acesso total aos dados de progresso, evolução e recompensas dos estudantes através do painel de controle.'
                ],
                [
                    'question' => 'Qual o tempo para completar todos os módulos?',
                    'answer' => 'Varia conforme o ritmo individual de cada aluno. O foco é aprender bem, não correr. Não há tempo limite obrigatório.'
                ],
                [
                    'question' => 'Há suporte técnico disponível?',
                    'answer' => 'Sim! Você pode entrar em contato conosco por telefone, e-mail, Instagram ou TikTok. Estamos aqui para ajudar!'
                ]
            ],

            // Contato e Suporte
            'contact' => [
                'phone' => '(11) 92152-3222',
                'email' => 'contato@beabadodindin.com',
                'instagram' => '@beaba_do_dindin',
                'tiktok' => '@beabadodindin'
            ],

            'student' => $this->student,
            'guardian' => $this->guardian
        ];

        // Renderizar a view com os dados
        echo $this->view->render('how-it-works', $pageData);
    }
}
