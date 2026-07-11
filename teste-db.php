<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Substitua com os dados do seu painel DreamHost
$host = 'mysql.prisma.inf.br';
$user = 'dbaprisma';
$pass = 'dba@econti';

echo "Tentando conectar ao banco de dados...<br>";

$link = mysqli_connect($host, $user, $pass);

if (!$link) {
    echo "<b>ERRO ENCONTRADO:</b><br>";
    echo "Código do erro: " . mysqli_connect_errno() . "<br>";
    echo "Mensagem de erro: " . mysqli_connect_error() . "<br>";
} else {
    echo "Sucesso! A conexão com o servidor MySQL foi estabelecida corretamente.";
    mysqli_close($link);
}
?>
