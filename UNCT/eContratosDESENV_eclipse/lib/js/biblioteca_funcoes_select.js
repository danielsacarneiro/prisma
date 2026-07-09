
/*
 Descri��o:
 - Cont�m fun��es para tratamento de selects

 Depend�ncias:
 - biblioteca_funcoes_principal.js
*/

function isCampoSelectValido(pCampoSelect, pSemMensagem, pInNaoPermitirOpcaoTodos){

	var msg = "";
	var vlCampo = pCampoSelect.value;
	
	if (vlCampo.length == 0) {
		if (!pSemMensagem) {
			exibirMensagem(mensagemGlobal(2));
			focarCampo(pCampoSelect);
		}
		return false;
	}

	if (pInNaoPermitirOpcaoTodos) {
		if (vlCampo == CD_OPCAO_TODOS) {
			return false;	
		}
	}

	return true;
}

function retornarValorSelectComoArray(pCampoSelect) {
	var valorSelect = pCampoSelect.value + CD_CAMPO_SEPARADOR;

	return valorSelect.split(CD_CAMPO_SEPARADOR);
}

function selecionaSelectMultiple(pCampoSelect, pArrayItens, pSelecionaTodos=false, pSelected=true, pNaoSelecionarBranco=true) {
	var colecao = pCampoSelect.options;
	var i=0;
	if(colecao != null){
		for(i=0;i<colecao.length;i++){			
			var option = colecao[i];
			var valor = option.value;
			//alert(i);			
			if(pSelecionaTodos || (valor != null && valor != "" && pArrayItens.indexOf(valor) != -1)){
				var pSelecionar = valor != "" || (valor == "" && !pNaoSelecionarBranco);				
				if(pSelecionar){
					option.selected = pSelected;	
				}
			}
			//alert(option.value + "|" + pArrayItens);
		}
	}
}

function marcarTodosDoCombo(pNmCampo, pSelected=true) {
	//alert(pSelected);
	var pCampoSelect = getElementByIdValido(pNmCampo);
	selecionaSelectMultiple(pCampoSelect, null, true, pSelected);	
}

function getDescricaoComboPorValor(camposelect, valor) {
	const idSelect = camposelect.id;
	if(!isAtributoValido(valor)){
		valor = camposelect.value;
	}
  // Cria o seletor dinamicamente baseado no ID e no valor desejado
  const seletor = `#${idSelect} option[value="${valor}"]`;
  const option = document.querySelector(seletor);  
  // Retorna o texto se encontrar o option, ou null se não existir
  return option ? option.textContent : null;
}
