<?php
include_once (caminho_lib . "voentidade.php");
include_once ("dbContratoExecucao.php");

class voContratoExecucao extends voentidade {
	
	var $vocontratoMOD;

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

		$this->vocontratoMOD = new voContratoModificacao();
	}
	public static function getTituloJSP() {
		return "EXECUÇÃO-CONSOLIDADA";
	}
	public static function getNmTabela() {
		return "contrato_exec";
	}
	public static function getNmClassProcesso() {
		return "dbContratoExecucao";
	}
	function getValoresWhereSQLChave($isHistorico) {
		$nmTabela = $this->getNmTabelaEntidade ( $isHistorico );
		$query = $this->getValoresWhereSQLChaveLogicaSemSQ ( $isHistorico );
		$query .= " AND " . $nmTabela . "." . voContratoModificacao::$nmAtrSq . "=" . $this->sq;
	
		if ($isHistorico)
			$query .= " AND " . $nmTabela . "." . self::$nmAtrSqHist . "=" . $this->sqHist;
	
			return $query;
	}
	
	function getValoresWhereSQLChaveLogicaContrato($isHistorico=false) {
		$nmTabela = $this->getNmTabelaEntidade ( $isHistorico );
		$query = $nmTabela . "." . voContratoModificacao::$nmAtrAnoContrato. "=" . $this->vocontratoMOD->anoContrato;
		$query .= " AND " . $nmTabela . "." . voContratoModificacao::$nmAtrCdContrato . "=" . $this->vocontratoMOD->cdContrato;
		$query .= " AND " . $nmTabela . "." . voContratoModificacao::$nmAtrTipoContrato . "=" . getVarComoString($this->vocontratoMOD->tipo);	
		return $query;
	}
	
	function getValoresWhereSQLChaveLogicaSemSQ($isHistorico) {
		$nmTabela = $this->getNmTabelaEntidade ( $isHistorico );
		$query = $nmTabela . "." . voContratoModificacao::$nmAtrAnoContrato. "=" . $this->vocontratoMOD->anoContrato;
		$query .= " AND " . $nmTabela . "." . voContratoModificacao::$nmAtrCdContrato . "=" . $this->vocontratoMOD->cdContrato;
		$query .= " AND " . $nmTabela . "." . voContratoModificacao::$nmAtrTipoContrato . "=" . getVarComoString($this->vocontratoMOD->tipo);
		$query .= " AND " . $nmTabela . "." . voContratoModificacao::$nmAtrCdEspecieContrato . "=" . getVarComoString($this->vocontratoMOD->cdEspecie);
		$query .= " AND " . $nmTabela . "." . voContratoModificacao::$nmAtrSqEspecieContrato . "=" . $this->vocontratoMOD->sqEspecie;
	
		return $query;
	}
	static function getAtributosFilho() {
		$array1 = static::getAtributosChavePrimaria();
		$array2 = array (
				voContratoModificacao::$nmAtrDtModificacao,
				voContratoModificacao::$nmAtrDtModificacaoFim,
				voContratoModificacao::$nmAtrVlGlobalAtualizado,
				voContratoModificacao::$nmAtrVlMensalAtualizado,

		);
		$retorno = array_merge($array1, $array2);

		return $retorno;
	}
	static function getAtributosChavePrimaria() {
		$retorno = array (
				voContratoModificacao::$nmAtrSq,
				voContratoModificacao::$nmAtrAnoContrato,
				voContratoModificacao::$nmAtrCdContrato,
				voContratoModificacao::$nmAtrTipoContrato,
				voContratoModificacao::$nmAtrCdEspecieContrato,
				voContratoModificacao::$nmAtrSqEspecieContrato,
		);

		return $retorno;
	}
	function getDadosRegistroBanco($registrobanco) {
		$this->vocontratoMOD->getDadosRegistroBanco($registrobanco);
	}
	
	function getDadosFormulario() {
		$this->vocontratoMOD->getDadosFormulario();
		//completa com os dados da entidade
		$this->getDadosFormularioEntidade();
	}

	function toString($completo = false) {		
		$retorno .= "Contrato:" . $this->vocontrato->getCodigoContratoFormatado($completo);
		/*if($completo){			
			if($this->tpModificacao != null){
				$retorno .= "|" . dominioTpContratoModificacao::getDescricao($this->tpModificacao);
			}
		}*/

		return $retorno;
	}

	function getValorChavePrimaria(){
		return 
		$this->vocontratoMOD->anoContrato
		. CAMPO_SEPARADOR
		. $this->vocontratoMOD->cdContrato
		. CAMPO_SEPARADOR
		. $this->vocontratoMOD->tipo
		. CAMPO_SEPARADOR
		. $this->vocontratoMOD->cdEspecie
		. CAMPO_SEPARADOR
		. $this->vocontratoMOD->sqEspecie;
	}
		
	function getChavePrimariaVOExplode($array){		
		$this->vocontrato->anoContrato = $array[0];
		$this->vocontrato->cdContrato = $array[1];
		$this->vocontrato->tipo = $array[2];
		$this->vocontrato->cdEspecie = $array[3];
		$this->vocontrato->sqEspecie = $array[4];
		
	}

	function getMensagemComplementarTelaSucesso() {
		$retorno = "Contrato-Execução: " . $this->toString(true);		
		return $retorno;
	}			
}
