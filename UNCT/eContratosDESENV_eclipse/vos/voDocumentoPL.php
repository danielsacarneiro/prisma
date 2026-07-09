<?php
include_once (caminho_lib . "voentidade.php");
include_once ("voDocumento.php");

class voDocumentoPL extends voentidade {

    public voDocumento $vodoc;
    public voProcLicitatorio $voPL;
	
	// ...............................................................
	// Funcoes ( Propriedades e mÃ©todos da classe )
	function __construct($arrayChave = null) {
		parent::__construct ($arrayChave);
		$this->temTabHistorico = false;
		$this->dbprocesso = new dbDocumentoPL();
		
		// retira os atributos padrao que nao possui
		// remove tambem os que o banco deve incluir default
		$arrayAtribRemover = array (
				self::$nmAtrDhInclusao,
				self::$nmAtrDhUltAlteracao,
				self::$nmAtrCdUsuarioInclusao 
		);
		$this->removeAtributos ( $arrayAtribRemover );
		$this->varAtributosARemover = $arrayAtribRemover;
	}
	public static function getTituloJSP() {
	    return voDocumento::getTituloJSP() . " - " . voProcLicitatorio::getTituloJSP();
	}
	public static function getNmTabela() {
		return "documento_pl";
	}
	public static function getNmClassProcesso() {
		return "dbDocumentoPL";
	}
	function getValoresWhereSQLChave($isHistorico) {
		$nmTabela = $this->getNmTabelaEntidade ( $isHistorico );		
		$query .= $this->getValoresWhereSQLChaveLogicaSemSQ($isHistorico);
		
		if ($isHistorico)
			$query .= " AND " . $nmTabela . "." . self::$nmAtrSqHist . "=" . $this->sqHist;
		
		return $query;
	}
	function getValoresWhereSQLChaveLogicaSemSQ($isHistorico) {
	    $nmTabela = $this->getNmTabelaEntidade ( $isHistorico );
	    $query .= $this->vodoc->getValoresWhereSQLChaveComOutraTabela($isHistorico,$nmTabela);
	    $query .= "\n AND " . $this->voPL->getValoresWhereSQLChaveComOutraTabela($isHistorico,$nmTabela);
	    
		return $query;
	}
	static function getAtributosFilho() {
	    $retorno = static::getAtributosChavePrimaria();		
		return $retorno;
	}
	static function getAtributosChavePrimaria() {
		$retorno = voDocumento::getAtributosChavePrimaria();
		$retorno1 = voProcLicitatorio::getAtributosChavePrimaria();
		
		$retorno = array_merge( $retorno, $retorno1);
		return $retorno;
	}
	function getDadosRegistroBanco($registrobanco) {
	    $this->vodoc->getDadosBanco($registrobanco);
	    $this->voPL->getDadosBanco($registrobanco);
	}
	function getDadosFormulario() {
	    $this->vodoc->getDadosFormulario();
	    $this->voPL->getDadosFormulario();
	}
	
	function toString() {
		$retorno .= $this->vodoc->toString() . "|" . $this->voPL->toString();
		return $retorno;
	}
			
	function getValorChavePrimaria() {
		$separador = CAMPO_SEPARADOR;
		return $this->vodoc->getValorChavePrimaria(). $separador . $this->voPL->getValorChavePrimaria();
	}
	
	function getChavePrimariaVOExplode($array) {
	    $this->vodoc->getChavePrimariaVOExplode($array);
	    $tamChavesPL = sizeof(voProcLicitatorio::getAtributosChavePrimaria());
	    //retira os ultimos itens
	    $arrayresto = array_slice($array, $tamChavesPL * -1);
	    
	    $this->voPL->getChavePrimariaVOExplode($arrayresto);
	}
	function getMensagemComplementarTelaSucesso() {
	    $retorno = "Documento: " . $this->formatarCodigo () 
	    . "|PL.:" . formatarCodigoAnoComplemento($this->voPL->cd, $this->voPL->ano, $this->voPL->cdCPL."|".$this->voPL->cdModalidade);
		return $retorno;
	}
}
?>