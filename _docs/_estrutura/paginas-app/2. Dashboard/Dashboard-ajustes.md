Dashborad

---

Vamos trabalhar no ajustes do dashboard do sistema
Na view themes\inshock-app\dashboard.php o nome que deve ser exibido no "Welcome Title" é o nome do aluno.

---

O progresso geral está errado, está aparecendo 240% sendo que o progresso deve ir até 100%
A logica do progresso do aluno deve ser medida pela (quantidade de aulas + a quantidade de provas) / total da soma das 2
Analise a base de dados _desenvolvimento\_database\Dump20260203.sql
Identifique as tabelas que armazenam o historico e crie a logida do progresso
Faça uma função (privada) separada para essa logica dentro do controlador
Vamos la?

---

Aparentemente a porcentagem está correta.
O que não me parece correta é a liberação de modulos, aulas e testes
Se eu tenho 53% completado, acreditos ter mais aulas e modulos desbloqueados na home
Analise modulos, aulas e testes executados e faça a liberação correta no dashboard

---

No card do modulo, coloca uma lista com as aulas de cada um dos modulos

---

Da uma melhorada no design dos cards bloqueados que estão muito ruins, o cinza está muito feio

---

Sempre siga a documentação de icones do projeto presente no design system

---

O botão "BLOQUEADO" não está na proporção correta, ele deve ter a mesma proporção do botão "REVISAR CONTEUDO"
A cor tambem não está boa, o verde do texto ficou apagado no fundo cinza, faça as correções

---

A lista de Avisos Importantes não está renderizando, analise a tabela relacionada a ela no arquivo  _desenvolvimento\_database\Dump20260203.sql
Analise tambem o modelo relacionado a essa lista e corrija o problema