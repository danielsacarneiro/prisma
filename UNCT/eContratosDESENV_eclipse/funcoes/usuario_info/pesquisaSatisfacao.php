<?php
include_once("../../config_lib.php");
include_once(caminho_util."bibliotecaHTML.php");
include_once(caminho_util."constantes.class.php");

try{
    //inicia os parametros
    inicio();
    
    $titulo = "Pesquisa de satisfação";
    setCabecalho($titulo);
    
    //o email abaixo somente sera preenchido quando o solicitante confirmar a remocao no link que recebeu no proprio email
    //garantindo que o email seja dele
    $requisicaoComplementar = "?" . constantes::$ID_REQ_CD_FUNCAO . "=" . voUsuarioInfo::$CD_FUNCAO_PESQUISA_SATISFACAO;
    
    $mailSelecionado = getAtributoHTMLGETouPOST(voUsuarioInfo::$nmAtrEmail);
    $inEmailValidado = getAtributoHTMLGETouPOST(voUsuarioInfo::$ID_REQ_EMAIL_VALIDADO);
    $demanda = getAtributoHTMLGETouPOST(voDemanda::getNmTabela());
    if(isAtributoValido($mailSelecionado)){
        $mailSelecionado = decriptarString($mailSelecionado);
        $demanda = decriptarString($demanda);
        $emailConfirmado = getAtributoComoBooleano($inEmailValidado);
        $requisicaoComplementar .= "&" . voUsuarioInfo::$ID_REQ_EMAIL_VALIDADO . "=" . $inEmailValidado;        
    }
    
    $nmRadio = voPesquisaUsuario::$nmAtrScore;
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
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_radiobutton.js"></SCRIPT>

<SCRIPT language="javascript">

function confirmar() {
	var retorno = true;
	try{
		if(<?=getJSExpressaoBoolean($emailConfirmado)?> && !isRadioButtonConsultaSelecionado('<?=$nmRadio?>', true)){
			exibirMensagem("Selecione uma das imagens exibidas!");
			return false;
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
			                <?php
								$idcampoemail = voUsuarioInfo::$nmAtrEmail;								
								if(!$emailConfirmado){
							?>
			                    <TR>			                    
			            		<TH class="campoformulario" nowrap width=5%>Email:</TH>
			            		<TD class="campoformulario" colspan="3">
			            	<?php
								    $arrayEmail= array($idcampoemail, $idcampoemail, $mailSelecionado, constantes::$CD_CLASS_CAMPO_OBRIGATORIO, "40");
								    $arrayEmail[7] = "Informe o email para autenticação";								    
								    echo getInputTextGenerico($arrayEmail) 
								    . "<br> *Será enviado um link para autenticação e confirmação da pesquisa.";
                                    //. "<br><br>". getTextoHTMLNegrito("*Informamos que a pesquisa é totalmente ANÔNIMA, não havendo registros de sua origem.");
								    echo "</TD></TR>";
								}else{
								    
								    if(isAtributoValido($demanda)){
								        $arrayExplode = explode("-", $demanda);
								        $anoDemanda = $arrayExplode[0];
								        $cdDemanda = $arrayExplode[1];
								    }
								    
								    echo getInputHidden($idcampoemail, $idcampoemail, $mailSelecionado);
								    echo getInputHidden(voDemanda::$nmAtrAno, voDemanda::$nmAtrAno, $anoDemanda );
								    echo getInputHidden(voDemanda::$nmAtrCd, voDemanda::$nmAtrCd, $cdDemanda );
								    ?>
								    
								<TR>
			            		<TH class="campoformularioalinhadocentro" colspan="4"><b>COMENTÁRIOS / SUGESTÕES</b></TH>
			        			</TR>
								<TR>
			            		<TD class="campoformularioalinhadocentro" colspan="4">
								<textarea rows=5 cols="90" id="<?=voPesquisaUsuario::$nmAtrComentarios?>" name="<?=voPesquisaUsuario::$nmAtrComentarios?>"										 
										class="camponaoobrigatorio" <?=getMsgPlaceHolder("Nos ajude sugerindo como melhorar nosso atendimento.")?>></textarea>  
								</TD>
			        			</TR>			        			
						        <TR>
						            <TD class="conteinerbarraacoes" colspan=2>
						            <TABLE id="table_barraacoes" class="barraacoes" cellpadding="0" cellspacing="0">
						                <TBODY>
						                    <TR>
												<TD class="tabeladadosdestacadoazulclarocentro">
												Por favor, conte-nos como se sentiu com o encerramento da demanda. Ficaremos muito felizes em receber o feedback!
												</TD>
						                    </TR>
											<TR>
												<TD class="tabeladadosalinhadocentro">
												<?php
												$nmimagem = "pesq.satisfacao/";
												$extensao = ".png";
												$arrayLabel = dominioPesquisaSatisfacao::getColecao();
												/*$arrayLabel[1] = "TRISTE DE VER"; 
												$arrayLabel[2] = "AFF";
												$arrayLabel[3] = "PODE MELHORAR";
												$arrayLabel[4] = "OLHA AÍ";
												$arrayLabel[5] = "MARAVILHA";*/												
												
												for ($i=1;$i<6;$i++){
												    $linkpesquisa = "#";
												    $idRadio = $nmRadio . $i;
												    $nmimagemcompleta = $nmimagem . $i . $extensao;
												    $arrayimgpesquisa = array("javascript:getElementByIdValido('$idRadio').click();", $nmimagemcompleta, $idLinkSeNecesssario, $arrayLabel[$i], null, false, true);
												    $arrayimgpesquisa[8] = array(100,100);
												    //echo getImagemLinkArray($arrayimgpesquisa);
												    
												    $arrayImagem[] = getImagemLinkArray($arrayimgpesquisa);
												    $arrayRadio[] = getRadioButton($idRadio, $nmRadio, $i, false);
												}
												
												$tabela[] = $arrayImagem;
												$tabela[] = $arrayRadio;
												echo getHTMLTABLE($tabela, 0, "middle", "center");												
												 
												?>
												</TD>
						                    </TR>						                      
						                </TBODY>
						            </TABLE>
						            </TD>
						        </TR>								    
								<?php
								}								 
								?>								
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
