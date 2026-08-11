<?php
include_once(caminho_util. "dominio.class.php");

  Class dominioEspeciesContrato extends dominio{
  	
  	static $CD_ESPECIE_CONTRATO_MATER = "CM";
  	static $CD_ESPECIE_CONTRATO_TERMOADITIVO = "TA";
  	static $CD_ESPECIE_CONTRATO_ORDEM_PARALISACAO = "OP";
  	static $CD_ESPECIE_CONTRATO_APOSTILAMENTO = "AP";
  	static $CD_ESPECIE_CONTRATO_TERMOAJUSTE = "AJ";
  	//static $CD_ESPECIE_CONTRATO_CESSAO_USO = "CS";
  	
  	static $CD_ESPECIE_CONTRATO_RERRATIFICACAO = "RR";
  	//static $CD_ESPECIE_CONTRATO_CONVALIDACAO = "CV";
  	static $CD_ESPECIE_CONTRATO_RESCISAO_AMIGAVEL = "RA";
  	static $CD_ESPECIE_CONTRATO_RESCISAO_UNILATERAL = "RU";
  	static $CD_ESPECIE_CONTRATO_RESCISAO_ENCERRAMENTO = "RE";
  	static $CD_ESPECIE_CONTRATO_TERMOQUITACAO = "TQ";

  	static $DS_ESPECIE_CONTRATO_MATER = "Mater";
  	static $DS_ESPECIE_CONTRATO_TERMOADITIVO = "Termo Aditivo";
  	static $DS_ESPECIE_CONTRATO_ORDEM_PARALISACAO = "Ordem Paralisação";
  	static $DS_ESPECIE_CONTRATO_APOSTILAMENTO = "Apostilamento";
  	
  	static $DS_ESPECIE_CONTRATO_TERMOAJUSTE = "Termo Ajuste Contas";
  	static $DS_ESPECIE_CONTRATO_RERRATIFICACAO = "Termo Rerratificação";
  	//static $DS_ESPECIE_CONTRATO_CONVALIDACAO = "Termo Convalidação";
  	static $DS_ESPECIE_CONTRATO_RESCISAO_AMIGAVEL = "Termo Rescisão Amigável";
  	static $DS_ESPECIE_CONTRATO_RESCISAO_UNILATERAL = "Termo Rescisão Unilateral";
  	static $DS_ESPECIE_CONTRATO_RESCISAO_ENCERRAMENTO = "Termo Rescisão Encerramento";
  	static $DS_ESPECIE_CONTRATO_TERMOQUITACAO = "Termo Quitação";
  	 
  	 /*
  	 * ANTES ERA ASSIM:
  	"01" => "Mater",
  	"02" => "Apostilamento",
  	"03" => "Termo Aditivo",
  	"04" => "Termo de Ajuste",
  	"05" => "Termo de Cessão de Uso",
  	"06" => "Termo de Rerratificação",
  	"07" => "Termo de Cooperação",
  	"08" => "Termo de Convalidação",
  	"09" => "Termo de Rescisão Amigável",
  	"10" => "Termo de Rescisão Unilateral",
  	"11" => "Termo de Rescisão Encerramento",*/
    
// ...............................................................
// Construtor
	function __construct () {
        		$this->colecao = self::getColecao();
	}
	
	static function getColecao(){
		return array(
        				self::$CD_ESPECIE_CONTRATO_MATER => self::$DS_ESPECIE_CONTRATO_MATER,
        				self::$CD_ESPECIE_CONTRATO_APOSTILAMENTO => self::$DS_ESPECIE_CONTRATO_APOSTILAMENTO,
        				self::$CD_ESPECIE_CONTRATO_TERMOADITIVO => self::$DS_ESPECIE_CONTRATO_TERMOADITIVO,
						self::$CD_ESPECIE_CONTRATO_ORDEM_PARALISACAO => self::$DS_ESPECIE_CONTRATO_ORDEM_PARALISACAO,
        				self::$CD_ESPECIE_CONTRATO_TERMOAJUSTE => self::$DS_ESPECIE_CONTRATO_TERMOAJUSTE,
        				//self::$CD_ESPECIE_CONTRATO_CESSAO_USO => "Termo de Cessão de Uso",
        				self::$CD_ESPECIE_CONTRATO_RERRATIFICACAO => self::$DS_ESPECIE_CONTRATO_RERRATIFICACAO,
        				//self::$CD_ESPECIE_CONTRATO_CONVALIDACAO => self::$DS_ESPECIE_CONTRATO_CONVALIDACAO,
        				self::$CD_ESPECIE_CONTRATO_RESCISAO_AMIGAVEL => self::$DS_ESPECIE_CONTRATO_RESCISAO_AMIGAVEL,
        				self::$CD_ESPECIE_CONTRATO_RESCISAO_UNILATERAL => self::$DS_ESPECIE_CONTRATO_RESCISAO_UNILATERAL,
        				self::$CD_ESPECIE_CONTRATO_RESCISAO_ENCERRAMENTO => self::$DS_ESPECIE_CONTRATO_RESCISAO_ENCERRAMENTO,
						self::$CD_ESPECIE_CONTRATO_TERMOQUITACAO => self::$DS_ESPECIE_CONTRATO_TERMOQUITACAO,
				);
	}	
    
	static function getColecaoLicon(){
		return array(
				self::$CD_ESPECIE_CONTRATO_MATER => self::$DS_ESPECIE_CONTRATO_MATER,
				self::$CD_ESPECIE_CONTRATO_TERMOADITIVO => self::$DS_ESPECIE_CONTRATO_TERMOADITIVO,
		);
	}
	
	/**
	 * traz a colecao dos termos permitidos na consulta de contrato consolidacao
	 * @return string[]
	 */
	static function getColecaoFiltroContratoConsolidacao(){
		return static::getColecaoTermosQuePodemAlterarVigencia();
	}	
	
	/**
	 * colecao de termos que exigem publicacao
	 * @return string[]
	 */
	static function getColecaoTermosPublicacao(vocontrato $votermo){   
	    return static::getColecaoTermosQuePodemAlterarVigenciaEValor(true, $votermo); 
	}
	
	static function getColecaoImportacaoPlanilha(){
		//cooperacao e convalidacao serao considerados como MATER
		//deixa na ultima posicao as especies que podem se repetir
		// A ORDEM EH IMPORTANTE, pq o item seguinte so sera selecionado se o anterior nao contiver nenhuma palavra em comum
		return array(
        		self::$CD_ESPECIE_CONTRATO_RERRATIFICACAO => "Rerratificação*Rerratificacao",
				self::$CD_ESPECIE_CONTRATO_TERMOAJUSTE => "Ajuste*conta",
        		self::$CD_ESPECIE_CONTRATO_TERMOADITIVO => "T.A*TA*T.A.*aditivo",        		
        		//self::$CD_ESPECIE_CONTRATO_CESSAO_USO => "Cessão*cessao",
				self::$CD_ESPECIE_CONTRATO_RESCISAO_UNILATERAL => "Unilateral",
				self::$CD_ESPECIE_CONTRATO_RESCISAO_ENCERRAMENTO => "Encerramento",
        		self::$CD_ESPECIE_CONTRATO_RESCISAO_AMIGAVEL => "Rescisão*Amigável*Amigavel",      
        		//self::$CD_ESPECIE_CONTRATO_MATER => "Mater*Convênio*Cooperação*Convalidação",
				self::$CD_ESPECIE_CONTRATO_MATER => "Mater*Convênio*Cooperação*Convalidação*Cessão*cessao",
        		self::$CD_ESPECIE_CONTRATO_APOSTILAMENTO => "Apostilamento*Apostuilamento*Apostilamneto"
				);
	}
	
	static function getColecaoTermosQuePodemAlterarVigenciaEValor($comMater=true, vocontrato $votermo=null){
	    $comapostilamento = true;
	    if($votermo != null){
	        $incarac = $votermo->inCaracteristicas;
	        $comapostilamento = existePeloMenosUmItemNoArrayOuString(array_keys(dominioCaracteristicasContrato::getColecaoAlteraValorContrato()), $incarac);	        
	    }
	    $retorno = array();
	    if($comapostilamento){
	        $retorno = array(
	                self::$CD_ESPECIE_CONTRATO_APOSTILAMENTO,
	        );	        
	    }
	
	    $retorno1 = array_merge(self::getColecaoTermosQuePodemAlterarVigencia($comMater, $incarac), $retorno);
		
		return $retorno1;
	}
	
	static function getColecaoTermosEncerramento(){
		$retorno = array(
				self::$CD_ESPECIE_CONTRATO_RESCISAO_AMIGAVEL,
				self::$CD_ESPECIE_CONTRATO_RESCISAO_ENCERRAMENTO,
				self::$CD_ESPECIE_CONTRATO_RESCISAO_UNILATERAL,
		);
		
		return $retorno;
	}
	
	/**
	 * as caracteristicas do termo sao enviadas para detectar se o apostilamento eh de prorrogacao
	 * @param boolean $comMater
	 * @param string|array $caracContrato
	 * @return array|string
	 */
	static function getColecaoTermosQuePodemAlterarVigencia($comMater=true, $caracContrato=null){
	    if(isAtributoValido($caracContrato)){
	        $isprorrog = existeItemNoArrayOuString(dominioCaracteristicasContrato::$CD_TIPO_PRORROGACAO, $caracContrato);
	    }
		$retorno = static::getColecaoTermosEncerramento();
		$retorno[] = self::$CD_ESPECIE_CONTRATO_RERRATIFICACAO;
		
		$retorno1 = array_merge(self::getColecaoTermosProrrogacao($isprorrog), $retorno);
		
		if($comMater){
			$retorno1[] = self::$CD_ESPECIE_CONTRATO_MATER;
		}
		
		return $retorno1;
	}
	
	/**
	 * analisar impacto da inclusao do parametro de considerar tb o AP como termo q altera vigencia para somente aqueles de prorrog
	 * @param boolean $comapostProrrog
	 * @return string[]
	 */
	static function getColecaoTermosProrrogacao($comapostProrrog=true){		
		$retorno = array(
		        self::$CD_ESPECIE_CONTRATO_TERMOADITIVO,
		        self::$CD_ESPECIE_CONTRATO_ORDEM_PARALISACAO,
		);
		
		if($comapostProrrog){
		    $retorno[] = self::$CD_ESPECIE_CONTRATO_APOSTILAMENTO;
		}
		return $retorno;
	}
	
	static function getColecaoTermosLICON(){
		//considerando que o LICON trata das contratacoes pro TCE, se o contrato encerrou antes, melhor pra eles
		//entao vamos considerar sempre o pior caso, e retirar o cadastro das recisoes, tendo em vista que elas recebem numeracao
		//diferente de termos aditivos, e nao teria como numera-los no LICON
		/*return array(
				self::$CD_ESPECIE_CONTRATO_MATER,
				self::$CD_ESPECIE_CONTRATO_TERMOADITIVO,
		);*/
		return array_keys(static::getColecaoLicon());
	}
	
	static function getColecaoTermosNaoNumeradosPublicacao(){
		return array(
				self::$CD_ESPECIE_CONTRATO_MATER,
				self::$CD_ESPECIE_CONTRATO_RESCISAO_AMIGAVEL,
				self::$CD_ESPECIE_CONTRATO_RESCISAO_UNILATERAL,
				self::$CD_ESPECIE_CONTRATO_RESCISAO_ENCERRAMENTO,
		);
	}
	
	static function getColecaoTermosValorSemVinculacaoTermoAnterior(){
		return array(
				self::$CD_ESPECIE_CONTRATO_MATER,
				self::$CD_ESPECIE_CONTRATO_RERRATIFICACAO,
		);
	}
	
	static function getColecaoTermosPermitemRetroativo(){		
		$retorno = static::getColecaoTermosEncerramento();		
		$retorno[] = self::$CD_ESPECIE_CONTRATO_RERRATIFICACAO; 
		$retorno[] = self::$CD_ESPECIE_CONTRATO_TERMOAJUSTE;
		
		return $retorno;
	}
	
	static function getColecaoTermosAditivosDistribuicao(){
		$retorno = static::getColecaoTermosEncerramento();
		$retorno[] = self::$CD_ESPECIE_CONTRATO_RERRATIFICACAO;
		$retorno[] = self::$CD_ESPECIE_CONTRATO_TERMOADITIVO;
		$retorno[] = self::$CD_ESPECIE_CONTRATO_TERMOQUITACAO;
	
		return $retorno;
	}
	
	static function getColecaoTermosApostilamentos(){
	    $retorno[] = self::$CD_ESPECIE_CONTRATO_APOSTILAMENTO;
	    //$retorno[] = self::$CD_ESPECIE_CONTRATO_TERMOQUITACAO;	    
	    return $retorno;
	}
	
	static function getColecaoTermosForaVigenciaConsolidacao(){
	    $retorno[] = self::$CD_ESPECIE_CONTRATO_TERMOAJUSTE;
	    $retorno[] = self::$CD_ESPECIE_CONTRATO_TERMOQUITACAO;
	    return $retorno;
	}
	
}

?>