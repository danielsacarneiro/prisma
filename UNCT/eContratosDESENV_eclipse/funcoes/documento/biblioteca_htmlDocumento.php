<?php
include_once(caminho_util."dominioSetor.php");

function getSqDocumentoAtual($arrayParam) {
	$ano = $arrayParam[0];
	$setor = $arrayParam[1];
	$tipo = $arrayParam[2];
	$filtro = new filtroManterDocumento();
	$filtro->ano = $ano;
	$filtro->cdSetor = $setor;
	$filtro->tp = $tipo;
	
	$dbdocumento = new dbDocumento();
	$retorno = $dbdocumento->getProximoSqDoc($filtro); 

	return $retorno;
}

/*function imprimeBotaoDocumento($vodocumento, $descricao){
	
	$vodocumento = $vodocumento->dbprocesso->consultarPorChaveVO($vodocumento, false);
	
	$html = 
	"\n<TR>
	\n <TD class='campoformulario'>
	$descricao: " . $vodocumento->formatarCodigo() . " ";	
	
	$html .= getBotaoAbrirDocumentoVO($vodocumento);	
	//$html .= getHtmlDocumento($vodocumento);
	
	$html .= 
	"\n </TD>
	\n</TR>";
	
	return $html; 
}*/

function imprimeLinkDocumento($link, $descricao, $colspan=1, $emtabelas=true){
	
	if($emtabelas){
		$html =
		"\n<TR>
		\n <TD class='campoformulario' colspan=$colspan>";
	}
	
	$html .= "$descricao: " . getLinkPesquisa($link) . " \n";
	
	if($emtabelas){
		$html .=
		"\n </TD>
		\n</TR>";
	}

	return $html;
}


function imprimeBotaoDocumento($vodocumento, $descricao, $colspan=1){
	$voDoc = $vodocumento->dbprocesso->consultarPorChaveVO($vodocumento, false);
	$html =
	"\n<TR>
	\n <TD class='campoformulario' colspan=$colspan>
	$descricao: ";	

	$endereco = $voDoc->getEnderecoTpDocumento ();
	$chave = $voDoc->getValorChavePrimaria ();
		
	$html .= $voDoc->formatarCodigo ($comDescricaoPorExtenso) . " \n";
	$html .= "<input type='hidden' name='" . $chave . "' id='" . $chave . "' value='" . $endereco . "'>" . " \n";
	$html .= getBotaoAbrirDocumento ( $chave, true);
	
	$html .=
	"\n </TD>
	\n</TR>";
	
	return $html; 
}


function formatarCodigoDocumento($sq, $cdSetor, $ano, $tpDoc){	
	$dominioSetor = new dominioSetor();	
	$str = "";	
	/*if($sq != null){
		$str = $tpDoc
			. " " . complementarCharAEsquerda($sq, "0",  TAMANHO_CODIGOS_SAFI)
			. "-" . substr($ano, 2, 2)
			. "/" . $dominioSetor->getDescricao($cdSetor);
	}*/
	
	if($sq != null){
		 $str = $dominioSetor->getDescricao($cdSetor)
		 . " " . $tpDoc 
		 . " " . complementarCharAEsquerda($sq, "0",  TAMANHO_CODIGOS_SAFI)
		 . "-" . substr($ano, 2, 2)
		 ;
	 }
	
	return $str;
}

function getBotaoDocumentoArray($pArray){
	$pNmCampolink = $pArray[0];
	$nmFuncaoJavaScript = $pArray[1];	
	$isMenuSistema=$pArray[2];
	$nmBotao =$pArray[3];
	
	if($isMenuSistema == null){
		$isMenuSistema = false;
	}
	
	if($nmBotao == null){
		$nmBotao = "Abrir";
	}

	$paramIsMenu = "false";
	if($isMenuSistema){
		$paramIsMenu = "true";
	}
	
	$retorno = "";
	//$retorno = getBotaoAbrirDocumento ( $pNmCampolink );
	$complementoJS = "onClick=javascript:".$nmFuncaoJavaScript."Cliente('" . $pNmCampolink. "',$paramIsMenu);";
	if(isUsuarioAdmin()){
		$complementoJS = "onClick=javascript:".$nmFuncaoJavaScript."('" . $pNmCampolink. "',$paramIsMenu);";
	}
	$retorno .= "<SCRIPT language='JavaScript' type='text/javascript' src='". caminho_js. "tooltip.js'></SCRIPT>";
	$complementoJS .= " onMouseOver=toolTip('$pNmCampolink') onMouseOut=toolTip() ";
	
	$retorno .= getBotaoValidacaoAcesso("bttabrirpasta", $nmBotao, "botaofuncaop", false,true,true,true, "$complementoJS accesskey='m'");
	return $retorno;
}

function getBotaoAbrirDocumentoMais($pNmCampolink, $nmFuncaoJavaScript, $isMenuSistema=false){
	$pArray[0] = $pNmCampolink;
	$pArray[1] = $nmFuncaoJavaScript;
	$pArray[2] = $isMenuSistema;
	
	return getBotaoDocumentoArray($pArray);
}

function getBotaoAbrirDocumento($pNmCampolink, $isMenuSistema=false, $nmBotao = "Abrir"){
	$pArray[0] = $pNmCampolink;
	$pArray[1] = "abrirArquivo";
	$pArray[2] = $isMenuSistema;
	$pArray[3] = $nmBotao;
	
	return getBotaoDocumentoArray($pArray);
}

function getBotaoAbrirDocumentoVO($vodoc, $isMenuSistema = true){
	//$vodoc = new voDocumento();	
	if($vodoc->ano == null){
		throw new excecaoGenerica("Indique a chave do documento para o link.");
	}
	$chave = $vodoc->getValorChaveHTML();
	$endereco = $vodoc->getEnderecoTpDocumento();
	echo getInputHidden($chave, $chave, $endereco);
	
	return getBotaoAbrirDocumento($chave, $isMenuSistema);
}

function getTextoHTMLAjudaLinkDoc($isAlteracaoContrato=false){
	$jsUpload = "criarLinkDoc(this);";
	$retorno = getTextoHTMLTagMouseOver("", "Para corrigir o link, use o seguinte formato: \"Contrato AAAA/CONTRATO_PASTA/nomearquivo\" - onde AAAA é o ano do documento.");
	if($isAlteracaoContrato){
		$borrachaUpload = getBorracha(array(voDocumento::$ID_REQ_FILE_UPLOAD),$jsUpload);
		$retorno .= "<br>".getInputFile(voDocumento::$ID_REQ_FILE_UPLOAD, voDocumento::$ID_REQ_FILE_UPLOAD, "onChange='$jsUpload'") . "$borrachaUpload<br>";
	}
	
	return $retorno;	
}
/**
 * 
 * @param vocontrato $voContrato vocontrato
 */
function getHTMLDocumentoContratoPorDemandaDoc($voContrato, $tpDoc, $isVersaoResumida=false, $isAlteracaoContrato=false){	
	$vodemandatram = new voDemandaTramitacao();
	$vodoc = getDocumentoContrato($voContrato, $tpDoc);

	$temDoc = $vodoc != null;
	if($temDoc){
		$vodemandatram->voDoc = $vodoc;
	}
	
	$msgDocNaoExiste = "Documento não inserido na demanda.";	
	
	//$voContrato = new vocontrato();
	//var_dump($voContrato);
	$nmCampo = $voContrato->getValorChaveLogica();
	if(dominioTpDocumento::$CD_TP_DOC_CONTRATO == $tpDoc){
		$enderecoTemp = $voContrato->getLinkDocumento();
		$nmCampo .= vocontrato::$nmAtrLinkDoc;
		$descricao = "PDF";
		$cor = "blue";
		$indicarAjuda = true;
	}else{
		$enderecoTemp = $voContrato->getLinkMinutaDocumento();
		$nmCampo .= vocontrato::$nmAtrLinkMinutaDoc;
		$descricao = "Minuta";
		$cor = "red";
	}

	if(!$isVersaoResumida){
		$retorno .= getTextoHTMLDestacado("  |$descricao: ", $cor, false) . getHtmlDocumentoSemTD($vodemandatram, false, "tabeladadosalinhadoesquerda", $msgDocNaoExiste); 
	}else{ 
		//getTextoHTMLDestacado("$descricao", $cor, false)
		$pArray = array($vodemandatram, false, "tabeladadosalinhadoesquerda", "", false,true, $descricao);
		$retorno .= getHtmlDocumentoArray($pArray);
	}
	
	//if(!$temDoc && isAtributoValido($enderecoTemp)){
	if(!$temDoc){
		$opcaohtml = "readonly";
		$classEndereco = "camporeadonly";
		if($isAlteracaoContrato){
			$opcaohtml = "";
			$classEndereco = constantes::$CD_CLASS_CAMPO_NAO_OBRIGATORIO;				
		}
	
		if(!$isVersaoResumida){
			$msgTemp = "Exibindo ANTIGO link $descricao planilha: ";
			if($voContrato->isTermoDocAtualizado($enderecoTemp)){
				$msgTemp = "Exibindo link $descricao: ";
			}
			
			if(isAtributoValido($enderecoTemp) || $isAlteracaoContrato){
				$retorno .= "<br>".getTextoHTMLDestacado($msgTemp, $cor, false)
				."<textarea id='$nmCampo' name='$nmCampo' rows='2' cols='80' class='$classEndereco' $opcaohtml>"
						. $enderecoTemp . "</textarea>"
							. getBotaoAbrirDocumento($nmCampo)						
							;
			}
			if($indicarAjuda){
				$retorno .= getTextoHTMLAjudaLinkDoc($isAlteracaoContrato);
			}
		}else{
			//so exibe se tiver doc
			if(isAtributoValido($enderecoTemp)){
				$retorno .= 
				getInputHidden($nmCampo, $nmCampo, $enderecoTemp)
				. getBotaoAbrirDocumento($nmCampo, false, $descricao);
			}
		}
	}
	
	return array($retorno, $temDoc, $vodoc);
}

/**
 * recupera ambos arquivos minuta e contrato do termo
 * @param vocontrato $voContrato
 * @return string[]|boolean[]
 */
function getHTMLDocumentosContratoAssinaturaSEI($voContrato, $valign="middle", $halign="left"){
    return getHTMLDocumentosContrato($voContrato, false, null, true, $valign, $halign);
    
}
function getHTMLDocumentosContrato($voContrato, $isVersaoResumida=false, $vodemandatram=null, $mostrarAssinaturaSEIDoc=false, $valign="middle", $halign="left"){
	if($vodemandatram != null){
		$vodoctramaut = getVODocumentoInclusaoTramitacaoDespacho($vodemandatram);
	}
	//$voContrato = new vocontrato();
	//echo $voContrato->linkDoc;
		$array = getHTMLDocumentoContratoPorDemandaDoc($voContrato, dominioTpDocumento::$CD_TP_DOC_MINUTA, $isVersaoResumida);
		if(isAtributoValido($array[0])){
			$arrayBidimensionalLinhaXCelula[] = array($array[0]);
		}		
		$temDocMinuta = $array[1];
				
		$arrayparam = array($voContrato, !$isVersaoResumida);
		$arrayparam[7] = $mostrarAssinaturaSEIDoc;
		$docHtml = getHtmlDocumentoArray($arrayparam);
		//echo $docHtml;
		if(isAtributoValido($docHtml)){
			if(!$isVersaoResumida){
				$decricao = getTextoHTMLDestacado("|Formalizado", "red", false) . ": ";
			}
			$docHtml = $decricao .$docHtml;

			$arrayBidimensionalLinhaXCelula[] = array($docHtml);
			$temDocPDF = true;
		}
		
		if(!isColecaoVazia($arrayBidimensionalLinhaXCelula)){
		    $retorno = getHTMLTABLE($arrayBidimensionalLinhaXCelula, 0, $valign, $halign);
		}
		
		$temDocsAExibir = $temDocMinuta || $temDocPDF;
		$temAmbosDocsAExibir = $temDocMinuta && $temDocPDF;
		$arrayretorno[0] = $temDocsAExibir;
		$arrayretorno[1] = $retorno;
		$arrayretorno[2] = $temAmbosDocsAExibir;
		$arrayretorno[3] = $temDocPDF;
		$arrayretorno[4] = $vodoctramaut;
		$arrayretorno[5] = $array[2];
	
	return $arrayretorno;
	
}

/**
 * 
 * @param vocontrato $vocontrato
 * @param string $tpDoc
 * @param string $cdSetor
 * @return voDocumento|void|string|array
 */
function getDocumentoContrato($vocontrato, $tpDoc = null, $cdSetor=null){
	if($tpDoc == null){
		$tpDoc = dominioTpDocumento::$CD_TP_DOC_CONTRATO;
	}
	if($cdSetor == null){
		$cdSetor = dominioSetor::$CD_SETOR_UNCT;
	}
	
	$pArray[] = $vocontrato;
	$pArray[] = $tpDoc;
	$pArray[] = $cdSetor;

	return getDocumentoContratoArray($pArray);
}

function getDocumentoContratoArray($pArray, $retornarApenasUMDocumento=true, $dbconexaoAnterior=null){
	//var_dump($pArray);
	$vocontrato = $pArray[0];
	$tpDoc = $pArray[1];
	$cdSetor= $pArray[2];
	$vodemanda = $pArray[3];	
		
	//$vocontrato = new vocontrato();	
	$filtro = new filtroManterDocumento(false, false);
	$filtro->vocontrato = $vocontrato;
	$filtro->cdSetor = $cdSetor;
	$filtro->tp = $tpDoc;
	
	$filtro->situacaoExceto = dominioSituacaoDemanda::$CD_SITUACAO_DEMANDA_ARQUIVADA;
	$filtro->cdAtrOrdenacao = vodocumento::$nmAtrAno . " DESC, " . voDocumento::$nmAtrSq . " DESC";
	
	$dbDoc = new dbDocumento();
	if($dbconexaoAnterior != null){
		$dbDoc->cDb = $dbconexaoAnterior->cDb;
	}
	$colecao = $dbDoc->consultarTelaConsulta(array($filtro));
	//$colecao = $dbDoc->consultarDocumento(new voDocumento(), $filtro);	
	//var_dump($colecao);	
	if(!isColecaoVazia($colecao)){
		if($retornarApenasUMDocumento){			
			$retorno = new voDocumento();
			//echooAdmin("INICIO!! MAPEANDO CONSULTA DE DOCUMENTO") ;
			$retorno->getDadosBanco($colecao[0]);
			//echooAdmin("FIM!!! MAPEANDO CONSULTA DE DOCUMENTO") ;
		}else{
			$retorno = $colecao;
		}
	}else if($vodemanda != null){		
		$vodocexpresso = $vodemanda->voDocUploadSEIExpresso;
		//implica que nao tem doc algum, verifica se foi incluido como expresso
		if($vodocexpresso != null){
			if($retornarApenasUMDocumento){
				$retorno = clone $vodocexpresso;
			}else{
				throw new excecaoGenerica("Retorno de um registro a partir de um Object ainda não implementaod. Fale com o " . voMensageria::$EXCELENTISSIMO_SR_DOUTOR);
			}
		}
	}
	
	return $retorno;
}

function getDocumentosDemanda($pArray, $dbconexaoAnterior=null){
	//var_dump($pArray);
	$vodemanda = $pArray[0];
	$tpDoc = $pArray[1];
	$cdSetor= $pArray[2];
	
	$dbDoc = new dbDemandaTramDoc();
	$filtro = new filtroManterDemandaTramDoc(false);
	$vodemandadoc = new voDemandaTramDoc();
	//$vodemanda = new voDemanda();
	$vodemandadoc->anoDemanda = $vodemanda->ano; 
	$vodemandadoc->cdDemanda = $vodemanda->cd;
	$vodemandadoc->tpDoc = $tpDoc;
	$vodemandadoc->cdSetorDoc = $cdSetor;
	
	$filtro->vodemandadoc = $vodemandadoc;
	$filtro->cdAtrOrdenacao = vodocumento::$nmAtrAno . " DESC, " . voDocumento::$nmAtrSq . " DESC";

	if($dbconexaoAnterior != null){
		$dbDoc->cDb = $dbconexaoAnterior->cDb;
	}
	$retorno = $dbDoc->consultarFiltroManter($filtro);

	return $retorno;
}

function exibirLinksDocumentoTela($votermo){
	$chave = $votermo->getValorChaveHTML();
	
	$endereco = null;
	//$arrayRetorno = getHTMLDocumentosContrato($votermo, true);
	$arrayRetorno = getHTMLDocumentosContrato($votermo, true, null, false, "middle", "center");
	
	$docsAexibir = $arrayRetorno[1];
	$temDocPDF = $arrayRetorno[3];
	 
	if(!$temDocPDF){
		//echo "aqui";
		$endereco = $votermo->getLinkDocumento();
		$nmCampoEndereco = $chave.constantes::$CD_CAMPO_SEPARADOR.vocontrato::$nmAtrLinkDoc;
		if($endereco != null){
			echo "<INPUT type='hidden' id='$nmCampoEndereco' name='$nmCampoEndereco' value='$endereco'>";
			echo getBotaoAbrirDocumento($nmCampoEndereco, false, "PDF");
		}
		 
		$endereco = $votermo->getLinkMinutaDocumento();
		//$nmCampoEndereco = vocontrato::$nmAtrLinkDoc.$chave."minuta";
		$nmCampoEndereco = $chave.constantes::$CD_CAMPO_SEPARADOR.vocontrato::$nmAtrLinkMinutaDoc;
		if($endereco != null){
			echo "<br><INPUT type='hidden' id='$nmCampoEndereco' name='$nmCampoEndereco' value='$endereco'>";
			echo getBotaoAbrirDocumento($nmCampoEndereco, false, "Minuta");
		}
	}else{
		echo $docsAexibir;
		//echo "aqui";
	}
}

function getNmArquivoTeste($extensao="pdf"){
    $nmarquivoOrigem = "teste.$extensao";
    return $nmarquivoOrigem;
}

function getPastaGeracaoArquivoPublicacaoPNCP(){
    $caminhoOrigem = "C:/xampp/htdocs/wordpress/UNCT/eContratosDESENV_eclipse/Documentos/Publicação/";
    return $caminhoOrigem;
}

function getCaminhoCompletoGeracaoArquivoPublicacaoPNCP($caminhoOrigem=null, $nmArquivo=null){
    if(!isAtributoValido($nmArquivo)){
        $nmArquivo = getNmArquivoTeste();
    }
    if(!isAtributoValido($caminhoOrigem)){
        $caminhoOrigem = getPastaGeracaoArquivoPublicacaoPNCP();
    }
    
    $retorno = $caminhoOrigem . "PNCP/" . $nmArquivo;    
    return $retorno;
}

/**
 * 
 * @param voDocumento $vodoc
 * @return voDocumento
 */
function criaVODocumentoArquivoFisicoPNCP($vodoc, $vocontrato){
    $nmarquivoOrigem = getNmArquivoTeste();
    $caminhoOrigem = getPastaGeracaoArquivoPublicacaoPNCP();
    $caminhoOrigemLocal = getCaminhoCompletoGeracaoArquivoPublicacaoPNCP($caminhoOrigem,$nmarquivoOrigem);
    $ano = $vodoc->ano;
    $caminhoDestinoLocal = $caminhoOrigem . "Publicação $ano/"; 
    return criaVODocumentoArquivoFisico($vodoc, $vocontrato, $caminhoOrigemLocal, $caminhoDestinoLocal);    
}
/**
 * 
 * @param voDocumento $vodoc
 * @param vocontrato $vocontrato
 * @return voDocumento
 */
function criaVODocumentoArquivoFisico($vodoc, $vocontrato,$caminhoOrigemLocal, $caminhoDestinoLocal){
    $nmarquivoDestino = "PNCP_".$vocontrato->getCodigoTermoPadrao(true). "." . getExtensaoArquivo($caminhoOrigemLocal);
    $caminhoDestinoLocal .= $nmarquivoDestino;
    // Cenário A: Instanciando a partir do seu arquivo local do XAMPP
    $arquivoLocal = ObjetoArquivo::criarDeCaminhoLocal ( $caminhoOrigemLocal );
    if ($arquivoLocal) {
        if(file_exists($caminhoDestinoLocal)){
            throw new excecaoGenerica("Arquivo '$nmarquivoDestino' já existente.");
        }
        $log .= "<br>Processando arquivo local: " . $arquivoLocal->getNome ();
        // Define onde quer salvar a cópia dentro do servidor
        $destinoFinal = $caminhoDestinoLocal;
        if ($arquivoLocal->salvarEm ( $destinoFinal )) {
            $sucesso = true;
            $log .= "<br>Sucesso: O arquivo local foi copiado para o servidor em: " . $destinoFinal;
        } else {
            $log .= "<br>Erro ao copiar o arquivo local.";
        }
    }    
    $vodoc->link = $nmarquivoDestino;
    $dbdoc = new dbDocumento();
    $vodoc = $dbdoc->incluir($vodoc);
    //varDumpAdmin($log . "<br>" . $vodoc->getMensagemComplementarTelaSucesso());
    
    return array($vodoc, $sucesso, $log);
}

/**
 * cria componente vodoc para ser usado em qq tela
 * @param voDocumento $vodoc  
 * @param string $idcampodadoshidden
 * @param string $idcampoAparencia
 * @param string $chaveOpcionalListar
 * @return string
 */
function getComponenteHTMLManterVODOC($vodoc, $idcampodadoshidden, $idcampoAparencia, $chaveOpcionalListar=null){
    $varColecaoGlobalSetor = "_globalColecaoSetor";
    $imprimeColecaoVar = getColecaoComoVariavelJS(dominioSetor::getColecao(), $varColecaoGlobalSetor);    

    $jsLupa = $imprimeColecaoVar . "\n" . "function transferirDadosDocumento(sq, cdSetor, ano, tpDoc, cdDocSEI){
	var chave = ano
	+ CD_CAMPO_SEPARADOR +  cdSetor
	+ CD_CAMPO_SEPARADOR +  tpDoc
	+ CD_CAMPO_SEPARADOR +  sq
	+ CD_CAMPO_SEPARADOR +  cdDocSEI;
	var colecaoSetor= $varColecaoGlobalSetor;	
	document.getElementsByName('$idcampodadoshidden').item(0).value = chave;
	document.getElementsByName('$idcampoAparencia').item(0).value = formatarCodigoDocumento(sq, cdSetor, ano, tpDoc, colecaoSetor);
    }";
    
    //para o caso de ter que preencher o valor
    if($vodoc!=null && $vodoc->isDocValido()){
        $sq = complementarZerosAEsquerda($vodoc->sq);
        $cdSetor = $vodoc->cdSetor;
        $ano = $vodoc->ano;
        $tpdoc = $vodoc->tp;
        $jsLupa .= "\n transferirDadosDocumento('$sq', '$cdSetor', '$ano', '$tpdoc', '');";
    }
    
    $retorno .= getInputHidden($idcampodadoshidden, $idcampodadoshidden);    
    $strlink = "";
    if(isAtributoValido($chaveOpcionalListar)){
        $strlink = "&chave=$chaveOpcionalListar";
    }
    
    $arrBorracha = array($idcampodadoshidden, $idcampoAparencia);    
    $retorno .= getInputText($idcampoAparencia, $idcampoAparencia, "","camporeadonly",15, null, "readonly")
    . getLinkPesquisa("../documento/index.php?" . constantes::$ID_REQ_PERMITE_BOTAO_GERAL_LUPA . "=S$strlink")
    . getBorracha($arrBorracha);
    
    $retorno .= getTagHtmlJavaScript($jsLupa);
    return $retorno;    
}

?>