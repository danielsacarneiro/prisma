<?php
/**
 * Define uma classe de exceção
*/
class excecaoErroPublicacaoSistemasExternos extends excecaoGenerica
{		
    
    static $CD_STATUS_SEM_RESPOSTA = -1;
    static $CD_STATUS_SUCESSO = 200;
    static $CD_STATUS_SUCESSO_CRIACAO = 201;
    static $CD_STATUS_UNAUTHORIZED = 401;
    static $CD_STATUS_ACESSO_NEGADO = 403;
    static $CD_STATUS_ERRO_NAO_PROCESSADO = 422;
    static $CD_STATUS_ERRO_REGISTRO_EXISTENTE = 500;
    
    var $messagePNCP;
    var $retornoBooleanPNCP;
    var $statusPCNP;
    var $erroPNCP;
    
	// Redefine a exceção de forma que a mensagem não seja opcional
    public function __construct(String $funcao, $message = null, Exception $previous = null, $voentidade=null) {		
		// código
		// garante que tudo está corretamente inicializado
		$messagetemp = "Erro de publicação no '$funcao'.";
		if(isAtributoValido($message)){
			$conector = "<br>";
		}
		$messagetemp .= $conector . $message;		
		
		parent::__construct($messagetemp, excecaoGenerica::$CD_EXCECAO_ERRO_PUBLICACAO_PNCP, $previous, $voentidade);
	}
	
	static function getColecaoStatusSucesso(){
	    return array(
	        static::$CD_STATUS_SUCESSO,
	        static::$CD_STATUS_SUCESSO_CRIACAO	        
	    );
	}
	
	static function isErro($status){
	    return !in_array($status, static::getColecaoStatusSucesso());
	}
	
	function isTermoInexistente(){
	    $str = "Instrumento Jurídico não existe"; 
	    //varDumpAdmin($this);
	    return existeStr1NaStr2PHP($str, $this->messagePNCP);
	}
	
	function isErroInternoServidor(){
	    $str = "HTTP/1.1 500 Internal Server Error";
	    varDumpAdmin("MESSAGEM ERRO");
	    varDumpAdmin($this->messagePNCP);
	    //return existeStr1NaStr2PHP($str, $this->messagePNCP);	    
	    return $str == $this->messagePNCP;
	}
	
			
}