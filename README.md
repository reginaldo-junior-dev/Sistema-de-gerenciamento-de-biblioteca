# Sistema de Gerenciamento de Biblioteca — SENAI

Sistema web de gerenciamento de biblioteca: cadastro de usuários e livros, empréstimos, devoluções, reservas, relatórios e notificações por e-mail.

- **Frontend:** React + Vite (JavaScript)
- **Backend:** PHP 8.2 (API em `php/`)
- **Banco de dados:** MySQL 8.0 (banco `biblioteca_senai`)
- **E-mail:** PHPMailer via SMTP

---

## 1. Executando com Docker (recomendado)

### Pré-requisitos

- [Docker Desktop](https://www.docker.com/products/docker-desktop/) instalado e em execução (já inclui o Docker Compose).
- Portas livres na sua máquina: **80** (frontend), **8080** (backend) e, se publicar o banco, **3306**.

### Passo a passo

1. **Baixe o projeto** (ou clone o repositório) e abra um terminal na pasta raiz do projeto, onde está o arquivo `docker-compose.yml`.

2. **Configure as variáveis de ambiente** no arquivo `.env` na raiz do projeto. Se o arquivo não existir, crie um a partir do exemplo abaixo:

   ```
   DB_USER=root
   DB_PASS=suasenha
   DB_NAME=biblioteca_senai

   APP_PORT=80
   PHP_PORT=8080

   APP_URL=http://localhost
   PHP_URL=http://localhost:8080

   MAIL_HOST=smtp.gmail.com
   MAIL_USERNAME=seuemail@gmail.com
   MAIL_PASSWORD=suasenha
   MAIL_PORT=465
   MAIL_ENCRYPT=ssl
   MAIL_FROM=seuemail@gmail.com
   ```

   - `DB_PASS`: senha do usuário root do MySQL que será criado no container.
   - `APP_PORT`/`PHP_PORT`: portas da sua máquina onde o frontend e o backend serão publicados (mude se as portas 80 ou 8080 já estiverem em uso).
   - `MAIL_*`: credenciais SMTP para envio de e-mails (recuperação de senha, confirmação de empréstimo, etc.). Se deixar vazio, o sistema funciona normalmente, apenas sem envio de e-mails.

3. **Suba os containers** (na primeira vez o build demora alguns minutos):

   ```
   docker compose up -d --build
   ```

4. **Aguarde o MySQL iniciar.** O banco `biblioteca_senai` é criado e populado automaticamente com o script `db-init/schema.sql` (esquema + dados de exemplo). Acompanhe com:

   ```
   docker compose ps
   ```

   Quando o serviço `biblioteca-db` aparecer como `healthy`, está pronto.

5. **Acesse o sistema** em [http://localhost](http://localhost).

### Serviços do stack

| Serviço       | Container          | Descrição                                                        | Porta da máquina |
|---------------|--------------------|------------------------------------------------------------------|------------------|
| `frontend`    | `biblioteca-front` | nginx servindo o build do React e fazendo proxy de `/php`        | 80               |
| `backend`     | `biblioteca-api`   | PHP 8.2 + Apache com a API                                       | 8080             |
| `db`          | `biblioteca-db`    | MySQL 8.0 com o banco inicializado                               | 3306 (interno)   |

### Comandos úteis

```
docker compose ps            # status dos containers
docker compose logs -f       # acompanhar logs de todos os serviços
docker compose logs -f backend   # logs só do backend
docker compose down          # parar e remover os containers (mantém os dados)
docker compose down -v       # parar e apagar também os volumes (banco e uploads)
docker compose up -d --build # subir novamente / rebuild após alterações
```

### Solução de problemas

- **Porta 80 ou 8080 em uso:** altere `APP_PORT`/`PHP_PORT` no `.env` e execute `docker compose up -d` novamente. Acesse o sistema pela nova porta.
- **Quer resetar o banco do zero:** `docker compose down -v` e depois `docker compose up -d` (o `schema.sql` será reimportado).
- **Alterou o frontend ou o backend e nada mudou:** rode `docker compose up -d --build` para rebuildar as imagens.

---

## 2. Executando sem Docker (desenvolvimento)

### Pré-requisitos

- [Node.js](https://nodejs.org/) 18 ou superior
- [PHP](https://www.php.net/downloads) 8.x com a extensão `mysqli` habilitada
- [MySQL](https://dev.mysql.com/downloads/installer/) 8.0 (ou XAMPP com MySQL)
- [Composer](https://getcomposer.org/)

### Passo a passo

1. **Banco de dados:** crie o banco e importe o esquema:

   ```
   mysql -u root -p -e "CREATE DATABASE IF NOT EXISTS biblioteca_senai;"
   mysql -u root -p biblioteca_senai < db-init/schema.sql
   ```

   No XAMPP, use o phpMyAdmin (http://localhost/phpmyadmin) para importar o arquivo `db-init/schema.sql`.

2. **Configure o backend:** entre na pasta `php`, copie o arquivo `.env.example` para `.env` e preencha com os dados do seu banco e do e-mail:

   ```
   cd php
   copy .env.example .env        # no Linux/macOS: cp .env.example .env
   ```

   Edite o `.env`:

   ```
   DB_HOST=localhost
   DB_USER=root
   DB_PASS=suasenha
   DB_NAME=biblioteca_senai

   APP_URL=http://localhost:5173
   PHP_URL=http://localhost:8080
   ```

3. **Instale as dependências do PHP (PHPMailer):**

   ```
   cd php
   composer install
   ```

4. **Suba o servidor PHP** com a pasta `php` como raiz, na porta 8080:

   ```
   cd php
   php -S localhost:8080
   ```

5. **Instale as dependências do frontend** (em outro terminal, na raiz do projeto):

   ```
   npm install
   ```

6. **Rode o frontend:**

   ```
   npm run dev
   ```

7. **Acesse o sistema** em [http://localhost:5173](http://localhost:5173). O Vite encaminha automaticamente as requisições `/php/...` para o servidor PHP na porta 8080.
