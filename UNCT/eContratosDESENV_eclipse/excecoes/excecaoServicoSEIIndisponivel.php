<?php
/**
 * Define uma classe de exceção
*/
class excecaoServicoSEIIndisponivel extends excecaoGenerica{
	
	// Redefine a exceção de forma que a mensagem não seja opcional
	public function __construct($message = null, Exception $previous = null) {		
		// código
		// garante que tudo está corretamente inicializado
		$messagetemp = 'Acesso ao SEI indisponível. Contate o ' . voMensageria::$EXCELENTISSIMO_SR_DOUTOR;
		if(isAtributoValido($message)){
			$conector = "<br>";
		}
		$message .= $conector . $messagetemp;
		
		parent::__construct($message, excecaoGenerica::$CD_EXCECAO_SERVICO_SEI_INDISPONIVEL, $previous);
	}	

}