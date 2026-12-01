<?php
header('Content-Type: application/json; charset=utf-8');

// Configuração de conexão com o Banco de Dados MySQL
$host = 'localhost';
$db   = 'lucrobox';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'error' => 'Erro de conexão com o banco de dados: ' . $e->getMessage()]);
    exit;
}

$action = $_GET['action'] ?? '';
$method = $_SERVER['REQUEST_METHOD'];

try {
    if ($action === 'list' && $method === 'GET') {
        $stmt = $pdo->query("SELECT * FROM produtos");
        $dados = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $produtos = array_map(function($p) {
            return [
                'id' => (int)$p['id'],
                'nome' => $p['nome'],
                'qtd' => (int)$p['qtd'],
                'precoLote' => (float)$p['preco_lote'],
                'vendaTipo' => $p['venda_tipo'],
                'precoVenda' => (float)$p['preco_venda'],
                'precoUnitario' => (float)$p['preco_unitario'],
                'lucroUnitario' => (float)$p['lucro_unitario'],
                'lucroTotal' => (float)$p['lucro_total'],
                'status' => $p['status']
            ];
        }, $dados);

        echo json_encode(['success' => true, 'produtos' => $produtos]);
    } 
    elseif ($action === 'create' && $method === 'POST') {
        $input = json_decode(file_get_contents('php://input'), true);
        
        $nome = trim($input['nome'] ?? '');
        $qtd = intval($input['qtd'] ?? 0);
        $precoLote = floatval($input['precoLote'] ?? 0);
        $vendaTipo = $input['vendaTipo'] ?? 'U';
        $precoVenda = floatval($input['precoVenda'] ?? 0);

        if ($nome === '' || $qtd <= 0 || $precoLote <= 0 || $precoVenda <= 0) {
            throw new Exception('Preencha todos os campos corretamente.');
        }

        $precoUnitario = $precoLote / $qtd;
        if ($vendaTipo === 'U') {
            $lucroUnitario = $precoVenda - $precoUnitario;
            $lucroTotal = $lucroUnitario * $qtd;
        } else {
            $lucroTotal = $precoVenda - $precoLote;
            $lucroUnitario = $lucroTotal / $qtd;
        }
        $status = $lucroTotal >= 0 ? 'Lucro' : 'Prejuízo';

        $stmt = $pdo->prepare("INSERT INTO produtos (nome, qtd, preco_lote, venda_tipo, preco_venda, preco_unitario, lucro_unitario, lucro_total, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$nome, $qtd, $precoLote, $vendaTipo, $precoVenda, $precoUnitario, $lucroUnitario, $lucroTotal, $status]);
        
        $id = $pdo->lastInsertId();
        
        $produtoCriado = [
            'id' => (int)$id,
            'nome' => $nome,
            'qtd' => $qtd,
            'precoLote' => $precoLote,
            'vendaTipo' => $vendaTipo,
            'precoVenda' => $precoVenda,
            'precoUnitario' => $precoUnitario,
            'lucroUnitario' => $lucroUnitario,
            'lucroTotal' => $lucroTotal,
            'status' => $status
        ];

        echo json_encode(['success' => true, 'produto' => $produtoCriado]);
    } 
    elseif ($action === 'calcularMargem' && $method === 'GET') {
        $nome = trim($_GET['nome'] ?? '');
        $margem = floatval($_GET['margem'] ?? 0);

        $stmt = $pdo->prepare("SELECT * FROM produtos WHERE LOWER(nome) = LOWER(?)");
        $stmt->execute([$nome]);
        $produto = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$produto) {
            throw new Exception('Produto não encontrado!');
        }

        $precoUnitario = (float)$produto['preco_unitario'];
        $novoPreco = $precoUnitario * (1 + $margem / 100);

        echo json_encode(['success' => true, 'novoPreco' => $novoPreco]);
    }
    elseif ($action === 'calcularLucroReal' && $method === 'GET') {
        $despesas = floatval($_GET['despesas'] ?? 0);

        $stmt = $pdo->query("SELECT SUM(lucro_total) as total FROM produtos");
        $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
        $total = floatval($resultado['total'] ?? 0);

        $lucroReal = $total - $despesas;

        echo json_encode(['success' => true, 'lucroReal' => $lucroReal]);
    }
    elseif ($action === 'reset' && $method === 'DELETE') {
        $pdo->exec("DELETE FROM produtos");
        echo json_encode(['success' => true]);
    } 
    else {
        throw new Exception('Ação inválida ou método não suportado.');
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>