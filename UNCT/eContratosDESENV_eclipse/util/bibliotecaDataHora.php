<?php
include_once("mensagens.class.php");
include_once("dominioFeriados.php");
include_once("bibliotecaSQL.php");
include_once("selectExercicio.php");
include_once("dominioMeses.php");

function getDataHtmlCorridaInvertida($texto) {
	//limpa a string
	$tamanho = strlen($texto);
	//verifica se o ano tem 4 digitos
	$ano = substr($texto, 0, 4);
	$mes = substr($texto, 4, 2);
	$dia = substr($texto, 6, 2);
	$retorno = "$dia/$mes/$ano";

	return $retorno;
}

function getDataHtmlDoFinaldoTexto($texto) {
	//limpa a string
	$retorno = str_replace(" ", "", $texto);
	$retorno = str_replace("'", "", $retorno);
	$retorno = str_replace(".", "/", $retorno);
	$retorno = str_replace("-", "/", $retorno);
	$tamanho = strlen($retorno);
	
	//verifica se o ano tem 4 digitos
	$ano = substr($retorno, $tamanho-4, 4);
	if(!is_numeric($ano)){
		$ano = substr($retorno, $tamanho-2, 2);
		//transforma em 4 digitos
		$ano =  $ano + 2000;
		
		$retorno = substr($retorno, $tamanho-8, 6) . $ano;
	}else{	
		$retorno = substr($retorno, $tamanho-10, 10);
	}

	return $retorno;
}

function getDataHTMLDeDataExcel($dataSQL){
	$array = explode("/", $dataSQL);
	if(sizeof($array) != 3){
		$array = explode("-", $dataSQL);		
		if(sizeof($array) != 3){
			throw new excecaoAtributoInvalido("Data SQL inválida: '$dataSQL'");
		}		
	}
	
	$ano = $array[2];
	if($array[2] < 2000){
		$ano += 2000; 
	}
	return $array[1] . "/" . $array[0] . "/" . $ano;
}
	
function checkDataValida($dataHtml) {
	$retorno = false;
	if(isAtributoValido($dataHtml)){
		$dataHtml= getVarComoDataSQL($dataHtml);
		$dataHtml = str_replace("'", "", $dataHtml);
		try{
			$tamanho = strlen($dataHtml);
			//o formato data deve ser 0000-00-00 ou 00-00-00
			if(!($tamanho == 8 || $tamanho == 10)){
				return false;
			}
			
			$date = new DateTime($dataHtml);
		}catch(Exception $ex){
			return false;
		}

		$ano = $date->format("Y");
		$mes = $date->format("m");
		$dia = $date->format("d");		
		//echoo("dia $dia mes $mes ano $ano");			
		if (is_numeric ( trim ( $dia ) ) && is_numeric ( trim ( $mes ) ) && is_numeric ( trim ( $ano ) )) {
			$retorno = checkdate ( $mes, $dia, $ano );
		}
	}
	
	return $retorno;
}


function getDataDeDataHoraHTML($datahorahtml){
	$data = explode(" ","$datahorahtml");
	return $data[0]; 
}

function getDataHora($dataSQL) {
	return getDataHoraParam($dataSQL, true);
}

function getData($dataSQL) {
    return getDataHoraParam($dataSQL, false);
}

function isDataValidaNaoVazia($dataSQL, $temHora=false) {
	$retorno = $dataSQL != null && $dataSQL != "" && $dataSQL != "0000-00-00" && isDataValidaHtml(getData($dataSQL));

	return $retorno;
}

function isDataValidaHtml($dat){
	$data = explode("/","$dat"); // fatia a string $dat em pedacos, usando / como referência
	
	$d = $data[0];
	$m = $data[1];
	$y = $data[2];

	/*
	// verifica se a data é válida!
	// 1 = true (válida)
	// 0 = false (inválida)	
	try{
		$res = checkdate($m,$d,$y);
		$res == 1;
	}catch(Exception $ex){
		$res = false;
	}*/
	
	$d = DateTime::createFromFormat('d/m/Y', $dat);
	$retorno = $d && $d->format('d/m/Y') == $dat && constantes::$DATA_INVALIDA_CONVERTIDA_DE_STRING != $dat;
	//varDumpAdmin($data);
	
	 //echooAdmin($retorno);
	
	/*if($retorno){
		echo "valida";
	}else{
		echo "NAO valida";
	}
	
	echo "<BR>data $dat";*/
	
	return $retorno;
}

function isDataSQLValida($dataSQL, $levantaexcecao = false, $temaspas=false, $isDataWEB=false) {
	//echooAdmin($dataSQL);
	$dataSQLtemp = $dataSQL;
	//varDumpAdmin($dataSQLtemp);
	if($temaspas){
		$dataSQL = str_replace("'", "", $dataSQL);
	}
	$retorno = true;
	if(!is_string($dataSQL)){
		$retorno = false;
		
	}else{		
		$array = explode("-", $dataSQL);
		if(sizeof($array) != 3){
			$retorno = false;			
		}else{			
			foreach ($array as $item){
				if(!is_numeric($item)){
					$retorno = false;
					break;
				}
			}
			
			if(!$retorno){
				//pode ser que seja data hora, ai deve permitir tambem,vamos testar
				//formato datahora: 'AAAA-mm-dd hh:mm:ss'
				//$testardatahora = -dd => ultimo item que pode dar pau acima , mas deve ser permitido
				$testardatahora = $item;
				$array = explode(" ", $testardatahora);
				//varDumpAdmin($array);
				$dia = substr($array[0],1);
				if(is_numeric($array[0])){
					$retorno = true;
				}
			}
				
		}
	}
	
	if(!$retorno){
		//tenta converter pra sql
		if(!$isDataWEB){
			//considerando que nao era pra ser dataweb, ele tentar fazer a conversao pra sql pra tentar de novo
			//varDumpAdmin($dataSQLtemp);
			$dataSQLtemp = getDataSQL($dataSQLtemp);
			//varDumpAdmin($dataSQLtemp);
			$retorno = isDataSQLValida($dataSQLtemp, $levantaexcecao, $temaspas, true);
		}
	}
	
	if($levantaexcecao && !$retorno){
		throw new excecaoAtributoInvalido("Verifique a data consultada na base '$dataSQL'.");
	}
	
	return $retorno;
}

function getDataHoraParam($dataSQL, $temHora, $levantaexcecao = true) {
	$retorno = null;
	if ($dataSQL != null){
		$dataSQL = str_replace("/", "-", $dataSQL);
		if($dataSQL == "0000-00-00"){
			//$retorno = mensagens::$msgDataErro;
			$retorno = "";
		}else if ($dataSQL != null && $dataSQL != "0000-00-00"){
			//echooAdmin($dataSQL);
			if (!isDataSQLValida($dataSQL, $levantaexcecao)){
				;
			}
			$retorno = date("d/m/Y", strtotime($dataSQL));				
			if($temHora){
				$retorno .= " " . date("H:i:s", strtotime($dataSQL));
			}
		}
	}
	return $retorno;
}
    
function getDataHoraSQLComoString($data) {
	//pega qualquer data e transforma no formato SQL	
	$retorno = "";
	if ($data != null){
		$retorno = getDataHora($data);
		/*$retorno = date("d/m/Y", strtotime($data)) . " ";
        $retorno .= date("H:i:s", strtotime($data));*/
    }
						
	return $retorno;
}

function getDataFormatoSQL($data) {
	//pega qualquer data e transforma no formato SQL	
	$retorno = "";
	if ($data != null)
		$retorno = date("Y/m/d", strtotime($data));
						
	return $retorno;
}

/*
$data1 = new DateTime( '2013-12-11' );
$data2 = new DateTime( '1994-04-17' );
$intervalo = $data1->diff( $data2 );
echo "Intervalo é de {$intervalo->y} anos, {$intervalo->m} meses e {$intervalo->d} dias"; */

function getMesDataHTML($datahtml){
	$formato = 'd/m/Y';
	$date = DateTime::createFromFormat($formato, $datahtml);
	return $date->format("m");
}

function getDiaDataHTML($datahtml){
	$formato = 'd/m/Y';
	$date = DateTime::createFromFormat($formato, $datahtml);
	return $date->format("d"); 
}

function getDataDia01HTML($datahtml){
	$array = explode("/", $datahtml);
	$array[0] = "01";
	return implode("/", $array);	
}

/**
 * funcao que retorna a quantidade de dias FINANCEIROS entre datas (quando os meses sao compostos por 30 dias) 
 */
 function getQtdDiasEntreDatasFinanceiro($datainihtml, $datafimhtml) {
	$qtdDiasPAdrao = constantes::$NUM_MEDIAFINANCEIRO_DIAS_POR_MES;
	
	$diaDataInicial = getDiaDataHTML($datainihtml);
	$diaDataFinal = getDiaDataHTML($datafimhtml);
	
	//se a data for 31, substitui pra 30, maximo de dias do mes financeiro
	if($diaDataInicial > $qtdDiasPAdrao){
		$diaDataInicial = $qtdDiasPAdrao;
	}
	
	if($diaDataFinal > $qtdDiasPAdrao){
		$diaDataFinal = $qtdDiasPAdrao;
	}
	
	$qtdDiaDataInicial = 1 + ($qtdDiasPAdrao - $diaDataInicial);
	$qtdDiaDataFinal = $diaDataFinal;	
	//os dias dos meses da datinicial e da datafinal ja foram considerados acima
	//entao: agora passamos a calcular quantos meses faltam
	//para o intervalo, vamos comecar com o dia 1 do mes inicial: como os dias do mes inicial foram considerados acima, eh preciso remove-lo ao final
	$dtini = getDataDia01HTML($datainihtml);
	//para a data final, desconsideramos os dias do mes final, pegando o dia 01, e por isso ele deve ser mantido
	$dtfim = getDataDia01HTML($datafimhtml);	
	$qtdMeses = getQtdMesesEntreDatas($dtini, $dtfim, true, true);
	$qtdMeses--;//tira o mes da datainicio
	
	$qtdDiasFechado = $qtdMeses*$qtdDiasPAdrao;
	
	//echoFlag("$qtdDiaDataInicial + $qtdDiaDataFinal + $qtdDiasFechado");
	$retorno = $qtdDiaDataInicial + $qtdDiaDataFinal + $qtdDiasFechado;
	return $retorno;
}

function getQtdDiasEntreDatas($datainihtml, $datafimhtml, $ishtml=true) {
	try{		
		if($ishtml){
			$dataini = getDataSQL($datainihtml);
			$datafim = getDataSQL($datafimhtml);
		}else{
			$dataini = $datainihtml;
			$datafim = $datafimhtml;				
		}
		//media determinada para facilitar o calculo, considerando que ha anos bissextos e meses que nao tem 30 dias
		/*$numMediaDiasMes = 30;

		$date = new DateTime($dataini);
		$diferenca = $date->diff(new DateTime($datafim));
		$diferenca_mostra_anos = $diferenca->format('%Y')*12;
		$diferenca_mostra_meses = $diferenca->format('%m');
		$diferenca_mostra_dias = $diferenca->format('%d');
		$total_dias = ($diferenca_mostra_anos+$diferenca_mostra_meses)*$numMediaDiasMes+$diferenca_mostra_dias;*/
		
		// Calcula a diferença em segundos entre as datas
		$diferenca = strtotime($datafim) - strtotime($dataini);
		//Calcula a diferença em dias
		$total_dias = floor($diferenca/(60*60*24));
	}catch (Exception $ex){
		echo "Erro ao calcular número de dias para o período informado. Verifique as datas do período.";
		$total_dias = 0;
	}
	
	if($dataini == null || $datafim == null){
		$total_dias = 0;
	}

	return $total_dias;
}

/**
 * @deprecated
 * usar o getQtdMesesEntreDatasArray
 * @param string $pdataini
 * @param string $pdatafim
 * @param string $isDataHML
 * @param string $levantarExcecao
 * @param number $casasdecimais
 * @param string $comMsgOrientacao
 * @return number
 */
function getQtdMesesEntreDatas($pdataini, $pdatafim, $isDataHML = true, $levantarExcecao = false, $casasdecimais=0, $comMsgOrientacao=true) {
	$retorno = 0;
	try{
		$retorno = getQtdMesesEntreDatasArray(array($pdataini, $pdatafim, $isDataHML, $levantarExcecao, $casasdecimais, $comMsgOrientacao));
	}catch(Exception $ex){
		if($levantarExcecao){
			throw $ex;
		}else{	
			if($comMsgOrientacao){
				echo "Erro ao calcular número de meses para o intervalo informado. Verifique as datas do período.";
				$retorno = 0;
			}
		}		
	}
	return $retorno;
}

/**
 * 
 * @param string $pArray
 * @throws excecaoGenerica
 * @return number
 */
function getQtdMesesEntreDatasArray($pArray) {
	$pdataini = $pArray[0];
	$pdatafim = $pArray[1];
	$isDataHML = getAtributoComoBooleano($pArray[2], true);
	$levantarExcecao = getAtributoComoBooleano($pArray[3]);
	$casasdecimais= $pArray[4];
	if(!isAtributoValido($casasdecimais)){
		$casasdecimais = 0;
	}	
	
	try{
		$dataini = $pdataini;
		$datafim = $pdatafim;
		
		$msgEx = "Período indicado inválido para o cálculo do prazo.";
		if(!isAtributoValido($pdataini)){ 
			throw new excecaoGenerica("Data início não informada. $msgEx");
		}
		
		if(!isAtributoValido($pdatafim)){
			throw new excecaoGenerica("Data fim não informada. $msgEx");
		}
		
		if($isDataHML){
			$dataini = getDataSQL($pdataini);
			$datafim = getDataSQL($pdatafim);
		}
		//media determinada para facilitar o calculo, considerando que ha anos bissextos e meses que nao tem 30 dias
		$numMediaDiasMes = constantes::$NUM_MEDIA_DIAS_POR_MES;
		
		$date = new DateTime($dataini); 
		$diferenca = $date->diff(new DateTime($datafim)); 
		$diferenca_mostra_anos = $diferenca->format('%Y')*12;
		$diferenca_mostra_meses = $diferenca->format('%m');	
		$diferenca_mostra_dias = $diferenca->format('%d');
		//$total_dias = ($diferenca_mostra_anos+$diferenca_mostra_meses)*$numMediaDiasMes+$diferenca_mostra_dias;
		//echoo($total_dias);
		
		$total_dias = getQtdDiasEntreDatas($pdataini, $pdatafim);
		//echoo("$pdataini, $pdatafim");
		
		//echooAdmin( $total_dias/$numMediaDiasMes);
		
		//funcao para arredondar para cima, considerando que 30.5 dias por mes eh soma abaixo do total
		$total_meses = round(($total_dias/$numMediaDiasMes), $casasdecimais, PHP_ROUND_HALF_UP);
		//$total_meses = 15;
		
		/*echo "data inicial $dataini e data final $datafim";
		echo "|total meses: $total_meses <br>";*/
		//$total_meses = $diferenca_mostra_anos+$diferenca_mostra_meses;
	}catch (Exception $ex){
		$msgaux = "<br><br>".$ex->getTrace();
		if($levantarExcecao){			
			$message = "Erro ao calcular número de meses para o intervalo informado. Verifique as datas do período.<br>" . $ex->getMessage() . $msgaux; 
			throw  new excecaoGenerica($message, null, $ex);
		}
		$total_meses = 0;
	}
	
	return $total_meses;
}

function getQtdAnosEntreDatas($pdataini, $pdatafim, $isDataHML = true, $levantarExcecao = false, $casasdecimais=0, $comMsgOrientacao=true) {
	$numMEses = getQtdMesesEntreDatas($pdataini, $pdatafim, $isDataHML, $levantarExcecao, $casasdecimais, $comMsgOrientacao);
	//$anos = number_format($numMEses/12,$casasdecimais);
	$anos = round($numMEses/12, $casasdecimais, PHP_ROUND_HALF_UP);
	return $anos;
}

function getDataContagemPrazoFinal($dtinicio, $prazo, $isDiasUteis=true) {
	//o prazo comeca a contar do primeiro dia util seguinte
	$dtinicio = somarOuSubtrairDias($dtinicio, 1, "+", true);
		
	$retorno = somarOuSubtrairDias($dtinicio, $prazo-1, "+", $isDiasUteis);
	if(!isDiaUtil($retorno)){
		$retorno = somarOuSubtrairDias($retorno, 1, "+", true);
	}
	return $retorno;
}

function isDiaUtil($data) {
	return  isDiaDaSemana($data) && !isFeriado($data);	
}
function isDiaDaSemana($data) {
	$data = getDataSQL($data);	
	$format = 'Y-m-d';
	$dt = DateTime::createFromFormat($format, $data);	
		 
	if ((date_format($dt, 'N') === '6') || (date_format($dt, 'N') === '7')) {
		//echooAdmin("NAO eh dia da semana $data");
		return false;
	}else{		
		return true;
	}
}

function somarOuSubtrairDias($dataHTML, $count_days, $operacao ="+", $isDiasUteis=true){
	if($isDiasUteis)
		return somarOuSubtrairDiasUteisNaData($dataHTML,$count_days, $operacao);
	else
		return somarOuSubtrairDiasNaData($dataHTML, $count_days, $operacao);
}

function somarOuSubtrairDiasNaData($dataHTML, $count_days, $operacao ="+"){
	$dataHTML = getData($dataHTML);
	$dataHTML = str_replace("/", "-", $dataHTML);

	return gmdate('d/m/Y',strtotime($operacao.$count_days.' day',strtotime($dataHTML)));
}

function somarOuSubtrairDiasUteisNaData($str_data,$int_qtd_dias_somar = 7, $operacao = "+") {
	$str_data = substr($str_data,0,10);

	if ( preg_match("@/@",$str_data) == 1 ) {
		$str_data = implode("-", array_reverse(explode("/",$str_data)));
	}

	$array_data = explode("-", $str_data);
	$count_days = 0;
	$int_qtd_dias_uteis = 0;

	while ( $int_qtd_dias_uteis < $int_qtd_dias_somar ) {
		$count_days++;
		$dtAcomparar = gmdate('d/m/Y',strtotime($operacao.$count_days.' day',strtotime($str_data)));
		$dias_da_semana = gmdate('w', strtotime($operacao.$count_days.' day', mktime(0, 0, 0, $array_data[1], $array_data[2], $array_data[0])));

		//echo $dtAcomparar . "<br>";

		//if ( ( $dias_da_semana = gmdate('w', strtotime('+'.$count_days.' day', mktime(0, 0, 0, $array_data[1], $array_data[2], $array_data[0]))) ) != '0'
		if ( $dias_da_semana != '0'
				&& $dias_da_semana != '6'
				&& !isFeriado($dtAcomparar)) {
						
					$int_qtd_dias_uteis++;
				}
	}

	return gmdate('d/m/Y',strtotime($operacao.$count_days.' day',strtotime($str_data)));
}

function somarDiasUteisNaData($str_data,$int_qtd_dias_somar = 7) {
	return somarOuSubtrairDiasUteisNaData($str_data,$int_qtd_dias_somar, "+");
}

function isFeriado($data){	
	if($data == null || $data == "")
		throw new excecaoGenerica("Data inválida || verificacao feriado");
	
	$data = str_replace("/", "-", $data);	
	$acomparar = date('d/m', strtotime($data));
	
//	echooAdmin( $acomparar);	
	
	return in_array($acomparar, dominioFeriados::getColecao());
	
}

function getAnoHoje(){
	return date ( 'Y' );
}

function getAnoData($dataHtml){
	$dataSQL = getVarComoData($dataHtml);
	$dataSQL = str_replace("'", "", $dataSQL);
	$date = new DateTime($dataSQL);
	return $date->format("Y");
}

function getUltimoDiaMes($mes, $ano=null){
	if($ano == null){
		$ano = date("Y"); // Ano atual
	}
	$mes = complementarCharAEsquerda($mes, "0", 2);
	$ultimo_dia = date("t", mktime(0,0,0,$mes,'01',$ano));
	return $ultimo_dia;
}

function getDataMesHtml($dia, $mes, $ano=null){
	if($ano == null){
		$ano = date("Y"); // Ano atual
	}
	$dia = complementarCharAEsquerda($dia, "0", 2);
	$mes = complementarCharAEsquerda($mes, "0", 2);
	$date = "$dia/$mes/$ano";	
	return $date;
}

function getDataUltimoDiaMesHtml($mes, $ano=null){
	return getDataMesHtml(getUltimoDiaMes($mes, $ano), $mes, $ano);
}

function isDataHoraFimMaiorDhInicio($datainihtml, $datafimhtml, $ouIgual=false){
	//echo("isDataFimMaiorDataInicio");
	//varDumpAdmin("$datainihtml, $datafimhtml");
	$retorno = compararDataHora($datainihtml, $datafimhtml) == 1;
	if($ouIgual){
		$retorno = $retorno || compararDataHora($datainihtml, $datafimhtml) == 0;
	}
	return $retorno;
}

function isDataFimMaiorDataInicio($datainihtml, $datafimhtml, $ouIgual=false){
	//echo("isDataFimMaiorDataInicio");
	//varDumpAdmin("$datainihtml, $datafimhtml");
	$retorno = compararDatas($datainihtml, $datafimhtml) == 1;	
	if($ouIgual){
		$retorno = $retorno || compararDatas($datainihtml, $datafimhtml) == 0;
	}
	return $retorno;
}

function isDataRetroativa($datahtml , $datafimhtml=null){
	if($datafimhtml == null){
		$datafimhtml = getDataHoje();
	}
	
	//echo("isDataRetroativa");
	return isDataValidaNaoVazia($datahtml) && (compararDatas($datahtml, $datafimhtml) == 1);
}

function compararDataHora($dataHora1, $dataHora2) {
	// Cria objetos DateTime a partir das strings fornecidas
	$date1 = new DateTime($dataHora1);
	$date2 = new DateTime($dataHora2);
	// Comparando as duas datas	
	$retorno = 0;
	/** Compara as datas normalmente com operadores de comparacao < > = e !=*/
	if ($date1 > $date2) {
		$retorno = -1;
	} else if ($date1 < $date2) {
		$retorno = 1;
	}
	
	/*if ($date1 < $date2) {
		return "A primeira data/hora é anterior à segunda.";
	} elseif ($date1 > $date2) {
		return "A primeira data/hora é posterior à segunda.";
	} else {
		return "As datas/horas são iguais.";
	}*/
	
	return $retorno;
}

/**
 *  0 SE IGUAL
 *  1 SE INICIO MENOR QUE FIM
 *  -1 SE INICIO MAIOR QUE FIM
 * @param string $datainihtml
 * @param string $datafimhtml
 * @return number
 */
function compararDatas($datainihtml, $datafimhtml){
	//$timeZone = new DateTimeZone('UTC');
	
	/** Assumido que $dataEntrada e $dataSaida estao em formato dia/mes/ano */
	/*$data1 = DateTime::createFromFormat ('d/m/Y', $dataEntrada, $timeZone);
	$data2 = DateTime::createFromFormat ('d/m/Y', $dataSaida, $timeZone);*/
	
	$data1 = DateTime::createFromFormat ('d/m/Y', $datainihtml);
	$data2 = DateTime::createFromFormat ('d/m/Y', $datafimhtml);
	
	/** Testa se sao validas */
	if (!($data1 instanceof DateTime)) {
		throw new excecaoAtributoInvalido("Data1 de entrada invalida![$data1]");
	}
	
	//echooAdmin(" $datainihtml ");
	if (!($data2 instanceof DateTime)) {
		throw new excecaoAtributoInvalido("$datafimhtml $datainihtml Data2 invalida![$data2]");
	}
	
	$retorno = 0;	
	/** Compara as datas normalmente com operadores de comparacao < > = e !=*/
	if ($data1 > $data2) {
		$retorno = -1;
	} else if ($data1 < $data2) {
		$retorno = 1;
	}		
	
	return $retorno;
}

function getDataAnoDiferente($dtBasehtml, $ano, $semDia=false){
	//varDumpAdmin($retorno);
	$array = explode("/", $dtBasehtml);	
	if(!$semDia){
		$retorno = complementarZerosAEsquerda($array[0], 2) . "/";
	}
	$retorno .= complementarZerosAEsquerda($array[1],2) . "/"
					. $ano;
	return $retorno;
}

function getDataMesDiferente($dtBasehtml, $mes, $semDia=false){
	//varDumpAdmin($retorno);
	$array = explode("/", $dtBasehtml);
	if(!$semDia){
		$retorno = complementarZerosAEsquerda($array[0], 2) . "/";
	}
	$retorno .= complementarZerosAEsquerda($mes,2) . "/"
			. $array[2];
	return $retorno;
}

/**
 * Converte uma string de data para um objeto DateTime.
 *
 * @param string $dataString A string contendo a data (ex: '2025-05-23', '23/05/2025 10:30:00', 'May 23, 2025').
 * @param string|null $formato Espera o formato da string se for preciso para validação,
 * senão tentará adivinhar (strtotime-like).
 * @return DateTime|false Um objeto DateTime em caso de sucesso, ou false em caso de falha.
 */
function getStringComoData(string $dataString, ?string $formato = 'Y-m-d')
{
    if ($formato) {
        // Tenta criar o objeto DateTime a partir de um formato específico
        $dataObjeto = DateTime::createFromFormat($formato, $dataString);
    } else {
        // Tenta criar o objeto DateTime a partir de uma string que o PHP possa entender (similar a strtotime)
        $dataObjeto = new DateTime($dataString);
    }
    
    // Verifica se a criação foi bem-sucedida
    // createFromFormat retorna false em caso de falha
    // O construtor de DateTime lança uma Exception em caso de falha,
    // então precisamos capturá-la se o formato for null.
    if ($formato === null) {
        try {
            $dataObjeto = new DateTime($dataString);
        } catch (Exception $e) {
            return false; // Falha na conversão
        }
    } else {
        $dataObjeto = DateTime::createFromFormat($formato, $dataString);
    }
    
    // Para createFromFormat, é bom verificar o último erro para validação rigorosa
    // E também checar se o formato restante da string é vazio (sem caracteres extras)
    if ($dataObjeto !== false && ($formato === null || $dataObjeto->format($formato) === $dataString)) {
        return $dataObjeto;
    }
    
    return false; // Retorna false se a conversão falhar
}

function getStringComoDataDMYParaYMD(string $dataString): string|false
{
    // O formato de entrada esperado é 'd/m/Y'
    $formatoOriginal = 'd/m/Y';
    
    // Tenta criar um objeto DateTime a partir da string e do formato original
    $dataObjeto = DateTime::createFromFormat($formatoOriginal, $dataString);
    
    // Verifica se a criação do objeto foi bem-sucedida E se não houve erros ou warnings
    // durante o parsing (garantindo que a string foi completamente parseada)
    if ($dataObjeto instanceof DateTime) {
        $erros = DateTime::getLastErrors();
        // Se houver warnings ou erros, significa que a string não casou perfeitamente
        if ($erros['warning_count'] > 0 || $erros['error_count'] > 0) {
            return false; // Falha na validação ou parsing incompleto
        }
        
        // Se tudo estiver OK, formata para 'YYYY-MM-DD' e retorna
        return $dataObjeto->format('Y-m-d');
    }
    
    // Retorna false se o objeto DateTime não foi criado (string inválida, formato errado)
    return false;
}

/**
 * Converte um texto de mês por extenso para seu número correspondente.
 * Usado internamente pela função principal.
 *
 * @param string $mesExtenso O nome do mês por extenso (ex: "janeiro", "maio").
 * @return string|null O número do mês (ex: "01", "05") ou null se não for reconhecido.
 */
function mesExtensoParaNumero(string $mesExtenso): ?string
{
    $meses = [
            'janeiro'   => '01',
            'fevereiro' => '02',
            'março'     => '03',
            'marco'     => '03',
            'abril'     => '04',
            'maio'      => '05',
            'junho'     => '06',
            'julho'     => '07',
            'agosto'    => '08',
            'setembro'  => '09',
            'outubro'   => '10',
            'novembro'  => '11',
            'dezembro'  => '12',
    ];
    // Converte para minúsculas e remove acentos para garantir a correspondência
    $mesExtenso = strtolower(str_replace(
            ['á', 'à', 'ã', 'â', 'é', 'ê', 'í', 'ó', 'ô', 'õ', 'ú', 'ü', 'ç'],
            ['a', 'a', 'a', 'a', 'e', 'e', 'i', 'o', 'o', 'o', 'u', 'u', 'c'],
            $mesExtenso
            ));
    
    return $meses[$mesExtenso] ?? null;
}

/**
 * Reconhece datas no formato "31 de maio de 2025" em um texto
 * e as converte para o formato "DD/MM/AAAA".
 *
 * @param string $texto O texto onde buscar as datas.
 * @return array Um array contendo as datas encontradas e convertidas.
 * Retorna um array vazio se nenhuma data for encontrada.
 */
function converterDatasExtensoParaPadrao(string $texto): array
{
    $datasEncontradas = [];
    
    // MUDANÇAS CRÍTICAS:
    // 1. [\s\h\x{00A0}]+ : Isso captura espaço comum, tabulação horizontal (\h)
    //    e o espaço inquebrável do Unicode (\x{00A0}), que é o vilão de PDFs.
    // 2. \p{L}+ : Captura o mês independente de acentos.
    // 3. /ui : Mantém o suporte a Unicode.
    
    $padrao = '/(\d{1,2})[\s\h\x{00A0}]+de[\s\h\x{00A0}]+(\p{L}+)[\s\h\x{00A0}]+de[\s\h\x{00A0}]+(\d{4})/ui';
    
    if (preg_match_all($padrao, $texto, $matches, PREG_SET_ORDER)) {
        foreach ($matches as $match) {
            $diaOriginal = (int)$match[1];            
            $mesExtenso  = mb_strtolower($match[2], 'UTF-8'); // Normaliza para minúsculo
            $anoOriginal = (int)$match[3];
            
            $mesNumero = mesExtensoParaNumero($mesExtenso);
            //varDumpAdmin($mesExtenso);
            
            if ($mesNumero !== null) {
                // Criamos a data e validamos se ela existe (ex: evita 31 de abril)
                $dataString = sprintf('%04d-%02d-%02d', $anoOriginal, $mesNumero, $diaOriginal);
                $dt = DateTime::createFromFormat('Y-m-d', $dataString);
                
                if ($dt && $dt->format('Y-m-d') === $dataString) {
                    $datasEncontradas[] = $dt->format('d/m/Y');
                }
            }
        }
    }
    
    return $datasEncontradas;
}
/*function converterDatasExtensoParaPadrao(string $texto): array
{
    $datasEncontradas = [];
    
    // Expressão regular para encontrar o padrão "DIA de MES de ANO"
    // - \b: Limite de palavra para garantir que não pegue partes de outras palavras
    // - (\d{1,2}): Captura o dia (1 ou 2 dígitos)
    // - de: A palavra "de"
    // - ([a-zA-ZçÇãÃáÁéÉíÍóÓúÚ]{3,}): Captura o mês (3 ou mais letras, incluindo acentos)
    // - de: A palavra "de"
    // - (\d{4}): Captura o ano (exatamente 4 dígitos)
    // - i: Torna a busca case-insensitive (não diferencia maiúsculas de minúsculas)
    $padrao = '/\b(\d{1,2})\s+de\s+([a-zA-ZçÇãÃáÁéÉíÍóÓúÚ]{3,})\s+de\s+(\d{4})\b/i';
    
    // Encontra todas as ocorrências que correspondem ao padrão
    preg_match_all($padrao, $texto, $matches, PREG_SET_ORDER);
    
    foreach ($matches as $match) {
        $diaOriginal   = $match[1]; // Ex: "31"
        $mesExtenso    = $match[2]; // Ex: "maio"
        $anoOriginal   = $match[3]; // Ex: "2025"
        $dataCompletaExtenso = $match[0]; // Ex: "31 de maio de 2025"
        
        // Converte o nome do mês para número
        $mesNumero = mesExtensoParaNumero($mesExtenso);
        
        if ($mesNumero !== null) {
            // Tenta criar um objeto DateTime para validar a data
            // Usamos sprintf para garantir o formato DD-MM-AAAA
            $dataString = sprintf('%02d-%02d-%04d', $diaOriginal, (int)$mesNumero, $anoOriginal);
            
            try {
                $objetoData = DateTime::createFromFormat('d-m-Y', $dataString);
                
                // Verifica se a data é válida e se os componentes correspondem
                // (ex: previne "31 de fevereiro de 2024")
                if ($objetoData && $objetoData->format('d') == $diaOriginal && $objetoData->format('m') == $mesNumero && $objetoData->format('Y') == $anoOriginal) {
                    $datasEncontradas[] = $objetoData->format('d/m/Y');
                }
            } catch (Exception $e) {
                // Ignora datas que não puderam ser convertidas ou são inválidas
                // Você pode adicionar um log aqui se quiser registrar essas falhas
            }
        }
    }
    
    return $datasEncontradas;
}*/

/**
 * Converte uma string de data 'dd/mm/aaaa' para o formato 'aaaamm'.
 *
 * @param string $data_input A data no formato "dd/mm/aaaa" (ex: "23/03/2025").
 * @return string|null A data no formato "aaaamm" (ex: "202503"), ou null se o formato for inválido.
 */
function converterDataFormatoAaaamm(string $data_input): ?string {
    return converterDataFormato($data_input);
}

function converterDataFormato(string $data_input, $formato="Ym"): ?string {
    // 1. Cria um objeto DateTime a partir do formato específico 'd/m/Y'.
    // A função createFromFormat é crucial aqui.
    $data_obj = DateTime::createFromFormat('d/m/Y', $data_input);    
    // 2. Verifica se a data foi criada com sucesso (se o formato estava correto)
    if ($data_obj === false) {
        return null; // Retorna null se a data for inválida ou o formato estiver incorreto
    }
    // 3. Formata o objeto DateTime para a string desejada 'Ym'
    return $data_obj->format($formato);
}


// --- Exemplos de Uso ---
/*$texto1 = "A reunião está marcada para 31 de maio de 2025, mas podemos adiar para 10 de junho de 2025 se necessário. Lembre-se, o prazo final é 05 de agosto de 2024.";
$datas1 = converterDatasExtensoParaPadrao($texto1);
echo "Texto 1:\n";
echo "$texto1\n";
echo "Datas encontradas (Texto 1):\n";
print_r($datas1);
echo "\n---\n\n";

$texto2 = "Hoje é 01 de janeiro de 2023. O evento acontecerá em 15 de fevereiro de 2023, não em 30 de abril de 2023.";
$datas2 = converterDatasExtensoParaPadrao($texto2);
echo "Texto 2:\n";
echo "$texto2\n";
echo "Datas encontradas (Texto 2):\n";
print_r($datas2);
echo "\n---\n\n";

$texto3 = "Este texto não contém datas no formato específico.";
$datas3 = converterDatasExtensoParaPadrao($texto3);
echo "Texto 3:\n";
echo "$texto3\n";
echo "Datas encontradas (Texto 3):\n";
print_r($datas3);
echo "\n---\n\n";

$texto4 = "A entrega será 29 de fevereiro de 2024 (ano bissexto) ou 29 de fevereiro de 2023 (inválido).";
$datas4 = converterDatasExtensoParaPadrao($texto4);
echo "Texto 4:\n";
echo "$texto4\n";
echo "Datas encontradas (Texto 4):\n";
print_r($datas4);
echo "\n---\n\n";*/

