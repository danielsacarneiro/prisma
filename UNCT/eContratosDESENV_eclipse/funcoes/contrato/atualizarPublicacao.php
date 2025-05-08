<?php
include_once("../../config_lib.php");
include_once(caminho_util."bibliotecaHTML.php");
include_once(caminho_util."constantes.class.php");

try{
	//inicia os parametros
	inicio();

	$titulo = "PUBLICAÇÃO";
	setCabecalho($titulo);	
	
	$idCampoCaracteristicasDemTramHtml = voDemandaTramitacao::$nmAtrInCaracteristicas;
	$nmCampoCaracteristicasDemTramHtml = $idCampoCaracteristicasDemTramHtml."[]";	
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

function contarTermosPublicacao(texto){
	<?php
	$nmVariavelJS = "vcolecaoTipoContrato";
	echo getColecaoComoVariavelJS(array_values(dominioTipoContrato::getColecaoConsulta()), $nmVariavelJS)
	?>
	var i=0;
	var total = 0;
	var msgcompl = "";
	var conector = ":\n";
	for(;i<vcolecaoTipoContrato.length;i++){
		var ds = vcolecaoTipoContrato[i];
		var counttermo = contarPalavrasNoTexto(ds, texto);
		if(counttermo > 0){
			//exibirMensagem(counttermo + " contratos do tipo " + ds);
			total += counttermo;
			msgcompl += conector + counttermo + " termos tipo " + ds;
			conector = "\n";  
		} 
	}
	//exibirMensagem(total + " termos encontrados na publicação" + msgcompl);		
}

function transferirDadosDocumento(sq, cdSetor, ano, tpDoc){

	var chave = ano
	+ CD_CAMPO_SEPARADOR +  cdSetor
	+ CD_CAMPO_SEPARADOR +  tpDoc
	+ CD_CAMPO_SEPARADOR +  sq;

	var colecaoSetor=<?=$varColecaoGlobalSetor?>;

	var retorno = true;
	var campoUpload = getElementByIdValido("<?=voDocumento::$ID_REQ_FILE_UPLOAD?>");
	if(campoUpload != null && isAtributoValido(campoUpload.value)){
		retorno = confirm("Deseja descartar o arquivo físico selecionado?");
		if(retorno){
			campoUpload.value = "";				
		}
	}

	if(retorno){
		document.getElementsByName("<?=voDocumento::getNmTabela()?>").item(0).value = chave;
		document.getElementsByName("<?=voDocumento::$nmAtrSq?>").item(0).value = formatarCodigoDocumento(sq, cdSetor, ano, tpDoc, colecaoSetor);
	}	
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
<?=setTituloPagina(vocontrato::getTituloJSP())?>
</HEAD>
<BODY CLASS="paginadados">	
	<FORM name="frm_principal" method="post" enctype="multipart/form-data" action="<?=getFuncaoFormSubmit("confirmarImportacaoPublicacao.php")?>" onSubmit="return confirmar();">
	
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
			            		<TH class="campoformulario" nowrap>Texto:</TH>
			            		<TD class="campoformulario" colspan="3">
								<textarea rows=14 cols="90" id="<?=vocontrato::$nmAtrObservacaoContrato?>" name="<?=vocontrato::$nmAtrObservacaoContrato?>"
										onBlur="javascript:this.value=normalizar(this.value);contarTermosPublicacao(this.value);" 
										class="camponaoobrigatorio" required <?=getMsgPlaceHolder("Insira o texto da publicação.")?>></textarea>  
								</TD>
			        			</TR>	                    
			                    <TR>
			            		<TH class="campoformulario" nowrap>Arquivo:</TH>
			            		<TD class="campoformulario" colspan="3">
			            		<?php 
			            		
	                			//$jsUpload = "criarNomeDocumento(this);";
	                			if(isUsuarioAdmin()){
		                			$borrachaUpload = getBorracha(array(voDocumento::$ID_REQ_FILE_UPLOAD),$jsUpload);                	
		                			echo "<b>Novo:</b> " . getInputFile(voDocumento::$ID_REQ_FILE_UPLOAD, voDocumento::$ID_REQ_FILE_UPLOAD, "onChange='$jsUpload'") . "$borrachaUpload";
		                			
		                			
		                			$dadosdoc = getInputHidden(voDocumento::getNmTabela(), voDocumento::getNmTabela());
		                			$dadosdoc .= getInputText(voDocumento::$nmAtrSq, voDocumento::$nmAtrSq, "","camporeadonly",15, null, "readonly")
		                			. getLinkPesquisa("../documento/index.php?" . constantes::$ID_REQ_PERMITE_BOTAO_GERAL_LUPA . "=S$strlink")
		                			. getBorracha(array(voDocumento::getNmTabela(), voDocumento::$nmAtrSq));
		                			
		                			echo " <b>OU Selecione existente</b>: $dadosdoc";
		                			
		                			$arraytemp = array($nmCampoCaracteristicasDemTramHtml, null, null, 1, false, "", false, "");
		                			$descricao = getTextoHTMLTagMouseOver("Upload.SEI", "Upload automático do documento ao SEI.");
		                			$arraytemp[19] = "$descricao ";
		                			//$arraytemp[20] = "Informe se deseja enviar automaticamente o documento para o SEI.";
		                			$dadoslinha2 =  dominioCaracteristicasDemandaTram::getHtmlChecksBoxArray($arraytemp);
		                			echo $dadoslinha2;		                			 
	                			}
			            		
				                ?>  
								</TD>
			        			</TR>			                    
			            		<TH class="campoformulario" nowrap>Dt.Publicação:</TH>
			            		<TD class="campoformulario" colspan="3">
								<?=getInputTextData(vocontrato::$nmAtrDtPublicacaoContrato, vocontrato::$nmAtrDtPublicacaoContrato, "", constantes::$CD_CLASS_CAMPO_OBRIGATORIO)?>  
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
