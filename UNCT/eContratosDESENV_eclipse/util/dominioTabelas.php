<?php
include_once(caminho_util. "dominio.class.php");

Class dominioTabelas extends dominio{ 
	static $IS_CONEXAO_SEI_ATIVA = true;
	static $IS_SERVIDOR_SEI_TREIN = false;
	
	static $IS_SERVIDOR_PNCP_TREIN = true;
	static $IS_SERVIDOR_REMESA_TCE_TREIN = false;
	static $IS_VALIDACAO_CERTIFICADO_PNCP_ATIVO = false;
	
	static $IN_DOC_GERADO = 1;
	static $IN_DOC_EXTERNO = 2;	
	
	
	//ID TAREFAS
	STATIC $ID_TAREFA_LANCAR_ANDAMENTO = 65;
	
	//TIPOS DE PROCEDIMENTO
	STATIC $TP_PROCEDIMENTO_GESTAO_CONTRATOS_OUTROS = 100000506;
	
	//ASSUNTOS
	STATIC $CD_ASSUNTO_CONTRATOS = "004";	
	
	/**
	 * TP CONFERENCIA
	 * @var integer
	 */
	static $TP_CONFERENCIA_ORIGINAL = 1;
	static $TP_CONFERENCIA_AUTENT_ADM = 3;
	
	/**
	 * SERIES - TPDOCUMENTOS
	 * @var integer
	 */
	static $CD_SERIE_ANEXO_EXTERNO = 1;
	static $CD_SERIE_ANEXO_INTERNO = 2;
	static $CD_SERIE_PUBLICACAO = 3;
	
	/**
	 * BLOCOS
	 * @var integer
	 */
	static $CD_BLOCO_SEI_ECONTI = 1733098;
	
	/**
	 * UNIDADES
	 * @var integer
	 */
	static $CD_UNID_GEAC = 1;
	static $CD_UNID_GEAC_APOST = 2;
	static $CD_UNID_DILC = 3;
	static $CD_UNID_DILC_SEC = 4;
	static $CD_UNID_GCOMP = 5;
	static $CD_UNID_ATJ = 6;
	static $CD_UNID_AUTORIDADE_ASSINANTE_SEFAZ = 7;
	
	
	private static function getColecaoCdUnidadeGEAC($trazersomenteApost=false){
	    $colecao = static::getColecaoUnidades();
	    if(!$trazersomenteApost){
	        $retorno[] = $colecao[STATIC::$CD_UNID_GEAC];
	    }	    
	    $retorno[] = $colecao[STATIC::$CD_UNID_GEAC_APOST];
	    return $retorno;
	}
	
	private static function getColecaoCdUnidadeDILC(){
	    $colecao = static::getColecaoUnidades();
	    $retorno[] = $colecao[STATIC::$CD_UNID_DILC];	    
	    $retorno[] = $colecao[STATIC::$CD_UNID_DILC_SEC];
	    return $retorno;
	}
	
	static function isUnidadeSetor($idunidade, $unidadeseetor){
	    if(!is_array($unidadeseetor)){
	        $unidadeseetor = array($unidadeseetor);
	    }
	    
	    if(!is_array($idunidade)){
	        $idunidade = array($idunidade);
	    }
	    
	    foreach ($idunidade as $unid){
	        $retorno = in_array($unid, $unidadeseetor);
	        if($retorno){
	            break;
	        }
	    }
	    
	    return $retorno;	    
	}
	
	static function isUnidadeGEACApost($idunidade){
	    return in_array($idunidade, dominioTabelas::getColecaoCdUnidadeGEAC(true));	    
	}
	
	static function isUnidadeGEAC($idunidade){
	    return in_array($idunidade, dominioTabelas::getColecaoCdUnidadeGEAC());
	}
	
	static function isUnidadeDILC($idunidade){
	    return static::isUnidadeSetor($idunidade, dominioTabelas::getColecaoCdUnidadeDILC());
	}
	
	static function getColecaoNmSetorSEI(){
	    return array(
	            static::$CD_UNID_GEAC => "GEAC", 
	            static::$CD_UNID_GEAC_APOST => "GEAC-APOSTILAMENTO",
	    );
	}
	
	static function getColecaoMapeamentoUnidadeSetor(){
		$retorno[dominioSetor::$CD_SETOR_GEAC] = array(STATIC::$CD_UNID_GEAC, STATIC::$CD_UNID_GEAC_APOST);
		$retorno[dominioSetor::$CD_SETOR_DILC] = array(STATIC::$CD_UNID_DILC, STATIC::$CD_UNID_DILC_SEC);
		$retorno[dominioSetor::$CD_SETOR_GCOMP] = STATIC::$CD_UNID_GCOMP;
		
		
		/*$todos = array_values($retorno);
		$retorno[dominioSetor::$CD_SETOR_SUAD] = $todos;*/
		
		return $retorno;
	}
	
	
	// ...............................................................
	// Construtor
	function __construct () {
		$this->colecao = self::getColecao();
	}

	static function getColecao(){
		return static::getColecaoUnidades();
	}

	static function getDsAmbienteSEI(){
		if(static::$IS_SERVIDOR_SEI_TREIN){
			$retorno = "TREINAMENTO";
		}else{
			$retorno = "PRODUCAO";
		}
		return $retorno;
	}
	
	static function getColecaoUnidades(){
		if(static::$IS_SERVIDOR_SEI_TREIN){
			$retorno = static::getColecaoCdUnidadesTreinamento();
		}else{
			$retorno = static::getColecaoCdUnidadesProducao();
		}		
		return $retorno;
	}
		
	static function getIDUnidadeSEIColecaoPorSetor($cdsetor){
		$cdunidade = static::getColecaoMapeamentoUnidadeSetor()[$cdsetor];
				
		if(!is_array($cdunidade)){
			$array = array($cdunidade);
		}else{
			$array = $cdunidade;
		}
	
		foreach ($array as $unid){
			$retorno[] = static::getIDUnidadeSEI($unid);
		}	
		
		return $retorno;
	}
	
	static function getIDUnidadeSEI($cdunidade){
		return dominioTabelas::getColecaoUnidades()[$cdunidade];
	}
	
	static function getColecaoCdUnidadesTreinamento(){		
		$retorno[STATIC::$CD_UNID_GEAC] = "110011582";
		$retorno[STATIC::$CD_UNID_GEAC_APOST] = "";
		$retorno[STATIC::$CD_UNID_DILC] = "";
		$retorno[STATIC::$CD_UNID_DILC_SEC] = "";
			
		return $retorno;
	}
	
	static function getColecaoCdUnidadesProducao(){
		$retorno[STATIC::$CD_UNID_GEAC] = "110007702";		
		$retorno[STATIC::$CD_UNID_GEAC_APOST] = "110018724";
		$retorno[STATIC::$CD_UNID_DILC] = "110007648";
		$retorno[STATIC::$CD_UNID_DILC_SEC] = "110018680";	
		$retorno[STATIC::$CD_UNID_GCOMP] = "110014839";		
		$retorno[STATIC::$CD_UNID_AUTORIDADE_ASSINANTE_SEFAZ] = "110007642";
		//$retorno[STATIC::$CD_UNID_ATJ] = "110014839";
		//tambem usa o identificador do setor do usuario
		//$retorno[dominioSetor::$CD_SETOR_GEAC] = "110007702";
		//$retorno[dominioSetor::$CD_SETOR_GCOMP] = "110014839";
		return $retorno;
	}
	
	static function getColecaoCdDocumentoSeries(){
		$retorno[STATIC::$CD_SERIE_ANEXO_EXTERNO] = "263";
		$retorno[STATIC::$CD_SERIE_ANEXO_INTERNO] = "705";
		$retorno[STATIC::$CD_SERIE_PUBLICACAO] = "328";
		
		if(static::$IS_SERVIDOR_SEI_TREIN){
			//para o caso de haver diferenca nos valores
			//$retorno[STATIC::$CD_SERIE_PUBLICACAO] = "328";
		}
					
		return $retorno;
	}
	
	static function getColecaoUnidadesPorUsuarioRelacionadas(){
		$retorno[STATIC::$CD_UNID_GEAC] = array(STATIC::$CD_UNID_GEAC_APOST);
		return $retorno;
	}
	
	static function getColecaoTpConferenciaDocumento(){
		$retorno[STATIC::$TP_CONFERENCIA_ORIGINAL] = 1;
		if(static::$IS_SERVIDOR_SEI_TREIN){
			//$retorno[STATIC::$TP_CONFERENCIA_ORIGINAL] = 1;
		}else{
			$retorno[STATIC::$TP_CONFERENCIA_AUTENT_ADM] = 3;
		}
			
		return $retorno;
	}	
	
	static function isServicoSEIDisponivel(){
		return STATIC::$IS_CONEXAO_SEI_ATIVA && (isUsuarioAdmin() || !static::$IS_SERVIDOR_SEI_TREIN);
	} 

}
?>