<?php
include_once (caminho_lib . "voentidade.php");
include_once(caminho_funcoes. "contrato_evento/dominioTipoContratoEvento.php");
include_once(caminho_funcoes. "contrato_evento/dominioCaracteristicasContratoEvento.php");
include_once ("dbContratoEvento.php");

class voContratoEvento extends voentidade {
	
	static $ID_REQ_VOCONTRATOEVENTO_BASE = "ID_REQ_VOCONTRATOEVENTO_BASE";
	
	static $ID_REQ_TIPO_SIMULACAO = "ID_REQ_TIPO_SIMULACAO";
	static $CD_FUNCAO_SITUACAO_CONTRATO = "CD_FUNCAO_SITUACAO_CONTRATO";
	static $nmAtrSq = "ctevent_sq"; //o sq existe para nao colocar a data de efeitos na chave primaria
	static $nmAtrTp = "ctevent_tp";
	static $nmAtrDtReferencia = "ctevent_dtreferencia";
	static $nmAtrInCCT = "ctevent_in_cct";
	static $nmAtrVlMensal =  "ctevent_vlmensal";
	static $nmAtrVlGlobal =  "ctevent_vlglobal";
	static $nmAtrVlIndice =  "ctevent_vlindice";
	static $nmAtrInCaracteristicas =  "ctevent_in_caracteristicas";	
	
	
	var $sq; //permite ter mais de um reajuste por termo, por ex
	var $tp;
	var $dtReferencia;
	var $vlMensal;
	var $vlGlobal;
	var $vlIndice;
	var $inCaracteristicas;
	var $inCCT;
	
	var $vocontrato;

	// ...............................................................
	// Funcoes ( Propriedades e mÃ©todos da classe )
	function __construct($arrayChave = null, $isabrirconexao=true) {
	    parent::__construct2 ($arrayChave, $isabrirconexao);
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

		//$this->vocontrato = new vocontrato();
	}
	public static function getTituloJSP() {
		return "CONTRATO (EVENTO)";
	}
	public static function getNmTabela() {
		return "contrato_evento";
	}
	public static function getNmClassProcesso() {
		return "dbContratoEvento";
	}
	function getValoresWhereSQLChave($isHistorico, $comNomeTabela=true, $removerSqEventoSenulo=false) {
	    if($comNomeTabela){
	        $nmTabela = $this->getNmTabelaEntidade ( $isHistorico );
	        $nmTabela = "$nmTabela.";
	    }
		
		$query = $this->getValoresWhereSQLChaveLogicaSemSQ ( $isHistorico, $comNomeTabela);
		if(!($removerSqEventoSenulo && !isAtributoValido($this->sq))){
		    $query .= " AND " . $nmTabela . self::$nmAtrSq . "=" . $this->sq;
		}		
	
		if ($isHistorico)
			$query .= " AND " . $nmTabela . self::$nmAtrSqHist . "=" . $this->sqHist;
	
		return $query;
	}
	
	function __clone(){
		if($this->vocontrato != null){
			$this->vocontrato = clone $this->vocontrato;
		}
	}
	
	function getValoresWhereSQLChaveLogicaSemSQ($isHistorico, $comNomeTabela=true) {
	    if($comNomeTabela){
	        $nmTabela = $this->getNmTabelaEntidade ( $isHistorico );
	        $nmTabela = "$nmTabela.";
	    }
		
		$query = $nmTabela . vocontrato::$nmAtrAnoContrato . "=" . $this->vocontrato->anoContrato;
		$query .= " AND " . $nmTabela . vocontrato::$nmAtrCdContrato . "=" . $this->vocontrato->cdContrato;
		$query .= " AND " . $nmTabela . vocontrato::$nmAtrTipoContrato . "=" . getVarComoString($this->vocontrato->tipo);
		$query .= " AND " . $nmTabela . vocontrato::$nmAtrCdEspecieContrato . "=" . getVarComoString($this->vocontrato->cdEspecie);
		$query .= " AND " . $nmTabela . vocontrato::$nmAtrSqEspecieContrato . "=" . getVarComoNumero($this->vocontrato->sqEspecie);
		$query .= " AND " . $nmTabela . voContratoEvento::$nmAtrTp . "=" . getVarComoNumero($this->tp);
			
		return $query;
	}
	
	static function getAtributosFilho() {
		$array1 = static::getAtributosChavePrimaria();
		
		$array2 = array (
				self::$nmAtrInCaracteristicas,
				self::$nmAtrDtReferencia,
				self::$nmAtrInCCT,
				self::$nmAtrVlMensal,
				self::$nmAtrVlGlobal,
				self::$nmAtrVlIndice,
		);
		$retorno = array_merge($array1, $array2);
		
		return $retorno;
	}
	
	static function defineChave(){
		$array[static::$nmAtrSq] = "sq";
		$array[static::$nmAtrTp] = "tp";
		$array1 = vocontrato::defineChave();		
		$retorno = array_merge_keys($array, $array1);
		
		return $retorno;
	}
	
	static function getAtributosChavePrimaria() {
		$retorno = array (
				self::$nmAtrSq,
				self::$nmAtrTp,
				vocontrato::$nmAtrAnoContrato,
				vocontrato::$nmAtrCdContrato,
				vocontrato::$nmAtrTipoContrato,
				vocontrato::$nmAtrCdEspecieContrato,
				vocontrato::$nmAtrSqEspecieContrato,
		);

		return $retorno;
	}
	function setVOContrato($vocontrato, $comdadosExtras = true) {
		//$vocontrato = new vocontrato;
		$this->vocontrato = clone $vocontrato;
		if($comdadosExtras){
			$this->dtReferencia = $vocontrato->dtVigenciaInicial;
			$this->vlMensal = $vocontrato->vlMensalSQL;
			$this->vlGlobal = $vocontrato->vlGlobalSQL;
		}
	}
	
	function getDadosRegistroBanco($registrobanco) {
		$this->vocontrato = new vocontrato();
		$this->vocontrato->getDadosBanco($registrobanco);
		$this->sq = $registrobanco[self::$nmAtrSq];
		$this->tp = $registrobanco[self::$nmAtrTp];
		
		$this->dtReferencia = $registrobanco[self::$nmAtrDtReferencia];
		$this->vlMensal = $registrobanco[self::$nmAtrVlMensal];
		$this->vlGlobal = $registrobanco[self::$nmAtrVlGlobal];
		$this->vlIndice = $registrobanco[self::$nmAtrVlIndice];
		$this->inCaracteristicas = $registrobanco[self::$nmAtrInCaracteristicas];
		if(!isAtributoValido($this->inCaracteristicas)){
			//tenta pegar de outro campo
			$this->inCaracteristicas = $registrobanco[filtroManterContratoEventoItem::$nmColInCaracteristicasEvento];
		}
		$this->inCCT = $registrobanco[self::$nmAtrInCCT];
	}
	
	function getDadosFormulario() {
		$this->vocontrato = new vocontrato();
		$this->vocontrato->getDadosFormulario();
		$this->sq = @$_POST[self::$nmAtrSq];
		$this->tp = @$_POST[self::$nmAtrTp];
		
		$this->dtReferencia = @$_POST[self::$nmAtrDtReferencia];
		$this->vlMensal= @$_POST[self::$nmAtrVlMensal];
		$this->vlGlobal = @$_POST[self::$nmAtrVlGlobal];
		$this->inCCT = @$_POST[self::$nmAtrInCCT];
		$this->vlIndice = @$_POST[self::$nmAtrVlIndice];
		
		$this->inCaracteristicas = $_POST[self::$nmAtrInCaracteristicas];
		if(is_array($this->inCaracteristicas)){
			$this->inCaracteristicas = static::getArrayComoStringCampoSeparador($this->inCaracteristicas);
		}
		//completa com os dados da entidade
		$this->getDadosFormularioEntidade();
	}

	function toString($completo = true) {
		$retorno .= "Sq.('".$this->sq."')|Tp.:" . dominioTipoContratoEvento::getDescricao($this->tp);		
		$retorno .= " | Contrato:" . $this->vocontrato->getCodigoContratoFormatado($completo);

		return $retorno;
	}

	function getValorChavePrimaria($comTiposExplicitos=false){
		/*return $this->vocontrato->anoContrato
		. CAMPO_SEPARADOR
		. $this->vocontrato->cdContrato
		. CAMPO_SEPARADOR
		. $this->vocontrato->tipo
		. CAMPO_SEPARADOR
		. $this->sq;*/
		
		$tipo = $this->vocontrato->tipo;
		if($comTiposExplicitos){
			$tipo = getVarComoString($tipo);
		}
		
		return $this->sq 
		. CAMPO_SEPARADOR
		. $this->tp
		. CAMPO_SEPARADOR
		. $this->vocontrato->anoContrato
		. CAMPO_SEPARADOR
		. $this->vocontrato->cdContrato
		. CAMPO_SEPARADOR
		. $tipo
		. CAMPO_SEPARADOR
		. $this->vocontrato->cdEspecie
		. CAMPO_SEPARADOR
		. $this->vocontrato->sqEspecie
		;
		
	}

	function getValorChavePrimariaTermo(){
		return $this->vocontrato->anoContrato
		. CAMPO_SEPARADOR
		. $this->vocontrato->cdContrato
		. CAMPO_SEPARADOR
		. $this->vocontrato->tipo
		. CAMPO_SEPARADOR
		. $this->vocontrato->cdEspecie
		. CAMPO_SEPARADOR
		. $this->vocontrato->sqEspecie;
	}
	
	function getChavePrimariaVOExplode($array){
		$this->sq = $array[0];
		$this->tp = $array[1];
		$this->vocontrato = new vocontrato();
		$this->vocontrato->anoContrato = $array[2];
		$this->vocontrato->cdContrato = $array[3];
		$this->vocontrato->tipo = $array[4];
		$this->vocontrato->cdEspecie = $array[5];
		$this->vocontrato->sqEspecie = $array[6];
	}

	function getMensagemComplementarTelaSucesso() {
		$retorno = static::getTituloJSP() . ":" . $this->toString(true);
		return $retorno;
	}
	
	function getValoresAtributosObrigatorios(){
		$retorno = array(
				"Dt.Referencia" => $this->dtReferencia,
				"Vl.Global" => $this->vlGlobal,
				"In.CCT" => $this->inCCT,
		);
	
		$retorno = $this->getValoresAtributosObrigatoriosPorEntidade($retorno);
	
		return $retorno;
	}
	
	function getDSTipo($isHtml=false){
		$cd = $this->tp;
		$ds = dominioTipoContratoEvento::getDescricao($cd);
		if($isHtml){
			$ds = getTextoHTMLDestacado($ds, dominioTipoContratoEvento::getCorTipoEvento($cd), false);
		}
		
		if($cd == dominioTipoContratoEvento::$CD_TIPO_REAJUSTE){			
			$dsIndice = "";
			$isCCT = $this->inCCT == "S";
			if($isCCT){
				$dsIndice = "CCT";
			}else{
				$dsIndice = "Índice";
				//$separador="<br>";
			}
				
			$ds = "$ds".$separador."($dsIndice)";
		}		
				
		return $ds;
	}
	
	/**
	 * funcao usada para listar qq registro que tenha o VO como origem
	 * ver metodo getArrayAtributosFiltroListarVOEntidade no voentidade
	 * @return NULL[]
	 */
	function getArrayAtributosFiltroListar($filtro){
		$chave = getAtributoHTMLGETouPOST("chave");
		$nmVO = getAtributoHTMLGETouPOST("nmVO");
		
		//echooAdmin("CHAVE $chave");
		if(isAtributoValido($chave)){
			//eh pq a chave ja eh de um evento
			if($nmVO == voContratoEvento::getNmTabelaStatic(false)){
				$vocontratoeventosessao = new voContratoEvento();
				$vocontratoeventosessao->getVOExplodeChave();
				$vocontrato = $vocontratoeventosessao->vocontrato;
			}else{
				$vocontratoinfo = new voContratoInfo();
				$vocontratoinfo->getVOExplodeChave();
				$vocontratoeventosessao = new voContratoEvento();
				$vocontratoeventosessao->vocontrato = $vocontrato = $vocontratoinfo->getVOContrato(null, false);
			}
		}else{
			$vocontratoeventosessao = getObjetoSessao(voContratoEventoItem::$ID_REQ_VOCONTRATOEVENTO_SESSAO);
			if($vocontratoeventosessao != null){
				/*$vocontratoeventosessao->tp = null;
				$vocontratoeventosessao->sq = null;*/
				$vocontrato = $vocontratoeventosessao->vocontrato;
				$vocontratoeventosessao->sq = null;
				$vocontratoeventosessao->tp = null;
			}
		}
		$datahoje = getAtributoHTMLGETouPOST("datahoje");
		$isdatahoje = getAtributoComoBooleano($datahoje);
		if($isdatahoje){
			$filtro->dtReferenciaFiltro = getDataHoje();
		}
		//$vocontratoeventosessao = new voContratoEvento();
		$filtro->voContratoEvento = $vocontratoeventosessao;
		//var_dump($vocontrato);
		return isContratoValido($vocontrato);
	}
	
	/**
	 * deve conter todos os atributos do VO
	 * vai complementando qd necessario
	 * @return string[]|string[][]|NULL[][]
	 */
	static function getColecaoColunasEAtributos(){		
		//var $dtAssinaturaSQL;
		$retorno[vocontrato::$nmAtrAnoContrato] = array("anoContrato", "Ano.Contrato", dominioTpDadosSQL::$CD_TP_DADO_NUMERO);
		$retorno[vocontrato::$nmAtrCdContrato] = array("cdContrato", "Cd.Contrato", dominioTpDadosSQL::$CD_TP_DADO_NUMERO);
		$retorno[vocontrato::$nmAtrTipoContrato] = array("tipo", "Tp.Contrato", dominioTpDadosSQL::$CD_TP_DADO_STRING);
		$retorno[vocontrato::$nmAtrCdEspecieContrato] = array("cdEspecie", "Cd.Especie", dominioTpDadosSQL::$CD_TP_DADO_STRING);
		$retorno[vocontrato::$nmAtrSqEspecieContrato] = array("sqEspecie", "Sq.Especie", dominioTpDadosSQL::$CD_TP_DADO_NUMERO);		
		
		return $retorno;
	}
	
		
}
