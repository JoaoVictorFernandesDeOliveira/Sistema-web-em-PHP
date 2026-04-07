<?php
// 1. Conecta ao banco de dados
include("conexao.php");

// 2. Lógica de Busca (Opcional, mas já deixei pronto para o seu formulário de pesquisa)
$busca = isset($_GET['busca']) ? pg_escape_string($conexao, $_GET['busca']) : '';

if (!empty($busca)) {
    $sql = "SELECT * FROM funcionarios WHERE nome ILIKE '%$busca%' OR cargo ILIKE '%$busca%' ORDER BY id DESC";
} else {
    $sql = "SELECT * FROM funcionarios ORDER BY id DESC";
}

$resultado = pg_query($conexao, $sql);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Listagem de Funcionários</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
</head>
<body class="body-interna">

    <header class="navbar">
        <div class="nav-brand">
            <i class="fas fa-globe-americas"></i> Cadastro de Funcionários
        </div>
        <nav class="nav-links">
            <a href="inicio.php">Início</a>
            <a href="listagem.php" class="active">Listagem</a>
        </nav>
        <div class="user-info">Olá, Admin <i class="fas fa-caret-down"></i></div>
    </header>

    <div class="container-interna">
        <h1 class="page-header-title">Listagem de Funcionários</h1>
        
        <div class="card-moldura">
            <div class="card-conteudo">
                
                <div class="search-bar-container">
                    <form method="GET" action="listagem.php" class="search-input-group">
                        <i class="fas fa-search"></i>
                        <input type="text" name="busca" placeholder="Buscar funcionário..." value="<?php echo htmlspecialchars($busca); ?>">
                        <button type="submit" class="btn-search">Pesquisar</button>
                    </form>
                    <a href="cadastro.php" class="btn-new-user">Novo Funcionário</a>
                </div>

                <table class="tabela-listagem">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nome</th>
                            <th>Cargo</th>
                            <th>E-mail</th>
                            <th>Situação</th>
                            <th style="text-align: center;">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // 3. O Loop que cria as linhas dinamicamente
                        if (pg_num_rows($resultado) > 0) {
                            while ($linha = pg_fetch_assoc($resultado)) {
                                $classeStatus = (strtolower($linha['situacao']) == 'ativo') ? 'ativo' : 'inativo';
                                ?>
                                <tr>
                                    <td><?php echo $linha['id']; ?>.</td>
                                    <td><?php echo htmlspecialchars($linha['nome']); ?></td>
                                    <td><?php echo htmlspecialchars($linha['cargo']); ?></td>
                                    <td><?php echo htmlspecialchars($linha['email']); ?></td>
                                    <td><span class="status-badge <?php echo $classeStatus; ?>"><?php echo $linha['situacao']; ?></span></td>
                                    <td class="action-icons">
                                        <a href="editar.php?id=<?php echo $linha['id']; ?>"><i class="fas fa-pencil-alt" title="Editar"></i></a>
                                        <i class="fas fa-save" title="Salvar" style="cursor:pointer;"></i>
                                        <a href="excluir.php?id=<?php echo $linha['id']; ?>" onclick="return confirm('Deseja excluir?')">
                                            <i class="fas fa-trash-alt" title="Excluir" style="color: #d9534f;"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php
                            }
                        } else {
                            echo "<tr><td colspan='6' style='text-align:center;'>Nenhum funcionário encontrado.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>

                <div class="pagination">
                    <span class="page-num active">1</span>
                    <span class="page-num">2</span>
                    <span class="page-num">3</span>
                    <span class="page-link">Próximo >></span>
                </div>

            </div>
        </div>
    </div>
</body>
</html>