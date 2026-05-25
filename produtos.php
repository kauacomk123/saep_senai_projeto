<?php 
// Opcional: Controle de Sessão (recomendado se a dashboard for protegida)
session_start();
if (!isset($_SESSION['logado']) || $_SESSION['logado'] !== true) {
    header("Location: login.php");
    exit();
}

include ("conexao.php");

if ($_SERVER["REQUEST_METHOD"] == "POST"){
    $nome = $_POST['nome'];
    $preco = $_POST['preco'];
    $quantidade = $_POST['quantidade'];

    $sql = "INSERT INTO produtos(nome, preco, quantidade) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        die(" Erro no prepare: " . $conn->error);
    }

    // "sdi" -> Nome (string), Preço (double/decimal), Quantidade (integer)
    $stmt->bind_param("sdi", $nome, $preco, $quantidade);

    // CRUCIAL: Executa a gravação no banco de dados
    if ($stmt->execute()) {
        // Redireciona de volta para a listagem de estoque após cadastrar
        header("Location: estoque.php");
        exit();
    } else {
        $erro = "Erro ao cadastrar produto: " . $stmt->error;
    }
    
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Produtos</title>
    <style>
        /* Estilização baseada fielmente no layout do estoque */
        body { 
            font-family: 'Segoe UI', Arial, sans-serif; 
            background-color: #f4f6f9; 
            color: #333; 
            margin: 0; 
            padding: 20px; 
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 80vh;
        }
        .container { 
            background: white; 
            padding: 30px; 
            border-radius: 8px; 
            box-shadow: 0 4px 10px rgba(0,0,0,0.08); 
            width: 100%;
            max-width: 450px; 
            border-top: 5px solid #28a745; /* Cor verde de cadastro */
        }
        .topo-acoes {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        .voltar { 
            text-decoration: none; 
            color: #007bff; 
            font-weight: bold; 
            font-size: 14px;
        }
        .voltar:hover {
            text-decoration: underline;
        }
        h2 { 
            margin: 0; 
            color: #2c3e50; 
            font-size: 22px;
        }
        .form-group {
            margin-bottom: 20px;
            margin-top: 15px;
        }
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #555;
        }
        input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
            font-size: 16px;
        }
        input:focus {
            border-color: #28a745;
            outline: none;
        }
        .botoes {
            display: flex;
            gap: 10px;
            margin-top: 25px;
        }
        button {
            flex: 1;
            padding: 12px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 15px;
            font-weight: bold;
            text-align: center;
            background-color: #28a745;
            color: white;
            transition: background 0.2s;
        }
        button:hover {
            background-color: #218838;
        }
        .alert-erro {
            background-color: #f8d7da;
            color: #721c24;
            padding: 10px;
            border-radius: 4px;
            margin-bottom: 15px;
            font-size: 14px;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="topo-acoes">
        <a href="dashboard.php" class="voltar">← Voltar Dashboard</a>
    </div>

    <h2>Cadastrar Novo Produto</h2>

    <?php if (isset($erro)): ?>
        <div class="alert-erro"><?php echo $erro; ?></div>
    <?php endif; ?>

    <form action="produtos.php" method="POST">
        
        <div class="form-group">
            <label for="nome">Nome do Produto:</label>
            <input type="text" id="nome" name="nome" required placeholder="Ex: Chave de Fenda">
        </div>

        <div class="form-group">
            <label for="preco">Preço (R$):</label>
            <input type="number" id="preco" name="preco" step="0.01" min="0" required placeholder="0.00">
        </div>

        <div class="form-group">
            <label for="quantidade">Quantidade em Estoque:</label>
            <input type="number" id="quantidade" name="quantidade" min="0" required placeholder="Ex: 10">
        </div>

        <div class="botoes">
            <button type="submit">Cadastrar Produto</button>
        </div>

    </form>
</div>

</body>
</html>