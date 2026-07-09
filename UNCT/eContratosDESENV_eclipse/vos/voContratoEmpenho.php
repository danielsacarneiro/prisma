<?php
include_once (caminho_lib . "voentidade.php");
include_once (caminho_funcoes . "documento/dominioFalhaUpload.php");
include_once (caminho_funcoes . "contrato_empenho/dominioTipoContratoEmpenho.php");

class voContratoEmpenho extends voentidade {
		
	static $ID_REQ_VOCONTRATOEMPENHO_SESSAO = "ID_REQ_VOCONTRATOEMPENHO_SESSAO";
	static $ID_REQ_TextoDados = "ID_REQ_TextoDados";
	static $NmDivDadosContratoEmpenho = "NmDivDadosContratoEmpenho";
	
	static $nmAtrAno = "ctempenho_ano";
	static $nmAtrCd = "ctempenho_cd";
	static $nmAtrTipo = "ctempenho_tipo"; //NE ou NA
	static $nmAtrCdUG = "ctempenho_cdug";
	static $nmAtrNumDocCredor = "ctempenho_numdoccredor";
	static $nmAtrValor = "ctempenho_valor";	
	static $nmAtrData = "ctempenho_data";
	static $nmAtrNumDocSEI = "ctempenho_docSEI";
	
	var $ano;
	var $cd;
	var $cdUG;
	var $numDOCCredor;
	var $tipo;
	var $valor;
	
	var $data;
	var $numDocSEI;
	
	var $vocontrato;
	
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
	
		//$this->vocontrato = new vocontrato();
	}
	public static function getTituloJSP() {
		return "EMPENHO X CONTRATO";
	}
	public static function getNmTabela() {
		return "contrato_empenho";
	}
	public static function getNmClassProcesso() {
		return "dbContratoEmpenho";
	}
	function getValoresWhereSQLChave($isHistorico) {
		$nmTabela = $this->getNmTabelaEntidade ( $isHistorico );
		$query = $this->getValoresWhereSQLChaveLogicaSemSQ($isHistorico);
		$query .= " AND " . $nmTabela . "." . static::$nmAtrCd . "=" . $this->cd;
	
		if ($isHistorico)
			$query .= " AND " . $nmTabela . "." . self::$nmAtrSqHist . "=" . $this->sqHist;
	
		return $query;
	}
	function getValoresWhereSQLChaveLogicaSemSQ($isHistorico) {
		$nmTabela = $this->getNmTabelaEntidade ( $isHistorico );		
		$query .= $nmTabela . "." . static::$nmAtrAno . "=" . $this->ano;
		$query .= " AND " . $nmTabela . "." . static::$nmAtrCdUG . "=" . $this->cdUG;
		$query .= " AND " . $nmTabela . "." . static::$nmAtrTipo . "=" . getVarComoString($this->tipo);
	
		return $query;
	}
	static function getAtributosFilho() {
		$array1 = static::getAtributosChavePrimaria();		
		$array2 = static::getAtributosChaveContrato();		
		$array3 = array (
				self::$nmAtrData,
				self::$nmAtrNumDocSEI,
				static::$nmAtrNumDocCredor,
				self::$nmAtrValor,
		);
		$retorno = array_merge($array1, $array2, $array3);
		
		return $retorno;
	}
	static function getAtributosChavePrimaria() {
		$retorno = array (
				static::$nmAtrAno,
				static::$nmAtrCdUG,
				static::$nmAtrTipo,
				static::$nmAtrCd,
		);
	
		return $retorno;
	}
	static function getAtributosChaveContrato() {				
		$retorno = array (
				vocontrato::$nmAtrAnoContrato,
				vocontrato::$nmAtrCdContrato,
				vocontrato::$nmAtrTipoContrato,
				vocontrato::$nmAtrCdEspecieContrato,
				vocontrato::$nmAtrSqEspecieContrato,
		);	
		
		return $retorno;
	}	
	
	function getDadosRegistroBanco($registrobanco) {
		$this->vocontrato = new vocontrato();
		$this->vocontrato->getDadosBanco($registrobanco);
		
		$this->ano = $registrobanco[self::$nmAtrAno];
		$this->cdUG = $registrobanco[self::$nmAtrCdUG];
		$this->numDOCCredor = $registrobanco[self::$nmAtrNumDocCredor];
		$this->tipo = $registrobanco[self::$nmAtrTipo];
		$this->cd = $registrobanco[self::$nmAtrCd];
		
		$this->data = $registrobanco[self::$nmAtrData];
		$this->numDocSEI = $registrobanco[self::$nmAtrNumDocSEI];
		
		$this->valor = $registrobanco[self::$nmAtrValor];
	}
	
	function getDadosFormulario() {		
		$this->vocontrato = new vocontrato();
		$this->vocontrato->getDadosFormulario();
		
		$this->cdUG = trim(@$_POST[self::$nmAtrCdUG]);
		$this->numDOCCredor = trim(@$_POST[self::$nmAtrNumDocCredor]);
		if(isAtributoValido($this->numDOCCredor)){
			$this->numDOCCredor = documentoPessoa::getNumeroDocSemMascara($this->numDOCCredor);
		}
		
		$this->ano = trim(@$_POST[self::$nmAtrAno]);	
		$this->cd = trim(@$_POST[self::$nmAtrCd]);
		//quando o num do empenho for passado no formato efisco
		if(static::isNumEmpenhoFormatado($this->cd)){
			$this->explodeNumEmpenhoFormatado($this->cd);	
		}else{
			$this->tipo = @$_POST[self::$nmAtrTipo];				
		}
		
		$this->data = @$_POST[self::$nmAtrData];
		$this->numDocSEI = @$_POST[self::$nmAtrNumDocSEI];
		
		$this->valor = trim(@$_POST[self::$nmAtrValor]);		

		//completa com os dados da entidade
		$this->getDadosFormularioEntidade();
	}

	static function isNumEmpenhoFormatado($cd) {
		 $retorno = existeStr1NaStr2ComSeparador($cd, "NE*NA");
		return $retorno;
	}
	
	function getNumEmpenhoFormatado($comUG=false) {
		if($comUG){
			$retorno .= $this->cdUG . "-";
		}
		$retorno .= $this->ano . $this->tipo . complementarZerosAEsquerda($this->cd, 6);	
		return $retorno;
	}
	
	function explodeNumEmpenhoFormatado($empenho, $comUG=false) {
		$this->ano = substr($empenho, 0, 4);
		$this->tipo = substr($empenho, 4, 2);
		$this->cd = substr($empenho, 6, 6);
	}
	
	function toString($completo = true) {		
		$retorno .= $this->getNumEmpenhoFormatado(true);		
		$retorno .= " | Contrato:" . $this->vocontrato->toString(true);
		
		return $retorno;
	}

	function getValorChavePrimaria($comTiposExplicitos=false){		
		return $this->ano 
		. CAMPO_SEPARADOR
		. $this->cdUG
		. CAMPO_SEPARADOR
		. $this->tipo
		. CAMPO_SEPARADOR		
		. $this->cd
		. CAMPO_SEPARADOR
		. $this->vocontrato->getValorChavePrimaria()
		;
	}

	function getValorChavePrimariaTermo(){
		return $this->vocontrato->getValorChavePrimariaTermo();
	}
	
	function getChavePrimariaVOExplode($array){
		$this->ano = removerNaoNumericos($array[0]);
		$this->cdUG = removerNaoNumericos($array[1]);
		$this->tipo = $array[2];
		$this->cd = $array[3];
		$this->vocontrato = new vocontrato();
		$this->vocontrato->anoContrato = $array[4];
		$this->vocontrato->cdContrato = $array[5];
		$this->vocontrato->tipo = $array[6];
		$this->vocontrato->cdEspecie = $array[7];
		$this->vocontrato->sqEspecie = $array[8];
	}

	function getMensagemComplementarTelaSucesso() {
		$retorno = static::getTituloJSP(). ":" . $this->toString(true);
		return $retorno;
	}
	
	/**
	 * para uso da funcao listar quando a pagina de consulta eh chamada 
	 * @param string $filtro
	 * @return boolean
	 */
	
	function getArrayAtributosFiltroListar($filtro, $incluirVONaSessao=false){
		$chave = getAtributoHTMLGETouPOST("chave");
		if(isAtributoValido($chave)){
			$array = explode(constantes::$CD_CAMPO_SEPARADOR, $chave);
			$tpempenho = $array[2];
			$iscontratoempenho = array_key_exists($tpempenho, dominioTipoContratoEmpenho::getColecao());
		}
			
		$vocontratoempenho = new voContratoEmpenho();
		if($iscontratoempenho){			
			//vem do botao alterar da dtela detalhamento contratoempenho
			$vocontratoempenho->getVOExplodeChave();
			$retorno = true;
		}else{
			$vocontrato = new vocontrato();
			$vocontrato->getVOExplodeChave();			
			//pega primeiro se passou por parametro
			if(!isContratoValido($vocontrato)){
				//tenta pegar se tiver na sessao
				$vocontrato = getObjetoSessao(voContratoEmpenho::$ID_REQ_VOCONTRATOEMPENHO_SESSAO);
			}
				
			if($vocontrato != null && $incluirVONaSessao){
				//echoo("colocou veoeventonasessao $incluirVONaSessao");
				putObjetoSessao(voContratoEmpenho::$ID_REQ_VOCONTRATOEMPENHO_SESSAO, $vocontrato);
			}				
			
			$retorno = isContratoValido($vocontrato);
		}		
			
		$vocontratoempenho->vocontrato = $vocontrato;
		$filtro->vocontratoempenho =  $vocontratoempenho;
	
		return $retorno = true;
	}
	
	/*function getArrayAtributosFiltroListar($filtro, $incluirVONaSessao=false){		
		$vocontratoemp = new voContratoEmpenho();
		//pega primeiro se passou por parametro
		$vocontratoemp->getVOExplodeChave();
		$vocontrato = $vocontratoemp->vocontrato;
		
		if(!isContratoValido($vocontrato)){
			//tenta pegar se tiver na sessao
			$vocontrato = getObjetoSessao(voContratoEmpenho::$ID_REQ_VOCONTRATOEMPENHO_SESSAO);
		}
		
		if($vocontrato != null && $incluirVONaSessao){
			//echoo("colocou veoeventonasessao $incluirVONaSessao");
			putObjetoSessao(voContratoEmpenho::$ID_REQ_VOCONTRATOEMPENHO_SESSAO, $vocontrato);
		}
				
		$vocontratoemp->vocontrato = $vocontrato;
		$filtro->vocontratoempenho =  $vocontratoemp;
		
		return isContratoValido($vocontrato);
	}*/
	
	/*function normalizarValoresHTML(){
		$this->qtd = getMoeda($this->qtd);
		$this->vlUnitario = getMoeda($this->vlUnitario, 4);
		$this->fator =  getMoeda($this->fator);
		$this->vlItem  = getMoeda($this->vlItem);
	}*/	
	
}
