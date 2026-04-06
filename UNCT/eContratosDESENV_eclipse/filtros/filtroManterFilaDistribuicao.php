<?php
include_once (caminho_util . "bibliotecaSQL.php");
include_once (caminho_lib . "filtroManter.php");

class filtroManterFilaDistribuicao extends filtroManterUsuario {
	public $nmFiltro = "filtroManterFilaDistribuicao";
	
	static $NM_TABELA_FILA = "NM_TABELA_FILA";
	static $ID_REQ_INProximo = "ID_REQ_INProximo";
	static $ID_REQ_DtDistribuicaoInicial = "ID_REQ_DtDistribuicaoInicial";
	static $ID_REQ_DtDistribuicaoFinal = "ID_REQ_DtDistribuicaoFinal";
	
	var $dtDistribuicaoInicial;
	var $dtDistribuicaoFinal;
	
	var $inConsultaProximoFila = false;
	var $sqlFiltroLeftJoinProximoFila = "";
	
	function getAtributosOrdenacao() {
		$varAtributos = array (
				voFilaDistribuicao::$nmAtrDhUltDistribuicao=> "Dh.Distribuicao",
				voFilaDistribuicao::$nmAtrIdFila => "Fila",
				voFilaDistribuicao::$nmAtrTpFila => "Tp.Fila",
				voFilaDistribuicao::$nmAtrCdSetor => "Setor",
				voFilaDistribuicao::$nmAtrSq => "Sq.",				
				voFilaDistribuicao::$nmAtrIdUsuario => "Usuário",				
		);
		return $varAtributos;
	}	
	
	function getFiltroFormulario() {
		parent::getFiltroFormulario();
		$this->inConsultaProximoFila = @$_POST[static::$ID_REQ_INProximo];
		$this->dtDistribuicaoInicial = @$_POST[static::$ID_REQ_DtDistribuicaoInicial];
		$this->dtDistribuicaoFinal = @$_POST[static::$ID_REQ_DtDistribuicaoFinal];
	}
	
	function isConsultaProximoFila(){
		return getAtributoComoBooleano($this->inConsultaProximoFila);
	}
	
	function getFiltroConsultaSQL($comAtributoOrdenacao = null){
		$filtro = "";
		$conector  = "";
	
		$nmTabela = vousuario::getNmTabelaStatic($this->isHistorico());
		$nmTabelaUsuInfo = voUsuarioInfo::getNmTabela ();
		$nmTabelafila = STATIC::$NM_TABELA_FILA;
		//$nmTabelaComplementar = vousuario::getNmTabelaDadosComplementares();
		if($this->nmEntidadePrincipal != null){
			$nmTabela = $this->nmEntidadePrincipal;
		}
	
		//seta os filtros obrigatorios
		if($this->isSetaValorDefault()){
			//anoDefault foi definido como constante na index.php
			//echo "setou o ano defaul";
			;
		}
	
		$idusu = $this->id;
		if($idusu != null){
			if(!is_array($idusu)){
				$filtro = $filtro . $conector
				. $nmTabela. "." .vousuario::$nmAtrID
				. " = "
						. $idusu;
			}else{
				$filtro = $filtro . $conector
				. $nmTabela. "." .vousuario::$nmAtrID
				. " IN (" . getSQLStringFormatadaColecaoIN($idusu) . ")"
						;
	
			}
			$conector  = "\n AND ";
		}
	
		$idusuexcepto = $this->idusuexcepto;
		if(isAtributoValido($idusuexcepto)){
			if(!is_array($idusuexcepto)){
				$filtro = $filtro . $conector
				. $nmTabela. "." .vousuario::$nmAtrID
				. " <> "
						. $idusuexcepto;
			}else{
				$filtro = $filtro . $conector
				. $nmTabela. "." .vousuario::$nmAtrID
				. " NOT IN (" . getSQLStringFormatadaColecaoIN($idusuexcepto) . ")"
						;
	
			}
			$conector  = "\n AND ";
		}
	
		if($this->name != null){
			$filtro = $filtro . $conector
			. $nmTabela. "." .vousuario::$nmAtrName
			. " LIKE '%"
					. getStringSemAcento($this->name)
					. "%' ";
	
					$conector  = "\n AND ";
	
		}
	
		$cdSetorvinculo = $this->cdSetorVinculo;
		if(isAtributoValido($cdSetorvinculo)){
			$nmatributo = $nmTabelaUsuInfo . "." .voUsuarioInfo::$nmAtrCdSetorVinculo;
			if(is_numeric($cdSetorvinculo)){
				$filtroTemp = "$nmatributo=" . getVarComoNumero($cdSetorvinculo);
			}else{
				$filtroTemp = "$nmatributo=" . constantes::$CD_OPCAO_NENHUM_INTEIRO . " OR $nmatributo IS NULL";
				$filtroTemp = "($filtroTemp)";
			}
			$filtro = $filtro . $conector . $filtroTemp;
	
			$conector  = "\n AND ";
		}
	
		$cdSetor = $this->cdSetor;
		if($cdSetor != null){
			if(!is_array($cdSetor)){
				$filtroTemp = $nmTabelaUsuInfo . "." .voUsuarioInfo::$nmAtrSetor
				. " LIKE '%"
						. complementarCharAEsquerda($this->cdSetor, "0", 2)
						. "%'";
	
						$filtro = $filtro . $conector . $filtroTemp;
	
			}else{
				$conectorInterno = " OR ";
				foreach ($cdSetor as $item){
					$filtroTemp = $nmTabelaUsuInfo . "." .voUsuarioInfo::$nmAtrSetor
					. " LIKE '%"
							. complementarCharAEsquerda($item, "0", 2)
							. "%'";
	
							$sqlArraySetor .= $filtroTemp . $conectorInterno;
				}
	
				$sqlArraySetor = removerUltimaString($conectorInterno, $sqlArraySetor);
				$sqlArraySetor = "($sqlArraySetor)";
				$filtro = $filtro . $conector . $sqlArraySetor;
			}
			$conector  = "\n AND ";
		}
	
		if($this->inHabilitados != null){
			$nmTabelaWPUsersMeta = vousuarioMeta::getNmTabela ();
			$queryJoin .= "\n LEFT JOIN " . $nmTabelaWPUsersMeta;
			$queryJoin .= "\n ON ";
			$queryJoin .= $nmTabelaWPUsers . "." . vousuario::$nmAtrID . "=" . $nmTabelaUsuInfo . "." . voUsuarioInfo::$nmAtrID;
	
			$filtro = $filtro . $conector
			. " LIKE '%"
					. complementarCharAEsquerda($this->cdSetor, "0", 2)
					. "%'"
							;
	
							$conector  = "\n AND ";
	
		}
	
		if (isAtributoValido($this->dtDistribuicaoInicial)) {
			$filtro = $filtro . $conector . "DATE($nmTabelafila." .voFilaDistribuicao::$nmAtrDhUltDistribuicao . ") >= " . getVarComoData($this->dtDistribuicaoInicial);		
			$conector  = "\n AND ";
		}
		
		if (isAtributoValido($this->dtDistribuicaoFinal)) {
			$filtro = $filtro . $conector . "DATE($nmTabelafila." .voFilaDistribuicao::$nmAtrDhUltDistribuicao . ") <= " . getVarComoData($this->dtDistribuicaoFinal);
			$conector  = "\n AND ";
		}
		
		$inCarac = $this->inCaracteristicas;
		if (isAtributoValido($inCarac)
				&& !$this->isAtributoArrayVazio($inCarac)) {
					$strFiltro = getSQLBuscarStringCampoSeparador($inCarac, voUsuarioInfo::$nmAtrInCaracteristicas, "AND");
					//echo $strFiltroTpDemanda;
					$filtro = $filtro . $conector . $strFiltro;
					$conector  = "\n AND ";
				}
	
				$inDesativado = $this->inDesativado;
				//varDumpAdmin($inDesativado);
				if (isAtributoValido($inDesativado)) {
					//echo $strFiltroTpDemanda;
					$filtro = $filtro . $conector
					. $nmTabelaUsuInfo. "." .vousuario::$nmAtrInDesativado . "=" . getVarComoString($inDesativado);
	
					$conector  = "\n AND ";
				}
	
				if (isAtributoValido($this->vofila->sq)) {
					//$filtro = $filtro . $conector . $nmTabelafila . "." . voFilaDistribuicao::$nmAtrSq . " = " . $this->vofila->sq;					
					$filtro = $filtro .  $this->getSQLFiltroPorAtributoComOuSemFila("$nmTabelafila." . voFilaDistribuicao::$nmAtrSq, getVarComoString($this->vofila->sq), $conector);
					$conector = "\n AND ";
				}
		
				if (isAtributoValido($this->vofila->idUsu)) {
					//$filtro = $filtro . $conector . $nmTabelafila . "." . voFilaDistribuicao::$nmAtrIdUsuario . " = " . $this->vofila->idUsu;					
					$filtro = $filtro . $this->getSQLFiltroPorAtributoComOuSemFila("$nmTabelafila." . voFilaDistribuicao::$nmAtrIdUsuario, getVarComoString($this->vofila->idUsu), $conector);
					$conector = "\n AND ";
				}
	
				//so inclui no filtro do WHERE se nao for a consulta do proximo da fila
				//se nao for consulta do proximo resp, eh a consulta normal do filtro manter da tela
				//isto porque a consulta do proximo exige que os filtros relacionados a fila estejam no JOIN e nao no WHERE para retornar TODOS os pertencentes a lista, ainda que nao existam na fila especifica
				$isconsultaproximo = $this->isConsultaProximoFila();
				$filtroFila = $this->getSQLFiltroJoinFila($nmTabelafila, !$isconsultaproximo);
				if(isAtributoValido($filtroFila)){
					$filtro .= $conector . $filtroFila;
					$conector = "\n AND ";
				}
				
				 
				if($this->vofila != null){
				 $tpfila = $this->vofila->tpfila;
				 $idfila = $this->vofila->idfila;
				 
				 if (isAtributoValido($this->vofila->anoDemanda)) {
				     $filtro = $filtro .  $this->getSQLFiltroPorAtributoComOuSemFila("$nmTabelafila." . voDemanda::$nmAtrAno, getVarComoNumero($this->vofila->anoDemanda), $conector);
				     $conector = "\n AND ";
				 }
				 
				 if (isAtributoValido($this->vofila->cdDemanda)) {
				     $filtro = $filtro .  $this->getSQLFiltroPorAtributoComOuSemFila("$nmTabelafila." . voDemanda::$nmAtrCd, getVarComoNumero($this->vofila->cdDemanda), $conector);
				     $conector = "\n AND ";
				 }
				 
				 if($this->isConsultarHTML() && $isconsultaproximo && isAtributoValido($idfila) && isAtributoValido($tpfila)){
				 //$sqltpfila = dominioUsuarioCaracteristicas::getColecaoTipoUsuario($idfila);
				 //$filtro .= $conector . getSQLBuscarStringCampoSeparador($inCarac, dominioTpFila::getColunaRespPorTpFila($tpfila), "AND");				 
			 
				 	$filtrotemp = getSQLBuscarStringCampoSeparador(dominioTpFila::getCaracteristicaUsuPorTpFila($tpfila), voUsuarioInfo::$nmAtrInCaracteristicas, "AND");
				 	//varDumpAdmin("FUNFA");
				 	$filtro .= $conector . $filtrotemp;
				 	
				 $this->groupby = "$nmTabelaUsuInfo." . voUsuarioInfo::$nmAtrID;
				 $this->cdAtrOrdenacao = voFilaDistribuicao::$nmAtrDhUltDistribuicao;				 	
				 $this->cdOrdenacao = "ASC";
				 	
				 }
				 }
				
												
				//finaliza o filtro
				$filtro = parent::getFiltroSQL($filtro, $comAtributoOrdenacao);
	
				return $filtro;
	}
	
	/**
	 * artificio para gerar filtro tambem no join das tabelas, quando necessario
	 * @return string
	 */
	function getAtributosJoinFilaDistribuicao(){
		//tudo isso so pra setar o valor de $sqlFiltroLeftJoinProximoFila pra ser usado no join da consulta 
		$this->getFiltroConsultaSQL();
		$retorno = $this->sqlFiltroLeftJoinProximoFila;
		$retorno = trim($retorno);		
		$arrayexplode = explode(" ", $retorno);
		array_shift($arrayexplode);
		
		$retorno = implode(" ", $arrayexplode);
		//varDumpAdmin($retorno);
		return $retorno; 
	}
	
	/*function getSQLFiltroPorAtributoComOuSemFila($nmatributo, $vlAtributo, $conector=null){
		$isconsultaproximo = $this->isConsultaProximoFila();
		$filtrotemp = "$nmatributo = " . $vlAtributo;
		if(!$isconsultaproximo){
			$retorno = $conector . $filtrotemp; 
		}else{
			$this->sqlFiltroLeftJoinProximoFila .= $conector . $filtrotemp;
		}
		return $retorno; 				
	}*/
	
	function getSQLFiltroPorAtributoComOuSemFila($nmatributo, $vlAtributo, $conector=null){
		$filtrotemp = "$nmatributo = " . $vlAtributo;		
		$retorno = $conector . $filtrotemp;
		return $retorno;
	}
	
	
	function getSQLFiltroJoinFila($nmTabelafila, $isconsultaproximo=true){
		//so deve retornar no join se for isconsultaproximo = true
		if($isconsultaproximo){
			if (isAtributoValido($this->vofila->cdSetor)) {
				//$filtro = $filtro . $conector . $nmTabelafila . "." . voFilaDistribuicao::$nmAtrCdSetor . " = " . $this->vofila->cdSetor;
				$filtro = $filtro . $this->getSQLFiltroPorAtributoComOuSemFila("$nmTabelafila." . voFilaDistribuicao::$nmAtrCdSetor, getVarComoString($this->vofila->cdSetor), $conector);
				$conector = "\n AND ";
			}
					
			if (isAtributoValido($this->vofila->idfila)) {
				$filtrotemp = $this->getSQLFiltroPorAtributoComOuSemFila("$nmTabelafila." . voFilaDistribuicao::$nmAtrIdFila, getVarComoString($this->vofila->idfila), $conector);
				$filtro = $filtro . $filtrotemp;
				//echooAdmin($filtrotemp);
					
				$conector = "\n AND ";
			}
			
			if (isAtributoValido($this->vofila->tpfila)) {
				$filtro = $filtro . $this->getSQLFiltroPorAtributoComOuSemFila("$nmTabelafila.". voFilaDistribuicao::$nmAtrTpFila, getVarComoString($this->vofila->tpfila), $conector);
				$conector = "\n AND ";
				/*$filtro = $filtro . $conector . $nmTabelafila . "." . voFilaDistribuicao::$nmAtrTpFila . " = " . getVarComoString($this->vofila->tpfila);
				 $conector = "\n AND ";*/
			}
							
		}
		
		return $filtro;
	}
	
	
}

?>