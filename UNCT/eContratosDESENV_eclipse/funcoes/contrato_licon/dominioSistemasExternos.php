<?php
include_once(caminho_util."dominio.class.php");
include_once(caminho_util."constantes.class.php");

Class dominioSistemasExternos extends dominio{
	static $CD_REMESSA_TCE = 1;
	static $CD_PEINTEGRADO = 2;
	
	static $DS_REMESSA_TCE = "Remessa.TCE";
	static $DS_PEINTEGRADO = "PEIntegrado";
		
	// ...............................................................
	// Construtor
	function __construct () {
		$this->colecao = self::getColecao();
	}

	static function getColecao(){
		return array(				
				self::$CD_REMESSA_TCE => self::$DS_REMESSA_TCE,
				self::$CD_PEINTEGRADO => self::$DS_PEINTEGRADO,
		);
	}	
	
}
?>