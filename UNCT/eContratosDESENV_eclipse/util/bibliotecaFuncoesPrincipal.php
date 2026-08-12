<?php
use Smalot\PdfParser\Exception\EmptyPdfException;

//include_once("../lib/config_lib.php");
include_once (caminho_util . "multiplosConstrutores.php");
include_once(caminho_funcoes. "contrato/dominioEspeciesContrato.php");
include_once (caminho_util . "dominioFavoritos.php");

Class colunaPlanilha extends multiplosConstrutores{
	
	var $titulo = "";
	var $tpDado = null;
	var $nmClasseDominio = null;
	var $nmAtributo = "";
	var $funcaoAExecutar = "";
	//var $voATrazerNaBiblioteca = "";
	
	static $TP_DADO_DATA = "DATA";
	static $TP_DADO_STRING = "STRING";
	static $TP_DADO_MOEDA = "MOEDA";
	static $TP_DADO_DOMINIO= "DOMINIO";
	static $TP_DADO_CONSTANTE = "CONSTANTE";
	
	function __construct2($titulo, $nmAtributo) {
		$this->titulo = $titulo;
		$this->nmAtributo = $nmAtributo;		
	}

	function __construct3($titulo, $nmAtributo, $tpDado) {
		self::__construct2($titulo, $nmAtributo);
		$this->tpDado = $tpDado;
	}

	function __construct4($titulo, $nmAtributo, $tpDado, $nmClasseDominio) {
		self::__construct3($titulo, $nmAtributo, $tpDado);
		$this->nmClasseDominio = $nmClasseDominio;
	}
	
	function __construct5($titulo, $nmAtributo, $tpDado, $nmClasseDominio, $funcaoAExecutar) {
		self::__construct4($titulo, $nmAtributo, $tpDado, $nmClasseDominio);
		$this->funcaoAExecutar = $funcaoAExecutar;
	}
	
	/*function __construct1($pArray) {
		$titulo = $pArray[0];
		$nmAtributo = $pArray[1];
		$tpDado  = $pArray[2];
		$nmClasseDominio  = $pArray[3];
		$funcaoAExecutar = $pArray[4];
		$voImportar = $pArray[5];
		
		self::__construct5($titulo, $nmAtributo, $tpDado, $nmClasseDominio, $funcaoAExecutar);
		$this->voATrazerNaBiblioteca = new $voImportar();
	}*/
		
	/**
	 * 
	 * @param array $registro
	 * @param string $nmatributo
	 */
	function getValorCampoRegistroPorAtributo($registro, $nmatributo){
	    if(array_key_exists($nmatributo, $registro)){
	        $retorno = $registro[$this->nmAtributo];
	    }	    
	    return $retorno;
	}
	
	function getValorCampoRegistro($registro){
		$nmatributo = $this->nmAtributo;
		$isvariosatributos = is_array($nmatributo);
				
		if(!$isvariosatributos){
		    $valorRegistroAtributo = $this->getValorCampoRegistroPorAtributo($registro, $this->nmAtributo);
		    
		    $retorno = $valorRegistroAtributo;
			if(isAtributoValido($this->nmClasseDominio)){
				$dominio = new $this->nmClasseDominio();
				$retorno = $dominio->getDescricao($valorRegistroAtributo);
			}else if($this->tpDado == colunaPlanilha::$TP_DADO_MOEDA){
			    $retorno = getMoeda($valorRegistroAtributo);
			
			}else if($this->tpDado == colunaPlanilha::$TP_DADO_STRING){
			    $retorno = getVarComoString($valorRegistroAtributo);
						
			}else if($this->tpDado == colunaPlanilha::$TP_DADO_CONSTANTE){
					$retorno = $this->nmAtributo;
					
			}else if(isAtributoValido($this->funcaoAExecutar)){
				$funcao = $this->funcaoAExecutar;
				$retorno = $funcao($valorRegistroAtributo);
			}
		}else{
			$conector = ".";
			foreach ($nmatributo as $item){
				if($item instanceof colunaPlanilha){
					//$item = new colunaPlanilha();
					$retorno .= $item->getValorCampoRegistro($registro) . $conector;
					;
				}else{
					$atributo = $registro[$item];
					$retorno .= $atributo . $conector;
				}
			}
			$retorno = removerUltimaString($conector, $retorno);
			//$retorno = getVarComoString($retorno);
		}
		
		return $retorno;
	}
	
}


function imprimeLinhaHTML($texto, $isJS=false){
    $pulolinha = "<br>";
    if($isJS){
        $pulolinha = "\n";
    }
    echo $texto . $pulolinha;
}

function echoFlag($texto){
	$retorno = null;
	if(constantes::$FLAG_IMPRESSAO_LOG_ATIVADO){
		$retorno = echoo($texto);
	}
	return $retorno;
}

function echoo($texto, $isJS=false){	 
    $retorno = imprimeLinhaHTML($texto, $isJS); 
	return $retorno; 
}

function echooAdmin($texto){
	if(isUsuarioAdmin()){
		imprimeLinhaHTML($texto);
	}
}

function imprimeHtml($texto){
	echo str_replace("\n", "<br>", $texto);
}

/*
 * implementa a busca insensitive de uma palavra em outra
 * diferente de strpos que eh case sensitive
 */
function getMultiPos($haystack, $needles, $sensitive=true, $offset=0){
	foreach($needles as $needle) {
		$result[$needle] = ($sensitive) ? strpos($haystack, $needle, $offset) : stripos($haystack, $needle, $offset);
	}
	return $result;
}

function truncarStringHTMLComDivExpansivel($nmDiv, $string, $tamMAximo = 100, $usarReticencia = false, $comDivExpansivel=true){
	return truncarStringHTMLArray(array($nmDiv, $string, $tamMAximo, $usarReticencia, $comDivExpansivel));
}

function truncarStringHTMLArray($pArray){
	$nmDiv = $pArray[0]; 
	$string = $pArray[1];
	$tamMAximo = $pArray[2];
	$usarReticencia = $pArray[3];
	$comDivExpansivel = $pArray[4];
	$corTextoTruncado = $pArray[5];
	$numMaximoPalavras = $pArray[6];
	$complementoEspecifico= $pArray[7];
	
	//$arrayParam = array(null, $gestor, 15, true, false, "", 2);	
	//$retorno = mb_substr($string, 0, $tamMAximo+0);
	$retorno = subStringComPadraoEvitavel($string, 0, $tamMAximo+0);

	//echoo("PALAVRA:$string - PARCIAL: $retorno MAX: $tamMAximo TAM: " .strlen($string));
	$truncou = strlen($retorno) < strlen($string);

	if($truncou){
		$complem = getTextoHTMLNegrito("[...]");
		if(isAtributoValido($complementoEspecifico)){
		    $complem = $complementoEspecifico;
		}elseif($usarReticencia){
			$complem = "...";
		}
		$retorno = rtrim($retorno) . $complem;

		if($comDivExpansivel){			
			$retorno .= getDivHtmlExpansivel($nmDiv, $string, false, 'campoformulario', $corTextoTruncado);
		}
	}
	
	$retorno = getStringMaximoPalavras($retorno, $numMaximoPalavras);

	return $retorno;
}

function getStringMaximoPalavras($string, $numMaximoPalavras){
	$retorno = $string;
	if($numMaximoPalavras != null){
		$array = explode(" ", $retorno);
		$tam = sizeof($array);
		if($tam > $numMaximoPalavras){
			for($i=0;$i<$numMaximoPalavras;$i++){
				$retornoTemp .= $array[$i] . " ";
			}
				
			$retornoTemp = removerUltimaString(" ", $retornoTemp);
			$retorno = $retornoTemp;
		}		
	}
	
	return $retorno;
}

function truncarStringHTML($string, $tamMAximo = 100, $usarReticencia = false, $comDivExpansivel=false){
	return truncarStringHTMLComDivExpansivel("", $string, $tamMAximo, $usarReticencia, $comDivExpansivel);	
}

function getStringDoArrayComSeparadorAlias($array, $separador = CAMPO_SEPARADOR){
	$result = "";
	foreach($array as $needle) {
		$atributo = $needle[0];
		$alias = $needle[1];
		$result .= "$atributo AS $alias" . $separador;
	}
	//substituira o separador + substituicao, que so aparecera no fim da string
	$result.=CAMPO_SUBSTITUICAO;
	$result = str_replace($separador.CAMPO_SUBSTITUICAO, "", $result);
	return $result;
}

function getStringDoArrayComSeparador($array, $separador = CAMPO_SEPARADOR){
	$result = "";
	foreach($array as $needle) {
		$result .= $needle . $separador;
	}
	//substituira o separador + substituicao, que so aparecera no fim da string
	$result.=CAMPO_SUBSTITUICAO;
	$result = str_replace($separador.CAMPO_SUBSTITUICAO, "", $result);
	return $result;
}

function getPosicaoPalavraNaString($string, $noh){
	return strpos($string, $noh);
}

function isColecaoVazia($recordset) {
	return $recordset == null || $recordset == "" || (is_array($recordset) && count($recordset)==0);
}

/**
 * Verifica se um array de consulta contém pelo menos um elemento
 * que NÃO está presente em uma coleção de strings permitidas.
 *
 * @param array $arrayParaConsultar O array principal a ser verificado.
 * @param array $colecaoStringsPermitidas Uma coleção de strings que servem como referência.
 * @return bool Retorna TRUE se houver pelo menos um elemento no $arrayParaConsultar
 * que NÃO esteja em $colecaoStringsPermitidas.
 * Retorna FALSE se todos os elementos do $arrayParaConsultar
 * estiverem contidos em $colecaoStringsPermitidas, ou se $arrayParaConsultar for vazio.
 */
function contemElementoDiferente(array $arrayParaConsultar, array $colecaoStringsPermitidas): bool
{
    // Se o array a ser consultado estiver vazio, não há elementos "diferentes" para encontrar.
    if (empty($arrayParaConsultar)) {
        return false;
    }
    
    // Para otimização, converte a coleção de strings permitidas em um array associativo (hash map).
    // Isso torna a busca por elementos muito mais rápida (O(1) em vez de O(n) para cada elemento).
    $colecaoStringsHash = array_flip($colecaoStringsPermitidas);
    
    // Itera sobre cada elemento do array a ser consultado
    foreach ($arrayParaConsultar as $elemento) {
        // Verifica se o elemento atual NÃO existe na coleção de strings permitidas
        // Usamos isset() para verificar a existência no hash map.
        if (!isset($colecaoStringsHash[$elemento])) {
            // Se encontrarmos qualquer elemento que não está na coleção permitida,
            // podemos retornar TRUE imediatamente, pois a condição foi satisfeita.
            return true;
        }
    }
    
    // Se o loop terminar e nenhum elemento "diferente" for encontrado,
    // significa que todos os elementos estão na coleção permitida.
    return false;
}

/**
 * Verifica se um array está completamente vazio ou contém apenas valores nulos/vazios.
 *
 * @param array|null $array O array a ser verificado.
 * @return bool Retorna true se o array estiver vazio, false caso contrário.
 */
function isColecaoSemQualquerValor(array|null $array): bool {
    foreach ($array as $valor) {
        // Se encontrar qualquer valor que não seja vazio, o array não é vazio.
        // empty() retorna false para 0, "0", null, [], etc.
        if (isAtributoValido($valor) || !empty($valor) || $valor === 0) { // Adicionando uma verificação para o caso de 0, pois empty(0) é true.
            return false;
        }
    }
    
    // Se o laço for concluído, significa que todos os elementos são vazios.
    return true;
}

/*function isColecaoSemQualquerValor($recordset) {
    return $recordset == null || $recordset == "" || empty($recordset);
}*/

function getColunaEmLinha($recordset, $nmColuna, $pSeparador) {
	$retorno = null;
	
	if (! isColecaoVazia ( $recordset )) {
		$tamanho = count ( $recordset );
		
		for($i = 0; $i < $tamanho; $i ++) {
			$atrib = $recordset [$i] [$nmColuna];
			$retorno .= $atrib . $pSeparador;
		}
		
		$qtdCharFim = strlen ( $retorno ) - strlen ( $pSeparador );
		// echo $qtdCharFim;
		$retorno = substr ( $retorno, 0, $qtdCharFim );
	}
	
	return $retorno;
}
function isArrayMultiDimensional($colecao) {
	// funcao marreta que verifica se o array eh muldimensional
	// se retornar zero, eh array simples
	$isArrayMultidimensional = 0;
	if ($colecao != null) {
		$isArrayMultidimensional = array_sum ( array_map ( 'is_array', $colecao ) );
	}
	
	$retorno = true;
	if ($isArrayMultidimensional == 0)
		$retorno = false;
	
	return $retorno;
}
function existeItemNoArray($item, $array) {
	$retorno = false;
	/*if($array != null){
		$tam = count ( $array );		
		for($i = 0; $i < $tam; $i ++) {
			$findme = $array [$i];
			$pos = strpos ( $item, $findme );
			
			if ($pos !== false) {
				$retorno = true;
				break;
			}
		}
	}*/
	$retorno = in_array($item, $array);
	return $retorno;
}

function converterCASEArrayStr(&$array, $isUPPERCASE = true){
	for($i=0; $i < sizeof($array);$i++){
		$array[$i] = strtoupper($array[$i]);
	}
}

function existeStr1NaStr2PHP($str1, $str2, $casesensitive =false){
    if(!$casesensitive){
        $str2 = mb_strtoupper($str2);
        $str1 = mb_strtoupper($str1);
    }
    return  stripos($str2, $str1) !== false;
}

function existecontemAlgumaOcorrencia(string $textoAExaminar, array $stringsParaPesquisar): bool
{
    // Se o array de pesquisa estiver vazio, não há nada para procurar.
    if (empty($stringsParaPesquisar)) {
        return false;
    }
    
    // Itera sobre cada string no array de pesquisa
    foreach ($stringsParaPesquisar as $termo) {
        // Usa strpos para verificar se o termo existe na string principal.
        // strpos retorna a posição da primeira ocorrência ou FALSE se não encontrar.
        // É importante usar '===' FALSE para distinguir 0 (primeira posição) de FALSE.
        if (strpos($textoAExaminar, $termo) !== false) {
            // Se encontrar qualquer ocorrência, retorna TRUE imediatamente.
            return true;
        }
    }
    
    // Se o loop terminar sem encontrar nenhuma ocorrência, retorna FALSE.
    return false;
}

/**
 * se $doinicio = true, Find the position of the first occurrence of a substring in a string
 * @param $str1
 * @param $str2
 * @param string $doinicio
 * @param string $casesensitive
 * @return boolean
 */
function existeStr1NaStr2($str1, $str2, $doinicio=false, $casesensitive = true){
	if(is_array($str1)){
		//varDumpAdmin($str1);		
		throw new excecaoGenerica("STR1 ERRO MONITORADO: CONVOQUE O " . voMensageria::$EXCELENTISSIMO_SR_DOUTOR);
	}
		
	if(is_array($str2)){
		//varDumpAdmin($str2);
		throw new excecaoGenerica("STR2 ERRO MONITORADO: CONVOQUE O " . voMensageria::$EXCELENTISSIMO_SR_DOUTOR);
	}
	
	if(!$casesensitive){
		$str2 = strtoupper($str2);
		$str1 = strtoupper($str1); 
	}	
	//echooAdmin("$str2 $str1");	
	$existe = mb_stripos ( $str2, $str1 );	
	if($doinicio){
		$existe = strpos ( $str2, $str1 );
	}
	// echo "<br>$str2 x $especie";
	return $existe !== false;	
}

function existePeloMenosUmaStr1ColecaoNaStr2($arrayStr1, $str2, $doinicio=false, $casesensitive = true){	
	if(!is_array($arrayStr1)){
		$arrayStr1 = array($arrayStr1);		
	}
	if(!$casesensitive){
		$str2 = strtoupper($str2);
		converterCASEArrayStr($arrayStr1);
	}
	
	foreach ($arrayStr1 as $str1){
		$existe = mb_stripos ( $str2, $str1 );
		if($doinicio){
			$existe = strpos ( $str2, $str1 );
		}		
		//varDumpAdmin("$str2 , $str1");		
		if($existe !== false){
			return true;
		}
	}
	//echooAdmin("$str2 $str1");
	// echo "<br>$str2 x $especie";
	return false;
}

/**
 * 
 * @param string $str1
 * @param string $str2
 * @param string $casesensitive
 * @param string $procurarTODASOcorrenciasST1ComSeparador se TRUE so retornara TRUE se todas as ocorrencias com separador em STr1 forem encontradas em STr2
 * @param string $camposeparador
 * 
 * @return boolean
 */
function existeStr1NaStr2Mais($str1, $str2, $casesensitive = false, $procurarTODASOcorrenciasST1ComSeparador=false, $camposeparador=null) {
	$retorno = false;
	$temseparador = isAtributoValido($camposeparador);
	
	if(!$casesensitive){
		$str1 = strtoupper($str1);
		$str2 = strtoupper($str2);
	}

	if($temseparador){
		$array = explode ( $camposeparador, $str1 );
		$tamanho = count ( $array );		
		foreach ($array as $especie) {
			if(isAtributoValido($especie)){
				$existe = mb_stripos ( $str2, $especie );
				if(!$procurarTODASOcorrenciasST1ComSeparador){
					if ($existe !== false) {
						$retorno = true;
						break;
					}
				}else{
					if ($existe === false) {
						$retorno = false;
						break;
					}						
				}
			}
		}		
	}else{
		$retorno = existeStr1NaStr2($str1, $str2, false, $casesensitive);
	}

	return $retorno;
}

function existeStr1ComSeparadorNaStr2($str1comseparador, $str2, $camposeparador="*", $procurarTODASOcorrenciasST1ComSeparador=false){
    return existeStr1NaStr2Mais($str1comseparador, $str2, false, $procurarTODASOcorrenciasST1ComSeparador, $camposeparador);
}

/**
 * @deprecated
 * usar a funcao existeStr1NaStr2Mais
 * @param string $str2
 * @param string $str1comseparador
 * @param string $casesensitive
 * @return boolean
 */
function existeStr1NaStr2ComSeparador($str2, $str1comseparador, $casesensitive = true) {	
	if(!$casesensitive){
		$str1comseparador = strtoupper($str1comseparador);
		$str2 = strtoupper($str2);
	}
	
	$array = explode ( CAMPO_SEPARADOR, $str1comseparador );
	$tamanho = count ( $array );
	$retorno = false;
	
	for($i = 0; $i < $tamanho; $i ++) {
		$especie = $array [$i];
		// verifica se eh o tipo da especie em questao
		if($especie != null && $especie != ""){				
			$existe = mb_stripos ( $str2, $especie );			
			if ($existe !== false) {
				$retorno = true;
				break;
			}
		}
	}
	return $retorno;
}

function getNumeroEmbutidoString($param){
	if($param!=null){
		$num = getIndiceAnteriorAoPrimeiroNumeroAPartirDoComeco($param);
		$retorno = substr($param, $num);
	}
	
	return $retorno;
}
function getIndiceAnteriorAoPrimeiroNumeroAPartirDoComeco($param) {
	$tamanho = strlen ( $param );
	$retorno = null;

	// echo $tamanho;
	for($i = 0; $i < $tamanho; $i ++) {
		$char = substr ( $param, $i, 1 );
		// echo "<br>$char<br>";

		if (isNumero ( $char )) {
			$retorno = $i;
			break;
		}
	}

	return $retorno;
}
function getIndicePosteriorAoUltimoNumeroAPartirDoComeco($param) {
	$tamanho = strlen ( $param );
	$retorno = null;
	
	// echo $tamanho;
	for($i = 0; $i < $tamanho; $i ++) {
		$char = substr ( $param, $i, 1 );
		// echo "<br>$char<br>";
		
		if (! isNumero ( $char )) {
			$retorno = $i;
			break;
		}
	}
	
	return $retorno;
}
function getIndiceBarraOuPonto($param) {
	$tamanho = strlen ( $param );
	$retorno = null;
	
	for($i = $tamanho - 1; $i >= 0; $i --) {
		$char = substr ( $param, $i, 1 );
		
		if ($char == "." || $char == "/") {
			$retorno = $i;
			break;
		}
	}
	
	return $retorno;
}

function getDocLinkMascaraImportacao($param) {
	$linkDoc = $param;
	$linkDoc = str_replace("\\", "/", $linkDoc);
	return $linkDoc;
}
function getMoedaMascaraImportacao($param) {
	$tamanho = strlen ( "$param" );
	// echo "tamanho da string: " . $tamanho. "<br>";
	
	$referencia = "0123456789";
	
	$qtCasaDecimais = 0;
	for($i = $tamanho - 1; $i >= 0; $i --) {
		$char = substr ( "$param", $i, 1 );
		// echo ".$i.";
		
		if (strpos ( $referencia, "$char" ) === false) {
			// echo "char $char, tem casa decimal:".$i;
			$qtCasaDecimais = $tamanho - $i - 1;
			break;
		}
	}
	
	// echo "<br>". "casas decimais: " . $qtCasaDecimais. "<br>";
	
	$valor = str_replace ( ".", "", "$param" );
	$valor = str_replace ( ",", "", "$valor" );
	$valor = str_replace ( " ", "", "$valor" );
	
	$tamanho = strlen ( $valor );
	$valor = substr ( $valor, 0, $tamanho - $qtCasaDecimais ) . "." . substr ( $valor, $tamanho - $qtCasaDecimais, $qtCasaDecimais );
	
	//echoo("valor: " . $valor); 
	//return number_format ( floatval($valor), $qtCasaDecimais, ',', '.' );
	//return number_format ( floatval($valor), $qtCasaDecimais);
	return floatval($valor);
}

/**
 * tem o is_numeric php
 * @deprecated 
 * usar is_numeric
 * @param string $param
 * @return boolean
 */
function isNumero($param) {
	return isNumeroComDecimal ( $param, true );
}
function isMoeda($param) {
	$valor = str_replace(".", "", $param);
	$valor = str_replace(",", ".", $valor);
	return existeStr1NaStr2(",", $param) && isNumero($valor); 
}
function isMoedaValido($param) {
	return isMoeda($param) && $param != "0,00";
}

/**
 * @deprecated 
 * usar is_numeric
 * Enter description here ...
 * @param string $param
 * @param string $isDecimal
 */
function isNumeroComDecimal($param, $isDecimal) {
	//o traco é para valores negativos
	//o E é de exponencial
	$referencia = "012345678-9E";
	
	if ($isDecimal)
		$referencia = $referencia . ".";
	
	$retorno = false;
	
	$tam = strlen ( $param . "" );
	//pega o valor absoluto
	//$param = abs($param);
	$param = "$param";	
	// echo "tamanho da string do numero $param :" . $tam . "<br>";
	
	for($i = 0; $i < $tam; $i ++) {
		$digito = substr ( $param, $i, 1 );
		$val = "$digito";
		
		// if(strpos($referencia, "$val") === true){
		// eh o mesmo que, pois a posicao zero eh zero, e isso eh falso qd transformado pra boolean
		if (strpos ( $referencia, "$val" ) || $val == "0") {
			// echo $val. " é numero <br>";
			$retorno = true;
		} else {
			// echo $val. " nao é numero <br>";
			$retorno = false;
			break;
		}
	}
	
	return $retorno;
}
function removeColecaoAtributos($colecaoAtributos, $arrayAtribRemover, $isBuscarPorChave =false) {
	$retorno = $colecaoAtributos;
	
	if ($arrayAtribRemover != null) {
		$totalResultado = count ( $arrayAtribRemover );
		// echo "<br> qtd elementos a remover: " . $totalResultado;
		
		for($i = 0; $i < $totalResultado; $i ++) {
			$atrib = $arrayAtribRemover [$i];
			$retorno = removeElementoArrayFull($retorno, $atrib,$isBuscarPorChave );
			// echo "<br>" . $i. $atrib;
		}
	}
	// echo "<br>";
	// var_dump($retorno);
	return $retorno;
}

/**
 * ambas as colecoes tem o formato chave => descricao
 * @param string $colecaoPrincipal
 * @param string $colecaoARemover
 */
function removeColecaoAtributosComChave($colecaoPrincipal, $colecaoARemover) {
	$retorno = array_diff_key($colecaoPrincipal, $colecaoARemover);
	// var_dump($retorno);
	return $retorno;
}

/**
 * busca tambem por chave do array
 * @param string $input
 * @param string $elem
 * @param string $isBuscarPorChave
 */
function removeElementoArrayFull($input, $elem, $isBuscarPorChave=true) {
	if(!$isBuscarPorChave){
		$key = array_search ( $elem, $input );
		if ($key !== false) {
			$input [$key] = null;
		}
	}else{
		$key = $elem;
		unset($input [$key]);
		$input = array_values($input);
	}

	return $input;
}

/**
 * remove apenas pelo value do array
 * para remover pela chave, usar a funcao removeElementoArrayFull
 * @param string $input
 * @param string $elem
 * @return NULL
 */
function removeElementoArray($input, $elem) {
	if(!($input == null || $elem == null)){
		$key = array_search ( $elem, $input );
		if ($key !== false) {
			// echo "<br> removendo elemento: " . $input[$key];
			// unset($input[$key]);
			$input [$key] = null;
		}
	}
	
	return $input;
}

/*
 * faz o merge de array com as chaves
 */
function array_merge_keys() {
	$args = func_get_args ();
	$result = array ();
	if($args != null){
		foreach ( $args as &$array ) {
			if($array != null){
				foreach ( $array as $key => &$value ) {
					$result [$key] = $value;
				}
			}
		}
	}
	return $result;
}

/**
 *  * 
 * @param string $array1
 * @param string $array2
 * @return string[]
 * 
 * funcao necessaria porque o array_merge funde as chaves
 */
function putElementoArray2NoArray1ComChaves($array1, $array2) {
	return array_merge_keys ( $array1, $array2);	
	// ou $result = $array1 + $array2;
}
function getColecaoEntreSeparador($colecaoAtributos, $separador) {
	return getColecaoEntreSeparadorAspas ( $colecaoAtributos, $separador, false );
}
function getColecaoEntreSeparadorAspas($colecaoAtributos, $separador, $comAspas) {
	$retorno = "";
	$aspas = "'";
	if ($colecaoAtributos != null) {
		$tamanho = count ( $colecaoAtributos );
		// echo "<br> qtd registros: " . $tamanho;
		
		for($i = 0; $i <= $tamanho; $i ++) {
			$atrib = $colecaoAtributos [$i];
			
			if ($atrib != null) {
				
				if ($comAspas)
					$atrib = $aspas . $atrib . $aspas;
				
				$retorno .= $atrib . $separador;
			}
			// echo "$retorno<br>";
		}
		//$retorno = substr ( $retorno, 0, count ( $retorno ) - 2 );
		$retorno = removerUltimaString($separador, $retorno);
	}
	// echo $retorno;
	return $retorno;
}
function getChaveReferenciaGroupBy($registro, $colecaoColunasAgrupar) {
	$retorno = "";
	$tamanhoColecao = count ( $colecaoColunasAgrupar );
	for($i = 0; $i < $tamanhoColecao; $i ++) {
		$nmColuna = $colecaoColunasAgrupar [$i];
		$retorno .= CAMPO_SEPARADOR + $registro [$nmColuna];
	}
	return $retorno;
}
function getRecordSetGroupBy($recordset, $colecaoColunasAgrupar) {
	// a colecao deve estar ordenada de acordo com a regra de negocio
	$retorno = "";
	$indice = 0;
	
	if ($colecaoColunasAgrupar != null && $recordset != "") {
		$tamanho = count ( $colecaoColunasAgrupar );
		$tamanhoColecao = count ( $recordset );
		// echo "<br> qtd registros: " . $tamanho;
		
		$registroAtual = $recordset [0];
		// inclui sempre o primeiro
		$retorno [$indice] = $registroAtual;
		$indice ++;
		
		$strReferencia = getChaveReferenciaGroupBy ( $registroAtual, $colecaoColunasAgrupar );
		
		for($i = 1; $i < $tamanhoColecao; $i ++) {
			$registroAtual = $recordset [$i];
			$strComparacao = getChaveReferenciaGroupBy ( $registroAtual, $colecaoColunasAgrupar );
			
			if ($strComparacao != $strReferencia) {
				$retorno [$indice] = $registroAtual;
				$indice ++;
				// echo "<br>" . $strComparacao . "<br>";
				
				$strReferencia = getChaveReferenciaGroupBy ( $registroAtual, $colecaoColunasAgrupar );
			}
			// echo "$retorno<br>";
		}
	}
	// echo $retorno;
	return $retorno;
}
function getNomeArquivoPHP() {
	$link = getLinkChamadaPHP ();
	return basename ( $link, '.php' );
}
function isPastaRaiz() {
	$retorno = false;
	
	$pastaRaiz = "/wordpress/UNCT";
	$nmPasta = getNomePastaArquivoPHP ();
	
	// echo "$nmPasta<br>";
	$indice = getIndiceBarraOuPonto ( $nmPasta );
	$nmPasta = substr ( $nmPasta, 0, $indice );
	// echo "|$nmPasta<br>";
	// echo "|$pastaRaiz<br>";
	
	if (strtoupper ( $pastaRaiz ) == strtoupper ( $nmPasta ))
		$retorno = true;
	
	return $retorno;
}
function subirNivelPasta($pasta, $qtdNiveis) {
	$retorno = $pasta;
	$strARemover = "../"; // 3 digitos
	$fator = strlen ( $strARemover ); // 3 digitos
	if ($qtdNiveis != null) {
		// posicao inicial = $fator*$qtdNiveis
		// se sao 2 niveis, sao 6 digitos a apagar, por ex
		$indice = $fator * $qtdNiveis;
		$retorno = substr ( $retorno, $indice );
		
		/*
		 * for ($i=1; $i<=$qtdNiveis; $i++) {
		 * $retorno .= "../";
		 * }
		 */
	}
	return $retorno;
}
function getURLPaginaPHP(){
	return $_SERVER['REQUEST_URI'];
}
function getNomePastaArquivoPHP() {
	$link = getLinkChamadaPHP ();
	return dirname ( $link );
}
function getNmPaginaPHP() {
	return getLinkChamadaPHP();
}
function getLinkChamadaPHP() {
	return getPaginaPHP();
}
function getPaginaPHP() {
    return $_SERVER ['PHP_SELF'];
}

/**
 * retorna um array com os dados SEFAZ do PL
 * @param string $param
 * @throws excecaoNumProcLicImportacaoInvalido
 * @return string
 */
function getArrayFormatadoLinhaImportacaoPorSeparador($param) {
	$param = str_replace("/", ".", $param);
	$param = str_replace(",", ".", $param);
	
	$separador = ".";
	$array = explode ( $separador, $param );
	$tam = sizeof($array);	
	
	if($param == null){
		throw new excecaoNumProcLicImportacaoInvalido("Parametro a separar Proc Licitatorio  inválido:$param.");
	}
	
	if($tam<2){
		//se chegou no $separador=".", e nao conseguiu pelo menos 2 atributos..eh porque o formato esta errado
		throw new excecaoNumProcLicImportacaoInvalido("Formato Proc Licitatorio inválido:$param.");
	}
		
	//a partir daqui $tam so podera ser 1 ou >=2
	//0 nao pode ser pq o $param nunca vai ser nulo (se for, excecao eh levantada antes)	
	if($tam>=2){
		//pega apenas os 2 primeiros
		$cd= $array[0];
		$ano = $array[1];
		$dsComissao = $array[2]; 
		$cdModalidade = $array[3];
		$sqModalidade = $array[4];
		//verifica o numero embutido
		try{
			$cd = getNumeroEmbutidoString($cd);
		}catch (Exception $ex){
			throw new excecaoNumProcLicImportacaoInvalido("Formato Proc Licitatorio inválido:$param.");
		}
	
		
		if(!isNumero($ano) || !isNumero($cd)){
			throw new excecaoNumProcLicImportacaoInvalido("Formato Proc Licitatorio inválido:$param.");
		}
		
		if(strlen($ano)==2){
			if($ano>90){
				$ano = $ano + 1900;
			}else{
				$ano = $ano + 2000;
			}
		}
		$retorno[0] = $cd;
		$retorno[1] = $ano;		
		$retorno[2] = $dsComissao;
		$retorno[3] = $cdModalidade;
		$retorno[4] = $sqModalidade;
		
	}else{
		//apenas por seguranca
		//a ideia eh nunca chegar aqui
		throw new excecaoNumProcLicImportacaoInvalido("Tamanho Proc Licitatorio inválido:$param.");
	}
			
	return $retorno;	
}

function removerItensVaziosColecao($recordset){
	//$retorno = $recordset;
	if(!isColecaoVazia($recordset)){
		foreach ($recordset as $item){
			if(isAtributoValido($item)){
				$retorno[] = $item;	
			}			
		}		
	}
	return $retorno;
}

/**
 * MAIS SIMPLES QUE A removerItensVaziosColecao
 * @param array $recordset
 * @return array
 */
function removerItensVaziosArray($recordset){
    if($recordset != null){
        $resultado = array_filter($recordset);
    }    
    return $resultado;
}

function getArrayComoStringCampoSeparador($array, $campoSeparador = CAMPO_SEPARADOR) {
	return voentidade::getArrayComoStringCampoSeparador($array, $campoSeparador);
}

function getArrayDeStringCampoSeparador($chave) {
	return voentidade::getStringCampoSeparadorComoArray($chave);
}

/**
 * @deprecated
 * @param string $chave
 */
function getStringCampoSeparadorComoArray($chave) {
	return voentidade::getStringCampoSeparadorComoArray($chave);
}

function removerUltimaString($stringARemover, $subject){
	$subject .= constantes::$CD_CAMPO_SUBSTITUICAO;
	
	$subject = str_replace($stringARemover.constantes::$CD_CAMPO_SUBSTITUICAO, "", $subject);
	
	return $subject;
}

function atualizarValorPercentual($valor, $percentual){	
	$fator = 1 + (floatval($percentual)/100);
	$valor = floatval($valor);
	$valor = $valor*$fator;
	
	//echoo("valorMult $valor * $fator"); 
	return $valor;
}

/**
 * Formata os itens do array para o tamanho desejado
 * @param string $array
 * @param number $qtdfinal
 * @param string $char
 * @throws excecaoGenerica
 * @return string|string
 */
function getArrayComItemTamanhoFormatado($array, $qtdfinal = 2, $char = "0") {
	if($array == null){
		throw new excecaoGenerica("getArrayComItemTamanhoFormatado não deve receber valor nulo.");
	}
	for ($i = 0; $i<sizeof($array); $i++){
		$item = $array[$i];
		$array[$i] = complementarCharAEsquerda($item, $char, $qtdfinal);
	}
	return $array;
}

/**
 * retorna uma string de um array atraves dos indices passados em outros array
 * @param string $arrayLeitura
 * @param string $arrayIndices
 * @throws excecaoAtributoInvalido
 * @return number|boolean|string
 */
function getStringDoArrayPorIndices($arrayLeitura, $arrayIndices, $separador="<br>"){
	$retorno = implode($separador, $arrayLeitura);
	if(is_array($arrayLeitura)){
		$retorno = null;
		foreach ($arrayIndices as $no){
			$retorno .= $arrayLeitura[$no] . $separador;
		}
	}else{
		throw new excecaoAtributoInvalido("O atributo deve ser um array.");
	}
	return $retorno;
}

function getColecaoIndiceArrayAtributoInValido($atrib){
	$retorno = null;
	if(is_array($atrib)){
		for ($i=0; $i<sizeof($atrib);$i++){
			$indice = getIndiceArrayAtributoInValido($atrib);
			//echooAdmin($indice);
			if($indice == -1){
				//nao ha item vazio
				break;
			}else{
				//soma o indice + $i para determinar o indice do array original
				//considerando que a linha posterior remove um item do array
				//o $i indica qts itens foram removidos, para somar no indice dado como resultado
				$retorno[] = $indice+$i;
				//remove o item do array e lÊ o array novamente
				$atrib = removeElementoArrayFull($atrib, $indice, true);
				//$i=0;
				//$atrib[$indice] = null;
			}
		}		
	}else{
		throw new excecaoAtributoInvalido("O atributo deve ser um array.");
	}
	return $retorno;
}

function getIndiceArrayAtributoInValido($atrib){
	if(is_array($atrib)){
		$i = 0;
		foreach ($atrib as $no){
			//echo "$no***";
			$retorno = $no != null && $no != "";
			if(!$retorno){
				return $i;
			}			
			$i++;
		}

	}else{
		throw new excecaoAtributoInvalido("O atributo deve ser um array.");
	}
	return -1;
}

function isAtributoValidoNumerico($atrib, $permiteZero=false){
    return  isAtributoValido($atrib, false, false) && intval($atrib) != 0;
}

function isAtributoValidoNenhum($atrib, $isboolean=false, $permiteZero=false){
    return isAtributoValido($atrib, $isboolean=false, $permiteZero=false) && $atrib != constantes::$CD_OPCAO_NENHUM && $atrib != constantes::$CD_OPCAO_NENHUM_INTEIRO;    
}
function isAtributoValido($atrib, $isboolean=false, $permiteZero=false){
	$retorno = false;
	if(is_array($atrib)){
		if(isAtributoArrayVazio($atrib)){
			return false;			
		}
		
		foreach ($atrib as $no){
			//echo "$no***";
			//$retorno = $no != null && $no != "";
			$retorno = isAtributoValido($no);
			//se tiver pelo menos um atributo valido, o array eh valido
			if($retorno){
				return true;
			}
		}

	}else{
		$retorno = ($isboolean && $atrib) || ($permiteZero && intval($atrib) == 0) || ($atrib != null && $atrib != "" && !$isboolean);
	}
	return $retorno;
}

function isAtributoArrayVazio($colecao) {
	return is_array($colecao) && count($colecao)==1 && $colecao[0]=="";
	/*$str = getStringDoArrayPorIndices(array_values($colecao), array_keys($colecao));
	return !isAtributoValido($str);*/
}


function isCampoMoedaFormatadado($valor){
	$retorno = false;
	$retorno = !is_numeric($valor);	
	return $retorno;	
}

/**
 * corrige o valor moeda passado como parametro que esteja formatado incorretamente 
 * para permitir operacoes aritmeticas
 * @param string $valor
 * @return string|string|mixed
 */
function getValorMoedaComoDecimal($valor){
	$retorno = $valor;
	if(isCampoMoedaFormatadado($valor)){
		$retorno = getVarComoDecimal($retorno);
		//echo $vlMensal;
	}
	
	return $retorno;	
}

function getIndiceDaChaveDeUmArrayMultiplo($array, $key){
	$retorno = false;
	$i = 0;
	foreach ($array as $chave => $desc){
		if($chave == $key){
			$retorno = $i;
			break;
		}			
		$i++;
	}
	return $retorno;	
}

/**
 * retorna string com apenas numeros
 * @param string $str
 * @return mixed
 */
function removerNaoNumericos($str, $permitirletras=false){
	$filtro = "/[^0-9]/";
	if($permitirletras){
		$filtro = "/[^A-Za-z0-9]/";
		//preg_match('/^[A-Za-z0-9-]+$/u', 'lês-criolês-10');
	}
	return preg_replace($filtro, "", $str);
}

function removerNaoNumericosPermitindoLetras($str){
	return removerNaoNumericos($str, true);
}

function existeItemNoArrayOuString($item, $arrayOuString, $casesensitive = true){
    //$retorno = false;
	//varDumpAdmin($arrayOuString);
	if(isAtributoValido($arrayOuString)){
		
		if(is_array($arrayOuString)){
			if($casesensitive){				
				$retorno = in_array($item, $arrayOuString);
			}else{				
				$retorno = in_array($item, $arrayOuString) || in_array(strtolower($item), $arrayOuString) || in_array(strtoupper($item), $arrayOuString);
			}
		}else{
			$retorno = existeStr1NaStr2($item, $arrayOuString);
		}
	}

	return $retorno;
}

function existePeloMenosUmItemNoArrayOuString($item, $arrayOuString, $casesensitive = true){
    if($arrayOuString == null){
        return false;
    }
    
    if(!is_array($item)){
            return existeItemNoArrayOuString($item, $arrayOuString, $casesensitive);
        }else{
            foreach ($item as $item_atual){
                $retorno = existeItemNoArrayOuString($item_atual, $arrayOuString, $casesensitive);
                if($retorno){
                    break;
                }
            }
        }        
    
	return $retorno;
}

function getAtributoFormularioHTML($name){
	return @$_POST[$name];
}
function getDescricaoSimNao($cd){
	return dominioSimNao::getDescricao($cd);
}
function getNumeroProtocoloFormatado($sei){
	return voDemandaTramitacao::getNumeroPRTComMascara($sei, false);
}
function getSituacaoTermoPlanilhaPortalTransparencia($dataSQL){
	$retorno = "";
	if(!isDataValidaNaoVazia($dataSQL) || !isDataRetroativa(getData($dataSQL))){
		$retorno = "EM EXECUÇÃO";
	}else{
		$retorno = "CONCLUÍDO";
	}
	
	return $retorno;
}

function submitFormFuncaoListarJS($isListar, $nmForm="frm_principal"){
	if($isListar){
		echo "$nmForm.submit();";
	}
}

function getNumeroDocPessoaComMascaraExcel($doc){
	return documentoPessoa::getNumeroDocFormatado($doc, true);
}

function isValoresDiferentesComMargemErro($valor1, $valor2){
	return $valor1 != $valor2 && getPercentualErro($valor1, $valor2) > constantes::$NUM_MARGEM_ERRO;
}

function getPercentualErro($valor1, $valor2){
	$valormaior = $valor1;
	$valormenor = $valor2;
	if($valor1 < $valor2){
		$valormaior = $valor2;
		$valormenor = $valor1;
	}
	
	return 	abs(($valor1/$valor2)-1);
}

function getEmailArrayFormatado($stringemail){
	$arrayEmail = explode(";", $stringemail);	
	foreach($arrayEmail as $email){
		if(isAtributoValido($email)){
			if(existeStr1NaStr2("@", $email)){
				//pega ultimo dominiovalido
				$dominio = getDominioEmail($email);
			}else{
				if(isAtributoValido($dominio)){
					//se o dominio nao for valido, ele ignora esse email
					$email = "$email@$dominio";
				}
			}
			$retorno[] = $email;
		}
	}	
	return $retorno;
}

function getAtributoEntreParenteses($str){
	return "($str)";
}

function getVarComoStringAspasDuplas($param) {
	$retorno = "\"" . $param. "\"";
	return $retorno;
}

function getDominioEmail($pEmail) {
	$dominio = null;
	if($pEmail != null){
		$arrayTempEmail = explode("@", $pEmail);
		$dominio = $arrayTempEmail[1];
	}
	return $dominio;
}

function getListaEmailExpandida($email) {
	$str = getStringListaEmailExpandida($email);
	$retorno = explode(";", $str);
	return 	$retorno;
}

function getStringListaEmailExpandida($listaEmail,$pSeparador=";") {
	$retorno = $listaEmail;
	$arrayTemp = explode($pSeparador, $retorno);
	$separadorArroba = "@";
	
	$item = $arrayTemp[0];
	//pega o dominio do primeiro email
	$dominio = getDominioEmail($item); 

	for($i=1;$i<sizeof($arrayTemp);$i++){
		$item = $arrayTemp[$i];
		if(isAtributoValido($item)){
			$temDominio = existeStr1NaStr2($separadorArroba, $item);
			if(!$temDominio){
				$arrayTemp[$i] = $item . $separadorArroba . $dominio;
			}else{
				//atualiza o dominio
				$dominio = getDominioEmail($item);			
			}
		}
	}

	$retorno = join($pSeparador, $arrayTemp);
		
	return $retorno;
}

function varDumpAdmin($objeto){
	if(constantes::$FLAG_IMPRESSAO_LOG_ATIVADO){
		if(isUsuarioAdmin()){
			var_dump($objeto);
			echo "<br>";
		}
	}
}

function isFuncaoOrdinaria($cdFuncao){
	return $cdFuncao == constantes::$CD_FUNCAO_INCLUIR || $cdFuncao == constantes::$CD_FUNCAO_ALTERAR || $cdFuncao == constantes::$CD_FUNCAO_EXCLUIR || $cdFuncao == constantes::$CD_FUNCAO_EXCLUIR_VARIOS;	
} 

function getNmFuncaoChamada(){
	return __FUNCTION__;
}

function getVODeRegistroBanco($registro, $voTipo){
	try{
		$vo = clone $voTipo;
		$vo->getDadosBanco($registro);
	}catch (Exception $ex){
		throw new excecaoGenerica($ex->getMessage());
	}
	return $vo;
}

function multiplicarHTML($vl1, $vl2){
	return getMoeda(getVarComoDecimal($vl1)*getVarComoDecimal($vl2));
}
function somarHTML($vl1, $vl2){
	return getMoeda(getVarComoDecimal($vl1)+getVarComoDecimal($vl2));
}
function subtrairHTML($vl1, $vl2){
	return getMoeda(getVarComoDecimal($vl1)-getVarComoDecimal($vl2));
}

function multiplicar($vl1, $vl2, $vlcasadecimal = 4){
	return bcmul($vl1,$vl2);
}
function somar($vl1, $vl2, $vlcasadecimal = 4){
    return bcadd($vl1,$vl2, $vlcasadecimal);
}
function subtrair($vl1, $vl2, $vlcasadecimal = 4){
    return bcsub($vl1,$vl2, $vlcasadecimal);
}


/**
 * criacao de chave baseado nos atributos de uma entidade
 */
function getChaveVOPorArrayAtributos($voatual, $chaveAVerificar){
	$chave = null;
	foreach ($chaveAVerificar as $cd){
		$chave .= $voatual->$cd . constantes::$CD_CAMPO_SEPARADOR;
	}
	$chave = removerUltimaString(constantes::$CD_CAMPO_SEPARADOR, $chave);
	return $chave;
}

/**
 * retorna uma colecao de um atributo especifico de uma colecao de registros
 * @param string $colecaoRegistro
 * @param string $voEntidadeDesejada
 * @param string $chaveAVerificar
 * @param string $atribValorEntidadeDesejado
 * @return string
 */
function getColecaoAtributoDeUMAColecaoRegistro($colecaoRegistro, $nmAtributo, $arrayChave=null, $funcaoaux=null){
	
	if($arrayChave != null && !is_array($arrayChave)){
			$arrayChave = array($arrayChave);
	}
	
	if(!isColecaoVazia($colecaoRegistro)){
		foreach ($colecaoRegistro as $registrobanco){
			
			if($arrayChave != null){
					$chave = null;
					foreach ($arrayChave as $cd){												
						$chave .= $registrobanco[$cd] . constantes::$CD_CAMPO_SEPARADOR;
					}
					$chave = removerUltimaString(constantes::$CD_CAMPO_SEPARADOR, $chave);
					
					//varDumpAdmin($registrobanco);
					//varDumpAdmin($chave);
			}
			$dado = $registrobanco[$nmAtributo];
			if(isAtributoValido($funcaoaux)){
			    $dado = $funcaoaux($dado);
			}
					
			if(!isAtributoValido($chave)){
			    $retorno[] = $dado;
			}else{
			    $retorno[$chave] = $dado;
			}			
			//$retorno[$chave] = $voatual;
		}
	}
	//varDumpAdmin($retorno);
	return $retorno;
}


/**
 * retorna uma colecao de VOs a partir de uma colecao de registro do banco
 * @param string $colecaoRegistro
 * @param string $voEntidadeDesejada
 * @return string
 */
function getColecaoVOEntidadeDeUMAColecaoRegistro($colecaoRegistro, $voEntidadeDesejada, $chaveAVerificar=null, $atribValorEntidadeDesejado=null, $atribValorEntidadeRegistroDesejado=null){
    return getColecaoVOEntidadeDeUMAColecaoRegistroArray(array($colecaoRegistro, $voEntidadeDesejada, $chaveAVerificar, $atribValorEntidadeDesejado, $atribValorEntidadeRegistroDesejado));
}

/**
 * 
 * @param array $pArray
 * @return array 
 */
function getColecaoVOEntidadeDeUMAColecaoRegistroArray($pArray){
    $colecaoRegistro=$pArray[0];
    $voEntidadeDesejada=$pArray[1];
    $chaveAVerificar=$pArray[2];
    $atribValorEntidadeDesejado=$pArray[3];
    $atribValorEntidadeRegistroDesejado=$pArray[4];
    $chaveOpcaoSelecionada=$pArray[5];
    //retorna uma lista de registros que atendem o filtro determinado
    //tem formato array[nmatributoregistro] = valoratributoregistro
    $filtroColecaoAtributosRegistroASelecionar=$pArray[6];
    
	if(!isColecaoVazia($colecaoRegistro) && $voEntidadeDesejada != null){
		foreach ($colecaoRegistro as $registrobanco){
			//echoo(X);
			$voatual = clone $voEntidadeDesejada;
			//$voatual = new voContratoEventoItem();
			$voatual->getDadosBanco($registrobanco);
			//echoo($voatual->toString());

			if($chaveAVerificar != null){
				if(!is_array($chaveAVerificar)){
					$chave = $voatual->$chaveAVerificar;
				}else{
					$chave = null;
					foreach ($chaveAVerificar as $cd){					
						$chave .= $voatual->$cd . constantes::$CD_CAMPO_SEPARADOR;
					}					
					$chave = removerUltimaString(constantes::$CD_CAMPO_SEPARADOR, $chave);
				}				
			}else{
				$chave = $voatual->getValorChavePrimaria();
			}
			
			//se quiser um valor especifico do voentidade entra aqui, se nao, traz o VO todo
			if(isAtributoValido($atribValorEntidadeDesejado)){
				$voatual = $voatual->$atribValorEntidadeDesejado;
			}else if(isAtributoValido($atribValorEntidadeRegistroDesejado)){
				//varDumpAdmin($registrobanco[$atribValorEntidadeRegistroDesejado]);				
				$voatual = $registrobanco[$atribValorEntidadeRegistroDesejado];
			}
				
			if($filtroColecaoAtributosRegistroASelecionar == null){
    			if(isAtributoValido($chaveOpcaoSelecionada)){
    			    //se selecionado, retorna array do elemento selecionado
    			    if($chaveOpcaoSelecionada == $chave){
    			        $retorno[$chave] = $voatual;
    			        break;
    			    }
    			}else{
    			    //se nao selecionada a chave, retornara a colecao toda convertida em array de voentidade, identificada pela chave de cada voentidade
    			     $retorno[$chave] = $voatual;
    			}
			}else{
			    //varDumpAdmin("AQUI");
			    $adicionar = true;
			    foreach ($filtroColecaoAtributosRegistroASelecionar as $nmatributoregistro => $valorAComparar){
			        $valorDadoRegistro =  $registrobanco[$nmatributoregistro];
			        //varDumpAdmin("$valorDadoRegistro | $valorAComparar");
			        $adicionar = $adicionar && $valorDadoRegistro == $valorAComparar;
			    }
			    
			    if($adicionar){
			        $retorno[$chave] = $voatual;
			    }
			}
		}
	}
	//varDumpAdmin($retorno);
	return $retorno;
}

/**
 * serve para retornar um item de uma colecao chaveada por um indice complexo, que nao permite o retorno do colecao[0]
 * @param string $colecaoItensAtual
 * @return string
 */
function getItemPrimeiroColecaoChaveada($colecaoItensAtual){
	if(!isColecaoVazia($colecaoItensAtual)){
		foreach ($colecaoItensAtual as $item){
			break;
		}
	}
	return $item;	
}

function getColecaoItensSeparador($array, $separador=",", $aspas="\""){
	return dominio::getColecaoCdsSeparador($separador, $aspas, $array, null, true);
}

function isUsuarioExcelentissimo(){
	return getIdUsuarioLogado() == 1;
}

/**
 * 
 * @return WP_User
 */
function getDadosUsuarioLogado() {
    /** @var WP_User $current_user */
    $current_user = wp_get_current_user ();
    return $current_user;
}
/**
 * @deprecated
 * @return string[]
 */
function getColecaoPermissaoUsuarioLogado() {
	$current_user = wp_get_current_user ();
	$permissao_user = $current_user->roles;

	return $permissao_user;
}
function getEmailUsuarioLogado() {
	$current_user = wp_get_current_user ();
	$retorno = $current_user->user_email;

	return $retorno;
}
function getLoginUsuarioLogado() {
	$current_user = wp_get_current_user ();
	$retorno = $current_user->user_email;
	$arrayTemp = explode('@', $retorno);

	return $arrayTemp[0];
}
function getCdUsuarioLogado() {
	return getIdUsuarioLogado ();
}

function getIdUsuarioLogado() {
	return get_current_user_id ();
}

function temPermissao($cdFuncaoBotao) {
	return temPermissaoPorFuncao ( $cdFuncaoBotao, false );
}
function isUsuarioLogadoPorCodigoPermissao($cd) {
    return current_user_can($cd);
}
function isUsuarioAdmin() { 
    return isUsuarioLogadoPorCodigoPermissao(dominioPermissaoUsuario::$cd_usuario_admin);
    //return dominioPermissaoUsuario::isAdministrador (getColecaoPermissaoUsuarioLogado());
}

function isUsuarioRodaImportacao() {
	return isUsuarioAdmin() || isUsuarioPorCaracteristica(dominioUsuarioCaracteristicas::$CD_AUTORIZACAO_NIVEL1);
	//getEmailUsuarioLogado() == 'eduardo.s-goncalves@sefaz.pe.gov.br';
}

function isUsuarioPermissaoIntermediaria() {
	return dominioPermissaoUsuario::isUsuarioPermissaoIntermediaria();
}
function temPermissaoParamHistorico($isHistorico) {
	return temPermissaoPorFuncao ( constantes::$CD_FUNCAO_HISTORICO, $isHistorico );
}
function temPermissaoPorFuncao($cdFuncaoBotao, $isHistorico) {

	$permissao_user = getColecaoPermissaoUsuarioLogado(); 
	$retorno = true;
	if ($isHistorico) {
		$retorno = dominioPermissaoUsuario::temPermissaoPorFuncao ( constantes::$CD_FUNCAO_HISTORICO, $permissao_user );
	} else {
		// $retorno= dominioPermissaoUsuario::temPermissao($permissao_user);
		$retorno = dominioPermissaoUsuario::temPermissaoPorFuncao ( $cdFuncaoBotao, $permissao_user );
	}
	return $retorno;
}

function getCaracteristicasUsuarioLogado() {
	$vousuarioinfo = getVOUsuarioInfoLogado();
	//$vousuarioinfo = new voUsuarioInfo();
	$retorno = $vousuarioinfo->inCaracteristicas;

	if($retorno == null){
		$retorno = constantes::$CD_OPCAO_NENHUM;
	}
	return $retorno;
}

/**
 * para o caso de chaves que sao strings que representam numeros, como por ex "01" ou "001"
 * @param string $chave
 * @param string $array
 * @return boolean
 */
function existeChaveNoArray($chave, $array){
	$arraychaves = array_keys($array);
	$chaveexemplo = $arraychaves[0];
	$isString = is_string($chaveexemplo);	
	//deve usar o in_array
	if($isString){
		$retorno = in_array($chave, $arraychaves);
	}else{
		$retorno = array_key_exists($chave, $array);
	}
	return	$retorno;
}

function toPrimeiraLetraMaiuscula($str){
	$retorno = strtolower($str);
	$retorno = ucwords($retorno);
	return $retorno;	
}

function imprimeColecao($colecao){
	if(!isColecaoVazia($colecao)){
		$tam = sizeof($colecao);
		echooAdmin("Listando $tam itens:");
		foreach ($colecao as $chave => $item){
			echooAdmin("chave $chave"); 
			varDumpAdmin($item);
			echooAdmin("<br>");
		}	
	}else{
		echooAdmin("NAO HÁ DADOS A EXIBIR.");
	}
}

function getNmDILCExportacaoPlanilha($isGestorFiscal=false){
    return getDadosExportacaoPlanilhaPorAutoridadeArray($isGestorFiscal)[0];
}
function getDadosExportacaoPlanilhaPorAutoridadeArray($isGestorFiscal=false){
    $nome = "Jorge Ulisses Sobreira Cysneiros";
    $cdSetor = dominioSetor::$CD_SETOR_DILC;
    $cdSetorSEI = vocontrato::$CD_SETOR_SEI_ENVIO_APOSTILAMENTO;

    if($isGestorFiscal){
        $nome = "Carlos Eduardo Araujo Pereira";
        $cdSetor = dominioSetor::$CD_SETOR_SUAD;
        $cdSetorSEI = vocontrato::$CD_SETOR_SEI_ENVIO_APOST_GESTOR_FISCAL;
    }    
    return array($nome, $cdSetor, $cdSetorSEI);
}

function getStringSemAcento($string){	
	$normalized = Normalizer::normalize($string, Normalizer::NFD);
	return preg_replace('/[\x{0300}-\x{036F}]/u', '', $normalized); 
	// Exibe: Aeiou
}

function clonarArray($arr){	
	$ArrayObject = new ArrayObject($arr);
	return $ArrayObject->getArrayCopy();	
}

function formatarArrayTpDadosSQL($array) {
	$tamanho = sizeof($array);
	for($i=0;$i<$tamanho;$i++){
		$item = $array[$i];
		if(!is_numeric($item)){
			$item = getVarComoString($item);
			$array[$i] = $item;
		}
	}
		
	return $array;
}

function isAtributoVOData($atrib){
	$isDt = stripos($atrib, "dt") == 0;
	return $isDt;
}

function somaArrayRecursivo($array) {
	// Caso base: array vazio, a soma é 0
	if (empty($array)) {
		return 0;
	} else {
		// Caso recursivo:
		// 1. Remove o primeiro elemento do array
		$primeiroElemento = array_shift($array);
		// 2. Chama a função recursivamente com o restante do array
		$somaDoResto = somaArrayRecursivo($array);
		// 3. Retorna a soma do primeiro elemento com a soma do resto
		return $primeiroElemento + $somaDoResto;
	}
}

function getVlTotalArrayOuValor($arraybi){
	//varDumpAdmin($arraybi);
	$retorno=0;
	if(!is_array($arraybi)){
		//varDumpAdmin($arraybi);
		return $arraybi;
	}else{
		foreach ($arraybi as $chave => $valor){
			$retorno += getVlTotalArrayOuValor($valor);
		}
	}
	return $retorno;
}

function compararFloats2Decimos($float1, $float2) {
    return compararFloats($float1, $float2, constantes::$NUM_DECIMAL_TOLERANCIA);    
}
/**
 * retorna 0 se igual (abaixo da tolerancia)
 * retorna 1 se o primeiro é maior
 * retorna -1 se o segundo é maior
 * Enter description here ...
 * @param string $float1
 * @param string $float2
 * @param string $tolerancia tambem conhecido como epsilon
 * nova versao PHP
 */
function compararFloats($float1, $float2, $tolerancia = 0.00001) {
	$float1 += 0;
	$float2 += 0;
	// Verifica a diferença absoluta entre os dois valores
	if (abs($float1 - $float2) < $tolerancia) {
		return 0;
	} elseif ($float1 > $float2) {
		return 1;
	} else {
		return -1;
	}
}

function getTrace() {
	$backtrace = debug_backtrace();
	$retorno = "Funcoes anteriores:";
	for($i=1;$i<sizeof($backtrace);$i++){
		$item = $backtrace[$i];		
		$retorno .= "<br>" . getVarComoString($item['function']);		
	}
	//$funcaoAnterior = $backtrace[1]['function']; // Obtém o nome da função anterior
	return $retorno;
}

function getVOPorNomeClasse($nmclass){
	try{
		if(is_string($nmclass)){	
			//so pra instanciar VOs
			if(existeStr1NaStr2("vo", $nmclass)){
				$vo = new $nmclass();
				if($vo instanceof voentidade){
					$retorno = $vo;
				}				
			}			
		}
	}catch(Exception $ex){
		;
	}
	return $retorno;
}

function setConfigExibicaoErros(){
	//exibicao de erro em tempo de execucao
	ini_set('display_errors', voMensageria::$IN_EXIBIR_ERROS);
	//ini_set('display_startup_errors', 1);	
	//error_reporting (E_ALL);	
	error_reporting (E_ALL & ~(E_WARNING | E_NOTICE | E_DEPRECATED));
	/*ini_set('log_errors', 1);
	ini_set('display_startup_erros',1);*/	
	//mysqli_report(MYSQLI_REPORT_ALL);
	mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);	
}

/**
 * usado para converter strings com a codificacao do econti
 */
 function getStringMinuscula($texto){
    $encoding = constantes::$CD_CODIFICACAO_PADRAO_ECONTI;
    return mb_strtolower($texto, $encoding);
}

function getStringMaiuscula($texto){
    $encoding = constantes::$CD_CODIFICACAO_PADRAO_ECONTI;
    return mb_strtoupper($texto, $encoding);
}

/**
 * numero bastante grande quase infinito em segundos
 * @return number
 */
function getTempoEmSegundosExpiracaoLonga(){
    $tempoExpiracao = time() + (86400 * 365 * 10); // 10 anos em segundos
    return $tempoExpiracao;
}

/**
 * Normaliza uma string, removendo acentos, um caractere Unicode específico e, opcionalmente, quebras de linha.
 *
 * @param string $stringtemp O texto a ser normalizado.
 * @param bool $pRetirarPuloLinha Se TRUE, remove quebras de linha (\n). Padrão é TRUE.
 * @return string A string normalizada.
 */
function normalizarString(string $stringtemp, bool $pRetirarPuloLinha = true): string {
    // 1. Remover acentos (equivalente a normalize('NFD').replace(/[\u0300-\u036f]/g, ""))
    // iconv é usado para converter entre conjuntos de caracteres, aqui de UTF-8 para ASCII sem transliteração
    // que efetivamente remove os acentos sem substituir por outros caracteres (como ~ ou ').
    // A segunda substituição é para remover quaisquer caracteres restantes que não sejam ASCII imprimíveis.
    $stringtemp = iconv('UTF-8', 'ASCII//TRANSLIT', $stringtemp);
    // Remove caracteres que não são letras, números ou espaços (pode precisar de ajuste dependendo do que é esperado)
    // Para ser mais fiel ao regex JS que remove especificamente acentos, podemos usar preg_replace.
    // Primeiro, normalize para NFD (se a extensão intl estiver disponível e ativada)
    if (extension_loaded('intl')) {
        $stringtemp = normalizer_normalize($stringtemp, Normalizer::FORM_D);
    }
    // Remove os diacríticos (acentos)
    $stringtemp = preg_replace('/[\p{M}]/u', '', $stringtemp);
    
    
    // 2. Remover o caractere '' (Start of Text - U+0002)
    // str_replace é mais eficiente para substituições simples de strings
    $stringtemp = str_replace("\x02", '', $stringtemp); // \x02 é a representação hexadecimal de U+0002    
    $stringtemp = str_replace('','', $stringtemp);
    // 3. Remover quebras de linha, se solicitado
    if ($pRetirarPuloLinha) {
        // str_replace para remover tanto \n (Unix) quanto \r (Macintosh antigo) e \r\n (Windows)
        $stringtemp = str_replace(["\n", "\r"], '', $stringtemp);
        $stringtemp = str_replace('\n','', $stringtemp);
    }
    
    return $stringtemp;
}

function organizarLogTrace($str, $organizador="#", $retirardadosimportantes=true){
    $str = str_replace($organizador, "<br>$organizador", $str);    
    if($retirardadosimportantes){
        $omitir = "****";
        $str = str_replace(config::$USU, $omitir, $str);
        $str = str_replace(config::$PASS, $omitir, $str);
    }
    return $str;
}

function getLoginDeEmail($email){
    $array = explode("@", $email);
    return $array[0];
}

function removerCaracteresEspeciaisMais($string, $removerpulolinhahtml=true) {
    if($removerpulolinhahtml){
        $string = str_replace("<br>", "", $string);
    }    
    // Mantém letras (qualquer idioma, incluindo acentuadas), números e espaços
    return preg_replace('/[^\p{L}\p{N}\s]/u', '', $string);
}

function removerCaracteresEspeciais(string $texto): string {
    // A expressão regular substitui qualquer caractere que não seja
    // letra, número, ponto ou traço por uma string vazia.
    return preg_replace('/[^a-zA-Z0-9.-]/', '', $texto);
}

/**
 * Verifica se uma string existe em algum elemento de um array de strings.
 * * @param string $stringParaEncontrar A string a ser procurada.
 * @param array $arrayDeStrings O array onde a busca será feita.
 * @return bool Retorna true se a string for encontrada, false caso contrário.
 */
function existeStringNoArray(string $stringParaEncontrar, array $arrayDeStrings, $casesensitive=false): bool
{
    // Percorre cada elemento do array
    foreach ($arrayDeStrings as $elemento) {
        // strpos() encontra a posição da substring, ou retorna false se não encontrar.
        // Usamos !== false para garantir que 0 (primeira posição) não seja interpretado como false.
        
        if(!$casesensitive){
            $elemento = mb_strtolower($elemento);
            $stringParaEncontrar = mb_strtolower($stringParaEncontrar);
        }
        
        if (strpos($elemento, $stringParaEncontrar) !== false) {
            return true; // Encontrou, pode sair da função
        }
    }
    
    return false; // Percorreu todo o array e não encontrou
}

function existeStringDoArrayNaStringParaEncontrar(string $stringParaEncontrar, array $arrayDeStrings, $casesensitive=false): bool {
    if(isColecaoVazia($arrayDeStrings)){
        throw new excecaoGenerica("Array de strings nula");
    }
    // Percorre cada elemento do array
    foreach ($arrayDeStrings as $elemento) {
        //varDumpAdmin("buscando $elemento em $stringParaEncontrar");
        $retorno = existeStr1NaStr2PHP($elemento, $stringParaEncontrar, $casesensitive);
        if($retorno){
            return true;
        }
    }
    
    return false; // Percorreu todo o array e não encontrou
}

/**
 * 
 * @param Exception $excecao
 * @param boolean $levantarExcecao
 */
function validaLevantaExcecao($excecao, $levantarExcecao){
    if($levantarExcecao){
        throw $excecao;
    } 
    return false;
}

function isUsuarioBatch($idusu){
    return $idusu == constantes::$CD_USUARIO_BATCH;
}
function isUsuarioVisitante($idusu){
    return $idusu == constantes::$CD_USU_VISITANTE;
}

/**
 * 
 * @param Exception $ex
 * @return NULL
 */
function getDadosExcecao($ex){
    $dadosExcecao = null;
    if ($ex != null) {
        // Crie um array simples com os dados que você realmente precisa
        $dadosExcecao = [
                'nmclass' => get_class($ex),
                'mensagem' => $ex->getMessage(),
                'msgAdicional' => $ex->msgAdicional,    // Opcional, excecaogenerica
                'codigo' => $ex->getCode(),
                'arquivo' => $ex->getFile(), // Opcional, para debug
                'linha' => $ex->getLine(),    // Opcional, para debug
                'trace' => organizarLogTrace($ex->getTraceAsString())    // Opcional, para debug
        ];
    }
    return $dadosExcecao;
}

function getColecaoMetodosClasse($objeto){
    // 1. Instanciando a classe
    //$objeto = new MinhaClasse();
    // 2. Obtendo os métodos usando a string do nome da classe
    //$metodos_por_string = get_class_methods('MinhaClasse');
    // 3. Obtendo os métodos usando a instância do objeto
    $metodos_por_objeto = get_class_methods($objeto);
    
    return $metodos_por_objeto;
    
    //echo "<h2>Métodos da classe MinhaClasse:</h2>";
    // A saída será um array com todos os métodos:
    //print_r($metodos_por_objeto);
}

/**
 * Soma os valores positivos ou negativos de um array.
 *
 * @param array $numeros O array de valores a serem somados.
 * @param string $tipo Indica o tipo de soma ('positivo' ou 'negativo').
 * @return float O somatório dos valores conforme o tipo indicado.
 */
function somarValoresArray(array $numeros, string $tipo='P'): float
{
    // Define a função de callback a ser usada no array_filter
    $filtro = match (strtoupper($tipo)) {
        // Para 'positivo': retorna TRUE se o valor for maior que zero
        'P' => fn($valor) => $valor > 0,
        
        // Para 'negativo': retorna TRUE se o valor for menor que zero
        'N' => fn($valor) => $valor < 0,
        
        // Se o tipo for inválido
        default => throw new InvalidArgumentException("Tipo de soma inválido. Use 'P' para 'positivo' ou 'N' para 'negativo'.")
    };
    
    // 1. Filtra o array usando a função definida acima
    $valores_filtrados = array_filter($numeros, $filtro);
    
    // 2. Soma os valores restantes no array filtrado
    return array_sum($valores_filtrados);
}


/**
 * Busca os Números-Índice do IPCA no IBGE e calcula a variação percentual acumulada
 * no período.
 *
 * @param string $periodoInicio O mês/ano inicial (ex: '202404').
 * @param string $periodoFim O mês/ano final (ex: '202503').
 * @return string|null A variação percentual acumulada formatada (ex: '5,477190%'), ou null em caso de erro.
 */
function obterIpcaPorPeriodo(string $periodoInicio, string $periodoFim): ?string {
    // Tabela 1737 (IPCA - Número-Índice) - Variável 2266
    //$url = "https://servicodados.ibge.gov.br/api/v3/agregados/1737/periodos/{$periodoInicio}|{$periodoFim}/variaveis/2266?localidades=N1[all]";
    $url = constantes::getURLIndiceReajusteIBGE($periodoInicio, $periodoFim);

    $response = @file_get_contents($url);

    if ($response === FALSE) {
        //echo "🚨 Erro ao acessar a API do IBGE.\n";
        return null;
    }

    $dados = json_decode($response, true);

    // Verifica se os dados necessários existem
    if (empty($dados) || !isset($dados[0]['resultados'][0]['series'][0]['serie'])) {
        //echo "⚠️ Dados de IPCA não encontrados.\n";
        return null;
    }

    $indice_ipca = $dados[0]['resultados'][0]['series'][0]['serie'];

    // Garante que temos pelo menos o índice inicial e o final
    if (count($indice_ipca) < 2) {
        // Se houver apenas um período, não há variação.
        return "0,000000"; 
    }

    // O primeiro item do array é o Índice Inicial e o último é o Índice Final
    $indice_base_str = reset($indice_ipca);
    $indice_final_str = end($indice_ipca);

    $indice_base = floatval($indice_base_str);
    $indice_final = floatval($indice_final_str);
    
    if ($indice_base === 0.0) {
        // Evita divisão por zero
        return null; 
    }
    
    // Fórmula para Variação Acumulada (%): ((Índice Final / Índice Inicial) - 1) * 100
    $variacao_acumulada = (($indice_final / $indice_base) - 1) * 100;

    // Formata o valor para 6 casas decimais e usa vírgula como separador decimal
    $variacao_formatada = number_format($variacao_acumulada, 6, ',', '');
    
    return $variacao_formatada;
}

/**
 * Busca a série temporal de variação MENSAL do IPCA (código 433) no BCB (SGS)
 * e calcula a variação percentual acumulada.
 *
 * @param string $periodoInicio O mês/ano inicial para o cálculo (ex: '04/2024').
 * @param string $periodoFim O mês/ano final (ex: '03/2025').
 * @return string|null A variação percentual acumulada formatada (ex: '5,477190%'), ou null em caso de erro.
 */
function obterIndiceBCB(string $periodoInicio, string $periodoFim, $indice=null): ?string {
    if(isAtributoValido($indice)){
        //varDumpAdmin($indice);
        $indicecalc = dominioIndiceReajuste::getCodigoBCBApi($indice);
        //varDumpAdmin($indicecalc);
    }else{
        throw new excecaoAtributoObrigatorio("Informe o índice a ser calculado pelo BCB.");
    }
    
    // 1. Cria a data inicial exigida pelo BCB (01/mm/aaaa)
    $data_inicio_bcb = "01/{$periodoInicio}";
    
    // 2. CRIAÇÃO E FORMATAÇÃO DA DATA FINAL (CORRIGIDO)
    // Usa createFromFormat para garantir que '03/2025' seja lido corretamente como mês/ano
    $data_final_obj = DateTime::createFromFormat('d/m/Y', "01/{$periodoFim}");
    
    if ($data_final_obj === false) {
        //echo "Erro de formato na data final.\n";
        return null;
    }
    
    // Obtém o último dia do mês (ex: 31/03/2025)
    $data_final_obj->modify('last day of this month');
    $data_fim_bcb = $data_final_obj->format('d/m/Y');
    
    // A série 433 é a Variação Mensal do IPCA.
    //$url = "https://api.bcb.gov.br/dados/serie/bcdata.sgs.433/dados?formato=json&dataInicial={$data_inicio_bcb}&dataFinal={$data_fim_bcb}";
    $url = constantes::getURLIndiceReajusteBCB($data_inicio_bcb, $data_fim_bcb, $indicecalc);
    
    $response = @file_get_contents($url);
    
    if ($response === FALSE) {
        return null;
    }
    
    $dados = json_decode($response, true);
    
    if (empty($dados)) {
        return "0,000000";
    }
    
    $fatorAcumulado = 1.0;
    
    foreach ($dados as $item) {
        $variacaoMensal = floatval(str_replace(',', '.', $item['valor']));
        $fator = 1 + ($variacaoMensal / 100);
        $fatorAcumulado *= $fator;
    }
    
    $variacao_acumulada = ($fatorAcumulado - 1) * 100;
    //varDumpAdmin($variacao_acumulada);
    $variacao_formatada = number_format($variacao_acumulada, 6, ',', '');
    
    return $variacao_formatada;
}


function getTxObservacaoIndiceReajuste($indicereajuste, $periodo_inicio, $periodo_fim, $vlIncluirObs=null){
    /*$periodo_inicio = '202403'; // Abril de 2024
    $periodo_fim = '202503';   // Março de 2025*/
    $indicecalc = dominioIndiceReajuste::getCodigoBCBApi($indicereajuste);
    if(isAtributoValido($periodo_inicio) && isAtributoValido($periodo_fim)){
        try {
            $valor_porcentagem = obterIndiceBCB($periodo_inicio, $periodo_fim, $indicereajuste);
            if ($valor_porcentagem !== null) {
                $dsindice = dominioIndiceReajuste::getDescricao($indicereajuste);
                $retorno = "<br>## Resultado do $dsindice Acumulado 📈\n";
                $retorno .= "Período: $periodo_inicio a  $periodo_fim \n";
                $retorno .=  "<br>Variação Acumulada: **{$valor_porcentagem}**\n";
                $retorno .=  "<br>Consulta realizada em: ". constantes::getURLIndiceReajusteBCB($periodo_inicio, $periodo_fim, $indicecalc);
                
                if(isAtributoValido($vlIncluirObs)){
                    $retorno .= "<BR><BR>Pode diferir do valor informado $vlIncluirObs %";
                }
                
            } else {
                $retorno .= "Não foi possível calcular a variação do IPCA para o período solicitado.\n";
            }            
        } catch (Exception $e) {
            $retorno .= "Erro ao simular reajuste:" . $e->getMessage();
        }        
    }    
    return $retorno;
}

function isZero($float1){
    return compararFloats($float1, 0) == 0;    
}

function isMaiorQueZero($float1, $ouIgual=false){
    $resul = compararFloats($float1, 0);
    if($ouIgual){
        $ouIgual = $resul == 0;
    }
    return  $resul == 1 || $ouIgual;
}

/**
 * Encontra o valor máximo ou mínimo em uma lista de objetos.
 * * @param array $colecao Array de instâncias de stdClass.
 * @param string $atributo O nome do atributo que contém o valor numérico.
 * @param bool $buscarMaximo Se true retorna o máximo, se false retorna o mínimo.
 * @return mixed O valor encontrado ou null se o array estiver vazio.
 */
function getStdClassExtremo(array $colecao, string $atributo, bool $buscarMaximo)
{
    if (empty($colecao)) {
        return null;
    }
    
    // Extrai apenas os valores do atributo desejado de todos os objetos
    $valores = array_column($colecao, $atributo);
    
    // Retorna o máximo ou o mínimo baseado no parâmetro booleano
    return $buscarMaximo ? max($valores) : min($valores);
}

/**
 * Filtra uma coleção de objetos stdClass com base em múltiplos critérios.
 * * @param array $colecao Array de objetos stdClass.
 * @param array $nomesAtributos Array com os nomes das propriedades (ex: ['ano', 'status']).
 * @param array $valoresCriterio Array com os valores esperados (ex: [2022, 'Ativo']).
 * @return array Lista de objetos que atendem a todos os critérios.
 */
/*function getColecaoStdClassPorFiltro(array $colecao, array $nomesAtributos, array $valoresCriterio): array
{
    
    if (empty($colecao) || count($nomesAtributos) !== count($valoresCriterio)) {
        return [];
    }
    
    // 1. Combinamos os nomes e valores para criar um "mapa de filtros"
    $filtros = array_combine($nomesAtributos, $valoresCriterio);
    //varDumpAdmin($filtros);
    
    // 2. Aplicamos o filtro na coleção
    $resultado = array_filter($colecao, function($objeto) use ($filtros) {
        foreach ($filtros as $atributo => $valorEsperado) {
            //varDumpAdmin($atributo);
            // Verifica se o atributo existe e se o valor é igual
            // Usamos == para permitir comparações flexíveis (ex: "2026" == 2026)
            if (!isset($objeto->{$atributo}) || $objeto->{$atributo} != $valorEsperado) {
                return false; // Se um critério falhar, descarta o objeto
            }
        }
        return true; // Passou em todos os filtros
    });
        
        // 3. Resetamos os índices para retornar um array limpo (0, 1, 2...)
        return array_values($resultado);
}*/

function getColecaoStdClassPorFiltro(array $colecao, array $nomesAtributos, array $valoresCriterio): array
{
    if (count($nomesAtributos) !== count($valoresCriterio)) {
        throw new Exception("Erro: O número de valores não coincide com o número de nomes de atributos.");
    }
    
    if (empty($colecao) || count($nomesAtributos) !== count($valoresCriterio)) {
        return [];
    }
    
    // Criamos o mapa de filtros
    $filtros = array_combine($nomesAtributos, $valoresCriterio);
    
    $resultado = array_filter($colecao, function($objeto) use ($filtros) {
        foreach ($filtros as $atributo => $valorAlvo) {
            // Se o objeto não tem o atributo, já descarta
            if (!isset($objeto->{$atributo})) {
                return false;
            }
            
            $valorDoObjeto = $objeto->{$atributo};
            
            // SE o critério for um ARRAY, verifica se o valor do objeto está dentro dele (Lógica IN)
            if (is_array($valorAlvo)) {
                if (!in_array($valorDoObjeto, $valorAlvo)) {
                    return false;
                }
            }
            // CASO CONTRÁRIO, faz a comparação simples de igualdade
            else {
                if ($valorDoObjeto != $valorAlvo) {
                    return false;
                }
            }
        }
        return true;
    });
        
        return array_values($resultado);
}

/**
 * @param array $array
 * @param array|string $item
 * @return array
 */
function removerItemColecao(&$array, $item){
    if(!isColecaoVazia($array)){
        unset($array[array_search($item, $array)]);
    } 
}

/**
 * usar removerItemColecao
 * @param array $array
 * @param array|string $item
 * @return array
 */
function removerItemArray($array, $item){
    if(!is_array($item)){
        $item = array($item);
    }
    return array_diff($array, $item);
}

function toString($value){
    //return json_encode($value);
    return json_encode($value, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
}

function isPaginaNomeContemString($string){
    return existeStr1NaStr2($string, $_SERVER['PHP_SELF']);
}

/**
 * 
 * @param voentidade $vo
 * @return boolean
 */
function isPaginaVO($vo){
    $string = "/" . $vo::getNmTabelaStatic(false) . "/";
    //varDumpAdmin($string);
    return existeStr1NaStr2($string, $_SERVER['PHP_SELF']);
}

function encriptarString($string){
    return base64_encode($string);    
}

function decriptarString($string){
    return base64_decode($string);
}

function getCdHash($string){
    if(isAtributoValido($string)){
        $retorno = trim($string);
        $retorno = hash('sha256', $string);        
    }
    return $retorno;
}

function getURLServidorSistema(){
    return constantes::getURLServidor();
}

function imprimirTraceCompleto($executar=true) {
    if($executar){    
        // Obtém o histórico de execução ignorando os dados brutos dos argumentos para economizar memória
        $trace = debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS);
        
        echo "<br>=== STACK TRACE COMPLETO ===\n";        
        foreach ($trace as $index => $passo) {
            // Ignora a própria função de trace para não poluir o resultado
            if ($index === 0) continue;
            
            // Captura a classe e o método (se existirem)
            $classe = isset($passo['class']) ? $passo['class'] : 'N/A (Função Global ou Arquivo)';
            $metodo = isset($passo['function']) ? $passo['function'] : 'N/A';
            
            // Captura o arquivo e a linha de onde partiu a chamada
            $arquivo = isset($passo['file']) ? $passo['file'] : 'Direto no motor do PHP';
            $linha   = isset($passo['line']) ? $passo['line'] : 'N/A';
            
            echo "<br>#{$index} Class/Contexto: {$classe} -> Método: {$metodo} | Linha: {$linha} | Arquivo: {$arquivo}";
        }
        
        echo "============================<br>";
    }
}

/**
 * Serve para levantar ou nao a excecao validando se o sistema externo está ativado pela flag
 * @param Exception $ex
 * @param boolean $flag
 * @param voentidade $voOpcionalMsgTelaRetorno
 */
function levantaExcecaoValidacao($ex, $flag, $voOpcionalMsgTelaRetorno=null){    
    if($flag){
        throw $ex;
    }elseif($voOpcionalMsgTelaRetorno != null){
        $voOpcionalMsgTelaRetorno->acrescentarMsgComplementarRetornoTela($ex->getMessage());
    }
}

/**
 * 
 * @param Exception $ex
 * @param boolean $flag
 * @param voentidade $voOpcionalMsgTelaRetorno
 * @deprecated
 */
function levantaExcecaoValidacaoSistemaExterno($ex, $flag, $voOpcionalMsgTelaRetorno=null){
    return levantaExcecaoValidacao($ex, $flag, $voOpcionalMsgTelaRetorno);
}

function isOpcaoNenhum($cd){
    return $cd == constantes::$CD_OPCAO_NENHUM || $cd == constantes::$CD_OPCAO_NENHUM_INTEIRO;
}

function getNmPaginaExecutarOperacao(){
    return constantes::$NM_FUNCAO_EXECUTAR_OPERACAO . ".php";
}

    /**
     * Realiza um mb_substr seguro que impede a quebra de múltiplos padrões estáticos
     * e evita cortar qualquer tag HTML dinâmica (como <font color='...'>) pela metade.
     *
     * @param string $string    A string original.
     * @param int    $start     Posição inicial do corte.
     * @param int    $length    Comprimento desejado.
     * @param array  $patterns  Lista de padrões estáticos (ex: ['</mark>', '</a>']).
     * @return string           A substring tratada e segura.
     */
    function subStringComPadraoEvitavel($string, $start, $length, array $patterns = []) {
        // 1. Faz o corte inicial padrão exigido
        $sub = mb_substr($string, $start, $length);
        
        // Se o texto cortado for menor que o comprimento solicitado, não há risco de quebra
        if (mb_strlen($sub) < $length) {
            return $sub;
        }
        
        $cut_index = $start + $length; // Ponto exato do corte na string original
        $extensao_estatica = 0;
        
        // 2. PROTEÇÃO 1: Trata os padrões fixos enviados no array
        $patterns = array_filter($patterns);
        if (!empty($patterns)) {
            foreach ($patterns as $pattern) {
                $pattern_len = mb_strlen($pattern);
                for ($i = max(0, $cut_index - $pattern_len + 1); $i < $cut_index; $i++) {
                    $janela = mb_substr($string, $i, $pattern_len);
                    if ($janela === $pattern) {
                        $extensao_necessaria = ($i + $pattern_len) - $cut_index;
                        if ($extensao_necessaria > $extensao_estatica) {
                            $extensao_estatica = $extensao_necessaria;
                        }
                        break;
                    }
                }
            }
        }
        
        // Se houve ajuste pelos padrões estáticos, atualizamos temporariamente o ponto de corte
        $cut_index += $extensao_estatica;
        
        // 3. PROTEÇÃO 2: Evita quebrar QUALQUER tag HTML pela metade (dinâmica ou estática)
        // Pegamos um pedaço do texto antes do ponto de corte para analisar se existe uma tag aberta
        $texto_anterior = mb_substr($string, 0, $cut_index);
        
        // Captura o último caractere '<' e verifica se há um '>' após ele.
        // Se não houver '>', significa que o corte caiu no meio de uma tag.
        $ultima_abertura = mb_strrpos($texto_anterior, '<');
        $ultimo_fechamento = mb_strrpos($texto_anterior, '>');
        
        // Se a última abertura '<' veio DEPOIS do último fechamento '>', a tag está partida ao meio!
        if ($ultima_abertura !== false && ($ultimo_fechamento === false || $ultima_abertura > $ultimo_fechamento)) {
            
            // Buscamos o restante da string a partir do ponto de corte
            $texto_restante = mb_substr($string, $cut_index);
            
            // Localiza onde está o fechamento '>' mais próximo no texto restante
            $posicao_fechamento_restante = mb_strpos($texto_restante, '>');
            
            if ($posicao_fechamento_restante !== false) {
                // Calcula a extensão necessária para incluir o resto da tag dinâmica até o '>'
                $extensao_dinamica = $posicao_fechamento_restante + 1;
                
                // Retorna o corte final com todas as proteções aplicadas
                return mb_substr($string, $start, ($cut_index - $start) + $extensao_dinamica);
            }
        }
        
        // Se nenhuma tag dinâmica foi partida, aplica apenas o ajuste estático (se houver)
        if ($extensao_estatica > 0) {
            return mb_substr($string, $start, $length + $extensao_estatica);
        }
        
        return $sub;
    }
    
    function gerarStringRandomicaUnica($tamanho = 32) {
        // bin2hex dobra o tamanho dos bytes, então dividimos por 2
        $bytes = random_bytes(ceil($tamanho / 2));
        return substr(bin2hex($bytes), 0, $tamanho);
    }

