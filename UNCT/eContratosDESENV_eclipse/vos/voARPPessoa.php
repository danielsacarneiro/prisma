<?php
include_once("vopessoa.php");
include_once("voARP.php");

Class voARPPessoa extends voentidade{
	 	
	var $vopessoa = "";
	var $voarp = "";
	var $dbprocesso = "";

	// ...............................................................
	// Funcoes ( Propriedades e mÃ©todos da classe )

	function __construct() {
		parent::__construct();
		$this->temTabHistorico = false;
		
		$arrayAtribRemover = array (
				self::$nmAtrDhUltAlteracao,
				self::$nmAtrCdUsuarioUltAlteracao,
		);
		
		$arrayAtribInclusaoDBDefault = array (
				self::$nmAtrDhInclusao
		);
		
		$this->vopessoa = new vopessoa();
		$this->voarp = new voARP();
		
		$this->setaAtributosRemocaoEInclusaoDBDefault($arrayAtribRemover, $arrayAtribInclusaoDBDefault);
	}
	 
	public static function getTituloJSP(){
		return  "ARP - PESSOA";
	}

	public static function getNmTabela(){
		return  "arp_docpessoa";
	}

	public static function getNmClassProcesso(){
		return  "dbARPPessoa";
	}

	function getValoresWhereSQLChave($isHistorico){
		$nmTabela = self::getNmTabelaStatic($isHistorico);
		$query =  $nmTabela . "." . self::$nmAtrAnoDemanda . "=" . $this->anoDemanda;
		$query .= " AND " . $nmTabela . "." . self::$nmAtrCdDemanda . "=" . $this->cdDemanda;
		$query .= " AND " . $nmTabela . "." . vocontrato::$nmAtrAnoContrato . "=" . $this->voContrato->anoContrato;
		$query .= " AND " . $nmTabela . "." . vocontrato::$nmAtrCdContrato . "=" . $this->voContrato->cdContrato;
		$query .= " AND " . $nmTabela . "." . vocontrato::$nmAtrTipoContrato . "=" . getVarComoString($this->voContrato->tipo);
		$query .= " AND " . $nmTabela . "." . vocontrato::$nmAtrCdEspecieContrato . "=" . getVarComoString($this->voContrato->cdEspecie);
		$query .= " AND " . $nmTabela . "." . vocontrato::$nmAtrSqEspecieContrato . "=" . $this->voContrato->sqEspecie;

		if($isHistorico)
			$query.= " AND ". $nmTabela . "." . self::$nmAtrSqHist . "=" . $this->sqHist;

			return $query;
	}

	static function getAtributosChavePrimaria(){
		$retorno = array(
				self::$nmAtrAnoDemanda,
				self::$nmAtrCdDemanda,
				vocontrato::$nmAtrAnoContrato,
				vocontrato::$nmAtrTipoContrato,
				vocontrato::$nmAtrCdEspecieContrato,
				vocontrato::$nmAtrCdContrato,
				vocontrato::$nmAtrSqEspecieContrato
		);		
		return $retorno;		
	}
	
	static function getAtributosFilho() {
		$retorno = static::getAtributosChavePrimaria();	
		return $retorno;
	}
	
	function getDadosRegistroBanco($registrobanco){
		//as colunas default de voentidade sao incluidas pelo metodo getDadosBanco do voentidade

		$this->cdDemanda = $registrobanco[self::$nmAtrCdDemanda];
		$this->anoDemanda  = $registrobanco[self::$nmAtrAnoDemanda];
		
		$this->voContrato = new vocontrato();
		$this->voContrato->cdContrato = $registrobanco[self::$nmAtrCdContrato];
		$this->voContrato->anoContrato = $registrobanco[self::$nmAtrAnoContrato];
		$this->voContrato->tipo = $registrobanco[self::$nmAtrTipoContrato];		
		$this->voContrato->sqEspecie	 = $registrobanco[self::$nmAtrSqEspecieContrato];
		$this->voContrato->cdEspecie	 = $registrobanco[self::$nmAtrCdEspecieContrato];
		$this->voContrato->sq = $registrobanco[vocontrato::$nmAtrSqContrato];
		
		//echo "cd contrato = " . $this->voContrato->cdContrato; 
	}

	function getDadosFormulario(){		
		$this->cdDemanda = @$_POST[self::$nmAtrCdDemanda];
		$this->anoDemanda  = @$_POST[self::$nmAtrAnoDemanda];
		
		if(@$_POST[vocontrato::getNmTabela()] != null){
			$chave = @$_POST[vocontrato::getNmTabela()];
			$voContrato = new vocontrato();
			$voContrato->getChavePrimariaVOExplodeParam($chave);
			$this->voContrato = $voContrato;
		}
		
	}
	
	function getVODemandaChave(){
		$array = array($this->anoDemanda, $this->cdDemanda);
		$voDemanda = new voDemanda($array);
		return $voDemanda;
	}
	 
	function toString(){
		$retorno.= $this->anoDemanda;
		$retorno.= "," . $this->cdDemanda;
		$retorno.= "," . $this->voContrato->getValorChavePrimaria();
		return $retorno;
	}

	function getValorChavePrimaria(){
		return $this->anoDemanda
		. CAMPO_SEPARADOR
		. $this->cdDemanda
		. CAMPO_SEPARADOR
		. $this->voContrato->getValorChaveHTML();
	}

	function getChavePrimariaVOExplode($array){
		//se mudar a ordem, lembrar de mudar no voContratoLicon
		$this->anoDemanda = $array[0];
		$this->cdDemanda = $array[1];		
		
		$this->voContrato->anoContrato = $array[3];
		$this->voContrato->cdContrato = $array[4];
		$this->voContrato->tipo = $array[5];
		$this->voContrato->cdEspecie = $array[6];		
		$this->voContrato->sqEspecie = $array[7];
	}

}
?>