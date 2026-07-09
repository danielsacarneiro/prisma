<?php
include_once("../../config_lib.php");
include_once(caminho_util."bibliotecaHTML.php");

try{
    
inicioComValidacaoUsuario(true);
$vo = new voDemanda();
$chave = @$_GET ["chave"];
$vo->getVOExplodeChave();

$dbprocesso = new dbDemanda();
$array = $dbprocesso->consultarPorChaveTelaColecaoContratoRegistro($vo, false);
//$vo = $dbprocesso->consultarPorChaveTelaColecaoContrato($vo);
$vo = $array[0];
$registroDemanda = $array[1];

$vocontratoinfo = new voContratoInfo();
$vocontratoinfo->getDadosBanco($registroDemanda);
$vocontrato = $vo->getContrato();

if(!isContratoValido($vocontrato)){
    throw new excecaoAtributoInvalido("Demanda sem contrato deve ser cadastrada manualmente nos Sistemas Externos.");
}

$funcao = getAtributoHTMLGETouPOST("funcao");
$forcarPublicacao = getAtributoHTMLGETouPOST("forcarPublicacao");

$metodoChamado = "publicar" . $funcao;
validarEnvioSistemasExternosPreliminar($vocontrato,$vocontratoinfo, $funcao);

$registro = consultarDadosContratoSistemasExternos($vocontrato);
        
    $vodoc = new voDocumento();
    $vodoc->getDadosBanco($registro);
        
    $idArquivo = voDocumento::$ID_REQ_FILE_UPLOAD;
    try{        
        $temarquivofisico = isArquivoUpLoadValidoSistemasExternos($vodoc, true);
        
        //so exige upload se ja nao tem arquivo fisico
        if(!$temarquivofisico){
            $uploadselecionado = isUpLoadValido($idArquivo, true);                        
            
            $isupload = dominioSimNao::getString($uploadselecionado);
            if(is_null($isupload)){
                throw new excecaoAtributoObrigatorio("Indicador de upload de arquivo não pode ser nulo! Booleano = '$uploadselecionado' ");
            }            
        }
        //outros parametros do metodo publicarPNCP e mdbdemanda
        $registro["forcarPublicacao"] = $forcarPublicacao;
        $arrayParamComplementar = array($registro, $registroDemanda);
        putObjetoSessao($vo::$ID_ARRAY_PARAMETROS_COMPLEMENTARES, $arrayParamComplementar);
        
        redirecionarConfirmarVO($vo, "funcao=$metodoChamado&forcarFechar=S&isupload=$isupload");            
    //}catch (excecaoAtributoObrigatorio|excecaoGenerica $ex){
    }catch (excecaoArquivoInexistente $ex){
        $arrayParamComplementar = array($ex->getMessage());
        putObjetoSessao($vo::$ID_ARRAY_PARAMETROS_COMPLEMENTARES, $arrayParamComplementar);
        
        //serve apenas para indicar se ja possui arquivo fisico
        //caso nao possua, direciona para a selecao do arquivo
        $url = "uploadArquivoSistemasExternos.php?chave=$chave&".constantes::$ID_REQ_CD_LUPA."=S&funcao=$funcao";
        redirecionarPagina($url);        
    }    
    
}catch (Exception $ex){
    tratarExcecaoHTML($ex, $vocontrato);
}


