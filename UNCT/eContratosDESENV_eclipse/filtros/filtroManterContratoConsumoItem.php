<?php
include_once (caminho_util . "bibliotecaSQL.php");
include_once (caminho_lib . "filtroManter.php");

class filtroManterContratoConsumoItem extends filtroManter {

	public $nmFiltro = "filtroManterContratoConsumoItem";
	static $nmColQtdConsumoSaldo = "nmColQtdConsumoSaldo";
	static $nmColInItemCompartilhado = "nmColInItemCompartilhado";
	
	static $ID_REQ_DtRegistroInicial = "ID_REQ_DtRegistroInicial";
	static $ID_REQ_DtRegistroFinal = "ID_REQ_DtRegistroFinal";
	
	static $ID_REQ_VlConsumoInicial = "ID_REQ_VlConsumoInicial";
	static $ID_REQ_VlConsumoFinal = "ID_REQ_VlConsumoFinal";
	
	static $ID_REQ_VlPercGlosaInicial = "ID_REQ_VlPercGlosaInicial";
	static $ID_REQ_VlPercGlosaFinal = "ID_REQ_VlPercGlosaFinal";
	
	static $ID_REQ_InConsultaPorSolucao = "ID_REQ_InConsultaPorSolucao";
	static $ID_REQ_InSaldoNegativo = "ID_REQ_InSaldoNegativo";
	static $ID_REQ_InGlosa = "ID_REQ_InGlosa";
	
	static $ID_REQ_NumDocInicial = "ID_REQ_NumDocInicial";
	static $ID_REQ_NumDocFinal = "ID_REQ_NumDocFinal";
	
	static $NmTabelaSaldoConsumo = "NmTabelaSaldoConsumo";
	static $NmTabelaQTDOriginal = "NmTabelaQTDOriginal";
	static $NmTabelaQTDOriginalOutraArea = "NmTabelaQTDOriginalOutraArea";
	static $NmTabelaSaldoConsumoOutraArea = "NmTabelaSaldoConsumoOutraArea";
	
	static $nmColDhUltAlteracaoContratoEvento = "nmColDhUltAlteracaoContratoEvento";
	static $nmTabContratoEventoAtual = "NMTABELA_CONTRATO_EVENTO_ATUAL";
	static $nmTabelaContratoAtual = "NMTABELA_CONTRATO_ATUAL";
	
	static $nmColQtdOriginalDFAItem21 = "nmColQtdOriginalDFAItem21";
	static $nmColQtdOriginalDFAItem20 = "nmColQtdOriginalDFAItem20";
	static $nmColQtdOriginalDFAItem31 = "nmColQtdOriginalDFAItem31";
	static $nmColQtdOriginalArea = "nmColQtdOriginalArea";
	static $nmColVlOriginalArea = "nmColVOriginalArea";
	
	static $nmColQtdTotal = "nmColQtdTotal";
	static $nmColQtdTotalOutraArea = "nmColQtdTotalOutraArea";
	static $nmColVlConsumoTotal = "nmColVlConsumoTotal";
	static $nmColSALDOQtdTotal = "nmColSALDOQtdTotal";
	static $nmColSALDOVlConsumoTotal = "nmColVlSALDOConsumoTotal";
	static $nmColNumDocs = "nmColNumDocs";
	
	var $isConsultaBaseConsumo = true;
	var $voContratoEvento;
	var $cdItem;
	var $sqLote;
	var $vlUnitario;
	var $dtReferenciaParaTermoAnterior;
	var $colecaoCdItens;
	var $isContratoEventoAtual;
	var $dtAssinaturaTermo;
	var $inSaldoNegativo;
	var $inConsultaPorSolucao;
	var $tpDocConsumo;
	
	var $numDoc;
	var $numDocInicial;
	var $numDocFinal;
	
	var $inArea;
	var $inGlosa;
	var $IdDocSEI;
	var $dtRegistro;
	
	var $dtRegistroInicial;
	var $dtRegistroFinal;
	
	var $vlConsumoInicial;
	var $vlConsumoFinal;
	
	var $vlPercGlosaInicial;
	var $vlPercGlosaFinal;
	
	var $cdItemNivel2 ;
	var $isConsultaSaldo = false;
	var $isConsultaSaldoSCI = false;
	var $isTrazerPorArea = false;
	var $isSaldoTACumulavel = false;
	var $voConsumoExcludente = null;
	
	var $inAutorizacaoSaldoTotal = null;	
	var $inAutorizacaoSaldoOutraArea = null;
	var $inCaracteristicas = "";
	
	var $filtroChaveContrato = null;
	
	function getFiltroFormulario() {
		$this->voContratoEvento = new voContratoEvento();
		$this->voContratoEvento->getDadosFormulario();
		
		$this->cdItem = @$_POST [voContratoEventoItem::$nmAtrCdItem];
		$this->sqLote = @$_POST [voContratoEventoItem::$nmAtrSqLote];
		$this->inArea = @$_POST [voContratoConsumoItem::$nmAtrInArea]; 
		
		$this->vlUnitario = @$_POST [voContratoEventoItem::$nmAtrVlUnitario];
		
		$this->tpDocConsumo = @$_POST [voContratoConsumoItem::$nmAtrTpDoc];
		
		$this->inGlosa = @$_POST [static::$ID_REQ_InGlosa];
		$this->numDoc = @$_POST [voContratoConsumoItem::$nmAtrNumDoc];
		$this->numDocInicial = @$_POST [static::$ID_REQ_NumDocInicial];
		$this->numDocFinal = @$_POST [static::$ID_REQ_NumDocFinal];
		
		$this->IdDocSEI = @$_POST [voContratoConsumoItem::$nmAtrIdDocSEI];
		$this->cdItemNivel2 = @$_POST [voContratoConsumoItem::$nmAtrCdItemNivel2];
		$this->dtRegistro = @$_POST [voContratoConsumoItem::$nmAtrDhUltAlteracao];
		
		$this->dtRegistroInicial = @$_POST [static::$ID_REQ_DtRegistroInicial];
		$this->dtRegistroFinal = @$_POST [static::$ID_REQ_DtRegistroFinal];
						
		$this->vlConsumoInicial = @$_POST [static::$ID_REQ_VlConsumoInicial];
		$this->vlConsumoFinal = @$_POST [static::$ID_REQ_VlConsumoFinal];
		
		$this->vlPercGlosaInicial = @$_POST [static::$ID_REQ_VlPercGlosaInicial];
		$this->vlPercGlosaFinal = @$_POST [static::$ID_REQ_VlPercGlosaFinal];
		
		$this->inSaldoNegativo = @$_POST [static::$ID_REQ_InSaldoNegativo];
		$this->inConsultaPorSolucao = @$_POST [static::$ID_REQ_InConsultaPorSolucao];
		$this->inCaracteristicas = @$_POST [voContratoConsumoItem::$nmAtrInCaracteristicas];
		$this->inAutorizacaoSaldoOutraArea = @$_POST [voContratoConsumoItem::$nmAtrInAutorizacaoSaldoGestao];
	}
	
	function getFiltroConsultaSQL($comAtributoOrdenacao = null) {
		$filtro = "";
		$conector = "";
		$isConsultaFiltroManter = !$this->isConsultaSaldo;
		
		$nmTabelaContratoEvento = voContratoEvento::getNmTabelaStatic ( $this->isHistorico () );
		$nmTabelaEventoItem = $nmTabela = voContratoEventoItem::getNmTabelaStatic ( $this->isHistorico () );
		$nmTabelaContratoConsumoItem = voContratoConsumoItem::getNmTabelaStatic ( $this->isHistorico () );
		
		$vocontrato = $this->voContratoEvento->vocontrato;
		// seta os filtros obrigatorios
		if ($this->isSetaValorDefault ()) {
			// anoDefault foi definido como constante na index.php
			// echo "setou o ano defaul";
			;
		}
		
		//a tabela muda a depender se a consulta é da tela manter ou é de filtro de saldo
		$nmtabFiltroItem = $nmTabela;
		if($isConsultaFiltroManter){
		    $nmtabFiltroItem = $nmTabelaContratoConsumoItem;
		}		
						
		if (isAtributoValido($this->dtAssinaturaTermo)) {		
			$filtro = $filtro . $conector . vocontrato::$nmAtrDtAssinaturaContrato;			
			$filtro .= getSQLComparacaoValorOuIsNULL(getVarComoData($param));
			$conector = "\n AND ";
		}
		
		$isAutorizacaoSaldoTotal = getAtributoComoBooleano($this->inAutorizacaoSaldoTotal);
		if (!$isAutorizacaoSaldoTotal && isAtributoValido($this->sqLote)) {
			$atributo = "$nmtabFiltroItem." . voContratoEventoItem::$nmAtrSqLote;		
			$filtro = $filtro . $conector . " $atributo = " . $this->sqLote; 		
			$conector = "\n AND ";
		}		
		
		if (isAtributoValido($this->inAutorizacaoSaldoOutraArea)) {
			$booleantemp = getAtributoComoBooleano($this->inAutorizacaoSaldoOutraArea);
			$filtrotemp = voContratoConsumoItem::$nmAtrInAutorizacaoSaldoGestao . " = " . getVarComoString($this->inAutorizacaoSaldoOutraArea);			
			if(!$booleantemp){
				$filtrotemp .= " OR " . voContratoConsumoItem::$nmAtrInAutorizacaoSaldoGestao . " IS NULL ";
				$filtrotemp = "($filtrotemp)";
			}
			$filtro = $filtro . $conector . $filtrotemp;
				
			$conector = "\n AND ";
		}		
				
		if (isAtributoValido($this->cdItem)) {
			$atributo = "$nmtabFiltroItem." . voContratoEventoItem::$nmAtrCdItem;
			$filtro = $filtro . $conector . " $atributo = " . $this->cdItem;		
			$conector = "\n AND ";
		}
		
		if (isAtributoValido($this->vlUnitario)) {
		
			$filtro = $filtro . $conector . $nmTabelaEventoItem . "." . voContratoEventoItem::$nmAtrVlUnitario . " = " . getVarComoDecimal($this->vlUnitario);
		
			$conector = "\n AND ";
		}
				
		$conectorChaveContrato = null;
		if ($vocontrato->anoContrato != null) {
			$filtrotemp = "$nmtabFiltroItem." . vocontrato::$nmAtrAnoContrato . " = " . $vocontrato->anoContrato;
			$filtroChaveContrato .= $conectorChaveContrato . $filtrotemp;
			
			$filtro = $filtro . $conector . $filtrotemp;			
			  
			$conectorChaveContrato = $conector = "\n AND ";
		}
		
		if ($vocontrato->cdContrato != null) {
			$filtrotemp = "$nmtabFiltroItem." . vocontrato::$nmAtrCdContrato . " = " . $vocontrato->cdContrato;
			$filtroChaveContrato .= $conectorChaveContrato . $filtrotemp;
				
			$filtro = $filtro . $conector . $filtrotemp;				
			$conectorChaveContrato = $conector = "\n AND ";
		}
		
		$tipocontrato = $vocontrato->tipo; 
		if ($tipocontrato != null) {
			//$filtrotemp = "$nmTabela." . vocontrato::$nmAtrTipoContrato . " = " . getVarComoString ( $vocontrato->tipo );
			
			$filtrotemp = static::getVarSqlComoAtributoArrayOuComum($tipocontrato, "$nmtabFiltroItem." . vocontrato::$nmAtrTipoContrato);
							
			$filtroChaveContrato .= $conectorChaveContrato . $filtrotemp;
			//varDumpAdmin($this->filtroChaveContrato);
				
			$filtro = $filtro . $conector . $filtrotemp;				
			$conectorChaveContrato = $conector = "\n AND ";
		}
		//varDumpAdmin($filtroChaveContrato);
		$this->filtroChaveContrato = $filtroChaveContrato;		
				
		$isContratoCentralItDoInferno = $vocontrato->anoContrato == 2022 && $vocontrato->cdContrato == 27 && $vocontrato->tipo == 'P';
		//$this->isSaldoTACumulavel = $this->isSaldoTACumulavel || $isContratoCentralItDoInferno;
		$isSaldoTACumulavel = $this->isSaldoTACumulavel && !$this->isConsultarHTML;
						
		//$isContratoCentralItDoInferno = false;
		
		//MARRETA CENTRAL IT
		if($isContratoCentralItDoInferno){
			$filtro = $filtro . $conector . $nmtabFiltroItem . "." . vocontrato::$nmAtrCdEspecieContrato . " <> " . getVarComoString ( dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_MATER);
			$conector = "\n AND ";			
		 
		}//else {	
			//se nao for contrato da central it, que eh obrigatoriamente acumulavel a partir do TA seguinte ao MATER, entra aqui
			if(!$isSaldoTACumulavel){				
				//echo "teste";
				//so tem especie se nao for por saldo cumulavel
				$cdespecie = $vocontrato->cdEspecie; 
				if (isAtributoValido($cdespecie)) {
					//varDumpAdmin($cdespecie);
					if(is_array($cdespecie)){
						$strfiltrotemp = $nmtabFiltroItem . "." . vocontrato::$nmAtrCdEspecieContrato . " IN (" . getSQLStringFormatadaColecaoIN($cdespecie, true) . ")";
					}else{					
						$strfiltrotemp = $nmtabFiltroItem . "." . vocontrato::$nmAtrCdEspecieContrato . " = " . getVarComoString ($cdespecie);
					}
					$filtro = $filtro . $conector . $strfiltrotemp;			
					$conector = "\n AND ";
				}
				
				if ($vocontrato->sqEspecie != null) {			
					$filtro = $filtro . $conector . $nmtabFiltroItem . "." . vocontrato::$nmAtrSqEspecieContrato . " = " . getVarComoNumero($vocontrato->sqEspecie);			
					$conector = "\n AND ";
				}
				
				if ($this->voContratoEvento->sq != null) {
					$filtro = $filtro . $conector . $nmtabFiltroItem . "." . voContratoEvento::$nmAtrSq . " = " . getVarComoNumero($this->voContratoEvento->sq);
					$conector = "\n AND ";
				}
					
				$tipoEvento = $this->voContratoEvento->tp;
				if ($tipoEvento != null
						&& (!is_array($tipoEvento) || (is_array($tipoEvento) && !$this->isAtributoArrayVazio($tipoEvento)))) {
							//varDumpAdmin($tipoEvento);
								
							$comparar = " = '" . $tipoEvento . "'";
							$colecaoAComparar = $tipoEvento;
								
							if(is_array($colecaoAComparar)){
								//acrescenta os itens que compoem o A FAZER
								$comparar = " IN (" . getSQLStringFormatadaColecaoIN($colecaoAComparar, true) . ")";
							}
								
							$filtro = $filtro . $conector . $nmTabela . "." . voContratoEvento::$nmAtrTp . $comparar;
								
							$conector = "\n AND ";
				}				
			}						
		//}
								
		if (isAtributoValido($this->dtRegistro)) {
			$filtro = $filtro . $conector . "DATE($nmTabelaContratoConsumoItem." . voContratoConsumoItem::$nmAtrDhUltAlteracao . ") >= " . getVarComoData($this->dtRegistro);		
			$conector = "\n AND ";
		}
		
		if (isAtributoValido($this->dtRegistroInicial)) {
			$filtro = $filtro . $conector 
			. "DATE($nmTabelaContratoConsumoItem." . voContratoConsumoItem::$nmAtrDhUltAlteracao 
			. ") >= " . getVarComoData($this->dtRegistroInicial);
			$conector = "\n AND ";
		}
		
		if (isAtributoValido($this->dtRegistroFinal)) {
			$filtro = $filtro . $conector
			. "DATE($nmTabelaContratoConsumoItem." . voContratoConsumoItem::$nmAtrDhUltAlteracao
			. ") <= " . getVarComoData($this->dtRegistroFinal);
			$conector = "\n AND ";
		}
		
		if (isAtributoValido($this->voContratoEvento->dtReferencia)) {		
			$filtro = $filtro . $conector . $nmTabelaContratoEvento . "." . voContratoEvento::$nmAtrDtReferencia . " = " . getVarComoData($this->voContratoEvento->dtReferencia);
		
			$conector = "\n AND ";
		}
		
		if (isAtributoValido($this->dtReferenciaParaTermoAnterior)) {
			//atualmente o comparador considera o IGUAL para funcionar quando o item foi alterado PELO MESMO TERMO, NA MESMA DATA, so que com um evento distinto
			// Verificar se isso causa impacto em outras situacoes em que eventualmente NAO SEJA PERMITIDA a comparacao com IGUAL
			//ATENCAO!!!!
			$filtro = $filtro . $conector . $nmTabelaContratoEvento . "." . voContratoEvento::$nmAtrDtReferencia . " <= " . getVarComoData($this->dtReferenciaParaTermoAnterior);
		
			$conector = "\n AND ";
		}
		
		if(isAtributoValido($colecaoCdItens)){
			$strCdsItens = getSQLStringFormatadaColecaoIN($colecaoCdItens);
			$filtro = $filtro . $conector . $nmTabela . "." . voContratoEventoItem::$nmAtrCdItem . " IN ($strCdsItens)";
			
			$conector = "\n AND ";			
		}
		
		$inSaldoNegativo = $this->inSaldoNegativo;
		if(isAtributoValido($inSaldoNegativo)){
			$inSaldoNegativo = getAtributoComoBooleano($inSaldoNegativo);
			$comparar = " < 0";
			if(!$inSaldoNegativo){
				$comparar = " >= 0";
			}
			
			$arraynmatributos = filtroManterContratoConsumoItem::getArrayNmColunasSaldoConsumo();
			$atributoQTDSaldo = $arraynmatributos[0];
			$atributoVALORSaldo = $arraynmatributos[1];				
			
			$filtro = $filtro . $conector . $atributoVALORSaldo . $comparar;
				
			$conector = "\n AND ";
		}
				
		$inConsultaPorSolucao = $this->inConsultaPorSolucao;
		if(isAtributoValido($inConsultaPorSolucao)){
			/*$inConsultaPorSolucao = getAtributoComoBooleano($inConsultaPorSolucao);
			$comparar = " < 0";
			if(!$inConsultaPorSolucao){
				$comparar = " >= 0";
			}
				
			$arraynmatributos = filtroManterContratoConsumoItem::getArrayNmColunasSaldoConsumo();
			$atributoQTDSaldo = $arraynmatributos[0];
			$atributoVALORSaldo = $arraynmatributos[1];
				
			$filtro = $filtro . $conector . $atributoVALORSaldo . $comparar;
		
			$conector = "\n AND ";*/
		}		
		
		$isConsultaPorSolucao = getAtributoComoBooleano($this->inConsultaPorSolucao);
				 
		if($isConsultaFiltroManter || $isConsultaPorSolucao){
			$filtrocomp = $this->getSQLFiltroAtributosComplementares();
			if(isAtributoValido($filtrocomp)){
				$filtro .= $conector  . $filtrocomp;
				$conector = "\n AND ";
			}						
		}

		//para trazer somente os registros registrados		
		//$filtro .= $conector  . "$nmTabelaSaldoConsumo.".voContratoConsumoItem::$nmAtrInArea . " IS NOT NULL ";
		
		// finaliza o filtro		
		$filtro = parent::getFiltroSQLCompleto($filtro, new voContratoEvento(), $comAtributoOrdenacao);
		
		return $filtro;
	}
	
	function getSQLFiltroAtributosComplementares(){
		if (isAtributoValido($this->vlConsumoInicial)) {
			$filtro = $filtro . $conector . voContratoConsumoItem::$nmAtrVlConsumo . " >= " . getVarComoDecimal($this->vlConsumoInicial);
			$conector = "\n AND ";
		}
		
		if (isAtributoValido($this->vlConsumoFinal)) {
			$filtro = $filtro . $conector . voContratoConsumoItem::$nmAtrVlConsumo . " <= " . getVarComoDecimal($this->vlConsumoFinal);
			$conector = "\n AND ";
		}
		
		if (isAtributoValido($this->vlPercGlosaInicial)) {
			$filtro = $filtro . $conector . voContratoConsumoItem::$nmAtrVlPercGlosa . " >= " . getVarComoDecimal($this->vlPercGlosaInicial);
			$conector = "\n AND ";
		}
		
		if (isAtributoValido($this->vlPercGlosaFinal)) {
			$filtro = $filtro . $conector . voContratoConsumoItem::$nmAtrVlPercGlosa . " <= " . getVarComoDecimal($this->vlPercGlosaFinal);
			$conector = "\n AND ";
		}
		
		$inCaracteristicas = $this->inCaracteristicas;
		$conectorSaldo = "";
		$filtroSaldo = "";
		if (isAtributoValido($inCaracteristicas)) {
			$inOrAnd = "OR";
			$strFiltroCarac = getSQLBuscarStringCampoSeparador($inCaracteristicas, voContratoConsumoItem::$nmAtrInCaracteristicas, $inOrAnd, true, true);				
			$filtro = $filtro . $conector . $strFiltroCarac;
			$conector  = "\n AND ";				
		}		
				
		$tpdocconsumo = $this->tpDocConsumo;
		if (isAtributoValido($tpdocconsumo)) {
		    $nmtabela = voContratoConsumoItem::getNmTabela();
		    $nmatribNumDoc = voContratoConsumoItem::$nmAtrNumDoc;
		    $nmatrib = voContratoConsumoItem::$nmAtrTpDoc;
		    if(!is_array($tpdocconsumo)){    			
    			$filtrotemp =  " $nmatrib = " . getVarComoString($this->tpDocConsumo);
    			
    			$sqlfiltroDocNAO_Faturado = "SELECT DISTINCT ".voContratoConsumoItem::$nmAtrNumDoc." FROM $nmtabela WHERE $nmatrib = " . getVarComoString(dominioTpDocConsumo::$CD_DOC_FATURA);
    			$sqlfiltroDocNAO_Faturado = " $nmatrib = " . getVarComoString(dominioTpDocConsumo::$CD_DOC_OS) . " AND $nmatribNumDoc NOT IN ($sqlfiltroDocNAO_Faturado)" ;
    			if($tpdocconsumo == dominioTpDocConsumo::$CD_DOC_NAO_FATURADO){    				
    				/*$ssqltemp = "SELECT DISTINCT ".voContratoConsumoItem::$nmAtrNumDoc." FROM $nmtabela WHERE $nmatrib = " . getVarComoString(dominioTpDocConsumo::$CD_DOC_FATURA);    				
    				$filtrotemp = " $nmatrib = " . getVarComoString(dominioTpDocConsumo::$CD_DOC_OS) . " AND $nmatribNumDoc NOT IN ($ssqltemp)" ;
    				$filtrotemp = "($filtrotemp)";*/
    				$filtrotemp = "($sqlfiltroDocNAO_Faturado)";
    			}elseif($tpdocconsumo == dominioTpDocConsumo::$CD_DOC_COMPROMETIDO){    			    
    			    $sqlfiltroFaturado = " $nmatrib = " . getVarComoString(dominioTpDocConsumo::$CD_DOC_FATURA);
    			    $filtrotemp = "($sqlfiltroFaturado OR ($sqlfiltroDocNAO_Faturado))";
    			}
		    }else{
		        $conectorTemp = " OR ";
		        $temDocConsumoNAOFATURADO = false;
		        foreach ($tpdocconsumo as $tpdoctemp){		            
		            //nao pega aqui o NAO FATURADO
		            if($tpdoctemp != dominioTpDocConsumo::$CD_DOC_NAO_FATURADO){
		                $filtrotemp .= " $nmatrib = " . getVarComoString($tpdoctemp) . $conectorTemp;
		            }else{
		                $temDocConsumoNAOFATURADO = true;
		            }
		        }
		        $filtrotemp = removerUltimaString($conectorTemp, $filtrotemp);
		        
		        if($temDocConsumoNAOFATURADO){
		            $ssqltemp = "SELECT DISTINCT ".voContratoConsumoItem::$nmAtrNumDoc." FROM $nmtabela WHERE $nmatrib = " . getVarComoString(dominioTpDocConsumo::$CD_DOC_FATURA);
		            $filtrotemp = "$filtrotemp OR ($nmatrib = " . getVarComoString(dominioTpDocConsumo::$CD_DOC_OS) . " AND $nmatribNumDoc NOT IN ($ssqltemp))" ;
		            $filtrotemp = "($filtrotemp)";
		            //varDumpAdmin($filtrotemp);
		        }		        
		    }
			
			$filtro = $filtro . $conector . $filtrotemp;
			$conector = "\n AND ";			
		}
			
		if (isAtributoValido($this->numDoc)) {
			$filtro = $filtro . $conector . voContratoConsumoItem::$nmAtrNumDoc . " = " . getVarComoNumero($this->numDoc);
			$conector = "\n AND ";
		}			
			
		if (isAtributoValido($this->numDocInicial)) {
			$filtro = $filtro . $conector . voContratoConsumoItem::$nmAtrNumDoc . " >= " . getVarComoNumero($this->numDocInicial);
			$conector = "\n AND ";
		}
		
		if (isAtributoValido($this->numDocFinal)) {
			$filtro = $filtro . $conector . voContratoConsumoItem::$nmAtrNumDoc . " <= " . getVarComoNumero($this->numDocFinal);
			$conector = "\n AND ";
		}
		
		$insarea = $this->inArea;
		if (isAtributoValido($this->inArea)) {
			$filtro = $filtro . $conector
			. voContratoConsumoItem::$nmAtrInArea; 
			
			$temp = " = $insarea";
			$temp = $insarea == constantes::$CD_OPCAO_NENHUM ? " IS NULL "
					: ($insarea == constantes::$CD_OPCAO_TEM?" IS NOT NULL " :$temp)
					;
					$filtro .= $temp;
					$conector  = "\n AND ";						
		}
		
		$inGlosa = $this->inGlosa;
		if ($inGlosa) {
			$filtro = $filtro . $conector
			. voContratoConsumoItem::$nmAtrVlPercGlosa;
				
			$temp = " = $inGlosa";
			$temp = $inGlosa == constantes::$CD_OPCAO_NENHUM ? " IS NULL "
					: ($inGlosa == constantes::$CD_OPCAO_TEM?" IS NOT NULL " :$temp)
					;
					$filtro .= $temp;
					$conector  = "\n AND ";
		}
		
		if (isAtributoValido($this->IdDocSEI)) {
			$filtro = $filtro . $conector . voContratoConsumoItem::$nmAtrIdDocSEI . " = " . getVarComoNumero($this->IdDocSEI);
			$conector = "\n AND ";
		}
		
		if (isAtributoValido($this->cdItemNivel2)) {
			/*$filtro = $filtro . $conector . voContratoConsumoItem::$nmAtrCdItemNivel2;			
			$temp = " = " . $this->vodemanda->cdPessoaRespUNCT;
			$temp = $this->vodemanda->cdPessoaRespUNCT == constantes::$CD_OPCAO_NENHUM?" IS NULL "
					:($this->vodemanda->cdPessoaRespUNCT == constantes::$CD_OPCAO_TEM?" IS NOT NULL ":$temp);
					$filtro .= $temp;*/
			
			$filtro = $filtro . $conector . static::getFiltroAtributoSQLIgualOuNulo(voContratoConsumoItem::$nmAtrCdItemNivel2, $this->cdItemNivel2);
			$conector = "\n AND ";				
		}		
		
		$voConsumoExcludente = $this->voConsumoExcludente;
		//$voConsumoExcludente = new voContratoConsumoItem();
		//varDumpAdmin($voConsumoExcludente->isChaveLogicaValida());
		if($voConsumoExcludente != null){
			$nmTabelaContratoConsumoItem = voContratoConsumoItem::getNmTabela();
			//$nmTabelaContratoConsumoItem = filtroManterContratoConsumoItem::$NmTabelaSaldoConsumo;
			$nmTabelaContratoConsumoItem = "$nmTabelaContratoConsumoItem.";
				
			if($voConsumoExcludente->isChaveLogicaValida()){
				$vocontrato = $voConsumoExcludente->vocontratoeventoitem->vocontratoevento->vocontrato;
				$vocontratoEventoItem = $voConsumoExcludente->vocontratoeventoitem;
				$vocontratoEvento = $voConsumoExcludente->vocontratoeventoitem->vocontratoevento;
				//$vocontratoexcludente = new vocontrato();
				$arrayBiAtributosEValoresETipo = array(
						"$nmTabelaContratoConsumoItem" . voContratoConsumoItem::$nmAtrSq => $voConsumoExcludente->sq,
			
						"$nmTabelaContratoConsumoItem" . voContratoEventoItem::$nmAtrSqLote => $vocontratoEventoItem->sqLote,
						"$nmTabelaContratoConsumoItem" . voContratoEventoItem::$nmAtrCdItem => $vocontratoEventoItem->cdItem,
			
						"$nmTabelaContratoConsumoItem" . voContratoEvento::$nmAtrSq => $vocontratoEvento->sq,
						"$nmTabelaContratoConsumoItem" . voContratoEvento::$nmAtrTp => $vocontratoEvento->tp,
			
						"$nmTabelaContratoConsumoItem" . vocontrato::$nmAtrAnoContrato => $vocontrato->anoContrato,
						"$nmTabelaContratoConsumoItem" . vocontrato::$nmAtrTipoContrato => getVarComoString($vocontrato->tipo),
						"$nmTabelaContratoConsumoItem" . vocontrato::$nmAtrCdContrato => $vocontrato->cdContrato,
						"$nmTabelaContratoConsumoItem" . vocontrato::$nmAtrCdEspecieContrato => getVarComoString($vocontrato->cdEspecie),
						"$nmTabelaContratoConsumoItem" . vocontrato::$nmAtrSqEspecieContrato => $vocontrato->sqEspecie,
				);
					
				$filtro = $filtro . $conector . getSQLComparacaoTupla($arrayBiAtributosEValoresETipo, "<>");
				$conector = "\n AND ";
			}else{
				//apenas para alguns atributos
				//$voConsumoExcludente = new voContratoConsumoItem();
				$cdespecieExcludente = $voConsumoExcludente->vocontratoeventoitem->vocontratoevento->vocontrato->cdEspecie;
				if(isAtributoValido($cdespecieExcludente)){
					//varDumpAdmin("teste");
					$filtro = $filtro . $conector . "$nmTabelaContratoConsumoItem" . vocontrato::$nmAtrCdEspecieContrato . "<>" . getVarComoString($cdespecieExcludente);
					$conector = "\n AND ";						
				}
			}
		}
		
		return $filtro;
	}
	
	/**
	 * FILTRO COMPLEMENTAR PARA SUBSTITUIR A QUERY INTERNA CHAMADA
	 * @param string $conector
	 * @return string
	 */
	function getFiltroAtributosASubstituirComplementar($conector= " WHERE "){

		$filtrotemp = $this->getSQLFiltroAtributosComplementares();
		if(isAtributoValido($filtrotemp)){
			$filtro .= $conector  . $filtrotemp;
		}		
		
		return $filtro;
	}
	
	static function getArrayNmColunasSaldoConsumo(){
		$nmTabelaContratoEventoItem = voContratoEventoItem::getNmTabela();
		$nmTabelaSaldoConsumo = filtroManterContratoConsumoItem::$NmTabelaSaldoConsumo;
		
		$atributoQTDitem = "$nmTabelaContratoEventoItem.". voContratoEventoItem::$nmAtrQtd;
		$atributoQTDitem = getSQLCOALESCE(array($atributoQTDitem,0));
		$atributoQTDconsumo = "$nmTabelaSaldoConsumo.". voContratoConsumoItem::$nmAtrQtd;
		$atributoQTDconsumo = getSQLCOALESCE(array($atributoQTDconsumo,0));
		
		$atributoVALORditem = "$nmTabelaContratoEventoItem.". voContratoEventoItem::$nmAtrVlItem;
		$atributoVALORditem = getSQLCOALESCE(array($atributoVALORditem,0));
		$atributoVALORconsumo = "$nmTabelaSaldoConsumo.". voContratoConsumoItem::$nmAtrVlConsumo;
		$atributoVALORconsumo = getSQLCOALESCE(array($atributoVALORconsumo,0));
		
		$atributoQTDSaldo = "$atributoQTDitem - $atributoQTDconsumo";
		$atributoVALORSaldo = "$atributoVALORditem - $atributoVALORconsumo";
		
		$array[] = $atributoQTDSaldo;
		$array[] = $atributoVALORSaldo;
		return $array;
	}
	
	/**
	 * retorna os atributos que serao totalizados
	 */
	function getAtributosValoresTotalizados(){
		$retorno[] = voContratoConsumoItem::$nmAtrQtd;
		$retorno[] = voContratoConsumoItem::$nmAtrVlConsumo;
		return $retorno;
	}
	
	/*static function getArraySQLOperacoesTotalizadores(){
		$array[] = "(".voContratoEventoItem::$nmAtrQtd ."-".voContratoConsumoItem::$nmAtrQtd .")";
		$array[] = "(".voContratoEventoItem::$nmAtrVlItem ."-".voContratoConsumoItem::$nmAtrVlConsumo.")";				
		return $array;		
	}*/
			
	static function getArraySQLOperacoesTotalizadores($filtro=null, $arrayParam, $validarSaldoOutraArea=null){
		$nmTabelaSaldoConsumo = filtroManterContratoConsumoItem::$NmTabelaSaldoConsumo;
		$nmTabelaSaldoConsumoOutraArea = filtroManterContratoConsumoItem::$NmTabelaSaldoConsumoOutraArea;
		
		$validarSaldoOutraArea = getAtributoComoBooleano($validarSaldoOutraArea); 
				 
		$nmTabelaSaldoConsumo = filtroManterContratoConsumoItem::$NmTabelaSaldoConsumo;		
		$nmTabelaContratoEventoItem = voContratoEventoItem::getNmTabelaStatic ( false );
				
		$colunaQTD = "$nmTabelaSaldoConsumo.".filtroManterContratoConsumoItem::$nmColQtdConsumoSaldo;		
		$colunaVL = filtroManterContratoConsumoItem::getVlOriginalExecucao($nmTabelaContratoEventoItem, $colunaQTD);
		
		//marreta para parar de debitar saldo da outra area e fazer isso manualmente - ABERRACAO
		$validarSaldoOutraArea = FALSE;
		if($validarSaldoOutraArea){						 
			// tambem diminuir eventual saldo da outra area
			$saldoQTDOutraArea = "$nmTabelaSaldoConsumoOutraArea.".filtroManterContratoConsumoItem::$nmColQtdConsumoSaldo;
			$saldoVLOutraArea = filtroManterContratoConsumoItem::getVlOriginalExecucao($nmTabelaContratoEventoItem, $saldoQTDOutraArea);
			
			$expressao = "$saldoQTDOutraArea < 0";
			$saldoQTDOutraArea = getSQLCASEBooleano($expressao, $saldoQTDOutraArea, 0);
			$saldoQTDOutraArea = "+($saldoQTDOutraArea)";
			
			$saldoVLOutraArea = getSQLCASEBooleano($expressao, $saldoVLOutraArea, 0);
			$saldoVLOutraArea = "+($saldoVLOutraArea)";
				
			//se o qtd da outra area for negativo, quer dizer que comeu saldo da primeira, dai tem q descontar
			$colunaQTD .= $saldoQTDOutraArea;
			$colunaVL .= $saldoVLOutraArea;				
		}		

		/*$nmatributoconsumoqtditem = "$nmTabelaSaldoConsumo." . voContratoConsumoItem::$nmAtrQtd;
		$nmatributoconsumoVALORitem = "$nmTabelaSaldoConsumo." . voContratoConsumoItem::$nmAtrVlConsumo;

		//se nao tiver consumo, eh pq resta o saldo todo do item
		$colunaQTD = getSQLCASEBooleano("$nmatributoconsumoqtditem IS NOT NULL", $colunaQTD, voContratoEventoItem::$nmAtrQtd);
		$colunaVL = getSQLCASEBooleano("$nmatributoconsumoVALORitem IS NOT NULL", $colunaVL, voContratoEventoItem::$nmAtrVlItem);*/
		
		$colunaQTD = "($colunaQTD)";
		$colunaVL = "($colunaVL)";	
		
		$array[] = $colunaQTD;
		$array[] = $colunaVL;
				
		return $array;
	}
	
	function getAtributoOrdenacaoDefault() {
		$nmTabelaEventoItem = voContratoEventoItem::getNmTabela();
		$retorno = "$nmTabelaEventoItem.".voContratoEventoItem::$nmAtrSqLote . " " . $this->cdOrdenacao;
		$retorno .= ",$nmTabelaEventoItem." . voContratoEventoItem::$nmAtrCdItem . " " . $this->cdOrdenacao;
		$retorno .= ",$nmTabelaEventoItem." . voContratoEvento::$nmAtrSq . " " . $this->cdOrdenacao;
		return $retorno;
	}
	
	function getAtributosOrdenacao() {
		$nmtabelaitem = voContratoEventoItem::getNmTabelaStatic($this->isHistorico());
				
		$varAtributos = array (				
				"$nmtabelaitem.".vocontrato::$nmAtrSqEspecieContrato => "Termo",
				voContratoEventoItem::$nmAtrCdItem => "Item",
				"$nmtabelaitem.".voContratoEventoItem::$nmAtrSqLote => "Lote",
				voContratoConsumoItem::$nmAtrTpDoc => "Tp.Doc",
				"$nmtabelaitem.".voContratoConsumoItem::$nmAtrDhUltAlteracao => "Dt.Registro",
				voProjetoCentralIt::$nmAtrDescricao => "Projeto",
				//voContratoConsumoItem::$nmAtrCdItemNivel2 => "Projeto", NAO ADIANTA COLOCAR PROJETO pq ele vai ordenar pelo cd dos projetos
		);
		
		if(!$this->isConsultaSaldo){
			$varAtributos1[voContratoConsumoItem::$nmAtrNumDoc] = "Num.Doc";
			
			$varAtributos = putElementoArray2NoArray1ComChaves ( $varAtributos1, $varAtributos);
			
			$varAtributos[voContratoConsumoItem::$nmAtrSq] = "Sequencial";			
			$varAtributos[voContratoConsumoItem::$nmAtrVlConsumo] = "Vl.Consumo";
		}
		
		return $varAtributos;
	}
	
	static function getVlOriginalExecucao($nmTabelaContratoEventoItem, $vlcolunaQtExecucaoOriginal){
		$retorno = "$nmTabelaContratoEventoItem.".voContratoEventoItem::$nmAtrVlUnitario
			."*"."$nmTabelaContratoEventoItem.".voContratoEventoItem::$nmAtrFator
			."* $vlcolunaQtExecucaoOriginal";
		return $retorno;
	}
	
	
	static function getQueryTabelaSaldoConsumo($filtro, $isconsultaTelaSaldo=false){
		$nmTabelaContratoEventoItem = voContratoEventoItem::getNmTabela();
		$nmTabelaContratoConsumoItem = voContratoConsumoItem::getNmTabela();
		$nmTabValorOriginal = voContratoQTDCentralIT::getNmTabela();
		$STR_SUBSTITUICAO = filtroManter::$CD_CAMPO_SUBSTITUICAO;
	
		$filtrotemp = clone $filtro;
		$tpDoc = $filtrotemp->tpDocConsumo;
		$inArea = $filtrotemp->inArea;
		//$filtrotemp = new filtroManterContratoConsumoItem();
		$filtrotemp->inArea = null;
		$filtrotemp->sqLote = inArea;
	
		//retorno principal
		$atributosRetorno = vocontrato::getAtributosChaveLogica();
		$atributosRetornoQTDOriginal = voContratoQTDCentralIT::getAtributosComIdentificacaoTabela($atributosRetorno);
		//$atributosRetorno = voContratoQTDCentralIT::getAtributosComIdentificacaoTabela($atributosRetorno);
		$atributosRetornoComplem[] = voContratoEventoItem::$nmAtrCdItem;
		$atributosRetornoComplem[] = voContratoEventoItem::$nmAtrSqLote;
	
		$nmColTpDoc = voContratoConsumoItem::$nmAtrTpDoc;
		$nmColInCaracteristicas = voContratoConsumoItem::$nmAtrInCaracteristicas;
		$atributosRetornoComplem[] = $nmColTpDoc;
	
		$atributosRetorno = array_merge($atributosRetorno,$atributosRetornoComplem);
		$atributosRetornoQTDOriginal = array_merge($atributosRetornoQTDOriginal,$atributosRetornoComplem);
		//$atributosRetornoQTDOriginal = array_merge($atributosRetornoQTDOriginal,$atributosRetornoComplem, array($nmColInCaracteristicas));
	
		$atributosEventoItem = voContratoEventoItem::getAtributosComIdentificacaoTabela($atributosRetorno);
	
		$atributosSaldo = getSQLStringFormatadaColecaoIN($atributosRetornoQTDOriginal);
		$atributosRetorno = getSQLStringFormatadaColecaoIN($atributosRetorno);
	
		$atributosEventoItem = getSQLStringFormatadaColecaoIN($atributosEventoItem);
	
		$nmColNUMDoc = voContratoConsumoItem::$nmAtrNumDoc;
		$nmColCdNivel2 = voContratoConsumoItem::$nmAtrCdItemNivel2;
		$nmColSqConsumo = voContratoConsumoItem::$nmAtrSq;
		$nmColSqEvento = voContratoEvento::$nmAtrSq;
	
		$atributosEventoItem .= $nmColAtributosConsumo;
		$groupbyItem = $atributosEventoItem;
	
		//se houve selecao no filtro pelas caracteristicas, ela tambem deve constar no groupby
		//isto porque se nao estiver no groupby, o mysql selecionara qq um e errara no JOIN da query
		$inCaracteristicas = $filtro->inCaracteristicas;
		if (isAtributoValido($inCaracteristicas)) {
			//varDumpAdmin($groupbyItem);
			$groupbyItem .= "," .voContratoConsumoItem::$nmAtrInCaracteristicas;
		}
	
		$groupbyFinal = $atributosRetorno;
	
		$nmcolQtdOriginal = voContratoQTDCentralIT::$nmAtrQtd;
		$nmcolQtdConsumo = voContratoConsumoItem::$nmAtrQtd;
		$nmcolValorConsumo = voContratoConsumoItem::$nmAtrVlConsumo;
		$nmcolQTDConsumoSaldo = filtroManterContratoConsumoItem::$nmColQtdConsumoSaldo;
			
		$atributosRetorno .= "\n,SUM($nmcolQtdOriginal) AS $nmcolQtdOriginal";
		$atributosRetorno .= "\n,SUM($nmcolQtdConsumo) AS $nmcolQtdConsumo";
		$atributosRetorno .= "\n,SUM($nmcolValorConsumo) AS $nmcolValorConsumo";
		$atributosRetorno .= "\n,SUM($nmcolQTDConsumoSaldo) AS $nmcolQTDConsumoSaldo";
			
		$atributosSaldo .= "\n,$nmcolQtdOriginal";
		$atributosSaldo .= "\n,$nmcolQtdConsumo";
		$atributosSaldo .= "\n,$nmcolValorConsumo";
		$atributosSaldo .= "\n,(". getSQLCOALESCE(array($nmcolQtdOriginal,0)) . "-$nmcolQtdConsumo) AS $nmcolQTDConsumoSaldo ";
	
		$atributosEventoItem .= "\n,".getSQLCOALESCE(array("SUM($nmcolQtdConsumo)",0),$nmcolQtdConsumo);
		$atributosEventoItem .= "\n,".getSQLCOALESCE(array("SUM($nmcolValorConsumo)",0),$nmcolValorConsumo);
	
		$filtroTabelaItemTpdDoc = $filtro->filtroChaveContrato;
		//varDumpAdmin($filtro);
		if(isAtributoValido($filtroTabelaItemTpdDoc)){
			//varDumpAdmin($filtroTabelaItemTpdDoc);
			$filtroTabelaItemTpdDoc = " WHERE $filtroTabelaItemTpdDoc";
		}
	
		$sqlTabelaContratoEventoItemTpDoc = "select 'FA' AS $nmColTpDoc, $nmTabelaContratoEventoItem.* from $nmTabelaContratoEventoItem $filtroTabelaItemTpdDoc
		\n UNION
		select 'OS' AS $nmColTpDoc, $nmTabelaContratoEventoItem.* from $nmTabelaContratoEventoItem $filtroTabelaItemTpdDoc";
			
		$nmTabTempConsumo = "TAB_TEMP_CONSUMO";
		$nmTabTempFINAL = "TAB_FINAL";
		$queryitem .= "\nSELECT $atributosEventoItem, $nmColInCaracteristicas FROM ($sqlTabelaContratoEventoItemTpDoc) $nmTabelaContratoEventoItem ";
		$queryitem .= "\n LEFT JOIN $nmTabelaContratoConsumoItem ";
		$queryitem .= "\n ON ";
		$queryitem .= "$nmTabelaContratoEventoItem." . voContratoEventoItem::$nmAtrCdItem . " = $nmTabelaContratoConsumoItem." . voContratoEventoItem::$nmAtrCdItem;
		$queryitem .= "\n AND $nmTabelaContratoEventoItem." . voContratoEventoItem::$nmAtrSqLote . " = $nmTabelaContratoConsumoItem." . voContratoEventoItem::$nmAtrSqLote;
		$queryitem .= "\n AND $nmTabelaContratoEventoItem." . "$nmColTpDoc = $nmTabelaContratoConsumoItem." . $nmColTpDoc;
			
		$queryitemContrato .= "\n AND $nmTabelaContratoEventoItem." . vocontrato::$nmAtrAnoContrato . " = $nmTabelaContratoConsumoItem." . vocontrato::$nmAtrAnoContrato;
		$queryitemContrato .= "\n AND $nmTabelaContratoEventoItem." . vocontrato::$nmAtrCdContrato . " = $nmTabelaContratoConsumoItem." . vocontrato::$nmAtrCdContrato;
		$queryitemContrato .= "\n AND $nmTabelaContratoEventoItem." . vocontrato::$nmAtrTipoContrato . " = $nmTabelaContratoConsumoItem." . vocontrato::$nmAtrTipoContrato;
		$queryitemContrato .= "\n AND $nmTabelaContratoEventoItem." . vocontrato::$nmAtrCdEspecieContrato . " = $nmTabelaContratoConsumoItem." . vocontrato::$nmAtrCdEspecieContrato;
		$queryitemContrato .= "\n AND $nmTabelaContratoEventoItem." . vocontrato::$nmAtrSqEspecieContrato . " = $nmTabelaContratoConsumoItem." . vocontrato::$nmAtrSqEspecieContrato;
		$queryitem .= $queryitemContrato;
		$queryitem .= "\n GROUP BY $groupbyItem ";
			
		//varDumpAdmin($filtroSaldoItemConsumo);
			
		$queryValores .= "\nSELECT $atributosSaldo, $nmColInCaracteristicas FROM $nmTabValorOriginal ";
		$queryValores .= "\n LEFT JOIN ($queryitem) $nmTabTempConsumo ";
		$queryValores .= "\n ON ";
		$queryValores .= "$nmTabTempConsumo." . voContratoEventoItem::$nmAtrCdItem . " = $nmTabValorOriginal." . voContratoQTDCentralIT::$nmAtrCdItem;
		$queryValores .= "\n AND $nmTabTempConsumo." . voContratoEventoItem::$nmAtrSqLote . " = $nmTabValorOriginal." . voContratoQTDCentralIT::$nmAtrInArea;
			
		$queryitemContrato = str_replace($nmTabelaContratoEventoItem, $nmTabTempConsumo, $queryitemContrato);
		$queryitemContrato = str_replace($nmTabelaContratoConsumoItem, $nmTabValorOriginal, $queryitemContrato);
		$queryValores .= $queryitemContrato;
	
		$retorno = "SELECT $atributosRetorno FROM ($queryValores) $nmTabTempFINAL ";
		//varDumpAdmin($retorno);
	
		$retorno .= $STR_SUBSTITUICAO;
		$retorno .= "\n GROUP BY $groupbyFinal";
		//$filtrotemp = new filtroManterContratoConsumoItem();
		$strASubstituir = $filtrotemp->getFiltroAtributosASubstituirComplementar();
		//varDumpAdmin($strASubstituir);
		$retorno = str_replace($STR_SUBSTITUICAO, $strASubstituir, $retorno);
	
		//varDumpAdmin($retorno);
		return $retorno;
	}
	
	static function getSQLTabelaValorConsumoPorTpDoc($filtroTabelaItemTpdDoc){
		$nmTabela = voContratoConsumoItem::getNmTabela();
		$nmTabelaContratoEventoItem = voContratoEventoItem::getNmTabela();
		//pra facilitar a localizacao da query
		$nmcolQTD = "QTD_TPDOC";		
		$nmcolQTDFim = voContratoConsumoItem::$nmAtrQtd;
		$nmcolVALOR = "VALOR_TPDOC";
		$nmcolVALORFIM = voContratoConsumoItem::$nmAtrVlConsumo;
		$nmcolTPDOC = voContratoConsumoItem::$nmAtrTpDoc;
		
		$queryFrom = " $nmTabela  ";
		
		/*$queryFrom = "$nmTabelaContratoEventoItem LEFT JOIN $nmTabela  ";
		$queryFrom .= "\n ON $nmTabelaContratoEventoItem." . vocontrato::$nmAtrAnoContrato . "=$nmTabela." . vocontrato::$nmAtrAnoContrato;
		$queryFrom .= "\n AND $nmTabelaContratoEventoItem." . vocontrato::$nmAtrCdContrato . "=$nmTabela." . vocontrato::$nmAtrCdContrato;
		$queryFrom .= "\n AND $nmTabelaContratoEventoItem." . vocontrato::$nmAtrTipoContrato . "=$nmTabela." . vocontrato::$nmAtrTipoContrato;
		$queryFrom .= "\n AND $nmTabelaContratoEventoItem." . vocontrato::$nmAtrCdEspecieContrato . "=$nmTabela." . vocontrato::$nmAtrCdEspecieContrato;
		$queryFrom .= "\n AND $nmTabelaContratoEventoItem." . vocontrato::$nmAtrSqEspecieContrato . "=$nmTabela." . vocontrato::$nmAtrSqEspecieContrato;
		$queryFrom .= "\n AND $nmTabelaContratoEventoItem." . voContratoEvento::$nmAtrTp . "=$nmTabela." . voContratoEvento::$nmAtrTp;
		$queryFrom .= "\n AND $nmTabelaContratoEventoItem." . voContratoEvento::$nmAtrSq . "=$nmTabela." . voContratoEvento::$nmAtrSq;
		$queryFrom .= "\n AND $nmTabelaContratoEventoItem." . voContratoEventoItem::$nmAtrCdItem . "=$nmTabela." . voContratoEventoItem::$nmAtrCdItem;
		$queryFrom .= "\n AND $nmTabelaContratoEventoItem." . voContratoEventoItem::$nmAtrSqLote . "=$nmTabela." . voContratoEventoItem::$nmAtrSqLote;*/		
		
		$conector = " AND ";
		if(!isAtributoValido($filtroTabelaItemTpdDoc)){
			$conector = " WHERE ";
		}
		$FILTROWHERE = $conector . $filtroTabelaItemTpdDoc;		
		
		$NMTABfINAL = "A";

		//$arraygropuby = voContratoEventoItem::getAtributosChavePrimaria();
		$arraygropuby = voContratoConsumoItem::getAtributosChavePrimaria();
		//$arraygropubyComTabela = voentidade::getAtributosComIdentificacaoTabela($arraygropuby, false, $nmTabelaContratoEventoItem);		
		//$arraygropubyComTabela[] = $nmcolTPDOC;
		$arraygropuby[] = $nmcolTPDOC;
		$arraygropuby[] = voContratoConsumoItem::$nmAtrInCaracteristicas;
		$strgroupby = getColecaoComoStringFormatada($arraygropuby);
		//$strgroupbyComTabela = getColecaoComoStringFormatada($arraygropubyComTabela);
				
		$sqltempFA = "SELECT sum($nmcolQTDFim) as $nmcolQTD,sum($nmcolVALORFIM) as $nmcolVALOR, $strgroupby FROM $queryFrom 
		$FILTROWHERE $nmcolTPDOC = 'FA' GROUP BY $strgroupby";
				
		$sqltempOS = "SELECT sum($nmcolQTDFim) as $nmcolQTD,sum($nmcolVALORFIM) as $nmcolVALOR, $strgroupby FROM $queryFrom 
		$FILTROWHERE $nmcolTPDOC = 'OS' GROUP BY $strgroupby";
		
		$sqltempB = "$sqltempOS \n\n UNION \n\n $sqltempFA";
		
		$retorno = "SELECT SUM($nmcolQTD) AS $nmcolQTDFim,SUM($nmcolVALOR) AS $nmcolVALORFIM, $strgroupby FROM ($sqltempB) $NMTABfINAL GROUP BY $strgroupby";
		
		//varDumpAdmin($retorno);
		
		return $retorno;		
	}
	
	/**
	 * funcao usada para considerar o saldo de contratos continuos
	 * @param filtroManterContratoConsumoItem $filtro
	 * @param string $isconsultaTelaSaldo
	 * @return mixed
	 */
	static function getQueryTabelaSaldoConsumoAtual($filtro, $isconsultaTelaSaldo=false){
		$nmTabelaContratoEventoItem = voContratoEventoItem::getNmTabela();
		$nmTabelaContratoConsumoItem = voContratoConsumoItem::getNmTabela();
		$nmTabValorOriginal = voContratoQTDCentralIT::getNmTabela();
		$nmTabTempConsumoPorDoc = "TAB_TEMP_CONSUMO_DOC";
		$nmTabTempConsumo = "TAB_TEMP_CONSUMO";
		$nmTabTempFINAL = "TAB_FINAL";
		$nmColCdItem = voContratoEventoItem::$nmAtrCdItem;
		
		$STR_SUBSTITUICAO = filtroManter::$CD_CAMPO_SUBSTITUICAO;
		
		$filtrotemp = clone $filtro;
		$tpDoc = $filtrotemp->tpDocConsumo;
		$inArea = $filtrotemp->inArea;
		//$filtrotemp = new filtroManterContratoConsumoItem();
		$filtrotemp->inArea = null;
		$filtrotemp->sqLote = $inArea;
		
		//retorno principal
		$atributosRetorno = vocontrato::getAtributosChaveLogica();
		$atributosContratoInfo = voContratoInfo::getAtributosChaveLogica();		
		$atributosRetornoQTDOriginal = voContratoQTDCentralIT::getAtributosComIdentificacaoTabela($atributosRetorno);			 
		
		//$atributosRetorno = voContratoQTDCentralIT::getAtributosComIdentificacaoTabela($atributosRetorno);
		$atributosRetornoComplem[] = $nmColCdItem;
		$atributosRetornoComplem[] = voContratoEventoItem::$nmAtrSqLote;
		
		$nmColTpDoc = voContratoConsumoItem::$nmAtrTpDoc;
		$nmColInCaracteristicas = voContratoConsumoItem::$nmAtrInCaracteristicas;	
		
		//$atributosRetornoEventoItem =   voentidade::getAtributosComIdentificacaoTabela($atributosRetorno, false, $nmTabTempConsumo);
				
		$atributosRetorno = array_merge($atributosRetorno,$atributosRetornoComplem);
		
		$atributosSaldo = $atributosRetornoEventoItem =   array_merge($atributosRetorno,array());
		$atributosSaldo =  voentidade::getAtributosComIdentificacaoTabela($atributosRetornoEventoItem, false, $nmTabTempConsumo);
		$atributosRetornoEventoItem =   voentidade::getAtributosComIdentificacaoTabela($atributosRetornoEventoItem, false, $nmTabTempConsumoPorDoc);
		
		//varDumpAdmin($atributosRetornoEventoItem);
		//varDumpAdmin($atributosSaldo);
		
		$atributosRetornoComplem[] = $nmColTpDoc;
		$atributosRetornoEventoItem[] = $nmColTpDoc;
		$atributosSaldo[] = $nmColTpDoc;
		$atributosRetorno[] = $nmColTpDoc;
		
		$atributosContratoInfo = array_merge($atributosContratoInfo,$atributosRetornoComplem);		
		$atributosRetornoQTDOriginal = array_merge($atributosRetornoQTDOriginal,$atributosRetornoComplem);
				 
		//$atributosSaldo = getSQLStringFormatadaColecaoIN($atributosRetornoQTDOriginal);		
		$atributosSaldo = getSQLStringFormatadaColecaoIN($atributosSaldo);				
		$atributosRetorno = getSQLStringFormatadaColecaoIN($atributosRetorno);
		$atributosContratoInfo = getSQLStringFormatadaColecaoIN($atributosContratoInfo);
		
		$atributosEventoItem = getSQLStringFormatadaColecaoIN($atributosRetornoEventoItem);		
		
		$nmColNUMDoc = voContratoConsumoItem::$nmAtrNumDoc;
		$nmColCdNivel2 = voContratoConsumoItem::$nmAtrCdItemNivel2;
		$nmColSqConsumo = voContratoConsumoItem::$nmAtrSq;
		$nmColSqEvento = voContratoEvento::$nmAtrSq;

		$groupbyItem = $atributosEventoItem;		
		
		//se houve selecao no filtro pelas caracteristicas, ela tambem deve constar no groupby
		//isto porque se nao estiver no groupby, o mysql selecionara qq um e errara no JOIN da query
		$inCaracteristicas = $filtro->inCaracteristicas;
		if (isAtributoValido($inCaracteristicas)) {
			//varDumpAdmin($groupbyItem);
			$groupbyItem .= "," .voContratoConsumoItem::$nmAtrInCaracteristicas; 
		}
		
		//$groupbyFinal = $atributosRetorno;
		$groupbyFinal = $atributosContratoInfo;		
		
		$nmcolQtdOriginal = voContratoQTDCentralIT::$nmAtrQtd; 
 		$nmcolQtdConsumo = voContratoConsumoItem::$nmAtrQtd;
 		$nmcolValorConsumo = voContratoConsumoItem::$nmAtrVlConsumo;
 		$nmcolQTDConsumoSaldo = filtroManterContratoConsumoItem::$nmColQtdConsumoSaldo;
 		$nmcolInItemCompartilhado = filtroManterContratoConsumoItem::$nmColInItemCompartilhado;
 		
 		//subtrair a diferenca da outra area apenas quando for compartilhado
 		$sqlSubtracaoCompartilhada = "(".getSQLCOALESCE(array($nmcolQtdOriginal,0)).")-$nmcolQtdConsumo";
 		$sqlSubtracaoNAOCompartilhada = "$nmcolQtdOriginal-$nmcolQtdConsumo"; 		
 		$sqlColInItemCompartilhado .= "(".getSQLCASEIsNULL($nmcolQtdOriginal, $sqlSubtracaoNAOCompartilhada, $sqlSubtracaoCompartilhada) .")";
 		
 		$atributoColInItemCompartilhado = getSQLCASEIsNULL($nmcolQtdOriginal, "'S'", "'N'", $nmcolInItemCompartilhado);
 		
 		$atributosRetorno .= "\n,SUM($nmcolQtdOriginal) AS $nmcolQtdOriginal";
 		$atributosRetorno .= "\n,SUM($nmcolQtdConsumo) AS $nmcolQtdConsumo";
 		$atributosRetorno .= "\n,SUM($nmcolValorConsumo) AS $nmcolValorConsumo";
 		$atributosRetorno .= "\n,SUM($nmcolQTDConsumoSaldo) AS $nmcolQTDConsumoSaldo";
 		$atributosRetorno .= "\n,$atributoColInItemCompartilhado";
 		
 		$atributosSaldo .= "\n,$nmcolQtdOriginal";
 		$atributosSaldo .= "\n,$nmcolQtdConsumo";
 		$atributosSaldo .= "\n,$nmcolValorConsumo";
 		 		
 		$atributosSaldo .= "\n,(".getSQLCOALESCE(array($nmcolQtdOriginal,0))."-$nmcolQtdConsumo) AS $nmcolQTDConsumoSaldo ";
 		//$atributosSaldo .= "\n,$sqlColInItemCompartilhado AS $nmcolQTDConsumoSaldo ";
 		
 		$atributosSaldo .= "\n,$atributoColInItemCompartilhado"; 		

 		$atributosEventoItem .= "\n,".getSQLCOALESCE(array("SUM($nmcolQtdConsumo)",0),$nmcolQtdConsumo);
 		$atributosEventoItem .= "\n,".getSQLCOALESCE(array("SUM($nmcolValorConsumo)",0),$nmcolValorConsumo); 
 		 		
 		$filtroTabelaItemTpdDoc = $filtro->filtroChaveContrato;
 		//varDumpAdmin($filtro);
 		if(isAtributoValido($filtroTabelaItemTpdDoc)){
 			//varDumpAdmin($filtroTabelaItemTpdDoc);
 			$filtroTabelaItemTpdDoc = " WHERE $filtroTabelaItemTpdDoc";
 		}
 			
 		/*$sqlTabelaContratoEventoItemTpDoc = "select 'FA' AS $nmColTpDoc, $nmTabelaContratoEventoItem.* from $nmTabelaContratoEventoItem $filtroTabelaItemTpdDoc
        		\n UNION
        select 'OS' AS $nmColTpDoc, $nmTabelaContratoEventoItem.* from $nmTabelaContratoEventoItem $filtroTabelaItemTpdDoc";*/
 		
 		$sqlTabelaContratoEventoItemTpDoc = STATIC::getSQLTabelaValorConsumoPorTpDoc($filtroTabelaItemTpdDoc); 		 		 		
 		
 		$queryitem .= "\nSELECT $atributosEventoItem, $nmColInCaracteristicas FROM ($sqlTabelaContratoEventoItemTpDoc) $nmTabTempConsumoPorDoc "; 		
 		 
 		$queryitem .= "\n LEFT JOIN $nmTabelaContratoEventoItem ";
 		$queryitem .= "\n ON ";
 		$queryitem .= "$nmTabelaContratoEventoItem." . voContratoEventoItem::$nmAtrCdItem . " = $nmTabTempConsumoPorDoc." . voContratoEventoItem::$nmAtrCdItem;
 		$queryitem .= "\n AND $nmTabelaContratoEventoItem." . voContratoEventoItem::$nmAtrSqLote . " = $nmTabTempConsumoPorDoc." . voContratoEventoItem::$nmAtrSqLote;
 		$queryitem .= "\n AND $nmTabelaContratoEventoItem." . voContratoEvento::$nmAtrSq . " = $nmTabTempConsumoPorDoc." . voContratoEvento::$nmAtrSq;
 		//$queryitem .= "\n AND $nmTabelaContratoEventoItem." . "$nmColTpDoc = $nmTabelaContratoConsumoItem." . $nmColTpDoc;
 		 		
 		$queryitemContrato .= "\n AND $nmTabelaContratoEventoItem." . vocontrato::$nmAtrAnoContrato . " = $nmTabTempConsumoPorDoc." . vocontrato::$nmAtrAnoContrato;
 		$queryitemContrato .= "\n AND $nmTabelaContratoEventoItem." . vocontrato::$nmAtrCdContrato . " = $nmTabTempConsumoPorDoc." . vocontrato::$nmAtrCdContrato;
 		$queryitemContrato .= "\n AND $nmTabelaContratoEventoItem." . vocontrato::$nmAtrTipoContrato . " = $nmTabTempConsumoPorDoc." . vocontrato::$nmAtrTipoContrato; 		

 		$queryitemContrato .= "\n AND $nmTabelaContratoEventoItem." . vocontrato::$nmAtrCdEspecieContrato . " = $nmTabTempConsumoPorDoc." . vocontrato::$nmAtrCdEspecieContrato;
 		$queryitemContrato .= "\n AND $nmTabelaContratoEventoItem." . vocontrato::$nmAtrSqEspecieContrato . " = $nmTabTempConsumoPorDoc." . vocontrato::$nmAtrSqEspecieContrato;
 		$queryitem .= $queryitemContrato; 

 		//artificio para resolver problam CENTRAL IT
 		//DATA 13.03.2025 ATENCAO
 		//considera apenas os termos que vieram depois do MATER, pq a gestao fez cagada considerando um contrato de servico continuo como escopo 		
 		$filtrotempocentralit = " WHERE $nmTabelaContratoEventoItem." . vocontrato::$nmAtrCdEspecieContrato . "<>" . getVarComoString(dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_MATER);
 		$queryitem .= "$filtrotempocentralit ";
 		$queryitem .= "\n GROUP BY $groupbyItem ";
 		
 		//varDumpAdmin($queryitem);				
 		
 		$queryValores .= "\nSELECT $atributosSaldo, $nmColInCaracteristicas FROM ($queryitem) $nmTabTempConsumo ";
 		$queryValores .= "\n LEFT JOIN $nmTabValorOriginal ";
 		$queryValores .= "\n ON ";
 		$queryValores .= "$nmTabTempConsumo." . voContratoEventoItem::$nmAtrCdItem . " = $nmTabValorOriginal." . voContratoQTDCentralIT::$nmAtrCdItem;
 		$queryValores .= "\n AND $nmTabTempConsumo." . voContratoEventoItem::$nmAtrSqLote . " = $nmTabValorOriginal." . voContratoQTDCentralIT::$nmAtrInArea;
 		
 		$queryitemContrato = str_replace($nmTabTempConsumoPorDoc, $nmTabTempConsumo, $queryitemContrato);
 		$queryitemContrato = str_replace($nmTabelaContratoEventoItem, $nmTabValorOriginal, $queryitemContrato);
 		$queryValores .= $queryitemContrato; 			

 		$filtrotempocentralit = " WHERE $nmTabTempConsumo." . vocontrato::$nmAtrCdEspecieContrato . "<>" . getVarComoString(dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_MATER);
 		$queryValores .= "$filtrotempocentralit "; 		
 		$retorno = "SELECT $atributosRetorno FROM ($queryValores) $nmTabTempFINAL "; 		
 		//varDumpAdmin($queryValores);
		
		$retorno .= $STR_SUBSTITUICAO;		
		$retorno .= "\n GROUP BY $groupbyFinal";
		//$filtrotemp = new filtroManterContratoConsumoItem();
		$strASubstituir = $filtrotemp->getFiltroAtributosASubstituirComplementar();
		
		//varDumpAdmin($strASubstituir);
		$retorno = str_replace($STR_SUBSTITUICAO, $strASubstituir, $retorno);
		
		//varDumpAdmin($retorno);
		return $retorno;		
	}	
	
	function getSQLFiltroSaldoItemConsumo(){
		$this->getFiltroConsultaSQL();
		$retorno = $this->filtroSaldoItemConsumo;
		$where = " WHERE ";
		if(isAtributoValido($retorno)){
			$retorno = $where . $retorno;
		}
		return $retorno;
	}
	
	function isConsultaSaldoTela(){
		return $this instanceof filtroConsultarContratoConsumoItemSaldo;
	}
		
}
?>