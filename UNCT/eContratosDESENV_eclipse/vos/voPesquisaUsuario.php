<?php
//importa o contratoeventoitem porque a maioria das coisas sao dele
include_once ("dbPesquisaUsuario.php");
//include_once (caminho_funcoes ."pesquisa_usu/dominioTipoDemanda.php");

class voPesquisaUsuario extends voentidade {

	static $nmAtrSq = "pesqusu_sq";
	static $nmAtrComentarios = "pesqusu_obs";
	static $nmAtrScore = "pesqusu_score";
	
	var $sq;
	var $score;
	var $comentarios;
	var $vodemanda;

	// ...............................................................
	// Funcoes ( Propriedades e mÃ©todos da classe )
	function __construct($arrayChave = null) {		
		parent::__construct1 ($arrayChave);
		$this->temTabHistorico = false;
		
		$arrayAtribRemover = array(
		        self::$nmAtrDhUltAlteracao,
		        self::$nmAtrCdUsuarioUltAlteracao,
		);
		
		$arrayAtribInclusaoDBDefault = array (
		        self::$nmAtrSq,
		        self::$nmAtrDhInclusao,
		);
		$this->setaAtributosRemocaoEInclusaoDBDefault($arrayAtribRemover, $arrayAtribInclusaoDBDefault);
		$this->vodemanda = new voDemanda();
		
	}
	public static function getTituloJSP() {
		return "Pesquisa Usuário";
	}
	public static function getNmTabela() {
		return "pesquisa_usu";
	}
	public static function getNmClassProcesso() {
		return "dbPesquisaUsuario";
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
		return $retorno;
	}
		
	static function getAtributosFilho() {		
		$array1 = static::getAtributosChavePrimaria();
		
		$array2 = array (
		        voDemanda::$nmAtrAno,
		        voDemanda::$nmAtrCd,
		        self::$nmAtrScore,
		        self::$nmAtrComentarios,
		);
		$retorno = array_merge($array1, $array2);
			
		return $retorno;
	}

	function getDadosRegistroBanco($registrobanco) {
		$this->sq = $registrobanco[self::$nmAtrSq];
		$this->score = $registrobanco[self::$nmAtrScore];
		$this->comentarios = $registrobanco[self::$nmAtrComentarios];
		
		$this->vodemanda->getDadosRegistroBanco($registrobanco);
	}

	function getDadosFormulario() {		
		$this->sq = @$_POST[self::$nmAtrSq];
		$this->score = @$_POST[self::$nmAtrScore];
		$this->comentarios = @$_POST[self::$nmAtrComentarios];
		
		$this->vodemanda->getDadosFormulario();
		
		//completa com os dados da entidade
		$this->getDadosFormularioEntidade();
	}

	function toString($completo = true) {
	    $retorno .= "Sq.:" . $this->sq . " |Ano.Demanda:" . $this->vodemanda->ano . " |Cd.Demanda:" . $this->vodemanda->cd;
		return $retorno;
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