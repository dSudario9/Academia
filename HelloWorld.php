<?php
// Defina o caminho do arquivo PHP que você deseja ler
$arquivo = '/home3/dssolu10/public_html/dados_inscricao.txt';

// Verifique se o arquivo existe
if (file_exists($arquivo)) {
    // Leia o conteúdo do arquivo
    $conteudo = file_get_contents($arquivo);
} else {
    $conteudo = "Arquivo não encontrado.";
}
?>