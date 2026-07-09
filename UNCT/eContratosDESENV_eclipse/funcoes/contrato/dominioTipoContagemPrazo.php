<?php
include_once(caminho_util."dominio.class.php");

  Class dominioTipoContagemPrazo extends dominio{
  	
  	static $CD_DIA = "D";
  	static $CD_MES = "M";
  	static $CD_ANO = "A";
  	
  	static $DS_DIA = "Dias";
  	static $DS_MES = "Meses";
  	static $DS_ANO = "Anos";
  	 
//ATENCAO, A SEFAz NUMERA TERMO DE COLABORACAO COMO CONVENIO
// ...............................................................
// Construtor
	function __construct () {        
		$this->colecao = self::getColecao();
	}	
// ...............................................................
// FunÃ§Ãµes ( Propriedades e mÃ©todos da classe )
	
	static function getColecao(){
		$retorno[static::$CD_DIA] = static::$DS_DIA;
		$retorno[static::$CD_MES] = static::$DS_MES;
		$retorno[static::$CD_ANO] = static::$DS_ANO;		
		return $retorno;
	}
		
}
?>