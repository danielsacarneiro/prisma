<?php
include_once("../../config_lib.php");
include_once(caminho_util."bibliotecaHTML.php");
include_once(caminho_util."constantes.class.php");

try{
	//inicia os parametros
	inicio();

	$titulo = "UPLOAD ARQUIVO TERMO-SISTEMAS EXTERNOS";
	setCabecalho($titulo);	
	
	$arraycomplementar = getObjetoSessao(voDemanda::$ID_ARRAY_PARAMETROS_COMPLEMENTARES);
	if(!isColecaoSemQualquerValor($arraycomplementar)){
	    $msgcomplementar = $arraycomplementar[0];
	    if(isAtributoValido($msgcomplementar)){
	        $msgcomplementar .= "<br>";
	    }
	    removeObjetoSessao(voDemanda::$ID_ARRAY_PARAMETROS_COMPLEMENTARES);
	}
	
	?>

<!DOCTYPE html>
<HTML>
<HEAD>

<link rel="stylesheet" href="estilo.css"/>
<script type="text/javascript" src="jquery-1.4.2.js"></script>

<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>tooltip.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_principal.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_text.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_datahora.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_oficio.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_checkbox.js"></SCRIPT>

<SCRIPT language="javascript">

function confirmar() {
	var retorno = true;
	try{
		var temarquivo = false;
		var campoUpload = getElementByIdValido("<?=voDocumento::$ID_REQ_FILE_UPLOAD?>");
		var campoDocBase = getElementByIdValido("<?=voDocumento::getNmTabela()?>");

		if(!temarquivo){
			if(campoUpload != null){
				if(!isAtributoValido(campoUpload.value)){
					retorno = confirm("Arquivo para upload não selecionado. Deseja continuar sem o upload e copiar manualmente o arquivo?");
				}else{
					temarquivo = true;
				}
			} 			
		}	
	
		if(retorno){
			retorno = confirm("Confirmar Alteracoes?"); 
		}
	}catch(ex){
		//exibirMensagem (exfim.error);
		tratarExcecao(ex);
		//throw exfim;
		exibirMensagem("Erro ao confirmar: " + "<?=voMensageria::$MSG_INFORMAR_SUPORTE?>");
		return false;		
	}

	return  retorno;	
	
}
</SCRIPT>
<?php
echo setTituloPagina(vocontrato::getTituloJSP());
$chave = getAtributoHTMLGETouPOST("chave");
$funcao = getAtributoHTMLGETouPOST("funcao");
?>
</HEAD>
<BODY CLASS="paginadados">	
	<FORM name="frm_principal" method="post" enctype="multipart/form-data" action="<?=getFuncaoFormSubmit("publicarSistemasExternos.php?isupload=S&chave=$chave&funcao=$funcao")?>" onSubmit="return confirmar();">
			<TABLE id="table_conteiner" class="conteiner" cellpadding="0" cellspacing="0">
    			<TBODY>
        			<?=cabecalho?>
			        <TR>
			            <TD class="conteinerbarraacoes">
			            <TABLE id="table_barraacoes" class="barraacoes" cellpadding="0" cellspacing="0">
			                <TBODY>
			                	<TR>
                                	<TD halign="left" colspan="4">
                                	<DIV class="textoseparadorgrupocampos">
                                	<?=getMsgHTMLErro($msgcomplementar)?>
                                	Selecione o arquivo para enviar ao sistema externo!
                                	<br>*Verifique também se não se trata de dispensa de cadastro no Remessa TCE.
                                	</DIV>
                                	</TD>
                                </TR>        	        	
			                
			                    <TR>
			            		<TH class="campoformulario" width='1%' nowrap>Arquivo:</TH>
			            		<TD class="campoformulario" colspan="3">
			            		<?php 			            		
		                			$borrachaUpload = getBorracha(array(voDocumento::$ID_REQ_FILE_UPLOAD),$jsUpload);                	
		                			echo "<b>Novo:</b> " . getInputFile(voDocumento::$ID_REQ_FILE_UPLOAD, voDocumento::$ID_REQ_FILE_UPLOAD, "required onChange='$jsUpload'") . "$borrachaUpload";
		                			
		                			include_once(caminho_util. "dominioSimNao.php");
		                			$comboSimNao = new select(dominioSimNao::getColecao());
		                			
		                			echo " |Enviar para o SEI de Registro?" . $comboSimNao->getHtmlCombo(voDemandaTramitacao::$nmAtrInCaracteristicas,voDemandaTramitacao::$nmAtrInCaracteristicas, 
		                			        $vo->inCaracteristicas, true, "campoobrigatorio", false);
				                ?>  
								</TD>
			        			</TR>
                                <TR>
                                	<TD halign="left" colspan="4">
<b>Fundamentação legal</b>:<br>
Art. 9º Os prazos de envio dos dados através do RemessaTCEPE serão os seguintes: 
<br>[...]
<br>IV - até a data da publicação do extrato do instrumento jurídico na imprensa oficial ou no Portal Nacional de Contratações Públicas (PNCP), para a alimentação dos dados e documentos do instrumento jurídico;
<br>V - até a data de envio da remessa para a alimentação dos dados e documentos relativos aos termos aditivos e apostilamentos dos instrumentos jurídicos celebrados no período de competência a que se refere a remessa, considerando para tanto a data de publicação do respectivo extrato;                                	
                                	</TD>
                                </TR>        	        	
			        						                    
						        <TR>
						            <TD class="conteinerbarraacoes" colspan=2>
						            <TABLE id="table_barraacoes" class="barraacoes" cellpadding="0" cellspacing="0">
						                <TBODY>
						                    <TR>
												<TD>
						                    		<TABLE class="barraacoesaux" cellpadding="0" cellspacing="0">
							                    	<TR>
														<TD class='botaofuncao'>
							                            <?php 
							                            echo getBotaoConfirmar(true);
							                            ?>                                                        
							                            </TD>                            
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
