<?php
/*
Plugin Name: Meu SMTP Customizado
Description: Configura o envio de e-mails via SMTP sem plugin dedicado.
Version: 1.0
Author: Daniel 
*/

// ... O código da função configurar_smtp_personalizado e filtros wp_mail_from/wp_mail_from_name ...
//INCLUINDO ALTERACOES DE CONFIGURACAO DE Email POR DANIEL EM 27/05/2025
/**
 * Configura o PHPMailer para usar SMTP em vez da função mail() do PHP.
 * Adicione este código ao seu functions.php ou a um plugin customizado.
 */
function configurar_smtp_personalizado(PHPMailer\PHPMailer\PHPMailer $phpmailer) {
    // Configurações SMTP (substitua pelos seus dados reais)
    $smtp_host = 'correio.sefaz.pe.gov.br'; // Ex: smtp.exemplo.com.br, smtp.gmail.com, etc.
    $smtp_port = 465;                  // Porta SMTP. Comum: 587 (TLS) ou 465 (SSL)
    $smtp_username = 'unct@sefaz.pe.gov.br'; // Seu e-mail completo
    $smtp_password = '';    // A senha do seu e-mail
    $smtp_secure = 'ssl';              // Pode ser 'ssl' ou 'tls'. Verifique com seu provedor.
                                       // Se for 465, geralmente é 'ssl'. Se for 587, geralmente é 'tls'.

    // Opcional: E-mail e nome do remetente
    $from_email = 'unct@sefaz.pe.gov.br'; // O e-mail que aparecerá como remetente
    $from_name = 'Econti';         // O nome que aparecerá como remetente

    // Ativa o envio via SMTP
    $phpmailer->isSMTP();

    // Define as configurações do servidor SMTP
    $phpmailer->Host = $smtp_host;
    $phpmailer->SMTPAuth = true; // Ativa autenticação SMTP
    $phpmailer->Port = $smtp_port;
    $phpmailer->Username = $smtp_username;
    $phpmailer->Password = $smtp_password;
    $phpmailer->SMTPSecure = $smtp_secure;

    // Define o remetente (opcional, mas recomendado para consistência)
    $phpmailer->setFrom($from_email, $from_name);

    // Opcional: Debug SMTP (comentar em produção)
    // $phpmailer->SMTPDebug = 2; // 0 = off, 1 = client messages, 2 = client and server messages
    // $phpmailer->Debugoutput = 'error_log'; // Envia a saída de debug para o log de erros do PHP
}
add_action('phpmailer_init', 'configurar_smtp_personalizado');

// Opcional: Forçar o "From Email" e "From Name" do WordPress a serem consistentes com o SMTP
function custom_wp_mail_from_email($email) {
    return 'unct@sefaz.pe.gov.br'; // Deve ser o mesmo do seu SMTP
}
add_filter('wp_mail_from', 'custom_wp_mail_from_email');

function custom_wp_mail_from_name($name) {
    return 'Econti'; // Nome do seu site
}
add_filter('wp_mail_from_name', 'custom_wp_mail_from_name');


?>