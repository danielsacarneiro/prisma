<?php
include_once (caminho_util . "bibliotecaFuncoesPrincipal.php");
include_once (caminho_util . "dominioTabelas.php");
include_once (caminho_util . "acessoPNCP.php");
include_once (caminho_util . "acessoRemessaTCE.php");
include_once (caminho_util . "stdClassPublicacaoTCE.php");
include_once (caminho_util . "stdClassPublicacaoPNCP.php");

/**
 * 
 * @param vocontrato $vocontrato
 * @return number
 */
function getNumParcelasContrato($registro){    
    $vocontrato = new vocontrato();
    $vocontrato->getDadosBanco($registro);
    
    $vocontratoinfo = new voContratoInfo();
    $vocontratoinfo->getDadosBanco($registro);
    
    //varDumpAdmin($vocontrato);
    $isEscopo = getAtributoComoBooleano($vocontratoinfo->inEscopo);
    
    $levantaExcecao = true;    
            
        $arraynumMeses = getNumMesesUltimaProrrogContratoEventoArray($vocontrato, $vocontrato->dtAssinatura, false,$levantaExcecao, $vocontratoinfo, true);
        $retorno = $arraynumMeses[0];
        
    if(!isAtributoValido($retorno) || intval($retorno) == 0){
        $retorno = getQtdMesesEntreDatasArray(array($vocontrato->dtVigenciaInicialSQL, $vocontrato->dtVigenciaFinalSQL, false, true, 0));
    }elseif($vocontrato->tpContagemPrazo == dominioTipoContagemPrazo::$CD_ANO){
        $retorno = $retorno*12;        
    }/*elseif($vocontrato->tpContagemPrazo == dominioTipoContagemPrazo::$CD_DIA){
        $retorno = 1;
    }*/
    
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

function validaInclusaoRegistroPNCP_Econti($registro){
    $funcao = constantes::$CD_FUNCAO_PUBLICAR_PNCP;
    $voDemanda = new voDemanda();
    $voDemanda->getDadosBanco($registro);
    
    $vocontrato = new vocontrato();
    $vocontrato->getDadosBanco($registro);
    
    $forcarPublicacao = $registro["forcarPublicacao"];
    $dtPublicacaoTermo = $vocontrato->dtPublicacao;
    $temDtPublicacao = isAtributoValido($dtPublicacaoTermo);
    
    if(!$forcarPublicacao && $temDtPublicacao){
        $msg = getMsgHTMLErro("Data '$dtPublicacaoTermo' de publicação do termo já preenchida.");
        throw new excecaoErroPublicacaoSistemasExternos($funcao,$msg, null, $vocontrato);
    }
    
    $vocontratoinfo = new voContratoInfo();
    $vocontratoinfo->getDadosBanco ( $registro );
    $tpcontrato = $vocontratoinfo->tipo;
    $cdmodalidade = $vocontratoinfo->vopl->cdModalidade;
    $isLeiAntiga = $vocontratoinfo->cdRegramentoPL == dominioLeiRegramentoPL::$CD_LEI_8666;
    
    if ($isLeiAntiga) {
        throw new excecaoErroPublicacaoPNCP ( "Contrato fundamentado em lei já revogada. Confirme a necessidade da publicação!" );
    }
    
    $permiteInclusao = $tpcontrato == dominioTipoContrato::$CD_TIPO_PROFISCO;
    $permiteInclusao = $permiteInclusao && ! in_array ( $vocontratoinfo->vopl->cdModalidade, dominioModalidadeProcLicitatorio::getColecaoNaoPermiteInclusaoContratacaoPROFISCO () );
    
    $isDemandaPNCPAutonomo = $permiteInclusao || isDemandaPNCPAutonomo($voDemanda);
    if (! $isDemandaPNCPAutonomo) {
        $msg = "Tipo contrato: " . dominioTipoContrato::getDescricao ( $tpcontrato );
        $msg .= "<br>Modalidade: " . dominioModalidadeProcLicitatorio::getDescricao ( $cdmodalidade );
        throw new excecaoErroPublicacaoPNCP ( "Operação não permitida!<br>$msg" );
        
        //so critica quando for pra producao
        /*if(acessoPNCP::isServidorProducao()){
            throw new excecaoErroPublicacaoSistemasExternos ( $funcao, "Demanda não permitida para envio NÃO integrado com o PEI.",null, $voDemanda);
        }*/
    }
}
/**
 * 
 * @param array $registro
 */
function validaInclusaoContratacaoPNCP_Econti($registro){
    validaInclusaoRegistroPNCP_Econti($registro);
    
    $vocontratoinfo = new voContratoInfo();
    $vocontratoinfo->getDadosBanco($registro);
    
    $vocontrato = new vocontrato();
    $vocontrato->getDadosBanco($registro);
        
    $funcao = constantes::$CD_FUNCAO_PUBLICAR_PNCP;
    $isContratoInclusoPEI = isAtributoValido($vocontratoinfo->contratoPEIntegrado);
        
    //exige-se inclusao no PEI
    if(!$isContratoInclusoPEI){
        $msg = "Para publicação no PNCP, inicialmente insira o contrato no PEI.";
        throw new excecaoErroPublicacaoSistemasExternos($funcao,$msg, null, $vocontratoinfo);
    }
    
    $anocompra = $vocontratoinfo->vopl->ano;
    $sqcompra = $vocontratoinfo->vopl->cd;
    if (! isAtributoValido ( $anocompra ) || ! isAtributoValido ( $sqcompra )) {
        throw new excecaoErroPublicacaoSistemasExternos ( $funcao, "Dados PL para inclusão da contratação inválidos! (Ano: '$anocompra' X Sq: '$sqcompra')" );
    }    
}
    
/**
 * 
 * @param array $registro
 */
function validaInclusaoPNCP_Econti($registro){
    validaInclusaoRegistroPNCP_Econti($registro);
    
    $vocontratoinfo = new voContratoInfo();
    $vocontratoinfo->getDadosBanco($registro);
    
    $vocontrato = new vocontrato();
    $vocontrato->getDadosBanco($registro);
    
    $inPendenciasContratoInfo = $vocontratoinfo->inPendencias;
    
    $funcao = constantes::$CD_FUNCAO_PUBLICAR_PNCP;
    $isContratoInclusoPEI = isAtributoValido($vocontratoinfo->contratoPEIntegrado);
    $isPendenciaPEI = existeItemNoArrayOuString(dominioAutorizacao::$CD_PENDENCIA_PEINTEGRADO, $inPendenciasContratoInfo);
        
    //exige-se inclusao no PEI
    if(!($isContratoInclusoPEI || $isPendenciaPEI)){
        $msg = "Para publicação no PNCP, inicialmente insira o contrato no PEI.";
        throw new excecaoErroPublicacaoSistemasExternos($funcao,$msg, null, $vocontratoinfo);
    }    
    
    $isAditivoPNCP = isAditivoSistemasExternos ( $vocontrato );
    $anocompra = $vocontratoinfo->anoPlContratacaoPNCP;
    $sqcompra = $vocontratoinfo->cdPlContratacaoPNCP;
    if (! isAtributoValido ( $anocompra ) || ! isAtributoValido ( $sqcompra )) {
        throw new excecaoErroPublicacaoSistemasExternos ( $funcao, "Dados contratação PL inválidos! (Ano: '$anocompra' X Sq: '$sqcompra')" );
    }

    // VALIDACAO SO PRA ADITIVO
    if ($isAditivoPNCP && ! isAtributoValido ( $vocontratoinfo->cdContratoPNCP )) {
        throw new excecaoAtributoObrigatorio ( "Número do contrato PNCP é obrigatório!" );
    }    
}

/**
 * 
 * @param voDemanda $voDemanda
 * @return boolean
 */
function isDemandaPNCPAutonomo($voDemanda){
    $isDemandaPNCPAutonomo = existeItemNoArrayOuString(dominioCaracteristicasDemanda::$CD_INTEGRACAO_ISOLADA_PNCP, $voDemanda->inCaracteristicas);
    return $isDemandaPNCPAutonomo;
}


/**
 * somente chamado no metodo MANTER
 * NAO DEVE SER CHAMADO NO METODO CONSULTAR
 * @param array $array
 * @param array $arrayDadosAlternativosTeste
 */
function validarRegistroContratoPortais($array, $arrayDadosAlternativosTeste=null){
        
    $token = $array[0];    
    $registro = $array[1];    
    $funcao = $array[3];
    
    validarRegistroContratacaoPortais($funcao, $registro);
    
    $vocontratoinfo = new voContratoInfo();
    $vocontratoinfo->getDadosBanco($registro);
    
    $vocontrato = new vocontrato();
    $vocontrato->getDadosBanco($registro);
    
    if(isFuncaoPublicarPNCP($funcao)){
        $isPNCP = true;
        acessoPNCP::normalizaDadosAlternativos($vocontratoinfo, $arrayDadosAlternativosTeste);
    }elseif (isFuncaoPublicarTCE($funcao)){
        $isTCE = true;
        acessoRemessaTCE::normalizaDadosAlternativos($vocontratoinfo, $arrayDadosAlternativosTeste);
    }else{
        throw new excecaoGenerica("Sistema Externo não reconhecido.");
    }    
        
    //varDumpAdmin($vocontrato);
    if(!isContratoValido($vocontrato)){
        throw new excecaoErroPublicacaoSistemasExternos($funcao,"Contrato inválido!");
    }        
    
    //validacao apenas para o PNCP por seguranca inicial
    if($isPNCP){
        validaInclusaoPNCP_Econti($registro);
    }
            
    if(!isAtributoValido($vocontrato->dtVigenciaInicialSQL)){
        throw new excecaoErroPublicacaoSistemasExternos($funcao,"Data vigência INICIAL obrigatória!");
    }
    
    if(!isAtributoValido($vocontrato->dtVigenciaFinalSQL)){
        throw new excecaoErroPublicacaoSistemasExternos($funcao,"Data vigência FINAL obrigatória!");
    }
        
    $inCaracteristicas = $vocontrato->inCaracteristicas;
    if(!isAtributoValido($inCaracteristicas)){
        throw new excecaoAtributoObrigatorio("Campo características do termo é obrigatório!");
    }    
}

/**
 * 
 * @param string $funcao
 * @param array $registro
 */
function validarRegistroContratacaoPortais($funcao, $registro){    
    $vocontrato = new vocontrato();
    $vocontrato->getDadosBanco($registro);
        
    if(isFuncaoPublicarPNCP($funcao)){
        $isPNCP = true;
    }elseif (isFuncaoPublicarTCE($funcao)){
        $isTCE = true;
    }else{
        throw new excecaoGenerica("Sistema Externo não reconhecido.");
    }
        
    //validacao apenas para o PNCP por seguranca inicial
    if($isPNCP){
        validaInclusaoContratacaoPNCP_Econti($registro);
    }        
    $cnpj = acessoSistemasExternos::getCNPJPorContrato($vocontrato);
    if(!isAtributoValido($cnpj)){
        throw new excecaoAtributoInvalido("CNPJ da fonte não pode ser nulo");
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

function getCNPJSistemasExternos($arrayOuStd){
    if($arrayOuStd instanceof stdClassManterSistemasExternos){
        $cnpj = $arrayOuStd->cnpj;
    }else{
        $cdOrgao = $arrayOuStd[acessoRemessaTCE::$NmParametroCdOrgaoPL];
        if(isAtributoValido($cdOrgao) && isOrgaoSAD($cdOrgao)){
            $cnpj = acessoSistemasExternos::$CNPJ_SAD;
        }else{
            $vocontrato = getVOContratoPNCP($arrayOuStd);
            $cnpj = acessoSistemasExternos::getCNPJPorContrato($vocontrato);
        }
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

function getRegistroSistemasExternos($arrayOuStd){
    if($arrayOuStd instanceof stdClassManterSistemasExternos){
        $retorno = $arrayOuStd->registro;
    }else{
        $retorno = $arrayOuStd[1];
    }
    
    return $retorno;
}

function getTokenSistemasExternos($arrayOuStd){
    if($arrayOuStd instanceof stdClassManterSistemasExternos){
        $retorno = $arrayOuStd->token;
    }else{
        $retorno = $arrayOuStd[0];
    }    
    return $retorno;
}

function isFuncaoPublicarTCE($cdFuncaoSistema){
    $retorno = $cdFuncaoSistema == constantes::$CD_FUNCAO_PUBLICAR_TCE;
    return $retorno;
}

function isFuncaoPublicarPNCP($cdFuncaoSistema){
    $retorno = $cdFuncaoSistema == constantes::$CD_FUNCAO_PUBLICAR_PNCP;
    return $retorno;
}

/**
 *
 * @param string $cdFuncaoSistema
 * @param array|stdClassManterSistemasExternos $array
 * @param boolean $levantarExcecao
 * @return string|array
 * @deprecated
 * usar consultarPublicacaoContratoGeral
 */
function consultarContratoGeral($cdFuncaoSistema, $array, $levantarExcecao=true){
    return consultarPublicacaoContratoGeralPorChave($cdFuncaoSistema, $array, $levantarExcecao=true);
}

/**
 * 
 * @param string $cdFuncaoSistema
 * @param array|stdClassManterSistemasExternos $array
 * @param boolean $levantarExcecao
 * @return string|array
 */
function consultarPublicacaoContratoGeralPorChave($cdFuncaoSistema, $array, $levantarExcecao=true){
    if(constantes::$CD_FUNCAO_PUBLICAR_TCE == $cdFuncaoSistema){
            $retorno = acessoRemessaTCE::consultarContrato($array, $levantarExcecao);
    }elseif (constantes::$CD_FUNCAO_PUBLICAR_PNCP == $cdFuncaoSistema){
            $retorno = acessoPNCP::consultarContrato($array, $levantarExcecao);
    }else{
            throw new excecaoGenerica("Sistema Externo não identificado para publicação.");
    }    
    return $retorno;
}

function consultarPublicacaoContratosPL($cdFuncaoSistema, $array, $levantarExcecao=true){
    if(constantes::$CD_FUNCAO_PUBLICAR_TCE == $cdFuncaoSistema){
            $retorno = acessoRemessaTCE::consultarContrato($array, $levantarExcecao);
    }elseif (constantes::$CD_FUNCAO_PUBLICAR_PNCP == $cdFuncaoSistema){
        $retorno = acessoPNCP::consultarContratosPL($array, $levantarExcecao);
    }else{
            throw new excecaoGenerica("Sistema Externo não identificado para publicação.");
    }    
    return $retorno;
}

    /**
 * 
 * @param voContratoInfo $vocontratoinfo
 * @param boolean $levantarExcecao
 * @return array
 */
function incluirContratacaoPNCP($vocontratoinfo, $registro=null, $levantarExcecao=true){
    $vocontrato = $vocontratoinfo->getVOContrato();
    //consulta antes para validacoes           
    if($registro == null){
        $registro = consultarDadosSistemasExternos($vocontrato, dominioTpDocumento::$CD_TP_DOC_EDITAL);
    }
    
    validaInclusaoRegistroPNCP_Econti($registro);
        
    $token = acessoRemessaTCE::getTokenAcesso($registro);
    
    try{
        $stdContratacaoTCE = consultarProcessoContratacaoRemessaTCE($vocontratoinfo, $registro, $token, $levantarExcecao);
    }catch (excecaoErroPublicacaoSistemasExternos $ex){
        //consulta TCE nao encontrada
        if($ex->temErroTratado() == excecaoErroPublicacaoSistemasExternos::$CD_ERRO_CONTRATACAO_NAOENCONTRADA){
            //a informacao da UG inativa apenas altera o endpoint para listar o PL (mesmo usado para a SAD)
            $isUGInativa = true;
            $stdContratacaoTCE = consultarProcessoContratacaoRemessaTCE($vocontratoinfo, $registro, $token, $levantarExcecao, $isUGInativa);            
        }else        
            throw $ex;
    }catch (Exception $ex){
        throw new excecaoErroPublicacaoTCE("Erro ao consultar contratação:<br>",$ex, $vocontratoinfo);    
    }
    
    //varDumpAdmin($stdContratacaoTCE);
    
    /*$vocontrato = $vocontratoinfo->getVOContrato();
    $registro = consultarDadosContratoSistemasExternos($vocontrato);
    
    $stdContratacaoTCE = new stdClassConsultaProcessoContratacaoTCE(null);    
    $stdContratacaoTCE->token = acessoPNCP::getTokenAcesso($registro);
    $stdContratacaoTCE->registro = $registro;    
    
    $cnpj = acessoPNCP::getCNPJPorContrato($vocontrato);
    $stdContratacaoTCE->cnpj = $cnpj;*/    
        
    $token = acessoPNCP::getTokenAcesso($stdContratacaoTCE->registro);
    //varDumpAdmin($stdContratacaoTCE);
    $stdClassPNCP = new stdClassManterContratacaoPNCP($stdContratacaoTCE);
    $stdClassPNCP->cnpj = $stdContratacaoTCE->cnpj;
    $stdClassPNCP->token = $token;
    $stdClassPNCP->funcao = constantes::$CD_FUNCAO_PUBLICAR_PNCP;
    $stdClassPNCP->atualizaStdClassPNCP($stdContratacaoTCE);
    return incluirContratacaoSistemaExterno($stdClassPNCP);
}

function consultarProcessoContratacaoPNCP($stdProcessoContratacao, $levantarExcecao=true){
    return consultarProcessoContratacaoPNCPDados($stdProcessoContratacao, $levantarExcecao)[0];
}
/**
 * 
 * @param stdClassPublicacaoPNCP $stdProcessoContratacao
 * @param boolean $levantarExcecao
 * @return stdClassPublicacaoARPDadosPNCP|stdClassPublicacaoContratacaoPNCP
 */
function consultarProcessoContratacaoPNCPDados($stdProcessoContratacao, $levantarExcecao=true){    
    $registro = $stdProcessoContratacao->registro;    
    //$stdProcessoContratacao->cdEndPoint = acessoPNCP::$CD_ENDPOINT_CONSULTAR_PL;

    $vocontratoinfo = new voContratoInfo();
    $vocontratoinfo->getDadosBanco($registro);
    
    //se os dados do PL consultado forem distintos do que consta no sistema, levanta erro
    if(!isAtributoValidoNenhum($vocontratoinfo->cdPlContratacaoPNCP)){
        throw new excecaoAtributoInvalido("Id. Contratação Info. não pode ser nula.");
    }
    
    $stdCodigo = stdClassFormatoCodigoPNCP::getSTDClassDeCodigo($vocontratoinfo->plContratacaoPNCP);
    $cnpj = $stdCodigo->cnpj;    
     
    $stdProcessoContratacao->ano = $vocontratoinfo->anoPlContratacaoPNCP;
    $stdProcessoContratacao->sequencial = $vocontratoinfo->cdPlContratacaoPNCP;
    $stdProcessoContratacao->cnpj = $cnpj;
    $stdProcessoContratacao->json = acessoPNCP::montarArrayJsonConsultaContratacao($stdProcessoContratacao);
    
    $array = envioRequisicaoSistemasExternosSTD($stdProcessoContratacao, $levantarExcecao);
    
    $dados = $array[3];
    $dados = converterStringJSONParaArray($dados);
    //varDumpAdmin($dados);
    if(acessoPNCP::isConsultaARP($stdProcessoContratacao)){
        $stdProcessoRetorno = new stdClassPublicacaoARPDadosPNCP($dados);
    }else{
        $stdProcessoRetorno = new stdClassPublicacaoContratacaoPNCP($dados);
    }
    
    return array($stdProcessoRetorno, $dados);
}

/**
 * 
 * @param stdClassPublicacaoContratacaoPNCP $stdProcessoContratacao
 * @param boolean $levantarExcecao
 * @return stdClassPublicacaoARPDadosPNCP|stdClassPublicacaoContratacaoPNCP
 */
function consultarPartesEnvolvidasARPPNCP($stdProcessoContratacao, $levantarExcecao=true){
    $registro = $stdProcessoContratacao->registro;
    //$stdProcessoContratacao->cdEndPoint = acessoPNCP::$CD_ENDPOINT_CONSULTAR_PL;
    
    $vocontratoinfo = new voContratoInfo();
    $vocontratoinfo->getDadosBanco($registro);
    
    //se os dados do PL consultado forem distintos do que consta no sistema, levanta erro
    if(!isAtributoValidoNenhum($vocontratoinfo->cdPlContratacaoPNCP)){
        throw new excecaoAtributoInvalido("Informe o id. Contratação para consulta de partes envolvidas.");
    }
    
    $stdCodigo = stdClassFormatoCodigoPNCP::getSTDClassDeCodigo($vocontratoinfo->plContratacaoPNCP);
    $cnpj = $stdCodigo->cnpj;
    
    $stdProcessoContratacao->ano = $vocontratoinfo->anoPlContratacaoPNCP;
    $stdProcessoContratacao->sequencial = $vocontratoinfo->cdPlContratacaoPNCP;
    $stdProcessoContratacao->cnpj = $cnpj;
    $stdProcessoContratacao->json = acessoPNCP::montarArrayJsonConsultaContratacao($stdProcessoContratacao);
    $array = envioRequisicaoSistemasExternosSTD($stdProcessoContratacao, $levantarExcecao);
    
    $dados = $array[3];
    $dados = converterStringJSONParaArray($dados);
    //varDumpAdmin($dados);
    $stdProcessoRetorno = new stdClassPublicacaoContratacaoPNCP($dados);
        
    return $stdProcessoRetorno;
}

function consultarProcessoContratacaoPNCPTESTE($vocontratoinfo, $levantarExcecao=true){
    $vocontrato = $vocontratoinfo->getVOContrato();
    $registro = consultarDadosContratoSistemasExternos($vocontrato);
    $vocontratoinfo = new voContratoInfo();
    $vocontratoinfo->getDadosBanco($registro);
    
    $token = acessoPNCP::getTokenAcesso($registro);    
              
    $stdProcessoContratacao = new stdClassPublicacaoPNCP( null );
    $stdProcessoContratacao->token = $token;
    $stdProcessoContratacao->registro = $registro;
    $stdProcessoContratacao->funcao = constantes::$CD_FUNCAO_PUBLICAR_PNCP;
    $stdProcessoContratacao->cdEndPoint = acessoPNCP::$CD_ENDPOINT_CONSULTAR_PL;
    $stdProcessoContratacao->ano = $vocontratoinfo->anoPlContratacaoPNCP;
    $stdProcessoContratacao->sequencial = $vocontratoinfo->cdPlContratacaoPNCP;

    
    return consultarProcessoContratacaoPNCP($stdProcessoContratacao);
}

/**
 * @param string $token
 * @param boolean $levantarExcecao
 * @return array
 */
function consultarAmparosLegais($token = null, $levantarExcecao=true){
    if(!isAtributoValido($token)){
        $token = acessoPNCP::getTokenAcessoSemRegistro();
    }
    $stdSistemasExternos = new stdClassPublicacaoPNCP(null);
    $stdSistemasExternos->cnpj = acessoSistemasExternos::$CNPJ_SEFAZ_TESOURO;
    $stdSistemasExternos->token = $token;
    $stdSistemasExternos->cdEndPoint = acessoSistemasExternos::$CD_ENDPOINT_CONSULTAR_AMPARO_LEGAL;
    //agora consulta o resultado da contratacao para pegar os itens
    $arrayjson = acessoPNCP::montarArrayJsonConsultaSimples($stdSistemasExternos);
    
    $stdSistemasExternos->json = $arrayjson;
    $array = envioRequisicaoSistemasExternosSTD($stdSistemasExternos, $levantarExcecao);
    $dados = $array[3];
    $dados = converterStringJSONParaArray($dados);
    //varDumpAdmin($dados);
    foreach ($dados as $item){
        $stdclass = new stdClassArray($item);
        $retorno[] = $stdclass;
    }
    
    return $retorno;
}

/**
 * @param string $token
 * @param boolean $levantarExcecao
 * @return array
 */
function consultarModalidadePNCP($token = null, $levantarExcecao=true){
    return consultarDominioPNCP(voProcLicitatorio::$nmAtrIdModalidadePNCP);
}
function consultarDominioPNCP($iddominio, $token = null, $levantarExcecao=true){
    if($iddominio == voProcLicitatorio::$nmAtrIdFundamentoLegal){
        $endpoint = acessoSistemasExternos::$CD_ENDPOINT_CONSULTAR_AMPARO_LEGAL;
    }elseif($iddominio == voProcLicitatorio::$nmAtrIdModalidadePNCP){
        $endpoint = acessoSistemasExternos::$CD_ENDPOINT_CONSULTAR_MODALIDADE;
    }elseif($iddominio == voProcLicitatorio::$nmAtrIdCriterioJulgamentoPNCP){
        $endpoint = acessoSistemasExternos::$CD_ENDPOINT_CONSULTAR_CRITERIOJULG;
    }else{
        throw new excecaoAtributoInvalido("Consulta ao dominio PNCP nao reconhecida.");
    }
    
    if(!isAtributoValido($token)){
        $token = acessoPNCP::getTokenAcessoSemRegistro();
    }
    $stdSistemasExternos = new stdClassPublicacaoPNCP(null);
    $stdSistemasExternos->cnpj = acessoSistemasExternos::$CNPJ_SEFAZ_TESOURO;
    $stdSistemasExternos->token = $token;
    $stdSistemasExternos->cdEndPoint = $endpoint;
    //agora consulta o resultado da contratacao para pegar os itens
    $arrayjson = acessoPNCP::montarArrayJsonConsultaSimples($stdSistemasExternos);
    
    $stdSistemasExternos->json = $arrayjson;
    $array = envioRequisicaoSistemasExternosSTD($stdSistemasExternos, $levantarExcecao);
    $dados = $array[3];
    $dados = converterStringJSONParaArray($dados);
    //varDumpAdmin($dados);
    foreach ($dados as $item){
        $stdclass = new stdClassArray($item);
        $retorno[] = $stdclass;
    }
    
    return $retorno;
}


/**
 * MANUAL PNCP
 * 5.18.2. Consultar conformidade entre Instrumento Convocatório, Modalidade de Contratação e Amparo Legal 
 * @param stdClassConformidade $stdClassConformidade
 * @param boolean $levantarExcecao
 * @return array|NULL
 */
function consultarConformidadeIJModalidadeAmparoLegal($stdClassConformidade = null, $levantarExcecao=true){
    if($stdClassConformidade == null){
        $stdClassConformidade = new stdClassConformidade(null);
    }
    
    $stdSistemasExternos = new stdClassPublicacaoPNCP(null);
    $stdSistemasExternos->cdEndPoint = acessoSistemasExternos::$CD_ENDPOINT_CONSULTAR_REGRA_IJ_MODALIDADE_AMPAROLEGAL;
             
    $json = acessoPNCP::getJSON_URL_Metodo($stdSistemasExternos);
    $url = $json["url"];
    $conector = "?";
    if(isAtributoValido($stdClassConformidade->modalidadeId)){
        $url .= $conector . "modalidadeId=" . $stdClassConformidade->modalidadeId;
        $conector = "&";
    }
    if(isAtributoValido($stdClassConformidade->tipoInstrumentoConvocatorioId)){
        $url .= $conector . "tipoInstrumentoConvocatorioId=" . $stdClassConformidade->tipoInstrumentoConvocatorioId;
        $conector = "&";
    }
    if(isAtributoValido($stdClassConformidade->amparoLegalId)){
        $url .= $conector . "amparoLegalId=" . $stdClassConformidade->amparoLegalId;
        $conector = "&";                
    }    
    //atualiza parametros
    $json["url"] = $url;
    $stdSistemasExternos->json = $json;     
    $array = envioRequisicaoSistemasExternosSTD($stdSistemasExternos, $levantarExcecao);
    $dados = $array[3];
    $dados = converterStringJSONParaArray($dados);
    
    //varDumpAdmin($dados);
    foreach ($dados as $item){
        $stdclass = new stdClassConformidade($item);
        $retorno[] = $stdclass;
    }    
 
    //$stdResultado = new stdClassPublicacaoPNCP($dados);    
    return $retorno;
}

/**
 * 5.22.2. Consultar conformidade entre Modalidade de Contratação e Critério de Julgamento
 * @param stdClassConformidade $stdClassConformidade
 * @param boolean $levantarExcecao
 * @return stdClassConformidade[]
 */
function consultarConformidadeModalidadeCriterioJulgamento($stdClassConformidade = null, $levantarExcecao=true){
    if($stdClassConformidade == null){
        $stdClassConformidade = new stdClassConformidade(null);
    }
    
    $stdSistemasExternos = new stdClassPublicacaoPNCP(null);
    $stdSistemasExternos->cdEndPoint = acessoSistemasExternos::$CD_ENDPOINT_CONSULTAR_REGRA_MODALIDADE_JULGAMENTO;
    
    $json = acessoPNCP::getJSON_URL_Metodo($stdSistemasExternos);
    $url = $json["url"];
    $conector = "?";
    if(isAtributoValido($stdClassConformidade->modalidadeId)){
        $url .= $conector . "modalidadeId=" . $stdClassConformidade->modalidadeId;
        $conector = "&";
    }
    if(isAtributoValido($stdClassConformidade->criterioJulgamentoId)){
        $url .= $conector . "criterioJulgamentoId=" . $stdClassConformidade->criterioJulgamentoId;
        $conector = "&";
    }
    
    //atualiza parametros
    $json["url"] = $url;
    $stdSistemasExternos->json = $json;
    $array = envioRequisicaoSistemasExternosSTD($stdSistemasExternos, $levantarExcecao);
    $dados = $array[3];
    $dados = converterStringJSONParaArray($dados);
    
    //varDumpAdmin($dados);
    foreach ($dados as $item){
        $stdclass = new stdClassConformidade($item);
        $retorno[] = $stdclass;
    }

    //$stdResultado = new stdClassPublicacaoPNCP($dados);
    return $retorno;
}

function consultarProcessoContratacaoRemessaTCE($vocontratoinfo, $registro = null, $token = null, $levantarExcecao=true, $isUGInativa=false){
    $vocontrato = $vocontratoinfo->getVOContrato();        
    if($registro == null){
        $registro = consultarDadosContratoSistemasExternos($vocontrato);
    }
    
    $vocontratoinfo = new voContratoInfo();
    $vocontratoinfo->getDadosBanco($registro);
    $idPLInfo = $vocontratoinfo->cdPlContratacaoRemessaTCE;
    
    if(!isAtributoValido($token)){
        $token = acessoRemessaTCE::getTokenAcesso($registro);
    }
    $cnpj = acessoPNCP::getCNPJPorContrato($vocontrato);

    $stdProcessoContratacao = new stdClassConsultaProcessoContratacaoTCE ( null );
    $stdProcessoContratacao->token = $token;
    $stdProcessoContratacao->registro = $registro;    
    $stdProcessoContratacao->cnpj = $cnpj;
    //se o id for nulo, ele consulta pelo ano e numero PL
    $stdProcessoContratacao->id = intval($idPLInfo);
    $stdProcessoContratacao->isUJInativa = $isUGInativa;
    // consulta o id primeiro para pegar os dados principais da contratacao
    $array = consultarProcessoContratacaoGeral ( constantes::$CD_FUNCAO_PUBLICAR_TCE, $stdProcessoContratacao );
          
        
    $dados = $array [2];
    $idPL = $dados ["id"];
    $stdProcessoContratacao = new stdClassConsultaProcessoContratacaoTCE ( $dados );
    $stdProcessoContratacao->token = $token;
    $stdProcessoContratacao->cnpj = $cnpj;
    $stdProcessoContratacao->registro = $registro;
    $stdProcessoContratacao->isUJInativa = $isUGInativa;
    
    //se os dados do PL consultado forem distintos do que consta no sistema, levanta erro
    if(!isAtributoValidoNenhum($idPLInfo) 
            && ($vocontratoinfo->vopl->ano != $stdProcessoContratacao->ano || $vocontratoinfo->vopl->cd != $stdProcessoContratacao->numero)){
        throw new excecaoAtributoInvalido("Id. Contratação Info. '$idPLInfo' difere do id. da consulta '$idPL' .");
    }
    
    //agora consulta o resultado da contratacao para pegar os itens
    $arrayjson = acessoRemessaTCE::montarArrayJsonPL($registro, $cnpj, acessoRemessaTCE::$CD_ENDPOINT_CONSULTAR_RESULTADO_CONTRATACAO, null, null, $idPL);
    $array = envioRequisicaoSistemasExternos(array($token, $cnpj, $arrayjson, constantes::$CD_FUNCAO_PUBLICAR_TCE), $levantarExcecao);
    $dados = $array[3];
    $dados = converterStringJSONParaArray($dados);
    //varDumpAdmin($dados);
    $stdResultado = new stdClassConsultaResultadoContratacaoTCE($dados);
    //inclui o id da contratacao que nao eh retornado
    $stdResultado->processoLicitatorioId = $idPL;
    $stdProcessoContratacao->stdClassResultadoContratacao = $stdResultado;
    $cnpjContrato = $registro[vopessoa::$nmAtrDoc];
    $stdItemAmostragem = $stdResultado->lotes[0]->itens[0];
    $cnpjLicitacao = $stdItemAmostragem->niFornecedor;
    
    //tenta diminuir os erros em relacao ao cnpj do contrato e do licitante
    if($cnpjLicitacao != $cnpjContrato){
        throw new excecaoErroPublicacaoTCE("Documento do fornecedor '$cnpjContrato' do termo é diferente daquele da contratação '$cnpjLicitacao' . ");
    }    
    return $stdProcessoContratacao;
}

/**
 * 
 * @param string $cdFuncaoSistema
 * @param stdClassManterSistemasExternos|array $arrayOuStd
 * @param boolean $levantarExcecao
 * @return stdClassManterSistemasExternos|array
 */
function consultarProcessoContratacaoGeral($cdFuncaoSistema, $arrayOuStd, $levantarExcecao=true){
    $registrobanco = getRegistroSistemasExternos($arrayOuStd);
            
    if(constantes::$CD_FUNCAO_PUBLICAR_TCE == $cdFuncaoSistema){
        $arrayOuStd = consultarProcessoContratacaoTCE($arrayOuStd, $levantarExcecao);
    }elseif (constantes::$CD_FUNCAO_PUBLICAR_PNCP == $cdFuncaoSistema){
        $stdpublicacao = new stdClassPublicacaoContratacaoPNCP(null);
        $stdpublicacao->registro = $registrobanco;
        $stdpublicacao->cdEndPoint = acessoSistemasExternos::$CD_ENDPOINT_CONSULTAR_PL;
        $arrayOuStd = consultarProcessoContratacaoPNCP($stdpublicacao, $levantarExcecao); 
    }else{
        throw new excecaoGenerica("Sistema Externo não identificado para publicação.");
    }
    return $arrayOuStd;
}

/**
 * 
 * @param stdClassConsultaProcessoContratacaoTCE|array $arrayOuStd
 * @param boolean $levantarExcecao
 * @return string|string[]
 */
function consultarProcessoContratacaoTCE($arrayOuStd, $levantarExcecao=true){
    /**
     ${BASE_URL}/api/webservice/processo-licitatorios?id=123&unidadeJurisdicionada=999004 ou
     ${BASE_URL}/api/webservice/processo-licitatorios?numero=001&ano=2024&unidadeJurisdicionada=999004 ou
     ${BASE_URL}/api/webservice/processo-licitatorios?numeroModalidade=001&anoModalidade=2024&modalidadeId=6&unidadeJurisdicionada=999004
     */
    $token = getTokenSistemasExternos($arrayOuStd);
    $registro = getRegistroSistemasExternos($arrayOuStd);
    $cnpj = getCNPJSistemasExternos($arrayOuStd);
    
    $endpoint = acessoRemessaTCE::$CD_ENDPOINT_CONSULTAR_PL;
    if($arrayOuStd instanceof stdClassConsultaProcessoContratacaoTCE){
        $IdPLOpcional = $arrayOuStd->id;
        $isUGInativa = $arrayOuStd->isUJInativa;
        
        //suspeito que o endpoint LISTAR serve para aqueles PL´s de outra UJ
        $uj = null; 
        if($isUGInativa){
            //$endpoint = acessoRemessaTCE::$CD_ENDPOINT_LISTAR_PL;
            $endpoint = acessoRemessaTCE::$CD_ENDPOINT_CONSULTAR_PL;
            $uj = acessoRemessaTCE::$CD_UJ_PROFISCO_INATIVA;
        }
    }    
    
    $arrayjson = acessoRemessaTCE::montarArrayJsonPL($registro, $cnpj, $endpoint , $uj, null , $IdPLOpcional, $isUGInativa);
    $arrayparam = array($token, $cnpj, $arrayjson, constantes::$CD_FUNCAO_PUBLICAR_TCE);
    try{
        $retornoPL = envioRequisicaoSistemasExternos($arrayparam, $levantarExcecao); 
        //$retornoPL = envioRequisicaoSistemasExternosSTD($arrayOuStd, $levantarExcecao);
    }catch(Exception $ex){
        //se a consulta for por uj inativa, nao consulta na SAD
        if(!$isUGInativa){
            //tenta buscar na SAD
            try{
                $arrayjson = acessoRemessaTCE::montarArrayJsonPL($registro, $cnpj, acessoRemessaTCE::$CD_ENDPOINT_LISTAR_PL, acessoRemessaTCE::$CD_UJ_SAD, null, $IdPLOpcional);
                $retornoPL = envioRequisicaoSistemasExternos($arrayparam, $levantarExcecao);
                //o retorno do novo metodo eh distinto do anterior, dai a necessidade de ajustar o array
                //varDumpAdmin($retornoPL);
                
                $dados = $retornoPL[2];
                $dados = $dados["processoLicitatorios"];
                $tamanho = sizeof($dados);
                
                if(isColecaoVazia($dados)){
                    throw new excecaoErroPublicacaoTCE("Processo de contratatação não encontrado para os dados informados!");
                }
                
                if($tamanho > 1){
                    throw new excecaoErroPublicacaoTCE("Mais de um processo de contratatação encontrado para os dados informados!");
                }
                $dados = $dados[0];
                $retornoPL = array(2 => $dados);
                
            }catch(excecaoGenerica $ex){
                $ex->acrescentarMsgExcecao("Erro ao buscar processo de contratação em outras UJ´s relacionadas, inclusive a SAD!");
                throw $ex;
            }            
        }else{
            throw $ex;
        }
        
    }
    return $retornoPL;
}

/**
 * 
 * @param vocontrato $vocontrato
 */
function isInclusaoTermoComArquivoSimultaneo($vocontrato, $funcao){
    //return isFuncaoPublicarPNCP($funcao) && !isAditivoSistemasExternos($vocontrato);    
    //11.06.2026
    // PNCP: POR ENQUANTO APENAS A CONTRATACAO E O CONTRATO permitem incluir o arquivo junto com os dados no PNCP
    //       para aditivos no PNCP, deve ser enviado o aditivo para depois enviar o arquivo
    // TCE: o TCE permite o envio do arquivo e dados simultaneos tanto no MATEr quanto em seus aditivos    
    return isFuncaoPublicarTCE($funcao) || (isFuncaoPublicarPNCP($funcao) && !isAditivoSistemasExternos($vocontrato));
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
            
        $cnpj = acessoSistemasExternos::getCNPJPorContrato($vocontrato);
        $permiteInclusaoSimultaneaComArquivo = isInclusaoTermoComArquivoSimultaneo($vocontrato, $funcao);
        if($funcao == constantes::$CD_FUNCAO_PUBLICAR_PNCP){
            $arrayjson = acessoPNCP::montarArrayJsonContrato($registro, $cnpj, $endpoint, $arrayDadosAlternativosTeste);
            //$retorno = envioRequisicaoSistemasExternos(array($token, $cnpj, $arrayjson, $funcao), $levantarExcecao);
            
            $stdclasspublicacao = new stdClassPublicacaoPNCP(null);
            $stdclasspublicacao->token = $token;
            $stdclasspublicacao->cnpj = $cnpj;
            $stdclasspublicacao->json = $arrayjson;
            $stdclasspublicacao->cdEndPoint = $endpoint;
            $stdclasspublicacao->registro = $registro;
                        
            if($permiteInclusaoSimultaneaComArquivo){
                $stdClassArquivo = new stdClassArquivoSistemasExternos();
                $stdClassArquivo->idAtribArquivo = "documento";
                $stdClassArquivo->titulodoc = "Documento";
                $stdClassArquivo->tpdoc = dominioTpDocumentoTermoSistemasExternos::$CD_CONTRATO;
                //ver no manual PNCP ou olhar no swagger
                $stdClassArquivo->idAtribTipoDocumento = "Tipo-Documento-Id";
                $stdClassArquivo->idAtribTituloDocumento = "Titulo-Documento";
                $stdClassArquivo->idAtribDadosJSON = "contrato";
                
                $stdclasspublicacao->stdClassArquivo = $stdClassArquivo;                
            }            
            $retorno = envioRequisicaoSistemasExternosSTD($stdclasspublicacao, $levantarExcecao);
        }else if($funcao == constantes::$CD_FUNCAO_PUBLICAR_TCE){                        
            $arrayjson = acessoRemessaTCE::montarArrayJsonContrato($registro, $cnpj, $endpoint, $arrayDadosAlternativosTeste);            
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
 * @param stdClassManterSistemasExternos $stdClassManterSistemasExternos
 * @param boolean $levantarExcecao
 * @return string
 */
function manterContratacaoSistemasExternos($stdClassManterSistemasExternos, $levantarExcecao=true){    
    try{
        $registro = $stdClassManterSistemasExternos->registro;                
        $funcao = $stdClassManterSistemasExternos->funcao;
                
        validarRegistroContratacaoPortais($funcao, $registro);
        
        if($funcao == constantes::$CD_FUNCAO_PUBLICAR_PNCP){
            $arrayjson = acessoPNCP::montarArrayJsonContratacao($stdClassManterSistemasExternos);
            /*varDumpAdmin($arrayjson);
            throw new excecaoGenerica("CALMA");*/
            
            $stdClassArquivo = new stdClassArquivoSistemasExternos();
            $stdClassArquivo->idAtribArquivo = "documento";            
            $stdClassArquivo->titulodoc = "Documento";
            $stdClassArquivo->tpdoc = dominioTpDocumentoTermoSistemasExternos::$CD_EDITAL;
            //ver no manual PNCP
            $stdClassArquivo->idAtribTipoDocumento = "Tipo-Documento-Id";
            $stdClassArquivo->idAtribTituloDocumento = "Titulo-Documento";
            $stdClassArquivo->idAtribDadosJSON = "compra";
            
            $stdClassManterSistemasExternos->stdClassArquivo = $stdClassArquivo;
            $stdClassManterSistemasExternos->json = $arrayjson;            
            $retorno = envioRequisicaoSistemasExternosSTD($stdClassManterSistemasExternos); 
            
        }elseif($funcao == constantes::$CD_FUNCAO_PUBLICAR_TCE){
            throw new excecaoMetodoNaoImplementado("Funcao sistemas externos nao reconhecida!");
        }else{
            throw new excecaoGenerica("Funcao sistemas externos nao reconhecida!");
        }
        
        //$retorno = envioRequisicaoSistemasExternos(array($token, $cnpj, $arrayjson, $funcao), $levantarExcecao);
        
    }catch (excecaoErroPublicacaoSistemasExternos $ex){
        //$ex->acrescentarMsgExcecao($stdClassManterSistemasExternos->i);
        throw $ex;
    }
    
    return $retorno;
}

/**
 * 
 * @param stdClassManterSistemasExternos $stdClassManterSistemasExternos
 * @param boolean $levantarExcecao
 * @return array
 */
function incluirContratacaoSistemaExterno($stdClassManterSistemasExternos, $levantarExcecao=true){
    $stdClassManterSistemasExternos->cdEndPoint = acessoSistemasExternos::$CD_ENDPOINT_INCLUIR_CONTRATACAO;
    return manterContratacaoSistemasExternos($stdClassManterSistemasExternos, $levantarExcecao);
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
    $isAditivoPNCP = isAditivoSistemasExternos($vocontrato);        
    if($isAditivoPNCP){
        $endpoint = acessoSistemasExternos::$CD_ENDPOINT_INCLUIR_TERMO;
    }    
    return manterContratoSistemasExternos($endpoint, $array, $levantarExcecao);
}
function alterarContratoSistemasExternos($array, $levantarExcecao=true){
    $vocontrato = getVOContratoPNCP($array);
    $endpoint = acessoPNCP::$CD_ENDPOINT_RETIFICAR_CONTRATO;
    $isAditivoPNCP = isAditivoSistemasExternos($vocontrato);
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

function removerItemNuloArrayJSON($dados){
    if($dados != null){
        $dados = array_filter($dados, function($value) {
            return !is_null($value);
        });
    }
    return $dados;
}
/**
 * Executa requisições para a API do PNCP com suporte a JSON ou Multipart (Arquivos).
 *
 * @param string $url URL completa do endpoint da API do PNCP.
 * @param string $token Token de autorização Bearer.
 * @param array $dados Array associativo contendo os metadados/dados da requisição.
 * @param string|null $caminhoArquivo Caminho absoluto do arquivo em disco (se houver envio de documento).
 * @param string $mimeType O tipo MIME do arquivo (Ex: 'application/pdf').
 * @return string Resposta bruta retornada pela API do PNCP.
 * @throws Exception Em caso de erros no arquivo ou falha de cURL.
 */
function enviarRequisicaoSistemasExternosComArquivo(stdClassManterSistemasExternos $arrayparam, string $mimeType = 'application/pdf', $IS_VALIDACAO_CERTIFICADO_PNCP_ATIVO = false): string
{        
    $token = $arrayparam->token;
    $dados = $arrayparam->json;
    $registro = $arrayparam->registro;
    $cdEndPoint = $arrayparam->cdEndPoint;
    $funcao = $arrayparam->funcao;
    
    $vodoc = new voDocumento();    
    
    $vocontrato = new vocontrato();
    $vocontrato->getDadosBanco($registro);
    
    $vopl = new voProcLicitatorio();
    $vopl->getDadosBanco($registro);
    
    $votermo = null;
    $istermocontrato = in_array($cdEndPoint, acessoSistemasExternos::getColecaoEndPointContrato());
    $istermoPL = in_array($cdEndPoint, acessoSistemasExternos::getColecaoEndPointProcessoContratacao());
    $isTabelaDominio = in_array($cdEndPoint, acessoSistemasExternos::getColecaoEndPointTabelaDominio());
    
    $operarComoArquivo = !in_array($cdEndPoint, acessoSistemasExternos::getColecaoEndPointConsulta());
    if($istermocontrato){
        $vodoc->getDadosBanco($registro);
        $votermo = $vocontrato;
        //opcao de inclusao de contrato no PNCP nao permite inclusao de contrato e arquivo ao mesmo tempo
        //difere da inclusao de processo de contratacao
        //$operarComoArquivo = false;
    }elseif($istermoPL){
        $vodoc->setDadosVODocRegistroSistemasExternos($registro);
                
        $votermo = $vopl;
        if($operarComoArquivo){
            if(!$vodoc->isDocValido()){
                throw new excecaoAtributoInvalido("Arquivo Inválido para a publicação em sistemas externos.");
            }
            
            if(acessoPNCP::isServidorProducao() && $vodoc->tp != dominioTpDocumento::$CD_TP_DOC_EDITAL){
                throw new excecaoAtributoInvalido("Tp. documento não permitido para a publicação em sistemas externos.");
            }            
        }
        
    }elseif(!$isTabelaDominio){
        throw new excecaoGenerica("Termo não reconhecido para envio sistemas externos. EndPoint selecionado '$cdEndPoint'.");
    }
    
    $temArquivo = $vodoc != null;                
    $stdClassArquivo = $arrayparam->stdClassArquivo;
    $idatribArquivo = $stdClassArquivo->idAtribArquivo;
    $idatribDadosJSON = $stdClassArquivo->idAtribDadosJSON;
    $idAtribTituloDoc = $stdClassArquivo->idAtribTituloDocumento;
    $tituloDoc = $vodoc->link;
    
    $idAtribTpDoc = $stdClassArquivo->idAtribTipoDocumento; 
    
    $url = $dados ["url"];
    $METODO_JSON = $dados["metodo"];
    $isdelete = $METODO_JSON == acessoSistemasExternos::$CD_METODO_DELETE;
    $isget= $METODO_JSON == acessoSistemasExternos::$CD_METODO_GET;
               
    $isTCE = isFuncaoPublicacaoTCE($funcao);
    if($isTCE){
        //esta no manual TCE
        $nmParametroCdUJ_TCE = acessoRemessaTCE::$NmmParametroCdUJ_TCE;
        $vlParametroCdUJ_TCE = $dados[$nmParametroCdUJ_TCE];
        if(isAtributoValido($vlParametroCdUJ_TCE)){
            $headerComplementar = "$nmParametroCdUJ_TCE: $vlParametroCdUJ_TCE";
            $headers[] = $headerComplementar;
        }        
    }
    
    //para nao ir para o payload
    unset($dados["url"]);
    unset($dados["metodo"]);
    //retira os campos nulo
    $dados = array_filter($dados, function($value) {
        return !is_null($value);
    });
    
    $payload = json_encode($dados, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);    
    if($payload === false){
        throw new excecaoGenerica("Erro payload montando JSON.");
    }
    
        $log .= "<br>TOKEN: $token<br>";
        $log .= "<br>URL: $url";
        $log .= "<br>JSON $payload";
    
    // Inicializa cURL
    $ch = curl_init($url);    
    if(acessoSistemasExternos::$FLAG_PRINT_LOG){
        curl_setopt($ch, CURLINFO_HEADER_OUT, true);
    }
        
    //$temArquivo = false;  
    $permiteInclusaoSimultaneaComArquivo = isInclusaoTermoComArquivoSimultaneo($vocontrato, $funcao);
    $operarComoArquivo = $operarComoArquivo && $temArquivo && !$isget && $permiteInclusaoSimultaneaComArquivo;    
    $headers = [];
    // DETECÇÃO AUTOMÁTICA: Multipart/Form-Data vs Application/JSON
    if ($operarComoArquivo) {
        if($stdClassArquivo == null){
            throw new excecaoGenerica("Erro ao operar com arquivo: Dados do arquivo a enviar não informados.");
        }
        $tpDoc = dominioTpDocumentoTermoSistemasExternos::getTipoDocumento($votermo);
        $linkdoc = $vodoc->link;
        if(!isAtributoValido($linkdoc)){
            throw new excecaoGenerica("Arquivo informado inválido. Verifique se o nome foi registrado corretamente.");
        }
        $stdClassArquivo->titulodoc = $linkdoc;
        
        if(isAtributoValido($idAtribTituloDoc)){
            $headers[] = "$idAtribTituloDoc: $tituloDoc";
        }
        if(isAtributoValido($idAtribTpDoc)){
            $headers[] = "$idAtribTpDoc: $tpDoc";
        }        
        $caminhoArquivo = $vodoc->getEnderecoFisico();
        // --- Fluxo 1: Envio com Arquivo (Multipart/Form-Data) ---
        if (!file_exists($caminhoArquivo)) {
            throw new excecaoGenerica("O arquivo não foi encontrado no caminho informado: " . $caminhoArquivo);
        }
        
        // Obtém o caminho absoluto e o nome do arquivo
        $caminhoReal = realpath($caminhoArquivo);
        $nomeArquivo = basename($caminhoReal);
        // Prepara os dados para o formulário
        $postFields = [
                $idatribArquivo => new CURLFile($caminhoReal, $mimeType, $nomeArquivo),
        ];                   
        
        if($arrayparam->json != null){
            $caminhoAbsoluto = getPastaExportacao(true, false, true);
            $nmarquivoJson = "arquivojson.json";
            
            /*$raiz = $_SERVER['DOCUMENT_ROOT'];
            $pasta = $raiz . "/Documentos/Exportacao/PNCP";
            $arquivocompleto = $pasta . "/" . $nmarquivoJson;*/            
            $arrayArquivo = criarArquivo($caminhoAbsoluto, $nmarquivoJson, $payload);
            $flagArquivo = $arrayArquivo[0];
            $log .= $arrayArquivo[1];
            $caminhoReal = realpath(getCaminhoFisicoArquivo($caminhoAbsoluto, $nmarquivoJson));
            
            if($flagArquivo){                
                $nomeArquivo = basename($caminhoReal);                
                $postFields[$idatribDadosJSON] = new CURLFile($caminhoReal, "application/json", $nomeArquivo);
            }            
        }
        // ATENÇÃO: NUNCA declare "Content-Type: multipart/form-data" manualmente aqui.
        // Ao passar o array acima, o PHP cURL gera o cabeçalho e o boundary automaticamente.
        
        //SO FUNCIONA SETANDO A CONFIG ABAIXO que simula envio por formulario navegador
        //curl_setopt($ch, CURLOPT_POST, true); // Definir o metodo como POST
        
    } else {
        //quando o metodo nao eh de arquivo e for consulta, nao tera postfield no formato de arquivo
        //devendo ser enviado somente, e no maximo como JSON
        $postFields = $payload;        
        // --- Fluxo 2: Envio Estritamente de Dados (Application/JSON) ---
        $headers[] = "Accept: application/json";
        $headers[] = 'Content-Type: application/json'; // Declarado manualmente apenas no fluxo JSON puro        
    }
    
    //para o token ficar em ultimo
    if(isAtributoValido($token)){
        $headers[] = 'Authorization: Bearer ' . $token; // Adicionar o Bearer Token;
    }    
    
    //adiciona mais config 
    //a de baixo para evitar codigo de retorno intermediario
    //ex. de retornar codigo 100 intermediario quando deveria esperar ate o final para retornar 200 ou 201
    //Dai zera o cabeçalho "Expect", desativando o retorno 100 Continue
    if(!isColecaoVazia($headers)){
        $headers[] = 'Expect:';
    }
                        
    // Configura a requisicao
    curl_setopt($ch, CURLOPT_HTTP_VERSION, CURL_HTTP_VERSION_1_1);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true); // Retornar a resposta como string
    
    if(acessoSistemasExternos::$FLAG_PRINT_LOG){
        varDumpAdmin("EH METODO '$METODO_JSON'");
    }
    
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $METODO_JSON);
    
    /*if($METODO_JSON == acessoSistemasExternos::$CD_METODO_POST){
        //O METODO ABAIXO SO EH USADO PARA ENVIO POR FORMULARIO
        curl_setopt($ch, CURLOPT_POST, true); // Definir o metodo como POST
    }elseif($METODO_JSON == acessoSistemasExternos::$CD_METODO_PUT){
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'PUT');
    }*/
        
    if($isget){
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    }
                
    curl_setopt($ch, CURLOPT_HEADER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    // Vincula os campos do formulário à conexão
    //multipart/form-data: Ao usar um array no CURLOPT_POSTFIELDS com um objeto CURLFile, o cURL define automaticamente o Content-Type da requisição para "multipart/form-data".
    curl_setopt($ch, CURLOPT_POSTFIELDS, $postFields);    
    
    if(!$IS_VALIDACAO_CERTIFICADO_PNCP_ATIVO){
        //DESABILITAR CERTIFICADO
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
    }
    
    // --- NOVAS OPÇÕES DE TIMEOUT ---
    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 30); // Tentar conectar por no máximo 30 segundos
    curl_setopt($ch, CURLOPT_TIMEOUT, 90);       // Tempo total da requisição (conexão + envio + resposta) em 60 segundos
    // Você pode ajustar esses valores. Comece com 30/60. Se ainda der timeout, tente 60/90 ou 60/120.
    
    if(acessoSistemasExternos::$FLAG_EXECUTAR){
        // Executa a e armazena a resposta
        $response = curl_exec($ch);
        
        if ($response === false) {
            $error = curl_error($ch);
            $errno = curl_errno($ch);
            $msgex = "Erro cURL: " . $error . " (Código: " . $errno . ")\n";
            $log .= "<br>$msgex";
            
            throw new excecaoErroPublicacaoSistemasExternos($funcao, "Erro conexão: $msgex");
        }else{
            $log .= "<br>Conexão realizada!\n";
        }
        
        $log .= getTextoHTMLNegrito("<BR>DADOS HEADER REQUISICAO: ") . curl_getinfo($ch, CURLINFO_HEADER_OUT);
        if(acessoSistemasExternos::$FLAG_PRINT_LOG){
            varDumpAdmin($log);
        }
        
        // Fecha a sessaoo cURL
        curl_close($ch);
    }
    
    //deletarArquivo($nmarquivoJson);
    // Retorna a resposta
    //varDumpAdmin($response);
    return $response;
}
  
/**
 * 
 * @param stdClassConformidade $stdClassConformidade
 * @return string
 */
function getLogDadosConformidadeEsperada($stdClassConformidade, $temErroTratado){
    $tpInstrumentoConvoc = $stdClassConformidade->tipoInstrumentoConvocatorioId;
    $idmod = $stdClassConformidade->modalidadeId;
    $idjulg = $stdClassConformidade->criterioJulgamentoId;
    $amparo = $stdClassConformidade->amparoLegalId;
    
    if($temErroTratado == excecaoErroPublicacaoSistemasExternos::$CD_ERRO_CONFORMIDADE_GERAL){
        $stdClassConformidade->tipoInstrumentoConvocatorioId = null;
        $stdClassConformidade->amparoLegalId = null;
        $arraystdconfo = consultarConformidadeIJModalidadeAmparoLegal($stdClassConformidade);
    }else{
        //criterio de jultamento eh so no item
        $arraystdconfo = consultarConformidadeModalidadeCriterioJulgamento($stdClassConformidade);
    }     
        
    $log .= "<br>DADOS ENVIADOS: Inst.Convocatório: $tpInstrumentoConvoc | Modalidade: $idmod | Julgamento: $idjulg | Amparo.Legal: $amparo";
    if($arraystdconfo == null || isColecaoSemQualquerValor($arraystdconfo)){
        return $log;
    }
            
    $log .= "<br>Conformidade esperada:";
    foreach ($arraystdconfo as $std){
         $idmod = $std->modalidade->id;
         $idjulg = $std->criterioJulgamento->id;
         $tpInstrumentoConvoc = $std->tipoInstrumentoConvocatorio->id;
         $amparo = $std->amparoLegal->id;
        //$dsjulg = dominiojModalidadeProcLicitatorio::getDescricao($idmod);
        $log .= "<br>Inst.Convocatório: $tpInstrumentoConvoc | Modalidade: $idmod | Julgamento: $idjulg | Amparo.Legal: $amparo";
    }    
    return $log;
}
/**
 * funcao oficial para enviar requisicao 
 * @return string
 */
function envioRequisicaoSistemasExternosSTD(stdClassManterSistemasExternos $arrayparam, $levantarExcecao = true){
    $cnpj = $arrayparam->cnpj;
    $dados = $arrayparam->json;
    $funcao = $arrayparam->funcao;
            
    $urljson =  $dados["url"];
    if(isFuncaoPublicacaoPNCP($funcao)){
        $url = acessoPNCP::getServidorAPI(array(false, $cnpj), $urljson);
    }elseif(isFuncaoPublicacaoTCE($funcao)){
        $url = acessoRemessaTCE::getServidorAPI(array(false, $cnpj), $urljson);
    }else{
        throw new excecaoGenerica("Sistema Externo não reconhecido **");
    }
    
    if(!acessoSistemasExternos::isServidorProducaoFuncao($funcao)){
        echoo(getMsgHTMLErro("ATENCAO AMBIENTE TREINAMENTO '$funcao'!"));
    }    
    
    //atualiza a url
    $arrayparam->json["url"] = $url;
    //$retorno = envioRequisicaoSistemasExternos($arrayparam);
    $retorno = enviarRequisicaoSistemasExternosComArquivo($arrayparam);
    
    $arraylog = tratarExcecaoSistemasExternos($retorno, $arrayparam, $levantarExcecao);    
    return $arraylog;
}

/**
 * funcao oficial para enviar requisicao 
 * @param stdClassManterSistemasExternos|array $arrayparam
 * @param boolean $levantarExcecao
 * @return array(boolean,
 */    
function envioRequisicaoSistemasExternos($arrayparam, $levantarExcecao=true){
    if($arrayparam instanceof stdClassManterSistemasExternos){
        $token = $arrayparam->token;
        $cnpj = $arrayparam->cnpj;
        $arrayjson= $arrayparam->json;
        $funcao= $arrayparam->funcao;
    }else{
        $token = $arrayparam[0];
        $cnpj = $arrayparam[1];
        $arrayjson= $arrayparam[2];
        $funcao= $arrayparam[3];        
        $urlAlternativa= $arrayparam[4];
    }
    
    $url = $urlAlternativa;
    if(!isAtributoValido($urlAlternativa)){
        $urljson =  $arrayjson["url"];
        if(isFuncaoPublicacaoPNCP($funcao)){
            $url = acessoPNCP::getServidorAPI(array(false, $cnpj), $urljson);
        }else{
            $url = acessoRemessaTCE::getServidorAPI(array(false, $cnpj), $urljson);
        }        
    }     
    /*$token = $array[0];    
    $arrayjson = $array[1];*/
    $retorno = enviarRequisicaoComToken($arrayjson, $token, $url); 
    
    $arraylog = tratarExcecaoSistemasExternos($retorno, $arrayparam, $levantarExcecao); 
    $booleano = $arraylog[0];
    $arraydados = $arraylog[1];
    $log = $arraydados[0];   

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
function enviarRequisicaoComToken($arrayjson, $token, $url, $trazerComoString=true, $forcaoconexao=false, $IS_VALIDACAO_CERTIFICADO_PNCP_ATIVO=false, $temArquivo=false) {
    $METODO_JSON = $arrayjson["metodo"];    
    unset($arrayjson["metodo"]);
    unset($arrayjson["url"]);
    
    //esta no manual TCE
    $nmParametroCdUJ_TCE = acessoRemessaTCE::$NmmParametroCdUJ_TCE;
    $vlParametroCdUJ_TCE = $arrayjson[$nmParametroCdUJ_TCE];
    
    /*$headerComplementar = "CodigoTCE_UJ: 999375";
    $incluirHeaderUj = true;*/
    if(isAtributoValido($vlParametroCdUJ_TCE)){
        $headerComplementar = "$nmParametroCdUJ_TCE: $vlParametroCdUJ_TCE";
        $incluirHeaderUj = true;
    }    
    
    $isdelete = $METODO_JSON == acessoPNCP::$CD_METODO_DELETE;
    $isget= $METODO_JSON == acessoPNCP::$CD_METODO_GET;

		//$payload = json_encode($arrayjson, JSON_UNESCAPED_UNICODE);
		$payload = json_encode($arrayjson, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
				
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
		
		$tpenvioDados = "application/json";
		if(!$temArquivo){
		    //quando nao tem arquivo, o envio se dah via JSON
		    $arrayHEADER = array(
		            'Content-Type: ' . $tpenvioDados, // Definir o tipo de conteudo
		            'Content-Length: ' . strlen($payload), // Definir o comprimento do payload
		    );
		}
		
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
		    //METODO GET ALTERA O HEADER
		    $arrayHEADER = array(
		            'Accept: application/json', // GET
		    );
		}		
				
		if($incluirHeaderUj){
		    $arrayHEADER[] = $headerComplementar;
		}
		
		//$arrayHEADER[] = "codigoUj: 999375";
		
		//para o token ficar em ultimo
		$arrayHEADER[] = acessoSistemasExternos::getHeaderToken($token); // Adicionar o Bearer Token;
		//adiciona mais config
		//a de baixo para evitar codigo de retorno intermediario
		//ex. de retornar codigo 100 intermediario quando deveria esperar ate o final para retornar 200 ou 201
		//Dai zera o cabeçalho "Expect", desativando o retorno 100 Continue
		//SE INCLUI A LINHA ABAIXO DÁ ERRO NO REMESSA TCE
		//$arrayHEADER[] = 'Expect:';			
				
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
    			    			
    			$msgex = "Erro cURL: " . $error . " (Código: " . $errno . ")\n";
    			$log .= "<br>$msgex";
    			
    			throw new excecaoErroPublicacaoSistemasExternos("ato de executar", "Erro conexão: $msgex");
    			
    		}else{
    		    $log .= "Conexão realizada!\n";
    		}
    		
    		$log .= "<BR>DADOS HEADER REQUISICAO: " . curl_getinfo($ch, CURLINFO_HEADER_OUT);
    		if(acessoSistemasExternos::$FLAG_PRINT_LOG){
    		    varDumpAdmin($log);
    		}
    	
    		// Fecha a sessï¿½o cURL
    		curl_close($ch);
		}
	
		// Retorna a resposta
		//varDumpAdmin($response);
		return $response;
	}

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

function isCodigoPNCPValido(vocontratoinfo $vocontratoinfo, $permitenulo=true, $isContratacao=false) {
    $retorno = true;
    $isnulovalido = $permitenulo;
    $codigo = $vocontratoinfo->contratoPNCP;
    $categoria = 2;
    if($isContratacao){
        $categoria = 1;
        $codigo = $vocontratoinfo->plContratacaoPNCP;
    }
    try {
        $array = getArrayDadosPorNumeroPNCP($codigo);
        $cnpj = $array[0];
        $categoria = $array[1];
        $numero = $array[2];
        $ano = $array[3];
        //$ano = intval($ano, 10);
        $isAnoNumero = is_numeric($ano);
        $isCdNumero = is_numeric($numero);
        
        //varDumpAdmin("$ano &  $numero");
        
        $isdocvalido = documentoPessoa::isDocumentoValido($cnpj);
        $iscategoriavalida = intval($categoria) == $categoria;
        $isnulovalido = $isnulovalido && !isAtributoValidoNenhum($codigo);
    } catch (Exception $e) {
        $retorno = false;
    }
    
    $retorno = $isnulovalido || ($retorno && $isdocvalido && $iscategoriavalida && $isAnoNumero && $isCdNumero);
        
    return $retorno;
}

function isCodigoContratoPNCPValido(vocontratoinfo $vocontratoinfo, $permitenulo=true) {    
    return isCodigoPNCPValido($vocontratoinfo, $permitenulo);
}

function isCodigoProcessoContratacaoPNCPValido(vocontratoinfo $vocontratoinfo, $permitenulo=true) {
    return isCodigoPNCPValido($vocontratoinfo, $permitenulo, true);
}

function getCNPJPorNumeroContratoPNCP($contratoPNCP){
    $array = getArrayDadosPorNumeroPNCP($contratoPNCP);
    return $array[0];
}

function getNumPNCPARPPorId($idARPPNCP){
    $array = getArrayDadosPorNumeroPNCP($idARPPNCP);
    $numstr = $array[4];
    return $numstr;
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
 * 4 - complemento ARP Ex.: 10572014001024-1-000017/2025-000003
 */
function getArrayDadosPorNumeroPNCP($numeroPNCP, $levantarExcecao=true){
    //Id contrato PNCP: 10572014000133-2-000001/2024
    $retorno = null;
    if(!isAtributoValido($numeroPNCP) && $levantarExcecao){
        throw new excecaoAtributoObrigatorio("Numero PNCP nao pode ser nulo.");
    }
    $array = explode("-", $numeroPNCP);
    
    if(isColecaoVazia($array) || sizeof($array)>4){
        throw new excecaoAtributoObrigatorio("Formato Numero PNCP '$numeroPNCP' inválido.");
    }
    //cnpj
    $retorno[] = $array[0];
    //categoria
    $retorno[] = $array[1];
    
    //se existir
    $complemento = $array[3];
    $resto = $array[2];
    $arraydados = explode("/", $resto);
    //numero
    $retorno[] = $arraydados[0];
    //ano
    $retorno[] = $arraydados[1];
    //complemento
    $retorno[] = $complemento;
    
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
 * @param string $responseAPI
 * @param stdClassManterSistemasExternos|array $arrayparam
 * @param boolean $levantarExcecao
 * @return array(boolean, arraydados) => arraydados retorna os dados relevantes para serem tratados com o retorno do request
 */
function tratarExcecaoSistemasExternos($responseAPI, $arrayparam, $levantarExcecao=true){
    if($arrayparam instanceof stdClassManterSistemasExternos){
        $funcao= $arrayparam->funcao;
    }else{
        $funcao= $arrayparam[3];
    }
    
    $log = "";
    $conector="";
    $executouSucesso = false;
    $array = array();
   
    // Processa o response
    if($responseAPI !== false){
        $parsedData = parseHttpResponse($responseAPI);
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
            
            //por enquanto so funciona para as respostas do PNCP
            //ainda dá erro para resposta do TCE
            $stdclass = stdClassPNCPResposta::getStdClassDeString($responseAPI, false);
            if(!isAtributoValido($erro)){
                $erro = $stdclass->error;
            }
            if(!isAtributoValido($status)){
                $status = $stdclass->status;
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
                }else if($INT_status == excecaoErroPublicacaoSistemasExternos::$CD_STATUS_CONSULTA_VAZIA){
                    $erro .= "Consulta realizada, porém vazia!";
                    $conectorErro = "<br>";
                }
                
                $msg = $arrayJSON_BODY['message'];
                if(!isAtributoValido($msg)){                    
                    $msg = $stdclass->message;
                }
                $str1 = "naturezaId";
                if(existeStr1NaStr2PHP($str1, $erro) || existeStr1NaStr2PHP($str1, $msg)){
                    $msg .= "Verifique a classificação do contrato em '".(new voContratoInfo())->getTituloJSPComLinkPesquisa()."', para determinar a natureza do objeto!";
                }
                
                if(is_string($body)){
                    $arraytemp = explode("JSON parse error", $body);
                    //$arraytemp = explode("JSON parse error", $arraytemp[1]);
                    //varDumpAdmin($arraytemp[1]);
                    $erro .= $conectorErro . $arraytemp[1];
                    $msg .= "<br><br>$body";
                }
              
                if(!isAtributoValido($erro)){
                    $erro = $status_line;
                }
                
              // Exemplo de como acessar os dados:        
              //$log.= $conector . "<h2>ERRO => dados do Corpo JSON:</h2>";
              $log.= $conector . "ERRO => dados do Corpo JSON:<br>";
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
        //varDumpAdmin($responseAPI);
        $log = $mensagem = "Servidor Sistemas Externos sem resposta.";
        $erroresposta = "Verifique com a equipe de redes se o link '$link' do servidor está sem bloqueio.";
        $status = excecaoErroPublicacaoSistemasExternos::$CD_STATUS_SEM_RESPOSTA;
    }
    
    if(acessoSistemasExternos::$FLAG_PRINT_LOG){
        varDumpAdmin("RESPOSTA");
        varDumpAdmin($responseAPI);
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
        
        $arraytemp = explode("<br>", $mensagem);
        $ex->erroTratado = $arraytemp[0];        
        
        //Atributo 'dataAberturaProposta' inválido.
        $temErroTratado = $ex->temErroTratado();
        if($temErroTratado == excecaoErroPublicacaoSistemasExternos::$CD_ERRO_ATRIBUTO_INVALIDO){
            $nmAtribto = $ex->getNmAtributoInvalido();
            $ex->acrescentarMsgExcecao("Valor atributo [ ".toString($arrayparam->$nmAtribto)." ].");
        }elseif($temErroTratado == excecaoErroPublicacaoSistemasExternos::$CD_ERRO_CONFORMIDADE_ITEM){
            $nuitem = $ex->getNuItemErroConformidade();
            $stdiTem = $arrayparam->getItemPorId($nuitem);
            
            $dados = $stdiTem->getArrayJSON();
            $dados = removerItemNuloArrayJSON($dados);
            
            $stdClassConformidade = new stdClassConformidade($arrayparam->getArrayJSON());
            $msgAux = getLogDadosConformidadeEsperada($stdClassConformidade, $temErroTratado);
            
            $ex->acrescentarMsgExcecao("Item Erro [ nº $nuitem ]<br>$msgAux<br><br>DADOS:<br>" . toString($dados));
        }elseif($temErroTratado == excecaoErroPublicacaoSistemasExternos::$CD_ERRO_CONFORMIDADE_GERAL){
            $dados = removerItemNuloArrayJSON($dados);
            
            $stdClassConformidade = new stdClassConformidade($arrayparam->getArrayJSON());
            $msgAux = getLogDadosConformidadeEsperada($stdClassConformidade,$temErroTratado);
            
            $ex->acrescentarMsgExcecao($msgAux);            
        }
            
       throw $ex;
    }     
    
    return array($executouSucesso, array($log . $logsucesso, $location), $array, $body);
}

/**
 * funcao que formata o codigo recebido das chamadas ao PNCP
 * @param string $location
 * @param voContratoInfo $vocontratoinfoaatualizar 
 * @param string $retorno 
 */
function getCodigoRetornoPNCPFormatadoSucesso($location, &$vocontratoinfoaatualizar=null){
    //location: https://treina.pncp.gov.br/api/pncp/v1/orgaos/10000000000003/contratos/2021/1    
    //"https://pncp.gov.br/pncp-api/v1/orgaos/10572014000133/contratos/2026/10"    
    //ADITIVO https://pncp.gov.br/pncp-api/v1/orgaos/10572014000133/contratos/2026/13/termos/1
    $arrayPNCP = explode("/termos/", $location);
    if(!isAtributoArrayVazio($arrayPNCP)){
        $location = $arrayPNCP[0];
        $numTA = $arrayPNCP[1];
        $isAditivo = isAtributoValido($numTA) && is_numeric($numTA);
    }
 
    $arrayPNCP = explode("/", $location);
    $ultimosQuatro = array_slice($arrayPNCP, -4);
    $cnpjtemp = $ultimosQuatro[0];
    $tipo = $ultimosQuatro[1];
    $ano = $ultimosQuatro[2];
    $codigo = $ultimosQuatro[3];
    if($tipo == "contratos"){
        $tpPNCP = "2";
        $nmAtributoAtualizar = "contratoPNCP";
    }elseif($tipo == "compras"){
        //10572014001024-1-000017/2024
        $tpPNCP = "1";
        $nmAtributoAtualizar = "plContratacaoPNCP";
    }    
    
    if(isAtributoValido($tpPNCP)){
        $retorno = $cnpjtemp . "-".$tpPNCP. "-" . complementarZerosAEsquerda($codigo, 6) . "/" . $ano;        
        if($vocontratoinfoaatualizar != null){
            $vocontratoinfoaatualizar->anoContratoPNCP = $ano;
            $vocontratoinfoaatualizar->cdContratoPNCP = $codigo;  
            $vocontratoinfoaatualizar->$nmAtributoAtualizar = $retorno;            
        }
    }
    return $retorno;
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

/**
 * 
 * @param voContratoInfo $vocontratoinfo
 */
function isLinkPNCPValido($vocontratoinfo){
    $iscontratovalido = isCodigoContratoPNCPValido($vocontratoinfo, false);
    $iscontratACAOvalido = isCodigoProcessoContratacaoPNCPValido($vocontratoinfo, false);
    //varDumpAdmin("$iscontratovalido || $iscontratACAOvalido ");
    $retorno = $iscontratovalido || $iscontratACAOvalido;
    return $retorno;
}
    
function getLinkContratoPNCPVO($vocontratoinfo){
    return getLinkContratoPNCPVOArray($vocontratoinfo)[0];
}
/**
 * 
 * @param voContratoInfo $vocontratoinfo
 * @return string
 */
function getLinkContratoPNCPVOArray($vocontratoinfo){
    $iscontratovalido = isCodigoContratoPNCPValido($vocontratoinfo, false);
    $iscontratACAOvalido = isCodigoProcessoContratacaoPNCPValido($vocontratoinfo, false);
    
    $contratoPNCP = $vocontratoinfo->contratoPNCP;    
    $contratacaoPNCP = $vocontratoinfo->plContratacaoPNCP;
    $temlinkValido = isLinkPNCPValido($vocontratoinfo);
    if($iscontratovalido){
        $cnpj = getCNPJPorNumeroContratoPNCP($contratoPNCP);
        $anoContrato = $vocontratoinfo->anoContratoPNCP;
        $sqContrato = $vocontratoinfo->cdContratoPNCP;        
    }elseif($iscontratACAOvalido){        
        $isContratacao = true;
        $cnpj = getCNPJPorNumeroContratoPNCP($contratacaoPNCP);        
        $anoContrato = $vocontratoinfo->anoPlContratacaoPNCP;
        $sqContrato = $vocontratoinfo->cdPlContratacaoPNCP;        
    }
    //$retorno = false;
    if($temlinkValido){
        $retorno = getLinkContratoPNCP($cnpj, $anoContrato, $sqContrato, $isContratacao);
    }
    return array($retorno, $isContratacao);
}

/**
 * 
 * @param string $cnpj
 * @param string $anoContrato
 * @param string $sqContrato
 * @return boolean|string
 */
function getLinkContratoPNCP($cnpj, $anoContrato, $sqContrato, $isContratacao=false){
    //EXEMPLO location: https://treina.pncp.gov.br/api/pncp/v1/orgaos/10000000000003/contratos/2021/1
    $urlbase = acessoPNCP::getLinkServidor(true);    
    //https://treina.pncp.gov.br/app/contratos/10572014000133/2024/14    
        
    //$retorno = $urlbase . "/app/contratos/$cnpj/$anoContrato/" . intval($sqContrato);
    
    $link = "/app/contratos";
    if($isContratacao){
        $link = "/app/editais";
    }
    
    //https://pncp.gov.br/app/contratos/10572014000133/2026/9
    if(!isAtributoValidoNenhum($cnpj) || !isAtributoValidoNenhum($anoContrato) || !isAtributoValidoNenhum($sqContrato) ){
        $retorno = false;
    }else{
        $retorno = $urlbase . $link . "/$cnpj/$anoContrato/" . intval($sqContrato);
    }    
    return $retorno;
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

/**
 * exemplo 10572014001024-2-000001/2026
 * @param string $contratoPNCP
 * @param boolean $levantarexcecao
 * @return array
 */
function isContratoPNCPFormatoValido($contratoPNCP, $levantarexcecao=true){
    return isContratoPNCPFormatoValidoLog($contratoPNCP, $levantarexcecao)[0];
}

function isContratacaoPNCPFormatoValido($contratoPNCP, $levantarexcecao=true){
    return isContratoPNCPFormatoValidoLog($contratoPNCP, $levantarexcecao, true)[0];
}

function isContratoPNCPFormatoValidoLog($contratoPNCP, $levantarexcecao=true, $iscontratacao=false){
    $tipovalidar = 2;
    if($iscontratacao){
        $tipovalidar = 1;
    }
    $array = getArrayContratoPNCP($contratoPNCP);
    $cnpj = $array[0];
    $tipo = $array[1];
    $cd = $array[2];
    $ano = $array[3];
    
    $retorno = true;
    $mgcomum = "ERRO CÓDIGO PNCP:";
    $conector = "";
    if(!isAtributoValido($cnpj) || !acessoPNCP::isCNPJValido($cnpj)){
        $msgtemp .= $conector . "$mgcomum CNPJ '$cnpj' inválido";
        if($levantarexcecao){
            throw new excecaoGenerica($msgtemp);
        }
        $retorno = false;
        $conector = "<br>";
    }
    
    if(!isAtributoValido($tipo) || intval($tipo) != $tipovalidar){
        $msgtemp .= $conector . "$mgcomum TIPOCÓDIGO '$tipo' inválido";
        if($levantarexcecao){
            throw new excecaoGenerica($msgtemp);
        }
        $retorno = false;
        $conector = "<br>";
    }
    
    if(!isAtributoValido($cd) || strlen($cd) != 6){
        $msgtemp .= $conector . "$mgcomum CÓDIGO '$cd' inválido";
        if($levantarexcecao){
            throw new excecaoGenerica($msgtemp);
        }
        $retorno = false;
        $conector = "<br>";
    }
    
    if(!isAtributoValido($ano) || strlen($ano) != 4){
        $msgtemp .= $conector . "$mgcomum ANO '$ano' inválido";
        if($levantarexcecao){
            throw new excecaoGenerica($msgtemp);
        }
        $retorno = false;
        $conector = "<br>";
    }        
    
    return array($retorno, $msgtemp);
}

/**
 * 10572014001024-2-000001/2026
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
    try {
        //validacao do conteudo do arquivo deve ser ultima, porque a partir daqui vai permitir oupload, que nao pode voltar atras
        $endereco = $vodoc->getEnderecoFisico();
        $arraylog = lerConteudoArquivoLocalArray($endereco);
        $conteudoarquivo = $arraylog[0];
        $retorno = $conteudoarquivo !== false;
    } catch (Exception $e) {
        if($levantarexcecao){
            throw $e;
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
    $array = acessoRemessaTCE::consultarContrato(array($token, $registro));
    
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


/**
 * Converte uma string JSON em um array associativo do PHP.
 *
 * @param string $jsonString A string no formato JSON.
 * @return array|null Retorna o array associativo ou null se for inválido.
 */
function converterStringJSONParaArray(null|string $jsonString): ?array {
    if(isAtributoValido($jsonString)){
        // O segundo parâmetro 'true' força a conversão para array associativo
        $array = json_decode($jsonString, true);
        
        // Verifica se houve erro na decodificação do JSON
        if (json_last_error() !== JSON_ERROR_NONE) {
            return null;
        }
    }    
    return $array;
}

function getTipoFormularioEnvioDados($temArquivo=false){
    $retorno = "application/json";
    if($temArquivo){
        $retorno = "multipart/form-data";
    }
    return $retorno;
}

/**
 * 
 * @param vocontrato $vocontrato
 * @param int[]|int $estagio
 */
function validaEstagioContratoTCE($vocontrato, $estagio){
    if(!is_array($estagio)){
        $estagio = array($estagio);
    }
    
    if(isContratoValido($vocontrato)){
        try {
            $array = consultarDadosContratoTCE($vocontrato);
            $idEstagio = $array["estagioContratoId"];
            //melhorar o trecho abaixo para identificar corretamente quais situacoes no remessa serao consideradas validas
            $isestagiovalido = $array != null && in_array($idEstagio, $estagio);
            if(!$isestagiovalido){
                throw new excecaoGenerica("ERRO MONITORADO: verifique o estágio '" . dominioEstagioRemessaTCE::getDescricao($idEstagio) . "' do termo na remessa TCE!", 0, null, $vocontrato);
            }
        } catch (excecaoErroPublicacaoSistemasExternos $e) {
            $status = $e->statusPCNP;
            $isErroTermoNaoExiste = $e->isTermoInexistente();
            if($status != excecaoErroPublicacaoSistemasExternos::$CD_STATUS_SEM_RESPOSTA){
                if($isErroTermoNaoExiste){
                    throw new excecaoErroPublicacaoSistemasExternos(constantes::$CD_FUNCAO_PUBLICAR_TCE
                            , "Instrumento Jurídico NÃO encontrado. Confirme se a inclusão se deu corretamente!",null, $vocontrato);
                }else{
                    throw $e;
                }
            }else{
                throw new excecaoErroPublicacaoSistemasExternos(constantes::$CD_FUNCAO_PUBLICAR_TCE, "Sistema sem resposta. Prudente validar se o instrumento jurídico está EM EXECUÇÃO no TCE.", null, $vocontrato);
            }
        }
    }else{
        throw new excecaoGenerica("ERRO MONITORADO: contrato MATER obrigatorio para validacao do estagio do termo no Remessa TCE!",0, null, $vocontrato);
    }    
}

/**
 *
 * No ambiente de testes, para impedir a continuidade levantar excecaoErroPublicacaoTCE
 * Para registrar o erro, mas continuar com a execucao levantar qq outra excecao diferente de excecaoErroPublicacaoTCE
 * @param string $funcao
 * @param voDemanda|voDemandaTramitacao $vo
 */
function validarPublicacaoSistemasExternos($funcao, $vo, $registro, $levantarExcecao = true) {
    $retorno = true;
    $ispublicacaoTCE = isFuncaoPublicacaoTCE($funcao);
    $ispublicacaoPNCP = isFuncaoPublicacaoPNCP($funcao);
    $dsSistemaExterno = acessoSistemasExternos::getDsSistemaExterno($funcao);
    //varDumpAdmin($vo);
    try{
        $vocontratoinfo = new voContratoInfo();
        $vocontratoinfo->getDadosBanco($registro);
        
        $vocontrato = new vocontrato();
        $vocontrato->getDadosBanco($registro);
        
        $voorgao = new vogestor();
        $voorgao->getDadosBanco($registro);
        
        $contratoPNCP = $vocontratoinfo->contratoPNCP;
        
        $vodoc = new voDocumento();
        $vodoc->getDadosBanco($registro);
        //varDumpAdmin($vodoc);
        if(!$vodoc->isDocValido()){
            throw new excecaoErroPublicacaoTCE("Documento do termo inválido.");
        }
        if(!$vodoc->isNmArquivoFisicoValido()){
            throw new excecaoGenerica("Erro publicação: Nome arquivo pdf inválido! Verifique o endereço e nome do documento relacionado à demanda " . $vodoc->getTituloJSPComLinkPesquisa());
        }
                
        $dbcontrato = new dbcontrato();
        $dbcontrato->validarObjeto($vocontrato);
        $isModVigencia = isModificacaoVigencia($vocontrato);
        $isMater = isMaterContrato($vocontrato);
        $isRerra = isTermoRerra($vocontrato);
        $isTermoModVigencia = $isModVigencia || $isRerra;
        
        if(!isAtributoValido($vocontrato->dtAssinaturaSQL)){
            throw new excecaoGenerica("Erro publicação: Data de assinatura obrigatória.", 0, null, $vocontrato);
        }
        
        if(isAditivoSistemasExternos($vocontrato)){
            if($ispublicacaoTCE){
                $idSistemaExternoMater = $registro[filtroManterContrato::$NmColIdRemessaTCEMater];
            }elseif($ispublicacaoPNCP){
                $idSistemaExternoMater = $vocontratoinfo->contratoPNCP;
            }
            
            $vocontratoMATER = getContratoMaterVO($vocontrato, true, false);
            if(!isAtributoValido($idSistemaExternoMater)){
                throw new excecaoErroPublicacaoSistemasExternos($funcao, "Informe o Id. do $dsSistemaExterno do contrato MATER ", null, $vocontratoMATER);
            }
            
            //pega termo atual
            //verificar se a consulta ja eh feita em outro local para evitar dupla consulta
            //$vocontratoatual = getVOContratoUltimoVigente($vocontrato);
            $vocontratoatual = getVOContratoTermoAnterior($vocontrato); 
            //throw new excecaoGenerica("CAAAAAALMA " . $vocontratoatual->toString());
            
            $dtFimVigenciaTermoAtualizado = getData($vocontratoatual->dtVigenciaFinalSQL);
            $dtFimVigenciaTermo = getData($vocontrato->dtVigenciaFinalSQL);
            $dsContratoUltimaProrrog = $vocontratoatual->getCodigoContratoFormatado(true);
            //para o caso do termo atual estar com data diversa da atual, e prejudicar o cadastro no remessa
            $isDtFimVigenciaIgualTermoAtual = compararDatas($dtFimVigenciaTermo, $dtFimVigenciaTermoAtualizado) == 0;
            if(!$isTermoModVigencia && !$isDtFimVigenciaIgualTermoAtual){
                throw new excecaoErroPublicacaoSistemasExternos(
                        $funcao
                        ,"Data de FIM de vigência '$dtFimVigenciaTermo' distinta daquela do termo atual '$dtFimVigenciaTermoAtualizado' $dsContratoUltimaProrrog."
                        , null, $vocontrato);
            }
        }elseif($ispublicacaoPNCP){
            if(isAtributoValidoNenhum($contratoPNCP) || isAtributoValido($vocontratoinfo->anoContratoPNCP)){
                throw new excecaoGenerica("Publicação PNCP não permitida: termo já publicado '$contratoPNCP' .", 0, null, $vocontratoinfo);
            }
        }
        
        //if(isContratoARP($vocontratoinfo)){
        $arrayARP = array($vocontratoinfo);
        $arrayARP[2] = false;
        if(isContratoARPArray($arrayARP)){
            if(!isAtributoValido($voorgao->cd)){
                throw new excecaoAtributoInvalido("Órgão da ARP é obrigatório.", null, $vocontratoinfo);
            }
            if(!isAtributoValido($voorgao->numdoc)){
                throw new excecaoAtributoInvalido("CNPJ do órgão da ARP na função '". $voorgao::getTituloJSP() ."' é obrigatório.", null, $voorgao);
            }
            if(!isAtributoValido($vocontratoinfo->cdRegramentoPL)){
                throw new excecaoAtributoInvalido("Campo na função '".$vocontratoinfo->getTituloJSPComLinkPesquisa()."' da LEI/Regramento que fundamento o contrato é obrigatório.");
            }
            if(!isAtributoValido($vocontratoinfo->cdModalidadePLTCE)){
                throw new excecaoErroPublicacaoSistemasExternos($funcao, "Código modalidade PL é obrigatório.", null, $vocontratoinfo);
            }
            
            if(!isAtributoValido($vocontratoinfo->vopl->ano)){
                throw new excecaoAtributoInvalido("Ano do PL na função '".$vocontratoinfo->getTituloJSPComLinkPesquisa()."' é obrigatório.");
            }
            if(!isAtributoValido($vocontratoinfo->vopl->numModalidade)){
                throw new excecaoErroPublicacaoSistemasExternos($funcao, "Numero modalidade PL é obrigatório.", null, $vocontratoinfo);
            }
            
            //validar abaixo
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
        
        $fundamentacao = $vocontrato->fundamentacaoLegal;
        $vochecagem = $vocontrato;
        if($isMater){
            $fundamentacao = $vocontratoinfo->cdRegramentoPL;
            $fundamentacao = dominioLeiRegramentoPL::getDescricao($fundamentacao);
        }
        
        if(!isAtributoValido($fundamentacao)){
            throw new excecaoErroPublicacaoTCE("Informe o regramento/fundamentação Legal do termo.", null, $vochecagem);
        }
        
        if($ispublicacaoTCE){
            $classificacaoinfo = $vocontratoinfo->cdClassificacao;
            if(!isAtributoValido($classificacaoinfo)){
                throw new excecaoErroPublicacaoTCE("Informe a classificação do contrato.", null, $vocontratoinfo);
            }
            
            $isClasseObjetoObrigatorio = in_array($classificacaoinfo, array_keys(dominioClassificacaoContratoRemessaTCE::getColecaoClassificacaoObjeto()));
            if($isClasseObjetoObrigatorio && !isAtributoValido($vocontratoinfo->cdClasseObjeto)){
                throw new excecaoErroPublicacaoTCE("Informe a classe do objeto do contrato.", null, $vocontratoinfo);
            }
            
            $idremessa = $vocontrato->idRemessaTCE;
            if(isAtributoValido($idremessa)){
                throw new excecaoErroPublicacaoTCE("Termo já incluído com o id. '$idremessa'.", null, $vocontrato);
            }
            
            $isCPFGestorFiscalValido = isAtributoValido($registro[filtroManterContratoInfo::$NmColDocFiscal]);
            if(!$isCPFGestorFiscalValido){
                throw new excecaoErroPublicacaoTCE("Insira ao menos o CPF do fiscal ou do gestor do contrato.", null, $vocontratoinfo);
            }
        }
        
        //$vo = new voDemanda();
        $tpdemandacontrato = $vo->tpDemandaContrato;
        $tipoDemanda = $vo->tipo;
        $isDemandaAClassificar = $tipoDemanda == dominioTipoDemanda::$CD_TIPO_DEMANDA_A_CLASSIFICAR;
        //$vocontrato = $vo->getContrato();
        $situacao = $vo->situacao;
        $cdsituacaopublic = dominioSituacaoDemanda::$CD_SITUACAO_AGUARDANDO_LICON;
        
        //varDumpAdmin("tp demanda " . $tpdemandacontrato);
        $isTAC = isTAC($vocontrato); 
        if(!$isRerra && !$isDemandaAClassificar && !$isTAC && !existePeloMenosUmItemNoArrayOuString(dominioTipoDemandaContrato::getColecaoDemandaContratoInclusaoPNCP(), $tpdemandacontrato)){
            $msgtemp = dominioTipoDemandaContrato::getDescricaoColecaoChave(dominioTipoDemandaContrato::getColecaoDemandaContratoInclusaoPNCP());
            throw new excecaoGenerica("Apenas TAC e tipos de demanda '$msgtemp' são publicadas.",0, null, $vocontrato);
        }
        
        if($ispublicacaoPNCP && !isAtributoValido($vocontratoinfo->contratoPEIntegrado)){
            throw new excecaoAtributoInvalido("Contrato PEI não informado.", null, $vocontratoinfo);
        }
        
        /*if($situacao != $cdsituacaopublic){
         throw new excecaoGenerica("Operação permitida apenas para situação '".dominioSituacaoDemanda::getDescricao($cdsituacaopublic)."'.");
         } */
        
        //so levanta aqui se for do tipo excecaoErroPublicacaoTCE, pra ser informado na tela
        //as outras podem passar apenas em caso de ambiente de treinamento
        
    }catch (excecaoErroPublicacaoTCE $ex){
        throw $ex;
    }catch (Exception $ex){
        if($ispublicacaoTCE){
            $validar = acessoRemessaTCE::isServidorProducao();
        }elseif($ispublicacaoPNCP){
            $validar = acessoPNCP::isServidorProducao();
        }
        
        if(!$validar){
            //para ao menos informar o erro ocorrido
            echo getTextoHTMLDestaqueAmarelo("SISTEMA TESTE!<BR>");
            echo getTextoHTMLDestaqueAmarelo($ex->getMessage());
        }else if($levantarExcecao){
            throw $ex;
        }
        $retorno = false;
    }
    return $retorno;
    // varDumpAdmin($vo);
}
