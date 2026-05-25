<?php

session_start();

include("conexao.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $senha = $_POST['senha'];

    $sql = "SELECT id, nome, senha FROM usuarios WHERE email = ? LIMIT 1";
    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        die("Erro no prepare: " . $conn->error);
    }

    $stmt->bind_param("s", $email);
    $stmt->execute();
    
    
    $resultado = $stmt->get_result();

   
    if ($resultado->num_rows === 1) {
        $usuario = $resultado->fetch_assoc();

       
        if ($senha === $usuario['senha']) {
            
            
            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['usuario_name'] = $usuario['nome']; 
            $_SESSION['logado'] = true;

           
            header("Location: dashboard.php");
            exit();

        } else {
            echo "Senha incorreta.";
        }
    } else {
        echo "E-mail não encontrado.";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login de Usuário</title>
    <link rel="stylesheet" href="login.css">
</head>
<body>

    <div class="login-container">
        
        <h2>Login de Usuário</h2>

        <form action="login.php" method="POST">

            <div class="form-group">
                <label for="email">E-mail</label>
                <input type="email" id="email" name="email" required placeholder="Digite seu e-mail">
            </div>

            <div class="form-group">
                <label for="senha">Senha:</label>
                <input type="password" id="senha" name="senha" required placeholder="Digite sua senha de Login">
            </div>

            <button type="submit">Login</button>

        </form>

    </div>

</body>
</html>