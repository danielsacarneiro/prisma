<?php
include_once(caminho_util."bibliotecaSQL.php");
include_once(caminho_lib ."filtroManter.php");
include_once(caminho_vos ."voDemandaTramitacao.php");
require_once (caminho_funcoes . vocontrato::getNmTabela() . "/dominioAutorizacao.php");

class filtroManterDemanda extends filtroManter{	
	public $nmFiltro = "filtroManterDemanda";
	
	static $NmColQtdDemandas = "NmColQtdDemandas";
	static $NmColDtVigenciaReferenciaContratoDemanda = "NmColDtVigenciaReferenciaContratoDemanda";
	
	static $ID_REQ_InFiltroExportarPlanilhaRoboApost = "ID_REQ_InFiltroExportarPlanilhaRoboApost";
	static $NM_TABELA_DADOS_CONTRATO_ATUAL = "NM_TABELA_DADOS_CONTRATO_ATUAL";
	static $NM_TABELA_DADOS_CONTRATO_DEMANDA = "NM_TABELA_DADOS_CONTRATO_DEMANDA";
	
	static $NM_TABELA_USUARIO_UNCT = "NM_TABELA_USUARIO_UNCT";
	static $NM_TABELA_USUARIO_REVISOR = "NM_TABELA_USUARIO_REVISOR";
	static $NM_TABELA_USUARIO_APOIO = "NM_TABELA_USUARIO_APOIO";
	static $NM_TABELA_CONTRATADA_PAAP = "NM_TABELA_CONTRATADA_PAAP";
	static $NM_TABELA_CONTRATADA_CONTRATO_INFO = "NM_TABELA_CONTRATADA_CONTRATO_INFO";
	static $NM_TABELA_USUARIO_MAXTRAMITACAO = "NM_TABELA_USUARIO_MAXTRAMITACAO";
	static $NmColULTIMO_DESPACHO = "NM_COL_ULTIMO_DESPACHO";
	
	static $NM_COL_NOME_RESP_UNCT = "NM_COL_NOME_RESP_UNCT";
	static $NM_COL_CDSETOR_VINCULO_RESP_UNCT = "NM_COL_CDSETOR_VINCULO_RESP_UNCT";
	static $NM_COL_NOME_REVISOR = "NM_COL_NOME_REVISOR";
	static $NM_COL_NOME_APOIO = "NM_COL_NOME_APOIO";
	static $NmAtrFasePlanilha = "NmAtrFasePlanilha";
	static $ID_REQ_InAtributosContratoInfo = "ID_REQ_InAtributosContratoInfo";
	static $NmAtrCdSetorPassagem = "NmAtrCdSetorPassagem";
	static $NmColQtdDiasDataDtReferencia = "NmColQtdDiasDataDtReferencia";
	static $NmColDhUltimaMovimentacao = "NmColDhUltimaMovimentacao";
	static $NmColQtdContratos = "NmColQtdContratos";
	static $NmColDtReferenciaSetorAtual = "NmColDtReferenciaSetorAtual";
	static $NmColDtLimiteContratoAVencer = "NmColDtLimiteContratoAVencer";

	static $NmAtrCdDemandaInicial = "NmAtrCdDemandaInicial";
	static $NmAtrCdDemandaFinal = "NmAtrCdDemandaFinal";
	static $NmAtrCdUsuarioTramitacao = "NmAtrCdUsuarioTramitacao";
	static $NmAtrCdSetorImplementacaoEConti = "NmAtrCdSetorImplementacaoEConti";
	
	static $NmAtrVlGlobalInicial = "NmAtrVlGlobalInicial";
	static $NmAtrVlGlobalFinal = "NmAtrVlGlobalFinal";
	static $NmAtrInOR_AND = "NmAtrInOR_AND";
	static $NmAtrTipoExcludente = "NmAtrTipoExcludente";
	static $ID_REQ_CdEspecieContratoExcludente = "ID_REQ_CdEspecieContratoExcludente";
	static $ID_REQ_TipoContratoExcludente = "ID_REQ_TipoContratoExcludente";
	static $NmAtrPrioridadeExcludente = "NmAtrPrioridadeExcludente";
	static $NmAtrInComPAAPInstaurado = "NmAtrInComPAAPInstaurado";
	static $NmAtrInSEI = "NmAtrInSEI";
	static $NmAtrDtUltimaMovimentacaoInicial = "NmAtrDtUltimaMovimentacaoInicial";
	static $NmAtrDtUltimaMovimentacaoFinal = "NmAtrDtUltimaMovimentacaoFinal";
	
	static $NmAtrDtReferenciaInicial = "NmAtrDtReferenciaInicial";
	static $NmAtrDtReferenciaFinal = "NmAtrDtReferenciaFinal";
	
	static $ID_REQ_SituacaoExceto = "ID_REQ_SituacaoExceto";
	static $ID_REQ_DtDocInicial = "ID_REQ_DtDocInicial";
	static $ID_REQ_DtDocFinal = "ID_REQ_DtDocFinal";
	
	static $ID_REQ_NuTempoVidaMinimo = "ID_REQ_NuTempoVidaMinimo";
	static $ID_REQ_NuTempoVidaMinimoUltimaTram = "ID_REQ_NuTempoVidaMinimoUltimaTram";
	static $ID_REQ_InMonitorar = "ID_REQ_InMonitorar";
	static $ID_REQ_InCaracteristicasContrato = "ID_REQ_InCaracteristicasContrato";
	//static $ID_REQ_InDemandaContratosAVencer = "ID_REQ_InDemandaContratosAVencer";
	
	static $NmColNuTempoVida = "NmColNuTempoVida";
	static $NmColNuTempoUltimaTram= "NmColNuTempoUltimaTram";
	
	static $NmAtrInOR_AND_Fase = "InOR_AND_Fase";
	static $NmAtrInOR_AND_Fase_Compra = "InOR_AND_Fase_compra";
	
	public $inFonteRecurso = "";
	public $vodemanda;
	public $vodemandaExceto;
	public $vocontrato;
	public $voproclic;
	public $voARP;
	public $inTemARP;
	public $voPA;
	public $nmContratada;
	public $docContratada;
	public $temDocumentoAnexo;
	public $cdSetorDocumento;
	public $cdSetorPassagem;
	public $tpDocumento;
	public $sqDocumento;
	public $anoDocumento;
	public $cdDocSEI;
	
	public $dtUltMovimentacaoInicial;
	public $dtUltMovimentacaoFinal;

	public $dtReferenciaInicial;
	public $dtReferenciaFinal;
	
	public $dtDocInicial;
	public $dtDocFinal;
	
	public $cdDemandaInicial;
	public $cdDemandaFinal;	
	public $cdUsuarioTramitacao;

	public $vlGlobalInicial;
	public $vlGlobalFinal;
	
	public $inOR_AND;
	public $inOR_AND_Fase;
	public $inOR_AND_Fase_compra;
	public $fasePlanilha;
	public $fasePlanilhaAlternativo;
	public $inCaracteristicasContrato;
	public $inCaracteristicasDemanda;
	public $tipoExcludente;
	public $tipoContratoExcludente;
	public $cdEspecieContratoExcludente;
	public $cdSetorAtualExcludente;
	public $prioridadeExcludente;
	public $cdClassificacaoContrato;
	public $inPrazoProrrogacao;
	
	public $inAtributosContratoInfo;
	public $inMaoDeObra = "";
	public $inPendenciasInfo = "";
	public $inContratoComDtPropostaVencida;
	public $inComPAAPInstaurado;
	public $cdSetorImplementacaoEconti;
	public $inSEI;
	private $sqlComplementoContratoComDtPropostaVencida;
	public $inRetornarReajusteSeLocacaoImovel;
	
	public $nuTempoVidaMinimo;
	public $nuTempoVidaMinimoUltimaTram;
	public $inCdResponsavelUNCT;
	
	public $cdSetorVinculadoResponsavel;
	public $inMonitorar;
	public $inDemandasContratosAVencer;
	public $numPrazoMonitorar;
	public $inDemandaContratoPresumidaNaoConcluida;
	public $situacaoExceto;
	public $cdSetorAtualComboExceto;
	public $cdDocComboExceto;
	public $inExcetoModalidadePL;
	
	public $qtDiasLimiteAssinaturaPrazoProposta;
	
	public $qtdDiasParaVencimento = "";
	
	public $inFiltroPlanilhaRoboApostilamento = false;
	
	public $tpSolicCompra = "";
	
	public $cdRegramentoPL ;
	
	// ...............................................................
	// construtor
	function __construct0() {
		$this->__construct1(true);
	}
	
	function __construct1($pegarFiltrosDaTela) {
		$this->vodemanda = new voDemandaTramitacao();
		//echo "ano vodemanda " . $this->vodemanda->ano;
		$this->vocontrato = new vocontrato();
		$this->vocontrato->sqEspecie = null;
		//$this->voPrincipal = new voDemanda();
		//$this->voPA = new voPA();
		//$this->qtdRegistrosPorPag = 5;
		
		parent::__construct1($pegarFiltrosDaTela);
		/*if($this->inDesativado == null){
			$this->inDesativado = false;
		}*/		
	}	
			
	function getFiltroFormulario(){
		$vodemanda = new voDemandaTramitacao();
		$vocontrato = new vocontrato();
		$this->voproclic = new voProcLicitatorio();
		$this->voproclic->getDadosFormulario();
		
		$this->voARP = new voARP();
		$this->voARP->getDadosFormulario();
		$this->inTemARP = @$_POST[filtroManterContratoInfo::$ID_REQ_InTemARP];
		
		$cdModalidadePL = voProcLicitatorio::$nmAtrCdModalidade;
		$this->inExcetoModalidadePL = @$_POST[select::getIDCheckExceto($cdModalidadePL)];		
		
		$this->voPA = new voPA();
		$this->voPA->getDadosFormulario();
		
		$vodemanda->cd  = @$_POST[voDemanda::$nmAtrCd];
		$vodemanda->ano  = @$_POST[voDemanda::$nmAtrAno];
		$vodemanda->texto = @$_POST[voDemanda::$nmAtrTexto];
		$vodemanda->cdSetor = @$_POST[voDemanda::$nmAtrCdSetor];
		$vodemanda->cdSetorDestino = @$_POST[voDemandaTramitacao::$nmAtrCdSetorDestino];
		$this->cdSetorAtualComboExceto = @$_POST[select::getIDCheckExceto(voDemandaTramitacao::$nmAtrCdSetorDestino)];
		$this->cdDocComboExceto = @$_POST[select::getIDCheckExceto(voDocumento::$nmAtrTp)];
		
		$this->cdSetorPassagem = @$_POST[static::$NmAtrCdSetorPassagem];
		
		$vodemanda->tipo = @$_POST[voDemanda::$nmAtrTipo];
		//echoo("recuperando atributo filtro TIPO." . $this->nmFiltro . " " . $vodemanda->tipo);
		
		$vodemanda->tpDemandaContrato = @$_POST[voDemanda::$nmAtrTpDemandaContrato];
		$vodemanda->fase = @$_POST[voDemanda::$nmAtrFase];
		$vodemanda->inDocumentos = @$_POST[voDemanda::$nmAtrInDocumentos];
		
		$this->inCaracteristicasContrato = @$_POST[static::$ID_REQ_InCaracteristicasContrato];
		$this->inCaracteristicasDemanda = @$_POST[voDemanda::$nmAtrInCaracteristicas];
		$this->fasePlanilha = @$_POST[static::$NmAtrFasePlanilha];
		$this->inAtributosContratoInfo = @$_POST[static::$ID_REQ_InAtributosContratoInfo];
		$vodemanda->inTpDemandaReajusteComMontanteA = @$_POST[voDemanda::$nmAtrInTpDemandaReajusteComMontanteA];
		//var_dump($vodemanda->tpDemandaContrato);
		$vodemanda->situacao  = @$_POST[voDemanda::$nmAtrSituacao];		
		$this->situacaoExceto = @$_POST[static::$ID_REQ_SituacaoExceto];
		
		$vodemanda->prioridade  = @$_POST[voDemanda::$nmAtrPrioridade];
		$this->prioridadeExcludente = @$_POST[static::$NmAtrPrioridadeExcludente];
		
		$vodemanda->prt = trim(@$_POST[voDemandaTramitacao::$nmAtrProtocolo]);
		$vodemanda->prt = str_replace(",", "", $vodemanda->prt);

		/*if(!isAtributoValido($vodemanda->ano) &&  !isAtributoValido($vodemanda->prt)){
			$vodemanda->ano = getAnoHoje();
		}*/
		
		$vodemanda->cdPessoaRespATJA  = @$_POST[voDemanda::$nmAtrCdPessoaRespATJA];
		$vodemanda->cdPessoaRespUNCT = @$_POST[voDemanda::$nmAtrCdPessoaRespUNCT];
		$vodemanda->cdPessoaRespRevisor = @$_POST[voDemanda::$nmAtrCdPessoaRespRevisor];
		$vodemanda->cdPessoaRespApoio = @$_POST[voDemanda::$nmAtrCdPessoaRespApoio];
		
		$vocontrato->anoContrato = @$_POST[vocontrato::$nmAtrAnoContrato];
		$vocontrato->cdContrato = @$_POST[vocontrato::$nmAtrCdContrato];
		$vocontrato->tipo = @$_POST[vocontrato::$nmAtrTipoContrato];
		$vocontrato->cdEspecie = @$_POST[vocontrato::$nmAtrCdEspecieContrato];
		$vocontrato->sqEspecie = @$_POST[vocontrato::$nmAtrSqEspecieContrato];
		
		$this->tipoContratoExcludente = @$_POST[static::$ID_REQ_TipoContratoExcludente];
		$this->cdEspecieContratoExcludente = @$_POST[static::$ID_REQ_CdEspecieContratoExcludente];
		
		$this->tipoExcludente = @$_POST[static::$NmAtrTipoExcludente];
		$vocontrato->cdAutorizacao = @$_POST[vocontrato::$nmAtrCdAutorizacaoContrato];
		$vocontrato->objeto = @$_POST[vocontrato::$nmAtrObjetoContrato];
		
		$this->vodemanda = $vodemanda;
		$this->vocontrato = $vocontrato;

		$this->nmContratada = @$_POST[vopessoa::$nmAtrNome];
		$this->docContratada = @$_POST[vopessoa::$nmAtrDoc];
		$this->dtUltMovimentacaoInicial = @$_POST[static::$NmAtrDtUltimaMovimentacaoInicial];
		$this->dtUltMovimentacaoFinal= @$_POST[static::$NmAtrDtUltimaMovimentacaoFinal];

		$this->dtReferenciaInicial = @$_POST[static::$NmAtrDtReferenciaInicial];
		$this->dtReferenciaFinal= @$_POST[static::$NmAtrDtReferenciaFinal];
		
		$this->dtDocInicial = @$_POST[static::$ID_REQ_DtDocInicial];
		$this->dtDocFinal = @$_POST[static::$ID_REQ_DtDocFinal];
		
		$this->cdSetorDocumento = @$_POST[voDocumento::$nmAtrCdSetor];
		$this->tpDocumento = @$_POST[voDocumento::$nmAtrTp];
		$this->sqDocumento = @$_POST[voDocumento::$nmAtrSq];
		$this->cdDocSEI = @$_POST[voDocumento::$nmAtrCdDocSEI];
		$this->anoDocumento = @$_POST[voDocumento::$nmAtrAno];
		$this->cdDemandaInicial = @$_POST[self::$NmAtrCdDemandaInicial];
		$this->cdDemandaFinal = @$_POST[self::$NmAtrCdDemandaFinal];
		
		$this->vlGlobalInicial = @$_POST[self::$NmAtrVlGlobalInicial];
		$this->vlGlobalFinal = @$_POST[self::$NmAtrVlGlobalFinal];
		
		$this->cdUsuarioTramitacao = @$_POST[self::$NmAtrCdUsuarioTramitacao];
		$this->cdClassificacaoContrato = @$_POST [voContratoInfo::$nmAtrCdClassificacao];
		$this->inPrazoProrrogacao = @$_POST [voContratoInfo::$nmAtrInPrazoProrrogacao];
		
		$this->inMaoDeObra = @$_POST [voContratoInfo::$nmAtrInMaoDeObra];
		$this->inPendenciasInfo = @$_POST [voContratoInfo::$nmAtrInPendencias];
		$this->inOR_AND = @$_POST[self::$NmAtrInOR_AND];
		$this->inOR_AND_Fase = @$_POST[self::$NmAtrInOR_AND_Fase];
		$this->inOR_AND_Fase_compra = @$_POST[self::$NmAtrInOR_AND_Fase_Compra];
		$this->inComPAAPInstaurado = @$_POST[self::$NmAtrInComPAAPInstaurado];
		$this->inSEI = @$_POST[self::$NmAtrInSEI];
		
		$this->inFonteRecurso = @$_POST [filtroManterContratoInfo::$ID_REQ_InFonteRecurso];

		$this->cdSetorImplementacaoEconti = @$_POST[self::$NmAtrCdSetorImplementacaoEConti];
		if($this->inOR_AND == null){
			$this->inOR_AND = constantes::$CD_OPCAO_OR;
		}
				
		if($this->cdOrdenacao == null){
			$this->cdOrdenacao = constantes::$CD_ORDEM_DECRESCENTE;
		}
		
		$this->nuTempoVidaMinimo = @$_POST[static::$ID_REQ_NuTempoVidaMinimo];
		$this->nuTempoVidaMinimoUltimaTram = @$_POST[static::$ID_REQ_NuTempoVidaMinimoUltimaTram];
		$this->qtdDiasParaVencimento = @$_POST [filtroConsultarContratoConsolidacao::$nmAtrQtdDiasParaVencimento];
		$this->inMonitorar = @$_POST[static::$ID_REQ_InMonitorar];
		
		$this->tpSolicCompra = @$_POST[voSolicCompra::$nmAtrTipo];
		$this->inFiltroPlanilhaRoboApostilamento = @$_POST[static::$ID_REQ_InFiltroExportarPlanilhaRoboApost];
		
		$this->cdRegramentoPL = @$_POST [voContratoInfo::$nmAtrCdRegramentoPL];
		
		//echo "aqui";
	}
	 	
	function getFiltroConsultaSQL($comAtributoOrdenacao = null){
		$filtro = "";
		$conector  = "";

		$nmTabela = voDemanda::getNmTabelaStatic($this->isHistorico());
		$nmTabelaTramitacao = voDemandaTramitacao::getNmTabelaStatic(false);
		$nmTabelaTramitacaoDoc = voDemandaTramDoc::getNmTabelaStatic(false);
		$nmTabelaDemandaContrato = voDemandaContrato::getNmTabelaStatic(false);
		$nmTabelaDadosDemandaContrato = static::$NM_TABELA_DADOS_CONTRATO_DEMANDA;
		$nmTabelaDemandaPL = voDemandaPL::getNmTabelaStatic(false);
		$nmTabelaProcLic = voProcLicitatorio::getNmTabelaStatic(false);
		$nmTabelaPA = voPA::getNmTabelaStatic(false);
		$nmTabelaContrato = vocontrato::getNmTabela();
		$nmTabelaContratoInfo = voContratoInfo::getNmTabelaStatic(false);
		$nmTabelaPessoaContrato = vopessoa::getNmTabelaStatic(false);
		$nmTabelaWPUsersUNCT = filtroManterDemanda::$NM_TABELA_USUARIO_UNCT;
					
		//seta os filtros obrigatorios
		if($this->isSetaValorDefault()){
			//anoDefault foi definido como constante na index.php
			//echo "setou o ano defaul";
			;
		}
		 
		if($this->cdUsuarioTramitacao != null){
			$filtro = $filtro . $conector
			. " EXISTS (SELECT 'X' FROM " . $nmTabelaTramitacao
			. " WHERE "
					. $nmTabela . "." . voDemanda::$nmAtrAno . "=" . $nmTabelaTramitacao. "." . voDemandaTramitacao::$nmAtrAno
					. " AND " . $nmTabela . "." . voDemanda::$nmAtrCd . "=" . $nmTabelaTramitacao. "." . voDemandaTramitacao::$nmAtrCd
					. " AND " . $nmTabelaTramitacao. "." . voDemandaTramitacao::$nmAtrCdUsuarioInclusao . "="
					. getVarComoNumero($this->cdUsuarioTramitacao)
					. ")\n";
			
			$conector  = "\n AND ";
		}
		
		$consultaDocumento = $this->temDocumentoAnexo == constantes::$CD_SIM || $this->tpDocumento != null || $this->cdSetorDocumento != null 
		  || $this->sqDocumento != null || $this->anoDocumento != null || $this->cdDocSEI != null;
		if($consultaDocumento){
		    
		    if($this->vodemanda->cdSetorDestino != null){
		        $cdSetorDestino = $this->vodemanda->cdSetorDestino;
		        $isExceto = isAtributoValido($this->cdSetorAtualComboExceto) && (is_string($this->cdSetorAtualComboExceto) || $this->cdSetorAtualComboExceto);
		        if(is_array($cdSetorDestino)){
		            $operadorDestino = "IN";
		            if($isExceto){
		                $operadorDestino = "NOT IN";
		            }
		            $strComparacaoDestino = " $operadorDestino (" . getSQLStringFormatadaColecaoIN($cdSetorDestino) . ")";
		        }else{
		            $operadorDestino = "=";
		            if($isExceto){
		                $operadorDestino = "<>";
		            }
		            
		            $strComparacaoDestino = " $operadorDestino $cdSetorDestino";
		        }
		        
		        $filtro = $filtro . $conector . $this->getSetorAtualSQLComparacao($nmTabela, $nmTabelaTramitacao, $strComparacaoDestino);
		        
		        $conector  = "\n AND ";
		    }
		    
					
			if($this->tpDocumento != null){	
			    $isExcetoDoc = isAtributoValido($this->cdDocComboExceto) && (is_string($this->cdDocComboExceto) || $this->cdDocComboExceto);
				//$filtro .= " AND " . $nmTabelaTramitacaoDoc. "." . voDemandaTramDoc::$nmAtrTpDoc. "=" . getVarComoString($this->tpDocumento);
				//$filtroDocumento .= " AND " . $this->getFiltroAtributoSQLIgualOuNulo("$nmTabelaTramitacaoDoc." . voDemandaTramDoc::$nmAtrTpDoc, getVarComoString($this->tpDocumento));
				$vlAtributo = $this->tpDocumento;
				
				$arraytemp[] = constantes::$CD_OPCAO_NENHUM;
				$arraytemp[] = constantes::$CD_OPCAO_TEM;
				$isoperacaoaux = in_array($vlAtributo, $arraytemp);
				
				if($isoperacaoaux){
					if($vlAtributo == constantes::$CD_OPCAO_NENHUM){
						$operadorNOTExists = "NOT";
					}
				}else{
				    if($isExcetoDoc){
				        $operadorNOTExists = "NOT";
				    }
				    $filtroDocumento .= " AND " . $nmTabelaTramitacaoDoc. "." . voDemandaTramDoc::$nmAtrTpDoc. "=" . getVarComoString($this->tpDocumento);
				}
			}

			if($this->cdSetorDocumento != null){
				$filtroDocumento .= " AND " . $nmTabelaTramitacaoDoc. "." . voDemandaTramDoc::$nmAtrCdSetorDoc . "="
						. getVarComoNumero($this->cdSetorDocumento);
			}
				
			if($this->sqDocumento != null){
				$filtroDocumento .= " AND " . $nmTabelaTramitacaoDoc. "." . voDemandaTramDoc::$nmAtrSqDoc . "="
						. getVarComoNumero($this->sqDocumento);						
			}
			
			if($this->cdDocSEI != null){
			    $filtroDocumento .= " AND " . voDocumento::$nmAtrCdDocSEI  . "=" . getVarComoNumero($this->cdDocSEI);
			}
			
			if($this->anoDocumento != null){
				$filtroDocumento .= " AND " . $nmTabelaTramitacaoDoc. "." . voDemandaTramDoc::$nmAtrAnoDoc . "="
						. getVarComoNumero($this->anoDocumento);
			}
			
			if($this->dtDocInicial != null){
				$filtroDocumento .= " AND DATE($nmTabelaTramitacaoDoc." . voDemandaTramDoc::$nmAtrDhInclusao . ") >= " . getVarComoDataSQL($this->dtDocInicial);
			}
			
			if($this->dtDocFinal != null){
				$filtroDocumento .= " AND DATE($nmTabelaTramitacaoDoc." . voDemandaTramDoc::$nmAtrDhInclusao . ") <= " . getVarComoDataSQL($this->dtDocFinal);
			
				$conector  = "\n AND ";
			}			
			
			$nmtabeladoc = voDocumento::getNmTabela();
			$filtro .= $conector . " $operadorNOTExists EXISTS (
            SELECT 'X' FROM $nmTabelaTramitacaoDoc
            LEFT JOIN $nmtabeladoc
            ON $nmtabeladoc." . voDocumento::$nmAtrAno . "=" . $nmTabelaTramitacaoDoc. "." . voDemandaTramDoc::$nmAtrAnoDoc
            . " AND $nmtabeladoc." . voDocumento::$nmAtrTp . "=" . $nmTabelaTramitacaoDoc. "." . voDemandaTramDoc::$nmAtrTpDoc
            . " AND $nmtabeladoc." . voDocumento::$nmAtrSq . "=" . $nmTabelaTramitacaoDoc. "." . voDemandaTramDoc::$nmAtrSqDoc
            . " AND $nmtabeladoc." . voDocumento::$nmAtrCdSetor . "=" . $nmTabelaTramitacaoDoc. "." . voDemandaTramDoc::$nmAtrCdSetorDoc
			. " WHERE "
					. $nmTabela . "." . voDemanda::$nmAtrAno . "=" . $nmTabelaTramitacaoDoc. "." . voDemandaTramDoc::$nmAtrAnoDemanda
					. " AND " . $nmTabela . "." . voDemanda::$nmAtrCd . "=" . $nmTabelaTramitacaoDoc. "." . voDemandaTramDoc::$nmAtrCdDemanda
					. $filtroDocumento
					
			. ")\n";			
			;	
			
			//varDumpAdmin($filtro);
				
			$conector  = "\n AND ";
		}
		
		if($this->isHistorico() && $this->vodemanda->sqHist != null){			
			$filtro = $filtro . $conector
				. $nmTabela. "." .voDemanda::$nmAtrSqHist
				. " = "
				. $this->vodemanda->sqHist
				;						
			$conector  = "\n AND ";
		}

		$vodemandaexceto = $this->vodemandaExceto;
		if($vodemandaexceto != null){
			//$vodemandaexceto = new voDemanda();		
			$filtro = $filtro . $conector . "($nmTabela." .voDemanda::$nmAtrAno . ",$nmTabela." .voDemanda::$nmAtrCd . ") <> (".$vodemandaexceto->ano.",".$vodemandaexceto->cd.")";		
			$conector  = "\n AND ";		
		}
		
		if($this->vodemanda->ano != null){
				
			$filtro = $filtro . $conector
			. $nmTabela. "." .voDemanda::$nmAtrAno
			. " = "
					. $this->vodemanda->ano
					;
		
					$conector  = "\n AND ";
		
		}
		
		if($this->vodemanda->cd != null){
			$filtro = $filtro . $conector
			. $nmTabela. "." .voDemanda::$nmAtrCd
			. " = "
					. $this->vodemanda->cd
					;
		
					$conector  = "\n AND ";		
		}
				
		if ($this->vodemanda->tipo != null 
				&& $this->vodemanda->tipo != "" 
				&& !$this->isAtributoArrayVazio($this->vodemanda->tipo)) {
					
			$filtro = $filtro . $conector
			. $nmTabela. "." .voDemanda::$nmAtrTipo;
			
			$tipoDem = $this->vodemanda->tipo;
			
			if(is_array($tipoDem)){
				$filtro .= 	" IN (" . getSQLStringFormatadaColecaoIN($tipoDem, false) . ") ";
				
			}else{
				$filtro .= 	" = " . $tipoDem;				
			}	
			
			$conector  = "\n AND ";
		}
		
		$fasePlanilha = $this->fasePlanilha;				
		if (isAtributoValido($fasePlanilha) && ! $this->isAtributoArrayVazio ( $fasePlanilha )) {

			$strsubstituicao = constantes::$CD_CAMPO_SUBSTITUICAO;
			$sqlCondicaoValor[dominioFaseDemanda::$CD_SEM_EMPENHO] = 
			array(
					constantes::$CD_NAO =>  "($strsubstituicao <> " . constantes::$CD_OPCAO_NENHUM_INTEIRO . " OR $strsubstituicao IS NULL)"
					, constantes::$CD_SIM =>  "$strsubstituicao = " . constantes::$CD_OPCAO_NENHUM_INTEIRO
			);
			
			$sqlCondicaoValor = filtroConsultarContratoConsolidacao::getSQLFiltroConsultaCheckSimNaoComOpcaoNenhum(dominioFaseDemanda::$CD_PNCP, voContratoInfo::$nmAtrPlContratacaoPNCP, $fasePlanilha, $sqlCondicaoValor);
			$sqlCondicaoValor = filtroConsultarContratoConsolidacao::getSQLFiltroConsultaCheckSimNaoComOpcaoNenhum(dominioFaseDemanda::$CD_PNCP_Contrato, voContratoInfo::$nmAtrContratoPNCP, $fasePlanilha, $sqlCondicaoValor);
			
			$strFiltroFase = getSQLBuscarAtributoSimOuNaoOuSeNulo (
					$fasePlanilha,
					static::getDadosContratoColecaoCheckBox($this->isHistorico()),
					constantes::$CD_OPCAO_AND,
					true,
					null,
					$sqlCondicaoValor);			
			
			$fasePlanilhaAlternativo = $this->fasePlanilhaAlternativo;
			if(isAtributoValido($fasePlanilhaAlternativo)){
				$strFiltroFase = "($strFiltroFase $fasePlanilhaAlternativo)";				
			}
			
			//varDumpAdmin($strFiltroFase);
			$filtro = $filtro . $conector . $strFiltroFase;
			$conector = "\n AND ";
		}
		
		$fase = $this->vodemanda->fase;
		if ($fase != null
				&& $fase != ""
				&& !$this->isAtributoArrayVazio($fase)) {
					//echoo ("entrou1");
					$inOrAndFase = $this->inOR_AND_Fase;
					//$strFiltroFase = getSQLBuscarStringCampoSeparador($fase, voDemanda::$nmAtrFase, $inOrAndFase);
					$isConsultaAssinaturaNAO= dominioFaseDemanda::$CD_ASSINADO . CAMPO_SEPARADOR . "N";
					$isConsultaAssinaturaSIM= dominioFaseDemanda::$CD_ASSINADO . CAMPO_SEPARADOR . "S";
					$isConsultaAssinatura = false;
					//verifica se a consulta eh por assinatura para dar tratamento distinto considerando a demanda que possui entidades que sao assinadas
					if(!is_array($fase)){
						throw new excecaoGenerica("Campo consulta 'fase' deve ser uma lista.");
					}
					
					$faseclone = clonarArray($fase);
					if(in_array($isConsultaAssinaturaNAO, $fase) || in_array($isConsultaAssinaturaSIM, $fase)){
						$isConsultaAssinatura = true;						 
						$consultaAssinadoGeral = getSQLBuscarStringCampoSeparador(dominioFaseDemanda::getColecaoFaseContratoAssinado(), voDemanda::$nmAtrFase, "OR");
						
						if(in_array($isConsultaAssinaturaSIM, $fase)){
							$not = "not";
							$notAssinaturaGeral = "";
							//remove o elemento para nao entrar na consulta abaixo
							$faseclone = removeElementoArray($faseclone, $isConsultaAssinaturaSIM);							
						}
						
						if(in_array($isConsultaAssinaturaNAO, $fase)){
							$not = "";
							$notAssinaturaGeral = "not";
							$faseclone = removeElementoArray($faseclone, $isConsultaAssinaturaNAO);
						}
						//varDumpAdmin($conector);
						
						$consultaAssinadoGeral = " AND $notAssinaturaGeral $consultaAssinadoGeral"; 
					}
					
					$strFiltroFase = getSQLBuscarStringCampoSeparador($faseclone, voDemanda::$nmAtrFase, $inOrAndFase);

					//varDumpAdmin($strFiltroFase);
					if($isConsultaAssinatura){
						$atributoTpDemanda = "$nmTabela.".voDemanda::$nmAtrTipo;						
						
						//$atributoAssinaturaContrato = "$nmTabelaContrato.".vocontrato::$nmAtrDtAssinaturaContrato;
						$atributoAssinaturaContrato = "$nmTabelaDadosDemandaContrato.".vocontrato::$nmAtrDtAssinaturaContrato;
						
						//com busca por assinatura
						//considera os dados do contrato de forma especifica
						$strFiltroFaseContrato = "($atributoTpDemanda = " . dominioTipoDemanda::$CD_TIPO_DEMANDA_CONTRATO ." AND $atributoAssinaturaContrato IS $not NULL)";
						if(isAtributoValido($strFiltroFase)){
							$strFiltroFase = "AND $strFiltroFase";
						}
						//para o caso de ter selecionado qq assinatura de demanda
						$strFiltroFase .= $consultaAssinadoGeral;
						//varDumpAdmin($strFiltroFase);
						
						$strFiltroFaseDemanda = "($atributoTpDemanda <> " . dominioTipoDemanda::$CD_TIPO_DEMANDA_CONTRATO ." $strFiltroFase)";
						$strFiltroFase = "($strFiltroFaseContrato OR $strFiltroFaseDemanda)";
						
						//varDumpAdmin($strFiltroFase);
					}
					//echo $strFiltroTpDemanda;
															
					$filtro = $filtro . $conector . $strFiltroFase;
					
					//varDumpAdmin($strFiltroFase);
					$conector  = "\n AND ";
		}
		
		$indocsck = $this->vodemanda->inDocumentos;
		if (isAtributoValido($indocsck)) {
		    if(!is_array($indocsck)){
		        $indocsck = explode("*", $indocsck);
		    }		    
		    $strFiltroCk = getSQLBuscarStringCampoSeparador($indocsck,
		            voDemanda::$nmAtrInDocumentos,
		            constantes::$CD_OPCAO_OR, true);
		    //function getSQLBuscarStringCampoSeparador($colecaoValores, $nmAtributo, $operador = "OR", $trazerColunaNulaSeExceto = true, $trazerSeNuloOuNenhumSelecionado=false)
		    $filtro = $filtro . $conector . $strFiltroCk;
		    $conector  = "\n AND "; 
		}
		
		$tpSolicCompra = $this->tpSolicCompra;
		if (isAtributoValido($tpSolicCompra)) {
			$strFiltroCaracteristicas = getSQLBuscarStringCampoSeparador($tpSolicCompra,
					voSolicCompra::$nmAtrTipo,
					$this->inOR_AND_Fase_compra);
			$filtro = $filtro . $conector . $strFiltroCaracteristicas;
			$conector  = "\n AND ";
		}
		
		$inCaracteristicasDemanda = $this->inCaracteristicasDemanda;
		//varDumpAdmin($inCaracteristicasDemanda);
		if (isAtributoValido($inCaracteristicasDemanda)) {
		    //echo "entrou1";
		    $inOrAndFase = $this->inOR_AND_Fase;
		    $strFiltroCaracteristicas = getSQLBuscarStringCampoSeparador($inCaracteristicasDemanda,
		            voDemanda::$nmAtrInCaracteristicas, $inOrAndFase);
		    $filtro = $filtro . $conector . $strFiltroCaracteristicas;
		    $conector  = "\n AND ";
		}
		
		$inCaracteristicasContrato = $this->inCaracteristicasContrato;
		if (isAtributoValido($inCaracteristicasContrato)) {
					//echo "entrou1";
					$inOrAndFase = $this->inOR_AND_Fase;
					$strFiltroCaracteristicas = getSQLBuscarStringCampoSeparador($inCaracteristicasContrato, 
								static::$NM_TABELA_DADOS_CONTRATO_DEMANDA . "." . vocontrato::$nmAtrInCaracteristicas, $inOrAndFase);
					$filtro = $filtro . $conector . $strFiltroCaracteristicas;
					$conector  = "\n AND ";
		}
		
		$inAtributosContratoInfo = $this->inAtributosContratoInfo;
		if (isAtributoValido($inAtributosContratoInfo) && ! $this->isAtributoArrayVazio ( $inAtributosContratoInfo )) {
			$strFiltroAtributos = getSQLBuscarAtributoSimOuNaoOuSeNulo (
					$inAtributosContratoInfo,
					static::getColecaoCheckBoxDadosAtributosContratoInfo($this->isHistorico()),
					constantes::$CD_OPCAO_AND,
					false);
			// echo $strFiltroTpDemanda;
			$filtro = $filtro . $conector . $strFiltroAtributos;
			$conector = "\n AND ";
		}
		
						
		$tpDemandaContrato = $this->vodemanda->tpDemandaContrato;
		//echo "tpdemandacontrato: $tpDemandaContrato";
		if ($tpDemandaContrato != null
				&& $tpDemandaContrato != ""
				&& !$this->isAtributoArrayVazio($tpDemandaContrato)) {
				
				//varDumpAdmin($tpDemandaContrato);
				$strFiltroTpDemanda = getSQLBuscarStringCampoSeparador($tpDemandaContrato, voDemanda::$nmAtrTpDemandaContrato, constantes::$CD_OPCAO_OR);
								
				//echo "teste".$strFiltroTpDemanda;
				$filtro = $filtro . $conector . $strFiltroTpDemanda;
				//throw new excecaoAtributoInvalido($strFiltroTpDemanda);
				$conector  = "\n AND ";
		}
		
		if($this->vodemanda->inTpDemandaReajusteComMontanteA != null){
			/*$reajuste = $this->vodemanda->inTpDemandaReajusteComMontanteA;
			$clausulaReajuste = " $nmTabela." .voDemanda::$nmAtrInTpDemandaReajusteComMontanteA . " = " . getVarComoString($this->vodemanda->inTpDemandaReajusteComMontanteA);			
			if($reajuste == dominioTipoReajuste::$CD_REAJUSTE_MONTANTE_A
					|| $reajuste == dominioTipoReajuste::$CD_REAJUSTE_MONTANTE_B){ 
				
						$clausulaReajuste .= " OR $nmTabela." .voDemanda::$nmAtrInTpDemandaReajusteComMontanteA
									. " = "
									. getVarComoString(dominioTipoReajuste::$CD_REAJUSTE_AMBOS)
						;				
			}
			$filtro = $filtro . $conector . "($clausulaReajuste)";*/		
			
			$filtro = $filtro . $conector
			. $nmTabela. "." .voDemanda::$nmAtrInTpDemandaReajusteComMontanteA;
			
			$temp = " = " . getVarComoString($this->vodemanda->inTpDemandaReajusteComMontanteA);
			$temp = $this->vodemanda->inTpDemandaReajusteComMontanteA == constantes::$CD_OPCAO_NENHUM?" IS NULL "
			        :($this->vodemanda->inTpDemandaReajusteComMontanteA == constantes::$CD_OPCAO_TEM?" IS NOT NULL ":$temp);
			$filtro .= $temp;					
			$conector  = "\n AND ";
		}
		
		if($this->vodemanda->cdSetor != null){
			$filtro = $filtro . $conector
			. $nmTabela. "." .voDemanda::$nmAtrCdSetor
			. " = "
					. $this->vodemanda->cdSetor
					;
		
					$conector  = "\n AND ";
		}
		
		if($this->vodemanda->texto != null){
			$texto = $this->vodemanda->texto;
			
			if($texto[0] == "!"){
				//echo "testte";
				$not = " NOT";
				$texto = substr($texto, 1);
			}
			
			//echo "tem texto";
			$filtro = $filtro . $conector
			. $nmTabela. "." .voDemanda::$nmAtrTexto
			/*. " LIKE '"
			. substituirCaracterSQLLike($this->vodemanda->texto)*/
			. "$not LIKE '%$texto%'";
			
			//echooAdmin($filtro);
		
			$conector  = "\n AND ";
		}
		
		if($this->vodemanda->cdSetorDestino != null){
			$cdSetorDestino = $this->vodemanda->cdSetorDestino;
			$isExceto = isAtributoValido($this->cdSetorAtualComboExceto) && (is_string($this->cdSetorAtualComboExceto) || $this->cdSetorAtualComboExceto);
			if(is_array($cdSetorDestino)){
			    $operadorDestino = "IN";
			    if($isExceto){
			        $operadorDestino = "NOT IN";
			    }
				$strComparacaoDestino = " $operadorDestino (" . getSQLStringFormatadaColecaoIN($cdSetorDestino) . ")";
			}else{
			    $operadorDestino = "=";
			    if($isExceto){
			        $operadorDestino = "<>";
			    }
			    
				$strComparacaoDestino = " $operadorDestino $cdSetorDestino";
			}
						
			$filtro = $filtro . $conector . $this->getSetorAtualSQLComparacao($nmTabela, $nmTabelaTramitacao, $strComparacaoDestino);
						
			$conector  = "\n AND ";
		}
		
		if(isAtributoValido($this->cdSetorAtualExcludente) && !$this->isAtributoArrayVazio($this->cdSetorAtualExcludente)){			
			$comparar = " <> " . $this->cdSetorAtualExcludente;
			if(is_array($this->cdSetorAtualExcludente)){
				$comparar = " NOT IN (" . getSQLStringFormatadaColecaoIN($this->cdSetorAtualExcludente) . ")";
			}
			
			$filtro = $filtro . $conector . $this->getSetorAtualSQLComparacao($nmTabela, $nmTabelaTramitacao, $comparar);			
														
			$conector  = "\n AND ";
		}
		
		if($this->cdSetorPassagem != null){
			$setorPassagem = $this->cdSetorPassagem;
			if(!is_array($setorPassagem)){
				$filtro = $filtro . $conector
				. static::getSQLSetorPassagem($nmTabela, $nmTabelaTramitacao, $this->cdSetorPassagem);
			}else{
				$conectorTemp  = " AND ";
				$filtroTemp =  "(";
				
				$temPeloMenosUm = false;
				foreach ($setorPassagem as $setor){
					if($setor != ""){
					//	echoo($setor);
						$filtroTemp .= static::getSQLSetorPassagem($nmTabela, $nmTabelaTramitacao, $setor) . $conectorTemp;
						$temPeloMenosUm = true;
					}
				}
				$filtroTemp = removerUltimaString($conectorTemp, $filtroTemp);
				$filtroTemp .= ") ";
				
				if($temPeloMenosUm){
					$filtro = $filtro . $conector . $filtroTemp;
					$conector  = "\n AND ";
				}				
			}			
		}		
		
		if($this->vodemanda->prioridade != null){
			$filtro = $filtro . $conector
			. $nmTabela. "." .voDemanda::$nmAtrPrioridade
			. " = "
					. $this->vodemanda->prioridade
					;
		
					$conector  = "\n AND ";
		}
			
		$situacaoDemanda = $this->vodemanda->situacao;
		if ($this->vodemanda->situacao != null 
				&& (!is_array($this->vodemanda->situacao) || (is_array($this->vodemanda->situacao) && !$this->isAtributoArrayVazio($this->vodemanda->situacao)))) {
						
			$comparar = " = '" . $this->vodemanda->situacao . "'";
			$colecaoAComparar = $this->vodemanda->situacao;
			
			//apenas para o caso de setarem no filtro situacao AFAZER
			if(!is_array($situacaoDemanda) && dominioSituacaoDemanda::$CD_SITUACAO_DEMANDA_A_FAZER == $situacaoDemanda){
				$colecaoAComparar = array($situacaoDemanda);				
			}			
			
			if(is_array($colecaoAComparar)){
				//acrescenta os itens que compoem o A FAZER
				if(in_array(dominioSituacaoDemanda::$CD_SITUACAO_DEMANDA_A_FAZER, $colecaoAComparar)){					
					$colecaoAComparar = array_merge($colecaoAComparar, array_keys(dominioSituacaoDemanda::getColecaoAFazer()));					
					$colecaoAComparar = removeElementoArray($colecaoAComparar, dominioSituacaoDemanda::$CD_SITUACAO_DEMANDA_A_FAZER);					
				}									
				$comparar = " IN (" . getSQLStringFormatadaColecaoIN($colecaoAComparar, true) . ")";
			}
				
			$filtro = $filtro . $conector . $nmTabela . "." . voDemanda::$nmAtrSituacao . $comparar;
				
			$conector = "\n AND ";
		}		
		
		$situacaoExceto = $this->situacaoExceto;		
		if ($situacaoExceto != null
				&& (!is_array($situacaoExceto) || (is_array($situacaoExceto) && !$this->isAtributoArrayVazio($situacaoExceto)))) {
	
					$comparar = " <> '" . $situacaoExceto . "'";
					$colecaoAComparar = $situacaoExceto;
						
					if(is_array($colecaoAComparar)){
						//acrescenta os itens que compoem o A FAZER
						if(in_array(dominioSituacaoDemanda::$CD_SITUACAO_DEMANDA_A_FAZER, $colecaoAComparar)){
							$colecaoAComparar = array_merge($colecaoAComparar, array_keys(dominioSituacaoDemanda::getColecaoAFazer()));
							$colecaoAComparar = removeElementoArray($colecaoAComparar, dominioSituacaoDemanda::$CD_SITUACAO_DEMANDA_A_FAZER);
						}
						$comparar = " NOT IN (" . getSQLStringFormatadaColecaoIN($colecaoAComparar, true) . ")";
					}
		
					$filtro = $filtro . $conector . $nmTabela . "." . voDemanda::$nmAtrSituacao . $comparar;
		
					$conector = "\n AND ";
		}
		
		if ($this->tipoExcludente != null && $this->tipoExcludente != "" && !$this->isAtributoArrayVazio($this->tipoExcludente)) {
			$comparar = " <> '" . $this->tipoExcludente. "'";
			if(is_array($this->tipoExcludente)){		
				$comparar = " NOT IN (" . getSQLStringFormatadaColecaoIN($this->tipoExcludente) . ")";
			}
		
			$filtro = $filtro . $conector . $nmTabela . "." . voDemanda::$nmAtrTipo . $comparar;		
			$conector = "\n AND ";
		}
		
		if($this->inComPAAPInstaurado != null){
			$comparacao = " IS NOT NULL ";
			if(!getAtributoComoBooleano($this->inComPAAPInstaurado)){
				$comparacao = " IS NULL ";
			}
				
			$filtro = $filtro . $conector
			. $nmTabelaPA . "." .voPA::$nmAtrCdPA
			. " $comparacao "
			;
		
			$conector  = "\n AND ";
		}
		
		if(isAtributoValido($this->inCdResponsavelUNCT)){
			$comparacao = " IS NOT NULL ";
			if(constantes::$CD_OPCAO_NENHUM == $this->inCdResponsavelUNCT){
				$comparacao = " IS NULL ";
			}			
			$filtro = $filtro . $conector
			. $nmTabela . "." .voDemanda::$nmAtrCdPessoaRespUNCT 
			. " $comparacao "
					;
		
					$conector  = "\n AND ";
		}		
				
		if(isAtributoValido($this->cdSetorVinculadoResponsavel)){ 
			$filtro = $filtro . $conector . $nmTabelaWPUsersUNCT . "." .voUsuarioInfo::$nmAtrCdSetorVinculo . "=" . getVarComoNumero($this->cdSetorVinculadoResponsavel);		
			$conector  = "\n AND ";
		}
		
		if(isAtributoValido($this->inMonitorar)){			
			if($this->inMonitorar != voDemanda::$CD_MONITORAR_POR_DATA){
				if($this->inMonitorar == constantes::$CD_SIM){
					$filtroTempx = " $nmTabela." .voDemanda::$nmAtrInMonitorar . " = 'S'";
				}else{
					$filtroTempx = " ($nmTabela." .voDemanda::$nmAtrInMonitorar . " = 'N'"
							. " OR $nmTabela." .voDemanda::$nmAtrInMonitorar . " IS NULL)";
				}
			}else{
				$filtroTempx = " ($nmTabela." .voDemanda::$nmAtrInMonitorar . " = 'S'";
				$conectorInterno  = "\n AND ";
				//valida se o campo data de inicio de monitoramento foi preenchido
				$filtroTempx .= " $conectorInterno ($nmTabela." . voDemanda::$nmAtrDtMonitoramento . " IS NULL"
						." OR ($nmTabela." . voDemanda::$nmAtrDtMonitoramento . " IS NOT NULL"
								." AND $nmTabela.". voDemanda::$nmAtrDtMonitoramento . " <= DATE(NOW())))";
				$conectorInterno  = "\n AND ";
				
				if($this->numPrazoMonitorar != null){
					$filtroTempx .= " $conectorInterno "
					. filtroConsultarDemandaGestao::getSQLNuTempoUltimaTram($nmTabelaTramitacao, $nmTabela)
					. " >= " . vodemanda::$NUM_PRAZO_MONITORAMENTO;
					$conectorInterno  = "\n AND ";
				}		
				
				$filtroTempx .= ")";
				$conectorInterno = "";				
			}
		
						
			$filtro = $filtro . $conector . "$filtroTempx";
			
			$conector  = "\n AND ";		

		}
		
		if(isAtributoValido($this->inDemandaContratoPresumidaNaoConcluida)){
			$inDemandaContratoNaoConc = $this->inDemandaContratoPresumidaNaoConcluida;
			if($inDemandaContratoNaoConc == constantes::$CD_SIM){
				$arrayfase = dominioFaseDemanda::getColecaoFaseContratoAssinado();
				$filtro = $filtro . $conector . "($nmTabelaDadosDemandaContrato." . vocontrato::$nmAtrDtAssinaturaContrato . " IS NULL ";
				$filtro .= " AND NOT " . getSQLBuscarStringCampoSeparador($arrayfase, voDemanda::$nmAtrFase, " OR ");

				$filtro .= ")";				
				
			}

			$conector  = "\n AND ";
		}
		
		if($this->inSEI != null){			
			$numCaracteres = constantes::$TAMANHO_CARACTERES_PRT;
			if(getAtributoComoBooleano($this->inSEI)){
				$numCaracteres = constantes::$TAMANHO_CARACTERES_SEI;
			}
				
			$filtro = $filtro . $conector
			. " EXISTS (SELECT 'X' FROM " . $nmTabelaTramitacao
			. " WHERE "
					. $nmTabela . "." . voDemanda::$nmAtrAno . "=" . $nmTabelaTramitacao. "." . voDemandaTramitacao::$nmAtrAno
					. " AND " . $nmTabela . "." . voDemanda::$nmAtrCd . "=" . $nmTabelaTramitacao. "." . voDemandaTramitacao::$nmAtrCd
					. " AND LENGTH($nmTabelaTramitacao." . voDemandaTramitacao::$nmAtrProtocolo
					. ") =  $numCaracteres)\n";
						
			$conector  = "\n AND ";
		}
		
		if ($this->prioridadeExcludente != null && !$this->isAtributoArrayVazio($this->prioridadeExcludente)) {
			$comparar = " <> '" . $this->prioridadeExcludente. "'";
			if(is_array($this->prioridadeExcludente)){
				$comparar = " NOT IN (" . getSQLStringFormatadaColecaoIN($this->prioridadeExcludente, true) . ")";
			}
		
			$filtro = $filtro . $conector . $nmTabela . "." . voDemanda::$nmAtrPrioridade . $comparar;
		
			$conector = "\n AND ";
		}
		
		if($this->dtUltMovimentacaoInicial != null){			
			$filtro = $filtro . $conector . static::getSQLDataDemandaMovimentacao($this->dtUltMovimentacaoInicial, ">=", $this->isHistorico());
		
			$conector  = "\n AND ";
		}
		
		if($this->dtUltMovimentacaoFinal != null){
			$filtro = $filtro . $conector . static::getSQLDataDemandaMovimentacao($this->dtUltMovimentacaoFinal, "<=", $this->isHistorico());		
			$conector  = "\n AND ";
		}
		
		if($this->dtReferenciaInicial != null){
			$filtro = $filtro . $conector 
			. "$nmTabela." . voDemanda::$nmAtrDtReferencia . " >= " . getVarComoDataSQL($this->dtReferenciaInicial);
		
			$conector  = "\n AND ";
		}
		
		if($this->dtReferenciaFinal != null){
			$filtro = $filtro . $conector
			. "$nmTabela." . voDemanda::$nmAtrDtReferencia . " <= " . getVarComoDataSQL($this->dtReferenciaFinal);
		
			$conector  = "\n AND ";
		}
				
		if($this->cdSetorImplementacaoEconti != null){
			if($this->cdSetorImplementacaoEconti == dominioSetor::$CD_SETOR_UNCT){
				$filtro = $filtro . $conector . static::getSQLDataDemandaMovimentacao("01/02/2019", ">=");
			}
			
			$conector  = "\n AND ";
		}
		
		$prtfiltro = $this->vodemanda->prt;
		if($prtfiltro != null){
		    $atributotemp = "$nmTabela." . voDemanda::$nmAtrProtocolo;
		    if(is_array($prtfiltro)){
		        $strcolecaoPRT = getSQLStringFormatadaColecaoIN($prtfiltro, true);
		        $filtro = $filtro . $conector . " $atributotemp IN ($strcolecaoPRT)";
		    }else{
    			$sqlFiltroPRTPrincipal = "$atributotemp LIKE '%"			
    			        . voDemandaTramitacao::getNumeroPRTSemMascara($prtfiltro,false)
    			. "%'";
    			
    			$filtro = $filtro . $conector
    			. "($sqlFiltroPRTPrincipal OR EXISTS (SELECT 'X' FROM " . $nmTabelaTramitacao
    			. " WHERE " 
    			. $nmTabela . "." . voDemanda::$nmAtrAno . "=" . $nmTabelaTramitacao. "." . voDemandaTramitacao::$nmAtrAno
    			. " AND " . $nmTabela . "." . voDemanda::$nmAtrCd . "=" . $nmTabelaTramitacao. "." . voDemandaTramitacao::$nmAtrCd
    			. " AND " . $nmTabelaTramitacao. "." . voDemandaTramitacao::$nmAtrProtocolo 
    			. " LIKE '%"			
    			        . voDemandaTramitacao::getNumeroPRTSemMascara($prtfiltro,false)
    			. "%'))\n";
		    }
		
			$conector  = "\n AND ";
		}
		
		if($this->vodemanda->cdPessoaRespATJA != null){
			$filtro = $filtro . $conector
			. $nmTabela. "." .voDemanda::$nmAtrCdPessoaRespATJA;
			
			$temp = " = " . $this->vodemanda->cdPessoaRespATJA;			
			$temp = $this->vodemanda->cdPessoaRespATJA == constantes::$CD_OPCAO_NENHUM?" IS NULL ":$temp;
			$filtro .= $temp;
		
			$conector  = "\n AND ";
		}		
		
		if($this->vodemanda->cdPessoaRespUNCT != null){				
			$filtro = $filtro . $conector
			. $nmTabela. "." .voDemanda::$nmAtrCdPessoaRespUNCT;
				
			$temp = " = " . $this->vodemanda->cdPessoaRespUNCT;
			$temp = $this->vodemanda->cdPessoaRespUNCT == constantes::$CD_OPCAO_NENHUM?" IS NULL "
					:($this->vodemanda->cdPessoaRespUNCT == constantes::$CD_OPCAO_TEM?" IS NOT NULL ":$temp);			
			$filtro .= $temp;
		
			$conector  = "\n AND ";
		}
		
		$cdPessoaRevisor = $this->vodemanda->cdPessoaRespRevisor;
		if(isAtributoValido($cdPessoaRevisor)){
			$filtro = $filtro . $conector
			. $nmTabela. "." .voDemanda::$nmAtrCdPessoaRespRevisor;
			
			$temp = " = $cdPessoaRevisor";
			$temp = $cdPessoaRevisor == constantes::$CD_OPCAO_NENHUM ? " IS NULL "
					: ($cdPessoaRevisor == constantes::$CD_OPCAO_TEM?" IS NOT NULL " :$temp)
					;								
			$filtro .= $temp;
			$conector  = "\n AND ";
		}		
		
		$cdPessoaApoio = $this->vodemanda->cdPessoaRespApoio;
		if(isAtributoValido($cdPessoaApoio)){
			$filtro = $filtro . $conector
			. $nmTabela. "." .voDemanda::$nmAtrCdPessoaRespApoio;
				
			$temp = " = $cdPessoaApoio";
			$temp = $cdPessoaApoio == constantes::$CD_OPCAO_NENHUM ? " IS NULL "
					: ($cdPessoaApoio == constantes::$CD_OPCAO_TEM?" IS NOT NULL " :$temp)
					;
					$filtro .= $temp;
					$conector  = "\n AND ";
		}
		
		$dtAssinaturaContrato = $this->vocontrato->dtAssinatura; 
		if(isAtributoValido($dtAssinaturaContrato)){
			if($dtAssinaturaContrato == constantes::$CD_CAMPO_NULO || $dtAssinaturaContrato == constantes::$CD_CAMPO_NAO_NULO){
				$filtro = $filtro . $conector
				. "$nmTabelaDadosDemandaContrato." .vocontrato::$nmAtrDtAssinaturaContrato
				. " IS $dtAssinaturaContrato ";				
			}else {
				$filtro = $filtro . $conector
				. "$nmTabelaDadosDemandaContrato." .vocontrato::$nmAtrDtAssinaturaContrato
				. " = "
				. getVarComoData($dtAssinaturaContrato);
				;
			}
			$conector  = "\n AND ";
		}
		
		if($this->vocontrato->objeto != null){
			$filtro = $filtro . $conector
			. "$nmTabelaDadosDemandaContrato." .vocontrato::$nmAtrObjetoContrato
			. " LIKE '%"
					. $this->vocontrato->objeto 
					. "%'"
					;
		
					$conector  = "\n AND ";
		}
		
		//varDumpAdmin($this->vocontrato);
		if($this->vocontrato->anoContrato != null){
			$filtro = $filtro . $conector
			. $nmTabelaDemandaContrato. "." .voDemandaContrato::$nmAtrAnoContrato
			. " = "
					. $this->vocontrato->anoContrato 
					;
		
					$conector  = "\n AND ";
		}
		
		if($this->vocontrato->cdContrato != null){
			$filtro = $filtro . $conector
			. $nmTabelaDemandaContrato. "." .voDemandaContrato::$nmAtrCdContrato
			. " = "
					. $this->vocontrato->cdContrato
					;
		
					$conector  = "\n AND ";
		}
		
		if($this->vocontrato->tipo != null){
			$filtro = $filtro . $conector
			. $nmTabelaDemandaContrato. "." .voDemandaContrato::$nmAtrTipoContrato
			. " = "
					. getVarComoString($this->vocontrato->tipo)
					;
		
					$conector  = "\n AND ";
		}
		
		$tipoContratoExcludente = $this->tipoContratoExcludente;
		if (isAtributoValido($tipoContratoExcludente)) {		            
		    $comparar = " <> '" . $tipoContratoExcludente . "'";
		    $colecaoAComparar = $tipoContratoExcludente;
		    if(is_array($tipoContratoExcludente)){
		        $comparar = " NOT IN (" . getSQLStringFormatadaColecaoIN($colecaoAComparar, true) . ")";
		    }
		    
		    $filtro = $filtro . $conector . $nmTabelaDemandaContrato . "." . voDemandaContrato::$nmAtrTipoContrato . $comparar;
		    $conector = "\n AND ";
		}
		
		$cdEspecieContratoExcludente = $this->cdEspecieContratoExcludente;
		if (isAtributoValido($cdEspecieContratoExcludente)) {
		    $comparar = " <> '" . $cdEspecieContratoExcludente . "'";
		    $colecaoAComparar = $cdEspecieContratoExcludente;
		    if(is_array($cdEspecieContratoExcludente)){
		        $comparar = " NOT IN (" . getSQLStringFormatadaColecaoIN($colecaoAComparar, true) . ")";
		    }
		    
		    $filtro = $filtro . $conector . $nmTabelaDemandaContrato . "." . voDemandaContrato::$nmAtrCdEspecieContrato . $comparar;
		    $conector = "\n AND ";
		}
		
		        		
		$filtrofonterecurso = static::getSQLFonteRecursoTermo($this->inFonteRecurso, $nmTabelaDemandaContrato);
		if(isAtributoValido($filtrofonterecurso)){
		    $filtro = $filtro . $conector . $filtrofonterecurso;
		    $conector = "\n AND ";		    
		}
				
		$tpcontratoexcludente = $this->tipoContratoExcludente; 
		if (isAtributoValido($tpcontratoexcludente)) {
			$comparar = " <> '$tpcontratoexcludente'";
			if(is_array($tpcontratoexcludente)){
				$comparar = " NOT IN (" . getSQLStringFormatadaColecaoIN($tpcontratoexcludente, true) . ")";
			}		
			$filtro = $filtro . $conector . $nmTabelaDemandaContrato . "." . voDemandaContrato::$nmAtrTipoContrato . $comparar;		
			$conector = "\n AND ";
		}		
		
		if($this->vocontrato->cdEspecie != null){
			$filtro = $filtro . $conector
			. $nmTabelaDemandaContrato. "." .voDemandaContrato::$nmAtrCdEspecieContrato
			. " = "
					. getVarComoString($this->vocontrato->cdEspecie)
					;
		
					$conector  = "\n AND ";
		}
		
		if($this->vocontrato->sqEspecie != null){
			$filtro = $filtro . $conector
			. $nmTabelaDemandaContrato. "." .voDemandaContrato::$nmAtrSqEspecieContrato
			. " = "
					. getVarComoNumero($this->vocontrato->sqEspecie)
					;
		
					$conector  = "\n AND ";
		}
		
		
		//echo $this->vocontrato->cdAutorizacao; 
		if(isAtributoValido($this->vocontrato->cdAutorizacao)){
			$strComparacao = "COALESCE (" . $nmTabelaContratoInfo . "." . voContratoInfo::$nmAtrCdAutorizacaoContrato 
							. "," 
							. $nmTabelaContrato . "." . voContrato::$nmAtrCdAutorizacaoContrato . ")";
			
			if(!is_array($this->vocontrato->cdAutorizacao)){
				$filtro = $filtro . $conector
				//. $nmTabelaContrato. "." .vocontrato::$nmAtrCdAutorizacaoContrato
				. $strComparacao
				. " = "
						. $this->vocontrato->cdAutorizacao
						;				
			}else{
				
				$colecaoAutorizacao = $this->vocontrato->cdAutorizacao;				
				$filtro = $filtro . $conector . $strComparacao . voContratoInfo::getOperacaoFiltroCdAutorizacaoOR_AND($colecaoAutorizacao, $this->inOR_AND);
				
			}			
			
			$conector  = "\n AND ";
		}
		
		if($this->nmContratada != null){
			$filtro = $filtro . $conector
			//. "($nmTabelaPessoaContrato." .vopessoa::$nmAtrNome
			. "(". getSQLNmContratada(false)
			. " LIKE '%"
			. $this->nmContratada
			. "%'"
			/*. " OR $nmTabela." .voDemanda::$nmAtrTexto
			. " LIKE '%"
			. $this->nmContratada
			. "%')"*/
			. ")"
			;		
			$conector  = "\n AND ";
		
		}
		
		if($this->docContratada != null){
			$filtro = $filtro . $conector
			. $nmTabelaPessoaContrato. "." .vopessoa::$nmAtrDoc
			. " = '"
					. documentoPessoa::getNumeroDocSemMascara($this->docContratada)
					. "'"
							;
							$conector  = "\n AND ";
		
		}
		
		if($this->cdDemandaInicial != null){
			$filtro = $filtro . $conector
			. $nmTabela . "." .voDemanda::$nmAtrCd
			. " >= "
					. $this->cdDemandaInicial;
					$conector  = "\n AND ";
		
		}
		
		if($this->cdDemandaFinal != null){
			$filtro = $filtro . $conector
			. $nmTabela . "." .voDemanda::$nmAtrCd
			. " <= "
					. $this->cdDemandaFinal;
					$conector  = "\n AND ";
		
		}
		
		if($this->vlGlobalInicial != null){
			$filtro = $filtro . $conector
			. $nmTabelaContrato . "." .vocontrato::$nmAtrVlGlobalContrato
			. " >= "
					. getVarComoDecimal($this->vlGlobalInicial);
					$conector  = "\n AND ";
		
		}
		
		if($this->vlGlobalFinal != null){
			$filtro = $filtro . $conector
			. $nmTabelaContrato . "." .vocontrato::$nmAtrVlGlobalContrato
			. " <= "
					. getVarComoDecimal($this->vlGlobalFinal);
					$conector  = "\n AND ";
		
		}
		
		if(isAtributoValido($this->qtDiasLimiteAssinaturaPrazoProposta)){
			$atributo = voContratoInfo::$nmAtrDtLimiteContratacao;
			$filtro = $filtro . $conector . "($atributo" . " IS NULL OR " .getDataSQLSomaDias("DATE(NOW())", $this->qtDiasLimiteAssinaturaPrazoProposta) . " >= $atributo)";
			$conector  = "\n AND ";
		}
		
		if($this->cdClassificacaoContrato != null){
			$filtro = $filtro . $conector
			. $nmTabelaContratoInfo . "." .voContratoInfo::$nmAtrCdClassificacao
			. " = "
			. getVarComoNumero($this->cdClassificacaoContrato);
			$conector  = "\n AND ";
		
		}

		if($this->inPrazoProrrogacao != null){
			$filtro = $filtro . $conector
			. $nmTabelaContratoInfo . "." .voContratoInfo::$nmAtrInPrazoProrrogacao
			. " = " . getVarComoNumero($this->inPrazoProrrogacao);
					$conector  = "\n AND ";
		
		}		
		
		$pendencias = $this->inPendenciasInfo;
		if (isAtributoValido($pendencias)) {
		    if(!is_array($pendencias)){
		        $pendencias = explode("*", $pendencias);
		    }
		    
		    $strFiltroPendencias = getSQLBuscarStringCampoSeparador($pendencias,
		            voContratoInfo::$nmAtrInPendencias,
		            constantes::$CD_OPCAO_OR);
		    $filtro = $filtro . $conector . $strFiltroPendencias;
		    $conector  = "\n AND ";
		}
		
		if (isAtributoValido($this->inMaoDeObra)) {
		    $filtro = $filtro . $conector
		    . $nmTabelaContratoInfo. "." .voContratoInfo::$nmAtrInMaoDeObra;
		    
		    $temp = " = " . getVarComoString($this->inMaoDeObra);
		    $temp = $this->inMaoDeObra == constantes::$CD_OPCAO_NENHUM?" IS NULL "
		            :($this->inMaoDeObra == constantes::$CD_OPCAO_TEM?" IS NOT NULL ":$temp);
		    $filtro .= $temp;
		            $conector  = "\n AND ";
		}
		
		$cdRegramento = $this->cdRegramentoPL;
		if (isAtributoValido($cdRegramento)) {
		    $filtro = $filtro . $conector . voContratoInfo::$nmAtrCdRegramentoPL . "=" . getVarComoString($cdRegramento);
		}
		
		if($this->inContratoComDtPropostaVencida != null){
			/*if($this->vocontrato->dtProposta == null){
				throw new excecaoGenerica("Consulta data proposta futura: campo obrigatório: vocontrato->dtproposta.");
			}*/

			//a data da comparacao eh a data de hoje
			$dtReferencia = getVarComoDataSQL(getDataHoje());
			//$dtReferencia = getVarComoDataSQL($this->vocontrato->dtProposta);
			$atributoDataReajuste = "COALESCE($nmTabelaContratoInfo" . "." .voContratoInfo::$nmAtrDtBaseReajuste 
						. ",$nmTabelaContratoInfo." . voContratoInfo::$nmAtrDtProposta 
						. ",$nmTabelaContrato ." . vocontrato::$nmAtrDtAssinaturaContrato
						.")";
			//$nmAtributoDataProposta = $nmTabelaContratoInfo . "." .voContratoInfo::$nmAtrDtProposta;
			$dtPropostaPAram = $atributoDataReajuste;
			//CONSIDERA 1 ANO ANTES DO ATUAL: isto porque quando houver diferenca de um ano, o DATEDIFF usado no metodo getDataSQLDiferencaAnos abaixo, trara
			//mais que 365 dias...dai tem-se que a operacao datediff/365 será maior que 1!!! e o valor da 'operacao' serah maior que zero, na validacao abaixo
			$ano = "YEAR($dtReferencia)-1";
			$mes = "MONTH($dtPropostaPAram)";
			//considera o dia 15 do mes como dia limite para obtencao do indice de reajuste exigido por lei
			//ver data da liberacao dos indices em https://www.indiceseindicadores.com.br/inpc/
			//dai que foi usado o dia 15 como media
			$dia = "15";			
			//$dia = "DAY($dtPropostaPAram)";
			$dtPropostaPAram = getDataSQLFormatada($ano,$mes, $dia);
			
			//echo "$dtReferencia";						
			//se a diferenca de anos for zero, quer dizer que nao ha diferenca de 1 ano
			//nesse caso, o vencimento da data da proposta nao ocorreu, nao podendo ser a demanda analisada para fins de reajuste
			if(getAtributoComoBooleano($this->inContratoComDtPropostaVencida)){
				//desejam-se as demandas com propostas vencidas
				$operacao = " > 0 ";
			}else{
				//desejam-se as demandas com propostas a vencer
				$operacao = " = 0 ";
			}			
			
			//se a data da proposta for nula, exibe o alerta de todo o jeito, ate que ela seja preenchida
			//ainda verifica se tem ou nao montanteA, caso tenha, traz a demanda pois ela sera analisada de imediato
			//se nao tiver montanteA, trarah apenas em caso positivo de aniversario da data da proposta
			$conjuntoSQLMontanteA = "'".dominioTipoReajuste::$CD_REAJUSTE_AMBOS."','" . dominioTipoReajuste::$CD_REAJUSTE_MONTANTE_A . "'"; 
			$conjuntoSQLMontanteB = "'".dominioTipoReajuste::$CD_REAJUSTE_OUTROS 
									."','" . dominioTipoReajuste::$CD_REAJUSTE_AMBOS
									."','" . dominioTipoReajuste::$CD_REAJUSTE_MONTANTE_B 
									. "'";
			
			$nmAtributoInTpDemandaReajusteComMontanteA = voDemanda::$nmAtrInTpDemandaReajusteComMontanteA; 
			$sqlTrazerTipoReajusteComMontanteA =  " $nmAtributoInTpDemandaReajusteComMontanteA IN ($conjuntoSQLMontanteA) ";
			$sqlTrazerTipoReajusteComMontanteB = " $nmAtributoInTpDemandaReajusteComMontanteA IN ($conjuntoSQLMontanteB) ";
			
			/*$sqlIsDemandaSAD =
					"($nmTabela." . voDemanda::$nmAtrTpDemandaContrato . "=".dominioTipoDemandaContrato::$CD_TIPO_REAJUSTE
					. " AND "
					. "$nmTabelaContratoInfo." . voContratoInfo::$nmAtrCdClassificacao . "<>".dominioClassificacaoContrato::$CD_LOCACAO_IMOVEL
					. " AND "
					. $this->getSQLInternoIsDemandaSAD($nmTabelaContratoInfo, $nmTabelaContrato)
					. ")";*/
			
			//para demandas SAD nao ha preocupacao de listar aqui
			//pois elas aparecerao no lugar especifico de DEMANDAS SAD PRIORIZADAS
			$filtro = $filtro . $conector
			. " (
				$atributoDataReajuste IS NULL 
				OR 
				$nmAtributoInTpDemandaReajusteComMontanteA IS NULL 
				OR 
				$sqlTrazerTipoReajusteComMontanteA 
				OR 
				($sqlTrazerTipoReajusteComMontanteB AND "
				//basta comparar se o mes da data de referencia (hoje) eh maior ou igual ao mes da data de comparacao
				//se for, significa que o tempo necessario para se ter o calculo do indice, que eh de 1 ano, ja passou
				//. " MONTH($dtReferencia) >= MONTH($dtPropostaPAram) "
				// verifica se transcorreu 1 ano da data base de reajuste
				. getDataSQLDiferencaAnos($dtPropostaPAram, $dtReferencia)
				// . $operacao
				. ")) ";
			
			$conector  = "\n AND ";
		}
						
		if($this->inRetornarReajusteSeLocacaoImovel != null && !getAtributoComoBooleano($this->inRetornarReajusteSeLocacaoImovel)){
			$filtro = $filtro . $conector
			. " NOT ($nmTabela." .voDemanda::$nmAtrTipo 
			. " = "
			. dominioTipoDemanda::$CD_TIPO_DEMANDA_CONTRATO_REAJUSTE
			. " AND $nmTabelaContratoInfo." .voContratoInfo::$nmAtrCdClassificacao
			. " IS NOT NULL "
			. " AND $nmTabelaContratoInfo." .voContratoInfo::$nmAtrCdClassificacao
			. " = "
			. dominioClassificacaoContrato::$CD_LOCACAO_IMOVEL
			. ")";
					$conector  = "\n AND ";
		
		}
		
		$nmtabelaARP = voARP::getNmTabela();
		if (isAtributoValido($this->inTemARP)) {
		    $not = "";
		    $nmatributotemp = "$nmtabelaARP.".voARP::$nmAtrCdOrgaoGestor;
		    if ($this->inTemARP == constantes::$CD_SIM) {
		        $not = "NOT";
		        $filtrocomplementar = " AND $nmatributotemp <> '' AND $nmatributotemp <> " . constantes::$CD_OPCAO_NENHUM_INTEIRO;
		    }
		    $filtroTemp = "($nmatributotemp IS $not NULL $filtrocomplementar)";
		    
		    $filtro = $filtro . $conector . $filtroTemp;
		    
		    $conector = "\n AND ";
		}
		
		if($this->voARP->cdOrgaoGestor != null){
		    $coalesceatrib = "$nmtabelaARP.".voARP::$nmAtrCdOrgaoGestor;
		    $filtro = $filtro . $conector
		    . $coalesceatrib
		    . " = "
		            . $this->voARP->cdOrgaoGestor
		            ;
		            
		            $conector  = "\n AND ";
		}
		
		if($this->voARP->ano != null){
		    $coalesceatrib = voARP::$nmAtrAno;
		    $filtro = $filtro . $conector
		    . $coalesceatrib
		    . " = "
		            . $this->voARP->ano
		            ;
		            
		            $conector  = "\n AND ";
		}
		
		if($this->voARP->cd != null){
		    $coalesceatrib = voARP::$nmAtrCd;
		    $filtro = $filtro . $conector
		    . $coalesceatrib
		    . " = "
		            . $this->voARP->cd
		            ;
		            
		            $conector  = "\n AND ";
		}				
		
		if($this->voproclic->cd != null){
		    //$coalesceatrib = getSQLCOALESCE(array("$nmTabelaDemandaPL." . voDemandaPL::$nmAtrCdProcLic, "$nmTabelaDadosDemandaContrato.".vocontrato::$nmAtrCdProcessoLicContrato));
		    $coalesceatrib = getSQLCOALESCE(
		            array(
		                    "$nmTabelaContratoInfo.".voProcLicitatorio::$nmAtrCd
		                    , "$nmTabelaDemandaPL." . voDemandaPL::$nmAtrCdProcLic
		                    , "$nmTabelaDadosDemandaContrato.".vocontrato::$nmAtrCdProcessoLicContrato
		            )
		            );
			$filtro = $filtro . $conector
			. $coalesceatrib
			. " = "
					. $this->voproclic->cd
					;
		
					$conector  = "\n AND ";
		}
		
		if($this->voproclic->ano != null){
		    //$coalesceatrib = getSQLCOALESCE(array("$nmTabelaDemandaPL." . voDemandaPL::$nmAtrAnoProcLic, "$nmTabelaDadosDemandaContrato.".vocontrato::$nmAtrAnoProcessoLicContrato));
		    $coalesceatrib = getSQLCOALESCE(
		            array(
		                    "$nmTabelaContratoInfo.".voProcLicitatorio::$nmAtrAno
		                    , "$nmTabelaDemandaPL." . voDemandaPL::$nmAtrAnoProcLic
		                    , "$nmTabelaDadosDemandaContrato.".vocontrato::$nmAtrAnoProcessoLicContrato
		            )
		            );
		    
			$filtro = $filtro . $conector
			. $coalesceatrib
			. " = "
					. $this->voproclic->ano
					;
		
					$conector  = "\n AND ";
		}
		
		if($this->voproclic->cdModalidade != null){
		    $coalesceatrib = getSQLCOALESCE(
		            array(
		                    "$nmTabelaContratoInfo.".voProcLicitatorio::$nmAtrCdModalidade
		                    , "$nmTabelaDemandaPL." . voDemandaPL::$nmAtrCdModalidadeProcLic 
		                    , "$nmTabelaDadosDemandaContrato.".vocontrato::$nmAtrCdModalidadeProcessoLicContrato
		            )
		            );
		    
		    $checkExceto = isAtributoValido($this->inExcetoModalidadePL);
		    $valor = $this->voproclic->cdModalidade;
		    $operacao = " = ";
		    if($checkExceto){
		        $operacao = " <> ";
		    }
	    
		    $filtro = $filtro . $conector . $coalesceatrib . $operacao . getVarComoString($valor);		
		    $conector  = "\n AND ";
		}
		
		if($this->voproclic->cdCPL != null){
			$filtro = $filtro . $conector
			. $nmTabelaProcLic . "." .voProcLicitatorio::$nmAtrCdCPL
			. " = "
					. getVarComoNumero($this->voproclic->cdCPL)
					;
		
					$conector  = "\n AND ";
		}
		
		if($this->voproclic->cdOrgaoResponsavel != null){
			$filtro = $filtro . $conector
			. $nmTabelaContratoInfo . "." .voContratoInfo::$nmAtrCdPLOrgaoSetor
			. " = "
					. getVarComoNumero($this->voproclic->cdOrgaoResponsavel)
					;
		
					$conector  = "\n AND ";
		}
		
		if($this->voPA->cdPA != null){
			$filtro = $filtro . $conector
			. $nmTabelaPA . "." .voPA::$nmAtrCdPA
			. " = "
					. $this->voPA->cdPA
					;
		
					$conector  = "\n AND ";
		}
		
		if($this->voPA->anoPA != null){
			$filtro = $filtro . $conector
			. $nmTabelaPA . "." .voPA::$nmAtrAnoPA
			. " = "
					. $this->voPA->anoPA
					;
		
					$conector  = "\n AND ";
		}
		
		if($this->nuTempoVidaMinimo != null){
			$filtro = $filtro . $conector
			. filtroConsultarDemandaGestao::getSQLNuTempoVida($nmTabela)
			. " >= "
					. $this->nuTempoVidaMinimo
					;
		
					$conector  = "\n AND ";
		}
		
		if($this->nuTempoVidaMinimoUltimaTram != null){
			$filtro = $filtro . $conector
			. filtroConsultarDemandaGestao::getSQLNuTempoUltimaTram($nmTabelaTramitacao, $nmTabela)
			. " >= "
					. $this->nuTempoVidaMinimoUltimaTram
					;
		
					$conector  = "\n AND ";
		}
		
		if($this->qtdDiasParaVencimento != null){
			$colunaAComparar = vocontrato::getNmTabela() . "." . vocontrato::$nmAtrDtVigenciaFinalContrato;			
			$nmAtributoDataNotificacao = getDataSQLDiferencaDias(getVarComoDataSQL(getDataHoje()), $colunaAComparar);
			
			$filtro = $filtro . $conector . "$nmAtributoDataNotificacao >=0 AND $nmAtributoDataNotificacao <= $this->qtdDiasParaVencimento";
		
			$conector  = "\n AND ";
		}		
				
		//VERIFICA SE A DATA DO CONTRATO DA DEMANDA JA FOI ULTRaPASSADA - o contrato estah atrasado e sob risco
		if(isAtributoValido($this->inDemandasContratosAVencer) && getAtributoComoBooleano($this->inDemandasContratosAVencer)){
			
			$arrayNomesAtributos = static::getNmAtributosDataACompararDemandasContratoAVencer();
			$nmAtrDataAcompararContratoDemanda = $arrayNomesAtributos[0];
			$nmAtrDataAcompararContratoMAX = $arrayNomesAtributos[1];
			$dataAcomparar = getVarComoDataSQL(somarOuSubtrairDiasNaData(getDataHoje(), constantes::$qts_dias_ALERTA_DEMANDA_CONTRATO_AVENCER));
			//echo $dataAcomparar;
			
			$sqlEspeciePermitida = "$nmTabelaDemandaContrato.". vocontrato::$nmAtrCdEspecieContrato 
			. " IN (" 
			. getSQLStringFormatadaColecaoIN(dominioEspeciesContrato::getColecaoTermosQuePodemAlterarVigencia(), true)
			. ") AND ";
			
			$filtro = $filtro . $conector
			."($sqlEspeciePermitida"
			."(($nmAtrDataAcompararContratoDemanda IS NOT NULL AND $nmAtrDataAcompararContratoDemanda <= $dataAcomparar)" 
			. " OR "	
			. "($nmAtrDataAcompararContratoDemanda IS NULL AND $nmAtrDataAcompararContratoMAX <= $dataAcomparar)" 
			. "))"	
			;
		
			$conector  = "\n AND ";
		}
		
		//vigencia do contrato
		if (isAtributoValido($this->tpVigencia) && $this->tpVigencia != constantes::$CD_OPCAO_TODOS) {
			$nmcoldtinicio = vocontrato::$nmAtrDtVigenciaInicialContrato;
			$nmcoldtfim = vocontrato::$nmAtrDtVigenciaFinalContrato;
			//echo "tpvigencia-" . $this->tpVigencia;
			if ($this->tpVigencia == dominioTpVigencia::$CD_OPCAO_VIGENTES) {
				$filtroTempstr = getSQLDataVigenteSqSimples( $nmTabelaContrato, $nmcoldtinicio, $nmcoldtfim );
				$filtroTempstr = "($filtroTempstr OR "
				. filtroManterContrato::getSQLFiltroContratoDataFimVigenciaPermiteNulo("$nmTabelaContrato.$nmcoldtfim","$nmTabelaContrato." . vocontrato::$nmAtrTipoContrato)
				. ")";
				
				$filtro = $filtro . $conector . $filtroTempstr;
				
			} else if ($this->tpVigencia == dominioTpVigencia::$CD_OPCAO_NAO_VIGENTES) {
				$filtro = $filtro . $conector . getSQLDataNaoVigenteSqSimples ( $nmTabelaContrato, $nmcoldtinicio, $nmcoldtfim );
			} else if ($this->tpVigencia == dominioTpVigencia::$CD_OPCAO_VIGENCIA_VALIDA) {
				$filtroTempstr = getSQLFiltroDataValidaNaoVazia ("$nmTabelaContrato." . vocontrato::$nmAtrDtVigenciaFinalContrato);
				$filtro = $filtro . $conector . $filtroTempstr;
			} else if ($this->tpVigencia == dominioTpVigencia::$CD_OPCAO_VIGENCIA_INVALIDA) {
				$filtro = $filtro . $conector . getSQLFiltroDataINValida ($nmcoldtfim);
				$filtro .= " AND " . filtroManterContrato::getSQLFiltroContratoDataFimVigenciaNAOPermitida();
			}
		
			//o filtro de vigencia deve ter o mesmo filtro utilizado no join em dbcontratoinfo, para nao dar conflito com zero resultado
			//$filtro = $filtro . $conector . filtroConsultarContratoConsolidacao::getSQLTermoMaiorSqVigencia($nmTabelaContrato, false);
				
			$conector = "\n AND ";
		}
		
		$this->formataCampoOrdenacao(new voDemanda());
		//finaliza o filtro
		$filtro = parent::getFiltroSQL($filtro, $comAtributoOrdenacao);

		//echo "Filtro:$filtro<br>";

		return $filtro;
	}
	
	static function getSQLFiltroSituacao($situacaoDemanda, $nmTabelaCampoOpcional=null){
	    if(isAtributoValido($nmTabelaCampoOpcional)){
	        $nmTabelaCampoOpcional = "$nmTabelaCampoOpcional.";
	    }
	    if (isAtributoValido($situacaoDemanda) && (!is_array($situacaoDemanda) || (is_array($situacaoDemanda) && !static::isAtributoArrayVazio($situacaoDemanda)))) {
	                
	        $comparar = " = '" . $situacaoDemanda . "'";
	        $colecaoAComparar = $situacaoDemanda;
	                
	                //apenas para o caso de setarem no filtro situacao AFAZER
	                if(!is_array($situacaoDemanda) && dominioSituacaoDemanda::$CD_SITUACAO_DEMANDA_A_FAZER == $situacaoDemanda){
	                    $colecaoAComparar = array($situacaoDemanda);
	                }
	                
	                if(is_array($colecaoAComparar)){
	                    //acrescenta os itens que compoem o A FAZER
	                    if(in_array(dominioSituacaoDemanda::$CD_SITUACAO_DEMANDA_A_FAZER, $colecaoAComparar)){
	                        $colecaoAComparar = array_merge($colecaoAComparar, array_keys(dominioSituacaoDemanda::getColecaoAFazer()));
	                        $colecaoAComparar = removeElementoArray($colecaoAComparar, dominioSituacaoDemanda::$CD_SITUACAO_DEMANDA_A_FAZER);
	                    }
	                    $comparar = " IN (" . getSQLStringFormatadaColecaoIN($colecaoAComparar, true) . ")";
	                }
	                
	                $retorno = $nmTabelaCampoOpcional . voDemanda::$nmAtrSituacao . $comparar;
	    }
	    return $retorno;	    
	}
	
	static function getSQLFiltroTipoDemanda($tpdemanda, $nmTabelaCampoOpcional=null){
	    if(isAtributoValido($nmTabelaCampoOpcional)){
	        $nmTabelaCampoOpcional = "$nmTabelaCampoOpcional.";
	    }	    
	    if (isAtributoValido($tpdemanda) && !static::isAtributoArrayVazio($tpdemanda)) {	                
	        if(is_array($tpdemanda)){
	           $filtro = 	" IN (" . getSQLStringFormatadaColecaoIN($tpdemanda, false) . ") ";	                    
	        }else{
	           $filtro = 	" = " . $tpdemanda;
	        }
	                
	        $retorno = $nmTabelaCampoOpcional . voDemanda::$nmAtrTipo . $filtro;
	    }	            
	    return $retorno;
	}
	
	static function getNmAtributosDataACompararDemandasContratoAVencer(){	
		
		$nmTabelaDadosDemandaContrato = static::$NM_TABELA_DADOS_CONTRATO_DEMANDA;
		$nmTabelaDadosDemandaContratoMAX = vocontrato::getNmTabela();
		//se nao tiver data inicial no contrato da demanda, pega a data final do ultimo termo vigente 
		$nmAtrDataAcompararContratoDemanda = "$nmTabelaDadosDemandaContrato." . vocontrato::$nmAtrDtVigenciaInicialContrato;
		$nmAtrDataAcompararContratoMAX = "$nmTabelaDadosDemandaContratoMAX." . vocontrato::$nmAtrDtVigenciaFinalContrato;
		
		return array($nmAtrDataAcompararContratoDemanda,$nmAtrDataAcompararContratoMAX);		
	}
	
	/**
	 * Metodo que relaciona o codigo do dominio ao atributo no banco com cujo valor sera comparado
	 * eh usado quando a consulta tiver dados check box de uma entidade, cujo filtro eh do tipo sim ou nao via checkbox
	 * @return string[]
	 */
	static function getDadosContratoColecaoCheckBox($isTabHistorico) {
	    $nmtabContratoTermo = static::$NM_TABELA_DADOS_CONTRATO_DEMANDA;
		$retorno = array (
				dominioFaseDemanda::$CD_ASSINADO => "$nmtabContratoTermo." . vocontrato::$nmAtrDtAssinaturaContrato,
				dominioFaseDemanda::$CD_PUBLICADO => "$nmtabContratoTermo." . vocontrato::$nmAtrDtPublicacaoContrato,
				dominioFaseDemanda::$CD_SEM_EMPENHO => "$nmtabContratoTermo." . vocontrato::$nmAtrNumEmpenhoContrato,
				dominioFaseDemanda::$CD_PEINTEGRADO => voContratoInfo::$nmAtrContratoPEIntegrado,
		        dominioFaseDemanda::$CD_REMESSA_TCE => "$nmtabContratoTermo." . vocontrato::$nmAtrIdRemessaTCE,
		);
	
		return $retorno;
	}
	
	static function getColecaoCheckBoxDadosAtributosContratoInfo($isTabHistorico) {
		$retorno = array (
				dominioCaracteristicasContratoInfo::$CD_IN_ESCOPO => voContratoInfo::$nmAtrInEscopo,
				dominioCaracteristicasContratoInfo::$CD_IN_CREDENCIAMENTO => voContratoInfo::$nmAtrInCredenciamento,
				dominioCaracteristicasContratoInfo::$CD_IN_SERA_PRORROG => voContratoInfo::$nmAtrInSeraProrrogado,
		);
	
		return $retorno;
	}
	
	/**
	 * retorna o SQL que permite verificar se uma demanda passou por um setor
	 * @param string $nmTabela
	 * @param string $nmTabelaTramitacao
	 * @param string $cdSetorPassagem
	 * @return string
	 */
	static function getSQLSetorPassagem($nmTabela, $nmTabelaTramitacao, $cdSetorPassagem){
		if($cdSetorPassagem != null){
			$retorno =
			" EXISTS (SELECT 'X' FROM " . $nmTabelaTramitacao
			. " WHERE "
					. $nmTabela . "." . voDemanda::$nmAtrAno . "=" . $nmTabelaTramitacao. "." . voDemandaTramitacao::$nmAtrAno
					. " AND " . $nmTabela . "." . voDemanda::$nmAtrCd . "=" . $nmTabelaTramitacao. "." . voDemandaTramitacao::$nmAtrCd
					. " AND (" . $nmTabelaTramitacao. "." . voDemandaTramitacao::$nmAtrCdSetorOrigem. "=" . $cdSetorPassagem
					. " OR "
							. $nmTabelaTramitacao. "." . voDemandaTramitacao::$nmAtrCdSetorDestino . "=" . $cdSetorPassagem
							. "))\n ";
		}
		return $retorno;
		
	}
	
	static function getSQLDataDemandaMovimentacao($dataComparacao, $tipoOperacao, $ishistorico=false){		
			$colDemandaTram = voDemandaTramitacao::getNmTabela() . "." .voDemandaTramitacao::$nmAtrDhInclusao;
			$colDemanda = voDemanda::getNmTabelaStatic($ishistorico) . "." .voDemanda::$nmAtrDhUltAlteracao;
			 
			$dtUltMovimentacao = getVarComoDataSQL($dataComparacao);
			
			$retorno = 
			" ((". $colDemandaTram
			. " IS NOT NULL AND DATE(". $colDemandaTram
			. ") $tipoOperacao $dtUltMovimentacao "
			. ") OR "
				. "( $colDemandaTram IS NULL AND $colDemanda "
				. " IS NOT NULL AND DATE(". $colDemanda
				. ") $tipoOperacao "
				. $dtUltMovimentacao
			. ")) ";
									
		return $retorno;
	}
	
	function getSQLInternoIsDemandaSAD($nmTabelaContratoInfo, $nmTabelaContrato){
		$arrayAtributosCOALESCE = array($nmTabelaContratoInfo . "." . voContratoInfo::$nmAtrCdAutorizacaoContrato, $nmTabelaContrato . "." . voContrato::$nmAtrCdAutorizacaoContrato); 
		$strComparacao = getSQLCOALESCE($arrayAtributosCOALESCE);			
		$colecaoAutoSAD = array(dominioAutorizacao::$CD_AUTORIZ_SAD);			
		$retorno = $strComparacao . voContratoInfo::getOperacaoFiltroCdAutorizacaoOR_AND($colecaoAutoSAD, constantes::$CD_OPCAO_OR);
			
		return $retorno;
	}
	
	function isSetorAtualSelecionado(){
		$cdSetorAtual = $this->vodemanda->cdSetorDestino;
		return $cdSetorAtual != null && $cdSetorAtual != "";		
	}
	
	function getAtributoOrdenacaoAnteriorDefault(){
		$nmTabelaDemanda = voDemanda::getNmTabelaStatic($this->isHistorico);
		//$retorno = $nmTabelaDemanda . "." . voDemanda::$nmAtrAno . " " . $this->cdOrdenacao; 
		return parent::getAtributoOrdenacaoAnteriorDefault(); 		
	}
	
	function getAtributoOrdenacaoDefault(){
		$nmTabelaDemanda = voDemanda::getNmTabelaStatic($this->isHistorico);
		$retorno = $nmTabelaDemanda . "." . voDemanda::$nmAtrPrioridade . " " . constantes::$CD_ORDEM_DECRESCENTE
		//. "," . $nmTabelaDemanda . "." . voDemanda::$nmAtrDhInclusao . " " . constantes::$CD_ORDEM_CRESCENTE;
		. "," . filtroConsultarDemandaGestao::$NmColNuTempoUltimaTram . " " . constantes::$CD_ORDEM_DECRESCENTE;
		/*$retorno .= ", $nmTabelaDemanda." . voDemanda::$nmAtrAno . " " . constantes::$CD_ORDEM_CRESCENTE;
		$retorno .= ", $nmTabelaDemanda." . voDemanda::$nmAtrCd . " " . constantes::$CD_ORDEM_CRESCENTE;*/
		return $retorno;
	}
	
	static function getColDtInicialVigenciaTermoDemanda(){
		//atributo abaixo eh A DATA do termo da demanda
		$arrayAtributos[] = filtroManterDemanda::$NM_TABELA_DADOS_CONTRATO_DEMANDA . "." . vocontrato::$nmAtrDtVigenciaInicialContrato;
		//atributo abaixo eh do contrato MAIS atual
		$arrayAtributos[] = vocontrato::getNmTabela() . "." . vocontrato::$nmAtrDtVigenciaFinalContrato;
		return getSQLCOALESCE($arrayAtributos);
	}
	
	function getAtributosOrdenacao(){
		if($this->isSetorAtualSelecionado()){
			$atributoDtReferenciaSetorAtual = array(static::$NmColDtReferenciaSetorAtual => "Dt.Chegada.SetorAtual");
		}
		$nmTabelaContrato = vocontrato::getNmTabelaStatic ( false );
		
		$varAtributos = array(
				filtroManterDemanda::$NmColDhUltimaMovimentacao => "Data.Movimentação",
				static::getColDtInicialVigenciaTermoDemanda() => "Ini.Vigencia.CT",
				voDemanda::$nmAtrAno => "Ano.Demanda",
				voDemanda::$nmAtrCd => "Num.Demanda",
				voDemandaContrato::$nmAtrAnoContrato => "Ano.Contrato",
				voDemandaContrato::$nmAtrCdContrato => "Num.Contrato",
				voDemanda::$nmAtrDtReferencia => "Data.Abertura",				
				voDemanda::$nmAtrPrioridade => "Prioridade",
				voDemanda::$nmAtrTipo => "Tp.Demanda",
		        voDemanda::$nmAtrTpDemandaContrato => "Tp.Termo",
				filtroManterDemanda::$NM_COL_NOME_RESP_UNCT => "Responsável",
		        voDemanda::$nmAtrCdPessoaRespApoio => "Apoio",
				filtroConsultarDemandaGestao::$NmColNuTempoUltimaTram => "Prazo Atual",
		        filtroConsultarDemandaGestao::$NmColNuTempoVida => "Prazo Total",
		        "$nmTabelaContrato.".vocontrato::$nmAtrContratadaContrato => "Contratada",
		        
		);
		
		if($atributoDtReferenciaSetorAtual != null)
			$varAtributos = putElementoArray2NoArray1ComChaves ($atributoDtReferenciaSetorAtual, $varAtributos);
		
		//acrescenta sq historico quando o caso
		$this->setFiltroOrdenacaoComplemento($varAtributos);
		
		return $varAtributos;
	}
	
	static function getSQLAtributoSetorAtualDemanda($nmTabelaDemanda, $nmTabelaTramitacao, $nmAliasOpcional = null, $nmAtributoCdSetorDestinoDemandaTramOpcional=null){
		$nmAtrinutoDemandaTran = $nmAtributoCdSetorDestinoDemandaTramOpcional;
		if(!isAtributoValido($nmAtrinutoDemandaTran)){
			$nmAtrinutoDemandaTran = "$nmTabelaTramitacao." . voDemandaTramitacao::$nmAtrCdSetorDestino;
		}
		$arrayAtributos = array($nmAtrinutoDemandaTran, "$nmTabelaDemanda." . voDemanda::$nmAtrCdSetor);
		return getSQLCOALESCE($arrayAtributos, $nmAliasOpcional);
	}
	
	function getSetorAtualSQLComparacao($nmTabelaDemanda, $nmTabelaTramitacao, $strComparacaoDestino){
		$retorno = 
			" (("
					. $nmTabelaTramitacao. "." .voDemandaTramitacao::$nmAtrCdSetorDestino
					. " IS NULL AND "
							.$nmTabelaDemanda. "." .voDemanda::$nmAtrCdSetor
							. $strComparacaoDestino
							. " ) OR ("
									. $nmTabelaTramitacao. "." .voDemandaTramitacao::$nmAtrCdSetorDestino
									. " IS NOT NULL AND "
											. $nmTabelaTramitacao. "." .voDemandaTramitacao::$nmAtrCdSetorDestino
											. $strComparacaoDestino
											. "))";
		
			return $retorno;
	
	}
	
	function getArrayColunasExportarPlanilha($isExportacaoRoboApostilamento=true){
		$nmdilc = getNmDILCExportacaoPlanilha();
		$colecaoAtributos[] = new colunaPlanilha("Tipo", "empenho", colunaPlanilha::$TP_DADO_CONSTANTE);
		$colecaoAtributos[] = new colunaPlanilha("Titulo", "empenho");
		$colecaoAtributos[] = new colunaPlanilha("SEI", voDemanda::$nmAtrProtocolo);
		$colecaoAtributos[] = new colunaPlanilha("Diretor", $nmdilc, colunaPlanilha::$TP_DADO_CONSTANTE);
		$colecaoAtributos[] = new colunaPlanilha("Item", "empenho");
		return $colecaoAtributos;
	}
}

?>