<?php
include_once (caminho_lib . "voentidade.php");
include_once ("dbDemanda.php");
include_once (caminho_util . "bibliotecaFuncoesPrincipal.php");
include_once (caminho_util . "bibliotecaSEI.php");
include_once (caminho_util . "dominioSetor.php");
include_once (caminho_funcoes . "demanda/dominioSituacaoDemanda.php");
include_once (caminho_funcoes . "demanda/dominioTipoDemanda.php");
include_once (caminho_funcoes . "demanda/dominioFaseDemanda.php");
include_once (caminho_funcoes . "demanda/dominioDocumentosDemanda.php");
include_once (caminho_funcoes . "demanda/dominioCaracteristicasDemanda.php");
include_once (caminho_funcoes . "demanda/dominioTipoDemandaContrato.php");
include_once (caminho_funcoes . "demanda/dominioPrioridadeDemanda.php");
include_once (caminho_funcoes . "demanda/dominioTipoReajuste.php");
include_once (caminho_funcoes . "demanda/biblioteca_htmlDemanda.php");
include_once ("voARP.php");
include_once ("voUsuarioInfo.php");
include_once ("voContratoEventoItem.php");

class voDemanda extends voentidade {
    static $NUM_MAXIMO_TRAMITACOES_TELA = 9;
	static $IN_HABILITAR_UPLOAD_SEI = true;
	static $ID_PAGINA_ENCAMINHAR_NOVO = "ID_PAGINA_ENCAMINHAR_NOVO";
	
	static $NM_FUNCAO_MONITORAR_SEI = "NM_FUNCAO_MONITORAR_SEI";
	static $NM_FUNCAO_RECEBER_SEI = "NM_FUNCAO_RECEBER_SEI";
	static $NM_FUNCAO_TRAMITAR_APOST = "NM_FUNCAO_TRAMITAR_APOST";
	static $NM_FUNCAO_INDICAR_PUBLICACAO = "NM_FUNCAO_INDICAR_PUBLICACAO";
	static $NM_FUNCAO_GERAR_PDF_PNCP = "NM_FUNCAO_GERAR_PDF_PNCP";
	
	static $ID_REQ_InNumeracaoTermo = "InNumeracaoTermo";
	
	static $ID_REQ_IdDemanda = "ID_REQ_IdDemanda";
	static $ID_REQ_ColecaoContrato = "ID_REQ_ColecaoContrato";
	static $ID_REQ_InExibirDemandasAConsolidar = "ID_REQ_InExibirDemandasAConsolidar";
	static $ID_REQ_InDemandasAConsolidar = "ID_REQ_InDemandasAConsolidar";
	static $ID_REQ_InConsultaDadosResponsavel = "ID_REQ_InConsultaDadosResponsavel"; 
	static $ID_REQ_InEnvioEmailApoio = "ID_REQ_InEnvioEmailApoio";
	
	static $NUM_PRAZO_MONITORAMENTO = 5;
	static $MSG_IN_MONITORAR = "Permite aviso por email.";
	static $CD_MONITORAR_POR_DATA = "CD_MONITORAR_POR_DATA";
	
	static $ID_REQ_TpProxUsuarioFila = "ID_REQ_TpProxUsuarioFila";
	static $ID_REQ_CdProxUsuarioFila = "ID_REQ_CdProxUsuarioFila";
	static $ID_REQ_NmProxUsuarioFila = "ID_REQ_NmProxUsuarioFila";
	static $ID_REQ_EmailProxUsuarioFila = "ID_REQ_EmailProxUsuarioFila";
	static $ID_REQ_ChaveDadosProxUsuarioFila = "ID_REQ_ChaveDadosProxUsuarioFila";
	
	static $ID_REQ_NmResponsavel = "ID_REQ_NmResponsavel";
	static $ID_REQ_NmRevisor = "ID_REQ_NmRevisor";
	static $ID_REQ_NmRevisorATJ = "ID_REQ_NmRevisorATJ";
	static $ID_REQ_NmApoio = "ID_REQ_NmApoio";
	
	static $ID_REQ_DIV_REAJUSTE_MONTANTE_A = "ID_REQ_DIV_REAJUSTE_MONTANTE_A";
	static $ID_REQ_InTemContrato  = "InTemContrato";	
	static $NM_DIV_SEI_EXISTENTE = "NM_DIV_SEI_EXISTENTE";
	static $NM_DIV_RESPONSAVEL = "NM_DIV_RESPONSAVEL";	
		
	static $nmAtrCd = "dem_cd";
	static $nmAtrAno = "dem_ex";
	static $nmAtrCdSetor = "dem_cd_setor";
	static $nmAtrCdSetorAtual = "NM_COL_SETOR_ATUAL";
	static $nmAtrTipo = "dem_tipo";	
	static $nmAtrTpDemandaContrato =  "dem_tp_contrato";
	static $nmAtrInTpDemandaReajusteComMontanteA = "dem_tp_temreajustemontanteA";
	static $nmAtrSituacao = "dem_situacao";
	static $nmAtrTexto = "dem_texto";
	static $nmAtrPrioridade = "dem_prioridade";
	static $nmAtrDtReferencia = "dem_dtreferencia";
	static $nmAtrInLegado = "dem_inlegado";
	static $nmAtrCdPessoaRespATJA = "dem_cdpessoaresp_atja";
	static $nmAtrCdPessoaRespUNCT = "dem_cdpessoaresp_unct";
	static $nmAtrCdPessoaRespRevisor = "dem_cdpessoa_revisor";
	static $nmAtrCdPessoaRespRevisorATJ = "dem_cdpessoa_revisor_atj";
	static $nmAtrCdPessoaRespApoio = "dem_cdpessoa_apoio";
	
	static $nmAtrFase =  "dem_fase";
	static $nmAtrInDocumentos =  "dem_in_docs";
	
	static $nmAtrInCaracteristicas =  "dem_incaracteristicas";
	static $nmAtrInMonitorar =  "dem_inmonitorar";

	static $nmAtrDtMonitoramento =  "dem_dtmonitoramento";
	//lembrar que o PRT foi migrado do demandatramitacao para ca
	static $nmAtrProtocolo = "dtm_prt";
	static $ID_REQ_PRTPrincipal = "ID_REQ_PRTPrincipal";
	
	private $voDemandaTramitacaoAux = null;
	
	var $cd = "";
	var $ano = "";
	var $cdSetor = "";
	var $cdSetorAtual = "";
	var $tipo = "";
	
	var $tpDemandaContrato = "";
	var $inTpDemandaReajusteComMontanteA = "";
	var $situacao = "";
	var $texto = "";
	var $textoTramitacaoComplementar = "";
	var $prioridade = "";
	var $dtReferencia = "";
	var $inLegado = "";
	
	var $cdPessoaRespATJA = "";
	var $cdPessoaRespUNCT = "";
	var $cdPessoaRespApoio = "";
	var $cdPessoaRespRevisor = "";
	var $cdPessoaRespRevisorATJ = "";
	
	var $fase = "";
	var $inDocumentos = "";
	var $inCaracteristicas = "";
	var $inMonitorar = "";
	var $dtMonitoramento = "";
	
	var $prt = "";
	var $dbprocesso = null;
	
	var $colecaoContrato = null;
	var $voProcLicitatorio = null;
	var $voSolicCompra = null;
	var $voPA = null;
	var $isResponsavelUNCTAlterado = null;
	var $isResponsavelRevisorAlterado = null;
	var $isResponsavelApoioAlterado = null;
	
	var $inEnvioEmailApoio;
	var $emailEnvioApoio; 
		
	// ...............................................................
	// Funcoes ( Propriedades e mÃ©todos da classe )
	function __construct($arrayChave = null) {
		parent::__construct ($arrayChave);
		$this->temTabHistorico = true;
		$this->dbprocesso = new dbDemanda();
		$this->colecaoContrato = array ();
		
		// retira os atributos padrao que nao possui
		// remove tambem os que o banco deve incluir default
		/*$arrayAtribRemover = array (
				self::$nmAtrDhInclusao,
				self::$nmAtrDhUltAlteracao 
		);
		$this->removeAtributos ( $arrayAtribRemover );
		$this->varAtributosARemover = $arrayAtribRemover;*/
				
		$arrayAtribInclusaoDBDefault = array (
				self::$nmAtrDhInclusao,
				self::$nmAtrDhUltAlteracao,		
		);
		$this->setaAtributosRemocaoEInclusaoDBDefault(null, $arrayAtribInclusaoDBDefault);		
	}
	public static function getNomeObjetoJSP(){
		return "Demanda";
	}
	public static function getTituloDemandaGestaoPorSetor() {
		return "DEMANDA GESTÃO POR SETOR";
	}
	public static function getTituloDemandaRendimentoJSP() {
		return "DEMANDA RENDIMENTO";
	}
	public static function getTituloDemandaMETASJSP() {
		return "METAS";
	}
	public static function getTituloDemandaUsuarioMesJSP() {
		return "DEMANDAS REALIZADAS - USUÁRIO POR MÊS";
	}
	public static function getTituloDemandaUsuarioJSP() {
		return "DEMANDA USUÁRIO";
	}
	public static function getTituloDemandaGestaoJSP() {
		return "DEMANDA GESTÃO";
	}
	public static function getTituloJSP() {
		return "DEMANDA";
	}
	public static function getNmTabela() {
		return "demanda";
	}
	public static function getNmClassProcesso() {
		return "dbDemanda";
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
		
		return $query;
	}
	function getAtributosFilho() {
	    $array1 = static::getAtributosChavePrimaria();	    
	    $array2 = array (
				self::$nmAtrTipo,
				self::$nmAtrTpDemandaContrato,
				self::$nmAtrInTpDemandaReajusteComMontanteA,
				self::$nmAtrCdSetor,
				self::$nmAtrSituacao,
				self::$nmAtrTexto,
				self::$nmAtrPrioridade,
				self::$nmAtrDtReferencia, 
				self::$nmAtrCdPessoaRespATJA,
				self::$nmAtrCdPessoaRespUNCT,
				self::$nmAtrCdPessoaRespApoio,
				self::$nmAtrCdPessoaRespRevisor,
				self::$nmAtrCdPessoaRespRevisorATJ,
				self::$nmAtrFase,
		        self::$nmAtrInDocumentos,
				self::$nmAtrInCaracteristicas,
				self::$nmAtrInMonitorar,
				self::$nmAtrDtMonitoramento,
				self::$nmAtrProtocolo,
				self::$nmAtrInLegado
		);
	    $retorno = array_merge($array1, $array2);
		
		return $retorno;
	}
	
	/**
	 * usada para chavear os atributos da entidade com os ID´s
	 * @deprecated usar  getHashAtributos
	 * @return string[]
	 */
	static function getAtributosPorID() {
	    $retorno = array (
	            self::$nmAtrAno => "ano",
	            self::$nmAtrCd => "cd",
	            self::$nmAtrTipo => "tipo",
	            self::$nmAtrTpDemandaContrato => "tpDemandaContrato",
	            self::$nmAtrInTpDemandaReajusteComMontanteA => "inTpDemandaReajusteComMontanteA",
	            self::$nmAtrCdSetor => "cdSetor",
	            self::$nmAtrSituacao => "situacao",
	            self::$nmAtrTexto => "texto",
	            self::$nmAtrPrioridade => "prioridade",
	            self::$nmAtrDtReferencia => "dtReferencia",
	            self::$nmAtrCdPessoaRespATJA => "cdPessoaRespATJA",
	            self::$nmAtrCdPessoaRespUNCT => "cdPessoaRespUNCT",
	            self::$nmAtrCdPessoaRespApoio => "cdPessoaRespApoio",
	            self::$nmAtrCdPessoaRespRevisor => "cdPessoaRespRevisor",
	            self::$nmAtrCdPessoaRespRevisorATJ => "cdPessoaRespRevisorATJ",
	            self::$nmAtrFase => "fase",
	            self::$nmAtrInDocumentos => "inDocumentos",
	            self::$nmAtrInCaracteristicas => "inCaracteristicas",
	            self::$nmAtrInMonitorar => "inMonitorar",
	            self::$nmAtrDtMonitoramento => "dtMonitoramento",
	            self::$nmAtrProtocolo => "prt",
	            self::$nmAtrInLegado => "inLegado",
	    );
	    
	    return $retorno;
	}
	
	/**
	 * FUNCAO QUE DETERMINA A CONFIGURACAO DOS ATRIBUTOS DO VO
	 * @return stdClassAtributoEntidade[] Lista de atributos
	 */
	protected static function getHashAtributos(){
	    $hashAtributos[static::$nmAtrCd] = new stdClassAtributoEntidade(static::$nmAtrCd, "cd", true, array(dominioTpDadosSQL::$CD_TP_DADO_NUMERO, constantes::$TAMANHO_CODIGOS));
	    $hashAtributos[static::$nmAtrAno] = new stdClassAtributoEntidade(static::$nmAtrAno, "ano", true, array(dominioTpDadosSQL::$CD_TP_DADO_NUMERO));
	    
	    $hashAtributos[static::$nmAtrTipo] = new stdClassAtributoEntidade(static::$nmAtrTipo, "tipo", false);
	    
	    /*$hashAtributos[] = new stdClassAtributoEntidade(static::$nmAtrTpDemandaContrato, "tpDemandaContrato", false);
	    $hashAtributos[] = new stdClassAtributoEntidade(static::$nmAtrInTpDemandaReajusteComMontanteA, "inTpDemandaReajusteComMontanteA", false);
	    $hashAtributos[] = new stdClassAtributoEntidade(static::$nmAtrCdSetor, "cdSetor", false);
	    $hashAtributos[] = new stdClassAtributoEntidade(static::$nmAtrSituacao, "situacao", false);
	    $hashAtributos[] = new stdClassAtributoEntidade(static::$nmAtrTexto, "texto", false);
	    $hashAtributos[] = new stdClassAtributoEntidade(static::$nmAtrPrioridade, "prioridade", false);
	    $hashAtributos[] = new stdClassAtributoEntidade(static::$nmAtrDtReferencia, "dtReferencia", false);
	    $hashAtributos[] = new stdClassAtributoEntidade(static::$nmAtrCdPessoaRespATJA, "cdPessoaRespATJA", false);
	    $hashAtributos[] = new stdClassAtributoEntidade(static::$nmAtrCdPessoaRespUNCT, "cdPessoaRespUNCT", false);
	    $hashAtributos[] = new stdClassAtributoEntidade(static::$nmAtrCdPessoaRespApoio, "cdPessoaRespApoio", false);
	    $hashAtributos[] = new stdClassAtributoEntidade(static::$nmAtrCdPessoaRespRevisor, "cdPessoaRespRevisor", false);
	    $hashAtributos[] = new stdClassAtributoEntidade(static::$nmAtrCdPessoaRespRevisorATJ, "cdPessoaRespRevisorATJ", false);
	    $hashAtributos[] = new stdClassAtributoEntidade(static::$nmAtrFase, "fase", false);
	    $hashAtributos[] = new stdClassAtributoEntidade(static::$nmAtrInDocumentos, "inDocumentos", false);
	    $hashAtributos[] = new stdClassAtributoEntidade(static::$nmAtrInCaracteristicas, "inCaracteristicas", false);
	    $hashAtributos[] = new stdClassAtributoEntidade(static::$nmAtrInMonitorar, "inMonitorar", false);
	    $hashAtributos[] = new stdClassAtributoEntidade(static::$nmAtrDtMonitoramento, "dtMonitoramento", false);
	    $hashAtributos[] = new stdClassAtributoEntidade(static::$nmAtrProtocolo, "prt", false);
	    $hashAtributos[] = new stdClassAtributoEntidade(static::$nmAtrInLegado, "inLegado", false);*/
	    
	    $hashAtributos[static::$nmAtrTpDemandaContrato] = new stdClassAtributoEntidade(static::$nmAtrTpDemandaContrato, "tpDemandaContrato", false);
	    $hashAtributos[static::$nmAtrInTpDemandaReajusteComMontanteA] = new stdClassAtributoEntidade(static::$nmAtrInTpDemandaReajusteComMontanteA, "inTpDemandaReajusteComMontanteA", false);
	    $hashAtributos[static::$nmAtrCdSetor] = new stdClassAtributoEntidade(static::$nmAtrCdSetor, "cdSetor", false);
	    $hashAtributos[static::$nmAtrSituacao] = new stdClassAtributoEntidade(static::$nmAtrSituacao, "situacao", false);
	    $hashAtributos[static::$nmAtrTexto] = new stdClassAtributoEntidade(static::$nmAtrTexto, "texto", false);
	    $hashAtributos[static::$nmAtrPrioridade] = new stdClassAtributoEntidade(static::$nmAtrPrioridade, "prioridade", false);
	    $hashAtributos[static::$nmAtrDtReferencia] = new stdClassAtributoEntidade(static::$nmAtrDtReferencia, "dtReferencia", false);
	    $hashAtributos[static::$nmAtrCdPessoaRespATJA] = new stdClassAtributoEntidade(static::$nmAtrCdPessoaRespATJA, "cdPessoaRespATJA", false);
	    $hashAtributos[static::$nmAtrCdPessoaRespUNCT] = new stdClassAtributoEntidade(static::$nmAtrCdPessoaRespUNCT, "cdPessoaRespUNCT", false);
	    $hashAtributos[static::$nmAtrCdPessoaRespApoio] = new stdClassAtributoEntidade(static::$nmAtrCdPessoaRespApoio, "cdPessoaRespApoio", false);
	    $hashAtributos[static::$nmAtrCdPessoaRespRevisor] = new stdClassAtributoEntidade(static::$nmAtrCdPessoaRespRevisor, "cdPessoaRespRevisor", false);
	    $hashAtributos[static::$nmAtrCdPessoaRespRevisorATJ] = new stdClassAtributoEntidade(static::$nmAtrCdPessoaRespRevisorATJ, "cdPessoaRespRevisorATJ", false);
	    $hashAtributos[static::$nmAtrFase] = new stdClassAtributoEntidade(static::$nmAtrFase, "fase", false);
	    $hashAtributos[static::$nmAtrInDocumentos] = new stdClassAtributoEntidade(static::$nmAtrInDocumentos, "inDocumentos", false);
	    $hashAtributos[static::$nmAtrInCaracteristicas] = new stdClassAtributoEntidade(static::$nmAtrInCaracteristicas, "inCaracteristicas", false);
	    $hashAtributos[static::$nmAtrInMonitorar] = new stdClassAtributoEntidade(static::$nmAtrInMonitorar, "inMonitorar", false);
	    $hashAtributos[static::$nmAtrDtMonitoramento] = new stdClassAtributoEntidade(static::$nmAtrDtMonitoramento, "dtMonitoramento", false);
	    $hashAtributos[static::$nmAtrProtocolo] = new stdClassAtributoEntidade(static::$nmAtrProtocolo, "prt", false);
	    $hashAtributos[static::$nmAtrInLegado] = new stdClassAtributoEntidade(static::$nmAtrInLegado, "inLegado", false);
	    
	    
	    return $hashAtributos;
	}
	
	
	function getAtributosChavePrimaria() {
		$retorno = array (
				self::$nmAtrAno,
				self::$nmAtrCd 
		);
		
		return $retorno;
	}
		
	function temContratoParaIncluir() {
		$retorno = $this->colecaoContrato != null && $this->colecaoContrato != "" && (count ( $this->colecaoContrato ) > 0);
		//var_dump($this->colecaoContrato);
		return $retorno;
	}
	
	function temProcLicitatorioParaIncluir() {
		$retorno = $this->tipo != dominioTipoDemanda::$CD_TIPO_DEMANDA_CONTRATO
		&& $this->voProcLicitatorio != null 
		&& $this->voProcLicitatorio->ano != null
		&& $this->voProcLicitatorio->cd != null
		&& $this->voProcLicitatorio->cdModalidade != null
		&& $this->voProcLicitatorio->cdCPL != null;
		return $retorno;
	}
	function temSolicCompraParaIncluir() {
		$retorno = $this->voSolicCompra != null && $this->voSolicCompra->cd != null;
		return $retorno;
	}
	/**
	 * function getVODemandaContrato(){
	 * $voDemanda = new voDemandaContrato();
	 * $voDemanda->anoDemanda = $this->ano;
	 * $voDemanda->cdDemanda = $this->cd;
	 * $voDemanda->voContrato = $this->voContrato;
	 *
	 * return $voDemanda;
	 * }
	 * 
	 * @param vocontrato $voContrato
	 * @return voDemandaContrato $voDemanda
	 */
	function getVODemandaContrato($voContrato) {
		$voDemanda = new voDemandaContrato ();
		$voDemanda->anoDemanda = $this->ano;
		$voDemanda->cdDemanda = $this->cd;
		
		$voDemanda->voContrato = $voContrato;
		return $voDemanda;
	}
	function getVODemandaProcLicitatorio($voProcLic) {
		//$voProcLic = new voProcLicitatorio();
		$voDemanda = new voDemandaPL();
		$voDemanda->anoDemanda = $this->ano;
		$voDemanda->cdDemanda = $this->cd;
		$voDemanda->anoProcLic = $voProcLic->ano;
		$voDemanda->cdProcLic = $voProcLic->cd;
		$voDemanda->cdModProcLic = $voProcLic->cdModalidade;
		$voDemanda->cdCPL = $voProcLic->cdCPL;
		return $voDemanda;
	}
	function getVODemandaSolicCompra($voSolicCompra) {		
		$voDemandaSolic = new voDemandaSolicCompra();
		$voDemandaSolic->anoDemanda = $this->ano;
		$voDemandaSolic->cdDemanda = $this->cd;
		$voDemandaSolic->anoSolicCompra = $voSolicCompra->ano;
		$voDemandaSolic->cdSolicCompra = $voSolicCompra->cd;
		$voDemandaSolic->ug = $voSolicCompra->ug;
		return $voDemandaSolic;
	}
	function getDadosRegistroBanco($registrobanco) {
		// as colunas default de voentidade sao incluidas pelo metodo getDadosBanco do voentidade
		$this->cd = $registrobanco [self::$nmAtrCd];
		$this->ano = $registrobanco [self::$nmAtrAno];
		$this->cdSetor = $registrobanco [self::$nmAtrCdSetor];
		$this->cdSetorAtual = $registrobanco [self::$nmAtrCdSetorAtual];
		$this->tipo = $registrobanco [self::$nmAtrTipo];
		
		$this->tpDemandaContrato = $registrobanco [self::$nmAtrTpDemandaContrato];
		$this->inTpDemandaReajusteComMontanteA = $registrobanco [self::$nmAtrInTpDemandaReajusteComMontanteA];
		$this->situacao = $registrobanco [self::$nmAtrSituacao];
		$this->texto = $registrobanco [self::$nmAtrTexto];
		$this->prioridade = $registrobanco [self::$nmAtrPrioridade];
		$this->dtReferencia = $registrobanco [self::$nmAtrDtReferencia];
		$this->cdPessoaRespATJA = $registrobanco [self::$nmAtrCdPessoaRespATJA];
		$this->cdPessoaRespUNCT = $registrobanco [self::$nmAtrCdPessoaRespUNCT];
		$this->cdPessoaRespApoio = $registrobanco [self::$nmAtrCdPessoaRespApoio];
		$this->cdPessoaRespRevisor = $registrobanco [self::$nmAtrCdPessoaRespRevisor];
		$this->cdPessoaRespRevisorATJ = $registrobanco [self::$nmAtrCdPessoaRespRevisorATJ];
		$this->fase = $registrobanco [self::$nmAtrFase];
		$this->inDocumentos = $registrobanco [self::$nmAtrInDocumentos];
		$this->inCaracteristicas = $registrobanco [self::$nmAtrInCaracteristicas];
		$this->inMonitorar = $registrobanco [self::$nmAtrInMonitorar];
		$this->dtMonitoramento = $registrobanco [self::$nmAtrDtMonitoramento];
		
		//atributo vem da consultaconsolidacao
		$this->prt = $registrobanco[filtroConsultarContratoConsolidacao::$NmColSEIDemTramitacao];
		if(!isAtributoValido($this->prt)){			
			$this->prt = $registrobanco[self::$nmAtrProtocolo];
		}
		$this->prt = voDemandaTramitacao::getNumeroPRTComMascara($this->prt, false);
		
		$this->inLegado = $registrobanco [self::$nmAtrInLegado];
		
		$this->getContratoRegistroBanco($registrobanco);
		$this->getProcLicitatorioRegistroBanco($registrobanco);
		$this->getSolicCompraRegistroBanco($registrobanco);
		$this->getPAAPRegistroBanco($registrobanco);
		
		/*
		 * $chaveContrato = $registrobanco[vocontrato::$nmAtrCdContrato];
		 * if($chaveContrato != null){
		 * $voContrato = new vocontrato();
		 * $voContrato->cdContrato = $registrobanco[voDemandaContrato::$nmAtrCdContrato];
		 * $voContrato->anoContrato = $registrobanco[voDemandaContrato::$nmAtrAnoContrato];
		 * $voContrato->tipo = $registrobanco[voDemandaContrato::$nmAtrTipoContrato];
		 * $voContrato->sqEspecie = $registrobanco[voDemandaContrato::$nmAtrSqEspecieContrato];
		 * $voContrato->cdEspecie = $registrobanco[voDemandaContrato::$nmAtrCdEspecieContrato];
		 *
		 * $this->voContrato = $voContrato;
		 * }
		 */
	}
	function getDadosFormulario() {
		// constante definida em bibliotecahtml
		$this->cd = @$_POST [self::$nmAtrCd];
		$this->ano = @$_POST [self::$nmAtrAno];
		$this->cdSetor = @$_POST [self::$nmAtrCdSetor];
		$this->cdSetorAtual = @$_POST [self::$nmAtrCdSetorAtual];
		$this->tipo = @$_POST [self::$nmAtrTipo];
		
		$this->tpDemandaContrato = @$_POST [voDemanda::$nmAtrTpDemandaContrato];
		$this->inTpDemandaReajusteComMontanteA = @$_POST [self::$nmAtrInTpDemandaReajusteComMontanteA];
		$this->situacao = @$_POST [self::$nmAtrSituacao];
		$this->texto = @$_POST [self::$nmAtrTexto];
		$this->prioridade = @$_POST [self::$nmAtrPrioridade];
		$this->dtReferencia = @$_POST [self::$nmAtrDtReferencia];
		$this->cdPessoaRespATJA = @$_POST [self::$nmAtrCdPessoaRespATJA];
		$this->cdPessoaRespUNCT = @$_POST [self::$nmAtrCdPessoaRespUNCT];
		$this->cdPessoaRespApoio = @$_POST [self::$nmAtrCdPessoaRespApoio];
		$this->cdPessoaRespRevisor = @$_POST [self::$nmAtrCdPessoaRespRevisor];
		$this->cdPessoaRespRevisorATJ = @$_POST [self::$nmAtrCdPessoaRespRevisorATJ];
		$this->fase = @$_POST [voDemanda::$nmAtrFase];
		$this->inDocumentos = @$_POST [voDemanda::$nmAtrInDocumentos];
		$this->inCaracteristicas = @$_POST [voDemanda::$nmAtrInCaracteristicas];
		/*if(is_array($this->inCaracteristicas)){
			$this->inCaracteristicas = static::getArrayComoStringCampoSeparador($this->inCaracteristicas);
		}*/
		
		$this->inMonitorar = @$_POST [voDemanda::$nmAtrInMonitorar];
		
		if($this->inMonitorar == constantes::$CD_SIM){
			$this->dtMonitoramento = @$_POST [self::$nmAtrDtMonitoramento];
		}
		
		$this->prt = @$_POST[self::$nmAtrProtocolo];
		$this->inLegado = @$_POST [self::$nmAtrInLegado];
		
		$this->inEnvioEmailApoio = @$_POST [self::$ID_REQ_InEnvioEmailApoio];
		$this->emailEnvioApoio = @$_POST [self::$ID_REQ_EmailProxUsuarioFila];
		
		$this->getContratoFormulario();
		$this->getProcLicitatorioFormulario();
		$this->getSolicCompraFormulario();
		
		// completa com os dados da entidade
		$this->getDadosFormularioEntidade ();
	}
	function getContratoFormulario(){
		// quando existir
		// recupera quando da consulta da contratada, ao inserir o contrato na tela
		$chaveContrato = @$_POST [vopessoa::$ID_CONTRATO];
		// echo "chave contrato:" . $chaveContrato;		
		//$isEncaminharNovo = $this->tpDemandaContrato != null;
		$isEncaminharNovo = static::isPaginaEncaminharNovo();
		if (!$isEncaminharNovo && $chaveContrato != null) {
			$this->setColecaoContratoFormulario ( $chaveContrato );
			//echooAdmin("encaminharvelho");
		}else{
			//quando vem do encaminhar.novo.php
			$voContratoAvulso = new vocontrato();
			$voContratoAvulso->getDadosFormulario();
			//garante que o contrato so sera recuperado se pelo menos a chave logica (tipo, numero e exercicio) esteja preenchida
			//echooAdmin("funciona!");
			if($voContratoAvulso->isChaveLogicaValida()){
				//echooAdmin("pegou contrato");
				$voContratoAvulso->getDadosFormulario();
				$this->colecaoContrato = array($voContratoAvulso);
			}
		}
	}
	
	function getSolicCompraFormulario() {
		$voSolicCompra = new voSolicCompra();
		$voSolicCompra->getDadosFormulario();
	
		if($voSolicCompra->isChavePrimariaPreenchida()){
			$this->voSolicCompra = $voSolicCompra;
		}
	}
	function getSolicCompraRegistroBanco($registrobanco) {
		$voSolicCompra = new voSolicCompra();
		$voSolicCompra->getDadosBanco($registrobanco);
		$this->voSolicCompra = $voSolicCompra;
	}
	function getProcLicitatorioFormulario() {
		$voProcLic = new voProcLicitatorio();
		$voProcLic->getDadosFormulario();
		
		if($voProcLic->isChavePrimariaPreenchida()){
			$this->voProcLicitatorio = $voProcLic; 
		}		
	}
	function getContratoRegistroBanco($registrobanco) {
		$vocontrato = new vocontrato();
		$vocontrato->getDadosBanco($registrobanco);
		$this->colecaoContrato[0] = $vocontrato;
	}
	function getProcLicitatorioRegistroBanco($registrobanco) {
		$voProcLic = new voProcLicitatorio();
		$voProcLic->getDadosBanco($registrobanco);
		$this->voProcLicitatorio = $voProcLic;
	}
	function getPAAPRegistroBanco($registrobanco) {
		$vopa = new voPA();
		$vopa->getDadosBanco($registrobanco);
		$this->voPA = $vopa;
	}
	function getContratoColecaoFormulario($itemColecao) {
		$voContrato = new vocontrato ();
		$voContrato->getChavePrimariaVOExplodeParam ($itemColecao);
		return $voContrato;		
	}
	function setColecaoContratoFormulario($colecao) {
		$retorno = null;
		if ($colecao != null) {
			//var_dump($colecao);
			$retorno = array ();
			//inclui o primeiro contrato
			$voContrato = $this->getContratoColecaoFormulario($colecao[0]);
			$retorno [] = $voContrato;
				
			foreach ( $colecao as $chaveContrato ) {				
				$voAtual = $this->getContratoColecaoFormulario($chaveContrato);
				if(!$voAtual->isIgualChavePrimaria($voContrato)){
					$retorno [] = $voAtual;
					$voContrato = $voAtual;
				}
			}
		}
		$this->colecaoContrato = $retorno;
	}
	function setColecaoContratoRegistroBanco($colecao) {
		$retorno = null;
		if ($colecao != null) {
			$retorno = array ();
			foreach ( $colecao as $registrobanco ) {
				$voContrato = new vocontrato ();
				$voContrato->getDadosBanco ( $registrobanco );
				$retorno [] = $voContrato;
			}
		}
		
		$this->colecaoContrato = $retorno;
	}
	function setContrato($vocontrato, $validacontrato=true) {
		//varDumpAdmin(isContratoValido($vocontrato));				
		if($vocontrato != null){
			$this->voUsuarioInfo = $vocontrato->voUsuarioInfo;
		
			$permitesetar = !$validacontrato || isContratoValido($vocontrato);
			if($permitesetar){
				$this->colecaoContrato = array($vocontrato);
			}
		}
		
	}
	function getContrato() {
		$retorno = null;
		if($this->colecaoContrato != null){
			$retorno = clone $this->colecaoContrato[0];
			//var_dump($retorno);
		}
		return  $retorno;
	}	
	function toString($ishtml=false) {
		if($ishtml){
			$retorno .= $this->ano;
			$retorno .= "-" . $this->cd;
		}else{
			$retorno .= $this->ano;
			$retorno .= "," . $this->cd;				
		}
		return $retorno;
	}
	/**
	 * 
	 * @return string
	 */
	function getValorChavePrimaria() {
		return $this->ano . CAMPO_SEPARADOR . $this->cd . CAMPO_SEPARADOR . $this->sqHist;
	}
	
	//se a chaveHTML for igual a getValorChavePrimaria nao precisa desse metodo
	//pq ja tem no voentidade
	function getValorChaveHTML(){
		$vocontrato = $this->getContrato();		
		$empenho = $vocontrato->empenho;
		$empenho = str_replace("\n", "", $empenho);
		$empenho = str_replace("<br>", "", $empenho);
		
		$retorno = $this->ano . CAMPO_SEPARADOR . $this->cd . CAMPO_SEPARADOR . $this->sqHist . CAMPO_SEPARADOR . $this->situacao;		
		$retorno .= CAMPO_SEPARADOR . $empenho . CAMPO_SEPARADOR . $vocontrato->tipo;
		return  $retorno;
	}
	
	function getChavePrimariaVOExplode($array) {
		$this->ano = $array [0];
		$this->cd = $array [1];
		$this->sqHist = $array [2];
	}
	
	/**
	 * usar o getNumeroPRTSemMascara 
	 * @param string $numPRT
	 * @return string|array
	 */
	static function formataPRTParaApenasNumero($numPRT) {
		if($numPRT != null){
			$formatado = str_replace(".", "", $numPRT);
			$formatado = str_replace("-", "", $formatado);
			$formatado = str_replace("/", "", $formatado);
		}
		//varDumpAdmin("formatado $formatado");
		return $formatado;
	}
	
	static function isPRTValido($numPRT, $levantarExcecao=true) {
		$isValido = true;
		if($numPRT != null){
			$formatado = static::formataPRTParaApenasNumero($numPRT);
			$tamanho = strlen($formatado);
			//$isValido = ($tamanho == 18 || $tamanho == 22) && isNumero($formatado);
			$isValido = $tamanho == 18 || static::isPRTSEI($numPRT);
			if($levantarExcecao && !$isValido){
				throw new excecaoGenerica("PRT Inválido. Tamanho PRT: $tamanho");
			}
		}
		return $isValido;
	}
	
	/**
	 * verifica se o prt inserido eh do SEI
	 * @param string $numPRT
	 * @return boolean
	 */
	static function isPRTSEI($numPRT) {
		$retorno = false;
		if($numPRT != null){
			$formatado = static::formataPRTParaApenasNumero($numPRT);
			$retorno = strlen($formatado) == 22;
			
			if(!$retorno){				
				//verifica se tem formato SEI diferente, como o termo de adesao SEI 003.2020.011.SEFAZ.001
				$retorno = existeStr1NaStr2("SEFAZ", $formatado);
			}
		}
		return $retorno;
	}
	
	static function isPRTSEIComMascara($numPRT) {
	    return existePeloMenosUmItemNoArrayOuString(array(".", "-", "/"), $numPRT);
	}	
	
	/**
	 * verifica se eh numero SEI padrao ou outro formado SEI, como os SEIs de termo de adesao da SAD no formato 003.2020.011.SEFAZ.001
	 * @param string $numPRT
	 * @return boolean
	 */
	static function isSEIPadrao($numPRT) {
		$retorno = false;
		if($numPRT != null){
			$formatado = static::formataPRTParaApenasNumero($numPRT);
			$tamanho = strlen($formatado);
			$retorno = static::isPRTSEI($numPRT) && $tamanho == 22;
		}
		return $retorno;
	}
	
	static function getNumeroPRTComMascara($numPRT, $levantarExcecao=true){
		$formatadoRetorno = $numPRT;
		$isSEIComMascara = static::isPRTSEIComMascara($numPRT);
		
		if($numPRT != null && !$isSEIComMascara){
		    $formatado = $numPRT;		    
		    //varDumpAdmin($numPRT); varDumpAdmin($isSEIComMascara);
	        $formatado = static::formataPRTParaApenasNumero($numPRT);		
			$tamanho = strlen($formatado);
			
			$isSEI = static::isPRTSEI($numPRT);
			if(static::isPRTValido($numPRT, $levantarExcecao)){
				//echo "valido";

				if($isSEI){
					//echo "eh sei";
					if(static::isSEIPadrao($numPRT)){
						$formatado  = substr( $numPRT, 0, 10 ) . '.';
						$formatado .= substr( $numPRT, 10, 6 ) . '/';
						$formatado .= substr( $numPRT, 16, 4 ) . '-';
						$formatado .= substr( $numPRT, 20, 2 );
					}else if($tamanho >= 18){
						$formatado  = substr( $numPRT, 0, 3 ) . '.';
						$formatado .= substr( $numPRT, 3, 4 ) . '.';
						$formatado .= substr( $numPRT, 7, 3 ) . '.';
						$formatado .= substr( $numPRT, 10, 5 ) . '.';
						$formatado .= substr( $numPRT, 15, 3 );
					}else{
						//SEI MENOR - GERALMENTE VEM DA SAD
						$formatado  = substr( $numPRT, 0, 3 ) . '.';
						$formatado .= substr( $numPRT, 3, 4 ) . '.';
						$formatado .= substr( $numPRT, 7, 5 ) . '.';
						$formatado .= substr( $numPRT, 12, 3 );
					}
				}else{
					//echo "nao eh sei";
					$formatado  = substr( $numPRT, 0, 4 ) . '.';
					$formatado .= substr( $numPRT, 4, 5 ) . '.';
					$formatado .= substr( $numPRT, 9, 4 ) . '.';
					$formatado .= substr( $numPRT, 13, 3 ) .'-';
					$formatado .= substr( $numPRT, 16, 2 );
				}
					
				$formatadoRetorno = $formatado;
			}
			/*else{	echo "nao eh PRT valido";
			
			}*/
		}
	
		return $formatadoRetorno;
	}
	
	static function getNumeroPRTSemMascara($numPRT, $levantarExcecao=true){
		//static::isPRTValido($numPRT, $levantarExcecao);
		$retorno = static::formataPRTParaApenasNumero($numPRT);
		return $retorno;
	}
	
	function getIdDemanda() {
	    return formatarCodigoAnoComplementoArgs ( $this->cd, $this->ano, TAMANHO_CODIGOS, null );
	}
	
	function getMensagemComplementarTelaSucesso($registroBanco=null, $comSEIHTML=true, $cominforeduzida=false, $comChaveDemanda=true) {
	    if($comChaveDemanda){
	        $retorno = "Demanda: " . $this->getIdDemanda();
	    }
		$vocontrato = $this->getContrato();
		$tipoDemanda = $this->tipo;
		$dsTipo = dominioTipoDemanda::getDescricao($tipoDemanda); 
		if(!isContratoValido($vocontrato)){
			$vocontratoDemanda = new voDemandaContrato();
			$vocontratoDemanda->getDadosBanco($registroBanco);
			$vocontrato = $vocontratoDemanda->voContrato;			
		}
				
		//$vocontrato = $this->colecaoContrato[0];
		//var_dump($vocontrato);
		if(!$cominforeduzida){		    
		    if(isContratoValido($vocontrato)){
		        //$vocontrato = new vocontrato();
		        $tpDemandaContrato = $this->tpDemandaContrato;
		        $isTpDemandaContratoMater = isAtributoValido($tpDemandaContrato) && existeItemNoArrayOuString(dominioTipoDemandaContrato::$CD_TIPO_MATER, $tpDemandaContrato);
		        //se for demanda mater, esta informacao ja vai na especie do contrato
		        if(!$isTpDemandaContratoMater){
		            $tipoDemandaContrato = dominioTipoDemandaContrato::getDescricaoColecaoChave($tpDemandaContrato, false, dominioTipoDemandaContrato::getColecaoAntiga());
		        }
		        //$vocontrato = new vocontrato();
		        $retorno .= "|". $vocontrato->getMensagemRetornoTelaSucesso(true);
		        //function getMensagemComplementarTelaSucesso($isDescricaoSimples=false, $html=false, $comCaracteristicas=false){
		        
		        if($tipoDemandaContrato != null){
		            $retorno .= "|$tipoDemandaContrato";
		        }
		    }else{
		        if(isAtributoValido($dsTipo)){
		            $retorno .= "|$dsTipo";
		        }
		    }
		}
		
		if(isAtributoValido($this->situacao)){
		    $dsSituacao = dominioSituacaoDemanda::getDescricao($this->situacao);
		    $retorno .= "|$dsSituacao";
		}		
		
		if ($this->sqHist != null) {
			$retorno .= "<br>Núm. Histórico: " . complementarCharAEsquerda ( $this->sqHist, "0", TAMANHO_CODIGOS );
		}
		
		$sei = $this->prt;
		if(isAtributoValido($sei)){
			//$sei = getSEIExibicaoPadraoEconti($sei, false, "", "", "linkSEI");
			if($comSEIHTML){
				//$sei = getSEIExibicaoPadraoEconti($sei, true, "", "", "linkNormal");
				$sei = getSEIExibicaoPadraoEconti($sei, true);
			}			
			$textocompl = "-SEI: ";
			if($cominforeduzida){
			    $textocompl = "<br>";
			}			
			$retorno .= $textocompl.$sei;
		}
		
		return $retorno;
	}
	
	function getValoresAtributosObrigatorios(){
		$retorno = array(
		);
	
		/*$isReajuste = existeItemNoArrayOuString(dominioTipoDemandaContrato::$CD_TIPO_REAJUSTE, $this->tpDemandaContrato);	
		$validaReajuste = $isReajuste && !isAtributoValido($this->inTpDemandaReajusteComMontanteA);	
		if($validaReajuste){
			$retorno["Tp.Reajuste"] = $this->inTpDemandaReajusteComMontanteA;
		}*/
	
		$retorno = $this->getValoresAtributosObrigatoriosPorEntidade($retorno);
	
		return $retorno;
	}
	
	/**
	 * guarda os usuarios que permitem distribuicao na demanda
	 * @return string
	 */
	static function getColecaoColunasUsuDistribuicao(){
		$retorno[] = voDemanda::$nmAtrCdPessoaRespApoio;
		$retorno[] = voDemanda::$nmAtrCdPessoaRespATJA;
		$retorno[] = voDemanda::$nmAtrCdPessoaRespUNCT;
		$retorno[] = voDemanda::$nmAtrCdPessoaRespRevisor;		
		$retorno[] = voDemanda::$nmAtrCdPessoaRespRevisorATJ;
		return $retorno;
	}
	
	static function isPaginaEncaminharNovo(){
		$teste = @$_POST [self::$ID_PAGINA_ENCAMINHAR_NOVO];
		return isAtributoValido($teste);
	}
	
	/**
	 * funcao usada para listar qq registro que tenha o VO como origem
	 * ver metodo getArrayAtributosFiltroListarVOEntidade no voentidade
	 * @return NULL[]
	 */
	function getArrayAtributosFiltroListar($filtro){
		$chave = getAtributoHTMLGETouPOST("chave");
		$arrayChave = explode(constantes::$CD_CAMPO_SEPARADOR, $chave);
		//varDumpAdmin($arrayChave);
		$prt = $arrayChave[7];
		if(isAtributoValido($prt)){
			//quando vem da tela de movimentacoes contrato
			$vocontrato = new vocontrato();
			$vocontrato->getChavePrimariaVOExplode($arrayChave);
			//$filtro = new filtroManterDemanda();
			$filtro->vodemanda->prt = $prt;
			$filtro->vocontrato = $vocontrato;
			$retorno = true;
		}else{		
			$vo = new voDemanda();
			$vo->getChavePrimariaVOExplode($arrayChave);		
			//$filtro = new filtroManterDemanda();
			$filtro->vodemanda = $vo;
			$retorno = isAtributoValido($vo->ano) && isAtributoValido($vo->cd); 
		}
		
		//var_dump($vocontrato);
		return $retorno;
	}
	
	function temVODemandaTramitacaoAux(){
		return $this->voDemandaTramitacaoAux != null;
	}
	
	function setVODemandaTramitacaoAux($vodemandatramaux){
		$this->voDemandaTramitacaoAux = $vodemandatramaux;
	}
	
	function getVODemandaTramitacaoAux(){
		return $this->voDemandaTramitacaoAux;
	}
	
	function tratarDadosInDocumentos(){
	    $inDocumentos = $this->inDocumentos;
	    $colecaoValidarNenhum = array_keys(dominioDocumentosDemanda::getColecao());
	    $colecaoValidarNenhum = removerItemArray($colecaoValidarNenhum, constantes::$CD_OPCAO_NENHUM);
	    $isNenhumSelecionado = existeItemNoArrayOuString(constantes::$CD_OPCAO_NENHUM, $inDocumentos);
	    $isRemoverNenhumInDocs = $isNenhumSelecionado && existePeloMenosUmItemNoArrayOuString($colecaoValidarNenhum, $inDocumentos);
	    
	    //somente se for pra remover o nenhum entra no if abaixo
	    if($isRemoverNenhumInDocs){
	        if (!is_array ($inDocumentos)) {
	            $inDocumentos = explode("*", $inDocumentos);
	        }
	        //remove o opcaonenhum
	        $inDocumentos = removerItemArray($inDocumentos, constantes::$CD_OPCAO_NENHUM);
	    }
	    
	    if (is_array ($inDocumentos)) {
	        $this->inDocumentos = voDemanda::getArrayComoStringCampoSeparador ($inDocumentos);
	    }
	    
	    //throw new excecaoGenerica("caaaaaaaalma " . toString($inDocumentos));
	}
	
	static function defineChave(){
		return array(
				static::$nmAtrAno => "ano",
				static::$nmAtrCd => "cd",
		);
	}
		
	/**
	 * 
	 * @return voDemandaTramitacao
	 */
	function getNovaTramitacao($copiarDados=false){
	    $vodemandatram = new voDemandaTramitacao();
	    $vodemandatram->copiarChavePrimaria($this);
	    $vodemandatram->setContrato($this->getContrato(), false);
	    $vodemandatram->tpDemandaContrato = $this->tpDemandaContrato;
	    if($copiarDados){
	        $vodemandatram->copiarAtributos($this);
	        $vodemandatram->cdSetorOrigem = $vodemandatram->cdSetorAtual;
	        $vodemandatram->cdSetorDestino = $vodemandatram->cdSetorAtual;
	        $vodemandatram->dtReferencia = null;
	        $vodemandatram->inCaracteristicas = null;	        
	    }
	    return $vodemandatram;
	}
	
	function isDemandaValida(){
	    return isAtributoValido($this->ano) && isAtributoValido($this->cd);
	}
	
}
?>