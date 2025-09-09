<?php
/**
 * CRUD de Contatos - PHP 7.4 + PDO + SQLite
 * Sistema simples para gerenciar contatos (id, nome, email)
 */

// Configurações do banco
$dbFile = __DIR__ . '/crud.sqlite';

// Inicializar banco e tabela
try {
    $pdo = new PDO("sqlite:$dbFile");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Criar tabela se não existir
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS contatos (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            nome TEXT NOT NULL,
            email TEXT NOT NULL UNIQUE,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        )
    ");
} catch (PDOException $e) {
    die("Erro no banco: " . htmlspecialchars($e->getMessage()));
}

// Função para escapar saída HTML
function h($str) {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

// Função para redirecionar
function redirect($url) {
    header("Location: $url");
    exit;
}

// Processar ações
$action = $_GET['action'] ?? 'index';
$message = '';
$error = '';

switch ($action) {
    case 'create':
        // Exibir formulário de criação
        break;
        
    case 'store':
        // Criar novo contato
        if ($_POST) {
            $nome = trim($_POST['nome'] ?? '');
            $email = trim($_POST['email'] ?? '');
            
            if (empty($nome) || empty($email)) {
                $error = 'Nome e email são obrigatórios';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = 'Email inválido';
            } else {
                try {
                    $stmt = $pdo->prepare("INSERT INTO contatos (nome, email) VALUES (?, ?)");
                    $stmt->execute([$nome, $email]);
                    $message = 'Contato criado com sucesso!';
                    redirect('?action=index&msg=' . urlencode($message));
                } catch (PDOException $e) {
                    if ($e->getCode() == 23000) { // UNIQUE constraint
                        $error = 'Email já existe';
                    } else {
                        $error = 'Erro ao criar contato: ' . $e->getMessage();
                    }
                }
            }
        }
        break;
        
    case 'edit':
        // Exibir formulário de edição
        $id = (int)($_GET['id'] ?? 0);
        if ($id <= 0) {
            $error = 'ID inválido';
        } else {
            try {
                $stmt = $pdo->prepare("SELECT * FROM contatos WHERE id = ?");
                $stmt->execute([$id]);
                $contato = $stmt->fetch(PDO::FETCH_ASSOC);
                if (!$contato) {
                    $error = 'Contato não encontrado';
                }
            } catch (PDOException $e) {
                $error = 'Erro ao buscar contato: ' . $e->getMessage();
            }
        }
        break;
        
    case 'update':
        // Atualizar contato
        if ($_POST) {
            $id = (int)($_POST['id'] ?? 0);
            $nome = trim($_POST['nome'] ?? '');
            $email = trim($_POST['email'] ?? '');
            
            if ($id <= 0) {
                $error = 'ID inválido';
            } elseif (empty($nome) || empty($email)) {
                $error = 'Nome e email são obrigatórios';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = 'Email inválido';
            } else {
                try {
                    $stmt = $pdo->prepare("UPDATE contatos SET nome = ?, email = ? WHERE id = ?");
                    $stmt->execute([$nome, $email, $id]);
                    if ($stmt->rowCount() > 0) {
                        $message = 'Contato atualizado com sucesso!';
                        redirect('?action=index&msg=' . urlencode($message));
                    } else {
                        $error = 'Contato não encontrado';
                    }
                } catch (PDOException $e) {
                    if ($e->getCode() == 23000) { // UNIQUE constraint
                        $error = 'Email já existe';
                    } else {
                        $error = 'Erro ao atualizar contato: ' . $e->getMessage();
                    }
                }
            }
        }
        break;
        
    case 'delete':
        // Excluir contato
        $id = (int)($_GET['id'] ?? 0);
        if ($id <= 0) {
            $error = 'ID inválido';
        } else {
            try {
                $stmt = $pdo->prepare("DELETE FROM contatos WHERE id = ?");
                $stmt->execute([$id]);
                if ($stmt->rowCount() > 0) {
                    $message = 'Contato excluído com sucesso!';
                } else {
                    $error = 'Contato não encontrado';
                }
            } catch (PDOException $e) {
                $error = 'Erro ao excluir contato: ' . $e->getMessage();
            }
            redirect('?action=index&msg=' . urlencode($message ?? $error));
        }
        break;
        
    case 'index':
    default:
        // Listar contatos
        $search = trim($_GET['q'] ?? '');
        $contatos = [];
        
        try {
            if ($search) {
                $stmt = $pdo->prepare("SELECT * FROM contatos WHERE nome LIKE ? OR email LIKE ? ORDER BY nome");
                $searchTerm = "%$search%";
                $stmt->execute([$searchTerm, $searchTerm]);
            } else {
                $stmt = $pdo->prepare("SELECT * FROM contatos ORDER BY nome");
                $stmt->execute();
            }
            $contatos = $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            $error = 'Erro ao buscar contatos: ' . $e->getMessage();
        }
        break;
}

// Capturar mensagem da URL
if (isset($_GET['msg'])) {
    $message = $_GET['msg'];
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD de Contatos</title>
    <style>
        body {
            font-family: system-ui, -apple-system, sans-serif;
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
            line-height: 1.6;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #e0e0e0;
        }
        .btn {
            background: #007bff;
            color: white;
            padding: 8px 16px;
            text-decoration: none;
            border-radius: 4px;
            border: none;
            cursor: pointer;
            font-size: 14px;
        }
        .btn:hover { background: #0056b3; }
        .btn-danger { background: #dc3545; }
        .btn-danger:hover { background: #c82333; }
        .btn-success { background: #28a745; }
        .btn-success:hover { background: #218838; }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
        }
        .form-group input {
            width: 100%;
            padding: 8px 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
        }
        .form-group input:focus {
            outline: none;
            border-color: #007bff;
            box-shadow: 0 0 0 2px rgba(0,123,255,0.25);
        }
        .search-box {
            margin-bottom: 20px;
        }
        .search-box input {
            width: 300px;
            padding: 8px 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        .table th,
        .table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        .table th {
            background: #f8f9fa;
            font-weight: 600;
        }
        .table tr:hover {
            background: #f8f9fa;
        }
        .alert {
            padding: 12px 16px;
            border-radius: 4px;
            margin-bottom: 20px;
        }
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .alert-danger {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .actions {
            white-space: nowrap;
        }
        .actions a {
            margin-right: 8px;
        }
        .no-data {
            text-align: center;
            color: #666;
            padding: 40px;
            font-style: italic;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>CRUD de Contatos</h1>
        <a href="?action=create" class="btn btn-success">+ Novo Contato</a>
    </div>

    <?php if ($message): ?>
        <div class="alert alert-success"><?= h($message) ?></div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?= h($error) ?></div>
    <?php endif; ?>

    <?php if ($action === 'index'): ?>
        <!-- Lista de contatos -->
        <div class="search-box">
            <form method="GET">
                <input type="hidden" name="action" value="index">
                <input type="text" name="q" value="<?= h($search) ?>" placeholder="Buscar por nome ou email...">
                <button type="submit" class="btn">Buscar</button>
                <?php if ($search): ?>
                    <a href="?action=index" class="btn">Limpar</a>
                <?php endif; ?>
            </form>
        </div>

        <?php if (empty($contatos)): ?>
            <div class="no-data">
                <?= $search ? 'Nenhum contato encontrado para "' . h($search) . '"' : 'Nenhum contato cadastrado' ?>
            </div>
        <?php else: ?>
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>Email</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($contatos as $contato): ?>
                        <tr>
                            <td><?= h($contato['id']) ?></td>
                            <td><?= h($contato['nome']) ?></td>
                            <td><?= h($contato['email']) ?></td>
                            <td class="actions">
                                <a href="?action=edit&id=<?= $contato['id'] ?>" class="btn">Editar</a>
                                <a href="?action=delete&id=<?= $contato['id'] ?>" 
                                   class="btn btn-danger" 
                                   onclick="return confirm('Tem certeza que deseja excluir este contato?')">Excluir</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>

    <?php elseif ($action === 'create'): ?>
        <!-- Formulário de criação -->
        <h2>Novo Contato</h2>
        <form method="POST" action="?action=store">
            <div class="form-group">
                <label for="nome">Nome:</label>
                <input type="text" id="nome" name="nome" required>
            </div>
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required>
            </div>
            <div class="form-group">
                <button type="submit" class="btn btn-success">Salvar</button>
                <a href="?action=index" class="btn">Cancelar</a>
            </div>
        </form>

    <?php elseif ($action === 'edit' && isset($contato)): ?>
        <!-- Formulário de edição -->
        <h2>Editar Contato</h2>
        <form method="POST" action="?action=update">
            <input type="hidden" name="id" value="<?= h($contato['id']) ?>">
            <div class="form-group">
                <label for="nome">Nome:</label>
                <input type="text" id="nome" name="nome" value="<?= h($contato['nome']) ?>" required>
            </div>
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" value="<?= h($contato['email']) ?>" required>
            </div>
            <div class="form-group">
                <button type="submit" class="btn btn-success">Atualizar</button>
                <a href="?action=index" class="btn">Cancelar</a>
            </div>
        </form>
    <?php endif; ?>
</body>
</html>
