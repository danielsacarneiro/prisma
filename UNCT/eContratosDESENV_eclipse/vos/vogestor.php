<?php
include_once(caminho_lib."voentidade.php");
include_once(caminho_funcoes."gestor/biblioteca_htmlGestor.php");
include_once(caminho_funcoes."gestor/dominioCaracteristicasGestor.php");

  Class vogestor extends voentidade{
  		static $CD_ORGAO_SEFAZ = 79;
  		static $CD_ORGAO_SAD = 55;
        //var $nmTable = "contrato_import";
		//para teste                
		static $nmAtrCd  = "gt_cd";
		static $nmAtrNumDoc  = "gt_numdoc";
		static $nmAtrCdPai  = "gt_cdpai";
		static $nmAtrSigla = "gt_sigla";
		static $nmAtrDescricao= "gt_descricao";
		static $nmAtrInCaracteristicas = "gt_in_caracteristicas";
		static $nmAtrTelefone = "gt_telefone";
		static $nmAtrEmail = "gt_email";

		var $cd  = "";
		var $numdoc = "";
		var $cdPai  = "";
		var $sigla = "";
		var $descricao= "";		
		var $telefone = "";
		var $email = "";
		var $inCaracteristicas = "";

// ...............................................................
// FunÃ§Ãµes ( Propriedades e mÃ©todos da classe )

   function __construct() {
       parent::__construct();
       $this->temTabHistorico = false;
              
       $arrayAtribInclusaoDBDefault = array (
       		self::$nmAtrDhInclusao,
       		self::$nmAtrDhUltAlteracao
       );
       $this->setaAtributosRemocaoEInclusaoDBDefault($arrayAtribRemover, $arrayAtribInclusaoDBDefault);        
   }
   
   public static function getTituloJSP(){
       /*$nmpagina = $this->getNmPaginaEntidade();
       $msg .= "<br>$isEntidade " . getLinkPesquisaVO($this, $nmpagina);*/
       
   	return  "ORGÃOS GESTORES/Unidades Administrativas";
   }
    
    public static function getNmTabela(){
        return  "gestor";
    }  
    
    public static function getNmClassProcesso(){
        return  "dbgestor";
    }  

    function getValoresWhereSQLChave($isHistorico){
        $nmTabela = $this->getNmTabelaEntidade($isHistorico);        
		$query = $nmTabela . "." . vogestor::$nmAtrCd . "=" . $this->cd;
		//$query.= " AND ". $nmTabela . "." . vogestor::$nmAtrCd . "=" . $this->cd;
        if($isHistorico)
            $query.= " AND ". $nmTabela . "." . vogestor::$nmAtrSqHist . "=" . $this->sqHist;
        
        return $query;        
    }  
    
    function getAtributosFilho(){
    	$array1 = static::getAtributosChavePrimaria();    
    	$array2 = array(    			
    	        vogestor::$nmAtrNumDoc,
    	        vogestor::$nmAtrCdPai,
    			vogestor::$nmAtrSigla,
    			vogestor::$nmAtrDescricao,
    			vogestor::$nmAtrInCaracteristicas,
    			vogestor::$nmAtrTelefone,
    	        vogestor::$nmAtrEmail,
    	);    
    	$retorno = array_merge($array1, $array2);
    	return $retorno;
    }
    
    function getAtributosChavePrimaria(){
    	$retorno = array(
    			self::$nmAtrCd,
    	);
    
    	return $retorno;
    }
    
    function getChavePrimariaVOExplode($array){
        $this->cd = $array[0];
    }    
        
	function getDadosRegistroBanco($registrobanco){
        //as colunas default de voentidade sao incluidas pelo metodo getDadosBanco do voentidade
		$this->cd = $registrobanco[vogestor::$nmAtrCd];
		$this->numdoc = $registrobanco[vogestor::$nmAtrNumDoc];
		$this->cdPai = $registrobanco[vogestor::$nmAtrCdPai];
		$this->sigla = $registrobanco[vogestor::$nmAtrSigla];
		$this->descricao = $registrobanco[vogestor::$nmAtrDescricao];
		$this->inCaracteristicas = $registrobanco[vogestor::$nmAtrInCaracteristicas];
		$this->telefone = $registrobanco[vogestor::$nmAtrTelefone];
		$this->email = $registrobanco[vogestor::$nmAtrEmail];
	}   
	
	function getDadosFormulario(){
		$this->cd = @$_POST[vogestor::$nmAtrCd];
		$this->numdoc = @$_POST[vogestor::$nmAtrNumDoc];
		if(isAtributoValido($this->numdoc)){
		    $this->numdoc = documentoPessoa::getNumeroDocSemMascara($this->numdoc);
		}
		
		$this->cdPai = @$_POST[vogestor::$nmAtrCdPai];
		if(!isAtributoValido($this->cdPai)){
		    $this->cdPai = constantes::$CD_OPCAO_NENHUM_INTEIRO;		    
		}
		
		$this->sigla = @$_POST[vogestor::$nmAtrSigla];
		$this->descricao = @$_POST[vogestor::$nmAtrDescricao];
		$this->inCaracteristicas = @$_POST[vogestor::$nmAtrInCaracteristicas];
		if(is_array($this->inCaracteristicas)){
			$this->inCaracteristicas = static::getArrayComoStringCampoSeparador($this->inCaracteristicas);
		}		
		
		$this->telefone = @$_POST[vogestor::$nmAtrTelefone];
		$this->email = @$_POST[vogestor::$nmAtrEmail];

        $this->dhUltAlteracao = @$_POST[vogestor::$nmAtrDhUltAlteracao];
        $this->sqHist = @$_POST[vogestor::$nmAtrSqHist];
        //usuario de ultima manutencao sempre sera o id_user
        $this->cdUsuarioUltAlteracao = id_user;
	}
	
	function getValorChaveHTML(){
		$isLicitante = existeItemNoArrayOuString(dominioCaracteristicasGestor::$CD_ORGAO_LICITANTE, $this->inCaracteristicas); 
		$inLicitante = constantes::$CD_SIM;
		if(!$isLicitante){
			$inLicitante = constantes::$CD_NAO;
		}
		$chave = $this->cd
			. "*"
			. $this->descricao
			. "*"
			. $inLicitante
			. "*"
			. $this->sigla
			. "*"
			. $this->numdoc			        
			;
	
		return $chave;
	}
	
	function getValorChavePrimaria(){
		return $this->cd;
	}	
                
	function toString(){		
		$retorno.= $this->cd . ",";
		$retorno.= $this->sigla . ",";
        $retorno.= $this->descricao . ",";		
		return $retorno;		
	}
	
	static function getDescricaoSigla($dsorgao){
		$array = explode("-", $dsorgao);
		$retorno = trim($array[0]);		
		return $retorno  ;
	}
	
	/**
	 * 
	 * @param filtroManterGestor $filtro
	 * @return boolean
	 */
	function getArrayAtributosFiltroListar($filtro){
	    $chave = getAtributoHTMLGETouPOST("chave");
	    if(isAtributoValido($chave)){
	        $vo = new vogestor();
	        $vo->getVOExplodeChave();
	        
	        //$filtro = new filtroManterContratoInfo();
	        $filtro->cd = $vo->cd;
	    }
	    //var_dump($vosessao);
	    return isAtributoValido($filtro->cd);
	}
}

Class voorgao extends vogestor{
}
?>