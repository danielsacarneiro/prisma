
/*
 Descri��o:
 - Cont�m fun��es de valida��o e formata��o de campos data e hora
 Depend�ncias:
 - biblioteca_funcoes_principal.js
*/
function formatarDataWeb(data) {
    var d = new Date(data),
        mes = '' + (d.getMonth() + 1),
        dia = '' + d.getDate(),
        ano = d.getFullYear();

    if (mes.length < 2) mes = '0' + mes;
    if (dia.length < 2) dia = '0' + dia;

    return [dia, mes, ano].join('/'); // "join" é o caracter para separar a formatação da data, neste caso, a barra (/)
}

function formatarDataParaInternacional(data) {
	var anoParts = data.split('/');
	var dia =anoParts[0];
	var mes =anoParts[1];
	var ano =anoParts[2];

    return [mes,dia, ano].join('/'); // "join" é o caracter para separar a formatação da data, neste caso, a barra (/)
}

function getAnoData(data) {
	var data1=formatarDataParaInternacional(data); 
    var d = new Date(data1);
    var ano = d.getFullYear();

    return ano;
}

function getMesData(data) {
	var anoParts = data.split('/');
	var mes =anoParts[1];
    return mes;
}
function getDiaData(data) {
	var anoParts = data.split('/');
	var dia =anoParts[0];
    return dia;
}

function isCampoDataValidoPorCampoAno(pCampoData, pCampoAno) {
	var retorno = true;
	if(pCampoData != null && pCampoAno != null){
		var data = pCampoData.value;
	    var ano = getAnoData(data);
	    
	    //alert("data:" + data + " ano:" + ano + " data:" + pCampoAno.value);
	    
	    if(ano != pCampoAno.value){
	    	pCampoData.focus();
	    	retorno = false;	    	
	    }
	}
    return retorno;
}

function getAnoAtual() {
	
	/*var mydate=new Date();
	var year=mydate.getYear();
	if (year < 1000)
		year+=1900;
	
	*/
	return new Date().getFullYear();

	//return year;
}

function calculaIdade(dataNasc){ 
	var dataAtual = new Date();
	var anoAtual = dataAtual.getFullYear();
	var anoNascParts = dataNasc.split('/');
	var diaNasc =anoNascParts[0];
	var mesNasc =anoNascParts[1];
	var anoNasc =anoNascParts[2];
	var idade = anoAtual - anoNasc;
	var mesAtual = dataAtual.getMonth() + 1; 
	//se mês atual for menor que o nascimento, nao fez aniversario ainda; (26/10/2009) 
	if(mesAtual < mesNasc){
		idade--; 
	}else {
		//se estiver no mes do nasc, verificar o dia
		if(mesAtual == mesNasc){ 
			if(dataAtual.getDate() < diaNasc ){ 
				//se a data atual for menor que o dia de nascimento ele ainda nao fez aniversario
				idade--; 
			}
		}
	} 
	return idade; 
}

function formatarCampoData(pCampo, pEvento, pInMesAno) {
	var vlCampo = pCampo.value;
	var tam = vlCampo.length;
	var anoAtual = getAnoAtual();
	var anoLimite = anoAtual + 100;
	
	if (isTeclaFuncional(pEvento)) {
		return;
	}
	
	if (pEvento != null && pEvento.keyCode == 111) {
		if (vlCampo.length != 3 && vlCampo.length != 6) {
			pCampo.value = vlCampo.substr(0, tam - 1);
		}
		return;
	}

	var filtro = /^([0-9\/])*$/;
	if (!filtro.test(vlCampo)) {
		pCampo.value = vlCampo.substr(0, tam - 1);
		selecionarCampo(pCampo);
		exibirMensagem(mensagemGlobal(120));
		focarCampo(pCampo);
		return;
	}

	if (vlCampo.length == 2 && vlCampo.charAt(2) != '/') {
		vlCampo = vlCampo + '/';
		pCampo.value = vlCampo;
	}
	if (vlCampo.length > 2 && vlCampo.charAt(2) != '/') {
		vlCampo = vlCampo.substring(0, 2) + '/' + vlCampo.substring(2);
		pCampo.value = vlCampo;
	}

	if (vlCampo.length == 5) {
		if (pInMesAno) {
			if (vlCampo.substr(3, 4) <= 12) {
				vlCampo = vlCampo + '/';
				pCampo.value = vlCampo;
			}
		} else {
			vlCampo = vlCampo + '/';
			pCampo.value = vlCampo;
		}
	}
	if (vlCampo.length > 5 && vlCampo.charAt(5) != '/') {
		vlCampo = vlCampo.substring(0, 5) + '/' + vlCampo.substring(5);
		pCampo.value = vlCampo;
	}

	if (vlCampo.length > 6 && vlCampo.charAt(6) == '0') {
		selecionarCampo(pCampo);
		exibirMensagem(mensagemGlobal(120) + '\n' + mensagemGlobal(133));
		focarCampo(pCampo);
		return;
	} else if (vlCampo.length > 7 && parseInt(vlCampo.substring(6, 8)) < 19) {
		selecionarCampo(pCampo);
		exibirMensagem(mensagemGlobal(120) + '\n' + mensagemGlobal(133));
		focarCampo(pCampo);
		return;
	} else if (vlCampo.length > 7 && parseInt(vlCampo.substring(6, 10)) > anoLimite) {
		selecionarCampo(pCampo);
		exibirMensagem(mensagemGlobal(120) + '\n' + mensagemGlobal(143).replace(CD_CAMPO_SUBSTITUICAO, anoLimite));
		focarCampo(pCampo);
		return;
	}

	if (pInMesAno && vlCampo.length >= 7) {
		if (vlCampo.substr(3, 4) > 12) {
			isCampoDataValido(pCampo, null);
		}
	}

	if (vlCampo.length == 10) {
		isCampoDataValido(pCampo, null);
	}
}

// Verifica se existe uma data v�lida no campo "pCampo" passado como parametro
function isCampoDataValido(pCampo, pInObrigatorio, pInMesAno, pSemMensagem, pSemFocarCampo) {
	var msg = "";
	var vlCampo = pCampo.value;
	var anoAtual = getAnoAtual();
	var anoLimite = anoAtual + 100;
	
	if (pInObrigatorio != null || (typeof pInObrigatorio) == "undefined") {
		if (pInObrigatorio) {
			msg = "\n" + mensagemGlobal(0);

		} else {
			msg = "\n" + mensagemGlobal(1);

			if (vlCampo == "")
				return true;
		}
	}

	if (pInMesAno && vlCampo.length == 7) {
		var filtro = /^[0-9]{2}\/[0-9]{4}$/;
		if (!filtro.test(vlCampo)) {
			if (!pSemFocarCampo) {
				selecionarCampo(pCampo);
			}
			if (!pSemMensagem) {
				exibirMensagem(mensagemGlobal(120) + msg);
			}
			if (!pSemFocarCampo) {
				focarCampo(pCampo);
			}
	
			return false;
		}
	
		dia = 01;
		mes = (vlCampo.substring(0, 2));
		ano = (vlCampo.substring(3, 7));

	} else {
		var filtro = /^[0-9]{2}\/[0-9]{2}\/[0-9]{4}$/;
		if (!filtro.test(vlCampo)) {
			if (!pSemFocarCampo) {
				selecionarCampo(pCampo);
			}
			if (!pSemMensagem) {
				exibirMensagem(mensagemGlobal(120) + msg);
			}
			if (!pSemFocarCampo) {				
				focarCampo(pCampo);
			}
	
			return false;
		}
	
		dia = (vlCampo.substring(0, 2));
		mes = (vlCampo.substring(3, 5));
		ano = (vlCampo.substring(6, 10));
	}
	
	//exibirMensagem('dia '+dia);
	//exibirMensagem('mes '+mes);
	//exibirMensagem('ano '+ano);

	situacao = "";
	// verifica o dia valido para cada mes 
	if ((dia < 1) || (dia < 1 || dia > 30) && (mes == 4 || mes == 6 || mes == 9 || mes == 11) || dia > 31) {
		situacao = "falsa";
	}

	// verifica se o mes e valido 
	if (mes < 1 || mes > 12) {
		situacao = "falsa";
	}

	// verifica se ano eh valido
	/*if (ano < 1900) {
		situacao = "falsa";
		msg = "\n" + mensagemGlobal(133);
	}
	if (ano > anoLimite) {
		situacao = "falsa";
		msg = "\n" + mensagemGlobal(143).replace(CD_CAMPO_SUBSTITUICAO, anoLimite);
	}*/

	// verifica se e ano bissexto 
	if (mes == 2 && (dia < 1 || dia > 29 || (dia > 28 && (parseInt(ano / 4) != ano / 4)))) {
		situacao = "falsa";
	}

	if (pCampo.value == "") {
		situacao = "falsa";
	}

	if (situacao == "falsa") {
		if (!pSemFocarCampo) {
			selecionarCampo(pCampo);
		}
		if (!pSemMensagem) {
			exibirMensagem(mensagemGlobal(120) + msg);
		}
		if (!pSemFocarCampo) {
			focarCampo(pCampo);
		}

		return false;
	}

	return true;
}

// Formato o campo data "pCampo" passado como par�metro no formato mm/aaaa
function formatarCampoMesAno(pCampo, pEvento) {
	var vlCampo = pCampo.value;
	var tam = vlCampo.length;
	var anoAtual = getAnoAtual();
	var anoLimite = anoAtual + 100;
	
	if (isTeclaFuncional(pEvento)) {
		return;
	}

	if (pEvento != null && pEvento.keyCode == 111) {
		if (vlCampo.length != 3) {
			pCampo.value = vlCampo.substr(0, tam - 1);
		}
		return;
	}

	var filtro = /^([0-9\/])*$/;
	if (!filtro.test(vlCampo)) {
		pCampo.value = vlCampo.substr(0, tam - 1);
		selecionarCampo(pCampo);
		exibirMensagem(mensagemGlobal(120) + "\n" + mensagemGlobal(135));
		focarCampo(pCampo);
		return;
	}

	if (vlCampo.length == 2 && vlCampo.charAt(2) != '/') {
		vlCampo = vlCampo + '/';
		pCampo.value = vlCampo;
	}
	if (vlCampo.length > 2 && vlCampo.charAt(2) != '/') {
		vlCampo = vlCampo.substring(0, 2) + '/' + vlCampo.substring(2);
		pCampo.value = vlCampo;
	}

	if (vlCampo.length > 3 && vlCampo.charAt(3) == '0') {
		selecionarCampo(pCampo);
		exibirMensagem(mensagemGlobal(120) + "\n" + mensagemGlobal(135) + '\n' + mensagemGlobal(133));
		focarCampo(pCampo);
		return;
	} else if (vlCampo.length > 4 && parseInt(vlCampo.substring(3, 5)) < 19) {
		selecionarCampo(pCampo);
		exibirMensagem(mensagemGlobal(120) + "\n" + mensagemGlobal(135) + '\n' + mensagemGlobal(133));
		focarCampo(pCampo);
		return;
	} else if (vlCampo.length > 7 && parseInt(vlCampo.substring(6, 10)) > (anoAtual + 100)) {
		selecionarCampo(pCampo);
		exibirMensagem(mensagemGlobal(120) + '\n' + mensagemGlobal(143).replace(CD_CAMPO_SUBSTITUICAO, anoAtual + 100));
		focarCampo(pCampo);
		return;
	}

	if (vlCampo.length == 7) {
		isCampoMesAnoValido(pCampo, null);
	}
}

// Verifica se existe uma data v�lida no campo "pCampo" passado como parametro
function isCampoMesAnoValido(pCampo, pInObrigatorio, pSemMensagem) {
	var msg = "";
	var vlCampo = pCampo.value;
	var dataHoje = getDataHoje();
	var anoAtual = getAnoAtual();
	var anoLimite = anoAtual + 100;

	if (pInObrigatorio != null || (typeof pInObrigatorio) == "undefined") {
		if (pInObrigatorio) {
			msg = "\n" + mensagemGlobal(0);

		} else {
			msg = "\n" + mensagemGlobal(1);

			if (vlCampo == "")
				return true;
		}
	}

	var filtro = /^[0-9]{2}\/[0-9]{4}$/;
	if (!filtro.test(vlCampo)) {
		selecionarCampo(pCampo);
		if (!pSemMensagem) {
			exibirMensagem(mensagemGlobal(120) + "\n" + mensagemGlobal(135) + msg);
		}
		focarCampo(pCampo);

		return false;
	}
	
	dia = 01;
	mes = (vlCampo.substring(0, 2));
	ano = (vlCampo.substring(3, 7));
	
	//exibirMensagem('dia '+dia);
	//exibirMensagem('mes '+mes);
	//exibirMensagem('ano '+ano);

	situacao = "";
	// verifica o dia valido para cada mes 
	if ((dia < 1) || (dia < 1 || dia > 30) && (mes == 4 || mes == 6 || mes == 9 || mes == 11) || dia > 31) {
		situacao = "falsa";
	}

	// verifica se o mes e valido 
	if (mes < 1 || mes > 12) {
		situacao = "falsa";
	}

	// verifica se ano eh valido
	if (ano < 1900) {
		situacao = "falsa";
		msg = "\n" + mensagemGlobal(133);
	}
	if (ano > anoLimite) {
		situacao = "falsa";
		msg = "\n" + mensagemGlobal(143).replace(CD_CAMPO_SUBSTITUICAO, anoLimite);
	}

	// verifica se e ano bissexto 
	if (mes == 2 && (dia < 1 || dia > 29 || (dia > 28 && (parseInt(ano / 4) != ano / 4)))) {
		situacao = "falsa";
	}

	if (pCampo.value == "") {
		situacao = "falsa";
	}

	if (situacao == "falsa") {
		selecionarCampo(pCampo);
		if (!pSemMensagem) {
			exibirMensagem(mensagemGlobal(120) + "\n" + mensagemGlobal(135) + msg);
		}
		focarCampo(pCampo);

		return false;
	}

	return true;
}

// Formato o campo data "pCampo" passado como par�metro no formato dd/mm
function formatarCampoDiaMes(pCampo, pEvento) {
	var vlCampo = pCampo.value;
	var tam = vlCampo.length;

	if (isTeclaFuncional(pEvento)) {
		return;
	}

	if (pEvento != null && pEvento.keyCode == 111) {
		if (vlCampo.length != 3) {
			pCampo.value = vlCampo.substr(0, tam - 1);
		}
		return;
	}

	var filtro = /^([0-9\/])*$/;
	if (!filtro.test(vlCampo)) {
		pCampo.value = vlCampo.substr(0, tam - 1);
		selecionarCampo(pCampo);
		exibirMensagem(mensagemGlobal(120) + "\n" + mensagemGlobal(136));
		focarCampo(pCampo);
		return;
	}

	if (vlCampo.length == 2 && vlCampo.charAt(2) != '/') {
		vlCampo = vlCampo + '/';
		pCampo.value = vlCampo;
	}
	if (vlCampo.length > 2 && vlCampo.charAt(2) != '/') {
		vlCampo = vlCampo.substring(0, 2) + '/' + vlCampo.substring(2);
		pCampo.value = vlCampo;
	}

	if (vlCampo.length == 5) {
		isCampoDiaMesValido(pCampo, null);
	}
}

// Verifica se existe uma data v�lida no campo "pCampo" passado como parametro
function isCampoDiaMesValido(pCampo, pInObrigatorio, pSemMensagem) {
	var msg = "";
	var vlCampo = pCampo.value;
	var dataHoje = getDataHoje();
	var anoAtual = getAnoAtual();
	var anoLimite = anoAtual + 100;

	if (pInObrigatorio != null || (typeof pInObrigatorio) == "undefined") {
		if (pInObrigatorio) {
			msg = "\n" + mensagemGlobal(0);

		} else {
			msg = "\n" + mensagemGlobal(1);

			if (vlCampo == "")
				return true;
		}
	}

	var filtro = /^[0-9]{2}\/[0-9]{2}$/;
	if (!filtro.test(vlCampo)) {
		selecionarCampo(pCampo);
		if (!pSemMensagem) {
			exibirMensagem(mensagemGlobal(120) + "\n" + mensagemGlobal(136) + msg);
		}
		focarCampo(pCampo);

		return false;
	}

	dia = (vlCampo.substring(0, 2));
	mes = (vlCampo.substring(3, 5));
	ano = 2000
	
	//exibirMensagem('dia '+dia);
	//exibirMensagem('mes '+mes);
	//exibirMensagem('ano '+ano);

	situacao = "";
	// verifica o dia valido para cada mes 
	if ((dia < 1) || (dia < 1 || dia > 30) && (mes == 4 || mes == 6 || mes == 9 || mes == 11) || dia > 31) {
		situacao = "falsa";
	}

	// verifica se o mes e valido 
	if (mes < 1 || mes > 12) {
		situacao = "falsa";
	}

	// verifica se ano eh valido
	if (ano < 1900) {
		situacao = "falsa";
		msg = "\n" + mensagemGlobal(133);
	}
	if (ano > anoLimite) {
		situacao = "falsa";
		msg = "\n" + mensagemGlobal(143).replace(CD_CAMPO_SUBSTITUICAO, anoLimite);
	}

	// verifica se e ano bissexto 
	if (mes == 2 && (dia < 1 || dia > 29 || (dia > 28 && (parseInt(ano / 4) != ano / 4)))) {
		situacao = "falsa";
	}

	if (pCampo.value == "") {
		situacao = "falsa";
	}

	if (situacao == "falsa") {
		selecionarCampo(pCampo);
		if (!pSemMensagem) {
			exibirMensagem(mensagemGlobal(120) + "\n" + mensagemGlobal(136) + msg);
		}
		focarCampo(pCampo);

		return false;
	}

	return true;
}

// Formato o campo hora "pCampo" passado como par�metro no formato hh:mm
function formatarCampoHora(pCampo, pEvento) {
	var vlCampo = pCampo.value;
	var tam = vlCampo.length;

	if (isTeclaFuncional(pEvento)) {
		return;
	}

	if (pEvento != null && pEvento.keyCode == 191) {
		if (vlCampo.length != 3) {
			pCampo.value = vlCampo.substr(0, tam - 1);
		}
		return;
	}

	var filtro = /^([0-9:])*$/;
	if (!filtro.test(vlCampo)) {
		pCampo.value = vlCampo.substr(0, tam - 1);
		selecionarCampo(pCampo);
		exibirMensagem(mensagemGlobal(121));
		focarCampo(pCampo);
		return;
	}

	if (vlCampo.length == 2 && vlCampo.charAt(2) != ':') {
		vlCampo = vlCampo + ':';
		pCampo.value = vlCampo;
	}
	if (vlCampo.length > 2 && vlCampo.charAt(2) != ':') {
		vlCampo = vlCampo.substring(0, 2) + ':' + vlCampo.substring(2);
		pCampo.value = vlCampo;
	}

	if (vlCampo.length == 5) {
		isCampoHoraValido(pCampo, null);
	}
}

// Verifica se existe uma hora v�lida no campo "pCampo" passado como parametro
function isCampoHoraValido(pCampo, pInObrigatorio, pSemMensagem) {
	var msg = "";
	var vlCampo = pCampo.value;

	if (pInObrigatorio != null || (typeof pInObrigatorio) == "undefined") {
		if (pInObrigatorio) {
			msg = "\n" + mensagemGlobal(0);

		} else {
			msg = "\n" + mensagemGlobal(1);

			if (vlCampo == "")
				return true;
		}
	}

	var filtro = /^[0-9]{2}:[0-9]{2}$/;
	if (!filtro.test(vlCampo)) {
		selecionarCampo(pCampo);
		if (!pSemMensagem) {
			exibirMensagem(mensagemGlobal(121) + msg);
		}
		focarCampo(pCampo);

		return false;
	}

	hrs = (vlCampo.substring(0, 2));
	min = (vlCampo.substring(3, 5));

	//exibirMensagem('hrs '+hrs);
	//exibirMensagem('min '+min);

	situacao = "";

	if (min.length == 0) {
		situacao = "falsa";
	}

	// verifica hora e minuto
	if ((hrs < 00) || (hrs > 23) || (min < 00) || (min > 59)) {
		situacao = "falsa";
	}

	if (trim(pCampo.value) == "") {
		situacao = "falsa";
	}

	if (situacao == "falsa") {
		selecionarCampo(pCampo);
		if (!pSemMensagem) {
			exibirMensagem(mensagemGlobal(121) + msg);
		}
		focarCampo(pCampo);

		return false;
	}

	return true;
}


// Formato o campo data "pCampo" passado como par�metro no formato aaaa-b 
function formatarCampoAnoBimestre(pCampo, pEvento) { 
	var vlCampo = pCampo.value; 
	var tam = vlCampo.length; 

	if (isTeclaFuncional(pEvento)) { 
		return; 
	} 

	if (pEvento != null && pEvento.keyCode == 109) { 
		if (vlCampo.length != 3) { 
			pCampo.value = vlCampo.substr(0, tam - 1); 
		} 

		return; 
	} 

	var filtro = /^([0-9\-])*$/; 
	if (!filtro.test(vlCampo)) { 
		pCampo.value = vlCampo.substr(0, tam - 1); 
		selecionarCampo(pCampo); 
		exibirMensagem(mensagemGlobal(120) + "\n" + mensagemGlobal(144)); 
		focarCampo(pCampo); 
		return; 
	} 

	if (vlCampo.length == 4 && vlCampo.charAt(4) != '-') { 
		vlCampo = vlCampo + '-'; 
		pCampo.value = vlCampo; 
	} 

	if (vlCampo.length > 4 && vlCampo.charAt(4) != '-') { 
		vlCampo = vlCampo.substring(0, 4) + '-' + vlCampo.substring(4); 
		pCampo.value = vlCampo; 
	} 

	if (vlCampo.length == 6) { 
		isCampoAnoBimestreValido(pCampo, null); 
	} 
} 

// Verifica se existe uma data v�lida no campo "pCampo" passado como parametro 
function isCampoAnoBimestreValido(pCampo, pInObrigatorio, pSemMensagem) { 
	var msg = ""; 
	var vlCampo = pCampo.value; 
	var dataHoje = getDataHoje(); 
	var anoAtual = getAnoAtual(); 
	var anoLimite = anoAtual + 100; 

	if (pInObrigatorio != null || (typeof pInObrigatorio) == "undefined") { 
		if (pInObrigatorio) { 
			msg = "\n" + mensagemGlobal(0); 
		} else { 
			msg = "\n" + mensagemGlobal(1); 

			if (vlCampo == "") {
				return true; 
			}
		} 
	} 

	var filtro = /^[0-9]{4}\-[0-9]{1}$/; 
	if (!filtro.test(vlCampo)) { 
		selecionarCampo(pCampo); 

		if (!pSemMensagem) { 
			exibirMensagem(mensagemGlobal(120) + "\n" + mensagemGlobal(144) + msg); 
		} 

		focarCampo(pCampo); 

		return false; 
	} 

	bimestre = (vlCampo.substring(5, 6)); 
	ano = (vlCampo.substring(0, 4)); 
        
	//exibirMensagem('dia '+dia); 
	//exibirMensagem('mes '+mes); 
	//exibirMensagem('ano '+ano); 

	situacao = ""; 

	// verifica se o mes e valido 
	if (bimestre < 1 || bimestre > 6) { 
		situacao = "falsa"; 
	} 

	// verifica se ano eh valido 
	if (ano < 1900) { 
		situacao = "falsa"; 
		msg = "\n" + mensagemGlobal(133); 
	} 
	
	if (ano > anoLimite) { 
		situacao = "falsa"; 
		msg = "\n" + mensagemGlobal(143).replace(CD_CAMPO_SUBSTITUICAO, anoLimite); 
	} 

	if (pCampo.value == "") { 
		situacao = "falsa"; 
	} 

	if (situacao == "falsa") { 
		selecionarCampo(pCampo); 
		if (!pSemMensagem) { 
			exibirMensagem(mensagemGlobal(120) + "\n" + mensagemGlobal(144) + msg); 
		} 
		focarCampo(pCampo); 

		return false; 
	} 

	return true; 
} 

// Verifica se o per�odo informado � v�lido
function isPeriodoValido(pCampoDataInicial, pCampoDataFinal, pColocarFocoNaDataFinal, pInCampoDataFinalOpcional, pInCampoDataInicialObrigatoria, pSemMensagem, pInNaoPermitirDatasIguais) {
	var dtInicial = trim(pCampoDataInicial.value);
	var dtFinal = trim(pCampoDataFinal.value);

	if (!isCampoDataValido(pCampoDataInicial, pInCampoDataInicialObrigatoria, true, pSemMensagem))
		return false;
	if (!isCampoDataValido(pCampoDataFinal, !pInCampoDataFinalOpcional, true, pSemMensagem))
		return false;

	if (dtFinal != "") {

		if ((dtFinal.length != dtInicial.length) && (dtFinal.length > 0 && dtInicial.length > 0)) {
			if (pColocarFocoNaDataFinal == true) {
				pCampoDataFinal.select();
			} else {
				pCampoDataInicial.select();
			}

			if (!pSemMensagem) {
				exibirMensagem(mensagemGlobal(123));
			}

			if (pColocarFocoNaDataFinal == true) {
				focarCampo(pCampoDataFinal);
			} else {
				focarCampo(pCampoDataInicial);
			}

			return false;
		}

		if (dtInicial.length == 7) {
			dtInicial = "01/" + dtInicial;
		}

		if (dtFinal.length == 7) {
			dtFinal = "01/" + dtFinal;
		}

		dia = (dtInicial.substring(0, 2));
		mes = (dtInicial.substring(3, 5)) - 1;
		ano = (dtInicial.substring(6, 10));
		dateInicial = new Date(ano, mes, dia);

		dia = (dtFinal.substring(0, 2));
		mes = (dtFinal.substring(3, 5)) - 1;
		ano = (dtFinal.substring(6, 10));
		dateFinal = new Date(ano, mes, dia);

		if (dtFinal == dtInicial && pInNaoPermitirDatasIguais) {
			if (pColocarFocoNaDataFinal == true) {
				pCampoDataFinal.select();
			} else {
				pCampoDataInicial.select();
			}

			if (!pSemMensagem) {
				exibirMensagem(mensagemGlobal(132));
			}

			if (pColocarFocoNaDataFinal == true) {
				focarCampo(pCampoDataFinal);
			} else {
				focarCampo(pCampoDataInicial);
			}

			return false;
		}

		if (dateFinal < dateInicial) {
			if (pColocarFocoNaDataFinal == true) {
				pCampoDataFinal.select();
			} else {
				pCampoDataInicial.select();
			}

			if (!pSemMensagem) {
				exibirMensagem(mensagemGlobal(122));
			}

			if (pColocarFocoNaDataFinal == true) {
				focarCampo(pCampoDataFinal);
			} else {
				focarCampo(pCampoDataInicial);
			}

			return false;
		}

		return true;
	}
	else {
		return true;
    }
}

// Verifica se o per�odo informado � v�lido
function isPeriodoMesAnoValido(pCampoMesAnoInicial, pCampoMesAnoFinal, pColocarFocoNoMesAnoFinal, pInCampoMesAnoFinalOpcional, pInCampoMesAnoInicialObrigatorio, pSemMensagem) {
	var dtInicial = trim(pCampoMesAnoInicial.value);
	var dtFinal = trim(pCampoMesAnoFinal.value);

	if (!isCampoMesAnoValido(pCampoMesAnoInicial, pInCampoMesAnoInicialObrigatorio, pSemMensagem)) {
		return false;
	} else if (!isCampoMesAnoValido(pCampoMesAnoFinal, !pInCampoMesAnoFinalOpcional, pSemMensagem)) {
		return false;
	}
	
	if (dtFinal != "") {
		if (dtInicial.length != dtFinal.length && dtInicial.length > 0) {
			if(pColocarFocoNoMesAnoFinal) {
				pCampoMesAnoFinal.select();
			} else {
				pCampoMesAnoInicial.select();
			}
			
			if (!pSemMensagem) {
				exibirMensagem(mensagemGlobal(137));
			}
			
			if (pColocarFocoNoMesAnoFinal) {
				focarCampo(pCampoMesAnoFinal);
			} else {
				focarCampo(pCampoMesAnoInicial);
			}
			return false;
		}
		
		var dia = "01";
		var mes = dtInicial.substring(0, 2) - 1;
		var ano = dtInicial.substring(3, 7);
		dateInicial = new Date(ano, mes, dia);
		
		mes = dtFinal.substring(0, 2) - 1;
		ano = dtFinal.substring(3, 7);
		dateFinal = new Date(ano, mes, dia);
		
		if (dateFinal < dateInicial) {
			if (pColocarFocoNoMesAnoFinal) {
				pCampoMesAnoFinal.select();
			} else {
				pCampoMesAnoInicial.select();
			}
			
			if (!pSemMensagem) {
				exibirMensagem(mensagemGlobal(122));
			}
			
			if (pColocarFocoNoMesAnoFinal) {
				focarCampo(pCampoMesAnoFinal);
			} else {
				focarCampo(pCampoMesAnoInicial);
			}

			return false;
		}
		
		return true;
	}
	
	return true;
}

function isPeriodoMesAnoDataValido(pCampoMesAnoInicial, pCampoDataFinal, pColocarFocoNaDataFinal, pInDataFinalMaiorUltimaDataMesAnoInicial, pSemMensagem) {
	var dtInicial = trim(pCampoMesAnoInicial.value);
	var dtFinalOriginal = trim(pCampoDataFinal.value);
	var dtFinal = trim(pCampoDataFinal.value);

	dtFinal = trim(dtFinal.substring(3,10));
	
	if (!isCampoDataValido(pCampoDataFinal, true, true, pSemMensagem))
		return false;

	if (!pInDataFinalMaiorUltimaDataMesAnoInicial) {
		var dia = "01";
		var mes = dtInicial.substring(0, 2) - 1;
		var ano = dtInicial.substring(3, 7);
		dateInicial = new Date(ano, mes, dia);
		
		mes = dtFinal.substring(0, 2) - 1;
		ano = dtFinal.substring(3, 7);
		dateFinal = new Date(ano, mes, dia);
		
		if (dateFinal < dateInicial) {
			if (pColocarFocoNaDataFinal) {
				pCampoDataFinal.select();
			} else {
				pCampoDataFinal.select();
			}
			
			if (!pSemMensagem) {
				exibirMensagem(mensagemGlobal(138).replace(CD_CAMPO_SUBSTITUICAO, getDataComoString(dateInicial)));
			}
			
			if (pColocarFocoNaDataFinal) {
				focarCampo(pCampoDataFinal);
			} else {
				focarCampo(pCampoDataFinal);
			}

			return false;
		}

		return true;
	
	} else {
		var dia = "01";
		var mes = dtInicial.substring(0, 2);
		var ano = dtInicial.substring(3, 7);
		dateInicial = new Date(ano, mes, dia);
		//alert(dateInicial);
		
		dia = dtFinalOriginal.substring(0, 2);
		mes = dtFinalOriginal.substring(3, 5) - 1;
		ano = dtFinalOriginal.substring(6, 10);
		dateFinal = new Date(ano, mes, dia);
		//alert(dateFinal);
		
		if (dateFinal < dateInicial) {
			if (pColocarFocoNaDataFinal) {
				pCampoDataFinal.select();
			} else {
				pCampoDataFinal.select();
			}
			
			if (!pSemMensagem) {
				exibirMensagem(mensagemGlobal(138).replace(CD_CAMPO_SUBSTITUICAO, getDataComoString(dateInicial)));
			}
			
			if (pColocarFocoNaDataFinal) {
				focarCampo(pCampoDataFinal);
			} else {
				focarCampo(pCampoDataFinal);
			}

			return false;
		}

		return true;
	} 
	
	return true;
}

// Verifica se o per�odo de data e hota informado � v�lido
function isPeriodoDataHoraValido(pCampoDataInicial, pCampoHoraInicial, pCampoDataFinal, pCampoHoraFinal, pColocarFocoNaDataFinal, pInCampoDataHoraFinalOpcional, pInCampoDataHoraInicialObrigatorio, pSemMensagem) {
	var dtInicial = trim(pCampoDataInicial.value);
	var dtFinal = trim(pCampoDataFinal.value);
	var strInicio = trim(pCampoHoraInicial.value);
	var strFim = trim(pCampoHoraFinal.value);
	
	var hrInicial;
	var minInicial;
	var hrFinal;
	var minFinal;
	
	// Valida campos data e hora inciais
	if (pCampoDataInicial.value == "" && pCampoHoraInicial.value != "") {
		if (!pInCampoDataHoraInicialObrigatorio) {
			msg = "\n" + mensagemGlobal(1);
		} else {
			msg = "\n" + mensagemGlobal(0);
		}
		pCampoDataInicial.select();

		if (!pSemMensagem) {
			exibirMensagem(mensagemGlobal(125) + msg);
		}
		
		focarCampo(pCampoDataInicial);
		return false;
	}

	if (pCampoDataInicial.value != "" && pCampoHoraInicial.value == "") {
		if (!pInCampoDataHoraInicialObrigatorio) {
			msg = "\n" + mensagemGlobal(1);
		} else {
			msg = "\n" + mensagemGlobal(0);
		}
		pCampoHoraInicial.select();

		if (!pSemMensagem) {
			exibirMensagem(mensagemGlobal(125) + msg);
		}
		
		focarCampo(pCampoHoraInicial);
		return false;
	}	
	
	if (!isCampoDataValido(pCampoDataInicial, pInCampoDataHoraInicialObrigatorio, true, pSemMensagem)) {
		return false;
	}

	if (!isCampoHoraValido(pCampoHoraInicial, pInCampoDataHoraInicialObrigatorio, pSemMensagem)) {
		return false;
	}
	
	// Valida campos data e hora finais
	if (pCampoDataFinal.value == "" && pCampoHoraFinal.value != "") {
		if (pInCampoDataHoraFinalOpcional) {
			msg = "\n" + mensagemGlobal(1);
		} else {
			msg = "\n" + mensagemGlobal(0);
		}
		pCampoDataFinal.select();

		if (!pSemMensagem) {
			exibirMensagem(mensagemGlobal(126) + msg);
		}
		
		focarCampo(pCampoDataFinal);
		return false;
	}

	if (pCampoDataFinal.value != "" && pCampoHoraFinal.value == "") {
		if (pInCampoDataHoraFinalOpcional) {
			msg = "\n" + mensagemGlobal(1);
		} else {
			msg = "\n" + mensagemGlobal(0);
		}
		pCampoHoraFinal.select();

		if (!pSemMensagem) {
			exibirMensagem(mensagemGlobal(126) + msg);
		}
		
		focarCampo(pCampoHoraFinal);
		return false;
	}
	
	if (!isCampoDataValido(pCampoDataFinal, !pInCampoDataHoraFinalOpcional, true, pSemMensagem)) {
		return false;
	}

	if (!isCampoHoraValido(pCampoHoraFinal, !pInCampoDataHoraFinalOpcional, pSemMensagem)) {
		return false;
	}
		
	dia = (dtInicial.substring(0, 2));
	mes = (dtInicial.substring(3, 5)) - 1;
	ano = (dtInicial.substring(6, 10));	
	hrInicial = strInicio.substring(0, 2);
	minInicial = strInicio.substring(3, 5);
	
	dateInicial = new Date(ano, mes, dia, hrInicial, minInicial);

	dia = (dtFinal.substring(0, 2));
	mes = (dtFinal.substring(3, 5)) - 1;
	ano = (dtFinal.substring(6, 10));		
	hrFinal = strFim.substring(0, 2);
	minFinal = strFim.substring(3, 5);	
	
	dateFinal = new Date(ano, mes, dia, hrFinal, minFinal);
	
	if (dateFinal < dateInicial && pCampoDataFinal.value != "") {
		if (pColocarFocoNaDataFinal == true) {
			pCampoDataFinal.select();
		} else {
			pCampoDataInicial.select();
		}

		if (!pSemMensagem) {
			exibirMensagem(mensagemGlobal(124));
		}

		if (pColocarFocoNaDataFinal == true) {
			focarCampo(pCampoDataFinal);
		} else {
			focarCampo(pCampoDataInicial);
		}

		return false;
	}

	return true;
}

// Fun��o que verifica se duas datas est�o dentro de um intervalo em dias definido.
function isPeriodoValidoEmDias(pCampoDataInicial, pCampoDataFinal, pPeriodoEmDias, pColocarFocoNaDataFinal, pInCampoDataFinalOpcional, pInCampoDataInicialObrigatoria, pSemMensagem, pInNaoPermitirDatasIguais) {
	
	if (!isPeriodoValido(pCampoDataInicial, pCampoDataFinal, pColocarFocoNaDataFinal, pInCampoDataFinalOpcional, pInCampoDataInicialObrigatoria, pSemMensagem, pInNaoPermitirDatasIguais)) {
		return false;
	}

	var dataIniciaMaisPeriodoEmDias = avancarDataComQtDias(pCampoDataInicial.value, pPeriodoEmDias);
		
	if (!isCampoDataMenorOuIgual(dataIniciaMaisPeriodoEmDias, pCampoDataFinal, true)) {
		if (!pSemMensagem) {
			exibirMensagem(mensagemGlobal(139).replace(CD_CAMPO_SUBSTITUICAO, pPeriodoEmDias));
		}

		return false;
	}

	return true;
}

// Fun��o que verifica se duas datas est�o dentro de um intervalo em meses definido.
function isPeriodoValidoEmMeses(pCampoDataInicial, pCampoDataFinal, pPeriodoEmMeses, pColocarFocoNaDataFinal, pInCampoDataFinalOpcional, pInCampoDataInicialObrigatoria, pSemMensagem, pInNaoPermitirDatasIguais) {
	
	if (!isPeriodoValido(pCampoDataInicial, pCampoDataFinal, pColocarFocoNaDataFinal, pInCampoDataFinalOpcional, pInCampoDataInicialObrigatoria, pSemMensagem, pInNaoPermitirDatasIguais)) {
		return false;
	}
	
	var dataIniciaMaisPeriodoEmMeses = avancarDataComQtMeses(pCampoDataInicial.value, pPeriodoEmMeses);
		
	if (!isCampoDataMenorOuIgual(dataIniciaMaisPeriodoEmMeses, pCampoDataFinal, true)) {
		if (!pSemMensagem) {
			exibirMensagem(mensagemGlobal(140).replace(CD_CAMPO_SUBSTITUICAO, pPeriodoEmMeses));
		}

		return false;
	}

	return true;
}

// Fun��o que verifica se duas datas est�o dentro de um intervalo em anos definido.
function isPeriodoValidoEmAnos(pCampoDataInicial, pCampoDataFinal, pPeriodoEmAnos, pColocarFocoNaDataFinal, pInCampoDataFinalOpcional, pInCampoDataInicialObrigatoria, pSemMensagem, pInNaoPermitirDatasIguais) {
	
	if (!isPeriodoValido(pCampoDataInicial, pCampoDataFinal, pColocarFocoNaDataFinal, pInCampoDataFinalOpcional, pInCampoDataInicialObrigatoria, pSemMensagem, pInNaoPermitirDatasIguais))
		return false;

	var dataIniciaMaisPeriodoEmAnos = avancarDataComQtAnos(pCampoDataInicial.value, pPeriodoEmAnos);
		
	if (!isCampoDataMenorOuIgual(dataIniciaMaisPeriodoEmAnos, pCampoDataFinal, true)) {
		if (!pSemMensagem) {
			exibirMensagem(mensagemGlobal(141).replace(CD_CAMPO_SUBSTITUICAO, pPeriodoEmAnos));
		}

		return false;
	}

	return true;
}

function isDataMaior(pDataReferencia, pDataComparacao, pSemMensagem) {
		
		try {
			dia = pDataReferencia.getDate();
			dateReferencia = pDataReferencia;			
		} catch(e) {		
			var dtReferencia = trim(pDataReferencia);
		
			dia = (dtReferencia.substring(0, 2));
			mes = parseInt((dtReferencia.substring(3, 5)), 10) - 1;
			ano = (dtReferencia.substring(6, 10));
			dateReferencia = new Date(ano, mes, dia);
		}
		
		try {
			dia = pDataComparacao.getDate();
			dateComparacao = pDataComparacao;
		} catch(e) {					
			var dtComparacao = trim(pDataComparacao);		
				
			dia = (dtComparacao.substring(0, 2));
			mes = parseInt((dtComparacao.substring(3, 5)), 10) - 1;
			ano = (dtComparacao.substring(6, 10));
			dateComparacao = new Date(ano, mes, dia);
			
		}
		
		if (dateComparacao <= dateReferencia){
			if(!pSemMensagem)	{
				exibirMensagem(mensagemGlobal(127).replace(CD_CAMPO_SUBSTITUICAO, getDataComoString(dateReferencia)));
			}			
			return false;			
		}
	
		return true;
}

function isDataMenor(pDataReferencia, pDataComparacao, pSemMensagem) {
		
		try {
			dia = pDataReferencia.getDate();
			dateReferencia = pDataReferencia;			
		} catch(e) {		
			var dtReferencia = trim(pDataReferencia);
		
			dia = (dtReferencia.substring(0, 2));
			mes = parseInt((dtReferencia.substring(3, 5)), 10) - 1;
			ano = (dtReferencia.substring(6, 10));
			dateReferencia = new Date(ano, mes, dia);
		}
		
		try {
			dia = pDataComparacao.getDate();
			dateComparacao = pDataComparacao;
		} catch(e) {					
			var dtComparacao = trim(pDataComparacao);		
				
			dia = (dtComparacao.substring(0, 2));
			mes = parseInt((dtComparacao.substring(3, 5)), 10) - 1;
			ano = (dtComparacao.substring(6, 10));
			dateComparacao = new Date(ano, mes, dia);
			
		}
				
		if (dateComparacao >= dateReferencia) {
			if (!pSemMensagem) {
				exibirMensagem(mensagemGlobal(128).replace(CD_CAMPO_SUBSTITUICAO, getDataComoString(dateReferencia)));
			}			
			return false;			
		}
	
		return true;
}

function isDataIgual(pDataReferencia, pDataComparacao, pSemMensagem) {
		
		try {
			dia = pDataReferencia.getDate();
			dateReferencia = pDataReferencia;			
		} catch(e) {		
			var dtReferencia = trim(pDataReferencia);
		
			dia = (dtReferencia.substring(0, 2));
			mes = parseInt((dtReferencia.substring(3, 5)), 10) - 1;
			ano = (dtReferencia.substring(6, 10));
			dateReferencia = new Date(ano, mes, dia);
		}
		
		try {
			dia = pDataComparacao.getDate();
			dateComparacao = pDataComparacao;
		} catch(e) {					
			var dtComparacao = trim(pDataComparacao);		
				
			dia = (dtComparacao.substring(0, 2));
			mes = parseInt((dtComparacao.substring(3, 5)), 10) - 1;
			ano = (dtComparacao.substring(6, 10));
			dateComparacao = new Date(ano, mes, dia);
			
		}
				
		// == n�o funciona com Objetos
		if (getDataComoString(dateComparacao) != getDataComoString(dateReferencia)) {
			if (!pSemMensagem) {
				exibirMensagem(mensagemGlobal(129).replace(CD_CAMPO_SUBSTITUICAO, getDataComoString(dateReferencia)));
			}			
			return false;			
		}
	
		return true;
}

function isDataMaiorOuIgual(pDataReferencia, pDataComparacao, pSemMensagem) {
	var retorno = true;

	try {
		dia = pDataReferencia.getDate();
		dateReferencia = pDataReferencia;			
	} catch(e) {		
		var dtReferencia = trim(pDataReferencia);
	
		dia = (dtReferencia.substring(0, 2));
		mes = parseInt((dtReferencia.substring(3, 5)), 10) - 1;
		ano = (dtReferencia.substring(6, 10));
		dateReferencia = new Date(ano, mes, dia);
	}

	try {
		dia = pDataComparacao.getDate();
		dateComparacao = pDataComparacao;			
	} catch(e) {		
		var dtComparacao = trim(pDataComparacao);
	
		dia = (dtComparacao.substring(0, 2));
		mes = parseInt((dtComparacao.substring(3, 5)), 10) - 1;
		ano = (dtComparacao.substring(6, 10));
		dateComparacao = new Date(ano, mes, dia);
	}

	if (!isDataIgual(dateReferencia, dateComparacao, true) && !isDataMaior(dateReferencia, dateComparacao, true)) {
		retorno = false;
		if (!pSemMensagem) {
			exibirMensagem(mensagemGlobal(130).replace(CD_CAMPO_SUBSTITUICAO, getDataComoString(dateReferencia)));
		}
	}

	return retorno;
}

function isDataMenorOuIgual(pDataReferencia, pDataComparacao, pSemMensagem) {
	var retorno = true;

	try {
		dia = pDataReferencia.getDate();
		dateReferencia = pDataReferencia;			
	} catch(e) {		
		var dtReferencia = trim(pDataReferencia);
	
		dia = (dtReferencia.substring(0, 2));
		mes = parseInt((dtReferencia.substring(3, 5)), 10) - 1;
		ano = (dtReferencia.substring(6, 10));
		dateReferencia = new Date(ano, mes, dia);
	}

	try {
		dia = pDataComparacao.getDate();
		dateComparacao = pDataComparacao;			
	} catch(e) {		
		var dtComparacao = trim(pDataComparacao);
	
		dia = (dtComparacao.substring(0, 2));
		mes = parseInt((dtComparacao.substring(3, 5)), 10) - 1;
		ano = (dtComparacao.substring(6, 10));
		dateComparacao = new Date(ano, mes, dia);
	}

	if (!isDataIgual(dateReferencia, dateComparacao, true) && !isDataMenor(dateReferencia, dateComparacao, true)) {
		retorno = false;
		if (!pSemMensagem) {
			exibirMensagem(mensagemGlobal(131).replace(CD_CAMPO_SUBSTITUICAO, getDataComoString(dateReferencia)));
		}
	}

	return retorno;
}

function isCampoDataMaior(pDataReferencia, pCampoDataComparacao, pSemMensagem) {
	var retorno = false;

	retorno = isDataMaior(pDataReferencia, pCampoDataComparacao.value, pSemMensagem);
	if (!retorno) {
		if (!pSemMensagem) {
			focarCampo(pCampoDataComparacao);
		}
	}

	return retorno;
}

function isCampoDataMaiorOuIgual(pDataReferencia, pCampoDataComparacao, pSemMensagem) {
	var retorno = false;

	retorno = isDataMaior(pDataReferencia, pCampoDataComparacao.value, true);
	if (!retorno) {
		retorno = isDataIgual(pDataReferencia, pCampoDataComparacao.value, true);
		if (!retorno) {
			if (!pSemMensagem) {
				try {
					dia = pDataReferencia.getDate();
					dateReferencia = pDataReferencia;			
				} catch(e) {
					var dtReferencia = trim(pDataReferencia);
				
					dia = (dtReferencia.substring(0, 2));
					mes = parseInt((dtReferencia.substring(3, 5)), 10) - 1;
					ano = (dtReferencia.substring(6, 10));
					dateReferencia = new Date(ano, mes, dia);
				}
				
				exibirMensagem(mensagemGlobal(130).replace(CD_CAMPO_SUBSTITUICAO, getDataComoString(dateReferencia)));
				focarCampo(pCampoDataComparacao);
			}
		}
	}

	return retorno;
}

function isCampoDataMenor(pDataReferencia, pCampoDataComparacao, pSemMensagem) {
	var retorno = false;

	retorno = isDataMenor(pDataReferencia, pCampoDataComparacao.value, pSemMensagem);
	if (!retorno) {
		focarCampo(pCampoDataComparacao);
	}

	return retorno;
}

function isCampoDataMenorOuIgual(pDataReferencia, pCampoDataComparacao, pSemMensagem) {
	var retorno = false;

	retorno = isDataMenor(pDataReferencia, pCampoDataComparacao.value, true);
	if (!retorno) {
		retorno = isDataIgual(pDataReferencia, pCampoDataComparacao.value, true);
		if (!retorno) {
			if (!pSemMensagem) {
				try {
					dia = pDataReferencia.getDate();
					dateReferencia = pDataReferencia;			
				} catch(e) {
					var dtReferencia = trim(pDataReferencia);
				
					dia = (dtReferencia.substring(0, 2));
					mes = parseInt((dtReferencia.substring(3, 5)), 10) - 1;
					ano = (dtReferencia.substring(6, 10));
					dateReferencia = new Date(ano, mes, dia);
				}
				
				exibirMensagem(mensagemGlobal(131).replace(CD_CAMPO_SUBSTITUICAO, getDataComoString(dateReferencia)));
				focarCampo(pCampoDataComparacao);
			}
		}
	}

	return retorno;
}

function getDataHoje() {
	var campoDtHoje = eval("document.frm_principal." + ID_REQ_DT_HOJE);
	
	if (campoDtHoje != null) {
		dia = (campoDtHoje.value.substring(0, 2));
		mes = parseInt((campoDtHoje.value.substring(3, 5)), 10) - 1;
		ano = (campoDtHoje.value.substring(6, 10));
		return new Date(ano, mes, dia);
	} else {
		exibirMensagem(mensagemGlobal(134));
		return null;
	}
}

/*function getAnoAtual() {
	var campoDtHoje = eval("document.frm_principal." + ID_REQ_DT_HOJE);
	
	if (campoDtHoje != null) {
		ano = (campoDtHoje.value.substring(6, 10));
		return parseInt(ano);
	} else {
		exibirMensagem(mensagemGlobal(134));
		return null;
	}
}*/

function getDataHoraAtual() {
	var campoDtHoje = eval("document.frm_principal." + ID_REQ_DT_HOJE);
	var campoHrHoje = eval("document.frm_principal." + ID_REQ_HR_HOJE);

	if (campoDtHoje != null &&
		campoHrHoje != null) {
		dia = (campoDtHoje.value.substring(0, 2));
		mes = parseInt((campoDtHoje.value.substring(3, 5)), 10) - 1;
		ano = (campoDtHoje.value.substring(6, 10));

		hora = (campoHrHoje.value.substring(0, 2));
		minuto = (campoHrHoje.value.substring(3, 5));
		segundo = (campoHrHoje.value.substring(6, 8));

		return new Date(ano, mes, dia, hora, minuto, segundo);
	} else {
		if (campoDtHoje == null) {
			exibirMensagem(mensagemGlobal(134));
		} else {
			exibirMensagem(mensagemGlobal(142));
		}
	
		return null;
	}
}

function getStringComoData(pStrData) {
	var strData = trim(pStrData);
	
	dia = (strData.substring(0, 2));
	mes = parseInt((strData.substring(3, 5)), 10) - 1;
	ano = (strData.substring(6, 10));
	data = new Date(ano, mes, dia);
	
	return data;
}

function getDataComoString(pData) {
	try {
		dia = pData.getDate();
		mes = pData.getMonth() + 1;
		ano = pData.getFullYear();
			
		if(dia < 10)
			dia = "0" + dia;
		
		if(mes < 10)
			mes = "0" + mes;				
		
		strData = dia + "/" + mes + "/" + ano;
		
		return strData;		
	} catch(e) {
		return "";	
	}
}

/**
 * Detecta se uma string de data está no formato brasileiro (dd/mm/aaaa).
 *
 * @param {string} dataString A string de data a ser validada.
 * @returns {boolean} Retorna true se a data estiver no formato dd/mm/aaaa, e false caso contrário.
 */
function isFormatoBrasileiro(dataString) {
    // Expressão regular para validar o formato dd/mm/aaaa
    //
    // ^                 -> Início da string
    // (0[1-9]|[12][0-9]|3[01]) -> Valida o dia (01 a 31)
    // \/                -> Procura a barra literal
    // (0[1-9]|1[0-2])   -> Valida o mês (01 a 12)
    // \/                -> Procura a barra literal
    // ([0-9]{4})        -> Valida o ano com exatamente 4 dígitos
    // $                 -> Fim da string
    const regex = /^(0[1-9]|[12][0-9]|3[01])\/(0[1-9]|1[0-2])\/([0-9]{4})$/;

    // O método test() retorna true se a string corresponder à regex
    return regex.test(dataString);
}

/**
 * Retorna uma data formatada de acordo com o formato desejado.
 *
 * @param {string} dataEntrada A data que será formatada (ex: '2025-08-14').
 * @param {boolean} formatoBrasil Define o formato da saída.
 * Se true: 'dd/mm/aaaa'. Se false: 'aaaa/mm/dd'.
 * @returns {string} A data formatada.
 */
function formatarData(dataEntrada, formatoBrasil=true) {
    // Cria um objeto Date a partir da data de entrada
    const data = new Date(dataEntrada);

    // Obtém o dia, mês e ano
    // O método getMonth() retorna o mês de 0 a 11, então somamos 1
    const dia = String(data.getDate()).padStart(2, '0');
    const mes = String(data.getMonth() + 1).padStart(2, '0');
    const ano = data.getFullYear();

    // Usa a lógica condicional para determinar o formato
    if (formatoBrasil === true) {
        // Formato brasileiro: dd/mm/aaaa
        return `${dia}/${mes}/${ano}`;
    } else {
        // Formato padrão: aaaa/mm/dd
        return `${ano}/${mes}/${dia}`;
    }
}

function avancarDataComQtDias(pDataReferencia, pQtDias) {
	try {
		mes = parseInt(pDataReferencia.substring(3, 5), 10) - 1;
		data = new Date(pDataReferencia.substring(6,10), mes, pDataReferencia.substring(0,2));		
	} catch (e) {		
		data = pDataReferencia;
	}

	dataMiliSeconds = data.getTime();

	//pDataFinal = dataMiliSeconds + ((pQtDias-1) * 86400000);
	pDataFinal = dataMiliSeconds + (pQtDias * 86400000);
	
	dtRetorno = new Date(pDataFinal);
	
	return dtRetorno;		
}

// Fun��o que avan�a uma Data de referencia em uma quantidade definida de meses
function avancarDataComQtMeses(pDataReferencia, pQtMeses) {
	var dia = 0;
	var mes = 0;
	var ano = 0;
	var mesFinal = 0;
	var anoFinal = 0;	
	var qtMeses = 0;
	
	qtMeses = parseInt(pQtMeses);
	
	try {
		dia = parseInt(pDataReferencia.substring(0, 2), 10);
		mes = parseInt(pDataReferencia.substring(3, 5), 10);
		ano = parseInt(pDataReferencia.substring(6, 10), 10);
		
	} catch (e) {
		dia = pDataReferencia.getDate();
		mes = pDataReferencia.getMonth() + 1;
		ano = pDataReferencia.getFullYear();
	}

	mesFinal = mes + qtMeses;
	anoFinal = ano;	

	if (mesFinal > 12) {
		anoFinal = ano + parseInt(mesFinal/12);
		mesFinal = (mesFinal % 12);
		
	} else if (mesFinal < 1) {
		anoFinal = ano + parseInt( (mesFinal-12) /12);
		mesFinal = 12 + (mesFinal % 12);
	}

	if (mesFinal == 2 && dia > 28) {
		if ((parseInt(ano / 4)) != anoFinal/4) {
			dia = 28;	
		} else {
			dia = 29;
		}
	}

	if ( (mesFinal == 4 || mesFinal == 6 || mesFinal == 9 || mesFinal == 11) && dia > 30) {
		dia = 30;
	}
	
	return new Date(anoFinal, mesFinal-1, dia);
}

// Fun��o que avan�a uma Data de referencia em uma quantidade definida de anos
function avancarDataComQtAnos(pDataReferencia, pQtAnos) {
	
	var qtAnos = 0;
	var strQtAnos = "";
	
	qtAnos = parseInt(pQtAnos);
	qtAnos = qtAnos * 12;
	strQtAnos = qtAnos + "";
	return avancarDataComQtMeses(pDataReferencia, strQtAnos);		
}

function isAnoBissexto(pAno){
	return pAno % 4 == 0;
}

function getDiferencaDias(pNmCampoDtInicio, pNmCampoDtFim, pNmCampoResultado){
	var campoDataIni = document.getElementById(pNmCampoDtInicio);
	var campoDataFim = document.getElementById(pNmCampoDtFim);
	var campoNumDias = document.getElementById(pNmCampoResultado);

	pDataInicial = campoDataIni.value;
	pDataFinal = campoDataFim.value;
	//alert(campoDataIni.type);
	if(campoDataIni.type == "date"){
		//pDataInicial = pDataInicial.toLocaleString('pt-BR', { timezone: 'UTC' });
		pDataInicial = getDataHTML(pDataInicial);
	}
	if(campoDataFim.type == "date"){		
		pDataFinal = getDataHTML(pDataFinal);
	}

	campoNumDias.value = getQtDias(pDataInicial, pDataFinal);
}

//Retorna a quantidade de dias entre as duas datas passadas como par�metros
function getQtDias(pDataInicial, pDataFinal){
	var mesInicio, mesFim, dtInicial, dtFinal, anoinicio, anofim;
	try {		
		mesInicio = parseInt(pDataInicial.substring(3, 5), 10) - 1;
		mesFim = parseInt(pDataFinal.substring(3, 5), 10) - 1;
		
		dtInicial = new Date(pDataInicial.substring(6,10), mesInicio, pDataInicial.substring(0,2));
		dtFinal = new Date(pDataFinal.substring(6,10), mesFim, pDataFinal.substring(0,2));	
		
	} catch (e) {	
		dtInicial = pDataInicial;
		dtFinal = pDataFinal;			
	}
	
	var diferenca = dtFinal - dtInicial;
	
	var strDias = new String(diferenca/86400000);     //calculate days and convert to string
	pos = strDias.indexOf(".");    			//find the decimal point

	var dias;
	if (pos > -1) {
		dias = strDias.substring(0, pos);    //get just the whole days
	} else {
		dias = strDias;
	}

	return dias;	
}

function getQtMesesAuxiliar(pDataInicial, pDataFinal, pSemMensagem){
	var pArray = [pDataInicial, pDataFinal, pSemMensagem];
	return getQtMesesAuxiliarArray(pArray);
}

function getQtMesesAuxiliarArray(pArray){
	var pDataInicial = pArray[0];
	var pDataFinal = pArray[1];
	var pSemMensagem = pArray[2];
	var prazoPadrao = 12;
	
	var numDias = getQtDias(pDataInicial, pDataFinal);
	var meses = numDias/30;
	var anos = meses/prazoPadrao;
	
	var mesesExatos = Math.round(meses);
	anos = Math.round(anos);
	
	//a operacao abaixo verifica se o numero de anos esta com a aproximacao correta
	//caso contrario, a corrige
	var restodivisaoAnoMes = meses % prazoPadrao;
	//alert(restodivisaoAnoMes);
	if(meses < prazoPadrao){
		//arredonda para baixo
		mesesExatos = Math.round(meses); 
	}else if(restodivisaoAnoMes >= 0.5){
		//arredonda para baixo
		mesesExatos = Math.floor(meses); 
	}
		
	if(isNaN(mesesExatos)){
		numMeses = 0
	}

	//pelo menos 1 mes deve ser considerado
	if(mesesExatos == 0){
		mesesExatos = 1;
	}
	
	if(!pSemMensagem){
		//exibirMensagem("O per�odo aproximado � de "+mesesExatos + " mese(s), ou "+ anos +" ano(s). Confirme se está correto.");
		exibirMensagem("O intervalo aproximado das datas informadas é de "+mesesExatos + " mês(es). Confirme se está correto.");
	}
	
	return mesesExatos ;
}
//Retorna a quantidade de meses entre as duas datas passadas como par�metros
function getQtMeses(pDataInicial, pDataFinal) {

	var retorno;

	dtInicial = "";
	dtFinal = "";

	//Verifica qual � a maior e menor data.
	if (isDataIgual(pDataFinal, pDataInicial, true)) {
		return 0;
	} else if (isDataMenor(pDataFinal, pDataInicial, true)) {
		if (typeof(pDataInicial) == "string") {
			dtInicial = pDataInicial;
		} else {
			dtInicial = getDataComoString(pDataInicial);
		}
		if (typeof(pDataFinal) == "string") {
			dtFinal = pDataFinal;
		} else {
			dtFinal = getDataComoString(pDataFinal);
		}		
	} else if (isDataMaior(pDataFinal, pDataInicial, true)) {
		if (typeof(pDataInicial) == "string") {
			dtInicial = pDataFinal;
		} else {
			dtInicial = getDataComoString(pDataFinal);
		}
		if (typeof(pDataFinal) == "string") {
			dtFinal = pDataInicial;
		} else {
			dtFinal = getDataComoString(pDataInicial);
		}
	}

	var mes1 = parseInt(dtInicial.substring(3, 5), 10);
	var ano1 = parseInt(dtInicial.substring(6));

	var mes2 = parseInt(dtFinal.substring(3, 5), 10);
	var ano2 = parseInt(dtFinal.substring(6));

	//Se os anos das datas s�o iguais, retorna-se a diferen�a entre os meses.
	//Caso contr�rio, retorna-se a quantidade de meses que falta pra o ano1(ano menor) acabar,
	//somada � quantidade de meses que j� se passaram do ano2(ano maior) e, caso exista,
	//os 12 meses referentes aos anos que est�o entre o ano1 e ano2.
	if (ano2 == ano1) {
		retorno = mes2 - mes1;
	} else {
		var qtMesesFimAno1 = 12 - mes1;
		var qtMesesInicioAno2 = mes2;
		retorno = qtMesesFimAno1 + ((ano2 - ano1 - 1) * 12) + qtMesesInicioAno2;
	}
	
	if (isDataMaior(pDataFinal, pDataInicial, true)) {
		retorno = -retorno;
	}

	return retorno;
}

function getStringTimestampComoStringData(pStringTimestamp) {
	dia = pStringTimestamp.substring(8, 10);
	mes = pStringTimestamp.substring(5, 7);
	ano = pStringTimestamp.substring(0, 4);

	return dia + '/' + mes + '/' + ano;
}

function getStringTimestampComoStringHora(pStringTimestamp) {
	hh = pStringTimestamp.substring(11, 13);
	mm = pStringTimestamp.substring(14, 16);

	return (hh + ':' + mm);
}

function getNumMesesNoPeriodo(pIDCampoDataInicial, pIDCampoDataFinal, pValidarDatas, pSemMensagem){
	var pArray = [pIDCampoDataInicial, pIDCampoDataFinal, pValidarDatas, pSemMensagem];
	return getNumMesesNoPeriodoArray(pArray);
}

function getNumMesesNoPeriodoArray(pArray){
	var pIDCampoDataInicial = pArray[0];
	var pIDCampoDataFinal= pArray[1];
	var pValidarDatas= pArray[2];
	var pSemMensagem= pArray[3];

	var campoDataInicial = document.getElementById(pIDCampoDataInicial);
	var campoDataFinal = document.getElementById(pIDCampoDataFinal);
	
	var dataInicial = campoDataInicial.value;
	var dataFinal = campoDataFinal.value;
	
	var numMeses = 1;	
	if(pValidarDatas){
		//funcao datahora.js
		if(!isPeriodoValido(campoDataInicial, campoDataFinal, true, false, true, pSemMensagem, true)){
			return null;
		}		
	}
	//funcao datahora.js
	if(isPeriodoValido(campoDataInicial, campoDataFinal, false, false, false, true, false)) {
		//alert("Data.Ini: " + dataInicial + "|Data.Fim: " + dataFinal);
		//ambas as funcoes abaixo estao em bibli*.datahora.js
		var numDias = getQtDias(dataInicial, dataFinal);
		numMeses = getQtMesesAuxiliar(dataInicial, dataFinal, pSemMensagem);						
		//alert("numDias: " + numDias + "|Num.Meses: " + numMeses);
	}	
	
	//alert("numeses" + numMeses);
	if(isNaN(numMeses)){
		numMeses = 0
	}			
	numMesesAoFinal = arredondarValorMoedaParaBaixo(Math.abs(numMeses), 0);
	
	//pelo menos 1 mes deve ser considerado
	if(numMesesAoFinal == 0){
		numMesesAoFinal = 1;
	}
	
	return numMesesAoFinal;
}

function setaCampoDataAvancandoDias(pCampo, pDataReferencia, pQtDias){
	if(pDataReferencia != null && pDataReferencia != ""){
		var date = avancarDataComQtDias(pDataReferencia, pQtDias);
		pCampo.value = date.toLocaleDateString();		
	}
}

function getQtdMesesInputDate(dt1, dt2){
	var data1 = new Date(dt1); 
	var data2 = new Date(new Date(dt2));
	var total = (data2.getFullYear() - data1.getFullYear())*12 + (data2.getMonth() - data1.getMonth());
	return total;
}

function getQtdAnosInputDate(dt1, dt2){
	var data1 = new Date(dt1); 
	var data2 = new Date(new Date(dt2));
	var total = data2.getFullYear() - data1.getFullYear();
	return total;
}

function getDataHTML(pDataSQL){
	var retorno = null;
	if(isAtributoValido(pDataSQL)){
		//alert(new Date(pDataInicial).toLocaleDateString('pt-BR'));
		pDataSQL = pDataSQL.toLocaleString('pt-BR');
		var ano = pDataSQL.substr(0,4);
		retorno = pDataSQL.substr(8,2) + "/" + pDataSQL.substr(5,2) + "/" + ano;	
		if(ano.indexOf("/") != -1){
			//ja eh html
			retorno = pDataSQL;
		}		
	}
	return retorno;
	//2020/02/20	
}

function getDataSQL(pDataHTML){
	var retorno = null;
	if(isAtributoValido(pDataHTML)){
		if(pDataHTML instanceof Date){
			pDataHTML = pDataHTML.toLocaleDateString();
		}
		var ano = pDataHTML.substr(6,4);
		retorno = ano + "-" + pDataHTML.substr(3,2) + "-" + pDataHTML.substr(0,2);
		if(ano.indexOf("/") != -1){
			//ja eh html
			retorno = pDataHTML;
		}	
	}
	return retorno;	
	//01/01/2020	
}

/**
 * SUGESTAO ver se consegue usar a biblioteca https://momentjs.com/ 
 * MOMENTS.JS
 * @param pdataHTML
 * @param pcampo
 * @returns
 */
function setDataHTMLCalendario(pdataHTML, pcampo){	
	var datasql = getDataSQL(pdataHTML);
	pcampo.value = datasql;
}

function getDataHTMLCalendario(pcampo){
	return getDataHTML(pcampo.value);
}

function isTpContagemPrazoDia(pTpPrazo){
	return pTpPrazo == "D"; 
}

function isTpContagemPrazoMes(pTpPrazo){
	return pTpPrazo == "M"; 
}

function isTpContagemPrazoAno(pTpPrazo){
	return pTpPrazo == "A"; 
}

function formataCampoPeriodoDatasPorPrazo(pCampoChamada, pNmCampoDtInicio, pNmCampoDtFim, pNmCampoVlPrazo, pNmCampoRadioPrazo, pNmCampoDtInicioVigenciaOpcional=null, pNmCampoDtFimVigenciaOpcional=null){
	var naoCalcular = false;	 
	if(pCampoChamada == null){
		//quer dizer que nao houve chamada em execucao, apenas no onload da pagina	
		naoCalcular = true;	
		pCampoChamada = getElementByIdValido(pNmCampoRadioPrazo);
	}
	
	var campoDataVigenciaInicial = getElementByIdValido(pNmCampoDtInicioVigenciaOpcional);
	var campoDataIni = getElementByIdValido(pNmCampoDtInicio);
	var campoDataFim = getElementByIdValido(pNmCampoDtFim);
	//var campoRadioPrazo = getElementByIdValido(pNmCampoRadioPrazo);
	var campoVlPrazo = getElementByIdValido(pNmCampoVlPrazo);	
	
	if(!isAtributoValido(campoDataIni.value) && campoDataVigenciaInicial != null){
		campoDataIni.value = getDataSQL(campoDataVigenciaInicial.value);
	}

	var pDataInicial = campoDataIni.value;
	var pDataFinal = campoDataFim.value;
	
	var pVlPrazo = campoVlPrazo.value;
	var pTpPrazo = retornarValorRadioButtonSelecionado(pNmCampoRadioPrazo);
	//alert(pTpPrazo);
	
	if (!isRadioButtonConsultaSelecionado(pNmCampoRadioPrazo, true)){
    	exibirMensagem("Inicialmente, informe o tipo do prazo relacionado (se em dias,meses ou anos)!");
    	//pCampoChamada.value = "";
        return;
	}

	//alert(pVlPrazo + " " + pDataInicial);
	if(!isAtributoValido(pVlPrazo) && !isAtributoValido(pDataInicial)){
		return;
	}
	
	var isDia = isTpContagemPrazoDia(pTpPrazo); 
	var isMes = isTpContagemPrazoMes(pTpPrazo);
	var isAno = isTpContagemPrazoAno(pTpPrazo);	
	
	//var isCalcularData = pCampoChamada.name == pNmCampoVlPrazo || isAtributoValido(pVlPrazo); 
	var prazoValor = parseFloat(pVlPrazo);
	
	var isAlteracaoPrazo = pCampoChamada.id == campoVlPrazo.id;  
	var isAlteracaoTpPrazo = pCampoChamada.name == pNmCampoRadioPrazo;
	var isCalcularData = !naoCalcular && isAtributoValido(pVlPrazo) && prazoValor > 0;
	var periodoAlterado = false;
	if(isCalcularData){
		var dtbasetemp = pDataFinal;
		pDataInicial = getDataHTML(pDataInicial);
		pDataFinal = getDataHTML(pDataFinal);		 
		//ALTERAR A DATA FINAL
		if(isAtributoValido(pDataInicial)){
			if(isDia){
				pDataFinal = avancarDataComQtDias(pDataInicial, pVlPrazo);				
				//alert(pDataFinal);				
			}else if(isMes){
				pDataFinal = avancarDataComQtMeses(pDataInicial, pVlPrazo); 
				pDataFinal = avancarDataComQtDias(pDataFinal, -1);
			}else{
				pDataFinal = avancarDataComQtAnos(pDataInicial, pVlPrazo);
				pDataFinal = avancarDataComQtDias(pDataFinal, -1);
			}	
			//setDataHTMLCalendario(pDataFinal, campoDataFim)
			//alert(pDataFinal);						  			
			campoDataFim.value = getDataSQL(pDataFinal);
			periodoAlterado = campoDataFim.value != dtbasetemp;
			
			//alert(campoDataFim.value + " " + dtbasetemp);
		}
	}else{			
		//ALTERA O CAMPO PRAZO
		if(isAtributoValido(pDataFinal)){
			if(isDia){
				getDiferencaDias(pNmCampoDtInicio, pNmCampoDtFim, pNmCampoVlPrazo);
			}else if(isMes){
				campoVlPrazo.value = getQtdMesesInputDate(pDataInicial, pDataFinal);				
				//avancarDataComQtAnos(pDataReferencia, pQtAnos)
			}else{
				campoVlPrazo.value = getQtdAnosInputDate(pDataInicial, pDataFinal);				
			}			
			campoVlPrazo.value=completarNumeroComZerosEsquerda(campoVlPrazo.value, 3);			
		}		
	}	
			
	if(isAtributoValido(pNmCampoDtFimVigenciaOpcional) && periodoAlterado){
		var pCampoDtFimVigencia  = getElementByIdValido(pNmCampoDtFimVigenciaOpcional);
		if(pCampoDtFimVigencia != null){
			var confirmar = confirm("Alterando vigência: deseja atualizar a data final de vigência? (*O novo período indicado deve ser confirmado!)");
			if(confirmar){
				pCampoDtFimVigencia.value = getDataHTML(campoDataFim.value);
			}
		}
		//exibirMensagem("Alterando vigência: necessário confirmar se o novo período informado está correto!");	
	}
	
}// 1. Função que aplica a máscara dinamicamente enquanto o usuário digita
function mascaraDataHora(input) {
    let v = input.value;

    // Remove tudo o que não for dígito
    v = v.replace(/\D/g, "");

    // Aplica a máscara passo a passo dependendo do tamanho do texto
    if (v.length > 2) v = v.substring(0, 2) + "/" + v.substring(2);
    if (v.length > 5) v = v.substring(0, 5) + "/" + v.substring(5);
    if (v.length > 10) v = v.substring(0, 10) + " " + v.substring(10);
    if (v.length > 13) v = v.substring(0, 13) + ":" + v.substring(13);

    // Limita o tamanho máximo para DD/MM/AAAA HH:MM (16 caracteres)
    input.value = v.substring(0, 16);
}

// 2. Função lógica de validação real da data e hora
function validarDataHoraBR(valor) {
    const regex = /^(\d{2})\/(\d{2})\/(\d{4}) (\d{2}):(\d{2})$/;
    const match = valor.match(regex);
    if (!match) return false;

    const dia = parseInt(match[1], 10);
    const mes = parseInt(match[2], 10) - 1; 
    const ano = parseInt(match[3], 10);
    const hora = parseInt(match[4], 10);
    const minuto = parseInt(match[5], 10);

    const dataObjeto = new Date(ano, mes, dia, hora, minuto);

    return (
        dataObjeto.getFullYear() === ano &&
        dataObjeto.getMonth() === mes &&
        dataObjeto.getDate() === dia &&
        dataObjeto.getHours() === hora &&
        dataObjeto.getMinutes() === minuto
    );
}

// 3. Função que avisa o usuário se o valor final está correto ou não
function verificarCampo(input) {
    // Se o campo estiver vazio, não mostra erro
    if (input.value === "") {        
        return;
    }
    // Valida o texto final digitado
    if (!validarDataHoraBR(input.value)) {
		//tenta resolver
        input.value = input.value + " 23:59";
    }
	
	if (!validarDataHoraBR(input.value)) {
	    exibirMensagem("Formato data hora inválido!");
	    input.focus();
	} 
 
}

function converterDataHTMLtoSQL(dataTexto, pSeparador='/', plevantarExcecao=true) {
	if(!isAtributoValido(dataTexto)){
		return "";
	}
    // 1. Valida o formato inicial por Regex (dd/mm/aaaa)
    const regexFormato = /^\d{2}\/\d{2}\/\d{4}$/;
    if (!regexFormato.test(dataTexto)) {
		if(plevantarExcecao){
        	throw new Error("Formato inválido. Use o padrão dd/mm/aaaa.");
		}
    }

    // 2. Separa e converte os componentes para números
    const [dia, mes, ano] = dataTexto.split('/').map(Number);

    // 3. Cria um objeto Date para validação lógica
    // O JavaScript conta os meses de 0 (janeiro) a 11 (dezembro)
    const dataObjeto = new Date(ano, mes - 1, dia);

    // 4. Verifica se o JavaScript distorceu a data (ex: 31/04 virar 01/05)
    const dataValida = dataObjeto.getFullYear() === ano &&
                       (dataObjeto.getMonth() + 1) === mes &&
                       dataObjeto.getDate() === dia;

    if (!dataValida) {
		const $msg = "Data '"+dataTexto+"' inválida.";
		if(plevantarExcecao){
			throw new Error(msg);	
		}else{
			exibirMensagem(msg);
			return "";
		}
    }
	
    // 5. Retorna o texto formatado em aaaa/mm/dd se passar nos testes
	const retorno = dataTexto.split('/').reverse().join(pSeparador); 
    return retorno;
}

