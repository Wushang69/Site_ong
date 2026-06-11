<?php
// Configurações do banco de dados local
$servidor = "localhost";
$usuario = "root"; // Usuário padrão do XAMPP
$senha = "";       // Senha padrão do XAMPP (vazia)
$banco = "ong_animais";

// Estabelece a conexão usando a interface MySQLi
$conexao = new mysqli($servidor, $usuario, $senha, $banco);

// Verifica se houve algum erro na conexão
if ($conexao->connect_error) {
    // Interrompe a execução e exibe o erro
    die("Falha na conexão: " . $conexao->connect_error);
}
?>