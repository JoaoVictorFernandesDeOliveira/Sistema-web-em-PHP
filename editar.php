<?php
include("conexao.php");

// 1. BUSCAR DADOS ATUAIS
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM funcionarios WHERE id = $id";
    $res = pg_query($conexao, $sql);
    $f = pg_fetch_assoc($res);
    
    if (!$f) {
        header("Location: listagem.php");
        exit;
    }
}

// 2. SALVAR ALTERAÇÕES
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_salvar = $_POST['id'];
    $nome = $_POST['nome_funcionario'];
    $cargo = $_POST['cargo'];
    $email = $_POST['email_1'];
    $telefone = $_POST['telefone'];
    $situacao = $_POST['situacao'];

    $update = "UPDATE funcionarios SET 
               nome='$nome', cargo='$cargo', email='$email', 
               telefone='$telefone', situacao='$situacao' 
               WHERE id = $id_salvar";

    $resultado = pg_query($conexao, $update);

    if ($resultado) {
        echo "<script>alert('Alterado com sucesso!'); window.location.href='listagem.php';</script>";
    } else {
        echo "Erro ao atualizar: " . pg_last_error($conexao);
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Funcionário</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="body-interna">
    <div class="main-wrapper">
        <h1 class="page-header-title">Editar Funcionário</h1>
        <div class="card-moldura">
            <div class="card-conteudo">
                <form method="POST">
                    <input type="hidden" name="id" value="<?php echo $f['id']; ?>">
                    
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Nome</label>
                            <input type="text" name="nome_funcionario" value="<?php echo $f['nome']; ?>" required>
                        </div>

                        <div class="form-group">
                            <label>Cargo</label>
                            <select name="cargo" required>
                                <option value="Gerente" <?php if($f['cargo'] == 'Gerente') echo 'selected'; ?>>Gerente</option>
                                <option value="Analista" <?php if($f['cargo'] == 'Analista') echo 'selected'; ?>>Analista</option>
                                <option value="Vendedor" <?php if($f['cargo'] == 'Vendedor') echo 'selected'; ?>>Vendedor</option>
                                <option value="Administrador" <?php if($f['cargo'] == 'Administrador') echo 'selected'; ?>>Administrador</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>E-mail</label>
                            <input type="email" name="email_1" value="<?php echo $f['email']; ?>" required>
                        </div>

                        <div class="form-group">
                            <label>Telefone</label>
                            <input type="text" name="telefone" value="<?php echo $f['telefone']; ?>">
                        </div>

                        <div class="form-group">
                            <label>Situação</label>
                            <div class="radio-row">
                                <label><input type="radio" name="situacao" value="Ativo" <?php if($f['situacao'] == 'Ativo') echo 'checked'; ?>> Ativo</label>
                                <label><input type="radio" name="situacao" value="Inativo" <?php if($f['situacao'] == 'Inativo') echo 'checked'; ?>> Inativo</label>
                            </div>
                        </div>
                    </div>

                    <div class="footer-buttons-container">
                        <button type="submit" class="btn-acao btn-blue">Salvar Alterações</button>
                        <button type="button" class="btn-acao" onclick="window.location.href='listagem.php'">Cancelar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>