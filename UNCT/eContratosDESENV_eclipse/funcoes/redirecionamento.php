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
    $funcao = getAtributoHTMLGETouPOST("funcao");
    
    if($funcao == voDocumento::$CD_FUNCAO_EXIBIR_DOC_SEI){
        $vocontrato = new vocontrato();
        $vocontrato->getVOExplodeChave();
        $registrobanco = consultarDocumentoContrato($vocontrato);
        if($registrobanco != null){
            $vodoc = new voDocumento();
            $vodoc->getDadosBanco($registrobanco);
            $linkSEI = getLinkSEIAcessoDiretoDocumento($vodoc->cdDocSEI);
        }
    }else{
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
    }
    varDumpAdmin("LINK " . $linkSEI);
    if(isAtributoValido($linkSEI)){
        redirecionarPagina($linkSEI, true);
    }else{
        throw new excecaoGenerica("Link inexistente!");
    }

}catch (Exception $ex){        
    $pagina = "mensagemErro.php";    
    tratarExcecaoHTML($ex,null,$pagina,"&funcaoJS=window.close");
}
?>
            			</TD>
        			</TR>        			
    			</TBODY>
			</TABLE>
</BODY>
</HTML>