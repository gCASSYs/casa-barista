# Casa do Barista

Site institucional de uma cafeteria especializada em cafés artesanais, desenvolvido em PHP, HTML, CSS e JavaScript. A aplicação apresenta a marca, o cardápio, a equipe, os eventos e os canais de contato da Casa do Barista em uma interface responsiva, com carrosséis, animações e formulário integrado a banco de dados e e-mail.

## Visão geral

O projeto foi estruturado como um site multipágina. As páginas PHP reutilizam componentes armazenados em `conteudo/`, evitando a repetição das principais seções visuais. O conteúdo é predominantemente estático, enquanto a página de contato possui processamento no servidor para registrar mensagens em MySQL e encaminhá-las por SMTP.

### Páginas disponíveis

| Página | Arquivo | Conteúdo principal |
| --- | --- | --- |
| Início | `index.php` | Banner, apresentação, destaques, cardápio, equipe, eventos, galeria e depoimentos |
| Sobre | `sobre.php` | História, proposta da marca, equipe e depoimentos |
| Cardápio | `cardapio.php` | Itens do cardápio e galeria |
| Eventos | `eventos.php` | Programação e depoimentos de participantes |
| Contato | `contato.php` | Informações de atendimento e formulário de contato |

## Funcionalidades

- Layout responsivo para desktop, tablet e smartphone.
- Menu de navegação desktop e menu lateral para dispositivos móveis.
- Cabeçalho fixo ativado durante a rolagem da página.
- Banner rotativo com reprodução automática.
- Carrosséis responsivos para eventos, galeria e depoimentos.
- Animações de entrada ativadas conforme o conteúdo aparece na tela.
- Cards de cardápio com efeito de rotação.
- Metadados básicos de SEO, Open Graph, favicon e manifesto de ícones.
- Formulário de contato com armazenamento em MySQL.
- Envio de mensagens por servidor SMTP utilizando PHPMailer.
- Painel administrativo em PHP puro, protegido por sessão, para gerenciar os módulos do banco.
- Banners, categorias, cardápio, galeria e depoimentos do site público alimentados pelo banco, com conteúdo atual como fallback.

## Tecnologias utilizadas

### Backend

- PHP
- PDO para conexão com MySQL
- PHPMailer para envio SMTP

### Frontend

- HTML5
- CSS3
- JavaScript
- jQuery 3.7.1, carregado por CDN
- Slick Carousel
- WOW.js
- Animate.css, carregado por CDN

### Ambiente recomendado

- PHP 7.4 ou superior, com a extensão `pdo_mysql` habilitada
- MySQL ou MariaDB
- Apache HTTP Server
- XAMPP, WampServer, MAMP ou ambiente equivalente para desenvolvimento local

## Estrutura do projeto

```text
casa-barista/
|-- admin/
|   |-- Conexao.php
|   |-- ControleContato.php
|   |-- bootstrap.php
|   |-- index.php
|   |-- login.php
|   |-- logout.php
|   `-- setup.php
|-- assets/
|   |-- icon/
|   `-- imagens e elementos gráficos
|-- conteudo/
|   |-- banner.php
|   |-- bem-vindo.php
|   |-- cardapio.php
|   |-- depoimento.php
|   |-- destaque.php
|   |-- equipe.php
|   |-- eventos.php
|   |-- galeria.php
|   |-- rodape.php
|   `-- topo.php
|-- css/
|   |-- reset.css
|   |-- responsivo.css
|   |-- slick.css
|   |-- slick-theme.css
|   `-- style.css
|-- fonts/
|-- js/
|   |-- script.js
|   |-- slick.js
|   |-- slick.min.js
|   `-- wow.min.js
|-- vendor/
|   `-- phpmailer/
|-- cardapio.php
|-- contato.php
|-- eventos.php
|-- index.php
`-- sobre.php
```

## Instalação local

### 1. Copie o projeto

Clone o repositório para a pasta pública do servidor web. No XAMPP para Windows, o destino padrão é `C:\xampp\htdocs`.

```bash
git clone URL_DO_REPOSITORIO
cd casa-barista
```

### 2. Prepare o banco de dados

Importe `database/schema.sql` no MySQL ou no phpMyAdmin. O arquivo cria o banco `db_barista` e todas as tabelas usadas pelo site e pelo painel administrativo.

Para uma instalação mínima apenas do formulário, a tabela essencial é:

```sql
CREATE DATABASE db_barista
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE db_barista;

CREATE TABLE tbl_contato (
    id_contato INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome_contato VARCHAR(150) NOT NULL,
    email_contato VARCHAR(180) NOT NULL,
    telefone_contato VARCHAR(30) NOT NULL,
    assunto_contato VARCHAR(120) NOT NULL,
    mensagem_contato TEXT NOT NULL,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

O campo `id_contato` e a data de criação são recomendações para administração dos registros. O código atual depende somente dos cinco campos textuais enviados pelo formulário.

### 3. Configure as variáveis de ambiente

Use `.env.example` como referência. O PHP lê as configurações por meio de `getenv()`, portanto elas devem ser definidas no sistema operacional, na configuração do PHP ou no VirtualHost do Apache. O arquivo `.env` não é carregado automaticamente e está ignorado pelo Git para evitar o envio de segredos.

| Variável | Finalidade | Valor local padrão |
| --- | --- | --- |
| `DB_HOST` | Servidor MySQL | `localhost` |
| `DB_DATABASE` | Nome do banco | `db_barista` |
| `DB_USERNAME` | Usuário do banco | `root` |
| `DB_PASSWORD` | Senha do banco | vazia |
| `SMTP_HOST` | Servidor SMTP | obrigatório para envio |
| `SMTP_USERNAME` | Usuário SMTP | obrigatório para envio |
| `SMTP_PASSWORD` | Senha SMTP | obrigatório para envio |
| `SMTP_FROM_ADDRESS` | Endereço remetente | obrigatório para envio |
| `SMTP_FROM_NAME` | Nome do remetente | `Site Casa do Barista` |
| `CONTACT_RECIPIENT` | Destinatário das mensagens | obrigatório para envio |

Exemplo de configuração no Apache:

```apache
SetEnv DB_HOST "localhost"
SetEnv DB_DATABASE "db_barista"
SetEnv DB_USERNAME "root"
SetEnv DB_PASSWORD ""
SetEnv SMTP_HOST "smtp.example.com"
SetEnv SMTP_USERNAME "usuario@example.com"
SetEnv SMTP_PASSWORD "senha-segura"
SetEnv SMTP_FROM_ADDRESS "usuario@example.com"
SetEnv SMTP_FROM_NAME "Site Casa do Barista"
SetEnv CONTACT_RECIPIENT "contato@example.com"
```

Não envie credenciais reais ao repositório. Em produção, utilize o gerenciador de segredos oferecido pela hospedagem.

### 4. Inicie os serviços

No painel do XAMPP, inicie Apache e MySQL. Depois, acesse:

```text
http://localhost/casa-barista/
```

### 5. Configure o primeiro administrador

Depois de importar o banco completo da aplicação, acesse:

```text
http://localhost/casa-barista/admin/setup.php
```

Se `tbl_usuarios` estiver vazia, a página permite cadastrar o primeiro administrador. Depois do cadastro, ela é bloqueada automaticamente e o acesso passa a ser feito por `admin/login.php`.

O painel administra banners, categorias, clientes, depoimentos, galeria, horários, linha do tempo, newsletter, produtos, usuários e vendas. Todas as operações usam PDO com parâmetros preparados e formulários protegidos por token CSRF.

## Fluxo do formulário de contato

1. O visitante envia nome, e-mail, telefone, assunto e mensagem.
2. `contato.php` recebe os dados por `POST`.
3. `ClassContato` registra a mensagem na tabela `tbl_contato`.
4. O PHPMailer estabelece uma conexão SMTP segura pela porta 465.
5. A mensagem é encaminhada ao endereço configurado em `CONTACT_RECIPIENT`.
6. A página informa ao visitante se o processamento foi concluído ou falhou.

## Organização do frontend

O arquivo `css/style.css` concentra o sistema visual principal, incluindo cores, tipografia, componentes, estados de interação e estilos específicos da página de contato. `css/responsivo.css` contém os ajustes para notebooks, tablets e smartphones.

O arquivo `js/script.js` inicializa os carrosséis do Slick, ativa o WOW.js, controla o menu móvel e alterna o cabeçalho fixo de acordo com a posição de rolagem.

## Dependências externas

O jQuery e o Animate.css são obtidos por CDN, portanto carrosséis e parte das animações dependem de acesso à internet no navegador. Slick, WOW.js e PHPMailer estão incluídos diretamente no projeto.

Como não há um `composer.json`, a versão do PHPMailer é mantida manualmente na pasta `vendor/phpmailer`. Em uma evolução futura, recomenda-se gerenciar essa dependência com Composer para facilitar atualizações e auditorias de segurança.

## Segurança e melhorias recomendadas

Antes de utilizar o projeto em produção, recomenda-se:

- adicionar limite de requisições e mecanismo antispam ao formulário público;
- registrar erros no servidor sem exibir detalhes de conexão ao visitante;
- validar a presença das variáveis SMTP antes de tentar o envio;
- adicionar um carregador de variáveis de ambiente ou configuração centralizada;
- gerenciar o PHPMailer com Composer;
- criar testes automatizados para o processamento do formulário e para o painel;
- revisar links provisórios, textos repetidos e metadados Open Graph antes da publicação comercial.

## Validação

Para verificar a sintaxe de todos os arquivos PHP no PowerShell:

```powershell
Get-ChildItem -Recurse -Filter *.php |
    Where-Object { $_.FullName -notmatch '\\vendor\\' } |
    ForEach-Object { php -l $_.FullName }
```

Também é recomendável testar manualmente:

- navegação entre todas as páginas;
- menu móvel nos principais tamanhos de tela;
- carrosséis e animações com e sem conexão à internet;
- gravação da mensagem no MySQL;
- envio SMTP e apresentação das mensagens de retorno.

## Autoria

Desenvolvido por Gabriele dos Santos Cassiano.

## Licença

Este projeto não possui uma licença de código aberto definida. Até que um arquivo de licença seja adicionado, todos os direitos permanecem reservados à autora.
