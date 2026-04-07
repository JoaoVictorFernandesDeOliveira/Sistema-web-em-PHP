<?php
$host = "localhost";
$port = "5432";
$dbname = "cadastro_funcionarios"; // COLOQUE O NOME DO SEU BANCO AQUI
$user = "postgres";
$password = "123456"; // COLOQUE SUA SENHA AQUI

$conexao = pg_connect("host=$host port=$port dbname=$dbname user=$user password=$password");

if (!$conexao) {
    die("Erro na conexão: " . pg_last_error());
}
?>