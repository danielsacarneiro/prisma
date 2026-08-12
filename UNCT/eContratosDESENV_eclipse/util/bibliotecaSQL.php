<?php
include_once ("constantes.class.php");
include_once ("bibliotecaFuncoesPrincipal.php");

// bibliotecaSQL
Class dominioTpDadosSQL extends dominio{
	 
	static $CD_TP_DADO_DATA = "DATA";
	static $CD_TP_DADO_STRING = "STRING";
	static $CD_TP_DADO_DECIMAL = "DECIMAL";
	static $CD_TP_DADO_NUMERO = "NUMERO";
	 
	static $DS_TP_DADO_DATA = "data";
	static $DS_TP_DADO_STRING = "String";
	static $DS_TP_DADO_DECIMAL = "Decimal";
	static $DS_TP_DADO_NUMERO = "Numero";
	
	// ...............................................................
	// Construtor
	function __construct () {
		$this->colecao = self::getColecao();
	}
	// ...............................................................
	// FunÃ§Ãµes ( Propriedades e mÃ©todos da classe )
	static function getColecao(){
		return array(
				static::$CD_TP_DADO_DATA => static::$DS_TP_DADO_DATA,
				static::$CD_TP_DADO_STRING => static::$DS_TP_DADO_STRING,
				static::$CD_TP_DADO_DECIMAL => static::$DS_TP_DADO_DECIMAL,
				static::$CD_TP_DADO_NUMERO => static::$DS_TP_DADO_NUMERO,
		);
	}
		
	static function getFuncaoSQL($tpdado){
		$retorno = null;
		if($tpdado == static::$CD_TP_DADO_DATA){
			$retorno = "getVarComoData";
		}elseif ($tpdado == static::$CD_TP_DADO_STRING){
			$retorno = "getVarComoString";
		}elseif ($tpdado == static::$CD_TP_DADO_DECIMAL){
			$retorno = "getVarComoDecimal";
		}elseif ($tpdado == static::$CD_TP_DADO_NUMERO){
			$retorno = "getVarComoNumero";					
		}else{
			throw new excecaoGenerica("Tipo de dados SQL inexistente para determinar função SQL!");
		}
		return $retorno;
	}
	
	/**
	 * serve para formatar os dados do voentidade vindo da html, convertido em base, mas desde que fique igual ao valor quando eh recuperado da base
	 * sem as aspas portanto
	 * @param string $valor
	 * @return string|string
	 */
	static function getFuncaoSQLFormatadoAlteracaoEspecifica($valor, $tpDadoSQL){
		$retorno = $valor;
		if(isAtributoValido($valor)){
			$funcaoSQL = dominioTpDadosSQL::getFuncaoSQL($tpDadoSQL);
			$retorno =  $funcaoSQL($valor);
			
			$charposicao0 = substr($retorno, 0, 1);
			$charposicaoFim = substr($retorno, strlen($retorno)-1, 1);
			
			if($charposicao0 == $charposicaoFim && $charposicaoFim == "'"){
				//quer dizer que se trata de um formato especifico para incluir na base
				//entao vai retirar as aspas no inicio e fim do valor
				$retorno = substr($retorno, 1);			
				$retorno = removerUltimaString("'", $retorno);
			}	
		}
		return $retorno;
	}	
}

/**
 * traz tabela atual + historico para ser usado no join
 * @param string $vo
 * @return string
 */
function getSQLTabelaTrazendoHistorico($vo){
	$nmTabelaOriginal = $vo->getNmTabelaEntidade(false);
	$nmTabelaHist = $vo->getNmTabelaEntidade(true);
	$atributosHist = $atributos = $vo->getAtributosFilho();
	//o sqhist vem com valor apenas na tabela de historico
	$atributosHist[]=voentidade::$nmAtrSqHist;
	$atributos[] = "0";
	$atributos = getSQLStringFormatadaColecaoIN($atributos);
	$atributosHist = getSQLStringFormatadaColecaoIN($atributosHist);
	$nmTabelaGeral = $vo::getNmTabelaGeralComHistorico();
	
	return "(SELECT $atributos FROM $nmTabelaOriginal UNION SELECT $atributosHist FROM $nmTabelaHist) $nmTabelaGeral ";	
}

function getSQLNmContratadaArray($pArrayColunasExtrasNmContratada, $nmAliasOpcional=null, $comAliasNoAtributo=true) {
	
	$nmTabelaContrato = vocontrato::getNmTabelaStatic ( false );
	$nmTabelaPessoaContrato = vopessoa::getNmTabelaStatic ( false );
	
	$colecaoAtributoCoalesceNmPessoa[] =$nmTabelaPessoaContrato . "." . vopessoa::$nmAtrNome;
	$colecaoAtributoCoalesceNmPessoa[] = $nmTabelaContrato . "." . vocontrato::$nmAtrContratadaContrato;
		
	if(!isColecaoVazia($pArrayColunasExtrasNmContratada)){		
		$colecaoAtributoCoalesceNmPessoa = array_merge($colecaoAtributoCoalesceNmPessoa, $pArrayColunasExtrasNmContratada);		
		//exemplos de opcoes
		/*$nmTabelaPessoaContratoInfo = filtroManterDemanda::$NM_TABELA_CONTRATADA_CONTRATO_INFO;
		$nmTabelaContratadaPAAP = filtroManterDemanda::$NM_TABELA_CONTRATADA_PAAP;*/
	}
		
	$alias = vopessoa::$nmAtrNome;
	if(!$comAliasNoAtributo){
		$alias = null;
	}else if(isAtributoValido($nmAliasOpcional)){
		$alias = $nmAliasOpcional;
	}

	return getSQLCOALESCE ( $colecaoAtributoCoalesceNmPessoa,  $alias);
}

function getSQLNmContratada($comAliasNoAtributo = true, $temConsultaPAAP=false, $nmAliasOpcional=null, $comContratadaContratoInfo=false, $nmTabelaContrato=null) {
	if(!isAtributoValido($nmTabelaContrato)){
		$nmTabelaContrato = vocontrato::getNmTabelaStatic ( false );
	}	
	$nmTabelaPessoaContrato = vopessoa::getNmTabelaStatic ( false );
	$nmTabelaPessoaContratoInfo = filtroManterDemanda::$NM_TABELA_CONTRATADA_CONTRATO_INFO;
	$nmTabelaContratadaPAAP = filtroManterDemanda::$NM_TABELA_CONTRATADA_PAAP;
	
	if($comContratadaContratoInfo){
		$colecaoAtributoCoalesceNmPessoa[] = "$nmTabelaPessoaContratoInfo." . vopessoa::$nmAtrNome; 
	}
	
	$colecaoAtributoCoalesceNmPessoa[] =$nmTabelaPessoaContrato . "." . vopessoa::$nmAtrNome;
	$colecaoAtributoCoalesceNmPessoa[] = $nmTabelaContrato . "." . vocontrato::$nmAtrContratadaContrato;
		
	if($temConsultaPAAP){
		$colecaoAtributoCoalesceNmPessoa[] = $nmTabelaContratadaPAAP . "." . vopessoa::$nmAtrNome;
	}
	$alias = vopessoa::$nmAtrNome;
	if(!$comAliasNoAtributo){
		$alias = null;		
	}else if(isAtributoValido($nmAliasOpcional)){
		$alias = $nmAliasOpcional;
	}
	
	return getSQLCOALESCE ( $colecaoAtributoCoalesceNmPessoa,  $alias);
}
function getSQLCOALESCE($arrayAtributos, $nmAtributoRetornoClausulaAS = null) {
	$retorno = "COALESCE (";
	foreach ( $arrayAtributos as $item ) {
		$retorno .= $item . ",";
	}
	
	// retira a ultima virgula
	$retorno = substr ( $retorno, 0, strlen ( $retorno ) - 1 );
	
	$retorno .= ") ";
	if ($nmAtributoRetornoClausulaAS != null) {
		$retorno .= " AS " . $nmAtributoRetornoClausulaAS;
	}
	return $retorno;
}
function getSQLCASE($atributo, $valorAComparar , $valorSeIgual , $valorELSE, $nmAtributoAS=null) {
	if($nmAtributoAS != null){
		$nmAtributoAS = " AS $nmAtributoAS ";		
	}
	return "CASE $atributo WHEN $valorAComparar THEN $valorSeIgual ELSE $valorELSE END $nmAtributoAS";
}
//sintaxe do CASE para comparar atributo nulo eh um pouco diferente
function getSQLCASEIsNULL($atributo, $valorSeNulo, $valorSeNaoNulo, $nmAtributoAS=null) {
	return getSQLCASE("", " $atributo IS NULL ", $valorSeNulo, $valorSeNaoNulo, $nmAtributoAS);
}

function getSQLCASEBooleano($expressaoBooleana, $resultadoSeTrue, $resultadoSeFalse, $nmAtributoAS=null) {
	return getSQLCASE("", $expressaoBooleana, $resultadoSeTrue, $resultadoSeFalse, $nmAtributoAS);
}

function getDataSQL($dataWeb) {
	$retorno = "";
	if ($dataWeb != null) {
		//varDumpAdmin($dataWeb);
		// $retorno = date("Y-m-d", strtotime($dataSQL));
		$retorno = implode ( "-", array_reverse ( explode ( "/", $dataWeb ) ) );
	}
	return $retorno;
}

/**
 * consulta que permite trazer os vigentes incluindo data futura com alguma validacao se necessaria
 * @param string $pNmTableEntidade
 * @param string $pNmColDtInicioVigencia
 * @param string $pNmColDtFimVigencia
 * @param string $sqlValidacaoComplementarDtFutura
 * @return string
 */
function getSQLDataVigenteSqSimplesComDataFutura($pNmTableEntidade, $pNmColDtInicioVigencia, $pNmColDtFimVigencia, $sqlValidacaoComplementarDtFutura) {		
	//pega filtro vigencia com data futura apenas para os ja assinados, posto que ja podem ser considerados como vigentes	
	$pArrayParam[0] = $pNmTableEntidade;
	$pArrayParam[4] = getDataHoje();
	$pArrayParam[5] = $pNmColDtInicioVigencia;
	$pArrayParam[6] = $pNmColDtFimVigencia;
	$pArrayParam[9] = true;	
	$pArrayParam[11] =  $sqlValidacaoComplementarDtFutura;
	
	$filtroVigenteDtFutura = getSQLDataVigenteArrayParam($pArrayParam) ;
	$retorno = $filtroVigenteDtFutura;
	
	//echooAdmin($retorno);
	
	//a tabela interna usa a coluna generica de datavigencia contrato
	//$sqlSubstituicaoJoinContratoATUAL .= $conector . getSQLDataVigenteSqSimples ( null, $nmcoldtinicioTemp, $nmcoldtfimTemp );	
	//$retorno = "(($filtroVigenteSimples) OR ($filtroVigenteDtFutura))";	
	
	return $retorno;
}

function getSQLDataVigenteSqSimples($pNmTableEntidade, $pNmColDtInicioVigencia, $pNmColDtFimVigencia) {
	$pDataComparacao = getDataHoje();
	
	return getSQLDataVigente ( $pNmTableEntidade, null, null, null, $pDataComparacao, $pNmColDtInicioVigencia, $pNmColDtFimVigencia );
}
function getSQLDataNaoVigenteSqSimples($pNmTableEntidade, $pNmColDtInicioVigencia, $pNmColDtFimVigencia) {
	$pDataComparacao = getDataHoje();
	
	return getSQLDataNaoVigente ( $pNmTableEntidade, null, null, null, $pDataComparacao, $pNmColDtInicioVigencia, $pNmColDtFimVigencia );
}
function getSQLDataVigenciaFutura($pNmTableEntidade, $pNmColDtInicioVigencia, $pDataComparacao=null) {
	if($pDataComparacao == null){
		$pDataComparacao = getDataHoje();
	}
	if ($pNmTableEntidade != null) {
		$pNmTableEntidade = "$pNmTableEntidade.";
	}
	$nmColDtInicioVigencia = $pNmTableEntidade . $pNmColDtInicioVigencia;

	$sqlFinal = "( " . $nmColDtInicioVigencia . " > " . getVarComoDataSQL ( $pDataComparacao ) . ")";

	return $sqlFinal;
}
function getSQLDataNaoVigente($pNmTableEntidade, $pNmColSequencial, $pChaveTuplaComparacaoSemSequencial, $pChaveGroupBy, $pDataComparacao, $pNmColDtInicioVigencia, $pNmColDtFimVigencia) {
	if ($pNmTableEntidade != null) {
		$pNmTableEntidade = "$pNmTableEntidade.";
	}
	$nmColDtInicioVigencia = $pNmTableEntidade . $pNmColDtInicioVigencia;
	$nmColDtFimVigencia = $pNmTableEntidade . $pNmColDtFimVigencia;
	
	$sqldatanula = getSQLFiltroDataINValida($nmColDtInicioVigencia) . " AND ". getSQLFiltroDataINValida($nmColDtFimVigencia);
	$sqlFinal = "( " . $nmColDtFimVigencia . " < " . getVarComoDataSQL ( $pDataComparacao ) . " OR ($sqldatanula))";
	
	//$sqlFinal = "( " . $nmColDtFimVigencia . " < " . getVarComoDataSQL ( $pDataComparacao ) . ")";
	//echooAdmin($sqldatanula);
	
	return $sqlFinal;
}
function getSQLDataVigenteSimplesPorData($pNmTableEntidade, $pDataComparacao, $pNmColDtInicioVigencia, $pNmColDtFimVigencia) {
	return getSQLDataVigente ( $pNmTableEntidade, null, null, null, $pDataComparacao, $pNmColDtInicioVigencia, $pNmColDtFimVigencia );
}

function getSQLDataVigente($pNmTableEntidade, $pNmColSequencial, $pChaveTuplaComparacaoSemSequencial, $pChaveGroupBy, $pDataComparacao, $pNmColDtInicioVigencia, $pNmColDtFimVigencia, $isTrazerMaiorSqVigente=false) {
	$pArrayParam = array(
			$pNmTableEntidade,
			$pNmColSequencial,
			$pChaveTuplaComparacaoSemSequencial,
			$pChaveGroupBy,
			$pDataComparacao,
			$pNmColDtInicioVigencia,
			$pNmColDtFimVigencia,
			$isTrazerMaiorSqVigente);
	
	return getSQLDataVigenteArrayParam($pArrayParam);	
}

function formataArrayChaveTuplaComparacaoSequencial($pChaveTuplaComparacaoSemSequencial, $pNmTableEntidade){
	if(is_array($pChaveTuplaComparacaoSemSequencial)){
		for ($i=0; $i< sizeof($pChaveTuplaComparacaoSemSequencial); $i++){
			$atributo = $pChaveTuplaComparacaoSemSequencial[$i];
			if(strpos($atributo, ".") === false){
				if(isAtributoValido($pNmTableEntidade)){
					$pNmTableEntidadeTemp = "$pNmTableEntidade.";
				}
				$atributo = $pNmTableEntidadeTemp . $atributo;
				$pChaveTuplaComparacaoSemSequencial[$i]=$atributo;
			}
				
		}
		$pChaveTuplaComparacaoSemSequencial = getColecaoEntreSeparador($pChaveTuplaComparacaoSemSequencial, ",");
	}
	
	return $pChaveTuplaComparacaoSemSequencial;
}

function getSQLDataVigenteArrayParam($pArrayParam) {	
	$pNmTableEntidade = $pArrayParam[0];
	$pNmColSequencial = $pArrayParam[1];
	$pChaveTuplaComparacaoSemSequencial = $pArrayParam[2];
	//$pChaveGroupBy = $pArrayParam[3];
	$pDataComparacao = $pArrayParam[4];
	$pNmColDtInicioVigencia = $pArrayParam[5];
	$pNmColDtFimVigencia = $pArrayParam[6];
	$isTrazerMaiorSqVigente = $pArrayParam[7];	
	$sqlFiltroInternoMaiorSq = $pArrayParam[8];
	$isTrazerVigenciaFutura = $pArrayParam[9];
	$isPermiteDataFimNula = $pArrayParam[10];
	$sqlValidacaoComplementarDtFutura = $pArrayParam[11];
	
	if($isPermiteDataFimNula  === null){
		$isPermiteDataFimNula = true;
	}
	
	$pChaveTuplaComparacaoSemSequencial = formataArrayChaveTuplaComparacaoSequencial($pChaveTuplaComparacaoSemSequencial,$pNmTableEntidade);
	
	$nmColDtInicioVigencia = $pNmColDtInicioVigencia;
	$nmColDtFimVigencia = $pNmColDtFimVigencia;
	
	//se os atributos ja vierem preenchidos com o nome da tabela, nao precisa inclui-la
	if(isAtributoValido($pNmTableEntidade) && !(existeStr1NaStr2(".", $pNmColDtInicioVigencia) || existeStr1NaStr2(".", $pNmColDtFimVigencia))){
	//if(isAtributoValido($pNmTableEntidade)){
		$nmColDtInicioVigencia = "$pNmTableEntidade." . $pNmColDtInicioVigencia;
		$nmColDtFimVigencia = "$pNmTableEntidade." . $pNmColDtFimVigencia;
	}
	
	if($isPermiteDataFimNula){
		$sqlPermiteDataFimNula = " OR ( $nmColDtInicioVigencia  <= " . getVarComoDataSQL ( $pDataComparacao ) . "\n AND $nmColDtFimVigencia IS NULL" . ")";
		//echo "NULO";
	}else{
		$sqlNAOPermiteDataFimNula = " $nmColDtFimVigencia IS NOT NULL AND $nmColDtFimVigencia <> '0000-00-00' AND ";
		//echo "NAO NULO";
	}
	//$sqlComparacaoDatas = "(( " . getVarComoDataSQL ( $pDataComparacao ) . " BETWEEN " . $nmColDtInicioVigencia . "\n AND " . $nmColDtFimVigencia . "\n ) OR ( " . $nmColDtInicioVigencia . " <= " . getVarComoDataSQL ( $pDataComparacao ) . "\n AND " . $nmColDtFimVigencia . " IS NULL" . ")";
	$sqlComparacaoDatas = "(( $sqlNAOPermiteDataFimNula " . getVarComoDataSQL ( $pDataComparacao ) . " BETWEEN " . $nmColDtInicioVigencia . "\n AND " . $nmColDtFimVigencia . "\n ) " . $sqlPermiteDataFimNula;
	
	if($isTrazerVigenciaFutura){
		$sqlComparacaoDatas .= "\n OR ( " . $nmColDtInicioVigencia . " > " . getVarComoDataSQL ( $pDataComparacao ) . "$sqlValidacaoComplementarDtFutura)";
		//echo "FUTURA";
	}
	
	$sqlComparacaoDatas .= ")";
	
	$sqlFinal = "($sqlComparacaoDatas";	

	if($isTrazerMaiorSqVigente){	    
		//$sqlFinal .= " AND (EXISTS SELECT MAX($pNmColSequencial) FROM $pNmTableEntidade WHERE )";
		//echo "entrou";
		
		if($sqlFiltroInternoMaiorSq != null){
			$sqlFiltroInternoMaiorSq = " AND " . $sqlFiltroInternoMaiorSq;
		}
		
		$sqlFinal .=
		" AND (("
				. $pChaveTuplaComparacaoSemSequencial
				. ", $pNmTableEntidade.". $pNmColSequencial
				. ")\n IN \n( SELECT "
				. $pChaveTuplaComparacaoSemSequencial
				. ", MAX($pNmTableEntidade.$pNmColSequencial)"
				. "\n FROM "
				. $pNmTableEntidade
				. " WHERE $sqlComparacaoDatas"
				. $sqlFiltroInternoMaiorSq
				. "\n GROUP BY "
				. $pChaveTuplaComparacaoSemSequencial
				. "))";
		
	}	
	
	$sqlFinal .= ") ";
	
	//echooAdmin($sqlFinal);
	
	return $sqlFinal;
}

function getSQLDataBetween($nmColuna, $data1, $data2){
	return "$nmColuna BETWEEN " . getDataSQL ( $data1 ) . " AND " . getDataSQL ( $data2 );
}

function getSQLIntervaloDatas($tableEntidade, $pNmColDataAComparar, $data1, $data2) {
	if ($data1 == null)
		$data1 = constantes::$DATA_INICIO;
	
	if ($data2 == null)
		$data2 = constantes::$DATA_FIM;
	
	if(isAtributoValido($tableEntidade)){
		$tableEntidadetemp = "$tableEntidade.";
	}
	
	$coluna = $tableEntidadetemp . $pNmColDataAComparar;
	$retorno = "( $coluna BETWEEN '" . getDataSQL ( $data1 ) . "'\n AND '" . getDataSQL ( $data2 ) . "'\n )";
	
	/*
	 * $retorno =
	 * "( ( "
	 * . $coluna
	 * . " BETWEEN '"
	 * . $data1
	 * . "'\n AND '"
	 * . $data2
	 * . "'\n ) OR ( "
	 * . nmColDtInicioVigencia
	 * . " <= "
	 * . pDataComparacao
	 * . " "
	 * . "\n AND "
	 * . nmColDtFimVigencia
	 * . " IS NULL"
	 * . ") )";
	 */
	
	return $retorno;
}

/**
 * $colecaoAtributos eh array binario com chave a coluna retornada e a descricao eh o alias desejado
 * @param string $colecaoAtributos
 * @param string $isString
 * @param string $comparenteses
 * @return string|mixed
 */
function getSQLStringFormatadaColecaoAtributosTabela($colecaoAtributos) {
	$separador = ",\n";
	if ($colecaoAtributos != null) {
		$tamanho = count ( $colecaoAtributos );
		// echo "<br> qtd registros: " . $tamanho;	
		foreach ($colecaoAtributos as $atributo => $alias) {
			$retorno .= getSQLColunaComAlias($atributo, $alias) . $separador;
		}
		//$retorno = substr ( $retorno, 0, count ( $retorno ) - 2 );
		$retorno = removerUltimaString($separador, $retorno);
	}
	
	return $retorno;
}

function getSQLColunaComAlias($atributo, $alias=null) {
	if(isAtributoValido($alias)){
		$alias = " AS $alias";
	}
	$retorno = $atributo . $alias;	
	// echo $retorno;
	return $retorno;
}


/**
 * para facilitar a localizacao da funcao
 * @param string $colecaoValores
 * @param string $isString
 * @param string $comparenteses
 * @return string
 */
function getColecaoComoStringFormatada($colecaoValores, $isString=false, $comparenteses=false) {
	return getSQLStringFormatadaColecaoIN($colecaoValores, $isString, $comparenteses);
}

/**
 * pra ajudar na localizacao
 * @return string
 */
function getArraySQLComoStringFormatadaIN($colecaoValores, $isString=false, $comparenteses=false){
    return getSQLStringFormatadaColecaoIN($colecaoValores, $isString, $comparenteses);
}

/**
 * funcao oficial formatacao colecao para funcao sql IN
 * @param array $colecaoValores
 * @param boolean $isString
 * @param boolean $comparenteses
 * @return string|array
 */
function getSQLStringFormatadaColecaoIN($colecaoValores, $isString=false, $comparenteses=false) {
	$separador = ",";
	$retorno = getColecaoEntreSeparadorAspas ( $colecaoValores, $separador, $isString );	
	if($comparenteses){
		$retorno = "($retorno)";
	}		
	return $retorno;
}

function getSQLStringArgumentosFormatadoColecao($colecaoValores, $nmAtributo, $operadorSQL, $operadorValor, $isString) {
	$retorno = "";
	$aspas = "'";
	
	$isOperadorSQLLIKE = (mb_stripos ( $operadorValor, "LIKE" ) !== false);
	// echo $isOperadorSQLLIKE;
	
	if ($colecaoValores != null) {
		$tamanho = count ( $colecaoValores );
		// echo "<br> qtd registros: " . $tamanho;
		
		for($i = 0; $i < $tamanho; $i ++) {
			$atrib = $colecaoValores [$i];
			
			if ($atrib != null) {
				
				if ($isString) {
					
					if ($isOperadorSQLLIKE)
						$atrib = "%" . $atrib . "%";
					
					$atrib = $aspas . $atrib . $aspas;
				}
				
				$retorno .= "\n" . $nmAtributo . $operadorValor . $atrib . $operadorSQL;
			}
			// echo "$retorno<br>";
		}
		// tamanho da string retirada do fim do retorno
		$qtdCharFim = strlen ( $retorno ) - strlen ( $operadorSQL );
		// echo $qtdCharFim;
		$retorno = substr ( $retorno, 0, $qtdCharFim );
	}
	// echo $retorno;
	return $retorno;
}

function getSQLBuscarUMAStringCampoSeparador($atribSQLProcurado, $atribSQLProcurarEm, $separador="*"){
    $atribSQLProcurado = $separador.$atribSQLProcurado.$separador;
    $atribSQLProcurado = "%$atribSQLProcurado%";
    
    $atribSQLProcurarEm = "CONCAT('$separador', $atribSQLProcurarEm, '$separador')";
    return "$atribSQLProcurarEm LIKE '$atribSQLProcurado'";    
}

/**
 * Busca dentro de um atributo string com campo separador no banco de dados
 * @param string $colecaoAtributos //NAO DEVE SER CHAVEADO...ARRAY SIMPLES
 * @param string $nmAtributo
 * @param string $operador
 * @return string
 */
function getSQLBuscarStringCampoSeparador($colecaoValores, $nmAtributo, $operador = "OR", $trazerColunaNulaSeExceto = true) {
	if(!isAtributoValido($operador)){
		$operador = "OR";
	}
	//$strFormato = " LOCATE('$tpDemandaContrato',".voDemanda::$nmAtrTpDemandaContrato.") ";
	//ECHO (" OPERADOR $operador ");
	$retorno = "";
	$separador = "";
	$sqlcomplementar = getSQLBuscarUMAStringCampoSeparador(constantes::$CD_OPCAO_NENHUM, $nmAtributo);	

	if ($colecaoValores != null) {

		if(!is_array($colecaoValores)){
			$colecaoValores = array($colecaoValores);
		}
		
		$is_exceto = in_array(constantes::$CD_OPCAO_EXCETO, $colecaoValores);
		if($is_exceto){
		    //varDumpAdmin($colecaoValores);
			$colecaoValores = removeElementoArray($colecaoValores, constantes::$CD_OPCAO_EXCETO);
			$sql_exceto = " NOT ";
			
			if($trazerColunaNulaSeExceto){
				$sqlTRazerColunaNula = " OR $nmAtributo IS NULL";
			}
		}
		
		$tamanho = count ( $colecaoValores );
		// echo "<br> qtd registros: " . $tamanho;

		for($i = 0; $i <= $tamanho; $i ++) {
			$atrib = $colecaoValores [$i];

			if ($atrib != null) {
				if(constantes::$CD_OPCAO_NENHUM == $atrib){				    
					$retorno .= " $separador ($nmAtributo  IS NULL OR $sqlcomplementar)";
				}else{
				    $retorno .= " $separador " . getSQLBuscarUMAStringCampoSeparador($atrib, $nmAtributo);				    
					//$retorno .= " $separador LOCATE('$atrib',$nmAtributo) ";
				}
				$separador = " $operador ";
			}
		}
		
		$retorno = "$sql_exceto($retorno)$sqlTRazerColunaNula";
		//varDumpAdmin($retorno);
		if(isAtributoValido($sqlTRazerColunaNula)){
			$retorno = getAtributoEntreParenteses($retorno);
		}
	}
	
	if($retorno == "()"){
		$retorno = null;
	}
	// echo $retorno;
	return $retorno;
}

/**
 * busca se o atributo passado como parametro eh nulo ou nao , ou eh do tipo sim ou nao: NADA MAIS QUE ISSO
 * 
 * $arrayCondicaoSubstPorAtributo substitui a condicao normal por aquela passada pelo array
 * $arrayValorAverificarPorAtributo substitui a verificacao de NULL ou NOT null pela comparacao com o valor passado pelo array
 * 
 * @param string $colecaoAtributos
 * @param string $nmAtributoColecao
 * @param string $operador
 * @return string
 */
function getSQLBuscarAtributoSimOuNaoOuSeNulo($colecaoAtributos, $nmAtributoColecao, $operador = "OR", $isTpOperacaoSeNulo = true
        , $arrayCondicaoSubstPorAtributo=null, $arrayValorAverificarPorAtributo=null) {
	$retorno = "";
	$separador = "";
	if ($colecaoAtributos != null) {
		
		if (! is_array ( $colecaoAtributos )) {
			$colecaoAtributos = array (
					$colecaoAtributos 
			);
		}
		
		$tamanho = count ( $colecaoAtributos );
		// echo "<br> qtd registros: " . $tamanho;
						
		for($i = 0; $i <= $tamanho; $i ++) {
		    $filtroselecao = null;
			$str_comparar = "NULL";
			$atrib = $colecaoAtributos [$i];			
			
			if ($atrib != null) {
				$arrayAtrib = explode ( CAMPO_SEPARADOR, $atrib );
				$chave = $arrayAtrib [0];
				$opcaoSelecionada = $arrayAtrib [1];
				// echoo($atrib);
				if (isAtributoValido ( $opcaoSelecionada )) {
					if ($isTpOperacaoSeNulo) {

						if($arrayValorAverificarPorAtributo != null && $arrayValorAverificarPorAtributo[$chave] != null){							
							$arraycomparar = $arrayValorAverificarPorAtributo[$chave];
							$filtroselecao = $arraycomparar[$opcaoSelecionada];								
						}else{
							//se a consulta eh pra verificar se eh nulo
							if (constantes::$CD_NAO == $opcaoSelecionada) {
								$comparacaoTemp = " IS $str_comparar";
							} else {
								$comparacaoTemp = " IS NOT $str_comparar";
							}							
						}
						
					} else {						
						//ou se a consulta eh pra verificar se eh sim ou nao
						$comparacaoTemp = " = " . getVarComoString ( $opcaoSelecionada );
					}
					$nmAtributoAtual = dominio::getDescricaoStatic ( $chave, $nmAtributoColecao );
					if(isAtributoValido($filtroselecao)){
						$filtroselecao = str_replace(constantes::$CD_CAMPO_SUBSTITUICAO, $nmAtributoAtual, $filtroselecao);
						$condicao = $filtroselecao;
					}else{
						$condicao = " $nmAtributoAtual  $comparacaoTemp ";
					}
					//varDumpAdmin($condicao);

					//para o caso de algum atributo precisar de uma validacao a mais					
					if($arrayCondicaoSubstPorAtributo != null && isAtributoValido($arrayCondicaoSubstPorAtributo[$chave])){
						$arraytemp = $condicaoExtra = $arrayCondicaoSubstPorAtributo[$chave];
						if(isAtributoValido($condicaoExtra)){						    
						    if(!is_array($condicaoExtra)){
						        $condicao = str_replace(constantes::$CD_CAMPO_SUBSTITUICAO, $condicao, $condicaoExtra);
						        $retorno .= $separador . $condicao;						        
						    }else{
						        $novooperador = $arraytemp[0];
						        $condicaoExtra = $arraytemp[1];
						        //se for array, eh pq tem a indicacao da operacao da nova condicao
						        $condicao = str_replace(constantes::$CD_CAMPO_SUBSTITUICAO, $condicao, $condicaoExtra); 
						        $retorno .= $novooperador . $condicao;						        
						    }
						    
						    
							//varDumpAdmin($retorno);
						}						
					}else{
						$retorno .= $separador . $condicao;
					}
				}
				$separador = " $operador ";
			}
		}
		
		$retorno = "($retorno)";
	}
	return $retorno;
}

/**
 * FUNCOES MANIPULACAO
 */
function substituirCaracterSQLLike($param) {
	return substituirCaracterEspecial ( "*", "%", $param );
}
function getSQLLike($param) {
	return " LIKE '%$param%'";
}
function substituirCaracterEspecial($strOrigem, $strDestino, $param) {
	$retorno = null;
	if ($param != null) {
		$retorno = str_replace ( $strOrigem, $strDestino, $param);
		// $retorno = str_replace($strOrigem, $strDestino, $param);
	}
	return $retorno;
}
function getVarComoString($param, $aspasSimples=true) {
	// return "'" . utf8_encode($param) . "'";
	if($aspasSimples){
		$retorno = "null";
		if ($param != null) {
			// corrige a existencia de aspas simples pq dah pau no banco
			$valor = str_replace ( "'", '"', $param );
			$valor = str_replace("\xC2\xAD", "", $valor); // "\xC2\xAD" é o traco naoseparavel do word a representação UTF-8 do caractere
			if(is_string($valor)){
				$retorno = "'" . trim ( $valor ) . "'";
			}else{
				varDumpAdmin("VERIFICAR ERRO MONITORADO-Verifique se o parametro se trata de um Array.");
				varDumpAdmin($valor);
			}
		}
	}else{
		$retorno = getVarComoStringAspasDuplas($param);
	}
	
	return $retorno;
}
function getVarComoNumero($param) {
	$retorno = "null";
	//echo $param;
	$isNum = isNumero ( $param );
	if ($isNum) {
		$retorno = trim ( $param );
		// echo "EH NUMERO";
	}else{
		if(is_array($param)){
			return getArrayComoStringCampoSeparador($param) . "AO VER ESSA MENSAGEM, INFORMAR AO " . voMensageria::$EXCELENTISSIMO_SR_DOUTOR;
			//throw new excecaoGenerica("Parâmetro incluído não deve ser array.");
		}
		
		if(trim($param) != "" && trim($param) != constantes::$CD_CAMPO_NULO)
			throw new excecaoGenerica("Parâmetro incluído não é um número: $param .");
	}
	return $retorno;
}
function getVarComoDecimal($param, $setaStrNullSeNulo=true) {
	return getDecimalSQL ( $param, $setaStrNullSeNulo);
}
function getVarComoData($param) {
	return getVarComoDataSQL ( $param );
}
function getVarComoDataSQL($param, $comaspas=true) {
	$retorno = "null";
	// echo "<br> parametro conversao data sql:".$param;
	if ($param != null){
		$retornosql = (substr ( $param, 6, 4 )) . "-" . substr ( $param, 3, 2 ) . "-" . substr ( $param, 0, 2 );
		
		$retorno = $retornosql;
		if($comaspas){
			$retorno = "'$retornosql'";
		}		
		//$retorno = str_replace("''", "'", $retorno);
		
		if (!isDataValidaNaoVazia($retornosql)){
			throw new excecaoAtributoInvalido("Atributo data SQL inválido: $retorno.");
		}
	}
	
	return $retorno;
}

function isFormatoDecimalBrasil($numero){
	return strpos($numero, ",") !== false;
}

function getDecimalSQL($param, $setaStrNullSeNulo=true) {	
	$retorno = "null";
	if(!$setaStrNullSeNulo){
		$retorno = null;
	}
	$valor = str_replace ( " ", "", "$param" );
	
	if(isFormatoDecimalBrasil($param)){		
		$valor = str_replace ( ".", "", "$valor" );
		$valor = str_replace ( ",", ".", "$valor" );
	}
		
	//echo $param;	
	// echo $valor;
	if (is_numeric($valor )) { 
		$retorno = $valor;
		 //echoo("$valor É NÚMERO! <BR>");
	}else{
		if(trim($param) != "")
			throw new excecaoGenerica("Parâmetro incluído não é um decimal: $param .");
	}	
	 //echoo(" $param retornando $valor");
	
	return $retorno;
}
function getSQLConcatenar($string1, $string2, $separador="", $alias=null){
    $retorno = "CONCAT($string1, '$separador', $string2)";
    if(isAtributoValido($alias)){
        $retorno = "$retorno AS $alias";
    }
    return $retorno;
}
function getDataSQLFormatada($ano, $mes, $dia) {
	return " CONCAT($ano,'-', RIGHT(CONCAT ('0',$mes),2), '-', RIGHT(CONCAT ('0',$dia),2)) ";
}
function getDataSQLDiferencaAnos($data1, $data2, $casasdecimais=1) {
	//return " TIMESTAMPDIFF(YEAR, $data1, $data2) ";
	return " ROUND(DATEDIFF($data2, $data1)/365, $casasdecimais) ";
}
function getDataSQLDiferencaDias($data1, $data2, $modulo=false) {
	// echoo("data $data1");
	$retorno = "DATEDIFF($data2, $data1)"; 
	if($modulo){
		$retorno = "ABS($retorno)";
	}
	return " $retorno ";
}

function getDataSQLSomaDias($data1, $dias) {
	// echoo("data $data1");
	return " date_add($data1, interval $dias day) ";
}

/**
 * funcao que serve para indicar o atributo que sera comparado e se sera operacao de igual ou de diferenca
 * via de regra, recebera um array bidirecional: posicao 0 eh a operacao, posicao 1, os dados
 * @param string $param
 * @param string $nmTabelaAtributo
 * @param string $nmTabela
 * @return string
 */
 function getSQLFiltroAtributoArrayComparacao($param, $nmAtributo, $nmTabelaParam=null, $isString = true){
	$operador = " = ";
	$operadorIN = " IN ";
	$dados = $param;
	if(is_array($param)){
		if($param[0] == constantes::$CD_OPCAO_CONSULTA_DIFERENTE
				|| $param[0] == constantes::$CD_OPCAO_CONSULTA_IGUAL){
					$dados = $param[1];

					if($param[0] == constantes::$CD_OPCAO_CONSULTA_DIFERENTE){
						$isDiferente  = true;
						$strTemp = "";
						$operador = " <> ";
						$operadorIN = " NOT IN ";
					}
		}
	}
		
	$comparar = " $operador '$dados' ";
	if(is_array($dados)){
		$comparar = " $operadorIN (" . getSQLStringFormatadaColecaoIN($dados, $isString) . ") ";
	}
	
	if($nmTabelaParam != null){
		$nmTabelaParam = "$nmTabelaParam.";
	}
	
	if($isDiferente){
		$strTemp = " $nmTabelaParam" . "$nmAtributo IS NULL OR "  ;
		
	}
	
	$retorno = " ($strTemp $nmTabelaParam" . $nmAtributo . "$comparar) ";
	
	return $retorno;
}

function removeNomeTabelaDoAtributo($atributo){
	$retorno = $atributo;
	$arraytemp = explode(".", $retorno);
	if(is_array($arraytemp) && sizeof($arraytemp) > 1){
		$nmTabelaARemover = $arraytemp[0];
		//$nmTabelaARemover = str_replace(",", "", $nmTabelaARemover);
		//echoo($atributo );
		$retorno = str_replace("$nmTabelaARemover.", "", $retorno);
	}
	return $retorno;
}

function removeNomeTabelaAtributoArray($arraytemp){
	if(is_array($arraytemp)){
		for($i=0; $i<sizeof($arraytemp);$i++){
			if(isAtributoValido($arraytemp[$i])){
				$arraytemp[$i] = removeNomeTabelaDoAtributo($arraytemp[$i]);
			}
		}
	}
	return $arraytemp;
}

function incluiNomeTabelaAtributoArray($arraytemp,$nmTabela){	
	if(is_array($arraytemp)){
		for($i=0; $i<sizeof($arraytemp);$i++){
			if(isAtributoValido($arraytemp[$i])){
				$arraytemp[$i] = "$nmTabela." . $arraytemp[$i];
			}
		}
	}
	return $arraytemp;
}

function getSQLConsultaIntervaloData($colunaAComparar, $pValorData, $pOperacaoData){	
	return "($colunaAComparar IS NOT NULL AND $colunaAComparar $pOperacaoData " . getVarComoData($pValorData) . ") ";	
}

function getSQLFiltroDataValidaNaoVazia($nmAtributo){
	return " $nmAtributo IS NOT NULL AND $nmAtributo <> '0000-00-00' ";	
}

function getSQLFiltroDataINValida($nmAtributo){
	return " ($nmAtributo IS NULL OR $nmAtributo = '0000-00-00') ";
}

/**
 * retorna o formato sql para comparar tuplas, inclusive informando, quando necessario, se o valor/tipo do atributo exige aspas ou nao
 * @param string $arrayBiAtributosEValoresETipo
 * @param string $operacao
 * @return string
 */
function getSQLComparacaoTupla($arrayBiAtributosEValoresETipo, $operacao = "="){
	//var_dump($arrayBiAtributosEValoresETipo);
	foreach ($arrayBiAtributosEValoresETipo as $atributo => $arrayValorEtipo){
		$tuplaAtributos .= "$atributo,";
		
		$valor = $arrayValorEtipo;
		$temAspas = false;
		if(is_array($arrayValorEtipo)){
			$valor = $arrayValorEtipo[0];
			$temAspas = $arrayValorEtipo[1];
		}		
		
		if($temAspas){
			$valor = getVarComoString($valor);
		}
		$tuplaValores .= "$valor,";
	}
	
	$tuplaAtributos = removerUltimaString(",", $tuplaAtributos);
	$tuplaValores = removerUltimaString(",", $tuplaValores);
	
	return "($tuplaAtributos) $operacao ($tuplaValores)";
}

function getComparacaoWhereDataVigencia($nmAtributoTabela){
	return getSQLCASE($nmAtributoTabela
			, constantes::$CD_DATA_INVALIDA_SQL
			, 'NULL'
			, $nmAtributoTabela);
}

/**
 * $arrayatributosJoin eh usado quando outros atributos farao parte da clausula JOIN com a tabela principal
 * @param string $voentidade
 * @param string $nmAtributoSq
 * @param string $arrayatributosJoin
 * @param string $joinTabs
 * @param string $nmTabRETORNOEntidadeATUAL
 * @return string
 */
function getQueryEntidadeTermoAtual($voentidade, $nmAtributoSq, $arrayatributosJoinSEMSQ = null, $joinTabs = "\n LEFT JOIN ") {	
	$nmTabelaPrincipal = $voentidade::getNmTabelaStatic ( false );
	
	$arraygroupby = $voentidade->getAtributosChavePrimaria();
	if($arrayatributosJoinSEMSQ != null){
		$arraygroupby = $arrayatributosJoinSEMSQ;
	}
	//$voentidade = new voContratoInfo();

	$nmTabEntidadeMAXSq = $nmTabelaPrincipal . "_MAX_SQ_XXX";
		
	$groupbyinterno = getSQLStringFormatadaColecaoIN($arraygroupby);
	
	$queryJoin .= " $joinTabs ((SELECT " . $groupbyinterno;
	$queryJoin .= ", MAX($nmAtributoSq) AS " . $nmAtributoSq;
	$queryJoin .= " FROM $nmTabelaPrincipal ";
	$queryJoin .= " GROUP BY " . $groupbyinterno;
	// $queryJoin .= " FROM $nmTabContratoInterna $queryAdicionalWhereInterno $strFiltroAdicional GROUP BY " . $groupbyinterno;
	$queryJoin .= "\n) $nmTabEntidadeMAXSq \nINNER JOIN $nmTabelaPrincipal " ;		
	
	$sqlconectorjoin = "\n ON ";
	foreach ($arraygroupby as $atribchave){
		$queryJoin .= $sqlconectorjoin . "$nmTabelaPrincipal." . $atribchave . "=$nmTabEntidadeMAXSq." . $atribchave;
		$sqlconectorjoin = "\n AND ";
	}
	$queryJoin .= $sqlconectorjoin . "$nmTabelaPrincipal." . $nmAtributoSq . "=$nmTabEntidadeMAXSq." . $nmAtributoSq;
	$queryJoin .= ") ";
	//$queryJoin .= $sqlconectorjoin . "$nmTabelaPrincipal." . $nmAtributoSq . "=$nmTabEntidadeMAXSq." . $nmAtributoSq;
	
	return $queryJoin;
}

function getDataHojeSQL(){
	return "DATE(NOW())";
}

function getSQLComparacaoSeCampoNULO($param){
	if($param == constantes::$CD_CAMPO_NULO){
		$campodados = " IS NULL";
	}elseif ($param == constantes::$CD_CAMPO_NAO_NULO){
		$campodados = " IS NOT NULL";
	}	
	return $campodados;
}

/**
 * funcao que serve pra comparar valor, ou se o campo eh ou nao preenchido
 * @param string $param
 * @return string
 */
function getSQLComparacaoValorOuIsNULL($param){
	if($param == null){
		throw new excecaoAtributoInvalido("Parametro para comparacao de valor não pode ser nulo");
	}
	//retira eventual aspas simples so pra comparar com o constantes
	$paramsemaspassimples = str_replace("'", "", $param);
	//echoo($paramsemaspassimples);
	$temp = $paramsemaspassimples == constantes::$CD_OPCAO_NENHUM?" IS NULL "
			:($paramsemaspassimples == constantes::$CD_OPCAO_TEM?" IS NOT NULL ":" = " . $param);
	//echoo($temp);
	return $temp;	
}

function getValorHTMLPorTpDado($valor, $tpdado=null){
	$retorno = $valor;
	if(dominioTpDadosSQL::$CD_TP_DADO_DATA == $tpdado){
		$retorno = getData($valor);
	}else if(dominioTpDadosSQL::$CD_TP_DADO_DECIMAL == $tpdado){
		//$retorno = getDecimalSQL($valor);
	}

	return $retorno;
}

/**
 * A CONCLUIR
 * @param string $voentidade
 * @param string $atributocamposeparador
 * @param string $nmTabeTemporariaAuxiliar
 */
function getSqlCriarTabelaTemporariaEntidade($voentidade, $atributocamposeparador, $nmTabeTemporariaAuxiliar=null){
	$voentidade = new voARP();
	$NMTABELAENTIDADE = $voentidade->getNmTabela(); 
	$colecaochave = $voentidade->getAtributosChavePrimaria();
	$strcolecaochave = getArrayComoStringCampoSeparador($colecaochave, ",");
	
	if(!isAtributoValido($nmTabeTemporariaAuxiliar)){
		$nmTabeTemporariaAuxiliar = "TABELA_TEMP_AUXXX";
	}
	
	$sql = "CREATE TEMPORARY TABLE $nmTabeTemporariaAuxiliar AS
	SELECT
	$strcolecaochave,
	SUBSTRING_INDEX($atributocamposeparador, '*', 1) AS novo_atributo
	FROM
	$NMTABELAENTIDADE;";	
	
}

function getVarSQLComoValorNaoNulo($nmcampoacomparar, $valorpadrao = 0){ 
	return getSQLCOALESCE(array($nmcampoacomparar,$valorpadrao));	
}

function getSQLLocate($nmAtribBUSCADO, $nmAtrib_ONDE_BUSCAR, $separador="'*'"){    
    $nmAtrib_ONDE_BUSCAR = "CONCAT($separador,$nmAtrib_ONDE_BUSCAR,$separador)";
    $nmAtribBUSCADO = "CONCAT($separador,$nmAtribBUSCADO,$separador)";
    
    return "LOCATE($nmAtribBUSCADO,$nmAtrib_ONDE_BUSCAR)";
}

function getSQLLocateBooleanoExisteSubString($nmAtribBUSCADO, $nmAtrib_ONDE_BUSCAR, $trazerTRUESeNull=true, $separador="'*'"){
    $retornotemp = getSQLLocate($nmAtribBUSCADO, $nmAtrib_ONDE_BUSCAR, $separador);
    
    if(!$trazerTRUESeNull){
        $retornotemp = getSQLCOALESCE(array($retornotemp,0));
    }else{
        //qq numero diferente de zero retornara true
        $retornotemp = getSQLCOALESCE(array($retornotemp,1));
    }
    
    $retorno = "$retornotemp <> 0";
    
    return $retorno;
}

/**
 * SOLUCAO GEMINI para trazer o registro completo mais atual 
 * atendendo alguns criterios de ordenacao predefinido, sem o uso do MAX, que exige subquerys
 */
/*SELECT
c.sq,
c.num_contrato,
c.dt_assinatura,
co.nome_contratada
FROM
contratos c
INNER JOIN
complementar co ON c.num_contrato = co.num_contrato
ORDER BY
-- 1. Ordenação principal: Data de Assinatura (NULLs primeiro, depois data mais recente)
-- O COALESCE garante que, se dt_assinatura for NULL, ele use '0001-01-01' (a data mais antiga possível),
-- forçando o NULL a ser tratado como a menor data, mas em ordem ASC.
-- Para colocar o NULL (que vira '0001-01-01') na frente, e depois a maior data, fazemos a ordenação reversa da data.
CASE WHEN c.dt_assinatura IS NULL THEN 0 ELSE 1 END ASC,
c.dt_assinatura DESC,

-- 2. Critério de desempate: Maior Sequencial (SQ)
c.sq DESC
LIMIT 1;
*/

/*WITH ContratosRankeados AS (
        SELECT
        c.sq,
        c.num_contrato,
        c.dt_assinatura,
        co.nome_contratada,
        -- Aplica o ranking baseado nos seus critérios
        ROW_NUMBER() OVER (
                -- Não há PARTITION BY, pois o objetivo é classificar todos os contratos juntos
                ORDER BY
                -- 1. Prioridade para NULL na data (vem primeiro)
CASE WHEN c.dt_assinatura IS NULL THEN 0 ELSE 1 END ASC,
                c.dt_assinatura DESC,
                -- 2. Desempate pelo SQ (maior sequencial)
                c.sq DESC
                ) as rank_prioridade
        FROM
        contratos c
        INNER JOIN
        complementar co ON c.num_contrato = co.num_contrato
        )
        SELECT
        sq,
        num_contrato,
        dt_assinatura,
        nome_contratada
        FROM
        ContratosRankeados
        WHERE
        rank_prioridade = 1; -- Filtra apenas o contrato mais prioritário*/

?>