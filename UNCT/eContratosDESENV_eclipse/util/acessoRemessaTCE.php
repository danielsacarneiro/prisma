<?php
include_once (caminho_util . "bibliotecaPNCP.php");

class acessoRemessaTCE{
    static $CD_UJ_TESOURO = 999218;
    static $CD_UJ_PROFISCO = 999307;
    static $NmmParametroCdUJ_TCE = "CodigoTCE_UJ";
    
    static $FLAG_PRINT_LOG = false;
    
    //static $CD_BLOCO_ASSINATURA_APOST = 1164280;
    static $FLAG_EXECUTAR = true;
        
    //definida no remessaTCE
    //em “Suporte -> Credenciais de Acesso ao Webservice”.
    //a senha precisa ser registrada no remessaTCE em producao e em treinamento
    //para todas as UJ´s utilizadas
    static $SENHA = "CarbeiroMediterr@neo01";
        
    static $BASE_URL_TREINA = "https://portal.tce.pe.gov.br/remessatcepe-treinamento/services/licontreinamento";
    
    static $BASE_URL_PRODUCAO = "https://portal.tce.pe.gov.br/remessatcepe/services/licon";
    static $CAMINHO_URL_API = "/api";
    
    //ENDPOINTS DE ACESSO URL
    static $CD_ENDPOINT_INCLUIR_CONTRATO = 1;
    static $CD_ENDPOINT_INCLUIR_TERMO = 2;
    static $CD_ENDPOINT_RETIFICAR_CONTRATO = 3;
    static $CD_ENDPOINT_RETIFICAR_TERMO = 4;
    static $CD_ENDPOINT_CONSULTAR_PL = 5;
        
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
                static::$CD_ENDPOINT_INCLUIR_CONTRATO => "/webservice/contratos",
                static::$CD_ENDPOINT_CONSULTAR_PL => array("/webservice/processo-licitatorios", acessoPNCP::$CD_METODO_GET),
        );
    }
    
    static function getCdUJPorCNPJ($cnpj) {
        if($cnpj == acessoPNCP::$CNPJ_SEFAZ_PROFISCO){
            return acessoRemessaTCE::$CD_UJ_PROFISCO;
        }else if($cnpj == acessoPNCP::$CNPJ_SEFAZ_PROFISCO){
            return acessoRemessaTCE::$CD_UJ_PROFISCO;            
        }
        
        throw new excecaoErroPublicacaoTCE("Unidade jurisdicionada não encontrada para o CNPJ '$cnpj' .");
    }    
    
    /**
     * Tipo de Autenticação: OAuth 2.0
     URL: https://portal.tce.pe.gov.br/auth/realms/sistemas/protocol/openid-connect/token
     Client ID: licon
     Client Secret: 95f411e1-0793-4ad5-981f-1381d73eb480
     Usuário: CNPJ da Unidade Jurisdicionada informado no Sistema de Cadastro de UJ
     Senha: Chave definida no RemessaTCEPE pelo Gerenciador do sistema no ambiente de produção
     
     * @param boolean $isPNCP
     * @return string
     */
    static function getTokenAcesso($registrobanco) {
        $vocontrato = new vocontrato();
        $vocontrato->getDadosBanco($registrobanco);
        $tpcontrato = $vocontrato->tipo;
        $fonte = dominioTipoFonteRecurso::getTpFontePorTpContrato($tpcontrato);        
        $cnpj = acessoPNCP::getCNPJPorFonte($fonte);
        
        // --- INFORMAÇÕES DE AUTENTICAÇÃO (SUBSTITUA PELOS VALORES REAIS) ---
        $token_url = 'https://portal.tce.pe.gov.br/auth/realms/sistemas/protocol/openid-connect/token';
        $client_id       = 'licon';
        $client_secret   = '95f411e1-0793-4ad5-981f-1381d73eb480';
        $username        = $cnpj; // Substitua pelo CNPJ da Unidade Jurisdicionada
        $password        = acessoRemessaTCE::$SENHA; // Substitua pela Chave definida no RemessaTCEPE
        
        // --- DADOS DO PAYLOAD PARA A REQUISIÇÃO POST ---
        $payload = [
                'grant_type'    => 'password',
                'client_id'     => $client_id,
                'client_secret' => $client_secret,
                'username'      => $username,
                'password'      => $password,
        ];
        
        return static::getRequisicaoTCE($payload, $token_url);
    }
    
    /**     
     * @return string
     */
    static function getRequisicaoTCE($payload, $url, $token=null) {        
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
    
    static function isServidorProducao(){
        return !dominioTabelas::$IS_SERVIDOR_REMESA_TCE_TREIN;
    }
    
    static function getLinkServidor(){
        $baseurl = acessoRemessaTCE::$BASE_URL_TREINA;
        $isPRODUCAO = STATIC::isServidorProducao();
        if($isPRODUCAO){
            $baseurl = acessoRemessaTCE::$BASE_URL_PRODUCAO;
        }
        return $baseurl;
    }
    
    static function getServidorAPI($arrayparam, $url=null){
        $islogin = $arrayparam[0];
        $cnpj = $arrayparam[1];

        $baseurl = acessoRemessaTCE::$BASE_URL_TREINA;
        $isPRODUCAO = STATIC::isServidorProducao();
        if($isPRODUCAO){
            $baseurl = acessoRemessaTCE::$BASE_URL_PRODUCAO;
        }
        $SERVER = $baseurl . acessoRemessaTCE::$CAMINHO_URL_API;
        
        if($islogin){
            $url = "/v1/usuarios/login";
        }else if(!isAtributoValido($url)){
            //vai pra contratos
            $url = "/v1/orgaos/$cnpj/contratos";
            throw new excecaoGenerica("ERRO MONITORADO - ver a possibilidade de remover essa linha!");
        }
        
        $url = $SERVER . $url;
        
        if($isPRODUCAO){
            if(!dominioTabelas::$IS_VALIDACAO_CERTIFICADO_PNCP_ATIVO){
                throw new excecaoGenerica("ATIVE O CONTROLE DE CERTIFICADO PARA PODER LOGAR EM PRODUCAO!");
            }
            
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
            
            if(acessoRemessaTCE::isServidorPNCPProducao()){
                throw new excecaoErroPublicacaoTCE("OPERAÇÃO NÃO PERMITIDA PARA O SERVIDOR PRODUÇÃO!");
            }
        }
    }
    
    static function montarArrayJsonPL($registro, $cnpj, $cdendpoint, $arrayDadosAlternativosTeste = null){
        if(!isAtributoValido($cdendpoint)){
            throw new excecaoAtributoObrigatorio("Indicação do EndPoint obrigatória!");
        }
        
        $vocontrato = new vocontrato();
        $vocontrato->getDadosBanco($registro);
        
        $vocontratoinfo = new voContratoInfo();
        $vocontratoinfo->getDadosBanco($registro);
        
        $cdUJ = static::getCdUJPorCNPJ($cnpj);
        $retorno[acessoRemessaTCE::$NmmParametroCdUJ_TCE] = $retorno["codigoUj"] = $cdUJ;
        
        $retorno["unidadeJurisdicionada"]= $cdUJ;        
        $retorno["numero"]= $vocontratoinfo->vopl->cd;
        $retorno["ano"]= $vocontratoinfo->vopl->ano;
                
        $pl = $vocontratoinfo->procLicitatorio;
        $arrayexplode = explode(".", $pl);
        
        //usa-se o explode para manter o numero de zeros do processo licitatorio, que eh usado no cadastro do pl no remessa
        $numero = $arrayexplode[0];
        //$numero= $vocontratoinfo->vopl->cd;
        $ano= $vocontratoinfo->vopl->ano;        
        
        //indica o endpoint que deve ser chamado
        $arrayendpoint = array($cdendpoint);
        
        //indica o endpoint a utilizar
        $url = $array = acessoPNCP::getArrayUrlEndPoint($cnpj, $arrayendpoint, static::getColecaoEndPoint($cnpj));
        if(is_array($url)){
            $url = $array[0];
            $metodo = $array[1];
            $retorno["metodo"]= $metodo;
        }       
        
        $url .= "?numero=$numero&ano=$ano&unidadeJurisdicionada=$cdUJ";
        $retorno["url"]= $url;
        
        return $retorno;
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
        
        acessoRemessaTCE::normalizaDadosAlternativos($vocontratoinfo, $arrayDadosAlternativosTeste);
                
        $cdUJ = static::getCdUJPorCNPJ($cnpj);
        $retorno[acessoRemessaTCE::$NmmParametroCdUJ_TCE] = $retorno["codigoUj"] = $cdUJ;
        $retorno["unidadeJurisdicionada"]= $cdUJ;
        
        //PNCP considera aditivo : ADITIVO, TERMO DE RESCISAO OU APOSTILAMENTO
        $isAditivoPNCP = isAditivoPNCP($vocontrato);
        $inCaracteristicas = $vocontrato->inCaracteristicas;
        $isacrecimoOUsupress = existePeloMenosUmItemNoArrayOuString(array_keys(dominioCaracteristicasContrato::getColecaoAlteraQuantidade()), $inCaracteristicas);
        $isModVigencia = existePeloMenosUmItemNoArrayOuString(array_keys(dominioCaracteristicasContrato::getColecaoAlteraVigencia()), $inCaracteristicas);
        $isAlteraVlUnitario = existePeloMenosUmItemNoArrayOuString(array_keys(dominioCaracteristicasContrato::getColecaoAlteraVLUnitario()), $inCaracteristicas);
        
        $objeto = $vocontrato->objeto;
        $anoContrato = intval($vocontrato->anoContrato);
        
        $temATA = isContratoARP($vocontratoinfo);        
        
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
            
        }else{
            $retorno["objetoContrato"]= $objeto;
            $retorno["numero"]= getCodigoContratoPNCP($vocontrato);
        }
        
        /*
          "processoLicitatorioId": 25,
  "unidadeJurisdicionada": "999004",
  "unidadeOrcamentaria": null,
  "tipoContratoId": 1,
  "numero": "1",
  "ano": 2024,
  "naturezaId": 7,
  "classificacaoId": 3,
  "dataAssinatura": "2024-05-02",
  "dataInicioVigencia": "2024-05-02",
  "dataFimVigencia": "2025-05-02",
  "prazoIndeterminado": false,
  "fiscaisContratos": ["00000000272"],
  "urlTransparencia": "https://sistemas.tce.pe.gov.br/remessa/ij/contrato/1/2024/",
  "valorGlobal": 10000.0000,
  "valorRepassado": null,
  "receita": false,
  "oss": false,
  "objetoContrato": "objeto",
  "processoLicitatorioExterno":{
    "regramentoId": 1,
    "modalidadeId": 1,
    "numeroProcesso": "001",
    "anoProcesso": 2023,
    "numeroModalidade": "001",
    "anoModalidade": 2023,
    "numeroARP": "001",
    "anoARP": 2023,
    "cnpjOrgao": "00414607000118",
    "dataInicioVigenciaARP": "2023-12-02",
    "dataFimVigenciaARP": "2024-12-02"

         */
        
        $contratacaoPLPNCP = $vocontratoinfo->plContratacaoPNCP;
        $arraydados = getArrayDadosPorNumeroPNCP($contratacaoPLPNCP, false);
        $cnpjcompra = $arraydados[0];
        $anocompra = intval($vocontratoinfo->anoPlContratacaoPNCP);
        $sqcompra = intval($vocontratoinfo->cdPlContratacaoPNCP);
        
        //para o caso de haver cnpj alternativo informado
        if($arrayDadosAlternativosTeste != null){
            $cnpjcompra = $arrayDadosAlternativosTeste[0];
        }
        
        $retorno["processoLicitatorioId"]= 1;
        $tpcontrato = dominioRemessaTCETpContrato::$CD_CONTRATO;
        if($temATA){
            $tpcontrato = dominioRemessaTCETpContrato::$CD_CONTRATO;
            throw new excecaoGenerica("Ausente indicação de contrato de ARP Participante ou por adesão");
        }
        $retorno["tipoContratoId"]= intval($tpcontrato);        
        $retorno["ano"]= $anoContrato;
        
        dominioClassificacaoContratoRemessaTCE::validarChave($vocontratoinfo->cdClassificacao);        
        $retorno["naturezaId"]= intval($vocontratoinfo->cdClassificacao);
        //classificacao apenas para obras ver manual de integracao pagina 8 dominio classificacao do objeto
        $retorno["classificacaoId"]= "";
        $retorno["dataAssinatura"]= $vocontrato->dtAssinaturaSQL;//"2024-07-28";
        $retorno["dataInicioVigencia"]= $vocontrato->dtVigenciaInicialSQL;//"2024-07-28";
        $retorno["dataFimVigencia"]= $vocontrato->dtVigenciaFinalSQL;//"2024-07-29";
        
        $prazoindeterminado = !isAtributoValido($vocontrato->dtVigenciaFinalSQL);
        if($prazoindeterminado){
            throw new excecaoAtributoObrigatorio("Confirmar se o contrato é por prazo indeterminado!");
        }
        $retorno["prazoIndeterminado"]= $prazoindeterminado; 
        $fiscaldoc = $registro[filtroManterContratoInfo::$NmColDocFiscal];
        
        $retorno["fiscaisContratos"]= array($fiscaldoc); 
        $retorno["urlTransparencia"]= "https://www.sefaz.pe.gov.br/Transparencia/transparencia%20ativa/licitacoes-contratos-e-fornecedores/Paginas/Mapa-de-Contratos.aspx";
        $retorno["valorGlobal"]= $vocontrato->vlGlobalSQL;//10000.0000;
        $retorno["receita"]= false;
        $retorno["oss"]= false;
        
        /*$retorno["processoLicitatorioExterno"]= array(
                "numeroProcesso" => "001",
                "anoProcesso"=> 2023,                
        );*/

        
        $doc = $registro[vopessoa::$nmAtrDoc];
        $nomepessoa = $registro[vopessoa::$nmAtrNome];
        $tpdoc = documentoPessoa::getTpDocSemMascara($doc);
        $tppessoa = dominioTpDOCPessoa::getTpPessoa($tpdoc);
        
        $retorno["niFornecedor"]= $doc;
        $retorno["tipoPessoaFornecedor"]= $tppessoa;//"PJ";
        $retorno["nomeRazaoSocialFornecedor"]= $nomepessoa;
        
        //indica o endpoint a utilizar
        $url = $array = acessoPNCP::getArrayUrlEndPoint($cnpj, $arrayendpoint, static::getColecaoEndPoint($cnpj));        
        if(is_array($url)){
            $url = $array[0];
            $metodo = $array[1];
            $retorno["metodo"]= $metodo;
        }
        
        $retorno["url"]= $url;
        
        return $retorno;
    }
}
