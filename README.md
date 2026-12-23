# ⚽ Na Gaveta

**Na Gaveta** é um jogo de gerenciamento de futebol desenvolvido como projeto acadêmico. O objetivo é permitir que o jogador assuma o comando de um clube, administre seu elenco, participe de competições e construa sua trajetória no futebol.

O sistema foi desenvolvido utilizando PHP, JavaScript, HTML, CSS e MySQL, com organização e versionamento do código pelo GitHub.

---

## 📌 Índice

- [Sobre o projeto](#-sobre-o-projeto)
- [Funcionalidades](#-funcionalidades)
- [Tecnologias utilizadas](#-tecnologias-utilizadas)
- [Estrutura do projeto](#-estrutura-do-projeto)
- [Instalação e configuração](#-instalação-e-configuração)
- [Banco de dados](#-banco-de-dados)
- [Organização da equipe](#-organização-da-equipe)
- [Quadro Kanban](#-quadro-kanban)
- [Modo online](#-situação-do-modo-online)
- [Validação automática](#-validação-automática)
- [Considerações finais](#-considerações-finais)

---

## 🎮 Sobre o projeto

O Na Gaveta foi criado com a proposta de desenvolver um jogo de gerenciamento de futebol, no qual o usuário pode escolher um clube e administrar diferentes aspectos de sua trajetória.

O projeto conta com uma estrutura de modo carreira, gerenciamento de elenco, escalações, calendário, partidas e competições.

Também foi planejado um modo online com partidas entre dois participantes, mas essa funcionalidade não chegou a ser concluída.

## 🚀 Funcionalidades

### 👤 Sistema de usuários
- Cadastro de usuários.
- Login e autenticação.
- Controle de sessão.
- Acesso às funcionalidades após autenticação.

### 🏆 Modo carreira
- Criação de uma nova carreira.
- Escolha de um clube.
- Organização de temporadas.
- Gerenciamento da equipe.
- Controle do elenco.
- Contratação, venda e dispensa de jogadores.
- Organização da escalação e formação.
- Calendário de partidas.
- Simulação de partidas e rodadas.
- Classificação do campeonato.
- Participação na Copa do Brasil.
- Sistema de diretoria e objetivos do clube.
- Mercado e movimentações financeiras.

### ⚽ Gerenciamento de elenco
- Listagem de jogadores.
- Consulta de informações dos jogadores.
- Contratação de jogadores.
- Venda de jogadores.
- Dispensa de jogadores.
- Organização da equipe e escalação.

### 📅 Calendário e competições
- Organização das rodadas.
- Calendário de jogos.
- Simulação de partidas.
- Classificação do campeonato.
- Estrutura da Copa do Brasil.

### 🏛️ Diretoria
- Painel da diretoria.
- Reuniões com a presidência.
- Objetivos da temporada.
- Solicitações relacionadas ao orçamento.
- Interações com a diretoria.

### 🌐 Modo online
O modo online foi planejado para permitir que dois jogadores participassem de uma partida por meio de salas e códigos de convite.

Foram realizadas tentativas de implementação da estrutura de salas, entrada por código e configuração dos participantes.

Entretanto, **o modo online não foi concluído e não está disponível como uma funcionalidade completa e jogável**.

---

## 💻 Tecnologias utilizadas

| Tecnologia | Utilização |
|---|---|
| PHP | Backend e processamento das funcionalidades |
| JavaScript | Interações e comunicação entre telas e servidor |
| HTML5 | Estrutura das páginas |
| CSS3 | Estilização e interface visual |
| MySQL | Banco de dados |
| Git | Controle de versão |
| GitHub | Repositório e colaboração |
| Python | Ferramenta de validação de arquivos |
| GitHub Actions | Automação de verificações |

---

## 📁 Estrutura do projeto

```text
NaGaveta/
│
├── .github/
│   └── workflows/
│       └── validar-arquivos.yml
│
├── SQL/
│   ├── diretoria.sql
│   ├── jogo_futebol.sql
│   └── jogo_futebol (1).sql
│
├── agenda/
│   ├── atualizar.php
│   ├── conflitos.php
│   ├── criar.php
│   ├── excluir.php
│   ├── finalizar.php
│   ├── iniciar.php
│   ├── listar.php
│   └── simular.php
│
├── ao_vivo/
│   ├── finalizar.php
│   └── iniciar.php
│
├── assets/
│   ├── app.js
│   ├── diretoria.js
│   └── style.css
│
├── carreira/
│   ├── atual.php
│   └── criar.php
│
├── clubes/
│   └── listar.php
│
├── copa/
│   ├── listar.php
│   └── simular.php
│
├── diretoria/
│   ├── acao.php
│   ├── conversar.php
│   ├── demissao.php
│   ├── estado.php
│   ├── ler.php
│   ├── resgatar.php
│   └── reuniao.php
│
├── elenco/
│   ├── contratar.php
│   ├── dispensar.php
│   ├── listar.php
│   └── vender.php
│
├── equipes/
│   ├── atualizar.php
│   ├── criar.php
│   ├── excluir.php
│   └── listar.php
│
├── escalacao/
│   ├── obter.php
│   └── salvar.php
│
├── inc/
│   ├── ao_vivo.php
│   ├── diretoria.php
│   ├── escalacao.php
│   ├── layout.php
│   └── sim.php
│
├── jogadores/
│   ├── detalhar.php
│   └── listar.php
│
├── online/
│   ├── configurar.php
│   └── iniciar.php
│
├── scripts/
│   └── validar_alterados.py
│
├── cadastro.php
├── carreira.php
├── classificacao.php
├── criar_sala.php
├── db.php
├── diretoria.php
├── entrar_sala.php
├── index.php
├── iniciar_partida.php
├── login.php
├── logout.php
├── mercado.php
├── me.php
├── modos.php
├── partidas.php
├── ranking.php
├── resposta.php
├── simulacao.php
├── jogo_futebol.sql
└── LEIAME.md
```

---

## ⚙️ Instalação e configuração

Para executar o projeto localmente, é necessário ter:

- XAMPP instalado.
- Apache habilitado.
- MySQL habilitado.
- PHP com suporte a PDO e MySQL.
- Navegador atualizado.

### 1. Clonar o repositório

Abra o terminal e execute:

```bash
git clone URL_DO_REPOSITORIO
```

Ou baixe o projeto diretamente pelo GitHub em formato ZIP.

### 2. Colocar o projeto no XAMPP

Extraia a pasta do projeto dentro de:

```text
C:\xampp\htdocs\
```

Por exemplo:

```text
C:\xampp\htdocs\NaGaveta\
```

### 3. Iniciar o XAMPP

Abra o painel do XAMPP e inicie:

- Apache
- MySQL

### 4. Criar o banco de dados

Acesse o phpMyAdmin:

```text
http://localhost/phpmyadmin
```

Importe o arquivo:

```text
jogo_futebol.sql
```

O banco utilizado pelo projeto é:

```text
jogo_futebol
```

### 5. Configurar a conexão

O arquivo `db.php` contém a configuração padrão da conexão PDO:

```php
$cfg = [
    'host'    => 'localhost',
    'banco'   => 'jogo_futebol',
    'usuario' => 'root',
    'senha'   => '',
];
```

Caso sua instalação utilize outras credenciais, ajuste os valores conforme seu ambiente local.

**Importante:** não publique senhas ou credenciais reais no repositório.

### 6. Executar o projeto

Abra o navegador e acesse:

```text
http://localhost/NaGaveta/
```

Na tela inicial, é possível criar uma conta ou entrar com um usuário existente.

---

## 🗄️ Banco de dados

O projeto utiliza MySQL para armazenar as informações necessárias ao funcionamento do jogo.

Entre as principais estruturas existentes estão:

| Tabela | Finalidade |
|---|---|
| usuarios | Usuários cadastrados |
| clubes | Clubes disponíveis |
| jogadores | Jogadores do sistema |
| carreiras | Carreiras criadas |
| equipes | Equipes dos usuários |
| temporadas | Temporadas das carreiras |
| calendario | Jogos e rodadas |
| elenco | Jogadores pertencentes às equipes |
| escalacoes | Escalações das equipes |
| escalacao_jogadores | Jogadores das escalações |
| formacoes | Formações táticas |
| copas | Competições de copa |
| copa_participantes | Clubes participantes |
| copa_confrontos | Confrontos da copa |
| classificacao | Classificação dos campeonatos |
| salas_online | Estrutura das salas online |
| salas_online_jogadores | Participantes das salas |
| salas_online_configuracoes | Configurações dos times nas salas |

O banco de dados é responsável por manter as informações dos usuários, clubes, jogadores, equipes, temporadas e demais funcionalidades do sistema.

---

## 👥 Organização da equipe

O desenvolvimento foi realizado em equipe, com divisão de responsabilidades entre os integrantes.

### Pedro Flores
- Desenvolvimento e organização do banco de dados MySQL.
- Criação e organização do repositório GitHub.
- Auxílio na programação e integração dos códigos.
- Tentativa de implementação do modo online.

### Gabriel Sandes
- Desenvolvimento da documentação.
- Auxílio na elaboração do Figma.
- Participação na programação.
- Apoio em diferentes etapas do desenvolvimento.

### Lucas Matheus
- Criação do Figma.
- Desenvolvimento da parte visual do site.
- Organização das interfaces.
- Auxílio na programação das telas.

### Gabriel Bandasz
- Principal responsável pelo desenvolvimento do backend.
- Implementação de funcionalidades.
- Integração com o banco de dados.
- Auxílio no desenvolvimento de diferentes telas.

### Joaquim Barbosa
- Desenvolvimento do bot para verificação dos arquivos do GitHub.
- Auxílio na programação de algumas telas.
- Apoio na organização e verificação dos arquivos do projeto.

---

## 📋 Quadro Kanban

O quadro Kanban abaixo apresenta a organização das tarefas e o andamento do desenvolvimento do Na Gaveta.

### ✅ Concluído

| Tarefa | Responsável |
|---|---|
| Criação e organização do banco de dados MySQL | Pedro Flores |
| Criação e organização do repositório GitHub | Pedro Flores |
| Planejamento e desenvolvimento do Figma | Lucas Matheus |
| Desenvolvimento da parte visual do site | Lucas Matheus |
| Elaboração da documentação | Gabriel Sandes |
| Desenvolvimento do bot de verificação dos arquivos do GitHub | Joaquim Barbosa |
| Estrutura inicial do sistema de usuários | Equipe |
| Estrutura inicial do modo carreira | Equipe |

### 🔄 Em andamento

| Tarefa | Responsável |
|---|---|
| Desenvolvimento e integração do backend | Gabriel Bandasz |
| Desenvolvimento e integração das telas | Lucas Matheus |
| Auxílio na programação e integração do sistema | Gabriel Sandes |
| Apoio no desenvolvimento e correção dos códigos | Pedro Flores |
| Desenvolvimento e ajustes de telas | Joaquim Barbosa |
| Testes e integração das funcionalidades | Equipe |

### ⏳ A fazer

| Tarefa | Responsável |
|---|---|
| Finalização e validação do modo carreira | Equipe |
| Implementação completa do modo online | Não definido |
| Desenvolvimento do sistema de leilão online | Não definido |
| Sincronização dos jogadores e lances entre participantes | Não definido |
| Testes finais do sistema | Equipe |
| Hospedagem do projeto na internet | Equipe |

### Legenda

- ✅ Concluído: atividade finalizada.
- 🔄 Em andamento: atividade em desenvolvimento ou integração.
- ⏳ A fazer: atividade ainda não concluída.

---

## 🌐 Situação do modo online

O modo online foi uma funcionalidade planejada durante o desenvolvimento do projeto.

Foram realizadas tentativas de implementação, incluindo a estrutura de criação de salas, entrada por código e configuração dos participantes.

Entretanto, não foi possível concluir o desenvolvimento dessa funcionalidade.

O sistema não chegou a oferecer uma partida online completa e funcional. Por esse motivo, o modo online é considerado **não concluído** no projeto.

---

## 🔍 Validação automática

O repositório possui uma automação configurada com GitHub Actions.

O workflow:

```text
.github/workflows/validar-arquivos.yml
```

Executa verificações nos arquivos adicionados ou modificados durante envios ao GitHub e pull requests.

A ferramenta utiliza:

- PHP CLI para verificar a sintaxe dos arquivos PHP.
- tinycss2 para analisar arquivos CSS.
- SQLFluff para analisar arquivos SQL no dialeto MySQL.
- Pillow para verificar a integridade de imagens.
- Python para executar o script de validação.

O script responsável pelas verificações está localizado em:

```text
scripts/validar_alterados.py
```

Essa automação ajuda a identificar possíveis erros nos arquivos antes de integrar alterações ao projeto.

---

## 📌 Considerações finais

O Na Gaveta reúne conhecimentos de desenvolvimento web, banco de dados, programação backend, interface visual, controle de versão e trabalho em equipe.

Durante o desenvolvimento, foram construídas estruturas importantes para o funcionamento do modo carreira, gerenciamento de clubes e jogadores, competições e organização do sistema.

O modo online também foi planejado e teve sua implementação iniciada, mas não chegou a ser concluído.

O projeto representa o trabalho colaborativo dos integrantes e a aplicação prática dos conhecimentos adquiridos durante o desenvolvimento.

---

**Projeto:** Na Gaveta  
**Equipe:** Pedro Flores, Gabriel Sandes, Lucas Matheus, Gabriel Bandasz e Joaquim Barbosa.  
**Tecnologias:** PHP, JavaScript, HTML, CSS e MySQL.  
**Versionamento:** Git e GitHub.
