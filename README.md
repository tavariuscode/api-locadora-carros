# 🚗 API de Locadora de Carros

Esta é uma API RESTful desenvolvida em Laravel 8 para o gerenciamento de uma locadora de carros. O projeto conta com um ambiente conteinerizado customizado em Docker, garantindo portabilidade, isolamento e facilidade de execução em qualquer sistema operacional (como Ubuntu/Linux).

## 🚀 Tecnologias Utilizadas

* **PHP 8.4** (Imagem oficial `php:8.4-apache`)
* **Laravel 8**
* **Banco de Dados:** MySQL 8.0 (Imagem oficial `mysql:8.0`)
* **Servidor Web:** Apache (Configurado com `mod_rewrite` ativo para rotas do Laravel)
* **Ferramenta de Testes:** Postman / DBeaver

## 🛠️ Funcionalidades Atuais

* **Marcas:** CRUD completo com suporte a uploads de imagens (via `form-data`).
* **Modelos:** Gerenciamento de modelos vinculados às marcas.
* **Carros:** Controle de frotas e consultas associadas.

## 📌 Principais Endpoints da API

A API responde localmente na porta `8000`. Lembre-se de utilizar o Header `Accept: application/json` nas requisições do Postman.

* `GET /api/carro` - Lista todos os veículos cadastrados (retorna `[]` se o banco estiver vazio).
* `GET /api/marca` - Lista todas as marcas do sistema.
* `POST /api/marca` - Cadastro de nova marca (Aceita os campos `nome` e `imagem` no Body como `form-data`).

## 🐋 Como Executar o Projeto com Docker (Ambiente de Desenvolvimento)

### Pré-requisitos
* Docker e Docker Compose instalados na máquina hospedeira.
* Porta `8000` e `3306` livres no Host.

### Passo a Passo para Inicialização

1. **Clonar o repositório:**
   ```bash
   git clone https://github.com
   cd nome-do-projeto
   ```

2. **Configurar as Variáveis de Ambiente:**
   Copie o arquivo de exemplo. O projeto já está preparado para se conectar à rede interna do container MySQL automaticamente.
   ```bash
   cp .env.example .env
   ```

3. **Subir os Containers (Modo em segundo plano):**
   ```bash
   docker compose up -d
   ```

4. **Instalar o Driver do MySQL e Ajustar Permissões (Padrão Linux/Ubuntu):**
   Para que o container execute sem erros de permissão de escrita de logs (`Permission denied`) ou ausência de driver de banco, rode os comandos de infraestrutura abaixo:
   ```bash
   # Instala a extensão pdo_mysql e reinicia o servidor web
   docker compose exec app docker-php-ext-install pdo_mysql
   docker compose restart app

   # Ajusta o proprietário e as permissões das pastas de escrita do Laravel
   docker compose exec app chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache
   docker compose exec app chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache
   ```

5. **Configurar o Servidor Apache Interno:**
   Aponte o DocumentRoot do container para a pasta `/public` do Laravel e ative a reescrita de URL:
   ```bash
   docker compose exec app sed -i 's|/var/www/html|/var/www/html/public|g' /etc/apache2/sites-available/000-default.conf
   docker compose exec app a2enmod rewrite
   docker compose restart app
   ```

6. **Gerar a Chave da Aplicação e Rodar as Migrations:**
   ```bash
   docker compose exec app php artisan key:generate
   docker compose exec app php artisan migrate
   ```

A API estará pronta para receber requisições em: `http://localhost:8000/api/carro`

---
## ⚙️ Conexão Externa com o Banco (DBeaver / DataGrip)
Caso queira gerenciar as tabelas visualmente, configure seu cliente de banco de dados com:
* **Host:** `localhost` ou `127.0.0.1` | **Porta:** `3306`
* **Database:** `lc` | **User:** `sail` | **Password:** `password`
* *Nota:* Caso utilize o DBeaver com MySQL 8+, lembre-se de marcar a propriedade do driver `allowPublicKeyRetrieval` como `true`.

---
Desenvolvido por Heder Pinheiro.
