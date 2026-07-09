<?php
include_once (caminho_util . "dominio.class.php");
class dominioModalidadeProcLicitatorio extends dominio {
    
    /** REMESSA TCE
     (id=1) Leilão - Eletrônico
     (id=2) Diálogo Competitivo - Eletrônico
     (id=3) Concurso - Eletrônico
     (id=4) Concorrência - Eletrônica
     (id=5) Concorrência - Presencial
     (id=6) Pregão - Eletrônico
     (id=7) Pregão - Presencial
     (id=8) Dispensa de Licitação - Eletrônica
     (id=9) Inexigibilidade - Eletrônica
     (id=10) Manifestação de interesse
     (id=11) Pré-Qualificação
     (id=12) Inexigibilidade - Credenciamento
     (id=13) Leilão - Presencial
     (id=21) Tomada de Preços - Eletrônica
     (id=22) Tomada de Preços - Presencial
     (id=23) Convite - Eletrônico
     (id=24) Convite - Presencial
     (id=25) Regime Diferenciado de Contratações Públicas - RDC - Eletrônico
     (id=26) Modalidade Especial para Contratação de Startup - Eletrônica
     (id=27) Chamamento público - Eletrônico
     (id=28) Dispensa de Licitação - Presencial
     (id=29) Inexigibilidade - Presencial
     (id=30) Procedimento de Licitação Próprio
     (id=31) Diálogo Competitivo - Presencial
     (id=32) Concurso - Presencial
     (id=33) Regime Diferenciado de Contratações Públicas - RDC - Presencial
     (id=34) Modalidade Especial para Contratação de Startup - Presencial
     (id=35) Chamamento Público - Presencial
     (id=36) Procedimento de Licitação Próprio - Presencial
     (id=37) Seleção Pública - Eletrônica
     (id=38) Seleção Pública - Presencial
     (id=100) BID - Licitação Pública Internacional (LPI)
     (id=101) BID - Licitação Pública Nacional (LPN)
     (id=102) BID - Licitação Pública Internacional Limitada ( LIL)
     (id=103) BID - Comparação de Preços (CP)
     (id=104) BID - Consultor Individual (CI)
     (id=105) BID - Contratação Direta (CD)
     (id=106) BID - Seleção Baseada nas Qualificações do Consultor (SQC)
     (id=107) BID - Seleção Baseada em Orçamento Fixo (SBOF)
     (id=108) BID - Seleção Baseada na Qualidade (SBQ)
     (id=109) BID - Seleção Baseada na Qualidade e Custo (SBQC)
     (id=110) BID - Seleção Baseada no Menor Custo (SBMC)
     
     (id=111) BIRD - Licitação Pública Internacional (ICB)
     (id=112) BIRD - Licitação Pública Nacional (NCB)
     (id=113) BIRD - Licitação Internacional Limitada (LIL)
     (id=114) BIRD - Comparação de Preços (CP)
     (id=115) BIRD - Consultor Individual (CI)
     (id=116) BIRD - Contratação Direta (CD)
     (id=117) BIRD - Seleção Baseada nas Qualificações do Consultor (SQC)
     (id=118) BIRD - Seleção Baseada em Orçamento Fixo (SOF)
     (id=119) BIRD - Seleção Baseada na Qualidade (SBQ)
     (id=120) BIRD - Seleção Baseada na Qualidade e Custo (SBQC)
     (id=121) BIRD - Seleção Pelo Menor Custo (SMC)
     (id=122) BIRD - Acordos-Macro
     (id=123) BIRD - Execução direta*/
    			
	static $CD_MODALIDADE_PREGAO_ELETRONICO = "PE"; // tce 6
	static $CD_MODALIDADE_PREGAO_PRESENCIAL = "PP"; // tce 7
	static $CD_MODALIDADE_CONCORRENCIA_ELETRONICA = "CE"; // tce 4
	static $CD_MODALIDADE_CONCORRENCIA = "CC"; // tce 5
	static $CD_MODALIDADE_CONVITE_ELETRONICO = "CVE"; // tce 23
	static $CD_MODALIDADE_CONVITE = "CV"; // tce 24
	static $CD_MODALIDADE_TOMADA_PRECOS_ELETRONICA = "TPE"; // tce 21
	static $CD_MODALIDADE_TOMADA_PRECOS = "TP"; // tce 22
	static $CD_MODALIDADE_DISPENSA = "DL"; // tce 8
	static $CD_MODALIDADE_INEXIGIBILIDADE = "IN"; // tce 29
	static $CD_MODALIDADE_INEXIGIBILIDADE_CREDENCIAMENTO = "INC"; // tce 12
	static $CD_MODALIDADE_INEXIGIBILIDADE_ELETRONICA = "INE"; // tce 9
	

	static $DS_MODALIDADE_PREGAO_ELETRONICO = "Pregão Eletrônico";
	static $DS_MODALIDADE_PREGAO_PRESENCIAL = "Pregão Presencial";
	static $DS_MODALIDADE_CONCORRENCIA = "Concorrência";
	static $DS_MODALIDADE_CONVITE = "Convite";
	static $DS_MODALIDADE_TOMADA_PRECOS = "Tomada de Preços";
	static $DS_MODALIDADE_DISPENSA = "Dispensa";
	static $DS_MODALIDADE_INEXIGIBILIDADE = "Inexigibilidade";
	
	//PROFISCO
	static $CD_MODALIDADE_LPI = "LPI"; // tce 100
	static $CD_MODALIDADE_LPN = "LPN"; // tce 101
	static $CD_MODALIDADE_CONTRATACAO_DIRETA = "CD"; // tce 105
	static $CD_MODALIDADE_CONSULTOR_INDIV = "CI"; // tce 104
	static $CD_MODALIDADE_COMPARACAO_PRECOS = "CP"; // tce 103
	static $CD_MODALIDADE_SB_MENOR_CUSTO = "SBMC"; // tce 110
	
	static $CD_MODALIDADE_SB_QUALIDADE_CUSTO = "SBQC"; // tce 109
	static $CD_MODALIDADE_SB_QUALIDADE = "SBQ"; // tce 108
	static $CD_MODALIDADE_SBOF = "SBOF"; // tce 107
	static $CD_MODALIDADE_SQC = "SQC"; // tce 106
	static $CD_MODALIDADE_CI = "CI"; // tce 104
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
	
	static function getColecaoNaoPermiteInclusaoContratacaoPROFISCO() {
	    $retorno = array (
	            self::$CD_MODALIDADE_PREGAO_ELETRONICO,
	            self::$CD_MODALIDADE_PREGAO_PRESENCIAL,
	    );
	    return $retorno;
	}
	
	static function getColecaoPROFISCO() {
	    $retorno = array (
	            self::$CD_MODALIDADE_CONSULTOR_INDIV => SELF::$DS_PROFISCO . "-" . self::$CD_MODALIDADE_CONSULTOR_INDIV,
	            self::$CD_MODALIDADE_LPI => SELF::$DS_PROFISCO . "-" . self::$CD_MODALIDADE_LPI,
	            self::$CD_MODALIDADE_LPN => SELF::$DS_PROFISCO . "-" . self::$CD_MODALIDADE_LPN,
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
		        self::$CD_MODALIDADE_CONTRATACAO_DIRETA => self::$DS_MODALIDADE_CONTRATACAO_DIRETA,
		        self::$CD_MODALIDADE_INEXIGIBILIDADE_CREDENCIAMENTO => "Credenciamento",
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
		        self::$CD_MODALIDADE_CONTRATACAO_DIRETA,
		        self::$CD_MODALIDADE_DISPENSA,
				self::$CD_MODALIDADE_INEXIGIBILIDADE,
		);
	}
	
	/**
	 * conversao dos codigos da modalidade econti para o remessa TCE
	 * @return number[]
	 */
	static function getColecaoCodigoRemessaTCE(){
	    return array(
	            static::$CD_MODALIDADE_PREGAO_ELETRONICO =>  6
	            ,static::$CD_MODALIDADE_PREGAO_PRESENCIAL =>  7
    	    ,static::$CD_MODALIDADE_CONCORRENCIA_ELETRONICA =>  4
    	    ,static::$CD_MODALIDADE_CONCORRENCIA =>  5
    	    ,static::$CD_MODALIDADE_CONVITE_ELETRONICO =>  23
    	    ,static::$CD_MODALIDADE_CONVITE =>  24
    	    ,static::$CD_MODALIDADE_TOMADA_PRECOS_ELETRONICA =>  21
    	    ,static::$CD_MODALIDADE_TOMADA_PRECOS =>  22
    	    ,static::$CD_MODALIDADE_DISPENSA =>  8
    	    ,static::$CD_MODALIDADE_INEXIGIBILIDADE =>  29
    	    ,static::$CD_MODALIDADE_INEXIGIBILIDADE_CREDENCIAMENTO =>  12
    	    ,static::$CD_MODALIDADE_INEXIGIBILIDADE_ELETRONICA =>  9
    	    	            
    	    ,static::$CD_MODALIDADE_LPI =>  100
    	    ,static::$CD_MODALIDADE_LPN =>  101
    	    ,static::$CD_MODALIDADE_CONTRATACAO_DIRETA =>  105
    	    ,static::$CD_MODALIDADE_CONSULTOR_INDIV =>  104
    	    ,static::$CD_MODALIDADE_COMPARACAO_PRECOS =>  103
    	    ,static::$CD_MODALIDADE_SB_MENOR_CUSTO =>  110
    	    
    	    ,static::$CD_MODALIDADE_SB_QUALIDADE_CUSTO =>  109
    	    ,static::$CD_MODALIDADE_SB_QUALIDADE =>  108
    	    ,static::$CD_MODALIDADE_SBOF =>  107
    	    ,static::$CD_MODALIDADE_SQC =>  106
    	    ,static::$CD_MODALIDADE_CI =>  115
    	);
	}
	
}
?>