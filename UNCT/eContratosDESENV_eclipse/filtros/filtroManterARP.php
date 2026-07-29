<?php
include_once (caminho_util . "bibliotecaSQL.php");
include_once (caminho_lib . "filtroManter.php");

class filtroManterARP extends filtroManter {

	public $nmFiltro = "filtroManterARP";
			
	var $voARP;
	var $nmContratada;
	
	function getFiltroFormulario() {
		$this->voARP = new voARP();
		$this->voARP->getDadosFormulario();
		
		$this->nmContratada = @$_POST[vopessoa::$nmAtrNome];
	}
	
	function getFiltroConsultaSQL($comAtributoOrdenacao = null) {
		$filtro = "";
		$conector = "";
		
		$nmTabela = voARP::getNmTabelaStatic ( $this->isHistorico () );
		$nmTabelaPL = voProcLicitatorio::getNmTabelaStatic (false);
		$nmTabelaDemanda = voDemanda::getNmTabelaStatic (false);
		
		// seta os filtros obrigatorios
		if ($this->isSetaValorDefault ()) {
			// anoDefault foi definido como constante na index.php
			// echo "setou o ano defaul";
			;
		}
		
		$voarp = $this->voARP;
								
		if (isAtributoValido($voarp->ano)) {				
			$filtro = $filtro . $conector . $nmTabela . "." . voARP::$nmAtrAno . " = " . $voarp->ano;				
			$conector = "\n AND ";
		}
		
		if (isAtributoValido($voarp->cd)) {
			$filtro = $filtro . $conector . $nmTabela . "." . voARP::$nmAtrCd. " = " . $voarp->cd;
			$conector = "\n AND ";
		}
		
		$dtAssinatura = $voarp->dtAssinatura;
		if (isAtributoValido($dtAssinatura)) {
			$campodados = getSQLComparacaoSeCampoNULO($dtAssinatura);
			if(!isAtributoValido($campodados)){
				$campodados = " = " . getVarComoData($dtAssinatura);
			}		
					
			$filtro = $filtro . $conector . "$nmTabela." . voARP::$nmAtrDtAssinatura . $campodados;
			$conector = "\n AND ";
		}
		
		$dtPublicacao = $voarp->dtPublicacao;
		if (isAtributoValido($dtPublicacao)) {
			$campodados = getSQLComparacaoSeCampoNULO($dtPublicacao);
			if(!isAtributoValido($campodados)){
				$campodados = " = " . getVarComoData($dtPublicacao);
			}
				
			$filtro = $filtro . $conector . "$nmTabela." . voARP::$nmAtrDtPublicacao . $campodados;
			$conector = "\n AND ";
		}		
		
		if (isAtributoValido($voarp->vopl->ano)) {
			$filtro = $filtro . $conector . $nmTabela . "." . voProcLicitatorio::$nmAtrAno . " = " . $voarp->vopl->ano;
			$conector = "\n AND ";
		}
		
		if (isAtributoValido($voarp->vopl->cd)) {
			$filtro = $filtro . $conector . $nmTabela . "." . voProcLicitatorio::$nmAtrCd . " = " . $voarp->vopl->cd;
			$conector = "\n AND ";
		}
		
		if (isAtributoValido($voarp->vopl->cdModalidade)) {
			$filtro = $filtro . $conector . $nmTabela . "." . voProcLicitatorio::$nmAtrCdModalidade . " = " . getVarComoString($voarp->vopl->cdModalidade);
			$conector = "\n AND ";
		}
		
		if (isAtributoValido($voarp->vodemanda->ano)) {
			$filtro = $filtro . $conector . $nmTabelaDemanda . "." . voDemanda::$nmAtrAno . " = " . $voarp->vodemanda->ano;
			$conector = "\n AND ";
		}
		
		if (isAtributoValido($voarp->vodemanda->cd)) {
			$filtro = $filtro . $conector . $nmTabelaDemanda . "." . voDemanda::$nmAtrCd . " = " . $voarp->vodemanda->cd;
			$conector = "\n AND ";
		}
		
		if (isAtributoValido($voarp->vodemanda->tipo)) {
			$filtro = $filtro . $conector . $nmTabelaDemanda . "." . voDemanda::$nmAtrTipo . " = " . $voarp->vodemanda->tipo;
			$conector = "\n AND ";
		}
		
		$vodemanda = $voarp->vodemanda;
		if ($vodemanda->situacao != null
				&& (!is_array($vodemanda->situacao) || (is_array($vodemanda->situacao) && !$this->isAtributoArrayVazio($vodemanda->situacao)))) {
		
					$comparar = " = '" . $vodemanda->situacao . "'";
					$colecaoAComparar = $vodemanda->situacao;
						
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
		
		$cdRespGEAC = $vodemanda->cdPessoaRespUNCT;
		if(isAtributoValido($cdRespGEAC)){
			$comparacao = " IS NOT NULL ";
			if(constantes::$CD_OPCAO_NENHUM == $cdRespGEAC){
				$comparacao = " IS NULL ";
			}
				
			$filtro = $filtro . $conector
			. $nmTabelaDemanda . "." .voDemanda::$nmAtrCdPessoaRespUNCT
			. " $comparacao "
			;
		
			$conector  = "\n AND ";
		}
		
		$SEI = $voarp->vodemanda->prt;
		if($SEI != null){
			$nmTabelaDemanda = voDemanda::getNmTabela();
			$nmTabelaTramitacao = voDemandaTramitacao::getNmTabela();
			$sqlFiltroPRTPrincipal = "$nmTabelaDemanda." . voDemanda::$nmAtrProtocolo . " LIKE '%"
					. voDemandaTramitacao::getNumeroPRTSemMascara($SEI,false)
					. "%'";
						
					$filtro = $filtro . $conector
					. "($sqlFiltroPRTPrincipal OR EXISTS (SELECT 'X' FROM " . $nmTabelaTramitacao
					. " WHERE "
							. $nmTabelaDemanda . "." . voDemanda::$nmAtrAno . "=" . $nmTabelaTramitacao. "." . voDemandaTramitacao::$nmAtrAno
							. " AND " . $nmTabelaDemanda . "." . voDemanda::$nmAtrCd . "=" . $nmTabelaTramitacao. "." . voDemandaTramitacao::$nmAtrCd
							. " AND " . $nmTabelaTramitacao. "." . voDemandaTramitacao::$nmAtrProtocolo
							. " LIKE '%"
									. voDemandaTramitacao::getNumeroPRTSemMascara($SEI,false)
									. "%'))\n";
		
									$conector  = "\n AND ";
		}
		
		$inCaracteristicas = $this->voARP->inCaracteristicas;
		if (isAtributoValido($inCaracteristicas)) {
			//echo "entrou1";
			$inOrAnd = "OR";
			$strFiltroCarac = getSQLBuscarStringCampoSeparador($inCaracteristicas, voARP::$nmAtrInCaracteristicas, $inOrAnd);
			//echo $strFiltroTpDemanda;
			$filtro = $filtro . $conector . $strFiltroCarac;
			$conector  = "\n AND ";
		}		
		
		if (isAtributoValido($voarp->cdOrgaoGestor)) {
			$filtro = $filtro . $conector . $nmTabela . "." . voARP::$nmAtrCdOrgaoGestor . " = " . $voarp->cdOrgaoGestor;
			$conector = "\n AND ";
		}
		
		$descricaogestor = $voarp->voorgaogestor->descricao;
		if (isAtributoValido($descricaogestor)) {		    
			$filtrotemp = vogestor::$nmAtrDescricao . " LIKE '%$descricaogestor%'";
			$filtrotemp .= " OR " . vogestor::$nmAtrSigla . " LIKE '%$descricaogestor%'";
			$filtrotemp = "($filtrotemp)";
			$filtro = $filtro . $conector . $filtrotemp;
			$conector = "\n AND ";
		}
		
		if($this->nmContratada != null){
			$filtro = $filtro . $conector . vopessoa::$nmAtrNome 
			. " LIKE '%"
					. $this->nmContratada
					. "%'"
					;
			$conector  = "\n AND ";
		
		}
		
		if(isAtributoValido($this->voARP->cdDocPessoaContratada)){
			$filtro = $filtro . $conector
			. "$nmTabela." .voARP::$nmAtrCdDocPessoaContratada
			. " = '"
					. documentoPessoa::getNumeroDocSemMascara($this->voARP->cdDocPessoaContratada)
					. "'"
							;
							$conector  = "\n AND ";
		
		}		
		
		// finaliza o filtro		
		$filtro = parent::getFiltroSQLCompleto($filtro, new voARP(), $comAtributoOrdenacao);
		
		return $filtro;
	}
	
	function getAtributosOrdenacao() {
		$varAtributos = array (
				voARP::$nmAtrCd=> "Cd.",
		);
		return $varAtributos;
	}
		
}

?>