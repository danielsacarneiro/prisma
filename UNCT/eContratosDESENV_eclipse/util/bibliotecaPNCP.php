<?php
include_once (caminho_util . "bibliotecaFuncoesPrincipal.php");
include_once (caminho_util . "dominioTabelas.php");

class acessoPNCP {
    static $ID_SISTEMA = 2276;
    
	//static $CD_BLOCO_ASSINATURA_APOST = 1164280;
    static $FLAG_EXECUTAR = true;
    static $CNPJ_SEFAZ_TESOURO = "10572014000133";
    static $CNPJ_SEFAZ_PROFISCO = "10572014001024";
    
    static $CD_UNIDADE_DILC = "2202";
    
	static $LOGIN = "c100a62f-bde6-49e5-ba67-6a3bbf99f8c6";
	static $NOME = "SECRETARIA DA FAZENDA DO ESTADO DE PERNAMBUCO";
	static $EMAIL = "daniel.ribeiro@sefaz.pe.gov.br";
	static $SENHA = "owS1CEKhv8uSSY8o";
	
	static $BASE_URL_TREINA = "https://treina.pncp.gov.br/api/pncp";	
	
	static function getArrayUserESenha(){
		return array("login"=> static::$LOGIN, "senha"=> static::$SENHA);
	}
	
	static function getCNPJPorFonte($fonte) {
	    $array = static::getColecaoCNPJPorTipoContrato();
	    return  $array[$fonte];
	}
	
	private static function getColecaoCNPJPorTipoContrato() {
	    return array (
	        dominioTipoFonteRecurso::$CD_PROFISCO => static::$CNPJ_SEFAZ_PROFISCO,
	        dominioTipoFonteRecurso::$CD_TESOURO => static::$CNPJ_SEFAZ_TESOURO,
	    );
	}	
	
	static function getServidorAPI($islogin=false){
	    $cnpj = acessoPNCP::$CNPJ_SEFAZ_TESOURO;
		$SERVER = acessoPNCP::$BASE_URL_TREINA;
		$url = $SERVER . "/v1/orgaos/$cnpj/contratos";
		if($islogin){
			$url = $SERVER . "/v1/usuarios/login";
		}		
		
		if(!dominioTabelas::$IS_SERVIDOR_PNCP_TREIN){
			if(!dominioTabelas::$IS_VALIDACAO_CERTIFICADO_PNCP_ATIVO){
				throw new excecaoGenerica("ATIVE O CONTROLE DE CERTIFICADO PARA PODER LOGAR EM PRODUCAO!");
			}
			$url = "https://treina.pncp.gov.br/v1/orgaos/$cnpj/contratos";
		}
		//varDumpAdmin($url);
		return $url;
	}	

	static function montarArrayJsonContrato($registro, $cnpj){
		$vocontrato = new vocontrato();
		$vocontrato->getDadosBanco($registro);		
		
		$vocontratoinfo = new voContratoInfo();
		$vocontratoinfo->getDadosBanco($registro);	
				
		$retorno["cnpj"]= codificarString($cnpj);
		
		$contratacaoPLPNCP = $vocontratoinfo->plContratacaoPNCP;
		$arraydados = getArrayDadosPorNumeroPNCP($contratacaoPLPNCP);
		$cnpjcompra = $arraydados[0];
		
		$retorno["cnpjCompra"]= codificarString($cnpjcompra);		
		$retorno["anoCompra"]= $vocontratoinfo->anoPlContratacaoPNCP;
		$retorno["sequencialCompra"]= $vocontratoinfo->cdPlContratacaoPNCP;
		
		$retorno["tipoContratoId"]= dominioPNCPTpContrato::$CD_CONTRATO;
		$retorno["numeroContratoEmpenho"]= getCodigoContratoPNCP($vocontrato);
		$retorno["anoContrato"]= $vocontrato->anoContrato;
		
		$retorno["processo"]= $vocontratoinfo->procLicitatorio;		
		
		$retorno["categoriaProcessoId"]= $vocontratoinfo->cdClassificacao;
		$retorno["receita"]= false;
		$retorno["codigoUnidade"]= acessoPNCP::$CD_UNIDADE_DILC;
		
		$doc = $registro[vopessoa::$nmAtrDoc];
		$nomepessoa = codificarString($registro[vopessoa::$nmAtrNome]);
		$tpdoc = documentoPessoa::getTpDocSemMascara($doc);
		$tppessoa = dominioTpDOCPessoa::getTpPessoa($tpdoc);
		
		$retorno["niFornecedor"]= $doc;
		$retorno["tipoPessoaFornecedor"]= $tppessoa;//"PJ";
		$retorno["nomeRazaoSocialFornecedor"]= codificarString($nomepessoa);		
		$retorno["niFornecedorSubContratado"]= "";
		$retorno["tipoPessoaFornecedorSubContratado"]= "";		
		$retorno["nomeRazaoSocialFornecedorSubContratado"]= "";
		
		$objeto = $vocontrato->objeto;
		//varDumpAdmin($objeto);
		$objeto = codificarStringMaior($objeto);
		
		$retorno["objetoContrato"]= $objeto;//"Contrato para exemplificar uso da API PNCP.";*/
		
		$retorno["informacaoComplementar"]= "Upload realizado pelo Econti";		
		//$retorno["informacaoComplementar"]= mb_convert_encoding("Integração realizada pelo Econti", 'UTF-8', 'ISO-8859-1');
		
		$retorno["valorInicial"]= $vocontrato->vlGlobalSQL;
		$retorno["numeroParcelas"]= getNumParcelasContrato($vocontrato);//2;
		$retorno["valorParcela"]= $vocontrato->vlMensalSQL;//5000.0000;
		$retorno["valorGlobal"]= $vocontrato->vlGlobalSQL;//10000.0000;
		$retorno["dataAssinatura"]= $vocontrato->dtAssinaturaSQL;//"2024-07-28";
		$retorno["dataVigenciaInicio"]= $vocontrato->dtVigenciaInicialSQL;//"2024-07-28";
		$retorno["dataVigenciaFim"]= $vocontrato->dtVigenciaFinalSQL;//"2024-07-29";
		
		//$retorno["identificadorCipi"]= $vocontrato->getCodigoContratoFormatado();
		//$retorno["urlCipi"]= "https://www.sefaz.pe.gov.br/";		
		//$retorno["urlCipi"]= "";
		
		return $retorno;
	}
}

function getNumParcelasContrato($vocontrato){
    //$vocontrato = new vocontrato();
    $retorno = $vocontrato->numPrazo;    
    if(!isAtributoValido($retorno)){
        /*$pdataini = $pArray[0];
        $pdatafim = $pArray[1];
        $isDataHML = getAtributoComoBooleano($pArray[2], true);
        $levantarExcecao = getAtributoComoBooleano($pArray[3]);
        $casasdecimais= $pArray[4];*/
        
        $retorno = getQtdMesesEntreDatasArray(array($vocontrato->dtVigenciaInicialSQL, $vocontrato->dtVigenciaFinalSQL, false, true, 0));
    }
    return $retorno;
}

function validarRegistroContratoPNCP($registro){
    $vocontratoinfo = new voContratoInfo();
    $vocontratoinfo->getDadosBanco($registro);
    
    $vocontrato = new vocontrato();
    $vocontrato->getDadosBanco($registro);
    
    if($vocontrato == null){
        $vocontrato = new vocontrato();
        $vocontrato->getDadosBanco($registro);
    }
    
    //varDumpAdmin($vocontrato);
    if(!isContratoValido($vocontrato)){
        throw new excecaoErroPublicacaoPNCP("Contrato invï¿½lido!");
    }
    
    if(!isAtributoValido($vocontratoinfo->anoPlContratacaoPNCP) || !isAtributoValido($vocontratoinfo->cdPlContratacaoPNCP)){
        throw new excecaoErroPublicacaoPNCP("Dados contratação PL inválidos!");
    }    
    $tpcontrato = $vocontrato->tipo;
    $fonte = dominioTipoFonteRecurso::getTpFontePorTpContrato($tpcontrato);
    if(!isAtributoValido($fonte)){
        throw new excecaoAtributoInvalido("Tipo da fonte não pode ser nulo");
    }    
}

/**
 * requisicao para incluir contrato
 * @param array $array
 * @return string
 */
function incluirContratoPNCP($array){
    $token = $array[0];
    $registro = $array[1];
    $vocontrato = $array[2];
    
    if($vocontrato == null){
        $vocontrato = new vocontrato();
        $vocontrato->getDadosBanco($registro);
    }
    
    validarRegistroContratoPNCP($registro);
    
    $tpcontrato = $vocontrato->tipo;    
    $fonte = dominioTipoFonteRecurso::getTpFontePorTpContrato($tpcontrato);

    $cnpj = acessoPNCP::getCNPJPorFonte($fonte);    
    $arrayjson = acessoPNCP::montarArrayJsonContrato($registro, $cnpj);
    
    //sdfsdfs s sdf 
    $retorno = envioRequisicaoPNPC($token, $arrayjson);
        
    return $retorno;
}


/**
 * funcao oficial para enviar requisicao pncp
 * @return string
 */
function envioRequisicaoPNPC($token, $arrayjson){
    /*$token = $array[0];    
    $arrayjson = $array[1];*/

    $retorno = enviarRequisicaoComToken($arrayjson, $token);
    
    varDumpAdmin($retorno);
    // location: https://treina.pncp.gov.br/pncp-api/v1/orgaos/10572014000133/contratos/2024/2
    //$location = $retorno[location];
    
    
    $msg = getStringAposConector($retorno, "message", 1);
    $msg = getStringAposConector($msg, "\":\"", 1);
    
    return $retorno;
}

function testeRequisicaoPNPC(){
	$vocontrato = new vocontrato();
	$vocontrato->anoContrato = 2023;
	$vocontrato->cdContrato = 3;
	$vocontrato->tipo = "U";
	$vocontrato->cdEspecie = "CM";
	$vocontrato->sqEspecie = 1;
	$db = new dbcontrato();
	$colecao = $db->consultarContratoPorChave($vocontrato, false);
	$registro = $colecao[0];
	
	$arrayjson = acessoPNCP::montarArrayJsonContrato($registro, acessoPNCP::$CNPJ_SEFAZ_TESOURO);
	
	$token = getTokenAcesso();
	$retorno = enviarRequisicaoComToken($arrayjson, $token);
	$msg = getStringAposConector($retorno, "message", 1);
	$msg = getStringAposConector($msg, "\":\"", 1);
	return $retorno;
}

function codificarString($data){
	return utf8_encode($data);
}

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

function codificarStringMaior($data){
    $data = removerAcentosAlternativo($data);    
    return $data;
}

function getStringAposConector($palavra, $conector, $indiceRetorno){
	$array = explode($conector, $palavra);
	return $array[$indiceRetorno];
}

function getTokenAcesso() {
	$url = acessoPNCP::getServidorAPI(true);
	$retorno = enviarRequisicaoComToken(acessoPNCP::getArrayUserESenha(), "access_token", $url, false, true);
	//varDumpAdmin("RETORNO SOLIC.TOKEN $retorno");
	//$token = $retorno;
	$token = getStringAposConector($retorno, "Bearer ", 1);
	$token = getStringAposConector($token, "expires", 0);
	//varDumpAdmin("TOKEN $token");
	
	/*$array = explode("Bearer ", $retorno);
	//varDumpAdmin($array);
	$array = explode("expires", $array[1]);
	//varDumpAdmin($array);
	$token = $array[0];*/
	//varDumpAdmin($token );
	
	/*$header_size = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
	 $header = substr($response, 0, $header_size);
	 $body = substr($response,$header_size);*/
		
	return $token; 
}

function enviarRequisicaoComToken($arrayjson, $token, $url=null, $trazerComoString=false, $forcaoconexao=false) {
		if(!isAtributoValido($url)){
			// URL do endpoint
			$url = acessoPNCP::getServidorAPI();
		}	
								
		$payload = json_encode($arrayjson, JSON_UNESCAPED_UNICODE);
		//$payload = json_encode($arrayjson);
		
		echo "<br>";
		varDumpAdmin(" URL: $url");		
		varDumpAdmin("JSON $payload");
		
		if($payload === false){
			throw new excecaoGenerica("Erro montando JSON.");
		}
	
		// Inicializa cURL
		$ch = curl_init($url);
		
		// Configura as opï¿½ï¿½es da requisiï¿½ï¿½o
		curl_setopt($ch, CURLOPT_HTTP_VERSION, CURL_HTTP_VERSION_1_1);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true); // Retornar a resposta como string
		curl_setopt($ch, CURLOPT_POST, true); // Definir o mï¿½todo como POST
		//curl_setopt($ch, CURLOPT_PUT, true); // Definir o mï¿½todo como PUT
		curl_setopt($ch, CURLOPT_POSTFIELDS, $payload); // Adicionar o payload
		curl_setopt($ch, CURLOPT_HEADER, !$trazerComoString);
		curl_setopt($ch, CURLOPT_HTTPHEADER, [
				'Content-Type: application/json;', // Definir o tipo de conteï¿½do
				'Content-Length: ' . strlen($payload), // Definir o comprimento do payload
				'Authorization: Bearer ' . $token // Adicionar o Bearer Token
		]);
		varDumpAdmin("TOKEN: $token");
	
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
    			echo "Erro cURL: " . $error . " (Código: " . $errno . ")\n";
    		}else{
    		    echo "Operação realizada com sucesso!\n";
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

function iniciar(){
	
	// create a new cURL resource
	$ch = curl_init();
	
	// set URL and other appropriate options
	curl_setopt($ch, CURLOPT_URL, "http://www.example.com/");
	curl_setopt($ch, CURLOPT_HEADER, 0);
	
	// grab URL and pass it to the browser
	curl_exec($ch);
	
	// close cURL resource, and free up system resources
	curl_close($ch);	
}

/**
 * codigo contrato enviado ao PNCP
 * @param vocontrato $vocontrato
 * @return string
 */
function getCodigoContratoPNCP(vocontrato $vocontrato) {
    //$vocontrato = new vocontrato();
    $cd = $vocontrato->cdContrato;
    $tipo = $vocontrato->tipo;
    $complemento = dominioTipoContrato::getDescricao ( $tipo );    
    $cd = complementarZerosAEsquerda($cd);
    $retorno = $complemento.$cd;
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
function getArrayDadosPorNumeroPNCP($numeroPNCP){
    //Id contrato PNCP: 10572014000133-2-000001/2024
    $retorno = null;
    if(!isAtributoValido($numeroPNCP)){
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



