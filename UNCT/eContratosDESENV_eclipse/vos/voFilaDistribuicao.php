<?php
//importa o contratoeventoitem porque a maioria das coisas sao dele
include_once ("dbFilaDistribuicao.php");
include_once (caminho_funcoes . "fila_distribuicao/dominioTpFila.php");
include_once (caminho_funcoes ."demanda/dominioTipoDemanda.php");
include_once (caminho_filtros ."filtroManterFilaDistribuicao.php");

class voFilaDistribuicao extends voentidade {

	static $nmAtrSq = "fila_sq";
	static $nmAtrIdFila = "fila_id";
	static $nmAtrTpFila = "fila_tp";
	static $nmAtrCdSetor = "fila_cdsetor";
	static $nmAtrIdUsuario = "fila_idusu";
	static $nmAtrObs = "fila_obs";
	static $nmAtrDhUltDistribuicao = "fila_dhultdistribuicao";
	
	var $sq;
	var $anoDemanda;
	var $cdDemanda;
	var $cdSetor;
	var $idfila;
	var $tpfila;
	var $idUsu;
	var $obs;
	var $dhUltDistribuicao;	

	// ...............................................................
	// Funcoes ( Propriedades e mÃ©todos da classe )
	function __construct($arrayChave = null) {		
		parent::__construct1 ($arrayChave);
		//apenas tera historico quando reajuste retroativo for incluido
		$this->temTabHistorico = false;

		/*$arrayAtribRemover = array (
				self::$nmAtrDhInclusao,
				self::$nmAtrCdUsuarioInclusao,
		);*/

		$arrayAtribInclusaoDBDefault = array (
				self::$nmAtrDhInclusao,
				self::$nmAtrDhUltAlteracao,				
		);
		$this->setaAtributosRemocaoEInclusaoDBDefault($arrayAtribRemover, $arrayAtribInclusaoDBDefault);
	}
	public static function getTituloJSP() {
		return "FILA";
	}
	public static function getNmTabela() {
		return "fila_distribuicao";
	}
	public static function getNmClassProcesso() {
		return "dbFilaDistribuicao";
	}
	function getValoresWhereSQLChave($isHistorico) {
		$nmTabela = $this->getNmTabelaEntidade ( $isHistorico );
		//$query = $this->getValoresWhereSQLChaveLogicaSemSQ($isHistorico);
		//$query .= " AND " . $nmTabela . "." . static::$nmAtrSq . "=" . $this->sq;
		
		$query .= $nmTabela . "." . static::$nmAtrSq . "=" . $this->sq;

		return $query;
	}
	/*function getValoresWhereSQLChaveLogicaSemSQ($isHistorico) {
		$nmTabela = $this->getNmTabelaEntidade ( $isHistorico );
		$query .= "$nmTabela." . static::$nmAtrCdSetor . "=" . $this->cdSetor;
		$query .= " AND $nmTabela." . static::$nmAtrIdFila . "=" . getVarComoString($this->idfila);
		$query .= " AND $nmTabela." . static::$nmAtrTpFila . "=" . getVarComoString($this->tpfila);
		$query .= " AND $nmTabela." . static::$nmAtrIdUsuario . "=" . $this->idUsu;

		return $query;
	}*/
	static function getAtributosChavePrimaria() {
		$retorno = array(static::$nmAtrSq);	
		/*$retorno[] = static::$nmAtrCdSetor;
		$retorno[] = static::$nmAtrIdFila;
		$retorno[] = static::$nmAtrTpFila;*/
		return $retorno;
	}
	
	static function getAtributosChaveLogica() {	
		$retorno = array (
				self::$nmAtrCdSetor,
				self::$nmAtrIdFila,
				self::$nmAtrTpFila,
				self::$nmAtrIdUsuario,
		);
	
		return $retorno;
	}
	
	static function getAtributosFilho() {		
		$array1 = static::getAtributosChaveLogica();
		
		$array2 = array (
				self::$nmAtrDhUltDistribuicao,
				self::$nmAtrObs,
		);
		$retorno = array_merge($array1, $array2);
		
		//adiciona no comeco
		$retorno = array_merge(array(voDemanda::$nmAtrAno, voDemanda::$nmAtrCd), $retorno);
	
		return $retorno;
	}

	function getDadosRegistroBanco($registrobanco) {
		$this->sq = $registrobanco[self::$nmAtrSq];
		$this->anoDemanda = $registrobanco[voDemanda::$nmAtrAno];
		$this->cdDemanda = $registrobanco[voDemanda::$nmAtrCd];
		
		$this->cdSetor = $registrobanco[self::$nmAtrCdSetor];
		$this->idfila = $registrobanco[self::$nmAtrIdFila];
		$this->tpfila = $registrobanco[self::$nmAtrTpFila];
		$this->idUsu = $registrobanco[self::$nmAtrIdUsuario];
		$this->dhUltDistribuicao = $registrobanco[self::$nmAtrDhUltDistribuicao];
		$this->obs = $registrobanco[self::$nmAtrObs];
	}

	function getDadosFormulario() {		
		$this->sq = @$_POST[self::$nmAtrSq];
		$this->anoDemanda = @$_POST[voDemanda::$nmAtrAno];
		$this->cdDemanda = @$_POST[voDemanda::$nmAtrCd];
		
		$this->cdSetor = @$_POST[self::$nmAtrCdSetor];
		$this->idfila = @$_POST[self::$nmAtrIdFila];
		$this->tpfila = @$_POST[self::$nmAtrTpFila];
		$this->idUsu = @$_POST[self::$nmAtrIdUsuario];
		$this->dhUltDistribuicao = @$_POST[self::$nmAtrDhUltDistribuicao];
		$this->obs = @$_POST[self::$nmAtrObs];
		
		//completa com os dados da entidade
		$this->getDadosFormularioEntidade();
	}

	function toString($completo = true) {
		$retorno .= "Sq.:" . $this->sq;
		$retorno .= "|Setor:" . $this->cdSetor;
		$retorno .= "|id.Fila:" . $this->idfila;
		$retorno .= "|tp.Fila:" . $this->tpfila;
		$retorno .= "|Usu:" . $this->idUsu;
		$retorno .= " |Ult.Distrib: ". $this->dhUltDistribuicao;

		return $retorno;
	}
	
	function isFilaValida(){
		return isAtributoValido($this->cdSetor) && isAtributoValido($this->idfila) && isAtributoValido($this->tpfila) && isAtributoValido($this->idUsu);    
	}

	function getValorChavePrimaria(){
		return $this->sq 
		/*. constantes::$CD_CAMPO_SEPARADOR . $this->cdSetor 
		. constantes::$CD_CAMPO_SEPARADOR . $this->idfila
		. constantes::$CD_CAMPO_SEPARADOR . $this->tpfila*/
		;
	}

	function getChavePrimariaVOExplode($array){
		//varDumpAdmin($array);		
		$this->sq = $array[0];	
		/*$this->cdSetor = $array[1];
		$this->idfila = $array[2];
		$this->tpfila = $array[3];*/
	}

	function getMensagemComplementarTelaSucesso() {
		$retorno = static::getTituloJSP(). ":" . $this->toString(true);
		return $retorno;
	}
}