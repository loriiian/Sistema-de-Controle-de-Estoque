# Sistema de Controle de Estoque (T1 - WEB 2)

Projeto desenvolvido para a disciplina de WEB 2, com o objetivo de criar um sistema web completo utilizando PHP puro e MySQL. O sistema implementa autenticação de usuários, um CRUD completo de produtos e geração de relatórios em PDF.

## Funcionalidades Implementadas

O projeto atende a todos os requisitos obrigatórios da atividade:

* **Autenticação de Usuários:**
    * Cadastro de novos usuários.
    * Login seguro.
    * Logout.
* **Segurança:**
    * Senhas criptografadas com `password_hash()`.
    * Login verificado com `password_verify()`.
    * Proteção contra **SQL Injection** (usando PDO com *prepared statements*).
    * Proteção contra **XSS** (usando `htmlspecialchars` na exibição de dados).
* **Controle de Acesso:**
    * Páginas restritas (dashboard, produtos, etc.) protegidas por Sessão PHP.
    * Usuários não logados são redirecionados para a tela de login.
* **CRUD de Produtos:**
    * **C**reate (Criar): Formulário para cadastrar novos produtos.
    * **R**ead (Ler): Listagem de todos os produtos cadastrados.
    * **U**pdate (Atualizar): Formulário para editar um produto existente.
    * **D**elete (Excluir): Funcionalidade para remover um produto.
* **Geração de Relatórios:**
    * Geração de um relatório em PDF (usando a biblioteca FPDF) com a lista de produtos, seus estoques e preços.
* **Front-end:**
    * Interface responsiva utilizando **Bootstrap 5**.
    * Validação de formulários no *client-side* (HTML5) e *server-side* (PHP).

## Tecnologias Utilizadas

* **Back-end:** PHP 8+ (Puro)
* **Banco de Dados:** MySQL
* **Conexão:** PDO (PHP Data Objects)
* **Front-end:** HTML5, CSS3, Bootstrap 5
* **Relatórios:** Biblioteca FPDF
* **Servidor:** XAMPP (Apache + MySQL)

## Instruções de Instalação e Execução


1.  **Pré-requisitos:**
    * Ter um servidor local como XAMPP ou WAMP instalado.
    * Um gerenciador de banco de dados (MySQL Workbench ou phpMyAdmin).

2.  **Clonar o Repositório:**
    ```bash
    git clone [URL_DO_SEU_REPOSITORIO_GIT]
    ```
    *Ou apenas baixe o `.zip` do projeto.*

3.  **Mover Projeto:**
    * Mova a pasta `projeto-estoque` para dentro do diretório `htdocs` do seu XAMPP (Ex: `C:\xampp\htdocs\`).

4.  **Configurar o Banco de Dados:**
    * Inicie os módulos **Apache** e **MySQL** no painel do XAMPP.
    * Abra o seu gerenciador de banco de dados (Ex: MySQL Workbench ou acesse `http://localhost/phpmyadmin`).
    * Execute o script `projeto.sql` (que está na raiz do projeto). Isso criará o banco `db_estoque` e as tabelas `usuarios` e `produtos`.

5.  **Verificar Conexão (Opcional):**
    * O arquivo `config/database.php` está configurado para o padrão XAMPP (`DB_USER = 'root'` e `DB_PASS = ''`). Se o seu MySQL tiver uma senha diferente, ajuste este arquivo.

6.  **Acessar o Sistema:**
    * Abra seu navegador e acesse: `http://localhost/projeto-estoque/login.php`

## Diagrama do Banco de Dados

O banco de dados (`db_estoque`) possui duas tabelas principais:

```sql
usuarios
- id (INT, PK, AI)
- nome (VARCHAR)
- email (VARCHAR, UNIQUE)
- senha (VARCHAR)
- data_criacao (TIMESTAMP)

produtos
- id (INT, PK, AI)
- nome (VARCHAR)
- codigo (VARCHAR, UNIQUE)
- descricao (TEXT)
- quantidade_estoque (INT)
- preco_venda (DECIMAL)
- data_atualizacao (TIMESTAMP)
```