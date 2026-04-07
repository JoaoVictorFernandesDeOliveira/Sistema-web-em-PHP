<?php
// 1. Conecta ao banco
include("conexao.php");

// 2. Verifica se o ID foi enviado pela URL
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // 3. Comando SQL para deletar o funcionário específico
    $sql = "DELETE FROM funcionarios WHERE id = $id";
    
    // Executa a exclusão
    $resultado = pg_query($conexao, $sql);

    if ($resultado) {
        // Se deu certo, volta para a listagem com um aviso
        echo "<script>
                alert('Funcionário excluído com sucesso!');
                window.location.href='listagem.php';
              </script>";
    } else {
        echo "Erro ao excluir: " . pg_last_error($conexao);
    }
} else {
    // Se não houver ID na URL, volta para a listagem
    header("Location: listagem.php");
}
?>