<?php
include_once(caminho_util."dominio.class.php");

  Class dominioPessoaCaracteristicas extends dominio{
  	
  	static $CD_ASSINA_SEI = "S";
  	static $DS_ASSINA_SEI = "Usuario.SEI.Externo";
  	
  	static $CD_FORNECEDOR_INTERNO = "I";
  	static $DS_FORNECEDOR_INTERNO = "Usuario.SEI.Interno";
  	 
  	static $CD_RESTRICAO_CONTRATO= "R";  	
  	static $DS_RESTRICAO_CONTRATO= "Restriзгo.Contratual";
  	
  	static $CD_DISPENSA_PGE = "P";
  	static $DS_DISPENSA_PGE = "Dispensa.PGE";
  	 
// ...............................................................
// Construtor
	function __construct () {        
		$this->colecao = self::getColecao();
	}	
// ...............................................................
// FunГ§Гµes ( Propriedades e mГ©todos da classe )

	static function getColecao(){
		return array(
				static::$CD_ASSINA_SEI => static::$DS_ASSINA_SEI,
				static::$CD_FORNECEDOR_INTERNO => static::$DS_FORNECEDOR_INTERNO,
				static::$CD_RESTRICAO_CONTRATO => static::$DS_RESTRICAO_CONTRATO,
				static::$CD_DISPENSA_PGE => static::$DS_DISPENSA_PGE,
		);
	}
			
}
?>