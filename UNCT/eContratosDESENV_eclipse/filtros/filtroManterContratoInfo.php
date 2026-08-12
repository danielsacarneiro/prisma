<?php
include_once (caminho_util . "bibliotecaSQL.php");
include_once (caminho_lib . "filtroManter.php");
class filtroManterContratoInfo extends filtroManter {
	public $nmFiltro = "filtroManterContratoInfo";
	
	static $NmTabelaPessoaGestor = "NM_TAB_PESSOA_GESTOR";
	static $NmTabelaPessoaFiscal = "NM_TAB_PESSOA_FISCAL";
	
	static $ID_REQ_DtAlteracaoInicio = "ID_REQ_DtAlteracaoInicio";
	static $ID_REQ_DtAlteracaoFim = "ID_REQ_DtAlteracaoFim";
	
	static $NmAtrInOR_AND = "NmAtrInOR_AND";
	static $ID_REQ_InFonteRecurso = "ID_REQ_InFonteRecurso";
	static $ID_REQ_InNLC = "ID_REQ_InNLC";
	static $ID_REQ_InGestor= "ID_REQ_InGestor";
	static $ID_REQ_InFiscal = "ID_REQ_InFiscal";
	
	static $ID_REQ_InTemARP = "ID_REQ_InTemARP";
	
	static $ID_REQ_EmailGestor= "ID_REQ_EmailGestor";
	static $ID_REQ_EmailFiscal = "ID_REQ_EmailFiscal";
	
	static $ID_REQ_NmFiscal = "ID_REQ_NmFiscal";
	static $ID_REQ_DsOrgaoFiscal = "ID_REQ_DsOrgaoFiscal";
	static $NmColAutorizacao = "NmColAutorizacao";
	
	static $NmColDsOrgaoInterveniente = "NmColDsOrgaoInterveniente";
	static $NmColDsOrgaoARP = "NmColDsOrgaoARP";
	
	static $NmColDsOrgaoFiscal = "NmColDsOrgaoFiscal";
	static $NmColDsOrgaoGestor = "NmColDsOrgaoGestor";
	static $NmColEmailGestor= "NmColEmailGestor";
	static $NmColDocGestor= "NmColDocGestor";
	static $NmColEmailFiscal = "NmColEmailFiscal";
	static $NmColDocFiscal = "NmColDocFiscal";	
	static $NmColNomeGestor= "NmColNomeGestor";
	static $NmColNomeFiscal = "NmColNomeFiscal";
	
	static $NmColDtVigenciaFinalContratoSubstituido = "NmColDtVigenciaFinalContratoSubstituido";
	
	var $inFonteRecurso = "";
	var $cdContrato = "";
	var $anoContrato = "";
	var $tipoContrato = "";
	var $tipoContratoExceto = "";
	var $nmContratada = "";
	var $docContratada = "";

	var $InOR_AND;	
	var $cdAutorizacao = "";
	var $inSeraProrrogado = "";
	var $inTemGarantia = "";
	var $tpGarantia = "";	
	
	var $cdClassificacao = "";
	var $inEstudoTecnico = "";
	var $inMaoDeObra = "";
	var $inGestor = "";
	var $inFiscal = "";
	var $email = "";
	var $emailGestor = "";
	var $emailFiscal = "";
	var $gestor = "";
	var $orgaoGestor = "";
	var $cdOrgaoGestorPai = "";
		
	var $fiscal = "";
	var $orgaoFiscal = "";
	
	var $objeto = "";
	var $obs = "";
	
	var $inPrazoProrrogacao = "";
	var $inCaracteristicasCtInfo = "";
	var $inCaracteristicasARP = "";
	var $dtAlteracaoInicio = "";
	var $dtAlteracaoFim = "";
	
	var $anoARP = "";
	var $cdARP = "";
	var $cdARPOrgao = "";
	var $inCheckNenhumARP = "";
	var $inTemARP = "";
	
	var $voproclic = "";
	var $vocontrato = "";
	var $vocontratoinfo = "";
	var $inNLC;
		
	// ...............................................................
	function getFiltroFormulario() {
		$voproclic = new voProcLicitatorio();
		$voproclic->getDadosFormulario();
		$this->voproclic = $voproclic;
		
		$vocontratoinfo = new voContratoInfo();
		$vocontratoinfo->getDadosFormulario();
		$this->vocontratoinfo = $vocontratoinfo;
		
		$this->cdContrato = @$_POST [voContratoInfo::$nmAtrCdContrato];
		$this->anoContrato = @$_POST [voContratoInfo::$nmAtrAnoContrato];
		$this->tipoContrato = @$_POST [voContratoInfo::$nmAtrTipoContrato];
		
		$this->nmContratada = @$_POST [vopessoa::$nmAtrNome];
		$this->docContratada = @$_POST [vopessoa::$nmAtrDoc];
		$this->cdAutorizacao = @$_POST [voContratoInfo::$nmAtrCdAutorizacaoContrato];
		
		$this->inSeraProrrogado = @$_POST [voContratoInfo::$nmAtrInSeraProrrogado];
		$this->inTemGarantia = @$_POST [voContratoInfo::$nmAtrInTemGarantia];
		$this->tpGarantia = @$_POST [voContratoInfo::$nmAtrTpGarantia];
		
		$this->cdClassificacao = @$_POST [voContratoInfo::$nmAtrCdClassificacao];
		$this->inEstudoTecnico = @$_POST [voContratoInfo::$nmAtrInEstudoTecnicoSAD];
		$this->inMaoDeObra = @$_POST [voContratoInfo::$nmAtrInMaoDeObra];
		$this->inGestor = @$_POST [STATIC::$ID_REQ_InGestor];
		$this->inFiscal = @$_POST [STATIC::$ID_REQ_InFiscal];
		$this->gestor = @$_POST [vocontrato::$nmAtrGestorContrato];
		$this->orgaoGestor = @$_POST [vogestor::$nmAtrDescricao];

		$this->fiscal = @$_POST [STATIC::$ID_REQ_NmFiscal];
		$this->orgaoFiscal = @$_POST [STATIC::$ID_REQ_DsOrgaoFiscal];
		
		$this->objeto = @$_POST [vocontrato::$nmAtrObjetoContrato];
		$this->obs = @$_POST [voContratoInfo::$nmAtrObs];
		$this->inPrazoProrrogacao = @$_POST [voContratoInfo::$nmAtrInPrazoProrrogacao];
		$this->inCaracteristicasCtInfo = @$_POST [voContratoInfo::$nmAtrInCaracteristicas];
		$this->inCaracteristicasARP = @$_POST [voARP::$nmAtrInCaracteristicas];
		$this->email = @$_POST [vopessoa::$nmAtrEmail];
		$this->emailGestor = @$_POST [static::$ID_REQ_EmailGestor];
		$this->emailFiscal = @$_POST [static::$ID_REQ_EmailFiscal];
		
		$this->anoARP = @$_POST [voARP::$nmAtrAno];
		$this->cdARP = @$_POST [voARP::$nmAtrCd];
		$this->cdARPOrgao = @$_POST [voARP::$nmAtrCdOrgaoGestor]; 
		$this->inCheckNenhumARP = @$_POST [select::getIDCheckExceto(voARP::$nmAtrCdOrgaoGestor)];
		$this->inTemARP = @$_POST [static::$ID_REQ_InTemARP];
		$this->dtAlteracaoInicio = @$_POST [static::$ID_REQ_DtAlteracaoInicio];
		$this->dtAlteracaoFim = @$_POST [static::$ID_REQ_DtAlteracaoFim];
		
		$this->inFonteRecurso = @$_POST [static::$ID_REQ_InFonteRecurso];
		
		$this->inNLC = @$_POST [filtroManterContratoInfo::$ID_REQ_InNLC];
		
		$this->InOR_AND = @$_POST[self::$NmAtrInOR_AND];
		if($this->InOR_AND == null){
			$this->InOR_AND = constantes::$CD_OPCAO_OR;
		}		
		
		if ($this->cdOrdenacao == null) {
			$this->cdOrdenacao = constantes::$CD_ORDEM_DECRESCENTE;
		}
	}
	
	function getSqlAtributoCoalesceAutorizacao($nmTabelaContrato=null){
		if(!isAtributoValido($nmTabelaContrato)){
			$nmTabelaContrato = vocontrato::getNmTabelaStatic ( false ); 
		}
		return 	"COALESCE (" . voContratoInfo::getNmTabelaStatic ( $this->isHistorico ) . "." . voContratoInfo::$nmAtrCdAutorizacaoContrato
		. ",$nmTabelaContrato." . vocontrato::$nmAtrCdAutorizacaoContrato . ")";	
	}
	
	function getFiltroConsultaSQL($comAtributoOrdenacao = null) {
		if($this->vocontrato != null){
			$this->anoContrato = $this->vocontrato->anoContrato;
			$this->cdContrato = $this->vocontrato->cdContrato;
			$this->tipoContrato = $this->vocontrato->tipoContrato;
		}
		
		$filtro = "";
		$conector = "";
				
		$nmTabela = voContratoInfo::getNmTabelaStatic ( $this->isHistorico );
		$nmTabelaContrato = vocontrato::getNmTabelaStatic ( false );
		$nmTabelaPessoaContrato = vopessoa::getNmTabelaStatic ( false );
		$nmTabelaPL = voProcLicitatorio::getNmTabelaStatic ( false );
		
		/*$filtro = $filtro . $conector . $nmTabelaContrato . "." . voContrato::$nmAtrAnoContrato . " = " . $this->anoContrato;		
		$conector = "\n AND ";*/
		
		if (isAtributoValido($this->dtAlteracaoInicio)) {
			$filtro = $filtro . $conector . "DATE($nmTabela." . voContratoInfo::$nmAtrDhUltAlteracao . ") >= " . getVarComoData($this->dtAlteracaoInicio);
			$conector = "\n AND ";
		}
		
		if (isAtributoValido($this->dtAlteracaoFim)) {
			$filtro = $filtro . $conector . "DATE($nmTabela." . voContratoInfo::$nmAtrDhUltAlteracao . ") <= " . getVarComoData($this->dtAlteracaoFim);
			$conector = "\n AND ";
		}
		
		if (isAtributoValido($this->voproclic->ano)) {
			$filtro = $filtro . $conector . $nmTabelaPL . "." . voProcLicitatorio::$nmAtrAno . " = " . $this->voproclic->ano;
			$conector = "\n AND ";
		}
		
		if (isAtributoValido($this->voproclic->cdCPL)) {
			$filtro = $filtro . $conector . $nmTabelaPL . "." . voProcLicitatorio::$nmAtrCdCPL . " = " . $this->voproclic->cdCPL;
			$conector = "\n AND ";
		}		
		
		if ($this->anoContrato != null) {			
			$filtro = $filtro . $conector . $nmTabela . "." . voContratoInfo::$nmAtrAnoContrato . " = " . $this->anoContrato;			
			$conector = "\n AND ";
		}
		
		if ($this->cdContrato != null) {
			
			$filtro = $filtro . $conector . $nmTabela . "." . voContratoInfo::$nmAtrCdContrato . " = " . $this->cdContrato;
			
			$conector = "\n AND ";
		}
		
		if ($this->tipoContrato != null) {
			
			$filtro = $filtro . $conector . $nmTabela . "." . voContratoInfo::$nmAtrTipoContrato . " = " . getVarComoString ( $this->tipoContrato );
			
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
		
		$nmtabgestor = static::$NmTabelaPessoaGestor;
		$nmtabfiscal = static::$NmTabelaPessoaFiscal;
		if (isAtributoValido($this->email)) {
			$email = $this->email;
			$strtemp = "($nmTabela." . voContratoInfo::$nmAtrEmailsAlternativosGestao . " LIKE '%$email%'";
			$strtemp .= " OR $nmtabgestor." . vopessoa::$nmAtrEmail . " LIKE '%$email%'";
			$strtemp .= " OR $nmtabgestor." . vopessoa::$nmAtrEmailSEI . " LIKE '%$email%'";
			$strtemp .= " OR $nmtabfiscal." . vopessoa::$nmAtrEmail . " LIKE '%$email%'";
			$strtemp .= " OR $nmtabfiscal." . vopessoa::$nmAtrEmailSEI . " LIKE '%$email%'";
			$strtemp .= ")";
			$filtro = $filtro . $conector . $strtemp;
			$conector = "\n AND ";
		}
		
		if (isAtributoValido($this->emailGestor)) {
			$email = $this->emailGestor;
			$strtemp = static::getSQLFiltroEmailGestorFiscal($email, $nmtabgestor);
			$filtro = $filtro . $conector . $strtemp;
			$conector = "\n AND ";
		}
		 
		if (isAtributoValido($this->emailFiscal)) {
			$email = $this->emailFiscal;
			$strtemp = static::getSQLFiltroEmailGestorFiscal($email, $nmtabfiscal);
			$filtro = $filtro . $conector . $strtemp;
			$conector = "\n AND ";
		}
		
		if (isAtributoValido($this->fiscal)) {
			$email = $this->fiscal;
			$filtro = $filtro . $conector . "$nmtabfiscal." . vopessoa::$nmAtrNome . " LIKE '%$email%'";
			$conector = "\n AND ";
		}
		
		if ($this->nmContratada != null) {
			$filtro = $filtro . $conector . $nmTabelaPessoaContrato . "." . vopessoa::$nmAtrNome . " LIKE '%" .  $this->nmContratada . "%'";
			$conector = "\n AND ";
		}
		
		if ($this->docContratada != null) {
			$filtro = $filtro . $conector . $nmTabelaPessoaContrato . "." . vopessoa::$nmAtrDoc . " = '" . documentoPessoa::getNumeroDocSemMascara ( $this->docContratada ) . "'";
			$conector = "\n AND ";
		}
				
		if (isAtributoValido($this->inSeraProrrogado)) {
		
			$filtro = $filtro . $conector . $nmTabela . "." . voContratoInfo::$nmAtrInSeraProrrogado . " = " . getVarComoString ( $this->inSeraProrrogado );
		
			$conector = "\n AND ";
		}
		
		if (isAtributoValido($this->inTemGarantia)) {
		
			$filtro = $filtro . $conector . $nmTabela . "." . voContratoInfo::$nmAtrInTemGarantia . " = " . getVarComoString ( $this->inTemGarantia );
		
			$conector = "\n AND ";
		}
		
		if ($this->tpGarantia != null) {
		
			$filtro = $filtro . $conector . $nmTabela . "." . voContratoInfo::$nmAtrTpGarantia . " = " . getVarComoNumero($this->tpGarantia);
		
			$conector = "\n AND ";
		}
		
		if ($this->inMaoDeObra != null) {
		
			$filtro = $filtro . $conector . $nmTabela . "." . voContratoInfo::$nmAtrInMaoDeObra . " = " . getVarComoString ( $this->inMaoDeObra );
		
			$conector = "\n AND ";
		}
		
		if (isAtributoValido($this->inGestor)) {
			$temp = $this->inGestor == constantes::$CD_SIM? " IS NOT NULL ": " IS NULL "; 
		
			$filtro = $filtro . $conector . $nmTabela . "." . voContratoInfo::$nmAtrCdPessoaGestor . $temp;
		
			$conector = "\n AND ";
		}
				
		if (isAtributoValido($this->inFiscal)) {
			$temp = $this->inFiscal == constantes::$CD_SIM? " IS NOT NULL ": " IS NULL ";
		
			$filtro = $filtro . $conector . $nmTabela . "." . voContratoInfo::$nmAtrCdPessoaFiscal . $temp;
		
			$conector = "\n AND ";
		}
		
		if ($this->cdClassificacao != null) {
		
			$filtro = $filtro . $conector . $nmTabela . "." . voContratoInfo::$nmAtrCdClassificacao . " = " . getVarComoNumero($this->cdClassificacao);
		
			$conector = "\n AND ";
		}
				
		if ($this->inEstudoTecnico != null) {
		
			$filtro = $filtro . $conector . $nmTabela . "." . voContratoInfo::$nmAtrInEstudoTecnicoSAD. " = " . getVarComoNumero($this->inEstudoTecnico);
		
			$conector = "\n AND ";
		}
		
		if($this->cdAutorizacao != null){
			$strComparacao = $this->getSqlAtributoCoalesceAutorizacao();
						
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
						//echo $strComparacao . voContratoInfo::getOperacaoFiltroCdAutorizacaoOR_AND($colecaoAutorizacao, $this->InOR_AND);
		
					}
						
					$conector  = "\n AND ";
		}
		
		if ($this->objeto != null) {
			$filtro = $filtro . $conector . $nmTabelaContrato . "." . vocontrato::$nmAtrObjetoContrato . " LIKE '%" . utf8_encode ( $this->objeto ) . "%'";
		
			$conector = "\n AND ";
		}
				
		if ($this->obs != null) {
			$filtro = $filtro . $conector . $nmTabela . "." . voContratoInfo::$nmAtrObs . " LIKE '%" . utf8_encode ( $this->obs ) . "%'";
		
			$conector = "\n AND ";
		}
		
		if ($this->inPrazoProrrogacao != null) {
			$filtro = $filtro . $conector . $nmTabela . "." . voContratoInfo::$nmAtrInPrazoProrrogacao . " = " . getVarComoNumero($this->inPrazoProrrogacao);		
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
			$filtro = $filtro . $conector . $nmTabela . "." . voContratoInfo::$nmAtrInPrazoProrrogacao . $comparar;
				
			//ECHO $filtro;
			$conector  = "\n AND ";
		}		
		
		$inCaracteristicas = $this->inCaracteristicasCtInfo;
		if (isAtributoValido($inCaracteristicas)) {
			//varDumpAdmin($inCaracteristicas);
			$inOrAnd = "OR";
			$strFiltroCarac = getSQLBuscarStringCampoSeparador($inCaracteristicas, voContratoInfo::$nmAtrInCaracteristicas, $inOrAnd, true, true);
			
			//getSQLBuscarStringCampoSeparador($colecaoValores, $nmAtributo, $operador = "OR", $trazerColunaNulaSeExceto = true, $trazerSeNuloOuNenhumSelecionado=false) {
			//echo $strFiltroCarac;
			$filtro = $filtro . $conector . $strFiltroCarac;
			$conector  = "\n AND ";
		}
		
		if (isAtributoValido($this->tpVigencia) && $this->tpVigencia != constantes::$CD_OPCAO_TODOS) {
			if ($this->tpVigencia == dominioTpVigencia::$CD_OPCAO_VIGENTES) {
		
				$dataVigenciaComparar = $this->dtVigencia;
				if($dataVigenciaComparar == null){
					$dataVigenciaComparar = dtHoje;
				}
		
				$arrayTuplaSemSq = vocontrato::getAtributosChaveLogica();
		
				$pArrayParam = array(
						$nmTabelaContrato,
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
				. filtroManterContrato::getSQLFiltroContratoDataFimVigenciaPermiteNulo("$nmTabelaContrato." . vocontrato::$nmAtrDtVigenciaFinalContrato,"$nmTabelaContrato." . vocontrato::$nmAtrTipoContrato)
				. ")";
		
				$filtro = $filtro . $conector . $filtroTempstr;
					
			} else if ($this->tpVigencia == dominioTpVigencia::$CD_OPCAO_NAO_VIGENTES) {
				$filtro = $filtro . $conector . getSQLDataNaoVigenteSqSimples ( $nmTabelaContrato, vocontrato::$nmAtrDtVigenciaInicialContrato, vocontrato::$nmAtrDtVigenciaFinalContrato );
			} else if ($this->tpVigencia == dominioTpVigencia::$CD_OPCAO_VIGENCIA_VALIDA) {
				$filtroTempstr = getSQLFiltroDataValidaNaoVazia ("$nmTabelaContrato." . vocontrato::$nmAtrDtVigenciaFinalContrato);
				$filtro = $filtro . $conector . $filtroTempstr;
			} else if ($this->tpVigencia == dominioTpVigencia::$CD_OPCAO_VIGENCIA_INVALIDA) {
				$filtro = $filtro . $conector . getSQLFiltroDataINValida ("$nmTabelaContrato." . vocontrato::$nmAtrDtVigenciaFinalContrato);
				$filtro .= " AND " . filtroManterContrato::getSQLFiltroContratoDataFimVigenciaNAOPermitida();
			} else {
				$filtro = $filtro . $conector . getSQLDataVigenciaFutura($nmTabelaContrato, vocontrato::$nmAtrDtVigenciaInicialContrato);
			}
		
			$conector = "\n AND ";
		}
		
		$this->formataCampoOrdenacao ( new voContratoInfo () );
		// finaliza o filtro
		$filtro = parent::getFiltroSQL ( $filtro, $comAtributoOrdenacao );
		
		//echo "Filtro:$filtro<br>";
		
		return $filtro;
	}
	
	static function getSQLFiltroEmailGestorFiscal($email, $nmtabgestor){
		/*$strtemp = "($nmtabgestor." . vopessoa::$nmAtrEmail . " LIKE '%$email%'";
		$strtemp .= " OR $nmtabgestor." . vopessoa::$nmAtrEmailSEI . " LIKE '%$email%'";
		$strtemp .= ")";*/
		
		$strtemp = "$nmtabgestor." . vopessoa::$nmAtrEmail . " LIKE '%$email%'";
		$strtemp .= " OR " . voContratoInfo::$nmAtrEmailsAlternativosGestao . " LIKE '%$email%'";
		
		$strtemp = "($strtemp)";
		
		return $strtemp;
	}
	
	function getAtributoOrdenacaoDefault(){
	  $nmTabela = voContratoInfo::getNmTabelaStatic($this->isHistorico);
	  $retorno = $nmTabela . "." . voContratoInfo::$nmAtrAnoContrato . " " . $this->cdOrdenacao
	  . "," . $nmTabela . "." . voContratoInfo::$nmAtrTipoContrato . " " . $this->cdOrdenacao
	  . "," . $nmTabela . "." . voContratoInfo::$nmAtrCdContrato . " " . $this->cdOrdenacao;
	  
	  return $retorno;
	}
	 
	function getAtributosOrdenacao() {
		$nmTabela = voContratoInfo::getNmTabelaStatic($this->isHistorico);
		
		$varAtributos = array (
				voContratoInfo::$nmAtrAnoContrato => "Ano",
				voContratoInfo::$nmAtrCdContrato => "Número",
				voContratoInfo::$nmAtrTipoContrato => "Tipo",
				"$nmTabela." . voContratoInfo::$nmAtrDhUltAlteracao => "Data Alteração"
		);
		return $varAtributos;
	}
}

?>