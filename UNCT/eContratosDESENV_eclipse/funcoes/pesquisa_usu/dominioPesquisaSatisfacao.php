<?php
include_once(caminho_util."dominio.class.php");

  Class dominioPesquisaSatisfacao extends dominio{
      
      static $DS_PESSIMO = "TRISTE DE VER";
      static $DS_RUIM = "AFF";
      static $DS_OK = "PODE MELHORAR";
      static $DS_BOM = "MASSA, VISSE";
      static $DS_OTIMO = "MARAVILHA";
  
// ...............................................................
// Construtor
	function __construct () {        
		$this->colecao = self::getColecao();
	}	
// ...............................................................
// FunÃ§Ãµes ( Propriedades e mÃ©todos da classe )

	static function getColecao(){
	    $array[1] = static::$DS_PESSIMO;
	    $array[2] = static::$DS_RUIM;
	    $array[3] = static::$DS_OK;
	    $array[4] = static::$DS_BOM;
	    $array[5] = static::$DS_OTIMO;
	    
	    return $array;
	}
		
  }
?>