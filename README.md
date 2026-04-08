# SCEE - Sistema de Controle de Estoque e Empréstimos

<p align="center">
  <img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="300">
</p>

## 📝 Sobre o Projeto
O **SCEE** foi desenvolvido como parte da disciplina de Desenvolvimento de Sistemas. O objetivo é gerenciar o inventário de equipamentos de uma instituição, permitindo o controle de retiradas (empréstimos) e garantindo a integridade dos dados.

## 🚀 Funcionalidades
- **RF01 - Autenticação:** Acesso restrito via login e senha (suporta perfis Administrador e Professor).
- **RF02 - CRUD de Equipamentos:** Cadastro, listagem e exclusão de itens.
- **RF03 - Controle de Empréstimos:** Sistema de transição de estado (Disponível/Emprestado) com registro de requerente e data, impedindo a exclusão de itens em uso.

## 🛠️ Tecnologias Utilizadas
- **Framework:** Laravel 11
- **Linguagem:** PHP 8.2+
- **Banco de Dados:** MySQL
- **Interface:** Bootstrap 5 & Blade Engine

## 📊 Estrutura do Banco de Dados (DER)
- **Tabela `users`**: Gerencia os acessos (`id`, `nome`, `login`, `password`).
- **Tabela `equipamentos`**: Gerencia os itens (`id`, `nome`, `descricao`, `status`, `requerente`, `data_emprestimo`).

## ⚙️ Como rodar o projeto
1. Clone o repositório.
2. Execute `composer install`.
3. Renomeie o arquivo `.env.example` para `.env` e configure suas credenciais de banco de dados.
4. Importe o arquivo `database.sql` (disponível na raiz) para o seu MySQL.
5. Execute `php artisan serve`.

## 👤 Aluno
- **Nome:** Kaio
