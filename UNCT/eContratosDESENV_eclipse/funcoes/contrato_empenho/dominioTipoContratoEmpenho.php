<?php
include_once(caminho_util."dominio.class.php");

  Class dominioTipoContratoEmpenho extends dominio{
  	
  	static $CD_TIPO_NE = "NE";
  	static $CD_TIPO_NA = "NA";
  	
  	static $DS_TIPO_NE = "Empenho";
  	static $DS_TIPO_NA = "Anulaзгo.Empenho";
  	 
  	 
//ATENCAO, A SEFAz NUMERA TERMO DE COLABORACAO COMO CONVENIO
// ...............................................................
// Construtor
	function __construct () {        
		$this->colecao = self::getColecao();
	}	
// ...............................................................
// FunГ§Гµes ( Propriedades e mГ©todos da classe )
	
	static function getColecao(){
		$retorno[static::$CD_TIPO_NE] = static::$CD_TIPO_NE;
		$retorno[static::$CD_TIPO_NA] = static::$CD_TIPO_NA;		
		return $retorno;
	}	
}
?>