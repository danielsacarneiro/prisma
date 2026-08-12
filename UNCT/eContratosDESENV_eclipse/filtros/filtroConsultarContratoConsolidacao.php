<?php
include_once (caminho_util . "bibliotecaSQL.php");
class filtroConsultarContratoConsolidacao extends filtroManterContratoInfo {
	public $nmFiltro = "filtroConsultarContratoConsolidacao";	
	
	static $NmColTotalizadorValorContrato = "NmColTotalizadorValorContrato";
	
	static $NmColDashBoardValor = "NmColDashBoardValor";
	static $NmColDashBoardValorPorClass = "NmColDashBoardValorPorClass";
	static $NmColDashBoardQTD = "NmColDashBoardQTD";
	static $NmColDashBoardQTDPorClass = "NmColDashBoardQTDPorClass";
	
	static $NmColNomeUsuarioApoio = "NmColNomeUsuarioApoio";
	//atributos do termo atual consolidado
	static $NmColDtAssinaturaConsolidado = "NmColDtAssinaturaConsolidado";
	static $NmColDtExecucaoFinalConsolidado = "NmColDtFimExecucaoConsolidado";
	static $NmColVlMensalConsolidado = "NmColVlMensalConsolidado";
	static $NmColVlGlobalConsolidado = "NmColVlGlobalConsolidado";
	static $NmColEmpenhoConsolidado = "NmColEmpenhoConsolidado";
	static $NmColInCaracteristicasConsolidado = "NmColInCaracteristicasConsolidado";
				
	static $NM_TABELA_DEMANDA_TRAM_MAXIMA = "NM_TABELA_DEMANDA_TRAM_MAXIMA";
	static $NM_TABELA_CONTRATO_MAX_SQ = "NM_TABELA_CONTRATO_MAX_SQ";
	
	static $TP_CONSULTA_TRAZER_DADOS_PRORROG = 1;
	static $NUM_CASAS_DECIMAIS_COLUNA_PRAZO_ANO = 1;
	static $NMTABELA_OP_PRAZO = "NMTABELA_OP_PRAZO";
	static $NMATRIBUTO_OP_PRAZO = "NMATRIBUTO_OP_PRAZO";
	static $NM_VIEW_CONTRATO_CONSOLIDACAO = "VIEW_CONTRATO_CONSOLIDACAO";
	static $ID_REQ_Caracteristicas = "ID_REQ_Caracteristicas";
	static $CD_ATENCAO = "CD_ATENCAO";

	static $DS_CREDENCIAMENTO = "Credenciamento";
	static $DS_ESCOPO= "Escopo";
	static $DS_DEMANDA = "Tem Demanda Prorrog.";
	static $DS_PRORROGADO = "Será Prorrog.";
	static $ID_REQ_FaseDemanda = "ID_REQ_FaseDemanda";
	static $ID_REQ_CaracteristicasGeraisSAD = "ID_REQ_CaracteristicasGeraisSAD";
	static $ID_REQ_InTemReajuste = "ID_REQ_InTemReajuste";
	static $ID_REQ_InTemSEISubstituto = "ID_REQ_InTemSEISubstituto";
	static $ID_REQ_InTemMensageria = "ID_REQ_InTemMensageria";

	static $ID_REQ_InTemDemandaProrrogacao = "ID_REQ_InTemDemandaProrrogacao";
	
	static $NmColDHInclusaoDemandaTramitacao = "NmColDHInclusaoDemandaTramitacao";
	static $NmColDtReferenciaDemandaTramitacao = "NmColDtReferenciaDemandaTramitacao";
	static $NmColCdSetorAtualDemandaTramitacao = "NmColCdSetorAtualDemandaTramitacao";
	static $NmColSqDemandaTramitacao = "NmColSqDemandaTramitacao";
	
	static $NmColCdSetorAtualDemandaProrrog = "NmColCdSetorAtualDemandaProrrog";
	
	static $NmColNomeResponsavelContrato = "NmColNomeResponsavelContrato";
	static $NmColNomePreposto = "NmColNomePreposto";
	
	static $NmColEmailGestor = "NmColEmailGestor";
	static $NmColEmailFiscal = "NmColEmailFiscal";
	static $NmColTelefoneGestor = "NmColTelefoneGestor";
	
	static $NmColVlGlobalMater = "NmColVlGlobalMater";
	static $NmColVlMensalMater = "NmColVlMensalMater";
	static $NmColQtdDiasSomadosTermoAtual = "NmColQtdDiasSomadosTermoAtual";
	static $NmColDtFimVigenciaOP = "NmColDtFimVigenciaOrdemParalisacao";
	static $NmColInSeraProrrogadoConsolidado = "NmColInSeraProrrogadoConsolidado";
	static $NmColInTemDemanda = "InTemDemanda";
	static $NmColInProrrogavel = "NmColInProrrogavel";	
	static $NmColInProrrogacaoExcepcional = "InProrrogacaoExcepcional";
	
	static $NmColSEIDemTramitacao = "NmColSEIDemTramitacao";
	static $NmColDtAssinaturaContratoSubstituto = "NmColDtAssinaturaContratoSubstituto";
	static $NmColSEIDemandaProrrog = "NmColSEIDemandaProrrog";
	static $NmColDtUltimaMovimentacaoDemanda = "NmColDtUltimaMovimentacaoDemanda";

	static $NmColDtInicioVigencia = "NmColDtInicioVigencia";
	static $NmColQtdDiasParaVencimento = "NmColQtdDiasParaVencimento";
	static $NmColPeriodoEmAnos = "NmColPeriodoEmAnos";
	static $NmColPeriodoEmAnosMaximo = "NmColPeriodoEmAnosMaximo";

	static $NmColDsOrgaoInterveniente = "NmColDsOrgaoInterveniente";
	
	static $NmColDtFimVigencia = "NmColDtFimVigencia";
	static $NmColDtInicioVigenciaAtual = "NmColDtInicioVigenciaAtual";
	static $NmColSqContratoMater = "NmColSqContratoMater";
	static $NmColSqContratoAtual = "NmColSqContratoAtual";
	static $NmColCdEspecieContratoAtual = "NmColCdEspecieContratoAtual";
	static $NmColSqEspecieContratoAtual = "NmColSqEspecieContratoAtual";
	static $NmTabContratoMater = "TAB_CONTRATO_MATER";
	static $NmTabContratoATUAL = "TAB_CONTRATO_ATUAL";
	static $NmTabContratoConsolidado = "TAB_CONTRATO_CONSOLIDADO";
	static $NmTabDemandaContratoSubstituto = "TAB_DEMANDA_CONTRATO_SUBSTITUTO";
	static $NmTabContratoSubstituto = "TAB_CONTRATO_SUBSTITUTO";
	static $NmTABDadosOrdemParalisacao = "NmTABDadosOrdemParalisacao";
	static $NmTABDadosContratoOrdemParalisacao = "NmTABDadosContratoOrdemParalisacao";
	static $NmTabDemandaContratoATUAL = "TAB_DEMANDA_CONTRATO_ATUAL";

	static $nmAtrQtdDiasParaVencimento = "nmAtrQtdDiasParaVencimento";
	static $nmAtrQtdDiasParaVencimentoProposta = "nmAtrQtdDiasParaVencimentoProposta";
	static $nmAtrInProrrogacao = "nmAtrInProrrogacao";

	static $ID_REQ_DtFimVigenciaInicial = "ID_REQ_DtFimVigenciaInicial";
	static $ID_REQ_DtFimVigenciaFinal = "ID_REQ_DtFimVigenciaFinal";

	static $ID_REQ_DtAssinaturaInicial = "ID_REQ_DtAssinaturaInicial";
	static $ID_REQ_DtAssinaturaFinal = "ID_REQ_DtAssinaturaFinal";
	
	static $ID_REQ_ValorInicial = "ID_REQ_ValorInicial";
	static $ID_REQ_ValorFinal = "ID_REQ_ValorFinal";
	static $ID_REQ_InConsultaValor = "ID_REQ_InConsultaValor";
	static $ID_REQ_InConsultaValorAnualContrato = "ID_REQ_InConsultaValorAnualContrato";

	static $ID_REQ_NumPeriodoEmAnosInicial = "ID_REQ_NumPeriodoEmAnosInicial";
	static $ID_REQ_NumPeriodoEmAnosFinal = "ID_REQ_NumPeriodoEmAnosFinal";

	static $ID_REQ_MesIntervaloFimVigencia = "ID_REQ_MesIntervaloFimVigencia";
	static $ID_REQ_AnoIntervaloFimVigencia = "ID_REQ_AnoIntervaloFimVigencia";
	static $ID_REQ_AnoAssinatura = "ID_REQ_AnoAssinatura";
	//static $ID_REQ_InProduzindoEfeitos = "ID_REQ_InProduzindoEfeitos";

	var $tipoConsulta = ""; 
	var $cdEspecie = "";
	var $qtdDiasParaVencimento = "";
	var $qtdDiasParaVencimentoProposta = "";

	var $inProrrogacao = "";
	var $inProrrogacaoExceto = "";
	var $dtAssinaturaInicial = "";
	var $dtAssinaturaFinal = "";

	var $dtFimVigenciaInicial = "";
	var $dtFimVigenciaFinal = "";
	
	var $valorInicial = "";
	var $valorFinal = "";
	var $inConsultaValor = "";
	var $inConsultaValorAnualContrato = "";

	var $numPeriodoEmAnosInicial = "";
	var $numPeriodoEmAnosFinal = "";

	var $mesIntervaloFimVigencia= "";
	var $anoIntervaloFimVigencia= "";
	var $anoAssinatura = "";
	//var $inProduzindoEfeitos = "";
	var $inCaracteristicas = "";
	var $inCaracteristicasGeraisSAD = "";
	var $inTemDemandaProrrogacao = "";
	var $faseDemanda;
	var $faseDemandaCompleta;
	var $inContratoProrrogacaoValida = "";
	var $isTrazerDadosDemandaContrato = false;
	var $cdTpDemandaContratoAtual;
	var $inTemSEISubstituto = "";
	var $inTemMensageria = "";
	var $contratoEfisco = "";
	var $inTemSEIProrrogMensageria = "";
	var $inTrazerDadosMensageria = "";
	var $inTemReajuste = "";
	var $seiSubstituto = "";
	var $inTrazerDadosContratoSubstituto = "";
	var $cdSetorOrgaoDemandantePL = "";
	var $inExcetoSetorOrgaoDemandantePL = "";
	var $inExcetoModalidadePL = "";
	
	var $cdOrgaoInterveniente = "";
	var $anoMapaContratosLicon = "";
	
	//NAO MEXER
	var $isTabelaContratoConsolidada = true;
	function __construct1($pegarFiltrosDaTela) {
		parent::__construct1($pegarFiltrosDaTela);
		$this->cdEspecie = dominioEspeciesContrato::getColecaoTermosQuePodemAlterarVigenciaEValor();
		//varDumpAdmin(dominioEspeciesContrato::getColecaoTermosQuePodemAlterarVigenciaEValor());
		//echo "chamou construtor ok";
	}
	
	function isTrazerDadosMensageria(){
	    $istpconsultaDILC = $this->tipoConsulta == filtroConsultarContratoConsolidacao::$TP_CONSULTA_TRAZER_DADOS_PRORROG;
	    return $istpconsultaDILC || isAtributoValido($this->inTemSEIProrrogMensageria) || $this->inTrazerDadosMensageria;
	}
	
	function getFiltroFormulario() {
		parent::getFiltroFormulario ();
		//varDumpAdmin($this->voARP);
		//$this->cdEspecie = @$_POST [vocontrato::$nmAtrCdEspecieContrato];
		$this->qtdDiasParaVencimento = @$_POST [static::$nmAtrQtdDiasParaVencimento];
		$this->qtdDiasParaVencimentoProposta = @$_POST [static::$nmAtrQtdDiasParaVencimentoProposta];

		$this->inProrrogacao = @$_POST [static::$nmAtrInProrrogacao];
		$this->dtAssinaturaFinal = @$_POST [static::$ID_REQ_DtAssinaturaFinal];
		$this->dtAssinaturaInicial = @$_POST [static::$ID_REQ_DtAssinaturaInicial];

		$this->dtFimVigenciaFinal = @$_POST [static::$ID_REQ_DtFimVigenciaFinal];
		$this->dtFimVigenciaInicial = @$_POST [static::$ID_REQ_DtFimVigenciaInicial];
		
		$this->valorInicial = @$_POST [static::$ID_REQ_ValorInicial];
		$this->valorFinal = @$_POST [static::$ID_REQ_ValorFinal];
		$this->inConsultaValor = @$_POST [static::$ID_REQ_InConsultaValor];
		$this->inConsultaValorAnualContrato = @$_POST [static::$ID_REQ_InConsultaValorAnualContrato];
		//sdfdsfs

		$this->numPeriodoEmAnosInicial = @$_POST [static::$ID_REQ_NumPeriodoEmAnosInicial];
		$this->numPeriodoEmAnosFinal = @$_POST [static::$ID_REQ_NumPeriodoEmAnosFinal];

		$this->mesIntervaloFimVigencia = @$_POST [static::$ID_REQ_MesIntervaloFimVigencia];
		$this->anoIntervaloFimVigencia = @$_POST [static::$ID_REQ_AnoIntervaloFimVigencia];
		$this->anoAssinatura = @$_POST [static::$ID_REQ_AnoAssinatura];

		$this->inCaracteristicas = @$_POST [static::$ID_REQ_Caracteristicas];		
		$this->seiSubstituto = trim(@$_POST [voContratoInfo::$nmAtrSEIContratoSubstituto]);
		$this->inFiltroLAI = @$_POST [static::$ID_REQ_IN_FILTRO_LAI];

		/*$this->inProduzindoEfeitos = @$_POST [static::$ID_REQ_InProduzindoEfeitos];
		if($this->inProduzindoEfeitos == null || $this->inProduzindoEfeitos == ""){
			$this->inProduzindoEfeitos = dominioContratoProducaoEfeitos::$CD_VISTO_COM_EFEITOS;
		}*/

		$this->inGestor = @$_POST [voContratoInfo::$nmAtrCdPessoaGestor];
		$this->inTemDemandaProrrogacao = @$_POST [static::$ID_REQ_InTemDemandaProrrogacao];
		$this->inTemReajuste = @$_POST [static::$ID_REQ_InTemReajuste];
		$this->inTemSEISubstituto = @$_POST [static::$ID_REQ_InTemSEISubstituto];
		$this->inTemMensageria = @$_POST [static::$ID_REQ_InTemMensageria];
		$this->faseDemanda = @$_POST[static::$ID_REQ_FaseDemanda];
		$this->faseDemandaCompleta = @$_POST[vodemanda::$nmAtrFase];
		$this->inCaracteristicasGeraisSAD = @$_POST[static::$ID_REQ_CaracteristicasGeraisSAD];
		$this->contratoEfisco = @$_POST[voContratoInfo::$nmAtrCdContratoEfisco];
		
		$idSetorOrgao = voContratoInfo::$nmAtrCdPLOrgaoSetor;
		$cdModalidadePL = voProcLicitatorio::$nmAtrCdModalidade;
		$this->cdSetorOrgaoDemandantePL = @$_POST[$idSetorOrgao];
		$this->inExcetoSetorOrgaoDemandantePL = @$_POST[select::getIDCheckExceto($idSetorOrgao)];
		$this->inExcetoModalidadePL = @$_POST[select::getIDCheckExceto($cdModalidadePL)];
		
		$this->cdOrgaoInterveniente = @$_POST[voContratoInfo::$nmAtrCdOrgaoInterveniente];
		
		$this->cdOrgaoGestorPai = @$_POST[vogestor::$nmAtrCdPai];
		
		$this->fiscal = @$_POST[voContratoInfo::$IDREQNmPessoaFiscal];
		$this->orgaoFiscal = @$_POST[filtroManterContratoInfo::$ID_REQ_DsOrgaoFiscal];
		
		$this->emailGestor = @$_POST [filtroManterContratoInfo::$ID_REQ_EmailGestor];
		$this->emailFiscal = @$_POST [filtroManterContratoInfo::$ID_REQ_EmailFiscal];	
		
		$this->anoMapaContratosLicon = @$_POST [filtroManterContrato::$ID_REQ_AnoMapaContratosLicon];		
	}

	static function getDataBaseReajuste($nmTabelaContratoInfo, $nmTabelaContrato){
		$atributoDataReajuste = "COALESCE($nmTabelaContratoInfo" . "." .voContratoInfo::$nmAtrDtBaseReajuste
		. ",$nmTabelaContratoInfo." . voContratoInfo::$nmAtrDtProposta
		. ",$nmTabelaContrato ." . vocontrato::$nmAtrDtAssinaturaContrato
		.")";

		return $atributoDataReajuste;

	}
	function getSQLFiltroCdEspecie($nmTabelaContrato=null) {
		if(isAtributoValido($nmTabelaContrato)){
			$nmTabelaContratoTemp = "$nmTabelaContrato.";
		}
		$atributoAComparar = $nmTabelaContratoTemp . vocontrato::$nmAtrCdEspecieContrato;
		
		if ($this->cdEspecie != null && ! $this->isAtributoArrayVazio ( $this->cdEspecie )) {
			$comparar = " = '" . $this->cdEspecie . "'";
			if (is_array ( $this->cdEspecie )) {
				$comparar = " IN (" . getSQLStringFormatadaColecaoIN ( $this->cdEspecie, true ) . ")";
			}
			//inclui o caso do apostilamento que altera o valor do contrato			
			$expressaoAposti = static::getSQLTermoApostAConsiderar($nmTabelaContrato);
			$comparar .= " AND $expressaoAposti ";
			
			$filtro = $filtro . $conector . $atributoAComparar . $comparar;
		}

		return $filtro;
	}
	function getFiltroConsultaSQL($comAtributoOrdenacao = null) {
	    //repassa os dados do contrato se vierem no vocontrato
	    $vocontrato = $this->vocontrato;
	    if($vocontrato != null){
	        if(!isAtributoValido($this->anoContrato)){
	            $this->anoContrato = $vocontrato->anoContrato;
	        }
	        if(!isAtributoValido($this->cdContrato)){
	            $this->cdContrato = $vocontrato->cdContrato;
	        }	        
	        if(!isAtributoValido($this->tipoContrato)){
	            $this->tipoContrato = $vocontrato->tipo;
	        }	        
	    }
	    
		$filtro = "";
		$conector = "";
		$isHistorico = $this->isHistorico;

		$nmTabelaContratoInfo = $nmTabela = voContratoInfo::getNmTabelaStatic ( $this->isHistorico );
		$nmTabelaContrato = vocontrato::getNmTabelaStatic ( false );
		$nmTabContratoATUAL = static::$NmTabContratoATUAL;
		$nmTabContratoMATER = filtroConsultarContratoConsolidacao::$NmTabContratoMater;
		
		$isTabelaContratoConsolidada = $this->isTabelaContratoConsolidada;
		
		$colunaACompararDtFim = filtroConsultarContratoConsolidacao::getAtributoDtFimVigenciaConsolidacao();
		if($isTabelaContratoConsolidada){
			$nmTabContratoMATER = $nmTabelaContrato = $nmTabContratoATUAL = static::$NmTabContratoConsolidado;
			$colunaACompararDtFim = static::$NmColDtFimVigencia;
		}		
		
		$nmTabelaPessoaContrato = vopessoa::getNmTabelaStatic ( false );
		$nmTabelaDemanda = voDemanda::getNmTabelaStatic ( false );
		$nmTabelaARP = voARP::getNmTabelaStatic ( false );

		$nmTabDadosOrdemParalisacao = static::$NmTABDadosOrdemParalisacao;
		$nmTabDemandaContratoATUAL = static::$NmTabDemandaContratoATUAL;
		
		
		if (isAtributoValido($this->voproclic->cd)) {
			$filtro = $filtro . $conector . $nmTabelaContratoInfo . "." . voProcLicitatorio::$nmAtrCd . " = " . $this->voproclic->cd;
			$conector = "\n AND ";
		}
		
		if (isAtributoValido($this->voproclic->ano)) {
			$filtro = $filtro . $conector . $nmTabelaContratoInfo . "." . voProcLicitatorio::$nmAtrAno . " = " . $this->voproclic->ano;
			$conector = "\n AND ";
		}
		
		if (isAtributoValido($this->voproclic->cdCPL)) {
			$filtro = $filtro . $conector . $nmTabelaContratoInfo . "." . voProcLicitatorio::$nmAtrCdCPL . " = " . $this->voproclic->cdCPL;
			$conector = "\n AND ";
		}
		
		if (isAtributoValido($this->voproclic->cdModalidade)) {
		    $checkExceto = isAtributoValido($this->inExcetoModalidadePL);		    
		    $valor = $this->voproclic->cdModalidade;
		    $operacao = " = ";
		    if($checkExceto){
		        $operacao = " <> ";
		    }		    
		    $filtro = $filtro . $conector . $nmTabelaContratoInfo . "." . voProcLicitatorio::$nmAtrCdModalidade . $operacao . getVarComoString($valor);
			$conector = "\n AND ";
		}
		
		$cddispensaart = $this->voproclic->cdDispensaArtigo;
		if (isAtributoValido($cddispensaart)) {
			$filtrostrtemp = $nmTabelaContratoInfo . "." . voProcLicitatorio::$nmAtrCdDispensaArtigo . " = " . $this->voproclic->cdDispensaArtigo;
			if($cddispensaart == constantes::$CD_OPCAO_TEM){
			    $filtrostrtemp = $nmTabelaContratoInfo . "." . voProcLicitatorio::$nmAtrCdDispensaArtigo . " IS NOT NULL ";
			}elseif(is_array($cddispensaart)){
			    $filtrostrtemp = $nmTabelaContratoInfo . "." . voProcLicitatorio::$nmAtrCdDispensaArtigo . " IN " . getColecaoComoStringFormatada($cddispensaart, false, true);
			}
			
			$filtro = $filtro . $conector . $filtrostrtemp;
			$conector = "\n AND ";
		}
		
		if(isAtributoValido($this->anoMapaContratosLicon)){
			$anoconsulta = $this->anoMapaContratosLicon;
			$atribDtInicio = "$nmTabContratoMATER." . vocontrato::$nmAtrDtVigenciaInicialContrato;
			//$atribDtFim = "$nmTabContratoATUAL." . vocontrato::$nmAtrDtVigenciaFinalContrato;			
			$atribDtFim = $this->getNmAtributoConsolidado(vocontrato::$nmAtrDtVigenciaFinalContrato, $nmTabContratoATUAL);						
		
			$anoIni = "YEAR($atribDtInicio)";
			$anoFim = "YEAR($atribDtFim)";
			
			$data1 = "01/01/$anoconsulta";
			$data2 = "31/12/$anoconsulta";
	
			$filtro = $filtro . $conector . " (($anoIni <= $anoconsulta && $anoFim >= $anoconsulta) OR " 
						. getSQLDataBetween($atribDtInicio, $data1, $data2) . " OR " . getSQLDataBetween($atribDtFim, $data1, $data2) . ")";
		
			$conector  = "\n AND ";
		}
		
		if($this->qtdDiasParaVencimentoProposta != null){
			$dtReferencia = getVarComoDataSQL(getDataHoje());
			$atributoDataReajuste = static::getDataBaseReajuste($nmTabelaContratoInfo, $nmTabelaContrato);
				
			$ano = "YEAR($dtReferencia)";
			$mes = "MONTH($atributoDataReajuste)";
			$dia = "DAY($atributoDataReajuste)";
				
			//$dia = "15";
			$dtPropostaPAram = getDataSQLFormatada($ano,$mes, $dia);
			//echo $dtPropostaPAram;
				
			$nmAtributoDataNotificacao = getDataSQLDiferencaDias($dtReferencia, $dtPropostaPAram);
			$filtro = $filtro . $conector . "$nmAtributoDataNotificacao >=0 AND $nmAtributoDataNotificacao <= $this->qtdDiasParaVencimentoProposta";

			$conector  = "\n AND ";
		}

		if($this->qtdDiasParaVencimento != null){
			$nmAtributoDataNotificacao = static::getNmColNumDiasVencimento();	
			$diasvencimento = $this->qtdDiasParaVencimento;
			
			//$diasvencimento = getSQLPrazoProporcionalAlerta();
				
			$filtro = $filtro . $conector . "$nmAtributoDataNotificacao >=0 AND $nmAtributoDataNotificacao <= $diasvencimento";

			$conector  = "\n AND ";
		}

		if (isAtributoValido($this->inProrrogacao)) {
			//echoo("esse mesmo");
			//echo "teste " . $this->inProrrogacao;
			$filtro = $filtro . $conector . static::getSQLComparacaoPrazoProrrogacao($this->inProrrogacao);
			$conector = "\n AND ";
		}

		if (isAtributoValido($this->inProrrogacaoExceto)) {
			$filtro = $filtro . $conector . " NOT ". static::getSQLComparacaoPrazoProrrogacao($this->inProrrogacaoExceto);
				
			$conector = "\n AND ";
		}
		
		//varDumpAdmin($this->voARP);
		// atributos do filtromanter	
		if (isAtributoValido($this->inTemARP)) {
			$not = "";
			$nmatributotemp = "$nmTabela." . voARP::$nmAtrCdOrgaoGestor;
			if ($this->inTemARP == constantes::$CD_SIM) {
				$not = "NOT";
				$filtrocomplementar = " AND $nmatributotemp <> '' AND $nmatributotemp <> " . constantes::$CD_OPCAO_NENHUM_INTEIRO;
			}
			$filtroTemp = "$nmatributotemp IS $not NULL $filtrocomplementar";
			
			$filtro = $filtro . $conector . $filtroTemp;
				
			$conector = "\n AND ";
		}
		
		if (isAtributoValido($this->cdARPOrgao)) {
			$nmatributo = "$nmTabela." . voARP::$nmAtrCdOrgaoGestor;
			if($this->cdARPOrgao == constantes::$CD_OPCAO_NENHUM_INTEIRO){
				$filtro = $filtro . $conector .  "($nmatributo IS NULL OR $nmatributo = " . $this->cdARPOrgao . ")";
			}else{
				$filtro = $filtro . $conector . "$nmatributo = " . $this->cdARPOrgao;
			}
			$conector = "\n AND ";
		}
		
		if (isAtributoValido($this->anoARP)) {
			$filtro = $filtro . $conector . "$nmTabela." . voARP::$nmAtrAno . " = " . $this->anoARP;
			$conector = "\n AND ";
		}
		
		if (isAtributoValido($this->cdARP)) {
			$filtro = $filtro . $conector . "$nmTabela." . voARP::$nmAtrCd . " = " . $this->cdARP;
			$conector = "\n AND ";
		}
		
		if ($this->anoContrato != null) {				
			$filtro = $filtro . $conector . $nmTabelaContrato . "." . vocontrato::$nmAtrAnoContrato . " = " . $this->anoContrato;				
			$conector = "\n AND ";
		}

		if ($this->cdContrato != null) {				
			$filtro = $filtro . $conector . $nmTabelaContrato . "." . vocontrato::$nmAtrCdContrato . " = " . $this->cdContrato;				
			$conector = "\n AND ";
		}

		$inFonteRecurso = $this->inFonteRecurso;
		if (isAtributoValido($inFonteRecurso)) {
		    $atributotemp = "$nmTabelaContrato." . vocontrato::$nmAtrTipoContrato;
		    $colecaoTpContrato = dominioTipoFonteRecurso::getColecaoTpContratoPorFonte($inFonteRecurso);
		    if(!isColecaoVazia($colecaoTpContrato)){
    		    if (is_array ($colecaoTpContrato)){
    		        $comparar = " $atributotemp IN (" . getSQLStringFormatadaColecaoIN ($colecaoTpContrato, true ) . ")";
    		    }else{
    		        $comparar =  " $atributotemp = " . getVarComoString ($tpcontratotemp);
    		    }
    		    
    		    $filtro = $filtro . $conector . $comparar;
    		    
    		    $conector = "\n AND ";
		    }
		}
		
		$tpcontratotemp = $this->tipoContrato;
		if ($tpcontratotemp != null) {
			$atributotemp = "$nmTabelaContrato." . vocontrato::$nmAtrTipoContrato; 
			$comparar =  " $atributotemp = " . getVarComoString ($tpcontratotemp);			
			if (is_array ( $tpcontratotemp)) {
				$comparar = " $atributotemp IN (" . getSQLStringFormatadaColecaoIN ($tpcontratotemp, true ) . ")";
				
				/*if(getAtributoComoBooleano($this->inFiltroLAI)){
					//se for o filtro da LAI
					//retorna para o valor convenio simples
					$this->tipoContrato = dominioTipoContrato::$CD_TIPO_CONVENIO;					
				}*/
			}			
			$filtro = $filtro . $conector . $comparar;
				
			$conector = "\n AND ";
		}
		
		if (isAtributoValido($this->tipoContratoExceto)) {
			$tipoExceto = $this->tipoContratoExceto;
			$comparar = " <> '$tipoExceto'";
			if(is_array($tipoExceto)){
				$comparar = " NOT IN (" . getSQLStringFormatadaColecaoIN($tipoExceto, true) . ")";
			}
		
			$filtro = $filtro . $conector . $nmTabelaContrato . "." . vocontrato::$nmAtrTipoContrato . $comparar;
		
			$conector = "\n AND ";
		}
		
		if ($this->cdEspecie != null && ! $this->isAtributoArrayVazio ( $this->cdEspecie )) {
			$filtro = $filtro . $conector . $this->getSQLFiltroCdEspecie ( $nmTabelaContrato );
		
			//$sqlSubstituicaoJoinContratoATUAL .= " $conector " . $this->getSQLFiltroCdEspecie();
		
			$conector = "\n AND ";
		}		

		if ($this->nmContratada != null) {
			$filtro = $filtro . $conector
			. "($nmTabelaPessoaContrato." . vopessoa::$nmAtrNome . " LIKE '%" . $this->nmContratada . "%'"
					. " OR $nmTabelaContrato ." . vocontrato::$nmAtrContratadaContrato . " LIKE '%" . $this->nmContratada . "%')"
							;
							$conector = "\n AND ";
		}
		
		if ($this->docContratada != null) {
			//$arrayTemp = array("$nmTabelaPessoaContrato.".vopessoa::$nmAtrDoc, "$nmTabContratoATUAL.".vocontrato::$nmAtrDocContratadaContrato);
			$nmatributotempconsolidado = $this->getNmAtributoConsolidado(vocontrato::$nmAtrDocContratadaContrato, $nmTabContratoATUAL);			
			$arrayTemp = array("$nmTabelaPessoaContrato.".vopessoa::$nmAtrDoc, $nmatributotempconsolidado);			
			
			$sqldoc = getSQLCOALESCE($arrayTemp);
			$filtro = $filtro . $conector . "$sqldoc='" . documentoPessoa::getNumeroDocSemMascara($this->docContratada) . "'";				
			$conector = "\n AND ";
		}
				
		$inCaracteristicasCtInfo = $this->inCaracteristicasCtInfo;
		if (isAtributoValido($inCaracteristicasCtInfo)) {
			//echo "entrou1";
		    //varDumpAdmin($inCaracteristicasCtInfo);
			$inOrAnd = "OR";
			$strFiltroCarac = getSQLBuscarStringCampoSeparador($inCaracteristicasCtInfo, voContratoInfo::$nmAtrInCaracteristicas, $inOrAnd);
			//echo $strFiltroTpDemanda;
			$filtro = $filtro . $conector . $strFiltroCarac;
			$conector  = "\n AND ";
		}
		
		$inCaracteristicasARP = $this->inCaracteristicasARP;
		if (isAtributoValido($inCaracteristicasARP)) {
			//echo "entrou1";
			$inOrAnd = "OR";
			$strFiltroCarac = getSQLBuscarStringCampoSeparador($inCaracteristicasARP, voARP::$nmAtrInCaracteristicas, $inOrAnd);
			//echo $strFiltroTpDemanda;
			$filtro = $filtro . $conector . $strFiltroCarac;
			$conector  = "\n AND ";
		}
		
		$fase = $this->faseDemandaCompleta;
		if (isAtributoValido($fase)) {
			//echo "entrou1";
			$inOrAndFase = $this->InOR_AND;
			$strFiltroFase = getSQLBuscarStringCampoSeparador($fase, voDemanda::$nmAtrFase, $inOrAndFase);
			//echo $strFiltroTpDemanda;
			$filtro = $filtro . $conector . $strFiltroFase;
			$conector  = "\n AND ";
		}		

		$inTemDemandaProrrogacao = $this->inTemDemandaProrrogacao;
		if (isAtributoValido($inTemDemandaProrrogacao)) {
			$arraysql = static::getSQLFiltroTemDemandaProrrogacao($inTemDemandaProrrogacao, $this->faseDemanda, $nmTabContratoATUAL, $nmTabDemandaContratoATUAL, $nmTabelaDemanda);
			$sqlFiltroTemp = $arraysql[0];
			$faseDemandaTemp = $arraysql[1];			
			$this->faseDemanda = $faseDemandaTemp;
			
			$filtro = $filtro . $conector . $sqlFiltroTemp;				
			//echoo ($filtro);
			$conector  = "\n AND ";
		}

		$inTemReajuste = $this->inTemReajuste;
		if (isAtributoValido($inTemReajuste)) { 
			$sqlFiltroTemp = static::getSQLFiltroTemReajuste($inTemReajuste, $nmTabelaContrato);
			$filtro = $filtro . $conector . $sqlFiltroTemp;
			//echoo ($filtro);
			$conector  = "\n AND ";
		}
		
		if (isAtributoValido($this->inTemSEISubstituto)) {
			$not = "";
			$nmatributotemp = $nmTabelaContratoInfo . "." . voContratoInfo::$nmAtrSEIContratoSubstituto; 
			if ($this->inTemSEISubstituto == constantes::$CD_SIM) {
				$not = "NOT";
				$filtrocomplementar = " AND $nmatributotemp <> '' ";
			}
			$filtroTemp = "$nmatributotemp IS $not NULL $filtrocomplementar";
		
			$filtro = $filtro . $conector . $filtroTemp;
			//$filtroTemp = getSQLFiltroAtributoArrayComparacao($this->inSeraProrrogado, voContratoInfo::$nmAtrInSeraProrrogado, $nmTabelaContratoInfo);
			$conector = "\n AND ";
			//echooAdmin($filtroTemp);
		}
		 
		if($this->seiSubstituto != null){
			$filtroTemp = $nmTabelaContratoInfo . "." . voContratoInfo::$nmAtrSEIContratoSubstituto . " LIKE '%"
					. voDemandaTramitacao::getNumeroPRTSemMascara($this->seiSubstituto,false)
					. "%'";									
			$filtro = $filtro . $conector . $filtroTemp;
										
			$conector  = "\n AND ";
		}
		
		$isValidarDadosContratoSubstituto = getAtributoComoBooleano($this->inTrazerDadosContratoSubstituto);
		if($isValidarDadosContratoSubstituto){
			$nmtabcontratosubstituto = filtroConsultarContratoConsolidacao::$NmTabContratoSubstituto;
			$filtroTemp = $nmtabcontratosubstituto . "." . vocontrato::$nmAtrDtAssinaturaContrato . " IS NULL";
			$filtro = $filtro . $conector . $filtroTemp;		
			$conector  = "\n AND ";
		}		
		
		$nmTabMensageria = voMensageria::getNmTabela();
		if (isAtributoValido($this->inTemSEIProrrogMensageria)) {
			$not = "";
			if ($this->inTemSEIProrrogMensageria == constantes::$CD_SIM) {
				$not = "NOT";
			}
			$filtroTemp = "$nmTabMensageria." . voMensageria::$nmAtrSEIProrrogacao . " IS $not NULL ";
		
			$filtro = $filtro . $conector . $filtroTemp;
			$conector = "\n AND ";
		}
		
		if (isAtributoValido($this->inTemMensageria)) {			
			$filtroExistsTemp .= "SELECT 'X' FROM $nmTabMensageria ";
			$filtroExistsTemp .= " WHERE ";
			$filtroExistsTemp .= "$nmTabMensageria.".vocontrato::$nmAtrAnoContrato . "=$nmTabela.".vocontrato::$nmAtrAnoContrato;
			$filtroExistsTemp .= " AND $nmTabMensageria.".vocontrato::$nmAtrTipoContrato . "=$nmTabela.".vocontrato::$nmAtrTipoContrato;
			$filtroExistsTemp .= " AND $nmTabMensageria.".vocontrato::$nmAtrCdContrato . "=$nmTabela.".vocontrato::$nmAtrCdContrato;
			$filtroExistsTemp .= " AND $nmTabMensageria.".voMensageria::$nmAtrInDesativado . "='N'";
			$filtroExistsTemp .= " AND $nmTabMensageria.".voMensageria::$nmAtrInHabilitado . "='N'"; //pra trazer somente os respondidos
			
			$nmatributotempconsolidado = $this->getNmAtributoConsolidado(vocontrato::$nmAtrDtVigenciaInicialContrato, $nmTabContratoATUAL);
			$filtroExistsTemp .= " AND $nmTabMensageria.".voMensageria::$nmAtrDtInicio . ">= $nmatributotempconsolidado";
			$filtroExistsTemp .= " AND $nmTabMensageria.".voMensageria::$nmAtrTipo . " IN (" . getSQLStringFormatadaColecaoIN(dominioTipoMensageria::getColecaoTipoAlertaGestor(), true) . ")";

			$not = "";
			if ($this->inTemMensageria == constantes::$CD_NAO) {
				$not = " NOT";
			}
				
			$filtroExistsTemp = "$not EXISTS($filtroExistsTemp)";			
			
			$filtro = $filtro . $conector . $filtroExistsTemp;
			$conector = "\n AND ";
		}		
		
		//eh independente do inCaracteristicas (que eh usado na tela de consulta)
		//este aqui eh usado para consultas especificas
		if (isAtributoValido($this->inSeraProrrogado)) {
			$filtroTemp = $nmTabelaContratoInfo . "." . voContratoInfo::$nmAtrInSeraProrrogado . " = " . getVarComoString ( $this->inSeraProrrogado);
			//SE FOR NULO na base, presume-se prorrogavel
			if($this->inSeraProrrogado == constantes::$CD_SIM){
				$filtroTemp .= " OR $nmTabelaContratoInfo." . voContratoInfo::$nmAtrInSeraProrrogado . " IS NULL ";
				$filtroTemp = "($filtroTemp)";
			}
				
			$filtro = $filtro . $conector . $filtroTemp;
			//$filtroTemp = getSQLFiltroAtributoArrayComparacao($this->inSeraProrrogado, voContratoInfo::$nmAtrInSeraProrrogado, $nmTabelaContratoInfo);
			$conector = "\n AND ";
		}

		if ($this->inTemGarantia != null) {
				
			$filtro = $filtro . $conector . $nmTabela . "." . voContratoInfo::$nmAtrInTemGarantia . " = " . getVarComoString ( $this->inTemGarantia );
				
			$conector = "\n AND ";
		}

		if ($this->tpGarantia != null) {
				
			$filtro = $filtro . $conector . $nmTabela . "." . voContratoInfo::$nmAtrTpGarantia . " = " . getVarComoNumero ( $this->tpGarantia );
				
			$conector = "\n AND ";
		}

		if ($this->inMaoDeObra != null) {
				
			$filtro = $filtro . $conector . $nmTabela . "." . voContratoInfo::$nmAtrInMaoDeObra . " = " . getVarComoString ( $this->inMaoDeObra );
				
			$conector = "\n AND ";
		}

		if ($this->cdClassificacao != null) {
				
			$filtro = $filtro . $conector . $nmTabela . "." . voContratoInfo::$nmAtrCdClassificacao . " = " . getVarComoNumero ( $this->cdClassificacao );
				
			$conector = "\n AND ";
		}
		
		if ($this->inEstudoTecnico != null) {
		
			$filtro = $filtro . $conector . $nmTabela . "." . voContratoInfo::$nmAtrInEstudoTecnicoSAD. " = " . getVarComoNumero($this->inEstudoTecnico);
		
			$conector = "\n AND ";
		}		

		if ($this->cdAutorizacao != null) {
			$strComparacao = $this->getSqlAtributoCoalesceAutorizacao ();
				
			if (! is_array ( $this->cdAutorizacao )) {
				$filtro = $filtro . $conector .
				// . $nmTabelaContrato. "." .vocontrato::$nmAtrCdAutorizacaoContrato
				$strComparacao . " = " . $this->cdAutorizacao;
			} else {

				$colecaoAutorizacao = $this->cdAutorizacao;
				$filtro = $filtro . $conector . $strComparacao . voContratoInfo::getOperacaoFiltroCdAutorizacaoOR_AND ( $colecaoAutorizacao, $this->InOR_AND );
				// echo $strComparacao . voContratoInfo::getOperacaoFiltroCdAutorizacaoOR_AND($colecaoAutorizacao, $this->InOR_AND);
			}
				
			$conector = "\n AND ";
		}

		if ($this->objeto != null) {
			//$filtro = $filtro . $conector . $nmTabelaContrato . "." . vocontrato::$nmAtrObjetoContrato . " LIKE '%" . utf8_encode ( $this->objeto ) . "%'";
			//var_dump($this->objeto);
			$filtro = $filtro . $conector . $nmTabelaContrato . "." . vocontrato::$nmAtrObjetoContrato . " LIKE '%" . $this->objeto . "%'";

			$conector = "\n AND ";
		}

		$inConsultarValor = $this->inConsultaValor;
		$fatorMensal = "*12";
				
		$nmatributotempconsolidado = $this->getNmAtributoConsolidado(vocontrato::$nmAtrVlMensalContrato, $nmTabContratoATUAL);
		//$nmAtrAtributoValor = static::$NmTabContratoATUAL . "." . vocontrato::$nmAtrVlMensalContrato . "$fatorMensal";
		$nmAtrAtributoValor = $nmatributotempconsolidado . "$fatorMensal";		
		if($inConsultarValor != constantes::$CD_SIM){
			$nmatributotempconsolidado = $this->getNmAtributoConsolidado(vocontrato::$nmAtrVlGlobalContrato, $nmTabContratoATUAL);
			$nmAtrAtributoValor = $nmatributotempconsolidado;
			//$nmAtrAtributoValor = static::$NmTabContratoATUAL . "." . vocontrato::$nmAtrVlGlobalContrato;			
		}
		
		if ($this->valorInicial != null) {
			$filtro = $filtro . $conector . "$nmAtrAtributoValor >= " . getVarComoDecimal($this->valorInicial);

			$conector = "\n AND ";
		}

		if ($this->valorFinal != null) {
			$filtro = $filtro . $conector . "($nmAtrAtributoValor IS NULL || $nmAtrAtributoValor <= " . getVarComoDecimal($this->valorFinal) . ")";

			$conector = "\n AND ";
		}

		if ($this->numPeriodoEmAnosInicial != null) {
			$filtro = $filtro . $conector . filtroConsultarContratoConsolidacao::getSQLQtdAnosVigenciaContrato() . " >= " . getVarComoNumero($this->numPeriodoEmAnosInicial);

			$conector = "\n AND ";
		}

		if ($this->numPeriodoEmAnosFinal != null) {
			$filtro = $filtro . $conector . filtroConsultarContratoConsolidacao::getSQLQtdAnosVigenciaContrato() . " <= " . getVarComoNumero($this->numPeriodoEmAnosFinal);

			$conector = "\n AND ";
		}

		if ($this->inPrazoProrrogacao != null) {
			if($this->inPrazoProrrogacao == constantes::$CD_OPCAO_NENHUM){
				$filtro = $filtro . $conector . $nmTabelaContratoInfo . "." . voContratoInfo::$nmAtrInPrazoProrrogacao . " IS NULL ";
			}else{
				$filtro = $filtro . $conector . $nmTabelaContratoInfo . "." . voContratoInfo::$nmAtrInPrazoProrrogacao . " = " . getVarComoNumero($this->inPrazoProrrogacao);
			}
			$conector = "\n AND ";
		}

		if (isAtributoValido($this->cdOrgaoInterveniente)) {
			$nmatributotemp = "$nmTabelaContratoInfo." . voContratoInfo::$nmAtrCdOrgaoInterveniente;
			if($this->cdOrgaoInterveniente == constantes::$CD_OPCAO_TEM){				
				$filtro = $filtro . $conector . "($nmatributotemp IS NOT NULL AND $nmatributotemp <> ".constantes::$CD_OPCAO_NENHUM_INTEIRO.")";				
			}elseif($this->cdOrgaoInterveniente == constantes::$CD_OPCAO_NENHUM){
				$filtro = $filtro . $conector . " ($nmatributotemp IS NULL OR $nmatributotemp = ".constantes::$CD_OPCAO_NENHUM_INTEIRO.")";
			}else{
				$filtro = $filtro . $conector . " $nmatributotemp = " . getVarComoNumero($this->cdOrgaoInterveniente);
			}
			$conector = "\n AND ";
		}
		
		$inCaracteristicas = $this->inCaracteristicas;
		//var_dump($inCaracteristicas);
		if (isAtributoValido($inCaracteristicas) && ! $this->isAtributoArrayVazio ( $inCaracteristicas )) {
			//echo "entrou2";
			//$inOrAndFase = $this->inOR_AND_Fase;
			$strFiltroCaracteristica = getSQLBuscarAtributoSimOuNaoOuSeNulo (
					$inCaracteristicas,
					static::getDadosContratoColecaoCheckBox($this->isHistorico()),
					constantes::$CD_OPCAO_AND,
					false);

			$filtro = $filtro . $conector . $strFiltroCaracteristica;
			$conector = "\n AND ";
		}
		
		$pendencias = $this->vocontratoinfo->inPendencias;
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
		
		$faseDemanda = $this->faseDemanda;
		//var_dump($faseDemanda);
		if (isAtributoValido($faseDemanda)) {
		    //varDumpAdmin($faseDemanda);
			$arrayDominioFaseGeral = static::getDadosContratoDemandaColecaoCheckBox($nmTabContratoATUAL); 
			$arrayDominioFaseInterno = static::getDadosContratoDemandaColecaoCheckBox($nmTabelaContrato);
			
			$arrayCondicaoAdicional = static::getSQLFiltroConsultaCheckSimNaoComOpcaoNenhum(dominioFaseDemanda::$CD_PNCP, voContratoInfo::$nmAtrPlContratacaoPNCP, $faseDemanda);
			$arrayCondicaoAdicional = static::getSQLFiltroConsultaCheckSimNaoComOpcaoNenhum(dominioFaseDemanda::$CD_PNCP_Contrato, voContratoInfo::$nmAtrContratoPNCP, $faseDemanda, $arrayCondicaoAdicional);

			//outra forma de inserir consultas mais elaboradas
			//consulta que servira p identificar os termos incluidos no remessa tce
			
			$nmTabelaLicon = voContratoLicon::getNmTabela();
			$queryExists = "\n SELECT 'X' FROM  $nmTabelaLicon";			
			$queryExists .= " WHERE ";
			$queryExists .= "$nmTabelaLicon." . vocontrato::$nmAtrAnoContrato . "=$nmTabContratoATUAL." . vocontrato::$nmAtrAnoContrato;
			$queryExists .= "\n AND ";
			$queryExists .= "$nmTabelaLicon." . vocontrato::$nmAtrCdContrato . "=$nmTabContratoATUAL." . vocontrato::$nmAtrCdContrato;
			$queryExists .= "\n AND ";
			$queryExists .= "$nmTabelaLicon." . vocontrato::$nmAtrTipoContrato . "=$nmTabContratoATUAL." . vocontrato::$nmAtrTipoContrato ;
			$queryExists .= "\n AND ";
			$queryExists .= "$nmTabelaLicon." . vocontrato::$nmAtrCdEspecieContrato . "=$nmTabContratoATUAL." . vocontrato::$nmAtrCdEspecieContrato;
			$queryExists .= "\n AND ";
			$queryExists .= "$nmTabelaLicon." . vocontrato::$nmAtrSqEspecieContrato . "=$nmTabContratoATUAL." . vocontrato::$nmAtrSqEspecieContrato;
			$queryExists .= "\n AND ";
			$queryExists .= "$nmTabelaLicon." . voContratoLicon::$nmAtrInDesativado . "='N'";
			$queryExists .= "\n AND ";
			$queryExists .= "$nmTabelaLicon." . voContratoLicon::$nmAtrSituacao . " IN " . getColecaoComoStringFormatada(array_keys(dominioSituacaoContratoLicon::getColecaoIncluidoSucesso(false)), false, true);
			
			$nmatributoRemessa = vocontrato::$nmAtrIdRemessaTCE;
			$arraytempRemessa[constantes::$CD_SIM] = " $nmatributoRemessa IS NOT NULL OR EXISTS ($queryExists) ";
			$arraytempRemessa[constantes::$CD_NAO] = " $nmatributoRemessa IS NULL AND NOT EXISTS ($queryExists) ";
			$arrayCondicaoAdicional[dominioFaseDemanda::$CD_REMESSA_TCE] = $arraytempRemessa;						 
					    
			//varDumpAdmin($arrayCondicaoAdicional);
		    $strFiltroFase = getSQLBuscarAtributoSimOuNaoOuSeNulo (
					$faseDemanda,
					$arrayDominioFaseGeral,
					constantes::$CD_OPCAO_AND,
			        true,
			         null,
			     $arrayCondicaoAdicional
			    );

			$strFiltroFaseTabInterna = getSQLBuscarAtributoSimOuNaoOuSeNulo (
					$faseDemanda,
					$arrayDominioFaseInterno,
					constantes::$CD_OPCAO_AND,
			    true,
			    null,
			    $arrayCondicaoAdicional);
				// echo $strFiltroTpDemanda;
			
			//indicar no filtro que se for apostilamento nao deve validar se foi publicado			
			$filtro = $filtro . $conector . $strFiltroFase;
			//varDumpAdmin($strFiltroFase);
			//o filtro abaixo serve para fazer valer tambem nas consultas internas de vigencia principalmente
			$sqlSubstituicaoJoinContratoATUAL .= " $conector $strFiltroFaseTabInterna ";
			$conector = "\n AND ";
		}

		$inCaracteristicasGeraisSAD = $this->inCaracteristicasGeraisSAD;
		//var_dump($inCaracteristicasGeraisSAD);
		if (isAtributoValido($inCaracteristicasGeraisSAD)) {
			$opcoesselecionadas = getStringDoArrayComSeparador($inCaracteristicasGeraisSAD, constantes::$CD_CAMPO_SEPARADOR_CHAVES);
			$isObjPadronizadoSelecionado = existeStr1NaStr2(dominioEstudoTecnicoSAD::$CD_OBJ_PADRONIZADO, $opcoesselecionadas);
			$isEstudoTecnicoSelecionado = existeStr1NaStr2(dominioEstudoTecnicoSAD::$CD_ESTUDO_TECNICO, $opcoesselecionadas);			
			
			if($isObjPadronizadoSelecionado){
				/*$chave = dominio::getChaveCheckSimNao(dominioEstudoTecnicoSAD::$CD_OBJ_PADRONIZADO, $inCaracteristicasGeraisSAD);
				$indicador = dominio::getValorChaveCheckSimNao($chave);
				if($indicador == "N"){
					$not = "NOT";
				}else{
					$not = "";
				}*/
				
				$not = dominio::getValorChaveCheckSimNaoDeColecao(dominioEstudoTecnicoSAD::$CD_OBJ_PADRONIZADO, $inCaracteristicasGeraisSAD, true);
				$strFiltroEstudoSAD = voContratoInfo::$nmAtrInEstudoTecnicoSAD . " $not IN (" . getSQLStringFormatadaColecaoIN(array_keys(dominioEstudoTecnicoSAD::getColecaoChavesObjetoPadronizado())) . ")";
				$sqlConectorTemp = " OR ";
			}

			if($isEstudoTecnicoSelecionado){
				/*$chave = dominio::getChaveCheckSimNao(dominioEstudoTecnicoSAD::$CD_ESTUDO_TECNICO, $inCaracteristicasGeraisSAD);
				$indicador = dominio::getValorChaveCheckSimNao($chave);
				if($indicador == "N"){
					$not = "NOT";
				}else{
					$not = "";
				}*/
				$not = "";
				$not = dominio::getValorChaveCheckSimNaoDeColecao(dominioEstudoTecnicoSAD::$CD_OBJ_PADRONIZADO, $inCaracteristicasGeraisSAD, true);
				$strFiltroEstudoSAD .= $sqlConectorTemp  . voContratoInfo::$nmAtrInEstudoTecnicoSAD . " $not IN (" . getSQLStringFormatadaColecaoIN(array_keys(dominioEstudoTecnicoSAD::getColecaoChavesEstudoTecnico())) . ")";
			}
			
			if($isObjPadronizadoSelecionado || $isEstudoTecnicoSelecionado){
				$filtro = $filtro . $conector . "($strFiltroEstudoSAD)";
			}
			
			$conector = "\n AND ";
		}
		
		if (isAtributoValido($this->emailGestor)) {
			$email = $this->emailGestor;
			$strtemp = static::getSQLFiltroEmailGestorFiscal($email, filtroManterContrato::$NM_TAB_PESSOA_GESTOR);
			$filtro = $filtro . $conector . $strtemp;
			$conector = "\n AND ";
		}
			
		if (isAtributoValido($this->emailFiscal)) {
			$email = $this->emailFiscal;
			$strtemp = static::getSQLFiltroEmailGestorFiscal($email, filtroManterContrato::$NM_TAB_PESSOA_FISCAL);
			$filtro = $filtro . $conector . $strtemp;
			$conector = "\n AND ";
		}		
		
		if (isAtributoValido($this->inGestor)) {
			$temp = $this->inGestor == constantes::$CD_SIM? " IS NOT NULL ": " IS NULL ";

			$filtro = $filtro . $conector . $nmTabelaContratoInfo . "." . voContratoInfo::$nmAtrCdPessoaGestor . $temp;

			$conector = "\n AND ";
		}

		if ($this->gestor != null) {
			$arrayAtributos = array(
					filtroManterContrato::$NM_TAB_PESSOA_GESTOR . "." . vopessoa::$nmAtrNome,
					vocontrato::$nmAtrGestorContrato,					 
			);
			$nmAtributo = getSQLCOALESCE($arrayAtributos);
			$filtro = $filtro . $conector . " $nmAtributo LIKE '%" . utf8_encode ( $this->gestor ) . "%'";

			$conector = "\n AND ";
		}

		if ($this->orgaoGestor != null) {
			$nmTabelaOrgaoGestor = vogestor::getNmTabela();
			$nmAtributo = "$nmTabelaOrgaoGestor." . vogestor::$nmAtrDescricao;
			$filtro = $filtro . $conector . " $nmAtributo LIKE '%" . utf8_encode ( $this->orgaoGestor ) . "%'";
		
			$conector = "\n AND ";
		}
		
		if (isAtributoValido($this->cdOrgaoGestorPai)) {
			$nmTabelaOrgaoGestorPai = filtroManterGestor::$NM_TABELA_ORGAOPAI;
			$nmAtributo = "$nmTabelaOrgaoGestorPai." . vogestor::$nmAtrCd;
			$filtro = $filtro . $conector . " $nmAtributo = " . getVarComoNumero($this->cdOrgaoGestorPai);
		
			$conector = "\n AND ";
		}
		
		if (isAtributoValido($this->inFiscal)) {
			$temp = $this->inFiscal == constantes::$CD_SIM? " IS NOT NULL ": " IS NULL ";
		
			$filtro = $filtro . $conector . $nmTabelaContratoInfo . "." . voContratoInfo::$nmAtrCdPessoaFiscal . $temp;
		
			$conector = "\n AND ";
		}
		
		if (isAtributoValido($this->fiscal)) {						
			$nmAtributo = filtroManterContrato::$NM_TAB_PESSOA_FISCAL . "." . vopessoa::$nmAtrNome;
			$filtro = $filtro . $conector . " $nmAtributo LIKE '%" . utf8_encode ( $this->fiscal ) . "%'";
		
			$conector = "\n AND ";
		}
		
		if ($this->orgaoFiscal != null) {
			$nmAtributo = filtroManterContrato::$NM_TAB_PESSOA_FISCAL . "." . vogestor::$nmAtrDescricao;
			$filtro = $filtro . $conector . " $nmAtributo LIKE '%" . utf8_encode ( $this->orgaoFiscal) . "%'";		
			$conector = "\n AND ";
		}
		
		$vocontratoinfo = $this->vocontratoinfo;
		if($vocontratoinfo != null){
		    //$vocontratoinfo = new voContratoInfo();
		    $contratoPEI = $vocontratoinfo->contratoPEIntegrado;
		    if (isAtributoValido($contratoPEI)) {
		        $filtro = $filtro . $conector . voContratoInfo::$nmAtrContratoPEIntegrado . "=" . getVarComoString($contratoPEI);
		    }
		    
		    $plPNCP = $vocontratoinfo->plContratacaoPNCP;
		    if (isAtributoValido($plPNCP)) {
		        $filtro = $filtro . $conector . voContratoInfo::$nmAtrPlContratacaoPNCP . " LIKE '%" . $plPNCP . "%'";
		    }
		    
		    $ctPNCP = $vocontratoinfo->contratoPNCP;
		    if (isAtributoValido($ctPNCP)) {
		        //varDumpAdmin($ctPNCP);
		        if($ctPNCP != constantes::$CD_OPCAO_NENHUM){
		            $filtro = $filtro . $conector . voContratoInfo::$nmAtrContratoPNCP . " LIKE '%" . $ctPNCP . "%'";
		        }else{		            
		            $filtro = $filtro . $conector . voContratoInfo::$nmAtrContratoPNCP . " IS NULL ";
		        }		           
		    }
		    
		    $cdRegramento = $vocontratoinfo->cdRegramentoPL;
		    if (isAtributoValido($cdRegramento)) {
		        $filtro = $filtro . $conector . voContratoInfo::$nmAtrCdRegramentoPL . "=" . getVarComoString($cdRegramento);		        
		    }
		}
		
		if (isAtributoValido($this->contratoEfisco)) {
			$contratoefisco = $this->contratoEfisco;			
			$arrayefisco = voContratoInfo::getArrayCodigoContratoEfiscoValido($contratoefisco, false);
			//varDumpAdmin($arrayefisco);
			
			$cdEfisco = $arrayefisco[1];
			$anoEfisco = $arrayefisco[2];
			$ugEfisco = $arrayefisco[3];
			
			if(isAtributoValido($cdEfisco) && is_numeric($cdEfisco)){
				//echooAdmin($cdEfisco);
				$filtro = $filtro . $conector . voContratoInfo::$nmAtrCdContratoEfisco . "=$cdEfisco";
			}
				
			if(isAtributoValido($anoEfisco) && is_numeric($anoEfisco)){
				//echooAdmin($anoEfisco);
				$filtro = $filtro . $conector . voContratoInfo::$nmAtrAnoContratoEfisco . "=$anoEfisco";
			}
				
			if(isAtributoValido($ugEfisco)){
				$filtro = $filtro . $conector . voContratoInfo::$nmAtrUGContratoEfisco . "=" . getVarComoString($ugEfisco);
			}
				
			$conector = "\n AND ";
		}
		
		if (isAtributoValido($this->cdSetorOrgaoDemandantePL)) {
			//basta checar se tem valor, posto que assim o check foi selecionado
			$nmAtributoOrgaoContratoInfo = voContratoInfo::$nmAtrCdPLOrgaoSetor;
			$nmAtributoOrgaoARP = "$nmTabelaARP.".voARP::$nmAtrCdOrgaoGestor;
			$checkExceto = isAtributoValido($this->inExcetoSetorOrgaoDemandantePL);
			
			$valor = $this->cdSetorOrgaoDemandantePL;			
			if($checkExceto){
				$operacao = " NOT ";
			}							
			$filtro = $filtro . $conector .  "$operacao ($nmAtributoOrgaoContratoInfo = $valor OR $nmAtributoOrgaoARP = $valor)";		
		
			$conector = "\n AND ";
		}	
		
		$inNLC = $this->inNLC;
		if (isAtributoValido($inNLC)) {
			//ECHO "PEGOU";
			$inNLCBoolean = getAtributoComoBooleano($inNLC);
			$colecaoNLC = dominioProrrogacaoContrato::getColecaoNovaLeiLicitacoes();
			$operador = "";
			if(!$inNLCBoolean){
				$operador = " NOT";
			}
			$comparar = "$operador IN (" . getSQLStringFormatadaColecaoIN($colecaoNLC) . ")";
			$filtro = $filtro . $conector . $nmTabelaContratoInfo . "." . voContratoInfo::$nmAtrInPrazoProrrogacao . $comparar;
		
			//ECHO $filtro;
			$conector  = "\n AND ";
		}
		
		if (isAtributoValido($this->anoIntervaloFimVigencia)) {
			$anoTemp = $this->anoIntervaloFimVigencia;		
			$this->dtFimVigenciaFinal = getDataMesHtml("31", "12", $anoTemp);;
			$this->dtFimVigenciaInicial = getDataMesHtml("01", "01", $anoTemp);
		}
		
		if ($this->mesIntervaloFimVigencia != null) {
			if($this->anoIntervaloFimVigencia == null){
				$this->anoIntervaloFimVigencia = getAnoHoje();
			}
			$anoTemp = $this->anoIntervaloFimVigencia;

			$this->dtFimVigenciaFinal = getDataUltimoDiaMesHtml($this->mesIntervaloFimVigencia, $anoTemp);
			$this->dtFimVigenciaInicial = getDataMesHtml("01", $this->mesIntervaloFimVigencia, $anoTemp);
		}

		if ($this->anoAssinatura != null) {
			$anoTemp = $this->anoAssinatura;
		
			$this->dtAssinaturaFinal = "31/12/$anoTemp";
			$this->dtAssinaturaInicial = "01/01/$anoTemp";
		}
		
		if ($this->dtAssinaturaInicial != null) {
			$nmatributotempconsolidado = $this->getNmAtributoConsolidado(vocontrato::$nmAtrDtAssinaturaContrato, $nmTabContratoATUAL);
			$colunaAComparar = $nmatributotempconsolidado;		
			//$colunaAComparar = "$nmTabContratoATUAL." . vocontrato::$nmAtrDtAssinaturaContrato;
					
			$sqlFiltroTemp = getSQLConsultaIntervaloData($colunaAComparar, $this->dtAssinaturaInicial, ">=");
			$filtro = $filtro . $conector . $sqlFiltroTemp;
				
			$conector = "\n AND ";
		}
		
		if ($this->dtAssinaturaFinal != null) {
			$nmatributotempconsolidado = $this->getNmAtributoConsolidado(vocontrato::$nmAtrDtAssinaturaContrato, $nmTabContratoATUAL);
			$colunaAComparar = $nmatributotempconsolidado;
			//$colunaAComparar = "$nmTabContratoATUAL." . vocontrato::$nmAtrDtAssinaturaContrato;
			 
			$sqlFiltroTemp = getSQLConsultaIntervaloData($colunaAComparar, $this->dtAssinaturaFinal, "<=");
			$filtro = $filtro . $conector . $sqlFiltroTemp;
		
			$conector = "\n AND ";
		}
				
		//$sqlSubstituicaoJoinContratoATUAL = "";
		if ($this->dtFimVigenciaInicial != null) {
			$colunaAComparar = $colunaACompararDtFim;
				
			$sqlFiltroTemp = getSQLConsultaIntervaloData($colunaAComparar, $this->dtFimVigenciaInicial, ">=");
			//$sqlFiltroTemp = "($colunaAComparar IS NOT NULL AND $colunaAComparar >= " . getVarComoData($this->dtFimVigenciaInicial) . ") ";
			$filtro = $filtro . $conector . $sqlFiltroTemp;
				
			//vai sem o nome da tabela porque o filtro abaixo vai ser utilizado na tabela interna do maior SQ no join
			//[ATENCAO: COMENTOU O TRECHO ABAIXO APOS A MUDANCA COM DATA FIM VIGENCIA CONSIDERANDO ORDEM DE PARALISACAO]: checar se isso tratá algum impacto
			//$sqlSubstituicaoJoinContratoATUAL .= " AND " . getSQLConsultaIntervaloData(vocontrato::$nmAtrDtVigenciaFinalContrato, $this->dtFimVigenciaInicial, ">=");

			$conector = "\n AND ";
		}

		if ($this->dtFimVigenciaFinal != null) {
			$colunaAComparar = $colunaACompararDtFim;
			$sqlFiltroTemp = getSQLConsultaIntervaloData($colunaAComparar, $this->dtFimVigenciaFinal, "<=");
			//$sqlFiltroTemp = "($colunaAComparar IS NOT NULL AND $colunaAComparar <= " . getVarComoData($this->dtFimVigenciaFinal) . ") ";
			$filtro = $filtro . $conector . $sqlFiltroTemp;
				
			//$sqlSubstituicaoJoinContratoATUAL .= " AND " . getSQLConsultaIntervaloData(vocontrato::$nmAtrDtVigenciaFinalContrato, $this->dtFimVigenciaFinal, "<=");

			$conector = "\n AND ";
		}
		
		if($this->cdTpDemandaContratoAtual != null){
			;			
		}
		
		if ($this->dtVigencia != null) {			
			$filtrovigenciatemp = getSQLDataVigenteSimplesPorData(static::$NmTabContratoConsolidado, $this->dtVigencia, vocontrato::$nmAtrDtVigenciaInicialContrato, static::$NmColDtFimVigencia);			
			$filtro = $filtro . $conector . $filtrovigenciatemp;
			//echo $filtro;
			$conector = "\n AND ";				
			//so permite busca pelo tipo de vigencia se a data de vigencia for nula
			$this->tpVigencia = "";
		}else{
			//so permite busca pelo tipo de vigencia se a data de vigencia for nula
			if (isAtributoValido($this->tpVigencia) && $this->tpVigencia != constantes::$CD_OPCAO_TODOS) {
				if ($this->tpVigencia == dominioTpVigencia::$CD_OPCAO_VIGENTES) {
					$filtrovigenciatemp = getSQLDataVigenteSqSimples(static::$NmTabContratoConsolidado, vocontrato::$nmAtrDtVigenciaInicialContrato, static::$NmColDtFimVigencia);				
				} else if ($this->tpVigencia == dominioTpVigencia::$CD_OPCAO_NAO_VIGENTES) {
					$filtrovigenciatemp = getSQLDataNaoVigenteSqSimples(static::$NmTabContratoConsolidado, vocontrato::$nmAtrDtVigenciaInicialContrato, static::$NmColDtFimVigencia);					
				} 

				$filtro = $filtro . "$conector $filtrovigenciatemp";
									
				$conector = "\n AND ";
			}
			
		}
				
		if (isAtributoValido($this->inContratoProrrogacaoValida) && $this->inContratoProrrogacaoValida == 'S'){
			$nmatributotempconsolidado = $this->getNmAtributoConsolidado(vocontrato::$nmAtrDtVigenciaInicialContrato, $nmTabContratoATUAL); 
			$sqlFiltroTemp = getSQLFiltroDataValidaNaoVazia($nmatributotempconsolidado);
			$filtro = $filtro . $conector . $sqlFiltroTemp;
			$conector = "\n AND ";
		}		
			
		//substitui $CD_CAMPO_SUBSTITUICAO feito desde a confeccao do join da consulta em dbcontratoinfo
		$this->setSQLFiltrosASubstituir($sqlSubstituicaoJoinContratoATUAL);
		//varDumpAdmin($sqlSubstituicaoJoinContratoATUAL);

		//como a consulta nao vê historico, os contratos so servem se ativados
		$filtro = $filtro . $conector . "$nmTabelaContrato." .vocontrato::$nmAtrInDesativado . "='N' ";				

		$this->formataCampoOrdenacao ( new voContratoInfo());
		// finaliza o filtro
		$filtro = parent::getFiltroSQL ( $filtro, $comAtributoOrdenacao );		
		//echooAdmin( "Filtro:$filtro<br>");
		//echo $sqlSubstituicaoJoinContratoATUAL;

		return $filtro;
	}
	
	/**
	 * FUNCAO QUE CRIA O WHERE QUE VAI NO JOIN COM A TABELA DE DATA MAXIMA PARA TRAZER O SQMAXIMO, para aqueles termos de mesmo contrato assinados na mesma data
	 * @param string $nmTabelaConsolidado
	 * @param string $nmTabelaTermoMAXDataass
	 * @return string
	 */
	static function getSqlFiltroSQMAximoContrato($nmTabelaConsolidado, $nmTabelaTermoMAXDataass, $filtroAuxiliar=null){
		$nmatributosq = vocontrato::$nmAtrSqContrato;
		$nmtabelainterna = vocontrato::getNmTabela();
		$nmtabelaInfo = voContratoInfo::getNmTabela();
		
		$comJoinContratoInfo = " INNER JOIN $nmtabelaInfo "
		. " ON $nmtabelaInfo." .vocontrato::$nmAtrTipoContrato . " = $nmtabelainterna." . vocontrato::$nmAtrTipoContrato
		. " AND $nmtabelaInfo." .vocontrato::$nmAtrAnoContrato . " = $nmtabelainterna." . vocontrato::$nmAtrAnoContrato
		. " AND $nmtabelaInfo." .vocontrato::$nmAtrCdContrato . " = $nmtabelainterna." . vocontrato::$nmAtrCdContrato
		. " AND $nmtabelaInfo." .vocontrato::$nmAtrInDesativado . " = 'N'";
		
		$queryinterna = "SELECT MAX($nmatributosq) FROM $nmtabelainterna $comJoinContratoInfo WHERE "
				. "$nmtabelainterna." . vocontrato::$nmAtrCdContrato . " = $nmTabelaTermoMAXDataass." . vocontrato::$nmAtrCdContrato
				. " AND $nmtabelainterna." .vocontrato::$nmAtrTipoContrato . " = $nmTabelaTermoMAXDataass." . vocontrato::$nmAtrTipoContrato
				. " AND $nmtabelainterna." .vocontrato::$nmAtrAnoContrato . " = $nmTabelaTermoMAXDataass." . vocontrato::$nmAtrAnoContrato 
				. " AND $nmtabelainterna." .vocontrato::$nmAtrDtAssinaturaContrato . " = $nmTabelaTermoMAXDataass." . vocontrato::$nmAtrDtAssinaturaContrato
				. " AND $nmtabelainterna." .vocontrato::$nmAtrInDesativado . " = 'N'"
				. $filtroAuxiliar
		;
	
		$retorno = "$nmTabelaConsolidado." . $nmatributosq . " = ($queryinterna)";
		//varDumpAdmin($retorno);
		
		return $retorno;
	}
	
	/**
	 * Metodo que relaciona o codigo do dominio ao atributo no banco com cujo valor sera comparado
	 * eh usado quando a consulta tiver dados check box de uma entidade, cujo filtro eh do tipo sim ou nao via checkbox
	 * @return string[]
	 */
	static function getDadosContratoDemandaColecaoCheckBox($nmTab) {
		/*$retorno = array (
				dominioFaseDemanda::$CD_SEM_EMPENHO => "$nmTab." . vocontrato::$nmAtrNumEmpenhoContrato,				
		);
		
		$retorno = putElementoArray2NoArray1ComChaves ( $retorno, static::getDadosFiltroContratoColecaoCheckBox($nmTab));		
	
		return $retorno;*/
		return static::getDadosFiltroContratoColecaoCheckBox($nmTab);
	}

	static function getDadosFiltroContratoColecaoCheckBox($nmTab) {
		$retorno = array (
		        dominioFaseDemanda::$CD_SEM_EMPENHO =>  "$nmTab." . vocontrato::$nmAtrNumEmpenhoContrato,
		        dominioFaseDemanda::$CD_ASSINADO =>  "$nmTab." . vocontrato::$nmAtrDtAssinaturaContrato,
				dominioFaseDemanda::$CD_PUBLICADO => "$nmTab." . vocontrato::$nmAtrDtPublicacaoContrato,
		        dominioFaseDemanda::$CD_REMESSA_TCE => "$nmTab." .vocontrato::$nmAtrIdRemessaTCE,
				dominioFaseDemanda::$CD_PEINTEGRADO => voContratoInfo::$nmAtrContratoPEIntegrado,
		      dominioFaseDemanda::$CD_PNCP => voContratoInfo::$nmAtrPlContratacaoPNCP,
		      dominioFaseDemanda::$CD_PNCP_Contrato => voContratoInfo::$nmAtrContratoPNCP,

		);
	
		return $retorno;
	}
	
	function getSQLTermoMaiorSqVigencia($nmTabContrato, $isTabInterna = true, $tpvigencia = null){
		$comWhere = $isTabInterna;

		$retorno = "";
		//pega o contrato atual (termo atual), maior sequencial, desde que a data final de vigencia nao seja nula ou '0000-00-00'
		if($isTabInterna){
			//para o caso de ser filtro de tabela interna
			$nmColunaDtInicioComparacao = "$nmTabContrato." . vocontrato::$nmAtrDtVigenciaInicialContrato;
			$nmColunaDtFimComparacao = "$nmTabContrato." . vocontrato::$nmAtrDtVigenciaFinalContrato;
			
		}else{
			//para o caso da consulta se referir ao filtro da tela de chamada, sempre deverá ser o campo abaixo
			$nmColunaDtInicioComparacao = static::getAtributoDtFimVigenciaConsolidacao(vocontrato::$nmAtrDtVigenciaInicialContrato);
			$nmColunaDtFimComparacao = static::getAtributoDtFimVigenciaConsolidacao();
		}

		$where = "WHERE";
		if(!$comWhere){
			$where = "";
		}
		
		//deve ser permitida data fim nula na tabela interna, posto que ela eh quem traz os contratos que serao comparados
		//ja na tabela externa, eh onde se restringe a exibicao, permitindo apenas data fim nula para contrato COVID
		if(!$isTabInterna){
			//por enquanto so permite data fim nula para contratos CLASSIFICADOS como COVID
			$nmAtributoInProrrogacao = voContratoInfo::$nmAtrInPrazoProrrogacao;
			$valorAtributoInProrrogacao = dominioProrrogacaoContrato::$CD_COVID;
				
			$sqlPermiteDataFimNula = "AND $nmAtributoInProrrogacao = $valorAtributoInProrrogacao";
		}
		
		//varDumpAdmin($tpvigencia);

		$isvigenciavalida = !isAtributoValido($tpvigencia) || $tpvigencia == dominioTpVigencia::$CD_OPCAO_VIGENTES || $tpvigencia == dominioTpVigencia::$CD_OPCAO_VIGENCIA_VALIDA;
		
		$retorno = " $where ";
		$sqlconector = "";
		if($isvigenciavalida){		
			$retorno .= " (($nmColunaDtFimComparacao IS NOT NULL AND $nmColunaDtFimComparacao <> '0000-00-00')"
					." OR ($nmColunaDtFimComparacao IS NULL $sqlPermiteDataFimNula))";
			
			$sqlconector = " AND ";
		}		

		if($this->cdEspecie != null){
			$retorno .= $sqlconector . $this->getSQLFiltroCdEspecie($nmTabContrato);
		}		
		
		//varDumpAdmin($retorno);		
		
		return $retorno;
	}

	/**
	 * Traz  o sql que permite calcular o periodo de vigencia total de um contrato
	 * @return string
	 */
	static function getSQLQtdAnosVigenciaContrato($casasdecimais=1, $nmatributoDtInicioOpcional=null, $nmatributoDtFimOpcional=null){
		if(!isAtributoValido($nmatributoDtInicioOpcional)){
			$nmatributoDtInicioOpcional = static::$NmTabContratoMater . "." . vocontrato::$nmAtrDtVigenciaInicialContrato;
		}
 
		$colunaAComparar = static::getAtributoDtFimVigenciaConsolidacao($nmatributoDtFimOpcional);
		$nmAnosOrdinarios = getDataSQLDiferencaAnos($nmatributoDtInicioOpcional, $colunaAComparar, $casasdecimais);
		$nmAnosParalisados = getSQLCOALESCE(array(static::$NMATRIBUTO_OP_PRAZO,0));
		$retorno = $nmAnosOrdinarios; 
		$retorno = "($nmAnosOrdinarios - $nmAnosParalisados)";
		//echooAdmin($retorno);
		return $retorno;
	}
			
	/**
	 * calcula o prazo suspenso do contrato
	 * @param number $casasdecimais
	 * @return string
	 */
	static function getSQLJoinNumPeriodoAnoParalisacao($nmTabContratoPrincipal, $casasdecimais=2){
		$nmTabelaPeriodoParalisado = static::$NMTABELA_OP_PRAZO;
		$nmTabelaContrato = vocontrato::getNmTabela();
		$nmAtribDtInicio = vocontrato::$nmAtrDtVigenciaInicialContrato; 
		$nmAtribDtFim = vocontrato::$nmAtrDtVigenciaFinalContrato;
		$nmAtribRetorno = static::$NMATRIBUTO_OP_PRAZO;
		
		$atribRetorno = "SUM(".getDataSQLDiferencaAnos($nmAtribDtInicio, $nmAtribDtFim, $casasdecimais) . ") AS  $nmAtribRetorno"; 
		$nmAtributosChave = array(vocontrato::$nmAtrAnoContrato, vocontrato::$nmAtrCdContrato, vocontrato::$nmAtrTipoContrato); 
		$nmAtributosChave = getColecaoEntreSeparadorAspas($nmAtributosChave, ",", false); 
		
		$sqlmain = "(SELECT $atribRetorno,$nmAtributosChave FROM $nmTabelaContrato ";
		$sqlmain .= "\n WHERE $nmTabelaContrato.".vocontrato::$nmAtrCdEspecieContrato." = '".dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_ORDEM_PARALISACAO."'";
		$sqlmain .= "\n AND $nmTabelaContrato.".vocontrato::$nmAtrInDesativado."='N'";
		$sqlmain .= "\n GROUP BY $nmAtributosChave) ";	
		
		$sql = " $sqlmain $nmTabelaPeriodoParalisado ";
		$sql .= "\n ON $nmTabContratoPrincipal." . vocontrato::$nmAtrAnoContrato . "=$nmTabelaPeriodoParalisado." . vocontrato::$nmAtrAnoContrato;
		$sql .= "\n AND $nmTabContratoPrincipal." . vocontrato::$nmAtrTipoContrato . "=$nmTabelaPeriodoParalisado." . vocontrato::$nmAtrTipoContrato;
		$sql .= "\n AND $nmTabContratoPrincipal." . vocontrato::$nmAtrCdContrato . "=$nmTabelaPeriodoParalisado." . vocontrato::$nmAtrCdContrato;
				
		return $sql;
	}

	static function getSQLPrazoProrrogacao($colunaComparar, $alias){
		$sqlbooleano4anos =  "$colunaComparar IN " . getSQLStringFormatadaColecaoIN(dominioProrrogacaoContrato::getColecaoPrazoLegalContratos()[4], false, true);
		$sqlbooleano5anos =  "$colunaComparar IN " . getSQLStringFormatadaColecaoIN(dominioProrrogacaoContrato::getColecaoPrazoLegalContratos()[5], false, true);
		$sqlbooleano10anos =  "$colunaComparar IN " . getSQLStringFormatadaColecaoIN(dominioProrrogacaoContrato::getColecaoPrazoLegalContratos()[10], false, true);
	
		$retorno = getSQLCASEBooleano($sqlbooleano4anos, 4,
				getSQLCASEBooleano($sqlbooleano5anos, 5,
						getSQLCASEBooleano($sqlbooleano10anos, 10,"'*indt.'"))
				, $alias);
			
		return $retorno;
	}
	
	static function getSQLComparacaoPrazoProrrogacao($filtroPorrogacao, $nmatributoDtInicioOpcional=null, $nmatributoDtFimOpcional=null){
		//prorrogacao excepcional eh cabivel somente na modalidade do art. 57, II
		//um formato para o filtro que nao tenha a ver com prorrogacao excepcional, cabivel apenas para o art 57,II, 
		//conforme art 57, par 4, lei 8666
		//se nada tiver a ver com excepcional, o formato do filtro deve ser no modo loop abaixo porque deve levar em consideracao todos os tipos de prorrogacao
		//caso contrario, basta verificar para o art 57, II, que eh o unico que admite prorrogacao excepcional
		if(!isAtributoValido($nmatributoDtFimOpcional)){
			$nmatributoDtFimOpcional = static::$NmTabContratoConsolidado . "." . static::$NmColDtFimVigencia;			
		}
		if(!isAtributoValido($nmatributoDtInicioOpcional)){
			$nmatributoDtInicioOpcional = static::$NmTabContratoConsolidado . "." . vocontrato::$nmAtrDtVigenciaInicialContrato;
		}
		
		$nmAtributoAcomparar = static::getSQLQtdAnosVigenciaContrato(1, $nmatributoDtInicioOpcional, $nmatributoDtFimOpcional);
		
		if(!array_key_exists($filtroPorrogacao, dominioProrrogacaoFiltroConsolidacao::getColecaoExcepcional())){
			//if(!in_array($filtroPorrogacao, array_keys(dominioProrrogacaoFiltroConsolidacao::getColecaoExcepcional()))){
			//echo "normal";
			//echo " $filtroPorrogacao teste";
			if($filtroPorrogacao == dominioProrrogacaoFiltroConsolidacao::$CD_PRORROGAVEL){
				$sinal = "<";
				$strFiltroAlternativoEscopo = voContratoInfo::$nmAtrInEscopo . "='S'";
				$strFiltroAlternativoEscopo = "$strFiltroAlternativoEscopo OR ";
			}else{
				$sinal = ">=";
			}
				
			$STR_SUBSTITUIR_IND_PROR = constantes::$CD_CAMPO_SUBSTITUICAO . "INDICADOR_PROR";
			$STR_SUBSTITUIR_VALOR_PRAZO = constantes::$CD_CAMPO_SUBSTITUICAO . "VALOR_PRAZO";
			
			$filtroTemp = $strFiltroAlternativoEscopo . voContratoInfo::$nmAtrInPrazoProrrogacao 
				. " = $STR_SUBSTITUIR_IND_PROR AND $nmAtributoAcomparar >=0 AND $nmAtributoAcomparar $sinal " 
						. $STR_SUBSTITUIR_VALOR_PRAZO;
			$operadorSQL = " OR ";
				
			//foreach (array_keys(dominioProrrogacaoContrato::getColecaoValidacaoSQL()) as $chave){
			foreach (dominioProrrogacaoContrato::getColecaoValidacaoSQL() as $chave){
				$temp = str_replace($STR_SUBSTITUIR_IND_PROR, $chave, $filtroTemp);
				$temp = str_replace($STR_SUBSTITUIR_VALOR_PRAZO, dominioProrrogacaoContrato::getPrazoProrrogacao($chave), $temp);
					
				$retorno .= "($temp)$operadorSQL";
			}
				
			// tamanho da string retirada do fim do retorno
			//varDumpAdmin($retorno);
			$retorno = removerUltimaString($operadorSQL, $retorno);
				
		}else{
			//echo "excepcional";
			//apenas para os filtros de prorrogacao excepcional
			if($filtroPorrogacao == dominioProrrogacaoFiltroConsolidacao::$CD_PERMITE_EXCEPCIONAL){
				//$sinal = "=";
				$sinal = "<=";
			}else{
				//$sinal = ">=1+";
				$sinal = ">";
			}

			$chave = $STR_SUBSTITUIR_IND_PROR = dominioProrrogacaoContrato::$CD_ART57_II;
			$STR_SUBSTITUIR_VALOR_PRAZO = dominioProrrogacaoContrato::getPrazoProrrogacao($chave);				
			 
			$temp = voContratoInfo::$nmAtrInPrazoProrrogacao . " = $STR_SUBSTITUIR_IND_PROR AND $nmAtributoAcomparar >=0 AND $nmAtributoAcomparar $sinal " . $STR_SUBSTITUIR_VALOR_PRAZO;
			$operadorSQL = " OR ";
			//$retorno .= "($temp)$operadorSQL";
			$retorno .= "$temp";
		}

		//para o caso de permitir sempre prorrogacao e a busca for por prorrogaveis
		if($filtroPorrogacao == dominioProrrogacaoFiltroConsolidacao::$CD_PRORROGAVEL){
			$retorno = "($retorno) OR ";
			$retorno .= "(" . voContratoInfo::$nmAtrInPrazoProrrogacao . " IS NULL OR "
					. voContratoInfo::$nmAtrInPrazoProrrogacao ." IN (". getSQLStringFormatadaColecaoIN(array_keys(dominioProrrogacaoContrato::getColecaoPermiteProrrogacaoSQL())) . "))";
		}else if($filtroPorrogacao == dominioProrrogacaoFiltroConsolidacao::$CD_NAOPRORROGAVEL){
			//mesma logica acima
			$retorno = "($retorno) OR ";
			//$retorno .= "(". voContratoInfo::$nmAtrInPrazoProrrogacao ." IN (". getSQLStringFormatadaColecaoIN(array_keys(dominioProrrogacaoContrato::getColecaoPermiteProrrogacaoSQL())) . "))";
			$retorno .= "(". voContratoInfo::$nmAtrInEscopo . "='S' AND " 
					. voContratoInfo::$nmAtrInPrazoProrrogacao ." NOT IN (". getSQLStringFormatadaColecaoIN(array_keys(dominioProrrogacaoContrato::getColecaoPermiteProrrogacaoSQL())) . "))";
		}

		$retorno = "($retorno)";
		//varDumpAdmin($retorno);

		return $retorno;
	}
	
	static function getNmColNumDiasVencimento($nmAtributoRetornoConsulta=null){
		$nmtabconsolidado = static::$NmTabContratoConsolidado;
		$colunaAComparar = static::getAtributoDtFimVigenciaConsolidacao("$nmtabconsolidado.".static::$NmColDtFimVigencia);
		
		$retorno = $nmAtributoDataNotificacao = getDataSQLDiferencaDias(getVarComoDataSQL(getDataHoje()), $colunaAComparar);
		if(isAtributoValido($nmAtributoRetornoConsulta)){
			$retorno = $retorno . " AS $nmAtributoRetornoConsulta ";
		}
		return $retorno;
	}
	
	static function getAtributoDtFimVigenciaConsolidacao($nmAtributoOpcional=null){ 
		if($nmAtributoOpcional == null){
			$nmAtributoOpcional = vocontrato::$nmAtrDtVigenciaFinalContrato;
		}		

		$temtabela = existeStr1NaStr2(".", $nmAtributoOpcional); 
		$nmTempAtributoDtVigenciaFim = $nmAtributoOpcional;
		if(!$temtabela){
			$nmTabContratoATUAL = static::$NmTabContratoATUAL;
			$nmTempAtributoDtVigenciaFim = "$nmTabContratoATUAL." . $nmAtributoOpcional;
		}
		
		$nmTempAtributoDtVigenciaFim = getComparacaoWhereDataVigencia($nmTempAtributoDtVigenciaFim);

		return $nmTempAtributoDtVigenciaFim;
	}

	function getNmTabelaContrato(){
		$retorno = (new vocontrato())->getNmTabelaEntidade($this->isHistorico );
		if($this->isTabelaContratoConsolidada){
			$retorno = static::$NmTabContratoConsolidado;
		}
		return $retorno; 
	}
	function getAtributoOrdenacaoDefault() {
		$nmTabela = $this->getNmTabelaContrato();
		$retorno = $nmTabela . "." . vocontrato::$nmAtrTipoContrato . " " . $this->cdOrdenacao
		. "," . $nmTabela . "." . vocontrato::$nmAtrAnoContrato . " " . $this->cdOrdenacao
		. "," . $nmTabela . "." . vocontrato::$nmAtrCdContrato . " " . $this->cdOrdenacao;
		//return $retorno;
		return "";
	}
	
	function getAtributosOrdenacao() {
		$nmTabela = $this->getNmTabelaContrato();
		$nmTabelaContratoInfo = voContratoInfo::getNmTabela();
		$nmTabAtualOld = static::$NmTabContratoATUAL;
		$nmTabContratoMater = filtroConsultarContratoConsolidacao::$NmTabContratoConsolidado;
		
		$arrayatributosconsolidado = static::getColecaoNomeAtributosTabelaContratoConsolidada();		
		$nmatribAssinaturaAtual = $this->getNmAtributoConsolidado(vocontrato::$nmAtrDtAssinaturaContrato, $nmTabAtualOld, $arrayatributosconsolidado);
		
		$nmatribFimVigencia = $this->getNmAtributoConsolidado(vocontrato::$nmAtrDtVigenciaFinalContrato, $nmTabAtualOld, $arrayatributosconsolidado);
		$nmatribVlGlobal = $this->getNmAtributoConsolidado(vocontrato::$nmAtrVlGlobalContrato, $nmTabAtualOld, $arrayatributosconsolidado);
		
		$varAtributos = array (
				"$nmTabela.".vocontrato::$nmAtrAnoContrato => "Ano",
				"$nmTabela.".vocontrato::$nmAtrCdContrato => "Número",
				"$nmTabela.".vocontrato::$nmAtrTipoContrato => "Tipo",
								
		        "$nmTabContratoMater.".vocontrato::$nmAtrTipoContrato => "Assinatura.MATER",
		        $nmatribAssinaturaAtual => "Assinatura.Atual",
				"$nmTabela." . vocontrato::$nmAtrDtVigenciaInicialContrato => "Inicio.Vigencia",
				$nmatribFimVigencia => "Fim.Vigencia",
				$nmatribVlGlobal => "Valor",
		        
		        "$nmTabelaContratoInfo." . voContratoInfo::$nmAtrDhUltAlteracao => "Dh.Alt.Info.Geral"
		);
		return $varAtributos;
	}
	/**
	 * usado para fases retiradas da planilha
	 */
	static function getColecaoCaracteristicas() {
		$retorno = array (
				voContratoInfo::$nmAtrInEscopo => static::$DS_ESCOPO,
				voContratoInfo::$nmAtrInCredenciamento => static::$DS_CREDENCIAMENTO,
				//voContratoInfo::$nmAtrInSeraProrrogado => static::$DS_PRORROGADO,
				//voDemanda::$nmAtrAno => static::$DS_DEMANDA,
		);

		return $retorno;
	}

	/**
	 * Metodo que relaciona o codigo do dominio ao atributo no banco com cujo valor sera comparado
	 * eh usado quando a consulta tiver dados check box de uma entidade, cujo filtro eh do tipo sim ou nao via checkbox
	 * @return string[]
	 */
	static function getDadosContratoColecaoCheckBox($isTabHistorico) {
		$nmTabelaDemanda = voDemanda::getNmTabelaStatic ( false );
		$retorno = array (
				voContratoInfo::$nmAtrInEscopo => voContratoInfo::$nmAtrInEscopo,
				voContratoInfo::$nmAtrInCredenciamento => voContratoInfo::$nmAtrInCredenciamento,
				//voContratoInfo::$nmAtrInSeraProrrogado => voContratoInfo::$nmAtrInSeraProrrogado,
				//voDemanda::$nmAtrAno => filtroConsultarContratoConsolidacao::getAtributoConsultaTemDemanda("$nmTabelaDemanda." . voDemanda::$nmAtrAno),
		);

		return $retorno;
	}
 
	/**
	 * retorna os atributos que serao totalizados
	 */
	function getAtributosValoresTotalizados($nmTABContratoAtual=null){
		if(!isAtributoValido($nmTABContratoAtual)){
			$nmTABContratoAtual = filtroConsultarContratoConsolidacao::$NmTabContratoATUAL; 
		}
		
		$nmatribvlmensal = $this->getNmAtributoConsolidado(vocontrato::$nmAtrVlMensalContrato, $nmTABContratoAtual);
		//o valor GLOBAL EH TRAZIDO DIRETO NA CONSULTA DE OUTRA FORMA
		//VERIFICAR COMO EH RECUPERADO NA TELA DE CONSULTA
		//$nmatribvlglobal = $this->getNmAtributoConsolidado(vocontrato::$nmAtrVlGlobalContrato, $nmTABContratoAtual);		 
		//varDumpAdmin($nmatribvlglobal);
		return array($nmatribvlmensal);		
	}

	function getArrayColunasExportarPlanilha(){
		$isExportacaoLAI= getAtributoComoBooleano($this->inFiltroLAI); 
		/*Nº DE ORDEM [3]
		 CONTRATADA [4]
		 CNPJ DA CONTRATADA [5]
		 OBJETO [6]
		 Nº PROCESSO LICITATÓRIO [7]
		 Nº NOTA DE EMPENHO [8]
		 MODALIDADE DE LICITAÇÃO / PROCEDIMENTO DE COMPRA DIRETA [9]
		 Nº DO CONTRATO [10]
		 ANO DO CONTRATO [11]
		 INÍCIO DA VIGÊNCIA [12]
		 ADITIVO DE PRAZO [13]
		 FIM DA VIGÊNCIA [14]
		 Nº DO APOSTILAMENTO [15]
		 ADITIVO DE VALOR [16]
		 VALOR MENSAL [17]
		 VALOR TOTAL DO CONTRATO
		 [18]
		 VALOR EXECUTADO [19]
		 SITUAÇÃO [20]*/

		$colecaoAtributos[] = new colunaPlanilha("Contratada", vopessoa::$nmAtrNome);
		
		$colunaPlanilhaTemp = new colunaPlanilha("Doc.", vopessoa::$nmAtrDoc);
		//$colunaPlanilhaTemp->funcaoAExecutar = "getVarComoString";
		$colecaoAtributos[] = $colunaPlanilhaTemp;
		
		$colecaoAtributos[] = new colunaPlanilha("Objeto", vocontrato::$nmAtrObjetoContrato);
		if($isExportacaoLAI){						
			$colunaPlanilhaTemp = new colunaPlanilha("Nº PROCESSO LICITATÓRIO [7]", vocontrato::$nmAtrProcessoLicContrato);
			$colunaPlanilhaTemp->funcaoAExecutar = "removerNaoNumericosPermitindoLetras";				
			$colecaoAtributos[] = $colunaPlanilhaTemp;
		}else{			
			$colecaoAtributos[] = new colunaPlanilha("PL", vocontrato::$nmAtrProcessoLicContrato);
		}
		$colecaoAtributos[] = new colunaPlanilha("Empenho", vocontrato::$nmAtrNumEmpenhoContrato);
		
		$colunaPlanilhaTemp = new colunaPlanilha("MODALIDADE DE LICITAÇÃO / PROCEDIMENTO DE COMPRA DIRETA [9]", vocontrato::$nmAtrCdModalidadeProcessoLicContrato);
		$colunaPlanilhaTemp->funcaoAExecutar = "getDescricaoModalidadePL";
		$colecaoAtributos[] = $colunaPlanilhaTemp;
		
		$colunaPlanilhaTemp = new colunaPlanilha("TESTE", vocontrato::$nmAtrCdContrato);
		$colunaPlanilhaTemp->funcaoAExecutar = "getNumeroFormatado3Digitos";				
		$colecaoAtributos[] = new colunaPlanilha("Contrato", array(vocontrato::$nmAtrTipoContrato,$colunaPlanilhaTemp));
		
		$colecaoAtributos[] = new colunaPlanilha("Ano", vocontrato::$nmAtrAnoContrato);		
		$colecaoAtributos[] = new colunaPlanilha("Inicio", filtroConsultarContratoConsolidacao::$NmColDtInicioVigencia);
		
		$colunaPlanilhaTemp = new colunaPlanilha("TESTE", filtroConsultarContratoConsolidacao::$NmColCdEspecieContratoAtual);
		$colunaPlanilhaTemp->funcaoAExecutar = "getDescricaoEspecieContrato";		
		$colecaoAtributos[] = new colunaPlanilha("TERMO", array(filtroConsultarContratoConsolidacao::$NmColSqEspecieContratoAtual, $colunaPlanilhaTemp));
		
		$colecaoAtributos[] = new colunaPlanilha("Fim", filtroConsultarContratoConsolidacao::$NmColDtFimVigencia);
		$colecaoAtributos[] = new colunaPlanilha("Nº DO APOSTILAMENTO [15]", constantes::$DS_OPCAO_NENHUM);
		$colecaoAtributos[] = new colunaPlanilha("ADITIVO DE VALOR [16]", constantes::$DS_OPCAO_NENHUM);
		$colecaoAtributos[] = new colunaPlanilha("Vl.Mensal", vocontrato::$nmAtrVlMensalContrato, colunaPlanilha::$TP_DADO_MOEDA);
		$colecaoAtributos[] = new colunaPlanilha("Vl.Global", vocontrato::$nmAtrVlGlobalContrato, colunaPlanilha::$TP_DADO_MOEDA);
		$colecaoAtributos[] = new colunaPlanilha("VALOR EXECUTADO [19]", constantes::$DS_OPCAO_NENHUM);
		//$colecaoAtributos[] = new colunaPlanilha("NOME DO FISCAL DO CONTRATO [20]", constantes::$DS_OPCAO_NENHUM);		
			
		if(!$isExportacaoLAI){

			$colunaPlanilhaTemp = new colunaPlanilha("Tipo", vocontrato::$nmAtrTipoContrato, colunaPlanilha::$TP_DADO_DOMINIO, "dominioTipoContrato");
			$arrayAtributos[] = $colunaPlanilhaTemp;
			$colunaPlanilhaTemp = new colunaPlanilha("Tipo", vocontrato::$nmAtrCdContrato);
			$colunaPlanilhaTemp->funcaoAExecutar = "complementarZerosAEsquerda";
			$arrayAtributos[] = $colunaPlanilhaTemp;
			$colunaPlanilhaTemp = new colunaPlanilha("Tipo", vocontrato::$nmAtrAnoContrato);
			$arrayAtributos[] = $colunaPlanilhaTemp;				
			$colecaoAtributos[] = new colunaPlanilha("TERMO", $arrayAtributos);
				
			$colecaoAtributos[] = new colunaPlanilha("Tipo", vocontrato::$nmAtrTipoContrato, colunaPlanilha::$TP_DADO_DOMINIO, "dominioTipoContrato");			
			$colecaoAtributos[] = new colunaPlanilha("Fiscal", vocontrato::$nmAtrFiscalContrato);
			$colecaoAtributos[] = new colunaPlanilha("Email.F", filtroConsultarContratoConsolidacao::$NmColEmailFiscal); 
			$colecaoAtributos[] = new colunaPlanilha("Gestor", vocontrato::$nmAtrGestorContrato);
			$colunaPlanilhaTemp = new colunaPlanilha("Email.G", filtroConsultarContratoConsolidacao::$NmColEmailGestor);
			$colecaoAtributos[] = new colunaPlanilha("Setor", vogestor::$nmAtrDescricao);
			$colecaoAtributos[] = new colunaPlanilha("Telefone", filtroConsultarContratoConsolidacao::$NmColTelefoneGestor);			
			
			$colunaPlanilhaTemp->funcaoAExecutar = "getStringListaEmailExpandida";
			$colecaoAtributos[] = $colunaPlanilhaTemp;			
			/*$colunaPlanilhaTemp = new colunaPlanilha("Email", vopessoa::$nmAtrEmail);
			$colunaPlanilhaTemp->funcaoAExecutar = "getStringListaEmailExpandida";
			$colecaoAtributos[] = $colunaPlanilhaTemp;*/
			
			$colecaoAtributos[] = new colunaPlanilha("Telefone", vopessoa::$nmAtrTel);
			
			$colunaPlanilhaTemp = new colunaPlanilha("Sera.Prorrog?", filtroConsultarContratoConsolidacao::$NmColInSeraProrrogadoConsolidado);
			$colunaPlanilhaTemp->funcaoAExecutar = "getDescricaoSimNao";
			$colecaoAtributos[] = $colunaPlanilhaTemp;
			
			$colunaPlanilhaTemp = new colunaPlanilha("Permite.Prorrog?", filtroConsultarContratoConsolidacao::$NmColInProrrogavel);
			$colunaPlanilhaTemp->funcaoAExecutar = "getDescricaoSimNao";
			$colecaoAtributos[] = $colunaPlanilhaTemp;
			
			$colunaPlanilhaTemp = new colunaPlanilha("Permite.Excep?", filtroConsultarContratoConsolidacao::$NmColInProrrogacaoExcepcional);
			$colunaPlanilhaTemp->funcaoAExecutar = "getDescricaoSimNao";
			$colecaoAtributos[] = $colunaPlanilhaTemp;		
			
			//$colecaoAtributos[] = new colunaPlanilha("SEI", voDemanda::$nmAtrProtocolo, colunaPlanilha::$TP_DADO_STRING);
			$colunaPlanilhaTemp = new colunaPlanilha("SEI", static::$NmColSEIDemTramitacao);
			$colunaPlanilhaTemp->funcaoAExecutar = "getNumeroProtocoloFormatado"; 
			$colecaoAtributos[] = $colunaPlanilhaTemp;
			
			$colecaoAtributos[] = new colunaPlanilha("Apoio", filtroConsultarContratoConsolidacao::$NmColNomeUsuarioApoio);
		}

		return $colecaoAtributos;
	}
	
	function getArrayColunasExportarPlanilhaDILCContratos(){	
			$colecaoAtributos[] = new colunaPlanilha("Tipo", vocontrato::$nmAtrTipoContrato, colunaPlanilha::$TP_DADO_DOMINIO, "dominioTipoContrato");
			$colecaoAtributos[] = new colunaPlanilha("Numero", vocontrato::$nmAtrCdContrato);
			$colecaoAtributos[] = new colunaPlanilha("Ano", vocontrato::$nmAtrAnoContrato); 
			
			$colecaoAtributos[] = new colunaPlanilha("Prazo.Anos", filtroConsultarContratoConsolidacao::$NmColPeriodoEmAnos);
			$colecaoAtributos[] = new colunaPlanilha("Limite.Anos", filtroConsultarContratoConsolidacao::$NmColPeriodoEmAnosMaximo);			
			
			$colunaPlanilhaTemp = new colunaPlanilha("LEI APLICADA", voContratoInfo::$nmAtrInPrazoProrrogacao);
			$colunaPlanilhaTemp->funcaoAExecutar = "getDsLeiAplicada";
			$colecaoAtributos[] = $colunaPlanilhaTemp;				

			$colecaoAtributos[] = new colunaPlanilha("CONTRATANTE", filtroConsultarContratoConsolidacao::$NmColDsOrgaoInterveniente);
				 			
			$colecaoAtributos[] = new colunaPlanilha("CONTRATADA", vopessoa::$nmAtrNome);	
			$colecaoAtributos[] = new colunaPlanilha("DOC.CONTRATADA", vopessoa::$nmAtrDoc);			
			$colecaoAtributos[] = new colunaPlanilha("PREPOSTO", filtroConsultarContratoConsolidacao::$NmColNomePreposto);
			$colecaoAtributos[] = new colunaPlanilha("OBJETO", vocontrato::$nmAtrObjetoContrato);
			$colecaoAtributos[] = new colunaPlanilha("VL.MENSAL", vocontrato::$nmAtrVlMensalContrato, colunaPlanilha::$TP_DADO_MOEDA);
			//FALTA AJUSTAR
			$colecaoAtributos[] = new colunaPlanilha("VL.GLOBAL", vocontrato::$nmAtrVlGlobalContrato, colunaPlanilha::$TP_DADO_MOEDA);			
			$colecaoAtributos[] = new colunaPlanilha("DT.ASSINATURA", vocontrato::$nmAtrDtAssinaturaContrato);
			$colecaoAtributos[] = new colunaPlanilha("DT.INICIO.VIGENCIA", filtroConsultarContratoConsolidacao::$NmColDtInicioVigencia);
			$colecaoAtributos[] = new colunaPlanilha("DT.FIM.VIGENCIA", filtroConsultarContratoConsolidacao::$NmColDtFimVigencia);
			$colecaoAtributos[] = new colunaPlanilha("DT.FINAL.EXECUCAO", vocontrato::$nmAtrDtExecucaoFinalContrato);
			
			$colecaoAtributos[] = new colunaPlanilha("GESTÃO", vogestor::$nmAtrDescricao); 
			$colecaoAtributos[] = new colunaPlanilha("GESTOR", vocontrato::$nmAtrGestorContrato);			
			$colecaoAtributos[] = new colunaPlanilha("TELEFONE", filtroConsultarContratoConsolidacao::$NmColTelefoneGestor);		
			
			$colecaoAtributos[] = new colunaPlanilha("FISCAL", vocontrato::$nmAtrFiscalContrato);
				 
			$colunaPlanilhaTemp = new colunaPlanilha("SERÁ.PRORROG", static::$NmColInSeraProrrogadoConsolidado);
			$colunaPlanilhaTemp->funcaoAExecutar = "getDescricaoSimNao";
			$colecaoAtributos[] = $colunaPlanilhaTemp;
			$colunaPlanilhaTemp = new colunaPlanilha("SEI.SUBSTITUTO", voContratoInfo::$nmAtrSEIContratoSubstituto);
			$colunaPlanilhaTemp->funcaoAExecutar = "getNumeroProtocoloFormatado";
			$colecaoAtributos[] = $colunaPlanilhaTemp;
			
			$colecaoAtributos[] = new colunaPlanilha("MENSAGERIA", voMensageria::$nmAtrObs);
				
			$colunaPlanilhaTemp = new colunaPlanilha("SEI.PRORROG", static::$NmColSEIDemandaProrrog);
			$colunaPlanilhaTemp->funcaoAExecutar = "getNumeroProtocoloFormatado";
			$colecaoAtributos[] = $colunaPlanilhaTemp;
						
			$colecaoAtributos[] = new colunaPlanilha("RESPONSAVEL", filtroConsultarContratoConsolidacao::$NmColNomeResponsavelContrato);
			$colecaoAtributos[] = new colunaPlanilha("DT.ATUALIZACAO", filtroConsultarContratoConsolidacao::$NmColDtUltimaMovimentacaoDemanda, colunaPlanilha::$TP_DADO_DATA);
			
			$colecaoAtributos[] = new colunaPlanilha("SITUACAO", voDemanda::$nmAtrSituacao, colunaPlanilha::$TP_DADO_DOMINIO, "dominioSituacaoDemanda");
			$colecaoAtributos[] = new colunaPlanilha("SETOR.ATUAL", filtroConsultarContratoConsolidacao::$NmColCdSetorAtualDemandaProrrog, colunaPlanilha::$TP_DADO_DOMINIO, "dominioSetor");
			$colecaoAtributos[] = new colunaPlanilha("ATIVIDADE", array(voDemanda::$nmAtrTexto,voDemandaTramitacao::$nmAtrTexto));
	
		return $colecaoAtributos;
	}
	
	/**
	 * informa que, a depender da chave, uma condicao especial devera ser tratada
	 * @param string $chaveCondicaoEspecial
	 * @param string $nmTabelaContrato
	 * @return string[]
	 */
	static function getArrayCondicaoEspecialApostilamentoPorChave($chaveCondicaoEspecial, $nmTabelaContrato=null){
		if(isAtributoValido($nmTabelaContrato)){
			$nmTabelaContrato = "$nmTabelaContrato.";
		}
		$atributoEspecieApost = $nmTabelaContrato . vocontrato::$nmAtrCdEspecieContrato;
		$atributoApostValido = $nmTabelaContrato . vocontrato::$nmAtrDtAssinaturaContrato . " IS NOT NULL ";
		$arrayValidacaoApost = array($atributoApostValido, constantes::$CD_CAMPO_SUBSTITUICAO);
		$expressaoAposti = static::getSQLEspecieApostilamentoCondicaoEspecial($atributoEspecieApost, $arrayValidacaoApost);
	
		$retorno = array($chaveCondicaoEspecial => $expressaoAposti);	
		return $retorno; 
	}	

	/**
	 * sql que considera apenas os apostilamentos que alteram o valor do contrato
	 * @param string $nmTabelaContrato
	 * @return string
	 */
	static function getSQLTermoApostAConsiderar($nmTabelaContrato = null){
		if(isAtributoValido($nmTabelaContrato)){
			$nmTabelaContrato = "$nmTabelaContrato.";
		}
		$atributoEspecieApost = $nmTabelaContrato . vocontrato::$nmAtrCdEspecieContrato;		
		$atributoInCaracteristicasTermo = $nmTabelaContrato . vocontrato::$nmAtrInCaracteristicas;
		//echooAdmin("teste");
		$arrayOpcoes = array_keys(dominioTipoDemandaContrato::getColecaoAlteraValorContrato());
		$expressaoSQLApostAlteraValor = getSQLBuscarStringCampoSeparador($arrayOpcoes, $atributoInCaracteristicasTermo);
		$retorno = static::getSQLEspecieApostilamentoCondicaoEspecial($atributoEspecieApost,array($expressaoSQLApostAlteraValor));
		return $retorno;		
	}
	
	/**
	 * traz a condicao especial para o caso de apostilamento no consolidado
	 * considerando que tal condicao deve ser somente validada se se tratar de apostilamento 
	 * @param string $nmTabelaContrato
	 * @return string
	 */
	static function getSQLEspecieApostilamentoCondicaoEspecial($atributoAComparar, $arrayCondicao){
		if(!isAtributoValido($atributoAComparar)){
			$atributoAComparar = vocontrato::$nmAtrCdEspecieContrato;
		}
		$condicaoEspecialIgual = $arrayCondicao[0];
		$condicaoEspecialDif = $arrayCondicao[1];
		
		if(isAtributoValido($condicaoEspecialIgual)){
			$condicaoEspecialIgual = " AND $condicaoEspecialIgual";
		}
		if(isAtributoValido($condicaoEspecialDif)){
			$condicaoEspecialDif = " AND $condicaoEspecialDif";
		}
		
		//inclui o caso do apostilamento que altera o valor do contrato
		$cdEspecieAposti = getVarComoString(dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_APOSTILAMENTO);
		$expressaoSQLBooIgual = "$atributoAComparar=$cdEspecieAposti";
		$expressaoSQLBooDif = "$atributoAComparar<>$cdEspecieAposti";

		$expressaoAposti = "(($expressaoSQLBooDif $condicaoEspecialDif) || ($expressaoSQLBooIgual $condicaoEspecialIgual))";
		//$comparar .= " AND $expressaoAposti ";
	
		return $expressaoAposti;
	}
	
	
	/**
	 * atributos acrescentados a consulta consolidacao solicitados pelo DILC
	 * @return string
	 */
	static function getAtributosRelatorioDILC($nmTabelaDadosDemandaOpcional=null){		
		//se a tabela for valida, eh pq eh pra trazer os campos dela
		if(isAtributoValido($nmTabelaDadosDemandaOpcional)){
			$arrayatributosretornados[] = "$nmTabelaDadosDemandaOpcional.*";
		}else{
			$nmTabelaDemandaTramMax = STATIC::$NM_TABELA_DEMANDA_TRAM_MAXIMA;
			$nmTabelaDemandaContratoTA = voDemandaContrato::getNmTabela();
			$nmTabelaDemanda = voDemanda::getNmTabela();
			
			$strCoalesceDtReferencia = "$nmTabelaDemanda.".voDemanda::$nmAtrDtReferencia;
				
			$arrayCoalesce[] = "$nmTabelaDemandaTramMax." . voDemandaTramitacao::$nmAtrProtocolo;
			$arrayCoalesce[] = "$nmTabelaDemanda.".voDemanda::$nmAtrProtocolo;
			$strSEI = getSQLCOALESCE($arrayCoalesce, static::$NmColSEIDemandaProrrog);
			
			$dhUltimaMov = filtroConsultarDemandaGestao::getSQLDataUltimaMovimentacao($nmTabelaDemandaTramMax, $nmTabelaDemanda);
			$dhUltimaMov .= " AS " . static::$NmColDtUltimaMovimentacaoDemanda;				
			
			$atribSetorAtual = filtroManterDemanda::getSQLAtributoSetorAtualDemanda($nmTabelaDemanda, $nmTabelaDemandaTramMax
					, filtroConsultarContratoConsolidacao::$NmColCdSetorAtualDemandaProrrog);
				
			$arrayatributosretornados[] = "$nmTabelaDemandaContratoTA.*";
			$arrayatributosretornados[] = $strCoalesceDtReferencia;
			$arrayatributosretornados[] = $dhUltimaMov;
			$arrayatributosretornados[] = $atribSetorAtual;
			$arrayatributosretornados[] = $strSEI;
			$arrayatributosretornados[] = voDemanda::$nmAtrCdPessoaRespUNCT;
			$arrayatributosretornados[] = voDemanda::$nmAtrSituacao;
			$arrayatributosretornados[] = "$nmTabelaDemanda.".voDemanda::$nmAtrTexto;
			$arrayatributosretornados[] = "$nmTabelaDemandaTramMax.".voDemandaTramitacao::$nmAtrTexto;
		}
		
		return $arrayatributosretornados;
	}
	
	/**
	 * quando o $isFiltroExists = true, eh pq o metodo eh usado pra criar o filtro da consulta consolidacao
	 * quando for false, eh pq ele eh usado como join na consulta, e nao como filtro, por isso tem que ter estrutura diferente
	 * @param string $nmTabContratoATUAL
	 * @param string $nmTabDemandaContratoATUAL
	 * @param string $comSEIExistente
	 * @param string $isFiltroExists
	 * @return string
	 */
	static function getSQLTabelaEventualDemandaProrrogacao($nmTabContratoATUAL, $nmTabDemandaContratoATUAL, $comSEIExistente=true, $isFiltroExists = true, $isDemandasAtivas=true){
		
		$nmTabelaContratoDemandaContrato = vocontrato::getNmTabela();
		$nmTabelaDemandaContratoTA = voDemandaContrato::getNmTabela();
		$nmTabelaDemanda = voDemanda::getNmTabela();		
		$nmTabelaDemandaTramMax = STATIC::$NM_TABELA_DEMANDA_TRAM_MAXIMA;
		
		if($isFiltroExists){
			//qq atributo serve para o exists
			$arrayatributosretornados[] = voDemanda::$nmAtrTexto;
		}else{
			$arrayatributosretornados = static::getAtributosRelatorioDILC();					
		}
			
		$stratributosretornados = getStringDoArrayComSeparador($arrayatributosretornados, ",");		
		// busca as demandas de prorrogacao pra esse contrato
		$queryExists .= "\n SELECT $stratributosretornados FROM  $nmTabelaDemanda";
		$queryExists .= "\n INNER JOIN $nmTabelaDemandaContratoTA ";
		$queryExists .= "\n ON ";
		$queryExists .= $nmTabelaDemandaContratoTA . "." . voDemandaContrato::$nmAtrAnoDemanda . "=" . $nmTabelaDemanda . "." . voDemanda::$nmAtrAno;
		$queryExists .= "\n AND ";
		$queryExists .= $nmTabelaDemandaContratoTA . "." . voDemandaContrato::$nmAtrCdDemanda . "=" . $nmTabelaDemanda . "." . voDemanda::$nmAtrCd;
		
		$queryExists .= "\n LEFT OUTER JOIN $nmTabelaContratoDemandaContrato ";
		$queryExists .= "\n ON $nmTabelaDemandaContratoTA." . voDemandaContrato::$nmAtrAnoContrato . "=" . $nmTabelaContratoDemandaContrato . "." . vocontrato::$nmAtrAnoContrato;
		$queryExists .= "\n AND $nmTabelaDemandaContratoTA." . voDemandaContrato::$nmAtrTipoContrato . "=" . $nmTabelaContratoDemandaContrato . "." . vocontrato::$nmAtrTipoContrato;
		$queryExists .= "\n AND $nmTabelaDemandaContratoTA." . voDemandaContrato::$nmAtrCdContrato . "=" . $nmTabelaContratoDemandaContrato . "." . vocontrato::$nmAtrCdContrato;
		$queryExists .= "\n AND $nmTabelaDemandaContratoTA." . voDemandaContrato::$nmAtrCdEspecieContrato . "=" . $nmTabelaContratoDemandaContrato . "." . vocontrato::$nmAtrCdEspecieContrato;
		$queryExists .= "\n AND $nmTabelaDemandaContratoTA." . voDemandaContrato::$nmAtrSqEspecieContrato . "=" . $nmTabelaContratoDemandaContrato . "." . vocontrato::$nmAtrSqEspecieContrato;
		$queryExists .= "\n AND $nmTabelaContratoDemandaContrato." . vocontrato::$nmAtrInDesativado . "='N'";
				
		$selectDemandaTram = dbContratoInfo::getSQLTabelaDemandaTramitacaoMaxima($comSEIExistente);
		
		$queryExists .= "\n LEFT JOIN ($selectDemandaTram) $nmTabelaDemandaTramMax";
		$queryExists .= "\n ON ";
		$queryExists .= $nmTabelaDemanda . "." . voDemandaContrato::$nmAtrAnoDemanda . "=$nmTabelaDemandaTramMax." . voDemanda::$nmAtrAno;
		$queryExists .= "\n AND ";
		$queryExists .= $nmTabelaDemanda . "." . voDemandaContrato::$nmAtrCdDemanda . "=$nmTabelaDemandaTramMax." . voDemanda::$nmAtrCd;		
		
		$queryExists .= " WHERE ";
		//demanda de prorrogacao
		$queryExists .= getSQLBuscarStringCampoSeparador ( dominioTipoDemandaContrato::$CD_TIPO_PRORROGACAO, "$nmTabelaDemanda." . voDemanda::$nmAtrTpDemandaContrato, constantes::$CD_OPCAO_AND );
		//demandas que surgiram apos a assinatura do contrato atual
		$queryExists .= "\n AND ";
		$queryExists .= $nmTabelaDemandaContratoTA . "." . voDemandaContrato::$nmAtrCdEspecieContrato . "='" . dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_TERMOADITIVO . "' ";
		if($isFiltroExists){
			$queryExists .= "\n AND ";
			//$queryExists .= $nmTabelaDemanda . "." . voDemanda::$nmAtrDtReferencia . ">" . $nmTabContratoATUAL . "." . vocontrato::$nmAtrDtAssinaturaContrato;
			$queryExists .= "$nmTabelaContratoDemandaContrato." . vocontrato::$nmAtrDtAssinaturaContrato . " IS NULL ";			
			$queryExists .= "\n AND ";
			$queryExists .= $nmTabelaDemandaContratoTA . "." . voDemandaContrato::$nmAtrAnoContrato . "=" . $nmTabContratoATUAL . "." . vocontrato::$nmAtrAnoContrato;
			$queryExists .= "\n AND ";
			$queryExists .= $nmTabelaDemandaContratoTA . "." . voDemandaContrato::$nmAtrTipoContrato . "=" . $nmTabContratoATUAL . "." . vocontrato::$nmAtrTipoContrato;
			$queryExists .= "\n AND ";
			$queryExists .= $nmTabelaDemandaContratoTA . "." . voDemandaContrato::$nmAtrCdContrato . "=" . $nmTabContratoATUAL . "." . vocontrato::$nmAtrCdContrato;
			
			//e que sejam diferentes da propria demanda do contrato atual
			$arrayBiAtributosEValoresETipo = array(
					"$nmTabDemandaContratoATUAL." . voDemandaContrato::$nmAtrAnoDemanda => "$nmTabelaDemandaContratoTA." . voDemandaContrato::$nmAtrAnoDemanda,
					"$nmTabDemandaContratoATUAL." . voDemandaContrato::$nmAtrCdDemanda => "$nmTabelaDemandaContratoTA." . voDemandaContrato::$nmAtrCdDemanda
			);
			//diferentes da demanda do contrato atual
			$queryExists .= "\n AND " . getSQLComparacaoTupla($arrayBiAtributosEValoresETipo, "<>");				
		}
			
		//traz apenas aquelas com demandas em situacao NAO FORMALIZADA
		$colecaoSituacaoDemandaAComparar = array_keys(dominioSituacaoDemanda::getColecaoAFazer());
		$comparar = " IN (" . getSQLStringFormatadaColecaoIN($colecaoSituacaoDemandaAComparar) . ")";
		$queryExists .= "\n AND $nmTabelaDemanda." . voDemanda::$nmAtrSituacao . $comparar;
		
		//traz apenas aquelas cuja assinatura NAO sera fisica
		$faseDemandaTemp = array(dominioFaseDemanda::$CD_ASSINADO_FISICO,constantes::$CD_OPCAO_EXCETO);
		$strFiltroFase = getSQLBuscarStringCampoSeparador($faseDemandaTemp, "$nmTabelaDemanda.".voDemanda::$nmAtrFase, "AND");
		$queryExists .= "\n AND $strFiltroFase";
		if($isDemandasAtivas){
			$queryExists .= "\n AND $nmTabelaDemanda." . voDemanda::$nmAtrInDesativado ."='N'";		
		}		
		//echooAdmin($queryExists);
		return $queryExists;
	}
	
	static function getSQLFiltroTemDemandaProrrogacao($inTemDemandaProrrogacao, $faseDemanda, $nmTabContratoATUAL, $nmTabDemandaContratoATUAL, $nmTabelaDemanda){
		//echo "teste";
		$cdPublicadoSIM = getIdComponenteHtmlCheckSimNao(dominioFaseDemanda::$CD_ASSINADO, constantes::$CD_SIM);
		$cdPublicadoNAO = getIdComponenteHtmlCheckSimNao(dominioFaseDemanda::$CD_ASSINADO, constantes::$CD_NAO);
		//a consulta pela existencia de uma demanda de prorrogacao deve se dar apenas para os contratos assinados
		$existeConsultaPorFaseNaoPublicado = false;
		if(isAtributoValido($faseDemanda)){
			$existeConsultaPorFaseNaoPublicado = array_search($cdPublicadoNAO, $faseDemanda);
		}
		//echo  "teste $existeConsultaPorFaseNaoPublicado";
		if($existeConsultaPorFaseNaoPublicado === false){
			//se nao existe, manda consultar por publicado SIM
			$faseDemanda[] = $cdPublicadoSIM;
		}else{
			//se existe, sobrescreve o que existe para mandar consultar por publicado SIM
			$faseDemanda[$existeConsultaPorFaseNaoPublicado] = $cdPublicadoSIM;
		}
			
		//$nmTabelaDemandaContratoTA = voDemandaContrato::getNmTabela();
		//$retornoX = "$nmTabelaDemanda." . voDemanda::$nmAtrAno . ",$nmTabelaDemanda." . voDemanda::$nmAtrCd . ",$nmTabelaDemanda." . voDemanda::$nmAtrInDesativado;
		
		$queryExists = static::getSQLTabelaEventualDemandaProrrogacao($nmTabContratoATUAL, $nmTabDemandaContratoATUAL);
	
		$operadorTemp = "EXISTS";
		if($inTemDemandaProrrogacao == 'N'){
			$operadorTemp = "NOT EXISTS";
		}
	
		$sql = " $operadorTemp ($queryExists)\n";
		$retorno[] = $sql;
		$retorno[] = $faseDemanda;
	
		return $retorno;
	}
	
	static function getSQLFiltroTemReajuste($inTemReajuste, $nmTabContratoAComparar){
		//echo "teste";			
		$nmTabelaContratoAlteraValor = vocontrato::getNmTabela() . "_TEMP_EXISTS";
		//$retornoX = "$nmTabelaDemanda." . voDemanda::$nmAtrAno . ",$nmTabelaDemanda." . voDemanda::$nmAtrCd . ",$nmTabelaDemanda." . voDemanda::$nmAtrInDesativado;
		$retornoX = "'X'";
		// busca as demandas de prorrogacao pra esse contrato
		$queryExists .= "\n SELECT $retornoX FROM  ".vocontrato::getNmTabela()." $nmTabelaContratoAlteraValor";
		$queryExists .= " WHERE ";
		//demanda de prorrogacao
		$queryExists .= getSQLBuscarStringCampoSeparador ( dominioCaracteristicasContrato::$CD_TIPO_REAJUSTE, "$nmTabelaContratoAlteraValor." . vocontrato::$nmAtrInCaracteristicas, constantes::$CD_OPCAO_OR);
		//demandas que surgiram apos a assinatura do contrato atual
		/*$queryExists .= "\n AND ";
		 $queryExists .= $nmTabContratoATUAL . "." . vocontrato::$nmAtrDtPublicacaoContrato . " IS NOT NULL ";*/
		$queryExists .= "\n AND ";
		$queryExists .= $nmTabelaContratoAlteraValor . "." . vocontrato::$nmAtrDtAssinaturaContrato . " IS NOT NULL ";
		$queryExists .= "\n AND ";
		$queryExists .= $nmTabelaContratoAlteraValor . "." . vocontrato::$nmAtrAnoContrato . "=" . $nmTabContratoAComparar . "." . vocontrato::$nmAtrAnoContrato;
		$queryExists .= "\n AND ";
		$queryExists .= $nmTabelaContratoAlteraValor . "." . vocontrato::$nmAtrTipoContrato . "=" . $nmTabContratoAComparar . "." . vocontrato::$nmAtrTipoContrato;
		$queryExists .= "\n AND ";
		$queryExists .= $nmTabelaContratoAlteraValor . "." . vocontrato::$nmAtrCdContrato . "=" . $nmTabContratoAComparar . "." . vocontrato::$nmAtrCdContrato;
		$queryExists .= "\n AND ";
		$queryExists .= $nmTabelaContratoAlteraValor . "." . vocontrato::$nmAtrInDesativado . "='N'";
	
		$operadorTemp = "EXISTS";
		if($inTemReajuste == 'N'){
			$operadorTemp = "NOT EXISTS";
			//echooAdmin( "TESTE");
		}
	
		$sql = " $operadorTemp ($queryExists)\n";
		$retorno = $sql;	
		return $retorno;
	}
	
	static function getSQLValidacaoDataFimVigenciaContrato($nmColunaDtFimComparacao, $permiteNuloCovidOuNovaLeiLicitacoes=true){
		$retorno = "($nmColunaDtFimComparacao IS NOT NULL AND $nmColunaDtFimComparacao <> '0000-00-00')";
		
		if($permiteNuloCovidOuNovaLeiLicitacoes){
			//por enquanto so permite data fim nula para contratos CLASSIFICADOS como COVID
			$nmAtributoInProrrogacao = voContratoInfo::$nmAtrInPrazoProrrogacao;			
			$valorAtributoInProrrogacao = getSQLStringFormatadaColecaoIN(dominioProrrogacaoContrato::getColecaoPermiteDtFimVigenciaNula());		
			$sqlPermiteDataFimNula = "$nmAtributoInProrrogacao IN ($valorAtributoInProrrogacao)";
			
			$retorno = "($retorno OR ($nmColunaDtFimComparacao IS NULL AND $sqlPermiteDataFimNula))";				
		}
		
		return $retorno;		
	}
	
	function getContratoEfisco(){
		$retorno = "";
		/*if($this->con){
			$retorno = complementarCharAEsquerda($filtro->contratoEfisco, "0", 5);
		}*/
		return $retorno;
	}
	
	/**
	 * funcao que identifica o atributo correto considerando a implementacao posterior da tabela de contrato consolidada
	 * @param string $nmatributo
	 * @param string $nmtabela
	 * @return string
	 */
	function getNmAtributoConsolidado($nmatributo, $nmtabela=null, $arrayatributosconsolidado = null){
		$retorno = $nmatributo;
		$isTabelaContratoConsolidada = $this->isTabelaContratoConsolidada;
		
		//so precisa mudar o nome do atributo se a tabela for a do contrato atual e for a tabela consolidada
		$mudarNmAtributo = $isTabelaContratoConsolidada && $nmtabela == static::$NmTabContratoATUAL;
		
		if(!$mudarNmAtributo){
			if(isAtributoValido($nmtabela)){	
				$retorno = "$nmtabela.". $nmatributo;				
			}
		}else{
			if($arrayatributosconsolidado == null){
				$arrayatributosconsolidado = static::getColecaoNomeAtributosTabelaContratoConsolidada();
			}
			//o nome correto do contrato atual consolidado
			$retorno = $arrayatributosconsolidado[$nmatributo];			
			//varDumpAdmin($retorno);
		}
		
		if(!isAtributoValido($retorno)){
		    echoo("Atributo ordenação '$nmatributo' não encontrado.");
		}
	
		return $retorno;
	}
	
	/**
	 * funcao que define os atributos a serem retornados pela tabela do contrato consolidado atual
	 * @param string $nmTabOpcional
	 * @param string $nmatributoSQMAX
	 * @param string $nmatributoDtAssinaturaMAX
	 * @return string
	 */
	static function getColecaoNomeAtributosTabelaContratoConsolidada($nmTabOpcional=null, $nmatributoSQMAX=null, $nmatributoDtAssinaturaMAX = null){
		if(!isAtributoValido($nmatributoSQMAX)){
			$nmatributoSQMAX = vocontrato::$nmAtrSqContrato;
		}
		if(!isAtributoValido($nmatributoDtAssinaturaMAX)){
			$nmatributoDtAssinaturaMAX = vocontrato::$nmAtrDtAssinaturaContrato;
		}
		
		if(isAtributoValido($nmTabOpcional)){
			$nmTabOpcional = "$nmTabOpcional.";
		}
		$arrayAtribTermoAtual[$nmTabOpcional.$nmatributoSQMAX] = filtroConsultarContratoConsolidacao::$NmColSqContratoAtual;
		//$arrayAtribTermoAtual[$nmTabOpcional.$nmatributoDtAssinaturaMAX] = filtroConsultarContratoConsolidacao::$NmColDtAssinaturaConsolidado;
		$arrayAtribTermoAtual[$nmTabOpcional.vocontrato::$nmAtrCdEspecieContrato] = filtroConsultarContratoConsolidacao::$NmColCdEspecieContratoAtual;
		$arrayAtribTermoAtual[$nmTabOpcional.vocontrato::$nmAtrSqEspecieContrato] = filtroConsultarContratoConsolidacao::$NmColSqEspecieContratoAtual;
		$arrayAtribTermoAtual[$nmTabOpcional.vocontrato::$nmAtrDtVigenciaFinalContrato] = filtroConsultarContratoConsolidacao::$NmColDtFimVigencia;
		$arrayAtribTermoAtual[$nmTabOpcional.vocontrato::$nmAtrDtVigenciaInicialContrato] = filtroConsultarContratoConsolidacao::$NmColDtInicioVigenciaAtual;
		$arrayAtribTermoAtual[$nmTabOpcional.vocontrato::$nmAtrDtExecucaoFinalContrato] =filtroConsultarContratoConsolidacao::$NmColDtExecucaoFinalConsolidado;
		$arrayAtribTermoAtual[$nmTabOpcional.vocontrato::$nmAtrVlMensalContrato] =filtroConsultarContratoConsolidacao::$NmColVlMensalConsolidado;
		$arrayAtribTermoAtual[$nmTabOpcional.vocontrato::$nmAtrVlGlobalContrato] =filtroConsultarContratoConsolidacao::$NmColVlGlobalConsolidado;
		$arrayAtribTermoAtual[$nmTabOpcional.vocontrato::$nmAtrNumEmpenhoContrato] =filtroConsultarContratoConsolidacao::$NmColEmpenhoConsolidado;
		$arrayAtribTermoAtual[$nmTabOpcional.vocontrato::$nmAtrInCaracteristicas] =filtroConsultarContratoConsolidacao::$NmColInCaracteristicasConsolidado;
		$arrayAtribTermoAtual[$nmTabOpcional.vocontrato::$nmAtrDtAssinaturaContrato] =filtroConsultarContratoConsolidacao::$NmColDtAssinaturaConsolidado;
		
		return $arrayAtribTermoAtual;		
	}
	
	/**
	 * metodo usado para criar filtro mais elaborado para cheeck sim ou nao
	 * @param string $codigoconsulta
	 * @param string $nmaatributoPNCP
	 * @param string $arrayoustringinformado
	 * @return array|string[]
	 */
	static function getSQLFiltroConsultaCheckSimNaoComOpcaoNenhum($codigoconsulta, $nmaatributoPNCP, $arrayoustringinformado, $retorno=array()){
	    $arrayCondicaoAdicional = array();
	    $cdSelecaoPNCP = dominio::getValorChaveCheckSimNaoDeColecao($codigoconsulta, $arrayoustringinformado);
	    $temSelecaoPLPNCP = isAtributoValido($cdSelecaoPNCP);
	    if($temSelecaoPLPNCP){
	        $arraytempPNCP[constantes::$CD_SIM] = " $nmaatributoPNCP IS NOT NULL AND $nmaatributoPNCP <> " . getVarComoString(constantes::$CD_OPCAO_NENHUM);
	        $arraytempPNCP[constantes::$CD_NAO] = " ($nmaatributoPNCP IS NULL OR  $nmaatributoPNCP = " . getVarComoString(constantes::$CD_OPCAO_NENHUM) . ")";
	        $arrayCondicaoAdicional = array($codigoconsulta => $arraytempPNCP);
	    }
	    $retorno = array_merge($retorno, $arrayCondicaoAdicional);
	    return $retorno;
	}
}