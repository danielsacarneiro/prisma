<?php
include_once (caminho_util . "bibliotecaFuncoesPrincipal.php");
include_once (caminho_util . "dominioTabelas.php");

class acessoPNCP {
    static $ID_SISTEMA = 2276;
    
	//static $CD_BLOCO_ASSINATURA_APOST = 1164280;
    static $CNPJ_SEFAZ_TESOURO = "10572014000133";
    static $CNPJ_SEFAZ_PROFISCO = "10572014001024";
    
    static $CD_UNIDADE_DILC = "2202";
    
	static $LOGIN = "c100a62f-bde6-49e5-ba67-6a3bbf99f8c6";
	static $NOME = "SECRATARIA DA FAZENDA DO ESTADO DE PERNAMBUCO";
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
		$retorno["cnpjCompra"]= codificarString($cnpj);
		$retorno["anoCompra"]= $registro[voProcLicitatorio::$nmAtrAno];
		
		//GERADO PELO PNCP
		//a dificuldade vai ser encontrar esse numero!!
		$retorno["sequencialCompra"]= "XXX";
		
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
		
		$retorno["objetoContrato"]= codificarString($vocontrato->objeto);//"Contrato para exemplificar uso da API PNCP.";
		
		$retorno["informacaoComplementar"]= "Termo enviado pelo Econti-SEFAZ-PE";
		
		$retorno["valorInicial"]= $vocontrato->vlGlobalSQL;
		$retorno["numeroParcelas"]= $vocontrato->numPrazo;//2;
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

/**
 * requisicao para incluir contrato
 * @param array $array
 * @return string
 */
function incluirContratoPNCP($array){
    $token = $array[0];
    $registro = $array[1];
    $vocontrato = $array[2];
    if($vocontrato = null){
        $vocontrato = new vocontrato();
        $vocontrato->getDadosBanco($registro);
    }
    $tpcontrato = $vocontrato->tipo;    
    $fonte = dominioTipoFonteRecurso::getTpFontePorTpContrato($tpcontrato);
    if(!isAtributoValido($fonte)){
        throw new excecaoAtributoInvalido("Tipo da fonte não pode ser nulo");
    } 
    $cnpj = acessoPNCP::getCNPJPorFonte($fonte);    
    $arrayjson = acessoPNCP::montarArrayJsonContrato($registro, $cnpj);
    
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
	
	$arrayjson = acessoPNCP::montarArrayJson($registro);
	
	$token = getTokenAcesso();
	$retorno = enviarRequisicaoComToken($arrayjson, $token);
	$msg = getStringAposConector($retorno, "message", 1);
	$msg = getStringAposConector($msg, "\":\"", 1);
	return $retorno;
}

function codificarString($data){
	return utf8_encode($data);
}

function getStringAposConector($palavra, $conector, $indiceRetorno){
	$array = explode($conector, $palavra);
	return $array[$indiceRetorno];
}

function getTokenAcesso() {
	$url = acessoPNCP::getServidorAPI(true);
	$retorno = enviarRequisicaoComToken(acessoPNCP::getArrayUserESenha(), "access_token", $url);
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

function enviarRequisicaoComToken($arrayjson, $token, $url=null, $trazerComoString=false) {
		if(!isAtributoValido($url)){
			// URL do endpoint
			$url = acessoPNCP::getServidorAPI();
		}	
								
		$payload = json_encode($arrayjson);
		
		varDumpAdmin(" URL: $url");		
		varDumpAdmin("JSON $payload");
		
		if($payload === false){
			throw new excecaoGenerica("Erro montando JSON.");
		}
	
		// Inicializa cURL
		$ch = curl_init($url);
		
		// Configura as opções da requisição
		curl_setopt($ch, CURLOPT_HTTP_VERSION, CURL_HTTP_VERSION_1_1);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true); // Retornar a resposta como string
		curl_setopt($ch, CURLOPT_POST, true); // Definir o método como POST
		//curl_setopt($ch, CURLOPT_PUT, true); // Definir o método como PUT
		curl_setopt($ch, CURLOPT_POSTFIELDS, $payload); // Adicionar o payload
		curl_setopt($ch, CURLOPT_HEADER, !$trazerComoString);
		curl_setopt($ch, CURLOPT_HTTPHEADER, [
				'Content-Type: application/json', // Definir o tipo de conteúdo
				'Content-Length: ' . strlen($payload), // Definir o comprimento do payload
				'Authorization: Bearer ' . $token // Adicionar o Bearer Token
		]);
		varDumpAdmin("TOKEN: $token");
	
		if(!dominioTabelas::$IS_VALIDACAO_CERTIFICADO_PNCP_ATIVO){
			//DESABILITAR CERTIFICADO
			curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
			curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
		}
	
		// Executa a requisição e armazena a resposta
		$response = curl_exec($ch);

		if ($response === false) {
			$error = curl_error($ch);
			$errno = curl_errno($ch);
			echo "Erro cURL: " . $error . " (Código: " . $errno . ")\n";
		}else{
		    echo "Operação realizada com sucesso!\n";
		}
	
		// Fecha a sessão cURL
		curl_close($ch);
	
		// Retorna a resposta
		return $response;
	
		// Exemplo de uso
		/*$cnpj = "10000000000003";
		 $anoCompra = "2021";
		 $token = "seu_token_aqui"; // Substitua pelo seu Bearer Token
		 $resposta = enviarRequisicaoComToken($cnpj, anoCompra, $token);
		 echo $resposta;*/
	}

function enviarRequisicaoComTokenTESTE2($arrayjson, $token, $url=null, $trazerComoString=false) {
	if(!isAtributoValido($url)){
		// URL do endpoint
		$url = acessoPNCP::getServidorAPI();
	}
	//varDumpAdmin($url);
	// Payload a ser enviado
	/*$payload = json_encode([
	 "cnpjCompra" => $cnpj,
	 "anoCompra" => $anoCompra // Colocar todos os campos pra montar o payload. Ajusta o método pra receber o objeto
	 ]);*/

	/*$curlOptions = [
	 CURLOPT_URL => 'http://example.com/upload.php',
	 CURLOPT_POST => true,
	 CURLOPT_HEADER => false,
	 CURLOPT_RETURNTRANSFER => true,
	 CURLOPT_POSTFIELDS => $request,
	 ];

	$ch = curl_init();
	curl_setopt_array($ch, $curlOptions);

	$response = curl_exec($ch);*/

	$payload = $arrayjson;
	$arrayjson[CURLOPT_URL] = $url;
	//$payload = json_encode($arrayjson);
	//varDumpAdmin($payload);
	if($payload === false){
		throw new excecaoGenerica("Erro montando JSON.");
	}

	// Inicializa cURL
	//$ch = curl_init($url);

	$ch = curl_init($url);
	curl_setopt_array($ch, $payload);
	//$ch = curl_init($url);

	// Configura as opções da requisição
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, true); // Retornar a resposta como string
	curl_setopt($ch, CURLOPT_POST, true); // Definir o método como POST
	//curl_setopt($ch, CURLOPT_PUT, true); // Definir o método como PUT
	curl_setopt($ch, CURLOPT_POSTFIELDS, $payload); // Adicionar o payload
	curl_setopt($ch, CURLOPT_HEADER, !$trazerComoString);
	curl_setopt($ch, CURLOPT_HTTPHEADER, [
			'Content-Type: application/json', // Definir o tipo de conteúdo
			'Content-Length: ' . strlen($payload), // Definir o comprimento do payload
			'Authorization: Bearer ' . $token // Adicionar o Bearer Token
	]);

	if(!dominioTabelas::$IS_VALIDACAO_CERTIFICADO_PNCP_ATIVO){
		//DESABILITAR CERTIFICADO
		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
		curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
	}

	// Executa a requisição e armazena a resposta
	$response = curl_exec($ch);

	// Verifica se houve algum erro
	if (curl_errno($ch)) {
		echo 'Erro: ' . curl_error($ch);
	}
	// Fecha a sessão cURL
	curl_close($ch);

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



