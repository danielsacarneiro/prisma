/*
 * Este arquivo eh propriedade da Secretaria da Fazenda do Estado 
 * de Pernambuco (Sefaz-PE). Nenhuma informacao nele contida pode ser 
 * reproduzida, mostrada ou revelada sem permissao escrita da Sefaz-PE.
 */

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

function selecionaSelectMultiple(pCampoSelect, pArrayItens, pSelecionaTodos=false, pSelected=true) {
	var colecao = pCampoSelect.options;
	var i=0;
	if(colecao != null){
		for(i=0;i<colecao.length;i++){			
			var option = colecao[i];
			var valor = option.value;
			//alert(i);
			if(pSelecionaTodos || (valor != null && valor != "" && pArrayItens.indexOf(valor) != -1)){
				option.selected = pSelected;				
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
