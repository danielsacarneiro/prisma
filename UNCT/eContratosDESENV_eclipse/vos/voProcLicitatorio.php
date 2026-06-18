<?php
include_once (caminho_lib . "voentidade.php");
//include_once ("dbProcLicitatorio.php");
include_once (caminho_util . "bibliotecaFuncoesPrincipal.php");
include_once (caminho_util . "dominioSetor.php");
include_once (caminho_funcoes . "proc_licitatorio/dominioModalidadeProcLicitatorio.php");
include_once (caminho_funcoes . "proc_licitatorio/dominioTipoProcLicitatorio.php");
include_once (caminho_funcoes . "proc_licitatorio/dominioSituacaoPL.php");
include_once (caminho_funcoes . "proc_licitatorio/dominioComissaoProcLicitatorio.php");
include_once (caminho_funcoes . "proc_licitatorio/dominioCaracteristicasPL.php");
include_once (caminho_funcoes . "proc_licitatorio/dominioLeiRegramentoPL.php");
include_once (caminho_funcoes . "proc_licitatorio/dominioDispensaLicitacao.php");
include_once (caminho_funcoes . "proc_licitatorio/dominioInstrumentoConvocatorioPNCP.php");
include_once (caminho_funcoes . "proc_licitatorio/dominioModoDisputaPNCP.php");

include_once (caminho_funcoes . "proc_licitatorio/biblioteca_htmlProcLicitatorio.php");

class voProcLicitatorio extends voentidade {
	static $ID_REQ_DADOS_DOCUMENTO = "ID_REQ_DADOS_DOCUMENTO";
	static $CD_ORGAO_LICITANTE_SEFAZ = 79;
	
	static $ID_REQ_PROXIMO_SQ_PL = "ID_REQ_PROXIMO_SQ_PL";
	static $ID_REQ_DIV_NORMALIZAR_PL= "ID_REQ_DIV_NORMALIZAR_PL";
	
	static $NmColNomePregoeiro = "NmColNomePregoeiro";
	
	static $nmAtrCd = "pl_cd";
	static $nmAtrAno = "pl_ex";	

	static $nmAtrCdOrgaoResponsavel = "pl_orgao_responsavel";
	static $nmAtrCdModalidade = "pl_mod_cd";
	static $nmAtrCdDispensaArtigo = "pl_cddispensa_artigo";
	static $nmAtrNumModalidade = "pl_mod_num";
	static $nmAtrTipo = "pl_tp";
	static $nmAtrCdPregoeiro = "pl_cd_pregoeiro";
	static $nmAtrCdCPL = "pl_cd_cpl";	
	
	static $nmAtrDtAbertura = "pl_dt_abertura";
	static $nmAtrDhEncerramento = "pl_dh_encerramento";
	static $nmAtrDtPublicacao = "pl_dt_publicacao";
	static $nmAtrObjeto = "pl_objeto";
	static $nmAtrObservacao = "pl_observacao";
	static $nmAtrSituacao = "pl_si";
	static $nmAtrInCaracteristicas = "pl_in_caracteristicas";
	static $nmAtrDocsLicitantes = "pl_docs_licitantes";
	static $nmAtrValor = "pl_valor";
	
	static $nmAtrIdFundamentoLegal = "pl_idfundamentolegalPNCP";
	static $nmAtrIdModalidadePNCP = "pl_idmodalidadePNCP";
	static $nmAtrIdCriterioJulgamentoPNCP = "pl_idcriteriojulgamentoPNCP";
	
	
	var $cd = "";
	var $ano = "";
	var $cdDemanda = "";
	var $anoDemanda = "";
	
	var $cdOrgaoResponsavel = "";
	var $cdModalidade = "";
	var $cdDispensaArtigo = "";
	var $numModalidade = "";
	var $tipo = "";
	var $cdPregoeiro = "";
	var $cdCPL = "";
	
	var $idFundamentoLegal= ""; 
	var $idModalidadePNCP = "";
	var $idCriterioJulgamentoPNCP= "";
	
	var $dtAbertura = "";
	var $dhEncerramento = "";
	var $dtPublicacao = "";
	var $objeto = "";
	var $obs = "";
	var $situacao = "";	
	var $inCaracteristicas = "";
	var $docsLicitantes = "";

	var $valor = "";
	var $vosoliccompra = "";
	
	var $dsOrgaoResponsavel = "";
	public ?voDocumento $vodoc = null;
	
	// ...............................................................
	// Funcoes ( Propriedades e mÃ©todos da classe )
	function __construct() {
		parent::__construct ();
		$this->temTabHistorico = true;		
		// retira os atributos padrao que nao possui
		// remove tambem os que o banco deve incluir default
		$arrayAtribRemover = array (
				self::$nmAtrDhInclusao,
				self::$nmAtrDhUltAlteracao 
		);
		$this->removeAtributos ( $arrayAtribRemover );
	}
	public static function getTituloJSP() {
		return "PROCESSO LICITATÓRIO";
	}
	public static function getNmTabela() {
		return "proc_licitatorio";
	}
	public static function getNmClassProcesso() {
		return "dbProcLicitatorio";
	}
	function getValoresWhereSQLChave($isHistorico) {
		$nmTabela = $this->getNmTabelaEntidade ( $isHistorico );
		$query = $this->getValoresWhereSQLChaveLogicaSemSQ ( $isHistorico );
		$query .= " AND " . $nmTabela . "." . self::$nmAtrCd . "=" . $this->cd;
		
		if ($isHistorico)
			$query .= " AND " . $nmTabela . "." . self::$nmAtrSqHist . "=" . $this->sqHist;
		
		return $query;
	}
	function getValoresWhereSQLChaveLogicaSemSQ($isHistorico) {
		$nmTabela = $this->getNmTabelaEntidade ( $isHistorico );
		$query = $nmTabela . "." . self::$nmAtrAno . "=" . $this->ano;
		$query .= " AND " . $nmTabela . "." . self::$nmAtrCdModalidade . "=" . getVarComoString($this->cdModalidade);
		
		return $query;
	}
	function getAtributosFilho() {
		
		$array1 = static::getAtributosChavePrimaria();
		
		$array2 = array (
				self::$nmAtrCdOrgaoResponsavel,
				self::$nmAtrNumModalidade,
				self::$nmAtrTipo,
				self::$nmAtrCdPregoeiro,
		        
		        self::$nmAtrIdFundamentoLegal,
		        self::$nmAtrIdModalidadePNCP ,
		        self::$nmAtrIdCriterioJulgamentoPNCP,
		        
		        self::$nmAtrDtAbertura,
		        self::$nmAtrDhEncerramento,
				self::$nmAtrDtPublicacao,
				self::$nmAtrObjeto,
				self::$nmAtrObservacao,
				self::$nmAtrSituacao,
				self::$nmAtrInCaracteristicas,
				self::$nmAtrDocsLicitantes,
				self::$nmAtrValor,
				voSolicCompra::$nmAtrAno,
				voSolicCompra::$nmAtrCd,
		);
		
		$retorno = array_merge($array1, $array2);
				
		return $retorno;
	}
	
	static function getAtributosChavePrimaria() {
		$retorno = array (
				self::$nmAtrAno,
				self::$nmAtrCd,
				self::$nmAtrCdModalidade,
				self::$nmAtrCdCPL,
		);
		
		return $retorno;
	}
	
	function getDadosRegistroBanco($registrobanco) {		
		// as colunas default de voentidade sao incluidas pelo metodo getDadosBanco do voentidade
		$this->cd = $registrobanco [self::$nmAtrCd];
		$this->ano = $registrobanco [self::$nmAtrAno];
		$this->cdDemanda = $registrobanco [voDemanda::$nmAtrCd];
		$this->anoDemanda = $registrobanco [voDemanda::$nmAtrAno];
		
		$this->cdOrgaoResponsavel = $registrobanco [self::$nmAtrCdOrgaoResponsavel];
		$this->cdModalidade = $registrobanco [self::$nmAtrCdModalidade];
		$this->numModalidade = $registrobanco [self::$nmAtrNumModalidade];
		$this->tipo = $registrobanco [self::$nmAtrTipo];
		$this->cdPregoeiro = $registrobanco [self::$nmAtrCdPregoeiro];
		$this->cdCPL = $registrobanco [self::$nmAtrCdCPL];
		$this->idFundamentoLegal = $registrobanco [self::$nmAtrIdFundamentoLegal];
		$this->idModalidadePNCP  = $registrobanco [self::$nmAtrIdModalidadePNCP ];
		$this->idCriterioJulgamentoPNCP = $registrobanco [self::$nmAtrIdCriterioJulgamentoPNCP];
		
		//FALTA INCLUIR NO BANCO DO PL
		$this->cdDispensaArtigo = $registrobanco [self::$nmAtrCdDispensaArtigo];
		$this->dtAbertura = $registrobanco [self::$nmAtrDtAbertura];
		$this->dhEncerramento = $registrobanco [self::$nmAtrDhEncerramento];
		$this->dtPublicacao = $registrobanco [self::$nmAtrDtPublicacao];
		$this->objeto = $registrobanco [self::$nmAtrObjeto];
		$this->obs = $registrobanco [self::$nmAtrObservacao];
		$this->situacao = $registrobanco [self::$nmAtrSituacao];
		$this->inCaracteristicas = $registrobanco [self::$nmAtrInCaracteristicas];
		$this->docsLicitantes = $registrobanco [self::$nmAtrDocsLicitantes];
		$this->valor = $registrobanco [self::$nmAtrValor];
		
		$this->dsOrgaoResponsavel = $registrobanco [vogestor::$nmAtrSigla];
		
		$this->vosoliccompra = new voSolicCompra();
		$this->vosoliccompra->getDadosBanco($registrobanco);
		
		$this->vodoc = new voDocumento();
		$this->vodoc->getDadosRegistroBanco($registrobanco);
		
	}
	function getDadosFormulario() {
		$this->cd = @$_POST [self::$nmAtrCd];
		$this->ano = @$_POST [self::$nmAtrAno];		
		$this->cdOrgaoResponsavel = @$_POST [self::$nmAtrCdOrgaoResponsavel];
		//$this->cdOrgaoResponsavel = @$_POST [self::$nmAtrCdOrgaoResponsavel];
		$this->cdModalidade = @$_POST [self::$nmAtrCdModalidade];
		$this->numModalidade = @$_POST [self::$nmAtrNumModalidade];
		$this->tipo = @$_POST [self::$nmAtrTipo];
		$this->cdPregoeiro = @$_POST [self::$nmAtrCdPregoeiro];
		$this->cdCPL = @$_POST [self::$nmAtrCdCPL];
		$this->idFundamentoLegal = @$_POST [self::$nmAtrIdFundamentoLegal];
		$this->idModalidadePNCP  = @$_POST [self::$nmAtrIdModalidadePNCP ];
		$this->idCriterioJulgamentoPNCP = @$_POST [self::$nmAtrIdCriterioJulgamentoPNCP];
		
		$this->cdDispensaArtigo =  @$_POST [self::$nmAtrCdDispensaArtigo];
		$this->dtAbertura = @$_POST [self::$nmAtrDtAbertura];
		$this->dhEncerramento = @$_POST [self::$nmAtrDhEncerramento];
		$this->dtPublicacao = @$_POST [self::$nmAtrDtPublicacao];
		$this->objeto = @$_POST [self::$nmAtrObjeto];
		$this->obs = @$_POST [self::$nmAtrObservacao];
		$this->situacao = @$_POST [self::$nmAtrSituacao];
		$this->inCaracteristicas = @$_POST [self::$nmAtrInCaracteristicas];
		if(is_array($this->inCaracteristicas)){
			$this->inCaracteristicas = static::getArrayComoStringCampoSeparador($this->inCaracteristicas);
		}
		
		$this->docsLicitantes = @$_POST [self::$nmAtrDocsLicitantes];
		$this->valor = @$_POST[self::$nmAtrValor];
		
		$this->vosoliccompra = new voSolicCompra();
		$this->vosoliccompra->getDadosFormulario();
		
		//verifica se tem documento
		$this->vodoc = voDemandaTramitacao::getVODocFormulario(static::$ID_REQ_DADOS_DOCUMENTO);
				
		// completa com os dados da entidade
		$this->getDadosFormularioEntidade ();
	}

	function toString() {
		$retorno .= $this->ano;
		$retorno .= "," . $this->cd;
		$retorno .= "," . $this->cdModalidade;
		$retorno .= "," . $this->cdCPL;
		$retorno .= "," . $this->numModalidade;
		return $retorno;
	}
	function getValorChavePrimaria() {
	    return $this->ano . CAMPO_SEPARADOR . $this->cd . CAMPO_SEPARADOR . $this->cdModalidade . CAMPO_SEPARADOR . $this->sqHist . CAMPO_SEPARADOR . $this->cdCPL . CAMPO_SEPARADOR . $this->cdOrgaoResponsavel;
	}
	function getChavePrimariaVOExplode($array) {
		$this->ano = $array [0];
		$this->cd = $array [1];
		$this->cdModalidade = $array [2];
		$this->sqHist = $array [3];
		$this->cdCPL = $array [4];
		$this->cdOrgaoResponsavel = $array [5];
	}
	function getMensagemComplementarTelaSucesso() {
		$retorno = static::getTituloJSP() . " (Número - Ano): " . formatarCodigoAnoComplementoArgs ( $this->cd, $this->ano, TAMANHO_CODIGOS, null );
		$retorno .= " - ".dominioModalidadeProcLicitatorio::getDescricaoStatic($this->cdModalidade);
		$retorno .= ".".dominioComissaoProcLicitatorio::getDescricaoStatic($this->cdCPL);
		if ($this->sqHist != null) {
			$retorno .= "<br>Núm. Histórico: " . complementarCharAEsquerda ( $this->sqHist, "0", TAMANHO_CODIGOS );
		}
		return $retorno;
	}
	
	function isPLValido() {
	    $retorno = isAtributoValido($this->cd) && isAtributoValido($this->ano) && isAtributoValido($this->cdOrgaoResponsavel);
	    return $retorno;
	}
	
	/**
	 * 
	 * @param filtroManterProcLicitatorio $filtro
	 * @return boolean 
	 */
	function getArrayAtributosFiltroListar($filtro){
	    $chave = getAtributoHTMLGETouPOST("chave");
	    $vo = new voProcLicitatorio();
	    $vo->getVOExplodeChave();
	    //varDumpAdmin($vocontrato);
	    //$filtro = new filtroManterPessoa();
	    $filtro->cdProc = $vo->cd;
	    $filtro->anoProc = $vo->ano;
	    
	    //var_dump($vocontrato);
	    return $vo->isPLValido();
	}
}
?>