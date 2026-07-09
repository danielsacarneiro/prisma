<?php
/**
 * Define uma classe de exceção
*/
class excecaoAtributoInvalido extends excecaoGenerica
{
	// Redefine a exceção de forma que a mensagem não seja opcional
    public function __construct($message = "Atributo Inválido.", Exception $previous = null, $voentidade=null) {
		// código

		// garante que tudo está corretamente inicializado
        parent::__construct($message, excecaoGenerica::$CD_EXCECAO_ATRIBUTO_INVALIDO , $previous, $voentidade);
	}

}
?>