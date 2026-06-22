# Dev-on-the-Praia 🏖️ (Sistema de Quiosque)

Aplicação corporativa moderna de gestão de quiosques de praia, desenvolvida utilizando uma arquitetura robusta e tecnologias de ponta.

---

## 🛠️ Stack Tecnológica

O projeto adota uma abordagem de desenvolvimento de aplicativo único (SPA) integrada, eliminando a necessidade de construir APIs REST complexas e separadas:

*   **Backend:** `Laravel` (PHP 8.2+) como framework robusto de banco de dados, autenticação e regras de negócio.
*   **Ponte de Integração:** `Inertia.js` (React Adapter) para conectar o backend Laravel ao frontend de forma transparente, roteando dados diretamente das Controllers do Laravel para componentes React sem a necessidade de APIs JSON manuais.
*   **Frontend:** `React 19` estruturado com componentes funcionais modernos e Hooks.
*   **Segurança de Tipos:** `TypeScript` configurado globalmente para segurança no fluxo de dados.
*   **Componentização e UI:**
    *   `Radix UI` para elementos de acessibilidade sem estilos (Headless UI).
    *   `Lucide React` para pacote de ícones.
*   **Estilização:** `Tailwind CSS v4` (utilizando as mais recentes otimizações nativas de compilação via Vite).
*   **Ferramentas de Compilação:** `Vite` com integração de Hot Module Replacement (HMR).

---

## 📂 Estrutura do Projeto

*   `Quiosque/`: Diretório contendo a aplicação Laravel principal.
    *   `app/`: Código-fonte do PHP/Laravel (Models, Controllers, Providers).
    *   `resources/js/`: Código-fonte do Frontend React + TypeScript (Páginas, Componentes, Layouts).
    *   `routes/web.php`: Rotas da aplicação web gerenciadas pelo Laravel e renderizadas via Inertia.
    *   `database/`: Migrations, Seeders e Factories do banco de dados (SQLite/MySQL).
    *   `vite.config.ts`: Configurações de compilação e plugins do Laravel/React.

---

## 🚀 Como Executar Localmente

### 1. Configurando o Backend (Laravel)
Navegue até a pasta da aplicação:
```bash
cd Quiosque
```
Instale as dependências do PHP via Composer:
```bash
composer install
```
Configure as variáveis de ambiente:
```bash
cp .env.example .env
```
Gere a chave da aplicação:
```bash
php artisan key:generate
```
Execute as migrações do banco de dados:
```bash
php artisan migrate
```

### 2. Configurando o Frontend (React + Vite)
Instale os pacotes npm:
```bash
npm install
```

### 3. Rodando em Modo Desenvolvimento
Inicie o servidor de compilação rápida do frontend (Vite):
```bash
npm run dev
```
Em outro terminal, inicie o servidor embutido do PHP:
```bash
php artisan serve
```
Acesse a aplicação em: `http://localhost:8000`.
