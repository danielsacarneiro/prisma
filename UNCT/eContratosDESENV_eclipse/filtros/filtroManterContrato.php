<?php
include_once (caminho_util . "bibliotecaSQL.php");
include_once (caminho_lib . "voentidade.php");
include_once (caminho_lib . "filtroManter.php");
include_once (caminho_util . "bibliotecaHTML.php");
class filtroManterContrato extends filtroManter {
	public $nmFiltro = "filtroManterContrato";	
	
	public static $NmColSQDoc = "NmColSQDoc";
	public static $NmColAnoDocPL = "NmColAnoDocPL";
	public static $NmColCdSetorDocPL = "NmColCdSetorDocPL";
	public static $NmColTPDocPL = "NmColTPDocPL";
	public static $NmColSQDocPL = "NmColSQDocPL";	
	public static $NmColLinkDocPL = "NmColLinkDocPL";	
	
	public static $NM_TAB_DEMANDA_CONTRATO = "NM_TAB_DEMANDA_CONTRATO";
	public static $NM_TAB_CONTRATO_EMPENHO = "NM_TAB_CONTRATO_EMPENHO";
	public static $NM_TAB_DEMANDA_TRAM_CONTRATO = "NM_TAB_DEMANDA_TRAM_CONTRATO";
	
	public static $NmColDtVigenciaInicialMATER = "NmColDtVigenciaInicialMATER";
	public static $NmColNumEmpenhosConcatenado = "NmColNumEmpenhosConcatenado";
	public static $NmColNumTAPrazo = "NmColNumTAPrazo";
	public static $NmColNumTAValor = "NmColNumTAValor";
	public static $NmColNumApostilamentos = "NmColNumApostilamentos";
	public static $NmColNmFiscal = "NmColNmFiscal";
	public static $NmColNmGestor = "NmColNmGestor";
	public static $NmColIdRemessaTCEMater = "NmColIdRemessaTCEMater";
	
	public static $NmColDsSetorFiscal = "NmColDsSetorFiscal";
	public static $NmColDsSetorGestor = "NmColDsSetorGestor";
	
	public static $ID_REQ_AnoInicial = "ID_REQ_AnoInicial";
	public static $ID_REQ_AnoFinal = "ID_REQ_AnoFinal";

	public static $ID_REQ_DtRegistroInicial = "ID_REQ_DtRegistroInicial";
	public static $ID_REQ_DtRegistroFinal = "ID_REQ_DtRegistroFinal";
	
	public static $ID_REQ_DtInicio1 = "dtInicio1";
	public static $ID_REQ_DtInicio2 = "dtInicio2";
	public static $ID_REQ_DtFim1 = "dtFim1";
	public static $ID_REQ_DtFim2 = "dtFim2";
	public static $ID_REQ_AnoMapaContratosLicon = "ID_REQ_AnoMapaContratosLicon";
	
	public static $NM_TAB_MAXSQCONTRATO = "NM_TAB_MAXSQCONTRATO";
	public static $NM_TAB_PESSOA_GESTOR = "NM_TAB_PESSOA_GESTOR";
	public static $NM_TAB_PESSOA_FISCAL = "NM_TAB_PESSOA_FISCAL";

	public static $NM_TAB_SETORPESSOA_GESTOR = "NM_TAB_SETORPESSOA_GESTOR";
	public static $NM_TAB_SETORPESSOA_FISCAL = "NM_TAB_SETORPESSOA_FISCAL";
	
	public static $ID_REQ_InGestor= "ID_REQ_InGestor";	
	public static $ID_REQ_InPublicado = "ID_REQ_InPublicado";
	public static $ID_REQ_InAssinado = "ID_REQ_InAssinado";
	
	public static $nmAtrInTrazerConsolidadoPorVigencia = "nmAtrInTrazerConsolidadoPorVigencia";	
	public static $nmAtrAnoArquivo = "nmAtrAnoArquivo";
	public static $nmAtrTpDemanda = "nmAtrTpDemanda";
	public static $NmAtrInOR_AND = "NmAtrInOR_AND";
	public static $NmAtrInOR_AND_InCaracteristicas = "NmAtrInORAND_InCaracteristicas";
	public static $NmColTemContratoInfo = "NmColTemContratoInfo";
	public static $NmColObjetoMATER = "NmColObjetoMATER";
	
	public static $ID_REQ_DtAssinaturaInicial = "ID_REQ_DtAssinaturaInicial";
	public static $ID_REQ_DtAssinaturaFinal = "ID_REQ_DtAssinaturaFinal";
	
	public static $ID_REQ_DtPublicacaoInicial = "ID_REQ_DtPublicacaoInicial";
	public static $ID_REQ_DtPublicacaoFinal = "ID_REQ_DtPublicacaoFinal";
	
	static $NmAtrVlGlobalInicial = "NmAtrVlGlobalInicial";
	static $NmAtrVlGlobalFinal = "NmAtrVlGlobalFinal";
	
	var $InOR_AND;
	var $InOR_AND_InCaracteristicas;
	var $cdAutorizacao = "";	
		
	var $inFonteRecurso;
	var $cdContrato;
	var $anoContrato;
	var $anoArquivo;
	var $tipo;
	var $especie;
	var $cdEspecie;
	var $cdEspecieExcepto;
	var $sqEspecie;
	var $colecaoCdEspecie;
	var $modalidade;
	var $cdModalidade;
	
	var $contratada;
	var $docContratada;
	var $gestor;
	
	var $objeto;
	var $dtVigenciaInicial;
	var $dtVigenciaFinal;
	
	var $dtExecucaoInicial;
	var $dtExecucaoFinal;
	
	var $dtAssinaturaInicial;
	var $dtAssinaturaFinal;
	var $dtAssinaturaMaxima;
	
	var $dtPublicacaoInicial;
	var $dtPublicacaoFinal;
	
	var $dtRegistroInicial;
	var $dtRegistroFinal;
	
	var $dtInicio1;
	var $dtInicio2;
	var $dtFim1;
	var $dtFim2;
	var $anoInicial;
	var $anoFinal;
	var $anoMapaContratosLicon;
	
	var $dtInclusao;
	
	var $cdConsultarArquivo;
	var $inTrazerConsolidadoVigencia;
	var $inAssinado;
	var $inPublicado;
	var $inGestor;
	var $inCaracteristicas;
	
	var $tpDemanda;
	var $licon;
	var $inNLC;
	var $empenho;
	
	var $voproclic;
	var $dsproclic;
	
	var $vlGlobalInicial;
	var $vlGlobalFinal;
	
	var $inSQLJoinContratoInfo;
	var $sqEspecieMaximoNaoIncluso;
	
	var $inTrazerUltimaProrrogVigenteOpcional=false;
	var $voContratoExcludente;
	
	//considerando a possibilidade de prorrog por apost na nova lei
	var $isTrazerApostSeProrrog=true;
	var $inTrazerUltimoContratoAteADtAssinaturaInformada = false;
	
	//usado para guardar o filtro a ser utilizado quando precisar buscar pelo maior sq
	var $filtroInternoMaiorSq;
	
	var $tpDocDemanda;
	
	// ...............................................................
	// construtor
		
	function getFiltroFormulario(){
		$this->voproclic = new voProcLicitatorio();
		$this->voproclic->getDadosFormulario();
		
		$this->inFonteRecurso = @$_POST [filtroManterContratoInfo::$ID_REQ_InFonteRecurso];
		
		$this->cdContrato = @$_POST [vocontrato::$nmAtrCdContrato];
		$this->anoContrato = @$_POST [vocontrato::$nmAtrAnoContrato];
		$this->anoArquivo = @$_POST [self::$nmAtrAnoArquivo];
		$this->tipo = @$_POST [vocontrato::$nmAtrTipoContrato];
		if($this->tipo == null){
			$this->tipo = @$_POST [vocontrato::$nmAtrTipoContrato. "[]"];
		}
		
		$this->especie = @$_POST [vocontrato::$nmAtrEspecieContrato];
		$this->cdEspecie = @$_POST [vocontrato::$nmAtrCdEspecieContrato];
		
		//var_dump($this->cdEspecie);
		if($this->cdEspecie == null){
			$this->cdEspecie = @$_POST [vocontrato::$nmAtrCdEspecieContrato. "[]"];
		}
		$this->sqEspecie = @$_POST [vocontrato::$nmAtrSqEspecieContrato];
		
		$this->modalidade = @$_POST [vocontrato::$nmAtrModalidadeContrato];
		$this->cdModalidade = @$_POST [vocontrato::$nmAtrCdModalidadeProcessoLicContrato];
		
		$this->contratada = @$_POST [vocontrato::$nmAtrContratadaContrato];
		$this->docContratada = @$_POST [vocontrato::$nmAtrDocContratadaContrato];
		$this->gestor = @$_POST [vocontrato::$nmAtrGestorContrato];
		
		$this->objeto = @$_POST [vocontrato::$nmAtrObjetoContrato];
		$this->dtVigenciaInicial = @$_POST [vocontrato::$nmAtrDtVigenciaInicialContrato];
		$this->dtVigenciaFinal = @$_POST [vocontrato::$nmAtrDtVigenciaFinalContrato];

		$this->dtExecucaoInicial = @$_POST [vocontrato::$nmAtrDtExecucaoInicialContrato];
		$this->dtExecucaoFinal = @$_POST [vocontrato::$nmAtrDtExecucaoFinalContrato];
		
		$this->dtAssinaturaInicial = @$_POST [static::$ID_REQ_DtAssinaturaInicial];
		$this->dtAssinaturaFinal = @$_POST [static::$ID_REQ_DtAssinaturaFinal];
		
		$this->dtPublicacaoInicial = @$_POST [static::$ID_REQ_DtPublicacaoInicial];
		$this->dtPublicacaoFinal = @$_POST [static::$ID_REQ_DtPublicacaoFinal];
		
		$this->dtInicio1 = @$_POST [static::$ID_REQ_DtInicio1];
		$this->dtInicio2 = @$_POST [static::$ID_REQ_DtInicio2];
		$this->dtFim1 = @$_POST ["dtFim1"];
		$this->dtFim2 = @$_POST ["dtFim2"];
		$this->dtInclusao = @$_POST [voentidade::$nmAtrDhInclusao];
		
		$this->anoInicial = @$_POST [static::$ID_REQ_AnoInicial];
		$this->anoFinal = @$_POST [static::$ID_REQ_AnoFinal];
		$this->anoMapaContratosLicon = @$_POST [static::$ID_REQ_AnoMapaContratosLicon];
		
		$this->cdConsultarArquivo = @$_POST ["cdConsultarArquivo"];
		$this->inTrazerConsolidadoVigencia = @$_POST [self::$nmAtrInTrazerConsolidadoPorVigencia];		
		$this->tpDemanda = @$_POST [self::$nmAtrTpDemanda];
		
		$this->cdAutorizacao = @$_POST [vocontrato::$nmAtrCdAutorizacaoContrato];
		$this->licon = @$_POST [vocontrato::$nmAtrInLicomContrato];
		$this->empenho = @$_POST [vocontrato::$nmAtrNumEmpenhoContrato];
		$this->inPublicado = @$_POST [static::$ID_REQ_InPublicado];
		$this->inAssinado = @$_POST [static::$ID_REQ_InAssinado];
		$this->inGestor = @$_POST [static::$ID_REQ_InGestor];
		$this->inNLC = @$_POST [filtroManterContratoInfo::$ID_REQ_InNLC];
		
		$this->vlGlobalInicial = @$_POST[self::$NmAtrVlGlobalInicial];
		$this->vlGlobalFinal = @$_POST[self::$NmAtrVlGlobalFinal];
				
		$this->InOR_AND = @$_POST[self::$NmAtrInOR_AND];
		if($this->InOR_AND == null){
			$this->InOR_AND = constantes::$CD_OPCAO_OR;
		}
		
		$this->InOR_AND_InCaracteristicas = @$_POST[self::$NmAtrInOR_AND_InCaracteristicas];
		if($this->InOR_AND_InCaracteristicas == null){
			$this->InOR_AND_InCaracteristicas = constantes::$CD_OPCAO_OR;
		}
		
		$this->inCaracteristicas = @$_POST[vocontrato::$nmAtrInCaracteristicas];		
		$this->isTpVigenciaMAxSq = dominioSimNao::getBooleanFormulario(self::$nmAtrIsTpVigenciaMAxSq);
		$this->dsproclic = @$_POST[vocontrato::$nmAtrProcessoLicContrato];
		
		$this->dtRegistroInicial = @$_POST [static::$ID_REQ_DtRegistroInicial];
		$this->dtRegistroFinal = @$_POST [static::$ID_REQ_DtRegistroFinal];		
	}
		
	function isSetaValorDefault() {
		$retorno = false;
		// verifica os filtros obrigatorios
		if ($this->isValidarConsulta 
				&& !isUsuarioAdmin() && $this->contratada == null && $this->docContratada == null && $this->anoContrato == null
				&& !isAtributoValido($this->cdEspecie)
				&& !isAtributoValido($this->dtVigenciaInicial) 
				&& !isAtributoValido($this->dtVigenciaFinal) 
				&& !isAtributoValido($this->objeto) 
				&& !isAtributoValido($this->dtVigencia) 
				&& !isAtributoValido($this->tpVigencia)
				&& !isAtributoValido($this->dtAssinaturaInicial)
				&& !isAtributoValido($this->anoMapaContratosLicon)) {
			$retorno = true;
			$this->temValorDefaultSetado = true;			
		}		
		return $retorno;		
	}
	
	function getFiltroConsultaSQL() {
		$filtro = "";
		$conector = "";
		$voContrato = new vocontrato ();
		
		/*
		 * $nmTabela = vocontrato::getNmTabela();
		 * if($isHistorico)
		 * $nmTabela = vocontrato::getNmTabelaHistorico();
		 */
		$isHistorico = $this->isHistorico;
		$nmTabela = $voContrato->getNmTabelaEntidade ( $this->isHistorico );
		$nmTabelaContratoInfo = voContratoInfo::getNmTabelaStatic(false);
		$nmTabelaPessoaContrato = vopessoa::getNmTabelaStatic(false);
		$nmTabelaLicon = voContratoLicon::getNmTabelaStatic ( false );
		
		// seta os filtros obrigatorios
		if ($this->isSetaValorDefault ()) {
			// anoDefault foi definido como constante na index.php
			$this->anoContrato = anoDefault;
		}
		
		if ($this->cdContrato != null) {
			$filtro = $filtro . $conector . $nmTabela . "." . vocontrato::$nmAtrCdContrato . "=" . $this->cdContrato;
			
			$conector = "\n AND ";
		}
		
		if ($this->anoContrato != null) {
			$filtro = $filtro . $conector . $nmTabela . "." . vocontrato::$nmAtrAnoContrato . "=" . $this->anoContrato;
			
			$conector = "\n AND ";
		}
		
		if ($this->anoInicial != null) {
			$filtro = $filtro . $conector . $nmTabela . "." . vocontrato::$nmAtrAnoContrato . ">=" . $this->anoInicial;				
			$conector = "\n AND ";
		}
		
		if ($this->anoFinal != null) {
			$filtro = $filtro . $conector . $nmTabela . "." . vocontrato::$nmAtrAnoContrato . "<=" . $this->anoFinal;
			$conector = "\n AND ";
		}
		/*if ($this->tipo != null) {
			$filtro = $filtro . $conector . $nmTabela . "." . vocontrato::$nmAtrTipoContrato . "='" . $this->tipo . "'";
			
			$conector = "\n AND ";
		}*/
		
		$inFonteRecurso = $this->inFonteRecurso;
		$isconsultarPorFonte = isAtributoValido($inFonteRecurso);
		//a consulta por fonte eh prioritaria
		if ($isconsultarPorFonte) {
		    $atributotemp = "$nmTabela." . vocontrato::$nmAtrTipoContrato;
		    $colecaoTpContrato = dominioTipoFonteRecurso::getColecaoTpContratoPorFonte($inFonteRecurso);
		    //varDumpAdmin($inFonteRecurso);
		    //varDumpAdmin($colecaoTpContrato);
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
    	
    	if (isAtributoValido($this->tipo)) {
    			$comparar = " = '" . $this->tipo . "'";
    			if(is_array($this->tipo)){
    				$comparar = " IN (" . getSQLStringFormatadaColecaoIN($this->tipo, true) . ")";
    				//echo "EH ARRAY";
    			}				
    			$filtro = $filtro . $conector . $nmTabela . "." . vocontrato::$nmAtrTipoContrato . $comparar;
    				
    			$conector = "\n AND ";
    	}
		
		
		if ($this->sqEspecieMaximoNaoIncluso != null) {
			$filtro = $filtro . $conector . $nmTabela . "." . vocontrato::$nmAtrSqEspecieContrato . "<" . $this->sqEspecieMaximoNaoIncluso;
				
			$conector = "\n AND ";
		}
				
		if ($this->cdModalidade != null) {
			$filtro = $filtro . $conector . $nmTabela . "." . vocontrato::$nmAtrCdModalidadeProcessoLicContrato . "='" . $this->cdModalidade . "'";
				
			$conector = "\n AND ";
		}
		
		if ($this->dsproclic != null) {
			$filtro = $filtro . $conector . $nmTabela . "." . vocontrato::$nmAtrProcessoLicContrato . " LIKE '%" . utf8_encode ( $this->dsproclic ) . "%'";
				
			$conector = "\n AND ";
		}
		
		if ($this->especie != null) {
			$filtro = $filtro . $conector . $nmTabela . "." . vocontrato::$nmAtrEspecieContrato . " LIKE '%" . utf8_encode ( $this->especie ) . "%'";
			
			$conector = "\n AND ";
		}
		
		$isTrazerApostSeProrrog = $this->isTrazerApostSeProrrog;
		//permite trazer prorrog de apost apenas se o cdEspecie nao tiver sido setado como um unico termo, quando nesse caso o retorno trarah exatamente a especie solicitada
		//RASTREAR PQ O VALOR PADRAO EH TRUE para $isTrazerApostSeProrrog, QUANDO DEVERIA SER FALSE
		$isTrazerApostSeProrrog = $isTrazerApostSeProrrog && (!isAtributoValido($this->cdEspecie) || is_array($this->cdEspecie));		
		
		if (isAtributoValido($this->cdEspecie) && !$this->isAtributoArrayVazio($this->cdEspecie)) {
		    $nmatributoAlter = "$nmTabela." . vocontrato::$nmAtrCdEspecieContrato;
			$comparar = " = '" . $this->cdEspecie . "'";
			
			if($isTrazerApostSeProrrog){
			    $nmatributoAlterCaract = "$nmTabela." . vocontrato::$nmAtrInCaracteristicas;
			    $strFiltroCaracteristicas = getSQLBuscarStringCampoSeparador(dominioCaracteristicasContrato::$CD_TIPO_PRORROGACAO,
			            $nmatributoAlterCaract);			    
			    //traz tambem os aapost que sao de prorrog
			    $filtroAlter = "OR ($strFiltroCaracteristicas AND $nmatributoAlter = '".dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_APOSTILAMENTO."')";
			}
			
			if(is_array($this->cdEspecie)){			
				$comparar = " IN (" . getSQLStringFormatadaColecaoIN($this->cdEspecie, true) . ")";
			}
			
			$sqlFiltrotemp = $nmatributoAlter . $comparar;
			if(isAtributoValido($filtroAlter)){
			    $sqlFiltrotemp = "($sqlFiltrotemp $filtroAlter)";
			}
			
			//throw new excecaoAtributoInvalido($sqlFiltrotemp);
			
			$filtro = $filtro . $conector . $sqlFiltrotemp;
			
			$conector = "\n AND ";
		}
				
		if ($this->cdEspecieExcepto != null && !$this->isAtributoArrayVazio($this->cdEspecieExcepto)) {
			$comparar = " <> '" . $this->cdEspecieExcepto . "'";
			if(is_array($this->cdEspecieExcepto)){
				$comparar = " NOT IN (" . getSQLStringFormatadaColecaoIN($this->cdEspecieExcepto, true) . ")";
			}
				
			$filtro = $filtro . $conector . $nmTabela . "." . vocontrato::$nmAtrCdEspecieContrato . $comparar;
				
			$conector = "\n AND ";
		}
		 
		if ($this->sqEspecie != null) {
			$filtro = $filtro . $conector . $nmTabela . "." . vocontrato::$nmAtrSqEspecieContrato . "= " . getVarComoNumero($this->sqEspecie);
			$conector = "\n AND ";
		}
		
		if ($this->contratada != null) {
			//$filtro = $filtro . $conector . $nmTabela . "." . vocontrato::$nmAtrContratadaContrato . " LIKE '%" . utf8_encode ( $this->contratada ) . "%'";			
			$arrayTemp = array("$nmTabelaPessoaContrato.".vopessoa::$nmAtrNome, vocontrato::$nmAtrContratadaContrato);
			$sqlTemp = getSQLCOALESCE($arrayTemp);
			$filtro = $filtro . $conector . "$sqlTemp LIKE '%" . utf8_encode ( $this->contratada ) . "%'";
			
			$conector = "\n AND ";
		}
		
		if ($this->docContratada != null) {
			$arrayTemp = array("$nmTabelaPessoaContrato.".vopessoa::$nmAtrDoc, vocontrato::$nmAtrDocContratadaContrato);
			$sqldoc = getSQLCOALESCE($arrayTemp);
			//$filtro = $filtro . $conector . $nmTabela . "." . vocontrato::$nmAtrDocContratadaContrato . "='" . documentoPessoa::getNumeroDocSemMascara($this->docContratada) . "'";
			$filtro = $filtro . $conector . "$sqldoc='" . documentoPessoa::getNumeroDocSemMascara($this->docContratada) . "'";
			
			$conector = "\n AND ";
		}
		
		if ($this->gestor != null) {
			$arrayAtributos = array(
					static::$NM_TAB_PESSOA_GESTOR . "." . vopessoa::$nmAtrNome,
					$nmTabela . "." . vocontrato::$nmAtrGestorContrato,
			);
			$nmAtributo = getSQLCOALESCE($arrayAtributos);
			$filtro = $filtro . $conector . " $nmAtributo LIKE '%" . utf8_encode ( $this->gestor ) . "%'";
			
			$conector = "\n AND ";
		}
		
		if ($this->objeto != null) {
			$filtro = $filtro . $conector . $nmTabela . "." . vocontrato::$nmAtrObjetoContrato . " LIKE '%" . utf8_encode ( $this->objeto ) . "%'";
			
			$conector = "\n AND ";
		}
		
		$dtexecucaoini = $this->dtExecucaoInicial; 
		$dtexecucaofim = $this->dtExecucaoFinal;
		$consultaporexecucao = isAtributoValido($dtexecucaoini) || isAtributoValido($dtexecucaofim); 
		if($consultaporexecucao){
			$nmAtribDtExecucaoini = "$nmTabela." . vocontrato::$nmAtrDtVigenciaInicialContrato;
			$nmAtribDtExecucaofim = "$nmTabela." .vocontrato::$nmAtrDtVigenciaFinalContrato;
								
			/*(
			(YEAR(ct_dt_vigencia_inicio) = 2025 AND MONTH(ct_dt_vigencia_inicio) = 1) OR
			(YEAR(ct_dt_vigencia_fim) = 2025 AND MONTH(ct_dt_vigencia_fim) = 1) OR
			(ct_dt_vigencia_inicio <= '2025-01-31' AND ct_dt_vigencia_fim >= '2025-01-01')
			)*/
			
			$conectorexecucao = "";
			$conectorexecucaointerna = "";
			if (isAtributoValido($dtexecucaoini)) {
				$anodataini = getAnoData($dtexecucaoini);
				$mesdataini = getMesDataHTML($dtexecucaoini);
				$dtSQLExecucaoini = getVarComoDataSQL($dtexecucaoini);
				
				$strSQLPeriodoExecucao .= "$conectorexecucao(YEAR($nmAtribDtExecucaoini) = $anodataini AND MONTH($nmAtribDtExecucaoini) = $mesdataini) ";
				$conectorexecucao = "OR ";
				
				$strSQLPeriodoExecucaoParteFinal .= $conectorexecucaointerna . "$nmAtribDtExecucaofim >= $dtSQLExecucaoini ";
				$conectorexecucaointerna = "AND ";				
			}
				
			if (isAtributoValido($dtexecucaofim)) {
				$anodatafim = getAnoData($dtexecucaofim);
				$mesdatafim = getMesDataHTML($dtexecucaofim);
				$dtSQLExecucaofim = getVarComoDataSQL($dtexecucaofim);

				$strSQLPeriodoExecucao .= "$conectorexecucao(YEAR($nmAtribDtExecucaofim) = $anodatafim AND MONTH($nmAtribDtExecucaofim) = $mesdatafim) ";
				$conectorexecucao = "OR ";
				
				$strSQLPeriodoExecucaoParteFinal .= $conectorexecucaointerna . "$nmAtribDtExecucaoini <= $dtSQLExecucaofim";
				$conectorexecucaointerna = "AND ";
				
			}
										
			$strSQLPeriodoExecucaoParteFinal = "($strSQLPeriodoExecucaoParteFinal)";
			
			$filtroExecucaoFim = "($strSQLPeriodoExecucao $conectorexecucao $strSQLPeriodoExecucaoParteFinal)";
			//varDumpAdmin($filtroExecucaoFim);
			
			$filtro = $filtro . $conector . $filtroExecucaoFim;
			$conector = "\n AND ";							
		}
		
		if ($this->dtVigenciaInicial != null) {
			$filtro = $filtro . $conector . $nmTabela . "." . vocontrato::$nmAtrDtVigenciaInicialContrato . ">='" . getDataSQL ( $this->dtVigenciaInicial ) . "'";
			
			$conector = "\n AND ";
		}
		
		if ($this->dtVigenciaFinal != null) {
			$filtro = $filtro . $conector . $nmTabela . "." . vocontrato::$nmAtrDtVigenciaFinalContrato . "<='" . getDataSQL ( $this->dtVigenciaFinal ) . "'";
						
			$conector = "\n AND ";
		}
		
		if ($this->dtAssinaturaInicial != null) {
			$filtro = $filtro . $conector . $nmTabela . "." . vocontrato::$nmAtrDtAssinaturaContrato . ">='" . getDataSQL ( $this->dtAssinaturaInicial ) . "'";
				
			$conector = "\n AND ";
		}
		
		if ($this->dtAssinaturaFinal != null) {
			$filtro = $filtro . $conector . $nmTabela . "." . vocontrato::$nmAtrDtAssinaturaContrato . "<='" . getDataSQL ( $this->dtAssinaturaFinal ) . "'";
			$conector = "\n AND ";
		}
		
		if (isAtributoValido($this->dtAssinaturaMaxima)){
		    $filtro = $filtro . $conector . $nmTabela . "." . vocontrato::$nmAtrDtAssinaturaContrato . "<'" . getDataSQL ( $this->dtAssinaturaMaxima ) . "'";
		    $conector = "\n AND ";
		}
		
		if ($this->dtPublicacaoInicial != null) {
			$filtro = $filtro . $conector . $nmTabela . "." . vocontrato::$nmAtrDtPublicacaoContrato . ">='" . getDataSQL ( $this->dtPublicacaoInicial ) . "'";
		
			$conector = "\n AND ";
		}
		
		if ($this->dtPublicacaoFinal != null) {
			$filtro = $filtro . $conector . $nmTabela . "." . vocontrato::$nmAtrDtPublicacaoContrato . "<='" . getDataSQL ( $this->dtPublicacaoFinal ) . "'";
			$conector = "\n AND ";
		}
		
		if (isAtributoValido($this->dtRegistroInicial) || isAtributoValido($this->dtRegistroFinal)) {
			$filtro = $filtro . $conector . getSQLIntervaloDatas ( "", "DATE($nmTabela.".vocontrato::$nmAtrDhInclusao.")", $this->dtRegistroInicial, $this->dtRegistroFinal);				
			$conector = "\n AND ";
		}
		
		if ($this->dtInicio1 != null || $this->dtInicio2 != null) {
			$filtro = $filtro . $conector . getSQLIntervaloDatas ( $nmTabela, vocontrato::$nmAtrDtVigenciaInicialContrato, $this->dtInicio1, $this->dtInicio2 );
			
			$conector = "\n AND ";
		}
		
		if ($this->dtFim1 != null || $this->dtFim2 != null) {
			$nmColunaDtFimComparacao =  "$nmTabela.".vocontrato::$nmAtrDtVigenciaFinalContrato;
			$filtrostrtemp = getSQLIntervaloDatas ( $nmTabela, vocontrato::$nmAtrDtVigenciaFinalContrato, $this->dtFim1, $this->dtFim2 );
			//$filtrostrtemp = "($filtrostrtemp AND ".filtroConsultarContratoConsolidacao::getSQLValidacaoDataFimVigenciaContrato($nmColunaDtFimComparacao).")";
			
			$filtro = $filtro . $conector . $filtrostrtemp;
			
			//varDumpAdmin($filtro);
			$conector = "\n AND ";
		}
		
		if ($this->dtInclusao != null) {
			$filtro = $filtro . $conector . "DATE($nmTabela" . "." . vocontrato::$nmAtrDhInclusao . ")='" . getDataSQL ( $this->dtInclusao ) . "'";
			
			$conector = "\n AND ";
		}
		
		$inCaracteristicasContrato = $this->inCaracteristicas;
		//echooAdmin($inCaracteristicasContrato);
		if (isAtributoValido($inCaracteristicasContrato)) {
			//echo "entrou1";
			$strFiltroCaracteristicas = getSQLBuscarStringCampoSeparador($inCaracteristicasContrato,
					"$nmTabela." . vocontrato::$nmAtrInCaracteristicas
					, $this->InOR_AND_InCaracteristicas);
			
			$cdEspecieMater = dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_MATER;
			$trazerMater = existeItemNoArrayOuString($cdEspecieMater, $inCaracteristicasContrato);
			if($trazerMater){
				$strTemp = "$nmTabela." . vocontrato::$nmAtrCdEspecieContrato . "=" . getVarComoString($cdEspecieMater);
				$strFiltroCaracteristicas = "(($strFiltroCaracteristicas) OR $strTemp)";
			}
			//varDumpAdmin($strFiltroCaracteristicas);
			$filtro = $filtro . $conector . $strFiltroCaracteristicas;
			$conector  = "\n AND ";
		}
		
				
		if ($this->tpDemanda != null && !$this->isAtributoArrayVazio($this->tpDemanda)) {
			$nmTabelaDemanda = voDemanda::getNmTabelaStatic(false);
			$nmTabelaDemandaContrato = voDemandaContrato::getNmTabelaStatic ( false );
			$nmTabelaTramitacao = voDemandaTramitacao::getNmTabela ();
				
			$queryJoin .= $this->getQueryFromJoin() . "\n INNER JOIN " . $nmTabelaDemandaContrato;
			$queryJoin .= "\n ON ";
			$queryJoin .= $nmTabelaDemandaContrato . "." . voDemandaContrato::$nmAtrAnoContrato . "=" . $nmTabela . "." . vocontrato::$nmAtrAnoContrato;
			$queryJoin .= "\n AND ";
			$queryJoin .= $nmTabelaDemandaContrato . "." . voDemandaContrato::$nmAtrTipoContrato . "=" . $nmTabela . "." . vocontrato::$nmAtrTipoContrato;
			$queryJoin .= "\n AND ";
			$queryJoin .= $nmTabelaDemandaContrato . "." . voDemandaContrato::$nmAtrCdContrato . "=" . $nmTabela . "." . vocontrato::$nmAtrCdContrato;
			$queryJoin .= "\n AND ";
			$queryJoin .= $nmTabelaDemandaContrato . "." . voDemandaContrato::$nmAtrCdEspecieContrato . "=" . $nmTabela . "." . vocontrato::$nmAtrCdEspecieContrato;
			$queryJoin .= "\n AND ";
			$queryJoin .= $nmTabelaDemandaContrato . "." . voDemandaContrato::$nmAtrSqEspecieContrato . "=" . $nmTabela . "." . vocontrato::$nmAtrSqEspecieContrato;
				
			$queryJoin .= "\n INNER JOIN " . $nmTabelaDemanda;
			$queryJoin .= "\n ON ";
			$queryJoin .= $nmTabelaDemandaContrato . "." . voDemandaContrato::$nmAtrAnoDemanda . "=" . $nmTabelaDemanda . "." . voDemanda::$nmAtrAno;
			$queryJoin .= "\n AND " . $nmTabelaDemandaContrato . "." . voDemandaContrato::$nmAtrCdDemanda . "=" . $nmTabelaDemanda . "." . voDemanda::$nmAtrCd;
			
			// o proximo join eh p pegar a ultima tramitacao apenas, se houver
			$atributosGroup = voDemandaTramitacao::$nmAtrCd . "," . voDemandaTramitacao::$nmAtrAno;
			$queryJoin .= "\n LEFT JOIN (";
			$queryJoin .= " SELECT MAX(" . voDemandaTramitacao::$nmAtrSq . ") AS " . voDemandaTramitacao::$nmAtrSq . "," . $atributosGroup . " FROM " . $nmTabelaTramitacao . " GROUP BY " . $atributosGroup;
			$queryJoin .= ") TABELA_MAX";
			$queryJoin .= "\n ON " . $nmTabelaDemanda . "." . voDemandaTramitacao::$nmAtrAno . " = TABELA_MAX." . voDemandaTramitacao::$nmAtrAno;
			$queryJoin .= "\n AND " . $nmTabelaDemanda . "." . voDemandaTramitacao::$nmAtrCd . " = TABELA_MAX." . voDemandaTramitacao::$nmAtrCd;
			
			$queryJoin .= "\n LEFT JOIN " . $nmTabelaTramitacao;
			$queryJoin .= "\n ON " . $nmTabelaDemanda . "." . voDemanda::$nmAtrAno . " = " . $nmTabelaTramitacao . "." . voDemandaTramitacao::$nmAtrAno;
			$queryJoin .= "\n AND " . $nmTabelaDemanda . "." . voDemanda::$nmAtrCd . " = " . $nmTabelaTramitacao . "." . voDemandaTramitacao::$nmAtrCd;
			$queryJoin .= "\n AND " . "TABELA_MAX." . voDemandaTramitacao::$nmAtrSq . " = " . $nmTabelaTramitacao . "." . voDemandaTramitacao::$nmAtrSq;				
			
			$this->setQueryFromJoin($queryJoin);
						
			if(is_array($this->tpDemanda) && count($this->tpDemanda) > 1){
				$comparar = " IN (" . getSQLStringFormatadaColecaoIN($this->tpDemanda, false) . ")";
			}else{
				$comparar = " = " . $this->tpDemanda[0];
			}
				
			//traz apenas das demandas abertas e que estao na ATJA
			$filtro = $filtro . $conector . $nmTabelaDemanda . "." . voDemanda::$nmAtrTipo . $comparar;
			$filtro = $filtro . " AND " . $nmTabelaDemanda . "." . voDemanda::$nmAtrSituacao . " = "  . dominioSituacaoDemanda::$CD_SITUACAO_DEMANDA_ABERTA;
			$filtro = $filtro . " AND " . $nmTabelaTramitacao . "." . voDemandaTramitacao::$nmAtrCdSetorDestino . " = "  . dominioSetor::$CD_SETOR_ATJA;
				
			$conector = "\n AND ";		
		}
		
		//echo $this->vocontrato->cdAutorizacao;
		if($this->cdAutorizacao != null){
			$strComparacao = $nmTabela . "." . voContrato::$nmAtrCdAutorizacaoContrato;
						
					if(!is_array($this->cdAutorizacao)){
						$filtro = $filtro . $conector
						//. $nmTabelaContrato. "." .vocontrato::$nmAtrCdAutorizacaoContrato
						. $strComparacao
						. " = "
								. $this->cdAutorizacao
								;
					}else{
		
						$colecaoAutorizacao = $this->cdAutorizacao;
						$filtro = $filtro . $conector . $strComparacao . voContratoInfo::getOperacaoFiltroCdAutorizacaoOR_AND($colecaoAutorizacao, $this->InOR_AND);
		
					}
						
					$conector  = "\n AND ";
		}
		
		$atribLicon = $this->licon;
		if (isAtributoValido($atribLicon)) {

		    $nmTabelaContratoTempLicon = "TabelaContratoTempLicon";
			$queryExists .= "\n SELECT 'X' FROM  $nmTabelaLicon";
			$queryExists .= "\n INNER JOIN $nmTabela $nmTabelaContratoTempLicon ";
			$queryExists .= "\n ON ";
			$queryExists .= "$nmTabelaContratoTempLicon." . vocontrato::$nmAtrAnoContrato . "=$nmTabelaLicon." . voContratoLicon::$nmAtrAnoContrato;
			$queryExists .= "\n AND ";
			$queryExists .= "$nmTabelaContratoTempLicon." . vocontrato::$nmAtrCdContrato . "=$nmTabelaLicon." . voContratoLicon::$nmAtrCdContrato;
			$queryExists .= "\n AND ";
			$queryExists .= "$nmTabelaContratoTempLicon." . vocontrato::$nmAtrTipoContrato . "=$nmTabelaLicon." . voContratoLicon::$nmAtrTipoContrato ;
			$queryExists .= "\n AND ";
			$queryExists .= "$nmTabelaContratoTempLicon." . vocontrato::$nmAtrCdEspecieContrato . "=$nmTabelaLicon." . voContratoLicon::$nmAtrCdEspecieContrato;
			$queryExists .= "\n AND ";
			$queryExists .= "$nmTabelaContratoTempLicon." . vocontrato::$nmAtrSqEspecieContrato . "=$nmTabelaLicon." . voContratoLicon::$nmAtrSqEspecieContrato;				
							
			$queryExists .= " WHERE ";
			$queryExists .= "$nmTabelaContratoTempLicon." . vocontrato::$nmAtrAnoContrato . "=$nmTabela." . vocontrato::$nmAtrAnoContrato;
			$queryExists .= "\n AND ";
			$queryExists .= "$nmTabelaContratoTempLicon." . vocontrato::$nmAtrCdContrato . "=$nmTabela." . vocontrato::$nmAtrCdContrato;
			$queryExists .= "\n AND ";
			$queryExists .= "$nmTabelaContratoTempLicon." . vocontrato::$nmAtrTipoContrato . "=$nmTabela." . vocontrato::$nmAtrTipoContrato ;
			$queryExists .= "\n AND ";
			$queryExists .= "$nmTabelaContratoTempLicon." . vocontrato::$nmAtrCdEspecieContrato . "=$nmTabela." . vocontrato::$nmAtrCdEspecieContrato;
			$queryExists .= "\n AND ";
			$queryExists .= "$nmTabelaContratoTempLicon." . vocontrato::$nmAtrSqEspecieContrato . "=$nmTabela." . vocontrato::$nmAtrSqEspecieContrato;
			$queryExists .= "\n AND ";
			$queryExists .= "$nmTabelaLicon." . voContratoLicon::$nmAtrInDesativado . "='N'";
			//se a opcao for NAO, interessa apenas se esta cadastrado ou nao (independe da situacao)
			//a situacao so serah relevante se a opcao selecionada for ERRO ou FORMALIZADO
			if($atribLicon != constantes::$CD_NAO){
				$operadorTemp = "EXISTS";
				$queryExists .= "\n AND ";
				$strSituacaoLicon = getSQLStringFormatadaColecaoIN(array_keys(dominioSituacaoContratoLicon::getColecaoIncluidoSucesso()));
				//SE A SITUACAO FOR 'ERRO'
				if($atribLicon == dominioSituacaoContratoLicon::$CD_SITUACAO_ERRO){
					//traz somente os que estao com erro, e que tambem nao foram incluidos com sucesso em outra ocasiao
					$chaveTuplaContrato = vocontrato::getAtributosChaveLogica($nmTabelaLicon);
					$chaveTuplaContrato = getSQLStringFormatadaColecaoIN($chaveTuplaContrato);
						
					$sqlSelectContratoSucesso = "SELECT $chaveTuplaContrato FROM $nmTabelaLicon WHERE "
					. voContratoLicon::$nmAtrSituacao . " IN ($strSituacaoLicon)"
					. " AND " . voContratoLicon::$nmAtrInDesativado . " = 'N'";
						
					$queryExists .= "($chaveTuplaContrato) NOT IN ($sqlSelectContratoSucesso)";
					//$queryExists .= voContratoLicon::$nmAtrSituacao . " $not IN ($strSituacaoLicon)";
						
				}else if($atribLicon == dominioSituacaoContratoLicon::$CD_SITUACAO_DISPENSADO_VALOR){
					$cdlicontemp = dominioSituacaoContratoLicon::$CD_SITUACAO_DISPENSADO_VALOR;
						$queryExists .= voContratoLicon::$nmAtrSituacao . " = $cdlicontemp ";
				}else{
					$queryExists .= voContratoLicon::$nmAtrSituacao . " IN ($strSituacaoLicon)";
				}
			}else{				
				$nmatribRemessaTCE = vocontrato::$nmAtrIdRemessaTCE;
				$sqlauxiliarRemessaTCE = " $nmatribRemessaTCE IS NULL AND";				
				$operadorTemp = $sqlauxiliarRemessaTCE . " NOT EXISTS";
			}
			
			//PARA TRAZER OS REGISTROS PENDENTES ('N EXISTEM' OU COM ERRO) EH NECESSARIO UMA CONSULTA MAIOR
			//NAO IMPLEMENTADA PQ O CUSTO EH GRANDE PRA POUCO BENEFICIO
			$filtro = $filtro . $conector . " ($operadorTemp ($queryExists))\n";
			$conector = "\n AND ";
		}
		
		if ($this->empenho != null && $this->empenho != "") {
			$filtro = $filtro . $conector . "$nmTabela." . vocontrato::$nmAtrNumEmpenhoContrato 
			. getSQLLike($this->empenho);
			$conector = "\n AND ";
		}
		
		if ($this->inAssinado != null && $this->inAssinado != "") {
			if($this->inAssinado == constantes::$CD_SIM){
				$temp = " IS NOT NULL ";
			}else{
				$temp = " IS NULL ";
			}
			$filtro = $filtro . $conector . "$nmTabela." . vocontrato::$nmAtrDtAssinaturaContrato . $temp;
			$conector = "\n AND ";
		}
		
		if ($this->inPublicado != null && $this->inPublicado != "") {
			if($this->inPublicado == constantes::$CD_SIM){
				$temp = " IS NOT NULL ";
			}else{
				$temp = " IS NULL ";
			}
			$filtro = $filtro . $conector . "$nmTabela." . vocontrato::$nmAtrDtPublicacaoContrato . $temp;
			$conector = "\n AND ";
		}
		
		if ($this->inGestor != null && $this->inGestor != "") {
			if($this->inGestor == constantes::$CD_SIM){
				$temp = " IS NOT NULL ";
			}else{
				$temp = " IS NULL ";
			}
			$filtro = $filtro . $conector . "$nmTabelaContratoInfo." . voContratoInfo::$nmAtrCdPessoaGestor . $temp;
			$conector = "\n AND ";
		}
		
		if($this->voproclic->cd != null){
			$filtro = $filtro . $conector
			. $nmTabela . "." .vocontrato::$nmAtrCdProcessoLicContrato
			. " = "
					. $this->voproclic->cd
					;
		
					$conector  = "\n AND ";
		}
		
		
		if($this->voproclic->ano != null){
			$filtro = $filtro . $conector
			. $nmTabela . "." .vocontrato::$nmAtrAnoProcessoLicContrato
			. " = "
					. $this->voproclic->ano
					;
		
					$conector  = "\n AND ";
		}
		
		if($this->voproclic->cdModalidade != null){
			$filtro = $filtro . $conector . $nmTabela . "." . vocontrato::$nmAtrCdModalidadeProcessoLicContrato . "='" . $this->voproclic->cdModalidade . "'";		
			$conector  = "\n AND ";
		}
		
		if($this->vlGlobalInicial != null){
			$filtro = $filtro . $conector
			. $nmTabela . "." .vocontrato::$nmAtrVlGlobalContrato
			. " >= "
					. getVarComoDecimal($this->vlGlobalInicial);
					$conector  = "\n AND ";
		
		}
		
		/**
		 * ATENCAO O MYSQL NOVO NAO RECONHECE NULL COMO VALOR ZERO
		 * DAI A NECESSIDADE DE USAR O getVarSQLComoValorNaoNulo PARA COLUNAS QUE PODEM SER NULAS
		 */
		//echo "global $this->vlGlobalFinal";
		if($this->vlGlobalFinal != null){
			$nmcampoacomparar = $nmTabela . "." .vocontrato::$nmAtrVlGlobalContrato; 
			$filtroTemp = " " . getVarSQLComoValorNaoNulo($nmcampoacomparar) . " <= "
			. getVarComoDecimal($this->vlGlobalFinal);
			
			$filtro = $filtro . $conector  . "($filtroTemp)";
						
			$conector  = "\n AND ";
		
		}
		
		$vocontratoexcludente = $this->voContratoExcludente;
		if($vocontratoexcludente != null && $vocontratoexcludente->isChaveLogicaValida()){
			//$vocontratoexcludente = new vocontrato();
			$arrayBiAtributosEValoresETipo = array(
					"$nmTabela." . vocontrato::$nmAtrAnoContrato => $vocontratoexcludente->anoContrato,
					"$nmTabela." . vocontrato::$nmAtrTipoContrato => getVarComoString($vocontratoexcludente->tipo),
					"$nmTabela." . vocontrato::$nmAtrCdContrato => $vocontratoexcludente->cdContrato,
					"$nmTabela." . vocontrato::$nmAtrCdEspecieContrato => getVarComoString($vocontratoexcludente->cdEspecie),
					"$nmTabela." . vocontrato::$nmAtrSqEspecieContrato => $vocontratoexcludente->sqEspecie,
			);
		
			$filtro = $filtro . $conector . getSQLComparacaoTupla($arrayBiAtributosEValoresETipo, "<>");
			$conector = "\n AND ";
		}	
				
		if($this->inDesativado != null){
			$filtro = $filtro . $conector
			. $nmTabela . "." .vocontrato::$nmAtrInDesativado
			. " = "
					. getVarComoString($this->inDesativado)
					;
			
					$conector  = "\n AND ";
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
		
		/**
		 * OS FILTROS DE VIGENCIA DEVEM SEMPRE FICAR AO FINAL POSTO QUE UTILIZAM DENTRO DO SQL INTERNO ($sqlFiltroInternoMaiorSq)
		 * OS MESMOS FILTROS SELECIONADOS NA TELA, dai necessario que todo o filtro seja processado para ser passado para os filtros de vigencia
		 */
		
		if($filtro != null){
			//ATENCAO PARA NAO MUDAR A ORDEM DESSE TRECHO PORQUE EH O FILTRO QUE SEGUE NA CONSULTA DO MAX SQ CONTRATO
			$sqlFiltroInternoMaiorSq = " WHERE $filtro ";
			$this->filtroInternoMaiorSq = $filtro;
		}
		
		$pChaveTuplaComparacaoSemSequencial = array(
				vocontrato::$nmAtrCdContrato
				,vocontrato::$nmAtrAnoContrato
				, vocontrato::$nmAtrTipoContrato);
		
		//data de vigencia tem preferencia sobre o vigenciaMaiorSq pois ja o leva em consideracao dentro de sua query
		$isTrazerMaiorSqVigente = $this->isTpVigenciaMAxSq;
		$trazerVigFutura = $this->inTrazerVigenciaFutura;
		
		//tem 2 ifs a seguir por conta dos filtros que sao usados em 2 lugares
		if ($this->dtVigencia != null) {
			$nmColDtFimVigencia = vocontrato::$nmAtrDtVigenciaFinalContrato;			
			$pArrayParam = array(
					$nmTabela,
					vocontrato::$nmAtrSqContrato,
					$pChaveTuplaComparacaoSemSequencial,
					$pChaveTuplaComparacaoSemSequencial,
					$this->dtVigencia,
					vocontrato::$nmAtrDtVigenciaInicialContrato,
					$nmColDtFimVigencia,
					$isTrazerMaiorSqVigente,
					$filtro,
					$trazerVigFutura,
			);
			
			$sqlFiltroVigenciaExists = $sqlFiltroVigenciaPorData = getSQLDataVigenteArrayParam($pArrayParam);
			$sqlFiltroVigenciaPorData .= " AND " . filtroConsultarContratoConsolidacao::getSQLValidacaoDataFimVigenciaContrato($nmColDtFimVigencia);							
		}

		if($this->inTrazerUltimaProrrogVigenteOpcional){
			$nmtabelacontratotemp = vocontrato::getNmTabela();
			$nmtabelacontratotempAUX = vocontrato::getNmTabela() . "_AUX";
			$filtroExistsContrato .= "SELECT 'X' FROM $nmtabelacontratotemp $nmtabelacontratotempAUX";
			$filtroExistsContrato .= " WHERE ";
			$filtroExistsContrato .= "$nmtabelacontratotempAUX.".vocontrato::$nmAtrAnoContrato . "=$nmTabela.".vocontrato::$nmAtrAnoContrato;
			$filtroExistsContrato .= " AND $nmtabelacontratotempAUX.".vocontrato::$nmAtrTipoContrato . "=$nmTabela.".vocontrato::$nmAtrTipoContrato;
			$filtroExistsContrato .= " AND $nmtabelacontratotempAUX.".vocontrato::$nmAtrCdContrato . "=$nmTabela.".vocontrato::$nmAtrCdContrato;
			$filtroExistsContrato .= " AND $nmtabelacontratotempAUX.".vocontrato::$nmAtrInDesativado . "='N'";			
			$filtroExistsContrato .= " AND $sqlFiltroVigenciaExists";
			//pega sql pra trazer pelo menos o ultimo termo vigente, caso o contrato nao esteja mais vigente
			//validacao especifica para o caso de trazer o ult termo vigente nao havendo nenhum termo que satisfaca as condicoes de vigencia gerais do filtro
			//se deseja o ultimo termo vigente, quando o contrato ja nao eh mais vigente, que seja pelo menos os assinados
			$sqlcomplementar =" AND $nmTabela.".vocontrato::$nmAtrDtAssinaturaContrato . " IS NOT NULL"; 
			$sqlUltProrrogVigente = " NOT EXISTS($filtroExistsContrato) $sqlcomplementar";
		}
		
								 
		if ($this->dtVigencia != null) {				
			//data de vigencia tem preferencia sobre o tpvigencia, se tiver sido setado, eh desconsiderado			
			if(isAtributoValido($sqlUltProrrogVigente)){
				//echooAdmin("AQUI!!");
				$sqlFiltroVigenciaPorData = "($sqlFiltroVigenciaPorData) OR $sqlUltProrrogVigente";
			}
			
			//completa o filtro de vigencia iniciado acima
			$sqlFiltroVigenciaPorData = "($sqlFiltroVigenciaPorData)";
		
			$filtro = $filtro . $conector . $sqlFiltroVigenciaPorData;
				
			//echo $filtro;
			$conector = "\n AND ";
		}else{
		    $isTrazerAssinados = getAtributoComoBooleano($this->inAssinado); 
			//so traz o o ultimo vigente de forma independente se a dtvigencia nao foi passada
			//porque no filtro por dtvigencia, ja eh considerado se deve ser trazido o ultimo registro vigente
			if($isTrazerMaiorSqVigente){
			    $pNmColSequencial = vocontrato::$nmAtrSqContrato;
			    if($isTrazerAssinados){
			        //alteracao feita em 27/07/2026 analisar os impactos
			        //alteracao feita pra evitar que o ultimo contrato retornadoseja o de maior sq, mesmo quando outro assinado mais a frente tenha menor sq
			        //isto pq se a consulta for pelos assinaduso, o MAx se darah pela data de assinatura
			        $pNmColSequencial = vocontrato::$nmAtrDtAssinaturaContrato;
			    }				
			
				$striAtributosChaveSemSq = formataArrayChaveTuplaComparacaoSequencial($pChaveTuplaComparacaoSemSequencial,$nmTabela);
				$filtro = $filtro . $conector .
				" (("
						. $striAtributosChaveSemSq
						. ", $nmTabela.$pNmColSequencial"
						. ")\n IN \n( SELECT "
								. $striAtributosChaveSemSq
								. ", MAX($nmTabela.$pNmColSequencial)"
								. "\n FROM "
										. $nmTabela
										. $sqlFiltroInternoMaiorSq
										. "\n GROUP BY "
												. $striAtributosChaveSemSq
												. "))";
			
												$conector = "\n AND ";
			}		
		}
				
		if (isAtributoValido($this->tpVigencia) && $this->tpVigencia != constantes::$CD_OPCAO_TODOS) {			
			if ($this->tpVigencia == dominioTpVigencia::$CD_OPCAO_VIGENTES) {
				$dataVigenciaComparar = $this->dtVigencia;
				if($dataVigenciaComparar == null){
					$dataVigenciaComparar = dtHoje;
				}
		
				$arrayTuplaSemSq = vocontrato::getAtributosChaveLogica();
		
				$pArrayParam = array(
						$nmTabela,
						vocontrato::$nmAtrSqContrato,
						$arrayTuplaSemSq,
						null,
						$dataVigenciaComparar,
						vocontrato::$nmAtrDtVigenciaInicialContrato,
						vocontrato::$nmAtrDtVigenciaFinalContrato,
						true,
						null,
						false,
						false,
				);
										
				$filtroTempstr = getSQLDataVigenteArrayParam($pArrayParam);
				$filtroTempstr = "($filtroTempstr OR " 
						. static::getSQLFiltroContratoDataFimVigenciaPermiteNulo("$nmTabela." . vocontrato::$nmAtrDtVigenciaFinalContrato,"$nmTabela." . vocontrato::$nmAtrTipoContrato) 
						. ")";
				
				$filtro = $filtro . $conector . $filtroTempstr;
					
			} else if ($this->tpVigencia == dominioTpVigencia::$CD_OPCAO_NAO_VIGENTES) {
				$filtro = $filtro . $conector . getSQLDataNaoVigenteSqSimples ( $nmTabela, vocontrato::$nmAtrDtVigenciaInicialContrato, vocontrato::$nmAtrDtVigenciaFinalContrato );
			} else if ($this->tpVigencia == dominioTpVigencia::$CD_OPCAO_VIGENCIA_VALIDA) {
				$filtroTempstr = getSQLFiltroDataValidaNaoVazia ("$nmTabela." . vocontrato::$nmAtrDtVigenciaFinalContrato);				
				$filtro = $filtro . $conector . $filtroTempstr;
			} else if ($this->tpVigencia == dominioTpVigencia::$CD_OPCAO_VIGENCIA_INVALIDA) {
				$filtro = $filtro . $conector . getSQLFiltroDataINValida ("$nmTabela." . vocontrato::$nmAtrDtVigenciaFinalContrato);
				$filtro .= " AND " . static::getSQLFiltroContratoDataFimVigenciaNAOPermitida();
			} else {
				$filtro = $filtro . $conector . getSQLDataVigenciaFutura($nmTabela, vocontrato::$nmAtrDtVigenciaInicialContrato);
			}
				
			$conector = "\n AND ";
		}
		
		//serve para retirar a ambiguidade, quando existir, do atributo da ordenacao
		//nem sempre sera usado pelos filtros
		$this->formataCampoOrdenacao(new vocontrato());
		// finaliza o filtro
		$filtro = parent::getFiltroSQL($filtro );
		
		// echo "Filtro:$filtro<br>";
		
		return $filtro;
	}
	function getAtributoOrdenacaoDefault() {
		return vocontrato::getNmTabelaStatic ( $this->isHistorico ) . "." . vocontrato::$nmAtrSqContrato . " " . constantes::$CD_ORDEM_DECRESCENTE;
	}
	function getAtributosOrdenacao() {
		$varAtributos = array (
		        vocontrato::$nmAtrDtAssinaturaContrato => "Dt.Assinatura",
				"ct_exercicio" => "Ano",
				"ct_numero" => "Numero",
				"ct_tipo" => "Tipo",
				vocontrato::$nmAtrCdEspecieContrato => "Especie",
				"ct_contratada" => "Contratada",
				vocontrato::$nmAtrDtPublicacaoContrato => "Dt.Publicação",
				vocontrato::$nmAtrDtVigenciaInicialContrato => "Inicio.Vigência",
				vocontrato::$nmAtrDtVigenciaFinalContrato => "Fim.Vigência",
				"ct_valor_global" => "Vl.Global",
				vocontrato::$nmAtrSqContrato => "Sq.",
		);
		if($this->isHistorico()){
			$varAtributos[vocontrato::$nmAtrSqHist] = "Hist.";
		}
		return $varAtributos;
	}
	
	/**
	 * contratos COVID permitem vigencia por tempo indeterminado
	 * @return number
	 */
	static function getSQLFiltroContratoDataFimVigenciaPermiteNulo($nmAtributoDtFIMVigencia, $nmAtributoTIPOContrato){
		$atributo = voContratoInfo::$nmAtrInPrazoProrrogacao;
		$retorno = getSQLFiltroDataINValida ($nmAtributoDtFIMVigencia);
		$retorno = "($retorno AND ($atributo = " . dominioProrrogacaoContrato::$CD_COVID 
			. " OR $nmAtributoTIPOContrato = '".dominioTipoContrato::$CD_TIPO_CONVENIO."'))";		
		return $retorno;
	}
	
	/**
	 * @deprecated
	 * @return string
	 */
	static function getSQLFiltroContratoDataFimVigenciaPermitida(){
		$atributo = voContratoInfo::$nmAtrInPrazoProrrogacao;
		return "$atributo = " . dominioProrrogacaoContrato::$CD_COVID;
	}
	
	static function getSQLFiltroContratoDataFimVigenciaNAOPermitida($nmAtributoTIPOContrato=null){
		$atributo = voContratoInfo::$nmAtrInPrazoProrrogacao;
		$retorno = "($atributo IS NULL OR $atributo <> " . dominioProrrogacaoContrato::$CD_COVID;
		
		if($nmAtributoTIPOContrato != null){
			$retorno .= " OR $nmAtributoTIPOContrato <> '".dominioTipoContrato::$CD_TIPO_CONVENIO."')";
		}
		$retorno .= ")";
		return $retorno;		
	}
	
	function getArrayColunasExportarPlanilha(){
		$cdTipo = $this->tipo;
		$isconvenio = $cdTipo == dominioTipoContrato::$CD_TIPO_CONVENIO || (is_array($cdTipo) && in_array(dominioTipoContrato::$CD_TIPO_CONVENIO, $cdTipo));
				
		if($isconvenio){
			//$colecaoAtributos[] = new colunaPlanilha("Tipo", vocontrato::$nmAtrTipoContrato, colunaPlanilha::$TP_DADO_DOMINIO, "dominioTipoContrato");
			$colecaoAtributos[] = new colunaPlanilha("Nº DO ACORDO", vocontrato::$nmAtrCdContrato);
			$colecaoAtributos[] = new colunaPlanilha("ANO DO ACORDO", vocontrato::$nmAtrAnoContrato);
			$colecaoAtributos[] = new colunaPlanilha("TERMO ADITIVO", vocontrato::$nmAtrSqEspecieContrato);
			$colecaoAtributos[] = new colunaPlanilha("TIPO DO TERMO", vocontrato::$nmAtrCdEspecieContrato, colunaPlanilha::$TP_DADO_DOMINIO, "dominioEspeciesContrato");
			$colecaoAtributos[] = new colunaPlanilha("PARTÍCIPE", "SEFAZ", colunaPlanilha::$TP_DADO_CONSTANTE);
			$colecaoAtributos[] = new colunaPlanilha("CNPJ.ESTADUAL", "10.572.014/0001-33", colunaPlanilha::$TP_DADO_CONSTANTE);
			$colecaoAtributos[] = new colunaPlanilha("OUTROS PARTÍCIPES", vopessoa::$nmAtrNome);
			$colunaPlanilhaTemp = new colunaPlanilha("CNPJ", vopessoa::$nmAtrDoc);
			$colunaPlanilhaTemp->funcaoAExecutar = "getNumeroDocPessoaComMascaraExcel";
			$colecaoAtributos[] = $colunaPlanilhaTemp;
				
			//$colecaoAtributos[] = new colunaPlanilha("CNPJ", "", colunaPlanilha::$TP_DADO_CONSTANTE);			
			$colecaoAtributos[] = new colunaPlanilha("INÍCIO VIGÊNCIA", vocontrato::$nmAtrDtVigenciaInicialContrato);
			$colecaoAtributos[] = new colunaPlanilha("FIM VIGÊNCIA", vocontrato::$nmAtrDtVigenciaFinalContrato);
			$colecaoAtributos[] = new colunaPlanilha("OBJETO", vocontrato::$nmAtrObjetoContrato);
			$colunaPlanilhaTemp = new colunaPlanilha("SITUAÇÃO", vocontrato::$nmAtrDtVigenciaFinalContrato);
			$colunaPlanilhaTemp->funcaoAExecutar = "getSituacaoTermoPlanilhaPortalTransparencia";
			$colecaoAtributos[] = $colunaPlanilhaTemp;							
		}else{
			$colecaoAtributos[] = new colunaPlanilha("Tipo", vocontrato::$nmAtrTipoContrato, colunaPlanilha::$TP_DADO_DOMINIO, "dominioTipoContrato");
			$colecaoAtributos[] = new colunaPlanilha("Numero", vocontrato::$nmAtrCdContrato);
			$colecaoAtributos[] = new colunaPlanilha("Ano", vocontrato::$nmAtrAnoContrato);
			$colecaoAtributos[] = new colunaPlanilha("Proc.Lic", vocontrato::$nmAtrProcessoLicContrato);
			$colecaoAtributos[] = new colunaPlanilha("Contratada", vopessoa::$nmAtrNome);
			$colecaoAtributos[] = new colunaPlanilha("Objeto", vocontrato::$nmAtrObjetoContrato);
			$colecaoAtributos[] = new colunaPlanilha("Assinatura", vocontrato::$nmAtrDtAssinaturaContrato);
			$colecaoAtributos[] = new colunaPlanilha("Publicação", vocontrato::$nmAtrDtPublicacaoContrato);
			$colecaoAtributos[] = new colunaPlanilha("Inicio", vocontrato::$nmAtrDtVigenciaInicialContrato);
			$colecaoAtributos[] = new colunaPlanilha("Fim", vocontrato::$nmAtrDtVigenciaFinalContrato);
			$colecaoAtributos[] = new colunaPlanilha("Mensal", vocontrato::$nmAtrVlMensalContrato, colunaPlanilha::$TP_DADO_MOEDA);
			$colecaoAtributos[] = new colunaPlanilha("Global", vocontrato::$nmAtrVlGlobalContrato, colunaPlanilha::$TP_DADO_MOEDA);				
		}
		
		return $colecaoAtributos;
	}
}

?>