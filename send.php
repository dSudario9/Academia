<?php
// Defina o caminho do arquivo .txt
$arquivo = /home3/dssolu10/public_html/dados_inscricao.txt';

// Verifique se o arquivo existe
if (file_exists($arquivo)) {
    // Leia o conteúdo do arquivo
    $conteudo = file_get_contents($arquivo);
} else {
    $conteudo = "Arquivo não encontrado.";
}

// Defina o endereço de e-mail do destinatário
$to = 'comercial@dssolutiontech.com.br';

// Defina o assunto do e-mail
$subject = 'dados_inscricao.txt';

// Defina o cabeçalho do e-mail
$headers = "Inscrição : comercial@dssolutiontech.com.br\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";