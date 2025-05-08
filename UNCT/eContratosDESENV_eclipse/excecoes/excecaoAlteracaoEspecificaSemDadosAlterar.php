<?php
/**
 * Define uma classe de exceção
*/
class excecaoAlteracaoEspecificaSemDadosAlterar extends excecaoGenerica {
	var $voentidade = null;
	// Redefine a exceção de forma que a mensagem não seja opcional
	public function __construct($message = "<br>Alteração específica sem dados a alterar.", Exception $previous = null, $voentidade=null) {
		// código
		// garante que tudo está corretamente inicializado
		parent::__construct($message, excecaoGenerica::$CD_EXCECAO_ALTERACAO_ESPECIFICA_SEM_DADOS, $previous);
		$this->voentidade = $voentidade;
	}

}