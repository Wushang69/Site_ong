// Aguarda o formulário ser submetido
document.getElementById('formAdocao').addEventListener('submit', function(event) {
    
    // Variável de controle para saber se o formulário é válido
    let formValido = true;

    // Captura os valores dos campos e remove espaços em branco
    let nome = document.getElementById('nome').value.trim();
    let email = document.getElementById('email').value.trim();
    let telefone = document.getElementById('telefone').value.trim();
    let animal = document.getElementById('animal_interesse').value;

    // Reseta todas as mensagens de erro antes de validar novamente
    document.getElementById('erro-nome').style.display = 'none';
    document.getElementById('erro-email').style.display = 'none';
    document.getElementById('erro-telefone').style.display = 'none';
    document.getElementById('erro-animal').style.display = 'none';

    // Validação Lógica Prática:
    
    // 1. Verifica Nome
    if (nome === "") {
        document.getElementById('erro-nome').style.display = 'block';
        formValido = false;
    }

    // 2. Verifica E-mail
    if (email === "") {
        document.getElementById('erro-email').style.display = 'block';
        formValido = false;
    }

    // 3. Verifica Telefone
    if (telefone === "") {
        document.getElementById('erro-telefone').style.display = 'block';
        formValido = false;
    }

    // 4. Verifica Animal de Interesse
    if (animal === "") {
        document.getElementById('erro-animal').style.display = 'block';
        formValido = false;
    }

    // Se alguma regra falhou (formValido for false), impedimos o envio para o PHP
    if (!formValido) {
        event.preventDefault(); // Corta a ação padrão do botão submit
    }
});