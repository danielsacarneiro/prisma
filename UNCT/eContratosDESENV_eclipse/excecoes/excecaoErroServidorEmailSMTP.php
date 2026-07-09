<?php
/**
 * Define uma classe de exceção
*/
class excecaoErroServidorEmailSMTP extends excecaoGenerica
{
	// Redefine a exceção de forma que a mensagem não seja opcional
	public function __construct($message = "<br>Urgente: verificar o servidor de envio SMTP de email.", Exception $previous = null) {
		// código
		// garante que tudo está corretamente inicializado
		parent::__construct($message, excecaoGenerica::$CD_EXCECAO_ERRO_SERVIDOR_EMAIL_SMTP, $previous);
	}

}