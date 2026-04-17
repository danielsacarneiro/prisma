<?php
include_once (caminho_util . "bibliotecaSistemasExternos.php");
include_once (caminho_util . "acessoSistemasExternos.php");

class acessoPNCP extends acessoSistemasExternos{
    static $ID_SISTEMA = 2276;
    static $ID_SISTEMA_PROFISCO = 2569;
    static $FLAG_PRINT_LOG = false;
    static $IS_VALIDACAO_CERTIFICADO_PNCP_ATIVO = true;
    static $IS_SERVIDOR_PNCP_TREIN = false;
    
    //static $CD_BLOCO_ASSINATURA_APOST = 1164280;
    static $FLAG_EXECUTAR = true;
    static $CD_UNIDADE_DILC = "2202";
    
    static $LOGIN = "c100a62f-bde6-49e5-ba67-6a3bbf99f8c6";
    static $LOGIN_PROFISCO = "83430885-46b1-443b-8fba-76284d7d5034";
    static $SENHA = "owS1CEKhv8uSSY8o";
    static $SENHA_PROFISCO = "EoDrURtgRHKEEf8A";
    
    static $BASE_URL_TREINA = "https://treina.pncp.gov.br";
    
    static $BASE_URL_PRODUCAO = "https://pncp.gov.br";
    static $CAMINHO_URL_API = "/api/pncp";
    
    
    static function getDadosLoginPorFonte($fonte){
        return static::getColecaoDadosLogin()[$fonte];
    }
    
    static function getColecaoDadosLogin(){
        if(static::isServidorProducao()){
            $array[dominioTipoFonteRecurso::$CD_TESOURO] = array("login"=> "10f1e0af-5d14-48c2-8ea0-e67c653a25e5", "senha" => "ORoCosv6ndXAKOX0");
            $array[dominioTipoFonteRecurso::$CD_PROFISCO] = array("login"=> "3e5294de-8883-4cfb-a2d0-e038d7a28ff1", "senha" => "CT4pT5PJc8CCwd6Q");
        }else{
            $array[dominioTipoFonteRecurso::$CD_PROFISCO] = array("login"=> "83430885-46b1-443b-8fba-76284d7d5034", "senha" => "EoDrURtgRHKEEf8A");
        }
        return $array;
    }
    
    static function getColecaoIdSistema(){
        if(static::isServidorProducao()){
            $retorno[dominioTipoFonteRecurso::$CD_TESOURO] = 371;
            /*****************************************************
             id: 371
             login: 10f1e0af-5d14-48c2-8ea0-e67c653a25e5
             nome: SECRATARIA DA FAZENDA DO ESTADO DE PERNAMBUCO
             CPF/CNPJ: 10572014000133
             email: daniel.ribeiro@sefaz.pe.gov.br
             senha: ORoCosv6ndXAKOX0
             *****************************************************/
            
            $retorno[dominioTipoFonteRecurso::$CD_PROFISCO] = 370;
            /**
             id: 370
             login: 3e5294de-8883-4cfb-a2d0-e038d7a28ff1
             nome: SECRETARIA DA FAZENDA (PROJETO DE APOIO A M. E A T. DA GESTAO FISCAL- PROFISCO)
             CPF/CNPJ: 10572014001024
             email: daniel.ribeiro@sefaz.pe.gov.br
             senha: CT4pT5PJc8CCwd6Q
             */
        }else{
            /**
             id: 2569
             login: 83430885-46b1-443b-8fba-76284d7d5034
             nome: SECRETARIA DA FAZENDA (PROJETO DE APOIO A M. E A T. DA GESTAO FISCAL- PROFISCO)
             CPF/CNPJ: 10572014001024
             email: daniel.ribeiro@sefaz.pe.gov.br
             senha: EoDrURtgRHKEEf8A
             */
            $retorno[dominioTipoFonteRecurso::$CD_PROFISCO] = static::$ID_SISTEMA_PROFISCO;
        }
        
        return $retorno;
    }
    
    static function getIdSistema($cdfonte){
        $array = static::getColecaoIdSistema();
        return $array[$cdfonte];
    }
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
    
    static function getTokenAcesso($registrobanco=null) {
        if($registrobanco == null){
            throw new excecaoAtributoObrigatorio("O registro a publicar é obrigatório para indicar publicação PNCP.");
        }
        $vocontrato = new vocontrato();
        $vocontrato->getDadosBanco($registrobanco);
        
        $vocontratoinfo = new voContratoInfo();
        $vocontratoinfo->getDadosBanco($registrobanco);
        
        $cnpj = parent::getCNPJPorContrato($vocontrato);
        $fonte = parent::getFontePorContrato($vocontrato);
        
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
        
        return getRequisicaoTCE($payload, $token_url);         
        
        
        /*$IS_VALIDACAO_CERTIFICADO_PNCP_ATIVO = true;
        $url = acessoPNCP::getServidorAPI(array(true));
        $retorno = enviarRequisicaoComToken(acessoPNCP::getArrayUserESenha($fonte), "access_token", $url, true, true, $IS_VALIDACAO_CERTIFICADO_PNCP_ATIVO);
        
        //varDumpAdmin("RETORNO SOLIC.TOKEN $retorno");
        $token = getStringAposConector($retorno, "Bearer ", 1);
        $token = getStringAposConector($token, "expires", 0);
        $token = trim($token);
        
        varDumpAdmin("chamou o token '$token'");
        
        
        return $token;*/
    }
    
    static function getArrayUserESenha($fonte){
        $array = static::getDadosLoginPorFonte($fonte);
        return array("login"=> $array["login"], "senha"=> $array["senha"], "metodo"=> static::$CD_METODO_POST);
    }
    
    static function isServidorProducao(){
        return !static::$IS_SERVIDOR_PNCP_TREIN;
    }
    
    static function getLinkServidor(){
        $baseurl = acessoPNCP::$BASE_URL_TREINA;
        $isPRODUCAO = static::isServidorProducao();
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
            throw new excecaoGenerica("ERRO MONITORADO - ver a possibilidadea de remover essa linha!");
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
            
            $retorno["tipoTermoContratoId"]= dominioTpTermoContratoSistemasExternos::getTipoTermoPNCP($vocontrato); //Código da tabela de domínio Tipo de termo de contrato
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
    
    static function getFuncao(){
        return constantes::$CD_FUNCAO_PUBLICAR_PNCP;
    }
    
}
