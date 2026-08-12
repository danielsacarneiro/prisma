/*
 Descrição:
 - Contém todas as mensagens e funções de apoio utilizadas pelas 
   demais bibliotecas
 - Deve ser incluída em todas as JSPs

 Dependências:
 - nenhuma
*/

// Constantes
ID_LUPA = "lupa";
CD_SITUACAO_DEMANDA_EM_ANDAMENTO = "3";
CD_SITUACAO_DEMANDA_A_REVISAR = "6";
TAMANHO_CODIGOS = 5;
TAMANHO_CODIGOS_DOCUMENTOS = 3;
CD_CAMPO_SUBSTITUICAO = "[[*]]"; // Deve ser igual à constante br.gov.pe.sefaz.sfi.util.Constantes.CD_CAMPO_SUBSTITUICAO
CD_CAMPO_SUBSTITUICAO_MSGUSR = "#?#"; // Deve ser igual à constante br.gov.pe.sefaz.sfi.util.Constantes.CD_CAMPO_SUBSTITUICAO_MSGUSR

//CD_CAMPO_SEPARADOR = "[[*]]";
CD_CAMPO_SEPARADOR = "*";
CD_CAMPO_SEPARADOR_AUX = "[[**]]";

CD_CARACTERE_CORINGA_BD = '%';
CD_CARACTERE_CORINGA_USR = '*';
CD_CARACTERE_CORINGA_SIMPLES_USR = '?';

CD_OPCAO_NENHUM = "opcao_nenhum";
CD_OPCAO_TODOS = "opcao_todos";

CD_VERDADEIRO = "S";
CD_FALSO = "N";

NM_JANELA_AUXILIAR = "janelaAuxiliar";
ID_LINK_FRAMEWORK = "lnkFramework";
ID_BOTAO_LIMPARCAMPO = "btt_limparcampo";
IN_CONTENT_TYPE_APP_OCTETSTREAM = "in_content_type_app_octetstream";

TP_DISPOSITIVO_ACESSO_DESKTOP = "D";
TP_DISPOSITIVO_ACESSO_TABLET = "T";
TP_DISPOSITIVO_ACESSO_CELULAR = "C";

ID_REQ_EVENTO = "evento";
ID_REQ_ID_CONTEXTO_SESSAO = "id_contexto_sessao";
ID_REQ_ID_SESSAO = "id_sessao";
ID_REQ_CD_USUARIO = "cd_usuario";
ID_REQ_CD_MENU = "cd_menu";
ID_REQ_IN_AMBIENTE_TESTE_SELENIUM = "in_ambiente_teste_selenium";
ID_REQ_CD_TIPO_REDE_ACESSO_PARA_SIMULACAO = "cd_tipo_rede_acesso_para_simulacao";
ID_REQ_NM_PATH_SERVLET_ANTERIOR = "nm_path_servlet_anterior";
ID_REQ_IN_JANELA_AUXILIAR = "in_janela_auxiliar";
ID_REQ_IN_SEM_BOTAO_SELECIONAR_JANELA_AUXILIAR = "in_sem_botao_selecionar_janela_auxiliar";
ID_REQ_IN_FORMULARIO_SUBMETIDO = "in_formulario_submetido";
ID_REQ_CD_ANCORA = "cd_ancora";
ID_REQ_NM_CAMPO_FOCO_ATUAL = "nm_campo_foco_atual";
ID_REQ_DT_HOJE = "dt_hoje_framework";
ID_REQ_HR_HOJE = "hr_hoje_framework";
ID_REQ_QT_REGISTROS_PAGINA = "qt_registros_pagina";
ID_REQ_IN_LIMPAR_UNIDADE_ALOCACAO_SELECIONADA = "in_limpar_unidade_alocacao_selecionada"; // Deve ser igual à constante br.gov.pe.sefaz.sfi.util.web.ProcessadorRequisicao.ID_REQ_IN_LIMPAR_UNIDADE_ALOCACAO_SELECIONADA
ID_REQ_NM_DISPOSITIVO_ACESSO = "nm_dispositivo_acesso";
ID_REQ_TP_DISPOSITIVO_ACESSO = "tp_dispositivo_acesso";

NM_PR_MONTAR_MENU_ACESSO="PRMontarMenuAcesso";

// Variáveis
var isNS4 = (document.layers) ? true : false;
var isNS6 = (!document.all && document.getElementById) ? true : false;
var isNS71	= isNS6 && ((typeof document.designMode) != "undefined");
var isIE4 = (document.all && !document.getElementById) ? true : false;
var isIE5 = (document.all && document.getElementById) ? true : false;
var isIE = (navigator.userAgent.indexOf("MSIE") != -1) ? true : false;
var isChrome = (navigator.userAgent.indexOf("Chrome") != -1) ? true : false;
var isOPR = (navigator.userAgent.indexOf("Opera") != -1) ? true : false;

window.onunload = tratarUnload;
window.onerror = tratarErroFatal;

// Integração com a biblioteca jsTrace.js
// Para utilizar, basta importar jsTrace.js na JSP e invocar a função trace em qualquer ponto do código.
// Exemplo: trace("Chamou evento onclick");
var trace;
if (typeof(jsTrace) != 'undefined'){
	trace = function(msg) {
		jsTrace.send(msg);
	};
} else {
  trace = function(){};
}

// Funcao "dummy"
function dummy() {
	return;
}

function exibirInformacao(pMensagem, pFuncaoCallBack) {
	pMensagem = "[INFORMAÇÃO] " + pMensagem;
	exibirMensagem(pMensagem, pFuncaoCallBack);	
}
// Exibe uma mensagem pop-up no browser
function exibirMensagem(pMensagem, pFuncaoCallBack) {
	if (pFuncaoCallBack == null) {
		alert(pMensagem);
	} else {
		
		var mbxMensagemAlerta = {
				type: "alert",
				title: "Alerta",
				text: pMensagem,
				drag: true,
				modal: true,
				width: 600,
				top: 100,
				eventHandler: pFuncaoCallBack	
			};
		var md = new ModalWindow();
		md.open(mbxMensagemAlerta);
	}
}

function tratarErroFatal(pMsg, pURL, pLinha) {
	if ((isNS4 || isNS6 || isNS71) && (pLinha == 0) && (pMsg == "setting a property that has only a getter")) {
		// Desprezar erro que ocorre no Firefox, ao definir window.onerror, dentro do ambiente de teste do Selenium
		return;
	}

	campoIndicadorJanelaAuxiliar = eval("document.frm_principal." + ID_REQ_IN_JANELA_AUXILIAR);
	if (campoIndicadorJanelaAuxiliar != null && campoIndicadorJanelaAuxiliar.value == CD_VERDADEIRO) {
		exibirMensagem(mensagemGlobal(8) + "\n" + mensagemGlobal(10) + "\n\nMensagem:" + pMsg + "\nLinha:" + pLinha);
	} else {
		exibirMensagem(mensagemGlobal(8) + "\n" + mensagemGlobal(9) + "\n\nMensagem:" + pMsg + "\nLinha:" + pLinha);
	}
}

function tratarUnload() {
	ocultarMensagemAguarde();
}

function isCampoEditavel(pCampo){
	return pCampo != null && !(pCampo.disabled || pCampo.readonly);
}

function getElementByIdValido(pIdCampo, comMsg=false){
	var campo = null;
	try{
		campo = document.getElementById(pIdCampo);
	}catch(ex){
		;
	}
	if(campo == null && comMsg){
		exibirMensagem("Campo '"+pIdCampo+"' nulo.");
	}
	
	return campo;
}

function limparCampoFormularioEConti(elementparam){
	var element = elementparam;
	if(Array.isArray(elementparam)){
		var i=0;
		for(i=0;i<elementparam.length;i++){					
			var elementemp = elementparam[i];				
			limparCampoFormularioEConti(elementemp);
		}
	}else{
		if(element.type == 'select-one'){
			element[0].selected = true;
		}else if(element.type == 'checkbox'){		
			element.checked = false;				
		}else {		
			element.value='';
		}
	}		
}

function tornarCampoObrigatorio(campoForm, pIsRequired){
	//pIsRequired == true, o campocheckbox de responsabilidade NAO foi setado
	try{
		var validar = pIsRequired;				
		/*var isCampoObrigatorioDefault = element.required;
		var validar = isCampoObrigatorioDefault && pIsRequired;
		element.required = validar;*/	
		var classAlinhado = "alinhadodireita";
		var isAlinhadoDireita = campoForm.className.indexOf(classAlinhado) != -1; 
		var classFinal = "campoobrigatorio";
		if(!validar){
			classFinal="camponaoobrigatorio";
		}
		
		if(isAlinhadoDireita){
			classFinal = classFinal + classAlinhado;
		}
		
		campoForm.className = classFinal;
		campoForm.required = validar;
	}catch(ex){
		exibirMensagem ("Verifique o campo que deseja manter obrigatório ou não| " + ex.error);
	}
	/*if(campoForm.type="checkbox"){
		alert(campoForm.id + "|" + campoForm.name + "|" + campoForm.required);
	}*/
}

function tornarCampoReadOnly(campoForm, pIsReadOnly, pIsRequired, pIsAlinhadoDireita){
	campoForm.readOnly = pIsReadOnly;
	
	var complementoClasse = "";
	if(pIsAlinhadoDireita){
		complementoClasse = "alinhadodireita";
	}

	var classe = "camponaoobrigatorio";
	if(pIsReadOnly){
		classe="camporeadonly";
	}else{
		classe = "camponaoobrigatorio";
		if(pIsRequired)
			classe = "campoobrigatorio";		
	}
	
	var nmClasse = classe+complementoClasse;
	//alert(campoForm.name + " " + nmClasse);
	campoForm.className= nmClasse;
}

function tornarRequiredCamposColecaoFormulario(colecaoIDCampos, pIsRequired, pExibirAlertErro = false){	
	for(i=0;i<colecaoIDCampos.length;i++){					
		id = colecaoIDCampos[i];		
		//element = document.getElementById(id);
		element = getCampoIdCompostoValido(id);
		//alert(id + " " + pIsRequired);
		if(element != null){			 
			tornarCampoObrigatorio(element, pIsRequired);
			//alert(element.name);
		}
		
		if(pExibirAlertErro){
			alert(element.id + " " + pIsRequired);
		}
	}
}

function tornarReadOnlyCamposColecaoFormulario(colecaoIDCampos, pIsReadOnly, pIsRequired,pIsAlinhadoDireita){	
	for(i=0;i<colecaoIDCampos.length;i++){					
		id = colecaoIDCampos[i];		
		element = document.getElementById(id);
		//alert(id);
		if(element != null){			 
			tornarCampoReadOnly(element, pIsReadOnly, pIsRequired, pIsAlinhadoDireita);
		}
		//alert(element.id + " " + pIsRequired);
	}
}

function esconderDivVarios(pColecaoCampoDiv, pColecaoIDCamposRequired, pEsconder){
	if(pColecaoCampoDiv != null){
		if(Array.isArray(pColecaoCampoDiv)){
			for(var i=0; i < 3;i++){
				alert(1);
				campo = pColecaoCampoDiv[i];
				esconderDiv(campo, pColecaoIDCamposRequired, campo.style.display=='');
			}	
		}else{
			esconderDiv(pColecaoCampoDiv, pColecaoIDCamposRequired, pEsconder);
		}
	}
}

function esconderDiv(pCampoDiv, pColecaoIDCamposRequired, pEsconder){
	validarCamposRequired = pColecaoIDCamposRequired != null;
	if(pEsconder){
		pCampoDiv.style.display = "none";
		if(validarCamposRequired){
			//alert("tornar campo NAO obrigatorio");
			tornarRequiredCamposColecaoFormulario(pColecaoIDCamposRequired, false);
		}
	}else{
		pCampoDiv.style.display = "";
		if(validarCamposRequired){
			//alert("tornar campo obrigatorio");
			tornarRequiredCamposColecaoFormulario(pColecaoIDCamposRequired, true);
		}
	}
}

function limparCamposColecaoFormularioPorNome(colecaoNameCampos){
	var i=0;
	var name = "";
	//alert(colecaoNameCampos);
	for(i=0;i<colecaoNameCampos.length;i++){					
		name = colecaoNameCampos[i];
		//alert(name);
		if(isAtributoValido(name)){
			try{
				element = eval(name);
				limparCampoFormularioEConti(element);
			}catch(ex){;}			
		}
	}
}

function limparCamposColecaoFormulario(colecaoIDCampos){
	var i=0;
	for(i=0;i<colecaoIDCampos.length;i++){					
		id = colecaoIDCampos[i];
		//element = document.getElementById(id);
		element = getCampoIdCompostoValido(id);
		
		limparCampoFormularioEConti(element);
	}
}

function limparCamposColecaoDeCamposFormulario(colecaoCampos){	
	if(colecaoCampos.length == 1){
		colecaoCampos[0].value='';
	}else{
		var i=0;
		for(i=0;i<colecaoCampos.length;i++){					
			element = colecaoCampos[i];				
			limparCampoFormularioEConti(element);
		}
	}	
}

function limpaCampoDiv(pNmCampoDiv){
	objectResult = document.getElementById(pNmCampoDiv);
	objectResult.innerHTML = "";
}

function limparFormularioGeral(pArrayIDCamposExcecao){	

	if(pArrayIDCamposExcecao == null){
		frm_principal.reset();
	}
	
	for(i=0;i<frm_principal.length;i++){		
					
		var element = frm_principal.elements[i];		
		//retira os campos que nao serao resetados
		var name = element.name;
		var naoValidar = element.name == "cdAtrOrdenacao" 
						|| element.name == "qtdRegistrosPorPag" 
						|| element.name == "utilizarSessao"
						|| element.name == "consultar"
						//|| element.name == "cdHistorico"							
						|| element.name == "lupa"
						|| element.name == "rdb_consulta"
						|| element.name == "funcao"	
						|| element.name == "cdOrdenacao"
						|| element.name == "nmAtrInFiltroOculto";
		
		/*if(name == "ct_tipo"){
			alert(name + " indice colecao:" + pArrayIDCamposExcecao.indexOf(name));
		}*/
		var isExcecao = pArrayIDCamposExcecao!=null  && pArrayIDCamposExcecao.indexOf(name) != -1;
		/*if(name == "ct_tipo"){
			if(isExcecao){
				alert("excecao");
			}else{
				alert("nao eh excecao");
			}
		}*/
		
		if(!naoValidar && !isExcecao){
			//alert(element.type);
			limparCampoFormularioEConti(element);
		}/*else{
			alert("tipo:" + element.type + " - nome:" + element.id);
		}*/
		
	}
}

// Confirma a execução de uma operação. Se pTexto for nulo, será exibida uma mensagem padrão de confirmação.
function solicitarConfirmacao(pTexto, pFuncaoCallBack) {
	var mensagem;

	if (pTexto == null) {
		mensagem = mensagemGlobal(3);
	} else {
		mensagem = pTexto;
	}	

	if (pFuncaoCallBack == null){
		resposta = window.confirm(mensagem);
		return resposta;
	} else {
		var mbxMensagemConfirmacao = {
				type: "confirm",
				title: "Confirmação",
				text: mensagem,
				drag: true,
				modal: true,
				width: 600,
				top: 100,
				eventHandler: pFuncaoCallBack	
			};
		var md = new ModalWindow();
		md.open(mbxMensagemConfirmacao);
	}
}

// Verifica se um elemento HTML é válido
function isElementoValido(pNmElemento) {
	var elemento = eval(pNmElemento);

	if (elemento == null) {
		return false;
	} else {
		return true;
	}
}

// Retorna a quantidade de itens com determinado id.
function getQtElementos(pIdElemento) {
	r = eval(pIdElemento);

	// não existe nenhum elemento com o id informado
	if (r == null) {
		return 0;
	} else {
		if (r.length == null) {
			return 1;
		} else {
			return r.length;
		}
	}
}

// Verifica se o campo está vazio
function isCampoVazio(pCampo, pComMensagem) {
	if (trim(pCampo.value) == "") {
		if (pComMensagem) {
			pCampo.select();
			exibirMensagem(mensagemGlobal(2));
			pCampo.focus();
		}
		return true;
	} else {
		return false;
	}
}

// Verifica se o campo tem coringa
function isCampoComCoringa(pCampo) {
	var str = pCampo.value;

	if (str.indexOf(CD_CARACTERE_CORINGA_BD) > -1 ||
		str.indexOf(CD_CARACTERE_CORINGA_USR) > -1) {
		return true;
	} else {
		return false;
	}
}

// Verifica se a tecla digitada trata-se de uma tecla funcional
function isTeclaFuncional(pEvento, pIgnorarBackSpace, pIgnorarDelete) {
	var retorno = false;

	if (pEvento != null) {
		keyCode = pEvento.keyCode;
		//alert(keyCode);
		
		switch(keyCode) {
			case 8  : // backspace
				if (pIgnorarBackSpace) {
					retorno = false;
				} else {
					retorno = true;
				}
				break; 
			case 9  : retorno = true;break; //
			case 13 : retorno = true;break; //enter
			case 16 : retorno = true;break; //
			case 18 : retorno = true;break; //alt
			case 17 : retorno = true;break; //
			case 27 : retorno = true;break; //esc
			case 35 : retorno = true;break; //
			case 36 : retorno = true;break; //
			case 37 : retorno = true;break; //
			case 38 : retorno = true;break; //
			case 39 : retorno = true;break; //
			case 40 : retorno = true;break;	//
			case 46 : // delete
				if (pIgnorarDelete) {
					retorno = false;
				} else {
					retorno = true;
				}
		}
	}

	return retorno;
}

function isBotaoFramework(pBotao) {
	nome = pBotao.name;
	id = pBotao.id;
	
	if (nome == "btt_reset" ||
		nome == "btt_filtro" ||
		nome == "btt_favoritos" ||
		nome == "btt_help" ||
		nome == "btt_encerrarsessao" ||
		nome == "btt_menuprincipal" ||
		id == "btt_combo_favoritos") {
		return true;
	} else {
		return false;
	}
}

function isTeclaAtalhoFramework(pTecla) {
	if (pTecla == "1" ||
		pTecla == "2" ||
		pTecla == "3" ||
		pTecla == "4" ||
		pTecla == "u" ||
		pTecla == "q" ||
		pTecla == "x") {
		return true;
	} else {
		return false;
	}
}

function selecionarCampo(pCampo){
	if (!isAcessoMovel()) {
		pCampo.select();
	}
}

// Limpa um campo
function limparCampo(pCampo) {
	try {
		pCampo.value = "";
	} catch(er) {
	}
}

function habilitarCamposPorNome(pColecaoNmObjetosFormContrato, pHabilitar) {
	tam = pColecaoNmObjetosFormContrato.length;	
	for(i=0; i<tam;i++){
		nmCampo = pColecaoNmObjetosFormContrato[i];		
		camposForm = document.getElementsByName(nmCampo);
		
		/*alert(camposForm[0].name);
		habilitarCampos(camposForm, true, pHabilitar);*/
				
		for(k=0; k<camposForm.length;k++){
			campo = camposForm[k];
			//alert(campo);
			if(pHabilitar){				
				habilitarCampoElementoMais(campo, true, true);
			}else{
				habilitarCampoElementoMais(campo, true, false);
			}
		}
	}	
}

function habilitarCampos(pCampos, pHabilitar, pIsObrigatorio) {
	var tam =  pCampos.length;
	if(tam ==1){
		habilitarElementoMais(pCampos.id, pHabilitar, pIsObrigatorio);		
	}else {
		for (var i = 0; i < pCampos.length; i++) {
			campo = pCampos[i];
			habilitarElementoMais(campo.id, pHabilitar, pIsObrigatorio);
		}
	}
}
function habilitarCampoElementoMais(pCampoElemento, pHabilitar, pIsObrigatorio, pIsReadonly) {
	//alert(pCampoElemento.value);
	return habilitarElementoMais(pCampoElemento.id, pHabilitar, pIsObrigatorio, pIsReadonly);
}

function habilitarElementoMais(pIdElemento, pHabilitar, pIsObrigatorio, pIsReadonly) {
	//alert(pIdElemento);
	elemento = eval(pIdElemento);
	
	if(pHabilitar){
		habilitarElemento(pIdElemento, pIsReadonly);
	}else{
		desabilitarElemento(pIdElemento, pIsReadonly);
		elemento.value = "";
	}	
	
	if(pIsObrigatorio){		
		//elemento.className = 'campoobrigatorio';		
		elemento.required = true;
	}else{
		//elemento.className = 'camponaoobrigatorio';
		elemento.required = false;
	}
}

function existeCampoComNome(pnome) {
  const elementos = document.getElementsByName(pnome);
  return elementos.length > 0;
}

function criarHiddenDinamicamente(id, name, value) {
  // 1. Criar o elemento input
  const inputHidden = document.createElement('input');
  // 2. Definir os atributos
  inputHidden.type = 'hidden';
  if (id) {
    inputHidden.id = id;
  }
  if (name) {
    inputHidden.name = name;
  }
  if (value !== undefined) {
    inputHidden.value = value;
  }
  // Retornar o elemento criado (o chamador da funÃ§Ã£o decidirÃ¡ onde adicionÃ¡-lo ao DOM)
  return inputHidden;
}

/**
 * a completar!!!
 */
function habilitarCampoComMudancaClasse(idCampoTexto, idCheckbox, pvalorOriginal=null, pManterVazioAposSelecionado=false, pvlOpcionalSeChecado=null) {
  const campoTexto = document.getElementById(idCampoTexto);
  const checkbox = document.getElementById(idCheckbox);
  const classeOriginal = campoTexto ? campoTexto.className : ''; // Armazena a classe original
  const requireOriginal = campoTexto ? campoTexto.required : false; // Armazena a classe original
  const readonlyOriginal = campoTexto ? campoTexto.readOnly : false; // Armazena a classe original
  const classnamereadonly = "camporeadonly";
  const classnamenaoobrigatorio = "camponaoobrigatorio";
  
  var idCampoTextoClasseOriginal = idCampoTexto + "classe";
  var campoclasseOriginal = getElementByIdValido(idCampoTextoClasseOriginal); 
  //var vlAnterior =  campoTexto.value;
  if(campoclasseOriginal == null){
	var valor = campoTexto.className + "*" + campoTexto.readOnly + "*" + campoTexto.disabled + "*" + campoTexto.required;
	//alert(valor);
	campoclasseOriginal = criarHiddenDinamicamente(idCampoTextoClasseOriginal,idCampoTextoClasseOriginal, valor);	
	document.body.appendChild(campoclasseOriginal);
	//alert(campoclasseOriginal);
  }  
  
  if (campoTexto && checkbox) {    
      if (checkbox.checked) {
		//alert(1);
        campoTexto.className = classnamereadonly;
		//campoTexto.required = false;
		campoTexto.readOnly = true;
		
		if(pvlOpcionalSeChecado){
			campoTexto.value = pvlOpcionalSeChecado;
		}
      } else {
		var array = campoclasseOriginal.value.split("*");
		var classnovonome =  array[0]; // Restaura a classe original;
		var readonlny = array[1] === "true";
		var required = array[3] === "true"; 
		if(required){
			//isso pq se era readonly original, mas foi selecionado checkbox, quer dizer que eh pra mudar pra editavel
			//ainda que o original seja readonly
			classnovonome =  classnamenaoobrigatorio;
			readonlny = false;
		} 
		//alert(2);
		//alert(array[0] + "*" + array[1] + "*" + array[2]);
        campoTexto.className = classnovonome;
		campoTexto.readOnly = readonlny;
		campoTexto.disabled = array[2] === "true";		
		campoTexto.required = required;
		if(!pManterVazioAposSelecionado){
			campoTexto.value = pvalorOriginal;
		}else{
			campoTexto.value = '';
		}
      }

  } else {
    exibirMensagem("Um ou ambos os elementos com os IDs fornecidos nÃ£o foram encontrados.");
  }
}


function desabilitarElemento(pNmElemento, pIsReadonly) {
	elemento = eval(pNmElemento);
	if (elemento != null) {
		try {
			var nomeclass = elemento.className;
			var isDireita = nomeclass != null && nomeclass.indexOf("direita") != -1;
			//alert(isDireita);  
			if(pIsReadonly){
				elemento.readOnly = true;
				elemento.className = 'camporeadonly'
			}else{
				elemento.disabled = true;
			}
		} catch(er) {
		}
	}
}

function desabilitarElemento(pNmElemento, pIsReadonly) {
	elemento = eval(pNmElemento);
	if (elemento != null) {
		try {
			if(pIsReadonly){
				elemento.readOnly = true;
			}else{
				elemento.disabled = true;
			}
		} catch(er) {
		}
	}
}

function habilitarElemento(pNmElemento, pIsReadonly) {
	elemento = eval(pNmElemento);
	if (elemento != null) {
		try {
			if(pIsReadonly){
				elemento.readOnly = false;
			}else{
				elemento.disabled = false;
			}
		} catch(er) {
		}
	}
}


function ltrim(pString) {
	return pString.replace(/^\s*/, "")
}

function rtrim(pString) {
	return pString.replace(/\s*$/, "");
}

function trim(pString) {
	return rtrim(ltrim(pString));
}

//
// Set cookie value. Expiration date is optional
//
function setCookie(name, value, expire) {
	document.cookie = name + "=" + escape(value) + ((expire == null) ? "" : ("; expires=" + expire.toGMTString()));
}

//
// Retrieve cookie value
//
function getCookie(name) {
	var search = name + "=";
	if (document.cookie.length > 0) { // if there are any cookies
		offset = document.cookie.indexOf(search);
		if (offset != -1) { // if cookie exists
			offset += search.length;
			// set index of beginning of value
			end = document.cookie.indexOf(";", offset);
			// set index of end of cookie value
			if (end == -1) {
				end = document.cookie.length;
			}
			return unescape(document.cookie.substring(offset, end));
		}
	}
}

/**
 * ATE AGORA O REDIRECIONAR NAO FUNCIONOU
 */
function redirecionarJS(url, comVoltar=true) {	
	if(comVoltar){
		window.location.href = url;	
	}else{
		window.location.replace(url);
	}	
}

function getProtocoloWeb() {
	var url = window.location.toString();

	return url.substring(0, url.indexOf(":"))
}

function getNmHost() {
	var url = window.location.toString();
	var lArray = url.split("/");
	var lNmHost = lArray[2];

	lArray = lNmHost.split(":");
	lNmHost = lArray[0];
	
	return lNmHost;
}

function getNmPR() {
	var url = window.location.toString();
	var lArray = url.split("/");
	var lNmPR = lArray[4];

	return lNmPR;
}

function isAmbienteDesenvolvimento() {
	var url = window.location.toString();
	var resultado = false;
	
	if (url.substring(0, url.indexOf("8080")) || 
	    url.substring(0, url.indexOf("oceania")) || 
	    url.substring(0, url.indexOf("europa")) || 
	    url.substring(0, url.indexOf("asia")) || 
	    url.substring(0, url.indexOf("192.168"))) {
		resultado = true;
	}

	return resultado;
}

function montarURL(pNmContextoWeb, pNmPR, pQueryString, pNmHost) {
	var url = "";

	if (pNmHost == null || pNmHost == "") {
		url = "/" + pNmContextoWeb + "/" + pNmPR;
	} else {
		url = pNmHost + "/" + pNmContextoWeb + "/" + pNmPR;
	}
	
	if (pQueryString != null && pQueryString != "") {
		url = url + "?" + pQueryString;
	}

    return url;
}

function adicionarQueryStringURL(pUrl, pQueryString) {
	var url = "";
	
	if (pUrl.lastIndexOf("?") == -1) {
		caracterSeparador = "?";
	} else {
		caracterSeparador = "&";
	}

	url = pUrl + caracterSeparador + pQueryString;

	return url;
}

function getJanelaAuxiliar(pUrlJanela, pNmJanela, pInComToolBar, largura,altura) {
	if (isAcessoMovel()) {
		_abrirJanelaAuxiliarMovel(pUrlJanela, pNmJanela);
		return null;
	}
	
	var inComToolBar = "no";
	
	if (pInComToolBar) {
		inComToolBar = "yes";
	}
	
	var largura = screen.availWidth - 12; //720
	//var largura = screen.availWidth - 300; 

	var altura;
	if (!pInComToolBar) {
		altura = screen.availHeight - 51; //500
		//altura = screen.availHeight - 100; 
	} else {
		altura = screen.availHeight - 198; //98 fica igual a !pInComToolBar 
		//altura = screen.availHeight - 300; 
	}
	largura = 1200;
	altura = 500;	
	
	//var janelaAuxiliar = window.open(pUrlJanela, "_blank", "width=" + largura + ", height=" + altura +", menubar=no, scrollbars=yes, toolbar=" + inComToolBar +", status=yes, resizable=yes, left=0, top=0, screenX=0, screenY=0 name=" + pNmJanela);
	
	// Correção: Mova o parâmetro 'name' para dentro da string de opções
	var janelaAuxiliar = window.open(pUrlJanela, pNmJanela, "width=" + largura + ", height=" + altura + ", menubar=no, scrollbars=yes, toolbar=" + inComToolBar + ", status=yes, resizable=yes, left=0, top=0, screenX=0, screenY=0");	

	return janelaAuxiliar;
}

function getWindowOpener() {
	var janelaSuperior = null;
	
	if (isAcessoMovel()) {
		janelaSuperior = window.parent;
	} else {
		janelaSuperior = window.opener;
	}
	
	if (janelaSuperior && janelaSuperior === window) {
		janelaSuperior = null;
	}
	
	return janelaSuperior;
}

function fecharJanela() {
	var janelaSuperior = getWindowOpener();
	
	if (janelaSuperior != null && isAcessoMovel()) {
		janelaSuperior._fecharJanelaAuxiliarMovel();
		return;
	}
	
	window.close();
}

function getJanelaAuxiliarMovel() {
	return document.getElementById("janelaAuxiliarMovel");
}

var _janelaAuxiliarMovelElementos = null;

function _fecharJanelaAuxiliarMovel() {
	var janelaAuxiliar = getJanelaAuxiliarMovel();
	
	if (janelaAuxiliar == null) {
		return;
	}

	var body = document.body;

	if (_janelaAuxiliarMovelElementos != null) {
		for (var i = 0, j = _janelaAuxiliarMovelElementos.length; i < j; i++) {
			var dadosOriginaisElem = _janelaAuxiliarMovelElementos[i];
	
			dadosOriginaisElem[0].style.display = dadosOriginaisElem[1];
		}
		
		_janelaAuxiliarMovelElementos = null;
	}
	
	body.removeChild(janelaAuxiliar);
}

function _abrirJanelaAuxiliarMovel(pUrlJanela, pNmJanela) {
	var janelaAuxiliar = getJanelaAuxiliarMovel();
	
	if (janelaAuxiliar !== null) {
		_fecharJanelaAuxiliarMovel();
	}
	
	exibirMensagemAguardeAjax();

	janelaAuxiliar = document.createElement("iframe");
	janelaAuxiliar.src = pUrlJanela;
	janelaAuxiliar.name = pNmJanela;
	janelaAuxiliar.id = "janelaAuxiliarMovel";
	janelaAuxiliar.style.visibility = "hidden"
	
	var body = document.body;
	var bodyElems = body.children;
	
	janelaAuxiliar.onload = function() {
		if (_janelaAuxiliarMovelElementos !== null) {
			// Tratamento para o caso de refresh da página.
			return;
		}
		
		_janelaAuxiliarMovelElementos = [];
		
		// É necessário esconder todos os elementos porque o navegador nativo do Android 2.3
		// não suporta definir "overflow" (utilizado no document.documentElement).
		for (var i = 0, j = bodyElems.length; i < j; i++) {
			var elem = bodyElems[i];
			if (elem === janelaAuxiliar) continue;

			var elemStyle = elem.style;
			
			_janelaAuxiliarMovelElementos.push([ elem, elemStyle.display ]);
			
			elemStyle.display = "none";
		}
		
		ocultarMensagemAguardeAjax();
		
		this.style.background = "white";
		
		janelaAuxiliar.style.visibility = ""
	};

	body.appendChild(janelaAuxiliar);
}

var _nmJanelaAuxiliar = NM_JANELA_AUXILIAR;

function abrirJanelaAuxiliar(
	pUrlJanela
	, pInSubmeterCamposTextFormulario
	, pInComToolBar
	, pInSemParametrosFramework
	, pPerguntarFecharJanelaAnterior=true
	, pcomMsgSemContextoSessao=true) {
	var nova_jan = getWindowOpener();
	if (nova_jan != null) {
		var timeStamp = new Date();
		_nmJanelaAuxiliar = _nmJanelaAuxiliar + timeStamp.getTime();
	}
		
	var idSessao = "";
	var cdUsuario = "";
	var cdMenu = "";
	
	var caracterSeparador = null;
	if (pUrlJanela.lastIndexOf("?") == -1) {
		caracterSeparador = "?";
	} else {
		caracterSeparador = "&";
	}

	var urlJanela = pUrlJanela + caracterSeparador + "_nmJanelaAuxiliar=" + _nmJanelaAuxiliar + "&lupa=S";
	try{
		campoIdSessao = eval("document.frm_principal." + ID_REQ_ID_SESSAO);
		if (campoIdSessao != null) {
			idSessao = campoIdSessao.value;
		}
	
		campoCdMenu = eval("document.frm_principal." + ID_REQ_CD_MENU); 
		if (campoCdMenu != null) {
			cdMenu = campoCdMenu.value;
		}
	
		campoCdUsuario = eval("document.frm_principal." + ID_REQ_CD_USUARIO);
		if (campoCdUsuario != null) {
			cdUsuario = campoCdUsuario.value;
		}
	
		campoCdTipoRedeAcessoSimulacao = eval("document.frm_principal." + ID_REQ_CD_TIPO_REDE_ACESSO_PARA_SIMULACAO);
		if (campoCdTipoRedeAcessoSimulacao != null) {
			cdTipoRedeAcessoSimulacao = campoCdTipoRedeAcessoSimulacao.value;
		}
			
		//var urlJanela = pUrlJanela + caracterSeparador + "_nmJanelaAuxiliar=" + _nmJanelaAuxiliar + "&lupa=S"; 
	
		if (!pInSemParametrosFramework) {
			urlJanela += "&" + ID_REQ_IN_JANELA_AUXILIAR + "=S" + "&" +
				ID_REQ_ID_SESSAO + "=" + idSessao + "&" + 
				ID_REQ_CD_USUARIO + "=" + cdUsuario;
			
			if (campoCdTipoRedeAcessoSimulacao != null) {	
				urlJanela = urlJanela + "&" + ID_REQ_CD_TIPO_REDE_ACESSO_PARA_SIMULACAO + "=" + cdTipoRedeAcessoSimulacao;
			}
			
			var tpDispositivoAcesso = getTpDispositivoAcesso();
			if (tpDispositivoAcesso != null) {	
				urlJanela += "&" + ID_REQ_TP_DISPOSITIVO_ACESSO + "=" + tpDispositivoAcesso;
			}
			
			var nmDispositivoAcesso = getNmDispositivoAcesso();
			if (nmDispositivoAcesso != null) {	
				urlJanela += "&" + ID_REQ_NM_DISPOSITIVO_ACESSO + "=" + nmDispositivoAcesso;
			}
			
			var queryString = "";
			if (pInSubmeterCamposTextFormulario == true) {
				queryString = "&";
				elementos = document.forms.item(0).elements;
				for (var i = 0; i < elementos.length; i++) {
					if (elementos.item(i).type == "text") {
						queryString = queryString + elementos.item(i).name + "=" + elementos.item(i).value + "&";
					}
				}
			}
	
			urlJanela += queryString;
		}
	}catch(ex){
		if(pcomMsgSemContextoSessao){
			alert("Janela auxiliar aberta sem contexto sessão!");	
		}
	}

	//var janelaAuxiliar = getJanelaAuxiliar(urlJanela, _nmJanelaAuxiliar, pInComToolBar);
	//com o blank sempre vai abrir uma nova janela
	var janelaAuxiliar = getJanelaAuxiliar(urlJanela, "_blank", pInComToolBar);
	if (janelaAuxiliar != null) {
		janelaAuxiliar.focus();
		
		validarFechamentoJanelaPai(janelaAuxiliar, pPerguntarFecharJanelaAnterior);
		//getChamadaLinkJS(urlJanela, pPerguntarFecharJanelaAnterior);
	}
}

function validarFechamentoJanelaPai(janelaAuxiliar, pPerguntarFecharJanelaAnterior){
	var janelapai = null;
	if(janelaAuxiliar != null){
		janelapai = janelaAuxiliar.opener; 
	}
	
	var tempai = janelapai != null;
	//so permite fechar janela pai se o pai for popup
	var permiteFechamentoPai = tempai &&  isPopUPEconti(janelapai);
	var janelaAFechar = janelapai;

	if(!permiteFechamentoPai){
		//se a janela pai nao pode ser fechada, é a janela corrente que se deseja fechar
		janelaAFechar = window;
	}
	if(pPerguntarFecharJanelaAnterior && isPopUPEconti(janelaAFechar)){
		var confirmar = janelaAuxiliar.confirm("Deseja fechar a janela anterior?");
		if(confirmar){
			//alert(janelapai.name);
			janelapai.close();
		}
	}	
}

function isPopUPEconti(janela=null){
	if(janela == null){
		janela = window;
	}
	var retorno = false;
	//alert(window.name);
	var campolupa = janela.getElementByIdValido(ID_LUPA);
	retorno = campolupa != null && campolupa.value == "S";
	/*if (typeof window.innerWidth === 'number' && typeof window.innerHeight === 'number') {
		retorno = window.innerWidth != 0;
	}*/	
	return retorno;
}

function alterarUrlJanelaPrincipal(pUrlJanela, pInSubmeterCamposTextFormulario) {

	var idSessao = "";
	var cdUsuario = "";
	var cdMenu = "";

	campoIdSessao = eval("document.frm_principal." + ID_REQ_ID_SESSAO);
	if (campoIdSessao != null) {
		idSessao = campoIdSessao.value;
	}

	campoCdMenu = eval("document.frm_principal." + ID_REQ_CD_MENU); 
	if (campoCdMenu != null) {
		cdMenu = campoCdMenu.value;
	}

	campoCdUsuario = eval("document.frm_principal." + ID_REQ_CD_USUARIO);
	if (campoCdUsuario != null) {
		cdUsuario = campoCdUsuario.value;
	}

	campoCdTipoRedeAcessoSimulacao = eval("document.frm_principal." + ID_REQ_CD_TIPO_REDE_ACESSO_PARA_SIMULACAO);
	if (campoCdTipoRedeAcessoSimulacao != null) {
		cdTipoRedeAcessoSimulacao = campoCdTipoRedeAcessoSimulacao.value;
	}

	var caracterSeparador = "";
	if (pUrlJanela.lastIndexOf("?") == -1) {
		caracterSeparador = "?";
	} else {
		caracterSeparador = "&";
	}
	
	var queryString = "";
	if (pInSubmeterCamposTextFormulario == true) {
		queryString = "&";
		elementos = document.forms.item(0).elements;
		for (var i = 0; i < elementos.length; i++) {
			if (elementos.item(i).type == "text") {
				queryString = queryString + elementos.item(i).name + "=" + elementos.item(i).value + "&";
			}
		}
	}
	
	var urlJanela = pUrlJanela + caracterSeparador + ID_REQ_ID_SESSAO + "=" + idSessao + "&" + 
		ID_REQ_CD_USUARIO + "=" + cdUsuario + "&" + 
		ID_REQ_CD_MENU + "=" + cdMenu;
		
	if (campoCdTipoRedeAcessoSimulacao != null) {	
		urlJanela = urlJanela + "&" + ID_REQ_CD_TIPO_REDE_ACESSO_PARA_SIMULACAO + "=" + cdTipoRedeAcessoSimulacao;
	}
		
	urlJanela = urlJanela + queryString;

	window.location = urlJanela;
}

function abrirJanelaAjuda(pUrlJanela) {
	var janelaAjuda = getJanelaAuxiliar(pUrlJanela, "janelaAjuda", true);

	if (janelaAjuda != null) {
		janelaAjuda.focus();
	}
}

var mbxAguarde = {
		type: "wait",
		title: "",
		text: "",
		width: 97,
		top: 200,
		ok: false,
		modal: false,
		tooltip: ""
	};

var modalWindowAguarde = new ModalWindow();

function exibirMensagemAguarde() {
	window.status = mensagemGlobal(4);
	
	mbxAguarde.text = mensagemGlobal(4);
	mbxAguarde.tooltip = mensagemGlobal(17);
	mbxAguarde.top = document.body.scrollTop + (document.body.clientHeight / 2) - 20;
	
	modalWindowAguarde.open(mbxAguarde);
	
	setTimeout(ocultarMensagemAguarde, 120000);
}

function ocultarMensagemAguarde() {
	window.status = "";
	
	modalWindowAguarde.close();

	if (_nmBotaoAtivado != "") {
		// Habilita botão que iniciou transação
		botaoAtivado = eval("document.frm_principal." + _nmBotaoAtivado);
		if (botaoAtivado != null) {
			botaoAtivado.disabled = false;
			botaoAtivado.title = _nmTitleBotaoAtivado;
		}
	}

	// Habilita botões de ação da tela de mensagem ao usuário
	elementos = document.forms.item(0).elements;
	for (var i = 0; i < elementos.length; i++) {
		if (elementos.item(i).type == "button" &&
			elementos.item(i).name.indexOf("btt_pmu_acao_") > -1) {
			elementos.item(i).disabled = false;
		}
	}
}

var mbxAguardeAjax = {
		type: "wait",
		title: "",
		text: "",
		opacity: 0.0,
		width: 97,
		top: 200,
		ok: false,
		tooltip: ""
	};

var modalWindowAguardeAjax = new ModalWindow();
var inModalWindowAguardeAjaxVisivel = false;

function exibirMensagemAguardeAjax() {
	if (!inModalWindowAguardeAjaxVisivel) {
		mbxAguardeAjax.text = mensagemGlobal(4);
		mbxAguardeAjax.tooltip = mensagemGlobal(18);
		mbxAguardeAjax.top = document.body.scrollTop + (document.body.clientHeight / 2) - 20;
		modalWindowAguardeAjax.open(mbxAguardeAjax);
		inModalWindowAguardeAjaxVisivel = true;
	}
}

function ocultarMensagemAguardeAjax() {
	if (inModalWindowAguardeAjaxVisivel) {
		modalWindowAguardeAjax.close();
		inModalWindowAguardeAjaxVisivel = false;
	}
}

// Indica se o formulário já foi submetido. Após um history.back() está variável é sempre false.
var _inFormSubmetido = false;

// Nome e título do botão acionado no formulário.
var _nmBotaoAtivado;
var _nmTitleBotaoAtivado;

// Indica se algum botão que inicia uma transação foi ativado (Confirmar, etc...).
var _inBotaoOperacaoAtivado = false;

// Chamada quando se clica em qualquer botão do framework
// Se for o botão Confirmar, invoca setBotaoOperacaoAtivado
function setBotaoAtivado(pBotao) {
	if (pBotao == null) {
		_nmBotaoAtivado = "";
		_nmTitleBotaoAtivado = "";
		return;
	}

	_nmBotaoAtivado = pBotao.name;
	_nmTitleBotaoAtivado = pBotao.title;

	if (pBotao.name == "btt_confirmar" || pBotao.value == "Confirmar (c)") {
		setBotaoOperacaoAtivado(pBotao);
	}
}

// Verifica se existe no formulário um botão Confirmar
function existeBotaoOperacaoConfirmar() {
	var botao = document.getElementById("btt_confirmar");
	if (botao != null) {
		return true;
	} else {
		return false;
	}
}

// Deve ser chamada dentro da função JavaScript associada ao evento onClick de um botão que 
// dispara uma transação (processarXxxxxx), antes de chamar a função submeterFormulario
function setBotaoOperacaoAtivado(pBotao) {
	_inBotaoOperacaoAtivado = true;
}

// Deve ser chamada dentro da função JavaScript que submete o formulário para atualizar a página, após chamar a função submeterFormulario
// Ex.: função chamada pelo evento onchange de um select, função chamada pelo evento onblur de um text
function setFormNaoSubmetido() {
	_inFormSubmetido = false;
}

// Deve ser chamada dentro da página que é exibida quando um botão de operação é ativado e a operação é concluída com sucesso
function setOperacaoConcluidaComSucesso() {
	var today = new Date();
	var expires = new Date();
	expires.setTime(today.getTime() + 1000*60*60*24*365);
	setCookie("sfi.in_operacao_sucesso", CD_VERDADEIRO, expires);
}

// Deve ser chamada dentro da página que é exibida quando um botão de operação é ativado e a operação é concluída sem sucesso
function setOperacaoConcluidaSemSucesso() {
	var today = new Date();
	var expires = new Date();
	expires.setTime(today.getTime() + 1000*60*60*24*365);
	setCookie("sfi.in_operacao_sucesso", CD_FALSO, expires);
}

// Submete o formulario principal
function submeterFormulario(pAcao, pEvento, pInNaoExibirMensagemAguarde) {
	
	document.frm_principal.target = "";
	
	if (!pInNaoExibirMensagemAguarde) {
		exibirMensagemAguarde();
	}

	// Trata ressubmissão de formulários
	if (existeBotaoOperacaoConfirmar() || _inBotaoOperacaoAtivado) {

		var campoInFormularioSubmetido = eval("document.frm_principal." + ID_REQ_IN_FORMULARIO_SUBMETIDO);
		
		if (_inFormSubmetido) {
			if (_inBotaoOperacaoAtivado) {
				// Um botão de operação foi ativado mas a requisição foi interrompida pelo usuário.

				var inPermitirRessubmissaoFormularioAposInterrupcao = true;
				try {
					inPermitirRessubmissaoFormularioAposInterrupcao = isRessubmissaoFormularioAposInterrupcaoPermitida();
				} catch(er) {
				}

				if (inPermitirRessubmissaoFormularioAposInterrupcao) {
					if (!solicitarConfirmacao(mensagemGlobal(5))) {
						document.body.style.cursor = "default";
						ocultarMensagemAguarde();
						_inBotaoOperacaoAtivado = false;
						return;
					}
				} else {
					exibirMensagem(mensagemGlobal(19));
					document.body.style.cursor = "default";
					ocultarMensagemAguarde();
					_inBotaoOperacaoAtivado = false;
					return;
				}
			} else {
				exibirMensagem(mensagemGlobal(6));
			}
		
		} else {
			
			if (campoInFormularioSubmetido != null) {
				var inFormularioSubmetido = campoInFormularioSubmetido.value;
		
				if (inFormularioSubmetido == CD_VERDADEIRO && _inBotaoOperacaoAtivado) {
					// O formulário já foi submetido anteriormente e um botão de operação foi ativado na mesma página.
					
					var inOperacaoSucesso = getCookie("sfi.in_operacao_sucesso");
					
					if (inOperacaoSucesso == CD_VERDADEIRO) {
						// A operação anterior foi concluída com sucesso.

						var inPermitirRessubmissaoFormulario = true;
						try {
							inPermitirRessubmissaoFormulario = isRessubmissaoFormularioPermitida();
						} catch(er) {
						}
						
						if (inPermitirRessubmissaoFormulario) {
							if (!solicitarConfirmacao(mensagemGlobal(7))) {
								document.body.style.cursor = "default";
								ocultarMensagemAguarde();
								_inBotaoOperacaoAtivado = false;
								return;
							}

						} else {
							exibirMensagem(mensagemGlobal(14));
							document.body.style.cursor = "default";
							ocultarMensagemAguarde();
							_inBotaoOperacaoAtivado = false;
							return;
						}
					}
				}
			}
		}

		_inBotaoOperacaoAtivado = false;
		_inFormSubmetido = true;
		if (campoInFormularioSubmetido != null) {
			campoInFormularioSubmetido.value = CD_VERDADEIRO;
		}
	}

	document.frm_principal.action = pAcao;

	evento = eval("document.frm_principal.evento");
	if (evento != null) {
		evento.value = pEvento;
	}

	document.frm_principal.submit();
	
	if (_nmBotaoAtivado != "") {
		botaoAtivado = eval("document.frm_principal." + _nmBotaoAtivado);
		if (botaoAtivado != null) {
			botaoAtivado.disabled = true;
		}
	}
}

// Submete o formulario principal
function submeterFormularioJanelaAuxiliar(pAcao, pEvento, pInNaoAbrirNovaJanelaAuxiliar) {

	if (!pInNaoAbrirNovaJanelaAuxiliar) {
		if (getWindowOpener() != null || pInNaoAbrirNovaJanelaAuxiliar === null) {
			var timeStamp = new Date();
			_nmJanelaAuxiliar = _nmJanelaAuxiliar + timeStamp.getTime();
		}
	}

	var janelaAuxiliar = getJanelaAuxiliar("", _nmJanelaAuxiliar);

	var caracterSeparador = "";
	if (pAcao.lastIndexOf("?") == -1) {
		caracterSeparador = "?";
	} else {
		caracterSeparador = "&";
	}
	
	document.frm_principal.target = _nmJanelaAuxiliar;
	document.frm_principal.action = pAcao + caracterSeparador + ID_REQ_IN_JANELA_AUXILIAR + "=" + CD_VERDADEIRO + "&_nmJanelaAuxiliar=" + _nmJanelaAuxiliar;

	evento = eval("document.frm_principal.evento");
	if (evento != null) {
		evento.value = pEvento;
	}

	naoUtilizarIdContextoSessao = eval("document.frm_principal.nao_utilizar_id_contexto_sessao");
	if (naoUtilizarIdContextoSessao != null) {
		naoUtilizarIdContextoSessao.value = CD_VERDADEIRO;
	}

	document.frm_principal.submit();
}

function ativarItemMenu(pAcao, pCdMenu, pInJanelaAuxiliar, pInComParametrosFramework) {
	elementos = document.forms.item(0).elements;
	for (var i = 0; i < elementos.length; i++) {
		if (elementos.item(i).type == "hidden"
			|| elementos.item(i).type == "text"
			|| elementos.item(i).type == "password"
			|| elementos.item(i).type == "file"
			|| elementos.item(i).type == "textarea"
			|| elementos.item(i).type == "radio"
			|| elementos.item(i).type == "select-one"
			|| elementos.item(i).type == "select-multiple") {
			if (elementos.item(i).name != ID_REQ_ID_SESSAO &&
				elementos.item(i).name != ID_REQ_CD_USUARIO &&
				elementos.item(i).name != ID_REQ_NM_PATH_SERVLET_ANTERIOR &&
				elementos.item(i).name != ID_REQ_IN_AMBIENTE_TESTE_SELENIUM &&
				elementos.item(i).name != ID_REQ_CD_TIPO_REDE_ACESSO_PARA_SIMULACAO &&
				elementos.item(i).name != ID_REQ_TP_DISPOSITIVO_ACESSO &&
				elementos.item(i).name != ID_REQ_NM_DISPOSITIVO_ACESSO) {
				elementos.item(i).value = "";
			}
		}
	}

	campoCdMenu = eval("document.frm_principal." + ID_REQ_CD_MENU); 
	if (campoCdMenu != null) {
		campoCdMenu.value = pCdMenu;
	}
	
	if (isURLServlet(pAcao)) {
		if (pInJanelaAuxiliar) {
			submeterFormularioJanelaAuxiliar(pAcao, "");
		} else {
			submeterFormulario(pAcao, "");
		}
	} else {
		if (pInJanelaAuxiliar) {
			if (pInComParametrosFramework) {
				abrirJanelaAuxiliar(pAcao, false, true, false);
			} else {
				abrirJanelaAuxiliar(pAcao, false, true, true);
			}
		} else {
			window.location = pAcao;
		}
	}
}

function isURLServlet(pAcao) {
	if (pAcao.indexOf("/sfi_") > -1) {
		return true;
	} else {
		return false;
	}
}

function limparCampoHistorico() {
	campoHistorico = eval("document.frm_principal.historico"); 
	if (campoHistorico != null) {
		campoHistorico.value = "";
	}
}

// Encerra Sessão (utilizada pelo GerenciadorMolduraCabecalho)
function encerrarSessao(pAcao) {
	if (solicitarConfirmacao(mensagemGlobal(11))) {
		submeterFormulario(pAcao, "");
	}
}

// Encerra Sessão usando certificado digital (utilizada pelo GerenciadorMolduraCabecalho)
function encerrarSessaoComCertificado(pAcao) {
	if (solicitarConfirmacao(mensagemGlobal(15))) {
		submeterFormulario(pAcao, "");
		window.open("", "_parent"); // Exigida para fechar o browser no firefox e netscape, quando este não permite fechar o browser em suas configurações locais.
		window.close();
	}
}

// Limpa a unidade de alocação selecionada e persistida em memória, para quem tem mais de uma unidade de alocação
function limparUnidadeAlocacaoSelecionada(pAcao) {
	
	var cdMensagemGlobal;
	// Testa se a origem do limpar vem do Menu
	if (getNmPR()== NM_PR_MONTAR_MENU_ACESSO){
		cdMensagemGlobal = 21;
	}else{
		cdMensagemGlobal = 20;
	}
	
	if (solicitarConfirmacao(mensagemGlobal(cdMensagemGlobal))) {

		//Cria um input hidden dinamicamente.
	    var element = document.createElement("input");

	    //Atribuição dos atributos e seus valores.
	    element.setAttribute("type", "hidden");
	    element.setAttribute("name", ID_REQ_IN_LIMPAR_UNIDADE_ALOCACAO_SELECIONADA);
	    element.setAttribute("value", CD_VERDADEIRO);

	    //Adiciona o input hidden na pagina.
	    document.frm_principal.appendChild(element);

		submeterFormulario(pAcao, "");
	}
    
}

// Muda a classe do botao, quando ele for clicado
function afundarBotao(pBotao) {
	pBotao.className = pBotao.className + "flip";
}

// Muda a classe do botao, quando ele for desclicado
function levantarBotao(pBotao) {
	pBotao.className = pBotao.className.replace("flip", "");
}

// Muda a classe do botao, o mouse passar por cima do botao
function mudarBotaoOver(pBotao) {
	var novaClasse = pBotao.className.replace("flip", "").replace("out", "");
	pBotao.className = novaClasse;
}

// Muda a classe do botao, o mouse nao estiver acima do botao
function mudarBotaoOut(pBotao) {
	var novaClasse = pBotao.className.replace("flip", "").replace("out", "") + "out";
	pBotao.className = novaClasse;
}

function ocultarElemento(pIdElemento) {
	document.getElementById(pIdElemento).style.display = "none";
}

function exibirElemento(pIdElemento) {
	document.getElementById(pIdElemento).style.display = "";
}

function exibirElementoLinhaTabela(pIdLinhaTabela) {
	exibirElemento(pIdLinhaTabela);
}

function acionarBotaoSeTeclaEnterPressionada(pBotao, pEvento) {
	if (pEvento != null) {
		keyCode = pEvento.keyCode;
		if (keyCode == 13 && pBotao != null) {
			pBotao.click();
		}
	}
}

// Retorna o primeiro campo do formulário, caso exista
function getPrimeiroCampoFormulario() {
	testePrimeiroCampo = eval("document.frm_principal.primeiro_campo");
	var campo = null;
	var primeiroCampo = null;

	if (testePrimeiroCampo != null) {
		if (testePrimeiroCampo.type != "select-one" && testePrimeiroCampo.length > 0) {
			campo = testePrimeiroCampo.item(0);
		} else {
			campo = testePrimeiroCampo;
		}
		if (campo.type == "text" || campo.type == "password") {
			if (!campo.readOnly && !campo.disabled) {
				primeiroCampo = campo;
			}
		} else if (campo.type == "select-one") {
			if (!campo.disabled) {
				primeiroCampo = campo;
			}
		}
	}

	return primeiroCampo;
}

// Ativado quando se clica na borracha
function reiniciarFormulario() {
	filtro = document.getElementById("div_filtro");
	if (filtro != null) {
		// Se for uma tela de consulta com filtro, apaga todos os campos text
		document.frm_principal.reset();
		elementos = document.forms.item(0).elements;
		for (var i = 0; i < elementos.length; i++) {
			if ((elementos.item(i).type == "text" || elementos.item(i).type == "password") && elementos.item(i).readOnly != true) {
				elementos.item(i).value = "";
			} else if (elementos.item(i).type == "select-one" && elementos.item(i).name != ID_REQ_QT_REGISTROS_PAGINA) {
				if (elementos.item(i).length > 0) {
					if (elementos.item(i).length == 3 && elementos.item(i).options[1].text == "Ativo" && elementos.item(i).options[2].text == "Inativo") {
						// O SelectIndicadoAtivo deve reiniciar na opção Ativo
						elementos.item(i).selectedIndex = 1;
					} else {
						elementos.item(i).selectedIndex = 0;
					}
				}
			}
		}
	} else {
		// Se não, "reseta" o formulário
		document.frm_principal.reset();	
	}
	
	primeiroCampo = getPrimeiroCampoFormulario();

	if (primeiroCampo != null) {
		filtro = document.getElementById("div_filtro");
		if (filtro != null) {
			if (filtro.style.display != "none") {
				primeiroCampo.focus();
			}
		} else {
			primeiroCampo.focus();
		}
	}

	try {
		finalizarReinicioFormulario();
	} catch(er) {
	}
}

// Oculta ou exibe o filtro em uma tela de consulta
function chavearDisplayFiltro() {
	if (document.getElementById("div_filtro").style.display != "none") {
		document.getElementById("div_filtro").style.display = "none";

		campoIndicadorFiltroOculto = eval("document.frm_principal.indicador_filtro_oculto");
		if (campoIndicadorFiltroOculto != null) {
			campoIndicadorFiltroOculto.value = CD_VERDADEIRO;
		} else {
			campoNmCampoIndicadorFiltroOculto = eval("document.frm_principal.nm_campo_indicador_filtro_oculto");
			if (campoNmCampoIndicadorFiltroOculto != null) {
				campoIndicadorFiltroOculto = eval("document.frm_principal." + campoNmCampoIndicadorFiltroOculto.value);
				if (campoIndicadorFiltroOculto != null) {
					campoIndicadorFiltroOculto.value = CD_VERDADEIRO;
				}
			}
		}
		
		document.frm_principal.btt_filtro.title = "Exibir Filtro (2)";

	} else {
		document.getElementById("div_filtro").style.display = "";

		campoIndicadorFiltroOculto = eval("document.frm_principal.indicador_filtro_oculto");
		if (campoIndicadorFiltroOculto != null) {
			campoIndicadorFiltroOculto.value = CD_FALSO;
		} else {
			campoNmCampoIndicadorFiltroOculto = eval("document.frm_principal.nm_campo_indicador_filtro_oculto");
			if (campoNmCampoIndicadorFiltroOculto != null) {
				campoIndicadorFiltroOculto = eval("document.frm_principal." + campoNmCampoIndicadorFiltroOculto.value);
				if (campoIndicadorFiltroOculto != null) {
					campoIndicadorFiltroOculto.value = CD_FALSO;
				}
			}
		}

		primeiroCampo = getPrimeiroCampoFormulario();
		if (primeiroCampo != null) {
			primeiroCampo.focus();
		}

		document.frm_principal.btt_filtro.title = "Esconder Filtro (2)";
	}
}

// Função para testar se uma janela pai é uma janela do e-Fisco
function isJanelaAuxiliar(){
	campoIndicadorJanelaAuxiliar = eval("document.frm_principal." + ID_REQ_IN_JANELA_AUXILIAR);
	if (campoIndicadorJanelaAuxiliar != null) {
		if (campoIndicadorJanelaAuxiliar.value == CD_VERDADEIRO) {
			return true;
		} else {
			return false;
		}
	} else {
		return false;
	}
}

// Função que indica se a aplicação está executando dentro do ambiente de teste do Selenium 
function isAmbienteTesteSelenium() {
	inAmbienteTesteSelenium = eval("document.frm_principal." + ID_REQ_IN_AMBIENTE_TESTE_SELENIUM);

	if (inAmbienteTesteSelenium != null && inAmbienteTesteSelenium.value == CD_VERDADEIRO) {
		return true;
	} else {
		return false;
	}
}


var _inQtMaxRegistros =false;
var _msgAlertaQtMaxRegistros = "";

// Configura a pagina de acordo com resolução e navegador
function configurarPagina() {

	if (isAmbienteDesenvolvimento()) {
		campoIdContextoSessao = eval("document.frm_principal." + ID_REQ_ID_CONTEXTO_SESSAO);
		
		if (campoIdContextoSessao == null) {
			exibirMensagem("ATENÇÃO: O campo oculto \"" + ID_REQ_ID_CONTEXTO_SESSAO + "\" não existe nesta jsp!");
		} else {
			if (campoIdContextoSessao.length > 1) {
				exibirMensagem("ATENÇÃO: Existem " + campoIdContextoSessao.length + " campos ocultos \"" + ID_REQ_ID_CONTEXTO_SESSAO + "\" nesta jsp!");
			}
		}

		campoEvento = eval("document.frm_principal." + ID_REQ_EVENTO);

		if (campoEvento == null) {
			exibirMensagem("ATENÇÃO: O campo oculto \"" + ID_REQ_EVENTO + "\" não existe nesta jsp!");
		} else {
			if (campoEvento.length > 1) {
				exibirMensagem("ATENÇÃO: Existem " + campoEvento.length + " campos ocultos \"" + ID_REQ_EVENTO + "\" nesta jsp!");
			}
		}
	}

	campoIndicadorSemBotaoSelecionarJanelaAuxiliar = eval("document.frm_principal." + ID_REQ_IN_SEM_BOTAO_SELECIONAR_JANELA_AUXILIAR);
	if (campoIndicadorSemBotaoSelecionarJanelaAuxiliar != null) {
		inSemBotaoSelecionarJanelaAuxiliar = true;
	} else {
		inSemBotaoSelecionarJanelaAuxiliar = false;
	}
	
	tdButtonSelecionar = document.getElementById("button_selecionar");
	buttonSelecionar = document.getElementById("btt_selecionar");

	if (tdButtonSelecionar != null) {
		if (getWindowOpener() != null) {
			if (isJanelaAuxiliar() && !inSemBotaoSelecionarJanelaAuxiliar) {
				buttonSelecionar.style.display = "";
			} else {
				buttonSelecionar.style.display = "none";
				tdButtonSelecionar.style.display = "none";
			}			
		} else {
			buttonSelecionar.style.display = "none";
			tdButtonSelecionar.style.display = "none";
		}
	}

	tdButtonFechar = document.getElementById("button_fechar");
	buttonFechar = document.getElementById("btt_fechar");

	if (tdButtonFechar != null) {
		if (getWindowOpener() != null) {
			if (isJanelaAuxiliar()) {
				buttonFechar.style.display = "";
			} else {
				buttonFechar.style.display = "none";
				tdButtonFechar.style.display = "none";
			}
		} else {
			buttonFechar.style.display = "none";
			tdButtonFechar.style.display = "none";
		}
	}

	// Se for uma tela de consulta e só tiver um registro no grid, seleciona
	filtro = document.getElementById("div_filtro");
	if (filtro != null) {
		rdbConsulta = eval("document.frm_principal.rdb_consulta");
		if (rdbConsulta != null && !(rdbConsulta.length > 0)) {
			if (!rdbConsulta.checked) {
				rdbConsulta.click();
			}
		}

		chkConsulta = eval("document.frm_principal.chk_consulta");
		if (chkConsulta != null && !(chkConsulta.length > 0)) {
			if (!chkConsulta.checked) {
				chkConsulta.click();
			}
		}
	}

	elementos = document.forms.item(0).elements;
	for (var i = 0; i < elementos.length; i++) {
		// Teste para evitar utilização das teclas de atalho do framework
		if (elementos.item(i).type == "button") {
			if (!isBotaoFramework(elementos.item(i))) {
				if (isTeclaAtalhoFramework(elementos.item(i).accessKey)) {
					if (isAmbienteDesenvolvimento()) {
						exibirMensagem("ATENÇÃO: A tecla de atalho (" + elementos.item(i).accessKey + ") do botão \"" + elementos.item(i).name + "\" já está associada a um botão do framework!");
					}
				}
			}
		}

	    if (elementos.item(i).className == "camporeadonly" &&
	    	(elementos.item(i).readOnly == false &&
	    	 elementos.item(i).disabled == false)) {
			if (isAmbienteDesenvolvimento()) {
				colBody = document.getElementsByTagName("BODY");
				if (colBody != null && colBody.length > 0) {
					body = colBody.item(0);
					if (body.onload == null) {
						elementos.item(i).style.background = "red";
						exibirMensagem("ATENÇÃO: O campo \"" + elementos.item(i).name + "\" usa a classe CSS \"camporeadonly\" mas não está definido como \"readOnly\" ou \"disabled\"!");
					}
				}
	        }
		}
	}

	primeiroCampo = getPrimeiroCampoFormulario();
	if (primeiroCampo != null) {
		primeiroCampo.focus();
	}

	campoIndicadorFiltroOculto = eval("document.frm_principal.indicador_filtro_oculto");
	if (campoIndicadorFiltroOculto != null) {
		if (campoIndicadorFiltroOculto.value == CD_VERDADEIRO) {
			if (document.getElementById("div_filtro") != null) {
				document.getElementById("div_filtro").style.display = "none";
			}
		}
	} else {
		campoNmCampoIndicadorFiltroOculto = eval("document.frm_principal.nm_campo_indicador_filtro_oculto");
		if (campoNmCampoIndicadorFiltroOculto != null) {
			campoIndicadorFiltroOculto = eval("document.frm_principal." + campoNmCampoIndicadorFiltroOculto.value);
			if (campoIndicadorFiltroOculto != null) {
				if (campoIndicadorFiltroOculto.value == CD_VERDADEIRO) {
					if (document.getElementById("div_filtro") != null) {
						document.getElementById("div_filtro").style.display = "none";
					}
				}
			}
		}
	}
	
	tratarCargaJQueryAsync(estilizarTabelaDados);

	if (_inQtMaxRegistros) {
		if (!isAmbienteTesteSelenium()) {
			exibirMensagem(_msgAlertaQtMaxRegistros);
		}
	}

	// Verifica se existe alguma âncora no formulário
	ancora = eval("document.frm_principal." + ID_REQ_CD_ANCORA);
	if (ancora != null) {
		if (ancora.value != "") {
			window.location.hash = ancora.value;
		}
	}

	// Seta o foco para o próximo campo
	campoNmCampoFocoAtual = eval("document.frm_principal." + ID_REQ_NM_CAMPO_FOCO_ATUAL);
	if (campoNmCampoFocoAtual != null){
		if (campoNmCampoFocoAtual.value != "") {
			campoFocoAtual = eval("document.frm_principal." + campoNmCampoFocoAtual.value);
			if (campoFocoAtual != null) {
				campoProximoFoco = getProximoElementoParaFocar(campoFocoAtual);
				campoProximoFoco.focus();
				//Seta o campoNmCampoFocoAtual para null para que o foco não fique voltando sempre para o mesmo campo
				campoNmCampoFocoAtual.value = "";
			}
		}
	}
	
	botaoLocalizar = eval("document.frm_principal.btt_localizar");
	if (botaoLocalizar != null) {
		try {
			if (document.frm_principal.onsubmit == null) {
				document.frm_principal.onsubmit = validarSubmitBotaoLocalizar;
			}
		} catch(er) {
		}
	}
	
	if (isAcessoMovel()) {
		document.body.style.marginBottom = (window.innerHeight / 2) + "px";
	}
}

function estilizarTabelaDados() {
	var $ = window.jQuery;
	var $tr = $("table.tabeladados").children("tbody").children("tr");
	
	var $trLength = $tr.length;
	if ($trLength === 0) return;

	if ($tr.first().children("th").length > 0) {
		$tr = $tr.slice(1);
	}

	if (window.inNavegadorIE8 && $trLength > 100) {
		$tr.filter(":odd").addClass("tabeladadosodd_ie8");
		$tr.filter(":even").addClass("tabeladadoseven_ie8");
	} else {
		$tr.filter(":odd").addClass("tabeladadosodd");
		$tr.filter(":even").addClass("tabeladadoseven");
	}
}

function estilizarTabelaDadosResponsiva() {
	var $ = window.jQuery;
	
	$('.grupoExpansivo h3.tituloSecao').click(function(){
		var $parent = $(this).parent();
		$parent.find('div.conteudoSecao').slideToggle("slow");
		$parent.toggleClass("expandir").toggleClass("contrair")
	});
	
	$(".tabeladados").footable();
}

function carregarJavascriptAsync(pTxPathBiblioteca, pFuncaoTratamento) {
	var elemJQuery = document.createElement('script');
	elemJQuery.type = 'text/javascript';
	elemJQuery.src = pTxPathBiblioteca;
	elemJQuery.onload = pFuncaoTratamento;
	
	document.getElementsByTagName('head')[0].appendChild(elemJQuery);
}

var arrFuncCargaJQueryAsync = [];

function tratarCargaJQueryAsync(pFuncao) {
	if (window.jQuery) {
		pFuncao();
	} else if (arrFuncCargaJQueryAsync !== null) {
		arrFuncCargaJQueryAsync.push(pFuncao);
	}
}

function executarFuncoesCargaJQueryAsync() {
	if (arrFuncCargaJQueryAsync === null) return;
	
	for (var i = 0, j = arrFuncCargaJQueryAsync.length; i < j; i++) {
		arrFuncCargaJQueryAsync[i]();
	}
	
	arrFuncCargaJQueryAsync = null;
}

function getPosicaoXElementoDOM(pElementoDOM) {
	for(var posX = 0; pElementoDOM.offsetParent; pElementoDOM = pElementoDOM.offsetParent ) {
		posX += pElementoDOM.offsetLeft;
	}
   	return posX;
}

function getPosicaoYElementoDOM(pElementoDOM) {
	for(var posY = 0; pElementoDOM.offsetParent; pElementoDOM = pElementoDOM.offsetParent ) {
		posY += pElementoDOM.offsetTop;
	}
   	return posY;
}

//Busca o nome do próximo campo para receber o foco
function getProximoElementoParaFocar(pCampoFocoAtual) {
	if (pCampoFocoAtual != null) {
		elementos = document.forms.item(0).elements;

		for (var i = 0; i < elementos.length; i++) {
			if (elementos.item(i).name == pCampoFocoAtual.name) {
				for (var j = i + 1 ; i < elementos.length; j++) {
					if (elementos.item(j).type == "checkbox"
						|| elementos.item(j).type == "radio"
						|| elementos.item(j).type == "select-one"
						|| elementos.item(j).type == "select-multiple"
						|| elementos.item(j).type == "button"
						|| elementos.item(j).type == "text"
						|| elementos.item(j).type == "password"
						|| elementos.item(j).type == "file"
						|| elementos.item(j).type == "textarea") {
						if (elementos.item(j).className != "camporeadonly"
							&& elementos.item(j).readOnly != true
							&& elementos.item(j).disabled != true) {
							return elementos.item(j);
						}
					}
				}  	
			}
		}
	}
}

// Configurar o cabeçalho fixo para tabela de dados. Esta função só deve ser chamada em páginas que contenham uma tabelaDados bem formatada.
function configurarTabelaDadosCabecalhoFixo() {
	// Adiciona uma tabela no final do div_tabeladados
	$("#div_tabeladados").append("<table id='cabecalhoFixo' class='tabeladados' cellpadding='0' cellspacing='0'></table>");
	var $header = $("#table_tabeladados > thead").clone();
	var $cabecalhoFixo = $("#cabecalhoFixo").append($header);
	
	$(window).bind("scroll", function() {
		var topoTabela = $("#table_tabeladados").offset().top;
	    var topoAtual = $(this).scrollTop();

	    // Se com o scrool, o cabeçalho deixou de aparecer, mostra o cabeçalho fixo
	    if (topoAtual >= topoTabela && $cabecalhoFixo.is(":hidden")) {
	        $cabecalhoFixo.show();
	    } else if (topoAtual < topoTabela) {
	    	// esconde o cabeçalho fixo
	        $cabecalhoFixo.hide();
	    }
	});
}

var Drag = {

	obj : null,

	init : function(o, oRoot, minX, maxX, minY, maxY, bSwapHorzRef, bSwapVertRef, fXMapper, fYMapper) {
    	o.onmousedown = Drag.start;
		o.style.cursor = 'move';

	    o.hmode      = bSwapHorzRef ? false : true ;
	    o.vmode      = bSwapVertRef ? false : true ;
	
	    o.root = oRoot && oRoot != null ? oRoot : o ;
	
	    if (o.hmode  && isNaN(parseInt(o.root.style.left  ))) o.root.style.left   = "0px";
	    if (o.vmode  && isNaN(parseInt(o.root.style.top   ))) o.root.style.top    = "0px";
	    if (!o.hmode && isNaN(parseInt(o.root.style.right ))) o.root.style.right  = "0px";
	    if (!o.vmode && isNaN(parseInt(o.root.style.bottom))) o.root.style.bottom = "0px";
	
	    o.minX  = typeof minX != 'undefined' ? minX : null;
	    o.minY  = typeof minY != 'undefined' ? minY : null;
	    o.maxX  = typeof maxX != 'undefined' ? maxX : null;
	    o.maxY  = typeof maxY != 'undefined' ? maxY : null;
	
	    o.xMapper = fXMapper ? fXMapper : null;
	    o.yMapper = fYMapper ? fYMapper : null;
	
	    o.root.onDragStart  = new Function();
	    o.root.onDragEnd  = new Function();
	    o.root.onDrag    = new Function();
	},

	start : function(e) {
	    var o = Drag.obj = this;
	    e = Drag.fixE(e);
	    var y = parseInt(o.vmode ? o.root.style.top  : o.root.style.bottom);
	    var x = parseInt(o.hmode ? o.root.style.left : o.root.style.right );
	    o.root.onDragStart(x, y);
	
	    o.lastMouseX  = e.clientX;
	    o.lastMouseY  = e.clientY;
	
	    if (o.hmode) {
	      if (o.minX != null)  o.minMouseX  = e.clientX - x + o.minX;
	      if (o.maxX != null)  o.maxMouseX  = o.minMouseX + o.maxX - o.minX;
	    } else {
	      if (o.minX != null) o.maxMouseX = -o.minX + e.clientX + x;
	      if (o.maxX != null) o.minMouseX = -o.maxX + e.clientX + x;
	    }
	
	    if (o.vmode) {
	      if (o.minY != null)  o.minMouseY  = e.clientY - y + o.minY;
	      if (o.maxY != null)  o.maxMouseY  = o.minMouseY + o.maxY - o.minY;
	    } else {
	      if (o.minY != null) o.maxMouseY = -o.minY + e.clientY + y;
	      if (o.maxY != null) o.minMouseY = -o.maxY + e.clientY + y;
	    }
	
	    document.onmousemove  = Drag.drag;
	    document.onmouseup    = Drag.end;
	
	    return false;
	},

	drag : function(e)   {
	    e = Drag.fixE(e);
	    var o = Drag.obj;
	
	    var ey  = e.clientY;
	    var ex  = e.clientX;
	    var y = parseInt(o.vmode ? o.root.style.top  : o.root.style.bottom);
	    var x = parseInt(o.hmode ? o.root.style.left : o.root.style.right );
	    var nx, ny;
	
	    if (o.minX != null) ex = o.hmode ? Math.max(ex, o.minMouseX) : Math.min(ex, o.maxMouseX);
	    if (o.maxX != null) ex = o.hmode ? Math.min(ex, o.maxMouseX) : Math.max(ex, o.minMouseX);
	    if (o.minY != null) ey = o.vmode ? Math.max(ey, o.minMouseY) : Math.min(ey, o.maxMouseY);
	    if (o.maxY != null) ey = o.vmode ? Math.min(ey, o.maxMouseY) : Math.max(ey, o.minMouseY);
	
	    nx = x + ((ex - o.lastMouseX) * (o.hmode ? 1 : -1));
	    ny = y + ((ey - o.lastMouseY) * (o.vmode ? 1 : -1));
	
	    if (o.xMapper)    nx = o.xMapper(y)
	    else if (o.yMapper)  ny = o.yMapper(x)
	
	    Drag.obj.root.style[o.hmode ? "left" : "right"] = nx + "px";
	    Drag.obj.root.style[o.vmode ? "top" : "bottom"] = ny + "px";
	    Drag.obj.lastMouseX  = ex;
	    Drag.obj.lastMouseY  = ey;
	
	    Drag.obj.root.onDrag(nx, ny);
	    return false;
	},

	end : function() {
	    document.onmousemove = null;
	    document.onmouseup   = null;
	    Drag.obj.root.onDragEnd(  parseInt(Drag.obj.root.style[Drag.obj.hmode ? "left" : "right"]), 
	                  parseInt(Drag.obj.root.style[Drag.obj.vmode ? "top" : "bottom"]));
	    Drag.obj = null;
	},

	fixE : function(e) {
	    if (typeof e == 'undefined') e = window.event;
	    if (typeof e.layerX == 'undefined') e.layerX = e.offsetX;
	    if (typeof e.layerY == 'undefined') e.layerY = e.offsetY;
	    return e;
	}
};

ModalWindow.windows = new Array();

ModalWindow.getKeyCode = function(e) {
	if(!e) e = window.event ;
	return (e) ? (e.which || e.keyCode) : null ;
};

ModalWindow.keyup = function(e) {
	if( ModalWindow.getKeyCode(e) == 13 ) {
		if (ModalWindow.windows.length > 0) {
			ModalWindow.windows[ModalWindow.windows.length - 1].executeEventHandler(ModalWindow.ENTER_KEY);
		}
	}
	if (ModalWindow.getKeyCode(e) == 27) {
		if (ModalWindow.windows.length > 0) {
			ModalWindow.windows[ModalWindow.windows.length - 1].executeEventHandler(ModalWindow.ESC_KEY);
		}
	}
};

function ModalWindow() {

	ModalWindow.ESC_KEY = 1;
	ModalWindow.ENTER_KEY = 2;

	ModalWindow.CLOSE_BUTTON = 3;
	ModalWindow.OK_BUTTON = 4;
	ModalWindow.NO_BUTTON = 5;
	ModalWindow.CANCEL_BUTTON = 6;
	
	this.box = null;
	this.overlay = null;
	this.index = null; // Index in the window stack 
	
	this.open = function() {
		var options = arguments[0] || {};
		var defaults = {
			'type': "alert",
			'opacity': "0.5",
			'width': null,
			'height': 'auto',
			'top': null,
			'left': 'auto',
			'title': "Informação",
			'text': "",
			'text_align_center': false,
			'text_margin_top': '5px',
			'tooltip': "",
			'modal': false,
			'drag': false,
			'ok_button': "Ok",
			'accesskey_ok_button': "o",
			'cancel_button': "Cancelar",
			'accesskey_cancel_button': "c",
			'buttons': null,
			'eventHandler': null
		};

		for( key in defaults ) {
			this[key] = ( typeof options[key] != "undefined" ) ? options[key] : defaults[key] ;
		}
		
		if (this.modal) {
			this.initOverlay();
		}

		ModalWindow.windows.push(this);
		this.index = ModalWindow.windows.length - 1;

		this.initBox();
	};
	
	this.close = function() {
		if( this.box ) {
			this.remove(this.box);
			this.box = null;
		}
		if ( this.modal && this.overlay ) {
			this.remove( this.overlay );
			this.overlay = null;
		}

		if (this.type != "wait" && ModalWindow.windows.length == 1) {
			this.removeEvent(document, "keyup", ModalWindow.keyup);
		}

		ModalWindow.windows.pop();
		
		this.opened = false;
	};
	
	this.executeEventHandler = function(eventId) {
		var prompt;
		if (this.type == "prompt") {
			prompt = document.getElementById('modal_window_prompt').value;
		}

		this.close();

		functionEventHandler = eval(this.eventHandler);
		if (functionEventHandler != null) {
			if (this.type == "prompt") {
				functionEventHandler(eventId, prompt);
			} else {
				functionEventHandler(eventId);
			}
		}
	};
	
	this.initBox = function() {
		var dim = this.getPageSize();
		
		var boxWidth = ( ( this.width ) ? this.width : ( dim.pageWidth / 4 ) )  + "px";
		var boxHeight = ( typeof this.height == "string" ) ? "auto" : this.height + "px" ;

		var boxPosVCentre = ( typeof this.height == "string" ) ? 0 : ( ( dim.windowHeight / 2 ) - ( parseInt(boxHeight) / 2 ) + document.body.scrollTop) ;
		var boxPosHCentre = ( ( dim.pageWidth / 2 ) - ( parseInt(boxWidth) / 2 ) );
		
		var boxPosTop = ( typeof this.height == "string" ) ? "10px" : boxPosVCentre + "px" ;
		if (this.top != null) {
			boxPosTop = this.top + "px";
		}
		var boxPosLeft = boxPosHCentre + "px";
		
		if (this.type == "wait") {
			boxClass = "ModalWindowBoxRed";
		} else {
			boxClass = "ModalWindowBox";
		}
		
		id_div_box_modal_window = "div_box_modal_window_" + this.index;
		
		this.box = this.element("div", {
			'class': boxClass,
			'id': id_div_box_modal_window,
			'styles' : {
				'width': boxWidth,
				'height': boxHeight,
				'position': "absolute",
				'top': boxPosTop,
				'left': boxPosLeft,
				'zIndex': 1000
			}
		});
		
		this.inject(this.box);
		
		if (this.type == "wait") {
			containerClass = "ModalWindowContainerRed";
		} else {
			containerClass = "ModalWindowContainer";
		}

		var container = this.element("div", {
			'id': "div_modal_window",
			'class': containerClass,
			'tooltip': this.tooltip
		});

		if (this.type != "wait" && this.title != null && this.title != "") {
			container.appendChild(this.element("div", {
				'id': "div_title_modal_window_" + this.index,
				'html': "<table border='0'><tr><td width='98%' class='ModalWindowTitle'>" + this.title + "</td>" +
					     "<td><img src='/sfi/imagens/close_red.jpg' title='Fechar' onclick='ModalWindow.windows["+this.index+"].executeEventHandler("+ModalWindow.CLOSE_BUTTON+");' style='cursor:pointer;cursor:hand';/></td></tr></table>",
				'class': "ModalWindowTitle"
			}));
		}

		if (this.type == "wait") {
			messageClass = "ModalWindowMessageWhite";
		} else {
			messageClass = "ModalWindowMessage";
		}

		var lHtml = this.text;
		var isRichContent = false;
		
		if (this.type == "prompt") {
			lHtml = lHtml + "&nbsp;&nbsp;" 
		}
		
		if (lHtml.indexOf("<TABLE") > -1) {
			isRichContent = true;
		}
		
		if (this.text_align_center) {
			var message = this.element("div", {
				'id': "div_message_modal_window_" + this.index,
				'class': messageClass
			});
			
			message.appendChild(this.element("center", {
				'html': lHtml
			}));
			
			if (this.type == "prompt") {
				this.input = this.element("input", {
					'name': "modal_window_prompt",
					'id': "modal_window_prompt",
					'type': "text"
				});
				
				message.appendChild(this.input);
			}

			container.appendChild(message);

		} else {
			var message = this.element("div", {
				'id': "div_message_modal_window_" + this.index,
				'class': messageClass,
				'html': lHtml
			});

			if (this.type == "prompt") {
				this.input = this.element("input", {
					'name': "modal_window_prompt",
					'id': "modal_window_prompt",
					'type': "text"
				});
				
				message.appendChild(this.input);
			}

			container.appendChild(message);
		}

		if (this.type != "wait") {
			if (isChrome) {
				message.style.height = ( typeof this.height == "string" ) ? "auto" : (this.height - 79) + "px";
			} else if (isIE) {
				message.style.height = ( typeof this.height == "string" ) ? "auto" : (this.height - 72) + "px";
			} else {
				message.style.height = ( typeof this.height == "string" ) ? "auto" : (this.height - 75) + "px";
			}
			
			if (!isRichContent) {
				message.style.paddingTop = "17px";
				message.style.paddingBottom = "20px";
			}
			
			var buttonContainer = this.element("div", {
				'class': "ModalWindowButtons"
			});
	
			switch( this.type ) {
				case "alert" :
					
					buttonContainer.appendChild(this.element("div", 
		                         { 'html': "<input type='button' accesskey='" + this.accesskey_ok_button + "' class='botaofuncaop' value='" + this.ok_button + " (" + this.accesskey_ok_button + ")' onclick='ModalWindow.windows["+this.index+"].executeEventHandler("+ModalWindow.OK_BUTTON+");'/>"
								  }));
					container.appendChild(buttonContainer);
	
					break;
				case "confirm" :
	
					buttonContainer.appendChild(this.element("div", 
		                         { 'html': "<input type='button' accesskey='" + this.accesskey_ok_button + "' class='botaofuncaop' value='" + this.ok_button + " (" + this.accesskey_ok_button + ")' onclick='ModalWindow.windows["+this.index+"].executeEventHandler("+ModalWindow.OK_BUTTON+");'/>&nbsp;&nbsp;" +
											"<input type='button' accesskey='" + this.accesskey_cancel_button + "' class='botaofuncaop' value='" + this.cancel_button + " (" + this.accesskey_cancel_button + ")' onclick='ModalWindow.windows["+this.index+"].executeEventHandler("+ModalWindow.CANCEL_BUTTON+");'/>"
								  }));				
					container.appendChild(buttonContainer);
	
					break;
				case "prompt" :
					
					buttonContainer.appendChild(this.element("div", 
							{ 'html': "<input type='button' accesskey='" + this.accesskey_ok_button + "' class='botaofuncaop' value='" + this.ok_button + " (" + this.accesskey_ok_button + ")' onclick='ModalWindow.windows["+this.index+"].executeEventHandler("+ModalWindow.OK_BUTTON+");'/>&nbsp;&nbsp;" +
										"<input type='button' accesskey='" + this.accesskey_cancel_button + "' class='botaofuncaop' value='" + this.cancel_button + " (" + this.accesskey_cancel_button + ")' onclick='ModalWindow.windows["+this.index+"].executeEventHandler("+ModalWindow.CANCEL_BUTTON+");'/>"
							}));				
	 				container.appendChild(buttonContainer);
				
	 				break;
			}
		}
		
		this.box.appendChild(container);
				
		if (this.type != "wait") {
			if (ModalWindow.windows.length == 1) {
				this.addEvent(document, "keyup", ModalWindow.keyup);
			}

			if (!isRichContent) {
				var divMessageStyle = document.getElementById("div_message_modal_window_" + this.index).style;
				divMessageStyle.paddingRight = "4px";
				divMessageStyle.paddingLeft = "4px";
			}
			
			document.getElementById("div_message_modal_window_" + this.index).focus();

			if (this.input) {
				this.input.focus();
			}

			if (this.drag) {
				Drag.init(document.getElementById("div_title_modal_window_" + this.index), document.getElementById(id_div_box_modal_window));
			}
		}
	};

	this.initOverlay = function() {
		var dim = this.getPageSize();
		this.overlay = this.element("div", {
			'styles': {
				'backgroundColor': "black",
				'opacity': this.opacity,
				'position': "absolute",
				'top': "0px",
				'left': "0px",
				'width': dim.pageWidth + "px",
				'height': dim.pageHeight + "px",
				'zIndex': 999
			}
		});
		this.inject(this.overlay);
	};
	
	this.inject = function(el) {
		document.body.appendChild( el );
	};
	
	this.remove = function(el) {
		document.body.removeChild( el );
	};
	
	this.element = function() {
		var tag = arguments[0], options = arguments[1];
		var el = document.createElement(tag);
		var attributes = {
			'id': 'id',
			'html': 'innerHTML',
			'class': 'className',
			'for': 'htmlFor',
			'text': 'innerText',
			'tooltip': 'title'
		};
		if( options ) {
			if( typeof options == "object" ) {
				for( name in options ) {
					var value = options[name];
					if(name == "styles") {
						this.setStyles(el, value);
					} else if (attributes[name]) { 
						el[attributes[name]] = value; 
					} else { 
						el.setAttribute(name, value); 
					}
				}
			}
		}
		return el;
	};
	
	this.addEvent = function( o, e, f ) {
		if(o) {
			if( o.addEventListener ) o.addEventListener(e, f, false );
			else if( o.attachEvent ) o.attachEvent( 'on'+e , f);
		}
	};
	
	this.removeEvent = function( o, e, f ) {
		if(o) {
			if( o.removeEventListener ) {o.removeEventListener( e, f, false );}
			else if( o.detachEvent ) {o.detachEvent( 'on'+e, f )};
		}
	};
	
	this.setStyles = function(e, o) {
		for( k in o ) {
			this.setStyle(e, k, o[k]);
		}
	};
	
	this.setStyle = function(e, p, v) {
		if ( p == 'opacity' ) {
			if (window.ActiveXObject) {
				e.style.filter = "alpha(opacity=" + v*100 + ")";
			}
			e.style.opacity = v;
		} else {
			e.style[p] = v;
		}
	};
		
	this.getPageSize = function() {
		var xScroll, yScroll;
		
		if (window.innerHeight && window.scrollMaxY) {	
			xScroll = window.innerWidth + window.scrollMaxX;
			yScroll = window.innerHeight + window.scrollMaxY;
		} else if (document.body.scrollHeight > document.body.offsetHeight) {
			xScroll = document.body.scrollWidth;
			yScroll = document.body.scrollHeight;
		} else {
			xScroll = document.body.offsetWidth;
			yScroll = document.body.offsetHeight;
		}
		
		var windowWidth, windowHeight;
	
		if (self.innerHeight) {
			if(document.documentElement.clientWidth){
				windowWidth = document.documentElement.clientWidth; 
			} else {
				windowWidth = self.innerWidth;
			}
			windowHeight = self.innerHeight;
		} else if (document.documentElement && document.documentElement.clientHeight) {
			windowWidth = document.documentElement.clientWidth;
			windowHeight = document.documentElement.clientHeight;
		} else if (document.body) {
			windowWidth = document.body.clientWidth;
			windowHeight = document.body.clientHeight;
		}	

		if(yScroll < windowHeight){
			pageHeight = windowHeight;
		} else { 
			pageHeight = yScroll;
		}

		if(xScroll < windowWidth){	
			pageWidth = xScroll;		
		} else {
			pageWidth = windowWidth;
		}
	
		return { 'pageWidth': pageWidth, 'pageHeight': pageHeight, 'windowWidth' : windowWidth, 'windowHeight': windowHeight };
	};
}

function getNmDispositivoAcesso() {
	var campoNmDispositivo = document.getElementsByName(ID_REQ_NM_DISPOSITIVO_ACESSO);
	
	if (campoNmDispositivo == null || campoNmDispositivo.length === 0) {
		return null;
	}
	
	return campoNmDispositivo[0].value;
}

function getTpDispositivoAcesso() {
	var campoTpDispositivo = document.getElementsByName(ID_REQ_TP_DISPOSITIVO_ACESSO);
	
	if (campoTpDispositivo == null || campoTpDispositivo.length === 0) {
		return null;
	}
	
	return campoTpDispositivo[0].value;
	}
	
function isAcessoMovel() {
	var tpDispositivo = getTpDispositivoAcesso();
	
	if (tpDispositivo === null) return false;

	return tpDispositivo === TP_DISPOSITIVO_ACESSO_CELULAR || tpDispositivo === TP_DISPOSITIVO_ACESSO_TABLET;
}


/*
 * Funções utilitárias para programação OO.
 */
function _SuperClasse() {}
var _SuperClassePT = _SuperClasse.prototype;

function herdarClasse(pSubClasse, pSuperClasse) {
	var subClassePtype = pSubClasse.prototype;
	_SuperClasse.prototype = pSuperClasse.prototype;
	
	var superClasse = new _SuperClasse();
	for (var nmProp in subClassePtype) superClasse[nmProp] = subClassePtype[nmProp];
	
	superClasse.constructor = pSubClasse;
	pSubClasse.prototype = superClasse;
	_SuperClasse.prototype = _SuperClassePT;
}

/*
 * -
 */
function pararPropagacaoEvento(ev) {
	if (!ev) ev = window.event;
	if (ev.stopPropagation) ev.stopPropagation();
	else ev.cancelBubble = true;
}

function configurarVoltarAcessoMovel() {
	document.addEventListener("deviceready", dispositivoProntoAcessoMovel, false);
}

function dispositivoProntoAcessoMovel() {
	// Definindo o comportamento do back button do dispositivo movel
	if (window.voltarMovel !== undefined) {
		document.addEventListener("backbutton", window.voltarMovel, false);
	}
}
function getStringColecaoDescricao(colecaoDescricaoCampos) {
	var retorno = "";
	var tamanho = colecaoDescricaoCampos.length;
	if(colecaoDescricaoCampos != null && tamanho > 0){
		for (var i = 0; i < tamanho; i++) {
			retorno = retorno + colecaoDescricaoCampos[i];
		}		
	}
	
	return retorno;
}
function isPeloMenosUmCampoFormularioSelecionado(colecaoNmCamposForm, colecaoDescricaoCampos, comMensagem) {
	var tamanho = colecaoNmCamposForm.length;
	var temCampo = false;
	if (colecaoNmCamposForm != null && tamanho > 0){		
		for (var i = 0; i < tamanho; i++) {
			campoForm = eval(colecaoNmCamposForm[i]);
			if(campoForm.value != ""){
				temCampo = true;
				break;
			}			
		}
		
		if(!temCampo && comMensagem){
			var str = getStringColecaoDescricao(colecaoDescricaoCampos);
			exibirMensagem("Selecione ao menos um dos campos a seguir: " + str);		
		}
		
	}
	
	return temCampo;
}

function indexOfChaveArray(chave, pArray, pSemMensagem) {
	var retorno = -1;
	if (pArray == null) {
		if (!pSemMensagem) {
			exibirMensagem("Array para buscar a chave eh nulo.");
		}
		retorno = -1;
	}
	
	var chaves = pArray.keys();
		
		//desmarca os outros
		for (var i = 0; i < chaves.length; i++) {
			var chaveAtual = chaves[i];

			if (chaveAtual == chave) {
				retorno = i;
				break;
			}
		}

	return retorno;
}

function removerCaracterer(pCampo, strbusca, strsubstituta){
	pCampo.value = pCampo.value.replaceAll(strbusca, strsubstituta);
}

function removerCaractererEspeciais(pStr, pSubstituirCharBranco = false, pCharSubstituicao = ""){
	/*if(pCharSubstituicao == null){
		pCharSubstituicao = "";
	}*/
	var retorno = pStr.replaceAll(",", pCharSubstituicao);
	retorno = retorno.replaceAll("*", pCharSubstituicao);
	retorno = retorno.replaceAll("$", pCharSubstituicao);
	retorno = retorno.replaceAll("\\", pCharSubstituicao);
	retorno = retorno.replaceAll("/", pCharSubstituicao);
	if(pSubstituirCharBranco){
		retorno = retorno.replaceAll(" ", pCharSubstituicao);
	}
	return retorno; 
}

function getUltimoCampoRenderizado(id){
	var arrayCampo = document.getElementsByName(id);
	var retorno = null;
	if(arrayCampo != null && arrayCampo.length > 0){
		retorno = arrayCampo[arrayCampo.length-1];
	}
	//se houver mais de um campo com o mesmo ID, pega o ultimo renderizado
	return retorno;
}

function limparCampoDiv(nmCampoDiv){
	document.getElementById(nmCampoDiv).innerHTML='';
}

function getElementoHTMLMultiplos(pNmCampo, pIndiceOrdemAparecimento){
	var retorno = campo = null;
	//o camposituacao vem duplicado pq ele ta vindo tambem no detalhamento da demanda...RESOLVER ISSO DEPOIS
	try{
		retorno = campo = document.getElementsByName(pNmCampo);
		//alert(retorno);
		if(campo!=null){
			//alert(1);
			if(campo.length>1){
			//if(Array.isArray(campo)){
				//alert(2);
				retorno = campo[pIndiceOrdemAparecimento];
			}
		}
	}catch(ex){
		;
	}
	
	return retorno;
}

function existeString1EmString2(string1, string2, casesensitive=false, removerEspaco=false, nocomeco=false){
	if(string1 != null && string2 != null){
		if(!casesensitive){
			string1 = string1.toUpperCase();
			string2 = string2.toUpperCase();
		}
		
		if(removerEspaco){
			string1 = string1.replaceAll(" ","");
			string2 = string2.replaceAll(" ","");
		}
		
		var indice = string2.indexOf(string1);
		//alert(indice);
		if(indice == -1){
		    return false;			
		}else if(nocomeco && indice != 0){
				return false;			
		}		
		return true;
	}
	
	return false;
}

function isNumero(strparam) {
	var str = strparam;
	str = trim(str);
	var tam = str.length;	
	var intAux = parseInt(str, 10);
	
	if (isNaN(intAux)) {
		return false;
	}

	var filtro = /^-{0,1}([0-9])*$/;

	if (!filtro.test(str)) {
		//pCampo.value = str.substr(0, tam - 1)
		return false;
	}
	
	return true;
}

/**
 * retorna o campo de um id composto com o nome do elemento, para evitar ids repetidos
 * @param id
 * @param separador
 * @returns
 */
function getCampoIdCompostoValido(id, separador="*"){
	var campo = null;
	var lArray = id.split(separador);
	//alert(id);
	if(lArray != null){
		var tam = lArray.length;
		if(tam > 1){
			var name = lArray[0];
			var idtemp = lArray[1];			
			var campos = document.getElementsByName(name);
			for(var i=0;i<campos.length;i++){
				var item = campos[i];
				if(item.id == idtemp){
					campo = item;
					break;
				}				
			}
			//alert(campo);
		}else{
			campo = getElementByIdValido(id);
		}
	}else{
		exibirMensagem("Id composto inválido!");
	}
	return campo;
}

function isAtributoValido(valor){
	return valor != undefined && valor != null && valor != "" && valor != '';
}

function tratarExcecao(ex){
	exibirMensagem(ex.stack);
}

function executarOperacao(callback) {
	return realizarOperacao(callback);
}
//FUNCAO CALLBACK UMA FUNCAO DENTRO DA OUTRA
//Permite executar novas funcoes JS com mais seguranca, considerando que havera o tratamento de excecao padrao
// Função que recebe um callback (neste caso, a função anônima)
function realizarOperacao(callback) {
	var retorno = true;
	try{
		retorno = callback(); // A função anônima é executada aqui
	}catch(ex){
		//exibirMensagem (exfim.error);
		tratarExcecao(ex);
		//throw exfim;
		exibirMensagem("Erro ao executar: utilize 'ctrl+f5' e tente novamente ANTES de informar ao Administrador!");
		return false;
	}
	
	return retorno;
}

function confirmarFormulario($msg) {
	try{
		if(!isFormularioValido())
			return false;
	
	}catch(exfim){
		exibirMensagem (exfim.error);
		//throw exfim;
		exibirMensagem("Erro ao confirmar: " + $msg);
		return false;
	}

	return confirm("Confirmar Alteracoes?");    
}
function normalizar(stringtemp, pRetirarPuloLinha=true){
	stringtemp = stringtemp.normalize('NFD').replace(/[\u0300-\u036f]/g, "");	
	stringtemp=stringtemp.replaceAll('','');
	
	if(pRetirarPuloLinha){
		stringtemp=stringtemp.replaceAll('\n','');
	}
	
	return 	stringtemp;
}

function getVlPercentual(vlparte, vltodo, retornarAbs=false){
	var retorno = (100*(vlparte)/vltodo);
	retorno = +retorno.toFixed(2);
	
	if(retornarAbs){
		retorno = Math.abs(retorno);
	} 	
	return retorno; 
}

function isColecaoVazia(colecao){
	return colecao == null || colecao.length <= 0;
}

function copiaDadosCampo1ParaCampo2(pNmCampo2, pCampo1, isCopiaInputDatePraText=true, pCopiarSeVazio=true){
	var campo2=getElementByIdValido(pNmCampo2);
	var executar = pCopiarSeVazio || isAtributoValido(pCampo1.value);
	if(executar){
		if(isCopiaInputDatePraText){
			var data = getDataHTML(pCampo1.value);
			campo2.value=data;
		}else{
			campo2.value=pCampo1.value;
		}
	}
	//alert("alterando valor do campo '"+campo2.name+"' para " + campo2.value);
}

function removerUltimaString(stringARemover, subject){
	var subst = "XXX<>XXXY";
	subject = subject + subst;	
	subject = subject.replaceAll(stringARemover+subst,"");	
	return subject;
}

function criarCampoTexto(nmdiv, classcampo) {
    // Criar o elemento <input>
    var input = document.createElement("input");    
    // Definir o tipo do campo como texto
    input.type = "text";    
    // Definir o atributo id ou outros atributos se necessário
    input.id = "campoTexto" + new Date().getTime();  // Gera um ID único baseado no timestamp
    input.className = classcampo;
    
    if(classcampo.indexOf("readonly") != -1){
    	input.readOnly = true;
    }

    if(classcampo.indexOf("obrigatorio") != -1){
    	input.required = true;
    }

    // Adicionar o campo de texto ao container
    var container = document.getElementById(nmdiv);
    container.appendChild(input);

    // Opcional: Adicionar um texto explicativo ou outros elementos
    /*var label = document.createElement("label");
    label.setAttribute("for", input.id);
    label.innerText = "Campo de texto dinâmico:";
    container.appendChild(label);*/
}

function criarCampoClonadoHTML(nmdiv, nmcampooriginal, nmidnovocampo, comValueVazio=false, naoExibirMsg=false) {
	//var campoOriginal = getElementByIdValido(nmcampooriginal);
    var input = clonarComponenteHTML(nmcampooriginal, nmidnovocampo, comValueVazio, naoExibirMsg);
    // Adicionar o campo de texto ao container
    if(input != null){
    	incluirCampoNoDiv(nmdiv, input);
	}
    return input;
    //campoOriginal.insertAdjacentElement('afterend', input);    
}

function clonarComponenteHTML(nmcampooriginal, nmidnovocampo, comValueVazio=false, naoExibirMsg=false) {
    // Encontrar o elemento original
    var campoOriginal = getElementByIdValido(nmcampooriginal);
    if(campoOriginal == null){
    	if(!naoExibirMsg){
    		exibirMensagem("Campo para clonagem inexistente: " + nmcampooriginal);
    	}
    	return null;
    }
    // Clonar o campo (completo, incluindo atributos)
    var novoCampo = campoOriginal.cloneNode(true);
    // Alterar o ID para garantir que seja ï¿½nico
    if(nmidnovocampo == null){
    	nmidnovocampo = campoOriginal.id + "*" + 1;
    }
    novoCampo.id = nmidnovocampo;
    if(comValueVazio){
    	novoCampo.value = "";
    }
    return novoCampo; 
}


function incluirCampoNoDiv(nmdiv, input){
    var container = document.getElementById(nmdiv);
    if(input != null){
    	container.appendChild(input);
	}
}

function removerCampoDinamicoPorId(idCampoDinamico){
	//alert("Removendo " + idCampoDinamico);
	var campoDinamico = getElementByIdValido(idCampoDinamico);
	removerCampoDinamico(campoDinamico);
}

function removerCampoDinamico(campoDinamico){
	if(campoDinamico){		
		campoDinamico.remove(); // Remove o campo
	    campoDinamico = null; // Limpa a referência
	}
}

function limparDiv(nmdiv){
	var campodiv = getElementByIdValido(nmdiv);
	campodiv.innerHTML = "";
}


/**
 * nao funcionou!!!
 * @param minhaVariavel
 * @param verificarNaoNula
 * @returns
 */
function existeVar(minhaVariavel, verificarNaoNula=false){
	try{
		var retorno = typeof minhaVariavel !== 'undefined';
		if(verificarNaoNula){
			retorno = retorno && minhaVariavel !== null;
		}
	}catch(ex){
		retorno = false;
	}
	return retorno;
}

function getChamadaLinkJS(urlJanela, pPerguntarFecharJanela=true, pNomeJanelaOpcaoComplementar=null){
	var fechar = false;	
	if(pPerguntarFecharJanela && isPopUPEconti(window)){
		var fechar = window.confirm("Deseja fechar a janela?");
	}	
	//alert(urlJanela);
	if(pNomeJanelaOpcaoComplementar == null){
		window.location.href = urlJanela;		
	}else{
		window.open(urlJanela, pNomeJanelaOpcaoComplementar);	
	}
	if(fechar){
		window.close();		
	}
}

function meuConfirmPersonalizado(mensagem, textoBotaoConfirmar = 'Sim', textoBotaoCancelar = 'Nao', pApenasBotaoFechar=false) {
  return new Promise((resolve) => {
    // 1. Criar a estrutura HTML do popup dinamicamente
    const popupContainer = document.createElement('div');
    popupContainer.style.position = 'fixed';
    popupContainer.style.top = '50%';
    popupContainer.style.left = '50%';
    popupContainer.style.transform = 'translate(-50%, -50%)';
    popupContainer.style.backgroundColor = 'white';
    popupContainer.style.border = '1px solid black';
    popupContainer.style.padding = '20px';
    popupContainer.style.zIndex = '1000'; // Certifique-se de que esteja acima de outros elementos
    popupContainer.style.boxShadow = '0 4px 8px rgba(0, 0, 0, 0.2)';
    popupContainer.style.textAlign = 'center';

    const mensagemElemento = document.createElement('p');
    mensagemElemento.innerHTML  = mensagem;
    popupContainer.appendChild(mensagemElemento);

	if(pApenasBotaoFechar){
		textoBotaoConfirmar = "Fechar";
	}

    const botaoConfirmar = document.createElement('button');
    botaoConfirmar.textContent = textoBotaoConfirmar;
    botaoConfirmar.style.marginRight = '10px';
	popupContainer.appendChild(botaoConfirmar);
	
	//coloca o botao cancelar na ordem certa
	var botaoCancelar = null;
	if(!pApenasBotaoFechar){
		botaoCancelar = document.createElement('button');		    
		botaoCancelar.textContent = textoBotaoCancelar;
		popupContainer.appendChild(botaoCancelar);
	}
    // 2. Adicionar o popup ao body do documento
    document.body.appendChild(popupContainer);

    // 3. Adicionar event listeners aos botÃµes
    botaoConfirmar.addEventListener('click', () => {
      document.body.removeChild(popupContainer); // Remover o popup
      resolve(true); // Resolver a Promise com true (confirmado)
    });
	
	if(botaoCancelar != null){
		botaoCancelar.addEventListener('click', () => {
			      document.body.removeChild(popupContainer); // Remover o popup
			      resolve(false); // Resolver a Promise com false (cancelado)
			    });		
	}			
			
	});  
}

// FunÃ§Ã£o de exemplo para demonstrar o comportamento bloqueador
async function mostrarConfirm(msg) {
  const resultado = await meuConfirmPersonalizado(msg);
  return resultado ;
}

function voltartela() {
	alert(1);	
    history.back();
}

/**
 * Soma apenas os valores positivos ou negativos de um array.
 *
 * @param {number[]} numeros O array de valores float a serem somados.
 * @param {string} tipo Indica o tipo de soma ('positivo' ou 'negativo').
 * @returns {number} O somatório dos valores conforme o tipo indicado.
 * @throws {Error} Se o tipo de soma for inválido.
 */
function somarValores(numeros, tipo) {
    const tipoLowerCase = tipo.toLowerCase();

    // 1. Definição da lógica de filtro com base no tipo
    let filtro;
    if (tipoLowerCase === 'p') {
        // Filtra e mantém apenas os números maiores que zero
        filtro = valor => valor > 0;
    } else if (tipoLowerCase === 'n') {
        // Filtra e mantém apenas os números menores que zero
        filtro = valor => valor < 0;
    } else {
        // Lança um erro se o tipo for inválido
        throw new Error("Tipo de soma inválido. Use 'p' para positivo ou 'n' para negativo.");
    }

    // 2. Aplica o filtro ao array de números
    const valoresFiltrados = numeros.filter(filtro);

    // 3. Soma os valores restantes usando o reduce()
    // O '0' no final é o valor inicial do acumulador
    return valoresFiltrados.reduce((acumulador, valorAtual) => acumulador + valorAtual, 0);
}

/**
 * Filtra uma coleção de strings, retornando apenas aquelas contidas em um texto maior.
 * Retorna null se nenhuma string for encontrada.
 *
 * @param {string[]} colecaoStrings O array de strings para buscar.
 * @param {string} textoBusca A string maior onde a busca será realizada.
 * @param {boolean} caseSensitive Define se a busca diferencia maiúsculas/minúsculas (true) ou não (false).
 * @returns {string[] | null} Uma nova coleção de strings encontradas, ou null se a coleção estiver vazia.
 */
function filtrarStringsContidas(colecaoStrings, textoBusca, caseSensitive = true) {
    
    // 1. Prepara o texto de busca
    const textoBase = caseSensitive ? textoBusca : textoBusca.toLowerCase();

    // 2. Aplica o filtro
    const resultados = colecaoStrings.filter(stringAtual => {
        
        let termoParaComparar = stringAtual;
        
        // Converte o termo de busca para minúsculo, se necessário
        if (!caseSensitive) {
            termoParaComparar = stringAtual.toLowerCase();
        }
        
        // Verifica se o textoBase inclui o termoParaComparar
        return textoBase.includes(termoParaComparar);
    });

    // 3. Verifica o resultado final e retorna null se estiver vazio
    if (resultados.length === 0) {
        return null;
    }
    
    return resultados;
}

// Função que adiciona a classe
// Coloca o foco no campo pCampo
function focarCampo(pCampo){
    if ((!isAcessoMovel()) && (pCampo != null) && (pCampo != "undefined") && (pCampo.type != "hidden") && (pCampo.readOnly != true) && (pCampo.disabled != true)) {
        pCampo.focus();
    }
}

// Função que insere a classe
function focarCampoCSS(elemento) {
    elemento.classList.add("campo-focado");
}
// Função que remove a classe
function desfocarCampoCSS(elemento) {
    elemento.classList.remove("campo-focado");
}

function getElementoPorNome(pNmCampo){
	var campo = null;
	try{
		campo = eval(pNmCampo);	
	}catch(ex){
		//remove os 2 []
		//pNmCheckBox = pNmCheckBox.slice(0, -2);
		campo = document.getElementsByName(pNmCampo);		
	}
	return campo;
}

/*function focarItem(item) {
    const el = typeof item === 'string' ? document.getElementById(item) : item;
    
    if (el) {
        el.focus();

        // 1. Aumenta o tamanho para destacar (funciona em quase todos os browsers)
        el.style.transform = "scale(1.5)";
        el.style.transition = "transform 0.2s ease";

        // 2. Aplica um filtro de inversão ou brilho (isso muda a cor do próprio box)
        el.style.filter = "invert(50%) sepia(100%) saturate(500%) hue-rotate(190deg)"; 

        // 3. Garante que o contorno apareça "para dentro" se o overflow cortar fora
        el.style.outline = "3px solid #007bff";
        el.style.outlineOffset = "-1px"; // O sinal de menos joga o foco para dentro do box

        // Opcional: Remove o efeito após o usuário interagir ou após 2 segundos
        setTimeout(() => {
            el.style.transform = "";
            el.style.filter = "";
            el.style.outline = "";
        }, 2000);
    }
}*/

/*function focarItem(item) {
    const el = typeof item === 'string' ? document.getElementById(item) : item;
    
    if (el) {
        // 1. Garante o foco lógico
        el.focus();

        // 2. Estilo "Vermelho Vibrante" que não é cortado pela DIV
        // Usamos outline interno (offset negativo) para garantir visibilidade
        el.style.setProperty('outline', '2px solid #ff0000', 'important');
        el.style.setProperty('outline-offset', '-2px', 'important'); 
        
        // 3. Filtro que muda a cor do próprio quadrado nativo (de cinza para avermelhado)
        el.style.filter = "sepia(100%) saturate(1000%) hue-rotate(320deg)";
        
        // 4. Efeito de pulsação suave para chamar a atenção
        el.style.transform = "scale(1.2)";
        el.style.transition = "transform 0.2s ease-in-out";

        // Limpeza automática ao interagir ou sair
        const reset = () => {
            el.style.outline = "";
            el.style.outlineOffset = "";
            el.style.filter = "";
            el.style.transform = "scale(1)";
        };

        el.addEventListener('blur', reset, { once: true });
        el.addEventListener('change', reset, { once: true });
        
        // Se o usuário não fizer nada, remove após 3 segundos
        setTimeout(reset, 3000);
    }
}*/

function focarItem(item) {
    const el = typeof item === 'string' ? document.getElementById(item) : item;
    
    if (el) {
        el.focus();

        // 1. O que funcionou: O aumento físico do elemento
        el.style.transform = "scale(1.5)";
        el.style.transition = "transform 0.2s ease";

        // 2. O FILTRO PARA VERMELHO: 
        // Invertemos e rotacionamos a matriz de cores para chegar no tom de alerta
        el.style.filter = "invert(20%) sepia(100%) saturate(5000%) hue-rotate(350deg)"; 

        // 3. A BORDA VERMELHA INTERNA:
        // O segredo do seu layout é o '-1px'. Se for positivo, a DIV corta.
        el.style.outline = "3px solid #ff0000";
        el.style.outlineOffset = "-1px"; 

        // Limpeza automática para não estragar o layout permanentemente
        setTimeout(() => {
            el.style.transform = "";
            el.style.filter = "";
            el.style.outline = "";
            el.style.outlineOffset = "";
        }, 2500);
    }
}

function focarItemId(id) {
    const el = document.getElementById(id);
    if (el) {
        el.focus();
        // Busca o label associado pelo atributo "for"
        const label = document.querySelector(`label[for="${id}"]`);
        if (label) {
            label.style.backgroundColor = "yellow";
            label.style.padding = "5px";
            label.style.borderRadius = "4px";
            
            // Remove o destaque após 2 segundos
            setTimeout(() => {
                label.style.backgroundColor = "";
            }, 2000);
        }
    }
}

function focarLabel(idLabel) { 
    const label = document.getElementById(idLabel);

    if (label) {
		var valorAntigo = label.innerText;
		var novovalor = valorAntigo; 
		//remove os espacos em branco e caracteres invisiveis
		novovalor = novovalor.replace(/\s+/g, '');
		var alerta = !isAtributoValido(novovalor);  
		if(alerta){			
			label.innerText = 'Aqui!';
		}
		
        // 1. Salva o alinhamento atual (caso queira garantir, mas o "" resolve)
        // Aplicamos o destaque sem mexer no alinhamento de texto
        label.style.transition = "all 0.3s ease-in-out";
        label.style.border = "2px solid #ff0000";
        label.style.backgroundColor = "#fff5f5";
        label.style.padding = "2px 8px";
        label.style.borderRadius = "4px";
        label.style.fontWeight = "bold";
        label.style.color = "#d93025";
        
        // Garante que o label aceite bordas sem perder o alinhamento à esquerda
        label.style.display = "inline-block"; 

        // 2. Faz o scroll até o campo
        label.scrollIntoView({ behavior: 'smooth', block: 'center' });

        // 3. O "Reset": Limpa apenas o que foi adicionado pelo destaque
        setTimeout(() => {
            label.style.border = "";
            label.style.backgroundColor = "";
            label.style.color = "";
            label.style.fontWeight = "";
            label.style.padding = "";
            label.style.borderRadius = "";
			
			if(alerta){
				label.innerText = '';
			}		

            // Não limpamos o display ou text-align para não quebrar o layout original
        }, 3000);				
    }
}

function isNumeroInfinito(param){
	return !Number.isFinite(param);
}


function limparCamposPorId(pStrName, apagarExato = false) {
    // 1. Seleciona qualquer campo cujo ID contenha a string informada
    // O seletor [id*="valor"] busca ocorrências em qualquer parte do ID
    var camposParciais = document.querySelectorAll('[id*="' + pStrName + '"]');
    
    camposParciais.forEach(function(campo) {
        // Verifica se o campo possui a propriedade 'value' (input, select, textarea)
        if ('value' in campo) {
			//alert(campo.id + " valor= " + campo.value);
            campo.value = '';
        }
    });

    // 2. Se o parâmetro booleano for true, apaga também o campo com o ID exato
    if (apagarExato) {
        var campoExato = document.getElementById(pStrName);
        if (campoExato && 'value' in campoExato) {
            campoExato.value = '';
        }
    }
}

function removerCamposPorId(pStrName, removerExato = false) {
    // 1. Seleciona qualquer campo cujo ID contenha a string informada
    var camposParciais = document.querySelectorAll('[id*="' + pStrName + '"]');
    
    camposParciais.forEach(function(campo) {
        // Remove o elemento diretamente do DOM (HTML)
        campo.remove();
    });

    // 2. Se o parâmetro booleano for true, remove também o campo com o ID exato
    if (removerExato) {
        var campoExato = document.getElementById(pStrName);
        if (campoExato) {
            campoExato.remove();
        }
    }
}

function toString(dado) {
  // Caso seja um array tradicional (numérico)
  if (Array.isArray(dado)) {
    return dado.join(', ');
  }
  
  // Caso seja um objeto ou array chaveado
  if (typeof dado === 'object' && dado !== null) {
    return Object.entries(dado)
      .map(([chave, valor]) => `${chave}: ${valor}`)
      .join(', ');
  }
  
  // Caso não seja nenhuma das estruturas acima
  return String(dado);
}

function complementarZerosAEsquerda(texto, qtdfinal=3) {
	return complementarCharAEsquerda(texto, "0", qtdfinal);
}

function complementarCharAEsquerda(texto, char, qtdfinal) {
    // Garante que o texto seja uma string. Se for undefined/null, vira string vazia ""
    var stringBase = (texto !== undefined && texto !== null) ? String(texto) : "";
    
    // O método padStart preenche o início da string até atingir o tamanho total (qtdfinal)
    return stringBase.padStart(qtdfinal, char);
}
/*function complementarCharAEsquerda(texto, char, qtdfinal) {
	var retorno = texto + "";
	if (isAtributoValido(texto)) {
		var tam = texto.length;
		// echo $tam. "<br>";
		var i=0;
		alert(tam);
		if (tam < qtdfinal) {
			alert("entrou");
			for(i = 1; i <= (qtdfinal - tam); i ++) {
				retorno = char + retorno;				
				// echo $retorno."<br>";
			}
		}
	}
	
	return retorno;
}*/


