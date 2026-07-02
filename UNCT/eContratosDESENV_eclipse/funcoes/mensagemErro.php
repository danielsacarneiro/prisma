<?php
include_once("../config_lib.php");
include_once(caminho_util."bibliotecaHTML.php");

inicio(false);
setCabecalhoPorNivel(null,1);

$msgErro = @$_GET["texto"];
$cdTela = @$_GET["cdTela"];
$funcaoJS = @$_GET["funcaoJS"];
//$funcaoTemp = @$_GET["funcao"];

$vo = getObjetoSessao(constantes::$ID_REQ_SESSAO_VO);

//tela sucesso
if($cdTela != null && $cdTela == 1){
	$paginaEncaminhamento = "../index.php";
	$classMensagem = "campomensagemverde";
	$msg = "OPERACAO REALIZADA COM SUCESSO.<br>";	
}else{	
	
	if($vo != null){
		$paginaEncaminhamento = $vo->getNmTabela()."/index.php?consultar=S";
	}else{
		$paginaEncaminhamento = "../index.php";
	}	
	
	if(isAtributoValido($funcaoJS)){
		$funcaoJS = "$funcaoJS();";
		$paginaEncaminhamento = "javascript:$funcaoJS";
	}
	$classMensagem = "campomensagemvermelho";
	$msgGenerica = getAtributoHTMLGETouPOST(constantes::$ID_REQ_MSG_GENERICA);

	if(isAtributoValido($msgGenerica)){
	    $msgErro = $msgGenerica;
	}
	/*$exSessao = getObjetoSessao(excecaoGenerica::$ID_REQ_SESSAO_EX);	
	if($exSessao != null && isAtributoValido($exSessao->getMessage())){
		$msgErro = $exSessao->getMessage();
		if(isAtributoValido($exSessao->msgAdicional)){
			$msgErro .= $exSessao->msgAdicional;
		}		
	}else{	    
	    if(existeObjetoSessao(excecaoGenerica::$ID_REQ_DADOS_SESSAO_EX)){
	        $arrayDadosEx = getObjetoSessao( excecaoGenerica::$ID_REQ_DADOS_SESSAO_EX);
	        $trace = $arrayDadosEx["trace"];
	        $msgErro = $trace;	        
	    }
	}
	removeObjetoSessao(excecaoGenerica::$ID_REQ_SESSAO_EX);
	*/
	
    if(existeObjetoSessao(excecaoGenerica::$ID_REQ_DADOS_SESSAO_EX)){
	        $arrayDadosEx = getObjetoSessao( excecaoGenerica::$ID_REQ_DADOS_SESSAO_EX);
	        $nmclasse = $arrayDadosEx["nmclass"];
	        $msgErro = "$nmclasse: " . $arrayDadosEx["mensagem"];
	        $trace = $arrayDadosEx["trace"];	        
	        $msgAdicional = $arrayDadosEx["msgAdicional"];
	        
	        $conector = "<br>";
	        if(isAtributoValido($msgAdicional)){
	            $msgErro .= $conector . "MSG.ADICIONAL:" . $msgAdicional;
	            $conector = "<br>";
	        }
	        
	        if(isAtributoValido($trace)){
	            //$msgErro .= $conector . "TRACE:" . $trace;
	            $pArrayDiv[] = "divTelaErro";
	            $pArrayDiv[] = $trace;
	            $pArrayDiv[] = "TRACE";
	            $strerroTraceDiv = getDivHtmlExpansivelArray($pArrayDiv);
	            
	            /*getDivHtmlExpansivelArray($pArray){
	                $nmDiv = $pArray[0];
	                $conteudoDiv = $pArray[1];
	                $titulo = $pArray[2];
	                $visivel = $pArray[3];
	                $class = $pArray[4];
	                $corTexto = $pArray[5];
	                $semTagDIVFinal = $pArray[6];*/
	                
	            $msgErro .= $conector . $strerroTraceDiv;
	            $conector = "<br>";
	        }
	}
	
	removeObjetoSessao(excecaoGenerica::$ID_REQ_DADOS_SESSAO_EX);
	
	$msg = "OPERACAO $nmFuncao FALHOU.<br>$msgErro";
}

?>
<!DOCTYPE html>
<HEAD>
<SCRIPT language="JavaScript" type="text/javascript" src="../lib/js/biblioteca_funcoes_principal.js"></SCRIPT>
<?=setTituloPaginaPorNivel(null,1)?>

<SCRIPT language="JavaScript" type="text/javascript">

function cancela() {	
	//history.back();
    //window.location.history.go(-2);
    //history.go(-2);
	//location.href="index.php";	
}

function iniciar(){
	<?=$funcaoJS?>
}

</SCRIPT>

</HEAD>
<BODY class="paginadados" onload="">
	  
<FORM name="frm_principal" method="post" action="<?=$paginaEncaminhamento?>"> 
<TABLE id="table_conteiner" class="conteiner" cellpadding="0" cellspacing="0">
    <TBODY>
	<TR>
        <TD class="conteinerfiltro"><?=cabecalho?></TD>
	</TR>
        <TR>
            <TD class="conteinerfiltro">
            <DIV id="div_filtro" class="div_filtro">
            <TABLE id="table_filtro" class="filtro" cellpadding="0" cellspacing="0">
                <TBODY>
                <TR>
                    <TH class="<?=$classMensagem?>" width="100%"><?=$msg?></TH>			
                </TR>
                </TBODY>
            </TABLE>
            </DIV>
            </TD>
        </TR>
        <TR>
            <TD class="conteinerbarraacoes">
            <TABLE id="table_barraacoes" class="barraacoes" cellpadding="0" cellspacing="0">
                <TBODY>
                    <TR>
						<TD>
                    		<TABLE class="barraacoesaux" cellpadding="0" cellspacing="0">
	                    	<TR>
								<TD class="botaofuncao">
								<?php 
								if(isLupa()){									
									echo getBotaoFechar();
								}else{
								?>
								<button id="cancelar" onClick="javascript:cancela();" class="botaofuncaop" type="submit" accesskey="o">OK</button>
								<?php }?>
								</TD>
						    </TR>
		                    </TABLE>
	                    </TD>
                    </TR>  
                </TBODY>
            </TABLE>
            </TD>
        </TR>
    </TBODY>
</TABLE>
</FORM>

</BODY>
</HTML>
