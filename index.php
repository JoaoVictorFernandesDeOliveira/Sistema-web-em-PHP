<?php
// 1. Inclui a conexão com o banco de dados
include('conexao.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $login = $_POST['login'];
    $senha = $_POST['senha'];
    
    // 2. CORREÇÃO: Alterado de $dbconn para $conexao para bater com seu arquivo de conexão
    $sql = "SELECT * FROM usuarios WHERE login = '$login' AND senha = '$senha'";
    
    // O erro Fatal acontecia aqui porque a variável estava com nome errado
    $result = pg_query($conexao, $sql); 

    if ($result && pg_num_rows($result) > 0) {
        // Redireciona para a tela de cadastro se o login estiver correto
        header("Location: cadastro.php"); 
        exit;
    } else {
        $erro = "Usuário ou senha incorretos!";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <title>Cadastro de Funcionários - Login</title>
</head>
<body class="login-body">
    <div class="login-card">
        <div class="login-header">
            <i class="fas fa-user-tie"></i>
            <h2>Cadastro de Funcionários</h2>
        </div>
        <form method="POST">
            <?php if(isset($erro)) echo "<p style='color:red; font-size:12px; margin-bottom:10px;'>$erro</p>"; ?>
            <div class="input-group">
                <i class="fas fa-user"></i>
                <input type="text" name="login" placeholder="Usuário" required>
            </div>
            <div class="input-group">
                <i class="fas fa-lock"></i>
                <input type="password" name="senha" placeholder="Senha" required>
            </div>
            <button type="submit" class="btn-entrar">Entrar</button>
            <a href="#" style="display:block; margin-top:15px; color:#3b5998; text-decoration:none; font-size:13px;">Esqueci minha senha</a>
        </form>
    </div>
</body>
</html>