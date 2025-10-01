<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

$mail = new PHPMailer(true);

try {
    // Configurações do servidor
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com'; // Endereço do servidor SMTP
    $mail->SMTPAuth   = true;
    $mail->Username   = 'agrimahflexbakup@gmail.com'; // Usuário SMTP
    $mail->Password   = '102030kx'; // Senha SMTP
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 587; // Porta do servidor SMTP

    // Remetente e destinatário
    $mail->setFrom('comercial@dssolutiontech.com.br', 'Seu Nome');
    $mail->addAddress('agrimahflexbakup@gmail.com', 'Nome do Destinatário');

    // Assunto e corpo do e-mail
    $mail->Subject = 'Arquivo TXT em anexo';
    $mail->Body    = 'Por favor, encontre o arquivo TXT em anexo.';

    // Anexar arquivo
    $mail->addAttachment('home3/dssolu10/public_html/dados_inscricao.txt');

    // Enviar o e-mail
    $mail->send();
    echo 'E-mail enviado com sucesso.';
} catch (Exception $e) {
    echo "Erro ao enviar e-mail: {$mail->ErrorInfo}";
}
?>