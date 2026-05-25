<?php

session_start();
if (!isset($_SESSION['logado']) || $_SESSION['logado'] !== true) {
    header("Location: login.php");
    exit();
}

include "conexao.php";

$pesquisa = isset($_GET['pesquisa']) ? trim($_GET['pesquisa']) : '';

if (!empty($pesquisa)) {
   
    $sql = "SELECT id, nome, preco, quantidade FROM produtos WHERE nome LIKE ?";
    $stmt = $conn->prepare($sql);
    $termo = "%" . $pesquisa . "%";
    $stmt->bind_param("s", $termo);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $sql = "SELECT id, nome, preco, quantidade FROM produtos";
    $result = $conn->query($sql);
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="estoque.css">
    <title>Gerenciamento de Estoque</title>
   
</head>
<body>

<div class="container">

    <div class="topo-acoes">
        <a href="dashboard.php" class="voltar">← Voltar para Dashboard</a>
        
        <div class="busca-container">
            <form action="" method="GET">
                <input type="text" name="pesquisa" placeholder="Pesquisar por nome..." value="<?php echo htmlspecialchars($pesquisa); ?>">
                <button type="submit">🔍 Buscar</button>
                <?php if(!empty($pesquisa)): ?>
                    <a href="estoque.php" style="margin-left: 8px; color: #6c757d; text-decoration: none; font-size: 14px;">Limpar</a>
                <?php endif; ?>
            </form>
        </div>
    </div>

    <h2>Produtos no Estoque</h2>

    <div class="grid-produtos">
        <?php
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                ?>
                <div class="card">
                    <h3><?php echo htmlspecialchars($row['nome']); ?></h3>
                    <p><strong>Preço:</strong> R$ <?php echo number_format($row['preco'], 2, ',', '.'); ?></p>
                    <p><strong>Quantidade:</strong> <?php echo (int)$row['quantidade']; ?> un.</p>
                    
                    <a href="editar_produto.php?id=<?php echo $row['id']; ?>" class="btn-editar">Editar Quantidade</a>
                    
                    <button class="btn-excluir" onclick="excluirProduto(
                        <?php echo $row['id']; ?>, 
                        '<?php echo addslashes(htmlspecialchars($row['nome'])); ?>', 
                        '<?php echo (int)$row['quantidade']; ?>'
                    )">Excluir</button>
                </div>
                <?php
            }
        } else {
            echo "<div class='sem-produto'><p>Nenhum produto encontrado.</p></div>";
        }
        $conn->close();
        ?>
    </div>
</div>

<script>
function excluirProduto(id, nome, quantidade) {
    // Exibe a caixa de confirmação exibindo dinamicamente o nome e a quantidade do produto
    const mensagem = `Você realmente deseja excluir este produto?\n\n` +
                     `📦 Nome: ${nome}\n` +
                     `🔢 Qtd. em estoque: ${quantidade} unidades\n\n` +
                     `Atenção: Esta ação não poderá ser desfeita!`;

    if (confirm(mensagem)) {
        // Se o usuário clicar em "OK", redireciona para o arquivo responsável por deletar
        window.location.href = `excluir_produto.php?id=${id}`;
    }
}
</script>

</body>
</html>