<?php
include_once (caminho_util . "bibliotecaFuncoesPrincipal.php");
include_once (caminho_util . "bibliotecaHTML.php");
include_once (caminho_util . "biblioteca_htmlArquivo.php");
include_once (caminho_vos ."stdClassAtributoEntidade.php");

class voentidade extends multiplosConstrutores {
	static $ID_ENTIDADE = "ID_ENTIDADE";
	
	static $ID_ARRAY_PARAMETROS_COMPLEMENTARES = "ID_ARRAY_PARAMETROS_COMPLEMENTARES";
	
	static $NM_METODO_FILHO_Colunas_Atributos = "getColecaoColunasEAtributos";
	static $ID_REQ_ALERTA_COMPLEMENTAR = "ID_REQ_ALERTA_COMPLEMENTAR";
	static $NM_METODO_DEFINE_CHAVE = "defineChave";
	static $DS_HISTORICO = "Hist.";
	static $DS_OPERACAO = "Operação";
	static $nmTabelaSufixoHistorico = "_hist";
	static $nmTabelaSufixoSequencial = "_seq";
	
	static $nmAtrConfirmarNaoInclusaoDeCamposObrigatorios = "ConfirmarNaoInclusaoDeCamposObrigatorios";
	static $nmAtrTemDesativado = "TemDesativado";
	static $nmAtrSqHist = "hist";
	static $nmAtrDhInclusao = "dh_inclusao";
	static $nmAtrDhUltAlteracao = "dh_ultima_alt";
	static $nmAtrDhOperacao = "dh_operacao";
	
	static $nmAtrCdUsuarioInclusao = "cd_usuario_incl";
	static $nmAtrCdUsuarioUltAlteracao = "cd_usuario_ultalt";
	static $nmAtrCdUsuarioOperacao = "cd_usuario_operacao";
	
	static $nmAtrNmUsuarioInclusao = "nm_usuario_incl";
	static $nmAtrNmUsuarioUltAlteracao = "nm_usuario_ultalt";
	static $nmAtrNmUsuarioOperacao = "nm_usuario_operacao";
	static $nmAtrInDesativado = "in_desativado";
	static $nmAtrNumQuantidade = "num_quantidade";
	
	//usado para os casos de input hidden quando se quer validar o formulario por outros motivos
	static $ID_REQ_IN_FORMULARIO_VALIDO = "ID_REQ_IN_FORMULARIO_VALIDO";
	static $ID_REQ_PROXIMO_SQ = "ID_REQ_PROXIMO_SQ";
	
	//implementar a constante abaixo quando retirar o temTabHistorico das instancias
	//static $existeTabHistorico = false;
	
	var $voUsuarioInfo;
	var $NM_METODO_RETORNO_CONFIRMAR;
	var $varChaves;
	var $varAtributos;
	var $varAtributosARemover;
	var $varAtributosDBDefault;
	
	var $temTabHistorico;
	var $dbprocesso = "";
	var $dhInclusao;
	var $dhUltAlteracao;
	var $dhOperacao;
	var $cdUsuarioInclusao;
	var $cdUsuarioOperacao;
	// id_user eh o usuario logado no sistema
	// constante definida em bibliotecaHTML
	var $cdUsuarioUltAlteracao;
	var $nmUsuarioInclusao;
	var $nmUsuarioUltAlteracao;
	var $nmUsuarioOperacao;
	var $inDesativado;
	var $sqHist;
	var $temTabsRelacionamentoQueImpedemExclusaoDireta;
	
	private $colecaoAtributosAlterados;
	private $voEntidadeARetornar;
	private $nmPaginaARetornar;
	private $isAlterarEspecifico=false;
	
	private $msgComplementarTelaRetorno;
	private $alertaComplementarTelaRetorno=null;
	
	function __construct0() {
		self::__construct1 (null);		
	}
	// var $dbprocesso;
	function __construct1($arrayChave = null) {
	    self::__construct2 ($arrayChave);
	}
	
	function __construct2($arrayChave = null, $isabrirconexao=true) {
		// exemplo de chamada de construtor da classe pai em caso de override
		// parent::__construct($altura,$grossura,$largura,$cor);
		$this->varAtributos = static::getColecaoNmAtributosPadrao();
		
		//$this->cdUsuarioUltAlteracao = id_user;
		$this->cdUsuarioUltAlteracao = getIdUsuarioLogado();
		$this->NM_METODO_RETORNO_CONFIRMAR = null;
		//CASO NAO TENHA TAB HISTORICO, O USUARIO DE CONTROLE SERA O DE ULTIMA_ALTERACAO
		//O DE INCLUSAO NAO EXISTIRA
		$this->temTabHistorico = true;
		
		if (method_exists ( $this, "getNmClassProcesso" )) {
			$class = static::getNmClassProcesso ();
			$this->dbprocesso = new $class (null, $isabrirconexao);
		}
				
		if ($arrayChave != null && method_exists ( $this, "getChavePrimariaVOExplode" )) {
			$this->getChavePrimariaVOExplode ( $arrayChave );
		}				
		// cria a classe processo para todo vo
		/*
		 * $class = static::getNmClassProcesso();
		 * $this->dbprocesso= new $class();
		 */
	}
	
	static function getTituloJSP(){
	   return "";    
	}
		
	function isAlertaComplementarRetornoTelaValido(){
		return isAtributoValido($this->getAlertaComplementarRetornoTela());		
	}
	
	function setAlertaComplementarRetornoTela($msg, $sobrescrever=false){
		if(isAtributoValido($msg)){
			if(!$sobrescrever){
				$msg = $this->alertaComplementarTelaRetorno . "<br>$msg";
			}
			$this->alertaComplementarTelaRetorno = $msg;
		}
	}
	
	function getAlertaComplementarRetornoTela(){
		return $this->alertaComplementarTelaRetorno;
	}
	
	function acrescentarMsgComplementarRetornoTela($msg){
		$this->setMsgComplementarRetornoTela($msg, false);
	}
	
	function setMsgComplementarRetornoTela($msg, $sobrescrever=true){
		if(!$sobrescrever){
			$msg = $this->getMsgComplementarRetornoTela() . "<br>$msg";
		}
		$this->msgComplementarTelaRetorno = $msg;
	}
	
	function getMsgComplementarRetornoTela(){
	    return $this->msgComplementarTelaRetorno;
	}
	
	function limparMsgComplementarRetornoTela(){
		$this->msgComplementarTelaRetorno = "";
	}
	
	static function getColecaoNmAtributosPadrao(){
		return array (
				voentidade::$nmAtrDhInclusao,
				voentidade::$nmAtrDhUltAlteracao,
				voentidade::$nmAtrCdUsuarioInclusao,
				voentidade::$nmAtrCdUsuarioUltAlteracao 
		);	
	}
	
	// ...............................................................
	// Funcoes ( Propriedades e metodos da classe )
	function getSQLValuesInsertEntidade() {
		//$userManutencao = $this->cdUsuarioUltAlteracao;
		$userManutencao = id_user;
		if ($this->cdUsuarioInclusao == null || $this->cdUsuarioInclusao == "" || $this->cdUsuarioInclusao == "null"){
			$this->cdUsuarioInclusao = $userManutencao;
		}
				
		$temAtributosParaChecar = $this->varAtributos != null;
		$temUsuarioInc = false;
		$temUsuarioAlt = false;
		$temDtInc = false;
		$temDtAlt = false;
		
		if ($temAtributosParaChecar) {
			$temUsuarioInc = array_search ( self::$nmAtrCdUsuarioInclusao, $this->varAtributos );
			$temUsuarioAlt = array_search ( self::$nmAtrCdUsuarioUltAlteracao, $this->varAtributos );
			$temDtInc = array_search ( self::$nmAtrDhInclusao, $this->varAtributos );
			$temDtAlt = array_search ( self::$nmAtrDhUltAlteracao, $this->varAtributos );
		}
		
		$retorno = "";
		$conector = ",";
		if ($temUsuarioInc) {
		    /*if(!isAtributoValido($this->cdUsuarioInclusao)){
		        throw new excecaoAtributoObrigatorio("Cd.Usuário Inclusão obrigatório para registro na base de dados.");
		    }*/
			$retorno .= $conector . $this->cdUsuarioInclusao;
			$conector = ",";
			
			 //ECHO "TEM USU INCLUSAO";
		} // ELSE ECHO "NAO TEM USU INCLUSAO";
		
		//a principio, o sistema entende que a inclusao tambem equivale a uma ultima alteracao
		if ($temUsuarioAlt) {
		    /*if(!isAtributoValido($this->cdUsuarioUltAlteracao)){
		        throw new excecaoAtributoObrigatorio("Cd.Usuário Alteração obrigatório para registro na base de dados.");
		    }*/
		    
			$retorno .= $conector . $this->cdUsuarioUltAlteracao;
			//ECHO "TEM USU ALTERACAO";
			// $conector = ",";
		}
		
		return $retorno;
	}
	
	/**
	 *
	 * @deprecated
	 *
	 */
	function getSQLValuesUpdate() {		
		$idUsuarioAlteracao = getIdUsuarioLogado();

		$retorno = "";
		$retorno .= self::$nmAtrDhUltAlteracao . " = now() ";
		$retorno .= ",";
		$retorno .= self::$nmAtrCdUsuarioUltAlteracao . " = " . $idUsuarioAlteracao;
		
		//echoo($retorno);
		
		return $retorno;
	}
	function getSQLValuesEntidadeUpdate($idUsuarioAlteracaoParam = null) {
		$idUsuarioAlteracao = $idUsuarioAlteracaoParam;
		if(!isAtributoValido($idUsuarioAlteracao)){
			$idUsuarioAlteracao = getIdUsuarioLogado();
			if(!isAtributoValido($idUsuarioAlteracao)){
				$idUsuarioAlteracao = constantes::$CD_USUARIO_BATCH;
			}
		}
		
		$temUsuarioAlt = array_search ( self::$nmAtrCdUsuarioUltAlteracao, $this->varAtributos );
		$temDtAlt = array_search ( self::$nmAtrDhUltAlteracao, $this->varAtributos );
		
		$retorno = "";
		$conector = ",";
		if ($temUsuarioAlt) {
			//echo "TEM USUARIO ALTERACAO";
			$retorno .= $conector . self::$nmAtrCdUsuarioUltAlteracao . " = " . $idUsuarioAlteracao;
			$conector = ",";
		}
		if ($temDtAlt) {
			//echo "TEM DATA ALTERACAO";
			$retorno .= $conector . self::$nmAtrDhUltAlteracao . " = now() ";
		}
		
		return $retorno;
	}
	
	function getValoresWhereSQLPorAtributo($colecaoAtributos, $nmTabela=null) {
		return self::getValoresWhereSQL($this, $colecaoAtributos, $nmTabela);		
	}
		
	static function getValoresWhereSQL($voEntidade, $colecaoAtributos, $nmTabela=null) {
		$sqlConector = "";
		$retorno = "";
		
		$tamanho = sizeof ( $colecaoAtributos );
		$chaves = array_keys ( $colecaoAtributos );
		
		if(isAtributoValido($nmTabela)){
			$strNmTabela = " $nmTabela.";
		}
		
		for($i = 0; $i < $tamanho; $i ++) {
			$nmAtributo = $chaves [$i];
			$retorno .= $sqlConector . $strNmTabela. static::getAtributoValorSQL ( $nmAtributo, $colecaoAtributos [$nmAtributo] );
			$sqlConector = " AND ";
		}
		return $retorno;
	}
	static function getAtributoValorSQL($atributo, $valor) {
		$operacao = "=";
		if(existeStr1NaStr2("<>", $valor)){
			$operacao = "";
		}
		return $atributo . $operacao . $valor;
	}
	function getDadosFormularioEntidade() {		
		// chama o getdadosformulario do filho
		//SOMENTE DESCOMENTAR QUANDO TODOS OS VOS NAO CHAMAREM O METODO PAI getDadosFormularioEntidade, SE NAO CAUSA DEADLOCK
		//$this->getDadosFormulario ();
		
		// completa com os dados da entidade se existirem
		$this->dhInclusao = @$_POST [self::$nmAtrDhInclusao];
		$this->dhUltAlteracao = @$_POST [self::getNmAtributoSQLDHUltimaAlteracaoEntidade()];
		//echo "dh" . $this->dhUltAlteracao;
		if(!isAtributoValido($this->dhUltAlteracao)){
			$this->dhUltAlteracao = @$_POST [self::$nmAtrDhUltAlteracao];
		}
		$this->sqHist = @$_POST [self::$nmAtrSqHist];
		// usuario de ultima manutencao sempre sera o id_user
		$this->cdUsuarioUltAlteracao = id_user;
		$this->setAlertaComplementarRetornoTela(@$_POST [self::$ID_REQ_ALERTA_COMPLEMENTAR]);
	}
	function getDadosBancoEntidade($registrobanco) {
		$this->dhInclusao = $registrobanco [voentidade::$nmAtrDhInclusao];
		$this->dhUltAlteracao = $registrobanco [static::getNmAtributoSQLDHUltimaAlteracaoEntidade()];
		if(!isAtributoValido($this->dhUltAlteracao)){
			$this->dhUltAlteracao = $registrobanco [voentidade::$nmAtrDhUltAlteracao];
		}
		
		$this->cdUsuarioInclusao = $registrobanco [voentidade::$nmAtrCdUsuarioInclusao];
		$this->cdUsuarioUltAlteracao = $registrobanco [voentidade::$nmAtrCdUsuarioUltAlteracao];
		$this->sqHist = $registrobanco [voentidade::$nmAtrSqHist];
		// $this->cdHistorico = $registrobanco[voentidade::$nmAtrcdSqHist];
		
		$this->nmUsuarioInclusao = $registrobanco [voentidade::$nmAtrNmUsuarioInclusao];
		$this->nmUsuarioUltAlteracao = $registrobanco [voentidade::$nmAtrNmUsuarioUltAlteracao];
		$this->inDesativado = $registrobanco [voentidade::$nmAtrInDesativado];
		
		if ($this->sqHist != null) {
			$this->dhOperacao = $registrobanco [voentidade::$nmAtrDhOperacao];
			$this->nmUsuarioOperacao = $registrobanco [voentidade::$nmAtrNmUsuarioOperacao];
		}
	}
	function getDadosBanco($registrobanco) {
		$this->getDadosRegistroBanco ( $registrobanco );
		$this->getDadosBancoEntidade ( $registrobanco );
	}
	// usado para operacoes mais complexas apenas quando se consulta por chave primaria
	function getDadosBancoPorChave($registrobanco) {
		/*if(is_array($registrobanco)){
			//varDumpAdmin($registrobanco);
			//throw new excecaoGenerica("Consulta por chave inválida. Existe mais de um registro consultado.");
		}*/
		$this->getDadosBanco ( $registrobanco );
		
		// metodo geralmente usado para exibir o objeto em paginas de detalhamento
		// quando necessita de consultas maiores
		// evitando que as consultas nas paginas de consultas sejam pesadas
		if (method_exists ( $this, "getDadosChaveOperacaoMaixComplexa" )) {
			$this->getDadosChaveOperacaoMaixComplexa ( $registrobanco );
		}
	}
	function setaAtributosRemocaoEInclusaoDBDefault($arrayAtribRemover=null, $arrayAtributosDBDefault=null) {
		//atributos que devem ser incluidos automaticamente
		$this->varAtributosDBDefault = $arrayAtributosDBDefault;
		//atributos que a entidade nao possui
		$this->removeAtributos($arrayAtribRemover);
	}
	function removeAtributos($arrayAtribRemover) {
		$this->varAtributos = removeColecaoAtributos ( $this->varAtributos, $arrayAtribRemover );
		$this->varAtributosARemover = $arrayAtribRemover;
	}
	function removeTodosAtributosPai() {
		unset ( $this->varAtributos );
	}
	function getTodosAtributos() {
		// metodo da classe filha
		$novosAtributos = static::getAtributosFilho ();
		$retorno = $novosAtributos;
		// tamanho + 5
		if ($this->varAtributos != null)
			$retorno = array_merge ( $novosAtributos, $this->varAtributos );
		
		return $retorno;
	}
	function getNmTabelaEntidade($isHistorico) {
		 if(!$this->temTabHistorico()){
		 	$isHistorico = false;
		 }
		 
		return self::getNmTabelaStatic ( $isHistorico );
	}
	static function getNmTabelaStatic($isHistorico) {
		$nmTabela = static::getNmTabela ();
		if ($isHistorico) {
			$nmTabela = self::getNmTabelaHistorico ();
		}
		return $nmTabela;
	}
	static function getNmTabelaHistorico() {
		return static::getNmTabela () . voentidade::$nmTabelaSufixoHistorico;
	}
	
	/**
	 * nome generico para a tabela que traz os registros atuais + historico
	 * @return string
	 */
	static function getNmTabelaGeralComHistorico() {
		return static::getNmTabela () . "_GERAL";
	}
	
	/*
	 * static function getNmTabelaSequencial(){
	 * return static::getNmTabela() . voentidade::$nmTabelaSufixoSequencial;
	 * }
	 */
	function isIgualChavePrimaria($voentidade) {
		return $this->isChavePrimariaIgual($voentidade);		
	}
	/**
	 * 
	 * @param string $string1
	 * @param string $string2
	 * considera os atributos inteiro para remover os zeros a esquerda e comparara corretamente
	 * @return boolean
	 */
	static function compararChavesPrimarias($string1, $string2) {
	    // 1. Transforma as strings em arrays separando pelo caractere '*'
	    $partes1 = explode('*', $string1);
	    $partes2 = explode('*', $string2);
	    
	    // 2. Se a quantidade de atributos for diferente, as chaves não são iguais
	    if (count($partes1) !== count($partes2)) {
	        return false;
	    }
	    
	    // 3. Itera sobre os atributos para comparar um a um
	    foreach ($partes1 as $index => $valor1) {
	        $valor2 = $partes2[$index];
	        
	        // 4. Verifica se ambos são numéricos para ignorar zeros à esquerda
	        // Usamos is_numeric para garantir que "007" e "7" sejam tratados como iguais
	        if (is_numeric($valor1) && is_numeric($valor2)) {
	            if (floatval($valor1) !== floatval($valor2)) {
	                return false;
	            }
	        } else {
	            // 5. Se não forem numéricos, faz a comparação comum de string
	            if ($valor1 !== $valor2) {
	                return false;
	            }
	        }
	    }
	    
	    // Se passou por todas as verificações, as strings são equivalentes
	    return true;
	}
	
	function isChavePrimariaIgual($voentidade, $usarChaveLogica=true) {
		$chaveEntidade = "";
		
		if ($voentidade != null) {		    
			// $chaveEntidade = call_user_func_array(array($voentidade,$nmMetodo),array(""));
		    $chaveEntidade = $voentidade->getValorChavePrimaria ();
		    if($usarChaveLogica){
		        $chaveEntidade = $voentidade->getValorChaveLogica ();
		    }			
		}
		
		$chaveAComparar = $this->getValorChavePrimaria ();
		if($usarChaveLogica){
		    $chaveAComparar = $this->getValorChaveLogica ();
		}else{
		    //artificio usado
		}
				
		 //varDumpAdmin("chave PASSADA no parametro:" . $chaveEntidade);
		 //varDumpAdmin("chave referencia:" . $chaveAComparar);		 
		
		return static::compararChavesPrimarias($chaveAComparar,$chaveEntidade);
	}
	
	function getValorChavePrimariaComTipos($comTiposExplicitos=false) {
		// pega do filho
		return $this->getValorChavePrimaria ($comTiposExplicitos);
	}
	
	/**
	 * artificio criado para indicar que a funcao possui 2 parametros
	 * isso ocorre porque na versao PHP anterior, nao era necessaria a definicao correta, via heranca, do metodo nas classes filhas
	 * com essa atualizacao, fiz essa marretada
	 * DANIEL EM 25/04/2025
	 * Enter description here ...
	 * @param string $separador
	 * @param string $comTiposExplicitos
	 */
	function getValorChaveHTML2($separador = null, $comTiposExplicitos=false) {
		// pega do filho
		$retorno = $this->getValorChavePrimariaComTipos ($comTiposExplicitos); 
		if($separador != null){
			$retorno = str_replace(CAMPO_SEPARADOR, $separador, $retorno);
		}
		return $retorno;
	}
	
	function getValorChaveHTML() {
		return $this->getValorChaveHTML2(null, false);
	}
	function getValorChaveLogica() {
		// pega do filho
		return $this->getValorChavePrimaria ();
	}
	static function getNmClassVO() {
		$classProcesso = static::getNmClassProcesso ();
		return str_replace ( "db", "vo", $classProcesso );
	}
	function getVOExplodeChave() {
	    $chave = @$_GET ["chave"];	
		//echo $chave;
		$this->getChavePrimariaVOExplodeParam ( $chave );
	}
	function getVOExplodeChaveParam($chave, $usarAspasEmString=false, $separador = "*") {
	    $array = explode ( $separador, $chave );
	    if($usarAspasEmString){
	        $array = formatarArrayTpDadosSQL($array);
	    }
	    $this->getChavePrimariaVOExplode ( $array );
	}
	
	function getChavePrimariaVOExplodeParam($chave, $usarAspasEmString=false, $separador = "*") {
	    return $this->getVOExplodeChaveParam($chave, $usarAspasEmString, $separador);
	}
	static function getAtributosComIdentificacaoTabela($colecaoAtributos, $isHistorico=false, $nmTabelaAlternativa=null) {		
		if(!isAtributoValido($nmTabelaAlternativa)){
			$nmTabelaAlternativa = self::getNmTabelaStatic($isHistorico ); 
		}
		
		$retorno = array ();
		foreach ( $colecaoAtributos as $nmAtributo ) {
			$retorno [] =  "$nmTabelaAlternativa." . $nmAtributo;
		}
		return $retorno;
	}
	function getValoresWhereSQLChaveLogicaSemSQ($isHistorico) {
		// via de regra a chave logica eh igual a chave primaria
		// quando for distinta, o metodo getValoresWhereSQLChaveLogica
		// devera ser implementado no vo especifico
		return $this->getValoresWhereSQLChave ( $isHistorico );
	}
	function getSubmitTelaRetornoConfirmar() {
		//MARRETA!!
		$nmClasseExcecao = get_class(new voDemandaTramitacao());
		$nmClasseThis = get_class($this);		
		$isClasseExcecao = $nmClasseExcecao == $nmClasseThis;
		
		//metodo somente setado no vodemandatramitacao: MARRETA!!
		$isNmMetodoRetornoValido = isAtributoValido($this->NM_METODO_RETORNO_CONFIRMAR);
		// se a filha nao tiver sobrescrito esse metodo
		// pega o metodo da classe filha via de REGRA
		$nmTabela = $this->getNmTabela ();
		if(!$isNmMetodoRetornoValido && $isClasseExcecao){
			$nmTabela = voDemanda::getNmTabela();
		}
		
		$vo = $this->getVOEntidadePaginaARetornar();
		if(isAtributoValido($vo)){
			$nmTabela = $vo->getNmTabela();			
		}
		
		$nmpaginaretorno = "index.php";
		if(isAtributoValido($this->getNmPaginaARetornarConsulta())){
			$nmpaginaretorno = $this->getNmPaginaARetornarConsulta();
		}
		$retorno =  "$nmTabela/$nmpaginaretorno?consultar=S";

		$temParametroConsultar = isAtributoValido(getAtributoHTMLGETouPOST("consultar"));
		if($temParametroConsultar){
			$retorno = "$nmTabela/" . getLinkRetornoConsulta($nmpaginaretorno);
			//$msgmonitorada .= "TEVE PARAMETRO CONSULTAR!!";
		}	
		
		/*$monitorar = isUsuarioAdmin();
		if($monitorar){
		    $msgmonitorada .= "<br>ERRO MONITORADO!!! LEMBRAR DE OLHAR O RETORNO DO ENCAMINHAMENTO DE DEMANDA SEM FILTRO EXECUTADO";
		    $msgmonitorada .= "-  que nao deve retornar consulta realizada! Tudo isso para evitar consulta de milhares de registro sem filtro";
		    
		    $msgmonitorada .= "<br><br> RETORNO METODO: $retorno";
		    echo $msgmonitorada;
		    //RETORNO METODO: demanda/index.php?consultar=S
		}*/	
		return $retorno ; 
	}
		
	function getMensagemInfoRegistroTelaSucesso() {
	    $retorno = $this->getMensagemComplementarTelaSucesso();
	    return $retorno;
	}
	
	function getMensagemComplementarTelaSucesso() {
		return "";
	}
	
    /**
     * Mensagem usada na tela de sucesso, posto que permite o uso de uma mensagem complementar
     * @param array $parray
     * @return string
     */
	function getMensagemRetornoTelaSucesso($parray=null) {
	    
		$retorno = $this->getMensagemComplementarTelaSucesso();
		if($parray != null && is_array($parray)){
		   $retorno = call_user_func_array([$this, 'getMensagemComplementarTelaSucesso'], $parray);
		}
		
		if(isAtributoValido($this->getMsgComplementarRetornoTela())){
			$retorno .= "<br>".getTextoHTMLDestacado("Mensagem Complementar: " . $this->getMsgComplementarRetornoTela(), "black", false, "yellow"); 
		}
		return $retorno;
	}
	
	function getMensagemComplementarTelaSucessoPadrao($titulo, $cd, $descricao, $sqHistorico = null) {
		$retorno = "$titulo: " . $descricao . " (Código: " . complementarCharAEsquerda ( $cd, "0", TAMANHO_CODIGOS ) . ")";
		if ($sqHistorico != null) {
			$retorno .= "<br>" . "Histórico: " . complementarCharAEsquerda ( $sqHistorico, "0", TAMANHO_CODIGOS );
		}
		return $retorno;
	}
	function isHistorico() {
		return $this->sqHist != null && $this->sqHist != "";
	}
	function temTabHistorico() {
		return $this->temTabHistorico;
	}
	
	/**
	 * metodo utilizado para buscar a chave primaria de uma tabela que usa (total ou parcialmente) outra entidade como sua chave primaria
	 * @param string $isHistorico
	 * @param string $nmOutraTabela
	 * @return mixed
	 */
	function getValoresWhereSQLChaveComOutraTabela($isHistorico, $nmOutraTabela=null) {
		$nmTabelaOriginal = $this->getNmTabelaEntidade ( $isHistorico );
		if($nmOutraTabela == null || $nmOutraTabela == ""){
			$nmTabelaOriginal .= ".";
			$nmOutraTabela = "";
		}
		
		return str_replace ($nmTabelaOriginal , $nmOutraTabela, $this->getValoresWhereSQLChave ( $isHistorico ) );
	}
	function getValoresWhereSQLChaveSemNomeTabela($isHistorico=false) {
		return $this->getValoresWhereSQLChaveComOutraTabela($isHistorico, "");
		//return str_replace ( $this->getNmTabelaEntidade ( $isHistorico ) . ".", "", $this->getValoresWhereSQLChave ( $isHistorico ) );
	}
	static function getCodigoFormatado($codigo) {
		return complementarCharAEsquerda ( $codigo, "0", TAMANHO_CODIGOS );
	}
	static function getCodigoDEscricaoFormatado($codigo, $ds) {
		return static::getCodigoFormatado ( $codigo ) . " - " . $ds;
	}
	static function excluirArquivo($enderecoArquivo) {
		if (file_exists ( $enderecoArquivo )) {
			unlink ( $enderecoArquivo );
		}
	}
	
	function isChavePrimariaPreenchida() {
		$chave = $this->getValorChavePrimaria();
		$chave = str_replace(constantes::$CD_CAMPO_SEPARADOR, "", $chave);
		$chave = str_replace(" ", "", $chave);
		
		$retorno = false;
		if (strlen($chave)>1) {
			$retorno = true;
		}
		
		return $retorno;
	}
	
	/***
	 * aqui recupera o dado condificado (id) a ser inserido na entidade
	 * VER $usarIdCodificado em dominio.class
	 */
	static function getArrayComoStringCampoSeparadorCodificado($array, $campoSeparador = CAMPO_SEPARADOR, $campoSeparadorCodificado = CAMPO_SEPARADOR) {
		foreach ($array as $item){
			if(existeStr1NaStr2($campoSeparadorCodificado, $item)){
				$arrayTemp = explode($campoSeparadorCodificado, $item);
				//isto porque na dominio.class o codificador eh nm + separador + id
				$incluir = "$arrayTemp[1]";
			}else{
				$incluir = "$item";
			}
			//coloca entre string pra nao correr o risco de formatar a origem do ID
			$retorno[] = $incluir;
		}
		
		return static::getArrayComoStringCampoSeparador($retorno, $campoSeparador);
	}
	
	static function getArrayComoStringCampoSeparador($array, $campoSeparador = CAMPO_SEPARADOR) {		
		if($array == null){
			throw new excecaoGenerica("getArrayComoStringCampoSeparador não deve receber valor nulo.");
		}else if(!is_array($array)){
			return $array;
		}
		return implode($campoSeparador , $array );
	}
	
	static function getStringCampoSeparadorComoArray($chave) {		
		$array = explode ( CAMPO_SEPARADOR, $chave );
		return $array;
	}
	
	
	/**
	 *  Chave logica
	 *  para os casos em que ha chave logica especifica, deve ser implementada na classe filho
	 */
	static function getAtributosChaveLogica() {	
		return static::getAtributosChavePrimaria();
	}
	
	static function getAtributosChavePrimariaComNomeTabela($nmTabela=null){
		if(!isAtributoValido($nmTabela)){
			$nmTabela = static::getNmTabelaStatic(false);
		}
		return incluiNomeTabelaAtributoArray(static::getAtributosChavePrimaria(), $nmTabela);
	}
	
	/**
	 * Seta o atributo apenas se ele sofreu alteracao na tela
	 * @param string $voTela
	 * @param string $nmAtributo
	 * retorna falso se nao foi alterado, verdadeiro caso contrario
	 * @return boolean 
	 */
	function setAtributoTelaSeAlterado($voTela, $nmAtributo, $vlAtributoTelaOpcional=null, $validarVazioDiferenteDeNulo=false){
	    $retorno = $this->setAtributoTelaSeAlteradoArray($voTela, $nmAtributo, $vlAtributoTelaOpcional, $validarVazioDiferenteDeNulo);
		return $retorno[0];
	}	
	
	function setAtributoTelaSeAlteradoArray($voTela, $nmAtributo, $vlAtributoTelaOpcional=null, $validarVazioDiferenteDeNulo=false){
		$atributoTela = $vlAtributoTelaOpcional;
		if(!isAtributoValido($vlAtributoTelaOpcional)){
			$atributoTela = $voTela->$nmAtributo;
		}
		//mesmo se o atributo for nulo, como ele faz parte daqueles setados manualmente, pode alterar
		$atributoBanco = $this->$nmAtributo;
		$isatributoAlterado = $atributoTela != $atributoBanco;
		if($validarVazioDiferenteDeNulo){
		    $ambosInvalidos = !isAtributoValido($atributoTela) && !isAtributoValido($atributoBanco);
		    //ambos os atributos devem ser validos e diferentes
		    $isatributoAlterado = $isatributoAlterado && !$ambosInvalidos;
		}
		//echooAdmin("$nmAtributo: tela $atributoTela | banco $atributoBanco");
		if($isatributoAlterado){
			$this->$nmAtributo = $atributoTela;
		}
	
		return array($isatributoAlterado, $atributoBanco);
	}
	
	/**
	 * cria nomes alternativos que podem ser usados temporariamente no codigo
	 * @param string $nmAtributo
	 * @param string $nmAlternativo
	 * @return boolean
	 */
	static function getNomeAtributoAlternativo($nmAtributo, $nmAlternativo = "_hidden"){
		return "$nmAtributo$nmAlternativo";
	}
	
	/**
	 * Acrescenta o nome da entidade na descricao dos atributos obrigatorios
	 * @param string $array
	 * @return string
	 */
	function getValoresAtributosObrigatoriosPorEntidade($array){
		
		$nmEntidade = "";
		try{
			$nmEntidade = $this->getTituloJSPComLinkPesquisa();
			$nmEntidade .= ": ";
		}catch(Exception $ex){
			$nmEntidade = "";
		}
		
		$retorno = array();
		if($array != null){
			foreach ($array as $chave => $descricao){
				$retorno[$nmEntidade.$chave] = $descricao;				
			}
		}
		
		return $retorno;		
	}
	/**
	 * recupera o atributo de formulario que permite inclusao de multiplos valores
	 * ex.: pendencias em contratoinfo, ou caracteristicas na demanda
	 * @param string $atributo
	 * @param string $IDAtributo
	 * @return string|string
	 */	
	static function getAtributoFormularioMultiplosValores($IDAtributo){
		$atributo = $_POST[$IDAtributo];
		if(is_array($atributo)){
			$atributo = static::getArrayComoStringCampoSeparador($atributo);
		}
		return $atributo;
	}
		
	/**
	 * retorna um array com os atributos e valores a serem setados no filtro para listar os dados desejados
	 * @return NULL|string
	 */
	function getArrayAtributosFiltroListarVOEntidade($filtro, $incluirVONaSessao=false, $pLevantarExcecao=false){
		$retorno = null;
		$funcao = @$_GET["funcao"];
		//echoo("antes funcao");
		if($funcao == CONSTANTES::$CD_FUNCAO_LISTAR){
			//echoo("eh funcao listar");
			if(method_exists($this, "getArrayAtributosFiltroListar")){				
				$retorno = $this->getArrayAtributosFiltroListar($filtro, $incluirVONaSessao);
				//echoo("existe o metodo getArrayAtributosFiltroListar");
			}else{
				$msg = "Metodo='getArrayAtributosFiltroListar'. " . $this->toString() . "|" . $this->getTituloJSP();
				if($pLevantarExcecao){
					throw new excecaoMetodoNaoImplementado($msg);
				}else{
					echoo("ATENÇÃO: Implementar método => $msg");
				}
			}
		}
		return $retorno;
	}
	
	/**
	 * funcao que copia as chaves de um VO para outro
	 * @param string $vo
	 * @throws excecaoMetodoNaoImplementado
	 */
	function copiarChavePrimaria($vo){
		//$vo = new vocontrato();
		$nmMetodo = static::$NM_METODO_DEFINE_CHAVE;
		if(!method_exists($this, $nmMetodo)){
			throw new excecaoMetodoNaoImplementado("Método '". static::$NM_METODO_DEFINE_CHAVE. "'não implementado na entidade " . $vo->getTituloJSP());
		}
				
		$colecaoAtributos = $this->$nmMetodo();
		if(isColecaoVazia($colecaoAtributos)){
			throw new excecaoMetodoNaoImplementado("Método '". static::$NM_METODO_DEFINE_CHAVE. "' retorna lista vazia. Indique as chaves corretamente. 
					VOENTIDADE=" . $vo->getTituloJSP());
		}
		
		//varDumpAdmin($colecaoAtributos);
		foreach ($colecaoAtributos as $chave => $nmatributoinstancia){
			$this->$nmatributoinstancia = $vo->$nmatributoinstancia;
		}
	}
	
	/**
	 * retorna um novo VO apenas com a chave definida
	 * @param string $vo
	 * @return string
	 */
	static function getVOApenasComChave($vo){
		$nmClasse = get_class($vo);
		$voChave = new $nmClasse();
		$voChave->copiarChavePrimaria($vo);		
		return $voChave;
	}
	
	/*function setMsgComplementarRetornoTelaDeUmVO($voComplementar){
		if($voComplementar != null){
			$msgPrincipal = $this->getMsgComplementarRetornoTela();
			$msgcomp = $voComplementar->getMsgComplementarRetornoTela();
			if(isAtributoValido($msgcomp)){
				if(isAtributoValido($msgPrincipal)){
					$msgcomp = $msgPrincipal . "<br>". $msgcomp;
				}
				$this->setMsgComplementarRetornoTela($msgcomp);
			}	
		}
	}*/
	
	
	function acrescentarMsgComplementarDeUmVO($voComplementar){
	    $this->setMsgComplementarRetornoTelaDeUmVO($voComplementar);
	}
	
	/**
	 * @deprecated
	 * usar acrescentarMsgComplementarDeUmVO
	 * @param voentidade $voComplementar
	 */
	function setMsgComplementarRetornoTelaDeUmVO($voComplementar){
		if($voComplementar != null){
			//$msgPrincipal = $this->getMsgComplementarRetornoTela();
			$msgcomp = $voComplementar->getMsgComplementarRetornoTela();
			if(isAtributoValido($msgcomp)){				
				$this->acrescentarMsgComplementarRetornoTela($msgcomp);
			}
		}
	}
	
	/**
	 * serve se $caracteristica for string com campo separador ou array
	 * @param string $caracteristica
	 * @param string $campoSeparador
	 * @return array|string
	 */
	STATIC function acrescentaValorAtributoMultiplo($valorOriginal, $valorAAcrescentar, $campoSeparador = CAMPO_SEPARADOR){
		$valorAAcrescentarArray = $valorAAcrescentarSTR = $valorAAcrescentar; 
		if(is_array($valorAAcrescentar)){
			//cria o STRing
			$valorAAcrescentarSTR = static::getArrayComoStringCampoSeparador($valorAAcrescentar);
		}else{
			//cria o array
			$valorAAcrescentarArray = explode($campoSeparador, $valorAAcrescentar);
		}
		
		//o retorno dependera do tipo do valororiginal
		if(is_array($valorOriginal)){
			foreach ($valorOriginal as $item){
				$retorno[] =  $item;
			}
			
			//verifica se ja existe o item a acrescentar
			foreach ($valorAAcrescentarArray as $item1){
				if(!in_array($item1, $retorno)){
					$retorno[] =  $item1;
				}
			}				
		}else{
			$retorno = $valorOriginal;
			//pega cada item do array e verifica se ja existe
			foreach ($valorAAcrescentarArray as $item1){
				if(!existeStr1NaStr2($item1, $retorno)){
					$retorno = $retorno . $campoSeparador . $item1;
				}
			}				
		}
		
		return $retorno;
	}
	
	function getNmPaginaEntidade(){
	    $nmpagina = "detalhar.php";
	    if($this instanceof vocontrato){
	        $nmpagina = "detalharContrato.php";
	    }
	    return $nmpagina;
	}
	
	function validarDadosEntidadeInstancia($array=null) {
		try{
		    if($array == null){
		        $array = $this->getValoresAtributosObrigatorios();
		    }
		    
			static::validarDadosEntidadeArray($array);			
		}catch (excecaoAtributoObrigatorio $ex){
			$isEntidade = $this->getMensagemInfoRegistroTelaSucesso();
			$msg = $ex->getMsgEconti();
			$nmpagina = $this->getNmPaginaEntidade();
			$msg .= "<br>$isEntidade " . getLinkPesquisaVO($this, $nmpagina);			
			throw new excecaoAtributoObrigatorio($msg);
		}
	}
		
	static function validarDadosEntidadeArray($array) {
		//var_dump($array);
		$msgcomplementar = null;
		foreach ($array as $descricao => $valords){			
			if(is_array($valords)){
				$valor = $valords[0];
				$msgcomplementar .= $valords[1];
			}else{
				$valor = $valords;
			}
			
			if(!isAtributoValido($valor) || (isMoeda($valor) && ($valor=="0,00" || $valor=="0.00" || $valor=="0"))){
				$arrayRetorno[]=$descricao;
				//echoo($descricao);
			}
		}
			
		if(!isColecaoVazia($arrayRetorno)){
		    //$linkPEsquisaVO = getLinkPesquisaVO($this);
			$msg = getArrayComoStringCampoSeparador($arrayRetorno, ";<br>");
			$msg = "<br>Verifique o(s) seguinte(s) campo(s) da função relacionada: <br>'$msg' .";
			if(isAtributoValido($msgcomplementar)){
				$msg .= "<br>$msgcomplementar";
			}			
			throw new excecaoAtributoObrigatorio($msg);
		}
	}
	
	/**
	 * 
	 * @param voentidade $voentidade
	 * @return string
	 */
	static function validarDadosEntidadeVO($voentidade) {
		$nmMetodo = "getValoresAtributosObrigatorios";
		if(method_exists($voentidade, $nmMetodo)){
			$array = $voentidade->$nmMetodo();
		}else{
			//$msg = "Funcao '".$voentidade::getTituloJSP()."'|$nmMetodo";
			throw new excecaoMetodoNaoImplementado($nmMetodo, $voentidade);
		}
	
		//return 	static::validarDadosEntidadeArray($array);
		return 	$voentidade->validarDadosEntidadeInstancia($array);
	}
	
	/**
	 * normaliza aqueles atributos que exigem transformacao pra HTML, como por ex DATA
	 * @param string $voentidade
	 */
	static function normalizarAtributosFromVOGenerico($voentidade){
		$array = (array)$voentidade;
		if(!isColecaoVazia($array)){			
			foreach ($array as $chave => $descricao){
				//varDumpAdmin($chave);
				//varDumpAdmin($descricao);
				if(existeStr1NaStr2ComSeparador("dt*DT", $chave) && isDataSQLValida($descricao, true)){
					//echoo("chave $chave e descricao $descricao" );
					$voentidade->$chave = getData($descricao);
				}
				
				/*if(is_double($descricao) an){
					//echoo("chave $chave e descricao $descricao" );
					$voentidade->$chave = getData($descricao);
				}*/
				
			}			
		}		
	}
		
	static function getVODeRegistroBanco($registro, $isabrirconexao=true){
		$className = get_called_class();
		//try{
		$vo = new $className (null,$isabrirconexao);
		$vo->getDadosBanco($registro);
		/*}catch (Exception $ex){
			throw new excecaoGenerica($ex->getMessage());
		}*/
		return $vo;
	}
	
	function temAtributo($vlAtributoABuscar, $atributoAVerificar=null, $nmAtributo = "Características"){
		if($atributoAVerificar == null){
			$atributoAVerificar = $this->inCaracteristicas;
		}
		
		if(!isAtributoValido($atributoAVerificar)){
			throw new excecaoAtributoObrigatorio("Atributo '$nmAtributo' não pode ser nulo | " . $this->toString());
		}		
				
		return existeItemNoArrayOuString($vlAtributoABuscar, $atributoAVerificar);		
	}
		
	
	function setNmPaginaARetornarConsulta($pagina){
		$this->nmPaginaARetornar = $pagina;
	}
	function getNmPaginaARetornarConsulta(){
		return $this->nmPaginaARetornar;
	}
	
	function setVOEntidadePaginaARetornar($vo){
		$this->voEntidadeARetornar = $vo;
	}
	function getVOEntidadePaginaARetornar(){
		return $this->voEntidadeARetornar;
	}
	function setAlterarEspecifico($boolean){
		$this->isAlterarEspecifico=$boolean;
	}
	function isAlterarEspecifico(){
		return $this->isAlterarEspecifico;
	}	
	
	static function getAtributoSQLDHUltimaAlteracaoEntidade($nmtabelaaux=null){
		if($nmtabelaaux == null){
			$nmtabelaaux = static::getNmTabelaStatic(false);			
		}
		return "$nmtabelaaux.".voentidade::$nmAtrDhUltAlteracao . " AS " . static::getNmAtributoSQLDHUltimaAlteracaoEntidade();
	}	
	
	static function getNmAtributoSQLDHUltimaAlteracaoEntidade($voentidade=null){
		$classname = get_called_class();
		if($voentidade != null){
			$classname = get_class($voentidade);
		}
		return voentidade::$nmAtrDhUltAlteracao.$classname;
	}
	
	static function getNomeObjetoJSP(){
		return static::getTituloJSP();
	}
	
	static function getNomeClasse(){
		$class = static::getNmClassVO();
		return $class;
	}
	
	/*
	 * function validaExclusaoRelacionamentoHistorico(){
	 * $retorno = false;
	 * //so exclui os relacionamentos se a exclusao for de registro historico
	 * //e nao existir outro registro vigente que possa utilizar os relacionamentos
	 * if($this->isHistorico() && !$this->dbprocesso->existeRegistroVigente($this)){
	 * $retorno = true;
	 * }
	 * return $retorno;
	 * }
	 */
	
	function setUsuarioInfoAlteracaoRegistro($vousuarioinfo){
		$this->voUsuarioInfo = $vousuarioinfo;
		if($vousuarioinfo != null && isAtributoValido($vousuarioinfo->id)){
			$this->setUsuarioAlteracaoRegistro($vousuarioinfo->id);
		}	
	}	
	
	function setUsuarioAlteracaoRegistro($cdusu=null){ 
		if(!isAtributoValido($cdusu)){
			$cdusu = getIdUsuarioLogado();
		}
		
		if($cdusu == null || $cdusu == -1){
			throw new excecaoAtributoObrigatorio("Necessário logar no sistema.");
		}		
		
		$this->cdUsuarioInclusao = $cdusu;
		$this->cdUsuarioOperacao = $cdusu;
		$this->cdUsuarioUltAlteracao = $cdusu;
	}
	
	function getColecaoAtributosAlterados(){
		return $this->colecaoAtributosAlterados;
	}
	/**
	 * verifica quais atributos da entidade foram alterados
	 *	Cada atributo do VO deve ser identificado conforme abaixo:			
	 *				$nmatributo = NOME DA COLUNA SQL = $atributo[0];
					$nmAtributoHTML = NOME DO ATRIBUTO NA TELA = $atributo[1];
					$tpAtributo = TIPO DE DADO DO ATRIBUTO SQL = $atributo[2];

	 */
	function setColecaoAtributosAlterados($vocomparar, $isVOACompararBaseSQL=true){
		$nmmetodo = static::$NM_METODO_FILHO_Colunas_Atributos;
		if($vocomparar == null){
			throw new excecaoAtributoInvalido("Entidade com os atributos a comparar não pode ser nulo.");
		}
		
		if (method_exists ( $this, $nmmetodo )) {
			$colecao = $this->$nmmetodo();
			foreach ($colecao as $nmcoluna => $atributo){
				$nmAtributoHTML = $nmcoluna;
				$nmatributo = $atributo;
				if(is_array($atributo)){
					$nmatributo = $atributo[0];
					$nmAtributoHTML = $atributo[1];
					$tpAtributo = $atributo[2];
				}				
				
				$valor = $vocomparar->$nmatributo;				
				//so faz a conversao se estiver comparando com vo consultado
				if($isVOACompararBaseSQL){
					$valor = getValorHTMLPorTpDado($valor, $tpAtributo);					
				}
				
				if($this->$nmatributo != $valor){
					$retorno[] = $nmAtributoHTML;
				}
			}
		}
		$this->colecaoAtributosAlterados = $retorno; 
	}		
	
	/**
	 * presume que a comparacao sera feita sempre com um VO da base
	 * @param string $nmcoluna
	 * @param string $vocomparar
	 * @param string $isVOACompararBaseSQL
	 * @return boolean
	 */
	function isAtributoAlterado($nmcoluna, $vocomparar=null, $isVOACompararBaseSQL=true){		 
		//presume que a colecao ja foi setada em outro momento
		$colecao = $this->colecaoAtributosAlterados;
		if(isColecaoVazia($colecao) && $vocomparar != null){
			//se eh nula eh porque pode nao ter sido setada ainda
			$this->setColecaoAtributosAlterados($vocomparar, $isVOACompararBaseSQL);
			$colecao = $this->colecaoAtributosAlterados;
		}
		
		return !isColecaoVazia($colecao) && in_array($nmcoluna, $colecao);		
	}
	
	function setDadosParaHTML(){
		$arrayatrib = get_object_vars($this);
		//varDumpAdmin($arrayatrib);
		foreach ($arrayatrib as $atrib => $valor){
			try{
				$isDt = isAtributoVOData($atrib);
				if($isDt){
					if(!is_object($valor) && !is_array($valor) && isAtributoValido($valor)){
						//varDumpAdmin("imprimindo $atrib");
						$this->$atrib = getData($valor);
					}				
				}
			}catch(Exception $ex){
				;
			}
		}
	}	
		
	/**
	 * 
	 * @param array $parray
	 * @return string
	 */
	function getLinkPesquisa($parray=null){
	    $retorno = getLinkPesquisaVO($this);
	    //varDumpAdmin(toString($retorno));
	    if($parray != null){
	        $info = $this->getMensagemRetornoTelaSucesso($parray);
	    }
	    return $retorno.$info;
	}
	
	/**
	 * Serve para indicar na tela de mensagem o link direto para a funcao especifica
	 * @return string
	 */
	function getTituloJSPComLinkPesquisa($exibirMsgRetornoDetalhesSucesso = false, $exibirMsgRetornoVOEntidadeDetalhes = false) {
	    if(!$exibirMsgRetornoDetalhesSucesso){
	       $retorno = $this->getTituloJSP();
	    }
	    $retorno .= getLinkPesquisaVO($this, null, "lupa.png", $exibirMsgRetornoDetalhesSucesso, $exibirMsgRetornoVOEntidadeDetalhes);
	    
	    return $retorno;
	}
	
	function isChaveVazia($separator = "*"){
	    $chave = $this->getValorChaveHTML();
	    return !contemElementoDiferente(explode($separator, $chave), array(""));
	}
	
	function getNmImagemLogo($chaveopcional=null){
	    if(!isAtributoValido($chaveopcional)){
	        $chaveopcional = $this->getNmClassVO();
	    }
	    
	    if (method_exists ( $this, "getNmImagemLogoSuperior" )) {
	        return $this->getNmImagemLogoSuperior();
	    }
	    
	   $array[voContratoInfo::getNmClassVO()] = constantes::$NM_IMAGEM_LOGO_SISTEMA_LARANJA;	   
	   $array[voContratoInfo::getTituloJSPConsolidacao()] = constantes::$NM_IMAGEM_LOGO_SISTEMA_VERMELHO;
	   return $array[$chaveopcional];
	}
	
	/*function getColecaoSetorFormulario() {
	    $retorno = null;
	    $colecao = @$_POST [voUsuarioInfo::$nmAtrSetor];
	    
	    if ($colecao != null) {
	        $colecao = getArrayComItemTamanhoFormatado($colecao);
	        $retorno = self::getArrayComoStringCampoSeparador($colecao);
	    }
	    
	    return $retorno;
	}*/
	
	/**
	 * Retorna um array com o nome e o valor de todos os atributos estáticos de uma classe.
	 * @param string|object $classe O nome da classe ou uma instância dela.
	 * @return array
	 */
	static function getAtributosEstaticos($classe) {
	    // Cria uma instância da classe ReflectionClass
	    $reflexao = new ReflectionClass($classe);
	    
	    // Obtém todas as propriedades da classe
	    $propriedades = $reflexao->getProperties();
	    
	    $atributosEstaticos = [];
	    
	    foreach ($propriedades as $propriedade) {
	        // Verifica se a propriedade é estática
	        if ($propriedade->isStatic()) {
	            // Acessa o valor do atributo estático
	            $valor = $propriedade->getValue();
	            
	            // Adiciona o nome e o valor ao array de resultados
	            $atributosEstaticos[$propriedade->getName()] = $valor;
	        }
	    }
	    
	    return $atributosEstaticos;
	}
	
	/**
	 * Retorna um array com o nome e o valor de todos os atributos não estáticos de uma classe.
	 * @param string|object $classe O nome da classe ou uma instância dela.
	 * @param object|null $objeto Uma instância da classe se os atributos não são estáticos.
	 * @return array
	 */
	/*static function getAtributosNaoEstaticos($classe, $objeto) {
	    // Cria uma instância da classe ReflectionClass
	    $reflexao = new ReflectionClass($classe);
	    
	    // Obtém todas as propriedades da classe
	    $propriedades = $reflexao->getProperties();
	    
	    $atributosNaoEstaticos = [];
	    
	    foreach ($propriedades as $propriedade) {
	        // Verifica se a propriedade NÃO é estática
	        if (!$propriedade->isStatic()) {
	            // Se a propriedade é não estática, precisamos de uma instância da classe para pegar o valor
	            if ($objeto === null) {
	                // Se a instância não for fornecida, lançamos um erro
	                throw new Exception("Uma instância da classe é necessária para obter atributos não estáticos.");
	            }
	            
	            // Permite acesso a atributos privados/protegidos para pegar o valor
	            $propriedade->setAccessible(true);
	            
	            // Adiciona o nome e o valor ao array de resultados
	            $atributosNaoEstaticos[$propriedade->getName()] = $propriedade->getValue($objeto);
	        }
	    }
	    
	    return $atributosNaoEstaticos;
	}*/
	
	/**
	 * Retorna um array com o nome e o valor de todos os atributos não estáticos de um objeto.
	 * @param object $objeto Uma instância da classe.
	 * @return array
	 */
	static function getAtributosNaoEstaticos(object $objeto, $apenasNomePropriedade=true, $apenasNaoNulos=false, $arrayNomesAtributosAprocurar=null): null|array {
	    // Cria uma instância da classe ReflectionClass a partir do objeto	    
	    $reflexao = new ReflectionClass($objeto);	    
	    $isProcurarNome = !isColecaoVazia($arrayNomesAtributosAprocurar);
	    
	    // Obtém todas as propriedades da classe
	    $propriedades = $reflexao->getProperties();
	    
	    //$atributosNaoEstaticos = [];
	    
	    foreach ($propriedades as $propriedade) {
	        $retornar = true;
	        if($apenasNaoNulos){
	            //vai ter que checar o valor das propriedades
	            $propriedade->setAccessible(true);
	            $valor = $propriedade->getValue($objeto);	            
	            $retornar = isAtributoValido($valor);
	        }
	        // Verifica se a propriedade NÃO é estática
	        if($retornar){
	            if (!$propriedade->isStatic()) {
	                if($apenasNomePropriedade){
	                    $nomePropriedade = $propriedade->getName();
	                    $propriValida = !$isProcurarNome || existeStringDoArrayNaStringParaEncontrar($nomePropriedade, $arrayNomesAtributosAprocurar);
	                    if($propriValida){
	                        $atributosNaoEstaticos[] = $nomePropriedade;
	                    }	                    
	                }else{
	                    // Permite acesso a atributos privados/protegidos para pegar o valor
	                    $propriedade->setAccessible(true);
	                    $nomePropriedade = $propriedade->getName();
	                    $propriValida = !$isProcurarNome || existeStringDoArrayNaStringParaEncontrar($nomePropriedade, $arrayNomesAtributosAprocurar);
	                    //varDumpAdmin($propriValida . " && " .  $nomePropriedade);
	                    //Adiciona o nome e o valor ao array de resultados
	                    if($propriValida){
	                       $atributosNaoEstaticos[$nomePropriedade] = $propriedade->getValue($objeto);
	                    }
	                }
	            }
	        }
	    }
	    
	    return $atributosNaoEstaticos;
	}
	
	/**
	 * 
	 * @param array|stdClassAtributoEntidade $arrayitem
	 * @param array $pArrayNmAtributosEspecificos
	 * @return string
	 */
	static function incluirItemArrayAtributoEspecifico($arrayitem, $pArrayNmAtributosEspecificos=null){
	    if($pArrayNmAtributosEspecificos == null){
	        $pArrayNmAtributosEspecificos = array();
	    }
	    
	    if($arrayitem instanceof stdClassAtributoEntidade){
	        $idAtributo = $arrayitem->nmAtributoEstatico;
	        $nmAtributo = $arrayitem->nmPropriedade;
	        $tpDadoAtributo = $arrayitem->tpDado;
	        $vlAtributo = $arrayitem->vlPropriedade;
	    }else{	    
    	    $idAtributo = $arrayitem[0];
    	    $nmAtributo = $arrayitem[1];
    	    $tpDadoAtributo = $arrayitem[2];
    	    $vlAtributo = $arrayitem[3];
	    }
	    $pArrayNmAtributosEspecificos[$idAtributo] = array($nmAtributo, $tpDadoAtributo, $vlAtributo);
	    return $pArrayNmAtributosEspecificos;
	}
	
	/**
	 * 
	 * @param string $nmatributo
	 * @return array|string
	 */
	static function getAtributoFormCaracteristicasString($nmatributo){
	    $valor = @$_POST[$nmatributo];
	    if(is_array($valor)){
	        $valor = static::getArrayComoStringCampoSeparador($valor);
    	}
    	return $valor;
	}
	
	static function getNmAtributoFormParaArray($idatributo){
	    $idCampoCarac = $idatributo;
	    $nmCampoCarac = $idCampoCarac ."[]";
	    return $nmCampoCarac;
	}
	
	/**
	 * recupera a hash de atributos pra cada vo entidade
	 * @return stdClassAtributoEntidade[]|null
	 */
	/*private function getHashAtributosEntidade(){
	    $nmMetodo = "getHashAtributos";
	    if (method_exists ( $this, $nmMetodo)) {
	        return $this->$nmMetodo();
	    }
	    return null;
	}*/
	
	static function getHashAtributosEntidade(){
	    $nmMetodo = "getHashAtributos";
	    if (method_exists(static::class, $nmMetodo)){
	        return static::$nmMetodo();
	    }
	    return null;
	}
	
	/**
	 * 
	 * @param string $nmAtributoStatic
	 * @return stdClassAtributoEntidade[]|NULL
	 */
	static function getStdClassHashAtributosEntidade($nmAtributoStatic, $vlPropriedadeOpcional=null){
	    $colecao = static::getHashAtributosEntidade();
	    if($colecao != null){
	        $retorno = $colecao[$nmAtributoStatic];
	        $retorno->vlPropriedade = $vlPropriedadeOpcional;
	    }
	    return $retorno;
	}
	
	/**
	 * funcao que retorna um array dos dados do VO como se fosse registro de retorno de consulta
	 * @return array
	 */
	function getRegistroBancodeVOEntidade(){
	    $colecaoAtrib = $this->getHashAtributosEntidade();
	    if($colecaoAtrib != null){
	        foreach ($colecaoAtrib as $stdatrib){
	            $nmatributo = $stdatrib->nmPropriedade;
	            $retorno[$stdatrib->nmAtributoEstatico] = $this->$nmatributo;	            
	        }	        
	    }
	    return $retorno;
	}
	
	/**
	 * usada para exibir de forma mais direta o id da entidade
	 * @return string
	 */
	function getMensagemDadosChave($exibirMsgRetornoDetalhesSucesso = true, $exibirMsgRetornoVOEntidadeDetalhes = false) {
	    if($exibirMsgRetornoVOEntidadeDetalhes){
	        $retorno = $this->getMensagemInfoRegistroTelaSucesso();
	    }
	    
	    $hashatributos = $this->getHashAtributosEntidade();
	    if($exibirMsgRetornoVOEntidadeDetalhes && isAtributoValido($hashatributos)){
	    //if($exibirMsgRetornoVOEntidadeDetalhes && isAtributoValido($hashatributos)){
	        $conector = "/";
	        //$retorno = "";
	        foreach ($hashatributos as $stdClass){
	            $ischave = $stdClass->isChave;
	            if($ischave){
	                $atributo = $stdClass->nmPropriedade;
	                $vlatributo = $this->$atributo;
	                //varDumpAdmin($stdClass);
	                if(isAtributoValido($stdClass->qtdDigitos)){
	                    $vlatributo = complementarZerosAEsquerda($vlatributo, $stdClass->qtdDigitos);
	                }
	                $retorno.= $vlatributo  . $conector;
	            }
	        }	        
	        $retorno = removerUltimaString($conector, $retorno);	        
	    }/*else{
	        $this->acrescentarMsgComplementarRetornoTela(getMsgHTMLErro("Implemente o método 'HashAtributos' da entidade para exibi-los."));
	    }*/
	    return $retorno;
	}
	
	/**
	 * 
	 * @param voentidade $voentidade
	 * @return voentidade
	 */
	/*function copiarAtributos($voEntidadePaiNova): voentidade {
	    $pai = clone $voEntidadePaiNova;
	    $reflect = new ReflectionClass($this);
	    $properties = $reflect->getProperties();
	    
	    foreach ($properties as $property) {
	        $property->setAccessible(true);
	        // Só copia se a propriedade existir na classe pai
	        if (property_exists($pai, $property->getName())) {
	            $value = $property->getValue($this);
	            $property->setValue($pai, $value);
	        }
	    }
	    
	    return $pai;
	}*/
	
	/**
	 * 
	 * @param voentidade $objetoFilho
	 */
	public function copiarAtributos($objetoFilho) {
        // Usamos ReflectionClass do Pai para saber exatamente o que ele possui
        $reflectionPai = new ReflectionClass ( $this );
        $reflectionFilha = new ReflectionObject ( $objetoFilho );

        foreach ( $reflectionPai->getProperties () as $propPai ) {
            // 1. Filtra para pegar apenas não estáticas
            if (! $propPai->isStatic ()) {
                $nomeProp = $propPai->getName ();                                

                $arrayAtribsNaoCopiados[] = "dbprocesso";
                $arrayAtribsNaoCopiados[] = "varAtributos";
                $arrayAtribsNaoCopiados[] = "varAtributosARemover";
                $arrayAtribsNaoCopiados[] = "varAtributosDBDefault";
                $arrayAtribsNaoCopiados[] = "temTabHistorico";
                $permitecopia = !in_array($nomeProp, $arrayAtribsNaoCopiados);
                                
                if ($permitecopia && $reflectionFilha->hasProperty ( $nomeProp )) {
                    $propFilha = $reflectionFilha->getProperty ( $nomeProp );

                    $propFilha->setAccessible ( true );
                    $valor = $propFilha->getValue ( $objetoFilho );

                    // 2. Restrição: Só copia se o valor tiver sido definido (não for null)
                    if ($valor !== null) {
                        $propPai->setAccessible ( true );
                        $propPai->setValue ( $this, $valor );
                        
                        //varDumpAdmin("copiando $nomeProp com o valor " . toString($valor));
                    }
                }
            }
        }
    }
}
?>