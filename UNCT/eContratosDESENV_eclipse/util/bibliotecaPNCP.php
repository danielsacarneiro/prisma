<?php
include_once (caminho_util . "bibliotecaFuncoesPrincipal.php");
include_once (caminho_util . "dominioTabelas.php");

class acessoPNCP {	 
	//static $CD_BLOCO_ASSINATURA_APOST = 1164280;
	static $ID = 2276;
	static $LOGIN = "c100a62f-bde6-49e5-ba67-6a3bbf99f8c6";
	static $NOME = "SECRATARIA DA FAZENDA DO ESTADO DE PERNAMBUCO";
	static $DOC = "10572014000133";
	static $EMAIL = "daniel.ribeiro@sefaz.pe.gov.br";
	static $SENHA = "owS1CEKhv8uSSY8o";
	
	static $BASE_URL_TREINA = "https://treina.pncp.gov.br/api/pncp";	
	
	static function getArrayUserESenha(){
		return array("login"=> static::$LOGIN, "senha"=> static::$SENHA);
		
		/*return [
			"login"=> static::$LOGIN,
			"senha"=> static::$SENHA				
		];*/
	}
	
	static function getServidorAPI($islogin=false){
		$cnpj = acessoPNCP::$DOC;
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

	static function montarArrayJson($registro){
		$vocontrato = new vocontrato();
		$vocontrato->getDadosBanco($registro);		
		
		$vocontratoinfo = new voContratoInfo();
		$vocontratoinfo->getDadosBanco($registro);	
				
		$retorno["cnpj"]= codificarString(acessoPNCP::$DOC);
		$retorno["cnpjCompra"]= codificarString(acessoPNCP::$DOC);
		$retorno["anoCompra"]= 2022;//$registro[voProcLicitatorio::$nmAtrAno];
		
		//GERADO PELO PNCP
		$retorno["sequencialCompra"]= 2;
		
		$retorno["tipoContratoId"]= dominioPNCPTpContrato::$CD_CONTRATO;
		$retorno["numeroContratoEmpenho"]= $vocontrato->getCodigoContratoFormatado();
		$retorno["anoContrato"]= 2024;//$vocontrato->anoContrato;
		
		$retorno["processo"]= $vocontratoinfo->procLicitatorio;		
		
		$retorno["categoriaProcessoId"]= 2;
		$retorno["receita"]= false;
		$retorno["codigoUnidade"]= "1";
		$retorno["niFornecedor"]= "10000000000010";
		$retorno["tipoPessoaFornecedor"]= "PJ";
		$retorno["nomeRazaoSocialFornecedor"]= "Fornecedor do Teste";
		$retorno["niFornecedorSubContratado"]= "";
		$retorno["tipoPessoaFornecedorSubContratado"]= "";
		$retorno["nomeRazaoSocialFornecedorSubContratado"]= "";
		$retorno["objetoContrato"]= "Contrato para exemplificar uso da API PNCP.";
		$retorno["informacaoComplementar"]= "Termo enviado pelo Econti-SEFAZ-PE";
		$retorno["valorInicial"]= 10000.0000;
		$retorno["numeroParcelas"]= 2;
		$retorno["valorParcela"]= 5000.0000;
		$retorno["valorGlobal"]= 10000.0000;
		$retorno["dataAssinatura"]= "2024-07-28";
		$retorno["dataVigenciaInicio"]= "2024-07-28";
		$retorno["dataVigenciaFim"]= "2024-07-29";
		//$retorno["identificadorCipi"]= $vocontrato->getCodigoContratoFormatado();
		//$retorno["urlCipi"]= "https://www.sefaz.pe.gov.br/";		
		//$retorno["urlCipi"]= "";
		
		return $retorno;
	}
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
	//$arrayjson = array_merge($arrayjson, acessoPNCP::getArrayUserESenha());
	//$arrayjson = acessoPNCP::getArrayUserESenha();	
	
	$token = getTokenAcesso();
	$retorno = enviarRequisicaoComToken($arrayjson, $token);
	$msg = getStringAposConector($retorno, "message", 1);
	$msg = getStringAposConector($msg, "\":\"", 1);
	//varDumpAdmin($msg);
	//varDumpAdmin($retorno);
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

