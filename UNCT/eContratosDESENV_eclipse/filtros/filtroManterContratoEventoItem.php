<?php
include_once (caminho_util . "bibliotecaSQL.php");
include_once (caminho_lib . "filtroManter.php");

class filtroManterContratoEventoItem extends filtroManter {

	public $nmFiltro = "filtroManterContratoEventoItem";
	
	static $nmColInCaracteristicasEvento = "nmColInCaracteristicasEvento";
	static $nmColDhUltAlteracaoContratoEvento = "nmColDhUltAlteracaoContratoEvento";
	static $nmTabContratoEventoAtual = "NMTABELA_CONTRATO_EVENTO_ATUAL";
	static $nmTabelaContratoAtual = "NMTABELA_CONTRATO_ATUAL";	
			
	var $voContratoEvento;
	var $cdItem;
	var $sqLote;
	var $vlUnitario;
	var $dtReferenciaParaTermoAnterior;
	var $colecaoCdItens;
	var $isContratoEventoAtual;
	var $isTrazerSomenteAssinados;
	var $nmTabelaContratoAuxiliarDtAssinatura;
	var $dtAssinaturaTermo;
	var $trazerApenasMaterE_Atual;
	
	function getFiltroFormulario() {
		$this->voContratoEvento = new voContratoEvento();
		$this->voContratoEvento->getDadosFormulario();
		
		$this->cdItem = @$_POST [voContratoEventoItem::$nmAtrCdItem];
		$this->sqLote = @$_POST [voContratoEventoItem::$nmAtrSqLote];
		$this->vlUnitario = @$_POST [voContratoEventoItem::$nmAtrVlUnitario];
	}
	
	function getFiltroConsultaSQL($comAtributoOrdenacao = null) {
		$filtro = "";
		$conector = "";
		
		$nmTabela = voContratoEvento::getNmTabelaStatic ( $this->isHistorico () );
		$nmTabelaEventoItem = voContratoEventoItem::getNmTabelaStatic ( $this->isHistorico () );
		$nmTabelaContrato = vocontrato::getNmTabelaStatic ( false );
		
		$vocontrato = $this->voContratoEvento->vocontrato;
		// seta os filtros obrigatorios
		if ($this->isSetaValorDefault ()) {
			// anoDefault foi definido como constante na index.php
			// echo "setou o ano defaul";
			;
		}
		
		//echoo($this->dtAssinaturaTermo);
		if (isAtributoValido($this->dtAssinaturaTermo)) {		
			$filtro = $filtro . $conector . vocontrato::$nmAtrDtAssinaturaContrato;
			if(isDataValidaHtml($this->dtAssinaturaTermo)){
				$filtro .= getSQLComparacaoValorOuIsNULL(getVarComoData($this->dtAssinaturaTermo));
			}else{
				$filtro .= getSQLComparacaoValorOuIsNULL($this->dtAssinaturaTermo);
			}
			$conector = "\n AND ";
		}
		
		if (isAtributoValido($this->sqLote)) {
		
			$filtro = $filtro . $conector . $nmTabelaEventoItem . "." . voContratoEventoItem::$nmAtrSqLote . " = " . $this->sqLote;
		
			$conector = "\n AND ";
		}
		
		if (isAtributoValido($this->cdItem)) {
		
			$filtro = $filtro . $conector . $nmTabelaEventoItem . "." . voContratoEventoItem::$nmAtrCdItem . " = " . $this->cdItem;
		
			$conector = "\n AND ";
		}
		
		if (isAtributoValido($this->vlUnitario)) {
		
			$filtro = $filtro . $conector . $nmTabelaEventoItem . "." . voContratoEventoItem::$nmAtrVlUnitario . " = " . getVarComoDecimal($this->vlUnitario);
		
			$conector = "\n AND ";
		}
		
		if ($vocontrato->anoContrato != null) {
				
			$filtro = $filtro . $conector . $nmTabela . "." . vocontrato::$nmAtrAnoContrato . " = " . $vocontrato->anoContrato;
				
			$conector = "\n AND ";
		}
		
		if ($vocontrato->cdContrato != null) {
				
			$filtro = $filtro . $conector . $nmTabela . "." . vocontrato::$nmAtrCdContrato . " = " . $vocontrato->cdContrato;
				
			$conector = "\n AND ";
		}
		
		if ($vocontrato->tipo != null) {
				
			$filtro = $filtro . $conector . $nmTabela . "." . vocontrato::$nmAtrTipoContrato . " = " . getVarComoString ( $vocontrato->tipo );
				
			$conector = "\n AND ";
		}
		
		if ($vocontrato->cdEspecie != null) {
		
			$filtro = $filtro . $conector . $nmTabela . "." . vocontrato::$nmAtrCdEspecieContrato . " = " . getVarComoString ( $vocontrato->cdEspecie );
		
			$conector = "\n AND ";
		}
		
		if ($vocontrato->sqEspecie != null) {
		
			$filtro = $filtro . $conector . $nmTabela . "." . vocontrato::$nmAtrSqEspecieContrato . " = " . getVarComoNumero($vocontrato->sqEspecie);
		
			$conector = "\n AND ";
		}
		
		if ($this->voContratoEvento->sq != null) {
		
			$filtro = $filtro . $conector . $nmTabela . "." . voContratoEvento::$nmAtrSq . " = " . getVarComoNumero($this->voContratoEvento->sq);
		
			$conector = "\n AND ";
		}
		
		$tipoEvento = $this->voContratoEvento->tp;		
		if ($tipoEvento != null
				&& (!is_array($tipoEvento) || (is_array($tipoEvento) && !$this->isAtributoArrayVazio($tipoEvento)))) {
		
					$comparar = " = '" . $tipoEvento . "'";
					$colecaoAComparar = $tipoEvento;
						
					if(is_array($colecaoAComparar)){
						//acrescenta os itens que compoem o A FAZER
						$comparar = " IN (" . getSQLStringFormatadaColecaoIN($colecaoAComparar, true) . ")";
					}
		
					$filtro = $filtro . $conector . $nmTabela . "." . voContratoEvento::$nmAtrTp . $comparar;
		
					$conector = "\n AND ";
		}
		
		/*if ($this->voContratoEvento->tp != null) {
		
			$filtro = $filtro . $conector . $nmTabela . "." . voContratoEvento::$nmAtrTp . " = " . getVarComoNumero($this->voContratoEvento->tp);
		
			$conector = "\n AND ";
		}*/
		
		if (isAtributoValido($this->voContratoEvento->dtReferencia)) {		
			$filtro = $filtro . $conector . $nmTabela . "." . voContratoEvento::$nmAtrDtReferencia . " = " . getVarComoData($this->voContratoEvento->dtReferencia);
		
			$conector = "\n AND ";
		}
		
		$inCaracteristicas = $this->voContratoEvento->inCaracteristicas;
		if (isAtributoValido($inCaracteristicas)) {
		    //varDumpAdmin($inCaracteristicas);
		    $inOrAnd = "OR";
		    $strFiltroCarac = getSQLBuscarStringCampoSeparador($inCaracteristicas, voContratoEvento::$nmAtrInCaracteristicas, $inOrAnd, true, true);
		    $filtro = $filtro . $conector . $strFiltroCarac;
		    $conector  = "\n AND ";
		}		
		
		if (isAtributoValido($this->dtReferenciaParaTermoAnterior)) {
			//atualmente o comparador considera o IGUAL para funcionar quando o item foi alterado PELO MESMO TERMO, NA MESMA DATA, so que com um evento distinto
			// Verificar se isso causa impacto em outras situacoes em que eventualmente NAO SEJA PERMITIDA a comparacao com IGUAL
			//ATENCAO!!!!
			$filtro = $filtro . $conector . $nmTabela . "." . voContratoEvento::$nmAtrDtReferencia . " <= " . getVarComoData($this->dtReferenciaParaTermoAnterior);
		
			$conector = "\n AND ";
		}
		 	
		if ($this->isTrazerSomenteAssinados != null && $this->isTrazerSomenteAssinados) {
			$nmtabelaauxiliar = $this->nmTabelaContratoAuxiliarDtAssinatura;
			//varDumpAdmin($nmtabelaauxiliar);
			$strTrazTermoNaoNumerado = getSQLIsContratoEventoTermoNaoNumerado($nmtabelaauxiliar);
			$strNAOTrazTermoNaoNumerado = "!($strTrazTermoNaoNumerado)";
			$filtro = $filtro . $conector . $strNAOTrazTermoNaoNumerado;
			//varDumpAdmin($filtro);
			$conector = "\n AND ";
		}		
				
		$colecaoCdItens = $this->colecaoCdItens;
		if(isAtributoValido($colecaoCdItens)){
		    $item1 = $colecaoCdItens[0];
		    $isarraycomlote = is_array($item1); 
			if(!$isarraycomlote){
			    //so itens
			    $strCdsItens = getSQLStringFormatadaColecaoIN($colecaoCdItens);
			    $filtro = $filtro . $conector . $nmTabelaEventoItem . "." . voContratoEventoItem::$nmAtrCdItem . " IN ($strCdsItens)";
			}else{
			    //itens e lote
			    $sqlcomparacao = "$nmTabelaEventoItem." . voContratoEventoItem::$nmAtrCdItem .",". "$nmTabelaEventoItem." . voContratoEventoItem::$nmAtrSqLote;
			    foreach ($colecaoCdItens as $arraytem){
			        $cditemtemp = $arraytem[0];
			        $sqlote = $arraytem[1];
			        $sqlVALORES .= "($cditemtemp,$sqlote),";
			    }
                $sqlVALORES = removerUltimaString(",", $sqlVALORES);			    
			    $sqlcomparacao = "($sqlcomparacao) IN ($sqlVALORES)";
			    $filtro = $filtro . $conector . $sqlcomparacao;
			}			
			$conector = "\n AND ";			
		}
		
		if($this->trazerApenasMaterE_Atual){		     
		    $arrayChaveEvento = vocontrato::getAtributosChaveLogica($nmTabela);
		    $arrayChaveEvento[3] = null;
		    $arrayChaveEvento[4] = null;
		    $strChaveEvento = getColecaoComoStringFormatada($arrayChaveEvento);
		    $nmatributoEspecieContrato = vocontrato::$nmAtrCdEspecieContrato;
		    $nmatributoMAXEvento = voContratoEvento::$nmAtrSq;
		    
		    if(isAtributoValido($strNAOTrazTermoNaoNumerado)){
		        $sqlWhere = "WHERE $strNAOTrazTermoNaoNumerado"; 
		    }
		    
		    $nmtabelaMAXEVENTO = "TAB_MAXIMO_EVENTO";		    
		    //$sqlWhere = ; 
		    $sqlMAximoEventoEMater = "SELECT 'X' FROM (
                SELECT $strChaveEvento, MAX($nmatributoMAXEvento) AS $nmatributoMAXEvento 
                    FROM $nmTabela
                    LEFT JOIN $nmTabelaContrato "
                    . "\n ON $nmTabelaContrato." . vocontrato::$nmAtrTipoContrato . "=$nmTabela." . vocontrato::$nmAtrTipoContrato
                    . "\n AND $nmTabelaContrato." . vocontrato::$nmAtrCdContrato . "=$nmTabela." . vocontrato::$nmAtrCdContrato                   
                    . "\n AND $nmTabelaContrato." . vocontrato::$nmAtrAnoContrato . "=$nmTabela." . vocontrato::$nmAtrAnoContrato
                    . "\n AND $nmTabelaContrato." . vocontrato::$nmAtrCdEspecieContrato . "=$nmTabela." . vocontrato::$nmAtrCdEspecieContrato 
                    . "\n AND $nmTabelaContrato." . vocontrato::$nmAtrSqEspecieContrato . "=$nmTabela." . vocontrato::$nmAtrSqEspecieContrato 
                    . "\n AND $nmTabelaContrato." . vocontrato::$nmAtrInDesativado . "='N'"
                    . " $sqlWhere GROUP BY $strChaveEvento) $nmtabelaMAXEVENTO  
                WHERE "
                . "$nmtabelaMAXEVENTO." . vocontrato::$nmAtrAnoContrato . "=$nmTabela." . vocontrato::$nmAtrAnoContrato
                . "\n AND $nmtabelaMAXEVENTO." . vocontrato::$nmAtrTipoContrato . "=$nmTabela." . vocontrato::$nmAtrTipoContrato
                . "\n AND $nmtabelaMAXEVENTO." . vocontrato::$nmAtrCdContrato . "=$nmTabela." . vocontrato::$nmAtrCdContrato
                . "\n AND $nmtabelaMAXEVENTO." . "$nmatributoMAXEvento=$nmTabela.$nmatributoMAXEvento";
            ;
		    $sqlFiltroTemp = "$nmTabela.$nmatributoEspecieContrato = 'CM' OR EXISTS ($sqlMAximoEventoEMater)";		    		    
		    
		    $filtro = $filtro . $conector . "($sqlFiltroTemp)";
		    $conector = "\n AND ";		    
		}
		
		// finaliza o filtro		
		$filtro = parent::getFiltroSQLCompleto($filtro, new voContratoEvento(), $comAtributoOrdenacao);
		
		return $filtro;
	}
	
	/**
	 * retorna os atributos que serao totalizados
	 */
	static function getAtributosValoresTotalizados(){
		return array(voContratoEventoItem::$nmAtrQtd, voContratoEventoItem::$nmAtrVlItem);
	}	
	
	
	function getAtributoOrdenacaoDefault() {
		$nmTabelaEventoItem = voContratoEventoItem::getNmTabela();
		$retorno = voContratoEventoItem::$nmAtrSqLote . " " . $this->cdOrdenacao;
		$retorno .= "," . voContratoEventoItem::$nmAtrCdItem . " " . $this->cdOrdenacao;
		$retorno .= ",$nmTabelaEventoItem." . voContratoEvento::$nmAtrSq . " " . $this->cdOrdenacao;
		return $retorno;
	}
	
	function getAtributosOrdenacao() {
		$nmtabelaitem = voContratoEventoItem::getNmTabelaStatic($this->isHistorico());
		$varAtributos = array (
				vocontrato::$nmAtrDtAssinaturaContrato => "Dt.Assinatura",
				voContratoEvento::$nmAtrDtReferencia => "Data.Efeitos",
				voContratoEventoItem::$nmAtrDhUltAlteracao => "Data.Registro",
				voContratoEventoItem::$nmAtrCdItem => "Item",
				"$nmtabelaitem.".voContratoEventoItem::$nmAtrSqLote => "Lote",
		);
		return $varAtributos;
	}
		
}

?>