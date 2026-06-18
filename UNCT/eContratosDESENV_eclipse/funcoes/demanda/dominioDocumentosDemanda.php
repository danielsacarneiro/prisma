<?php
include_once(caminho_util."dominio.class.php");
include_once(caminho_util."constantes.class.php");

Class dominioDocumentosDemanda extends dominio{
	static $CD_AUTORIZACAO_CPF = 1;
	static $CD_DDO = 2;
	static $CD_EMPENHO = 3;
	static $CD_TERMO_CIENCIA = 4;

	static $DS_AUTORIZACAO_CPF = "Autorização.CPF";
	static $DS_DDO = "DDO.Valido";
	static $DS_EMPENHO = "Empenho.Valido";
	static $DS_TERMO_CIENCIA = "Termo.Ciência";
	
	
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
		        self::$CD_TERMO_CIENCIA => self::$DS_TERMO_CIENCIA
		);
	}

}
?>