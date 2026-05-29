<?php
include_once (caminho_util . "bibliotecaSistemasExternos.php");
include_once (caminho_util . "acessoSistemasExternos.php");
include_once (caminho_util . "stdClassAcessoSistemasExternos.php");
include_once (caminho_util . "stdClassManterSistemasExternos.php");

class acessoPNCP extends acessoSistemasExternos{
    static $FLAG_PRINT_LOG = false;
    static $IS_VALIDACAO_CERTIFICADO_PNCP_ATIVO = true;
    static $IS_SERVIDOR_PNCP_TREIN = false;
    
    //static $CD_BLOCO_ASSINATURA_APOST = 1164280;
    static $FLAG_EXECUTAR = true;
    //a unidade eh recuperada na area de trabalho do gestor no PNCP em gestao de orgao
    //foi utilizada a unidade da secretaria da fazenda conforme consta no cadastro
    static $CD_UNIDADE_ADM_PNCP = 2073;
        
    static $BASE_URL_TREINA = "https://treina.pncp.gov.br";    
    static $BASE_URL_PRODUCAO = "https://pncp.gov.br";
    
    static $CAMINHO_URL_API = "/api/pncp";
    
    /*$url = "https://treina.pncp.gov.br/api/pncp/v1/orgaos/10572014000133/compras/2025/74";
     $url = "https://treina.pncp.gov.br/api/consulta/v1/orgaos/10572014000133/compras/2025/74";*/
                
    static function getDadosLoginPorFonte($fonte){
        return static::getColecaoDadosLogin()[$fonte];
    }
        
    /**
     * 
     * @return array(stdClassAcessoSistemasExternos)
     */
    static function getColecaoDadosLogin(){
        if(static::isServidorProducao()){
            $stdAcesso = new stdClassAcessoSistemasExternos(null);
            $stdAcesso->cdFonte=dominioTipoFonteRecurso::$CD_TESOURO;
            $stdAcesso->login="10f1e0af-5d14-48c2-8ea0-e67c653a25e5";
            $stdAcesso->senha = "ORoCosv6ndXAKOX0";            
            $stdAcesso->idSistemaExterno = 371;
            $stdAcesso->idUnidadeCompradora = static::$CD_UNIDADE_ADM_PNCP;
            $array[dominioTipoFonteRecurso::$CD_TESOURO] = $stdAcesso;
            
            $stdAcesso = new stdClassAcessoSistemasExternos(null);
            $stdAcesso->login="3e5294de-8883-4cfb-a2d0-e038d7a28ff1";
            $stdAcesso->senha = "CT4pT5PJc8CCwd6Q";
            $stdAcesso->cdFonte=dominioTipoFonteRecurso::$CD_PROFISCO;
            $stdAcesso->idSistemaExterno = 370;
            $stdAcesso->idUnidadeCompradora = static::$CD_UNIDADE_ADM_PNCP;
            $array[dominioTipoFonteRecurso::$CD_PROFISCO] = $stdAcesso;
        }else{
            $stdAcesso = new stdClassAcessoSistemasExternos(null);
            $stdAcesso->login="83430885-46b1-443b-8fba-76284d7d5034";
            $stdAcesso->senha = "EoDrURtgRHKEEf8A";
            $stdAcesso->cdFonte=dominioTipoFonteRecurso::$CD_PROFISCO;
            //dados consultados pelo swaggerUI treina conforme manual
            $stdAcesso->idSistemaExterno = 2569;
            $stdAcesso->idUnidadeCompradora = 2202; //codigoUnidade retornado no SWAgger pra "DIRETORIA DE LICITACOES E CONTRATOS"
            $array[dominioTipoFonteRecurso::$CD_PROFISCO] = $stdAcesso; 
            
            //so testou com profisco
            //$retorno[dominioTipoFonteRecurso::$CD_TESOURO] = 2276;
        }
        return $array;
    }
    
    /**
     * 
     * @param string $cdfonte
     * @return stdClassAcessoSistemasExternos
     */
    static function getStdClassAcesso($cdfonte){
        $array = static::getColecaoDadosLogin();
        return $array[$cdfonte];
    }
    /**
     *
     * @param stdClassManterSistemasExternos $stdClass
     * @return string[]
     */
    static function getColecaoEndPoint($stdClass){
        $cnpj = $stdClass->cnpj;
        if(!isAtributoValido($cnpj)){
            //throw new excecaoGenerica("CNPJ obrigatório para envio PNCP");
        }
        $ano = $stdClass->ano;
        $sequencial = $stdClass->sequencial;
        $sqtermoAditivo = $stdClass->sqTermo;
        $str_subst = constantes::$CD_CAMPO_SUBSTITUICAO;
        
        return array(
                static::$CD_ENDPOINT_INCLUIR_DOC_TERMO => array("/v1/orgaos/$cnpj/contratos/$ano/$sequencial/arquivos", static::$CD_METODO_POST),
                static::$CD_ENDPOINT_CONSULTAR_CONTRATO => array("/v1/orgaos/$cnpj/contratos/$ano/$sequencial",static::$CD_METODO_GET),
                static::$CD_ENDPOINT_INCLUIR_CONTRATO => array("/v1/orgaos/$cnpj/contratos",static::$CD_METODO_POST),
                static::$CD_ENDPOINT_INCLUIR_CONTRATACAO => array("/v1/orgaos/$cnpj/compras",static::$CD_METODO_POST),
                static::$CD_ENDPOINT_CONSULTAR_PL => array("/consulta/v1/orgaos/$cnpj/compras/$ano/$sequencial",static::$CD_METODO_GET),
                
                static::$CD_ENDPOINT_CONSULTAR_ARP_PORCOMPRA => array("/v1/orgaos/$cnpj/compras/$ano/$sequencial/atas",static::$CD_METODO_GET),                
                static::$CD_ENDPOINT_CONSULTAR_ARP_PARTES_ENVOLVIDAS => array("/v1/orgaos/$cnpj/compras/$ano/$sequencial/atas/$str_subst/partesenvolvidas",static::$CD_METODO_GET),
                
                static::$CD_ENDPOINT_CONSULTAR_AMPARO_LEGAL => array("/v1/amparos-legais?statusAtivo=true&tipoAmparoLegalId=1",static::$CD_METODO_GET),
                static::$CD_ENDPOINT_CONSULTAR_MODALIDADE => array("/v1/modalidades?statusAtivo=true",static::$CD_METODO_GET),
                static::$CD_ENDPOINT_CONSULTAR_CRITERIOJULG => array("/v1/criterios-julgamentos?statusAtivo=true",static::$CD_METODO_GET),
                
                static::$CD_ENDPOINT_CONSULTAR_REGRA_IJ_MODALIDADE_AMPAROLEGAL => array("/v1/instrumento-convocatorio-modalidade-amparo-legal",static::$CD_METODO_GET),
                static::$CD_ENDPOINT_CONSULTAR_REGRA_IC_MODODISPUTA => array("/v1/tipo-instrumento-convocatorio-mododisputa",static::$CD_METODO_GET),
                static::$CD_ENDPOINT_CONSULTAR_REGRA_MODALIDADE_JULGAMENTO => array("/v1/modalidade-criterio-julgamento",static::$CD_METODO_GET),                
                static::$CD_ENDPOINT_RETIFICAR_CONTRATO => array("/v1/orgaos/$cnpj/contratos/$ano/$sequencial", static::$CD_METODO_PUT),
                static::$CD_ENDPOINT_INCLUIR_TERMO => array("/v1/orgaos/$cnpj/contratos/$ano/$sequencial/termos", static::$CD_METODO_POST),
                static::$CD_ENDPOINT_RETIFICAR_TERMO => array("/v1/orgaos/$cnpj/contratos/$ano/$sequencial/termos/$sqtermoAditivo", static::$CD_METODO_PUT),
        );
    }
    
    static function getTokenPNCP($usuario, $senha) {
        $url = "https://pncp.gov.br/api/pncp/v1/usuarios/login";
        $url = static::getServidorAPI(array(true));
        
        // O PNCP espera as credenciais em formato JSON
        $payload = json_encode([
                'login' => $usuario,
                'senha' => $senha
        ]);
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        
        // IMPORTANTE: Habilita a captura dos cabeçalhos de resposta
        curl_setopt($ch, CURLOPT_HEADER, true);
        
        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
                'Content-Type: application/json',
                'accept: */*'
        ));
        
        // Equivalente ao -k (ignora SSL)
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
        
        $response = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $header_size = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
        
        // Separa apenas o cabeçalho da resposta
        $headers = substr($response, 0, $header_size);
        curl_close($ch);
        
        if ($http_code === 200 || $http_code === 201) {
            // Busca a linha "Authorization: Bearer ..." dentro do cabeçalho
            if (preg_match('/Authorization:\s*Bearer\s+(.*)\b/i', $headers, $matches)) {
                $token = trim($matches[1]);
                printLog("Token PNCP obtido com sucesso!\n", acessoPNCP::$FLAG_PRINT_LOG);
                return $token;
            }
        }
        
        printLog("Falha ao obter token PNCP. Código HTTP: $http_code\n", acessoPNCP::$FLAG_PRINT_LOG);
        return null;
    }
    
    static function getTokenAcessoSemRegistro($fonte=null) {
        if(!isAtributoValido($fonte)){
            //para consulta, em tese qq fonte resolve
            $fonte = dominioTipoFonteRecurso::$CD_TESOURO;            
        }
        
        // --- INFORMAÇÕES DE AUTENTICAÇÃO (SUBSTITUA PELOS VALORES REAIS) ---
        $stClassAcesso = static::getStdClassAcesso($fonte);
        $password = $client_secret   = $stClassAcesso->senha;
        $username        = $stClassAcesso->login;
        
        $token = static::getTokenPNCP($username, $password);
        
        return $token;
    }
    
    static function getTokenAcesso($registrobanco=null) {
        if($registrobanco == null){
            throw new excecaoAtributoObrigatorio("O registro a publicar é obrigatório para indicar publicação PNCP.");
        }
        $vocontrato = new vocontrato();
        $vocontrato->getDadosBanco($registrobanco);
        
        $vocontratoinfo = new voContratoInfo();
        $vocontratoinfo->getDadosBanco($registrobanco);
        
        $fonte = parent::getFontePorContrato($vocontrato);
        
        // --- INFORMAÇÕES DE AUTENTICAÇÃO (SUBSTITUA PELOS VALORES REAIS) ---
        $stClassAcesso = static::getStdClassAcesso($fonte);
        $password = $client_secret   = $stClassAcesso->senha;
        $username        = $stClassAcesso->login;
                
        $token = static::getTokenPNCP($username, $password);        
              
        return $token;
    }
    
    static function getArrayUserESenha($fonte){
        $array = static::getDadosLoginPorFonte($fonte);
        return array("login"=> $array["login"], "senha"=> $array["senha"], "metodo"=> static::$CD_METODO_POST);
    }
    
    static function isServidorProducao(){
        return !static::$IS_SERVIDOR_PNCP_TREIN;
    }
    
    static function getLinkServidor($forcarprod=false){
        $baseurl = acessoPNCP::$BASE_URL_TREINA;
        $isPRODUCAO = static::isServidorProducao();
        if($isPRODUCAO || $forcarprod){
            $baseurl = acessoPNCP::$BASE_URL_PRODUCAO;
        }
        return $baseurl;
    }
    static function getServidorAPI($arrayparam, $url=null){
        $islogin = $arrayparam[0];
        $cnpj = $arrayparam[1];
        //$idSistema = $arrayparam[2];
        //$cnpj = acessoPNCP::$CNPJ_SEFAZ_TESOURO;
        
        //static $BASE_URL_TREINA = "https://treina.pncp.gov.br/api/pncp";
        $baseurl = acessoPNCP::$BASE_URL_TREINA;
        $isPRODUCAO = static::isServidorProducao();
        if($isPRODUCAO){
            $baseurl = acessoPNCP::$BASE_URL_PRODUCAO;
        }
        $SERVER = $baseurl . acessoPNCP::$CAMINHO_URL_API;
        
        if($islogin){ 
            $url = "/v1/usuarios/login";
        }else if(!isAtributoValido($url)){
            //vai pra contratos
            $url = "/v1/orgaos/$cnpj/contratos";
            throw new excecaoGenerica("Erro determinando URL EndPoint!");
        }
        
        $url = $SERVER . $url;
        
        if($isPRODUCAO){
            if(!static::$IS_VALIDACAO_CERTIFICADO_PNCP_ATIVO){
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
            
            if(acessoPNCP::isServidorProducao()){
                throw new excecaoErroPublicacaoPNCP("OPERAÇÃO NÃO PERMITIDA PARA O SERVIDOR PRODUÇÃO!");
            }
        }
    }

    /**
     * 6.3.
     * Serviços de Contratação (Editais, Avisos e Atos)
     * 6.3.1. Inserir Contratação
     *
     * @param stdClassManterSistemasExternos $stdSistemasExternos
     * @return array
     */
    static function montarArrayJsonContratacao($stdSistemasExternos) { 
        $cdendpoint = $stdSistemasExternos->cdEndPoint;
        if (! isAtributoValido ( $cdendpoint )) {
            throw new excecaoAtributoObrigatorio (static::$MSG_ENDPOINT_OBRIGATORIO);
        }
        
        $retorno = static::getJSON_URL_Metodo($stdSistemasExternos);
        
        $array2 = $stdSistemasExternos->getArrayJSON();
        $retorno = putElementoArray2NoArray1ComChaves ( $retorno, $array2);        
        
        $msgcomplem = static::getMSGInformacoesComplementares ( $textoid );
        $retorno ["informacaoComplementar"] = $msgcomplem;        
        
        /*$url = $array = acessoPNCP::getArrayUrlEndPointStd ( $stdSistemasExternos );

        if (is_array ( $url )) {
            $url = $array [0];
            $metodo = $array [1];
            $retorno ["metodo"] = $metodo;
        }
        $retorno ["url"] = $url;*/

        return $retorno;
    }
    
    static function getJSON_URL_Metodo($stdSistemasExternos){
        $url = $array = acessoPNCP::getArrayUrlEndPointStd($stdSistemasExternos);
        if(is_array($url)){
            $url = $array[0];
            $metodo = $array[1];
            $retorno["metodo"]= $metodo;
        }
        $retorno["url"]= $url;
        return $retorno;
    }
    
    static function montarArrayJsonConsultaSimples($stdSistemasExternos){
        $cdendpoint = $stdSistemasExternos->cdEndPoint;
        if(!isAtributoValido($cdendpoint)){
            throw new excecaoAtributoObrigatorio("Indicação do EndPoint obrigatória!");
        }
        
        return static::getJSON_URL_Metodo($stdSistemasExternos);
    }
    
    /**
     * 
     * @param stdClassManterSistemasExternos $stdSistemasExternos
     * @return array
     */
    static function montarArrayJsonConsultaContratacao($stdSistemasExternos){
        return static::montarArrayJsonConsultaSimples($stdSistemasExternos);
    }
    
    /**
     * manual PNCP 6.6.1. Inserir Termo de Contrato
     * 6.5.1. Inserir Contrato/Empenho
     * @param array $registro
     * @param string $cnpj
     * @param array $arrayDadosAlternativosTeste
     * @return array
     */
    static function montarArrayJsonContrato($registro, $cnpj, $cdendpoint, $arrayDadosAlternativosTeste = null){
        if(!isAtributoValido($cdendpoint)){
            throw new excecaoAtributoObrigatorio (static::$MSG_ENDPOINT_OBRIGATORIO);
        }
        
        $vocontrato = new vocontrato();
        $vocontrato->getDadosBanco($registro);
        
        $vocontratoinfo = new voContratoInfo();
        $vocontratoinfo->getDadosBanco($registro);
        
        $vodemanda = new voDemanda();
        $vodemanda->getDadosBanco($registro);
        $isDemandaPNCPAutonomo = isDemandaPNCPAutonomo($vodemanda);
        
        $voARP = new voARP();
        $voARP->getDadosBanco($registro);
        
        acessoPNCP::normalizaDadosAlternativos($vocontratoinfo, $arrayDadosAlternativosTeste);
        
        $retorno["cnpj"]= $cnpj;
        
        //PNCP considera aditivo : ADITIVO, TERMO DE RESCISAO OU APOSTILAMENTO
        $isAditivoPNCP = isAditivoSistemasExternos($vocontrato);
        $inCaracteristicas = $vocontrato->inCaracteristicas;
        $isacrecimoOUsupress = existePeloMenosUmItemNoArrayOuString(array_keys(dominioCaracteristicasContrato::getColecaoAlteraQuantidade()), $inCaracteristicas);
        $isModVigencia = existePeloMenosUmItemNoArrayOuString(array_keys(dominioCaracteristicasContrato::getColecaoAlteraVigencia()), $inCaracteristicas);
        $isAlteraVlUnitario = existePeloMenosUmItemNoArrayOuString(array_keys(dominioCaracteristicasContrato::getColecaoAlteraVLUnitario()), $inCaracteristicas);
        
        $objeto = $vocontrato->objeto;
        $anoContrato = intval($vocontrato->anoContrato);
        $sequencialContrato = intval($vocontratoinfo->cdContratoPNCP);
        //o id da contratacao no PNCP sera o id do peintegrado do contrato
        $idContratoPNCP = $vocontratoinfo->contratoPEIntegrado;
        if(!isAtributoValido($idContratoPNCP)){
            if($isDemandaPNCPAutonomo){
                $idContratoPNCP = getCodigoContratoPNCP($vocontrato);
            }else{
                throw new excecaoGenerica("Indicação do número de controle do termo no órgão de origem é obrigatória.");
            }
        }
        
        if($isAditivoPNCP){
            //$dtconsultatermoanterior = somarOuSubtrairDias($vocontrato->dtVigenciaInicial, 1, "-", false);
            //$colecao = getContratoVigentePorData($vocontrato, $dtconsultatermoanterior, true, false, true);
            //aqui inclui o caaso do rerra que altera um mater
            $colecao = getContratoTermoAnterior($vocontrato, true);             

            $vocontratotermoanterior = new vocontrato();
            $vocontratotermoanterior->getDadosBanco($colecao[0]);
            $qualificacaoFornecedor = intval($vocontratotermoanterior->cdPessoaContratada) != intval($vocontrato->cdPessoaContratada);
            
            //$url = static::getUrlEndPoint($cnpj, acessoPNCP::$CD_ENDPOINT_INCLUIR_TERMO, array($anoContrato, $sequencialContrato));
            //$url = "/v1/orgaos/$cnpj/contratos/$anoContrato/$sequencialContrato/termos";
            
            $retorno["tipoTermoContratoId"]= dominioTpTermoContratoSistemasExternos::getTipoTermo($vocontrato); //Código da tabela de domínio Tipo de termo de contrato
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
            $isARP = isContratoARP($vocontratoinfo);
            $inCaracteristicasARP = $voARP->inCaracteristicas;
            /*throw new excecaoGenerica("CAAAAAAAALMA - confirme primeiro se as info de ARP estao corretas.
                    <br>Flag é contrato de ARP '$isARP' "
                    . "<br>InCaracteristicas ARP '$inCaracteristicasARP'");*/
            
            $isPublicacaoIncompletaPNCP = existeItemNoArrayOuString(dominioCaracteristicasDemanda::$CD_INTEGRACAO_INCOMPLETA_PNCP, $vodemanda->inCaracteristicas);
            $frutoAdesao = false;
            if($isARP && !$isPublicacaoIncompletaPNCP){
                //sequencial da ATA no PNCP
                $retorno["sequencialAta"]= $registro[voContratoInfo::$NmAtrSequencialAtaPNCP];                              
                $isNaoParticipante = existeItemNoArrayOuString(dominioCaracteristicasARP::$CD_UG_PARTICIPANTE_NAO, $inCaracteristicasARP);
                $frutoAdesao = $isNaoParticipante;
            }
            $retorno["frutoAdesao"]= $frutoAdesao;
            $retorno["objetoContrato"]= $objeto;
            $retorno["numeroContratoEmpenho"]= $idContratoPNCP;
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

        //conforme inicialmente configurado pelo PEI
        //o processo no PNCP sera o numero do contrato e nao do processo licitatorio
        //evitando duplicatas econti e PEI no PNCP
        $retorno["processo"]= $idContratoPNCP;
        $retorno["categoriaProcessoId"]= intval($vocontratoinfo->cdClassificacao);
        $retorno["receita"]= false;
        $retorno["codigoUnidade"]= acessoPNCP::$CD_UNIDADE_ADM_PNCP;
        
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
        
        $msgcomplem = "Upload " . $vocontrato->getSEIRegistro() ." realizado pelo Econti: " . str_replace("/", "-", getDataHoraAtual());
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
        
        /**
         No manual PNCP, o parâmetro temRemanejamento é um campo do tipo booleano 
         utilizado para indicar se uma Ata de Registro de Preços ou um contrato permite o remanejamento de quantitativos
         */
        $retorno["temRemanejamento"]= false;
        
        //getStringComoDataDMYParaYMD($vocontrato->dtVigenciaFinal);//"2024-07-29";
        //$retorno["identificadorCipi"]= "";
        //$retorno["urlCipi"]= "";
        //$retorno["urlCipi"]= "";
        
        //indica o endpoint a utilizar        
        $stdClass = new stdClassManterSistemasExternos(null);
        $stdClass->cdEndPoint = $cdendpoint;
        $stdClass->ano = intval($vocontratoinfo->anoContratoPNCP);
        $stdClass->sequencial = $sequencialContrato;
        $stdClass->cnpj = $cnpj;        
        
        $url = $array = acessoPNCP::getArrayUrlEndPointStd($stdClass);
                 
        if(is_array($url)){
            $url = $array[0];
            $metodo = $array[1];
            $retorno["metodo"]= $metodo;
        }
        $retorno["url"]= $url;
        
        return $retorno;
    }
    
    static function getFuncao(){
        return constantes::$CD_FUNCAO_PUBLICAR_PNCP;
    }
    
    /**
     * manual PNCP 6.5.8 consultar Contrato
     * @param array $array
     * @param boolean $levantarExcecao
     * @return string
     */
    static function consultarContrato($array, $levantarExcecao=true){
        $token = getTokenSistemasExternos($array);
        $registro = getRegistroSistemasExternos($array);
        $cnpj = getCNPJSistemasExternos($array);
        
        $arrayjson = acessoPNCP::montarArrayJsonConsultaContrato($registro, $cnpj, acessoPNCP::$CD_ENDPOINT_CONSULTAR_CONTRATO);
        $retornoPL = envioRequisicaoSistemasExternos(array($token, $cnpj, $arrayjson, constantes::$CD_FUNCAO_PUBLICAR_PNCP), $levantarExcecao);
        
        return $retornoPL;
    }
    
    static function montarArrayJsonConsultaContrato($registro, $cnpj, $cdendpoint, $arrayDadosAlternativosTeste = null){
        if(!isAtributoValido($cdendpoint)){
            throw new excecaoAtributoObrigatorio("Indicação do EndPoint obrigatória!");
        }
        
        $vocontratoinfo = new voContratoInfo();
        $vocontratoinfo->getDadosBanco($registro);
        
        $idcontrato = $vocontratoinfo->contratoPNCP;
        if(!isAtributoValido($idcontrato)){
            throw new excecaoAtributoObrigatorio("Indicação do id. Sistema Externo do Mater obrigatória!");
        }
                
        //indica o endpoint que deve ser chamado
        $arrayendpoint = array($cdendpoint);
        $stdClass = new stdClassManterSistemasExternos(null);
        $stdClass->cdEndPoint = $cdendpoint;
        $stdClass->ano = intval($vocontratoinfo->anoContratoPNCP);
        $stdClass->sequencial = intval($vocontratoinfo->cdContratoPNCP);
        $stdClass->cnpj = $cnpj;
        
        //varDumpAdmin($stdClass);
        
        //indica o endpoint a utilizar
        $url = $array = acessoSistemasExternos::getArrayUrlEndPoint($cnpj, $arrayendpoint, static::getColecaoEndPoint($stdClass));
        
        if(is_array($url)){
            $url = $array[0];
            $metodo = $array[1];
            $retorno["metodo"]= $metodo;
        }       
        
        $retorno["url"]= $url;
        
        return $retorno;
    }
    
    /**
     * 
     * @param string $token
     * @param string $cnpj
     * @param array $registro
     * @param voDocumento $vodoc
     * @param string $descricaoarquivo
     * @param boolean $levantarExcecao
     * @return string
     */
    static function inserirDocumentoInstrumentoJuridico($token, $cnpj, $registro, $descricaoarquivo=null, $levantarExcecao=true){
        $vocontrato = new vocontrato();
        $vocontrato->getDadosBanco($registro);
        $vocontratoinfo = new voContratoInfo();
        $vocontratoinfo->getDadosBanco($registro);
        
        $vodoc = new voDocumento();
        $vodoc->getDadosBanco($registro);
        
        $contratoId = $vocontratoinfo->cdContratoPNCP;        
        $stdClass = new stdClassManterSistemasExternos(null);
        $stdClass->cdEndPoint = static::$CD_ENDPOINT_INCLUIR_DOC_TERMO;
        $stdClass->ano = intval($vocontratoinfo->anoContratoPNCP);
        $stdClass->sequencial = $contratoId;
        $stdClass->cnpj = $cnpj;
        
        $array = acessoPNCP::getArrayUrlEndPointStd($stdClass);
        $url = $array[0];
        
        if($vodoc == null){
            throw new excecaoErroPublicacaoSistemasExternos("Documento não pode ser nulo!");
        }
        $endereco = $vodoc->getEnderecoFisico();
        
        //aqui nao usa o metodo envioRequisicaoSistemasExternos poque os dados nao seguem via JSON, e sim pelo header        
        $url = acessoPNCP::getServidorAPI(array(false, $cnpj), $url);
        $retorno = static::enviarArquivo($url, $token, $endereco, $descricaoarquivo, dominioTpDocumentoTermoSistemasExternos::getTipoDocumento($vocontrato));
        $status = $retorno["code"];
        $INT_status = intval($status);
        $executouSucesso = !isAtributoValido($erro) && !excecaoErroPublicacaoSistemasExternos::isErro($INT_status);
        if(!$executouSucesso){
            throw new excecaoErroPublicacaoPNCP($retorno["response"]);
        }
        
    }
    
    /**
     * Aqui a requisicao serah do tipo multipart/form-data porque eh o tipo usado quando se envia arquivos fisicos 
     * @param string $url
     * @param string $token
     * @param string $caminhoArquivo
     * @param string $titulodoc
     * @param string $tpdoc
     * @return mixed[]|array
     */
    static function enviarArquivo($url, $token, $caminhoArquivo, $titulodoc, $tpdoc) {
        // 1. Monta a URL (conforme seu novo exemplo de /contratos/)        
        // 2. Prepara o arquivo físico para o campo -F "arquivo=..."
        if (!file_exists($caminhoArquivo)) {
            throw new Exception("Arquivo não encontrado.");
        }
        $arquivo = new CURLFile($caminhoArquivo, 'application/pdf', basename($caminhoArquivo));
        
        // 3. Define o corpo da requisição (o que era -F)
        $postFields = [
                'arquivo' => $arquivo
        ];
        
        // 4. Define os cabeçalhos exatamente como no comando (os -H)
        // Note que "Titulo-Documento" e "Tipo-Documento-Id" são METADADOS aqui.
        $headers = [
                'accept: */*',
                'Authorization: Bearer ' . $token,
                'Titulo-Documento: ' . $titulodoc, // Você pode transformar em parâmetro da função
                'Tipo-Documento-Id: '.$tpdoc,             // Você pode transformar em parâmetro da função
                // 'Content-Type: multipart/form-data' // O PHP adicionará isso com o boundary correto ao ver o CURLFile
        ];
        
        $ch = curl_init();
        
        curl_setopt_array($ch, [
                CURLOPT_URL => $url,
                CURLOPT_POST => true,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_POSTFIELDS => $postFields,
                CURLOPT_HTTPHEADER => $headers,
                CURLOPT_SSL_VERIFYPEER => false, // Equivalente ao -k (ignora erro de certificado SSL)
        ]);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        
        if (curl_errno($ch)) {
            $error = curl_error($ch);
            curl_close($ch);
            throw new Exception("Erro cURL: " . $error);
        }
        
        curl_close($ch);
        
        return [
                'code' => $httpCode,
                'response' => json_decode($response, true) ?: $response
        ];
    }
    
}
