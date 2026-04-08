<?php
include_once("../../config_lib.php");
include_once(caminho_util."bibliotecaHTML.php");
include_once(caminho_util."constantes.class.php");

try{
	//inicia os parametros
	inicio();

	$titulo = "REMOVER EMAIL DE ALERTAS";
	setCabecalho($titulo);
	
	//o email abaixo somente sera preenchido quando o solicitante confirmar a remocao no link que recebeu no proprio email
	//garantindo que o email seja dele
	$requisicaoComplementar = "?" . constantes::$ID_REQ_CD_FUNCAO . "=" . voUsuarioInfo::$CD_FUNCAO_REMOCAO_EMAIL;
	
	$mailSelecionado = getAtributoHTMLGETouPOST(voUsuarioInfo::$nmAtrEmail);
	$inEmailValidado = getAtributoHTMLGETouPOST(voUsuarioInfo::$ID_REQ_EMAIL_VALIDADO);
	if(isAtributoValido($mailSelecionado)){
	    $emailConfirmado = getAtributoComoBooleano($inEmailValidado);
	    $requisicaoComplementar .= "&" . voUsuarioInfo::$nmAtrEmail . "=" . $mailSelecionado;
	    $requisicaoComplementar .= "&" . voUsuarioInfo::$ID_REQ_EMAIL_VALIDADO . "=" . $inEmailValidado;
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

<?php
//guarda os setores do econti
$varColecaoGlobalSetor = "_globalColecaoSetor";
echo getColecaoComoVariavelJS(dominioSetor::getColecao(), $varColecaoGlobalSetor);
?>

function contarPalavrasNoTexto(palavra, texto){
	if(palavra == null){
		return -1;
	}
	if(palavra == texto){
		return -1;
	}
	if(texto.indexOf(palavra) == -1){
		return 0;
	}	
	var array = texto.split(palavra);
	var retorno = array.length - 1; 
	//exibirMensagem(retorno + " encontrados para a palavra '"+palavra+"'"); 
	return retorno; 	
}

function confirmar() {
	var retorno = true;
	try{
		var temarquivo = false;
		var campoUpload = getElementByIdValido("<?=voDocumento::$ID_REQ_FILE_UPLOAD?>");
		var campoDocBase = getElementByIdValido("<?=voDocumento::getNmTabela()?>");
		if(campoDocBase != null && isAtributoValido(campoDocBase.value)){
			temarquivo = retorno = confirm("Confirma envio do documento e-Conti selecionado " + campoDocBase.value + " (outros arquivos serão descartados acaso selecionados)?");
			if(!retorno){
				return false;
			}
		}

		if(!temarquivo){
			if(campoUpload != null){
				if(!isAtributoValido(campoUpload.value)){
					retorno = confirm("Arquivo para upload não selecionado. Deseja continuar sem o upload e copiar manualmente o arquivo?");
				}else{
					temarquivo = true;
				}
			} 			
		}	

		var isCheckEnvioSEIMarcado = isCheckBoxConsultaSelecionado('<?=$nmCampoCaracteristicasDemTramHtml?>', true);
		if(temarquivo && !isCheckEnvioSEIMarcado){
			retorno = confirm("Confirma atualização das demandas SEM envio do documento ao SEI?");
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
echo setTituloPagina($titulo);
?>
</HEAD>
<BODY CLASS="paginadados">	
	<FORM name="frm_principal" method="post" action="<?=getFuncaoFormSubmit("../executarOperacao.php" . $requisicaoComplementar)?>" onSubmit="return confirmar();">
	
		<INPUT type="hidden" id="id_contexto_sessao" name="id_contexto_sessao" value=""> 
		<INPUT type="hidden" id="evento" name="evento" value=""> 
			<TABLE id="table_conteiner" class="conteiner" cellpadding="0" cellspacing="0">
    			<TBODY>
        			<?=cabecalho?>
			        <TR>
			            <TD class="conteinerbarraacoes">
			            <TABLE id="table_barraacoes" class="barraacoes" cellpadding="0" cellspacing="0">
			                <TBODY>
			                    <TR>			                    
			            		<TH class="campoformulario" nowrap width=5%>Email:</TH>
			            		<TD class="campoformulario" colspan="3">
								<?php
								$idcampoemail = voUsuarioInfo::$nmAtrEmail;								
								if(!$emailConfirmado){
								    $arrayEmail= array($idcampoemail, $idcampoemail, $mailSelecionado, constantes::$CD_CLASS_CAMPO_OBRIGATORIO, "40");
								    $arrayEmail[7] = "Informe o email que será removido";								    
								    echo getInputTextGenerico($arrayEmail) . " *Será enviado um link para autenticação e confirmação da remoção.";
								}else{
								    $mailSelecionadods = getTextoHTMLNegrito($mailSelecionado);
								    echo getInputHidden($idcampoemail, $idcampoemail, $mailSelecionado) . " Confirme abaixo a remoção do email '$mailSelecionadods' do alerta do sistema.";
								}
								 
								?>  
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
							                            echo getBotaoFechar();
							                            ?>                                                        
							                            </TD>                            
							                            <TD class='botaofuncao'>
							                            <?php 
							                            echo getBotaoConfirmar(true);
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
