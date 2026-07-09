<?php
include_once(caminho_util."dominio.class.php");

  Class dominioTipoContratoEmpenho extends dominio{
  	
  	static $CD_TIPO_NE = "NE";
  	static $CD_TIPO_NA = "NA";
  	
  	static $DS_TIPO_NE = "Empenho";
  	static $DS_TIPO_NA = "Anulação.Empenho";
  	 
  	 
//ATENCAO, A SEFAz NUMERA TERMO DE COLABORACAO COMO CONVENIO
// ...............................................................
// Construtor
	function __construct () {        
		$this->colecao = self::getColecao();
	}	
// ...............................................................
// FunÃ§Ãµes ( Propriedades e mÃ©todos da classe )
	
	static function getColecao(){
		$retorno[static::$CD_TIPO_NE] = static::$CD_TIPO_NE;
		$retorno[static::$CD_TIPO_NA] = static::$CD_TIPO_NA;		
		return $retorno;
	}	
}
?>