<?php
include_once (caminho_lib . "voentidade.php");
include_once (caminho_funcoes . "documento/dominioFalhaUpload.php");
include_once ("voARP.php");
include_once ("dbARPItem.php");

class voARPItem extends voentidade {
	static $ID_REQ_VOARP_SESSAO = "ID_REQ_VOARP_SESSAO";
	static $NmDivDadosARPItem = "NmDivDadosARPItem";
	
	static $nmAtrSqLote = "arpitem_sqlote";
	static $nmAtrCdItem = "arpitem_cditem";
	static $nmAtrQtd = "arpitem_qtd";
	static $nmAtrVlUnitario = "arpitem_vlunitario";
	static $nmAtrFator = "arpitem_fator";
	static $nmAtrVlItem =  "arpitem_vlItem";
	
	var $cdItem;
	var $sqLote;
	var $qtd;
	var $vlUnitario;
	var $fator;
	var $vlItem;
	
	var $voarp;
	
	// ...............................................................
	// Funcoes ( Propriedades e mÃ©todos da classe )
	function __construct($arrayChave = null) {
		parent::__construct1 ($arrayChave);
		//apenas tera historico quando reajuste retroativo for incluido
		$this->temTabHistorico = false;

		$arrayAtribRemover = array (
				self::$nmAtrDhInclusao,
				self::$nmAtrCdUsuarioInclusao,
		);

		$arrayAtribInclusaoDBDefault = array (
				self::$nmAtrDhUltAlteracao
		);
		$this->setaAtributosRemocaoEInclusaoDBDefault($arrayAtribRemover, $arrayAtribInclusaoDBDefault);
	
		$this->voarp = new voARP();
	}
	public static function getTituloJSP() {
		return "ARP x ITEM";
	}
	public static function getNmTabela() {
		return "arp_item";
	}
	public static function getNmClassProcesso() {
		return "dbARPItem";
	}
	function getValoresWhereSQLChave($isHistorico) {
		$nmTabela = $this->getNmTabelaEntidade ( $isHistorico );
		$query = $this->getValoresWhereSQLChaveLogicaSemSQ($isHistorico);
		$query .= " AND " . $nmTabela . "." . static::$nmAtrSqLote . "=" . $this->sqLote;
	
		if ($isHistorico)
			$query .= " AND " . $nmTabela . "." . self::$nmAtrSqHist . "=" . $this->sqHist;
	
		return $query;
	}
	function getValoresWhereSQLChaveLogicaSemSQ($isHistorico) {
		$nmTabela = $this->getNmTabelaEntidade ( $isHistorico );		
		$query .= $this->voarp->getValoresWhereSQLChaveComOutraTabela($isHistorico, $nmTabela);
		$query .= " AND " . $nmTabela . "." . static::$nmAtrCdItem . "=" . $this->cdItem;

		return $query;
	}
	
	static function getAtributosChavePrimaria() {
		$retorno = voARP::getAtributosChavePrimaria();
		//adiciona no comeco do array
		array_unshift($retorno, static::$nmAtrCdItem);
		array_unshift($retorno, static::$nmAtrSqLote);
	
		return $retorno;
	}
	
	static function getAtributosFilho() {
		$array1 = static::getAtributosChavePrimaria();		
	
		$array2 = array (
				self::$nmAtrQtd,
				self::$nmAtrVlUnitario,
				self::$nmAtrFator,
				self::$nmAtrVlItem,
		);
		$retorno = array_merge($array1, $array2);
	
		return $retorno;
	}
	
	function getValorHTMLItemLote(){
		return getTextoHTMLNegrito($this->cdItem) . " Lote(". complementarZerosAEsquerda($this->sqLote) . ")";
	}
	
	function getValorChaveItemIsolado($separador=null){
		if(!isAtributoValido($separador)){
			$separador = constantes::$CD_CAMPO_SEPARADOR;			
		}
		return $this->cdItem . $separador. $this->sqLote;
	}
	
	static function getColecaoNomeAtributosChaveItemIsolado(){
		return array("cdItem", "sqLote");
	}
	
	function getDadosRegistroBanco($registrobanco) {
		$this->voarp = new voARP();
		$this->voarp->getDadosBanco($registrobanco);

		$this->sqLote = $registrobanco[self::$nmAtrSqLote];
		$this->cdItem = $registrobanco[self::$nmAtrCdItem];
		$this->qtd = $registrobanco[self::$nmAtrQtd];
		$this->vlUnitario = $registrobanco[self::$nmAtrVlUnitario];
		$this->fator = $registrobanco[self::$nmAtrFator];
		$this->vlItem = $registrobanco[self::$nmAtrVlItem];
	}
	
	function getDadosFormulario() {
		$this->voarp = new voARP();
		$this->voarp->getDadosFormulario();
		
		$this->sqLote = @$_POST[self::$nmAtrSqLote];
		
		$cdItem = @$_POST[self::$nmAtrCdItem];
		$cdItem = removerNaoNumericos($cdItem);
		//$cdItem = str_replace("-", "", $cdItem);		
		$this->cdItem = $cdItem;
		$this->qtd = @$_POST[self::$nmAtrQtd];
		$this->vlUnitario = @$_POST[self::$nmAtrVlUnitario];
		$this->fator = @$_POST[self::$nmAtrFator];
		$this->vlItem = @$_POST[self::$nmAtrVlItem];		

		//completa com os dados da entidade
		$this->getDadosFormularioEntidade();
	}

	function toString($completo = true) {		
		$retorno .= "Item:" . $this->cdItem;		
		$retorno .= " | ARP:" . $this->voarp->toString();
		
		return $retorno;
	}

	function getValorChavePrimaria(){		
		return $this->sqLote
		. CAMPO_SEPARADOR
		. $this->cdItem
		. CAMPO_SEPARADOR
		. $this->voarp->getValorChavePrimaria()
		;
	}
	
	function getChavePrimariaVOExplode($array){
		$this->sqLote = removerNaoNumericos($array[0]);
		$this->cdItem = removerNaoNumericos($array[1]);
		
		array_shift($array);
		array_shift($array);
		$this->voarp->getChavePrimariaVOExplode($array);
	}
	
	function getMensagemComplementarTelaSucesso() {
		$retorno = static::getTituloJSP(). ":" . $this->toString();
		return $retorno;
	}
	
	/**
	 * para uso da funcao listar quando a pagina de consulta eh chamada 
	 * @param unknown $filtro
	 * @return boolean
	 */
	function getArrayAtributosFiltroListar($filtro, $incluirVONaSessao=false){
		$vocontratoev = new voContratoEvento();
		
		$vocontrato = new vocontrato();
		//pega primeiro se passou por parametro
		$vocontrato->getVOExplodeChave();
		$vocontratoev->vocontrato = $vocontrato;
		
		if(!isContratoValido($vocontrato)){
			//tenta pegar se tiver na sessao
			$vocontratoev = getObjetoSessao(voContratoEventoItem::$ID_REQ_VOCONTRATOEVENTO_SESSAO);
			if($vocontratoev != null){
				$vocontrato = $vocontratoev->vocontrato;
			}
		}
		
		if($vocontratoev != null && $incluirVONaSessao){
			//echoo("colocou veoeventonasessao $incluirVONaSessao");
			putObjetoSessao(voContratoEventoItem::$ID_REQ_VOCONTRATOEVENTO_SESSAO, $vocontratoev);
		}
				
		$filtro->voContratoEvento =  $vocontratoev;
		
		return isContratoValido($vocontrato);
	}
	
	function normalizarValoresHTML(){
		$this->qtd = getMoeda($this->qtd);
		$this->vlUnitario = getMoeda($this->vlUnitario, 4);
		$this->fator =  getMoeda($this->fator);
		$this->vlItem  = getMoeda($this->vlItem);
	}
		
}
