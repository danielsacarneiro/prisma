<?php
include_once(caminho_util."bibliotecaSQL.php");
include_once(caminho_lib ."filtroManter.php");

class filtroManterUsuario extends filtroManter{
    
    public $nmFiltro = "filtroManterUsuario";
    static $NMTAB_FILAMAX = "NMTAB_FILAMAX";
    
    var $id;
    var $idusuexcepto;
    var $name;
    var $cdSetor;
    var $cdSetorVinculo;
    var $inCaracteristicas;
   
    var $inHabilitados;
    var $cdColunaUsuarioDemanda;
    var $trazerSomenteUsuariosDemanda = false;
    
    var $vofila;
    
    // ...............................................................
	// construtor
	function getFiltroFormulario() {   
        $this->id = @$_POST[voUsuarioInfo::$nmAtrID];
        $this->name = @$_POST[voUsuarioInfo::$nmAtrName];
        $this->cdSetor = @$_POST[voUsuarioInfo::$nmAtrSetor];        
        $this->cdSetorVinculo = @$_POST[voUsuarioInfo::$nmAtrCdSetorVinculo];
        $this->inCaracteristicas = @$_POST[voUsuarioInfo::$nmAtrInCaracteristicas];
        
        $this->inDesativado = @$_POST[voUsuarioInfo::$nmAtrInDesativado];
        
        $this->vofila = new voFilaDistribuicao();
        $this->vofila->getDadosFormulario();        
       // varDumpAdmin($this->inDesativado);
	}
    	
	function getFiltroConsultaSQL($comAtributoOrdenacao = null){
		$filtro = "";
		$conector  = "";
		
        $nmTabela = vousuario::getNmTabelaStatic($this->isHistorico());
        $nmTabelaUsuInfo = voUsuarioInfo::getNmTabela ();
        $nmTabelafila = STATIC::$NMTAB_FILAMAX;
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
		if(isAtributoValido($cdSetor)){
			if(!is_array($cdSetor)){
				$filtroTemp = $nmTabelaUsuInfo . "." .voUsuarioInfo::$nmAtrSetor
				. " NOT LIKE '%"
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
				$sqlArraySetor = " NOT ($sqlArraySetor)";				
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
		
		$inCarac = $this->inCaracteristicas;
		if (isAtributoValido($inCarac)
				&& !$this->isAtributoArrayVazio($inCarac)) {					
					$strFiltro = getSQLBuscarStringCampoSeparador($inCarac, voUsuarioInfo::$nmAtrInCaracteristicas, "OR");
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
			$filtro = $filtro . $conector . $nmTabelafila . "." . voFilaDistribuicao::$nmAtrSq . " = " . $this->vofila->sq;
			$conector = "\n AND ";
		}
		
		if (isAtributoValido($this->vofila->cdSetor)) {
			$filtro = $filtro . $conector . $nmTabelafila . "." . voFilaDistribuicao::$nmAtrCdSetor . " = " . $this->vofila->cdSetor;
			$conector = "\n AND ";
		}
		
		if (isAtributoValido($this->vofila->idUsu)) {
			$filtro = $filtro . $conector . $nmTabelafila . "." . voFilaDistribuicao::$nmAtrIdUsuario . " = " . $this->vofila->idUsu;
			$conector = "\n AND ";
		}
		
		if (isAtributoValido($this->vofila->idfila)) {
			$filtro = $filtro . $conector . $nmTabelafila . "." . voFilaDistribuicao::$nmAtrIdFila . " = " . getVarComoString($this->vofila->idfila);
			$conector = "\n AND ";
		}
		
		if (isAtributoValido($this->vofila->tpfila)) {
			$filtro = $filtro . $conector . $nmTabelafila . "." . voFilaDistribuicao::$nmAtrTpFila . " = " . getVarComoString($this->vofila->tpfila);
			$conector = "\n AND ";
		}	
		
		//finaliza o filtro
		$filtro = parent::getFiltroSQL($filtro, $comAtributoOrdenacao);	

		return $filtro;
	}
	
	/**
	 * verifica se houve filtro que exigisse substituicao do campo substituicao
	 *	que permitiria join com outras tabelas no filtro
	 *	se nao tem, eh porque tem que apagar o campo substituicao
	 * @return boolean
	 */
	function temJoinFiltroASubstituir(){
		return $this->inHabilitados != null;
	}
	
	/*function getAtributoOrdenacaoDefault(){
		$nmTabelaDemanda = voDemanda::getNmTabelaStatic($this->isHistorico);
		$retorno = $nmTabelaDemanda . "." . voDemanda::$nmAtrPrioridade . " " . constantes::$CD_ORDEM_CRESCENTE
		. "," . $nmTabelaDemanda . "." . voDemanda::$nmAtrDhInclusao . " " . constantes::$CD_ORDEM_CRESCENTE;
		return $retorno;
	}*/
	
	function getAtributosOrdenacao(){
		$varAtributos = array(
				voUsuarioInfo::$nmAtrID => "ID",
				voUsuarioInfo::$nmAtrName => "Nome"
		);
		return $varAtributos;
	}	

}

?>