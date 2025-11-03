<?php
session_start();
require 'db.php';

if (isset($_POST['cadastrar'])){
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $senha = $_POST['senha'];

    if(empty($nome) || empty($email) || empty($senha)){
        $erro = "Preencha todos os campos.";
    }else{
        $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

        $stmt = $conn-> prepare("INSERT INTO usuarios (nome,email,senha) VALUES (?, ?, ?)");
        $stmt -> bind_param("sss", $nome, $email, $senhaHash);

        if($stmt->execute()){
            "Cadastro realizado com sucesso! Faça login.";
            
            header("Location: index.php");
            exit();
        }else{
            $erro = "Erro ao cadastrar: " . $stmt->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro - Sistema de Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="Container">
        <h1>Cadastro</h1>

        <?php if(isset($erro)) echo "<p class='erro'>$erro<\p>"; ?>

        <form method="POST" action="">
            <input type="text" name="nome" placeholder="Nome">
            <input type="text" name= "email" placeholder="Email">
            <input type="password" name="senha" placeholder="Senha">
            <button type= "submit" name="cadastrar">Cadastrar</button>
        </form>
        <p>Já tem conta? <a href="index.php">Faça login</a></p>
    </div>
</body>
</html>