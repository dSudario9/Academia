<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Obtém os dados do formulário
    $nome = $_POST['nome'];
    $cpf = $_POST['cpf'];
    $nome_mae = $_POST['nome_mae'];
    $idade = $_POST['idade'];
    $nome_professor = $_POST['nome_professor'];
    $academia = $_POST['academia'];
    $faixa = $_POST['faixa'];
    $sexo = $_POST['sexo'];
    $Peso = $_POST['Peso'];
    $Categoria = $_POST['Categoria'];
    $opcao = $_POST['opcao'];

    // Formata os dados para salvar
    $dados = "Nome: $nome\nCPF: $cpf\nNome da Mãe: $nome_mae\nIdade: $idade\nPeso: $Peso\nCategoria: $Categoria\nNome do Professor: $nome_professor\nAcademia: $academia\nFaixa: $faixa\nSexo: $sexo\nOpção: $opcao\n\n";

    // Salva os dados em um arquivo de texto
    $arquivo = fopen("dados_inscricao.txt", "a");
    fwrite($arquivo, $dados);
    fclose($arquivo);

    // Redireciona para a página de confirmação de pagamento
    header("Location: confirmacao_pagamento.html");
    exit();
}
?>
