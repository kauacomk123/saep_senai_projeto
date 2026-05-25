<?php 
session_start();

// Trava de segurança: se não tiver logado, joga para o login
if (!isset($_SESSION['logado']) || $_SESSION['logado'] !== true) {
    header("Location: login.html"); 
    exit();
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Principal</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header>
        <div class="logo">Sistema de Estoque</div>
        <div class="user-info">
            <span>Olá, <strong class="user-name"><?php echo htmlspecialchars($_SESSION['nome'] ?? 'Visitante'); ?></strong></span>
            
            <a href="logout.php" class="btn-sair">Sair</a>
        </div>
    </header>

    <main>
        <section class="welcome-section">
            <h1>Painel de Controle</h1>
            <p>Selecione uma das opções abaixo para gerenciar o sistema.</p>
        </section>

        <div class="dashboard-grid">
            
            <a href="produtos.php" class="card card-cadastro">
                <div class="card-icon">+</div>
                <h3>Cadastrar Produtos</h3>
                <p>Adicione novos itens ao catálogo do sistema.</p>
            </a>

            <a href="estoque.php" class="card card-estoque">
                <div class="card-icon">📋</div>
                <h3>Ver Estoque</h3>
                <p>Consulte a lista de produtos, preços e quantidades.</p>
            </a>

        </div>
    </main>

</body>
</html>