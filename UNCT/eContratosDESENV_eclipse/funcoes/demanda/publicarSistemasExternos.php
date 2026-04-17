<?php
include_once("../../config_lib.php");
include_once(caminho_util."bibliotecaHTML.php");

try{
    
inicioComValidacaoUsuario(true);
$vo = new voDemanda();
$chave = @$_GET ["chave"];
$vo->getVOExplodeChave();

$dbprocesso = new dbDemanda();
$vo = $dbprocesso->consultarPorChaveTelaColecaoContrato($vo);

//varDumpAdmin($vo);

$vocontrato = $vo->getContrato();
$db = new dbcontrato();
$filtro = new filtroManterContrato(false);

if(!isContratoValido($vocontrato)){
    throw new excecaoAtributoInvalido("Demanda sem contrato deve ser cadastrada manualmente nos Sistemas Externos.");
}

$filtro->anoContrato = $vocontrato->anoContrato;
$filtro->cdContrato = $vocontrato->cdContrato;
$filtro->tipo = $vocontrato->tipo;
$filtro->cdEspecie = $vocontrato->cdEspecie;
$filtro->sqEspecie = $vocontrato->sqEspecie;
$filtro->inDesativado = "N";

validarEnvioSistemasExternosPreliminar($vocontrato);

    $colecao = $db->consultarDadosContratoSistemasExternos(array($filtro));
    
    if(isColecaoVazia($colecao)){
        throw new excecaoConsultaVazia("Consulta envio TCE vazia!");
    }else if(sizeof($colecao)>1){
        //varDumpAdmin($colecao);
        throw  new excecaoMaisDeUmRegistroRetornado("Operação não permitida: mais de um contrato encontrado para envio ao TCE!"); 
    }
    
    $registro = $colecao[0];
    $funcao = getAtributoHTMLGETouPOST("funcao");
    
    $metodoChamado = "publicar" . $funcao;
        
    $vodoc = new voDocumento();
    $vodoc->getDadosBanco($registro);
    
    $temarquivofisico = isArquivoUpLoadValidoSistemasExternos($vodoc, false);
        
    $idArquivo = voDocumento::$ID_REQ_FILE_UPLOAD;
    $uploadselecionado = isUpLoadValido($idArquivo, false);
    
    $temarquivoselecionado = $temarquivofisico || $uploadselecionado;
    
    if($temarquivoselecionado){        
        //outros parametros do metodo publicarPNCP e mdbdemanda
        $arrayParamComplementar = array($registro);
        putObjetoSessao($vo::$ID_ARRAY_PARAMETROS_COMPLEMENTARES, $arrayParamComplementar);
        
        $isupload = dominioSimNao::getString($uploadselecionado);
        if(is_null($isupload)){
            throw new excecaoAtributoObrigatorio("Indicador de upload de arquivo não pode ser nulo! Booleano = '$uploadselecionado' ");
        }
        
        redirecionarConfirmarVO($vo, "funcao=$metodoChamado&forcarFechar=S&isupload=$isupload");        
    }else{
        $url = "uploadArquivoSistemasExternos.php?chave=$chave&".constantes::$ID_REQ_CD_LUPA."=S&funcao=$funcao";
        redirecionarPagina($url);        
    }
    
}catch (Exception $ex){
    tratarExcecaoHTML($ex, $vocontrato);
}


