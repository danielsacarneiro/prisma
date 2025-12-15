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
$lupa = getAtributoHTMLGETouPOST(constantes::$ID_REQ_CD_LUPA);
    //tenta criar o vo
    /*try {
        $voentidade = new $chave();
        if(!($voentidade instanceof voentidade)){
            throw new excecaoGenerica("erro instanciando vo");
        }
    } catch (Exception $e) {
        //erro criando VO, nao se trata de operacao com VO e sim simples redirecionamento
        echo getTagHtmlJavaScript("window.close();");
    }*/
    
    if($funcao == voMensageria::$CD_FUNCAO_DETALHAR_ULTIMA_MENSAGERIA){
        $voContratoInfo = new voContratoInfo();
        $voContratoInfo->getChavePrimariaVOExplodeParam($chave);
        $voMensageria = getUltimaMensageriaContrato($voContratoInfo);
        if($voMensageria != null){
            //$retorno .= " - " . getTextoHTMLDestacado("Mensageria", "blue", false) . getLinkPesquisa ( "../".voMensageria::getNmTabela()."/detalhar.php?funcao=" . constantes::$CD_FUNCAO_DETALHAR . "&chave=" . $voMensageria->getValorChaveHTML() );
            $link = "../".caminho_funcoesHTML .voMensageria::getNmTabela()."/detalhar.php?funcao=" . constantes::$CD_FUNCAO_DETALHAR . "&lupa=$lupa&chave=" . $voMensageria->getValorChaveHTML();
            //varDumpAdmin($link);            
        }else{
            throw new excecaoConsultaVazia("Não existe mensageria registrada!");
        }
    }elseif($funcao == voDocumento::$CD_FUNCAO_EXIBIR_DOC_SEI){
        $vocontrato = new vocontrato();
        $vocontrato->getChavePrimariaVOExplodeParam($chave);
        $registrobanco = consultarDocumentoContrato($vocontrato);
        if($registrobanco != null){
            $vodoc = new voDocumento();
            $vodoc->getDadosBanco($registrobanco);
            $link = getLinkSEIAcessoDiretoDocumento($vodoc->cdDocSEI);
        }
    }else{
       // echo getTagHtmlJavaScript("window.close();");
    }
    
    if(isAtributoValido($link)){
        redirecionarPagina($link, true);
    }else{
        throw new excecaoConsultaVazia("Link de redirecionamento inexistente!");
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