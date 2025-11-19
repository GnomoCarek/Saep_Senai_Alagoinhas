# SAEP System - Sistema de Gerenciamento de Peças

Este é um sistema simples de gerenciamento de estoque e cadastro de peças, desenvolvido em PHP com MySQL. Ele permite o controle de usuários, o registro de peças e a movimentação de estoque.

## Funcionalidades Principais

### 1. Autenticação e Gerenciamento de Usuários
-   **Login**: Usuários podem acessar o sistema com e-mail e senha. As senhas são armazenadas de forma segura (hashing bcrypt).
-   **Logout**: Encerra a sessão do usuário e o redireciona para a tela de login.
-   **Controle de Acesso**: Garante que apenas usuários autenticados possam acessar as páginas restritas do sistema.
-   **Registro de Usuários**: Permite a criação de novas contas de usuário através de um formulário web.

### 2. Gerenciamento de Peças (Produtos)
-   **Dashboard**: Exibe uma lista de todas as peças cadastradas no sistema.
-   **Busca de Peças**: Funcionalidade para filtrar peças por nome ou descrição.
-   **Adicionar Peça**: Permite incluir novas peças no inventário, com detalhes como nome, descrição, quantidade atual e quantidade mínima.
-   **Editar Peça**: Possibilita a modificação dos dados de peças existentes.
-   **Excluir Peça**: Remove peças do sistema.

### 3. Gerenciamento de Estoque
-   **Visualização de Estoque**: Oferece uma visão detalhada dos níveis de estoque das peças.
-   **Movimentação de Estoque**: Registra entradas e saídas de peças do inventário para um controle preciso.

### 4. Base de Dados
-   **Conexão MySQL (PDO)**: O sistema se conecta a um banco de dados MySQL para armazenar todas as informações.
-   **Estrutura da Base de Dados**: Inclui tabelas para `usuarios`, `pecas` e `movimentacoes_estoque`. Um arquivo `database.sql` é fornecido para configuração inicial.

### 5. Interface do Usuário
-   **Layout Responsivo**: O sistema utiliza um cabeçalho e um rodapé consistentes para uma experiência de usuário uniforme.
-   **Estilização**: O arquivo `assets/style.css` define o design global da aplicação.
-   **Rodapé Fixo ("Sticky Footer")**: Garante que o rodapé permaneça sempre na parte inferior da janela do navegador.

## Como Configurar e Executar

1.  **Servidor Web**: Certifique-se de ter um ambiente de servidor web (como XAMPP, WAMP ou LAMP) com PHP e MySQL instalados.
2.  **Base de Dados**:
    *   Crie um banco de dados MySQL chamado `saep_db`.
    *   Importe o arquivo `database.sql` para o banco de dados recém-criado. Isso criará as tabelas e inserirá dados de exemplo (incluindo usuários como `admin@email.com` com senha `admin123`).
3.  **Configuração do PHP**:
    *   Abra o arquivo `php.ini` do seu ambiente PHP (pode ser o `php.ini` do Apache ou do CLI, dependendo de como você executa scripts).
    *   Certifique-se de que a extensão `pdo_mysql` esteja habilitada. Procure pela linha `;extension=pdo_mysql` e remova o ponto e vírgula (`;`) do início.
    *   **Importante**: Se estiver usando XAMPP/WAMP, você pode precisar reiniciar o Apache após modificar o `php.ini`.
4.  **Acesso ao Sistema**:
    *   Coloque os arquivos do projeto no diretório `htdocs` (ou equivalente) do seu servidor web, por exemplo, em `C:\xampp\htdocs\Sistema`.
    *   Acesse o sistema pelo seu navegador, navegando para `http://localhost/Sistema/`.


