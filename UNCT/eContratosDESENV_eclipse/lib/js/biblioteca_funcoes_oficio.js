/*
 Descricao:
 - Contem funcoes para tratamento de documentos/oficios

 Dependencias:
 - biblioteca_funcoes_text.js
*/

function abrirArquivo(pNmCampoLinkDoc, pIsMenuSistema){		
	var linkDoc = document.getElementById(pNmCampoLinkDoc).value;
	abrirArquivoLink(linkDoc, pIsMenuSistema);
}

function abrirArquivoLink(pLinkDoc, pIsMenuSistema){
	var pPaginaAlternativa = "";
	if(pIsMenuSistema){
		pPaginaAlternativa = "funcoes/abrir_windowsexplorer.php"; 
	}else{
		pPaginaAlternativa = "../abrir_windowsexplorer.php";
	}
	
	//alert(pLinkDoc);
	var url = pPaginaAlternativa + "?comando=" + pLinkDoc;
    window.open(url,'_blank');
}

function abrirArquivoCliente(pNmCampoLinkDoc, pIsMenuSistema){
	var linkDoc = document.getElementById(pNmCampoLinkDoc).value;
	abrirArquivoLinkCliente(linkDoc, pIsMenuSistema);
}

function abrirArquivoLinkCliente(pLinkDoc, pIsMenuSistema){	
	var pPaginaAlternativa = "";
	if(pIsMenuSistema){
		pPaginaAlternativa = "funcoes/download_arquivo.php"; 
	}else{
		pPaginaAlternativa = "../download_arquivo.php";
	}
		
    var url = pPaginaAlternativa + "?arquivo=" + pLinkDoc;
    window.open(url,'_blank');
}

/**
 * 
 * @param cdSetor
 * @returns
 * @deprecate
 * 
 */
function getDescricaoSetor(cdSetor){
	alert("FUNCAO DEPRECIADA");
}

/**
 * @param cd
 * @param colecaoCdDS
 * @returns
 * 
 * Esse metodo diferencia do metodo acima porque aceita uma colecao de setores
 * geralmente determinada pelo servidor PHP, que pode sofrer constantes atualizacoes
 */
function getDescricaoChaveDS(cd, colecaoCdDS){	
	var retorno = cd;	
	if(colecaoCdDS[cd] != null){
		retorno = colecaoCdDS[cd];
	}
	return retorno;	
}

function formatarCodigoContrato(cd, ano, tipo, cdEspecie, SqEspecie, separador){
	str = "";
	conector = "";
	if(separador == null){
		separador = "-";
	}

	if(tipo != null && tipo != ""){
		str = str + conector + tipo;
		conector = " ";
	}
	
	if(cd != null && cd != ""){
		str = str + conector + completarNumeroComZerosEsquerda(cd, TAMANHO_CODIGOS_DOCUMENTOS);
		conector = separador;
	}

	if(ano != null && ano != ""){
		str = str + conector + ano.substr(2,2);
		conector = ".";
	}

	if(cdEspecie != null && cdEspecie != "" && cdEspecie != 'CM'
		&& SqEspecie != null && SqEspecie != ""){
		str = str + "_" + SqEspecie + cdEspecie;
		conector = separador;
	}

	return str;	
}

function formatarCodigoDocumento(sq, cdSetor, ano, tpDoc, colecaoSetor, separador, isContrato=false){
	var str = "";
	var conector = "";
	if(separador == null){
		separador = "-";
	}
	if(cdSetor != null && cdSetor != ""){
		//str = str + conector + getDescricaoSetor(cdSetor);
		if(colecaoSetor == null){
			exibirMensagem("Coleção dos Setores indefinida.");
		}
		str = str + conector + getDescricaoChaveDS(cdSetor,colecaoSetor);
		conector = " ";
	}

	if(tpDoc != null && tpDoc != ""){
		//mascara para o documento PAAP
		if(tpDoc == "PE"){
			tpDoc = "PAAP";
		}
			
		str = str + conector + tpDoc;
		conector = " ";
	}
	
	if(sq != null && sq != ""){
		str = str + conector + completarNumeroComZerosEsquerda(sq, TAMANHO_CODIGOS_DOCUMENTOS);
		conector = separador;
	}

	if(ano != null && ano != ""){
		str = str + conector + ano.substr(2,2);
		conector = separador;
	}
	
	if(isContrato){
		str = str.replaceAll(" ", ".");
	}
			
	return str;	
}

function formatarNomeDocumento(sq, cdSetor, ano, tpDoc, complemento, colecaoSetor){	
	if(sq == "")
		sq = "XXX";	
	
	var str = formatarCodigoDocumento(sq, cdSetor, ano, tpDoc, colecaoSetor);	
	if(complemento != ""){
		complemento = complemento.replace("\"", "_");
		complemento = complemento.replace("/", "_");
		str = str  + complemento;
	}
	
	return str;	
}

function getExtensaoDocumento(tpDoc) {
	retorno = ".docx";
	if(tpDoc == 'PC' || tpDoc == 'CA' || tpDoc == 'LC')
		retorno = ".xlsx";
	else if(tpDoc == 'LE' || tpDoc == 'PU' || tpDoc == 'PP' || tpDoc == 'DC' || tpDoc == 'CT')
		retorno = ".pdf";
	
	return retorno;	
}

function getExtensaoDocumentoUpload(nmArquivo) {
	var retorno = null;
	try{
		var lArray = nmArquivo.split(".");
		var retorno = "."+lArray[lArray.length -1];
	}catch(ex){
		;
	}	
	return retorno;	
}

function isExtensaoArquivoValida(nmArquivo, extensao) {
	nmArquivo = nmArquivo.toUpperCase();
	extensao = extensao.toUpperCase();
	return nmArquivo.indexOf(extensao) != -1;	
}

function isCampoLinkSEIValido(idCampoLinkSEI){
	//biblio.principal
	var campoLinkSEI = getElementByIdValido(idCampoLinkSEI);
	var validarLinkSEI = campoLinkSEI != null && isAtributoValido(campoLinkSEI.value);
	if(validarLinkSEI){
		var linkSEI = campoLinkSEI.value;
		var strbusca = "https://";
		var isLinkErrado = !existeString1EmString2(strbusca,linkSEI,false,true);
		if(isLinkErrado){
			exibirMensagem("O campo deve conter o linkSEI do documento obtido ao clicar no 'LINK PARA ACESSO DIRETO' no doc SEI selecionado!");
			campoLinkSEI.value = "";
			campoLinkSEI.focus();		
			return false;
		}
	}
	return true;
}