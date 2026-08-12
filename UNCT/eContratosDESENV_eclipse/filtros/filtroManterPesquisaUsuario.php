<?php
include_once (caminho_util . "bibliotecaSQL.php");
include_once (caminho_lib . "filtroManter.php");

class filtroManterPesquisaUsuario extends filtroManter{
	public $nmFiltro = "filtroManterPesquisaUsuario";
	
	static $ID_REQ_DtRegistroInicial = "ID_REQ_DtRegistroInicial";
	static $ID_REQ_DtRegistroFinal = "ID_REQ_DtRegistroFinal";
	static $NmColNumTotalAvaliacoes = "NmColNumTotalAvaliacoes";
	static $NmColNumQTDPorScore = "NmColNumQTDPorScore";
		
	var $vopesquisa;
	var $dtRegistroInicio;
	var $dtRegistroFim;
	
	function getAtributosOrdenacao() {
		$varAtributos = array (
				voPesquisaUsuario::$nmAtrSq => "Sq.",
		        voPesquisaUsuario::$nmAtrDhInclusao => "Data",
		);
		return $varAtributos;
	}	
	
	function getFiltroFormulario() {
		$this->vopesquisa = new voPesquisaUsuario();
		$this->vopesquisa->getDadosFormulario();
		
		$this->dtRegistroInicio= @$_POST[static::$ID_REQ_DtRegistroInicial];
		$this->dtRegistroFim = @$_POST[static::$ID_REQ_DtRegistroFinal];
		
		//varDumpAdmin($this->dtRegistroFim);
	}
		
	function getFiltroConsultaSQL($comAtributoOrdenacao = null){
		$filtro = "";
		$conector  = "";
	
		$nmTabela = voPesquisaUsuario::getNmTabelaStatic($this->isHistorico());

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
	
		if (isAtributoValido($this->dtRegistroInicio)) {
			$filtro = $filtro . $conector . "DATE($nmTabela." .voPesquisaUsuario::$nmAtrDhInclusao. ") >= " . getVarComoData($this->dtRegistroInicio);		
			$conector  = "\n AND ";
		}
		
		if (isAtributoValido($this->dtRegistroFim)) {
		    $filtro = $filtro . $conector . "DATE($nmTabela." .voPesquisaUsuario::$nmAtrDhInclusao. ") <= " . getVarComoData($this->dtRegistroFim);
		    $conector  = "\n AND ";
		}
		
		$vopesquisa = $this->vopesquisa;
		if($vopesquisa != null){
		    $vodemanda = $vopesquisa->vodemanda;
		    if ($vodemanda != null) {
		        $anodemanda = $vodemanda->ano;
		        $cddemanda = $vodemanda->cd;
		    }		    
		}
				
		if(isAtributoValido($anodemanda)) {
		    $filtro = $filtro . $conector . "$nmTabela." .voDemanda::$nmAtrAno . "=" . getVarComoNumero($anodemanda);
		    $conector  = "\n AND ";
		}
		
		if(isAtributoValido($cddemanda)) {
		    $filtro = $filtro . $conector . "$nmTabela." .voDemanda::$nmAtrCd . "=" . getVarComoNumero($cddemanda);
		    $conector  = "\n AND ";
		}		
		
		// finaliza o filtro
        $filtro = parent::getFiltroSQL ( $filtro, $comAtributoOrdenacao );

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