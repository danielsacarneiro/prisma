<?php
/**
 * Define uma classe de exceção
*/
class excecaoErroPublicacaoPNCP extends excecaoErroPublicacaoSistemasExternos
{		
    public function __construct($message = null, Exception $previous = null, $voentidade=null) {
        parent::__construct(constantes::$CD_FUNCAO_PUBLICAR_PNCP, $message, $previous, $voentidade);
    }
}