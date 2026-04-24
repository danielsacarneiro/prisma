<?php
include_once (caminho_util . "bibliotecaFuncoesPrincipal.php");
include_once (caminho_util . "dominioTabelas.php");
include_once (caminho_util . "acessoPNCP.php");
include_once (caminho_util . "acessoRemessaTCE.php");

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

function isFuncaoPublicacaoPNCP($funcao){
    return isFuncaoPublicacaoValida($funcao)[0];
}
function isFuncaoPublicacaoTCE($funcao){
    return isFuncaoPublicacaoValida($funcao)[1];
}

function isFuncaoPublicacaoValida($funcao){
    $isPNCP = $funcao == constantes::$CD_FUNCAO_PUBLICAR_PNCP;
    $isTCE = $funcao == constantes::$CD_FUNCAO_PUBLICAR_TCE;
    $retorno = array($isPNCP, $isTCE);
    if(!$isPNCP && !$isTCE){    
        throw new excecaoGenerica("Funcao sistemas externos nao reconhecida!");
    }
    return $retorno;
}

function getLinkServidorPorFuncao($funcao){
    $retorno = "SEM LINK";
    if(isFuncaoPublicacaoTCE($funcao)){
        $retorno = acessoRemessaTCE::getLinkServidor();
    }elseif(isFuncaoPublicacaoPNCP($funcao)){
        $retorno = acessoPNCP::getLinkServidor();
    }
    return $retorno;
}

function validarRegistroContratoPortais($array, $arrayDadosAlternativosTeste=null){
    $registro = $array[1];    
    $funcao = $array[3];
    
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
        throw new excecaoErroPublicacaoSistemasExternos($funcao,"Contrato inválido!");
    }
    
    if(isAtributoValido($vocontratoinfo->contratoPEIntegrado)){
        throw new excecaoErroPublicacaoSistemasExternos($funcao,"Contratos cadastrados no PEI não são publicados pelo sistema, para evitar duplicidade de publicações!");
    }
    
    if(!isAtributoValido($vocontrato->dtVigenciaInicialSQL)){
        throw new excecaoErroPublicacaoSistemasExternos($funcao,"Data vigência INICIAL obrigatória!");
    }
    
    if(!isAtributoValido($vocontrato->dtVigenciaFinalSQL)){
        throw new excecaoErroPublicacaoSistemasExternos($funcao,"Data vigência FINAL obrigatória!");
    }
    
    $tpcontrato = $vocontrato->tipo;
    $cnpj = acessoSistemasExternos::getCNPJPorContrato($vocontrato);
    if(!isAtributoValido($cnpj)){
        throw new excecaoAtributoInvalido("CNPJ da fonte não pode ser nulo");
    }
    
    $inCaracteristicas = $vocontrato->inCaracteristicas;
    if(!isAtributoValido($inCaracteristicas)){
        throw new excecaoAtributoObrigatorio("Campo características do termo é obrigatório!");
    }    
    
    $isAditivoPNCP = isAditivoPNCP($vocontrato);
    
    if(isFuncaoPublicacaoPNCP($funcao)){
        $anocompra = $vocontratoinfo->anoPlContratacaoPNCP;
        $sqcompra = $vocontratoinfo->cdPlContratacaoPNCP;
        if(!isAtributoValido($anocompra) || !isAtributoValido($sqcompra)){
            throw new excecaoErroPublicacaoSistemasExternos($funcao,"Dados contratação PL inválidos! (Ano: '$anocompra' X Sq: '$sqcompra')");
        }
        
        //VALIDACAO SO PRA ADITIVO
        if($isAditivoPNCP){
            if(!isAtributoValido($vocontratoinfo->cdContratoPNCP)){
                throw new excecaoAtributoObrigatorio("Número do contrato PNCP é obrigatório!");
            }
        }        
    }
}

function getVOContratoInfoSistemasExternos($array){
    $registro = $array[1];
    $vocontratoinfo = new voContratoInfo();
    $vocontratoinfo->getDadosBanco($registro);    
    return $vocontratoinfo;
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

function getCNPJSistemasExternos($array){
    $cdOrgao = $array[acessoRemessaTCE::$NmParametroCdOrgaoPL];
    if(isAtributoValido($cdOrgao) && isOrgaoSAD($cdOrgao)){
        $cnpj = acessoSistemasExternos::$CNPJ_SAD;
    }else{
        $vocontrato = getVOContratoPNCP($array);
        $cnpj = acessoSistemasExternos::getCNPJPorContrato($vocontrato);
    }    
    return $cnpj;    
}

function getFuncaoSistemasExternos($array){
    $funcao = $array[3];
    return $funcao;    
}

function setRegistroSistemasExternos($array, $registro){
    $array[1] = $registro;
    return $array;
}

function getRegistroSistemasExternos($array){
    return $array[1];
}

function getTokenSistemasExternos($array){
    return $array[0];
}

function consultarContratoTCE($array, $levantarExcecao=true){
    /**
     ${BASE_URL}/api/webservice/processo-licitatorios?id=123&unidadeJurisdicionada=999004 ou
     ${BASE_URL}/api/webservice/processo-licitatorios?numero=001&ano=2024&unidadeJurisdicionada=999004 ou
     ${BASE_URL}/api/webservice/processo-licitatorios?numeroModalidade=001&anoModalidade=2024&modalidadeId=6&unidadeJurisdicionada=999004
     */
    $token = getTokenSistemasExternos($array);
    $registro = getRegistroSistemasExternos($array);
    $cnpj = getCNPJSistemasExternos($array);
    
    $arrayjson = acessoRemessaTCE::montarArrayJsonConsultaContrato($registro, $cnpj, acessoRemessaTCE::$CD_ENDPOINT_CONSULTAR_CONTRATO);
    $retornoPL = envioRequisicaoSistemasExternos(array($token, $cnpj, $arrayjson, constantes::$CD_FUNCAO_PUBLICAR_TCE), $levantarExcecao);
    
    return $retornoPL;
}

function consultarProcessoContratacaoGeral($cdFuncaoSistema, $array, $levantarExcecao=true){
    if(constantes::$CD_FUNCAO_PUBLICAR_TCE == $cdFuncaoSistema){
        $array = consultarProcessoContratacaoTCE($array, $levantarExcecao);
    }elseif (constantes::$CD_FUNCAO_PUBLICAR_PNCP == $cdFuncaoSistema){
        $array = consultarProcessoContratacaoPNCP($array, $levantarExcecao);
    }else{
        throw new excecaoGenerica("Sistema Externo não identificado para publicação.");
    }
    return $array;
}

function consultarProcessoContratacaoTCE($array, $levantarExcecao=true){
    /**
     ${BASE_URL}/api/webservice/processo-licitatorios?id=123&unidadeJurisdicionada=999004 ou
     ${BASE_URL}/api/webservice/processo-licitatorios?numero=001&ano=2024&unidadeJurisdicionada=999004 ou
     ${BASE_URL}/api/webservice/processo-licitatorios?numeroModalidade=001&anoModalidade=2024&modalidadeId=6&unidadeJurisdicionada=999004
     */
    $token = getTokenSistemasExternos($array);
    $registro = getRegistroSistemasExternos($array);
    $cnpj = getCNPJSistemasExternos($array);
    
    $arrayjson = acessoRemessaTCE::montarArrayJsonPL($registro, $cnpj, acessoRemessaTCE::$CD_ENDPOINT_CONSULTAR_PL);
     
    try{
        //varDumpAdmin(10);
        $retornoPL = envioRequisicaoSistemasExternos(array($token, $cnpj, $arrayjson, constantes::$CD_FUNCAO_PUBLICAR_TCE), $levantarExcecao);
    }catch(Exception $ex){
        //tenta buscar na SAD
        //varDumpAdmin(11);
        try{
            //$arrayjson = acessoRemessaTCE::montarArrayJsonPLOutraUJ($registro, acessoRemessaTCE::$CD_ENDPOINT_LISTAR_PL);            
            $arrayjson = acessoRemessaTCE::montarArrayJsonPL($registro, $cnpj, acessoRemessaTCE::$CD_ENDPOINT_LISTAR_PL, acessoRemessaTCE::$CD_UJ_SAD);            
            $retornoPL = envioRequisicaoSistemasExternos(array($token, $cnpj, $arrayjson, constantes::$CD_FUNCAO_PUBLICAR_TCE), $levantarExcecao);
            //o retorno do novo metodo eh distinto do anterior, dai a necessidade de ajustar o array
            //varDumpAdmin($retornoPL);
            $dados = $retornoPL[2];            
            $dados = $dados["processoLicitatorios"];
            $tamanho = sizeof($dados);
            if($tamanho > 1){
                throw new excecaoErroPublicacaoTCE("Mais de um processo de contratatação encontrado para os dados informados!");
            }
            $dados = $dados[0];
            $retornoPL = array(2 => $dados);
            //varDumpAdmin($dados);
        }catch(Exception $ex){
            //varDumpAdmin(12);
            $ex->acrescentarMsgExcecao("Erro ao buscar processo de contratação na SAD!");
            throw $ex;
        }        
    }
    return $retornoPL;
}

/**
 * @param array [token, registro, contrato, funcao, arrayalternativo] $array
 * @return string
 */
function manterContratoSistemasExternos($endpoint, $array, $levantarExcecao=true){
    try{
        $token = $array[0];
        $registro = $array[1];
        $vocontratoinfo = getVOContratoInfoSistemasExternos($array);    
        $vocontrato = getVOContratoPNCP($array);
        $funcao = $array[3];
        $arrayDadosAlternativosTeste = $array[4];
        
        $idcontrato = $vocontrato->getMensagemRetornoTelaSucesso();
        
        validarRegistroContratoPortais($array, $arrayDadosAlternativosTeste);
        
        $tpcontrato = $vocontrato->tipo;    
        $cnpj = acessoSistemasExternos::getCNPJPorContrato($vocontrato);
         
        if($funcao == constantes::$CD_FUNCAO_PUBLICAR_PNCP){
            $arrayjson = acessoPNCP::montarArrayJsonContrato($registro, $cnpj, $endpoint, $arrayDadosAlternativosTeste);
            $retorno = envioRequisicaoSistemasExternos(array($token, $cnpj, $arrayjson, $funcao), $levantarExcecao);
            
        }else if($funcao == constantes::$CD_FUNCAO_PUBLICAR_TCE){                        
            $arrayjson = acessoRemessaTCE::montarArrayJsonContrato($registro, $cnpj, $endpoint, $arrayDadosAlternativosTeste);
            //varDumpAdmin($arrayjson);
            //throw new excecaoGenerica("CAAAAAAAAAAAAAALMA");
            $retorno = envioRequisicaoSistemasExternos(array($token, $cnpj, $arrayjson, $funcao), $levantarExcecao);
        }else{
            throw new excecaoGenerica("Funcao sistemas externos nao reconhecida!");
        }         
         
        //$retorno = envioRequisicaoSistemasExternos(array($token, $cnpj, $arrayjson, $funcao), $levantarExcecao); 

    }catch (excecaoErroPublicacaoSistemasExternos $ex){
        $ex->acrescentarMsgExcecao($idcontrato);
        throw $ex;
    }
        
    return $retorno;
}

/**
 * 
 * @param array [token, registro, contrato, funcao, arrayalternativo] $array
 * @param boolean $levantarExcecao
 * @return string
 */
function incluirContratoSistemaExterno($array, $levantarExcecao=true){
    $vocontrato = getVOContratoPNCP($array);
    $endpoint = acessoSistemasExternos::$CD_ENDPOINT_INCLUIR_CONTRATO;
    $isAditivoPNCP = isAditivoPNCP($vocontrato);
    if($isAditivoPNCP){
        $endpoint = acessoSistemasExternos::$CD_ENDPOINT_INCLUIR_TERMO;
    } 
    return manterContratoSistemasExternos($endpoint, $array, $levantarExcecao);
}
function alterarContratoSistemasExternos($array, $levantarExcecao=true){
    $vocontrato = getVOContratoPNCP($array);
    $endpoint = acessoPNCP::$CD_ENDPOINT_RETIFICAR_CONTRATO;
    $isAditivoPNCP = isAditivoPNCP($vocontrato);
    if($isAditivoPNCP){
        $endpoint = acessoPNCP::$CD_ENDPOINT_RETIFICAR_TERMO;
    }
    return manterContratoSistemasExternos($endpoint, $array, $levantarExcecao);    
}

function getStatusRequisicao($arraylog){
    return $arraylog[0];
}

function getDadosRequisicao($arraylog){
    return $arraylog[2];
}

function getLogRequisicao($arraylog){
    return $arraylog[1][0];
}

    /**
 * funcao oficial para enviar requisicao
 * @return string
 */
function envioRequisicaoSistemasExternos($arrayparam, $levantarExcecao=true){
    $token = $arrayparam[0];
    $cnpj = $arrayparam[1];
    $arrayjson= $arrayparam[2];
    $funcao= $arrayparam[3];
    
    $urljson =  $arrayjson["url"];
    if(isFuncaoPublicacaoPNCP($funcao)){
        $url = acessoPNCP::getServidorAPI(array(false, $cnpj), $urljson);
    }else{
        $url = acessoRemessaTCE::getServidorAPI(array(false, $cnpj), $urljson);
    }
     
    /*$token = $array[0];    
    $arrayjson = $array[1];*/
    $retorno = enviarRequisicaoComToken($arrayjson, $token, $url); 
    
    $arraylog = tratarExcecaoSistemasExternos($retorno, $funcao, $levantarExcecao); 
    $booleano = $arraylog[0];
    $arraydados = $arraylog[1];
    $log = $arraydados[0];   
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

/**
 * CONFIGURA A REQUISICAO
 * @param array $arrayjson
 * @param string $token
 * @param string $url
 * @param boolean $trazerComoString
 * @param boolean $forcaoconexao
 * @return string|boolean
 */
function enviarRequisicaoComToken($arrayjson, $token, $url, $trazerComoString=true, $forcaoconexao=false, $IS_VALIDACAO_CERTIFICADO_PNCP_ATIVO=false) {
    $METODO_JSON = $arrayjson["metodo"];
    
    //esta no manual TCE
    $nmParametroCdUJ_TCE = acessoRemessaTCE::$NmmParametroCdUJ_TCE;
    $vlParametroCdUJ_TCE = $arrayjson[$nmParametroCdUJ_TCE];
    if(isAtributoValido($vlParametroCdUJ_TCE)){
        $headerComplementar = "$nmParametroCdUJ_TCE: $vlParametroCdUJ_TCE";
        $incluirHeaderUj = true;
    }    
    
    $isdelete = $METODO_JSON == acessoPNCP::$CD_METODO_DELETE;
    $isget= $METODO_JSON == acessoPNCP::$CD_METODO_GET;

		$payload = json_encode($arrayjson, JSON_UNESCAPED_UNICODE);
		//$payload = json_encode($arrayjson);
				
		if($payload === false){
			throw new excecaoGenerica("Erro montando JSON.");
		}			
		// Inicializa cURL
		$ch = curl_init($url);
		/*$ch = curl_init();
		curl_setopt($ch, CURLOPT_URL, $url);*/
		
		if(acessoSistemasExternos::$FLAG_PRINT_LOG){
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
		    if(acessoSistemasExternos::$FLAG_PRINT_LOG){
		        varDumpAdmin("EH METODO POST");
		    }
		  curl_setopt($ch, CURLOPT_POST, true); // Definir o metodo como POST
		}else if($METODO_JSON == acessoPNCP::$CD_METODO_PUT){
		    if(acessoSistemasExternos::$FLAG_PRINT_LOG){
		        varDumpAdmin("EH METODO PUT");
		    }		    
		  //curl_setopt($ch, CURLOPT_PUT, true); // Definir o metodo como put
		  curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'PUT');
		}
		
		$arrayHEADER = array(
		        'Content-Type: application/json', // Definir o tipo de conteudo
		        'Content-Length: ' . strlen($payload), // Definir o comprimento do payload
		);		
		
		if(!$isget){
		    if($isdelete){
		        if(acessoSistemasExternos::$FLAG_PRINT_LOG){
		            varDumpAdmin("EH METODO DELETE");
		        }		        
		        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'DELETE');
		    }
		    //POSTFIELDS SO VAI QUANDO NAO EH GET
		    curl_setopt($ch, CURLOPT_POSTFIELDS, $payload); // Adicionar o payload		    
		}else{
		    if(acessoSistemasExternos::$FLAG_PRINT_LOG){
		        varDumpAdmin("EH METODO GET");
		    }
		    
		    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'GET');
		    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
		    
		    /*$query_string = http_build_query($arrayjson);		    
		    $url_completa = $url . "?" . $query_string;
		    curl_setopt($ch, CURLOPT_URL, $url_completa);*/
		    
		    //METODO GET ALTERA O HEADER
		    $arrayHEADER = array(
		            'Accept: application/json', // GET
		    );
		    
		}		
				
		if($incluirHeaderUj){
		    $arrayHEADER[] = $headerComplementar;
		}
		
		//para o token ficar em ultimo
		$arrayHEADER[] = 'Authorization: Bearer ' . $token; // Adicionar o Bearer Token;
		
		/*varDumpAdmin("HEADER");
		varDumpAdmin($arrayHEADER);*/
		
		curl_setopt($ch, CURLOPT_HEADER, true);
		curl_setopt($ch, CURLOPT_HTTPHEADER, $arrayHEADER);		
		 
		if(!$IS_VALIDACAO_CERTIFICADO_PNCP_ATIVO){ 
			//DESABILITAR CERTIFICADO
			curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
			curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
		}
		
		// --- NOVAS OPÇÕES DE TIMEOUT ---
		curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 30); // Tentar conectar por no máximo 30 segundos
		curl_setopt($ch, CURLOPT_TIMEOUT, 90);       // Tempo total da requisição (conexão + envio + resposta) em 60 segundos
		// Você pode ajustar esses valores. Comece com 30/60. Se ainda der timeout, tente 60/90 ou 60/120.
		
		if($forcaoconexao || acessoSistemasExternos::$FLAG_EXECUTAR){
		    // Executa a requisiï¿½ï¿½o e armazena a resposta
    		$response = curl_exec($ch);
    
    		if ($response === false) {
    			$error = curl_error($ch);
    			$errno = curl_errno($ch);
    			$log .= "Erro cURL: " . $error . " (Código: " . $errno . ")\n";
    		}else{
    		    $log .= "Conexão realizada!\n";
    		}
    		
    		$log .= "<BR>DADOS HEADER REQUISICAO: " . curl_getinfo($ch, CURLINFO_HEADER_OUT);
    		if(acessoPNCP::$FLAG_PRINT_LOG){
    		    varDumpAdmin($log);
    		}
    	
    		// Fecha a sessï¿½o cURL
    		curl_close($ch);
		}
	
		// Retorna a resposta
		//varDumpAdmin($response);
		return $response;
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
function tratarExcecaoSistemasExternos($responsePNCP, $funcao, $levantarExcecao=true){
    $log = "";
    $conector="";
    $executouSucesso = false;
    $array = array();
   
    // Processa o response
    if($responsePNCP !== false){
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
            $executouSucesso = !isAtributoValido($erro) && !excecaoErroPublicacaoSistemasExternos::isErro($INT_status);
                    
            if($executouSucesso){
                $logsucesso = $conector . "<h2>Operação realizada com sucesso!</h2>";
                $location = $arrayHeader['location'];            
                $conector="<br>";
                
                //$array = jsonParaArrayAssociativo($arrayJSON_BODY);
                $array = $arrayJSON_BODY;
                
               // $logsucesso .= $conector . "LOCATION CONTRATO INSERIDO '$location'";
            }else{ 
                if($INT_status == excecaoErroPublicacaoSistemasExternos::$CD_STATUS_ACESSO_NEGADO){
                    $erro .= "ACESSO NEGADO!";
                    $conectorErro = "<br>";
                }/*else if($INT_status == excecaoErroPublicacaoSistemasExternos::$CD_STATUS_ERRO_REGISTRO_EXISTENTE){
                    $erro .= "REGISTRO EXISTENTE!";
                    $conectorErro = "<br>";
                }  */
                
                $msg = $arrayJSON_BODY['message'];
                $str1 = "naturezaId";
                if(existeStr1NaStr2PHP($str1, $erro) || existeStr1NaStr2PHP($str1, $msg)){
                    $msg .= "Verifique a classificação do contrato em '".(new voContratoInfo())->getTituloJSPComLinkPesquisa()."', para determinar a natureza do objeto!";
                }
                
                if(is_string($body)){
                    $arraytemp = explode("JSON parse error", $body);
                    //$arraytemp = explode("JSON parse error", $arraytemp[1]);
                    //varDumpAdmin($arraytemp[1]);
                    $erro .= $conectorErro . $arraytemp[1];
                    $msg .= $body;
                }
              
                if(!isAtributoValido($erro)){
                    $erro = $status_line;
                }
                
              // Exemplo de como acessar os dados:        
              $log.= $conector . "<h2>ERRO => dados do Corpo JSON:</h2>";
              $log .= "Status: $status<br>";
              $log .= "Erro: " . $erro . "<br>";
              $log .= "Mensagem: $msg<br>";
              $conector="<br>";          
            }        
            /*$log .="<h2>Status da Requisição:</h2>";
            $log .=$parsedData['status_line'] . "<br>";*/
        }else {
            $log .= $conector . "Nenhum corpo JSON válido.";
        }        
        $mensagem = $msg;//$arrayJSON_BODY['message'];
        $erroresposta = $erro; //$arrayJSON_BODY['error'];        
    }else{
        $link = getLinkServidorPorFuncao($funcao);
        //varDumpAdmin($responsePNCP);
        $log = $mensagem = "Servidor Sistemas Externos sem resposta.";
        $erroresposta = "Verifique com a equipe de redes se o link '$link' do servidor está sem bloqueio.";
        $status = excecaoErroPublicacaoSistemasExternos::$CD_STATUS_SEM_RESPOSTA;
    }
    
    if(acessoSistemasExternos::$FLAG_PRINT_LOG){
        varDumpAdmin("RESPOSTA<br>" . $responsePNCP);
        varDumpAdmin("PARSE");
        varDumpAdmin($parsedData);
        varDumpAdmin("HEADER");
        varDumpAdmin($arrayHeader);
    }
    
    if(!$executouSucesso && $levantarExcecao){        
        $ex = new excecaoErroPublicacaoSistemasExternos($funcao, $log);
        $ex->messagePNCP = $mensagem;
        $ex->statusPCNP = $status;
        $ex->erroPNCP = $erroresposta;
        $ex->retornoBooleanPNCP = $executouSucesso;        
        throw $ex;
    }    
    
    return array($executouSucesso, array($log . $logsucesso, $location), $array);
}

function getLinkHTTPResponseContratoPNCP($cnpj, $anoContrato, $sqContrato){
    //EXEMPLO location: https://treina.pncp.gov.br/api/pncp/v1/orgaos/10000000000003/contratos/2021/1
    $urlbase = acessoPNCP::getServidorAPI(array(false, $cnpj));
    $retorno = $urlbase . "/$anoContrato/" . intval($sqContrato);
    return $retorno;
}

/**
 * 
 * @param vocontrato $vocontrato
 * @return string
 */
function getLinkContratoTCE($vocontrato, $idRemessaTCEMater){
    return getLinkContratoTCEArray($vocontrato, $idRemessaTCEMater)[1];
}
function getLinkContratoTCEArray($vocontrato, $idRemessaTCEMater){
    try{
        $cdsistema = acessoRemessaTCE::getCdSistemaTelaConsulta($vocontrato);
        $idremessa = $idRemessaTCEMater;        
        //TAC tem proprio id
        if(isTermoAutonomo($vocontrato)){
            $idremessa = $vocontrato->idRemessaTCE;
            //varDumpAdmin($idRemessaTCEMater);
        }
        //EXEMPLO location: https://treina.pncp.gov.br/api/pncp/v1/orgaos/10000000000003/contratos/2021/1
        //$urlbase = acessoRemessaTCE::getLinkServidor();
        $retorno = "https://portal.tcepe.tc.br/remessatcepe/contrato/alterar/$cdsistema/$idremessa";        
    }catch(Exception $ex){
        $retorno = "Erro ao definir link TCE: " . $ex->getMessage();
        $erro = true;
    }
    return array(!$erro, $retorno);
}

function getLinkContratoPNCP($cnpj, $anoContrato, $sqContrato){
    //EXEMPLO location: https://treina.pncp.gov.br/api/pncp/v1/orgaos/10000000000003/contratos/2021/1
    $urlbase = acessoPNCP::getLinkServidor();    
    //https://treina.pncp.gov.br/app/contratos/10572014000133/2024/14    
    $retorno = $urlbase . "/app/contratos/$cnpj/$anoContrato/" . intval($sqContrato);
    return $retorno;
}
function isAditivoPNCP($vocontrato){
    return isAditivoSistemasExternos($vocontrato);
}
/**
 * AJUSTE DE CONTAS NAO EH UM ADITIVO PARA O REMESSA
 * @param vocontrato $vocontrato
 * @return boolean
 */
function isAditivoSistemasExternos($vocontrato){
    $isTAC = isTAC($vocontrato);
    $isAditivoPNCP = !$isTAC && $vocontrato->cdEspecie != dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_MATER;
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

function printLog($texto, $printflag){
    if($printflag){
        varDumpAdmin($texto);
    }
}

/**
 * Converte uma string JSON em um array associativo de chave-valor.
 *
 * @param string $jsonString A string JSON recebida da requisição.
 * @return array Um array associativo com as chaves e seus respectivos valores.
 * @throws JsonException Se a string JSON for inválida.
 */
function jsonParaArrayAssociativo(string $jsonString): array{
    // json_decode(string $json, bool $associative = false, int $depth = 512, int $flags = 0): mixed
    // O segundo parâmetro 'true' é crucial para que retorne um array associativo em vez de um objeto.
    $data = json_decode($jsonString, true);
    
    // Verifica se houve algum erro na decodificação JSON
    if (json_last_error() !== JSON_ERROR_NONE) {
        
        $errorMessage = json_last_error_msg();
        $errorCode = json_last_error();
        echo "Erro de decodificação JSON (Código: {$errorCode}): {$errorMessage}\n";
        echo "String JSON original (para inspeção):\n";
        // *** MUITO IMPORTANTE: Imprima a string bruta aqui! ***
        var_dump($jsonString);
        // ou echo htmlspecialchars($response); se você estiver vendo no navegador e for HTML
        exit(); // Pare a execução para ver o erro claramente
        
        //throw new JsonException("Erro ao decodificar JSON: " . json_last_error_msg());
    }
    
    // Se o retorno não for um array (ex: JSON vazio ou inválido que não causou erro de sintaxe)
    if (!is_array($data)) {
        // Isso pode acontecer se a string JSON for "null", "true", "123", etc.
        // Se espera-se sempre um objeto JSON (que vira array associativo), pode tratar como erro ou array vazio.
        return [];
    }
    
    return $data;
}

function incluirArrayDocumentoSistemasExternos($arrayjson, $vodoc, $isMater=true){
    if($vodoc == null){
        throw new excecaoErroPublicacaoSistemasExternos("Documento não pode ser nulo!");
    }
    $endereco = $vodoc->getEnderecoFisico();
    //varDumpAdmin($endereco);

    $paramNome = "nomeArquivo";
    $paramContentType = "arquivoContentType";    
    if(!$isMater){
        $paramNome = "nome";
        $paramContentType = "contentType";
    }
    
    $nomearquivo = $vodoc->link;
    $arquivotermo[$paramNome] = $nomearquivo;
    $arquivotermo[$paramContentType] = "application/pdf";
    $conteudoarquivo = lerConteudoArquivoLocal($endereco);
    $conteudoarquivo = base64_encode($conteudoarquivo);
    //varDumpAdmin($conteudoarquivo);
    
    //throw new excecaoErroPublicacaoSistemasExternos($conteudoarquivo);
    $arquivotermo["conteudo"] = $conteudoarquivo;
    
    $arrayjson = putElementoArray2NoArray1ComChaves ( $arrayjson, $arquivotermo);
    return $arrayjson;    
}

function isArquivoUpLoadValidoSistemasExternos($vodoc, $levantarexcecao =  true){
    $retorno = true;
    //validacao do conteudo do arquivo deve ser ultima, porque a partir daqui vai permitir oupload, que nao pode voltar atras
    $endereco = $vodoc->getEnderecoFisico();
    $arraylog = lerConteudoArquivoLocalArray($endereco);
    $conteudoarquivo = $arraylog[0];
        
    if(!$conteudoarquivo){
        $retorno = false;
        if($levantarexcecao){
            throw new excecaoGenerica("Erro publicação: Arquivo pdf vazio.");
        }    
    }    
    return $retorno;
}

/** 
 * @param vocontrato $vocontratoMATER
 * @param string $token
 */
function consultarDadosContratoTCE($vocontratoMATER=null, $idremessa=null, $token=null){
    if(!isAtributoValido($idremessa) && !isContratoValido($vocontratoMATER)){
        throw new excecaoAtributoObrigatorio("Contrato ou idremessa obrigatorios!");
    }
    if(!isContratoValido($vocontratoMATER)){
        $registro = array();
    }
    
    if(!isAtributoValido($idremessa)){
        $idremessa = $vocontratoMATER->idRemessaTCE;
    }
    
    if(!isAtributoValido($token)){
        $registro = $vocontratoMATER->getRegistroGenerico();
        $token = acessoRemessaTCE::getTokenAcesso($registro);
    }
    $registro[filtroManterContrato::$NmColIdRemessaTCEMater] = $idremessa;
    $array = consultarContratoTCE(array($token, $registro));
    
    return getDadosRequisicao($array);
}


/**
 * @return string
 */
function getRequisicaoTCE($payload, $url, $token=null) {
    // --- INICIALIZAÇÃO E CONFIGURAÇÃO DO cURL ---
    $ch = curl_init();
    
    // Define a URL do endpoint de token
    curl_setopt($ch, CURLOPT_URL, $url);
    
    // Define o método da requisição como POST
    curl_setopt($ch, CURLOPT_POST, true);
    
    // Define os dados do payload a serem enviados no corpo da requisição.
    // http_build_query() formata o array como string URL-encoded (param=valor&param2=valor2)
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($payload));
    
    // Define que a resposta da requisição deve ser retornada como uma string
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    
    // Define os cabeçalhos da requisição
    $arrayHeader = array(
            'Content-Type: application/x-www-form-urlencoded', // O tipo de conteúdo esperado para form data
            // 'Accept: application/json', // Opcional: Indica que você prefere JSON na resposta
    );
    
    $isobtertoken = !isAtributoValido($token);
    if(!$isobtertoken){
        $arrayHeader[] = 'Authorization: Bearer ' . $token; // Adicionar o Bearer Token;
    }
    
    curl_setopt($ch, CURLOPT_HTTPHEADER, $arrayHeader);
    
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
    
    // Opcional: Para depuração, mostra o que o cURL está enviando
    // curl_setopt($ch, CURLINFO_HEADER_OUT, true);
    
    // Opcional: Ignorar a verificação de certificado SSL para ambientes de desenvolvimento/teste (NÃO RECOMENDADO EM PRODUÇÃO)
    // curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    // curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
    
    
    // --- EXECUÇÃO DA REQUISIÇÃO ---
    $response = curl_exec($ch);
    
    // --- TRATAMENTO DE ERROS E RESPOSTA ---
    if (curl_errno($ch)) {
        // Se houver um erro no cURL
        $error_msg = curl_error($ch);
        printLog("Erro cURL: " . $error_msg . "\n", acessoRemessaTCE::$FLAG_PRINT_LOG);
        // Pode ser útil também pegar informações da requisição para depuração
        // $info = curl_getinfo($ch);
        // print_r($info);
    } else {
        // Se a requisição foi bem-sucedida, decodifica a resposta JSON
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        printLog("Código HTTP da resposta: " . $http_code . "\n", acessoRemessaTCE::$FLAG_PRINT_LOG);
        
        $token_data = json_decode($response, true);
        
        if ($http_code === 200 && $token_data && isset($token_data['access_token'])) {
            $msg = "Token de Acesso obtido com sucesso!\n";
            $msg .= "Access Token: " . $token_data['access_token'] . "\n";
            $msg .= "Expires In: " . $token_data['expires_in'] . " segundos\n";
            if (isset($token_data['refresh_token'])) {
                $msg .= "Refresh Token: " . $token_data['refresh_token'] . "\n";
            }
            // Você pode armazenar este token e usá-lo em requisições subsequentes
            $token = $token_data['access_token'];
            
        } else {
            $msg = "Falha ao obter o Token de Acesso.\n";
            $msg .= "Resposta completa da API:\n";
        }
        printLog($msg, acessoRemessaTCE::$FLAG_PRINT_LOG);
    }
    
    // --- FECHAMENTO DA SESSÃO cURL ---
    curl_close($ch);
    
    /*$token = getStringAposConector($response, "Bearer ", 1);
     $token = getStringAposConector($token, "expires", 0);
     $token = trim($token);*/
    
    $retorno = $response;
    if($isobtertoken){
        $retorno = $token;
    }
    return $retorno;
}
