<?php
include_once(caminho_util."bibliotecaSQL.php");
include_once(caminho_lib ."filtroManter.php");

class filtroConsultarDemandaUsuario extends filtroManter{

	public static $nmFiltro = "filtroConsultarDemandaUsuario";
	
	static $NmColNumTotalDemandas = "NmColNumTotalDemandas";
	static $NmColNumDias = "NmColNumDias";
	static $NmColNumDemandasSetor = "NmColNumDemandasSetor";
	static $NmColFatorTrabalho = "NmColFatorTrabalho";
	
	static $NmColInAtributoReajuste = "NmColInAtributoReajuste";	
	
	static $ID_REQ_AnoFiltro = "ID_REQ_AnoFiltro";	
	static $ID_REQ_DtInicial = "ID_REQ_DtInicial";
	static $ID_REQ_DtFinal = "ID_REQ_DtFinal";
	static $ID_REQ_MES = "ID_REQ_MES";
	 
	var $ano = "";
	var $anoFiltro = "";
	
	var $dtFinal = "";
	var $dtInicial = "";
	
	var $mesFiltro = "";
	var $situacao  = "";
	var $cdusuarios = "";
	var $cdSetorVinculo = "";
	var $vocontratoExcepto = "";
	var $vocontrato = "";
	var $vodemanda ="";
	var $inTrazerUsuSemDados = "";
	var $inCaracteristicasUsu = "";
	var $sqlDemandaAlternativo = "";
	var $isConsultaUsuarioDistribuicao = "";
	var $nmAtributoACompararPeriodoConsulta = "";
	
	var $vousuario;

	// ...............................................................
	function getFiltroFormulario() {
		$this->ano = @$_POST[voDemanda::$nmAtrAno];
		$this->situacao  = @$_POST[voDemanda::$nmAtrSituacao];
		$this->cdSetorVinculo  = @$_POST[voUsuarioInfo::$nmAtrCdSetorVinculo];
		$this->inCaracteristicasUsu = @$_POST[voUsuarioInfo::$nmAtrInCaracteristicas];
		
		$this->dtInicial = @$_POST[static::$ID_REQ_DtInicial];
		$this->dtFinal = @$_POST[static::$ID_REQ_DtFinal];
	}

	function getFiltroConsultaSQL($comAtributoOrdenacao = null) {

		$filtro = "";
		$conector  = "";

		$isHistorico = $this->isHistorico;
		$nmTabelaDemanda = voDemanda::getNmTabelaStatic ( false );
		$nmTabelaDemandaTram = voDemandaTramitacao::getNmTabelaStatic ( false );
		$nmTabelaDemandaContrato = voDemandaContrato::getNmTabela();
		$nmTabelaWPUsers = vousuario::getNmTabela();
		$nmTabelaUsuarioInfo = voUsuarioInfo::getNmTabela();

		//seta os filtros obrigatorios
		if($this->isSetaValorDefault()){
			//anoDefault foi definido como constante na index.php
			//echo "setou o ano defaul";
			;
		}

		$nmAtributoParametro = $this->nmAtributoACompararPeriodoConsulta;
		if(!isAtributoValido($nmAtributoParametro)){
			$nmAtributoParametro = "$nmTabelaDemandaTram." . voDemandaTramitacao::$nmAtrDhInclusao;
		}
		
		if(isAtributoValido($this->anoFiltro)){
			$filtro = $filtro . $conector
			. "YEAR($nmAtributoParametro) = " . getVarComoNumero($this->anoFiltro);		
			$conector  = "\n AND ";		
		}
		
		if(isAtributoValido($this->mesFiltro)){
			$filtro = $filtro . $conector
			. "MONTH($nmAtributoParametro) = " . getVarComoNumero($this->mesFiltro);
			$conector  = "\n AND ";
		}		
		
		if(isAtributoValido($this->ano)){
			$filtro = $filtro . $conector
			. "$nmTabelaDemanda." . voDemanda::$nmAtrAno
			. " = " . getVarComoNumero($this->ano);						
			$conector  = "\n AND ";
		}
		
		$cdEspecieContrato = null;
		if($this->vocontrato != null){
			$cdEspecieContrato = $this->vocontrato->cdEspecie;
		}		
		if(isAtributoValido($cdEspecieContrato)){
			$comparar = " = '$cdEspecieContrato'";
			$colecaoAComparar = $cdEspecieContrato;
				
			if (is_array($cdEspecieContrato)) {
				$comparar = " IN (" . getSQLStringFormatadaColecaoIN($colecaoAComparar, true) . ")";
			}
			
			$filtro = $filtro . $conector . "$nmTabelaDemandaContrato." . voDemandaContrato::$nmAtrCdEspecieContrato . $comparar;		
			$conector  = "\n AND ";
		
		}

		$cdEspecieContratoExcepto = null;
		if($this->vocontratoExcepto != null){
			$cdEspecieContratoExcepto = $this->vocontratoExcepto->cdEspecie;
		}		
		if(isAtributoValido($cdEspecieContratoExcepto)){
			$comparar = " <> '$cdEspecieContratoExcepto'";
			$colecaoAComparar = $cdEspecieContratoExcepto;
		
			if (is_array($cdEspecieContratoExcepto)) {
				$comparar = " NOT IN (" . getSQLStringFormatadaColecaoIN($colecaoAComparar, true) . ")";
			}
				
			$filtro = $filtro . $conector . "$nmTabelaDemandaContrato." . voDemandaContrato::$nmAtrCdEspecieContrato . $comparar;
			$conector  = "\n AND ";
		
		}
		
		if (!isAtributoValido($this->situacao) && $this->vodemanda != null){
			$this->situacao = $this->vodemanda->situacao;
		}
		
		if ($this->situacao != null
				&& (!is_array($this->situacao) || (is_array($this->situacao) && !$this->isAtributoArrayVazio($this->situacao)))) {
		
					$comparar = " = '" . $this->situacao . "'";
					$colecaoAComparar = $this->situacao;
		
					if(is_array($colecaoAComparar)){
						//acrescenta os itens que compoem o A FAZER
						if(in_array(dominioSituacaoDemanda::$CD_SITUACAO_DEMANDA_A_FAZER, $colecaoAComparar)){
							$colecaoAComparar = array_merge($colecaoAComparar, array_keys(dominioSituacaoDemanda::getColecaoAFazer()));
							$colecaoAComparar = removeElementoArray($colecaoAComparar, dominioSituacaoDemanda::$CD_SITUACAO_DEMANDA_A_FAZER);
						}
						$comparar = " IN (" . getSQLStringFormatadaColecaoIN($colecaoAComparar, true) . ")";
					}
		
					$filtro = $filtro . $conector . $nmTabelaDemanda . "." . voDemanda::$nmAtrSituacao . $comparar;
		
				$conector = "\n AND ";
		}
		
		$tpDemandaContrato = $this->vodemanda->tpDemandaContrato;
		//echooAdmin("tpdemandacontrato: $tpDemandaContrato");
		if ($tpDemandaContrato != null
				&& $tpDemandaContrato != ""
				&& !$this->isAtributoArrayVazio($tpDemandaContrato)) {
					//varDumpAdmin($tpDemandaContrato);
		
					$strFiltroTpDemanda = getSQLBuscarStringCampoSeparador($tpDemandaContrato, voDemanda::$nmAtrTpDemandaContrato, constantes::$CD_OPCAO_OR);
		
					//varDumpAdmin($tpDemandaContrato);
					$filtro = $filtro . $conector . $strFiltroTpDemanda;
					$conector  = "\n AND ";
		}		
		
		$dtinclusao = $this->vodemanda->dhInclusao;
		//echo "tpdemandacontrato: $tpDemandaContrato";
		if (isAtributoValido($dtinclusao)) {
			$dtinclusao = getVarComoData($dtinclusao);		
			//echo "teste".$strFiltroTpDemanda;
			$atrib = "$nmTabelaDemanda.".voDemanda::$nmAtrDhInclusao;
			if(getAtributoComoBooleano($this->isConsultaUsuarioDistribuicao)){
				$atrib = voDemanda::$nmAtrDhInclusao;
			}
			
			$filtro = $filtro . $conector . "DATE($atrib) >= $dtinclusao";
			$conector  = "\n AND ";
		}
		
		$dtReferencia = $this->vodemanda->dtReferencia;
		//echo "tpdemandacontrato: $tpDemandaContrato";
		if (isAtributoValido($dtReferencia)) {
		    $dtReferencia = getVarComoData($dtReferencia);
		    //echo "teste".$strFiltroTpDemanda;
		    $atrib = "$nmTabelaDemanda.".voDemanda::$nmAtrDtReferencia;
		    
		    $filtro = $filtro . $conector . "DATE($atrib) >= $dtReferencia";
		    $conector  = "\n AND ";
		}
		
		if (isAtributoValido($this->dtInicial)) {
		    $dtReferencia = getVarComoData($this->dtInicial);
		    //echo "teste".$strFiltroTpDemanda;
		    $atrib = "$nmTabelaDemanda.".voDemanda::$nmAtrDtReferencia;
		    
		    $filtro = $filtro . $conector . "DATE($atrib) >= $dtReferencia";
		    $conector  = "\n AND ";
		}
		
		if (isAtributoValido($this->dtFinal)) {
		    $dtReferencia = getVarComoData($this->dtFinal);
		    //echo "teste".$strFiltroTpDemanda;
		    $atrib = "$nmTabelaDemanda.".voDemanda::$nmAtrDtReferencia;
		    
		    $filtro = $filtro . $conector . "DATE($atrib) <= $dtReferencia";
		    $conector  = "\n AND ";
		}		
		
		$prioridade = $this->vodemanda->prioridade;
		if (isAtributoValido($prioridade)) {			
			$filtro = $filtro . $conector . "$nmTabelaDemanda.".voDemanda::$nmAtrPrioridade ."=" . getVarComoNumero($prioridade);
			$conector  = "\n AND ";
		}
		
		if ($this->vodemanda->tipo != null
				&& $this->vodemanda->tipo != ""
				&& !$this->isAtributoArrayVazio($this->vodemanda->tipo)) {
						
					$filtro = $filtro . $conector
					. $nmTabelaDemanda. "." .voDemanda::$nmAtrTipo;
						
					$tipoDem = $this->vodemanda->tipo;
						
					/*if($tipoDem == dominioTipoDemanda::$CD_TIPO_DEMANDA_CONTRATO){
						$tipoDem = array_keys(dominioTipoDemanda::getColecaoTipoDemandaContrato(false));
						}*/
						
					if(is_array($tipoDem)){
						$filtro .= 	" IN (" . getSQLStringFormatadaColecaoIN($tipoDem, false) . ") ";
		
					}else{
						$filtro .= 	" = " . $tipoDem;
					}
						
					$conector  = "\n AND ";
		}
						
		if (isAtributoValido($this->cdusuarios)) {		
					$comparar = " = " . $this->cdusuarios;
					$colecaoAComparar = $this->cdusuarios;
		
			if(is_array($colecaoAComparar)){
				$comparar = " IN (" . getSQLStringFormatadaColecaoIN($colecaoAComparar) . ")";
			}
		
			$filtro = $filtro . $conector . $nmTabelaWPUsers . "." . voUsuarioInfo::$nmAtrID . $comparar;		
			$conector = "\n AND ";
		}

		if (isAtributoValido($this->inTrazerUsuSemDados)) {
		
			$comparar = " = " . $this->cdusuarios;
			$colecaoAComparar = $this->cdusuarios;
		
			if(is_array($colecaoAComparar)){
				$comparar = " IN (" . getSQLStringFormatadaColecaoIN($colecaoAComparar) . ")";
			}
		
			$filtro = $filtro . $conector . $nmTabelaWPUsers . "." . voUsuarioInfo::$nmAtrID . $comparar;
			$conector = "\n AND ";
		}
		
		if (isAtributoValido($this->inDesativado)) {
		    $comparar = " = " . getVarComoString($this->inDesativado);
		    
		    $filtro = $filtro . $conector . "$nmTabelaUsuarioInfo." . voUsuarioInfo::$nmAtrInDesativado . $comparar;
		    $conector = "\n AND ";
		}
				
		if (isAtributoValido($this->cdSetorVinculo)) {		
			$comparar = " = " . $this->cdSetorVinculo;
			$colecaoAComparar = $this->cdSetorVinculo;			
		
			if(is_array($colecaoAComparar)){
				$comparar = " IN (" . getSQLStringFormatadaColecaoIN($colecaoAComparar) . ")";
			}
		
			$filtro = $filtro . $conector . voUsuarioInfo::$nmAtrCdSetorVinculo . $comparar;
			$conector = "\n AND ";
		}
		
		$inCaracteristicas = $this->inCaracteristicasUsu;
		if (isAtributoValido($inCaracteristicas)) {
			//echo "entrou1";
			$inOrAnd = "OR";
			$strFiltroCarac = getSQLBuscarStringCampoSeparador($inCaracteristicas, voUsuarioInfo::$nmAtrInCaracteristicas, $inOrAnd);
			//echo $strFiltroTpDemanda;
			$filtro = $filtro . $conector . $strFiltroCarac;
			$conector  = "\n AND ";
		}
		
		
		//$conector = "\n AND ";
		$filtro = $filtro . $conector . "$nmTabelaDemanda." . voDemanda::$nmAtrCdPessoaRespUNCT . " IS NOT NULL ";
		//remove a exibicao do chefe da unct
		if(!isUsuarioAdmin()){
			$filtro = $filtro . $conector . "$nmTabelaDemanda." . voDemanda::$nmAtrCdPessoaRespUNCT . " <> 1 ";
		}
		
		if(isAtributoValido($this->sqlDemandaAlternativo)){		
			$filtro = $filtro . $conector . $this->sqlDemandaAlternativo;			
		}
		
		$this->formataCampoOrdenacao(new voDemanda());
		//finaliza o filtro
		$filtro = parent::getFiltroSQL($filtro, $comAtributoOrdenacao);		
		
		//echo "Filtro:$filtro<br>";

		return $filtro;
	}
	
	function isSetorAtualSelecionado(){
		return false;
	}	
	
	function getFiltroAtributoSubstituicaoDemandaUsuMes($campoAcomparar){
		if(isAtributoValido($this->anoFiltro) || isAtributoValido($this->mesFiltro)){
			$sqlFiltroLicon .= " WHERE ";
			if(isAtributoValido($this->anoFiltro)){
				$sqlFiltroLicon .= "YEAR($campoAcomparar)=".$this->anoFiltro;
				$sqlconector = " AND";
			}
			if(isAtributoValido($this->mesFiltro)){
				$sqlFiltroLicon .= "$sqlconector MONTH($campoAcomparar)=".$this->mesFiltro;
			}
		}
		
		return $sqlFiltroLicon;
	}

}

?>