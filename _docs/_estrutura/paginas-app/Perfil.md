# Perfil

---

Para criar o prompt ideal, é importante definir o **objetivo** da extração (se é texto, análise de dados, descrição visual ou metadados).

Aqui estão **três variações** de prompts, do mais geral ao mais específico, para você copiar e adaptar:

---

### Opção 1: O "Canivete Suíço" (Geral e Detalhado)

*Ideal para quando você quer saber tudo o que há na imagem (objetos, textos, cores e contexto).*

> Prompt:
"Atue como um Especialista em Visão Computacional e Análise Forense de Imagens. Sua tarefa é realizar uma extração exaustiva e estruturada do conteúdo desta imagem. Por favor, organize sua análise nos seguintes tópicos:
> 
> 1. **Resumo Executivo:** Uma descrição de uma frase sobre o que é a imagem.
> 2. **Transcrição de Texto (OCR):** Extraia fielmente todo e qualquer texto visível, mantendo a hierarquia (títulos, subtítulos, parágrafos).
> 3. **Inventário de Objetos:** Liste os principais elementos, pessoas ou produtos presentes.
> 4. **Paleta de Cores e Estilo:** Descreva as cores predominantes e o estilo visual (fotografia, ilustração, infográfico, print de tela).
> 5. **Contexto e Intenção:** Qual parece ser o objetivo desta imagem ou a mensagem que ela deseja passar?
> 
> Seja preciso e não ignore detalhes pequenos nos cantos da imagem."
> 

---

### Opção 2: O Especialista em OCR e Dados (Focado em Documentos/Tabelas)

*Ideal para extrair dados de notas fiscais, formulários, tabelas ou prints de sistemas.*

> Prompt:
"Você é um especialista em extração de dados estruturados. Analise esta imagem e converta as informações presentes em um formato organizado (Markdown ou JSON).
> 
> - **Texto:** Extraia todos os caracteres com 100% de fidelidade, sem correções gramaticais automáticas.
> - **Tabelas:** Se houver tabelas, reconstrua-as fielmente em formato de tabela Markdown.
> - **Campos de Chave-Valor:** Identifique rótulos (ex: 'Data de Vencimento', 'Valor Total') e seus respectivos dados.
> - **Hierarquia:** Diferencie o que é cabeçalho, corpo de texto e rodapé.
> 
> Não adicione comentários interpretativos, apenas entregue os dados brutos organizados."
> 

---

### Opção 3: O Analista de Marketing e Composição (Focado em Criativos)

*Ideal para analisar anúncios, posts de redes sociais ou artes gráficas.*

> Prompt:
"Atue como um Diretor de Arte e Analista de Semiótica. Analise este criativo e extraia os seguintes elementos:
> 
> 1. **Cópia (Copywriting):** Extraia o texto principal (Headline), texto de apoio e qualquer Call to Action (CTA) visível.
> 2. **Elementos Visuais de Marca:** Identifique logotipos, fontes utilizadas (ou estilos de fonte) e ícones.
> 3. **Hierarquia Visual:** Explique para onde o olhar é direcionado primeiro e qual a ordem de leitura dos elementos.
> 4. **Análise de Sentimento:** Qual emoção a imagem tenta evocar? (Ex: Urgência, confiança, alegria, luxo).
> 5. **Descrição de Imagem para Acessibilidade:** Escreva uma descrição 'Alt Text' detalhada para deficientes visuais."

---

### Dicas para obter o melhor resultado:

1. **Dê Zoom:** Se a imagem tiver letras muito pequenas, corte a imagem ou dê zoom nas partes importantes antes de enviar.
2. **Especifique o Idioma:** Se a imagem estiver em mandarim e você quiser a tradução, adicione: *"Extraia o texto original e forneça a tradução para o português ao lado"*.
3. **Formato de Saída:** Se você precisa jogar os dados em uma planilha, peça especificamente: *"Formate a saída como um CSV separado por ponto e vírgula"*.

**Qual desses melhor atende à sua necessidade agora?** Posso ajustar os detalhes se você me disser o que tipo de imagem você vai processar.

---

Analise as imagens anexo e cria a documentação detalhada de todos os elementos que ela contem
Não quero design, Quero informações