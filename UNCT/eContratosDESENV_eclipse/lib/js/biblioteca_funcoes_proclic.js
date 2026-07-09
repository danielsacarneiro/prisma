/*
 Descricao:
 - Contem funcoes para tratamento de pessoas

 Dependencias:
 - biblioteca_funcoes_principal.js
 - biblioteca_funcoes_ajax.js
*/

function carregaCdProximoPL(pNmCampoAno, pNmCampoCdModalidade, pNmCampoCd, pNmCampoDiv){		
	var cd = document.getElementById(pNmCampoCd).value;
	var ano = document.getElementById(pNmCampoAno).value;
	var cdMod = document.getElementById(pNmCampoCdModalidade).value;

	var isChavePermiteConsulta = ano != "" && cdMod != "";
	var isCdInserido = cd != null && cd != "";
	
	if(isChavePermiteConsulta){
		//fica assim por conta do formato da chave do vocontrato
		var str = ano + CD_CAMPO_SEPARADOR + cd + CD_CAMPO_SEPARADOR + cdMod;

		if(!isCdInserido){			
			//vai buscar o proximo termo quando possivel para exibir na tela
			link = "../proc_licitatorio/campoSqProximoTermo.php";
			//biblio ajax
			getDadosPorChaveGenerica(str, link, pNmCampoDiv);
			return;			
		}
			
	}else{
		//limpa o campodiv da contratada
		limpaCampoDiv(pNmCampoDiv);		
	}
}

function formatarCamposContratacao(texto, colecaoIDCamposOrdenados){	
	//4918.2025.AC80.PE.90714.SAD
	if(isAtributoValido(texto) && colecaoIDCamposOrdenados != null){
		var array =	texto.split(".");
		for(var i=0;i<array.length;i++){
			var campo = getElementByIdValido(colecaoIDCamposOrdenados[i]);
			if(campo != null){
				campo.value = array[i];
			} 			
		}
	}	 
}
