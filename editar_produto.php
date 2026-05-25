<?php
session_start();
if (!isset($_SESSION['logado']) || $_SESSION['logado'] !== true) {
    header("Location: login.php");
    exit();
}

include "conexao.php";

$id = 0;
$nome = "";
$quantidade_atual = 0;


if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];

    $sql = "SELECT nome, quantidade FROM produtos WHERE id = ? LIMIT 1";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows === 1) {
        $produto = $resultado->fetch_assoc();
        $nome = $produto['nome'];
        $quantidade_atual = $produto['quantidade'];
    } else {
        die("Produto não encontrado.");
    }
    $stmt->close();
}

// ----------------------------------------------------
// PASSO 2: SALVAR A NOVA QUANTIDADE NO BANCO (POST)
// ----------------------------------------------------
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = (int)$_POST['id'];
    $nova_quantidade = (int)$_POST['quantidade'];

    $sql_update = "UPDATE produtos SET quantidade = ? WHERE id = ?";
    $stmt_update = $conn->prepare($sql_update);
    
    if ($stmt_update) {
        $stmt_update->bind_param("ii", $nova_quantidade, $id);
        
        if ($stmt_update->execute()) {
            // Sucesso! Redireciona de volta para a listagem do estoque
            header("Location: estoque.php");
            exit();
        } else {
            $erro = "Erro ao atualizar o estoque: " . $conn->error;
        }
        $stmt_update->close();
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Quantidade do Produto</title>
    <style>
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background-color: #f4f6f9;
            color: #333;
            margin: 0;
            padding: 50px;
            display: flex;
            justify-content: center;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.08);
            width: 100%;
            max-width: 450px;
            border-top: 4px solid #ffc107; /* Cor amarela de edição */
        }
        h2 {
            margin-top: 0;
            color: #2c3e50;
            font-size: 22px;
        }
        .produto-nome {
            background-color: #e9ecef;
            padding: 10px;
            border-radius: 4px;
            font-weight: bold;
            margin-bottom: 20px;
            color: #495057;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }
        input[type="number"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
            font-size: 16px;
        }
        .botoes {
            display: flex;
            gap: 10px;
        }
        button, .btn-cancelar {
            flex: 1;
            padding: 12px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 15px;
            font-weight: bold;
            text-align: center;
            text-decoration: none;
        }
        button {
            background-color: #28a745;
            color: white;
        }
        button:hover {
            background-color: #218838;
        }
        .btn-cancelar {
            background-color: #6c757d;
            color: white;
        }
        .btn-cancelar:hover {
            background-color: #5a6268;
        }
        .alert-erro {
            background-color: #f8d7da;
            color: #721c24;
            padding: 10px;
            border-radius: 4px;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Alterar Quantidade em Estoque</h2>
    
    <div class="produto-nome">
        📦 Produto: <?php echo htmlspecialchars($nome); ?>
    </div>

    <?php if (isset($erro)): ?>
        <div class="alert-erro"><?php echo $erro; ?></div>
    <?php endif; ?>

    <form action="editar_produto.php" method="POST">
        <input type="hidden" name="id" value="<?php echo $id; ?>">

        <div class="form-group">
            <label for="quantidade">Nova Quantidade:</label>
            <input type="number" id="quantidade" name="quantidade" min="0" value="<?php echo $quantidade_atual; ?>" required>
        </div>

        <div class="botoes">
            <button type="submit">Salvar Alteração</button>
            <a href="estoque.php" class="btn-cancelar">Cancelar</a>
        </div>
    </form>
</div>

</body>
</html>