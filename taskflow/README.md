# TaskFlow - PHP + MySQL + MVC

Gerenciador de tarefas com cadastro/login (bcrypt), dashboard e CRUD completo.

## Como rodar
1. Crie o banco: importe `database/schema.sql` no MySQL (phpMyAdmin ou terminal).
2. Ajuste usuario/senha em `config/config.php`.
3. No terminal do VS Code, na pasta do projeto:
   `php -S localhost:8000 -t public`
4. Abra http://localhost:8000

## Padroes de projeto
- Singleton (Core/Database.php)
- Repository (Repositories/*)
- Front Controller + Router (public/index.php, Core/Router.php)
