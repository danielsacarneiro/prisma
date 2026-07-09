<?php  
include_once("../config_lib.php");
include_once(caminho_util."bibliotecaHTML.php");
include_once(caminho_util."constantes.class.php");

try{
//inicia os parametros
inicioComValidacaoUsuario(true);
//inicioComValidacaoUsuario(true);
$titulo = "DIRECIONANDO..." . constantes::$NM_SERVIDOR;
setCabecalho($titulo);
?>
<!DOCTYPE html>
<HTML>
<HEAD>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_principal.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_radiobutton.js"></SCRIPT>
</HEAD>
<?=setTituloPagina($titulo)?>
<BODY CLASS="paginadados">
			<TABLE id="table_conteiner" class="conteiner" cellpadding="0" cellspacing="0">
    			<TBODY>
        			<?=cabecalho?>
        			<TR>
            			<TD class="conteinerconteudodados">
<?php
$nmvo = getAtributoHTMLGETouPOST("vo");
$chave = getAtributoHTMLGETouPOST("chave");

$votemp = new $nmvo();  
//$votemp = new vocontrato();
//$array = explode(CAMPO_SEPARADOR, $chave);
$votemp->getChavePrimariaVOExplodeParam($chave);

echo $votemp->getMensagemRetornoTelaSucesso();
$db = $votemp->dbprocesso;
//$db = new dbcontrato();
//EXEMPLO:	$arrayAtributosEspecificosCdValor[voContratoInfo::$nmAtrInSeraProrrogado] = array("inSeraProrrogado", TIPODADO);

$votemp = $db->consultarPorChaveVO($votemp); 
$votemp->inDesativado = "N";

$arrayAtributosEspecificosCdValor = dbprocesso::incluirAtributoEspecificoArray(vocontrato::$nmAtrInDesativado, "inDesativado",  dominioTpDadosSQL::$CD_TP_DADO_STRING, $arrayAtributosEspecificosCdValor);
$db->alterarEspecifico($votemp, $arrayAtributosEspecificosCdValor);

echo getTagHtmlJavaScript("alert('Reativação realizada com sucesso!');window.close();");

//redirecionarPagina($linkSEI);
}catch (Exception $ex){
	tratarExcecaoHTML($ex,null, "mensagemErro.php","funcaoJS=window.close");
}
?>
            			</TD>
        			</TR>        			
    			</TBODY>
			</TABLE>
</BODY>
</HTML>