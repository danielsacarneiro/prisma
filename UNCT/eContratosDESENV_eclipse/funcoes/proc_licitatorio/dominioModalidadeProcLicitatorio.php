<?php
include_once (caminho_util . "dominio.class.php");
class dominioModalidadeProcLicitatorio extends dominio {
			
	static $CD_MODALIDADE_PREGAO_ELETRONICO = "PE";
	static $CD_MODALIDADE_PREGAO_PRESENCIAL = "PP";
	static $CD_MODALIDADE_CONCORRENCIA = "CC";
	static $CD_MODALIDADE_CONVITE = "CV";
	static $CD_MODALIDADE_TOMADA_PRECOS = "TP";	
	static $CD_MODALIDADE_DISPENSA = "DL";
	static $CD_MODALIDADE_INEXIGIBILIDADE = "IN";
	

	static $DS_MODALIDADE_PREGAO_ELETRONICO = "Pregão Eletrônico";
	static $DS_MODALIDADE_PREGAO_PRESENCIAL = "Pregão Presencial";
	static $DS_MODALIDADE_CONCORRENCIA = "Concorrência";
	static $DS_MODALIDADE_CONVITE = "Convite";
	static $DS_MODALIDADE_TOMADA_PRECOS = "Tomada de Preços";
	static $DS_MODALIDADE_DISPENSA = "Dispensa";
	static $DS_MODALIDADE_INEXIGIBILIDADE = "Inexigibilidade";
	
	//PROFISCO
	static $CD_MODALIDADE_LPI = "LPI";
	static $CD_MODALIDADE_LPN = "LPN";
	static $CD_MODALIDADE_CONTRATACAO_DIRETA = "CD";
	static $CD_MODALIDADE_CONSULTOR_INDIV = "CI";
	static $CD_MODALIDADE_COMPARACAO_PRECOS = "CP";
	static $CD_MODALIDADE_SB_MENOR_CUSTO = "SBMC";
	
	static $CD_MODALIDADE_SB_QUALIDADE_CUSTO = "SBQC";
	static $CD_MODALIDADE_SB_QUALIDADE = "SBQ";
	static $CD_MODALIDADE_SBOF = "SBOF";
	static $CD_MODALIDADE_SQC = "SQC";
	static $CD_MODALIDADE_CI = "CI";
	static $CD_MODALIDADE_SD = "SD";
		
	static $DS_MODALIDADE_SBOF = "Seleção.B.Orçamento Fixo";
	static $DS_MODALIDADE_LPI = "Licitação Pública Internacional";
	static $DS_MODALIDADE_LPN = "Licitação Pública Nacional";
	static $DS_MODALIDADE_CONTRATACAO_DIRETA = "Contratação Direta";
	static $DS_MODALIDADE_COMPARACAO_PRECOS = "Comparação Preço";
	static $DS_MODALIDADE_SB_MENOR_CUSTO = "Seleção.B.Menor Custo";
	static $DS_MODALIDADE_SB_QUALIDADE_CUSTO = "Seleção.B.Qualidade Custo";
	static $DS_MODALIDADE_SB_QUALIDADE = "Seleção.B.Qualidade";
	static $DS_MODALIDADE_SQC = "Seleção.Qualificação.Consultor";
	static $DS_MODALIDADE_CONSULTOR_INDIV = "Consultor.Individual";
	static $DS_MODALIDADE_SD = "Seleção.Direta Consultores";
	
	static $DS_PROFISCO = "PROFISCO";
	
	// ...............................................................
	// Construtor
	function __construct() {
		$this->colecao = self::getColecao();
	}
	static function getColecaoPROFISCO() {
		$retorno = array (
				self::$CD_MODALIDADE_CONSULTOR_INDIV => SELF::$DS_PROFISCO . "-" . self::$CD_MODALIDADE_CONSULTOR_INDIV,
				self::$CD_MODALIDADE_LPI => SELF::$DS_PROFISCO . "-" . self::$CD_MODALIDADE_LPI,
				self::$CD_MODALIDADE_LPN => SELF::$DS_PROFISCO . "-" . self::$CD_MODALIDADE_LPN,
				self::$CD_MODALIDADE_CONTRATACAO_DIRETA => SELF::$DS_PROFISCO . "-" . self::$CD_MODALIDADE_CONTRATACAO_DIRETA,
				self::$CD_MODALIDADE_COMPARACAO_PRECOS => SELF::$DS_PROFISCO . "-" . self::$CD_MODALIDADE_COMPARACAO_PRECOS,
				self::$CD_MODALIDADE_SB_MENOR_CUSTO => SELF::$DS_PROFISCO . "-" . self::$CD_MODALIDADE_SB_MENOR_CUSTO,				
				self::$CD_MODALIDADE_SB_QUALIDADE_CUSTO => SELF::$DS_PROFISCO . "-" . self::$CD_MODALIDADE_SB_QUALIDADE_CUSTO,
				self::$CD_MODALIDADE_SB_QUALIDADE => SELF::$DS_PROFISCO . "-" . self::$CD_MODALIDADE_SB_QUALIDADE,
				self::$CD_MODALIDADE_SQC => SELF::$DS_PROFISCO . "-" . self::$CD_MODALIDADE_SQC,
				self::$CD_MODALIDADE_SBOF => SELF::$DS_PROFISCO . "-" . self::$CD_MODALIDADE_SBOF,
				self::$CD_MODALIDADE_SD => SELF::$DS_PROFISCO . "-" . self::$CD_MODALIDADE_SD,
		);
	
		return $retorno;
	}
	
	static function getColecaoPROFISCOExtenso() {
		$retorno = array (
				self::$CD_MODALIDADE_CONSULTOR_INDIV => SELF::$DS_PROFISCO . "-" . self::$DS_MODALIDADE_CONSULTOR_INDIV,
				self::$CD_MODALIDADE_LPI => SELF::$DS_PROFISCO . "-" . self::$DS_MODALIDADE_LPI,	
				self::$CD_MODALIDADE_LPN => SELF::$DS_PROFISCO . "-" . self::$DS_MODALIDADE_LPN,
				self::$CD_MODALIDADE_CONTRATACAO_DIRETA => SELF::$DS_PROFISCO . "-" . self::$DS_MODALIDADE_CONTRATACAO_DIRETA,
				self::$CD_MODALIDADE_COMPARACAO_PRECOS => SELF::$DS_PROFISCO . "-" . self::$DS_MODALIDADE_COMPARACAO_PRECOS,
				self::$CD_MODALIDADE_SB_MENOR_CUSTO => SELF::$DS_PROFISCO . "-" . self::$DS_MODALIDADE_SB_MENOR_CUSTO,
				self::$CD_MODALIDADE_SB_QUALIDADE_CUSTO => SELF::$DS_PROFISCO . "-" . self::$DS_MODALIDADE_SB_QUALIDADE_CUSTO,
				self::$CD_MODALIDADE_SB_QUALIDADE => SELF::$DS_PROFISCO . "-" . self::$DS_MODALIDADE_SB_QUALIDADE,
				self::$CD_MODALIDADE_SQC => SELF::$DS_PROFISCO . "-" . self::$DS_MODALIDADE_SQC,
				self::$CD_MODALIDADE_SBOF => SELF::$DS_PROFISCO . "-" . self::$DS_MODALIDADE_SBOF,
				self::$CD_MODALIDADE_SD => SELF::$DS_PROFISCO . "-" . self::$DS_MODALIDADE_SD,
		);
	
		return $retorno;
	}
	
	static function getColecao() {
		$retorno = array (
				self::$CD_MODALIDADE_PREGAO_ELETRONICO => self::$DS_MODALIDADE_PREGAO_ELETRONICO,
				self::$CD_MODALIDADE_PREGAO_PRESENCIAL => self::$DS_MODALIDADE_PREGAO_PRESENCIAL,
				self::$CD_MODALIDADE_CONCORRENCIA => self::$DS_MODALIDADE_CONCORRENCIA,
				self::$CD_MODALIDADE_CONVITE => self::$DS_MODALIDADE_CONVITE,
				self::$CD_MODALIDADE_TOMADA_PRECOS => self::$DS_MODALIDADE_TOMADA_PRECOS,
				self::$CD_MODALIDADE_DISPENSA => self::$DS_MODALIDADE_DISPENSA,
				self::$CD_MODALIDADE_INEXIGIBILIDADE => self::$DS_MODALIDADE_INEXIGIBILIDADE,				
		);
		
		$retorno = array_merge_keys($retorno, self::getColecaoPROFISCO());
		
		return $retorno;
	}
		
	static function getColecaoImportacaoPlanilha(){
		return array(
				self::$CD_MODALIDADE_PREGAO_ELETRONICO => "eletrônico*eletronico",
				self::$CD_MODALIDADE_PREGAO_PRESENCIAL => "presencial",
				self::$CD_MODALIDADE_CONCORRENCIA => "concorrenc*concorrência",
				self::$CD_MODALIDADE_CONVITE => "carta*convite",
				self::$CD_MODALIDADE_TOMADA_PRECOS => "tomada*preco*preço",
				self::$CD_MODALIDADE_DISPENSA => "dispensa",
				self::$CD_MODALIDADE_INEXIGIBILIDADE => "inexig",
		);
	}
	
	/**
	 * a ordem eh importante porque a busca pelo codigo se dara em uma string por extenso
	 * @return string[]
	 */
	static function getColecaoImportacaoPlanilhaPorCodigoSimples(){
		return array(
				self::$CD_MODALIDADE_PREGAO_PRESENCIAL,
				self::$CD_MODALIDADE_CONCORRENCIA,
				self::$CD_MODALIDADE_CONVITE,
				self::$CD_MODALIDADE_TOMADA_PRECOS,
				self::$CD_MODALIDADE_DISPENSA,
				self::$CD_MODALIDADE_INEXIGIBILIDADE,
				self::$CD_MODALIDADE_PREGAO_ELETRONICO,
		);
	}
	
	static function getColecaoDispensa(){
		return array(
				self::$CD_MODALIDADE_DISPENSA,
				self::$CD_MODALIDADE_INEXIGIBILIDADE,
		);
	}
}
?>