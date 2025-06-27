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
$filtro->anoContrato = $vocontrato->anoContrato;
$filtro->cdContrato = $vocontrato->cdContrato;
$filtro->tipo = $vocontrato->tipo;
$filtro->cdEspecie = $vocontrato->cdEspecie;
$filtro->sqEspecie = $vocontrato->sqEspecie;
$filtro->inDesativado = "N";


    $colecao = $db->consultarDadosContratoSistemasExternos(array($filtro));
    if(isColecaoVazia($colecao)){
        throw new excecaoConsultaVazia();
    }else if(sizeof($colecao)>1){
        throw  new excecaoMaisDeUmRegistroRetornado(); 
    }
    
    $registro = $colecao[0];
    $funcao = getAtributoHTMLGETouPOST("funcao");
    //trazido da pagina uploadArquivoSistemasExternos via GET
    $isupload = getAtributoHTMLGETouPOST("isupload");
    
    $metodoChamado = "publicar" . $funcao;
        
    $vodoc = new voDocumento();
    $vodoc->getDadosBanco($registro);
        
        
    if($isupload){        
        //$vodoc->uploadArquivo(true, true);
    }    
        
    if(!$vodoc->isNmArquivoFisicoValido()){
        throw new excecaoGenerica("Erro publicação: Nome arquivo pdf inválido! Verifique o endereço e nome do documento relacionado à demanda.");        
    }
    
    $endereco = $vodoc->getEnderecoFisico();
    $arraylog = lerConteudoArquivoLocalArray($endereco);    
    
    $conteudoarquivo = $arraylog[0];
    
    if($conteudoarquivo){        
        //outros parametros do metodo publicarPNCP e mdbdemanda
        $arrayParamComplementar = array($registro);
        putObjetoSessao($vo::$ID_ARRAY_PARAMETROS_COMPLEMENTARES, $arrayParamComplementar);
        
        redirecionarConfirmarVO($vo, "funcao=$metodoChamado&forcarFechar=S");        
    }else{
        $url = "uploadArquivoSistemasExternos.php?chave=$chave&".constantes::$ID_REQ_CD_LUPA."=S&funcao=$funcao";
        redirecionarPagina($url);        
    }
    
}catch (Exception $ex){
    tratarExcecaoHTML($ex, $vocontrato);
}


