<?php
include_once(caminho_util."dominio.class.php");

Class dominioPNCPTpContrato extends dominio{
    //conforme https://www.gov.br/pncp/pt-br/central-de-conteudo/manuais/manual-de-integracao-pncp no item 5.9 tipo de contrato (tabela de dominio)
	
	static $CD_CONTRATO = 1;
	static $CD_COMODATO = 2;
	static $CD_ARRENDAMENTO = 3;
	static $CD_CONCESSAO = 4;
	static $CD_TERMO_ADESAO = 5;
	static $CD_EMPENHO = 7;	
	static $CD_OUTROS = 8;
	static $CD_CARTA_CONTRATO = 12;
	
	static $DS_CONTRATO = "Contrato";
	static $DS_COMODATO = "Comodato";
	static $DS_ARRENDAMENTO = "Arrendamento";
	static $DS_CONCESSAO = "Concessao";
	static $DS_TERMO_ADESAO = "TermoAdesao";
	static $DS_EMPENHO = "Empenho";
	static $DS_OUTROS = "Outros";
	static $DS_CARTA_CONTRATO = "CartaContrato";
	
	
	// ...............................................................
	// Construtor
	// ...............................................................
	// FunÃ§Ãµes ( Propriedades e mÃ©todos da classe )

	static function getColecao(){
		return array(				
				self::$CD_CONTRATO  => static::$DS_CONTRATO,
				self::$CD_COMODATO => static::$DS_COMODATO,
				self::$CD_ARRENDAMENTO => self::$DS_ARRENDAMENTO,
				self::$CD_CONCESSAO => self::$DS_CONCESSAO,
				self::$CD_TERMO_ADESAO => self::$DS_TERMO_ADESAO,
				self::$CD_EMPENHO => self::$DS_EMPENHO,
				self::$CD_OUTROS => self::$DS_OUTROS,
				self::$CD_CARTA_CONTRATO => self::$DS_CARTA_CONTRATO,
		);
	}	
}
?>