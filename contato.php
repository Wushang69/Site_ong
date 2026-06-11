<?php
// Variável para armazenar mensagens de feedback para o usuário
$mensagem_sucesso = "";

// Verifica se o formulário foi enviado via método POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Inclui o arquivo de conexão com o banco
    include 'php/conexao.php';

    // Captura os dados do formulário
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $telefone = $_POST['telefone'];
    $animal_interesse = $_POST['animal_interesse'];

    // Prepara a query SQL usando "Prepared Statements" (previne SQL Injection)
    $sql = "INSERT INTO adocoes (nome, email, telefone, animal_interesse) VALUES (?, ?, ?, ?)";
    
    $stmt = $conexao->prepare($sql);
    // Associa os parâmetros (s = string)
    $stmt->bind_param("ssss", $nome, $email, $telefone, $animal_interesse);

    // Executa a query e verifica se deu certo
    if ($stmt->execute()) {
        $mensagem_sucesso = "Cadastro realizado com sucesso! Em breve entraremos em contato.";
    } else {
        $mensagem_sucesso = "Erro ao realizar cadastro: " . $conexao->error;
    }

    // Fecha a conexão
    $stmt->close();
    $conexao->close();
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Contato - Amigo Fiel</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <header>
        <h1>Quero Adotar</h1>
        <nav>
            <ul>
                <li><a href="index.html">Início</a></li>
                <li><a href="animais.html">Animais Disponíveis</a></li>
                <li><a href="ajuda.html">Como Ajudar</a></li>
                <li><a href="contato.php">Quero Adotar</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <h2>Formulário de Interesse</h2>
        <p>Preencha seus dados abaixo e entraremos em contato para agendar uma visita.</p>
        <br>

        <?php if(!empty($mensagem_sucesso)): ?>
            <div class="mensagem-sucesso">
                <?php echo $mensagem_sucesso; ?>
            </div>
        <?php endif; ?>

        <form id="formAdocao" action="contato.php" method="POST">
            
            <div class="grupo-input">
                <label for="nome">Nome Completo:</label>
                <input type="text" id="nome" name="nome">
                <div class="erro-js" id="erro-nome">O nome é obrigatório.</div>
            </div>

            <div class="grupo-input">
                <label for="email">E-mail:</label>
                <input type="email" id="email" name="email">
                <div class="erro-js" id="erro-email">O e-mail é obrigatório e deve ser válido.</div>
            </div>

            <div class="grupo-input">
                <label for="telefone">Telefone:</label>
                <input type="text" id="telefone" name="telefone" placeholder="(11) 99999-9999">
                <div class="erro-js" id="erro-telefone">O telefone é obrigatório.</div>
            </div>

            <div class="grupo-input">
                <label for="animal_interesse">Animal de Interesse:</label>
                <select id="animal_interesse" name="animal_interesse">
                    <option value="">Selecione um animal...</option>
                    <option value="Rex">Rex</option>
                    <option value="Mia">Mia</option>
                    <option value="Thor">Thor</option>
                    <option value="Floco">Floco</option>
                    <option value="Luna">Luna</option>
                    <option value="Salem">Salem</option>
                    <option value="Sem Preferencia">Sem preferência, quero ajudar qualquer um</option>
                </select>
                <div class="erro-js" id="erro-animal">Selecione o animal de interesse.</div>
            </div>

            <button type="submit">Enviar Interesse</button>
        </form>
    </main>

    <footer>
        <p>&copy; 2026 ONG Amigo Fiel. Todos os direitos reservados.</p>
    </footer>

    <script src="js/script.js"></script>
</body>
</html>