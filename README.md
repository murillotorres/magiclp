# Documentação do Projeto MAGICLP

Este documento explica como configurar, rodar e desenvolver o projeto **MAGICLP**, incluindo:

- Configuração do ambiente Docker (WordPress + PHP-FPM + MySQL + Nginx + phpMyAdmin)
- Configuração do tema personalizado **magiclp**
- Instalação e uso do **Tailwind CSS 4.x** no tema
- Como rodar o ambiente completo durante o desenvolvimento

---

# 1. Estrutura do Projeto

magiclp/
├─ docker-compose.yml
├─ nginx/
│ └─ default.conf
├─ php/
│ └─ Dockerfile
├─ src/
│ ├─ (arquivos do WordPress são criados automaticamente)
│ └─ wp-content/
│ └─ themes/
│ └─ magiclp/ ← nosso tema personalizado

A pasta **src** receberá automaticamente os arquivos do WordPress quando o Docker for iniciado.

---

## 2. Como Rodar o WordPress via Docker

Certifique-se de estar na pasta raiz do projeto (`magiclp/`).

## Subir os containers

```bash
docker-compose up -d
```

Isso iniciará:

db → MySQL 8

wordpress → PHP 8.3 + WordPress

nginx → Servindo o WordPress

phpmyadmin → Interface para gerenciar o banco

### Acessos

Serviço URL
WordPress http://localhost:8080

phpMyAdmin http://localhost:8081

Credenciais do MySQL:

Banco: magiclp_wp

Usuário: magiclp_user

Senha: magiclp_pass

Root: magiclp_root

# 3. Tema MAGICLP – Como está organizado

src/wp-content/themes/magiclp

E contém:

style.css → cabeçalho do tema

functions.php → funções essenciais

header.php, footer.php, index.php → templates base

theme.json → configurações do editor Gutenberg

resources/css/app.css → arquivo fonte do Tailwind

assets/css/app.css → arquivo CSS gerado pelo Tailwind

package.json → scripts e dependências do tema

# 4. Instalando o Tailwind CSS no Tema

```bash
cd src/wp-content/themes/magiclp
yarn install
npm install
```

O Tailwind é executado via CLI fornecido pelo pacote @tailwindcss/cli.

# 5. Rodando o Tailwind CSS no modo desenvolvimento

```bash
yarn dev
```

# 6. Fluxo Completo de Desenvolvimento

```bash
docker-compose up -d
cd src/wp-content/themes/magiclp
yarn dev
```
