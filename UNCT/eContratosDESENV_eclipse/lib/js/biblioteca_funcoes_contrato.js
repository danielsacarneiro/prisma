/*
 Descricao:
 - Contem funcoes para tratamento de pessoas

 Dependencias:
 - biblioteca_funcoes_principal.js
 - biblioteca_funcoes_ajax.js
*/
var g_ID_REQ_InExibirDemandasAConsolidar = "ID_REQ_InExibirDemandasAConsolidar";

var _globalQtdContrato = 1;
function carregaNovoCampoContrato(pNmCampoDiv, pIndice, nmFuncaoJSGenericaSemParametro = null) {	

	getNovoCampoDadosContratoAjax(pNmCampoDiv,pIndice, false, nmFuncaoJSGenericaSemParametro);
	_globalQtdContrato++;
	
	if(_globalQtdContrato > 9){
		exibirMensagem("ATENÇÃO: Muitos contratos podem provocar erro no sistema.");
	}
	//campoQtdContrato = document.getElementById(pNMCampoQtdContratos);
	//campoQtdContrato.value = _globalQtdContrato;		    
}

function limparCampoContrato(pNmCampoDiv, pIndice, pNmCampoDivContratada, pColecaoCamposALimpar, pIsAlterarDemanda) {
	if(pIsAlterarDemanda == null)
		pIsAlterarDemanda = false;
	
	if(pIndice == 1 || pIsAlterarDemanda){
		//biblioteca_funcoes_principal.js	
		//alert(pColecaoCamposALimpar);
		var colecaoElementos = pColecaoCamposALimpar.split(CD_CAMPO_SEPARADOR);
		limparCamposColecaoFormulario(colecaoElementos);
		limpaCampoDiv(pNmCampoDivContratada);
		return;
	}
	getNovoCampoDadosContratoAjax(pNmCampoDiv,pIndice, true);
	_globalQtdContrato--;
	
	//campoQtdContrato = document.getElementById(pNMCampoQtdContratos);
	//campoQtdContrato.value = _globalQtdContrato;
}

function carregaContratada(pIndice, pNmCampoCdContrato, pNmCampoAnoContrato, pNmCampoTipoContrato, pNmCampoCdEspecieContrato, pNmCampoSqEspecieContrato, pNmCampoDivNomePessoa) {
	//alert(pNmCampoCdContrato + " " + pNmCampoAnoContrato + " " + pNmCampoTipoContrato + " " + pNmCampoCdEspecieContrato + " " + pNmCampoSqEspecieContrato + " " + pNmCampoDivNomePessoa);
	//ta na biblioteca_funcoes_pessoa.js
	pNmCampoCdContrato = pNmCampoCdContrato + pIndice;
	pNmCampoAnoContrato = pNmCampoAnoContrato  + pIndice; 
	pNmCampoTipoContrato = pNmCampoTipoContrato + pIndice;
	pNmCampoCdEspecieContrato = pNmCampoCdEspecieContrato + pIndice;
	pNmCampoSqEspecieContrato = pNmCampoSqEspecieContrato + pIndice;
	pNmCampoDivNomePessoa = pNmCampoDivNomePessoa + pIndice;

	//alert(pNmCampoCdContrato + " " + pNmCampoAnoContrato + " " + pNmCampoTipoContrato + " " + pNmCampoCdEspecieContrato + " " + pNmCampoSqEspecieContrato + " " + pNmCampoDivNomePessoa);
	//chama biblioteca_funcoes_pessoa.js
	carregaDadosContratada(pNmCampoAnoContrato, pNmCampoTipoContrato, pNmCampoCdContrato, pNmCampoCdEspecieContrato, pNmCampoSqEspecieContrato,pNmCampoDivNomePessoa);		    
}

function formataFormTpGarantia(pNmCampoTemGarantia, pNmCampoTpGarantia) {
	//precisa da bibliotecafuncoesprincipal.js
	campoTemGarantia = document.getElementById(pNmCampoTemGarantia);
	campoTpGarantia = document.getElementById(pNmCampoTpGarantia);
	
	if(campoTemGarantia.value == "S"){
		habilitarElementoMais(pNmCampoTpGarantia, true, true);			
	}else{		
		habilitarElementoMais(pNmCampoTpGarantia, false, false);
	}		
}

/**
 * 
 * importar a biblioteca funcoes radiobutton
 * @returns
 */
function movimentacoes(chave){	
    url = "movimentacaoContrato.php?chave=" + chave;	
    abrirJanelaAuxiliar(url, true, false, false);    
}

function isCampoValidoParaCalcular(pCampo){
	var temp = getValorCampoMoedaComoNumero(pCampo);
	var retorno = !isNaN(temp);
	return retorno && temp != 0;	
}

function calcularModificacaoNovo(pArrayCampos) {
	
	var campoVlReferencial = pArrayCampos[0];
	var campoVlModAoContrato = pArrayCampos[1];
	var campoVlRealAoContrato = pArrayCampos[2];
	
	var campoVlMensalAtualizado = pArrayCampos[3];
	var campoVlGlobalAtualizado = pArrayCampos[4];
	var campoVlGlobalReal= pArrayCampos[5];
			
	var campoVlMensalBase = pArrayCampos[6];
	var campoVlGlobalBase = pArrayCampos[7];
	
	var campoDtModificacaoFim = pArrayCampos[8];
	var campoDtModificacao = pArrayCampos[9];
				
	var campoNumMesesAoFim = pArrayCampos[10];	
	var campoTpModificacao = pArrayCampos[11];
	var campoNumPercentual = pArrayCampos[12];
	var campoNumPrazo = pArrayCampos[13];
	
	var cdTpSupressao = pArrayCampos[14];
	var cdTpReajuste = pArrayCampos[15];
	var cdTpProrrogacao = pArrayCampos[16];
	var campoVlMensalModAtual = pArrayCampos[17];
	var campoVlBasePercentual = pArrayCampos[18];
	var campoNumPercentualGestor = pArrayCampos[19];
	var campoVlBasePercentualGestor = pArrayCampos[20];
	var campoNumPrazoMater = pArrayCampos[21];
	var campoVlGlobalModAtual = pArrayCampos[22];
	var campoInEscopo = pArrayCampos[23];
	var campoNumPrazoUltimaProrrogacao = pArrayCampos[24];
	var campoCdEspecieContrato = pArrayCampos[25];
	var campoDtVigenciaInicialMater = pArrayCampos[26];

	var tpModificacao = campoTpModificacao.value
	var isSupressao = tpModificacao == cdTpSupressao;
	var isReajuste = tpModificacao == cdTpReajuste;
	//se porque o cdTpReajuste for um array
	if(Array.isArray(cdTpReajuste)){
		isReajuste = (cdTpReajuste.indexOf(tpModificacao) != -1);
	}
	
	var isProrrogacao = tpModificacao == cdTpProrrogacao;
	var fator = 1;
	var percentual = 0;
	var numPrazo = null;
	var numPrazoMater = null;
	var inEscopo = null;
	if(campoInEscopo != null){
		inEscopo = campoInEscopo.value;
		//alert("tem escopo == " + inEscopo);
	}
	
	var isContratoPorEscopo = inEscopo == 'S';
	
	if(isSupressao){
		fator = -1;
	}	
		
	if(isProrrogacao){
		campoVlReferencial.value = "0,00";
		campoVlModAoContrato.value = "0,00";
		campoVlRealAoContrato.value = "0,00";
		campoVlGlobalReal.value = "0,00";

		try{
			campoVlMensalAtualizado.value = campoVlMensalBase.value;
			campoVlGlobalAtualizado.value = campoVlGlobalBase.value;
		}catch(ex){
			;
		}
	}
	
	var numMeses = 0;
	var numMesesAoFinal = 0;
	var numMesesConsolidacao = 0;
	var numPrazoUltimaProrrogacao = null; 
	var permiteCalcularNumMeses = !(campoDtModificacao.value == "" || campoDtModificacaoFim.value == "");
	var dtModificacaoFim = campoDtModificacaoFim.value;
	if(permiteCalcularNumMeses){		
		numPrazo = getValorCampoMoedaComoNumeroValido(campoNumPrazo, 0);
		numPrazoMater = getValorCampoMoedaComoNumeroValido(campoNumPrazoMater, 0);
		//alert(campoNumPrazoMater.value + " " + campoNumPrazoMater.name);
		if(!isContratoPorEscopo){
			numPrazoUltimaProrrogacao = getValorCampoMoedaComoNumeroValido(campoNumPrazoUltimaProrrogacao, 0);
		}else{
			numPrazoUltimaProrrogacao = numPrazoMater;
		}
		//alert(numPrazoUltimaProrrogacao);
		
		numMesesAoFinal = numMeses = getQtMesesAuxiliar(campoDtModificacao.value, dtModificacaoFim);
		var dtVigenciaInicialMater = campoDtVigenciaInicialMater.value;
		numMesesConsolidacao = getQtMesesAuxiliar(dtVigenciaInicialMater, dtModificacaoFim, true);		
				
		//alert("numMesesAoFinal " + numMesesAoFinal + " numPrazoUltimaProrrogacao " + numPrazoUltimaProrrogacao);
		//nao sendo prorrogacao, nao pode aumentar o ult. prazo 
		if(!isProrrogacao && numMesesAoFinal > numPrazoUltimaProrrogacao && numPrazoUltimaProrrogacao > 0){
			exibirMensagem("Prazo restante ("+numMesesAoFinal+" meses) acima do prazo referencial do contrato ("+numPrazoUltimaProrrogacao+" meses). Verifique se as datas estão corretas.");
			campoDtModificacaoFim.value = "";
			
			//exibirMensagem("Prazo restante ("+numMesesAoFinal+" meses) acima do prazo referencial do contrato ("+numPrazoUltimaProrrogacao+" meses). Alterando o prazo restante.");
			//numMesesAoFinal = numPrazoUltimaProrrogacao;
		}
		
		//alert(numMesesAoFinal);
		setValorCampoMoedaComSeparadorMilhar(campoNumMesesAoFim, numMesesAoFinal, 2);
		//alert("teste");
	}
	
	//so executa se satisfizer as condicoes abaixo
	var isExecutar = permiteCalcularNumMeses &&
		!(campoTpModificacao.value == ""
		|| (
				!isCampoValidoParaCalcular(campoVlReferencial)
				&& !isCampoValidoParaCalcular(campoVlModAoContrato)
				&& !isCampoValidoParaCalcular(campoVlMensalAtualizado)
				&& !isCampoValidoParaCalcular(campoVlGlobalAtualizado)
			)
		);
	
	if(isExecutar){		
		var vlMensalModAtual = 0;
		var vlGlobalModAtual = 0;
		vlMensalModAtual = getValorCampoMoedaComoNumeroValido(campoVlMensalModAtual);
		vlGlobalModAtual = getValorCampoMoedaComoNumeroValido(campoVlGlobalModAtual);
				
		var vlReferencialNovo = 0;
		var vlModAoContratoNovo = 0;
		var vlMensalAtualizadoNovo = 0;
		var vlGlobalAtualizadoNovo = 0;

		var vlMensalBase = getValorCampoMoedaComoNumeroValido(campoVlMensalBase);	
		var vlGlobalBase = getValorCampoMoedaComoNumeroValido(campoVlGlobalBase);
		
		var vlReferencial = getValorCampoMoedaComoNumeroValido(campoVlReferencial);
		var vlModAoContrato = getValorCampoMoedaComoNumeroValido(campoVlModAoContrato);
		var vlMensalAtualizado = getValorCampoMoedaComoNumeroValido(campoVlMensalAtualizado);
		var vlGlobalAtualizado = getValorCampoMoedaComoNumeroValido(campoVlGlobalAtualizado);
		
		if(isProrrogacao){
			vlMensalAtualizadoNovo = vlMensalBase;
			vlGlobalAtualizadoNovo = vlGlobalBase;
			
			var numprazoContratoAconsiderar = numPrazoUltimaProrrogacao;
			if(isContratoPorEscopo){
				numprazoContratoAconsiderar = numPrazoMater;
			}
			if(numPrazoUltimaProrrogacao == null || numPrazoUltimaProrrogacao == ""){
				numprazoContratoAconsiderar = numPrazoMater;
			}			
			var isPeriodoDistintoMater = numprazoContratoAconsiderar != numMesesAoFinal;
			//alert(numPrazoMater + " " + numMesesAoFinal + " " + numprazoContratoAconsiderar);
			
			//a ordem de paralisacao nao altera o valorglobal do contrato, posto que o prazo global permanece igual
			var isOrdemParalisacao = campoCdEspecieContrato.value == 'OP';
			
			if(isPeriodoDistintoMater && !isOrdemParalisacao){					 
			//if(!isOrdemParalisacao){
				//bibli.data.js
				//var isProrrogacaoValida = isDataMaior(dtFimVigenciaAtual, dtModificacaoFim, true);
				//if(isProrrogacaoValida){
					if(isContratoPorEscopo){
						//alert(isProrrogacaoValida);
						var numMesesPorEscopo = eval(numprazoContratoAconsiderar) + eval(numMesesAoFinal);
						exibirMensagem("Contrato por escopo: alterando o prazo do contrato, que passa a ser de "+numMesesPorEscopo+" mês(es), em relação ao anterior, que era de "+numprazoContratoAconsiderar+"mês(es), aproximadamente.");
						vlMensalAtualizadoNovo = vlGlobalAtualizadoNovo/numMesesPorEscopo;
					}else{			
						exibirMensagem("Alterando o prazo do contrato, que passa a ser de "+numMesesAoFinal+" mês(es), em relação ao anterior, que era de "+numprazoContratoAconsiderar+"mês(es), aproximadamente." +
								"\nATENÇÃO: Avalie com a gestão a possibilidade de novo contrato mater, tendo em vista a alteração do escopo/prazo global do objeto anterior.");
						vlGlobalAtualizadoNovo = vlMensalAtualizadoNovo*numMesesAoFinal;
					}
				/*}else{
					exibirMensagem("Prorrogação não altera a vigência contratual. Prazo do contrato permanece de "+numprazoContratoAconsiderar+"mês(es), aproximadamente.");
				}*/
			}
		 
		}else if(!isReajuste){
			var atualizarValorMensal = true;
			//quando NAO for reajuste, apenas o valor referencial ou o mod ou o mensal serao inseridos			
			if(eval(vlReferencial) != 0){
				//alert(1);
				vlReferencialNovo = Math.abs(vlReferencial);
				vlReferencialNovo = vlReferencialNovo*fator;
				
				//vlModAoContratoNovo = eval(vlReferencialNovo*numPrazo);
				//o valor eh calculado considerando a ultima prorrogacao do contrato
				vlModAoContratoNovo = eval(vlReferencialNovo*numPrazoUltimaProrrogacao);			
				
			}else if(eval(vlModAoContrato) != 0){
				//alert(2);
				vlModAoContratoNovo = Math.abs(vlModAoContrato);
				vlModAoContratoNovo = vlModAoContratoNovo*fator;								
				
				//vlReferencialNovo = eval(vlModAoContratoNovo/numPrazo);
				vlReferencialNovo = eval(vlModAoContratoNovo/numPrazoUltimaProrrogacao);
			}else{
				//alert(3);
				atualizarValorMensal = false;
				//mensal
				vlMensalAtualizadoNovo = vlMensalAtualizado;
				vlReferencialNovo = eval(vlMensalAtualizadoNovo-vlMensalBase);
				//vlModAoContratoNovo = eval(vlReferencialNovo*numPrazo);
				vlModAoContratoNovo = eval(vlReferencialNovo*numPrazoUltimaProrrogacao);
			}
			
			if(atualizarValorMensal){
				vlMensalAtualizadoNovo = eval(vlMensalBase + vlReferencialNovo);
			} 
			
			//acrescimo e supressao do escopo funciona diferente
			if(isContratoPorEscopo){
				vlGlobalAtualizadoNovo = vlGlobalBase + vlModAoContratoNovo;
				/*vlMensalAtualizadoNovo = eval(vlGlobalAtualizadoNovo/numPrazoMater);
				//aqui o contrato por escopo nao leva em consideracao a prorrogacao e sim o que falta para terminar
				//dai apenas importar o valor global
				vlReferencialNovo = eval(vlModAoContratoNovo/numPrazo);*/
				
				vlMensalAtualizadoNovo = eval(vlGlobalAtualizadoNovo/numMesesConsolidacao);
				//aqui o contrato por escopo nao leva em consideracao a prorrogacao e sim o que falta para terminar
				vlReferencialNovo = eval(vlMensalAtualizadoNovo-vlMensalBase);//eval(vlModAoContratoNovo/numMesesConsolidacao);
				exibirMensagem("Contrato por escopo: considerando o período total de "+numMesesConsolidacao+" mês(es), para o cálculo do valor mensal.");
			}else{
				vlGlobalAtualizadoNovo = vlMensalAtualizadoNovo*numPrazoUltimaProrrogacao;
			}
			
		}else{
			//quando for reajuste, apenas o valor mensal ou global serao inseridos
			if(eval(vlMensalAtualizado) != 0){
				//alert("vlmensal");
				vlMensalAtualizadoNovo = vlMensalAtualizado;
				//vlGlobalAtualizadoNovo = eval(vlMensalAtualizadoNovo*numPrazo);
				vlGlobalAtualizadoNovo = eval(vlMensalAtualizadoNovo*numPrazoUltimaProrrogacao);
			}else if(eval(vlGlobalAtualizado) != 0){
				//alert("vlglobal");
				vlGlobalAtualizadoNovo = vlGlobalAtualizado;				
				//vlMensalAtualizadoNovo = eval(vlGlobalAtualizadoNovo/numPrazo);
				vlMensalAtualizadoNovo = eval(vlGlobalAtualizadoNovo/numPrazoUltimaProrrogacao);
			}
			
			vlReferencialNovo = (vlMensalAtualizadoNovo - vlMensalBase);
			//vlModAoContratoNovo = eval(vlReferencialNovo*numPrazo);
			vlModAoContratoNovo = eval(vlReferencialNovo*numPrazoUltimaProrrogacao);
		}			
		
		setValorCampoMoedaComSeparadorMilhar(campoVlReferencial, vlReferencialNovo, 4);
		setValorCampoMoedaComSeparadorMilhar(campoVlModAoContrato, vlModAoContratoNovo, 4);
		setValorCampoMoedaComSeparadorMilhar(campoVlMensalAtualizado, vlMensalAtualizadoNovo, 4);
		setValorCampoMoedaComSeparadorMilhar(campoVlGlobalAtualizado, vlGlobalAtualizadoNovo, 4);
					
		var vlModReal = eval(vlReferencialNovo*numMesesAoFinal);
		if(isContratoPorEscopo){
			vlModReal = vlModAoContratoNovo;
		}

		setValorCampoMoedaComSeparadorMilhar(campoVlRealAoContrato, vlModReal, 2);
		
		//atualiza o percentual 
		//percentual = eval((vlMensalAtualizadoNovo-vlMensalBase)/vlMensalBase);
		var vlBasePercentualGestor = 0;
		/*alert(campoVlBasePercentualGestor);
		alert(campoVlMensalBase);*/
		try{
			campoVlBasePercentualGestor.value = campoVlMensalBase.value;
		}catch(ex){
			//se levantar o erro aqui, eh porque o campo valor mensal, e qualquer outro do contrato, nao foi carregado
			exibirMensagem("Termo não localizado. Inclua-o no sistema para continuar.");
			return;
		}		

		/*var vlTemp = getValorCampoMoedaComoNumeroValido(campoVlMensalBase);
		campoVlBasePercentualGestor.value = vlTemp;
		setValorCampoMoedaComSeparadorMilhar(campoVlBasePercentualGestor, vlTemp , 2);*/		
		
		if(isContratoPorEscopo){
			campoVlBasePercentualGestor.value = campoVlGlobalBase.value;
		}
		vlBasePercentualGestor = getValorCampoMoedaComoNumeroValido(campoVlBasePercentualGestor);
		 
		percentual = 0;
		var vlBasePercentual = vlMensalModAtual;
		var vlReferencialCalculadoPeloGestor = vlReferencialNovo;
		var vlBaseCalculadoPeloGestor = vlBasePercentualGestor;

		//verifica o percentual
		if(!isReajuste){		
			if(isContratoPorEscopo){
				//contrato por escopo nao tem referencial mensal
				percentual = eval(vlModAoContratoNovo/vlGlobalModAtual);
				vlBasePercentual = vlGlobalModAtual;
				vlReferencialCalculadoPeloGestor = vlModAoContratoNovo;
				vlBaseCalculadoPeloGestor = vlGlobalBase;
				//vlglobal ta vindo 167 ERRADO
				//campoVlGlobalBase EH O QUE TA CERTO
				//alert("vl blog mod base/vl contrato:" + vlGlobalBase);

			}else{
				//quando nao for por escopo, segue o referencial mensal
				percentual = eval(vlReferencialNovo/vlMensalModAtual);
			}
		}
	
		setValorCampoMoedaComSeparadorMilhar(campoNumPercentual, 100*percentual, 4);
		setValorCampoMoedaComSeparadorMilhar(campoVlBasePercentual, vlBasePercentual, 2);		
		//alert("vlreferencia:" + vlReferencialCalculadoPeloGestor + " valor base gestor:" + vlBaseCalculadoPeloGestor);		
		setValorCampoMoedaComSeparadorMilhar(campoNumPercentualGestor, 100*(vlReferencialCalculadoPeloGestor/vlBaseCalculadoPeloGestor), 4);
		
		//alert("vlcampogestor:" + campoNumPercentualGestor.value + " valor base gestor:" + vlBaseCalculadoPeloGestor + " valor referencia gestor:" + vlReferencialCalculadoPeloGestor);

		var arrayCampos = new Array();
		arrayCampos[0] = campoVlReferencial;
		arrayCampos[1] = campoVlModAoContrato;
		arrayCampos[2] = campoVlRealAoContrato;
		
		arrayCampos[3] = campoVlMensalAtualizado;
		arrayCampos[4] = campoVlGlobalAtualizado;
		arrayCampos[5] = campoVlGlobalReal;
	
		arrayCampos[6] = campoVlMensalBase;
		arrayCampos[7] = campoVlGlobalBase;
		
		calcularValorModificacaoAtualizado(arrayCampos);
	}
}

function calcularValorModificacaoAtualizado(pArrayCampos) {
	campoVlReferencial = pArrayCampos[0];
	campoVlModAoContrato = pArrayCampos[1];
	campoVlRealAoContrato = pArrayCampos[2];

	campoVlMensalAtual = pArrayCampos[3];
	campoVlGlobalAtual = pArrayCampos[4];
	campoVlGlobalReal= pArrayCampos[5];
	
	campoVlMensalBase = pArrayCampos[6];
	campoVlGlobalBase = pArrayCampos[7];

	vlReferencial = getValorCampoMoedaComoNumero(campoVlReferencial);
	vlModAoContrato = getValorCampoMoedaComoNumero(campoVlModAoContrato);
	vlRealAoContrato = getValorCampoMoedaComoNumero(campoVlRealAoContrato);	

	vlMensalBase = getValorCampoMoedaComoNumero(campoVlMensalBase);
	vlGlobalBase = getValorCampoMoedaComoNumero(campoVlGlobalBase);	

	//seta campos
	//alert("vl mensal base:" + vlMensalBase +  "vl referencial: " + vlReferencial);
	//setValorCampoMoedaComSeparadorMilhar(campoVlMensalAtual, vlMensalBase + vlReferencial, 2);	
	//setValorCampoMoedaComSeparadorMilhar(campoVlGlobalAtual, vlGlobalBase + vlModAoContrato, 2);
	setValorCampoMoedaComSeparadorMilhar(campoVlGlobalReal, vlGlobalBase + vlRealAoContrato, 2);	
}

function getValorGlobalDoMensal(pCampoValorMensal, pCampoValorGlobal, pQtCasasDecimais, pNumMesesContrato){
	if(pQtCasasDecimais == null){
		pQtCasasDecimais = 2;
	}
	
	if(pNumMesesContrato == null){		
		pNumMesesContrato = 12;
		exibirMensagem("Prazo do contrato não encontrado: utilizando prazo contrato padrão de "+pNumMesesContrato+" meses.");
	}
	
	var vlMensal = getValorCampoMoedaComoNumeroValido(pCampoValorMensal);
	var vlGlobal = eval(pNumMesesContrato*vlMensal);
	setValorCampoMoedaComSeparadorMilhar(pCampoValorGlobal, vlGlobal, pQtCasasDecimais);
}

function setaValorCampoPorFator(pArray){
	var pIdCampoChamada = pArray[0];
	var pIdCampoACorrigir = pArray[1];
	var pIdCampoDataInicial = pArray[2];
	var pIdCampoDataFinal = pArray[3];
	var pIdCampoPrazoUltProrrog = pArray[4];
	var pIdCheckCaracteristica = pArray[5];
	var pCdItemProrrogacao = pArray[6];
	var pQtCasasDecimais = pArray[7];
	var pOperacao = pArray[8];
	var pIdCampoInContratoEscopo = pArray[9];
	
	var pCampoChamada = document.getElementById(pIdCampoChamada);
	if(pCampoChamada != null){
		var vlChamada = getValorCampoMoedaComoNumeroValido(pCampoChamada);
		if(vlChamada == 0){
			return true;
		}		
	}
	
	var isCorrigirValor = confirm("Corrigir valor relacionado?\nATENÇÃO: somente válido para prorrogações. " +
			"Para termos que alterem o valor contratual, tais como acréscimos, supressões e reajustes, o valor mensal e global devem ser detalhadamente conferidos!");
	if(!isCorrigirValor){
		return false;	
	}
	
	var vlACorrigir = getValorCampoPorFator(pArray);
		
	//alert(vlACorrigir);
	if(isCorrigirValor && vlACorrigir != null && vlACorrigir !== false){		
		var pCampoACorrigir = document.getElementById(pIdCampoACorrigir);
		//alert(pFator);
		setValorCampoMoedaComSeparadorMilhar(pCampoACorrigir, vlACorrigir, pQtCasasDecimais);
		pCampoChamada.focus();
		exibirMensagem("Confirme se o valor corrigido está correto.");		
	}
	
	return true;
}

function isTermoAutonomo(pCdTipo,pCdEspecie){
	var isTermoAutonomo = pCdEspecie == "CM" || pCdEspecie == "AJ" || pCdTipo == "J";
	return isTermoAutonomo;
}

/**
 * pega o valor a corrigir baseado no campo informado e periodo de vigencia ou ultima prorrog
 * @param pArray
 * @returns
 */
function getValorCampoPorFator(pArray, pSemMensagem){
	var pIdCampoChamada = pArray[0];
	var pIdCampoACorrigir = pArray[1];
	var pIdCampoDataInicial = pArray[2];
	var pIdCampoDataFinal = pArray[3];
	var pIdCampoPrazoUltProrrog = pArray[4];
	var pIdCheckCaracteristica = pArray[5];
	var pCdItemProrrogacao = pArray[6];
	var pQtCasasDecimais = pArray[7];
	var pOperacao = pArray[8];
	var pIdCampoInContratoEscopo = pArray[9];
	var pIdCampoCdEspecieContrato = pArray[10];
	var pNmCampoTpContagemPrazo = pArray[11];
	var pIdCampoVlPrazo = pArray[12];
	var pIdCampoTpContrato = pArray[13];

	//biblio.checkbox.js
	var isProrrogacao = isItemCheckBoxSelecionado(pIdCheckCaracteristica, pCdItemProrrogacao);
	var isModVigencia = isItemCheckBoxSelecionado(pIdCheckCaracteristica, 13);
	var pCampoDtFimVigenciaAtual = document.getElementById(pIdCampoDataFinal);
	var dtFimVigenciaAtual = pCampoDtFimVigenciaAtual.value;
	var pCampoChamada = document.getElementById(pIdCampoChamada);
	var pCampoACorrigir = document.getElementById(pIdCampoACorrigir);
	var pCampoPrazoUltProrrog = document.getElementById(pIdCampoPrazoUltProrrog);	
	var pCampoCdEspecieContrato = getElementByIdValido(pIdCampoCdEspecieContrato);
	var pCampoTpContrato = getElementByIdValido(pIdCampoTpContrato);
	var tpContrato = null;
	if(pCampoTpContrato != null){
		tpContrato = pCampoTpContrato.value; 
	}
	
	var campoTpContagemPrazo = null;
	var campoVlPrazo = null;
	var vlprazo = 0;
	if(isAtributoValido(pIdCampoVlPrazo)){
		//quer dizer que o prazo foi informado ainda que sem o periodo de vigencia
		campoTpContagemPrazo = getElementByIdValido(pNmCampoTpContagemPrazo);
		campoVlPrazo = getElementByIdValido(pIdCampoVlPrazo);		
		if(campoVlPrazo != null){
			vlprazo = campoVlPrazo.value;
		}		
	}
	
	//$CD_ESPECIE_CONTRATO_ORDEM_PARALISACAO
	var isOrdemParalisacao = pCampoCdEspecieContrato.value == "OP";
	var cdEspecie = pCampoCdEspecieContrato.value;
	var isMater = cdEspecie == "CM";
	
	var isTermoAut = isTermoAutonomo(tpContrato, cdEspecie);
	
	var campoInEscopo = getElementByIdValido(pIdCampoInContratoEscopo);
	var inEscopo = null;
		
	if(campoInEscopo != null){
		inEscopo = campoInEscopo.value;
	}
	var isSemAlerta = pSemMensagem === true;
	
	var isEscopo = inEscopo == 'S';
	//o campoprazo define o prazo da ultima prorrogacao, para os termos que alteram o valor do contrato
	//nao fará diferenca se o termo for uma prorrogacao, pois esta determina um novo periodo de duracao do contrato,
	//determinado, exatamente, pela diferenca entre as datas
	//alert("ultima prorrg." + pCampoPrazoUltProrrog.value);
	var numMesesPeriodoAtual = getNumMesesNoPeriodo(pIdCampoDataInicial, pIdCampoDataFinal, true, pSemMensagem);	
	//alert(numMesesPeriodoAtual);
	var numMesesUltProrrog = null;
		
	//if(!isMater && pCampoPrazoUltProrrog != null && pCampoPrazoUltProrrog.value != null && pCampoPrazoUltProrrog.value != "" && pCampoPrazoUltProrrog.value != 0){
	if(!isTermoAut && pCampoPrazoUltProrrog != null && pCampoPrazoUltProrrog.value != null && pCampoPrazoUltProrrog.value != "" && pCampoPrazoUltProrrog.value != 0){
		numMesesUltProrrog = pCampoPrazoUltProrrog.value;
	}
	
	//alert(numMesesUltProrrog);	
	if(numMesesUltProrrog != null && numMesesPeriodoAtual == null){
		numMesesPeriodoAtual = numMesesUltProrrog;
		if(!isSemAlerta){
			exibirMensagem("Prazo vigência não informado: aplicação de "+numMesesUltProrrog+" mês(es) para cálculo do valor (últm.prorrog. na função 'execução').");
		}		
		//alert(numMesesUltProrrog);
	}
	
	var pFator = 0;
	var numMesesReferencial = getNumMesesFatorValorReferencial(pNmCampoTpContagemPrazo, pIdCampoVlPrazo);	
	if(!isAtributoValido(numMesesPeriodoAtual)){		
		numMesesPeriodoAtual = numMesesReferencial;
	}	
	
	if(isModVigencia || isTermoAut){		
		pFator = numMesesPeriodoAtual;		
		if(!isSemAlerta && isTermoAut){
			exibirMensagem("Termo autônomo: aplicação de "+pFator+" mês(es) para cálculo do valor."); 
		}

	}else if(isProrrogacao){
		if(isEscopo){
			if(numMesesUltProrrog != null){
				//var isDtFimVigenciaDiferente = dtFimVigenciaAtual != "XXX"; 			
				var numMesesASomar = parseInt(numMesesPeriodoAtual);
				//alert("prorrog atual " + numMesesUltProrrog);
				/*if(!isDtFimVigenciaDiferente){
					numMesesASomar = 0;
				}*/				
				var numMesesAConsiderar = parseInt(numMesesUltProrrog) + numMesesASomar;
				pFator = numMesesAConsiderar;
				//alert(pFator + " " + numMesesUltProrrog + " " + numMesesPeriodoAtual);
				/*exibirMensagem("Contrato por escopo. Calculo do valor é feito manualmente.");
				return false;*/
				if(!isSemAlerta){
					exibirMensagem("Contrato por Escopo: aplicação de "+pFator+" mês(es) para cálculo do valor.");
				}
			}
		}else{
			//biblio.datahora.js
			//exibirMensagem("Novo prazo de vigência determinado.");
			pFator = numMesesPeriodoAtual;
		}
		
		//eh prorrogacao mas tera como prazo de ultima prorrog sempre a do termo anterior
		if(isOrdemParalisacao){
			pFator = parseInt(numMesesUltProrrog);
			if(!isSemAlerta){
				exibirMensagem("Ordem de Paralisação NÃO altera o valor referencial contratual. Apenas 'suspende' a execução, servindo como uma prorrogação sui generis.");
			}
		}
	}else{
		if(!isSemAlerta){
			exibirMensagem("NÃO é prorrogação: prazo da relação nao é alterado.");
		}

		pFator = numMesesUltProrrog;
		//nesse caso, deve usar o prazo da ulti prorrog/MATER como prazo padrao, isto quando for caso de acrescimo, supressao...
		//cujo valor do contrato eh determinado pelo prazo ult prorrog/MATER, e nao pelo prazo restante
		if(numMesesUltProrrog == null){
			//nesse caso se trata de um MATER ou contrato sem qq prorrogacao
			numMesesUltProrrog = numMesesPeriodoAtual;
			pFator = numMesesUltProrrog;
			//se ainda for nulo, levanta aviso
			if(isAtributoValido(numMesesReferencial)){
				pFator = numMesesReferencial;
			}			
		}
					
	}	
	//alert(pFator);
	if(!isAtributoValido(pFator) || pFator <= 0 || isNaN(pFator)){		
		if(!isSemAlerta){
			exibirMensagem("Para cálculo do valor, inclua o período de vigência ou indique o prazo do contrato.");
			pCampoChamada.value = "";
			if(campoVlPrazo != null){
				campoVlPrazo.focus();
			}					
		}		
		return false;
	}

	//guarda o num de meses antes que ele seja invertido para o caso de ser uma divisao
	//para que seja permitido exibir o alerta do num de meses no formato correto
	var prazoTempConsiderado = pFator; 
	if(pOperacao == "/"){
		//alert(1);
		pFator = eval(1/pFator);
	}
		
	var vlChamada = getValorCampoMoedaComoNumeroValido(pCampoChamada);
	//alert(vlChamada);
	if(pQtCasasDecimais == null){
		pQtCasasDecimais = 2;
	}
	
	if(!isSemAlerta){
		exibirMensagem("Prazo considerado: "+prazoTempConsiderado+" mês(es) para cálculo do valor.");
	}
	var vlACorrigir = eval(pFator*vlChamada);
	vlACorrigir = arredondarValorMoeda(vlACorrigir, pQtCasasDecimais);
	return vlACorrigir;
}

/**
 * recupera o contrato de um parametro SEI
 * @returns
 */
function getContratoSubstituto(pIDCampo, pNmCampoDiv){
	//alert(inDiasUteis);
	var SEI = document.getElementById(pIDCampo).value;
	
	//alert(SEI);	
	if(SEI != "" && SEI.length > 18){
		chave = SEI;
				
		link = "campoDadosContratoPorSEI.php";
		//biblio ajax
		getDadosPorChaveGenerica(chave, link, pNmCampoDiv);
	}else{
		//limpa o campodiv da contratada
		limpaCampoDiv(pNmCampoDiv);		
	}	
}

/**
 * Precisa da bibliotecadatahora.js
 * 	    		'<?=filtroManterContrato::$nmAtrTpVigencia?>',
	    		'<?=filtroManterContrato::$nmAtrIsTpVigenciaMAxSq?>',
	    		'<?=filtroManterContrato::$ID_REQ_InPublicado?>',
	    		'<?=$pNmCampoCdEspecieContrato?>'
 */
function setFiltroContratosPortalTransparencia(pArrayIdCampos,pArrayEspeciesContratoLAI, pArrayCdTiposContratosLAI){
	var campoTpVigencia = document.getElementById(pArrayIdCampos[0]);
	var campoTpVigenciaMaxSq = document.getElementById(pArrayIdCampos[1]);
	var campoPublicado = document.getElementById(pArrayIdCampos[2]);
	var campoEspecieContrato = document.getElementById(pArrayIdCampos[3]);	
	var campoExercicio = document.getElementById(pArrayIdCampos[4]);
	var idCampoTipoContrato = pArrayIdCampos[5];
	var campoTipoContrato = document.getElementById(idCampoTipoContrato);	
	var campoVlGlobalInicial = document.getElementById(pArrayIdCampos[6]);
	var campoVlGlobalFinal = document.getElementById(pArrayIdCampos[7]);
	var campoDtVigenciaFinalInicial = document.getElementById(pArrayIdCampos[8]);
	var campoInFiltroLAI = document.getElementById(pArrayIdCampos[9]);
	//var campoQtdRegistrosPagina = document.getElementById(pArrayIdCampos[4]);
	var cdTipoContrato = campoTipoContrato.value;
	//alert(cdTipoContrato);	
	//biblio...principal
	var arrayConvenio = ["V","Z"];
	var isConvenio = arrayConvenio.indexOf(cdTipoContrato) != -1;
	
	if(cdTipoContrato == null || cdTipoContrato == ""){
		/*var arrayItensTipoContrato = new Array('C', 'P');
		//bibli*.contrato.js
		selecionaSelectMultiple(campoTipoContrato, arrayItensTipoContrato);
		exibirMensagem("Selecione outros tipos de contrato se deseja refinar a consulta (Ex. CV-SAFI...).");*/		
		exibirMensagem("Selecione o tipo de contrato (Ex. C-SAFI, CV-SAFI...) e repita a operação.");
		limparFormularioGeral();
		return;
	}
	
	var pArrayIDCamposExcecao = new Array(idCampoTipoContrato);
	limparFormularioGeral(pArrayIDCamposExcecao);
		
	campoTpVigenciaMaxSq.value = 'S';
	campoPublicado.value = 'S';
	campoExercicio.value = '';
	//campoQtdRegistrosPagina.value = 'op_todos';	
	selecionaSelectMultiple(campoEspecieContrato, pArrayEspeciesContratoLAI);
		
	if(isConvenio){//convenio
		//campoTpVigencia.value = 4;//traz aqueles com data fim de vigencia nao nula
		campoTpVigencia.value = 1;//traz aqueles com data fim de vigencia nao nula
		campoVlGlobalFinal.value = "0,01";
		campoDtVigenciaFinalInicial.value = "01/01/2023";
		selecionaSelectMultiple(campoTipoContrato, arrayConvenio);
	}else{
		campoTpVigencia.value = 1;
		campoVlGlobalInicial.value = "0,01";
		campoVlGlobalFinal.value = "";
		selecionaSelectMultiple(campoTipoContrato, pArrayCdTiposContratosLAI);
	}
	campoInFiltroLAI.value = "S";
	
	exibirMensagem("Realize a consulta, e, após o retorno dos registros, clique em 'exportarPlanilha'."); 
}

function setFiltroContratosLAI(pArrayIdCampos){
	var campoTpVigencia = document.getElementById(pArrayIdCampos[0]);
	var campoTpVigenciaMaxSq = document.getElementById(pArrayIdCampos[1]);
	var campoEfeitos = document.getElementById(pArrayIdCampos[2]);
	var campoExercicio = document.getElementById(pArrayIdCampos[3]);
	var idCampoTipoContrato = pArrayIdCampos[4];
	var campoTipoContrato = document.getElementById(idCampoTipoContrato);
	
	var campoVlGlobalInicial = document.getElementById(pArrayIdCampos[5]);
	var campoVlGlobalFinal = document.getElementById(pArrayIdCampos[6]);
	var campoInFiltroLAI = document.getElementById(pArrayIdCampos[7]);
	//var campoQtdRegistrosPagina = document.getElementById(pArrayIdCampos[4]);
	var cdTipoContrato = campoTipoContrato.value;
	//alert(cdTipoContrato);	
	//biblio...principal
	var isConvenio = cdTipoContrato == "V";
	
	if(isConvenio){
		exibirMensagem("Tipo 'convênio' selecionado. Realizando a consulta por convênios e afins.");
	} else {
		/*var arrayItensTipoContrato = new Array('C', 'P');
		//bibli*.contrato.js
		selecionaSelectMultiple(campoTipoContrato, arrayItensTipoContrato);
		exibirMensagem("Selecione outros tipos de contrato se deseja refinar a consulta (Ex. CV-SAFI...).");*/		
		exibirMensagem("Tipo 'convênio' NÃO selecionado. Realizando a consulta de contratos e afins (Ex. C-SAFI, C-SUAD...).");
		//limparFormularioGeral();
		//return;
	}
	
	var pArrayIDCamposExcecao = new Array(idCampoTipoContrato);
	limparFormularioGeral(pArrayIDCamposExcecao);
		
	//campoTpVigenciaMaxSq.value = 'S';
	campoEfeitos.checked = true;
	campoExercicio.value = '';
	campoTpVigencia.value = 1;
	
	if(isConvenio){//convenio
		//campoTpVigencia.value = 4;//traz aqueles com data fim de vigencia nao nula
		campoVlGlobalFinal.value = "0,01";		
	}else{		
		campoVlGlobalInicial.value = "0,01";
	}
	
	campoInFiltroLAI.value = "S";
	
	exibirMensagem("Realize a consulta, e, após o retorno dos registros, clique em 'exportarPlanilha'.");
}

function setFiltroContratosLicon(pArrayIdCampos, pArrayParamAux=null){
	var pNmCheckBoxCaracteristicas = null;
	var pArrayIdCaracteristicaTermo = null; 	
	var pArrayEspeciesContrato = null;

	if(pArrayParamAux != null){
		pNmCheckBoxCaracteristicas = pArrayParamAux[0];
		pArrayIdCaracteristicaTermo = pArrayParamAux[1]; 	
		pArrayEspeciesContrato = pArrayParamAux[2];
	}
	
	var campoPublicado = document.getElementById(pArrayIdCampos[0]);
	var campoInLicon = document.getElementById(pArrayIdCampos[1]);
	var campoEspecieContrato = document.getElementById(pArrayIdCampos[2]);
	var campoSqMaxEspecie = document.getElementById(pArrayIdCampos[3]);
	var campoAnoInicial = document.getElementById(pArrayIdCampos[4]);
	var campoAnoMapaContratosLicon = document.getElementById(pArrayIdCampos[5]);
	var campoTipoContrato = document.getElementById(pArrayIdCampos[6]);
	var campoDtVigenciaInicialInicio = document.getElementById(pArrayIdCampos[7]);
	var campoDtVigenciaInicialFim = document.getElementById(pArrayIdCampos[8]);

	var campoAssinado = document.getElementById(pArrayIdCampos[9]);
	var campoDtExecucaoInicio = document.getElementById(pArrayIdCampos[10]);
	var campoDtExecucaoFim = document.getElementById(pArrayIdCampos[11]);

	var campoDtAssinaturaInicio = document.getElementById(pArrayIdCampos[12]);
	var campoDtAssinaturaFim = document.getElementById(pArrayIdCampos[13]);

		var anoMapaContratosLicon = campoAnoMapaContratosLicon.value;
	if(anoMapaContratosLicon == null || anoMapaContratosLicon == ""){
		exibirMensagem("Selecione o ano do mapa de contratos do Licon.");
		campoAnoMapaContratosLicon.focus();
		return 
	}
	//biblio...principal
	limparFormularioGeral();
	
	var isEnvioRemessa = confirm("O filtro se refere ao envio mensal Remessa TCE?");
	
	//selecionaSelectMultiple(campoEspecieContrato, pArrayEspeciesContrato);	
	//function marcarCheckBoxId(pIdCheckBoxItem, pDesmarcar, pNmCheckBox, pInNaoDesmarcarTodosCheckBoxes);
	marcarCheckBoxNameId(pNmCheckBoxCaracteristicas, pArrayIdCaracteristicaTermo, true); 
		
	//campoPublicado.value = 'S';
	campoAssinado.value = 'S';	
	campoInLicon.value = 'N';
	campoAnoInicial.value = 2013;

	/*campoDtVigenciaInicialInicio.value = '01/01/' + anoMapaContratosLicon;
	campoDtVigenciaInicialFim.value = '31/12/' + anoMapaContratosLicon;*/
	var campoData1 = campoDtExecucaoInicio;
	var campoData2 = campoDtExecucaoFim;
	if(isEnvioRemessa){
		campoData1 = campoDtAssinaturaInicio;
		campoData2 = campoDtAssinaturaFim;
	}
	
	campoData1.value = '01/01/' + anoMapaContratosLicon;
	campoData2.value = '31/12/' + anoMapaContratosLicon;

	campoAnoMapaContratosLicon.value = anoMapaContratosLicon;
	//somente os contratos CSAFI e PROFISCO
	var arrayItensTipoContrato = new Array('C', 'P', 'U', 'T');
	selecionaSelectMultiple(campoTipoContrato, arrayItensTipoContrato);
	//campoSqMaxEspecie.value = 'S';
	
	exibirMensagem("Para refinar a busca, selecionar o ano e o tipo de contrato (Ex. C-SAFI, C-PROFISCO...)."
			+ "\n=> Trata-se somente de uma consulta pré-definida."		
			+ "\n=> LEMBRE-SE de indicar o mês do remessa, se for o caso."
			+ "\n=> Contratos anteriores a 2013 NÃO SÃO REGISTRADOS.");
}

//Formata o proclic para o padrao SEFAZ
function getValorCampoProcLicitatorio(pCampo) {

	var vlCampo = pCampo.value;
	var tam = vlCampo.length;

	// Tira os '.'
	/*while (vlCampo.indexOf('.') != -1) {
		vlCampo = vlCampo.replace('.', '');
	}*/
	// Tira os ' '
	while (vlCampo.indexOf(' ') != -1) {
		vlCampo = vlCampo.replace(' ', '');
	}
	
	// Tira os '/'
	while (vlCampo.indexOf('/') != -1) {
		vlCampo = vlCampo.replace('/', '.');
	}
	
	tam = vlCampo.length;
	vlCampo = vlCampo.toUpperCase();
	
	
	/*if (tam > 14) {
		tam = 14;
		vlCampo = vlCampo.substr(0, 14);
	}*/
			
	/*if ((tam < 11 ) || (tam > 11 && tam < 14)){
		return;	
	}
	if (tam == 11 && isCampoCNPFouCNPJValido(pCampo, true, true)){
		formatarCampoCNPF(pCampo, pEvento)
	}else if (tam == 14 ){
		formatarCampoCNPJ(pCampo, pEvento)
	}*/
	
	return vlCampo;
}

//usado no metodo onblur ou onkeyup
function formatarCampoProcLicitatorio(pCampo, pEvento) {
	if (isTeclaFuncional(pEvento)) {
		return;
	}

	var vlCampo = pCampo.value;
	var tam = vlCampo.length;	

	vlCampo = getValorCampoProcLicitatorio(pCampo);
	pCampo.value = vlCampo;
}

// Valida se o proclic eh da SEFAZ
function isCampoProcLicitatorioSEFAZValido(pCampo, pInObrigatorio, pSemMensagem) {
  var vlCampo = pCampo.value;
  vlCampo = vlCampo.replaceAll(" ","");
  vlCampo = vlCampo.replaceAll("/",".");
  vlCampo = vlCampo.replaceAll("\\",".");
  vlCampo = vlCampo.replaceAll("º","");
  vlCampo = vlCampo.replaceAll("_",".");
  
  var tam = vlCampo.length;
  var msg = "";
  
  var isPLSEFAZ = vlCampo.indexOf('SAD') == -1 && vlCampo.indexOf('SEFAZ') != -1;

	if (pInObrigatorio != null) {
		if (pInObrigatorio) {
			if (pCampo.className == "campoobrigatorio") {
				msg = "\n" + mensagemGlobal(0);
			} else {
				msg = "\n" + mensagemGlobal(12);
			}

		} else {
			msg = "\n" + mensagemGlobal(1);

			if (vlCampo == "")
				return true;
		}
	}

	var filtro = /^([A-Z0-9.-])*$/;
	if (!filtro.test(vlCampo)) {
		if (!pSemMensagem) {
			selecionarCampo(pCampo);
			exibirMensagem(mensagemGlobal(43) + msg);
			focarCampo(pCampo);
		}

		return false;
	}

	/*numcnpf = vlCampo;
	numcnpf = numcnpf.toString().replace("-", "");
	numcnpf = numcnpf.toString().replace(".", "");
	numcnpf = numcnpf.toString().replace(".", "");
	numcnpf = numcnpf.toString().replace("/", "");*/

	/*if(isPLSEFAZ){
		if (!pSemMensagem) {
			selecionarCampo(pCampo);
			exibirMensagem("Verifique o formato do numero do PL." + msg);
			focarCampo(pCampo);
		}

		return false;
	}*/
	
	pCampo.value = vlCampo;
	return true;
	
}

// Formata o campo CNPF "pCampo" passado como parâmetro
function formatarCampoCNPF(pCampo, pEvento) {
	var vlCampo = pCampo.value;
	var tam = vlCampo.length;

	if (isTeclaFuncional(pEvento)) {
		return;
	}

	// Ignorando a tentativa de colocar máscara durante a digitação em dispositivos móveis
	if (pEvento && isAcessoMovel() && pEvento.type == "keyup") {
		return;
	}

	// Tira os '.'
	while (vlCampo.indexOf('.') != -1) {
		vlCampo = vlCampo.replace('.', '');
	}
	// Tira os '-'
	while (vlCampo.indexOf('-') != -1) {
		vlCampo = vlCampo.replace('-', '');
	}
	// Caso seja grande demais, trunca.
	var tamanho = vlCampo.length;
	/*if (tamanho > 11) {
		tamanho = 11;
		vlCampo = vlCampo.substr(0, 11);
	}*/

	var filtro = /^([0-9])*$/;
	if (!filtro.test(vlCampo)) {
		pCampo.select();
		exibirMensagem(mensagemGlobal(90));
		pCampo.value = pCampo.value.substr(0, tam - 1);
		focarCampo(pCampo);
		return;
	}

	if (tamanho > 3 && tamanho <= 6) {
		vlCampo = vlCampo.substr(0, 3) + '.' + vlCampo.substr(3);
	} else if (tamanho > 6 && tamanho <= 9) {
		vlCampo = vlCampo.substr(0, 3) + '.' + vlCampo.substr(3, 3) + '.' + vlCampo.substr(6);
	} else if (tamanho > 9) {
		vlCampo = vlCampo.substr(0, 3) + '.' + vlCampo.substr(3, 3) + '.' + vlCampo.substr(6, 3) + '-' + vlCampo.substr(9);
	}

	pCampo.value = vlCampo;

	/*if (tamanho >= 11) {
		isCampoCNPFValido(pCampo);
	}*/
}

function getChaveVOContratoArray(pArray, $isCampoObrigatorio=false){
	var campoAnoContrato = getElementByIdValido(pArray[0]);
	var campoCdContrato = getElementByIdValido(pArray[1]);
	var campoTipoContrato = getElementByIdValido(pArray[2]);	
	var campoCdEspecie = getElementByIdValido(pArray[3]);
	var campoSqEspecie = getElementByIdValido(pArray[4]);
		
	var cdContrato = campoCdContrato.value;
	var anoContrato = campoAnoContrato.value;
	var tipoContrato = campoTipoContrato.value;
	var cdEspecie = campoCdEspecie.value;
	var sqEspecie = campoSqEspecie.value;
	
	if($isCampoObrigatorio && (cdContrato == "" || anoContrato == "" || tipoContrato == "" || cdEspecie == "" || sqEspecie == "")){
		exibirMensagem("Selecione os dados do contrato.");
		return -1;
	}
	
	var str = "null"+ CD_CAMPO_SEPARADOR + anoContrato + CD_CAMPO_SEPARADOR + cdContrato + CD_CAMPO_SEPARADOR + tipoContrato + CD_CAMPO_SEPARADOR + cdEspecie + CD_CAMPO_SEPARADOR + sqEspecie;
	
	return str;
}

function formatarCampoContratoEfisco(pCampo, pEvento) {
	var vlCampo = pCampo.value;
	var tam = vlCampo.length;
	if (isTeclaFuncional(pEvento)) {
		return;
	}

	// Ignorando a tentativa de colocar mÃ¡scara durante a digitaÃ§Ã£o em dispositivos mÃ³veis
	if (pEvento && isAcessoMovel() && pEvento.type == "keyup") {
		return;
	}

	var filtro = /^([0-9/])*$/;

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
		//alert(tamanho);
		
		if (tamanho > 4 && tamanho < 9) {
			vlCampo = vlCampo.substr(0, 5) + '/' + vlCampo.substr(5);
		} else if (tamanho >= 9 && tamanho <= 17) {
			vlCampo = vlCampo.substr(0, 5) + '/' + vlCampo.substr(5, 4) + '/' + vlCampo.substr(9);
			//vlCampo = vlCampo.substr(0, 11) + '/' + vlCampo.substr(11);
		} else {
			vlCampo = vlCampo.substr(0, 17);
			/*formatarCampoContratoEfisco(pCampo,pEvento);			
			return;*/
		}
		
		/*if (tamanho > 4 && tamanho <= 9) {
			vlCampo = vlCampo.substr(0, 4) + '/' + vlCampo.substr(4);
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
		}*/
		
	}
	
	pCampo.value = vlCampo;
}

function getValorContratoEventoItem(pArray, pCampo=null, pColecaoAcrescimoSupressao=null){
	var campoVlUnitario = getElementByIdValido(pArray[0]);
	var campoQtd = getElementByIdValido(pArray[1]);
	var campoFator = getElementByIdValido(pArray[2]);
	var campoVlItem = getElementByIdValido(pArray[3]);
	var campoTpEvento = getElementByIdValido(pArray[4]);
	var isAcresSupre = pArray[5];
	var naoValidarErroOperacao = pArray[6];
	if(naoValidarErroOperacao == null){
		naoValidarErroOperacao = false;
	}
	
	var isCampoVlUnitarioInativo = campoVlUnitario.readOnly || campoVlUnitario.disabled;
	var isAtualizarQTD = isCampoVlUnitarioInativo;
	//alert(campoVlUnitario.readOnly + "||" + campoVlUnitario.disabled);
	
	//alert(campoTpEvento.value);	
	if(campoTpEvento.value == ""){
		exibirMensagem("Selecione o tipo do evento!");
		campoTpEvento.focus();
		return;
	}
	
	var tpEvento = parseInt(campoTpEvento.value);	
	if(isAcresSupre == undefined && pColecaoAcrescimoSupressao == null){
		exibirMensagem("Operação inválida: parâmetros incorretos.");
		return;
	}else if(pColecaoAcrescimoSupressao != null){		
		isAcresSupre = pColecaoAcrescimoSupressao.indexOf(tpEvento) != -1;
		//alert(isAcresSupre);
	}
	
	isAtualizarQTD = isAtualizarQTD || isAcresSupre;
	
	//alert(isAcresSupre == undefined);
	//VERIFICA SE EH MATER	
	var isMater = campoTpEvento != null &&  tpEvento == 6;
	var isModificacao = campoTpEvento != null &&  tpEvento == 7;
	var isExibirOrientacao = !isMater && !naoValidarErroOperacao;
	
	var isReajuste = tpEvento == 5 || tpEvento == 11 || tpEvento == 12;
	var campoAalterar = campoVlItem;
	//alert("reajuste " + isReajuste + " acrescimo " + isAcresSupre + " colecao " + pColecaoAcrescimoSupressao);
	//sera reajuste quando o valor unitario for alterado, que resultara numa alteracao no valor do item
	var qtdCasas = 4;
	if(pCampo != null){
		if(pCampo.name == campoQtd.name){
			if(isReajuste && isExibirOrientacao){
				exibirMensagem("Operação inválida: Reajuste não permite alteração da quantidade.");
				return;
			}
			//acrescimo
			campoAalterar = campoVlItem;
		}else if(pCampo.name == campoVlUnitario.name){
			campoAalterar = campoVlItem;
			
		}else if(pCampo.name == campoVlItem.name){
			//if(isAcresSupre){			
			if(isModificacao){
				campoAalterar = campoFator;
			}else if(isAtualizarQTD){
				campoAalterar = campoQtd;
			}else{
				campoAalterar = campoVlUnitario;
			}
		}else{
			exibirMensagem("Operação inválida: campo não reconhecido.");
			return;			
		}
	}
	
	var vlUnitario = getValorCampoMoedaComoNumeroValido(campoVlUnitario);
	var vlItem = getValorCampoMoedaComoNumeroValido(campoVlItem);
	var vlAnterior = vlItem;
	var qtd = getValorCampoMoedaComoNumeroValido(campoQtd);
	var fator = getValorCampoMoedaComoNumeroValido(campoFator);

	//alert(vlUnitario + " " + vlItem + " " + campoAalterar.name);
	if(vlUnitario == 0 && vlItem == 0){		
		return;
	}	
	//alert(1);	
	var vlFim = 0;
	var perguntar = false;
	var $msgret = "Qtd.";
	if(campoAalterar.name == campoVlItem.name){
		vlFim = eval(vlUnitario*qtd*fator);
		$msgret = "Vl.Item";
	}else if(campoAalterar.name == campoVlUnitario.name){		
		vlFim = 0;
		if(qtd != 0 && fator != 0){
			vlFim = eval(vlItem/(qtd*fator));
		}
		$msgret = "Vl.Unitário";
		perguntar = true;
	}else if(campoAalterar.name == campoFator.name){
		//qtd
		vlFim = 0;
		if(vlUnitario != 0 && fator != 0){
			vlFim = eval(vlItem/(qtd*vlUnitario));
		}
		$msgret = "Fator";
	}else{	
		//qtd
		vlFim = 0;
		if(vlUnitario != 0 && fator != 0){
			vlFim = eval(vlItem/(vlUnitario*fator));
		}
	}
	
	var confirma = true;
	if(perguntar){
		confirma = confirm("Deseja alterar o " + $msgret + " ?");
	}	
	
	if(confirma){
		exibirMensagem("Alterando " + $msgret);
		campoAalterar.value = "0,00";
		if(!isNaN(vlFim)){
			//alert(qtdCasas);
			setValorCampoMoedaComSeparadorMilhar(campoAalterar, vlFim, qtdCasas);
		}else{
			campoAalterar.value="Erro";
		}
	}	
	
	//alert(vlItem);
	return vlAnterior;
}

/**
 * funcao chamada na tela de acrescimo supressao
 * @param pArray
 * @param pCampoChamada
 * @param pColecaoAcrescimoSupressao
 * @returns
 */
function getValorContratoEventoItemAcrescimoSimulacao(pArray, pCampoChamada, pColecaoAcrescimoSupressao=null){
	var campoVlUnitario = getElementByIdValido(pArray[0]);
	var campoQtd = getElementByIdValido(pArray[1]);
	var campoFator = getElementByIdValido(pArray[2]);
	var campoVlItem = getElementByIdValido(pArray[3]);
	var campoTpEvento = getElementByIdValido(pArray[4]);
	var campoVlItemAcrescidoOpcional = getElementByIdValido(pArray[5]);	
	var campoQtdItemAcrescidoOpcional = getElementByIdValido(pArray[6]);
	
	if(pCampoChamada == null){
		exibirMensagem("Campo chamada não pode ser vazio.");
		return 0;
	}
	
	var qtdCasas = 4;
	var vlItemAcrescido = 0;
	var qtdItemAcrescido = 0;
	var isValorAcrescidoOpcionalAlterado = false;
	var isQTDAcrescidoOpcionalAlterado = false;
	if(campoVlItemAcrescidoOpcional != null || campoQtdItemAcrescidoOpcional != null){
		vlItemAcrescido = getValorCampoMoedaComoNumeroValido(campoVlItemAcrescidoOpcional);
		isValorAcrescidoOpcionalAlterado = vlItemAcrescido != 0;		
		if(isValorAcrescidoOpcionalAlterado){
			//altera o valor do item conforme o informado no campo opcional
			setValorCampoMoedaComSeparadorMilhar(campoVlItem, getValorCampoMoedaComoNumeroValido(campoVlItem) + vlItemAcrescido, qtdCasas);
		}else{
			qtdItemAcrescido = getValorCampoMoedaComoNumeroValido(campoQtdItemAcrescidoOpcional);
			isQTDAcrescidoOpcionalAlterado = qtdItemAcrescido != 0;
			if(isQTDAcrescidoOpcionalAlterado){
				//altera o valor do item conforme o informado no campo opcional
				setValorCampoMoedaComSeparadorMilhar(campoQtd, getValorCampoMoedaComoNumeroValido(campoQtd) + qtdItemAcrescido, qtdCasas);
			}
		}
	}

	var isQTDAlterado = pCampoChamada.name == campoQtd.name || isQTDAcrescidoOpcionalAlterado;
	var isValorUnitarioAlterado = !isQTDAlterado;
	//var isQTDAlterado = pCampoChamada.name.indexOf("qtd") != -1;
	var isValorItemAlterado = pCampoChamada.name == campoVlItem.name || isValorAcrescidoOpcionalAlterado;
	//OPERACAO DEFAULT EH MUDAR O VLITEM
	var campoAalterar = campoVlItem;	
	//se foi alterado o vlitem, muda o campo a alterar
	if(isValorItemAlterado){
		isQTDAlterado = confirm("Selecione 'OK' em se tratando de ACRESC./SUPRESSÃO e 'Cancelar' para REAJUSTE ou similares.");
		isValorUnitarioAlterado = !isQTDAlterado;		
		if(isQTDAlterado){
			campoAalterar = campoQtd;
		}else{
			campoAalterar = campoVlUnitario;
		}	
	}
	
	var vlUnitario = getValorCampoMoedaComoNumeroValido(campoVlUnitario);
	var vlItem = getValorCampoMoedaComoNumeroValido(campoVlItem);
	var vlAnterior = vlItem;
	var qtd = getValorCampoMoedaComoNumeroValido(campoQtd);
	var fator = getValorCampoMoedaComoNumeroValido(campoFator);

	//alert(vlUnitario + " " + vlItem + " " + campoAalterar.name);
	if(vlUnitario == 0 && vlItem == 0){		
		return;
	}	
	//alert(1);	
	var vlFim = 0;
	if(campoAalterar.name == campoVlItem.name){
		vlFim = eval(vlUnitario*qtd*fator);
	}else if(campoAalterar.name == campoVlUnitario.name){
		vlFim = 0;
		if(qtd != 0 && fator != 0){
			vlFim = eval(vlItem/(qtd*fator));
		}
	}else{
		//qtd
		vlFim = 0;
		if(vlUnitario != 0 && fator != 0){
			vlFim = eval(vlItem/(vlUnitario*fator));
		}
	}
	
	campoAalterar.value = "0,00";
	if(!isNaN(vlFim)){
		//alert(qtdCasas);
		setValorCampoMoedaComSeparadorMilhar(campoAalterar, vlFim, qtdCasas);
	}else{
		campoAalterar.value="Erro";
	}

	var retorno = new Array();
	//um das informacoes de retorno eh indicar se a qtd foi alterada
	//permite retornar mais coisa se necessario
	retorno[0] = isQTDAlterado;
	return retorno;
}

function isContratoEmpenhoValido(pNmCampo){
	var campo = getElementByIdValido(pNmCampo);
	var vlSemEmpenho = "-1,00";	
	//alert("teste " + parseInt(campo.value) == -1);	
	var retorno = campo != null && isAtributoValido(campo.value) && campo.value != vlSemEmpenho;
	//alert(" is empenho valido " + Number(campo.value));	
	return retorno;
}

function getChaveContratoItemIdRequisicao(chaveItem, idRequisicao, separador="*"){
	var chavecampo = idRequisicao + separador + chaveItem;	
	return chavecampo;
}

function getCampoFormChaveContratoItem(chaveItem, idRequisicao, separador="*"){
	var chavecampo = getChaveContratoItemIdRequisicao(chaveItem, idRequisicao, separador);
	//alert(chavecampo);
	var retorno = getElementByIdValido(chavecampo);
	return retorno;
}

var _sqUltimoLoteRegistrado = 0;
/**
 * funcao que simula o percentual em caso de alteracoes contratuais
 * @param chaveItem
 * @param vlContratoMaterAtualizado
 * @param vlPercentualLimiteLegal
 * @param pArrayIdRequisicao vem determinhado via PHP ja na tela html
 * @param numCasasDecPerc
 * @param numCasasDecValor
 * @returns
 */
function setValorPercentual(pCampoChamada, pArrayIdRequisicao, pArrayCampoIndicadores,numCasasDecPerc=2,numCasasDecValor=4, separadorLote="_") {
	var tam = pArrayIdRequisicao.length;
	var arraytemp = pCampoChamada.id.split("*");
	var idCampoChamada = arraytemp[0];
	var chaveItem = arraytemp[1];
		
	idCampoChamada = idCampoChamada.toUpperCase();
	var isAlteracaoVlUnitario = idCampoChamada.indexOf("vu") != -1;
	var isAlteracaoQTD = pArrayCampoIndicadores[0];
	
	isAlteracaoQTD = isAlteracaoQTD || idCampoChamada.indexOf("QTD") != -1;	
	
	var indiceIDs = 0;
	var ids = "";
	var arrayCamposUsaveis = new Array();
	//alert(tam);
	//indica o numero de componentes FIXOS, cuja ordem nao pode ser alterada, AO FINAL do retorno de vocontratoeventoitem::getArrayIdsRequisicaoAcrescimoSupres 
	var numIdReqFixos = 4;
	for(indiceIDs=1;indiceIDs<tam-numIdReqFixos;indiceIDs++){
		try{
			ids = pArrayIdRequisicao[indiceIDs];
			var campo = getCampoFormChaveContratoItem(chaveItem, ids);
			arrayCamposUsaveis[indiceIDs] = campo;
			//alert(indiceIDs + " " + campo.id);
		}catch(ex){
			break;
		}
	}
	
	//sequencia eh importante, depende da ordem e conteudo do pArrayIdRequisicao
	var campoVlAtualContrato = getElementByIdValido(pArrayIdRequisicao[0]);
	var campoPercAcrescimoLegal = getElementByIdValido(pArrayIdRequisicao[tam-numIdReqFixos]);
	var campoVlAlteradoContrato = getElementByIdValido(pArrayIdRequisicao[tam-(numIdReqFixos-1)]);
	var campoVlMATERAtualizadoContrato = getElementByIdValido(pArrayIdRequisicao[tam-(numIdReqFixos-2)]);	
	var nmCampoIsContratoPorLote = pArrayIdRequisicao[tam-(numIdReqFixos-3)];
	
	var campoIsContratoPorLote = getElementByIdValido(nmCampoIsContratoPorLote);
	var sqlote = null;
	var cditemefisco = null;
	
	var campoVlLoteMaterAtualizado = campoVlLoteAtual = vlLoteMaterAtualizado = vlLoteAtual = null;
	var isPorLote = campoIsContratoPorLote != null && campoIsContratoPorLote.value=='S';	
	if(isPorLote){
		arraytemp = chaveItem.split(separadorLote);
		sqlote = arraytemp[1];
		cditemefisco = arraytemp[0];		

		campoVlLoteMaterAtualizado = getCampoFormChaveContratoItem("idCampoVlMATERAtualizadoContrato", sqlote); 
		campoVlLoteTermoAnterior = getCampoFormChaveContratoItem("idCampoVlAtualContrato", sqlote);
		campoVlLoteAtual = getCampoFormChaveContratoItem("idCampoVlAtualLoteContrato", sqlote);
		
		vlLoteMaterAtualizado = getValorCampoMoedaComoNumeroValido(campoVlLoteMaterAtualizado);
		vlLoteTermoAnterior = getValorCampoMoedaComoNumeroValido(campoVlLoteTermoAnterior);
		vlLoteAtual = getValorCampoMoedaComoNumeroValido(campoVlLoteAtual);

		exibirMensagem("Simulação por Lote");
	}else{
		exibirMensagem("Simulação por Item");
	}
	
	var vlContratoAlteradoAtual = getValorCampoMoedaComoNumeroValido(campoVlAlteradoContrato);
	var vlContratoMaterAtualizado = getValorCampoMoedaComoNumeroValido(campoVlMATERAtualizadoContrato);	
	var vlPercentualLimiteLegal = getValorCampoMoedaComoNumeroValido(campoPercAcrescimoLegal);
	
	//as operacoes sempre envolvem valores e qtds, para melhor exibir a informacao na tela
	var vlItemAtual = getValorCampoMoedaComoNumeroValido(arrayCamposUsaveis[1]);
	//alert(arrayCamposUsaveis[1].id + " " + vlItemAtual);
	var vlItemAlterado = getValorCampoMoedaComoNumeroValido(arrayCamposUsaveis[2]);
	//alert(arrayCamposUsaveis[2].id + " " + vlItemAlterado);	
	var vlDiferenca = vlItemAlterado - vlItemAtual;
	//alert(vlItemAlterado + " - "  + vlItemAtual + " = " + vlDiferenca);
	
	var qtdItemAtual = getValorCampoMoedaComoNumeroValido(arrayCamposUsaveis[3]);
	var qtdItemAlterado = getValorCampoMoedaComoNumeroValido(arrayCamposUsaveis[4]);
	var qtdDiferenca = qtdItemAlterado - qtdItemAtual;
	//o vlalteracao indica o que houve de acrescimo ou supressao
	var vlAlteracao = vlDiferenca;
	var qtdAlteracao = qtdDiferenca;
	var isAumentoValor = vlDiferenca > 0;
	var isSupressao = vlDiferenca < 0;	

	var vlItemMaterAtualizado = getValorCampoMoedaComoNumeroValido(arrayCamposUsaveis[5]);
	//alert(vlItemMaterAtualizado);
	var qtdItemMater = getValorCampoMoedaComoNumeroValido(arrayCamposUsaveis[6]);
	campoPercMatematico = arrayCamposUsaveis[7];
	campoPercSupressao = arrayCamposUsaveis[8];
	campoPercAcrescimo = arrayCamposUsaveis[9];
	
	campoPercMatematicoContrato = getElementByIdValido(pArrayIdRequisicao[10]);
	campoPercSupressaoContrato = getElementByIdValido(pArrayIdRequisicao[11]);
	campoPercAcrescimoContrato = getElementByIdValido(pArrayIdRequisicao[12]);	
	
	//verifica a diferenca da referencia atual com aquela do MATER atualizado para verificar se eh restabelecimento
	var vlRestabMaximo = vlItemAtual - vlItemMaterAtualizado;
	//alert(vlRestabMaximo);
	var vlRestabMaximoAbs = Math.abs(vlRestabMaximo);

	var qtdRestabMaximo = qtdItemAtual - qtdItemMater;
	var qtdRestabMaximoAbs = Math.abs(qtdRestabMaximo);			
		
	var vlRestabelecido = 0;
	var qtdRestabelecido = 0;
	//ANTES PERMITIA RESTABELECIMENTO APENAS PARA O CASO DE VOLTAR AO QTD DO MATER QUANDO HOUVESSE SUPRESSAO ANTERIOR
	//var permiteRestabelecimento = vlRestabMaximo < 0;
	//var isRestabelecimento = permiteRestabelecimento && isAumentoValor && isAlteracaoQTD;
	//AGORA O RESTABELECIMENTO É A REGRA, EM HAVENDO ACRESCIMO OU SUPRESSAO ANTERIOR
	var permiteRestabelecimento = false;
	var isRestabelecimento = permiteRestabelecimento && isAlteracaoQTD;  
	var isAcrescimo = isAumentoValor;	
	if(isRestabelecimento){
		//se vldiferenca for positivo, eh porque havera saldo restante a acrescer, posto que o valor atual sera maior que o mater
		var vlDiferencaRestab = vlItemAlterado - vlItemMaterAtualizado;
		var qtdDiferencaRestab = qtdItemAlterado - qtdItemMater;
		
		vlRestabelecido = vlRestabMaximoAbs + vlDiferencaRestab;
		qtdRestabelecido = qtdRestabMaximoAbs + qtdDiferencaRestab;
		
		if(vlDiferencaRestab > 0){
			//alert("tem saldo a acrescer");
			vlRestabelecido = vlRestabMaximoAbs;
			qtdRestabelecido = qtdRestabMaximoAbs;
			//aqui reduz o valor da alteracao, retirando o valor restabelecido
			vlAlteracao = vlDiferenca - vlRestabelecido;
			qtdAlteracao = qtdDiferenca - qtdRestabelecido;
		}else{
			//trata-se apenas de restabelecimento
			isAcrescimo = false;
		}		
	}		
	
	//alert("alteracao:" + vlAlteracao);	
	var vlAlteracaoAbs = Math.abs(vlAlteracao);	
	var qtdAlteracaoAbs = Math.abs(qtdAlteracao);
	var vlAlteracaoFinal = vlAlteracaoAbs;	
	var qtdAlteracaoFinal = qtdAlteracaoAbs;
	
	var percMatematico = 0;
	var percOperacao = 0;
	var percOperacaoLote = 0;
	var percRestabelecimento = 0;
	var percMatematicoContrato = 0;
	var percOperacaoContrato = 0;
	var percRestabelecimentoContrato = 0;	
	var temVlAlterado = vlAlteracao != 0;
	if(temVlAlterado){
		//OS PERCENTUAIS SEMPRE SERAO POSITIVOS -> AS OPERACOES SAO FEITAS MAIS A FRENTE
		//bibli.principal
		percMatematico = getVlPercentual(vlAlteracaoAbs, vlItemAtual);
		//alert(vlAlteracaoAbs + " / " + vlItemAtual + " equivale ao perc de " + percMatematico);
		percOperacao = getVlPercentual(vlAlteracaoAbs, vlItemMaterAtualizado);
		if(isPorLote){
			percOperacaoLote = getVlPercentual(vlAlteracaoAbs, vlLoteMaterAtualizado);
		}
		
		//alert(vlRestabelecido + " / " + vlItemMaterAtualizado);
		percRestabelecimento = getVlPercentual(vlRestabelecido, vlItemMaterAtualizado);
		
		percMatematicoContrato = getVlPercentual(vlAlteracaoAbs, vlContratoAlteradoAtual);
		percOperacaoContrato = getVlPercentual(vlAlteracaoAbs, vlContratoMaterAtualizado);
		percRestabelecimentoContrato = getVlPercentual(vlRestabelecido, vlContratoMaterAtualizado);
		//alert(vlRestabelecido + " " + vlContratoMaterAtualizado + " " + vlContratoAlteradoAtual);
	} 

	var msgcomplqtd = "";
	var vlAlteracaoHTML = getValorMoedaHTML(vlAlteracaoFinal,numCasasDecValor,true);
	var qtdAlteracaoHTML = getValorMoedaHTML(qtdAlteracaoFinal,numCasasDecPerc);
	var percOperacaoContratoHTML = getValorMoedaHTML(percOperacaoContrato,numCasasDecPerc);
	if(!Number.isFinite(percOperacaoContrato)){
		exibirMensagem("Erro ao obter percentual. Verifique o quantitativo original do MATER.");
		return false;
	}
	
	var dsOperacao = "Operacao: ";
	var dsAcrescimoSomente = "ACRESCIMO";
	var dsRestabelecimento = dsOperacao+"RESTABELECIMENTO";
	var dsAcrescimo = dsOperacao+dsAcrescimoSomente;
	var dsSupressao = dsOperacao+"SUPRESSAO";
		
	//exibe mensagens de orientacao
	if(isAlteracaoQTD){
		//alert("restab." + isRestabelecimento);
		if(isRestabelecimento){
			var rest = "";
			msgcomplqtd = "ATENÇÃO: Quanto ao percentual legal de "+dsAcrescimoSomente+", não incidirá o restabelecimento de " + getValorMoedaHTML(vlRestabelecido,numCasasDecValor,true)
			+ " (equivalente a "+getValorMoedaHTML(qtdRestabelecido)+" un. ou "+percRestabelecimento+"%), que será compensado com o percentual já suprimido";		
			if(isAcrescimo){
				rest = " + " + dsAcrescimoSomente;
				msgcomplqtd += ", sendo acrescido apenas o valor de "+vlAlteracaoHTML+".";
				msgcomplqtd += " (equivalente a "+qtdAlteracaoHTML+" un. ou "+percOperacao+"% LEGAL ou "+percMatematico+"% MATEMÁTICO).";
			}		
			
			exibirMensagem(dsRestabelecimento + rest);
			msgcomplqtd += ".";
		}else {
			msgcomplqtd = "Valor a incidir percentual aprox.: " + vlAlteracaoHTML + " (equivalente a "+qtdAlteracaoHTML+" un. ou "+percOperacao+"% LEGAL ou "+percMatematico+"% MATEMÁTICO) ao ITEM.";
			if(isPorLote){
				msgcomplqtd += "\n\nValor equivalec a "+percOperacaoLote+"% LEGAL do LOTE específico.";
			}
					
			msgcomplqtd += "\n\nValor a incidir percentual legal aprox. AO CONTRATO: " + percOperacaoContratoHTML + "%.";
			if(isSupressao){
				exibirMensagem(dsSupressao);
			}		
			if(isAcrescimo){
				exibirMensagem(dsAcrescimo);
			}			
		}
	}else{
		msgcomplqtd = "Alteração valor unitário.";
		isAlteracaoVlUnitario = true;
	}

	exibirMensagem(msgcomplqtd);	

	//ao menos um parametro para validar algo
	var isPercValido = !isNaN(percMatematico) && isFinite(percMatematico); 
	if(isPercValido){		

		var percentualOperacaoExibir = percOperacao;
		var percentualOperacaoContratoExibir = percOperacaoContrato;
		if(isAlteracaoVlUnitario){
			//assim exibe o percentual de reajuste
			percentualOperacaoExibir = percMatematico;
			percentualOperacaoContratoExibir = percMatematicoContrato;
		}
		//passou a exigir o percentual legal no lugar do matematico
		setIncrementoValorCampoMoedaComSeparadorMilhar(campoPercMatematico, percentualOperacaoExibir, numCasasDecPerc);
		setIncrementoValorCampoMoedaComSeparadorMilhar(campoPercMatematicoContrato, percentualOperacaoContratoExibir, numCasasDecPerc);		

		if(isAlteracaoQTD){
			isRestabelecimento = false;			
			var percSupressItemAtual = 0;
			var percAcresItemAtual = 0;
			var campoPercRegistrarContrato = null;
			/*var percenASOMAR = percOperacao;
			if(isPorLote){
				percenASOMAR = percOperacaoLote;
			}*/
			
			if(isAcrescimo){
				percSupressItemAtual = getValorCampoMoedaComoNumeroValido(campoPercSupressao);				
				isRestabelecimento = percSupressItemAtual > 0;
				
				setIncrementoValorCampoMoedaComSeparadorMilhar(campoPercAcrescimo, percOperacao, numCasasDecPerc);
				campoPercRegistrarContrato = campoPercAcrescimoContrato;
				
			}else if(isSupressao){
				percAcresItemAtual = getValorCampoMoedaComoNumeroValido(campoPercAcrescimo);				
				isRestabelecimento = percAcresItemAtual > 0;

				setIncrementoValorCampoMoedaComSeparadorMilhar(campoPercSupressao, percOperacao, numCasasDecPerc);
				campoPercRegistrarContrato = campoPercSupressaoContrato;			
				
				vlAlteracaoFinal = 0-vlAlteracaoFinal;	
				qtdAlteracaoFinal = 0-qtdAlteracaoFinal;
			}
			
			if(isPorLote){
				//registra o valor alterado ao lote
				setIncrementoValorCampoMoedaComSeparadorMilhar(campoVlLoteAtual, vlAlteracaoFinal);
			}

			//registrar o percentual ao contrato
			if(campoPercRegistrarContrato != null){
				if(isPorLote){
					//a indicacao do percentual por lote se difere porque o que vale eh o valor final do lote, em termos de acrescimo ou supresao
					//dentro do lote pode ter havido mais de um acrescimo ou supressao, o que vai valer como percentual eh apenas o valor final apos tais operacoes
					//dai a necessidade de se4mpre calcular o indice quendo os valores atualizados e do mater atualizado diferem entre si					
					var vlLoteAtualTemp = getValorCampoMoedaComoNumeroValido(campoVlLoteAtual);
					var vlDiferencaLote = vlLoteAtualTemp - vlLoteMaterAtualizado;
					//alert("diferenca de " + vlDiferencaLote + " = " + vlLoteAtualTemp + " - " + vlLoteMaterAtualizado);
					var vlDiferencaLoteHTML = getValorMoedaHTML(vlDiferencaLote,numCasasDecValor);					
					if(vlDiferencaLote != 0){
						//vai buscar os valores de todos os lotes para somar os percentuais
						var colecaoPercentualLote = new Array();
						var indicelote = 1;
						while(true){
							campoVlLoteTemp = getCampoFormChaveContratoItem("idCampoVlAtualLoteContrato", indicelote);							
							campoVlLoteMaterAtualTemp = getCampoFormChaveContratoItem("idCampoVlMATERAtualizadoContrato", indicelote);
							if(campoVlLoteTemp == null){
								break;
							}							
							var vlLoteTemp = getValorCampoMoedaComoNumeroValido(campoVlLoteTemp);
							var vlLoteMAterAtualTemp = getValorCampoMoedaComoNumeroValido(campoVlLoteMaterAtualTemp);
							var vlDiferencaLoteTemp = vlLoteTemp - vlLoteMAterAtualTemp;
							
							var percLote = getVlPercentual(vlDiferencaLoteTemp, vlContratoMaterAtualizado);
							//aqui o percentual ira sobrescrever o atual, posto que a cada operacao ele eh novamente calculado
							//pois depende do valor final do lote
							//setIncrementoValorCampoMoedaComSeparadorMilhar(campoPercRegistrarContrato, percLote, numCasasDecPerc);
							/*alert("setando " + percLote + "% ao contrato, diferencalote (" + vlLoteMaterAtualizado + "-" +vlLoteAtualTemp+ "=" 
								+ vlDiferencaLote + ") sobre o valoratualziadocontrato " + vlContratoMaterAtualizado);*/
								
							//guarda os percentuais acumulados de cada lote								
							colecaoPercentualLote[indicelote] = percLote;
							//alert(indicelote);							
							indicelote++;
														
						}
						
						exibirMensagem("Valor diferença ACUMULADA ao lote de "+vlDiferencaLoteHTML+" ("+colecaoPercentualLote[sqlote]+"% ao contrato), sendo esta em relação ao lote MATER.");
						var tiposoma = 'p';
						if(isSupressao){
							tiposoma = 'n';
						}
						//alert(colecaoPercentualLote);
						var percentAconsiderar = somarValores(colecaoPercentualLote, tiposoma);
						//alert("setando percentual de " + percentAconsiderar);
						percentAconsiderar = Math.abs(percentAconsiderar);
						//atualiza percentuais 
						//setIncrementoValorCampoMoedaComSeparadorMilhar(campoPercRegistrarContrato, percentAconsiderar, numCasasDecPerc);						
						setValorCampoMoedaComSeparadorMilhar(campoPercRegistrarContrato, percentAconsiderar, numCasasDecPerc);
					}
					
				}else{
					setIncrementoValorCampoMoedaComSeparadorMilhar(campoPercRegistrarContrato, percOperacaoContrato, numCasasDecPerc);	
				}				
			}
				
			//valida os percentuais legais por item ou por lote		
			if(isAcrescimo){
				var descricaoAlerta = null;				
				if(!isPorLote){
					if(percOperacao > vlPercentualLimiteLegal){
						descricaoAlerta = "ATENÇÃO: limite de acréscimo legal('"+vlPercentualLimiteLegal+"%') POR ITEM extrapolado. Verifique se o acréscimo se dará 'POR LOTE'.";
					}
				}else if(percOperacaoLote > vlPercentualLimiteLegal){
					descricaoAlerta += "ATENÇÃO: limite de acréscimo legal('"+vlPercentualLimiteLegal+"%') POR LOTE extrapolado.";
				}		
				
				//alerta para o item ou lote			
				if(isAtributoValido(descricaoAlerta)){
					exibirMensagem(descricaoAlerta);					
				}
				
				//agora para o contrato
				if(percOperacaoContrato > vlPercentualLimiteLegal){
					exibirMensagem("ATENÇÃO: limite de acréscimo legal('"+vlPercentualLimiteLegal+"%') DO CONTRATO extrapolado.");
				}

			}			
		}		
		//aqui exibe o valor alterado ao contrato
		setIncrementoValorCampoMoedaComSeparadorMilhar(campoVlAlteradoContrato, vlAlteracaoFinal, numCasasDecValor);		
	}
}

/**
 * sera restabelecimento , de acordo com o entendimento PGE, quando houver supressao com acrescimo anterior ou acrescimo com supressao anterior
 * desta feita, conclui-se que um desses valores, percentual de acrescimo ou supressao, SEMPRE será zero!
 * @param parray
 * @returns
 */
function setVlPercentualRestabelecimento(parray){	
	var campoAc = parray[0];
	var campoSu = parray[1];	
	var isAc = parray[2];
	var isSu = !isAc;
	var percOperacao = parray[3];	
	var numCasasDec = 4;
	
	var percRestabelecimento = 0;
	var percAnterior = 0;
	if(isAc){
		percAnterior = getValorCampoMoedaComoNumeroValido(campoSu);	
		percRestabelecimento = percOperacao - percAnterior;
	}else{
		percAnterior = getValorCampoMoedaComoNumeroValido(campoAc);	
		percRestabelecimento = percAnterior - percOperacao;
	}
	
	var retorno = 0;
	if(percRestabelecimento>0){
		//operacao final é acrescimo no valor percRestabelecimento
		setValorCampoMoedaComSeparadorMilhar(campoAc, percRestabelecimento, numCasasDec);
		setValorCampoMoedaComSeparadorMilhar(campoSu, 0, numCasasDec);
	}else if(percRestabelecimento<0){
		//operacao final é supressao no valor percRestabelecimento
		setValorCampoMoedaComSeparadorMilhar(campoSu, percRestabelecimento, numCasasDec);
		setValorCampoMoedaComSeparadorMilhar(campoAc, 0, numCasasDec);
	}else{
		//tem q ficar 0 pra supressao e acrescimo
		setValorCampoMoedaComSeparadorMilhar(campoAc, 0, numCasasDec);
		setValorCampoMoedaComSeparadorMilhar(campoSu, 0, numCasasDec);
	}	
}

function removerComponenteContratada(arrayInfoCampoOriginal) {	
	var nmcampoDocOriginal = arrayInfoCampoOriginal[0];
	var nmcampoDsOriginal = arrayInfoCampoOriginal[1];	
	var nmCampoLupaOriginal = arrayInfoCampoOriginal[2];
	var nmCampoBorrachaOriginal = arrayInfoCampoOriginal[3];
	
	var colecao = document.getElementsByName(nmcampoDocOriginal);
	var qtd = colecao.length;
	var indiceARemover = qtd; 
	//alert(qtd + " componentes a remover");
	
	removerCampoDinamicoPorId(nmcampoDocOriginal + "*" + indiceARemover);
	removerCampoDinamicoPorId(nmcampoDsOriginal + "*" + indiceARemover);
}

function criarNovoComponenteContratada(nmdiv, arrayInfoCampoOriginal) {	
	var nmcampoDocOriginal = arrayInfoCampoOriginal[0];
	var nmcampoDsOriginal = arrayInfoCampoOriginal[1];	
	var nmCampoLupaOriginal = arrayInfoCampoOriginal[2];
	var nmCampoBorrachaOriginal = arrayInfoCampoOriginal[3];
	
	var vlnovocampoDoc = null;
	var vlnovocampoDs = null;	

	if(arrayInfoCampoOriginal[4] != null){
		vlnovocampoDoc = arrayInfoCampoOriginal[4];
	}
	if(arrayInfoCampoOriginal[5] != null){
		vlnovocampoDs = arrayInfoCampoOriginal[5];
	}
	
	var colecao = document.getElementsByName(nmcampoDocOriginal);
	var buscarnovamente = colecao == null || colecao.length == 0;
	if(buscarnovamente){
		//se nao achou, eh pq o nome do componente considera um array
		colecao = document.getElementsByName(nmcampoDocOriginal + "[]");		
	}
	qtd = colecao.length;
	
	if(qtd!=1){
		//evita o primeiro pulo de linha
		var labelpulo = document.createElement("labelpulo");    
		labelpulo.innerText = "\n";    
		incluirCampoNoDiv(nmdiv, labelpulo);		
	}

	var indice = qtd+1;
	var nmCampoDs = nmcampoDsOriginal + "*" + indice;
	var nmCampoDoc = nmcampoDocOriginal + "*" + indice;
	//ENCONTRA-SE NA BIBLIO.PRINCIPAL.JS
	var inputDs = criarCampoClonadoHTML(nmdiv, nmcampoDsOriginal, nmCampoDs, true);
	inputDs.value = vlnovocampoDs;
	//alert(inputDs.name);
    var labeltexto = document.createElement("labeltexto");    
    labeltexto.innerText = " | CNPJ/CNPF: ";
    //input.insertAdjacentElement('afterend', label);    
    incluirCampoNoDiv(nmdiv, labeltexto);    
    var inputDoc = criarCampoClonadoHTML(nmdiv, nmcampoDocOriginal, nmCampoDoc, true);
    inputDoc.value = vlnovocampoDoc;
    
    labelespaco = document.createElement("labelespaco");    
    labelespaco.innerText = " ";
    //input.insertAdjacentElement('afterend', label);    
    incluirCampoNoDiv(nmdiv, labelespaco);

	    var inputLupa = criarCampoClonadoHTML(nmdiv, nmCampoLupaOriginal, nmCampoLupaOriginal + "*" + (qtd+1), false, true);
	  //  incluirCampoNoDiv(nmdiv, labelespaco);
	    var inputBorracha = criarCampoClonadoHTML(nmdiv, nmCampoBorrachaOriginal, nmCampoBorrachaOriginal + "*" + (qtd+1), false, true);
	    //inputBorracha.removeEventListener('click', minhaFuncaoAntiga);
	    if(inputBorracha != null){
	    	inputBorracha.setAttribute('onclick', '');
		    inputBorracha.onclick = function() {
		    	limparCamposColecaoDeCamposFormulario([inputDoc,inputDs]);
		    	};
    	}
 }
 
 function copiarFiltroTermoContrato(chave, pArray) {
 	var campoAno = getElementByIdValido(pArray[0]);
 	var campoCd = getElementByIdValido(pArray[1]);
 	var campoTipo = getElementByIdValido(pArray[2]);
 	var campoCdEspecie = getElementByIdValido(pArray[3]);
 	var campoSqEspecie = getElementByIdValido(pArray[4]);
 	
	//alert(chave);
 	var arrayChave = chave.split("*");
 	campoAno.value = arrayChave[1];
 	campoCd.value = arrayChave[2];
	
	if(campoTipo == null){
		//tenta achar se for multiple
		campoTipo = getElementByIdValido(pArray[2]+"[]");
	}
	if(campoTipo != null){
		campoTipo.value = arrayChave[3];	
	}
 	
 	//campoCdEspecie.value = arrayChave[1];
 	//campoSqEspecie.value = arrayChave[1];
 }
 
 //recupera o prazo indicado na tela de contrato em meses
 function getNumMesesFatorValorReferencial(pNmCampoTpContagemPrazo, pIdCampoVlPrazo){
	var campoTpContagemPrazo = getElementByIdValido(pNmCampoTpContagemPrazo);
	var campoVlPrazo = getElementByIdValido(pIdCampoVlPrazo);
	var retorno = 0;
	
	 if(campoTpContagemPrazo != null && campoVlPrazo != null){		
	 		//quer dizer que o prazo foi informado ainda que sem o periodo de vigencia
	 		var tpprazo = null;		
	 		if(campoTpContagemPrazo.type=="radio"){
	 			tpprazo = retornarValorRadioButtonSelecionado(pNmCampoTpContagemPrazo);
	 		}else{
	 			tpprazo = campoTpContagemPrazo.value;
	 		}	

	 		//padrao eh mes
			var vlprazo = campoVlPrazo.value;
	 		vlprazo = parseInt(vlprazo);
	 		retorno = vlprazo;
	 	
	 		var isDia = isTpContagemPrazoDia(tpprazo); 
	 		var isAno = isTpContagemPrazoAno(tpprazo);
	 		//caso nao seja mes, transforma tudo em MES 
	 		if(isDia){
	 			retorno = vlprazo/30;
	 			retorno = arredondarValorMoeda(retorno, 0);  
	 		}else if(isAno){
	 			retorno = vlprazo*12;
	 		}										
	 }
	 return retorno;
 }			


