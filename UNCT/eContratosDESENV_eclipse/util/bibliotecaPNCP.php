<?php
include_once (caminho_util . "bibliotecaFuncoesPrincipal.php");
include_once (caminho_util . "dominioTabelas.php");

class acessoPNCP {
    static $ID_SISTEMA = 2276;
    static $ID_SISTEMA_PROFISCO = 2569;
    static $FLAG_PRINT_LOG = false;
    
	//static $CD_BLOCO_ASSINATURA_APOST = 1164280;
    static $FLAG_EXECUTAR = true;
    static $CNPJ_SEFAZ_TESOURO = "10572014000133";
    static $CNPJ_SEFAZ_PROFISCO = "10572014001024";
    
    static $CD_UNIDADE_DILC = "2202";
    
	static $LOGIN = "c100a62f-bde6-49e5-ba67-6a3bbf99f8c6";
	static $LOGIN_PROFISCO = "83430885-46b1-443b-8fba-76284d7d5034";
	static $SENHA = "owS1CEKhv8uSSY8o";
	static $SENHA_PROFISCO = "EoDrURtgRHKEEf8A";
	
	static $NOME = "SECRETARIA DA FAZENDA DO ESTADO DE PERNAMBUCO";
	static $EMAIL = "daniel.ribeiro@sefaz.pe.gov.br";	
	
	static $BASE_URL_TREINA = "https://treina.pncp.gov.br";	
	
	static $BASE_URL_PRODUCAO = "https://pncp.gov.br";
	static $CAMINHO_URL_API = "/api/pncp";
	
	//ENDPOINTS DE ACESSO URL
	static $CD_ENDPOINT_INCLUIR_CONTRATO = 1;
	static $CD_ENDPOINT_INCLUIR_TERMO = 2;	
	static $CD_ENDPOINT_RETIFICAR_CONTRATO = 3;
	static $CD_ENDPOINT_RETIFICAR_TERMO = 4;
	
	//METODOS DE ACESSO
	static $CD_METODO_POST = 1;
	static $CD_METODO_PUT = 2;
	static $CD_METODO_DELETE = 3;
	static $CD_METODO_GET = 4;	
	
	/**
	 * 
	 * @param string $cnpj
	 * @param array $parray
	 * @return string[]
	 */
	static function getColecaoEndPoint($cnpj, $parray=null){
	    if(!isColecaoVazia($parray)){
    	    $anoContrato = $parray[1];
    	    $sequencialContrato = $parray[2];
    	    $sqtermo = $parray[3];
	    }	    
	    return array(
	            static::$CD_ENDPOINT_INCLUIR_CONTRATO => "/v1/orgaos/$cnpj/contratos",
	            static::$CD_ENDPOINT_RETIFICAR_CONTRATO => array("/v1/orgaos/$cnpj/contratos/$anoContrato/$sequencialContrato", static::$CD_METODO_PUT),
	            static::$CD_ENDPOINT_INCLUIR_TERMO => "/v1/orgaos/$cnpj/contratos/$anoContrato/$sequencialContrato/termos",
	            static::$CD_ENDPOINT_RETIFICAR_TERMO => array("/v1/orgaos/$cnpj/contratos/$anoContrato/$sequencialContrato/termos/$sqtermo", static::$CD_METODO_PUT),
	    );
	}
		
	/**
	 * 
	 * @param string $cdendpoint
	 * @param array $parray parametros alternativos
	 * @return string[]
	 */
	static function getArrayUrlEndPoint($cnpj, $parray){
	    $cdendpoint = $parray[0];
	    
	    //A VALIDACAO EXISTE AQUI PORQUE SE NAO VALIDAR VAI RETORNAR O ENDPOINT DE INCLUIR TERMO...ERRADO PORTANTO
	    //isto porque eles tem radical iguais
	    if($cdendpoint == static::$CD_ENDPOINT_RETIFICAR_TERMO){
	        $sqtermo = $parray[3];
	        if(!isAtributoValido($sqtermo)){
	            throw new excecaoAtributoObrigatorio("Sequencial do termo é obrigatório!");
	        }
	    }	    
	    
	    //NAO PRECISA VALIDAR AQUI! a validacao dos dados informados ocorre em metodo especifico
	    $colecao = static::getColecaoEndPoint($cnpj, $parray);	    	    
	    
	    $retorno= $colecao[$cdendpoint];
	    
	    if(acessoPNCP::$FLAG_PRINT_LOG){
	        $print = $retorno;
	        if(is_array($print)){
	            $print = getColecaoComoStringFormatada($print);
	        }
	        varDumpAdmin("ENDPOINT: " . $print);
	    }
	    
	    return $retorno;
	}
	
	
	static function getArrayUserESenha(){
	    return array("login"=> static::$LOGIN, "senha"=> static::$SENHA, "metodo"=> static::$CD_METODO_POST);
	}
	
	static function getCNPJPorFonte($fonte) {
	    $array = static::getColecaoCNPJPorTipoContrato();
	    return  $array[$fonte];
	}
	
	private static function getColecaoDadosAcessoCNPJ() {
	    //array = id_usu , login , senha
	    return array (
	        static::$CNPJ_SEFAZ_PROFISCO => array(STATIC::$ID_SISTEMA_PROFISCO, STATIC::$LOGIN_PROFISCO, STATIC::$SENHA_PROFISCO),
	        static::$CNPJ_SEFAZ_TESOURO => array(STATIC::$ID_SISTEMA, STATIC::$LOGIN, STATIC::$SENHA),
	    );
	}
	
	static function isCNPJ_PNCPValido($cnpj) {
	    return in_array($cnpj, static::getColecaoCNPJAutorizado());
	}
	
	static function getColecaoCNPJAutorizado() {
	    return array_keys(static::getColecaoDadosAcessoCNPJ());
	}
	
	private static function getColecaoCNPJPorTipoContrato() {
	    return array (
	        dominioTipoFonteRecurso::$CD_PROFISCO => static::$CNPJ_SEFAZ_PROFISCO,
	        dominioTipoFonteRecurso::$CD_TESOURO => static::$CNPJ_SEFAZ_TESOURO,
	    );
	}
	
	static function isServidorPNCPProducao(){
	    return !dominioTabelas::$IS_SERVIDOR_PNCP_TREIN;
	}
	
	static function getLinkServidorPNCP(){
	    $baseurl = acessoPNCP::$BASE_URL_TREINA;
	    $isPRODUCAO = !dominioTabelas::$IS_SERVIDOR_PNCP_TREIN;
	    if($isPRODUCAO){
	        $baseurl = acessoPNCP::$BASE_URL_PRODUCAO;
	    }    
	    return $baseurl;
	}
	static function getServidorAPI($arrayparam, $url=null){
	    $islogin = $arrayparam[0];	    
	    $cnpj = $arrayparam[1];
	    //$cnpj = acessoPNCP::$CNPJ_SEFAZ_TESOURO;
	    
	    //static $BASE_URL_TREINA = "https://treina.pncp.gov.br/api/pncp";
	    $baseurl = acessoPNCP::$BASE_URL_TREINA;
	    $isPRODUCAO = !dominioTabelas::$IS_SERVIDOR_PNCP_TREIN;
	    if($isPRODUCAO){
	        $baseurl = acessoPNCP::$BASE_URL_PRODUCAO;
	    }
	    $SERVER = $baseurl . acessoPNCP::$CAMINHO_URL_API;
	    
		if($islogin){
			$url = "/v1/usuarios/login";
		}else if(!isAtributoValido($url)){
		    //vai pra contratos
		    $url = "/v1/orgaos/$cnpj/contratos";
		    throw new excecaoGenerica("ERRO MONITORADO - ver a possibilidadea de remover essa linha!");
		}
		
		$url = $SERVER . $url;
		
		if($isPRODUCAO){
			if(!dominioTabelas::$IS_VALIDACAO_CERTIFICADO_PNCP_ATIVO){
				throw new excecaoGenerica("ATIVE O CONTROLE DE CERTIFICADO PARA PODER LOGAR EM PRODUCAO!");
			}
			//$url = "https://treina.pncp.gov.br/v1/orgaos/$cnpj/contratos";
		}
		//varDumpAdmin($url);
		return $url;
	}	
	
	static function normalizaDadosAlternativos($vocontratoinfo, $arrayDadosAlternativosTeste){
	    //$vocontratoinfo = new voContratoInfo();
	    if($arrayDadosAlternativosTeste != null){
	        $vocontratoinfo->anoPlContratacaoPNCP = $arrayDadosAlternativosTeste[1];
	        $vocontratoinfo->cdPlContratacaoPNCP = $arrayDadosAlternativosTeste[2];
	        $vocontratoinfo->cdContratoPNCP = $arrayDadosAlternativosTeste[3];
	        $vocontratoinfo->obscomplementar = $arrayDadosAlternativosTeste[4];
	        
	        if(acessoPNCP::isServidorPNCPProducao()){
	            throw new excecaoErroPublicacaoPNCP("OPERAÇÃO NÃO PERMITIDA PARA O SERVIDOR PRODUÇÃO!");
	        }
	    }	    
	}
	
	/**
	 * manual PNCP 6.6.1. Inserir Termo de Contrato
	 * @param array $registro
	 * @param string $cnpj
	 * @param array $arrayDadosAlternativosTeste
	 * @return array
	 */
	static function montarArrayJsonContrato($registro, $cnpj, $cdendpoint, $arrayDadosAlternativosTeste = null){
	    if(!isAtributoValido($cdendpoint)){
	        throw new excecaoAtributoObrigatorio("Indicação do EndPoint obrigatória!");
	    }
	    
	    $vocontrato = new vocontrato();
		$vocontrato->getDadosBanco($registro);		
		
		$vocontratoinfo = new voContratoInfo();
		$vocontratoinfo->getDadosBanco($registro);	
		
		acessoPNCP::normalizaDadosAlternativos($vocontratoinfo, $arrayDadosAlternativosTeste);
				
		$retorno["cnpj"]= $cnpj;
		
		//PNCP considera aditivo : ADITIVO, TERMO DE RESCISAO OU APOSTILAMENTO
		$isAditivoPNCP = isAditivoPNCP($vocontrato);	
		$inCaracteristicas = $vocontrato->inCaracteristicas;
		$isacrecimoOUsupress = existePeloMenosUmItemNoArrayOuString(array_keys(dominioCaracteristicasContrato::getColecaoAlteraQuantidade()), $inCaracteristicas);		
		$isModVigencia = existePeloMenosUmItemNoArrayOuString(array_keys(dominioCaracteristicasContrato::getColecaoAlteraVigencia()), $inCaracteristicas);
		$isAlteraVlUnitario = existePeloMenosUmItemNoArrayOuString(array_keys(dominioCaracteristicasContrato::getColecaoAlteraVLUnitario()), $inCaracteristicas);
				
		$objeto = $vocontrato->objeto;
		$anoContrato = intval($vocontrato->anoContrato);		
		$sequencialContrato = intval($vocontratoinfo->cdContratoPNCP);
		
		//indica o endpoint que deve ser chamado		
		$arrayendpoint = array($cdendpoint);		
		//$url = "/v1/orgaos/$cnpj/contratos";		
		if($isAditivoPNCP){		    
		    $dtconsultatermoanterior = somarOuSubtrairDias($vocontrato->dtVigenciaInicial, 1, "-");
		    $colecao = getContratoVigentePorData($vocontrato, $dtconsultatermoanterior);
		    $vocontratotermoanterior = new vocontrato();
		    $vocontratotermoanterior->getDadosBanco($colecao[0]);
		    $qualificacaoFornecedor = intval($vocontratotermoanterior->cdPessoaContratada) != intval($vocontrato->cdPessoaContratada);		    		    

		    $arrayendpoint = array($cdendpoint);
		    //$url = static::getUrlEndPoint($cnpj, acessoPNCP::$CD_ENDPOINT_INCLUIR_TERMO, array($anoContrato, $sequencialContrato));
		    //$url = "/v1/orgaos/$cnpj/contratos/$anoContrato/$sequencialContrato/termos";
		    		    		    
		    $retorno["tipoTermoContratoId"]= dominioPNCPTpTermoContrato::getTipoTermoPNCP($vocontrato); //Código da tabela de domínio Tipo de termo de contrato 
		    $retorno["numeroTermoContrato"]= complementarZerosAEsquerda($vocontrato->sqEspecie);
		    $retorno["objetoTermoContrato"]= $objeto;
		    $retorno["qualificacaoAcrescimoSupressao"]= $isacrecimoOUsupress;
		    $retorno["qualificacaoVigencia"]= $isModVigencia;
		    $retorno["qualificacaoFornecedor"]= $qualificacaoFornecedor; //Identifica se o termo aditivo terá alteração do fornecedor
		    $retorno["qualificacaoReajuste"]= $isAlteraVlUnitario;
		    $retorno["qualificacaoInformativo"]= true; //Identifica se o termo aditivo tem alguma observação ???? QUALQUER TERMOADITIVO TEM OBS ORA!!
		    
		    /*$array = (
		        "tipoTermoContratoId":  Código da tabela de domínio Tipo de termo de contrato
		        "numeroTermoContrato": "1" sqespecie
		        "objetoTermoContrato": "Termo de contrato para exemplificar uso da API.",
		        "qualificacaoAcrescimoSupressao": false, Identifica se o termo aditivo terá acréscimo ou supressão.
		        "qualificacaoVigencia": false, Identifica se o termo aditivo terá alteração na vigência e número de parcelas
		        "qualificacaoFornecedor": false, Identifica se o termo aditivo terá alteração do fornecedor
		        "qualificacaoReajuste": false, Identifica se o termo aditivo altera valor unitário do item do contrato.
		        "qualificacaoInformativo": true, Identifica se o termo aditivo tem alguma observação.
		        "informativoObservacao": NAO OBRIGATORIO "Registro exemplificativo.",
		        "fundamentoLegal": NAO OBRIGATORIO ,
		        "valorAcrescido": 0, NAO OBRIGATORIO 
		        "numeroParcelas": 0, NAO OBRIGATORIO 
		        "valorParcela": 0, NAO OBRIGATORIO 
		        "valorGlobal": 0, NAO OBRIGATORIO 
		        "prazoAditadoDias": 0, NAO OBRIGATORIO 
		        "dataVigenciaInicio": "2021-07-23", NAO OBRIGATORIO 
		        "dataVigenciaFim": "2021-07-24" NAO OBRIGATORIO 
		    )*/
		    
		}else{
            $retorno["objetoContrato"]= $objeto;
            $retorno["numeroContratoEmpenho"]= getCodigoContratoPNCP($vocontrato);
		}
		
		$contratacaoPLPNCP = $vocontratoinfo->plContratacaoPNCP;
		$arraydados = getArrayDadosPorNumeroPNCP($contratacaoPLPNCP, false);
		$cnpjcompra = $arraydados[0];
		$anocompra = intval($vocontratoinfo->anoPlContratacaoPNCP);
		$sqcompra = intval($vocontratoinfo->cdPlContratacaoPNCP);

		//para o caso de haver cnpj alternativo informado
		if($arrayDadosAlternativosTeste != null){
		    $cnpjcompra = $arrayDadosAlternativosTeste[0];
		}		
		
		$retorno["cnpjCompra"]= $cnpjcompra;		
		$retorno["anoCompra"]= $anocompra;
		$retorno["sequencialCompra"]= $sqcompra;
		
		$retorno["tipoContratoId"]= intval(dominioPNCPTpContrato::$CD_CONTRATO);
		$retorno["anoContrato"]= $anoContrato;
		$retorno["processo"]= $vocontratoinfo->procLicitatorio;		
		$retorno["categoriaProcessoId"]= intval($vocontratoinfo->cdClassificacao);
		$retorno["receita"]= false;
		$retorno["codigoUnidade"]= acessoPNCP::$CD_UNIDADE_DILC;
		
		$doc = $registro[vopessoa::$nmAtrDoc];
		$nomepessoa = $registro[vopessoa::$nmAtrNome];
		$tpdoc = documentoPessoa::getTpDocSemMascara($doc);
		$tppessoa = dominioTpDOCPessoa::getTpPessoa($tpdoc);
		
		$retorno["niFornecedor"]= $doc;
		$retorno["tipoPessoaFornecedor"]= $tppessoa;//"PJ";
		$retorno["nomeRazaoSocialFornecedor"]= $nomepessoa;		
		/*$retorno["niFornecedorSubContratado"]= "";
		$retorno["tipoPessoaFornecedorSubContratado"]= "";		
		$retorno["nomeRazaoSocialFornecedorSubContratado"]= "";*/
		
		$msgcomplem = "Upload realizado pelo Econti: " . str_replace("/", "-", getDataHoraAtual());
		$msgcomplem = str_replace("\\", "-", $msgcomplem);
				
		$retorno["informacaoComplementar"]= $msgcomplem;
		$retorno["valorInicial"]= $vocontrato->vlGlobalSQL;
		$retorno["numeroParcelas"]= getNumParcelasContrato($vocontrato);//2;
		$retorno["valorParcela"]= $vocontrato->vlMensalSQL;//5000.0000;
		$retorno["valorGlobal"]= $vocontrato->vlGlobalSQL;//10000.0000;
		$retorno["dataAssinatura"]= $vocontrato->dtAssinaturaSQL;//"2024-07-28";
		$retorno["dataVigenciaInicio"]= $vocontrato->dtVigenciaInicialSQL;//"2024-07-28";
		$retorno["datavigenciaFim"]= $vocontrato->dtVigenciaFinalSQL;//"2024-07-29";
		$retorno["dataVigenciaFim"]= $retorno["datavigenciaFim"];
		 //getStringComoDataDMYParaYMD($vocontrato->dtVigenciaFinal);//"2024-07-29";
		//$retorno["identificadorCipi"]= "";
		//$retorno["urlCipi"]= "";		
		//$retorno["urlCipi"]= "";
		
		//indica o endpoint a utilizar
		$url = $array = static::getArrayUrlEndPoint($cnpj, $arrayendpoint);
		if(is_array($url)){		    
		    $url = $array[0];		    
		    $metodo = $array[1];
		    $retorno["metodo"]= $metodo;
		}
		$retorno["url"]= $url;
		
		return $retorno;
	}
}

function getNumParcelasContrato($vocontrato){
    //$vocontrato = new vocontrato();
    $retorno = $vocontrato->numPrazo;
    //varDumpAdmin("numprazo : " . $retorno);
    if(!isAtributoValido($retorno)){
        /*$pdataini = $pArray[0];
        $pdatafim = $pArray[1];
        $isDataHML = getAtributoComoBooleano($pArray[2], true);
        $levantarExcecao = getAtributoComoBooleano($pArray[3]);
        $casasdecimais= $pArray[4];*/
        
        $retorno = getQtdMesesEntreDatasArray(array($vocontrato->dtVigenciaInicialSQL, $vocontrato->dtVigenciaFinalSQL, false, true, 0));
    }
    $retorno = intval($retorno);
    return $retorno;
}

function validarRegistroContratoPNCP($registro, $arrayDadosAlternativosTeste=null){
    $vocontratoinfo = new voContratoInfo();
    $vocontratoinfo->getDadosBanco($registro);
    
    $vocontrato = new vocontrato();
    $vocontrato->getDadosBanco($registro);
    
    acessoPNCP::normalizaDadosAlternativos($vocontratoinfo, $arrayDadosAlternativosTeste);
    
    if($vocontrato == null){
        $vocontrato = new vocontrato();
        $vocontrato->getDadosBanco($registro);
    }
    
    //varDumpAdmin($vocontrato);
    if(!isContratoValido($vocontrato)){
        throw new excecaoErroPublicacaoPNCP("Contrato inválido!");
    }
    
    if(isAtributoValido($vocontratoinfo->contratoPEIntegrado)){
        throw new excecaoErroPublicacaoPNCP("Contratos cadastrados no PEI não são publicados pelo sistema, para evitar duplicidade de publicações!");
    }
    
    if(!isAtributoValido($vocontrato->dtVigenciaInicialSQL)){
        throw new excecaoErroPublicacaoPNCP("Data vigência INICIAL obrigatória!");
    }
    
    if(!isAtributoValido($vocontrato->dtVigenciaFinalSQL)){
        throw new excecaoErroPublicacaoPNCP("Data vigência FINAL obrigatória!");
    }
    
    $anocompra = $vocontratoinfo->anoPlContratacaoPNCP;
    $sqcompra = $vocontratoinfo->cdPlContratacaoPNCP;
    if(!isAtributoValido($anocompra) || !isAtributoValido($sqcompra)){
        throw new excecaoErroPublicacaoPNCP("Dados contratação PL inválidos! (Ano: '$anocompra' X Sq: '$sqcompra')");
    }    
    $tpcontrato = $vocontrato->tipo;
    $fonte = dominioTipoFonteRecurso::getTpFontePorTpContrato($tpcontrato);
    if(!isAtributoValido($fonte)){
        throw new excecaoAtributoInvalido("Tipo da fonte não pode ser nulo");
    }
    
    $inCaracteristicas = $vocontrato->inCaracteristicas;
    if(!isAtributoValido($inCaracteristicas)){
        throw new excecaoAtributoObrigatorio("Campo características do termo é obrigatório!");
    }    
        
    $isAditivoPNCP = isAditivoPNCP($vocontrato);
    //VALIDACAO SO PRA ADITIVO
    if($isAditivoPNCP){
        if(!isAtributoValido($vocontratoinfo->cdContratoPNCP)){
            throw new excecaoAtributoObrigatorio("Número do contrato PNCP é obrigatório!");
        }        
    }
    
}

function getVOContratoPNCP($array){
    $registro = $array[1];
    $vocontrato = $array[2];
    
    if($vocontrato == null){
        $vocontrato = new vocontrato();
        $vocontrato->getDadosBanco($registro);
    }    
    return $vocontrato;
}

/**
 * requisicao para incluir contrato
 * @param array $array
 * @return string
 */
function manterContratoPNCP($endpoint, $array, $levantarExcecao=true){
    try{
        $token = $array[0];
        $registro = $array[1];
        $vocontrato = getVOContratoPNCP($array);        
        $arrayDadosAlternativosTeste = $array[3];
        
        $idcontrato = $vocontrato->getMensagemRetornoTelaSucesso();
        
        validarRegistroContratoPNCP($registro, $arrayDadosAlternativosTeste);
        
        $tpcontrato = $vocontrato->tipo;    
        $fonte = dominioTipoFonteRecurso::getTpFontePorTpContrato($tpcontrato);
    
        $cnpj = acessoPNCP::getCNPJPorFonte($fonte);    
        $arrayjson = acessoPNCP::montarArrayJsonContrato($registro, $cnpj, $endpoint, $arrayDadosAlternativosTeste); 
         
        $retorno = envioRequisicaoPNPC(array($token, $cnpj, $arrayjson), $levantarExcecao); 

    }catch (excecaoErroPublicacaoPNCP $ex){
        $ex->acrescentarMsgExcecao($idcontrato);
        throw $ex;
    }
        
    return $retorno;
}

function incluirContratoPNCP($array, $levantarExcecao=true){
    $vocontrato = getVOContratoPNCP($array);
    $endpoint = acessoPNCP::$CD_ENDPOINT_INCLUIR_CONTRATO;
    $isAditivoPNCP = isAditivoPNCP($vocontrato);
    if($isAditivoPNCP){
        $endpoint = acessoPNCP::$CD_ENDPOINT_INCLUIR_TERMO;
    }
    return manterContratoPNCP($endpoint, $array, $levantarExcecao);
}
function alterarContratoPNCP($array, $levantarExcecao=true){
    $vocontrato = getVOContratoPNCP($array);
    $endpoint = acessoPNCP::$CD_ENDPOINT_RETIFICAR_CONTRATO;
    $isAditivoPNCP = isAditivoPNCP($vocontrato);
    if($isAditivoPNCP){
        $endpoint = acessoPNCP::$CD_ENDPOINT_RETIFICAR_TERMO;
    }
    return manterContratoPNCP($endpoint, $array, $levantarExcecao);    
}

/**
 * funcao oficial para enviar requisicao pncp
 * @return string
 */
function envioRequisicaoPNPC($arrayparam, $levantarExcecao=true){
    $token = $arrayparam[0];
    $cnpj = $arrayparam[1];
    $arrayjson= $arrayparam[2];
    $urljson =  $arrayjson["url"];
    $url = acessoPNCP::getServidorAPI(array(false, $cnpj), $urljson);  
    /*$token = $array[0];    
    $arrayjson = $array[1];*/
    $retorno = enviarRequisicaoComToken($arrayjson, $token, $url);   
    
    $arraylog = tratarExcecaoPNCP($retorno, $levantarExcecao); 
    $booleano = $arraylog[0];
    $arraydados = $arraylog[1];
    $log = $arraydados[0];   
    //varDumpAdmin($retorno);
    // location: https://treina.pncp.gov.br/pncp-api/v1/orgaos/10572014000133/contratos/2024/2
    //$location = $retorno[location];   
    
    /*$msg = getStringAposConector($retorno, "message", 1);
    $msg = getStringAposConector($msg, "\":\"", 1);*/    
    return $arraylog;
}

/**
 * @deprecated
 * @param string $string
 * @return string|array
 */
function removerAcentosAlternativo($string){
    $map = array(
        'á' => 'a', 'à' => 'a', 'â' => 'a', 'ã' => 'a', 'ä' => 'a', 'å' => 'a',
        'é' => 'e', 'è' => 'e', 'ê' => 'e', 'ë' => 'e',
        'í' => 'i', 'ì' => 'i', 'î' => 'i', 'ï' => 'i',
        'ó' => 'o', 'ò' => 'o', 'ô' => 'o', 'õ' => 'o', 'ö' => 'o',
        'ú' => 'u', 'ù' => 'u', 'û' => 'u', 'ü' => 'u',
        'ç' => 'c', 'ñ' => 'n',
        'Á' => 'A', 'À' => 'A', 'Â' => 'A', 'Ã' => 'A', 'Ä' => 'A', 'Å' => 'A',
        'É' => 'E', 'È' => 'E', 'Ê' => 'E', 'Ë' => 'E',
        'Í' => 'I', 'Ì' => 'I', 'Î' => 'I', 'Ï' => 'I',
        'Ó' => 'O', 'Ò' => 'O', 'Ô' => 'O', 'Õ' => 'O', 'Ö' => 'O',
        'Ú' => 'U', 'Ù' => 'U', 'Û' => 'U', 'Ü' => 'U',
        'Ç' => 'C', 'Ñ' => 'N'
    );
    
    $string = str_replace(array_keys($map), array_values($map), $string);
    return $string;
}
function removerAcentos($string){
    // Remove caracteres especiais (acentos, cedilhas, etc.)
    //$string = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $string);
    $string = iconv('ISO-8859-1', 'ASCII//TRANSLIT//IGNORE', $string);    
    
    // Remove qualquer caractere que não seja letra, número ou espaço
    //$string = preg_replace('/[^a-zA-Z0-9\s]/', '', $string);
    
    return $string;
}

function getStringAposConector($palavra, $conector, $indiceRetorno){
	$array = explode($conector, $palavra);
	return $array[$indiceRetorno];
}

function getTokenAcesso() {
	$url = acessoPNCP::getServidorAPI(array(true));
	$retorno = enviarRequisicaoComToken(acessoPNCP::getArrayUserESenha(), "access_token", $url, true, true);	
			
	//varDumpAdmin("RETORNO SOLIC.TOKEN $retorno");
	$token = getStringAposConector($retorno, "Bearer ", 1);
	$token = getStringAposConector($token, "expires", 0);
	$token = trim($token);
		
	return $token; 
}

/**
 * CONFIGURA A REQUISICAO
 * @param array $arrayjson
 * @param string $token
 * @param string $url
 * @param boolean $trazerComoString
 * @param boolean $forcaoconexao
 * @return string|boolean
 */
function enviarRequisicaoComToken($arrayjson, $token, $url, $trazerComoString=true, $forcaoconexao=false) {
    $METODO_JSON = $arrayjson["metodo"];
    $isdelete = $METODO_JSON == acessoPNCP::$CD_METODO_DELETE;
    $isget= $METODO_JSON == acessoPNCP::$CD_METODO_GET;

		$payload = json_encode($arrayjson, JSON_UNESCAPED_UNICODE);
		//$payload = json_encode($arrayjson);
				
		if($payload === false){
			throw new excecaoGenerica("Erro montando JSON.");
		}			
		// Inicializa cURL
		$ch = curl_init($url);
		
		if(acessoPNCP::$FLAG_PRINT_LOG){
		    echo "<br>";
		    varDumpAdmin("TOKEN: $token");
		    echo "<br>";
		    varDumpAdmin(" URL: $url");
		    varDumpAdmin("JSON $payload");
		    curl_setopt($ch, CURLINFO_HEADER_OUT, true);
		}		
		
		// Configura a requisicao
		curl_setopt($ch, CURLOPT_HTTP_VERSION, CURL_HTTP_VERSION_1_1);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, $trazerComoString); // Retornar a resposta como string
		
		if($METODO_JSON == acessoPNCP::$CD_METODO_POST){
		    if(acessoPNCP::$FLAG_PRINT_LOG){
		        varDumpAdmin("EH METODO POST");
		    }
		  curl_setopt($ch, CURLOPT_POST, true); // Definir o metodo como POST
		}else if($METODO_JSON == acessoPNCP::$CD_METODO_PUT){
		    if(acessoPNCP::$FLAG_PRINT_LOG){
		        varDumpAdmin("EH METODO PUT");
		    }		    
		  //curl_setopt($ch, CURLOPT_PUT, true); // Definir o metodo como put
		  curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'PUT');
		}
		
		if(!$isget){
		    if($isdelete){
		        if(acessoPNCP::$FLAG_PRINT_LOG){
		            varDumpAdmin("EH METODO DELETE");
		        }		        
		        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'DELETE');
		    }
		    //POSTFIELDS SO VAI QUANDO NAO EH GET
		    curl_setopt($ch, CURLOPT_POSTFIELDS, $payload); // Adicionar o payload		    
		}else{
		    if(acessoPNCP::$FLAG_PRINT_LOG){
		        varDumpAdmin("EH METODO GET");
		    }
		    
		    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'GET');
		}		
		
		curl_setopt($ch, CURLOPT_HEADER, true);
		curl_setopt($ch, CURLOPT_HTTPHEADER, array(
				'Content-Type: application/json', // Definir o tipo de conteï¿½do
				'Content-Length: ' . strlen($payload), // Definir o comprimento do payload
				'Authorization: Bearer ' . $token // Adicionar o Bearer Token
		));		
	
		if(!dominioTabelas::$IS_VALIDACAO_CERTIFICADO_PNCP_ATIVO){
			//DESABILITAR CERTIFICADO
			curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
			curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
		}
	
		if($forcaoconexao || acessoPNCP::$FLAG_EXECUTAR){
		    // Executa a requisiï¿½ï¿½o e armazena a resposta
    		$response = curl_exec($ch);
    
    		if ($response === false) {
    			$error = curl_error($ch);
    			$errno = curl_errno($ch);
    			$log .= "Erro cURL: " . $error . " (Código: " . $errno . ")\n";
    		}else{
    		    $log .= "Conexão realizada!\n";
    		}
    		
    		if(acessoPNCP::$FLAG_PRINT_LOG){
    		    varDumpAdmin($log);
    		}
    	
    		// Fecha a sessï¿½o cURL
    		curl_close($ch);
		}
	
		// Retorna a resposta
		return $response;
	
		// Exemplo de uso
		/*$cnpj = "10000000000003";
		 $anoCompra = "2021";
		 $token = "seu_token_aqui"; // Substitua pelo seu Bearer Token
		 $resposta = enviarRequisicaoComToken($cnpj, anoCompra, $token);
		 echo $resposta;*/
	}

/*function iniciar(){
	
	// create a new cURL resource
	$ch = curl_init();
	
	// set URL and other appropriate options
	curl_setopt($ch, CURLOPT_URL, "http://www.example.com/");
	curl_setopt($ch, CURLOPT_HEADER, 0);
	
	// grab URL and pass it to the browser
	curl_exec($ch);
	
	// close cURL resource, and free up system resources
	curl_close($ch);	
}*/

/**
 * codigo contrato enviado ao PNCP
 * @param vocontrato $vocontrato
 * @return string
 */
function getCodigoContratoPNCP(vocontrato $vocontrato, $separador=".") {
    //$vocontrato = new vocontrato();
    $cd = $vocontrato->cdContrato;
    $tipo = $vocontrato->tipo;
    $complemento = dominioTipoContrato::getDescricao ( $tipo );    
    $cd = complementarZerosAEsquerda($cd);
    $retorno = $complemento.$separador.$cd;
    return $retorno;
}

function getCNPJPorNumeroContratoPNCP($contratoPNCP){
    $array = getArrayDadosPorNumeroPNCP($contratoPNCP);
    return $array[0];
}

/**
 * 
 * @param string $numeroPNCP
 * @throws excecaoAtributoObrigatorio
 * @return array com a sequencia: 
 * 0 - cnpj
 * 1 - categoria
 * 2 - numero
 * 3 - ano
 */
function getArrayDadosPorNumeroPNCP($numeroPNCP, $levantarExcecao=true){
    //Id contrato PNCP: 10572014000133-2-000001/2024
    $retorno = null;
    if(!isAtributoValido($numeroPNCP) && $levantarExcecao){
        throw new excecaoAtributoObrigatorio("Numero PNCP nao pode ser nulo.");
    }
    $array = explode("-", $numeroPNCP);
    
    //cnpj
    $retorno[] = $array[0];
    //categoria
    $retorno[] = $array[1];
    
    $resto = $array[2];
    $arraydados = explode("/", $resto);
    //numero
    $retorno[] = $arraydados[0];
    //ano
    $retorno[] = $arraydados[1];
    
    return $retorno;
}


function parseHttpResponse(string $rawResponse): array
{
    $parsedResponse = [
        'status_line' => '',
        'headers' => [],
        'body' => null,
        'json_decoded_body' => null,
        'error' => null
    ];
    
    // Divide a string em linhas
    $lines = explode("\n", $rawResponse);
    $headerLines = [];
    $bodyLines = [];
    $isBody = false;
    
    foreach ($lines as $line) {
        $line = trim($line); // Remove espaços em branco extras e quebras de linha
        
        if ($line === '') { // Linha vazia indica o fim dos cabeçalhos e início do corpo
            $isBody = true;
            continue;
        }
        
        if (!$isBody) {
            if (strpos($line, 'HTTP/') === 0) { // Primeira linha é a status line
                $parsedResponse['status_line'] = $line;
            } else {
                // Tenta parsear os cabeçalhos (Chave: Valor)
                $parts = explode(':', $line, 2);
                if (count($parts) === 2) {
                    $headerName = strtolower(trim($parts[0])); // Converte para minúsculas para consistência
                    $headerValue = trim($parts[1]);
                    // Se o cabeçalho já existe (ex: múltiplos Set-Cookie), armazena como array
                    if (isset($parsedResponse['headers'][$headerName])) {
                        if (!is_array($parsedResponse['headers'][$headerName])) {
                            $parsedResponse['headers'][$headerName] = [$parsedResponse['headers'][$headerName]];
                        }
                        $parsedResponse['headers'][$headerName][] = $headerValue;
                    } else {
                        $parsedResponse['headers'][$headerName] = $headerValue;
                    }
                } else {
                    // Linhas de cabeçalho mal formatadas ou de continuação podem cair aqui
                    $headerLines[] = $line;
                }
            }
        } else {
            $bodyLines[] = $line;
        }
    }
    
    // O corpo pode ser "chunked" ou simplesmente ser o JSON
    // Apenas junte as linhas do corpo se houver alguma
    if (!empty($bodyLines)) {
        $parsedResponse['body'] = implode('', $bodyLines); // Junta as linhas para formar o corpo
        
        // Tenta decodificar o corpo JSON
        if (isset($parsedResponse['headers']['content-type']) && strpos($parsedResponse['headers']['content-type'], 'application/json') !== false) {
            $json = json_decode($parsedResponse['body'], true); // true para array associativo
            if (json_last_error() === JSON_ERROR_NONE) {
                $parsedResponse['json_decoded_body'] = $json;
            } else {
                $parsedResponse['error'] = 'Erro ao decodificar JSON: ' . json_last_error_msg();
            }
        }
    }
    
    return $parsedResponse;
}


function getArrayRetornoHTTPResponse($parsedResponse){
    $retorno = false;
    $log = "";
    $conector = "";
    // 1. Extrair o código de status da linha de status    
    $statusCode = 0;
    if($parsedResponse != null){
        if (!empty($parsedResponse['status_line']) && preg_match('/HTTP\/\d\.\d\s+(\d+)/', $parsedResponse['status_line'], $matches)) {
            $statusCode = (int)$matches[1];
        }
        
        // 2. Verificar o sucesso HTTP e a decodificação JSON
        if ($statusCode >= 200 && $statusCode < 300) { // Códigos 2xx indicam sucesso
            $log .= $conector . "<h2>Requisição HTTP bem-sucedida! (Status: {$statusCode})</h2>";
            $conector = "<br>";
            
            if ($parsedResponse['error'] === null) {
                $log .= $conector . "Corpo JSON decodificado com sucesso!<br>";
                $log .= $conector . "Linha de Status: " . $parsedResponse['status_line'] . "<br>";
                //print_r($parsedResponse['json_decoded_body']);
                $retorno = true;
            } else {
                $log .= $conector ."AVISO: Requisição HTTP bem-sucedida, mas houve um erro na decodificação JSON:<br>";
            }
        } else {
            $log .= $conector ."<h2>Erro na Requisição HTTP! (Status: {$statusCode})</h2>";        
        }
    }
    
    if(!acessoPNCP::$FLAG_PRINT_LOG){
        $log = "";
    }    
    return array($retorno,$statusCode,$log);
}

/**
 * 
 * @param string $responsePNCP
 * @param boolean $levantarExcecao
 * @return array(boolean, arraydados) => arraydados retorna os dados relevantes para serem tratados com o retorno do request
 */
function tratarExcecaoPNCP($responsePNCP, $levantarExcecao=true){
    $log = "";
    $conector="";
    $executouSucesso = false;
    $array = array();
    
    // Processa o response
    $parsedData = parseHttpResponse($responsePNCP);
    if($parsedData != null){
        //array($retorno,$statusCode,$log);
        $array = getArrayRetornoHTTPResponse($parsedData);        
        $executouSucesso = $array[0];
        //status recuperado em caso de sucesso
        $status = $array[1];
        $log = $array[2];
        
        /*varDumpAdmin("executou $executouSucesso");
        varDumpAdmin("status $status");
        varDumpAdmin("LOG $log");*/
        
        $arrayJSON_BODY = $parsedData['json_decoded_body']; //ARRAY 5
        $arrayHeader = $parsedData['headers'];//ARRAY 15
        $status_line = $parsedData['status_line'];//string
        $body = $parsedData['body'];//string
        $error_parse = $parsedData['error'];//string que indica erro na leitura do retorno - difere de erro tratado: "de nao inclusao por ja existir registro, por ex"
        
        if(!isAtributoValido($status)){
            //aqui so havera informacao em caso de erro tratado
            //quando da erro tratado, o codigo do erro vem no campo abaixo
            $status = $arrayJSON_BODY['status'];
        }
        
        $erro = $arrayJSON_BODY['error'];
        $erros = $arrayJSON_BODY['erros'];
        
        if(isAtributoValido($erros)){
            $conectorErro = "<br>";
            if(is_array($erros)){
                foreach ($erros as $arrayJSON_BODY){
                    //varDumpAdmin($arrayJSON_BODY);
                    $nmatributo = $arrayJSON_BODY["nomeCampo"];
                    $messagetemp = $arrayJSON_BODY["mensagem"];
                    $erro .= $conectorErro . "[$nmatributo] => $messagetemp";
                }                
            }else{
                $erro .= $conectorErro . $erros;
            }            
        }
        
        $INT_status = intval($status);         
        $executouSucesso = !isAtributoValido($erro) && !excecaoErroPublicacaoPNCP::isErro($INT_status);
                
        if($executouSucesso){
            $logsucesso = $conector . "<h2>Operação realizada com sucesso!</h2>";
            $location = $arrayHeader['location'];            
            $conector="<br>";
            
            $logsucesso .= $conector . "LOCATION CONTRATO INSERIDO '$location'";
        }else{            
            // Exemplo de como acessar os dados:        
            $log.= $conector . "<h2>ERRO => dados do Corpo JSON:</h2>";
          $log .= "Status: $status<br>";
          $log .= "Erro: " . $erro . "<br>";
          $log .= "Mensagem: " . $arrayJSON_BODY['message']. "<br>";;
          $conector="<br>";          
        }        
        /*$log .="<h2>Status da Requisição:</h2>";
        $log .=$parsedData['status_line'] . "<br>";*/
    }else {
        $log .= $conector . "Nenhum corpo JSON válido.";
    }
    
    if(acessoPNCP::$FLAG_PRINT_LOG){
        echoo("PARSE");
        varDumpAdmin($parsedData);
        echoo("HEADER");
        varDumpAdmin($arrayHeader);
    }
    
    if(!$executouSucesso && $levantarExcecao){        
        $ex = new excecaoErroPublicacaoPNCP($log);
        $ex->messagePNCP = $arrayJSON_BODY['message'];
        $ex->statusPCNP = $status;
        $ex->erroPNCP = $arrayJSON_BODY['error'];
        $ex->retornoBooleanPNCP = $executouSucesso;        
        throw $ex;
    }    
    
    return array($executouSucesso, array($log . $logsucesso, $location));
}

function getLinkHTTPResponseContratoPNCP($cnpj, $anoContrato, $sqContrato){
    //EXEMPLO location: https://treina.pncp.gov.br/api/pncp/v1/orgaos/10000000000003/contratos/2021/1
    $urlbase = acessoPNCP::getServidorAPI(array(false, $cnpj));
    $retorno = $urlbase . "/$anoContrato/" . intval($sqContrato);
    return $retorno;
}

function getLinkContratoPNCP($cnpj, $anoContrato, $sqContrato){
    //EXEMPLO location: https://treina.pncp.gov.br/api/pncp/v1/orgaos/10000000000003/contratos/2021/1
    $urlbase = acessoPNCP::getLinkServidorPNCP();    
    //https://treina.pncp.gov.br/app/contratos/10572014000133/2024/14    
    $retorno = $urlbase . "/app/contratos/$cnpj/$anoContrato/" . intval($sqContrato);
    return $retorno;
}

function isAditivoPNCP($vocontrato){
    $isAditivoPNCP = $vocontrato->cdEspecie != dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_MATER;
    return $isAditivoPNCP;
}

function getContratoPNCPFormatado($cnpj, $cd, $ano, $tipo=2){
    //exemplo 10572014000133-2-000008/2024
    return $cnpj . "-" . "$tipo" . "-" . complementarZerosAEsquerda($cd,6) . "/" . $ano;
}

function isContratoPNCPFormatoValido($contratoPNCP, $levantarexcecao=true){
    $array = getArrayContratoPNCP($contratoPNCP);
    $cnpj = $array[0];
    $tipo = $array[1];
    $cd = $array[2];
    $ano = $array[3];
    
    $mgcomum = "ERRO CÓDIGO PNCP:";
    if(!isAtributoValido($cnpj) || acessoPNCP::isCNPJ_PNCPValido($cnpj)){
        if($levantarexcecao){
            throw new excecaoGenerica("$mgcomum CNPJ '$cnpj' inválido");
        }
        return false;
    }
    
    if(!isAtributoValido($tipo) || intval($tipo) != 2){
        if($levantarexcecao){
            throw new excecaoGenerica("$mgcomum TIPOCÓDIGO '$tipo' inválido");
        }
        return false;
    }
    
    if(!isAtributoValido($cd) || strlen($cd) != 6){
        if($levantarexcecao){
            throw new excecaoGenerica("$mgcomum CÓDIGO '$cd' inválido");
        }
        return false;
    }
    
    if(!isAtributoValido($ano) || strlen($ano) != 4){
        if($levantarexcecao){
            throw new excecaoGenerica("$mgcomum ANO '$ano' inválido");
        }
        return false;
    }        
    
    return true;
}

/**
 * 
 * @param string $contratoPNCP
 * @return string[]|mixed[]
 */
function getArrayContratoPNCP($contratoPNCP){
    //exemplo 10572014000133-2-000008/2024
    $array = explode("-", $contratoPNCP);    
    $cnpj = $array[0];
    $tipo = $array[1];
    
    $cdano = $array[2];
    $array = explode("/", $cdano);
    $cd = $array[0];
    $ano = $array[1];
    
    return array($cnpj, $tipo, $cd, $ano);
}



