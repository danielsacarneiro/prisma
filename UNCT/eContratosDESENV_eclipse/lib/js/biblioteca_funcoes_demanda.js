/*
 Descricao:
 - Contem funcoes para tratamento de pessoas

 Dependencias:
 - biblioteca_funcoes_principal.js
*/

function setDadosResponsavelAConsultar(cd, idCampoSeletor) {
	var pcampoindadospessoa = getElementByIdValido(idCampoSeletor);
	pcampoindadospessoa.value = cd;
}

function formataFormPorTpDemanda(pNmCampoTpDemanda, pCdTpDemandaAValidar, pColecaoNmObjetosForm) {
	//biblioprincipal
	var campoTpDemanda = document.getElementById(pNmCampoTpDemanda);
	var cdTpDemanda = campoTpDemanda.value;
	var isDemandaAValidar = cdTpDemanda == pCdTpDemandaAValidar;
	habilitarCamposPorNome(pColecaoNmObjetosForm, isDemandaAValidar);	
}

function formataFormTpDemanda(pNmCampoTpDemanda, pNmCampoAtributos) {
	//precisa da bibliotecafuncoesprincipal.js
	campoTpDemanda = document.getElementById(pNmCampoTpDemanda);
	campoCheckBoxAtributos = document.getElementsByName(pNmCampoAtributos);
			
	if(campoTpDemanda.value == 1){
		habilitarCampos(campoCheckBoxAtributos, true, true);			
	}else{
		desmarcarTodosCheckBoxes(pNmCampoAtributos);
		habilitarCampos(campoCheckBoxAtributos, false, false);
	}		
}

function formataFormTpDemandaReajuste(pIDCampoTipo, pIDCampoDivMontanteA, pColecaoTpDemandaReajuste, pIDCampoTipoReajuste, pExibirMensagemErro){
	if(pExibirMensagemErro == null){
		pExibirMensagemErro = true;
	}
	campoTpDemanda = document.getElementById(pIDCampoTipo);
	campoDIVMontanteA= document.getElementById(pIDCampoDivMontanteA);
	campoTpReajuste = document.getElementById(pIDCampoTipoReajuste);
	
	if(campoTpDemanda == null || campoDIVMontanteA == null){
		nmCampo = "";
		if(campoTpDemanda == null){
			nmCampo = pIDCampoTipo;
		}
		if(campoDIVMontanteA == null){
			nmCampo = pIDCampoDivMontanteA;
		}
	
		if(pExibirMensagemErro){
			exibirMensagem(nmCampo + " não encontrado.");
		}
		
		return;
	}
	
	cdTpDemanda = campoTpDemanda.value;	
	isDemandaReajuste = pColecaoTpDemandaReajuste.indexOf(cdTpDemanda) != -1;
	var pColecaoIDCamposRequired = null;
	/*if (pIDCampoTipoReajuste != null){
		pColecaoIDCamposRequired = [pIDCampoTipoReajuste];
	}*/
			
	if(isDemandaReajuste){
		tornarCampoObrigatorio(campoTpReajuste, true);
		//biblioteca_funcoes_principal.js
		esconderDiv(campoDIVMontanteA, pColecaoIDCamposRequired, false);		
	}
	else{ 
		tornarCampoObrigatorio(campoTpReajuste, false);
		esconderDiv(campoDIVMontanteA, pColecaoIDCamposRequired, true);
	}	
}

function formataFormTpDemandaReajusteContrato(pIDCampoTipoDemanda, 
		pIDCampoDivMontanteA, 
		pColecaoTpDemandaContrato, 
		pIDCampoTipoReajuste,
		pIsReajusteSelecionado,
		pExibirMensagemErro){
	
	if(pExibirMensagemErro == null){
		pExibirMensagemErro = true;
	}
	var campoTpDemanda = document.getElementById(pIDCampoTipoDemanda);
	var campoDIVMontanteA= document.getElementById(pIDCampoDivMontanteA);
	var campoTpReajuste = document.getElementById(pIDCampoTipoReajuste);
	
	if(campoTpDemanda == null || campoDIVMontanteA == null){
		nmCampo = "";
		if(campoTpDemanda == null){
			nmCampo = pIDCampoTipoDemanda;
		}
		if(campoDIVMontanteA == null){
			nmCampo = pIDCampoDivMontanteA;
		}
	
		if(pExibirMensagemErro){
			exibirMensagem(nmCampo + " não encontrado.");
		}
		
		return;
	}
	
	var cdTpDemanda = campoTpDemanda.value;	
	var isDemandaContrato = pColecaoTpDemandaContrato.indexOf(cdTpDemanda) != -1;
	var pColecaoIDCamposRequired = null;
	
	//biblioteca_funcoes_principal.js
	esconderDiv(campoDIVMontanteA, pColecaoIDCamposRequired, !isDemandaContrato);		
	tornarCampoObrigatorio(campoTpReajuste, pIsReajusteSelecionado);
}

function formatarCampoPRT(pCampo, pEvento) {

	var vlCampo = pCampo.value;
	var tam = vlCampo.length;

	if (isTeclaFuncional(pEvento)) {
		return;
	}

	// Ignorando a tentativa de colocar máscara durante a digitação em dispositivos móveis
	if (pEvento && isAcessoMovel() && pEvento.type == "keyup") {
		return;
	}

	var filtro = /^([0-9])*$/;
	/*if (!filtro.test(vlCampo)) {
		pCampo.select();
		exibirMensagem(mensagemGlobal(43));
		pCampo.value = pCampo.value.substr(0, tam - 1);
		focarCampo(pCampo);
		return;
	}*/
	//se for inserido caracter especial, o prt ficara sem mascara
	if (filtro.test(vlCampo)) {
		// Tira os '.'
		while (vlCampo.indexOf('.') != -1) {
			vlCampo = vlCampo.replace('.', '');
		}
		// Tira os '-'
		while (vlCampo.indexOf('-') != -1) {
			vlCampo = vlCampo.replace('-', '');
		}
		while (vlCampo.indexOf('/') != -1) {
			vlCampo = vlCampo.replace('/', '');
		}

		var tamanho = vlCampo.length;
		
		if (tamanho > 4 && tamanho <= 9) {
			vlCampo = vlCampo.substr(0, 4) + '.' + vlCampo.substr(4);
		} else if (tamanho > 9 && tamanho <= 13) {
			vlCampo = vlCampo.substr(0, 4) + '.' + vlCampo.substr(4, 5) + '.' + vlCampo.substr(9);
		} else if (tamanho > 13 && tamanho <= 16) {
			vlCampo = vlCampo.substr(0, 4) + '.' + vlCampo.substr(4, 5) + '.' + vlCampo.substr(9,4) + '.' + vlCampo.substr(13);
		} else if (tamanho > 16 && tamanho <= 22) {
			vlCampo = vlCampo.substr(0, 4) + '.' + vlCampo.substr(4, 5) + '.' + vlCampo.substr(9,4) + '.' + vlCampo.substr(13,3) + '-' + vlCampo.substr(16);
		} else if (tamanho > 22) {
			pCampo.value = vlCampo.substr(0, 22);
			formatarCampoPRT(pCampo,pEvento);
			
			return;
		}
	}
	
	pCampo.value = vlCampo;

}

function formatarSituacaoDemanda(pIdCampoSituacao, pIdCampoCheckBoxRevisado, pCampoCheckBoxRevisadoOpcional){
	//se houver mais de um campo com o mesmo ID, pega o ultimo renderizado
	//getUltimoCampoRenderizado fica em bibli.principal...
	var campoSituacao = getUltimoCampoRenderizado(pIdCampoSituacao);
	var campoCheckRevisado = document.getElementById(pIdCampoCheckBoxRevisado);
	
	if(campoCheckRevisado != null){
		if(campoCheckRevisado.type != "checkbox"){
			exibirMensagem("Verifique o campo que chamou a validação.");
			return;
		}
		
		var isMudarSituacaoParaEmAndamento = 
			(pCampoCheckBoxRevisadoOpcional != null 
					&& pCampoCheckBoxRevisadoOpcional.id == pIdCampoCheckBoxRevisado 
					&& pCampoCheckBoxRevisadoOpcional.checked) 
			|| campoCheckRevisado.checked;
		
		if(campoSituacao != null && isMudarSituacaoParaEmAndamento){
			//alert(CD_SITUACAO_DEMANDA_EM_ANDAMENTO);
			// a const CD_SITUACAO_DEMANDA_EM_ANDAMENTO esta em bibli.principal....
			if(campoSituacao.value == CD_SITUACAO_DEMANDA_A_REVISAR){
				//alert(pCampoCheckBoxRevisadoOpcional.name + " " + pCampoCheckBoxRevisadoOpcional.id);
				
				exibirMensagem("Alterando situação...");
				campoSituacao.value = CD_SITUACAO_DEMANDA_EM_ANDAMENTO;			
			}
		}	
	}
}

function isContinuarMesmoComLembrete(pIdCampoTemLembrete){
	var retorno = true;
	//biblio.principal
	var campoTemLembrete = getElementByIdValido(pIdCampoTemLembrete);
	var temLembreteDemanda = campoTemLembrete != null;
	/*var campoSituacao = getElementByIdValido('<?=voDemanda::$nmAtrSituacao?>');
	var isSituacaoFechada = campoSituacao != null && campoSituacao.value == <?=dominioSituacaoDemanda::$CD_SITUACAO_DEMANDA_FECHADA?>;*/
	//alert("lembrete" + temLembreteDemanda + "|situacao" + isSituacaoFechada);
	if(temLembreteDemanda){
		retorno = confirm("HÁ LEMBRETES PENDENTES para a presente demanda. Continuar mesmo assim?");
	}	
	return retorno;
}

function setFiltroDemandaPorUsuario(pArrayIdCampos){
	var campoUsuario = document.getElementById(pArrayIdCampos[0]);
	var campoSituacao = document.getElementById(pArrayIdCampos[1]);
	var cdUsuarioAtual = pArrayIdCampos[2];
	var situacao = pArrayIdCampos[3];

	//biblio...principal	
	if(cdUsuarioAtual != 0){
		//limparFormularioGeral();
		campoUsuario.value = cdUsuarioAtual;
		campoSituacao.value = situacao;
	}else{
		exibirMensagem("Realize o login.");
	}
}

function selecionaResponsavelDistribuicao(idcampousuresp,nmcampousuresp, pIdCriterioFila){
	var parametrosArray = [idcampousuresp, nmcampousuresp, null, pIdCriterioFila];
	selecionaResponsavelDistribuicaoArray(parametrosArray);
}

/**
 * usar selecionaUsuarioRespDistribuicao
 * @deprecated
 */
function selecionaResponsavelDistribuicaoArray(pArray){
	//alert(pArray);
	/*for(o=0;o<pArray.length;o++){
		alert(pArray[o]);		
	}*/
	var idcampousuresp = pArray[0];
	var nmcampousuresp = pArray[1];
	var idcampousuresplogin = pArray[2];
	var pIdCriterioFila  = pArray[3];
		
	var idcampoCdusurespprox = pArray[4];
	var idcampoNmusurespprox = pArray[5];
	var idcampoLoginUsurespprox = pArray[6];	
	
	if(!isAtributoValido(idcampoCdusurespprox)){
		idcampoCdusurespprox = "ID_REQ_CdProxUsuarioFila";
	}
	
	if(!isAtributoValido(idcampoNmusurespprox)){
		idcampoNmusurespprox = "ID_REQ_NmProxUsuarioFila";
	}
	
	var campoCdusuresp = getElementByIdValido(idcampousuresp);
	var campoNmusuresp = getElementByIdValido(nmcampousuresp);
	var campoCdusurespprox = getElementByIdValido(idcampoCdusurespprox);
	var campoNmusurespprox = getElementByIdValido(idcampoNmusurespprox);
	var campoLoginUsurespprox = getElementByIdValido(idcampoLoginUsurespprox);
	var campoCriterioFila = getElementByIdValido(pIdCriterioFila);
	
	/*alert(campoCdusuresp.id);
	alert(campoNmusuresp.id);
	alert(campoCdusurespprox.id);
	alert(campoNmusurespprox.id);*/
	//alert(campoCdusuresp.value);
	if(campoCdusurespprox != null){
		campoCdusuresp.value = campoCdusurespprox.value;
		//alert(campoCdusurespprox.value);
	}else{
		exibirMensagem("Não há usuário para selecionar!");
	}
	
	/*alert(campoCdusuresp[1].value);
	alert(campoCdusurespprox.value);*/

	var campoidcampousuresplogin = null;
	var temlogin = false; 
	if(isAtributoValido(idcampousuresplogin)){
		campoidcampousuresplogin = getElementByIdValido(idcampousuresplogin);
		temlogin = campoidcampousuresplogin != null && campoLoginUsurespprox != null;
	}
	//se for select-one, nao precisa selecionar o nome
	if(campoCdusuresp.type != "select-one"){
		var desresponsavel = "responsável";
		if(campoCdusurespprox != null && campoCdusurespprox.value != null){
			campoNmusuresp.value = campoNmusurespprox.value;
		}else{
			exibirMensagem("Não há "+desresponsavel+" a indicar. Verifique com a gestão.");
		}
	}
	
	if(temlogin){
		campoLoginUsurespprox.value = campoidcampousuresplogin.value;
	}
	
	if(campoCriterioFila != null){
		exibirMensagem("Critério: " + campoCriterioFila.value);
	}
}

function selecionaUsuarioRespDistribuicao(pArrayCampos, pIdCriterioFila){
	//alert(pArray);
	/*for(o=0;o<pArray.length;o++){
		alert(pArray[o]);		
	}*/		
	var idCampoCdUsuRespTela = pArrayCampos[0];
	var idCampoNomeUsuRespTela = pArrayCampos[1];
	var idCampoChaveDadosProxFila = pArrayCampos[2];
	var idCampoCdSetorVinculoRespTela = null;
	var campoCdSetorVinculoUsuRespTela = null;
	//forma para saber se o pArrayCampos tem item na chave 3
	if(3 in pArrayCampos){
		idCampoCdSetorVinculoRespTela = getIdComponenteHTMLPorChave(idCampoCdUsuRespTela, pArrayCampos[3]);
		campoCdSetorVinculoUsuRespTela = getElementByIdValido(idCampoCdSetorVinculoRespTela);	
	}	
			
	var idChaveDadosUsuTela = getIdComponenteHTMLPorChave(idCampoCdUsuRespTela, idCampoChaveDadosProxFila);  
	var campoDadosProxFila = getElementByIdValido(idCampoChaveDadosProxFila);
	var campoDadosUsuTela = getElementByIdValido(idChaveDadosUsuTela);
	var campoCdUsuRespTela = getElementByIdValido(idCampoCdUsuRespTela);
	var campoNomeUsuRespTela = getElementByIdValido(idCampoNomeUsuRespTela);
	
	var campoCriterioFila = getElementByIdValido(pIdCriterioFila);
	
	var chave = campoDadosProxFila.value;
	var arrayDados = chave.split("*");
	//ver vocontratoinfo->getValorChaveDadosUsuarioDistribuicao
	var cdUsu = arrayDados[0];	
	var nomeUsu = arrayDados[1];
	var emailUsu = arrayDados[2];
	var cdSetorUsu = arrayDados[3];
	var msgExibir = "Usuário selecionado: " + nomeUsu;	
	
	if(isAtributoValido(cdUsu)){
		campoCdUsuRespTela.value = cdUsu;
		//se for select-one, nao precisa selecionar o nome
		if(campoCdUsuRespTela.type != "select-one"){
			campoNomeUsuRespTela.value = nomeUsu;
		}
	}else{
		exibirMensagem("Não há usuário para selecionar!");
	}
	
	//atualiza tambem o setorvinculo do usu buscado
	if(campoCdSetorVinculoUsuRespTela != null){
		campoCdSetorVinculoUsuRespTela.value = cdSetorUsu;
	}
	
	//campoDadosUsuTela serve para guardar os dados a serem usados do usuario de forma compilada
	if(campoDadosUsuTela != null){
		campoDadosUsuTela.value = campoDadosProxFila.value;
	}
		
	if(campoCriterioFila != null){
		msgExibir += "\nCritério: " + campoCriterioFila.value;		
	}
	exibirMensagem(msgExibir);
}

function getSituacaoDemanda(chave){
	var pArray = chave.split("*");
	return pArray[3];
}
	
function getChaveRegistroSelecionadoVODemandaArray(chave){
//IMPLEMENTAR METODO NO VOENTIDADE PARA GERAR ESSA FUNCAO DE FORMA AUTOMATICA
//AINDA NAO UTILIZA, A COMPLETAR!!
	var pArray = chave.split("*");
	
	var ano = pArray[0];
	var cd = pArray[1];
	var sqhist = pArray[2];	
	var empenho = pArray[4];
	
	return str;
}


async function convocarAssinaturaArray(pArray){
	var funcao = pArray[0];
	var idCampoRB = pArray[1];
	var chave = pArray[2];
	var msgConfirmacaoSIMNAO = pArray[3];
	var cdSituacaoDemandaAssinatura = pArray[4];

	var campoRB = getElementByIdValido(idCampoRB);
    if (campoRB != null && !isRadioButtonConsultaSelecionado(idCampoRB)){
    	exibirMensagem("Campo a selecionar inexistente!");
        return;
	}
	//alert(chave);
	var arrayChave = chave.split("*");
	var cdSituacao = arrayChave[3];
	var empenho = arrayChave[4];
	var temEmpenho = empenho != -1;
	if(!temEmpenho){
		var isContinuarSemEmpenho = await meuConfirmPersonalizado("O termo NÃO POSSUI EMPENHO registrado: deseja continuar?");
		//var isContinuarSemEmpenho = confirm("O termo NÃO POSSUI EMPENHO registrado: deseja continuar?\n" + msgConfirmacaoSIMNAO + ".");
		if(!isContinuarSemEmpenho){
			return;
		}			
	}

	if(cdSituacao != cdSituacaoDemandaAssinatura){
		var isContinuar = await meuConfirmPersonalizado("A situação da demanda NÃO É 'Em Assinatura': deseja continuar?");
		//var isContinuar = confirm("A situação da demanda NÃO É 'Em Assinatura': deseja continuar?\n" +msgConfirmacaoSIMNAO +".");
		if(!isContinuar){
			return;
		}			
	}	

	var isAssinaturaSEI = await meuConfirmPersonalizado("O termo será assinado pelo SEI?");
	//var isAssinaturaSEI = confirm("O termo será assinado pelo SEI?\n"+msgConfirmacaoSIMNAO+".");
	var inAssinaturaSEI = "N";
	var inEmailSEIAtualizado = "S";
	if(isAssinaturaSEI){
		inAssinaturaSEI = "S";
		var isEmailSEIAtualizado = await meuConfirmPersonalizado("O responsável pela assinatura foi confirmado e seu email atualizado no Econti/SEI?");
		//var isEmailSEIAtualizado = confirm("O email do assinante está atualizado no econti?\n"+msgConfirmacaoSIMNAO+".");
		if(!isEmailSEIAtualizado){
			inEmailSEIAtualizado = "N";
		}
	}	
	
    var url = "convocarAssinatura.php?inAssinaturaSEI=" + inAssinaturaSEI + "&funcao=" + funcao + "&chave=" + chave + "&lupa=S&inEmailSEIAtualizado=" + inEmailSEIAtualizado;	
    abrirJanelaAuxiliar(url, true, false, false);	    
}

function setFiltroDemandaRoboApost(pArrayIdCampos,pArrayIdCamposCheckBox, pHashCamposNameIdCheckBoxApost, pPermitirExportarPlanilhaRobo){
	//alert("inicio");
	//se tiver mais de um filtro oculto, LEMBRAR DE MUDAR AQUI
	var nmCampoFiltroOculto = "nmAtrInFiltroOculto";
	limparFormularioGeral();
	var campoInFiltroExportarRoboApost = document.getElementById(pArrayIdCampos[0]);
	var campoDivFiltroExtra = document.getElementById(pArrayIdCampos[1]);
		
	var campoSetorAtual = document.getElementById(pArrayIdCampos[2]);
	var campoSituacao = document.getElementById(pArrayIdCampos[3]);
	var campoEspecieContrato = document.getElementById(pArrayIdCampos[4]);
	
	campoSetorAtual.value = 2;
	selecionaSelectMultiple(campoSituacao, new Array('7'));
	campoEspecieContrato.value = "AP";
	//nao eh qq pessoa que pode exportar para o robô
	campoInFiltroExportarRoboApost.value = "N";
	//alert("param export planilha robo " + pPermitirExportarPlanilhaRobo);
	if(pPermitirExportarPlanilhaRobo == "S"){
		campoInFiltroExportarRoboApost.value = "S";
	}
	
	//exibe o filtro expansivel
	document.getElementById(nmCampoFiltroOculto).value = "N";
	//exibe filtro oculto
	esconderDiv(campoDivFiltroExtra, null, false);
	
	//marcarCheckBoxId(pIdCheckBoxItem, pDesmarcar, pNmCheckBox, pInNaoDesmarcarTodosCheckBoxes)
	marcarCheckBoxPorColecao(pArrayIdCamposCheckBox);	
	marcarHashCheckBoxNameId(pHashCamposNameIdCheckBoxApost, true);
	//alert("fim");
	/*var pArrayIDCamposExcecao = new Array(idCampoTipoContrato);
	limparFormularioGeral(pArrayIDCamposExcecao);*/
	
	exibirMensagem("Realize a consulta, e, após o retorno dos registros, clique em 'exportarPlanilha'. A exportação só é permitida à CHEFIA.");
}

function formataCampoEnvioEmailAuxiliar(msgDespachoAProcurar, pNmCampoTextoDespacho, pNmCampoInEnvioEmailAux, pNmCampoCdPessoaDestino){
	var arrayAProcurar = msgDespachoAProcurar;
	if(!Array.isArray(msgDespachoAProcurar)){
		arrayAProcurar = new Array(msgDespachoAProcurar);
		//alert("nao eh array");
	}
	var campoTextoDespacho = getElementByIdValido(pNmCampoTextoDespacho);
	var campoCdPessoaDestino = getElementByIdValido(pNmCampoCdPessoaDestino);
	
	if(campoTextoDespacho == null){
		exibirMensagem("Campo texto para verificar envio de mensagem auxiliar inválido!");
		return false;
	}
	var msgDespachoAComparar = campoTextoDespacho.value;
	var isPerguntarEnvioEmail = false;
	var i=0;
	for(i=0;i<arrayAProcurar.length;i++){
		var strABuscar = arrayAProcurar[i];
		//alert(strABuscar + " " + msgDespachoAComparar);
		isPerguntarEnvioEmail = existeString1EmString2(strABuscar,msgDespachoAComparar,false,true);
		if(isPerguntarEnvioEmail){
			//alert("ACHOU");
			break;			
		}
	}
	//alert(msgDespachoAProcurar + " || " + msgDespachoAComparar + " " + isPerguntarEnvioEmail);
	var campoInEnvioEmailAux = getElementByIdValido(pNmCampoInEnvioEmailAux);
	campoInEnvioEmailAux.value = "N";
	if(isPerguntarEnvioEmail){		
		var enviaremailapoio = confirm("Confirma envio de email de aviso ao(s) relacionado(s) à demanda?");
		if(enviaremailapoio){
			/*if(!isAtributoValido(campoCdPessoaDestino.value)){
				exibirMensagem("Para envio de email, a indicação do APOIO é obrigatória!");
				//carregaDadosProximoResponsavel(pNmCampoCdPessoaDestino);
				return false;
			}*/								
			campoInEnvioEmailAux.value = "S";
		}else{
			campoInEnvioEmailAux.value = "N";
		}			
	}	
	return true;
}

function getIdComponenteHTMLPorChave(chave, id, separador=null){
	if(!isAtributoValido(separador)){
		separador = "*"; 
	}
	return chave + separador + id;
}


