<?php
include_once(caminho_util."dominio.class.php");
include_once(caminho_util."constantes.class.php");

Class dominioSituacaoContratoLicon extends dominio{
	//serve apenas para indicar se o contrato tem alguma pendencia no licon, seja erro ou nao inclusao
	static $CD_SITUACAO_PENDENTE = -1;
	
	static $CD_SITUACAO_INCLUIDO = 1;
	static $CD_SITUACAO_EXISTENTE = 2;
	static $CD_SITUACAO_ERRO = 3;
	static $CD_SITUACAO_FORMALIZACAO_PENDENTE = 4;
	static $CD_SITUACAO_INCLUIDO_COM_OBS = 5;
	static $CD_SITUACAO_DISPENSADO_VALOR = 6;
		
	static $DS_SITUACAO_INCLUIDO = 'Formalizado OK';
	static $DS_SITUACAO_EXISTENTE = 'Já Existia';
	static $DS_SITUACAO_ERRO = "ERRO";
	static $DS_SITUACAO_FORMALIZACAO_PENDENTE = "Formalização Pendente";
	static $DS_SITUACAO_INCLUIDO_COM_OBS = "Formalizado com Obs.";
	static $DS_SITUACAO_DISPENSADO_VALOR = "Dispensa:Art.14-Res.TC-231/2024";
	
	// ...............................................................
	// Construtor
	function __construct () {
		$this->colecao = self::getColecao();
	}

	static function getColecao(){
		return array(				
				self::$CD_SITUACAO_INCLUIDO => self::$DS_SITUACAO_INCLUIDO,
				self::$CD_SITUACAO_INCLUIDO_COM_OBS => self::$DS_SITUACAO_INCLUIDO_COM_OBS,
				self::$CD_SITUACAO_EXISTENTE => self::$DS_SITUACAO_EXISTENTE,
				self::$CD_SITUACAO_ERRO => self::$DS_SITUACAO_ERRO,
				self::$CD_SITUACAO_FORMALIZACAO_PENDENTE => self::$DS_SITUACAO_FORMALIZACAO_PENDENTE,
				self::$CD_SITUACAO_DISPENSADO_VALOR => self::$DS_SITUACAO_DISPENSADO_VALOR,
		);
	}
	
	static function getColecaoFiltroManterContrato(){
		return array(
				constantes::$CD_SIM => "Formalizado",
				//self::$CD_SITUACAO_PENDENTE => "Pendência",
				constantes::$CD_NAO => "Sem registro",
				self::$CD_SITUACAO_ERRO => self::$DS_SITUACAO_ERRO,
				self::$CD_SITUACAO_DISPENSADO_VALOR => "Dispensado",
		);
	}
	
	static function getColecaoManter(){
		/*$retorno = static::getColecaoComElementosARemover(array(self::$CD_SITUACAO_INCLUIDO_COM_OBS, self::$CD_SITUACAO_INCLUIDO));
		if(isUsuarioAdmin()){
			$retorno = static::getColecao();			
		}		*/
		$retorno = static::getColecao();
		return $retorno;
	}
	
	static function getColecaoIncluidoSucesso($comdispensa=true){
		$retorno = array(
				self::$CD_SITUACAO_INCLUIDO => self::$DS_SITUACAO_INCLUIDO,
				self::$CD_SITUACAO_INCLUIDO_COM_OBS => self::$DS_SITUACAO_INCLUIDO_COM_OBS,
				self::$CD_SITUACAO_EXISTENTE => self::$DS_SITUACAO_EXISTENTE,			
		);
		
		if($comdispensa){
		    $retorno[self::$CD_SITUACAO_DISPENSADO_VALOR] = self::$DS_SITUACAO_DISPENSADO_VALOR;		    
		}
		
		return $retorno;
	}
	
	
}
?>