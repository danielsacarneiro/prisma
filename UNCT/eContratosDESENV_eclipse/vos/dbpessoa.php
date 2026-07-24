<?php
include_once (caminho_lib . "dbprocesso.obj.php");
include_once (caminho_util . "bibliotecaFuncoesPrincipal.php");

// .................................................................................................................
// Classe select
// cria um combo select html
class dbpessoa extends dbprocesso {
	//static $FLAG_PRINTAR_SQL = true;
	
	function consultarPorChaveTela($vo, $isHistorico=false) {
		return 	$this->consultarPorChave($vo, $isHistorico);
	}
	
	function consultarPorChave($vo, $isHistorico) {
		$nmTabela = $vo->getNmTabelaEntidade ( $isHistorico );
		$nmTabelaRepresentante = "TAB_REPRESENTANTE";
		$nmTabelaVinculo = vopessoavinculo::getNmTabela ();
		
		$arrayColunasRetornadas = array($nmTabela . ".*",
				"$nmTabelaVinculo." . vopessoavinculo::$nmAtrCd,
				vopessoavinculo::getNmTabela () . "." . vopessoavinculo::$nmAtrInAtribuicaoPAAP,
				vopessoavinculo::getNmTabela () . "." . vopessoavinculo::$nmAtrInAtribuicaoPregoeiro,
				vopessoavinculo::getNmTabela () . "." . vopessoavinculo::$nmAtrCdPessoaRepresentante,
				vogestor::getNmTabela () . "." . vogestor::$nmAtrCd,
				vogestor::getNmTabela () . "." . vogestor::$nmAtrDescricao,
				"$nmTabelaRepresentante." . vopessoa::$nmAtrNome. " AS " . vopessoavinculo::$ID_REQ_NmRepresentante,
				"$nmTabelaRepresentante." . vopessoa::$nmAtrDoc . " AS " . vopessoavinculo::$ID_REQ_DocRepresentante,
		);		

		$queryJoin .= "\n INNER JOIN $nmTabelaVinculo ";
		$queryJoin .= "\n ON ";
		$queryJoin .= "$nmTabelaVinculo." . vopessoavinculo::$nmAtrCdPessoa . "=" . $nmTabela . "." . vopessoa::$nmAtrCd;
		
		$queryJoin .= "\n LEFT JOIN " . vopessoagestor::getNmTabela ();
		$queryJoin .= "\n ON ";
		$queryJoin .= vopessoagestor::getNmTabela () . "." . vopessoagestor::$nmAtrCdPessoa . "=" . $nmTabela . "." . vopessoa::$nmAtrCd;
		
		$queryJoin .= "\n LEFT JOIN " . vogestor::getNmTabela ();
		$queryJoin .= "\n ON ";
		$queryJoin .= vogestor::getNmTabela () . "." . vogestor::$nmAtrCd . "=" . vopessoagestor::getNmTabela () . "." . vopessoagestor::$nmAtrCdGestor;

		$queryJoin .= "\n LEFT JOIN $nmTabela $nmTabelaRepresentante ";
		$queryJoin .= "\n ON ";
		$queryJoin .= "$nmTabelaVinculo." . vopessoavinculo::$nmAtrCdPessoaRepresentante . "= $nmTabelaRepresentante." . vopessoa::$nmAtrCd;
		
		$recordset = $this->consultarPorChaveMontandoQuery ( $vo, $arrayColunasRetornadas, $queryJoin, $isHistorico, false );		
		
		$colecaoColunasATransformar = array (
				vopessoavinculo::$nmAtrCd,
				vogestor::$nmAtrDescricao 
		);
		
		$retorno = $this->getEntidadePorChavePrimariaComValoresDiversosEmColunas ( $recordset, $colecaoColunasATransformar );
		
		return $retorno;
	}
	
	/**
	 *
	 * @param vopessoa $voentidade        	
	 * @param filtroManterPessoa $filtro        	
	 * @return string
	 * @deprecated
	 *
	 */
	function consultarPessoa($voentidade, $filtro) {
		return $this->consultarPessoaManter ( $filtro, true );
	}	
	function consultarPessoaContratoFiltro($filtro) {
		//static::$FLAG_PRINTAR_SQL = true;
		$nmTabelaContrato = vocontrato::getNmTabela ();
		$nmTabelaContratoInfo = voContratoInfo::getNmTabela ();
		$nmTabela = vopessoa::getNmTabela ();
		$nmTabelaPessoaVinculo = vopessoavinculo::getNmTabela ();
	
		$colecaoAtributoCoalesceNmPessoa = array(
				$nmTabela . "." . vopessoa::$nmAtrNome,
				$nmTabelaContrato . "." . vocontrato::$nmAtrContratadaContrato,
				$nmTabelaContrato . "." . vocontrato::$nmAtrNumEmpenhoContrato,
		);						
		
		$atributosConsulta = $nmTabela . "." . vopessoa::$nmAtrCd;
		//$atributosConsulta .= "," . $nmTabela . "." . vopessoa::$nmAtrNome;
		$atributosConsulta .= "," . getSQLCOALESCE($colecaoAtributoCoalesceNmPessoa,vopessoa::$nmAtrNome);
		$atributosConsulta .= "," . $nmTabela . "." . vopessoa::$nmAtrDoc;
		$atributosConsulta .= "," . $nmTabela . "." . vopessoa::$nmAtrObservacao;
		$atributosConsulta .= "," . $nmTabela . "." . vopessoa::$nmAtrInCaracteristicas;
		$atributosConsulta .= "," . $nmTabela . "." . vopessoa::$nmAtrEmail;
		$atributosConsulta .= "," . $nmTabela . "." . vopessoa::$nmAtrEmailSEI;
		$atributosConsulta .= "," . $nmTabela . "." . vopessoa::$nmAtrTel;
		$atributosConsulta .= "," . $nmTabela . "." . vopessoa::$nmAtrEndereco;
		$atributosConsulta .= "," . $nmTabelaPessoaVinculo . "." . vopessoavinculo::$nmAtrCd;
		$atributosConsulta .= "," . $nmTabelaPessoaVinculo . "." . vopessoavinculo::$nmAtrCdPessoaRepresentante;
		$atributosConsulta .= ",$nmTabelaContrato." . vocontrato::$nmAtrNumEmpenhoContrato;
		$atributosConsulta .= ",$nmTabelaContrato." . vocontrato::$nmAtrInCaracteristicas;
		//$atributosConsulta .= "," . $nmTabelaContrato . "." . vocontrato::$nmAtrCdAutorizacaoContrato;
	
		$querySelect = "SELECT " . $atributosConsulta;	
		$queryFrom .= "\n FROM " . $nmTabelaContrato;		
		
		$queryFrom .= "\n LEFT JOIN " . $nmTabelaContratoInfo;
		$queryFrom .= "\n ON $nmTabelaContratoInfo." . vocontrato::$nmAtrCdContrato . "=$nmTabelaContrato." . vocontrato::$nmAtrCdContrato;
		$queryFrom .= "\n AND $nmTabelaContratoInfo." . vocontrato::$nmAtrAnoContrato . "=$nmTabelaContrato." . vocontrato::$nmAtrAnoContrato;
		$queryFrom .= "\n AND $nmTabelaContratoInfo." . vocontrato::$nmAtrTipoContrato . "=$nmTabelaContrato." . vocontrato::$nmAtrTipoContrato;
		$queryFrom .= "\n AND $nmTabelaContratoInfo." . vocontrato::$nmAtrInDesativado . "='N' ";
		$queryFrom .= "\n AND $nmTabelaContrato." . vocontrato::$nmAtrInDesativado . "='N' ";
		
		$queryFrom .= "\n LEFT JOIN " . $nmTabela;		
		$queryFrom .= "\n ON " . $nmTabela . "." . vopessoa::$nmAtrCd . "=" . $nmTabelaContrato . "." . vocontrato::$nmAtrCdPessoaContratada;
		$queryFrom .= "\n AND $nmTabela." . vopessoa::$nmAtrInDesativado . "='N' ";
		$queryFrom .= "\n AND $nmTabelaContrato." . vocontrato::$nmAtrInDesativado . "='N' ";
		
		$queryFrom .= "\n LEFT JOIN " . $nmTabelaPessoaVinculo;
		$queryFrom .= "\n ON " . $nmTabela . "." . vopessoa::$nmAtrCd . "=" . $nmTabelaPessoaVinculo . "." . vopessoavinculo::$nmAtrCdPessoa;
		
		// echo $querySelect."<br>";
		// echo $queryFrom;
	
		return $this->consultarFiltro ( $filtro, $querySelect, $queryFrom, false );
	}
	
	/**
	 * 
	 * @param filtroManterPessoa $filtro
	 * @param boolean $validarConsulta
	 * @return void|string
	 * @deprecated
	 */
	function consultarPessoaManter($filtro, $validarConsulta) {		
		$nmTabela = vopessoa::getNmTabelaStatic($filtro->isHistorico());
		$nmTabelaContrato = vocontrato::getNmTabela ();
		$nmTabelaContratoInfo = voContratoInfo::getNmTabela ();
		
		$nmTabelaContratoInfoFISCAL = filtroManterPessoa::$NM_TAB_CONTRATOINFO_FISCAL;
		$nmTabelaContratoInfoGEStor = filtroManterPessoa::$NM_TAB_CONTRATOINFO_GESTOR;
				
		$nmTabelaOrgaoGestor = vogestor::getNmTabelaStatic(false);
		$nmTabelaPessoaOrgaoGestor = vopessoagestor::getNmTabelaStatic(false);
		
		$nmAtriInFiscal = getSQLCASEIsNULL("$nmTabelaContratoInfoFISCAL.".voContratoInfo::$nmAtrCdPessoaFiscal , "'S'", "'N'", filtroManterPessoa::$IN_FISCAL);
		$nmAtriInGestor = getSQLCASEIsNULL("$nmTabelaContratoInfoGEStor.".voContratoInfo::$nmAtrCdPessoaGestor, "'S'", "'N'", filtroManterPessoa::$IN_GESTOR);
		
		$atributosConsulta = $nmTabela . "." . vopessoa::$nmAtrCd;
		$atributosConsulta .= "," . $nmTabela . "." . vopessoa::$nmAtrNome;
		$atributosConsulta .= "," . $nmTabela . "." . vopessoa::$nmAtrDoc;
		$atributosConsulta .= "," . $nmTabela . "." . vopessoa::$nmAtrEmail;
		$atributosConsulta .= "," . $nmTabela . "." . vopessoa::$nmAtrEmailSEI;
		$atributosConsulta .= "," . $nmTabela . "." . vopessoa::$nmAtrInCaracteristicas;
		$atributosConsulta .= "," . $nmTabela . "." . vopessoa::$nmAtrTel;
		$atributosConsulta .= "," . $nmTabela . "." . vopessoa::$nmAtrEndereco;
		$atributosConsulta .= "," . vopessoavinculo::getNmTabela () . "." . vopessoavinculo::$nmAtrCd;
		$atributosConsulta .= "," . vopessoavinculo::getNmTabela () . "." . vopessoavinculo::$nmAtrInAtribuicaoPAAP;
		$atributosConsulta .= "," . vopessoavinculo::getNmTabela () . "." . vopessoavinculo::$nmAtrInAtribuicaoPregoeiro;
		$atributosConsulta .= "," . vopessoavinculo::getNmTabela () . "." . vopessoavinculo::$nmAtrCdPessoaRepresentante;
		//$atributosConsulta .= ",$nmAtriInGestor";
		//$atributosConsulta .= ",$nmAtriInFiscal";
		
		if($filtro->isHistorico()){
			$atributosConsulta .= "," . $nmTabela . "." . vopessoa::$nmAtrSqHist;
		}		
				
		$querySelect = "SELECT " . $atributosConsulta;
		
		$queryFrom = "\n FROM " . $nmTabela;
		$queryFrom .= "\n INNER JOIN " . vopessoavinculo::getNmTabela ();
		$queryFrom .= "\n ON " . $nmTabela . "." . vopessoa::$nmAtrCd . "=" . vopessoavinculo::getNmTabela () . "." . vopessoavinculo::$nmAtrCdPessoa;
		
		$queryFrom .= "\n LEFT JOIN " . $nmTabelaContrato;
		$queryFrom .= "\n ON " . $nmTabela . "." . vopessoa::$nmAtrCd . "=" . $nmTabelaContrato . "." . vocontrato::$nmAtrCdPessoaContratada;
				
		$queryFrom .= "\n LEFT JOIN " . $nmTabelaPessoaOrgaoGestor;
		$queryFrom .= "\n ON " . $nmTabela . "." . vopessoa::$nmAtrCd . "=" . $nmTabelaPessoaOrgaoGestor . "." . vopessoagestor::$nmAtrCdPessoa;
		
		$queryFrom .= "\n LEFT JOIN " . $nmTabelaOrgaoGestor;
		$queryFrom .= "\n ON " . $nmTabelaPessoaOrgaoGestor . "." . vopessoagestor::$nmAtrCdGestor . "=" . $nmTabelaOrgaoGestor . "." . vogestor::$nmAtrCd;
		
		$queryFrom .= "\n LEFT JOIN $nmTabelaContratoInfo $nmTabelaContratoInfoGEStor ";
		$queryFrom .= "\n ON $nmTabela." . vopessoa::$nmAtrCd . "=$nmTabelaContratoInfoGEStor." . voContratoInfo::$nmAtrCdPessoaGestor;

		$queryFrom .= "\n LEFT JOIN $nmTabelaContratoInfo $nmTabelaContratoInfoFISCAL ";
		$queryFrom .= "\n ON $nmTabela." . vopessoa::$nmAtrCd . "=$nmTabelaContratoInfoFISCAL." . voContratoInfo::$nmAtrCdPessoaFiscal;
		
		
		// echo $querySelect."<br>";
		// echo $queryFrom;
		// $filtro = new filtroManterPessoa();
		$filtro->groupby = $atributosConsulta;
		
		return $this->consultarFiltro ( $filtro, $querySelect, $queryFrom, $validarConsulta );
	}

	/**
	 * parametros IGNORAR sao para adequar a escritura do metodo na classe pai
	 * @see dbprocesso::consultarTelaConsulta()
	 */
	function consultarTelaConsulta($filtro, $ignorar1=null, $ignorar2=null){
		$nmTabela = vopessoa::getNmTabelaStatic($filtro->isHistorico());
		$nmTabelaContrato = vocontrato::getNmTabela ();
		$nmTabelaContratoInfo = voContratoInfo::getNmTabela ();
		
		$nmTabelaContratoInfoFISCAL = filtroManterPessoa::$NM_TAB_CONTRATOINFO_FISCAL;
		$nmTabelaContratoInfoGEStor = filtroManterPessoa::$NM_TAB_CONTRATOINFO_GESTOR;
		
		$nmTabelaOrgaoGestor = vogestor::getNmTabelaStatic(false);
		$nmTabelaPessoaOrgaoGestor = vopessoagestor::getNmTabelaStatic(false);
		
		$nmAtriInFiscal = getSQLCASEIsNULL("$nmTabelaContratoInfoFISCAL.".voContratoInfo::$nmAtrCdPessoaFiscal , "'N'", "'S'", filtroManterPessoa::$IN_FISCAL);
		$nmAtriInGestor = getSQLCASEIsNULL("$nmTabelaContratoInfoGEStor.".voContratoInfo::$nmAtrCdPessoaGestor, "'N'", "'S'", filtroManterPessoa::$IN_GESTOR);
		
		$arrayColunasRetornadas[] = $nmTabela . "." . vopessoa::$nmAtrCd;
		$arrayColunasRetornadas[] = $nmTabela . "." . vopessoa::$nmAtrNome;
		$arrayColunasRetornadas[] = $nmTabela . "." . vopessoa::$nmAtrDoc;
		$arrayColunasRetornadas[] = $nmTabela . "." . vopessoa::$nmAtrEmail;
		$arrayColunasRetornadas[] =$nmTabela . "." . vopessoa::$nmAtrEmailSEI;
		$arrayColunasRetornadas[] =$nmTabela . "." . vopessoa::$nmAtrInCaracteristicas;
		$arrayColunasRetornadas[] =$nmTabela . "." . vopessoa::$nmAtrTel;
		$arrayColunasRetornadas[] =$nmTabela . "." . vopessoa::$nmAtrEndereco;
		$arrayColunasRetornadas[] =vopessoavinculo::getNmTabela () . "." . vopessoavinculo::$nmAtrCd;
		$arrayColunasRetornadas[] =vopessoavinculo::getNmTabela () . "." . vopessoavinculo::$nmAtrInAtribuicaoPAAP;
		$arrayColunasRetornadas[] =vopessoavinculo::getNmTabela () . "." . vopessoavinculo::$nmAtrInAtribuicaoPregoeiro;
		$arrayColunasRetornadas[] =vopessoavinculo::getNmTabela () . "." . vopessoavinculo::$nmAtrCdPessoaRepresentante;
		$arrayColunasRetornadas[] = $nmAtriInGestor;
		$arrayColunasRetornadas[] = $nmAtriInFiscal;
		
		//$atributosConsulta .= ",$nmAtriInGestor";
		//$atributosConsulta .= ",$nmAtriInFiscal";
		
		if($filtro->isHistorico()){
			$arrayColunasRetornadas[] = $nmTabela . "." . vopessoa::$nmAtrSqHist;
		}
		
		$queryFrom .= "\n INNER JOIN " . vopessoavinculo::getNmTabela ();
		$queryFrom .= "\n ON " . $nmTabela . "." . vopessoa::$nmAtrCd . "=" . vopessoavinculo::getNmTabela () . "." . vopessoavinculo::$nmAtrCdPessoa;
		
		$queryFrom .= "\n LEFT JOIN " . $nmTabelaContrato;
		$queryFrom .= "\n ON " . $nmTabela . "." . vopessoa::$nmAtrCd . "=" . $nmTabelaContrato . "." . vocontrato::$nmAtrCdPessoaContratada;
		
		$queryFrom .= "\n LEFT JOIN " . $nmTabelaPessoaOrgaoGestor;
		$queryFrom .= "\n ON " . $nmTabela . "." . vopessoa::$nmAtrCd . "=" . $nmTabelaPessoaOrgaoGestor . "." . vopessoagestor::$nmAtrCdPessoa;
		
		$queryFrom .= "\n LEFT JOIN " . $nmTabelaOrgaoGestor;
		$queryFrom .= "\n ON " . $nmTabelaPessoaOrgaoGestor . "." . vopessoagestor::$nmAtrCdGestor . "=" . $nmTabelaOrgaoGestor . "." . vogestor::$nmAtrCd;
		
		$queryFrom .= "\n LEFT JOIN $nmTabelaContratoInfo $nmTabelaContratoInfoGEStor ";
		$queryFrom .= "\n ON $nmTabela." . vopessoa::$nmAtrCd . "=$nmTabelaContratoInfoGEStor." . voContratoInfo::$nmAtrCdPessoaGestor;
		
		$queryFrom .= "\n LEFT JOIN $nmTabelaContratoInfo $nmTabelaContratoInfoFISCAL ";
		$queryFrom .= "\n ON $nmTabela." . vopessoa::$nmAtrCd . "=$nmTabelaContratoInfoFISCAL." . voContratoInfo::$nmAtrCdPessoaFiscal;
		
		
		// echo $querySelect."<br>";
		// echo $queryFrom;
		// $filtro = new filtroManterPessoa();
		$filtro->groupby = "$nmTabela.".vopessoa::$nmAtrCd;
		return parent::consultarMontandoQueryTelaConsulta ( new vopessoa(), $filtro, $arrayColunasRetornadas, $queryFrom );
	}
	
	function consultarPessoaManterConsultaPAAP() {
		$voPrincipal = new vopessoa();
		$filtro = new filtroManterPessoa(false);
		$filtro->cdAtrOrdenacao = vopessoa::$nmAtrNome;
		//$filtro->cdvinculo = dominioVinculoPessoa::$CD_VINCULO_SERVIDOR;		
		
		$nmTabela = $nmTabelaOriginal = $voPrincipal->getNmTabela();
		$nmTabelaGeral = $voPrincipal->getNmTabelaGeralComHistorico();
		$nmTabelaPessoaVinculo = vopessoavinculo::getNmTabela();
		
		//$nmTabJoin = getSQLTabelaTrazendoHistorico($voPrincipal);
		//traz TODAS pessoas que ja instruiram PAAP
		$nmTabPAAP = voPA::getNmTabela();
		$nmAtrCdPessoaPAAP = voPA::$nmAtrCdResponsavel;
		$nmTabJoin = 
		"(SELECT $nmTabela.* FROM $nmTabela "
		. " LEFT JOIN $nmTabelaPessoaVinculo "
		. " ON $nmTabela." . vopessoa::$nmAtrCd . " = $nmTabelaPessoaVinculo." . vopessoa::$nmAtrCd
		." WHERE "
		. vopessoavinculo::$nmAtrInAtribuicaoPAAP . "='S' OR (("
		. vopessoavinculo::$nmAtrInAtribuicaoPAAP . " IS NULL OR "
		. vopessoavinculo::$nmAtrInAtribuicaoPAAP . "<>'S') AND ("
		. "$nmTabela." . vopessoa::$nmAtrCd
		." IN (SELECT $nmAtrCdPessoaPAAP FROM $nmTabPAAP GROUP BY $nmAtrCdPessoaPAAP)))) $nmTabelaGeral ";
		$nmTabela = $nmTabelaGeral;		
		
		$atributosConsulta = $nmTabela . "." . vopessoa::$nmAtrCd;
		$atributosConsulta .= "," . $nmTabela . "." . vopessoa::$nmAtrNome;
		$atributosConsulta .= "," . $nmTabela . "." . vopessoa::$nmAtrDoc;
		$atributosConsulta .= "," . $nmTabela . "." . vopessoa::$nmAtrEmail;
		$atributosConsulta .= "," . $nmTabela . "." . vopessoa::$nmAtrTel;
		$atributosConsulta .= "," . vopessoavinculo::getNmTabela () . "." . vopessoavinculo::$nmAtrCd;
		$atributosConsulta .= "," . vopessoavinculo::getNmTabela () . "." . vopessoavinculo::$nmAtrInAtribuicaoPAAP;
		$atributosConsulta .= "," . vopessoavinculo::getNmTabela () . "." . vopessoavinculo::$nmAtrInAtribuicaoPregoeiro;
		
		if($filtro->isHistorico()){
			$atributosConsulta .= "," . $nmTabela . "." . vopessoa::$nmAtrSqHist;
		}
		
		$nmTabelaContrato = vocontrato::getNmTabela ();
		
		$query = "SELECT " . $atributosConsulta;		
		$query .= "\n FROM " . $nmTabJoin;
		$query .= "\n INNER JOIN " . vopessoavinculo::getNmTabela ();
		$query .= "\n ON " . $nmTabela . "." . vopessoa::$nmAtrCd . "=" . vopessoavinculo::getNmTabela () . "." . vopessoavinculo::$nmAtrCdPessoa;		
		$query .= "\n LEFT JOIN " . $nmTabelaContrato;
		$query .= "\n ON " . $nmTabela . "." . vopessoa::$nmAtrCd . "=" . $nmTabelaContrato . "." . vocontrato::$nmAtrCdPessoaContratada;
		$query .= filtroManter::$CD_CAMPO_SUBSTITUICAO;
		$query .= " GROUP BY " . $atributosConsulta;
			
		$arraySubstituicao = array(
				filtroManter::$CD_CAMPO_SUBSTITUICAO => $filtro->getSQLFiltroPreenchido(),	
		);	
		$filtro->sqlFiltrosASubstituir = $arraySubstituicao;
	
		if($filtro->cdAtrOrdenacao != null){
			$query .= " ORDER BY " . $filtro->cdAtrOrdenacao . " " . $filtro->cdOrdenacao;
		}
	
		$retorno = parent::consultarFiltroPorSubstituicao($filtro, $query);
	
		return $retorno;
	}
	
	function consultarPessoaPorContrato($filtro) {
		$atributosConsulta = vopessoa::getNmTabela () . "." . vopessoa::$nmAtrCd;
		$atributosConsulta .= "," . vopessoa::getNmTabela () . "." . vopessoa::$nmAtrNome;
		$atributosConsulta .= "," . vopessoa::getNmTabela () . "." . vopessoa::$nmAtrDoc;
		$atributosConsulta .= "," . vopessoa::getNmTabela () . "." . vopessoa::$nmAtrEmail;
		$atributosConsulta .= "," . vopessoa::getNmTabela () . "." . vopessoa::$nmAtrTel;
		$atributosConsulta .= "," . vopessoavinculo::getNmTabela () . "." . vopessoavinculo::$nmAtrCd;
		$atributosConsulta .= "," . vocontrato::getNmTabela () . "." . vocontrato::$nmAtrSqContrato;
		
		// $atributoVinculo = "(SELECT )"
		
		$querySelect = "SELECT DISTINCT " . $atributosConsulta;
		
		$queryFrom = "\n FROM " . vopessoa::getNmTabela ();
		$queryFrom .= "\n INNER JOIN " . vopessoavinculo::getNmTabela ();
		$queryFrom .= "\n ON " . vopessoa::getNmTabela () . "." . vopessoa::$nmAtrCd . "=" . vopessoavinculo::getNmTabela () . "." . vopessoavinculo::$nmAtrCdPessoa;
		$queryFrom .= "\n INNER JOIN " . vocontrato::getNmTabela ();
		$queryFrom .= "\n ON ";
		$queryFrom .= vopessoa::getNmTabela () . "." . vopessoa::$nmAtrCd . "=" . vocontrato::getNmTabela () . "." . vocontrato::$nmAtrCdPessoaContratada;
		
		return $this->consultarFiltro ( $filtro, $querySelect, $queryFrom, false );
	}
	public function consultarPessoaPorGestor($cdGestor) {
		$vo = new vopessoa ();
		$nmTabela = $vo->getNmTabelaEntidade ( false );
		$query = "SELECT * FROM " . $nmTabela;
		
		if ($cdGestor != null)
			$query .= " WHERE " . vogestor::$nmAtrCd . "=" . $cdGestor;
			
			// echo $query;
		return $this->consultarEntidade ( $query, false );
	}
	public function consultarGestorPorParam($cdGestor) {
		$vo = new vogestor ();
		$nmTabela = $vo->getNmTabelaEntidade ( false );
		$query = "SELECT * FROM " . $nmTabela;
		
		if ($cdGestor != null)
			$query .= " WHERE " . vogestor::$nmAtrDescricao . " LIKE '%" . $cdGestor . "%'";
			
			// echo $query;
		return $this->consultarEntidade ( $query, false );
	}
		
	
	/**
	 * 
	 * @param vopessoa $vopessoa
	 * @param boolean $isAlteracao
	 */
	function validar($vopessoa, $isAlteracao = false){	
		//$vopessoa = new vopessoa();
		$numDoc = documentoPessoa::getNumeroDocSemMascara($vopessoa->doc);		
		$isDocValido = isAtributoValido($vopessoa->doc);
		$incaracteristicas = $vopessoa->inCaracteristicas;
		$isAssinanteSeiINTERNO = existeItemNoArrayOuString(dominioPessoaCaracteristicas::$CD_FORNECEDOR_INTERNO, $incaracteristicas);
		$isAssinanteSeiExterno = isAtributoValido($vopessoa->emailSEI);
		if($isAssinanteSeiINTERNO && $isAssinanteSeiExterno){
		    throw new excecaoAtributoInvalido("Se o fornecedor assina INTERNAMENTE pelo SEI, o campo de email 'SEI' não deve ser preenchido!");
		}
		
		if(!$isDocValido){
			if(isAtributoValido($vopessoa->email)){
				//validar por email
				$retorno = consultarPessoaDocumentoEmail(null, $vopessoa->email, null, false);
				if(!$isAlteracao && !isColecaoVazia($retorno)){
					throw new excecaoGenerica("Já existe(m) registro(s) com o mesmo email '".$vopessoa->email."' cadastrado. Regularize-os.");
				}
			}
		}else{
			$retorno = consultarPessoaDocumento($numDoc, null, false);		
			if(!isColecaoVazia($retorno)){
				if(sizeof($retorno) > 1){
					throw new excecaoGenerica("Existem mais de 1 registro com o mesmo documento $numdocformatado cadastrado. Regularize-os.");
				}
				
				$registro = $retorno[0];
				$vopessoaatual = new vopessoa();
				$vopessoaatual->getDadosBanco($registro);
				
				//levanta excecao quando eh inclusao ou quando eh alteracao e a pessoa alterada eh diferente da encontrada com o mesmo doc
				$levantarExcecao = false;			
				$levantarExcecao = !$isAlteracao || $vopessoaatual->cd != $vopessoa->cd;
				//echo "cdpessoaBANCO: " . $vopessoaatual->cd . " X cdpessoaTela: " . $vopessoa->cd;
				 
				if($levantarExcecao){
					$numdocformatado = documentoPessoa::getNumeroDocFormatado($vopessoa->doc);
					throw new excecaoGenerica("Já existe registro com o documento $numdocformatado cadastrado.");
				}
			}
		}
		
		//$vopessoa = new vopessoa();
		$cdVinculo = $vopessoa->cdVinculo;
		$isGestor = $cdVinculo == dominioVinculoPessoa::$CD_VINCULO_SERVIDOR; 
		$isContratado = $cdVinculo == dominioVinculoPessoa::$CD_VINCULO_CONTRATADO;
		if($isGestor && !isAtributoValido($vopessoa->email)){
			if($levantarExcecao){
				throw new excecaoAtributoObrigatorio("Informe o email do '".dominioVinculoPessoa::$DS_VINCULO_RESPONSAVEL ."'.");
			}
		}elseif ($isContratado){
			$dsVinculo = dominioVinculoPessoa::$DS_VINCULO_CONTRATADO;
			if(!$isDocValido){
				throw new excecaoAtributoObrigatorio("Informe o documento do '$dsVinculo'.");
			}
		}
		
		
		$temRestricao = existeItemNoArrayOuString(dominioPessoaCaracteristicas::$CD_RESTRICAO_CONTRATO, $vopessoa->inCaracteristicas);
		if($temRestricao){
			$obs = $vopessoa->obs;
			$obs = strtoupper(str_replace(" ", "", $obs));
			$existeSEIinformado = existeStr1NaStr2(strtoupper("SEI"), $obs);
			
			if(!$existeSEIinformado){				
				$msgcomplementar = "Informe o número do SEI que indicou a restrição no campo 'observações'.";				
				throw new excecaoGenerica($msgcomplementar."|" . $vopessoa->toString() . ".");
			}			
		}		
	}
	
	// o incluir eh implementado para nao usar da voentidade
	// por ser mais complexo
	function incluir($vopessoa) {
		$this->validar($vopessoa);
		// Start transaction
		$this->cDb->retiraAutoCommit ();
		try {
			$vopessoa = $this->incluirPessoa ( $vopessoa );
			// echo "<br>incluiu pessoa:" . var_dump($vopessoa);
			$this->incluirPessoaVinculo ( $vopessoa );
			$this->incluirPessoaGestor ( $vopessoa );
			
			// End transaction
			$this->cDb->commit ();
		} catch ( Exception $e ) {
			$this->cDb->rollback ();
			throw new Exception ( $e->getMessage () );
		}
		
		return $vopessoa;
	}
	function incluirPessoaVinculo($vopessoa) {
		/*$vopvinculo = new vopessoavinculo ();
		$vopvinculo->cd = $vopessoa->cdVinculo;
		$vopvinculo->cdPessoa = $vopessoa->cd;
		$vopvinculo->inAtribuicaoPAAP = $vopessoa->inAtribuicaoPAAP;
		$vopvinculo->inAtribuicaoPregoeiro = $vopessoa->inAtribuicaoPregoeiro;
		$vopvinculo->cdPessoaRepresentante = $vopessoa->cdPessoaRepresentante;*/
		
		$vopvinculo = $vopessoa->getVOPessoaVinculo();
		
		$dbpvinculo = new dbpessoavinculo ();
		$dbpvinculo->cDb = $this->cDb;
		$dbpvinculo->incluir ( $vopvinculo );
		// echo "<br>incluiu pessoa vinculo:" . var_dump($vopvinculo);
	}
	function excluirPessoaVinculo($vopessoa) {
		$vo = new vopessoavinculo ();
		$nmTabela = $vo->getNmTabelaEntidade ( false );
		$query = "DELETE FROM " . $nmTabela;
		$query .= "\n WHERE " . vopessoavinculo::$nmAtrCdPessoa . " = " . $vopessoa->cd;
		
		// echo $query;
		return $this->atualizarEntidade ( $query );
	}
	function incluirPessoaGestor($vopessoa) {
		$cdGestor = $vopessoa->cdGestor;
		if ($cdGestor != null) {
			$vopgestor = new vopessoagestor ();
			$vopgestor->cdGestor = $cdGestor;
			$vopgestor->cdPessoa = $vopessoa->cd;
			$dbpgestor = new dbpessoagestor ();
			$dbpgestor->cDb = $this->cDb;
			$dbpgestor->incluir ( $vopgestor );
		}
	}
	function excluirPessoaGestor($vopessoa) {
		$vo = new vopessoagestor ();
		$nmTabela = $vo->getNmTabelaEntidade ( false );
		$query = "DELETE FROM " . $nmTabela;
		$query .= "\n WHERE " . vopessoagestor::$nmAtrCdPessoa . " = " . $vopessoa->cd;
		// echo $query;
		return $this->atualizarEntidade ( $query );
	}
	function incluirPessoa($vopessoa) {
		$vopessoa->cd = $this->getProximoSequencial ( vopessoa::$nmAtrCd, $vopessoa );
		
		$arrayAtribRemover = array (
				vopessoa::$nmAtrDhInclusao,
				vopessoa::$nmAtrDhUltAlteracao 
		);
		
		$query = $this->incluirQuery ( $vopessoa, $arrayAtribRemover );
		$retorno = $this->cDb->atualizar ( $query );
		
		return $vopessoa;
	}
	
	// o alterar eh implementado para nao usar da voentidade
	// por ser mais complexo
	function alterar($vopessoa) {
		/*echo $vopessoa->cdPessoaRepresentante;
		throw new excecaoGenerica("teste");*/
		
		$this->validar($vopessoa, true);
		// Start transaction
		$this->cDb->retiraAutoCommit ();
		try {
			$this->excluirPessoaVinculo ( $vopessoa );
			$this->incluirPessoaVinculo ( $vopessoa );
			
			$this->excluirPessoaGestor ( $vopessoa );
			$this->incluirPessoaGestor ( $vopessoa );
			
			$vopessoa = parent::alterar ( $vopessoa );
			
			// End transaction
			$this->cDb->commit ();
		} catch ( Exception $e ) {
			$this->cDb->rollback ();
			throw new Exception ( $e->getMessage () );
		}
		
		return $vopessoa;
	}
	
	// o excluir eh implementado para nao usar da voentidade
	// por ser mais complexo
	function excluir($vopessoa) {
		// Start transaction
		$this->cDb->retiraAutoCommit ();
		try {
			$permiteExcluirPrincipal = $this->permiteExclusaoPrincipal($vopessoa);
			if($permiteExcluirPrincipal){
				//echo "excluiu";
				$this->excluirPessoaVinculo ( $vopessoa );
				$this->excluirPessoaGestor ( $vopessoa );			
			}
			
			$vopessoa = parent::excluir ( $vopessoa );
			// End transaction
			$this->cDb->commit ();
		} catch ( Exception $e ) {
			$this->cDb->rollback ();
			throw new Exception ( $e->getMessage () );
		}
		
		return $vopessoa;
	}
	function getSQLValuesInsert($vopessoa) {
		$retorno = "";
		// $retorno.= $this-> getProximoSequencial(vopessoa::$nmAtrCd, $vopessoa) . ",";
		$retorno .= $this->getVarComoNumero ( $vopessoa->cd ) . ",";
		$retorno .= $this->getVarComoNumero ( $vopessoa->id ) . ",";
		$retorno .= $this->getVarComoString ( $vopessoa->nome ) . ",";
		$retorno .= $this->getVarComoString ( $vopessoa->doc ) . ",";
		$retorno .= $this->getVarComoString ( $vopessoa->tel ) . ",";
		$retorno .= $this->getVarComoString ( $vopessoa->email ) . ",";
		$retorno .= $this->getVarComoString ( $vopessoa->emailSEI ) . ",";		
		$retorno .= $this->getVarComoString ( $vopessoa->endereco ) . ",";
		$retorno .= $this->getVarComoString ( $vopessoa->obs ) . ",";
		$retorno .= $this->getVarComoString ( $vopessoa->inCaracteristicas) . ",";
		$retorno .= $this->getVarComoString ( $vopessoa->inPAT );
		
		$retorno .= $vopessoa->getSQLValuesInsertEntidade ();
		
		return $retorno;
	}
	function getSQLValuesUpdate($vo) {
		$retorno = "";
		$sqlConector = "";
		
		if ($vo->id != null) {
			$retorno .= $sqlConector . vopessoa::$nmAtrIdUser . " = " . $this->getVarComoNumero ( $vo->id );
			$sqlConector = ",";
		}
		
		if ($vo->nome != null) {
			$retorno .= $sqlConector . vopessoa::$nmAtrNome . " = " . $this->getVarComoString ( $vo->nome );
			$sqlConector = ",";
		}
		
		if ($vo->doc != null) {
			$retorno .= $sqlConector . vopessoa::$nmAtrDoc . " = " . $this->getVarComoString ( $vo->doc );
			$sqlConector = ",";
		}
		
		if ($vo->email != null) {
			$retorno .= $sqlConector . vopessoa::$nmAtrEmail . " = " . $this->getVarComoString ( $vo->email );
			$sqlConector = ",";
		}
		
		if ($vo->tel != null) {
			$retorno .= $sqlConector . vopessoa::$nmAtrTel . " = " . $this->getVarComoString ( $vo->tel );
			$sqlConector = ",";
		}
		
		if ($vo->endereco != null) {
			$retorno .= $sqlConector . vopessoa::$nmAtrEndereco . " = " . $this->getVarComoString ( $vo->endereco );
			$sqlConector = ",";
		}
		
		if ($vo->inPAT != null) {
			$retorno .= $sqlConector . vopessoa::$nmAtrInPAT . " = " . $this->getVarComoString ( $vo->inPAT );
			$sqlConector = ",";
		}
		
		$retorno .= $sqlConector . vopessoa::$nmAtrObservacao . " = " . $this->getVarComoString ( $vo->obs );
		$sqlConector = ",";
		
		
		$retorno .= $sqlConector . vopessoa::$nmAtrInCaracteristicas . " = " . $this->getVarComoString ( $vo->inCaracteristicas );
		$sqlConector = ",";
		
		$retorno .= $sqlConector . vopessoa::$nmAtrEmailSEI . " = " . $this->getVarComoString ( $vo->emailSEI );
		$sqlConector = ",";
		
		$retorno = $retorno . $sqlConector . $vo->getSQLValuesUpdate ();
		
		return $retorno;
	}
	
	/**
	 * FUNCOES DE IMPORTACAO EXCLUSIVA
	 */
	function importar($linha) {
		$vo = new vopessoa ();
		
		$atributosInsert = $vo->getTodosAtributos ();
		$arrayAtribRemover = array (
				vopessoa::$nmAtrCd,
				vopessoa::$nmAtrDhInclusao,
				vopessoa::$nmAtrDhUltAlteracao,
				vopessoa::$nmAtrCdUsuarioInclusao,
				vopessoa::$nmAtrCdUsuarioUltAlteracao 
		);
		// var_dump($arrayAtribRemover);
		$atributosInsert = removeColecaoAtributos ( $atributosInsert, $arrayAtribRemover );
		$atributosInsert = getColecaoEntreSeparador ( $atributosInsert, "," );
		
		$query = " INSERT INTO " . $vo->getNmTabela () . " \n";
		$query .= " (";
		$query .= $atributosInsert;
		$query .= ") ";
		
		$query .= " \nVALUES(";
		$query .= $this->getAtributosInsertImportacaoPlanilha ( $linha );
		$query .= ")";
		
		// echo $query;
		$retorno = $this->cDb->atualizarImportacao ( $query );
		return $retorno;
	}
	function getAtributosInsertImportacaoPlanilha($linha) {
		$nome = $linha ["B"];
		$tel = $linha ["D"];
		$email = $linha ["E"];
		$doc = null;
		$id = null;
		$endereco = null;
		
		// CUIDADO COM A ORDEM
		// DEVE ESTAR IGUAL A getAtributosFilho()
		$retorno = "";
		// $retorno.= $this-> getVarComoNumero($cd) . ",";
		$retorno .= $this->getVarComoNumero ( $id ) . ",";
		$retorno .= $this->getVarComoString ( $nome ) . ",";
		$retorno .= $this->getVarComoString ( $doc ) . ",";
		$retorno .= $this->getVarComoString ( $tel ) . ",";
		$retorno .= $this->getVarComoString ( $email ) . ",";
		$retorno .= $this->getVarComoString ( $endereco );
		
		return $retorno;
	}
}
?>