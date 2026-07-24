<?php
include_once(caminho_lib."voentidade.php");
include_once(caminho_vos."voDemanda.php");
include_once (caminho_funcoes . "demanda_tram/dominioCaracteristicasDemandaTram.php");
include_once("voDemandaContrato.php");

  Class voDemandaTramitacao extends voDemanda { 	
  	    
    static $ID_INPUT_DADOS = "idInputDados";
    static $CD_CAMPO_SEPARADOR_UNIDADES_SEI = "|";
  	static $MSG_INFO_DEMANDA_REGISTRADA_AUTO = "Tramitação registrada automaticamente!";
  	static $nmAtrInResponsabilidadePRT = "nmAtrInResponsabilidadePRT";
  	static $nmAtrFaseRegistroBanco = "nmAtrFaseRegistroBanco";
  	static $ID_REQ_InPassouFornecedor = "ID_REQ_InPassouFornecedor";
  	static $ID_REQ_DsUnidadesSEI = "ID_REQ_DsUnidadesSEI";  	
  	
  	static $nmAtrSq = "dtm_sq";
  	static $nmAtrTexto = "dtm_texto";
  	static $nmAtrInCaracteristicas =  "dtm_incaracteristicas";
  	
  	static $nmAtrCdSetorOrigem = "dtm_cd_setor_origem";
  	static $nmAtrCdSetorDestino = "dtm_cd_setor_destino";
  	static $nmAtrDtReferencia = "dtm_dtreferencia";
  	static $nmAtrIdUnidadeSEIEnvio = "dtm_XXXXX";
  	
  	static $ID_REQ_INFO_DOCAUTOMATICO = "ID_REQ_INFO_DOCAUTOMATICO";
  	   	    
  	var $sq = "";
  	var $cdSetorOrigem = "";
  	var $cdSetorDestino = "";
  	var $textoTram  = "";
  	//usado apenas para guardar o despacho exatamente como foi criado no econti, sem os acrescimos automaticos usuario batch
  	var $despachoSEI = "";
  	
  	var $infoDocAutomatico = "";
  	
  	var $voDoc = null;
  	public $isForcarEnvioEmailTram = false; 
  	 
// ...............................................................
// Funcoes ( Propriedades e mÃ©todos da classe )

   function __construct() {
       parent::__construct();
       $this->temTabHistorico = false;
       $class = self::getNmClassProcesso();
       $this->dbprocesso= new $class();
       $this->voDoc = new voDocumento();      
              
       //retira os atributos padrao que nao possui
       //remove tambem os que o banco deve incluir default
       /*$arrayAtribRemover = array(
       		self::$nmAtrDhInclusao,
       		self::$nmAtrDhUltAlteracao,
       		self::$nmAtrCdUsuarioUltAlteracao,
       );
       $this->removeAtributos($arrayAtribRemover);
       $this->varAtributosARemover = $arrayAtribRemover;*/
       
       $arrayAtribRemover = array (
        self::$nmAtrDhUltAlteracao,
        self::$nmAtrCdUsuarioUltAlteracao,
        );
       
       $arrayAtribInclusaoDBDefault = array (
       		self::$nmAtrDhInclusao,
       );
       $this->setaAtributosRemocaoEInclusaoDBDefault($arrayAtribRemover, $arrayAtribInclusaoDBDefault);
        
   }
   
   public static function getTituloJSP(){
		return  "DEMANDA TRAMITAÇÃO";
   }
    
    public static function getNmTabela(){
        return  "demanda_tram";
    }
    
    public static function getNmClassProcesso(){
        return  "dbDemandaTramitacao";
    }      
        
    function getValoresWhereSQLChave($isHistorico){    	
    	$nmTabela = self::getNmTabelaStatic($isHistorico);
    	$query = $this->getValoresWhereSQLChaveLogicaSemSQ($isHistorico);
    	$query .= " AND " . $nmTabela . "." . self::$nmAtrSq . "=" . $this->sq;		
        
        if($isHistorico)
            $query.= " AND ". $nmTabela . "." . self::$nmAtrSqHist . "=" . $this->sqHist;
        
        return $query;        
    }    
    
    function getValoresWhereSQLChaveLogicaSemSQ($isHistorico){
    	$nmTabela = self::getNmTabelaStatic($isHistorico);
    	$query =  $nmTabela . "." . self::$nmAtrAno . "=" . $this->ano;
    	$query .= " AND " . $nmTabela . "." . self::$nmAtrCd . "=" . $this->cd;    	 
        
    	return $query;
    }
    
    function getAtributosFilho(){
    	$retorno = array(
    			self::$nmAtrAno,
    			self::$nmAtrCd,
    			self::$nmAtrSq,
    			self::$nmAtrCdSetorOrigem,
    			self::$nmAtrCdSetorDestino,
    			self::$nmAtrTexto,
    			self::$nmAtrInCaracteristicas,
    			self::$nmAtrProtocolo,
    			self::$nmAtrDtReferencia
    			);
        
        return $retorno;    
    }
    
    function getAtributosChavePrimaria(){
    	$retorno = array(
    			self::$nmAtrAno,
    			self::$nmAtrCd,
    			self::$nmAtrSq
    	);
    
    	return $retorno;
    }
                
    function temTramitacaoParaIncluir(){
    	$retorno = $this->cdSetorDestino != null && $this->textoTram != null;
    	return $retorno;
    }
    
    function temDocParaIncluir(){
    	$retorno = $this->voDoc != null && $this->voDoc->sq != null;
    	return $retorno;
    }
    
    function getDadosRegistroBanco($registrobanco){
    	parent::getDadosRegistroBanco($registrobanco);
    	
        //as colunas default de voentidade sao incluidas pelo metodo getDadosBanco do voentidade
    	$this->sq = $registrobanco[self::$nmAtrSq];
    	$this->cd = $registrobanco[self::$nmAtrCd];
    	$this->ano  = $registrobanco[self::$nmAtrAno];
    	$this->cdSetorOrigem = $registrobanco[self::$nmAtrCdSetorOrigem];
    	$this->cdSetorDestino = $registrobanco[self::$nmAtrCdSetorDestino];
    	$this->textoTram  = $registrobanco[self::$nmAtrTexto];
    	
    	//ATENCAO AO ALTERAR, USADO PRA ENVIO AUTOMATICO DO SEI
    	$this->despachoSEI = $this->textoTram;
    	
    	$this->inCaracteristicas = $registrobanco[self::$nmAtrInCaracteristicas];
    	$this->prt = $registrobanco[self::$nmAtrProtocolo];
    	$this->prt = voDemandaTramitacao::getNumeroPRTComMascara($this->prt, false);
    	$this->dtReferencia = $registrobanco[self::$nmAtrDtReferencia];
    	
    	if($registrobanco[voDocumento::$nmAtrSq] != null){
    		$vodocumento = new voDocumento();
    		$vodocumento->getDadosRegistroBanco($registrobanco);
    		/*$vodocumento->sq = $registrobanco[voDocumento::$nmAtrSq];
    		$vodocumento->cdSetor = $registrobanco[voDocumento::$nmAtrCdSetor];
    		$vodocumento->ano = $registrobanco[voDocumento::$nmAtrAno];
    		$vodocumento->tp = $registrobanco[voDocumento::$nmAtrTp];
    		$vodocumento->link = $registrobanco[voDocumento::$nmAtrLink];*/
    	
    		$this->voDoc = $vodocumento;
    	}
    	 
	}  
	
	/**
	 * 
	 * @param string $idcampodados
	 * @return voDocumento
	 */
	static function getVODocFormulario($idcampodados=null){
	    if(!isAtributoValido($idcampodados)){
	        $idcampodados = voDocumento::getNmTabela();
	    }
		//verifica se tem documento
	    if(@$_POST[$idcampodados] != null){
	        $chaveDoc = @$_POST[$idcampodados];
			$vodocumento = new voDocumento();
			$vodocumento->getChavePrimariaVOExplodeParam($chaveDoc);
		}
		
		return $vodocumento;		
	}
	
	function getDadosFormulario(){
		parent::getDadosFormulario();
				
		$this->sq = @$_POST[self::$nmAtrSq];
		$this->cdSetorOrigem = @$_POST[self::$nmAtrCdSetorOrigem];
		
		if($this->cdSetorOrigem == null){
			//se for vazio, eh pq o setor origem eh da demanda-pai
			$this->cdSetorOrigem = $this->cdSetor;
		}
		
		//verifica se tem documento
		$this->voDoc = static::getVODocFormulario();
		
		$this->cdSetorDestino = @$_POST[self::$nmAtrCdSetorDestino];		
		$this->textoTram  = @$_POST[self::$nmAtrTexto];
		$this->despachoSEI = $this->textoTram ;
		
		$this->texto = @$_POST[parent::$nmAtrTexto];
		$this->inCaracteristicas = @$_POST [self::$nmAtrInCaracteristicas];
		$this->prt = @$_POST[self::$nmAtrProtocolo];
		$this->dtReferencia = @$_POST[self::$nmAtrDtReferencia];
		
		$this->infoDocAutomatico = @$_POST[self::$ID_REQ_INFO_DOCAUTOMATICO];
	}
	
	//para o caso da classe herdar de alguem
	/**
	 * 
	 * @param boolean $isConsultarBase
	 * @return voDemanda
	 */
	function getVOPaiChave($isConsultarBase=false){
		$voDemanda = new voDemanda();
		$voDemanda->ano = $this->ano;
		$voDemanda->cd = $this->cd;
		
		if($isConsultarBase){
			$dbprocesso = new dbDemanda();
			$voDemanda = $dbprocesso->consultarPorChaveTelaColecaoContrato($voDemanda, false);
		}
		
		$voDemanda->voUsuarioInfo = $this->voUsuarioInfo;
		
		return $voDemanda;
	}
	
	function getRegistroDemandaPaiChave(){
		$voDemanda = new voDemanda();
		$voDemanda->ano = $this->ano;
		$voDemanda->cd = $this->cd;
	
		$dbprocesso = new dbDemanda();	
		$colecao = $dbprocesso->consultarPorChaveTelaJoinContrato($voDemanda, false, false, true);
		if(!isColecaoVazia($colecao)){
			$retorno = $colecao[0];
		}	
		return $retorno;
	}
	
	/**
	 * lembrar sempre que acrescentar um atributo no voDemanda, acrescentar aqui
	 */
	function getVOPai($isConsultarBase=false){
	    $voDemanda = $this->getVOPaiChave($isConsultarBase);
	    
	    if(!$isConsultarBase){
	        //em fase experimental , a funcao abaixo serve para copiar os atributos da tramitacao para o vodemanda
	        //salvo aqueles que nao devem ser copiados
	        //isso evita ter que acrescentar sempre novos atributos do vodemanda na linha de codigo a seguir fora do if
	        //caso do atributo inDocumentos que esta comentado, mas a copia esta sendo realizada
	        $voDemanda->copiarAtributos($this);
	    }	     
		
		$voDemanda->cdSetor = $this->cdSetor;
		$voDemanda->cdSetorAtual = $this->cdSetor;
		$voDemanda->tipo  = $this->tipo;
		$voDemanda->situacao  = $this->situacao;		
		$voDemanda->texto  = $this->texto;
		$voDemanda->prioridade  = $this->prioridade;
		$voDemanda->dtReferencia  = $this->dtReferencia;
		$voDemanda->cdPessoaRespATJA  = $this->cdPessoaRespATJA;
		$voDemanda->cdPessoaRespUNCT  = $this->cdPessoaRespUNCT;
		$voDemanda->cdPessoaRespApoio = $this->cdPessoaRespApoio;
		$voDemanda->fase  = $this->fase;
		$voDemanda->inCaracteristicas  = $this->inCaracteristicas;
		$voDemanda->inMonitorar  = $this->inMonitorar;
		
		//$voDemanda->inDocumentos = $this->inDocumentos;
		
		$voDemanda->prt  = $this->prt;
		$voDemanda->voSolicCompra = $this->voSolicCompra;
		$voDemanda->voProcLicitatorio  = $this->voProcLicitatorio;
		$voDemanda->tpDemandaContrato = $this->tpDemandaContrato;
		$voDemanda->inTpDemandaReajusteComMontanteA = $this->inTpDemandaReajusteComMontanteA;
		$voDemanda->inLegado = $this->inLegado;
		
		$voDemanda->colecaoContrato = $this->colecaoContrato;
		
		
		$voDemanda->setUsuarioInfoAlteracaoRegistro($this->voUsuarioInfo);
	
	
		return $voDemanda;
	}
	                
	function getVODemandaTramDoc(){
		$voDemandaTramDoc = new voDemandaTramDoc();
		$voDemandaTramDoc->anoDemanda = $this->ano;
		$voDemandaTramDoc->cdDemanda = $this->cd;
		$voDemandaTramDoc->sqDemandaTram = $this->sq;
		
		$voDemandaTramDoc->anoDoc  = $this->voDoc->ano;
		$voDemandaTramDoc->cdSetorDoc  = $this->voDoc->cdSetor;
		$voDemandaTramDoc->tpDoc = $this->voDoc->tp;
		$voDemandaTramDoc->sqDoc = $this->voDoc->sq;	
			
		return $voDemandaTramDoc;
	}
	
	function toString($ishtml=false){
		$retorno.= $this->ano;
		$retorno.= "," . $this->cd;        
		$retorno.= "," . $this->sq;
		if($this->voDoc != null){
			$retorno.= "," . $this->voDoc->toString();
		}
		return $retorno;		
	}   
	
	function getValorChavePrimaria(){
		return $this->ano
				. CAMPO_SEPARADOR
				. $this->cd
				. CAMPO_SEPARADOR
				. $this->sq;				
	}
	
	/**
	 * funcao replicada aqui para nao pegar o getValorChaveHTML da classe pai
	 * {@inheritDoc}
	 * @see voDemanda::getValorChaveHTML()
	 */
	function getValorChaveHTML(){
		return $this->getValorChavePrimaria();
	}
	
		
	function getChavePrimariaVOExplode($array){
		$this->ano = $array[0];
		$this->cd = $array[1];
		$this->sq = $array[2];
	}
	

	
    function getMensagemComplementarTelaSucesso($registroBanco=null, $comSEIHTML=true, $cominfoDetalhamentoDemandaContrato=true, $comChaveDemanda=true){
		$retorno = parent::getMensagemComplementarTelaSucesso($registroBanco, $comSEIHTML);
		$voDemandaTramitacao = new voDemandaTramitacao();
		$voDemandaTramitacao->getDadosBanco($registroBanco);
		$sq = $voDemandaTramitacao->sq;
		//$vocontrato = $this->colecaoContrato[0];
		//var_dump($vocontrato);
		if(isAtributoValido($sq)){
			$retorno .= "|$sq";	
		}
		
		if ($this->sqHist != null) {
			$retorno .= "<br>Núm. Histórico: " . complementarCharAEsquerda ( $this->sqHist, "0", TAMANHO_CODIGOS );
		}
		return $retorno;
	}
	
	function getCdSetorAtual(){
		$retorno = $this->cdSetorAtual;
		if(!isAtributoValido($retorno)){
			$retorno = $this->cdSetorOrigem;
		}		
		return $retorno;
	}
	
	/**
	 * 
	 * @param voDemanda $vodemanda
	 */
	function copiarDadosDemanda($vodemanda, $comresponsaveis=true){
		//$vodemanda = new voDemanda();
		$this->ano = $vodemanda->ano;
		$this->cd = $vodemanda->cd;
		$this->prioridade = $vodemanda->prioridade;
		$this->prt = $vodemanda->prt;
		$this->tpDemandaContrato = $vodemanda->tpDemandaContrato;
		if($comresponsaveis){
		    $this->copiarResponsaveis($vodemanda);
		}		
		$this->setContrato($vodemanda->getContrato());		
	}
	
	function copiarResponsaveis($vodemanda){
	    //$vodemanda = new voDemanda();
	    $this->cdPessoaRespApoio = $vodemanda->cdPessoaRespApoio;
	    $this->cdPessoaRespATJA= $vodemanda->cdPessoaRespATJA;
	    $this->cdPessoaRespRevisor = $vodemanda->cdPessoaRespRevisor;
	    $this->cdPessoaRespRevisorATJ = $vodemanda->cdPessoaRespRevisorATJ;
	    $this->cdPessoaRespUNCT = $vodemanda->cdPessoaRespUNCT;
	}
	
	
}
?>