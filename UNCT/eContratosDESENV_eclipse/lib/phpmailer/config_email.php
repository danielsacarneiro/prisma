<?php
//include_once ("../../config_lib.php");
include_once (caminho_util . "multiplosConstrutores.php");
// Inclui o arquivo class.phpmailer.php localizado na pasta phpmailer
require_once ("class.phpmailer.php");
require_once ("class.smtp.php");

// https://stackoverflow.com/questions/3477766/phpmailer-smtp-error-could-not-connect-to-smtp-host

class email_sefaz extends multiplosConstrutores{
	
	static $PORTA = "25";
	static $SERVIDOR = "correio.sefaz.pe.gov.br";
	static $SMTP_DEBUG = 0;
	
	static $FLAG_ENVIAR_EMAIL = true;
	static $CD_IMAGEM_SEFAZLOGO = "SEFAZ_LOGO";
	static $NM_IMAGEM_SEFAZLOGO_HTML = "logo.pe-menor.png";
	
	static $REMETENTE_ATJA = "atja@sefaz.pe.gov.br";
	static $REMETENTE_ATJA_TITULAR = "maira.duarte@sefaz.pe.gov.br";
	
	static $REMETENTE_UNCT = "unct@sefaz.pe.gov.br";
	static $REMETENTE_DILC = "dilc@sefaz.pe.gov.br";
			
	static $REMETENTE_SAFI = "carlos.pereira@sefaz.pe.gov.br";
	static $REMETENTE_AUTORIDADE_GERAL = "carlos.pereira@sefaz.pe.gov.br";
	static $REMETENTE_AUTORIDADE_EXECUTIVA = "fabio.soares@sefaz.pe.gov.br";
	static $REMETENTE_AUTORIDADE_SEFAZ = "wilson.jose@sefaz.pe.gov.br";
	static $REMETENTE_AUTORIDADE_SULIC = "jorge.cysneiros@sefaz.pe.gov.br"; 	
	
	static $REMETENTE_GERENTE_GEAC = "daniel.ribeiro@sefaz.pe.gov.br";
	static $REMETENTE_CHEFE_UNCT = "daniel.ribeiro@sefaz.pe.gov.br";
	static $REMETENTE_CHEFE_PCA = "rubens.souza@sefaz.pe.gov.br";
	static $REMETENTE_CONTRATOS = "contratos.unct@sefaz.pe.gov.br";
	static $REMETENTE_PRINCIPAL = "unct@sefaz.pe.gov.br";
	
	private $Host;
	private $Port;
	private $Username;
	private $Password;
	private $FromName;
	
	var $mail;
	// ...............................................................
	// Construtor
	function __construct0() {
		$this->__construct1("");
		//$this->getConfigEmailSefaz("correio.sefaz.pe.gov.br", "25", 'daniel.ribeiro@sefaz.pe.gov.br', 'C@rbeiro03', constantes::$nomeSistema);
	}
		
	function __construct1($texto) {
		$str = $this->getNomeAExibir($texto);
		//$this->getConfigEmailSefaz("correio.sefaz.pe.gov.br", "25", 'daniel.ribeiro@sefaz.pe.gov.br', 'C@rbeiro03', $str);
		$this->getConfigEmailSefaz(static::$SERVIDOR, static::$PORTA, static::$REMETENTE_UNCT, '', $str);
	}
	function __construct2($texto, $remetente) {
		$str = $this->getNomeAExibir($texto);
		$this->getConfigEmailSefaz(static::$SERVIDOR, static::$PORTA, $remetente, '', $str);
	}
	
	/**
	 * 
	 * @param string $texto
	 */
	function getNomeAExibir($texto) {
		$str = constantes::$nomeSistema;
		if($texto != ""){
			$str .= " - $texto";
		}
		
		return $str;
	}
		
	private function getConfigEmailSefaz($host, $port, $user, $pwd, $nomeAExibir) {		
		//https://correio.sefaz.pe.gov.br/mapi/emsmdb/?MailboxId=9713f710-9565-47e7-8ddf-627cb46f47e2@sefaz.pe.gov.br		
		$this->Host = $host;
		$this->Port = $port;
		 
		$this->Username = $user;		
		$this->Password = $pwd;
		$this->FromName = $nomeAExibir;
	}
	
	function setEmailRemetente($user) {
		$this->Username = $user;
	}
	
	static function getListaEmailAuoridadeAssinante(){
	    return array(
	            static::$REMETENTE_AUTORIDADE_GERAL,
	            static::$REMETENTE_AUTORIDADE_EXECUTIVA,
	            static::$REMETENTE_AUTORIDADE_SEFAZ,
	            static::$REMETENTE_AUTORIDADE_SULIC,
	            "frederico.britto@sefaz.pe.gov.br"
	    );
	}
	
	static function getListaEmailDIFIN(){
		return array(
				"antonio.d-santos@sefaz.pe.gov.br",
				"uneo@sefaz.pe.gov.br",
		);
	}
	
	static function getListaEmailJuridico(){
		return array(
				//static::$REMETENTE_ATJA,
				static::$REMETENTE_ATJA_TITULAR, 
		);	
	}
	
	/**
	 * lista que receberao os emails de contatos ao gestor
	 */
	static function getListaEmailAvisoGestorContrato(){
		return static::getListaEmailLogAlertasGestor();		
	}
	
	/**
	 * lista que receberao os LOGS DO SISTEMA
	 * @return string[]
	 */
	static function getListaEmailLogAlertasGestor(){
		$retorno = array( 
				//static::$REMETENTE_CHEFE_GEAC,
				static::$REMETENTE_PRINCIPAL,
				static::$REMETENTE_CONTRATOS,
		);
		
		return $retorno; 
	}
	
	static function getListaEmailSCI(){
		$retorno = static::getListaEmailSAFI();
		return $retorno;
	}
	
	static function getListaEmailSAFI(){
		$retorno = array(
				static::$REMETENTE_SAFI,
				static::$REMETENTE_DILC,
		);
		
		return array_merge($retorno, static::getListaEmailGestaoUNCT());
	}
		
	static function getListaEmailContratosAVencer(){
		$retorno = static::getListaEmailDILC();
		$retorno[] = static::$REMETENTE_PRINCIPAL; 
		
		return array_merge($retorno, static::getListaEmailGestaoUNCT());
	}
	
	static function getListaEmailDILC(){
		return array(
				static::$REMETENTE_DILC,				
		);
	}
		
	static function getListaEmailGestaoUNCT(){
		$retorno[] = static::$REMETENTE_CHEFE_UNCT;
		return $retorno;
	}
	
	/**
	 * para que saia da lista, basta deixar as caracteristicas em branco
	 * @return array
	 */
	static function getListaEmailUNCT(){
		$colecao = getColecaoUsuariosInfo(dominioSetor::$CD_SETOR_GEAC);
		foreach ($colecao as $registrobanco){			
			$vousu = new voUsuarioInfo();
			$vousu->getDadosBanco($registrobanco);
			$incarac = $vousu->inCaracteristicas;
			if(isAtributoValido($incarac)){
				$retorno[] = $vousu->email;
			}
		}
		/*$retorno = array(
				"eduardo.s-goncalves@sefaz.pe.gov.br",
				"paulo.marques@sefaz.pe.gov.br",	
				"victor.m-silva@sefaz.pe.gov.br",
		);*/ 
		
		return $retorno;
		//return array_merge($retorno, static::getListaEmailGestaoUNCT());
	}
	
	protected static function setListaEmail($mail, $listaDestinatarios){
		foreach ($listaDestinatarios as $destinatario){
			$mail->AddAddress($destinatario, '');
			//$mail->AddCC('ciclano@site.net', 'Ciclano'); // Copia
			//$mail->AddBCC('fulano@dominio.com.br', 'Fulano da Silva'); // Cópia Oculta
		}
	}
	
	function criarEmail($listaDestinatarios){
		$mail = new PHPMailer();
		// Define os dados do servidor e tipo de conexão
		// =-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=
		$mail->isSMTP(); // Define que a mensagem será SMTP
		$mail->Host = $this->Host; // Endereço do servidor SMTP
		$mail->Port= $this->Port; // Endereço do servidor SMTP
		//$mail->SMTPAuth = true; // Usa autenticação SMTP? (opcional)
		//$mail->SMTPSecure = 'ssl';
		//$mail->SMTPSecure = 'tls';
		$mail->Username = $this->Username; // Usuário do servidor SMTP
		$mail->Password = $this->Password; // Senha do servidor SMTP
		// Define o remetente
		// =-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=
		$mail->From = $this->Username; // Seu e-mail
		$mail->FromName = $this->FromName; // Seu nome	
		// Define os destinatário(s)
		// =-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=
		static::setListaEmail($mail, $listaDestinatarios);	
		// Define os dados técnicos da Mensagem
		// =-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=
		$mail->IsHTML(true); // Define que o e-mail será enviado como HTML
		$mail->CharSet = constantes::$CD_CODIFICACAO_PADRAO_ECONTI; // Charset da mensagem (opcional)
		$mail->SMTPAutoTLS = false;
		$mail->SMTPDebug = STATIC::$SMTP_DEBUG;//SMTP::DEBUG_SERVER;
				
		$this->mail = $mail; 
	}
	
	function addImagem($imagem, $cid){
		$this->mail->AddEmbeddedImage($imagem, $cid, $imagem);		
	}
	
	function enviarMensagem($mensagem, $assunto = null, $listaDestinatarios = null){
		//$mail = $this->criarEmail($listaDestinatarios);		
		$mail = $this->mail;
		// Define a mensagem (Texto e Assunto)
		// =-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=
		if($assunto == null){
			$assunto = "AVISO";
		}
		
		$assunto .= " " . constantes::$nomeSistema . " - ATENÇÃO";
		
		$mail->Subject  = $assunto; // Assunto da mensagem
		
		$mail->Body = $mensagem;
		$mail->AltBody = "Mensagem em texto plano (não html)! \r\n $mensagem :)";
		
		// Envia o e-mail
		$enviado = $mail->Send();
		// Limpa os destinatários e os anexos
		$mail->ClearAllRecipients();
		$mail->ClearAttachments();
		
		$this->mail =$mail;
		
		return $enviado;		 
	}
	
	function getHost(){
		return $this->Host;
	}
	
	function getPort(){
		return $this->Port;
	}
	
}
?>