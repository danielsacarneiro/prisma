<?php
include_once (caminho_lib . "voentidade.php");
include_once (caminho_funcoes . "documento/dominioFalhaUpload.php");
include_once ("dbContratoEventoItem.php");
include_once ("voContratoEvento.php");
include_once ("voContratoConsumoItem.php");

class voContratoQTDCentralIT extends voentidade {
		
	static $nmAtrInArea = "ctcentralqtd_inarea";
	static $nmAtrSqLote = "ctcentralqtd_sqlote";
	static $nmAtrCdItem = "ctcentralqtd_cditem";
	static $nmAtrCdItemContrato = "ctcentralqtd_cditemct";
	static $nmAtrQtd = "ctcentralqtd_qtd";
	static $nmAtrVL = "ctcentralqtd_vl";
	static $nmAtrTpFonteRecurso = "ctcentralqtd_tpfonte";
	
	var $cdItemContrato;
	var $cdItem;
	var $sqLote;
	var $qtd;
	var $inArea;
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
	
		$this->vocontrato = new vocontrato();
	}
	public static function getTituloJSP() {
		return "CONTRATO ORIGINAL POR AREA CENTRAL IT";
	}
	public static function getNmTabela() {
		return "QTDORIG_CTCENTRALIT";
	}
	public static function getNmClassProcesso() {
		return "dbContratoEventoItem";
	}
	function getValoresWhereSQLChave($isHistorico) {
		$nmTabela = $this->getNmTabelaEntidade ( $isHistorico );
		$query = $this->getValoresWhereSQLChaveLogicaSemSQ($isHistorico);
		/*$query .= " AND " . $nmTabela . "." . static::$nmAtrSqLote . "=" . $this->sqLote;
	
		if ($isHistorico)
			$query .= " AND " . $nmTabela . "." . self::$nmAtrSqHist . "=" . $this->sqHist;*/
	
		return $query;
	}
	function getValoresWhereSQLChaveLogicaSemSQ($isHistorico) {
		$nmTabela = $this->getNmTabelaEntidade ( $isHistorico );		
		$query .= $nmTabela . "." . static::$nmAtrInArea . "=" . $this->inArea;
		$query .= " AND " . $nmTabela . "." . static::$nmAtrCdItem . "=" . $this->cdItem;
		$query .= " AND " . $nmTabela . "." . static::$nmAtrCdItemContrato . "=" . $this->cdItemContrato;
		$query .= " AND " . $nmTabela . "." . static::$nmAtrSqLote . "=" . $this->sqLote;
	
		return $query;
	}
	static function getAtributosFilho() {
		$array1 = static::getAtributosChavePrimaria();
		
		$array2 = array (
				static::$nmAtrQtd,
		);
		$retorno = array_merge($array1, $array2);
		
		return $retorno;
	}
	static function getAtributosChavePrimaria() {		
		$retorno = array (
				static::$nmAtrInArea,
				static::$nmAtrCdItemContrato,
				static::$nmAtrCdItem,
				static::$nmAtrSqLote,
		);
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
		$this->vocontratoevento = new voContratoEvento();
		$this->vocontratoevento->getDadosBanco($registrobanco);

		$this->sqLote = $registrobanco[self::$nmAtrSqLote];
		$this->cdItem = $registrobanco[self::$nmAtrCdItem];
		$this->qtd = $registrobanco[self::$nmAtrQtd];
		$this->vlUnitario = $registrobanco[self::$nmAtrVlUnitario];
		$this->fator = $registrobanco[self::$nmAtrFator];
		$this->vlItem = $registrobanco[self::$nmAtrVlItem];
	}
	
	function getDadosFormulario() {
		$this->vocontratoevento = new voContratoEvento();
		$this->vocontratoevento->getDadosFormulario();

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
		$retorno .= " | Contrato:" . $this->vocontratoevento->toString($completo);
		
		return $retorno;
	}

	function getValorChavePrimaria($comTiposExplicitos=false){		
		return $this->sqLote
		. CAMPO_SEPARADOR
		. $this->cdItem
		. CAMPO_SEPARADOR
		. $this->vocontratoevento->getValorChavePrimaria()
		;
	}

	function getValorChavePrimariaTermo(){
		return $this->vocontratoevento->getValorChavePrimariaTermo();
	}
	
	function getChavePrimariaVOExplode($array){
		$this->sqLote = removerNaoNumericos($array[0]);
		$this->cdItem = removerNaoNumericos($array[1]);
		$this->vocontratoevento = new voContratoEvento();
		$this->vocontratoevento->vocontrato = new vocontrato();
		$this->vocontratoevento->sq = $array[2];
		$this->vocontratoevento->tp = $array[3];
		$this->vocontratoevento->vocontrato->anoContrato = $array[4];
		$this->vocontratoevento->vocontrato->cdContrato = $array[5];
		$this->vocontratoevento->vocontrato->tipo = $array[6];
		$this->vocontratoevento->vocontrato->cdEspecie = $array[7];
		$this->vocontratoevento->vocontrato->sqEspecie = $array[8];
		$this->vlUnitario = $array[9];
		$this->vocontratoevento->dtReferencia = $array[10];
	}

	function getMensagemComplementarTelaSucesso() {
		$retorno = static::getTituloJSP(). ":" . $this->toString(true);
		return $retorno;
	}
	
	/**
	 * simula os quantitativos originais do contrato central it
	 * @return number[]|number[][]
	 */
	static function getColecaoValoresOriginais(){ 
		//formato AREA ITEMARP EFISCO LOTE QTD
		$retorno[] = array(1	,	17	,	5220386	,	1	,	1500);
		$retorno[] = array(1	,	18	,	5220394	,	1	,	100);
		$retorno[] = array(1	,	19	,	5220459	,	1	,	360);
		$retorno[] = array(1	,	20	,	5220467	,	1	,	2428);
		$retorno[] = array(1	,	21	,	5220475	,	1	,	10354);
		$retorno[] = array(1	,	22	,	5220483	,	1	,	20);
		$retorno[] = array(1	,	23	,	5220491	,	1	,	40);
		$retorno[] = array(1	,	25	,	5220513	,	1	,	20);
		$retorno[] = array(1	,	26	,	5220521	,	1	,	40);
		$retorno[] = array(1	,	27	,	5220530	,	1	,	20);
		$retorno[] = array(1	,	28	,	5220548	,	1	,	40);
		$retorno[] = array(1	,	29	,	5220556	,	1	,	20);
		$retorno[] = array(1	,	30	,	5220564	,	1	,	20);
		$retorno[] = array(1	,	31	,	5220572	,	1	,	64);
		$retorno[] = array(2	,	21	,	5220475	,	1	,	11780);
		$retorno[] = array(2	,	31	,	5220572	,	1	,	64);
		return $retorno;
	}
	
	static function getColecaoValores3TA(){		
		$retorno[1] = array(5220467 => array(150,	22200), 5220475 => array(726.39,	107505.20), 5220572 => array(16, 2288));
		$retorno[2] = array(5220467 => array(190,	28120), 5220475 => array(1788.57,	264708.83));		
		/*
		//area | item | qtd | valor
		1	5220467	150	22.200,00
		1	5220475	726,39	107.505,20
		1	5220572	16	2.288,00
		2	5220467	190	28.120,00
		2	5220475	1788,57	264.708,83
				
		//componente 1 R$ 685.641,81		
		//componente 1 R$ 457.031,15
		//tesouro R$ 905.760,00
		 */
		 		
		return $retorno;
	}
	
	static function createTabelaQTDAreaContratoCentralIT(){	
		$nmtab = static::getNmTabela();
		$drop = "drop table IF EXISTS $nmtab;\n";
		$retorno = $drop;
		$retorno .= "CREATE TEMPORARY TABLE $nmtab(";
		$retorno .= static::$nmAtrInArea . " INT NOT NULL,"
					. static::$nmAtrCdItemContrato . " INT NOT NULL,"
					. static::$nmAtrCdItem . " INT NOT NULL,"
					. static::$nmAtrSqLote . " INT NOT NULL,"
					. static::$nmAtrQtd . " DECIMAL (10,2) NOT NULL,";	
		
		$array = static::getAtributosChavePrimaria();
		$chave = getArrayComoStringCampoSeparador($array, ",");			 
		$retorno .= "CONSTRAINT pk PRIMARY KEY ($chave)"
			. ");";
		 
		$colecao = STATIC::getColecaoValoresOriginais();
		$array = static::getAtributosFilho(); 
		$colunas = getArrayComoStringCampoSeparador($array, ",");
		
		foreach ($colecao as $registro){
			$valores = getArrayComoStringCampoSeparador($registro, ",");				
			$query = "\nINSERT INTO $nmtab \n";
			$query .= " ($colunas)";			
			$query .= " \nVALUES($valores);";			
			$retorno .= $query; 				
		}
		
		return $retorno;
	}
	
	static function  getSQLTabelaValorOriginal($trazerPorArea=true){
		$nmTabela = voContratoQTDCentralIT::getNmTabela();
		$chave[] = voContratoQTDCentralIT::$nmAtrCdItem;
		if($trazerPorArea){
			$chave[] = voContratoQTDCentralIT::$nmAtrInArea;
		}
		$str_arrayatributossaldo = getArrayComoStringCampoSeparador($chave, ",");
		$querytabsaldo .= "SELECT $str_arrayatributossaldo, SUM(".voContratoQTDCentralIT::$nmAtrQtd.") AS " . filtroManterContratoConsumoItem::$nmColQtdOriginalArea ;		
		$querytabsaldo .= " FROM $nmTabela GROUP BY $str_arrayatributossaldo ";
		
		return $querytabsaldo;
	}
	
	/**
	 * define os recursos para cada area do termo de prorrogacao
	 */
	private static function getColecaoSaldoRecurso(){
		$vlFontetesouro = static::getVlFonteTesouroUnificado(); 
		//$retorno[dominioCaracteristicasContratoConsumo::$CD_SALDO_PROFISCO] = array(dominioAreaSEFAZ::$IN_AREA_FIM => 457031.15, dominioAreaSEFAZ::$IN_AREA_MEIO => 685641.81);
		//o valor acima indicado retirava do saldo PROFISCO DISPONIVEL as OS´s que ainda seriam faturadas....isso nao pode ser feito porque elas tambem seriam contabilizadas quando faturassem
		// sinalizado pelo financeiro, segue nova configuracao do saldo em 03/04/2025, quando o valor dado na tabela SCI quando da prorrogacao foi corrigido para DFA		
		$retorno[dominioCaracteristicasContratoConsumo::$CD_SALDO_PROFISCO] = array(dominioAreaSEFAZ::$IN_AREA_FIM => 703795, dominioAreaSEFAZ::$IN_AREA_MEIO => 883335);
		//MUDANCA DE ENTENDIMENTO: AMBAS AS AREAS COMPARTILHARÃO O VALOR DO TESOURO...o saldo a utilizar vai depender do que ja foi consumido
		$retorno[dominioCaracteristicasContratoConsumo::$CD_SALDO_TESOURO] = array(dominioAreaSEFAZ::$IN_AREA_FIM => $vlFontetesouro, dominioAreaSEFAZ::$IN_AREA_MEIO => $vlFontetesouro);
		return $retorno;		
	}
		
	static function getVlFonteTesouroUnificado(){
		//return 905760;
	    $vlInicialDadoporArthur = 919845.04;
	    $vlDDODocSEI_70405185 = 221848.92;
	    $retorno = $vlInicialDadoporArthur + $vlDDODocSEI_70405185;
	    return $retorno;
	}
	static function getVlFonteProfiscoPorArea($area){
	    if($area == dominioAreaSEFAZ::$IN_AREA_FIM){
	        return 772653.29;
	    }else{
	        return 943529.86;
	    }
	}	
	
	static function getSaldoPorFonteRecurso($cdFonte, $inarea, $dadosObrigatorios=true){
		$array = static::getColecaoSaldoRecurso();
		
		//varDumpAdmin($array);
		
		$fonteNula = !isAtributoValido($cdFonte);
		$areaNula = !isAtributoValido($inarea) || !dominioAreaSEFAZ::existeItem($inarea);
		
		$ambosnulos = $fonteNula && $areaNula;  
		
		if($dadosObrigatorios && ($fonteNula || $areaNula)){
			throw new excecaoAtributoObrigatorio("Ambos atributos Fonte e Area são obrigatórios para determinação do saldo.");
		}		
	
		//isso ocorre porque a solucao escolhida permite o saldo TESOURO compartilhado entre as duas areas
		//dai quando a consulta era realizada pela fonte, o saldo vinha duplicado 
		$vlFonteARemoverDuplicado = static::getVlFonteTesouroUnificado();				
		$retiraduplicidadeTesouro = true;
		
		if($ambosnulos){
			//varDumpAdmin(1);
			$retorno = getVlTotalArrayOuValor($array);
		}else if($fonteNula){
			//varDumpAdmin(2);
			foreach ($array as $fonte => $arrayvalor){
				$retorno += getVlTotalArrayOuValor($arrayvalor[$inarea]);
			}
		}else if($areaNula){
			$retiraduplicidadeTesouro = false;
			//varDumpAdmin(3);
			//varDumpAdmin($array[$cdFonte]);
			/** MANEIRA CORRETA DE CALCULAR **/
			$retorno = somaArrayRecursivo($array[$cdFonte]);
		}else{
			$retiraduplicidadeTesouro = false;
			//varDumpAdmin(4);
			//varDumpAdmin($array);
			$array = $array[$cdFonte];
			$retorno = $array[$inarea];				
		}
		
		//ATENCAO MARRETA
		//VER A POSSIBILIDADE DE REMOVER O $retiraduplicidadeTesouro E USAR SOMENTE A FUNCAO somaArrayRecursivo
		if($retiraduplicidadeTesouro){
			$retorno -= $vlFonteARemoverDuplicado;
		}
		
		//varDumpAdmin($retorno);
		return $retorno; 
	}
	
}
