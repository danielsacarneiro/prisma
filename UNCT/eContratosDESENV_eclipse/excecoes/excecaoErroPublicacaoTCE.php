<?php
/**
 * Define uma classe de exceção
*/
class excecaoErroPublicacaoTCE extends excecaoErroPublicacaoSistemasExternos
{		
    
    // Redefine a exceção de forma que a mensagem não seja opcional
    public function __construct($message = null, Exception $previous = null, $voentidade=null) {
        parent::__construct(constantes::$CD_FUNCAO_PUBLICAR_TCE, $message, $previous, $voentidade);
    }    
    
}