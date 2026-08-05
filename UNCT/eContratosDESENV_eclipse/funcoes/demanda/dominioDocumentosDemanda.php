<?php
include_once(caminho_util."dominio.class.php");
include_once(caminho_util."constantes.class.php");

Class dominioDocumentosDemanda extends dominio{
	static $CD_AUTORIZACAO_CPF = 1;
	static $CD_DDO = 2;
	static $CD_EMPENHO = 3;
	static $CD_TERMO_CIENCIA = 4;
	static $CD_INSERIDO_PEI = 5    ;

	static $DS_AUTORIZACAO_CPF = "Autorização.CPF";
	static $DS_DDO = "DDO.Valido";
	static $DS_EMPENHO = "Empenho.Valido";
	static $DS_TERMO_CIENCIA = "Termo.Ciência";
	static $DS_INSERIDO_PEI = "PEI";	
	
	// ...............................................................
	// Construtor
	function __construct () {
		$this->colecao = self::getColecao();
	}

	static function getColecao(){
		return array(
		        self::$CD_AUTORIZACAO_CPF => self::$DS_AUTORIZACAO_CPF,
		        self::$CD_DDO => self::$DS_DDO,
		        self::$CD_EMPENHO => self::$DS_EMPENHO,
		        self::$CD_TERMO_CIENCIA => self::$DS_TERMO_CIENCIA,
		        self::$CD_INSERIDO_PEI => self::$DS_INSERIDO_PEI
		);
	}

}
?>