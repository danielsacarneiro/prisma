
/*
 Descrição:
 - Contém funções para tratamento de radiobuttons
 Dependências:
 - biblioteca_funcoes_principal.js
*/


// Verifica se algum "checkbox" esta selecionado na colecao com nome "pNmCheckBox" passado como parametro.
// Se  pSemMensagem igual a true, não exibe mensagem.
// Utilizado em telas de consulta.
function isCheckBoxConsultaSelecionado(pNmCheckBox, pSemMensagem, pInTodosObrigatorios, pInPeloMenosUmObrigatorio) {
	var i = 0;

	//checkBox = eval(pNmCheckBox);
	checkBox = document.getElementsByName(pNmCheckBox);
	
	if (pInTodosObrigatorios || pInPeloMenosUmObrigatorio) {
		
		if (checkBox != null) {
			if (checkBox.checked) {
				return true;
			} else {
				if (checkBox.length == null){
					if (!pSemMensagem) {
						exibirMensagem(mensagemGlobal(210));
					}

					return false;
				}
					
				for (i = 0; i < checkBox.length; i++){ 
					if (checkBox.item(i).checked && pInPeloMenosUmObrigatorio && !pInTodosObrigatorios){ 
						return true;
					}

					if (!checkBox.item(i).checked){
						if (!pSemMensagem) {
							exibirMensagem(mensagemGlobal(210));
						}

						return false;
					}
				}
			}
		}	

		return true;
	}
	
	if (checkBox == null) {
		if (!pSemMensagem) {
			exibirMensagem(mensagemGlobal(210));
		}
		return false;
	}

	if (checkBox.checked) {
		// Quando existe apenas um checkbox no formulario
		return true;
	}
	
	for (i = 0; i < checkBox.length; i++) {
		if (checkBox.item(i).checked == true) {
			return true;
		}
	}
	
	if (!pSemMensagem) {
		exibirMensagem(mensagemGlobal(211));
	}

	return false;
}

function isCheckBoxSelecionado(pNmCheckBox, pSemMensagem, pInTodosObrigatorios) {
	var i = 0;
	var retorno = false;

	//checkBox = eval(pNmCheckBox);
	var checkBox = document.getElementsByName(pNmCheckBox);

		if (checkBox != null) {
			if (checkBox.checked) {
				// Quando existe apenas um checkbox no formulario
				retorno = true;				
			} else {
				if (checkBox.length == null){
					retorno = false;
				}
					
				for (i = 0; i < checkBox.length; i++){ 
					if (checkBox.item(i).checked){ 
						retorno = true;
						if(!pInTodosObrigatorios){
							break;
						}
					}else{
						if (pInTodosObrigatorios){
							retorno = false;
							break;
						}						
					}

				}
			}
		}	
		
	var campoFocus = checkBox;
	//alert(checkBox.length);
	if(checkBox.length > 1){
		campoFocus = checkBox.item((checkBox.length)-1);
	}
		
	if (!retorno && !pSemMensagem) {
		campoFocus.focus();
		exibirMensagem(mensagemGlobal(211));
	}

	return retorno;
}

// Retorna um Array com os checkBoxes "pNmCheckBox" passado como parâmetro
// Os campos devem estar separados pela constante CD_CAMPO_SEPARADOR
function retornarValoresCheckBoxesSelecionadosComoArray(pNmCheckBox) {
	var contador = 0;
	var aux = 0;
	var arrayRetorno = new Array();

	//checkBox = eval(pNmCheckBox);
	checkBox = document.getElementsByName(pNmCheckBox);
	//colecaoIDCampos.length
	
	if (checkBox == null) {
		exibirMensagem(mensagemGlobal(60));
		return false;
	}

	if (checkBox.checked) {
		// Quando existe apenas um checkbox no formulario
		valorCheckBox = checkBox.value;
		arrayRetorno[0] = valorCheckBox;
	}
	
	for (i = 0; i < checkBox.length; i++) {
		if (checkBox.item(i).checked) {
			valorCheckBox = checkBox.item(i).value;
			//alert(valorCheckBox);
			arrayRetorno[aux] = valorCheckBox;
			aux++;
		}
	}

	return arrayRetorno;
}

function isPeloMenosUmItemCheckBoxSelecionado(pNmCheckBox, pColecaoValorItem) {
	var itens = retornarValoresCheckBoxesSelecionadosComoString(pNmCheckBox);
	if(!Array.isArray(pColecaoValorItem)){
		alert("pColecaoValorItem náo é array!");
		return false;
	}
	
	var i = 0;
	for (i = 0; i < pColecaoValorItem.length; i++) {
		var item = pColecaoValorItem[i];
		if(itens.indexOf(item) != -1){
			return true;
		}
	}
	return false;
}

//Retorna uma String com os checkBoxes "pNmCheckBox" passado como parâmetro Separados por CD_CAMPO_SEPARADOR_AUX
// Os campos devem estar separados pela constante CD_CAMPO_SEPARADOR
function retornarValoresCheckBoxesSelecionadosComoString(pNmCheckBox, pSemCampoSeparadorFinal=false, pSeparador=null) {
	if(!isAtributoValido(pSeparador)){
		pSeparador = CD_CAMPO_SEPARADOR_AUX;
	}
	var contador = 0;
	var stringRetorno = "";

	arrayCheckBoxes = retornarValoresCheckBoxesSelecionadosComoArray(pNmCheckBox);
	var i = 0;
	for (i = 0; i < arrayCheckBoxes.length; i++) {
		stringRetorno = stringRetorno + arrayCheckBoxes[i] + pSeparador;
	}
	
	if(pSemCampoSeparadorFinal){
		stringRetorno = stringRetorno.substring(0, stringRetorno.lastIndexOf(pSeparador));
	}
		
	return stringRetorno;
}

/**
 * os checks dentro de pArrayCdsInalterados permanecerao com os valores originais, sem permissao de check ou uncheck
 * @param pNmCheckBox
 * @param pArrayCdsInalterados
 * @returns
 */
function manterCheckBoxesInalterados(pNmCheckBox, pArrayCdsInalterados) {
;			
}

//Determina o estado atual dos checkboxes da pagina;
//0 = desmarcado
//1 = marcado
var _estadoAtualCheckBox = 0;

function marcarTodosCheckBoxes(pNmCheckBox, pMarcarOpcaoNenhum=true) {
	var i = 0;

	//checkBox = eval(pNmCheckBox);
	checkBox = document.getElementsByName(pNmCheckBox);
	_estadoAtualCheckBox = 1 - _estadoAtualCheckBox;
	
	if (checkBox == null)
		return;
	
	if(isNaN(checkBox.length)){
		checkBox.checked = _estadoAtualCheckBox;			
		return;
	}
	
	for (i = 0; i < checkBox.length; i++) {
		var valor = checkBox.item(i).value;
		var naomarcaropnenhum = !pMarcarOpcaoNenhum && valor == "op_nenhum";
		if(naomarcaropnenhum){
			checkBox.item(i).checked = false;
		}else{   
			checkBox.item(i).checked = _estadoAtualCheckBox;
		}			
	}	
}

function desmarcarTodosCheckBoxes(pNmCheckBox, pArrayIdItens) {
	var i = 0;

	//checkBox = eval(pNmCheckBox);
	checkBox = document.getElementsByName(pNmCheckBox);
	
	if (checkBox == null)
		return;
	
	if(isNaN(checkBox.length)){
		checkBox.checked = 0;			
		return;
	}
	//alert(pArrayIdItens != null);	
	if(pArrayIdItens == null){
		for (i = 0; i < checkBox.length; i++) {
			checkBox.item(i).checked = 0;			
		}
	}else{
		//para o caso de desmarcar apenas os ids passados por parametro
		for (i = 0; i < pArrayIdItens.length; i++) {
			var id = pArrayIdItens[i];
			var checkBoxTemp = document.getElementById(id);
			//alert(id);			
			checkBoxTemp.checked = 0;			
		}	
	}
}

// marca um checkbox através de um link
function marcarCheckBox(pNmCheckBox, pPosicaoNoArray, pInNaoDesmarcarTodosCheckBoxes) {
	
	if (!pInNaoDesmarcarTodosCheckBoxes) {
		desmarcarTodosCheckBoxes(pNmCheckBox);
	}
	
	checkBox = eval(pNmCheckBox);

	if (checkBox == null)
		return;

	// se só existir um único checkbox
	if (isNaN(checkBox.length)){
		checkBox.checked = 1;			
	} else {
		checkBox.item(pPosicaoNoArray).checked = 1;
	}
}

function marcarCheckBoxId(pIdCheckBoxItem, pDesmarcar, pNmCheckBox, pInNaoDesmarcarTodosCheckBoxes) {
	
	if (pNmCheckBox != null && !pInNaoDesmarcarTodosCheckBoxes) {
		desmarcarTodosCheckBoxes(pNmCheckBox);
	}
	
	var checkBox = document.getElementById(pIdCheckBoxItem);
	if (checkBox == null){
		return;
	}
	
	checkBox.checked = !pDesmarcar;
	/*
	// se só existir um único checkbox
	if (isNaN(checkBox.length)){
		checkBox.checked = 1;			
	} else {
		checkBox.item(pPosicaoNoArray).checked = 1;
	}*/
}

function isItemCheckBoxSelecionado(pNmCheckBox, pValorItem) {
	var itens = retornarValoresCheckBoxesSelecionadosComoString(pNmCheckBox);
	//alert(itens);
	return 	itens.indexOf(pValorItem) != -1;
}

function isCheckBoxNameValorSelecionado(pNmCheckBox, pVlCheckBox) {
	var i = 0;
	//checkBox = eval(pNmCheckBox);
	checkBox = document.getElementsByName(pNmCheckBox);	
	if (checkBox == null)
		return false;
	
	if(isNaN(checkBox.length)){
		return checkBox.checked;			
	}
	
	for (i = 0; i < checkBox.length; i++) {
		var item = checkBox.item(i);
		if(item.value == pVlCheckBox){
			return item.checked;
		}
	}
	
	return false;
}

/*function isCheckBoxNameIdSelecionado(pNmCheckBox, pIdCheckBox) {
	var i = 0;
	//checkBox = eval(pNmCheckBox);
	checkBox = document.getElementsByName(pNmCheckBox);	
	if (checkBox == null)
		return false;
	
	if(isNaN(checkBox.length)){
		return checkBox.checked;			
	}
	
	for (i = 0; i < checkBox.length; i++) {
		var item = checkBox.item(i);
		if(item.id == pIdCheckBox){
			return item.checked;
		}
	}
	
	return false;
}*/

function isCheckBoxNameIdSelecionado(pNmCheckBox, pIdCheckBox){
	var item = getCheckBoxNameIdSelecionado(pNmCheckBox, pIdCheckBox);
	if(item == null){
		return false;
	}else{
		return item.checked;
	}
}

function getCheckBoxNameIdSelecionado(pNmCheckBox, pIdCheckBox) {
	var i = 0;
	//checkBox = eval(pNmCheckBox);
	checkBox = document.getElementsByName(pNmCheckBox);	
	if (checkBox == null)
		return null;
	
	if(isNaN(checkBox.length)){
		return checkBox;			
	}
	
	for (i = 0; i < checkBox.length; i++) {
		var item = checkBox.item(i);
		if(item.id == pIdCheckBox){
			return item;
		}
	}
	
	return null;
}

function marcarCheckBoxNameValor(pNmCheckBox, pValorCheckBox, pMarcar, pDesmarcarTodos=false) {
	var i = 0;
	//checkBox = eval(pNmCheckBox);
	var checkBox = document.getElementsByName(pNmCheckBox);
	//alert(0);	
	if (checkBox == null)
		return;
	//alert(1);
	
	if (pDesmarcarTodos) {
		desmarcarTodosCheckBoxes(pNmCheckBox);
	}
	
	if(isNaN(checkBox.length)){
		checkBox.checked = 0;			
		return;
	}
	
	//alert(2);
	for (i = 0; i < checkBox.length; i++) {
		var item = checkBox.item(i);		
		if(item.value == pValorCheckBox){
			item.checked = pMarcar;
			break;
		}
	}
}

function marcarUmCheckBoxNameId(pNmCheckBox, pIdCheckBox, pMarcar, pDesmarcarTodos=false) {
	var i = 0;
	//checkBox = eval(pNmCheckBox);
	var checkBox = document.getElementsByName(pNmCheckBox);	
	if (checkBox == null)
		return;
	
	if (pDesmarcarTodos) {
		desmarcarTodosCheckBoxes(pNmCheckBox);
	}
	
	if(isNaN(checkBox.length)){
		checkBox.checked = 0;			
		return;
	}
	
	for (i = 0; i < checkBox.length; i++) {
		var item = checkBox.item(i);
		if(item.id == pIdCheckBox){
			item.checked = pMarcar;
			break;
		}
	}
}

/**
 * pHash eh um array com chave identificada
 * @param pHash
 * @param pMarcar
 * @returns
 */
function marcarHashCheckBoxNameId(pHash, pMarcar) {
	if(pHash != null){
		var i=0;		
		var colecaoChaves = Object.keys(pHash);
		var tam = colecaoChaves.length;		
		
		for(i=0;i<tam; i++){
			var name = colecaoChaves[i];
			var strids = pHash[name] + "";			
			var arrayids = strids.split(",");
			
			//alert(typeof pHash);
			//alert(strids);
			//alert(typeof arrayids);
			
			marcarCheckBoxNameId(name, arrayids, pMarcar);
		}		
	}
}

function selecionarRadioOuCheckBox(pNmCampoSelecao, pChaveCampo, pIdTR=null){
	var campos = document.getElementsByName(pNmCampoSelecao);
	var tam = campos.length;
	//alert(tam);
	var tipo = null;
	var item = null;
	//isso pq radio ou checkbox mantem o padrao de possuir itens, ainda que apenas 1
	item = campos.item(0);
	
	tipo = item.type;
	//alert(tipo);
		
	if(tipo == "radio"){
		selecionarRadio(pNmCampoSelecao, pChaveCampo);	
	}else {		
		//marcarTodosCheckBoxes(pNmCampoSelecao);		
		//var checkBox = document.getElementsByName(pNmCampoSelecao);
		var vlCheck = getCheckboxValorFromTrId(pIdTR);
		//alert(vlCheck);
		if(isAtributoValido(vlCheck)){
			var marcado = isCheckBoxNameValorSelecionado(pNmCampoSelecao, vlCheck);
			marcarCheckBoxNameValor(pNmCampoSelecao, vlCheck, !marcado);			
		}		
	}
}

function marcarCheckBoxNameId(pNmCheckBox, pArrayIdItens, pMarcar) {

	var i = 0;
	//checkBox = eval(pNmCheckBox);
	var checkBox = document.getElementsByName(pNmCheckBox);	
	if (checkBox == null)
		return;
	
	if(isNaN(checkBox.length)){
		checkBox.checked = 0;			
		return;
	}
	//alert(pArrayIdItens != null);	
	if(pArrayIdItens == null){
		//alert('nulo');
		for (i = 0; i < checkBox.length; i++) {
			checkBox.item(i).checked = pMarcar;			
		}
	}else{
		//alert(pArrayIdItens);
		//para o caso de marcar/desmarcar apenas os ids passados por parametro
		for (i = 0; i < pArrayIdItens.length; i++) {
			marcarUmCheckBoxNameId(pNmCheckBox, pArrayIdItens[i], pMarcar);
		}	
	}
}

// Verifica se APENAS UM "checkbox" esta selecionado na colecao com nome "pNmCheckBox" passado como parametro.
// Se  pSemMensagem igual a true, não exibe mensagem.
// Utilizado em telas de consulta.
function isApenasUmCheckBoxSelecionado(pNmCheckBox, pSemMensagem, pValorOpcionalAVerificar) {
		
	/*try{
		var checkBox = eval(pNmCheckBox);	
	}catch(ex){
		//remove os 2 []
		//pNmCheckBox = pNmCheckBox.slice(0, -2);
		checkBox = document.getElementsByName(pNmCheckBox);		
	}*/
	//biblio.principal
	var checkBox = getElementoPorNome(pNmCheckBox);
	
	var contador = 0;
	
	if (checkBox == null) {
		if (!pSemMensagem) {
			exibirMensagem(mensagemGlobal(210));
		}
		return false;
	}

	var retorno = false;
	if (checkBox.checked) {
		// Quando existe apenas um checkbox no formulario 
		retorno = true;
	}
	
	for (i = 0; i < checkBox.length; i++) {
		if (checkBox.item(i).checked == true) {
			contador = contador + 1;
		}
	}
	
	if (contador == 1) {
		retorno = true;
	}
		
	if(retorno && isAtributoValido(pValorOpcionalAVerificar)){
		//valida se  valor passado como parametro eh aquele selecionado		
		retorno = retorno && isItemCheckBoxSelecionado(pNmCheckBox, pValorOpcionalAVerificar); 
	}
	
	if (!retorno && !pSemMensagem) {
		exibirMensagem(mensagemGlobal(212));  
	}

	return retorno;
}

function marcaApenasUmCheckBox(checkBox, pSemMensagem) {
	if (checkBox == null) {
		if (!pSemMensagem) {
			exibirMensagem(mensagemGlobal(210));
		}
		return false;
	}
	
	var colecaocheckBox = document.getElementsByName(checkBox.name);	
	var contador = 0;
	var id = checkBox.id.split("*")[0];
	
	if (checkBox.checked) {
		//desmarca os outros
		for (var i = 0; i < colecaocheckBox.length; i++) {
			var checkAtual = colecaocheckBox[i];
			var idAtual = checkAtual.id.split("*")[0];
			if (checkAtual != checkBox && idAtual == id) {
				checkAtual.checked = false;
			}
		}
	}

	return true;
}

function validaFormRequiredCheckBox(campoCheckBoxValidacao, colecaoIDCampos, pSetarVazio, pExibirAlertErro = false){
	pIsRequired = !campoCheckBoxValidacao.checked;
	//bibli.principal....
	tornarRequiredCamposColecaoFormulario(colecaoIDCampos, pIsRequired, pExibirAlertErro);
	
	if(pSetarVazio != null && pSetarVazio){
		limparCamposColecaoFormulario(colecaoIDCampos);
	}
}

function validaFormReadOnlyCheckBox(campoCheckBoxValidacao, colecaoIDCampos, pSetarVazio, pIsCampoObrigatorio, pIsAlinhadoDireita){
	pIsReadOnly = !campoCheckBoxValidacao.checked;
	tornarReadOnlyCamposColecaoFormulario(colecaoIDCampos, pIsReadOnly, pIsCampoObrigatorio, pIsAlinhadoDireita);
	
	if(pSetarVazio != null && pSetarVazio){
		limparCamposColecaoFormulario(colecaoIDCampos);
	}
}

/**
 * funcao a ser usada no onclick
 * @param pCampoCheckBox
 * @param pArrayItensNaoPermitidos
 * @param pSemMensagem
 * @returns
 */
function isCheckBoxPermiteAlteracao(pCampoCheckBox, pPropriedadeValorCondicao, pArrayItensPermitidos, pNaoPermitidos, pSemMensagem) {
	var i = 0;
	var retorno = true;	

	//checkBox = eval(pNmCheckBox);
	var checkBox = pCampoCheckBox;
	if(pPropriedadeValorCondicao != null){
		pArrayPropriedades  = pPropriedadeValorCondicao.split("*");
	}

	if (checkBox != null) {
		/*for (i = 0; i < checkBox.length; i++){
			var option = checkBox.item(i);
			var id = option.id;
			var checkedOrigem = option.checked;
			
			alert(id);
				
			if(pArrayItensNaoPermitidos.indexOf(id) != -1){
				retorno = false;
				option.checked = checkedOrigem;
				break;						
			}
		}*/		
			var id = checkBox.id;
			//var checkedOrigem = checkBox.checked;
			
			//alert(id);
			
		/*if(pArrayItensNaoPermitidos != null){
			if(pArrayItensNaoPermitidos.indexOf(id) != -1){
				retorno = false;
				checkBox.checked = !checkBox.checked;						
			}
		}*/

		if(pArrayItensPermitidos != null && pPropriedadeValorCondicao != null){
			//alert(1);
			//funcao indexOfChaveArray(chave, pArray, pSemMensagem) em biblio...checkbox
			//var validar = indexOfChaveArray(id, pArrayItensPermitidos, pSemMensagem) != -1;
			var validar = pArrayItensPermitidos[id] != null;
			if(validar){
				//alert(2);
				if (pArrayPropriedades != null) {					
					//valoresPermitidos eh uma string com campo separador
					var valoresPermitidos = pArrayItensPermitidos[id];				

					//valida pra cada valor de pArrayPropriedades
					//se pelo menos uma condicao se satisfizer, resolvido
					for (i = 0; i < pArrayPropriedades.length; i++) {
						var propri = pArrayPropriedades[i];						
						/*alert(propri);
						alert(valoresPermitidos);*/
						if(valoresPermitidos.indexOf(propri) == -1){
							retorno = false;	
							//alert("nao encontrou");
						}else{
							//alert("encontrou");
							//se encontrou pelo menos um, retorna verdadeiro
							retorno = true;
							break;
						}										

					}
				}				
				
			}/*else{
				retorno = false;
			}*/
		}

	}	
				
	if (!retorno) {
		checkBox.checked = !checkBox.checked;

		if (!pSemMensagem) {
			exibirMensagem("Seleção não permitida para o usuário.");
			//exibirMensagem(mensagemGlobal(990));			
		}

	}

	return retorno;
}

function marcarCheckBoxesExcludentes(pCampoThis, pNmCheckBox, pIdItemExcludente){
	var colecaocheckBox = document.getElementsByName(pNmCheckBox);
	var campoCheckExcludente = document.getElementById(pIdItemExcludente);
	
	var itemExcludenteChecado = pCampoThis.checked && pCampoThis.id == pIdItemExcludente;
	if(itemExcludenteChecado){
		desmarcarTodosCheckBoxes(pNmCheckBox);
		campoCheckExcludente.checked = true;
	}else{
		campoCheckExcludente.checked = false;
	}	
}

function marcarCheckBoxesExcludentesPorColecao(pCampoThis, pNmCheckBox, pArrayIdsItensExcludentes){
	var colecaocheckBox = document.getElementsByName(pNmCheckBox);
	var idSelecionado = pCampoThis.id;	
	var itemExcludenteChecado = pCampoThis.checked && pArrayIdsItensExcludentes.indexOf(idSelecionado) != -1;
	//alert(itemExcludenteChecado);
	if(itemExcludenteChecado){
		desmarcarTodosCheckBoxes(pNmCheckBox, pArrayIdsItensExcludentes);
		pCampoThis.checked = true;
	}	
}

function marcarCheckBoxPorColecao(pArrayIdCamposCheckBox){
	var separador = "*";
	if(pArrayIdCamposCheckBox != null){
		var i=0;	
		var tam = pArrayIdCamposCheckBox.length;
		for(i=0;i<tam; i++){
			var strCheck = pArrayIdCamposCheckBox[i];
			var arrayChave = strCheck.split(separador); 
			
			var idtemp = arrayChave[1];
			var tamIdtemp = arrayChave.length;
			if(tamIdtemp > 2){
				//nesse caso, o checkboX eh do tipo SIM OU NAO
				idtemp = arrayChave[1] + separador + arrayChave[2];
			}
			marcarCheckBoxId(idtemp, false, arrayChave[0], true);			
		}		
	}	
}

function marcarCheckBoxNameIdPorColecao(pArrayIdCamposCheckBox){
	if(pArrayIdCamposCheckBox != null){
		var i=0;	
		var tam = pArrayIdCamposCheckBox.length;
		var colecaoChaves = Object.keys(pArrayIdCamposCheckBox);
		
		for(i=0;i<tam; i++){
			var name = colecaoChaves[i];
			var id = pArrayIdCamposCheckBox[name]; 
			
			var idtemp = arrayChave[1];
			var tamIdtemp = arrayChave.length;
			if(tamIdtemp > 2){
				//nesse caso, o checkboX eh do tipo SIM OU NAO
				idtemp = arrayChave[1] + separador + arrayChave[2];
			}
			marcarCheckBoxId(idtemp, false, arrayChave[0], true);			
		}		
	}	
}

/**
 * Retorna o ID do checkbox dentro de uma linha <tr> dado o ID dessa <tr>.
 *
 * @param {string} trId O ID do elemento <tr> que contém o checkbox.
 * @returns {string|null} O ID do checkbox encontrado, ou null se a <tr> não for encontrada
 * ou se nenhum checkbox estiver dentro dela.
 */
function getCheckboxIdFromTrId(trId) {
    // 1. Encontra o elemento <tr> usando o ID fornecido.
    const targetRow = document.getElementById(trId);

    // 2. Verifica se a <tr> com o ID foi encontrada.
    if (targetRow) {
		//alert(trId);
        // 3. Procura por um input do tipo "checkbox" dentro dessa <tr>.
        const checkbox = targetRow.querySelector('input[type="checkbox"]');

        // 4. Se um checkbox for encontrado, retorna o seu ID.
        if (checkbox) {
            return checkbox.id;
        }
    }

    // Retorna null se a <tr> não foi encontrada ou se nenhum checkbox está dentro dela.
    return null;
}

function getCheckboxValorFromTrId(trId) {
    // 1. Encontra o elemento <tr> usando o ID fornecido.
    const targetRow = document.getElementById(trId);

    // 2. Verifica se a <tr> com o ID foi encontrada.
    if (targetRow) {
		//alert(trId);
        // 3. Procura por um input do tipo "checkbox" dentro dessa <tr>.
        const checkbox = targetRow.querySelector('input[type="checkbox"]');

        // 4. Se um checkbox for encontrado, retorna o seu ID.
        if (checkbox) {
            return checkbox.value;
        }
    }

    // Retorna null se a <tr> não foi encontrada ou se nenhum checkbox está dentro dela.
    return null;
}

