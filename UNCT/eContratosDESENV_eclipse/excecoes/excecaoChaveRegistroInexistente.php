<?php
/**
 * Define uma classe de exceção
 */
class excecaoChaveRegistroInexistente extends excecaoGenerica
{
    // Redefine a exceção de forma que a mensagem não seja opcional
    public function __construct($message = "", Exception $previous = null, $vo=null, $exibirtrace = false) {    	
    	$code = excecaoGenerica::$CD_EXCECAO_CHAVE_INEXISTENTE;    	
    	$str = "<br>Registro consultado inexistente";
    	if($message != null && $message != ""){
    		$str.= $message;
    	}
    	
    	$str = $this->getFile() . " $str";
    
        // garante que tudo está corretamente inicializado
        parent::__construct($str, $code, $previous, $vo, $exibirtrace);
    }

}
?>