<?php
include_once(caminho_util."dominio.class.php");

  Class dominioVinculoPessoa extends dominio{
  	static $CD_VINCULO_RESPONSAVEL = 1;
  	static $CD_VINCULO_CONTRATADO = 2;
  	static $CD_VINCULO_USUARIO= 3;
  	static $CD_VINCULO_SERVIDOR= 4;
  	static $CD_VINCULO_CONTATO= 5;
  	
  	static $DS_VINCULO_RESPONSAVEL = "Gestor";
  	static $DS_VINCULO_CONTRATADO = "Contratado";
  	static $DS_VINCULO_CONTATO= "Contato/Representante";

// ...............................................................
// Construtor
  	static function getColecao($comVinculoGestorAntigo = false) {
		$retorno = array(
				self::$CD_VINCULO_CONTRATADO => self::$DS_VINCULO_CONTRATADO,
				self::$CD_VINCULO_USUARIO => "Usuário",
				self::$CD_VINCULO_SERVIDOR => "Servidor",
				self::$CD_VINCULO_CONTATO => self::$DS_VINCULO_CONTATO,
				);
		if($comVinculoGestorAntigo){
			$retorno[self::$CD_VINCULO_RESPONSAVEL] = static::$DS_VINCULO_RESPONSAVEL;
		}
		
		return $retorno;
	}
}
?>