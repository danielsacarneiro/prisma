<?php
include_once (caminho_util . "bibliotecaSistemasExternos.php");
include_once (caminho_util . "acessoSistemasExternos.php");

class acessoRemessaTCE extends acessoSistemasExternos{
    static $CD_UJ_TESOURO = 999218;
    //static $CD_UJ_PROFISCO = 999307;
    static $CD_UJ_PROFISCO = 999375;    
    static $CD_UJ_SAD = 999212;
    static $NmmParametroCdUJ_TCE = "CodigoTCE_UJ";
    
    static $FLAG_PRINT_LOG = false;
    
    //static $CD_BLOCO_ASSINATURA_APOST = 1164280;
    static $FLAG_EXECUTAR = true;
        
    //definida no remessaTCE
    //em “Suporte -> Credenciais de Acesso ao Webservice”.
    //a senha precisa ser registrada no remessaTCE em producao e em treinamento
    //para todas as UJ´s utilizadas
    static $SENHA = "Mediterr@neo01_sefaz123";
        
    static $BASE_URL_TREINA = "https://portal.tce.pe.gov.br/remessatcepe-treinamento/services/licontreinamento";
    
    static $BASE_URL_PRODUCAO = "https://portal.tce.pe.gov.br/remessatcepe/services/licon";
    static $CAMINHO_URL_API = "/api";
            
    
    private static function getColecaoCdSistemaPorContrato() {
            return array (
                    static::$CNPJ_SEFAZ_PROFISCO => 2047,
                    static::$CNPJ_SEFAZ_TESOURO => 994,
                    constantes::$CD_OPCAO_NENHUM => 994,
            );
    }
        
    static function getCdSistemaTelaConsulta($vocontrato){
        $cnpj = acessoSistemasExternos::getCNPJPorContrato($vocontrato);
        $retorno = static::getColecaoCdSistemaPorContrato()[$cnpj];        
        return $retorno;
    }
    
    /**
     *
     * @param string $cnpj
     * @param array $parray
     * @return string[]
     */
    static function getColecaoEndPoint($cnpj=null, $array=null){
        return array(
                static::$CD_ENDPOINT_INCLUIR_CONTRATO => "/webservice/contratos",
                static::$CD_ENDPOINT_INCLUIR_TERMO => array("/webservice/termos",static::$CD_METODO_POST),
                static::$CD_ENDPOINT_CONSULTAR_PL => array("/webservice/processo-licitatorios", static::$CD_METODO_GET),
                static::$CD_ENDPOINT_INCLUIR_CONTRATADO => array("/webservice/contratados", static::$CD_METODO_POST),
                static::$CD_ENDPOINT_INCLUIR_DOC_TERMO => array("/webservice/documentos-contratos", static::$CD_METODO_POST),
                static::$CD_ENDPOINT_CONSULTAR_CONTRATO => array("/webservice/contratos", static::$CD_METODO_GET),
                static::$CD_ENDPOINT_ALTERAR_ESTAGIO => array("/webservice/contratos/alterar-estagio", static::$CD_METODO_PUT),
                static::$CD_ENDPOINT_LISTAR_PL => array("/webservice/processo-licitatorios/listar", static::$CD_METODO_GET),
        );
    }
    
    static function getCdUJPorCNPJ($cnpj, $vocontratoinfo = null) {        
        /*if($vocontratoinfo != null){
            $ismater = isMaterContrato($vocontratoinfo);
            if($ismater){
                //so consulta pelo PL quando for MATER
                $procLicExtenso = $vocontratoinfo->procLicitatorio;
            }
        } */       
        if($cnpj == parent::$CNPJ_SAD){
            return acessoRemessaTCE::$CD_UJ_SAD;
        }else if($cnpj == parent::$CNPJ_SEFAZ_PROFISCO){
            return acessoRemessaTCE::$CD_UJ_PROFISCO;
        }else if($cnpj == parent::$CNPJ_SEFAZ_TESOURO){
            return acessoRemessaTCE::$CD_UJ_TESOURO;            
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
    static function getTokenAcesso($registrobanco=null) {
        if($registrobanco == null){
            throw new excecaoAtributoObrigatorio("O registro a publicar é obrigatório para indicar a unidade jurisdicionada.");
        }
        $vocontrato = new vocontrato();
        $vocontrato->getDadosBanco($registrobanco);
        
        $vocontratoinfo = new voContratoInfo();
        $vocontratoinfo->getDadosBanco($registrobanco);
        
        $cnpj = parent::getCNPJPorContrato($vocontrato);
        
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
        return static::isServidorRemessaTCEProducao();//!dominioTabelas::$IS_SERVIDOR_REMESA_TCE_TREIN;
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
        
        /*if($isPRODUCAO){
            if(!dominioTabelas::$IS_VALIDACAO_CERTIFICADO_PNCP_ATIVO){
                throw new excecaoGenerica("ATIVE O CONTROLE DE CERTIFICADO PARA PODER LOGAR EM PRODUCAO!");
            }            
        }*/
        //varDumpAdmin($url);
        return $url;
    }
    
    static function isServidorRemessaTCEProducao(){
        return !dominioTabelas::$IS_SERVIDOR_REMESA_TCE_TREIN;
    }    
    
    static function normalizaDadosAlternativos($vocontratoinfo, $arrayDadosAlternativosTeste){
        //$vocontratoinfo = new voContratoInfo();
        if($arrayDadosAlternativosTeste != null){
            $vocontratoinfo->anoPlContratacaoPNCP = $arrayDadosAlternativosTeste[1];
            $vocontratoinfo->cdPlContratacaoPNCP = $arrayDadosAlternativosTeste[2];
            $vocontratoinfo->cdContratoPNCP = $arrayDadosAlternativosTeste[3];
            $vocontratoinfo->obscomplementar = $arrayDadosAlternativosTeste[4];
            
            if(acessoRemessaTCE::isServidorRemessaTCEProducao()){
                throw new excecaoErroPublicacaoTCE("OPERAÇÃO NÃO PERMITIDA PARA O SERVIDOR PRODUÇÃO!");
            }
        }
    }
    
    /**
     * 
     * @param Array $registro
     * @param INT $cdendpoint
     * @param Array $arrayDadosAlternativosTeste
     * @return number
     * @deprecated DESCONTINUADO APOS A IMPLEMENTACAO DO METODO LISTAR PELO TCE
     * 
     * ${BASE_URL}/api/webservice/processo-licitatorios/incluir-contratos?id=123&unidadeJurisdicionada=999004

ou

${BASE_URL}/api/webservice/processo-licitatorios/incluir-contratos?numero=4&ano=2023&unidadeJurisdicionada=999004

ou

${BASE_URL}/api/webservice/processo-licitatorios/incluir-contratos?numeroModalidade=001&anoModalidade=2024&modalidadeId=6&comissaoContratacao=CPL01&unidadeJurisdicionada=999004

     */
    static function montarArrayJsonPLOutraUJ($registro, $cdendpoint, $arrayDadosAlternativosTeste = null){
        if(!isAtributoValido($cdendpoint)){
            throw new excecaoAtributoObrigatorio("Indicação do EndPoint obrigatória!");
        }
               
        $vocontratoinfo = new voContratoInfo();
        $vocontratoinfo->getDadosBanco($registro);        
        //$cdUJ = static::getCdUJPorCNPJ($cnpj, $vocontratoinfo);                
        //$retorno[acessoRemessaTCE::$NmmParametroCdUJ_TCE] = $retorno["codigoUj"] = $cdUJ;
        
        $cdUJ = acessoRemessaTCE::$CD_UJ_SAD;   
        $pl = $vocontratoinfo->procLicitatorio;
        $arrayexplode = explode(".", $pl);        
        //usa-se o explode para manter o numero de zeros do processo licitatorio, que eh usado no cadastro do pl no remessa
        $numero = $arrayexplode[0];
        //$numero= $vocontratoinfo->vopl->cd;
        $ano= $vocontratoinfo->vopl->ano;
        
        //indica o endpoint que deve ser chamado
        $arrayendpoint = array($cdendpoint);
        
        //indica o endpoint a utilizar
        $url = $array = acessoSistemasExternos::getArrayUrlEndPoint(null, $arrayendpoint, static::getColecaoEndPoint());
        if(is_array($url)){
            $url = $array[0];
            $metodo = $array[1];
            $retorno["metodo"]= $metodo;
        }
        
        //aparantemente, o numero tem que ser enviado como inteiro na querystring
        $numero = intval($numero);
        $url .= "?numero=$numero&ano=$ano&unidadeJurisdicionada=$cdUJ&codigoUj=$cdUJ";
        $retorno["url"]= $url;
        //$retorno["codigoUj"] = "'$cdUJ'";
        $retorno[acessoRemessaTCE::$NmmParametroCdUJ_TCE] = $retorno["codigoUj"] = $cdUJ;
        
        return $retorno;
    }
    
    static function montarArrayJsonConsultaContrato($registro, $cnpj, $cdendpoint, $arrayDadosAlternativosTeste = null){
        if(!isAtributoValido($cdendpoint)){
            throw new excecaoAtributoObrigatorio("Indicação do EndPoint obrigatória!");
        }
        
        $vocontrato = new vocontrato();
        $vocontrato->getDadosBanco($registro);
        $idMater = $registro[filtroManterContrato::$NmColIdRemessaTCEMater];
        if(!isAtributoValido($idMater)){
            throw new excecaoAtributoObrigatorio("Indicação do id.Remessa do Mater obrigatória!");
        }        
                
        $cdUJ = static::getCdUJPorCNPJ($cnpj);
        $retorno[acessoRemessaTCE::$NmmParametroCdUJ_TCE] = $retorno["codigoUj"] = $cdUJ;        
        
        //indica o endpoint que deve ser chamado
        $arrayendpoint = array($cdendpoint);
        
        //indica o endpoint a utilizar
        $url = $array = acessoSistemasExternos::getArrayUrlEndPoint($cnpj, $arrayendpoint, static::getColecaoEndPoint($cnpj));
        if(is_array($url)){
            $url = $array[0];
            $metodo = $array[1];
            $retorno["metodo"]= $metodo;
        }
        
        //aparantemente, o numero tem que ser enviado como inteiro na querystring
        $numero = intval($idMater);
        $url .= "?id=$numero&unidadeJurisdicionada=$cdUJ";
        $retorno["url"]= $url;
        
        return $retorno;
    }
    
    static function montarArrayJsonPL($registro, $cnpj, $cdendpoint, $cdUJConsultaAlternativa =null, $arrayDadosAlternativosTeste = null){
        if(!isAtributoValido($cdendpoint)){
            throw new excecaoAtributoObrigatorio("Indicação do EndPoint obrigatória!");
        }
        
        $vocontrato = new vocontrato();
        $vocontrato->getDadosBanco($registro);
        
        $vocontratoinfo = new voContratoInfo();
        $vocontratoinfo->getDadosBanco($registro);
        
        $cdUJ = static::getCdUJPorCNPJ($cnpj, $vocontratoinfo); 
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
        $url = $array = acessoSistemasExternos::getArrayUrlEndPoint($cnpj, $arrayendpoint, static::getColecaoEndPoint($cnpj));
        if(is_array($url)){
            $url = $array[0];
            $metodo = $array[1];
            $retorno["metodo"]= $metodo;
        }       
        
        //aparantemente, o numero tem que ser enviado como inteiro na querystring
        $numero = intval($numero);
        if(!isAtributoValido($cdUJConsultaAlternativa)){
            $cdUJConsultaAlternativa = $cdUJ;
        }
        $url .= "?numero=$numero&ano=$ano&unidadeJurisdicionada=$cdUJConsultaAlternativa";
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
        
        $temATA = isContratoARP($vocontratoinfo);        
        if($temATA){
            $voARP = new voARP();
            $voARP->getDadosBanco($registro); 
            
            $vogestor = new vogestor();
            $vogestor->getDadosBanco($registro);            
        }        
        
        acessoRemessaTCE::normalizaDadosAlternativos($vocontratoinfo, $arrayDadosAlternativosTeste);
                
        $cdUJ = static::getCdUJPorCNPJ($cnpj);
        $retorno[acessoRemessaTCE::$NmmParametroCdUJ_TCE] = $retorno["codigoUj"] = $cdUJ;
        $retorno["unidadeJurisdicionada"]= $cdUJ;
        
        //PNCP considera aditivo : ADITIVO, TERMO DE RESCISAO OU APOSTILAMENTO
        $isAditivo = isAditivoSistemasExternos($vocontrato); 
        $inCaracteristicas = $vocontrato->inCaracteristicas;
        $isacrecimoOUsupress = existePeloMenosUmItemNoArrayOuString(array_keys(dominioCaracteristicasContrato::getColecaoAlteraQuantidade()), $inCaracteristicas);
        $isModVigencia = existePeloMenosUmItemNoArrayOuString(array_keys(dominioCaracteristicasContrato::getColecaoAlteraVigencia()), $inCaracteristicas);
        $isAlteraVlUnitario = existePeloMenosUmItemNoArrayOuString(array_keys(dominioCaracteristicasContrato::getColecaoAlteraVLUnitario()), $inCaracteristicas);
        
        $objeto = $vocontrato->objeto;
        $anoContrato = intval($vocontrato->anoContrato);
                
        //indica o endpoint que deve ser chamado
        $arrayendpoint = array($cdendpoint);
        //$url = "/v1/orgaos/$cnpj/contratos";
        if($isAditivo){
            /*$dtconsultatermoanterior = somarOuSubtrairDias($vocontrato->dtVigenciaInicial, 1, "-");
            $colecao = getContratoVigentePorData($vocontrato, $dtconsultatermoanterior);
            $vocontratotermoanterior = new vocontrato();
            $vocontratotermoanterior->getDadosBanco($colecao[0]);
            $qualificacaoFornecedor = intval($vocontratotermoanterior->cdPessoaContratada) != intval($vocontrato->cdPessoaContratada);*/            
            
            $retorno["contratoId"]= $registro[filtroManterContrato::$NmColIdRemessaTCEMater];
            $retorno["tipoTermoContratoId"]= dominioTpTermoContratoSistemasExternos::getTipoTermo($vocontrato); //Código da tabela de domínio Tipo de termo de contrato
            $retorno["numeroTermo"]= static::getNumeroTermo($vocontrato);
            $retorno["fundamentoLegal"]= $vocontrato->fundamentacaoLegal;
            $retorno["objetoTermo"]= $objeto;
            $retorno["valorContrato"]= $vocontrato->vlGlobalSQL;//10000.0000;
            $retorno["dataAssinaturaTermo"]= $vocontrato->dtAssinaturaSQL;//"2024-07-28";
            $retorno["dataInicioVigenciaContrato"]= $vocontrato->dtVigenciaInicialSQL;//"2024-07-28";
            $retorno["dataFimVigenciaContrato"]= $vocontrato->dtVigenciaFinalSQL;//"2024-07-29";
            
            $vodoc = new voDocumento();
            $vodoc->getDadosBanco($registro);
            
            $endereco = $vodoc->getEnderecoFisico();
            //varDumpAdmin($endereco);
            
            $nomearquivo = $vodoc->link;
            $arquivotermo["nome"] = $nomearquivo;
            $arquivotermo["contentType"] = "application/pdf";
            $conteudoarquivo = lerConteudoArquivoLocal($endereco);
            $conteudoarquivo = base64_encode($conteudoarquivo);
            //varDumpAdmin($conteudoarquivo);            
            
            //throw new excecaoErroPublicacaoSistemasExternos($conteudoarquivo);
            $arquivotermo["conteudo"] = $conteudoarquivo;
            $retorno["arquivoTermo"]= $arquivotermo;
                        
            /*$retorno["qualificacaoAcrescimoSupressao"]= $isacrecimoOUsupress;
            $retorno["qualificacaoVigencia"]= $isModVigencia;
            $retorno["qualificacaoFornecedor"]= $qualificacaoFornecedor; //Identifica se o termo aditivo terá alteração do fornecedor
            $retorno["qualificacaoReajuste"]= $isAlteraVlUnitario;
            $retorno["qualificacaoInformativo"]= true; //Identifica se o termo aditivo tem alguma observação ???? QUALQUER TERMOADITIVO TEM OBS ORA!!*/
            
        }else{
            if($temATA){
                //varDumpAdmin($vocontratoinfo->voarp->vopl);
                
                //throw new excecaoGenerica("ERRO MONITORADO: informar ao Excelentissimo o cadastro no Remessa de MATER de ARP!");
                $arrayPL["regramentoId"] = $vocontratoinfo->cdRegramentoPL;
                $arrayPL["cnpjOrgao"] = $vogestor->numdoc;
                $arrayPL["numeroProcesso"] = $vocontratoinfo->vopl->cd;
                $arrayPL["anoProcesso"] = $vocontratoinfo->vopl->ano;
                
                $arrayPL["modalidadeId"] = $vocontratoinfo->cdModalidadePLTCE;
                //varDumpAdmin($vocontratoinfo->vopl->numModalidade);
                $arrayPL["numeroModalidade"] = $vocontratoinfo->vopl->numModalidade;
                $arrayPL["anoModalidade"] = $vocontratoinfo->vopl->ano;
                
                $arrayPL["numeroARP"] = $vocontratoinfo->voarp->cd;
                $arrayPL["anoARP"] = $vocontratoinfo->voarp->ano;                
                $arrayPL["dataInicioVigenciaARP"] = $vocontratoinfo->voarp->dtVigenciaInicio;
                $arrayPL["dataFimVigenciaARP"] = $vocontratoinfo->voarp->dtVigenciaFim;
                $retorno["processoLicitatorioExterno"]= $arrayPL;
                
                /*"processoLicitatorioExterno":{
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
                "dataFimVigenciaARP": "2024-12-02" }*/
                        
            }
            $retorno["objetoContrato"]= $objeto;
            $numeroTermo = complementarZerosAEsquerda($vocontrato->cdContrato);            
            $isEspecieTAC = $vocontrato->cdEspecie == dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_TERMOAJUSTE;
            if($isEspecieTAC){
                $numeroTermo.= ".".$vocontrato->sqEspecie;
            }            
            $retorno["numero"]= $numeroTermo;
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
        
        $retorno["processoLicitatorioId"]= $registro["id"];
        $tpcontrato = dominioRemessaTCETpContrato::getTpInstrumentoJuridico($vocontrato, $voARP);
        /*if($temATA){
            throw new excecaoGenerica("Ausente indicação de contrato de ARP Participante ou por adesão");
        }*/
        $retorno["tipoContratoId"]= intval($tpcontrato);        
        $retorno["ano"]= $anoContrato;
        
        //dominioClassificacaoContratoRemessaTCE::validarChave($vocontratoinfo->cdClassificacao);        
        $retorno["naturezaId"]= dominioClassificacaoContratoRemessaTCE::getIdNatureza($vocontratoinfo);
        //classificacao apenas para obras ver manual de integracao pagina 8 dominio classificacao do objeto
        $retorno["classificacaoId"]= $vocontratoinfo->cdClasseObjeto;
        $retorno["dataAssinatura"]= $vocontrato->dtAssinaturaSQL;//"2024-07-28";
        $retorno["dataInicioVigencia"]= $vocontrato->dtVigenciaInicialSQL;//"2024-07-28";
        $retorno["dataFimVigencia"]= $vocontrato->dtVigenciaFinalSQL;//"2024-07-29";
        
        $prazoindeterminado = !isAtributoValido($vocontrato->dtVigenciaFinalSQL);
        if($prazoindeterminado){
            throw new excecaoAtributoObrigatorio("Confirmar se o contrato é por prazo indeterminado!");
        }
        $retorno["prazoIndeterminado"]= $prazoindeterminado; 
        $fiscaldoc = $registro[filtroManterContratoInfo::$NmColDocFiscal];
        
        $vlglobal = $vocontrato->vlGlobalSQL;
        if(!isAtributoValido($vlglobal)){
            $vlglobal = 0.0000;
        }
        
        $retorno["fiscaisContratos"]= array($fiscaldoc); 
        $retorno["urlTransparencia"]= "https://www.sefaz.pe.gov.br/Transparencia/transparencia%20ativa/licitacoes-contratos-e-fornecedores/Paginas/Mapa-de-Contratos.aspx";

        $retorno["valorGlobal"]= $vlglobal;//10000.0000;
        $retorno["valorRepassado"]= $vlglobal;//10000.0000;
                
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
        $url = $array = acessoSistemasExternos::getArrayUrlEndPoint($cnpj, $arrayendpoint, static::getColecaoEndPoint($cnpj));        
        if(is_array($url)){
            $url = $array[0];
            $metodo = $array[1];
            $retorno["metodo"]= $metodo;
        }
        
        $retorno["url"]= $url;
        
        return $retorno;
    }
    
    /**
     * Monta um array JSON para envio de arquivo Excel via API.
     *
     * @param array  $fileUploadData Dados do arquivo de upload, tipicamente de $_FILES['nomeDoCampoDoArquivo'].
     * Espera chaves como 'tmp_name', 'name', 'type', 'error', 'size'.
     * @param int    $contratoId O ID do contrato a ser associado.
     * @param string $unidadeJurisdicionada A unidade jurisdicionada.
     * @return string|false Uma string JSON formatada ou false em caso de erro.
     */
    function montarJsonExcelUpload(array $fileUploadData, int $contratoId, string $unidadeJurisdicionada): string|false
    {
        // 1. Validar o arquivo de upload
        if (!isset($fileUploadData['tmp_name']) || $fileUploadData['error'] !== UPLOAD_ERR_OK) {
            // Pode-se detalhar mais o erro:
            // if ($fileUploadData['error'] === UPLOAD_ERR_NO_FILE) return false; // Nenhum arquivo enviado
            // if ($fileUploadData['error'] === UPLOAD_ERR_INI_SIZE) return false; // Tamanho excede php.ini
            // ...
            error_log("Erro no upload do arquivo: " . ($fileUploadData['error'] ?? 'Desconhecido'));
            return false; // Retorna false se houver erro no upload
        }
        
        // 2. Verificar se é um tipo de arquivo Excel (opcional, mas recomendado)
        //    CUIDADO: Content-Type pode ser facilmente falsificado.
        //    Uma verificação mais robusta envolveria a leitura do "magic number" do arquivo.
        $allowedMimeTypes = [
                'application/vnd.ms-excel', // .xls
                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', // .xlsx
                'application/csv', // Opcional: Se aceitar CSV como "Excel"
                'text/csv'         // Opcional: Se aceitar CSV como "Excel"
        ];
        
        if (!in_array($fileUploadData['type'], $allowedMimeTypes)) {
            error_log("Tipo de arquivo não permitido: " . $fileUploadData['type']);
            return false; // Tipo de arquivo não é Excel
        }
        
        // 3. Ler o conteúdo do arquivo
        $fileContent = file_get_contents($fileUploadData['tmp_name']);
        if ($fileContent === false) {
            error_log("Erro ao ler o conteúdo do arquivo temporário: " . $fileUploadData['tmp_name']);
            return false; // Erro ao ler o arquivo
        }
        
        // 4. Codificar o conteúdo do arquivo em Base64
        $conteudoBase64 = base64_encode($fileContent);
        
        // 5. Montar o array de dados no formato JSON desejado
        $data = [
                "contratoId"         => $contratoId,
                "unidadeJurisdicionada" => $unidadeJurisdicionada,
                "nomeArquivo"        => $fileUploadData['name'],
                "arquivoContentType" => $fileUploadData['type'],
                "conteudo"           => $conteudoBase64
        ];
        
        // 6. Converter o array para string JSON
        // JSON_UNESCAPED_SLASHES e JSON_PRETTY_PRINT (para legibilidade) são opcionais.
        // Em produção, JSON_UNESCAPED_SLASHES geralmente é suficiente.
        $jsonOutput = json_encode($data, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
        
        if (json_last_error() !== JSON_ERROR_NONE) {
            error_log("Erro ao codificar JSON: " . json_last_error_msg());
            return false; // Erro ao codificar JSON
        }
        
        return $jsonOutput;
    }
    
    static function getFuncao(){
        return constantes::$CD_FUNCAO_PUBLICAR_TCE;
    }
    
    static function getJSONBasico($cnpj){
        $cdUJ = acessoRemessaTCE::getCdUJPorCNPJ($cnpj);
        $retorno[acessoRemessaTCE::$NmmParametroCdUJ_TCE] = $cdUJ;
        return $retorno;
    } 
     
    /**
     * 
     * @param string $token
     * @param string $cnpj
     * @param vocontrato $vocontrato
     * @param string $estagioId
     * @param string $justificativa
     * @param boolean $levantarExcecao
     * @return string
     */
    static function alterarEstagioInstrumentoJuridico($token, $cnpj, $vocontrato, $estagioId, $justificativa, $levantarExcecao=true){
        /*
        Endpoint ${BASE_URL}/api/webservice/contratos/alterar-estagio        
        Método HTTP PUT
        Exemplo de payload
        {
          "id": 456,
          "unidadeJurisdicionada": "999004",
          "estagioContratoId": 3,
          "justificativa": "Instrumento jurídico suspenso por decisão…"
        }
        */
        
        $contratoId = $vocontrato->idRemessaTCE;
        $array = acessoRemessaTCE::getArrayUrlEndPoint($cnpj, array(static::$CD_ENDPOINT_ALTERAR_ESTAGIO));
        
        $url = $array[0];
        $metodo = $array[1];
        
        $retorno = static::getJSONBasico($cnpj);
        $retorno["metodo"]= $metodo;
        $retorno["url"]= $url;
        $retorno["id"] = $contratoId;
        $retorno["contratoId"] = $contratoId; 
        $retorno["unidadeJurisdicionada"] = static::getCdUJPorCNPJ($cnpj);
        $retorno["estagioContratoId"] = $estagioId;
        $retorno["justificativa"] = $justificativa;
        
        $retorno = envioRequisicaoSistemasExternos(array($token, $cnpj, $retorno, static::getFuncao()), $levantarExcecao);        
        return $retorno;
    }
    
    /**
     * 
     * @param string $token
     * @param string $cnpj
     * @param string $contratoId
     * @param string $numdoc
     * @param boolean $levantarExcecao
     * @return string
     */
    static function inserirDocumentoInstrumentoJuridico($token, $cnpj, $vocontrato, $vodoc, $descricaoarquivo=null, $levantarExcecao=true){        
        /*
         Inserir Documento no Instrumento Jurídico
         Endpoint
         ${BASE_URL}/api/webservice/documentos-contratos
         Método HTTP
         POST
         Exemplo de payload
         {
         "contratoId": 456,
         "unidadeJurisdicionada": "999004",
         "tipoDocumentoId": 6,
         "descricao": "Exemplo de descrição do documento...",
         "nomeArquivo": "nomeArquivo.pdf",
         "arquivoContentType": "application/pdf",
         "conteudo": "JVBERi0xLjQKJeLjz9MKNCAwIG9iaiA8PC9MZW..."
         }*/
                 
        $contratoId = $vocontrato->idRemessaTCE;
        $array = acessoRemessaTCE::getArrayUrlEndPoint($cnpj, array(static::$CD_ENDPOINT_INCLUIR_DOC_TERMO));
                
        $url = $array[0];
        $metodo = $array[1];
        
        $retorno = static::getJSONBasico($cnpj);
        $retorno["metodo"]= $metodo;
        $retorno["url"]= $url;
        $retorno["contratoId"] = $contratoId;
        $retorno["unidadeJurisdicionada"] = static::getCdUJPorCNPJ($cnpj);
        $retorno["tipoDocumentoId"] = dominioTpDocumentoTermoSistemasExternos::getTipoDocumento($vocontrato);
        $retorno["descricao"] = $descricaoarquivo;
        
        $retorno = incluirArrayDocumentoSistemasExternos($retorno, $vodoc);
        
        //varDumpAdmin($retorno);
        
        $retorno = envioRequisicaoSistemasExternos(array($token, $cnpj, $retorno, static::getFuncao()), $levantarExcecao);
        
        return $retorno;
    }
    
    static function inserirContratadoTermo($token, $cnpj, $contratoId, $numdoc, $levantarExcecao=true){
        
        /*{
            "contratoId": 456,
            "unidadeJurisdicionada": "999004",
            "tipoContratadoId":"PJ",
            "cnpj":"10000000000005"
        }*/
        
        $tpdoc = documentoPessoa::getTpDocSemMascara($numdoc);
        $tpPessoaContratada = documentoPessoa::getTpPessoa($tpdoc);        
        
        $array = acessoRemessaTCE::getArrayUrlEndPoint($cnpj, array(static::$CD_ENDPOINT_INCLUIR_CONTRATADO));
        $url = $array[0];
        $metodo = $array[1];
        
        $retorno = static::getJSONBasico($cnpj);
        $retorno["metodo"]= $metodo;        
        $retorno["url"]= $url;      
        $retorno["contratoId"] = $contratoId;
        $retorno["unidadeJurisdicionada"] = static::getCdUJPorCNPJ($cnpj);
        $retorno["tipoContratadoId"] = $tpPessoaContratada;
        
        $cd_doc = "cnpj";
        if($tpdoc == dominioTpDOCPessoa::$CD_TPDOC_CPF){
            $cd_doc = "cpf";
        }
        $retorno[$cd_doc] = $numdoc;
               
        
        $retorno = envioRequisicaoSistemasExternos(array($token, $cnpj, $retorno, static::getFuncao()), $levantarExcecao);
        
        return $retorno;
    }
    
    /** 
     * @param vocontrato $vocontrato
     * @return string
     */
    static function getNumeroTermo($vocontrato){
        if(!isAtributoValido($vocontrato->cdEspecie)){
            throw new excecaoAtributoInvalido("Campo Cd.Especie contrato nao pode ser nulo!");
        }
        if(!isAtributoValido($vocontrato->sqEspecie)){
            throw new excecaoAtributoInvalido("Campo Sq.Especie contrato nao pode ser nulo!");
        }
        if(!isAtributoValido($vocontrato->dtAssinatura)){
            throw new excecaoAtributoInvalido("Campo Dt.Assinatura contrato nao pode ser nulo!");
        }
        $retorno = $vocontrato->cdEspecie . '.' . complementarZerosAEsquerda($vocontrato->sqEspecie) . "/" . getAnoData($vocontrato->dtAssinatura);
        return $retorno;
    }    
}
