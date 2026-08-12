<?php
include_once (caminho_util . "bibliotecaSistemasExternos.php");

abstract class acessoSistemasExternos {
    static $MSG_ENDPOINT_OBRIGATORIO = "Indicação do EndPoint obrigatória!";
    static $NmParametroCdOrgaoPL = "NmParametroCdOrgaoPL";
    static $NmParametroUsarCdOrgaoPL = "NmParametroUsarCdOrgaoPL";
    
    static $FLAG_PRINT_LOG = false;
    
    //static $CD_BLOCO_ASSINATURA_APOST = 1164280;
    static $FLAG_EXECUTAR = true;
    static $CNPJ_SEFAZ_TESOURO = "10572014000133";
    static $CNPJ_SEFAZ_PROFISCO = "10572014001024";
    //static $CNPJ_SEFAZ_PROFISCO = "10572014001105";
    static $CNPJ_SAD = "10572022000180";
        
    static $NOME = "SECRETARIA DA FAZENDA DO ESTADO DE PERNAMBUCO";
    static $EMAIL = "daniel.ribeiro@sefaz.pe.gov.br";        
    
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
    static $CD_ENDPOINT_CONSULTAR_RESULTADO_CONTRATACAO = 11;
    static $CD_ENDPOINT_INCLUIR_CONTRATACAO = 12;
    static $CD_ENDPOINT_CONSULTAR_AMPARO_LEGAL = 13;
    static $CD_ENDPOINT_CONSULTAR_REGRA_IJ_MODALIDADE_AMPAROLEGAL = 14;
    static $CD_ENDPOINT_CONSULTAR_REGRA_MODALIDADE_JULGAMENTO = 15;
    static $CD_ENDPOINT_CONSULTAR_REGRA_IC_MODODISPUTA = 16;
    static $CD_ENDPOINT_CONSULTAR_ARP_PORCOMPRA = 17;
    static $CD_ENDPOINT_CONSULTAR_ARP_PARTES_ENVOLVIDAS = 18;
    
    static $CD_ENDPOINT_CONSULTAR_MODALIDADE = 18;
    static $CD_ENDPOINT_CONSULTAR_CRITERIOJULG = 19;
    
    static $CD_ENDPOINT_CONSULTAR_CONTRATOS_PL = 20;
    
    //METODOS DE ACESSO
    static $CD_METODO_POST = "POST";
    static $CD_METODO_PUT = "PUT";
    static $CD_METODO_DELETE = "DELETE";
    static $CD_METODO_GET = "GET";
    
    /**     
     * @param stdClassPublicacaoContratacaoPNCP $stdconsultaPNCP
     * @return boolean
     */    
    static function isConsultaARP($stdconsultaPNCP){
        return static::$CD_ENDPOINT_CONSULTAR_ARP_PORCOMPRA == $stdconsultaPNCP->cdEndPoint;
    }
    static function getColecaoEndPointTabelaDominio(){
        return array(
                static::$CD_ENDPOINT_CONSULTAR_AMPARO_LEGAL,
                static::$CD_ENDPOINT_CONSULTAR_MODALIDADE,
                static::$CD_ENDPOINT_CONSULTAR_CRITERIOJULG,                
                static::$CD_ENDPOINT_CONSULTAR_REGRA_IJ_MODALIDADE_AMPAROLEGAL,
                static::$CD_ENDPOINT_CONSULTAR_REGRA_MODALIDADE_JULGAMENTO,
                static::$CD_ENDPOINT_CONSULTAR_REGRA_IC_MODODISPUTA,
        );
    }
    
    static function getColecaoEndPointConsulta(){
        $array1 = array(
                static::$CD_ENDPOINT_CONSULTAR_PL,
                static::$CD_ENDPOINT_LISTAR_PL,
                static::$CD_ENDPOINT_CONSULTAR_RESULTADO_CONTRATACAO,
                static::$CD_ENDPOINT_CONSULTAR_CONTRATO,
                static::$CD_ENDPOINT_CONSULTAR_CONTRATOS_PL,
                static::$CD_ENDPOINT_CONSULTAR_ARP_PORCOMPRA,
                static::$CD_ENDPOINT_CONSULTAR_ARP_PARTES_ENVOLVIDAS,
        );
        
        $array2 = array_merge($array1, static::getColecaoEndPointTabelaDominio());
        
        return $array2;
    }
    
    static function getColecaoEndPointProcessoContratacao(){
        return array(
                static::$CD_ENDPOINT_CONSULTAR_PL,
                static::$CD_ENDPOINT_CONSULTAR_ARP_PORCOMPRA,
                static::$CD_ENDPOINT_LISTAR_PL,
                static::$CD_ENDPOINT_CONSULTAR_RESULTADO_CONTRATACAO,
                static::$CD_ENDPOINT_INCLUIR_CONTRATACAO,
                static::$CD_ENDPOINT_CONSULTAR_ARP_PARTES_ENVOLVIDAS,
        );
    }
    
    static function getColecaoEndPointContrato(){
        return array(
                static::$CD_ENDPOINT_INCLUIR_CONTRATO,
                static::$CD_ENDPOINT_INCLUIR_TERMO,
                static::$CD_ENDPOINT_RETIFICAR_CONTRATO,
                static::$CD_ENDPOINT_RETIFICAR_TERMO,
                static::$CD_ENDPOINT_INCLUIR_CONTRATADO,
                static::$CD_ENDPOINT_INCLUIR_DOC_TERMO,
                static::$CD_ENDPOINT_CONSULTAR_CONTRATO,
                static::$CD_ENDPOINT_CONSULTAR_CONTRATOS_PL,
                static::$CD_ENDPOINT_ALTERAR_ESTAGIO,
        );
    }
    
    static function getDsSistemaExterno($cdFuncaoSistema){
        return "Sistema Externo '$cdFuncaoSistema'";
    }
        
    static function getTokenAcessoGeral($cdFuncaoSistema, $registro){
        if(constantes::$CD_FUNCAO_PUBLICAR_TCE == $cdFuncaoSistema){
            $token = acessoRemessaTCE::getTokenAcesso($registro);
        }elseif (constantes::$CD_FUNCAO_PUBLICAR_PNCP == $cdFuncaoSistema){
            $token = acessoPNCP::getTokenAcesso($registro);
        }else{
            throw new excecaoGenerica("Sistema Externo não identificado para publicação.");
        }        
        return $token;
    }
    /**
     *
     * @param string $cdendpoint
     * @param array $parray parametros alternativos QUANDO NECESSARIOS PARA FORMAR A URL DO ENDPOINT
     * @return string[]
     * @deprecated
     * usar o getArrayUrlEndPointStd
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
                
        return $retorno;
    }
    
    /**
     * 
     * @param stdClassManterSistemasExternos $stdClassSistemasExternos
     * @param array $colecaoEndPoint
     * @return string
     */
    static function getArrayUrlEndPointStd($stdClassSistemasExternos, $colecaoEndPoint=null){
        $cdendpoint = $stdClassSistemasExternos->cdEndPoint;
        
        //A VALIDACAO EXISTE AQUI PORQUE SE NAO VALIDAR VAI RETORNAR O ENDPOINT DE INCLUIR TERMO...ERRADO PORTANTO
        //isto porque eles tem radical iguais
        if($cdendpoint == static::$CD_ENDPOINT_RETIFICAR_TERMO){
            $sqtermo = $stdClassSistemasExternos->sqTermo;
            if(!isAtributoValido($sqtermo)){
                throw new excecaoAtributoObrigatorio("Sequencial do termo é obrigatório!");
            }
        }
        
        //NAO PRECISA VALIDAR AQUI! a validacao dos dados informados ocorre em metodo especifico
        if($colecaoEndPoint == null){
            $colecaoEndPoint = static::getColecaoEndPoint($stdClassSistemasExternos);
        }
        
        $retorno= $colecaoEndPoint[$cdendpoint];
        if(!isAtributoValido($retorno)){
            throw new excecaoErroPublicacaoSistemasExternos("End point '$cdendpoint' nao encontrado!");
        }
                
        return $retorno;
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
    
    static function getFontePorContrato($vocontrato){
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
        return $fonte;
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
        
    abstract public static function isServidorProducao();
    
    public static function isServidorProducaoFuncao($funcao){
        if($funcao == constantes::$CD_FUNCAO_PUBLICAR_PNCP){
            return acessoPNCP::isServidorProducao();
        }elseif($funcao == constantes::$CD_FUNCAO_PUBLICAR_TCE){
            return acessoRemessaTCE::isServidorProducao();
        }        
        throw new excecaoAtributoInvalido("Sistema Externo não reconhecido para determinar SERVIDOR.");
    }
    
    static function isCNPJValido($cnpj) {
        return in_array($cnpj, static::getColecaoCNPJAutorizado());
    }
    
    private static function getColecaoCNPJAutorizado() {
        return array (
                static::$CNPJ_SEFAZ_PROFISCO,
                static::$CNPJ_SEFAZ_TESOURO,
        );        
    }
    
    private static function getColecaoCNPJPorTipoContrato() {
        return array (
                dominioTipoFonteRecurso::$CD_PROFISCO => static::$CNPJ_SEFAZ_PROFISCO,
                dominioTipoFonteRecurso::$CD_TESOURO => static::$CNPJ_SEFAZ_TESOURO,
                constantes::$CD_OPCAO_NENHUM => static::$CNPJ_SEFAZ_TESOURO,                 
        );
    }
    
    static function getFontePorCNPJ($cnpj){
        return array_search($cnpj, static::getColecaoCNPJPorTipoContrato());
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
            
    static function inserirDocumentoInstrumentoJuridicoGeral($cdFuncaoSistema, $array){
        $token=$array[0];
        $cnpj=$array[1];
        $registro=$array[2];
                 
        $vocontrato=new vocontrato();
        $vocontrato->getDadosBanco($registro);
                
        $dsArquivo = static::getNumeroTermo($vocontrato);        
        if(isFuncaoPublicarTCE($cdFuncaoSistema)){
            $retorno = acessoRemessaTCE::inserirDocumentoInstrumentoJuridico($token, $cnpj, $registro, $dsArquivo); 
        }elseif(isFuncaoPublicarPNCP($cdFuncaoSistema)){
            $retorno = acessoPNCP::inserirDocumentoInstrumentoJuridico($token, $cnpj, $registro, $dsArquivo);
        }else{
            throw new excecaoGenerica("Sistema não reconhecido.");
        }
        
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
        
        $retorno = dominioEspeciesContrato::getDescricao($vocontrato->cdEspecie);
        if(isAditivoSistemasExternos($vocontrato)){
            $retorno = $vocontrato->cdEspecie . '.' . complementarZerosAEsquerda($vocontrato->sqEspecie) . "/" . getAnoData($vocontrato->dtAssinatura);
        }
        
        return $retorno;
    }
    
    static function getMSGInformacoesComplementares($textoid=null){
        if(isAtributoValido($textoid)){
            $textoid = " $textoid";
        }
        $msgcomplem = "Upload" .$textoid. " realizado pelo Econti: " . str_replace("/", "-", getDataHoraAtual());
        $msgcomplem = str_replace("\\", "-", $msgcomplem);        
        return $msgcomplem ;
    }
    
    static function getHeaderToken($token){
        return 'Authorization: Bearer ' . $token; // Adicionar o Bearer Token;
    }
       
}
