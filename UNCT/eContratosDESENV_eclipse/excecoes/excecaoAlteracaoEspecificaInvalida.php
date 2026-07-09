<?php
/**
 * Define uma classe de exceção
*/
class excecaoAlteracaoEspecificaInvalida extends excecaoGenerica {
	var $voentidade = null;
	// Redefine a exceção de forma que a mensagem não seja opcional
	public function __construct($message = "<br>Alteração específica inválida.", Exception $previous = null, $voentidade=null) {
		// código
		// garante que tudo está corretamente inicializado
	    parent::__construct($message, excecaoGenerica::$CD_EXCECAO_ALTERACAO_ESPECIFICA_INVALIDA, $previous, $voentidade);
		$this->voentidade = $voentidade;
	}

}