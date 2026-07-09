<?php
include_once caminho_wordpress . 'excel/Classes/PHPExcel.php';
include_once caminho_wordpress . 'excel/Classes/PHPExcel/Writer/Excel2007.php';
include_once caminho_wordpress . 'excel/Classes/PHPExcel/IOFactory.php';

include_once caminho_wordpress . 'Office/Classes/PHPWord.php';
include_once caminho_wordpress . 'Office/Classes/PHPWord/IOFactory.php';
include_once caminho_wordpress . 'Office/Classes/PHPWord/Template.php';
include_once caminho_wordpress . 'Office/Classes/PHPWord/Section.php';

include_once caminho_funcoes . '../vendor/autoload.php'; // Se você instalou via Composer
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Settings;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xls; 
// Importe o writer específico se desejar

//use PhpOffice\PhpWord\PhpWord; //usando a classe PhpWord
//use caminho_wordpress . "PhpOffice\PhpWord\IOFactory; //usando a classe IOFactory*/


function getArquivoSelecionado($idArquivo, $levantaExcecaoArquivoNaoSelecionado=true){
	$arquivo = $_FILES [$idArquivo];
	if(isUpLoadValido($idArquivo)){
		$arquivo = $_FILES [$idArquivo];
		//var_dump($arquivo);
	}else{
		//echo "arquivo nao selecionado:$nmPastaFinal";
		if($levantaExcecaoArquivoNaoSelecionado){
			throw new excecaoFalhaUpload("Aquivo importacao não selecionado.Verifique, inclusive, se o modo de transferência de dados do formulário permite UPLOAD de arquivos.");
		}
	}

	return $arquivo;
}

function lerArquivoTexto($file_endereco){
	$lines = file($file_endereco);
	
	// Loop through our array, show HTML source as HTML source; and line numbers too.
	foreach ($lines as $line_num => $line) {
		//echo "Line #<b>{$line_num}</b> : " . htmlspecialchars($line) . "<br />\n";
		echo "Line #<b>{$line_num}</b> : " . utf8_decode($line) . "<br />\n";
	}
	
}

/**
 * importar itens do evento de contrato
 * @param vocontratoevento $vocontratoevento
 * @param dbContratoEventoItem $dbContratoEventoItem
 * @param string $log
 * @return number
 */
function importarItensContrato($vocontratoevento, $dbContratoEventoItem, &$log) {
	/*error_reporting ( E_ALL );
	set_time_limit ( 0 );
	// libera memoria
	unset ( $objPHPExcel );
	unset ( $sheetData );*/
    
	$idArquivo = voContratoEventoItem::$ID_REQ_FILE_IMPORTACAO_ITEM;
	$arquivo = getArquivoSelecionado($idArquivo);
	$nmarquivoentrada = $arquivo[voDocumento::$ID_FILE_UPLOAD_TEMP];	
	
	//function getObjetoManipuladorPlanilha($nmarquivoentrada, $extensaoentrada = ".xlsx", $pastaimportacao = "//Importacao//lai"){	
	
	$arrayparam[]=$nmarquivoentrada;
	$arrayparam[3]=true;
	$arraymanipulador = getObjetoManipuladorPlanilhaArray($arrayparam);
	
	$objPHPExcel= $arraymanipulador[0];
	$sheetDataOriginal = $arraymanipulador[1];
	$sheetData = $arraymanipulador[2];

	$totalResultado = count ( $sheetData );
		// $totalResultado = 15;
		
		if ($totalResultado <= 0) {
			$log .= "Planilha vazia.<br>";
		} else {
			$log .= "A planilha tem " . $totalResultado . " linhas <br>";
			//$log .= "iMPORTANDO... <br><br>";

			//pega a primeira linha e verifica se se trata de título
			$linha = $sheetData [1];
			$titulo = $linha ["A"];
			if(strtoupper($titulo) != "LOTE"){
				throw new excecaoGenerica("Formato planilha inválido. Verifique se os itens foram incluídos com os respectivos TÍTULOS nas colunas.");
			}
							
			$vlGlobalFinal = 0;
			for($k = 2; $k <= $totalResultado; $k ++) {				
				$linha = $sheetData [$k];
				if (!isAtributoValido($linha ["A"])){
					$log .= "Item 'A' vazio...Encerrando ... <br><br>";
					break;
				}
				
				try {
					$voitem = $dbContratoEventoItem->incluirItemContratoImport($vocontratoevento, $linha, $k );
					//varDumpAdmin($voitem);
					//$voitem = new voContratoEventoItem();
					$vlItem = $voitem->vlItem;
					$vlGlobalFinal = $vlGlobalFinal + $vlItem;
						
				} catch ( excecaoFimImportacaoContrato $ex ) {
					// encerra a busca
					break;
				} catch ( Exception $e ) {
					$msgErro = $e->getMessage ();
					echoFlag($msgErro);
					$log .= $msgErro;
				}								
				//$log .= "linha registro" . $k . ",";				
			}
			
			// $objPHPExcel->disconnectCells();
			$objPHPExcel->disconnectWorksheets ();
			$objPHPExcel->garbageCollect ();
			
			// libera memoria
			unset ( $objPHPExcel );
			unset ( $sheetData );
		}
	
	//$log .= "FIM... <br><br>";
	
	return $vlGlobalFinal;
}

function importarItensContratoConsumo($vocontratoevento, $dbContratoConsumoItem, &$log) {
	if(!isUsuarioAdmin()){
		throw new excecaoGenerica("USUÁRIO SEM PERMISSÃO.");
	}
	
	$idArquivo = constantes::$ID_REQ_FILE_IMPORTACAO_ITEM;
	$arquivo = getArquivoSelecionado($idArquivo);
	$inputFileName = $arquivo[voDocumento::$ID_FILE_UPLOAD_TEMP];


	$objPHPExcel = IOFactory::load ( $inputFileName );
	$sheetData = $objPHPExcel->getActiveSheet ()->toArray ( null, true, true, true );

	$totalResultado = count ( $sheetData );
	// $totalResultado = 15;

	if ($totalResultado <= 0) {
		$log .= "Planilha vazia.<br>";
	} else {
		$log .= "A planilha tem " . $totalResultado . " linhas <br>";
		//$log .= "iMPORTANDO... <br><br>";

		//pega a primeira linha e verifica se se trata de título
		$linha = $sheetData [1];
		$titulo = $linha ["A"];
		if(strtoupper($titulo) != "LOTE"){
			throw new excecaoGenerica("Formato planilha inválido. Verifique se os itens foram incluídos com os respectivos TÍTULOS nas colunas.");
		}
			
		$vlGlobalFinal = 0;
		$colecaoOS = $dbContratoConsumoItem->consultarOSDAFJulio();
		//varDumpAdmin($colecaoOS);
		//throw new excecaoGenerica("CALMA");
		
		for($k = 2; $k <= $totalResultado; $k ++) {
			$linha = $sheetData [$k];
			if (!isAtributoValido($linha ["A"])){
				$log .= "Item 'A' vazio...Encerrando ... <br><br>";
				break;
			}

			try {
				$voitem = $dbContratoConsumoItem->incluirItemContratoConsumoImport($vocontratoevento, $linha, $k, $colecaoOS);

			} catch ( excecaoFimImportacaoContrato $ex ) {
				// encerra a busca
				break;
			} catch ( Exception $e ) {
				$msgErro = "<BR> ERRO INCLUSAO. LINHA $k <BR>";
				$msgErro .= $e->getMessage ();
				//echoFlag($msgErro);
				$log .= $msgErro;
			}
			//$log .= "linha registro" . $k . ",";
		}
			
		// $objPHPExcel->disconnectCells();
		$objPHPExcel->disconnectWorksheets ();
		$objPHPExcel->garbageCollect ();
			
		// libera memoria
		unset ( $objPHPExcel );
		unset ( $sheetData );
	}

	//$log .= "FIM... <br><br>";

}

function atualizarContratoEfisco() {	
	$pasta = caminho_documentos . "\Importacao\importar.xlsx";
	$inputFileName = $pasta;
		//$inputFileName = dbcontrato::getCaminhoArquivoPlanilha ( dominioTipoContrato::$CD_TIPO_CONTRATO );
	   $objPHPExcel = IOFactory::load ( $inputFileName );
		$objPHPExcel->setActiveSheetIndexByName ("Planilha1");
		$sheetData = $objPHPExcel->getActiveSheet ()->toArray ( null, true, true, true );

		echoo ( "IMPORTAÇÃO INICIADA." );
		echo 'Lendo planilha ', pathinfo ( $inputFileName, PATHINFO_BASENAME ), '<br />';
		echo '<hr />';

		$totalResultado = count ( $sheetData );
		// $totalResultado = 15;

		if ($totalResultado <= 0) {
			echoo ( "Planilha vazia." );
		} else {
			echo "A planilha tem " . $totalResultado . " linhas <br>";
			echo "iMPORTANDO... <br><br>";
				
			$dbprocesso = new dbContratoInfo();
			for($k = 2; $k <= $totalResultado; $k ++) {
				$linha = $sheetData [$k];
				$coluna = "E";
				if (!isAtributoValido($linha[$coluna])){
					echoo("Item '$coluna' vazio...linha $k...Encerrando ... <br><br>");
					break;
				}
				
				$contratoefisco = trim($linha ["C"]);
				$strcontrato = trim($linha ["F"]);
				
				try {
					$vocontratoinfo = new voContratoInfo();
					$vocontratoinfo->setCodigoContratoEfiscoValido($contratoefisco);
					if(!isAtributoValido($vocontratoinfo->cdContratoEfisco)){
						throw new excecaoGenerica("linha $k: Numero contrato efisco invalido: $contratoefisco .");
					}
					
					$vocontratoinfo->setChaveContratoInfoFromString($strcontrato);
					
					$sql = "UPDATE " . $vocontratoinfo::getNmTabela();
					$sql .= " SET " . voContratoInfo::$nmAtrCdContratoEfisco . " = " . $vocontratoinfo->cdContratoEfisco;						
					$sql .= "," . voContratoInfo::$nmAtrAnoContratoEfisco . " = " . $vocontratoinfo->anoContratoEfisco;
					$sql .= " WHERE " . $vocontratoinfo->getValoresWhereSQLChave(false);
					$sql .= " AND " . $vocontratoinfo::$nmAtrCdContratoEfisco . " IS NULL ";
					
					$dbprocesso->atualizarEntidade($sql);					
					echoo("Sucesso: " . $vocontratoinfo->getMensagemRetornoTelaSucesso() . "|Contrato Efisco '$contratoefisco' .");
						
				} catch ( excecaoFimImportacaoContrato $ex ) {
					// encerra a busca
					break;
				} catch ( Exception $e ) {
					$msgErro = $e->getMessage ();
					echoo($msgErro . "<br>" . "linha $k.<br>");
				}

				if (! $result) {
					if (dbcontrato::$FLAG_PRINTAR_LOG_IMPORTACAO) {
						imprimeLinha ( $linha );
					}
				}

				if (dbcontrato::$FLAG_PRINTAR_LOG_IMPORTACAO_NUM_LINHA) {
					echo "linha registro" . $k . ",";
				}
			}
				
			// $objPHPExcel->disconnectCells();
			$objPHPExcel->disconnectWorksheets ();
			$objPHPExcel->garbageCollect ();
				
			// libera memoria
			unset ( $objPHPExcel );
			unset ( $sheetData );
			$dbprocesso->finalizar ();
		}
	echo "FIM... <br><br>";
}

function exportarDadosContratoSCI() {
	$pasta = caminho_documentos . "\Importacao\gerar.dados.contrato.xlsx";
	$inputFileName = $pasta;	

	//$inputFileName = dbcontrato::getCaminhoArquivoPlanilha ( dominioTipoContrato::$CD_TIPO_CONTRATO );
	$objPHPExcel = IOFactory::load ( $inputFileName );
	//$objPHPExcel->setActiveSheetIndexByName ( dbcontrato::getNomePlanilhaAtiva ( dominioTipoContrato::$CD_TIPO_CONTRATO ) );
	$sheetData = $objPHPExcel->getActiveSheet ()->toArray ( null, true, true, true );

	echoo ( "EXPORTACAO DADOS CONTRATO SCI INICIADA." );
	echo 'Lendo planilha ', pathinfo ( $inputFileName, PATHINFO_BASENAME ), '<br />';
	echo '<hr />';

	$totalResultado = count ( $sheetData );
	// $totalResultado = 15;

	if ($totalResultado <= 0) {
		echoo ( "Planilha vazia." );
	} else {
		echo "A planilha tem " . $totalResultado . " linhas <br>";
		echo "iMPORTANDO... <br><br>";
		
		$html = "<TABLE cellpadding='1' cellspacing='1' border=1>
             			<TBODY>";
		
		for($k = 1; $k <= $totalResultado; $k ++) {
			$linha = $sheetData [$k];
			if (!isAtributoValido($linha ["A"])){
				echo "Item 'A' vazio...Encerrando ... <br><br>";
				break;
			}
			$codigo = $linha ["A"];			
			$vocontrato = new vocontrato();
			$vocontrato = vocontrato::getVOContratoChaveCodigoGenerico($codigo);
						
			$filtro = new filtroConsultarContratoConsolidacao ( false );
			$vo = new voContratoInfo();
			$dbprocesso = new dbContratoInfo();
			$filtro->setCdHistorico("N", $vo);
			$filtro->faseDemanda = array(dominioFaseDemanda::$CD_ASSINADO . CAMPO_SEPARADOR . "S");
			/*$filtro->isValidarConsulta = false;
			$filtro->setaFiltroConsultaSemLimiteRegistro ();
			if($inTemDemandaProrrogEmTratamento != null){
				$filtro->inTemDemandaProrrogacao = $inTemDemandaProrrogEmTratamento;
			}*/
			
			$nmTabelaContratoInfo = voContratoInfo::getNmTabela();
			$filtro->cdAtrOrdenacao =			
			"$nmTabelaContratoInfo." . voContratoInfo::$nmAtrAnoContrato
			. "," . "$nmTabelaContratoInfo." . voContratoInfo::$nmAtrTipoContrato
			. "," . "$nmTabelaContratoInfo." . voContratoInfo::$nmAtrCdContrato;
			
			$iscontratoordinario = isContratoValido($vocontrato);
			if($iscontratoordinario){
				$filtro->cdContrato = $vocontrato->cdContrato;
				$filtro->anoContrato = $vocontrato->anoContrato;
				$filtro->tipoContrato = $vocontrato->tipo;
			}else{
				$filtro->contratoEfisco = $codigo;
			}
			
			/*
			Data da Celebração	
			Término da Vigência da Última Prorrogação	
			Valor Contratual Anual Inicial	
			Valor Contratual Anual Atualizado	
			Índice(s) de Reajuste Utilizado(s)
			Terá reajuste contratual em 2023?*/
			
			/**
			 * se o contrato acabar antes de completar o período de reajuste.  aí não vai ter. se for depois aí tem. o máximo que a gente pode prever
			 */
			
			try {
				$indiceReajuste = $serareajustado = $vlatual = $vlinicial = $dtfim = $dtAssinatura = $codigoContrato = getTextoHTMLDestacado("NAO REGISTRADO");
				//$html .= "</br>antes consulta";
				$colecao = $dbprocesso->consultarTelaConsultaConsolidacao($filtro);
				//$html .= "<br>depois consulta";
				if(!isColecaoVazia($colecao)){
					if(sizeof($colecao) > 1){
						$codigoContrato = "VERIFICAR";
					}else{
						$registro = $colecao[0];
						$vocontratotemp = vocontrato::getVODeRegistroBanco($registro);
						$codigoContrato = $vocontratotemp->getCodigoContratoFormatado(false,true);
						//$vocontratotemp = new vocontrato();
						$dtAssinatura = $vocontratotemp->dtAssinatura;
						$dtfim = $vocontratotemp->dtVigenciaFinal;
						$vlinicial = $registro[filtroConsultarContratoConsolidacao::$NmColVlMensalMater];
						$vlatual = $vocontratotemp->vlMensalSQL;
						
						if(isAtributoValido($vlinicial)){
							$vlinicial = $vlinicial * 12;
						}						
						if(isAtributoValido($vlatual)){
							$vlatual = $vlatual * 12;
						}
						
						$vlinicial = getMoeda($vlinicial);						
						$vlatual = getMoeda($vlatual);
						
						$arrayData = explode("/", $dtAssinatura);
						$dia = $arrayData[0];
						$mes = $arrayData[1];
						$dtAssinaturaReferenciaReajuste = "$dia/$mes/2022"; 
						$dtLimiteReajuste = "$dia/$mes/2023";
						
						$serareajustado = "Não";
						$ismaiorigual = isDataFimMaiorDataInicio($dtLimiteReajuste, $dtfim, true);
						//contratos assinados em 2023 presumem-se nao reajustados em 2023, SALVO convencao coletiva
						if($ismaiorigual && getAnoData($dtAssinatura) < 2023){
							$serareajustado = "Sim";
						}
						
						$indiceReajuste = $registro[voContratoInfo::$nmAtrIndiceReajuste];
						$indiceReajuste = dominioIndiceReajuste::getDescricao($indiceReajuste);
						//$serareajustado .= "($dtfim - $dtLimiteReajuste) = $numDias";
						//varDumpAdmin($vocontratotemp);
					}
				}
				
				$arraylinha = array($codigo, $codigoContrato, $dtAssinatura, $dtfim, $vlinicial, $vlatual, $indiceReajuste, $serareajustado);
				$html .= getLinhaHTML($arraylinha);
												
			} catch ( excecaoFimImportacaoContrato $ex ) {
				// encerra a busca
				break;
			} catch ( Exception $e ) {
				$msgErro = $e->getMessage ();
				//echo $msgErro;
				$arraylinha = array($codigo, $msgErro,"", "", "", "", "", "");
				$html .= $k . getLinhaHTML($arraylinha);								
			}

			echo "linha registro" . $k . ",";
		}
		
		$html .= "</TBODY>
						</TABLE>"
				;		
			
		// $objPHPExcel->disconnectCells();
		$objPHPExcel->disconnectWorksheets ();
		$objPHPExcel->garbageCollect ();			
	}

	echo "FIM... <br><br>";
	return $html;
}

function getPastaExportacao($completo=true, $isapostilamento=false, $isEnvioJSON=false){
	$local = "lai";
	if($isapostilamento){
		$local = "apost";
	}elseif($isEnvioJSON){
	    $local = "PNCP";
	}
	$pastafinal = "//Exportacao//$local";
	$retorno = caminho_documentos . $pastafinal;
	if(!$completo){
		$retorno = $pastafinal;
	}	
	return $retorno;
	
}

function salvarArquivoPlanilha($array){
	$objPHPExcel=$array[0];
	$nmarquivoentrada=$array[1];
	$msgcomplementar=$array[2];
	$extensaosaida=$array[3];
	$pastaSaida=$array[4];	
	$indicadorABRIR_SALVAR=getAtributoComoBooleano($array[5],true);
	
	if(!isAtributoValido($pastaSaida)){
		$pastaSaida = getPastaExportacao();
	}	
		
	//$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
	$tipoplanilha = 'Xls';
	/*if(strtoupper($extensaosaida) == "XLSX"){
		$tipoplanilha = 'Xlsx';
	}*/
	$objWriter = IOFactory::createWriter($objPHPExcel, $tipoplanilha);
	$extensaosaida = ".".strtolower($tipoplanilha);
	
	$sufixohora = getDataHoraAtual();
	$sufixohora = str_replace("/", "", $sufixohora);
	$sufixohora = str_replace(":", "", $sufixohora);
	$sufixohora = "_".str_replace(" ", "_", $sufixohora);
	
	$nmarquivoentrada = $nmarquivoentrada . "_";
	$conector = "";
	
	if($indicadorABRIR_SALVAR){
		$datahtml = getDataHoje();
		$descComplementar = "ABRIR_SALVAR_E_REMOVER_TRECHO";
		$descComplementar .= "_" . complementarZerosAEsquerda(getAnoData($datahtml)) . "." . complementarZerosAEsquerda(getMesDataHTML($datahtml),2) . $conector;
		
		//limpa os textos a seguir
		//$nmarquivoentrada = "";
		//$sufixohora = "";
		//$conector = "_";
	}
	
	$nmArquivoSaida = $descComplementar . $conector . $sufixohora . $msgcomplementar . $nmarquivoentrada . $extensaosaida;
	$objWriter->save($pastaSaida . "//$nmArquivoSaida");
	
	// $objPHPExcel->disconnectCells();
	$objPHPExcel->disconnectWorksheets ();
	$objPHPExcel->garbageCollect ();	
}

function getObjetoManipuladorPlanilha($nmarquivoentrada, $extensaoentrada = ".xlsx", $pastaimportacao = "//Importacao//lai"){
    return getObjetoManipuladorPlanilhaArray(array($nmarquivoentrada, $extensaoentrada, $pastaimportacao));
}

function getObjetoManipuladorPlanilhaArray($pArray){
    $nmarquivoentrada=$pArray[0];
    $extensaoentrada =$pArray[1];
    $pastaimportacao=$pArray[2];
    $isArquivoUpload = getAtributoComoBooleano($pArray[3]);
    
    if(!isAtributoValido($extensaoentrada)){
        $extensaoentrada = ".xlsx";
    }

    if(!isAtributoValido($pastaimportacao)){
        $pastaimportacao = "//Importacao//lai";
    }
            
	$locale = 'pt_br';
	$validLocale = \PhpOffice\PhpSpreadsheet\Settings::setLocale($locale);
	if (!$validLocale) {
		echo 'Unable to set locale to '.$locale." - reverting to en_us<br />\n";
	}	
		
	$inputFileName = $nmarquivoentrada;
	if(!$isArquivoUpload){
	    //so coloca extensao se for arquivo de importacao modelo
	    $nmarquivo = $nmarquivoentrada . $extensaoentrada;
    	$pasta = caminho_documentos . $pastaimportacao;
    	$inputFileName = "$pasta//$nmarquivo";
	}

	// Carrega o arquivo da planilha
    $spreadsheet = IOFactory::load($inputFileName);
    // Obtém a planilha ativa (a primeira por padrão)
    $sheetDataOriginal = $spreadsheet->getActiveSheet();
	$sheetData = $sheetDataOriginal->toArray ( null, true, true, true );
	
	return array($spreadsheet, $sheetDataOriginal, $sheetData);
}

/**
 * funcao atualizada para usar o PhpOffice\PhpSpreadsheet
 * Enter description here ...
 * @param string $filtro
 * @param string $colecaoPlanilha
 */
function gerarPlanilhaContratosLAI($filtro, $colecaoPlanilha) {
   //throw new excecaoGenerica("CAAAAAAAAAAALMA: alterar o nome dos arquivos gerados conforme pedido do controle interno 'AAAA.MM' exemplo '2025.01'.");
	try{
		
	//$filtro = new filtroManterContrato();
	$cdTipo = $filtro->tipo;
	//$isconvenio = $filtro->tipoContrato == dominioTipoContrato::$CD_TIPO_CONVENIO;
	$isconvenio = $cdTipo == dominioTipoContrato::$CD_TIPO_CONVENIO || (is_array($cdTipo) && in_array(dominioTipoContrato::$CD_TIPO_CONVENIO, $cdTipo));
	$iscontrato = !$isconvenio;

	$nmarquivoentrada = vocontrato::$NM_PLANILHA_EXPORTACAO_CONTRATOS_LAI;
	if(!$iscontrato){
		$nmarquivoentrada = vocontrato::$NM_PLANILHA_EXPORTACAO_CONVENIOS_LAI;
	}else{
		//gera a planilha de gestor e fiscal primeiro
		gerarPlanilhaContratosGestorFiscal($filtro, $colecaoPlanilha);
	}

	$arraymanipulador = getObjetoManipuladorPlanilha($nmarquivoentrada);
	
	$objPHPExcel= $arraymanipulador[0];
    $sheetDataOriginal = $arraymanipulador[1];
	$sheetData = $arraymanipulador[2];	
	
	echoo ( "EXPORTACAO DADOS CONTRATO-CONTROLE INTERNO SEFAZ INICIADA." );
	echo 'Lendo planilha ', pathinfo ( $nmarquivoentrada, PATHINFO_BASENAME ), '<br />';
	echo '<hr />';

	$indiceinicio = 6;
	$totalResultado = count ( $sheetData );
	// $totalResultado = 15;

	$nmOrgao = "SEFAZ";
	//atualiza O ORGAO E a data da exportacao
	$sheetDataOriginal->setCellValue('B2', converterFormatoString("NOME DA ENTIDADE/ÓRGÃO - $nmOrgao [1]"));
	$sheetDataOriginal->setCellValue('A4', "ATUALIZADO EM ".getDataHoje()." [2]");

	$consulta = $colecaoPlanilha;

	if(isColecaoVazia($consulta)){
		$msgcomplementar = "_VAZIO";
		$sheetDataOriginal->setCellValueByColumnAndRow(0, $indiceinicio, "SEM REGISTROS");
	}

	if(isColecaoVazia($consulta)){
		echo "SEM REGISTROS A EXIBIR <br>";
	}else{
		echo "A planilha tem " . $totalResultado . " linhas <br>";
		echo "GERANDO... <br><br>";


		for($k = 1; $k <= $totalResultado || $k <= 20; $k ++) {
			$linha = $sheetData [$k];
			$valor = $linha["A"];
			$isvalorLegenda = existeStr1NaStr2("LEGENDA", $valor);

			//determina a linha das legendas
			if($isvalorLegenda){
				$indiceLegenda = $k;
				break;
			}
		}

		$indicelinhanaoformatada = $indiceLegenda-1;
		$indiceatual = $indiceinicio;
		$jaTemNovaLinha = false;

		echoo("inicio da gravacao é na linha $indiceatual");
			
		//incluir os dados
		$numOrdemContrato = 1;
		foreach ($consulta as $registro){
			$isNAOInserirLinha = $indiceatual < $indicelinhanaoformatada && !$jaTemNovaLinha;
			$linhaAGravar = $indiceatual;
			//inscreve na propria linha
			if(!$isNAOInserirLinha){
				$linhaAGravar = $indicelinhanaoformatada;
				$jaTemNovaLinha = true;
				$sheetDataOriginal->insertNewRowBefore($indicelinhanaoformatada, 1);
				$msg = " incluindo e ";
				$indicelinhanaoformatada++;
			}

			echoo("$msg gravando linha $linhaAGravar");
			setConteudoCelulaRegistroLAI($sheetDataOriginal, $registro, $linhaAGravar, $numOrdemContrato, $iscontrato);

			$numOrdemContrato++;
			$indiceatual++;
		}
	}
	
	$array = array($objPHPExcel, $nmarquivoentrada, $msgcomplementar, $extensaosaida);
	salvarArquivoPlanilha($array);	

	// $objPHPExcel->disconnectCells();
	$objPHPExcel->disconnectWorksheets ();
	$objPHPExcel->garbageCollect ();

	} catch (\PhpOffice\PhpSpreadsheet\Reader\Exception $e) {
    	die('Erro ao ler o arquivo: ' . $e->getMessage());
	}

	echo "<br>FIM... <br><br>";
}

function gerarPlanilhaContratosGestorFiscal($filtro, $colecaoPlanilha) {
	//$filtro = new filtroManterContrato();
	$cdTipo = $filtro->tipo;
	//$isconvenio = $filtro->tipoContrato == dominioTipoContrato::$CD_TIPO_CONVENIO;
	$isconvenio = $cdTipo == dominioTipoContrato::$CD_TIPO_CONVENIO || (is_array($cdTipo) && in_array(dominioTipoContrato::$CD_TIPO_CONVENIO, $cdTipo));
	$iscontrato = !$isconvenio;
	
	if($iscontrato){
		$nmarquivoentrada = vocontrato::$NM_PLANILHA_EXPORTACAO_CONTRATOS_GESTOR_FISCAL;		
		$arraymanipulador = getObjetoManipuladorPlanilha($nmarquivoentrada);
		
		$objPHPExcel= $arraymanipulador[0];
		$sheetDataOriginal = $arraymanipulador[1];
		$sheetData = $arraymanipulador[2];		
	
		echoo ( "EXPORTACAO DADOS GESTOR FISCAL CONTRATO-CONTROLE INTERNO SEFAZ INICIADA." );
		echo 'Lendo planilha ', pathinfo ( $inputFileName, PATHINFO_BASENAME ), '<br />';
		echo '<hr />';
	
		$indiceinicio = 6;
		$totalResultado = count ( $sheetData );
		// $totalResultado = 15;
	
		$nmOrgao = "SEFAZ";
		//atualiza O ORGAO E a data da exportacao
		$sheetDataOriginal->setCellValue('B2', converterFormatoString("NOME DA ENTIDADE/ÓRGÃO - $nmOrgao"));
		$sheetDataOriginal->setCellValue('A4', "ATUALIZADO EM ".getDataHoje());
	
		$consulta = $colecaoPlanilha;
	
		if(isColecaoVazia($consulta)){
			$msgcomplementar = "_VAZIO";
			//$sheetDataOriginal->setCellValue("A$indiceinicio", "SEM REGISTROS");
			$sheetDataOriginal->setCellValueByColumnAndRow(0, $indiceinicio, "SEM REGISTROS");
		}
	
		if(isColecaoVazia($consulta)){
			echo "SEM REGISTROS A EXIBIR <br>";
		}else{
			echo "A planilha tem " . $totalResultado . " linhas <br>";
			echo "GERANDO... <br><br>";	
			
			$indiceatual = $indiceinicio;	
			echoo("inicio da gravacao é na linha $indiceatual");				
			//incluir os dados
			$numOrdemContrato = 1;
			foreach ($consulta as $registro){
				$linhaValida = isAtributoValido($registro[filtroManterContrato::$NmColNmFiscal]) && isAtributoValido($registro[filtroManterContrato::$NmColNmGestor]);
				if($linhaValida){
					echoo("$msg gravando linha $linhaAGravar");
					//ASDAW AS
					setConteudoCelulaRegistroLAIGestorFiscal($sheetDataOriginal, $registro, $indiceatual, $numOrdemContrato);	
					$numOrdemContrato++;
					$indiceatual++;
				}
			}
		}
	
		$array = array($objPHPExcel, $nmarquivoentrada, $msgcomplementar, $extensaosaida, $pastaSaida);
		salvarArquivoPlanilha($array);
		
		/*$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
		$sufixohora = getDataHoraAtual();
		$sufixohora = str_replace("/", "", $sufixohora);
		$sufixohora = str_replace(":", "", $sufixohora);
		$sufixohora = str_replace(" ", "_", $sufixohora);
	
		$nmArquivoSaida = $nmarquivoentrada . $sufixohora . $msgcomplementar . $extensaosaida;
		$objWriter->save($pastaSaida . "//$nmArquivoSaida");*/
	
		// $objPHPExcel->disconnectCells();
		$objPHPExcel->disconnectWorksheets ();
		$objPHPExcel->garbageCollect ();
	
		echo "<br>FIM PLANILHA GESTOR FISCAL... <br><br>";
	}
}

 function gerarPlanilhaExportacaoApostilamentoRobo($filtro, $colecaoPlanilha) {
	try{
	$nmarquivo = $nmarquivoentrada = vocontrato::$NM_PLANILHA_EXPORTACAO_ROBO_APOST;		
	$pastaimportacao = caminho_documentos . "//Exportacao//modelos";
	$inputFileName = "$pastaimportacao//$nmarquivo";
	 
	$pastaSaida = getPastaExportacao(true, true);
	 	
	$arraymanipulador = getObjetoManipuladorPlanilha($nmarquivoentrada, ".xlsx", "//Exportacao//modelos"); 
	
	$objPHPExcel= $arraymanipulador[0];
	$sheetDataOriginal = $arraymanipulador[1];
	$sheetData = $arraymanipulador[2];
	
	echoo ( "EXPORTACAO DADOS APOSTILAMENTO ROBÔ INICIADA." );
	echo 'Lendo planilha ', pathinfo ( $inputFileName, PATHINFO_BASENAME ), '<br />';
	echo '<hr />';

	$indiceinicio = 2;
	$totalResultado = count ( $sheetData );
	// $totalResultado = 15;
	
	$consulta = $colecaoPlanilha;
	
	if(isColecaoVazia($consulta)){
		$msgcomplementar = "_VAZIO"; 
		$sheetDataOriginal->setCellValue("A$indiceinicio", "SEM REGISTROS");
	}

	if(isColecaoVazia($consulta)){
		echo "SEM REGISTROS A EXIBIR <br>";
	}else{
		echo "A planilha tem " . $totalResultado . " linhas <br>";
		echo "GERANDO... <br><br>";
				
		$indicelinhanaoformatada = 2;
		$indiceatual = $indiceinicio;
		$jaTemNovaLinha = false;
		
		echoo("inicio da gravacao é na linha $indiceatual");		 
		 
		 //incluir os dados
		 $numOrdemContrato = 1;
		 foreach ($consulta as $registro){
		 	$isNAOInserirLinha = false;
		 	$linhaAGravar = $indiceatual;
		 	
		 	//echoo("$msg gravando linha $linhaAGravar");		 	
		 	$incluiuplanilha = setConteudoCelulaApostilamentoRobo($sheetDataOriginal, $registro, $linhaAGravar); 
		 	
		 	if($incluiuplanilha){
			 	$numOrdemContrato++;
			 	$indiceatual++;
		 	}
		 }
	}		
	
	$array = array($objPHPExcel, $nmarquivoentrada, $msgcomplementar, null, $pastaSaida, false);
	salvarArquivoPlanilha($array);	

	// $objPHPExcel->disconnectCells();
	$objPHPExcel->disconnectWorksheets ();
	$objPHPExcel->garbageCollect ();

	} catch (\PhpOffice\PhpSpreadsheet\Reader\Exception $e) {
    	die('Erro ao ler o arquivo: ' . $e->getMessage());
	}


	echo "<br>FIM... <br><br>";	
}

function getStringFormatoPlanilha($str){
	return  converterFormatoString($str);
}

function converterFormatoString($str){
	//retira antes
	/*$str = str_replace("\xC2\xAD", "", $str); // "\xC2\xAD" é o traco naoseparavel do word a representação UTF-8 do caractere
	$str = utf8_encode($str);
	//retira depois pra garantir
	$str = str_replace("\xC2\xAD", "", $str); // "\xC2\xAD" é o traco naoseparavel do word a representação UTF-8 do caractere*/
	return  $str;
}

function formatarEmpenhosPlanilha($empenhos){
	$string = "NAO.INFORMADO;";
	$empenhos = str_replace($string, "", $empenhos);
	//remove sem ponto e virgula agora
	$string = "NAO.INFORMADO";
	$empenhos = str_replace($string, "", $empenhos);
	
	$string = constantes::$DS_OPCAO_NENHUM . ";";
	$empenhos = str_replace($string, "", $empenhos);
	//remove sem ponto e virgula agora
	$string = constantes::$DS_OPCAO_NENHUM;
	$empenhos = str_replace($string, "", $empenhos);
	
	$empenhos = str_replace("-;", "", $empenhos);
	$empenhos = str_replace("-", "", $empenhos);	
	
	return $empenhos;
}

function setaValorPlanilha(&$planilha, $numcoluna, $numlinha, $conteudo){
	$planilha->setCellValue([$numcoluna, $numlinha], $conteudo);
}

function setConteudoCelulaRegistroLAI($planilha, $registro, $numlinha, $sq,$iscontrato=true){

	/*Nº DE ORDEM [3]
	 CONTRATADA [4]
	 CNPJ DA CONTRATADA [5]
	 OBJETO [6]
	 Nº PROCESSO LICITATÓRIO [7]
	 Nº NOTA DE EMPENHO [8]
	 MODALIDADE DE LICITAÇÃO / PROCEDIMENTO DE COMPRA DIRETA [9]
	 Nº DO CONTRATO [10]
	 ANO DO CONTRATO [11]
	 INÍCIO DA VIGÊNCIA [12]
	 ADITIVO DE PRAZO [13]
	 FIM DA VIGÊNCIA [14]
	 Nº DO APOSTILAMENTO [15]
	 ADITIVO DE VALOR [16]
	 VALOR MENSAL [17]
	 VALOR TOTAL DO CONTRATO
	 [18]
	 VALOR EXECUTADO [19]
	 SITUAÇÃO [20]*/

	$dtInicioVigencia = $registro[filtroManterContrato::$NmColDtVigenciaInicialMATER];
	$dtFimVigencia = $registro[vocontrato::$nmAtrDtVigenciaFinalContrato];
	$dsExecucao = getSituacaoTermoPlanilhaPortalTransparencia($dtFimVigencia);
	$dtInicioVigenciaHtml = getData($dtInicioVigencia);
	$dtFimVigenciaHtml = getData($dtFimVigencia);
	$dsCampoObjeto = filtroManterContrato::$NmColObjetoMATER;

	if($iscontrato){
	    $empenhos = $registro[filtroManterContrato::$NmColNumEmpenhosConcatenado];
	    $empenhos = formatarEmpenhosPlanilha($empenhos);
	    				
	    $numcoluna=0;
	    setaValorPlanilha($planilha, ++$numcoluna, $numlinha, $sq);
	    setaValorPlanilha($planilha, ++$numcoluna, $numlinha, $registro[vopessoa::$nmAtrNome]);
	    setaValorPlanilha($planilha, ++$numcoluna, $numlinha, $registro[vopessoa::$nmAtrDoc]);
	    setaValorPlanilha($planilha, ++$numcoluna, $numlinha, $registro[$dsCampoObjeto]);
	    setaValorPlanilha($planilha, ++$numcoluna, $numlinha, removerNaoNumericosPermitindoLetras($registro[vocontrato::$nmAtrProcessoLicContrato]));
	    setaValorPlanilha($planilha, ++$numcoluna, $numlinha, $empenhos);
	    setaValorPlanilha($planilha, ++$numcoluna, $numlinha, getDescricaoModalidadePL($registro[voProcLicitatorio::$nmAtrCdModalidade],$registro[vocontrato::$nmAtrTipoContrato]));
	    setaValorPlanilha($planilha, ++$numcoluna, $numlinha, getNumeroFormatado3Digitos($registro[vocontrato::$nmAtrCdContrato]));
	    setaValorPlanilha($planilha, ++$numcoluna, $numlinha, $registro[vocontrato::$nmAtrAnoContrato]);
	    setaValorPlanilha($planilha, ++$numcoluna, $numlinha, $dtInicioVigenciaHtml);
	    setaValorPlanilha($planilha, ++$numcoluna, $numlinha, $registro[filtroManterContrato::$NmColNumTAPrazo]);
	    setaValorPlanilha($planilha, ++$numcoluna, $numlinha, $dtFimVigenciaHtml);
	    setaValorPlanilha($planilha, ++$numcoluna, $numlinha, $registro[filtroManterContrato::$NmColNumApostilamentos]);
	    setaValorPlanilha($planilha, ++$numcoluna, $numlinha, $registro[filtroManterContrato::$NmColNumTAValor]);
	    setaValorPlanilha($planilha, ++$numcoluna, $numlinha, $registro[vocontrato::$nmAtrVlMensalContrato]);
	    setaValorPlanilha($planilha, ++$numcoluna, $numlinha, "-");
	    setaValorPlanilha($planilha, ++$numcoluna, $numlinha, $registro[constantes::$CD_OPCAO_NENHUM]);
	    setaValorPlanilha($planilha, ++$numcoluna, $numlinha, $registro[filtroManterContrato::$NmColNmFiscal]);
	    setaValorPlanilha($planilha, ++$numcoluna, $numlinha, $dsExecucao);	       
	    
	    /*$planilha->setCellValue([1, $numlinha], $sq);		
		$planilha->setCellValueByColumnAndRow(1, $numlinha, converterFormatoString($registro[vopessoa::$nmAtrNome])); 
		$planilha->setCellValueByColumnAndRow(2, $numlinha, $registro[vopessoa::$nmAtrDoc]);
		$planilha->setCellValueByColumnAndRow(3, $numlinha, converterFormatoString($registro[$dsCampoObjeto]));
		$planilha->setCellValueByColumnAndRow(4, $numlinha, removerNaoNumericosPermitindoLetras($registro[vocontrato::$nmAtrProcessoLicContrato]));
		$planilha->setCellValueByColumnAndRow(5, $numlinha, $empenhos);
		$planilha->setCellValueByColumnAndRow(6, $numlinha,
				converterFormatoString(getDescricaoModalidadePL($registro[voProcLicitatorio::$nmAtrCdModalidade],$registro[vocontrato::$nmAtrTipoContrato])));
		$planilha->setCellValueByColumnAndRow(7, $numlinha, dominioTipoContrato::getDescricao($registro[vocontrato::$nmAtrTipoContrato])
				. "." . getNumeroFormatado3Digitos($registro[vocontrato::$nmAtrCdContrato]));
		$planilha->setCellValueByColumnAndRow(8, $numlinha, $registro[vocontrato::$nmAtrAnoContrato]);
		$planilha->setCellValueByColumnAndRow(9, $numlinha, $dtInicioVigenciaHtml);
		$planilha->setCellValueByColumnAndRow(10, $numlinha, $registro[filtroManterContrato::$NmColNumTAPrazo]);
		$planilha->setCellValueByColumnAndRow(11, $numlinha, $dtFimVigenciaHtml);
		$planilha->setCellValueByColumnAndRow(12, $numlinha, $registro[filtroManterContrato::$NmColNumApostilamentos]);
		$planilha->setCellValueByColumnAndRow(13, $numlinha, $registro[filtroManterContrato::$NmColNumTAValor]);
		$planilha->setCellValueByColumnAndRow(14, $numlinha, $registro[vocontrato::$nmAtrVlMensalContrato]);
		$planilha->setCellValueByColumnAndRow(15, $numlinha, "-");
		$planilha->setCellValueByColumnAndRow(16, $numlinha, $registro[constantes::$DS_OPCAO_NENHUM]);
		$planilha->setCellValueByColumnAndRow(17, $numlinha, converterFormatoString($registro[filtroManterContrato::$NmColNmFiscal]));
		$planilha->setCellValueByColumnAndRow(18, $numlinha, converterFormatoString($dsExecucao));*/
		
	}else{
		/**
		 Nº DO ACORDO [3]
		 ANO DO ACORDO [4]
		 TERMO ADITIVO [5]
		 TIPO DO TERMO ADITIVO [6]
		 PARTÍCIPE ESTADUAL [7]
		 "CNPJ DOPARTÍCIPE ESTADUAL [8]"
		 OUTROS PARTÍCIPES [9]
		 CNPJ DOS OUTROS PARTÍCIPES [10]
		 INÍCIO DA VIGÊNCIA [11]
		 FIM DA VIGÊNCIA [12]
		 OBJETO [13]
		 SITUAÇÃO DO CONVÊNIO [14]
		 */
		$numcoluna = 0;
		setaValorPlanilha($planilha, ++$numcoluna, $numlinha, dominioTipoContrato::getDescricao($registro[vocontrato::$nmAtrTipoContrato])
				. "." . getNumeroFormatado3Digitos($registro[vocontrato::$nmAtrCdContrato]));		
		setaValorPlanilha($planilha, ++$numcoluna, $numlinha, $registro[vocontrato::$nmAtrAnoContrato]);				
		setaValorPlanilha($planilha, ++$numcoluna, $numlinha, $registro[vocontrato::$nmAtrSqEspecieContrato] . "." . getDescricaoEspecieContrato($registro[vocontrato::$nmAtrCdEspecieContrato]));		
		setaValorPlanilha($planilha, ++$numcoluna,$numlinha, $registro[constantes::$DS_OPCAO_NENHUM]);
		setaValorPlanilha($planilha, ++$numcoluna,$numlinha, converterFormatoString($registro[vopessoa::$nmAtrNome]));
		setaValorPlanilha($planilha, ++$numcoluna,$numlinha, $registro[vopessoa::$nmAtrDoc]);
		setaValorPlanilha($planilha, ++$numcoluna,$numlinha, $registro[constantes::$DS_OPCAO_NENHUM]);
		setaValorPlanilha($planilha, ++$numcoluna,$numlinha, $registro[constantes::$DS_OPCAO_NENHUM]);
		setaValorPlanilha($planilha, ++$numcoluna,$numlinha, $dtInicioVigenciaHtml);
		setaValorPlanilha($planilha, ++$numcoluna,$numlinha, $dtFimVigenciaHtml);
		setaValorPlanilha($planilha, ++$numcoluna,$numlinha, converterFormatoString($registro[$dsCampoObjeto]));
		setaValorPlanilha($planilha, ++$numcoluna,$numlinha, converterFormatoString($dsExecucao));
	}
}

function setConteudoCelulaRegistroLAIGestorFiscal($planilha, $registro, $numlinha, $sq){	
	/*Nº DE ORDEM [3]
	 CONTRATADA [4]
	 CNPJ DA CONTRATADA [5]
	 OBJETO [6]
	 Nº PROCESSO LICITATÓRIO [7]
	 Nº DO CONTRATO [10]
	 ANO DO CONTRATO [11]
	 VALOR TOTAL DO CONTRATO
	 GESTOR
	 FISCAL*/
     
	$dsCampoObjeto = filtroManterContrato::$NmColObjetoMATER;	

	$numcoluna = 0;
	setaValorPlanilha($planilha, ++$numcoluna, $numlinha, $sq);
	setaValorPlanilha($planilha, ++$numcoluna, $numlinha, $registro[vopessoa::$nmAtrNome]);
	setaValorPlanilha($planilha, ++$numcoluna, $numlinha, $registro[vopessoa::$nmAtrDoc]);
	setaValorPlanilha($planilha, ++$numcoluna, $numlinha, $registro[$dsCampoObjeto]);
	setaValorPlanilha($planilha, ++$numcoluna, $numlinha, removerNaoNumericosPermitindoLetras($registro[vocontrato::$nmAtrProcessoLicContrato]));
	setaValorPlanilha($planilha, ++$numcoluna, $numlinha, dominioTipoContrato::getDescricao($registro[vocontrato::$nmAtrTipoContrato]));
	setaValorPlanilha($planilha, ++$numcoluna, $numlinha, $registro[vocontrato::$nmAtrAnoContrato]);
	setaValorPlanilha($planilha, ++$numcoluna, $numlinha, $registro[vocontrato::$nmAtrVlGlobalContrato]);
	setaValorPlanilha($planilha, ++$numcoluna, $numlinha, $registro[filtroManterContrato::$NmColNmGestor]);
	setaValorPlanilha($planilha, ++$numcoluna, $numlinha, $registro[filtroManterContrato::$NmColNmFiscal]);
	
		/*$planilha->setCellValueByColumnAndRow(0, $numlinha, $sq);
		$planilha->setCellValueByColumnAndRow(1, $numlinha, $registro[vopessoa::$nmAtrNome]);
		$planilha->setCellValueByColumnAndRow(2, $numlinha, $registro[vopessoa::$nmAtrDoc]);
		$planilha->setCellValueByColumnAndRow(3, $numlinha, converterFormatoString($registro[$dsCampoObjeto]));
		$planilha->setCellValueByColumnAndRow(4, $numlinha, removerNaoNumericosPermitindoLetras($registro[vocontrato::$nmAtrProcessoLicContrato]));		
		
		$planilha->setCellValueByColumnAndRow(5, $numlinha, dominioTipoContrato::getDescricao($registro[vocontrato::$nmAtrTipoContrato]) 
				. "." . getNumeroFormatado3Digitos($registro[vocontrato::$nmAtrCdContrato]));		
		$planilha->setCellValueByColumnAndRow(6, $numlinha, $registro[vocontrato::$nmAtrAnoContrato]);

		$planilha->setCellValueByColumnAndRow(7, $numlinha, $registro[vocontrato::$nmAtrVlGlobalContrato]);
		
		$planilha->setCellValueByColumnAndRow(8, $numlinha, converterFormatoString($registro[filtroManterContrato::$NmColNmGestor]));
		$planilha->setCellValueByColumnAndRow(9, $numlinha, converterFormatoString($registro[filtroManterContrato::$NmColNmFiscal]));	*/

}

function getConteudoEmpenhoTermo($votermo, $colecaoConsultaJaFeita=null){
	$colecao = $colecaoConsultaJaFeita;
	if($colecao == null){
		$array = existeEmpenhosContrato($votermo);
		$temempenho = $array[0];
		$colecao = $array[1];		
	}
	
	if(isColecaoVazia($colecao)){
		throw new excecaoGenerica("Termo sem empenho. Registre-os e execute novamente.");
	}
		
	//varDumpAdmin($colecao);
	$separador = constantes::$CD_CAMPO_SEPARADOR_ROBO_RPA;
	foreach ($colecao as $registro){
		$voempenho = voContratoEmpenho::getVODeRegistroBanco($registro);
		//$voempenho = new voContratoEmpenho();
		$numNE = $voempenho->getNumEmpenhoFormatado(true);
		$data = getData($voempenho->data);
		$valor = getMoeda($voempenho->valor);
		$numDocSEI = $voempenho->numDocSEI;
		$dsNotaEmpenho = "Nota de Empenho";
		if($voempenho->tipo == dominioTipoContratoEmpenho::$CD_TIPO_NA){
			$dsNotaEmpenho = "Anulação de Empenho";
		}
		$conteudo .= "$dsNotaEmpenho $numNE (doc. SEI $numDocSEI), datado de $data, no valor de R$ $valor ;";
		$conteudo .= $separador;
	}
	
	$conteudo = removerUltimaString($separador, $conteudo);
	return $conteudo;
}

function formatarDadosContratoGestao($registrocontratoinfo, $nmcolNOMERESPONSAVEL, $nmcolEmailResp, $nmcolOrgao, $levantarexcecao = true){
	$nome = $registrocontratoinfo[$nmcolNOMERESPONSAVEL];
	$email = $registrocontratoinfo[$nmcolEmailResp];
	$orgao = $registrocontratoinfo[$nmcolOrgao];
	
	if($levantarexcecao){
		if(!isAtributoValido($nome)){
			$listaatrib[] = "Nome";
		}
		if(!isAtributoValido($email)){
			$listaatrib[] = "E-mail";
		}
		if(!isAtributoValido($orgao)){
			$listaatrib[] = "Orgão";
		}
		
		if(!isColecaoVazia($listaatrib)){
			$strlistaatrib = getArrayComoStringCampoSeparador($listaatrib, ",");
			throw new excecaoAtributoObrigatorio("Os seguintes dados Gestor/Fiscal são obrigatórios: $strlistaatrib.");
		}
	}
	
	$retorno = strtoupper($nome) . ", e-mail: " . strtolower($email) . ", em exercício no(a) $orgao.";   
	return $retorno;
	
	//"GESTOR: FRED, matrícula 111.628-1, fulanoa@sefaz.pe.gov.br e telefone (81) 3183-9999, 
	//ocupante do cargo Gerente de Fiscalização de Contratos, Serviços e Orçamento de TI, em exercício na unidade Superintendência de Tecnologia da Informação, localizada em Recife/PE.
	
}

function getConteudoGestorFiscal($votermo){
	//$votermo = NEW vocontrato();
	$votermoinfo = $votermo->getVOContratoInfo(); 
	
	$dbcontratoinfo = new dbContratoInfo();	
	//varDumpAdmin($votermo);
	$registro = $dbcontratoinfo->consultarPorChaveTela($votermoinfo, false);
		
	if(isColecaoVazia($registro)){
		throw new excecaoGenerica("Termo inexistente.");
	}
	
	$dadosgestor = formatarDadosContratoGestao($registro, filtroManterContratoInfo::$NmColNomeGestor, filtroManterContratoInfo::$NmColEmailGestor, filtroManterContratoInfo::$NmColDsOrgaoGestor);
	$dadosfiscal = formatarDadosContratoGestao($registro, filtroManterContratoInfo::$NmColNomeFiscal, filtroManterContratoInfo::$NmColEmailFiscal, filtroManterContratoInfo::$NmColDsOrgaoFiscal);
	//varDumpAdmin($colecao);
	$separador = constantes::$CD_CAMPO_SEPARADOR_ROBO_RPA;

	$conteudo = "GESTOR: $dadosgestor" . $separador . "FISCAL: $dadosfiscal";
		
	$colecaodocTermoCiencia = getDocumentoContratoArray(array($votermo, dominioTpDocumento::$CD_TP_DOC_CIENCIAGESTOR_FISCAL), false);
	if(isColecaoVazia($colecaodocTermoCiencia)){
		throw new excecaoGenerica("Necessário anexar à demanda o doc. '".dominioTpDocumento::$DS_TP_DOC_CIENCIAGESTOR_FISCAL."' que fundamenta o termo contratual. "
				. $votermo->getCodigoContratoFormatado(true));		
	}else{
		foreach ($colecaodocTermoCiencia as $registrobanco){
			$vodocTermoCiencia = new voDocumento();
			$vodocTermoCiencia->getDadosBanco($registrobanco);
			$docSEI = $vodocTermoCiencia->cdDocSEI;
			if(isAtributoValido($docSEI)){
				$strDocCiencia .= " $docSEI e";
			}
		}
		
		if(isAtributoValido($strDocCiencia)){
			$strDocCiencia = removerUltimaString("e", $strDocCiencia);
			$strDocCiencia = "TERMO(S) ciência: $strDocCiencia ;" ;
			$conteudo .= $separador . $strDocCiencia;
		}
		
	}
	

	return $conteudo;
}

function setConteudoCelulaApostilamentoRobo($planilha, $registro, $numlinha){	
	$dbdemandatram = new dbDemandaTramitacao();
	try{
		$vocontrato = vocontrato::getVODeRegistroBanco($registro);		
		//$vocontrato = new vocontrato();
		$vodemanda = new voDemanda();
		$vodemanda->getDadosBanco($registro);

		$ismonitorar = getAtributoComoBooleano($vodemanda->inMonitorar);
		
		//varDumpAdmin($vocontrato);
		$empresa = $registro[vopessoa::$nmAtrNome];
		
		$contrato = $vocontrato->getCodigoContratoFormatado(true,true);
		$contrato .= " ".$empresa;
		$contrato = converterFormatoString($contrato);		
		
		$sei = $vodemanda->prt;
		if(!isAtributoValido($sei)){
			throw new excecaoAtributoObrigatorio("O campo 'SEI' da demanda é obrigatório.");
		}
		
		$isgestorfiscal = existeItemNoArrayOuString(dominioCaracteristicasContrato::$CD_TIPO_GESTOR_FISCAL, $vocontrato->inCaracteristicas);		
		$array = existeEmpenhosContrato($vocontrato);
		$temempenho = $array[0];
		$colecaoempenho = $array[1];

		$conector = "";
		$isgestorfiscalempenho = $isgestorfiscal && $temempenho;
		
		$encaminhar = !($ismonitorar || $isgestorfiscalempenho);
		if($encaminhar){
			$opcaoencaminhar = converterFormatoString("SIM");			
		}else{			
			$opcaoencaminhar = converterFormatoString("NÃO");
		}		
		
		$incluiuplanilha = true;
		if($isgestorfiscalempenho){
			//vai incluir na planilha com dados diferentes, levantando erro para o analista verificar o que houve
			$conector = "<br>";
		}		
						
		//tipo padrao, por ser mais complexo		
		if($isgestorfiscal){
			$tipo = "gestor/fiscal";
			//$vocontratoinfo = voContratoInfo::getVODeRegistroBanco($registro);
			$dados_apost = getConteudoGestorFiscal($vocontrato);
		}
		
		$arrayDadosAutoridade = getDadosExportacaoPlanilhaPorAutoridadeArray($isgestorfiscal);
		$nmAutoridade = $arrayDadosAutoridade[0];
		$cdSetorDestinoEconti = $arrayDadosAutoridade[1];
		$cdSetorDestinoSEI = $arrayDadosAutoridade[2];		
		
		if($temempenho){
			if(!$isgestorfiscalempenho){
				//se nao for ambos, troca o tipo para o empenho
				$tipo = "empenho";
			}
			$dados_apost .= $conector . getConteudoEmpenhoTermo($vocontrato, $colecaoempenho);
		}		
		
		//encaminhar econti pra DILC
		if($encaminhar){
			//$dbdemandatram->atualizarDemandaExportacaoRoboApostilamento($registro);
		    $arrayDemanda[] = $registro;
		    $arrayDemanda[3] = $cdSetorDestinoEconti;
		    $dbdemandatram->atualizarDemandaExportacaoRoboApostilamentoArray($arrayDemanda);			
		}

		$dados_apost = converterFormatoString($dados_apost);		
				
		//uso novo metodo inclusao linha
		$numcoluna = 0;		
		setaValorPlanilha($planilha, ++$numcoluna, $numlinha, $tipo);
		setaValorPlanilha($planilha, ++$numcoluna, $numlinha, $contrato);
		setaValorPlanilha($planilha, ++$numcoluna, $numlinha, $sei);
		setaValorPlanilha($planilha, ++$numcoluna, $numlinha, $nmAutoridade);
		setaValorPlanilha($planilha, ++$numcoluna, $numlinha, $dados_apost);
		setaValorPlanilha($planilha, ++$numcoluna, $numlinha, $cdSetorDestinoSEI);
		setaValorPlanilha($planilha, ++$numcoluna, $numlinha, $opcaoencaminhar);
		setaValorPlanilha($planilha, ++$numcoluna, $numlinha, vocontrato::$CD_BLOCO_ASSINATURA_APOST);  
		
		if($isgestorfiscalempenho){
			$forcarinclusaoplanilha = true;
			//o doc nao sera encaminhado pra dilc, mas sera incluido na planilha e o erro abaixo sera incluido como tramitacao para analise do resp
			throw new excecaoGenerica("Termo exige modelo de EMPENHO e GESTOR/FISCAL. Tratar de forma manual. Rascunho do documento já incluído!");
		}		
		
	}catch(Exception $ex){
		$log = $ex->getMessage();
		/*$tipo = "ERRO";		
		$dados_apost = $log;
		$opcaoencaminhar = converterFormatoString("NÃO");*/
		
		$arrayerro[] = $registro;
		$arrayerro[] = "ERRO: $log";
		$arrayerro[] = true;
		//$arrayerro[] = $cdSetorDestinoEconti;
		$arrayerro[] = $vodemanda->cdSetorAtual;
		
		$dbdemandatram->atualizarDemandaExportacaoRoboApostilamentoArray($arrayerro);
		
		$incluiuplanilha = $forcarinclusaoplanilha;
	}
	
	return $incluiuplanilha;	
}

function getLinhaHTML($colecaoSimples, $class=null, $colspan=null){
	if(isAtributoValido($class)){
		$class = "class=$class";
	}
	if(isAtributoValido($colspan)){
		$colspan = "colspan=$colspan";
	}
	
	$html .= "<TR $class>";
	foreach ($colecaoSimples as $temp){
		$html .= "<TH $colspan>$temp</TH>"
		;		
	}
	$html .= "</TR>";
	
	return $html;
}


function getPlanilhaImportacao($nmplanilha, $caminhoarquivo=null) {
	$extensao = ".xlsx";
	$pasta = $caminhoarquivo . $nmplanilha . $extensao;
	if(!isAtributoValido($caminhoarquivo)){
		$pasta = caminho_documentos . "\Importacao\\" . $nmplanilha . $extensao;
	}
	$inputFileName = $pasta;
	
	$objPHPExcel = IOFactory::load ( $inputFileName );
	$sheetData = $objPHPExcel->getActiveSheet ()->toArray ( null, true, true, true );
	
	echoo ( "IMPORTAÇÃO INICIADA." );
	echo 'Lendo planilha ', pathinfo ( $inputFileName, PATHINFO_BASENAME ), '<br />';
	echo '<hr />';
	
	$totalResultado = count ( $sheetData );
	if ($totalResultado <= 0) {
		echoo ( "Planilha vazia." );
	} else {
		echo "A planilha tem " . $totalResultado . " linhas <br>";		
	}
	
	return array($sheetData, $objPHPExcel);
}

function encerrarPlanilha($sheetData, $objPHPExcel){
	// $objPHPExcel->disconnectCells();
	$objPHPExcel->disconnectWorksheets ();
	$objPHPExcel->garbageCollect ();	
	// libera memoria
	unset ( $objPHPExcel );
	unset ( $sheetData );	
}

function atualizarGestorFiscalContrato() {
	$array = getPlanilhaImportacao(voContratoInfo::$NM_PLANILHA_ALTERACAO_GESTORFISCAL, $caminhoarquivo=null);
	$sheetData = $array[0];
	$objPHPExcel = $array[1];
	
	$idusu = getIdUsuarioLogado();
	if(!isUsuarioAdmin()){
		throw new excecaoGenerica("Acesso apenas para o administrador do sistema.");
	}
	
	if(!isAtributoValido($idusu)){
		throw new excecaoGenerica("Necessário logar no sistema");
	}
	
	$totalResultado = count ( $sheetData );
	// $totalResultado = 15;

	if ($totalResultado > 0) {
		echo "iMPORTANDO... <br><br>";
		
		$dbprocesso = new dbContratoInfo();
		for($k = 2; $k <= $totalResultado; $k ++) {
			try {
				
				$linha = $sheetData [$k];
				$coluna = "A";
				if (!isAtributoValido($linha[$coluna])){
					echoo("Item '$coluna' vazio...linha $k...Encerrando ... <br><br>");
					break;
				}
				
				$strContrato = trim($linha ["A"]);
				$array = explode(".", $strContrato);
				$vocontratoinfo = new voContratoInfo();
				$vocontratoinfo->anoContrato = $array[2];
				$vocontratoinfo->cdContrato = $array[1];
				$vocontratoinfo->tipo = dominioTipoContrato::getChaveDeUmaStringPorExtenso($array[0]);
								
				$dicontrato = $vocontratoinfo->getMensagemRetornoTelaSucesso();
				
				if(!isContratoValido($vocontratoinfo)){
					throw new excecaoAtributoInvalido("Contrato invalido ($dicontrato).<BR>LINHA: $linha" );
				}
				
				$cdGestor = trim($linha ["B"]);
				$cdFiscal = trim($linha ["C"]);						
				
				if(!isAtributoValido($cdGestor) && !isAtributoValido($cdFiscal)){
					throw new excecaoAtributoInvalido("Não há alteração a realizar.<br>LINHA: $linha" );
				}
				
				//CONSULTA A BASE PARA VER A OBS
				$vocontratoinfo = $dbprocesso->consultarPorChaveVO($vocontratoinfo);
				$obs = "";
				$pArrayNmAtributos = array();
				$cdGestorBase = $vocontratoinfo->cdPessoaGestor;
				$cdFiscalBase = $vocontratoinfo->cdPessoaFiscal;
				//so altera se for diferente de nulo
				if(isAtributoValido($cdGestor)){
					if(!is_numeric($cdGestor) && $cdGestor != constantes::$CD_CAMPO_NULO){
						throw new excecaoAtributoInvalido("Código Gestor inválido - Cd.Pessoa esperado.<BR>LINHA ($k): $linha" );
					}
					$obs .= $CONECTOR ."Gestor";
					$STRsql .= $CONECTOR . voContratoInfo::$nmAtrCdPessoaGestor . " = $cdGestor";
					$CONECTOR = ",";

					$vocontratoinfo->cdPessoaGestor = $cdGestor;
					if($cdGestor == "null"){
						$vocontratoinfo->cdPessoaGestor = null;
						echoo("Removendo gestor.");
					}						
					$pArrayNmAtributos = dbprocesso::incluirAtributoEspecificoArray(voContratoInfo::$nmAtrCdPessoaGestor, "cdPessoaGestor", dominioTpDadosSQL::$CD_TP_DADO_NUMERO, $pArrayNmAtributos);
				}
				
				if(isAtributoValido($cdFiscal)){
					if(!is_numeric($cdFiscal) && $cdFiscal != constantes::$CD_CAMPO_NULO){
						throw new excecaoAtributoInvalido("Código Fiscal inválido - Cd.Pessoa esperado.<BR>LINHA ($k): $linha" );
					}
					
					if(intval($cdFiscal) == intval($vocontratoinfo->cdPessoaFiscal)){
						
					}
					$obs .= $CONECTOR ."Fiscal";
					$STRsql .= $CONECTOR . voContratoInfo::$nmAtrCdPessoaFiscal . " = $cdFiscal";
					$CONECTOR = ",";						
					
					$vocontratoinfo->cdPessoaFiscal = $cdFiscal;
					if($cdGestor == "null"){
						$vocontratoinfo->cdPessoaFiscal = null;
						echoo("Removendo fiscal.");
					}
					$pArrayNmAtributos = dbprocesso::incluirAtributoEspecificoArray(voContratoInfo::$nmAtrCdPessoaFiscal , "cdPessoaFiscal", dominioTpDadosSQL::$CD_TP_DADO_NUMERO, $pArrayNmAtributos);
				}
				
				//nao podem ser iguais
				if(isAtributoValido($vocontratoinfo->cdPessoaFiscal) && intval($vocontratoinfo->cdPessoaFiscal) == intval($vocontratoinfo->cdPessoaGestor)){
					$vocontratoinfo->cdPessoaFiscal = null;
					echoo("Removendo FISCAL por não serem permitidos servidores iguais na gestão e fiscalização.");					
					$pArrayNmAtributos = dbprocesso::incluirAtributoEspecificoArray(voContratoInfo::$nmAtrCdPessoaFiscal , "cdPessoaFiscal", dominioTpDadosSQL::$CD_TP_DADO_NUMERO, $pArrayNmAtributos);						
				}				
								
				$ObsCompl = "Alteração $obs importação planilha " . getDataHoraAtual();
				$obsBase = $vocontratoinfo->obs;				
				
				if(isAtributoValido($obsBase)){
					$obsBase .= "<br>" . $ObsCompl;
				}else{
					$obsBase = $ObsCompl;
				}
				
				$vocontratoinfo->obs = $obsBase;
				$pArrayNmAtributos = dbprocesso::incluirAtributoEspecificoArray(voContratoInfo::$nmAtrObs, "obs", dominioTpDadosSQL::$CD_TP_DADO_STRING, $pArrayNmAtributos);
				
				/*varDumpAdmin($pArrayNmAtributos);
				throw new excecaoAtributoInvalido("CALMA");*/
				
				//como consultou a base, nem precisava chamar esse metodo...mas vamos por prudencia
				$dbprocesso->alterarVOAtributosEspecificos($vocontratoinfo, $pArrayNmAtributos);
					
				/*$nmatributoobs = voContratoInfo::$nmAtrObs;
				$sql = "UPDATE " . $vocontratoinfo::getNmTabela();
				$sql .= " SET $STRsql ";
				$sql .= "," . voContratoInfo::$nmAtrObs . " = CONCAT(".getSQLCASEIsNULL($nmatributoobs, "''", "'\n'").",'$ObsCompl')";
				$sql .= "," . voContratoInfo::$nmAtrDhUltAlteracao . " = NOW()";
				$sql .= "," . voContratoInfo::$nmAtrCdUsuarioUltAlteracao . " = $idusu";
				$sql .= " WHERE " . $vocontratoinfo->getValoresWhereSQLChave(false);				
				//throw new excecaoAtributoInvalido($sql);					
				$dbprocesso->atualizarEntidade($sql);*/
				
				echoo("Sucesso: " . $vocontratoinfo->getMensagemRetornoTelaSucesso());

			} catch ( excecaoFimImportacaoContrato $ex ) {
				// encerra a busca
				break;
			} catch ( Exception $e ) {
				$msgErro = $e->getMessage ();
				echoo($msgErro . "<br>" . "linha $k.<br>");
			}

			if (! $result) {
				if (dbcontrato::$FLAG_PRINTAR_LOG_IMPORTACAO) {
					imprimeLinha ( $linha );
				}
			}

			if (dbcontrato::$FLAG_PRINTAR_LOG_IMPORTACAO_NUM_LINHA) {
				echo "linha registro" . $k . ",";
			}
		}

		encerrarPlanilha($sheetData, $objPHPExcel);
		$dbprocesso->finalizar ();		
	}
	echo "FIM... <br><br>";
}

function definirCabecalhoDownloadArquivo($nmarquivo=null){
	if(!isAtributoValido($nmarquivo)){
		$nmarquivo = getDataHoje(true);
		$nmarquivo = "$nmarquivo.docx";
	}
	/*header("Content-Type: application/vnd.msword"); // Para .doc
	header("Content-Disposition: attachment; filename=nome_do_arquivo.doc");*/
	// Ou
	header("Content-Type: application/vnd.openxmlformats-officedocument.wordprocessingml.document"); // Para .docx
	header("Content-Disposition: attachment; filename=$nmarquivo");
		
}
 

function manterDadosContratoPEIntegrado() {
        $pasta = caminho_documentos . "\Importacao\PEI_REGULARIZAR.xlsx";
        $inputFileName = $pasta;
        //$inputFileName = dbcontrato::getCaminhoArquivoPlanilha ( dominioTipoContrato::$CD_TIPO_CONTRATO );
        $objPHPExcel = IOFactory::load ( $inputFileName );
        $objPHPExcel->setActiveSheetIndexByName ("Importar");
        $sheetData = $objPHPExcel->getActiveSheet ()->toArray ( null, true, true, true );
        
        echoo ( "IMPORTAÇÃO INICIADA." );
        echo 'Lendo planilha ', pathinfo ( $inputFileName, PATHINFO_BASENAME ), '<br />';
        echo '<hr />';
        
        $totalResultado = count ( $sheetData );
        // $totalResultado = 15;
        
        if ($totalResultado <= 0) {
            echoo ( "Planilha vazia." );
        } else {
            echo "A planilha tem " . $totalResultado . " linhas <br>";
            echo "iMPORTANDO... <br><br>";
            
            $dbprocesso = new dbContratoInfo();
            for($k = 2; $k <= $totalResultado; $k ++) {
                $linha = $sheetData [$k];
                $coluna = "A";
                if (!isAtributoValido($linha[$coluna])){
                    echoo("Item '$coluna' vazio...linha $k...Encerrando ... <br><br>");
                    break;
                }
                $vocontratoinfo = new voContratoInfo();
                $vocontratoinfo->anoContrato = $linha ["B"];
                $vocontratoinfo->cdContrato = $linha ["C"];
                $vocontratoinfo->tipo = dominioTipoContrato::getChaveDeUmaStringPorExtenso($linha ["D"]);
                $contratoPEI = $linha ["A"];
                                
                try {
                    $vocontratoinfo = $dbprocesso->consultarPorChaveVO($vocontratoinfo);                    
                    if(!isAtributoValido($contratoPEI)){
                        throw new excecaoAtributoInvalido("contrato PEI invalido");
                    }
                    
                    $contratoPEIBanco = $vocontratoinfo->contratoPEIntegrado;
                    if(isAtributoValido($contratoPEIBanco)){
                        throw new excecaoAtributoInvalido("contrato ja possui PEI $contratoPEIBanco ");
                    }
                    
                    //remove a pendencia do PEIntegrado
                    $pendencias = null;
                    $pArrayNmAtributos = array();
                    $pendencias = $vocontratoinfo->inPendencias;
                    if(isAtributoValido($pendencias)){
                        if(!is_array($pendencias)){
                            $pendencias = voentidade::getStringCampoSeparadorComoArray($pendencias);
                        }
                        
                        if(existeItemNoArrayOuString(dominioAutorizacao::$CD_PENDENCIA_PEINTEGRADO, $pendencias)){                        
                            $pendencias = removerItemArray($pendencias, dominioAutorizacao::$CD_PENDENCIA_PEINTEGRADO);
                                                        
                            if(!isColecaoVazia($pendencias)){
                                $pendencias = implode("*", $pendencias);
                                $pArrayNmAtributos[voContratoInfo::$nmAtrInPendencias] = array("inPendencias", dominioTpDadosSQL::$CD_TP_DADO_STRING, $pendencias);
                            }
                            
                            //return false;
                        }
                    }                    
                    
                    $pArrayNmAtributos[voContratoInfo::$nmAtrContratoPEIntegrado] = array("contratoPEIntegrado", dominioTpDadosSQL::$CD_TP_DADO_STRING, $contratoPEI);                    
                                        
                    $retorno = $dbprocesso->alterarVOAtributosEspecificos ( $vocontratoinfo, $pArrayNmAtributos, true, true, true);
                    echoo("Sucesso: " . $vocontratoinfo->getMensagemRetornoTelaSucesso() . "|Contrato PEI '$contratoPEI' .");
                    
                    //varDumpAdmin($vocontratoinfo->getMensagemInfoRegistroTelaSucesso());
                    $qtd++;
                    //return ;
                    
                    
                } catch ( excecaoFimImportacaoContrato $ex ) {
                    // encerra a busca
                    break;
                } catch ( Exception $e ) {
                    $msgErro = $e->getMessage ();
                    echoo($msgErro . "<br>" . "linha $k.<br>");
                }
                
                if (! $result) {
                    if (dbcontrato::$FLAG_PRINTAR_LOG_IMPORTACAO) {
                        imprimeLinha ( $linha );
                    }
                }
                
                if (dbcontrato::$FLAG_PRINTAR_LOG_IMPORTACAO_NUM_LINHA) {
                    echo "linha registro" . $k . ",";
                }
            }
            
            // $objPHPExcel->disconnectCells();
            $objPHPExcel->disconnectWorksheets ();
            $objPHPExcel->garbageCollect ();
            echoo("$qtd registros mantidos com sucesso");
            
            // libera memoria
            unset ( $objPHPExcel );
            unset ( $sheetData );
            $dbprocesso->finalizar ();
        }
        echo "FIM... <br><br>";
    }
    
    /**
     * Converte valores de planilha para decimal MySQL.
     * Se $casasDecimais for null, preserva a precisão original da string.
     */
    function converterExcelParaDecimal($valor, $casasDecimais = null) {
        if (empty($valor)) return "0.00";
        
        // 1. Limpeza inicial: mantém apenas dígitos, vírgula e ponto
        $limpo = preg_replace('/[^\d,.]/', '', $valor);
        
        // 2. Identifica a posição dos separadores
        $posPonto = strrpos($limpo, '.');
        $posVirgula = strrpos($limpo, ',');
        
        // 3. Normalização para o formato decimal (ponto como separador)
        if ($posVirgula !== false) {
            if ($posPonto === false || $posVirgula > $posPonto) {
                // Formato Brasileiro (1.250,55)
                $limpo = str_replace('.', '', $limpo);
                $limpo = str_replace(',', '.', $limpo);
            } else {
                // Formato Americano (1,250.55)
                $limpo = str_replace(',', '', $limpo);
            }
        }
        
        // Agora $limpo é algo como "1250.55" ou "1250"
        
        // 4. Lógica para casas decimais
        if ($casasDecimais === null) {
            // Se não passou o parâmetro, descobrimos quantas casas o número original tem
            $partes = explode('.', $limpo);
            $casasEncontradas = isset($partes[1]) ? strlen($partes[1]) : 0;
            
            // Retorna formatado com a precisão original (mínimo de 2 casas é comum para bancos)
            return number_format((float)$limpo, $casasEncontradas, '.', '');
        }
        
        // Se o parâmetro foi passado, força a quantidade desejada
        return number_format((float)$limpo, $casasDecimais, '.', '');
    }