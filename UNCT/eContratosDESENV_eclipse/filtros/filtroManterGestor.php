<?php
include_once(caminho_util."bibliotecaSQL.php");
include_once(caminho_lib ."filtroManter.php");
include_once(caminho_vos ."vogestor.php");

class filtroManterGestor extends filtroManter{
    
    public $nmFiltro = "filtroManterGestor";
    
    static $NM_TABELA_ORGAOPAI = "NM_TABELA_ORGAOPAI";
    
    static $NmColCdOrgaoPai = "NmColCdOrgaoPai";    
    static $NmColDescricaoOrgaoPai = "NmColDescricaoOrgaoPai";
    static $NmColEmailOrgaoPai = "NmColEmailOrgaoPai";
   
    var $cd = "";
    var $cdPai = "";
    var $descricao = "";
    var $sigla = "";
    var $descricaoPai = "";
    var $inCaracteristicas = "";
	var $inIsInterveniente = "";
	var $inNaoTrazerNenhum = "";
	var $inIsOrgaoARP = "";
	
	// ...............................................................
	function getFiltroFormulario() {
		$this->cd = @$_POST[vogestor::$nmAtrCd];
		$this->cdPai = @$_POST[vogestor::$nmAtrCdPai];
		$this->descricao = @$_POST[vogestor::$nmAtrDescricao];
		$this->sigla = @$_POST[vogestor::$nmAtrSigla];
		$this->descricaoPai = @$_POST[filtroManterGestor::$NmColDescricaoOrgaoPai];
		$this->inCaracteristicas = @$_POST[vogestor::$nmAtrInCaracteristicas];
		//var_dump($this->inCaracteristicas);
	}
	
	function getFiltroConsultaSQL($comAtributoOrdenacao = null) {
        $voGestor= new vogestor();
		$filtro = "";
		$conector  = "";

		$isHistorico = $this->isHistorico;
        $nmTabela = $voGestor->getNmTabelaEntidade($isHistorico);
        $nmTabelaOrgaoPAI = filtroManterGestor::$NM_TABELA_ORGAOPAI;        
		//seta os filtros obrigatorios        
		if($this->isSetaValorDefault()){
			//anoDefault foi definido como constante na index.php
            //echo "setou o ano defaul";
            ;                        
		}
        
		if($this->cd != null){
			$filtro = $filtro . $conector . "$nmTabela." .vogestor::$nmAtrCd . "=" . $this->cd
					;						
			$conector  = "\n AND ";		
		}
		
		if($this->cdPai != null){
			$filtro = $filtro . $conector . "$nmTabelaOrgaoPAI." .vogestor::$nmAtrCd . "=" . $this->cdPai
			;
			$conector  = "\n AND ";
		}
		
		if($this->sigla != null){
		    $nmcampods1 = vogestor::$nmAtrSigla;
		    $filtrotem = "$nmTabela." .$nmcampods1 . " LIKE '%" . $this->sigla. "%'";		    
		    $filtro = $filtro . $conector . $filtrotem;
		    
		    $conector  = "\n AND ";
		}
		
		if($this->descricao != null){
			$nmcampods1 = vogestor::$nmAtrDescricao;
			$nmcampods2 = vogestor::$nmAtrSigla;
			
			$filtrotem = "($nmTabela." .$nmcampods1 . " LIKE '%" . utf8_encode($this->descricao). "%'";
			$filtrotem .= " OR $nmTabela." .$nmcampods2 . " LIKE '%" . utf8_encode($this->descricao). "%')";
			
			$filtro = $filtro . $conector . $filtrotem;					
			
			$conector  = "\n AND ";        
		}		

		if($this->descricaoPai != null){
			$nmcampods1 = vogestor::$nmAtrDescricao;
			$nmcampods2 = vogestor::$nmAtrSigla;
				
			$filtrotem = "($nmTabelaOrgaoPAI." .$nmcampods1 . " LIKE '%" . utf8_encode($this->descricao). "%'";
			$filtrotem .= " OR $nmTabelaOrgaoPAI." .$nmcampods2 . " LIKE '%" . utf8_encode($this->descricao). "%')";
				
			$filtro = $filtro . $conector . $filtrotem;
				
			$conector  = "\n AND ";
		}
		
		if($this->inIsInterveniente != null){
			$not = "NOT";
			if($this->inIsInterveniente == constantes::$CD_NAO){
				$not = "";
			}
			$filtro = $filtro . $conector . voContratoInfo::$nmAtrCdOrgaoInterveniente . " IS $not NULL ";						
			$conector  = "\n AND ";		
		}

		if(isAtributoValido($this->inIsOrgaoARP)){
			$not = "NOT";
			if($this->inIsOrgaoARP == constantes::$CD_NAO){
				$not = "";
			}
			$filtro = $filtro . $conector . voARP::$nmAtrCdOrgaoGestor . " IS $not NULL ";
			$conector  = "\n AND ";
		}
		
		$inCaracteristicas = $this->inCaracteristicas;
		if (isAtributoValido($inCaracteristicas)) {
			//echo "entrou1";
			$inOrAnd = "OR";
			$strFiltroCarac = getSQLBuscarStringCampoSeparador($inCaracteristicas, "$nmTabela." . vogestor::$nmAtrInCaracteristicas, $inOrAnd);
			//echo $strFiltroTpDemanda;
			$filtro = $filtro . $conector . $strFiltroCarac;
			$conector  = "\n AND ";
		}		
		
		//impede de trazer o orgao NENHUM
		if(getAtributoComoBooleano($this->inNaoTrazerNenhum)){
			//echo "aqui";
			$filtro = $filtro . $conector . "$nmTabela." . vogestor::$nmAtrCd . " <> " . constantes::$CD_OPCAO_NENHUM_INTEIRO;
			$conector  = "\n AND ";				
		}
		
		//finaliza o filtro
		$filtro = parent::getFiltroSQL ( $filtro, $comAtributoOrdenacao );
		
		//echo "Filtro:$filtro<br>";

		return $filtro;
	}
	
	function getAtributosOrdenacao() {
		$nmTabela = vogestor::getNmTabela();
		$varAtributos = array (
				"$nmTabela.".vogestor::$nmAtrCd => "Código",
				vogestor::$nmAtrDescricao => "Descrição",
		);
		return $varAtributos;
	}
	

}

?>