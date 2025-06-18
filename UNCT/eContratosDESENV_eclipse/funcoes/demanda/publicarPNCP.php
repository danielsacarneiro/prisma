<?php
include_once("../../config_lib.php");
include_once(caminho_util."bibliotecaHTML.php");
include_once(caminho_vos."voDemandaTramitacao.php");

inicioComValidacaoUsuario(true);
$vo = new voDemanda();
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
    $ex = new excecaoConsultaVazia();
    tratarExcecaoHTML($ex, $vocontrato);    
}else if(sizeof($colecao)>1){
    $ex = new excecaoMaisDeUmRegistroRetornado(); 
    tratarExcecaoHTML($ex, $vocontrato);
}

$registro = $colecao[0];

//outros parametros do metodo publicarPNCP e mdbdemanda
$arrayParamComplementar = array($registro);
putObjetoSessao($vo::$ID_ARRAY_PARAMETROS_COMPLEMENTARES, $arrayParamComplementar);

$funcao = getAtributoHTMLGETouPOST("funcao");
$metodoChamado = "publicar" . $funcao;
//varDumpAdmin($vo);
redirecionarConfirmarVO($vo, "funcao=$metodoChamado&forcarFechar=S");

/*include_once("../../config_lib.php");
include_once(caminho_util."bibliotecaHTML.php");

try{
//inicia os parametros
inicioComValidacaoUsuario(true);

$vo = new voDemanda();
$vo->getVOExplodeChave();
//var_dump($vo->varAtributos);
$isHistorico = ($vo->sqHist != null && $vo->sqHist != "");

$dbprocesso = new dbDemanda();
$colecao = $dbprocesso->consultarPorChaveTelaJoinContrato ( $vo, $isHistorico, false, true );
$registro = $colecao[0];

putObjetoSessao($vo->getNmTabela(), $vo);

$funcao = @$_GET["funcao"];

$inConsultaHTML = getInConsultarHTMLString();

$titulo = "Publicação PNCP";
setCabecalho($titulo);


$vocontrato = new vocontrato();
$vocontrato->getDadosBanco($registro);

$vo->getDadosBanco($registro);

$dbprocesso->publicarPNCP($vo, $registro);

}catch(Exception $ex){
	tratarExcecaoHTML($ex, $vo);
}*/
