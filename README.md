# Sistema de Gerenciamento de Tarefas - Laravel

---

## Introdução

Este é um sistema CRUD (Create, Read, Update, Delete) completo para gerenciamento de tarefas desenvolvido com Laravel e Blade. O projeto oferece uma interface intuitiva para criar, visualizar, editar e excluir tarefas de forma eficiente.

### Características principais:
- Interface responsiva e amigável
- Sistema de autenticação completo
- Operações CRUD completas para tarefas
- Design moderno inspirado em CoreUI/AdminLTE
- Integração com Blade + AlpineJS

---

## Screenshots

![](https://laraveldaily.com/uploads/2025/05/LoginPage.png)

![](https://laraveldaily.com/uploads/2025/05/RegisterPage.png)

![](https://laraveldaily.com/uploads/2025/05/DashboardPage.png)

![](https://laraveldaily.com/uploads/2025/05/ProfilePage.png)

---

## Funcionalidades

O sistema inclui todas as funcionalidades essenciais para gerenciamento de tarefas:

### Sistema de Autenticação
- Login de usuários
- Registro de novos usuários
- Recuperação de senha
- Confirmação de email

### Gerenciamento de Tarefas
- **Criar**: Adicionar novas tarefas com título, descrição e status
- **Visualizar**: Listar todas as tarefas em uma interface organizada
- **Editar**: Modificar informações das tarefas existentes
- **Excluir**: Remover tarefas concluídas ou desnecessárias

### Interface do Usuário
- Dashboard principal
- Configurações de perfil
- Página de informações do usuário
- Atualização de senha
- Preferências de aparência

---

## Como usar?

### Pré-requisitos
- PHP >= 8.2
- Composer
- Node.js & NPM
- MySQL ou PostgreSQL

### Instalação

1. Clone o repositório:
```bash
git clone https://github.com/seu-usuario/Crud-Laravel-Tarefas.git
cd Crud-Laravel-Tarefas
```

2. Instale as dependências do PHP:
```bash
composer install
```

3. Instale as dependências do Node.js:
```bash
npm install
```

4. Copie o arquivo de ambiente:
```bash
cp .env.example .env
```

5. Configure seu banco de dados no arquivo `.env`

6. Gere a chave da aplicação:
```bash
php artisan key:generate
```

7. Execute as migrações:
```bash
php artisan migrate
```

8. Compile os assets:
```bash
npm run dev
```

9. Inicie o servidor:
```bash
php artisan serve
```

---

## Tecnologias Utilizadas

- **Backend**: Laravel 11
- **Frontend**: Blade Templates + AlpineJS
- **Styling**: Bootstrap + CoreUI
- **Database**: MySQL/PostgreSQL
- **Authentication**: Laravel Breeze
- **Build Tools**: Vite

---

## Contribuição

1. Faça um fork do projeto
2. Crie uma branch para sua feature (`git checkout -b feature/nova-funcionalidade`)
3. Commit suas mudanças (`git commit -am 'Adiciona nova funcionalidade'`)
4. Push para a branch (`git push origin feature/nova-funcionalidade`)
5. Abra um Pull Request

---

## Licença

Este projeto é open-source e licenciado sob a [Licença MIT](LICENSE).
