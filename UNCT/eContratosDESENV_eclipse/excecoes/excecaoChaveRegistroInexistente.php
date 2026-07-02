<?php
/**
 * Define uma classe de exceção
 */
class excecaoChaveRegistroInexistente extends excecaoGenerica
{
    // Redefine a exceção de forma que a mensagem não seja opcional
    /**
     * 
     * @param string $message
     * @param Exception $previous
     * @param voentidade $vo
     * @param boolean $exibirtrace
     */
    public function __construct($message = "", Exception $previous = null, $vo=null, $exibirtrace = false) {    	
    	$code = excecaoGenerica::$CD_EXCECAO_CHAVE_INEXISTENTE;    	
    	$str = "<br>Registro consultado inexistente";
    	
    	if($vo != null){
    	    $str .= " " . $vo::getTituloJSP() . getLinkPesquisa (getURLConsultaVO($vo, true), "lupa.png", true, "_blank");
    	}
    	
    	if($message != null && $message != ""){
    		$str.= $message;
    	}
    	
    	//$str = $this->getFile() . " $str";
    
        // garante que tudo está corretamente inicializado
        //se o registro eh inexistente, nao precisa passar o VO
        parent::__construct($str, $code, $previous, null, $exibirtrace);
    }

}
?>