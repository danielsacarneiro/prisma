<?php
/**
 * Define uma classe de exceção
*/
class excecaoUnidadeSemAcessoSEI extends excecaoGenerica
{	
	static $MSG_UNIDADE_SEM_ACESSO_DOC = "não possui acesso ao documento";
	static $MSG_UNIDADE_SEM_ACESSO_SEI = "não possui acesso ao processo";
	static $MSG_OPERACAO_NAO_CONFIGURADA = "enhuma operação configurada";
	
	private $isVerificarComOutraUnidade;
	public $cdSetorAVerificar;
	// Redefine a exceção de forma que a mensagem não seja opcional
	public function __construct($message = null, Exception $previous = null) {		
		// código
		// garante que tudo está corretamente inicializado
		$messagetemp = 'Acesso ao SEI indisponível. Contate o ' . voMensageria::$EXCELENTISSIMO_SR_DOUTOR;
		if(isAtributoValido($message)){
			$conector = "<br>";
		}
		$message .= $conector . $messagetemp;
		
		$this->isVerificarComOutraUnidade = false;
		parent::__construct($message, excecaoGenerica::$CD_EXCECAO_SERVICO_SEI_INDISPONIVEL, $previous);
	}
	
	function setInVerificarOutraUnidade($boolean){
		$this->isVerificarComOutraUnidade = $boolean;
	}
	
	function isVerificarOutraUnidade(){
		return $this->isVerificarComOutraUnidade;
	}
	

}