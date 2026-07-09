<?php
include_once("config_lib.php");
include_once(caminho_util."bibliotecaHTML.php");
include_once(caminho_util."constantes.class.php");

try{
    //inicia os parametros
    inicioComValidacaoUsuario(true);
    
    $funcao = getAtributoHTMLGETouPOST(constantes::$ID_REQ_CD_FUNCAO);
    $titulo = "NOVO PROTOCOLO GEAC | DEMANDAS A ESCALONAR";
    /*if(!isAtributoValido($funcao)){
        $funcao = voDemanda::$NM_FUNCAO_RECEBER_SEI;
    }elseif ($funcao == voDemanda::$NM_FUNCAO_TRAMITAR_APOST){
        $titulo = "TRAMITAR APOSTILAMENTO";
    }*/
    
    setCabecalho($titulo);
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
$array = getObjetoSessao(constantes::$ID_REQ_ID_ALERTA_INICIAL, false);
$msgAlerta = $array[0];
$colecaoAlerta = $array[1];

if(isColecaoVazia($colecaoAlerta)){
    echoo("window.close();", true);
}

removeObjetoSessao(constantes::$ID_REQ_ID_ALERTA_INICIAL);

?>
	  
</SCRIPT>
<?=setTituloPagina(vocontrato::getTituloJSP())?>
</HEAD>
<BODY CLASS="paginadados">	
	<FORM name="frm_principal" method="post" action="<?=getFuncaoFormSubmit("../executarOperacao.php")?>" onSubmit="return confirmar();">
	
		<INPUT type="hidden" id="id_contexto_sessao" name="id_contexto_sessao" value=""> 
		<INPUT type="hidden" id="evento" name="evento" value="">
		<INPUT type="hidden" id="<?=constantes::$ID_REQ_CD_FUNCAO?>" name="<?=constantes::$ID_REQ_CD_FUNCAO?>" value="<?=$funcao?>">
		
			<TABLE id="table_conteiner" class="conteiner" cellpadding="0" cellspacing="0">
    			<TBODY>
        			<?=cabecalho?>
			        <TR>
			            <TD class="conteinerbarraacoes">
			            <TABLE id="table_barraacoes" class="barraacoes" cellpadding="0" cellspacing="0">
			                <TBODY>
								<TR>
			            		<TH class="campoformulario"><?=$msgAlerta?></TH>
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
