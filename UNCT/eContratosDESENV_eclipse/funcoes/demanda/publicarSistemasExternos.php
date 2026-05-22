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

//varDumpAdmin($vo);

$vocontrato = $vo->getContrato();
if(!isContratoValido($vocontrato)){
    throw new excecaoAtributoInvalido("Demanda sem contrato deve ser cadastrada manualmente nos Sistemas Externos.");
}

$funcao = getAtributoHTMLGETouPOST("funcao");
$forcarPublicacao = getAtributoHTMLGETouPOST("forcarPublicacao");

$metodoChamado = "publicar" . $funcao;
validarEnvioSistemasExternosPreliminar($vocontrato, $funcao);

$registro = consultarDadosContratoSistemasExternos($vocontrato);
        
    $vodoc = new voDocumento();
    $vodoc->getDadosBanco($registro);
    
    $temarquivofisico = isArquivoUpLoadValidoSistemasExternos($vodoc, false);
        
    $idArquivo = voDocumento::$ID_REQ_FILE_UPLOAD;
    $uploadselecionado = isUpLoadValido($idArquivo, false);
    
    $temarquivoselecionado = $temarquivofisico || $uploadselecionado;
    
    if($temarquivoselecionado){        
        //outros parametros do metodo publicarPNCP e mdbdemanda
        $arrayParamComplementar = array($registro, $registroDemanda);
        putObjetoSessao($vo::$ID_ARRAY_PARAMETROS_COMPLEMENTARES, $arrayParamComplementar);
        
        $isupload = dominioSimNao::getString($uploadselecionado);
        if(is_null($isupload)){
            throw new excecaoAtributoObrigatorio("Indicador de upload de arquivo não pode ser nulo! Booleano = '$uploadselecionado' ");
        }
        
        redirecionarConfirmarVO($vo, "funcao=$metodoChamado&forcarPublicacao=$forcarPublicacao&forcarFechar=S&isupload=$isupload");
    }else{
        $url = "uploadArquivoSistemasExternos.php?chave=$chave&".constantes::$ID_REQ_CD_LUPA."=S&funcao=$funcao";
        redirecionarPagina($url);        
    }
    
}catch (Exception $ex){
    tratarExcecaoHTML($ex, $vocontrato);
}


