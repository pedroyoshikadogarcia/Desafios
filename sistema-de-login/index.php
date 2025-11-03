<?php
session_start();
require 'db.php'; 

if(isset($_SESSION['mensagem'])){
    $mensagem = $_SESSION['mensagem'];
    unset($_SESSION['mensagem']);
}

if(isset($_POST['login'])) {
    $email = $_POST['email'];
    $senha = $_POST['senha'];

    if(empty($email) || empty($senha)){
        $erro = "Preencha todos os campos.";
    } else {
        $stmt = $conn->prepare("SELECT * FROM usuarios WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if($result->num_rows === 1){
            $user = $result->fetch_assoc();
            
            if(password_verify($senha, $user['senha'])){
                $_SESSION['usuario'] = $user['nome'];
                header("Location: home.php");
                exit();
            } else {
                $erro = "Senha incorreta.";
            }
        } else {
            $erro = "Usuário não encontrado.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistema de Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Login</h1>

        <?php
        if(isset($mensagem)) echo "<p class='mensagem'>$mensagem</p>";
        if(isset($erro)) echo "<p class='erro'>$erro</p>";
        ?>

        <form method="POST" action="">
            <input type="email" name="email" placeholder="Email">
            <input type="password" name="senha" placeholder="Senha">
            <button type="submit" name="login">Entrar</button>
        </form>

        <p>Não tem conta? <a href="cadastro.php">Cadastre-se</a></p>
    </div>
</body>
</html>
