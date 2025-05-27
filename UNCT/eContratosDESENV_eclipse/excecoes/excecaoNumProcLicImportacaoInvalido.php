<?php
/**
 * Define uma classe de exceção
*/
class excecaoNumProcLicImportacaoInvalido extends excecaoGenerica
{
	// Redefine a exceção de forma que a mensagem não seja opcional
	public function __construct($message = "Chave Proc Licitatório inválido.", Exception $previous = null) {
		// código

		// garante que tudo está corretamente inicializado
		parent::__construct($message, excecaoGenerica::$CD_EXCECAO_NUM_PROC_LIC_INVALIDO, $previous);
	}

}
?>