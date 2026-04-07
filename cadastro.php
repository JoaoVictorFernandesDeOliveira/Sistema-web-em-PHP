<?php
// 1. Conecta ao banco de dados usando o seu arquivo de conexão
include("conexao.php"); 

// Verifica se o formulário foi enviado via POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // 2. Coleta os dados dos campos (usando os names do formulário)
    $nome     = $_POST['nome_funcionario'];
    $cargo    = $_POST['cargo'];
    $email    = $_POST['email_1']; // Usando o primeiro campo de email para a tabela
    $telefone = $_POST['telefone'];
    $situacao = $_POST['situacao'];

    // 3. Monta o comando SQL para inserir na sua tabela 'funcionarios'
    $sql = "INSERT INTO funcionarios (nome, cargo, email, telefone, situacao) 
            VALUES ('$nome', '$cargo', '$email', '$telefone', '$situacao')";

    // 4. Executa o comando no banco
    $query = pg_query($conexao, $sql);

    if ($query) {
        echo "<script>
                alert('Funcionário cadastrado com sucesso!');
                window.location.href='listagem.php';
              </script>";
    } else {
        echo "Erro ao salvar no banco: " . pg_last_error($conexao);
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastro de Funcionários</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
</head>
<body class="body-interna">

    <header class="navbar">
        <div class="nav-brand">
            <i class="fas fa-globe-americas"></i> Cadastro de Funcionários
        </div>
        <nav class="nav-links">
            <a href="cadastro.php">Início</a>
            <a href="listagem.php" class="active">Listagem</a>
        </nav>
        <div class="user-info">Olá, Admin <i class="fas fa-caret-down"></i></div>
    </header>

    <div class="main-wrapper">
        <h1 class="page-header-title">Cadastro de Funcionários</h1>
        
        <div class="card-moldura">
            <div class="card-conteudo">
                <div class="card-title-internal">
                    <i class="fas fa-user-tie"></i> Cadastro de Funcionários
                </div>

                <form method="POST" action="cadastro.php">
                    <div class="form-grid">
                        
                        <div class="form-group">
                            <label>ID: Automático</label>
                            <input type="text" name="nome_funcionario" placeholder="Nome" required>
                        </div>

                        <div class="form-group">
                            <label>Cargo</label> <select name="cargo" required>
                                <option value="">Selecione um Cargo</option>
                                <option value="Gerente">Gerente</option>
                                <option value="Analista">Analista</option>
                                <option value="Vendedor">Vendedor</option>
                                <option value="Administrador">Administrador</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>E-mail Principal</label>
                            <input type="email" name="email_1" placeholder="E-mail" required>
                        </div>

                        <div class="form-group">
                            <label>E-mail Secundário</label>
                            <input type="email" name="email_2" placeholder="joao@dsebrosc.com">
                        </div>

                        <div class="form-group">
                            <label>Telefone</label>
                            <input type="text" name="telefone" placeholder="Telefone">
                        </div>

                        <div class="form-group">
                            <label>Situação</label>
                            <div class="radio-row">
                                <label><input type="radio" name="situacao" value="Ativo" checked> Ativo</label>
                                <label><input type="radio" name="situacao" value="Inativo"> Inativo</label>
                            </div>
                        </div>

                    </div>

                    <div class="footer-buttons-container">
                        <button type="submit" class="btn-acao btn-blue">Salvar</button>
                        <button type="reset" class="btn-acao">Limpar</button>
                        <button type="button" class="btn-acao" onclick="window.location.href='listagem.php'">Voltar</button>
                        
                        <button type="button" class="btn-acao" onclick="window.location.href='index.php'">Fechar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>