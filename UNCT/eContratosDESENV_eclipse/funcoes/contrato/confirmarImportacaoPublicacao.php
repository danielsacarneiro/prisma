<?php
include_once("../../config_lib.php");
include_once(caminho_util."bibliotecaHTML.php");
use Smalot\PdfParser\Parser;

try{	
	inicioComValidacaoUsuario(true);

	$texto = @$_POST[vocontrato::$nmAtrObservacaoContrato];
	$datahtmlpublicacao = @$_POST[vocontrato::$nmAtrDtPublicacaoContrato];
	
	/*$chaveDocLupa = @$_POST[voDocumento::getNmTabela()];
	$chaveDocLupaMascara = @$_POST[voDocumento::$nmAtrSq];
	
	$temDocLupa = isAtributoValido($chaveDocLupa) && isAtributoValido($chaveDocLupaMascara);
	if($temDocLupa){
	    $vodoc = new voDocumento();
	    $vodoc->getVOExplodeChaveParam($chaveDocLupa);
	    $dbdoc = new dbDocumento();
	    $vodoc = $dbdoc->consultarPorChaveVO($vodoc);
	    
	    $endereco = $vodoc->getEnderecoTpDocumento();
	    $arquivo = file($endereco);
	    
	    varDumpAdmin($endereco);
	    varDumpAdmin($arquivo);
	        
	    
	    $parser = new Parser();
	    $pdf    = $parser->parseFile($endereco);	    
	    $text = $pdf->getText(); // Extrai todo o texto do PDF
	    varDumpAdmin($text);
	}	
	throw new excecaoGenerica("calma");*/
		
	$arquivoARRAY = getArquivoUpLoadValidoArray(voDocumento::$ID_REQ_FILE_UPLOAD, false);
	$arquivo = $arquivoARRAY[1];
	
	$titulo = $nmFuncao = "IMPORTAR PUBLICAÇÃO";
	$arrayatualizar = atualizarArquivoPublicacaoContratoTexto($datahtmlpublicacao, $arquivo, $texto);
	$log = $arrayatualizar[0];	
	$texto = $arrayatualizar[1];
        
    $classMensagem = "campomensagemverde";
    if(isAtributoValido($nmFuncao)){
    	$nmFuncaoDesc = " '" . getTextoHTMLSublinhado($nmFuncao) . "'";
    }
    
    $msg = "OPERACÃO$nmFuncaoDesc REALIZADA COM SUCESSO";    
    
    
}catch(Exception $e) {
    $msgErro = "Codigo.Erro:".$e->getCode();
    $msgErro .= "<br>Messagem:".$e->getMessage();
    $classMensagem = "campomensagemvermelho";
    $msg = "OPERACÃO$nmFuncaoDesc FALHOU.<br>$msgErro";
    
    if($vo != null && $vo->getMensagemRetornoTelaSucesso() != ""){
    	$msgComplementar = $vo->getMensagemRetornoTelaSucesso();
    	$msg .= "<br>" . $msgComplementar;
    }    
}

$msg .= "<br><br>$log";

setCabecalho($titulo);

//var_dump($vo);
?>
<!DOCTYPE html>
<HEAD>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_principal.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_text.js"></SCRIPT>

<SCRIPT language="JavaScript" type="text/javascript">

function cancela() {	
	//history.back().back();
    //window.location.history.go(-2);
    //history.go(-2);
	//location.href="index.php";	
}

</SCRIPT>
<?=setTituloPagina($titulo)?>
</HEAD>
<BODY class="paginadados" onload="">	  
<FORM name="frm_principal"> 
<?php
inserirInputsFormManter();
?>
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
                    <TH class="<?=$classMensagem?>">
                    <?php 
                    echo $msg;
                    
                    $pArray[] = "DIV_TEXTO";
                    $pArray[] = $texto;
                    $pArray[3] = false;
                    $pArray[5] = "white";
                    
                    echo "<br>TEXTO: " . getDivHtmlExpansivelArray($pArray);
                    ?>
                    </TH>			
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
								<TD class='botaofuncao'>
								<?php 
								echo getBotaoFechar();
								?>                                                        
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
