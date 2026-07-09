/*
 Descricao:
 - Contem funcoes para tratamento de solic compra

 Dependencias:
 - biblioteca_funcoes_principal.js
*/

function formatarCampoCodigoCotacao(pCampo, pEvento) {
	var vlCampo = pCampo.value;
	var tam = vlCampo.length;
	if (isTeclaFuncional(pEvento)) {
		return;
	}

	// Ignorando a tentativa de colocar mÃ¡scara durante a digitaÃ§Ã£o em dispositivos mÃ³veis
	if (pEvento && isAcessoMovel() && pEvento.type == "keyup") {
		return;
	}

	var filtro = /^([0-9/-])*$/;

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
		//0108-01/23
		if (tamanho > 4) {
			if (tamanho < 6) {
				vlCampo = vlCampo.substr(0, 4) + '-' + vlCampo.substr(4);
			} else {
				vlCampo = vlCampo.substr(0, 4) + '-' + vlCampo.substr(4, 2) + '/' + vlCampo.substr(6,2);			
			}
		}
	}	
	
	pCampo.value = vlCampo;			
}