<?php
include_once("../../config_lib.php");
include_once(caminho_util."bibliotecaHTML.php");

	inicioComValidacaoUsuario(true);	
	$vo = new voContratoInfo();
	//varDumpAdmin($vo);	
	redirecionarConfirmarVO($vo);

/*include_once("../../config_lib.php");
include_once(caminho_util."bibliotecaHTML.php");
include_once(caminho_vos."voContratoInfo.php");
inicioComValidacaoUsuario(true);

try{
	$vo = new voContratoInfo();
	$vo->getDadosFormulario();

	//$vo->setCarimboObsParaIncluirNoBanco();

	//imprimeHtml($vo->obs);

	putObjetoSessao("vo", $vo);
	//var_dump($vo);

	//redirecionar mantendo o post
	//o codigo 307 especificado no RFC do protocolo HTTP 1.0 como temporary redirect, mantendo o post

	header("Location: ../confirmar.php?class=".$vo->getNmClassProcesso(),TRUE,307);

}catch(Exception $ex){
	tratarExcecaoHTML($ex, $vo);
}*/

?>