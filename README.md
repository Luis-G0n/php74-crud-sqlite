# CRUD de Contatos - PHP 7.4 + SQLite

Sistema simples para gerenciar contatos usando PHP 7.4, PDO e SQLite, sem frameworks.

## Requisitos

- Windows 10/11
- PHP 7.4 instalado em `C:\php74`
- Extensões PHP: `pdo_sqlite` e `sqlite3`

## Configuração do PHP

### 1. Habilitar extensões necessárias

Edite o arquivo `C:\php74\php.ini` e certifique-se de que as seguintes linhas estão descomentadas:

```ini
extension_dir="C:\php74\ext"
extension=pdo_sqlite
extension=sqlite3
```

### 2. Verificar se as extensões estão carregadas

Execute no PowerShell:

```powershell
& "C:\php74\php.exe" -m | Select-String sqlite
```

Você deve ver:
```
pdo_sqlite
sqlite3
```

## Como executar

### Opção 1: Usando o script PowerShell (recomendado)

```powershell
& ".\run.ps1"
```

### Opção 2: Comando direto

```powershell
& "C:\php74\php.exe" -S localhost:8000
```

### Acessar a aplicação

Abra seu navegador e acesse: http://localhost:8000

## Funcionalidades

- ✅ **Listar contatos** - Visualizar todos os contatos cadastrados
- ✅ **Buscar contatos** - Pesquisar por nome ou email
- ✅ **Criar contato** - Adicionar novo contato
- ✅ **Editar contato** - Modificar dados de contato existente
- ✅ **Excluir contato** - Remover contato (com confirmação)
- ✅ **Validação** - Campos obrigatórios e formato de email
- ✅ **Banco SQLite** - Arquivo `crud.sqlite` criado automaticamente

## Estrutura do projeto

```
projeto/
├── index.php          # Aplicação principal (CRUD completo)
├── crud.sqlite        # Banco de dados SQLite (criado automaticamente)
├── run.ps1           # Script para executar servidor
├── .gitignore        # Arquivos ignorados pelo Git
└── README.md         # Este arquivo
```

## Tecnologias utilizadas

- **PHP 7.4** - Linguagem de programação
- **PDO** - Camada de abstração de banco de dados
- **SQLite** - Banco de dados embarcado
- **HTML5** - Estrutura das páginas
- **CSS3** - Estilização (inline)
- **JavaScript** - Confirmação de exclusão

## Características técnicas

- **Prepared Statements** - Proteção contra SQL Injection
- **Validação de entrada** - Sanitização e validação de dados
- **Escape de saída** - Proteção contra XSS
- **Tratamento de erros** - Try/catch com PDO
- **Interface responsiva** - Design limpo e funcional
- **Compatibilidade PHP 7.4** - Sem features do PHP 8.x

## Solução de problemas

### Erro: "Class 'PDO' not found"
- Verifique se `extension=pdo_sqlite` está habilitada no `php.ini`
- Reinicie o servidor após alterar o `php.ini`

### Erro: "SQLite3 not found"
- Verifique se `extension=sqlite3` está habilitada no `php.ini`
- Confirme que o `extension_dir` aponta para `C:\php74\ext`

### Banco não é criado
- Verifique permissões de escrita na pasta do projeto
- Execute o PHP como administrador se necessário

### Porta 8000 em uso
- Altere a porta no comando: `& "C:\php74\php.exe" -S localhost:8080`
- Ou mate o processo que está usando a porta 8000

## Desenvolvimento

Este é um projeto educacional que demonstra:
- CRUD básico em PHP puro
- Uso de PDO com SQLite
- Boas práticas de segurança
- Interface web simples e funcional

Para produção, considere:
- Implementar autenticação
- Adicionar paginação
- Melhorar tratamento de erros
- Implementar logs
- Adicionar testes automatizados
