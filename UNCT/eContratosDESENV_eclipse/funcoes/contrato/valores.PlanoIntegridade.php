<?php
include_once("../../config_lib.php");
include_once(caminho_util."bibliotecaHTML.php");
include_once(caminho_util."constantes.class.php");

//inicia os parametros
inicio();
//inicioComValidacaoUsuario(true);
$titulo = "VALORES - PLANO INTEGRIDADE";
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
echoo("CONTRATOS COM PLANO DE INTEGRIDADE OBRIGATÓRIO:");
$colecao = listarContratosProgramaIntegridadeObrigatorio();
if(!isColecaoVazia($colecao )){
    foreach ($colecao as $vocontrato){
        //$vocontrato = new vocontrato();
        echoo ($vocontrato->getMensagemRetornoTelaSucesso() );
    }    
}else{
    echoo("NÃO HÁ CONTRATOS A LISTAR!");
}

echoo("<br>VALORES PLANO INTEGRIDADE:");
$colecaoClassificacaoComTodosEmGeral = dominioClassificacaoContrato::getColecaoComDescricaoTodos();
$hashdados= getHashDadosValorProgramaIntegridade();
foreach ($hashdados as $stdClassPlanoIntegridade){
    echoo (getinfoRegistroPlanoIntegridade($stdClassPlanoIntegridade, $colecaoClassificacaoComTodosEmGeral));
}

?>
            			</TD>
        			</TR>        			
    			</TBODY>
			</TABLE>
</BODY>
</HTML>