<?php
include_once (caminho_util . "dominio.class.php");
class dominioFalhaUpload extends dominio {
	static $CD_UPLOAD_ERR_OK = 0;
	static $DS_UPLOAD_ERR_OK = "não houve erro, o upload foi bem sucedido";
	static $CD_UPLOAD_ERR_INI_SIZE = 1;
	static $DS_UPLOAD_ERR_INI_SIZE = "O arquivo enviado excede o limite definido na diretiva upload_max_filesize do php.ini";
	
	static $CD_UPLOAD_ERR_FORM_SIZE = 2;
	static $DS_UPLOAD_ERR_FORM_SIZE = "O arquivo excede o limite definido em MAX_FILE_SIZE no formulário HTML";
	static $CD_UPLOAD_ERR_PARTIAL = 3;
	static $DS_UPLOAD_ERR_PARTIAL = "O upload do arquivo foi feito parcialmente";
	static $CD_UPLOAD_ERR_NO_FILE = 4;
	static $DS_UPLOAD_ERR_NO_FILE = "Nenhum arquivo foi enviado";
	
	static $CD_UPLOAD_ERR_NO_TMP_DIR = 6;
	static $DS_UPLOAD_ERR_NO_TMP_DIR = "Pasta temporária ausente";
	static $CD_UPLOAD_ERR_CANT_WRITE = 7;
	static $DS_UPLOAD_ERR_CANT_WRITE = "Falha ao escrever o arquivo no disco";
	static $CD_UPLOAD_ERR_EXTENSION = 8;
	static $DS_UPLOAD_ERR_EXTENSION = "Uma extensão do PHP interrompeu o upload do arquivo";
	
	
	// ...............................................................
	// Construtor
	function __construct() {
		$this->colecao = self::getColecao ();
	}
	
	static function getColecao() {
		$retorno = array (
				self::$CD_UPLOAD_ERR_OK => self::$DS_UPLOAD_ERR_OK,
				self::$CD_UPLOAD_ERR_INI_SIZE => self::$DS_UPLOAD_ERR_INI_SIZE,
				self::$CD_UPLOAD_ERR_FORM_SIZE => self::$DS_UPLOAD_ERR_FORM_SIZE,
				self::$CD_UPLOAD_ERR_PARTIAL => self::$DS_UPLOAD_ERR_PARTIAL,
				self::$CD_UPLOAD_ERR_NO_FILE => self::$DS_UPLOAD_ERR_NO_FILE,
				self::$CD_UPLOAD_ERR_NO_TMP_DIR => self::$DS_UPLOAD_ERR_NO_TMP_DIR,
				self::$CD_UPLOAD_ERR_CANT_WRITE => self::$DS_UPLOAD_ERR_CANT_WRITE,
				self::$CD_UPLOAD_ERR_EXTENSION => self::$DS_UPLOAD_ERR_EXTENSION,
		);
		
		return $retorno;
	}
	
}
?>