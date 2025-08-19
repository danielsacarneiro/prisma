<?php

/**
 * Define uma classe de exceção
 */
class excecaoErroSEI extends excecaoGenerica{
    
    // Redefine a exceção de forma que a mensagem não seja opcional
    public function __construct($message = null, Exception $previous = null, $semacumularlog=false) {
        // código
        parent::__construct($message,excecaoGenerica::$CD_EXCECAO_ERRO_SEI, $previous);
    }
    
}