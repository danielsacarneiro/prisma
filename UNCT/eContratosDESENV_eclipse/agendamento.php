<?php  
include_once("config_lib.php");
include_once(caminho_util."bibliotecaHTML.php");
include_once(caminho_util."constantes.class.php");

//inicia os parametros
inicio();
//inicioComValidacaoUsuario(true);
$titulo = "AGENDAMENTO ALERTAS - " . constantes::$NM_SERVIDOR;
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
echo "<b>EXECUCAO DE AGENDADOR DE TAREFAS WINDOWS</b>.<br><br>";
if(isDiaUtil(getDataHoje())){
	//Relatório diário
	echo getTagHTMLAbreFormulario();
	require_once (caminho_funcoes. "alertas/alerta_email_unico.php");
	echo getTagHTMLFechaFormulario();

	echo "<BR><b>ALERTA-GESTOR</b><BR>";

	//Mensageria: envio de email aos contratos a vencer cadastrados
	require_once (caminho_funcoes. "alertas/alerta_email_gestor.php");		
}else{
    echo getMsgHTMLErro("<bR>ERRO EXECUCAO DIA NÃO UTIL<BR>");
}
?>
            			</TD>
        			</TR>        			
    			</TBODY>
			</TABLE>
</BODY>
</HTML>