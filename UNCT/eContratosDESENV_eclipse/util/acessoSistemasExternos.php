<?php
include_once (caminho_util . "bibliotecaSistemasExternos.php");

class acessoSistemasExternos {
    static $NmParametroCdOrgaoPL = "NmParametroCdOrgaoPL";
    static $NmParametroUsarCdOrgaoPL = "NmParametroUsarCdOrgaoPL";
    
    static $ID_SISTEMA = 2276;
    static $ID_SISTEMA_PROFISCO = 2569;
    static $FLAG_PRINT_LOG = false;
    
    //static $CD_BLOCO_ASSINATURA_APOST = 1164280;
    static $FLAG_EXECUTAR = true;
    static $CNPJ_SEFAZ_TESOURO = "10572014000133";
    static $CNPJ_SEFAZ_PROFISCO = "10572014001024";
    //static $CNPJ_SEFAZ_PROFISCO = "10572014001105";
    static $CNPJ_SAD = "10572022000180";
    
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
    
    //CONSULTA PL APENAS DA UJ CADASTRADA AO USUARIO
    static $CD_ENDPOINT_CONSULTAR_PL = 5;
    static $CD_ENDPOINT_INCLUIR_CONTRATADO = 6;    
    static $CD_ENDPOINT_INCLUIR_DOC_TERMO = 7;    
    static $CD_ENDPOINT_CONSULTAR_CONTRATO = 8;
    static $CD_ENDPOINT_ALTERAR_ESTAGIO = 9;
    
    //PARA O REMESSA TCE, LISTA PROCESSOS DE CONTRATACAO DE OUTRAS UJ´S
    static $CD_ENDPOINT_LISTAR_PL = 10;
    
    //METODOS DE ACESSO
    static $CD_METODO_POST = 1;
    static $CD_METODO_PUT = 2;
    static $CD_METODO_DELETE = 3;
    static $CD_METODO_GET = 4;
        
    /**
     *
     * @param string $cdendpoint
     * @param array $parray parametros alternativos QUANDO NECESSARIOS PARA FORMAR A URL DO ENDPOINT
     * @return string[]
     */
    static function getArrayUrlEndPoint($cnpj, $parray, $colecaoEndPoint=null){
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
        if($colecaoEndPoint == null){
            $colecaoEndPoint = static::getColecaoEndPoint($cnpj, $parray);
        }
                
        $retorno= $colecaoEndPoint[$cdendpoint];
        if(!isAtributoValido($retorno)){
            throw new excecaoErroPublicacaoSistemasExternos("End point '$cdendpoint' nao encontrado!");
        }
        
        if(self::$FLAG_PRINT_LOG){
            $print = $retorno;
            if(is_array($print)){
                $print = getColecaoComoStringFormatada($print);
            }
            varDumpAdmin("ENDPOINT: " . $print);
        }
        
        return $retorno;
    }
        
    static function getTokenAcesso() {
        $url = acessoPNCP::getServidorAPI(array(true));
        $retorno = enviarRequisicaoComToken(acessoPNCP::getArrayUserESenha(), "access_token", $url, true, true);
        
        //varDumpAdmin("RETORNO SOLIC.TOKEN $retorno");
        $token = getStringAposConector($retorno, "Bearer ", 1);
        $token = getStringAposConector($token, "expires", 0);
        $token = trim($token);
        
        return $token;
    }    
    
    static function getArrayUserESenha(){
        return array("login"=> static::$LOGIN, "senha"=> static::$SENHA, "metodo"=> static::$CD_METODO_POST);
    }
    
    /**
     * @deprecated
     * @param string $fonte
     * @return NULL|string
     */
    private static function getCNPJPorFonte($fonte) {
        $array = static::getColecaoCNPJPorTipoContrato();
        $retorno = $array[$fonte];        
        return  $retorno;
    }
    
    static function getCNPJPorContrato($vocontrato){
            $tpcontrato = $vocontrato->tipo;
            if(!isTAC($vocontrato)){
                $fonte = dominioTipoFonteRecurso::getTpFontePorTpContrato($tpcontrato);
            }else{
                $arrayret = existeEmpenhosContrato($vocontrato);
                $temEmpenho = $arrayret[0];
                $colecaoEmpenho = $arrayret[1];
                //aqui dependerá de achar o empenho pra saber a fonte
                if(!$temEmpenho){
                   throw new excecaoAtributoObrigatorio("Indique a fonte do recurso(empenho)!");
                }
                
                foreach ($colecaoEmpenho as $registrobanco){
                    $vocontratoempenho = new voContratoEmpenho();
                    $vocontratoempenho->getDadosBanco($registrobanco);
                    break;
                }
                $cdug = $vocontratoempenho->cdUG;
                $fonte = dominioTipoFonteRecurso::getTpFontePorUG($cdug);
            }
            
            $cnpj = acessoSistemasExternos::getCNPJPorFonte($fonte);
            
        return $cnpj;        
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
                constantes::$CD_OPCAO_NENHUM => static::$CNPJ_SEFAZ_TESOURO,                 
        );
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
