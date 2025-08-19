<?php
/**
 * Define uma classe de exceção
*/
class excecaoServicoSEIIndisponivel extends excecaoGenerica{
	
	// Redefine a exceção de forma que a mensagem não seja opcional
	public function __construct($message = null, Exception $previous = null, $semacumularlog=false, $codigoespecifico=null) {
		// código
		// garante que tudo está corretamente inicializado
	    if(!$semacumularlog){
    		$messagetemp = 'Acesso ao SEI indisponível';
    		if(isAtributoValido($message)){
    			$conector = "<br>";
    		}
    		$message .= $conector . $messagetemp;
	    }
	    	    
	    if(!isAtributoValido($codigoespecifico)){
	        $codigoespecifico = excecaoGenerica::$CD_EXCECAO_SERVICO_SEI_INDISPONIVEL;
	    }
		
	    parent::__construct($message, $codigoespecifico, $previous);
	}	

}