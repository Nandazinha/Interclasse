# Interclasse ETEC 2026 - PHP Puro com Laragon/MySQL

Site completo do Interclasse ETEC 2026 desenvolvido em PHP puro, HTML5 e CSS3, pronto para usar com Laragon e MySQL.

## 📋 Requisitos

- **Laragon** (com Apache e MySQL)
- **PHP 7.4+**
- **MySQL 5.7+**
- **Navegador moderno** (Chrome, Firefox, Safari, Edge)

## 🚀 Instalação

### 1. Preparar o Ambiente

1. **Instale o Laragon** (se ainda não tiver):
   - Download: https://laragon.org/
   - Instale na pasta padrão (C:\laragon)

2. **Inicie o Laragon**:
   - Clique no botão "Start All"
   - Verifique se Apache e MySQL estão rodando (ícones verdes)

### 2. Copiar Arquivos do Projeto

1. **Copie a pasta do projeto**:
   - Extraia os arquivos fornecidos
   - Copie a pasta `interclasse-etec-php` para: `C:\laragon\www\`

2. **Resultado esperado**:
   ```
   C:\laragon\www\interclasse-etec-php\
   ├── includes/
   ├── pages/
   ├── assets/
   ├── index.php
   ├── login.php
   ├── logout.php
   └── database.sql
   ```

### 3. Criar o Banco de Dados

1. **Abra o phpMyAdmin**:
   - Clique em "Database" no Laragon
   - Ou acesse: http://localhost/phpmyadmin

2. **Crie o banco de dados**:
   - Clique em "New" (ou "Nova")
   - Digite o nome: `interclasse_etec`
   - Clique em "Create"

3. **Importe as tabelas**:
   - Selecione o banco `interclasse_etec`
   - Clique na aba "Import" (ou "Importar")
   - Selecione o arquivo `database.sql`
   - Clique em "Import"

### 4. Acessar o Site

1. **Abra seu navegador** e acesse:
   ```
   http://localhost/interclasse-etec-php/
   ```

2. **Faça login** com as credenciais padrão:
   - **Usuário**: admin
   - **Senha**: admin123

## 📁 Estrutura de Pastas

```
interclasse-etec-php/
├── includes/
│   ├── config.php          # Configuração do banco de dados
│   ├── functions.php       # Funções auxiliares
│   ├── header.php          # Navbar e início do HTML
│   └── footer.php          # Rodapé e fim do HTML
├── pages/
│   ├── modalidades.php     # Página de Modalidades
│   ├── confrontos.php      # Página de Confrontos
│   ├── calendario.php      # Página de Calendário
│   ├── times.php           # Página de Times
│   ├── jogadores.php       # Página de Jogadores
│   ├── jogador-detalhe.php # Detalhes do Jogador
│   └── campeoes.php        # Página de Campeões
├── assets/
│   ├── css/
│   │   └── style.css       # Estilos CSS (tema dark)
│   ├── js/
│   │   └── script.js       # Scripts JavaScript
│   └── images/             # Imagens do projeto
├── uploads/                # Pasta para uploads
├── index.php               # Página inicial
├── login.php               # Página de login
├── logout.php              # Logout
└── database.sql            # Script SQL do banco
```

## 🔧 Configuração do Banco de Dados

Se precisar alterar as credenciais do MySQL, edite o arquivo `includes/config.php`:

```php
define('DB_HOST', 'localhost');  // Host do MySQL
define('DB_USER', 'root');       // Usuário MySQL
define('DB_PASS', '');           // Senha MySQL (vazio por padrão no Laragon)
define('DB_NAME', 'interclasse_etec');  // Nome do banco
```

## 🎨 Personalização

### Alterar Cores

Edite `assets/css/style.css` e procure por `:root`:

```css
:root {
    --primary: #ff4444;           /* Cor vermelha principal */
    --primary-dark: #cc0000;      /* Vermelho escuro */
    --bg-dark: #0a0a0a;           /* Fundo escuro */
    --bg-secondary: #1a1a1a;      /* Fundo secundário */
    --text-primary: #ffffff;      /* Texto principal */
    --text-secondary: #b0b0b0;    /* Texto secundário */
}
```

### Adicionar Dados

Use o phpMyAdmin para inserir:
- Novos usuários
- Times
- Jogadores
- Partidas
- Modalidades

## 🔐 Segurança

### Criar Novo Usuário Admin

1. Abra o phpMyAdmin
2. Vá para a tabela `usuarios`
3. Clique em "Insert" (ou "Inserir")
4. Preencha os dados:
   - **usuario**: seu_usuario
   - **email**: seu_email@etec.com
   - **nome**: Seu Nome
   - **senha**: Use a função `PASSWORD()` do MySQL ou gere um hash com:
     ```php
     echo password_hash('sua_senha', PASSWORD_BCRYPT);
     ```
   - **papel**: admin

## 📱 Responsividade

O site é totalmente responsivo e funciona em:
- Desktop (1920px+)
- Tablet (768px - 1024px)
- Mobile (320px - 767px)

## 🐛 Troubleshooting

### Erro: "Erro de conexão"
- Verifique se o MySQL está rodando no Laragon
- Confirme as credenciais em `includes/config.php`
- Verifique se o banco `interclasse_etec` foi criado

### Erro: "Tabela não encontrada"
- Importe novamente o arquivo `database.sql`
- Verifique se o banco está selecionado

### Páginas em branco
- Verifique o arquivo `error_log` do Apache
- Ative o debug em `includes/config.php`:
  ```php
  error_reporting(E_ALL);
  ini_set('display_errors', 1);
  ```

## 📞 Suporte

Para dúvidas sobre Laragon:
- Site oficial: https://laragon.org/
- Documentação: https://laragon.org/docs/

## 📄 Licença

Este projeto é fornecido como está para uso educacional.

---

**Desenvolvido para o Interclasse ETEC 2026**
