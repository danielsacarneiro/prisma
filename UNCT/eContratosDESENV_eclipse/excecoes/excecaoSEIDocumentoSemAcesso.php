<?php
/**
 * Define uma classe de exceção
*/
class excecaoSEIDocumentoSemAcesso extends excecaoGenerica
{	
	// Redefine a exceção de forma que a mensagem não seja opcional
	public function __construct($message = null, Exception $previous = null) {		
		// código
		// garante que tudo está corretamente inicializado
		$messagetemp = 'Documento com acesso restrito. Contate o ' . voMensageria::$EXCELENTISSIMO_SR_DOUTOR;
		if(isAtributoValido($message)){
			$conector = "<br>";
		}
		$message .= $conector . $messagetemp;
		
		parent::__construct($message, excecaoGenerica::$CD_EXCECAO_ERRO_SEI_DOCUMENTO_RESTRITO, $previous);
	}	

}