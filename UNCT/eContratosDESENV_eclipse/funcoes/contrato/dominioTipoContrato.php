<?php
include_once(caminho_util."dominio.class.php");

  Class dominioTipoContrato extends dominio{
  	
  	static $CD_TIPO_SUAD = "U";
  	static $CD_TIPO_CONTRATO  = "C";
  	static $CD_TIPO_CONVENIO_SEFAZ  = "Z";
  	static $CD_TIPO_CONVENIO  = "V";
  	static $CD_TIPO_PROFISCO  = "P";
  	static $CD_TIPO_CESSAO_USO = "S";
  	//static $CD_TIPO_TERMOAJUSTE = "A";
  	static $CD_TIPO_SEFAZ = "T";
  	static $CD_TIPO_CONTRATO_GESTAO  = "G";
  	static $CD_TIPO_ADESAO_SAD = "A";
  	
  	static $CD_TIPO_TAC = "J";
  	static $DS_TIPO_TAC = "TAC";
  	
  	static $DS_TIPO_SUAD = "C-SUAD";
  	static $DS_TIPO_CONTRATO  = "C-SAFI";
  	static $DS_TIPO_CONVENIO  = "CV-SAFI";
  	static $DS_TIPO_CONVENIO_SEFAZ  = "CV-SEFAZ";
  	static $DS_TIPO_PROFISCO  = "C-PROFISCO";
  	static $DS_TIPO_CESSAO_USO = "CS-SAFI";
  	//static $DS_TIPO_TERMOAJUSTE = "TAC";
  	static $DS_TIPO_SEFAZ = "C-SEFAZ";
  	static $DS_TIPO_CONTRATO_GESTAO  = "CG-SEFAZ";
  	static $DS_TIPO_ADESAO_SAD = "ADESAO.SAD";
  	
  	static $DS_TIPO_INSTRUMENTO_CONTRATO = "Contrato";
  	static $DS_TIPO_INSTRUMENTO_CONVENIO = "Convênio";
  	
  	static $DS_CONTRATO_EFISCO_PROFISCO = "PROFISCO";
  	static $DS_CONTRATO_EFISCO_TESOURO = "SEFAZ-PE";  	  	 
  	 
//ATENCAO, A SEFAz NUMERA TERMO DE COLABORACAO COMO CONVENIO
// ...............................................................
// Construtor
	function __construct () {        
		$this->colecao = self::getColecao();
	}	
// ...............................................................
// FunÃ§Ãµes ( Propriedades e mÃ©todos da classe )
	
	static function getColecao($vigentes=false){
		/*$retorno = array(
				static::$CD_TIPO_CONTRATO => static::$DS_TIPO_CONTRATO,
				static::$CD_TIPO_CONVENIO => static::$DS_TIPO_CONVENIO,
				static::$CD_TIPO_CESSAO_USO => static::$DS_TIPO_CESSAO_USO,
				static::$CD_TIPO_PROFISCO => static::$DS_TIPO_PROFISCO,
				static::$CD_TIPO_CONTRATO_GESTAO => static::$DS_TIPO_CONTRATO_GESTAO,
				static::$CD_TIPO_ADESAO_SAD => static::$DS_TIPO_ADESAO_SAD,
				//static::$CD_TIPO_TERMOAJUSTE => static::$DS_TIPO_TERMOAJUSTE,
		);*/
		
		$retorno[static::$CD_TIPO_SEFAZ] = static::$DS_TIPO_SEFAZ;		
		$retorno[static::$CD_TIPO_SUAD] = static::$DS_TIPO_SUAD;
		if(!$vigentes){
			$retorno[static::$CD_TIPO_CONTRATO] = static::$DS_TIPO_CONTRATO;
		}
		$retorno[static::$CD_TIPO_CONVENIO_SEFAZ] = static::$DS_TIPO_CONVENIO_SEFAZ;
		$retorno[static::$CD_TIPO_CONVENIO] = static::$DS_TIPO_CONVENIO;
		$retorno[static::$CD_TIPO_CESSAO_USO] = static::$DS_TIPO_CESSAO_USO;
		$retorno[static::$CD_TIPO_PROFISCO] = static::$DS_TIPO_PROFISCO;
		$retorno[static::$CD_TIPO_CONTRATO_GESTAO] = static::$DS_TIPO_CONTRATO_GESTAO;
		$retorno[static::$CD_TIPO_ADESAO_SAD] = static::$DS_TIPO_ADESAO_SAD;
		$retorno[static::$CD_TIPO_TAC] = static::$DS_TIPO_TAC;
		
		return $retorno;
	}
	
	static function getColecaoInstrumentos(){
		return array(
				static::$CD_TIPO_SEFAZ => static::$DS_TIPO_INSTRUMENTO_CONTRATO,
				static::$CD_TIPO_SUAD => static::$DS_TIPO_INSTRUMENTO_CONTRATO,
				static::$CD_TIPO_CONTRATO => static::$DS_TIPO_INSTRUMENTO_CONTRATO,
				static::$CD_TIPO_CONTRATO_GESTAO => static::$DS_TIPO_INSTRUMENTO_CONTRATO,
				static::$CD_TIPO_PROFISCO => static::$DS_TIPO_INSTRUMENTO_CONTRATO,
				static::$CD_TIPO_CESSAO_USO => static::$DS_TIPO_INSTRUMENTO_CONTRATO,
				static::$CD_TIPO_CONVENIO => static::$DS_TIPO_INSTRUMENTO_CONVENIO,
				static::$CD_TIPO_CONVENIO_SEFAZ => static::$DS_TIPO_INSTRUMENTO_CONVENIO,
				static::$CD_TIPO_ADESAO_SAD => static::$DS_TIPO_INSTRUMENTO_CONTRATO,
				static::$CD_TIPO_TAC => static::$DS_TIPO_TAC,
		);
	}
			
	static function getColecaoContratosDescontinuados(){
		return array(
				static::$CD_TIPO_SUAD,
				static::$CD_TIPO_CONTRATO,
				static::$CD_TIPO_CONVENIO,
		);
	}
	
	static function getColecaoContratosLAI(){
		return array(
				static::$CD_TIPO_SUAD,
				static::$CD_TIPO_SEFAZ,
				static::$CD_TIPO_CONTRATO,
				static::$CD_TIPO_PROFISCO,
		);
	}
	
	/**
	 * determina quais tp contratos tem funcionamento distinto com os campos obrigatorios em vocontratoinfo
	 * @return string[]
	 * @deprecated
	 */
	static function getColecaoAdesaoEConvenios(){
		return array(
				static::$CD_TIPO_CONVENIO,
		    static::$CD_TIPO_CONVENIO_SEFAZ,
				static::$CD_TIPO_ADESAO_SAD,
		);
	}
	
	/*static function getColecaoNaoInclusaoRemessa(){
	    return array(
	            static::$CD_TIPO_ADESAO_SAD,
	    );
	}*/
	
	static function getColecaoConvenios(){
		return array(
				static::$CD_TIPO_CONVENIO,
				static::$CD_TIPO_CONVENIO_SEFAZ,
				static::$CD_TIPO_CESSAO_USO,
		);
	}
	
	static function isConvenioEAfins($tipoContrato){
		return in_array($tipoContrato, static::getColecaoConvenios());
	}
	
	static function getColecaoDSContratoEfisco(){
		return array(
				self::$CD_TIPO_PROFISCO => self::$DS_CONTRATO_EFISCO_PROFISCO,
				dominioUGSolicCompra::$CD_UG_150110 => self::$DS_CONTRATO_EFISCO_PROFISCO,
				self::$CD_TIPO_CONTRATO => self::$DS_CONTRATO_EFISCO_TESOURO,
				self::$CD_TIPO_SUAD => self::$DS_CONTRATO_EFISCO_TESOURO,
				self::$CD_TIPO_SEFAZ => self::$DS_CONTRATO_EFISCO_TESOURO,
				
				dominioUGSolicCompra::$CD_UG_290301 => self::$DS_CONTRATO_EFISCO_TESOURO,
				dominioUGSolicCompra::$CD_UG_150101 => self::$DS_CONTRATO_EFISCO_TESOURO,
		);
	}
	
	static function getColecaoUGProfisco(){
		return array(
			dominioUGSolicCompra::$CD_UG_150110,
		);
	}
	
	static function getColecaoUGTesouro(){
		return array(
				dominioUGSolicCompra::$CD_UG_150101,
				dominioUGSolicCompra::$CD_UG_290301,
		        dominioUGSolicCompra::$CD_UG_150106,
		);
	}
	
	static function getColecaoUGContratoEfisco(){
		return array(
				self::$CD_TIPO_PROFISCO => static::getColecaoUGProfisco(),
				self::$CD_TIPO_CONTRATO => static::getColecaoUGTesouro(),
				self::$CD_TIPO_SUAD => static::getColecaoUGTesouro(),
				self::$CD_TIPO_SEFAZ => static::getColecaoUGTesouro(),
		);
	}
	
	/**
	 * essa funcao eh importante para importar os contratos cuja especie foi utilizada indevidamente para caracterizar
	 * o tipo do contrato. O combinado com a UNCT é que a partir de 2020 essa situacao se normaliza, nao devendo haver novos casos
	 * @return string[]
	 */
	static function getColecaoImportacaoPlanilhaExcecao(){
		return array(
				//self::$CD_TIPO_TERMOAJUSTE => "Ajuste*conta",
				self::$CD_TIPO_CESSAO_USO => "Cessão*cessao",
		);
	}	
	
}
?>