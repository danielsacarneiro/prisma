<?php  
include_once("../config_lib.php");
include_once(caminho_util."bibliotecaHTML.php");
include_once(caminho_util."constantes.class.php");

try{
//inicia os parametros
inicio();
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
$chave = getAtributoHTMLGETouPOST("chave");
$array = explode(CAMPO_SEPARADOR, $chave);
$chave = $array[0];
if(sizeof($array)>1){
	$tp = $array[1];
}

if(dominioTabelas::$IN_DOC_GERADO == $tp){
	//quer dizer que eh um doc e nao um sei
	$linkSEI = getLinkSEIAcessoDiretoDocumento($chave);
}else{
	$linkSEI = getLinkSEIAcessoDireto($chave);
}

redirecionarPagina($linkSEI, true);
}catch (Exception $ex){    
    //$caminho = getCaminhoServidorFuncoes();
        
    $pagina = "mensagemErro.php";
    
    //redirecionarPagina($pagina);
    tratarExcecaoHTML($ex,null,$pagina,"&funcaoJS=window.close");
}
?>
            			</TD>
        			</TR>        			
    			</TBODY>
			</TABLE>
</BODY>
</HTML>