<?php
include_once (caminho_util . "bibliotecaSQL.php");
include_once (caminho_lib . "filtroManter.php");

class filtroManterContratoEvento extends filtroManter {

	public $nmFiltro = "filtroManterContratoEvento";
	
	static $NM_TABELA_CONTRATO_MAX = "NM_TABELA_CONTRATO_MAX";
	static $NM_TABELA_QTD_EVENTOS = "NM_TABELA_QTD_EVENTOS";
	static $NmColDtVigenciaFimTermoMAximo = "NmColDtVigenciaFimTermoMAximo";
	static $NmColQTDEventos = "NmColQTDEventos";
	
	static $ID_REQ_InTermosComEfeitos = "ID_REQ_InTermosComEfeitos";	
	static $ID_REQ_InEventosComEfeitos = "ID_REQ_InEventosComEfeitos";
	static $ID_REQ_DtReferenciaFiltro= "ID_REQ_DtReferenciaFiltro";
	static $ID_REQ_InOperadorDtReferenciaFiltro = "ID_REQ_InOperadorDtReferenciaFiltro";
	
	static $NmColDtReferencia_HojeSeNula = "NmColDtReferencia_HojeSeNula";
			
	var $voContratoEvento;
	var $cdItem;
	var $sqLote;
	var $vlUnitario;
	
	var $vlInicial;
	var $vlFinal;
	
	var $voContratoEventoATUALOpcional;
	var $voContratoExcludente;
	var $trazerSoEventos = false;
	var $dtReferenciaParaTermoAnterior;
	var $inTermosComEfeitos;
	var $inEventosComEfeitos;
	var $dtReferenciaFiltro;
	var $inOperadorDtReferenciaFiltro;
	
	function getFiltroFormulario() {
		$this->voContratoEvento = new voContratoEvento();
		$this->voContratoEvento->getDadosFormulario();
		
		$this->cdItem = @$_POST [voContratoEventoItem::$nmAtrCdItem];
		$this->vlUnitario = @$_POST [voContratoEventoItem::$nmAtrVlUnitario];
		$this->sqLote = @$_POST [voContratoEventoItem::$nmAtrSqLote];
		$this->inTermosComEfeitos = @$_POST [static::$ID_REQ_InTermosComEfeitos];
		$this->inEventosComEfeitos = @$_POST [static::$ID_REQ_InEventosComEfeitos];
		$this->dtReferenciaFiltro = @$_POST [static::$ID_REQ_DtReferenciaFiltro];
		$this->inOperadorDtReferenciaFiltro = @$_POST [static::$ID_REQ_InOperadorDtReferenciaFiltro];
		 		
		/*$this->vocontrato->cdContrato = @$_POST [vocontrato::$nmAtrCdContrato];
		$this->vocontrato->anoContrato = @$_POST [vocontrato::$nmAtrAnoContrato];
		$this->vocontrato->tipo = @$_POST [vocontrato::$nmAtrTipoContrato];
		$this->vocontrato->cdEspecie = @$_POST [vocontrato::$nmAtrCdEspecieContrato];
		$this->vocontrato->sqEspecie = @$_POST [vocontrato::$nmAtrSqEspecieContrato];*/
		
		//$this->voContratoItem->vocontrato = $this->vocontrato;
		
		if ($this->cdOrdenacao == null) {
			$this->cdOrdenacao = constantes::$CD_ORDEM_CRESCENTE;
			$this->cdAtrOrdenacao = vocontrato::$nmAtrDtAssinaturaContrato;
		}		
	}
	
	function getFiltroConsultaSQL($comAtributoOrdenacao = null) {
		$filtro = "";
		$conector = "";
		
		$nmTabela = voContratoEvento::getNmTabelaStatic ( $this->isHistorico () );
		$nmTabelaContrato = vocontrato::getNmTabela();
		$nmTabelaEventoItem = voContratoEventoItem::getNmTabelaStatic ( $this->isHistorico () );
		
		$vocontrato = $this->voContratoEvento->vocontrato;
		// seta os filtros obrigatorios
		if ($this->isSetaValorDefault ()) {
			// anoDefault foi definido como constante na index.php
			// echo "setou o ano defaul";
			;
		}
						
		if (isAtributoValido($this->cdItem)) {
		
			$filtro = $filtro . $conector . $nmTabelaEventoItem . "." . voContratoEventoItem::$nmAtrCdItem . " = " . $this->cdItem;
		
			$conector = "\n AND ";
		}
		
		if (isAtributoValido($this->vlUnitario)) {
		
			$filtro = $filtro . $conector . $nmTabelaEventoItem . "." . voContratoEventoItem::$nmAtrVlUnitario . " = " . getVarComoDecimal($this->vlUnitario);
		
			$conector = "\n AND ";
		}		
		
		if (isAtributoValido($this->sqLote)) {
		
			$filtro = $filtro . $conector . $nmTabelaEventoItem . "." . voContratoEventoItem::$nmAtrSqLote . " = " . getVarComoNumero($this->sqLote);
		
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
		
		if (isAtributoValido($this->vlInicial)){
			$filtro = $filtro . $conector . $nmTabela . "." . voContratoEvento::$nmAtrVlGlobal . " >= " . getVarComoDecimal($this->vlInicial);		
			$conector = "\n AND ";
		}
		
		if (isAtributoValido($this->vlFinal)){
			$filtro = $filtro . $conector . $nmTabela . "." . voContratoEvento::$nmAtrVlGlobal . " <= " . getVarComoDecimal($this->vlFinal);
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
		
		$inCCT = $this->voContratoEvento->inCCT;
		if (isAtributoValido($inCCT)) {
			$filtro = $filtro . $conector . $nmTabela . "." . voContratoEvento::$nmAtrInCCT . " = " . getVarComoString($inCCT);			
			$conector = "\n AND ";
		}
		
		/*$pChaveTuplaComparacaoSemSequencial = array(
				vocontrato::$nmAtrCdContrato
				,vocontrato::$nmAtrAnoContrato
				, vocontrato::$nmAtrTipoContrato);		
		if ($this->dtVigencia != null) {
			//data de vigencia tem preferencia sobre o tpvigencia, se tiver sido setado, eh desconsiderado
			//$this->tpVigencia = "";
			$isMaiorSq = false;
			$pArrayParam = array(
					$nmTabelaContrato,
					vocontrato::$nmAtrSqContrato,
					$pChaveTuplaComparacaoSemSequencial,
					$pChaveTuplaComparacaoSemSequencial,
					$this->dtVigencia,
					vocontrato::$nmAtrDtVigenciaInicialContrato,
					vocontrato::$nmAtrDtVigenciaFinalContrato,
					$isMaiorSq,
					$filtro,
					$trazerVigFutura,
			);
		
			$filtro = $filtro . $conector . getSQLDataVigenteArrayParam($pArrayParam);
		
			//echo $filtro;
			$conector = "\n AND ";
		}*/
		
		
		if (isAtributoValido($this->dtReferenciaParaTermoAnterior)) {
			$nmatributo = "$nmTabela." . voContratoEvento::$nmAtrDtReferencia;
			$nmatributoAssinatura = "$nmTabelaContrato." . vocontrato::$nmAtrDtVigenciaInicialContrato;
			$filtro = $filtro . $conector .  " (($nmatributo <= " . getVarComoData($this->dtReferenciaParaTermoAnterior) . " OR $nmatributo IS NULL)";
			//alteracao abaixo feita para resolver o problema de pegar evento retroativo, assinado com vigencia a frente - ele nao deve ser considerado
			//caso de micilene, demanda 00112/23
			$filtro .= " AND ($nmatributoAssinatura IS NULL OR $nmatributoAssinatura <= " . getVarComoData($this->dtReferenciaParaTermoAnterior) . "))";			
			$conector = "\n AND ";
		}
		
		//ATENCAO filtro alterado para resolver a validacao da prorrog Demanda: 00459/23
		//antes o operador estava = , passou a ser <=
		if (isAtributoValido($this->voContratoEvento->dtReferencia)) {
			$filtro = $filtro . $conector . $nmTabela . "." . voContratoEvento::$nmAtrDtReferencia . " <= " . getVarComoData($this->voContratoEvento->dtReferencia);
		
			$conector = "\n AND ";
		}
		
		if (isAtributoValido($this->dtReferenciaFiltro)) {
			$comparador = "<=";
			if (isAtributoValido($this->inOperadorDtReferenciaFiltro)) {
				$comparador = $this->inOperadorDtReferenciaFiltro;
			}
			$filtro = $filtro . $conector . $nmTabela . "." . voContratoEvento::$nmAtrDtReferencia . " $comparador " . getVarComoData($this->dtReferenciaFiltro);
		
			$conector = "\n AND ";
		}
				
		if (isAtributoValido($this->inTermosComEfeitos)) {
			$boolean = getAtributoComoBooleano($this->inTermosComEfeitos);
			$str = " IS NOT NULL ";
			if(!$boolean){
				$str = " IS NULL ";
			}
			$filtro = $filtro . $conector . $nmTabelaContrato . "." . vocontrato::$nmAtrDtAssinaturaContrato . $str;
		
			$conector = "\n AND ";
		}
		
		if (isAtributoValido($this->inEventosComEfeitos)) {
			//os efeitos sao importantes para determinar qd cada evento deve comecar a valer
			//so deve ser aceito evento com data nula sendo caso de existir apenas um evento praquele termo, quando a data de efeitos sera a data de inicio de vigencia do termo
			//havendo mais de um evento por termo, cada evento tera uma data de efeitos, nao sendo permitido presumir que a data de efeitos de todos eles sera a data de inicio de vigencia do termo
			//echooAdmin("teste");
			$nmtabelaQTDEventos = filtroManterContratoEvento::$NM_TABELA_QTD_EVENTOS;
			$nmatributoDtReferenciaEvento = "$nmTabela." . voContratoEvento::$nmAtrDtReferencia;
			$nmatributoDtAssinatura = "$nmtabelaQTDEventos." . vocontrato::$nmAtrDtAssinaturaContrato;
				
			$boolean = getAtributoComoBooleano($this->inEventosComEfeitos);
			$str = " IS NULL ";
			$filtrotemp = $nmatributoDtReferenciaEvento . $str;
			if($boolean){
				$str = " IS NOT NULL ";
				//se qtdeventos for igual a um, o evento sera o unico a ser considerado, portanto sendo possivel presumir que a data de inicio de vigencia do termo serah a data de efeitos
				$filtrocomplementarQTDEventos = filtroManterContratoEvento::$NmColQTDEventos . "=1";
				$filtrocomplementarQTDEventos = "($filtrocomplementarQTDEventos AND $nmatributoDtAssinatura IS NOT NULL)";
				$filtrotemp = "($nmatributoDtReferenciaEvento $str OR $filtrocomplementarQTDEventos)";
			}
			
			$filtro = $filtro . $conector . $filtrotemp;
		
			$conector = "\n AND ";
		}
		
		$vocontratoexcludente = $this->voContratoExcludente;
		if($vocontratoexcludente != null && $vocontratoexcludente->isChaveLogicaValida()){
			//$vocontratoexcludente = new vocontrato();
			$arrayBiAtributosEValoresETipo = array(
					"$nmTabela." . vocontrato::$nmAtrAnoContrato => $vocontratoexcludente->anoContrato,
					"$nmTabela." . vocontrato::$nmAtrTipoContrato => getVarComoString($vocontratoexcludente->tipo),
					"$nmTabela." . vocontrato::$nmAtrCdContrato => $vocontratoexcludente->cdContrato,
					"$nmTabela." . vocontrato::$nmAtrCdEspecieContrato => getVarComoString($vocontratoexcludente->cdEspecie),
					"$nmTabela." . vocontrato::$nmAtrSqEspecieContrato => $vocontratoexcludente->sqEspecie,
			);
		
			$filtro = $filtro . $conector . getSQLComparacaoTupla($arrayBiAtributosEValoresETipo, "<>");
			$conector = "\n AND ";
		}
				
		// finaliza o filtro		
		$filtro = parent::getFiltroSQLCompleto($filtro, new voContratoEvento(), $comAtributoOrdenacao);
		
		return $filtro;
	}
	
	function getAtributoOrdenacaoDefault() {		
		//$retorno = voContratoEvento::$nmAtrDtReferencia . " " . $this->cdOrdenacao;
		//$retorno .= "," . voContratoEvento::$nmAtrSq . " " . $this->cdOrdenacao;
		$retorno .= voContratoEvento::$nmAtrSq . " " . $this->cdOrdenacao;
		return $retorno;
	}
	
	function getAtributosOrdenacao() {
		$varAtributos = array (
				vocontrato::$nmAtrDtAssinaturaContrato => "Dt.Assinatura",
				voContratoEvento::$nmAtrDtReferencia => "Dt.Efeitos",				
				voContratoEvento::$nmAtrSq => "Sq.",
				voContratoEvento::getNmTabela() .".".voContratoEvento::$nmAtrDhUltAlteracao => "Dt.Alteracao",
		);
		return $varAtributos;
	}
		
}

?>