<?php
include_once("../../config_lib.php");
include_once(caminho_util."bibliotecaHTML.php");
include_once(caminho_util."constantes.class.php");

try{
	//inicia os parametros
	//inicio();
	inicioComValidacaoUsuario(true);

	$titulo = "PUBLICAÇÃO";
	setCabecalho($titulo);	
	
	//definirCabecalhoDownloadArquivo();
		
	$chave = getAtributoHTMLGETouPOST("chave");
	$enviarEmail = getAtributoComoBooleano($chave);	
	?>

<!DOCTYPE html>
<HTML>
<HEAD>

<link rel="stylesheet" href="estilo.css"/>
<script type="text/javascript" src="jquery-1.4.2.js"></script>

<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>tooltip.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_principal.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_treemenu.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_oficio.js"></SCRIPT>

<SCRIPT language="javascript">
async function iniciar() {
	var mensagemSEI = "Deseja enviar email de alerta?";
	var chave = "S";
	var resultconfirm = await meuConfirmPersonalizado(mensagemSEI); 
	if(!resultconfirm){
		chave = "N";
	}else{
		window.location.href = "apublicar.php?chave=" + chave;
	}	
	//redirecionarJS("apublicar.php?chave=" + chave, false);	
}

</SCRIPT>
<?=setTituloPagina(vocontrato::getTituloJSP())?>
</HEAD>
<BODY CLASS="paginadados" onload="iniciar();">
	<FORM name="frm_principal" method="post">
		<INPUT type="hidden" id="id_contexto_sessao" name="id_contexto_sessao" value=""> 
		<INPUT type="hidden" id="evento" name="evento" value=""> 
			<TABLE id="table_conteiner" class="conteiner" cellpadding="0" cellspacing="0">
    			<TBODY>
        			<?=cabecalho?>
        			<TR>
            			<TD class="conteinerconteudodados">
            			 <DIV id="div_conteudodados" class="conteudodados">
							<TABLE id="table_conteudodados" class="conteudodados" cellpadding="0" cellspacing="0">
							<?php							
							echo getTextoPublicacaoGeral($enviarEmail);
							?>                    				                				
            				</TABLE>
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
<script type="text/javascript" src="script.js"></script>
</HTML>
<?php 
}catch(Exception $ex){
	tratarExcecaoHTML($ex, null, "funcoes/mensagemErro.php");
}
?>
