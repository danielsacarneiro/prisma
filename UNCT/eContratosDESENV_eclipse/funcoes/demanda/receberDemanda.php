<?php
include_once("../../config_lib.php");
include_once(caminho_util."bibliotecaHTML.php");
include_once(caminho_util."constantes.class.php");

try{
	//inicia os parametros
    inicioComValidacaoUsuario(true);
	
	
	$idCampoCaracteristicasDemTramHtml = voDemandaTramitacao::$nmAtrInCaracteristicas;
	$nmCampoCaracteristicasDemTramHtml = $idCampoCaracteristicasDemTramHtml."[]";	
	
	$funcao = getAtributoHTMLGETouPOST(constantes::$ID_REQ_CD_FUNCAO);
	$titulo = "RECEBER DEMANDA";
	if(!isAtributoValido($funcao)){
	    $funcao = voDemanda::$NM_FUNCAO_RECEBER_SEI;
	}elseif ($funcao == voDemanda::$NM_FUNCAO_TRAMITAR_APOST){
	    $titulo = "TRAMITAR APOSTILAMENTO";
	}
	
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
function contarRegistros(){
	var campoTexto = getElementByIdValido("<?=voDemanda::$nmAtrTexto?>");
	var texto = campoTexto.value;  
	texto = removerCaracteresEspeciais(texto);		
	texto = filtrarPalavras(texto, [22]);
	//alert(texto);
	campoTexto.value = texto;

	var array = texto.split(';');
	if(array != null && isAtributoValido(array[0])){
		var total = array.length; 
		exibirMensagem(total + " registro(s) encontrado(s) !");
	}
}

/**
 * Filtra as palavras de uma string com base em tamanhos permitidos.
 * * @param {string} texto A string com palavras separadas por espaço.
 * @param {number[]} tamanhosPermitidos Um array de inteiros com os tamanhos de palavras permitidos.
 * @returns {string} Uma string com as palavras filtradas, separadas por ';'.
 */
function filtrarPalavras(texto, tamanhosPermitidos) {
    // 1. Converte a string em um array de palavras, removendo espaços extras e vazios.
    const palavras = texto.split(' ').filter(palavra => palavra.length > 0);
    // 2. Filtra o array, mantendo apenas as palavras cujos tamanhos estão no array de tamanhos permitidos.
    const palavrasFiltradas = palavras.filter(palavra => {
        // O método 'includes()' verifica se o tamanho da palavra existe no array de tamanhos.
        return tamanhosPermitidos.includes(palavra.length);
    });    
    var retorno = palavrasFiltradas.join(';'); 
    // 3. Junta as palavras restantes com ';' e retorna a nova string.
    return retorno;
}

 /**
  * Remove caracteres que não são letras, números ou espaços, 
  * e consolida múltiplos espaços em um só.
  * @param {string} texto A string original a ser limpa.
  * @returns {string} A nova string com apenas letras, números e um espaço entre as palavras.
  */
 function removerCaracteresEspeciais(texto) {
     // 1. Remove tudo que não é letra, número ou espaço.
     // A regex [^a-zA-Z0-9\s] continua a ser a mais indicada.
     const primeiraLimpeza = texto.replace(/[^a-zA-Z0-9\s]/g, '');

     // 2. Substitui qualquer sequência de um ou mais espaços (\s+) por um único espaço.
     // Isso garante que tabs e múltiplas quebras de linha virem um só espaço.
     return primeiraLimpeza.replace(/\s+/g, ' ').trim();
 }

  function confirmar() {
		var campotexto = getElementByIdValido("<?=voDemanda::$nmAtrTexto?>");
		if(campotexto == null || !isAtributoValido(campotexto.value)){
			exibirMensagem("Não há registros a processar!");
			return false;
		}
		return confirm("Confirmar Alteracoes?");	
	}
	  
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
			            		<TH class="campoformulario" width=10% nowrap>SEI´s:</TH>
			            		<TD class="campoformulario" colspan="3">
								<textarea rows=8 cols="90" id="<?=voDemanda::$nmAtrTexto?>" name="<?=voDemanda::$nmAtrTexto?>"
										onBlur="contarRegistros();" 
										class="camponaoobrigatorio" <?=getMsgPlaceHolder("Insira os SEI´s que deseja processar.")?>></textarea> 
										<br>* O recebimento das demandas exige que elas estejam em setores distintos da GEAC. 
								</TD>
			        			</TR>								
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
