# 🎯 Sistema de Gestão de Eventos

![Laravel](https://img.shields.io/badge/Laravel-12-red)
![PHP](https://img.shields.io/badge/PHP-8.4+-blue)
![Tests](https://img.shields.io/badge/tests-Pest-green)
![License](https://img.shields.io/badge/license-MIT-lightgrey)
![Docker](https://img.shields.io/badge/docker-ready-blue)

Sistema de gestão de eventos desenvolvido com **Laravel 12**, focado em **boas práticas**, **escalabilidade** e **testabilidade**.

---

## 🚀 Funcionalidades

- 🔐 Autenticação de usuários
- 📅 CRUD completo de eventos
- ✅ Inscrição em eventos com validações
- 👥 Visualização de inscritos
- 📡 API RESTful com contagem de participantes
- 🧠 Regras de negócio bem definidas (Services + DTOs)

---

## 🛠️ Tecnologias

- PHP 8.4+
- Laravel 12
- MySQL / PostgreSQL
- Pest (testes)
- Docker + Laravel Sail
- DTOs + Services
- API Resources

---

## ⚙️ Setup do Projeto

### 1. Clonar

```bash
git clone <URL_DO_REPOSITORIO>
cd nome-do-projeto
```

### 2. Ambiente

```bash
cp .env.example .env
```

### 3. Subir com Docker (Sail)

```bash
./vendor/bin/sail up -d
```

### 4. Instalar dependências

```bash
./vendor/bin/sail composer install
```

### 5. Gerar chave

```bash
./vendor/bin/sail artisan key:generate
```

### 6. Banco

```env
DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=laravel
DB_USERNAME=sail
DB_PASSWORD=password
```

### 7. Migrations

```bash
./vendor/bin/sail artisan migrate
```

### 8. Rodar

http://localhost

---

## 🧪 Testes

```bash
./vendor/bin/sail test
```

---

## 📡 API

### Listagem

GET /api/events

## 🧱 Arquitetura

```
app/
├── DTOs/
├── Services/
├── Models/
├── Traits/
├── Http/
│   ├── Controllers/
│   ├── Requests/
│   └── Resources/

tests/
├── Feature/
├── Unit/
```

---

## 🔐 Regras de Negócio

- Usuário só gerencia próprios eventos
- Não pode duplicar inscrição
- Evento tem limite de capacidade
- Apenas criador vê inscritos

---

## 🧹 Qualidade de Código

### Pint

```bash
./vendor/bin/sail pint
```

### Larastan

```bash
./vendor/bin/sail phpstan analyse
```

---

## 🐳 Comandos úteis

```bash
./vendor/bin/sail up -d
./vendor/bin/sail down
./vendor/bin/sail shell
./vendor/bin/sail artisan migrate
```

---

## ⚠️ Problemas comuns

```bash
chmod -R 777 storage bootstrap/cache
```

---

## 📄 Licença

MIT

---

## 👨‍💻 Autor

Felipe Ferro
