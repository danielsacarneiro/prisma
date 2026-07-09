<?php
use function ZipStream\Test\close;

include_once("../config_lib.php");
include_once(caminho_util."bibliotecaHTML.php");
//define a classe do vo que chamou
$class = @$_GET["class"];
//echo $class;
include_once(caminho_vos.$class.".php");
$nmFuncaoDesc = "";

try{	
	inicioComValidacaoUsuario(true);
	
	session_start();
	if(!isset($_SESSION["vo"])){
		throw new Exception("Sessão expirada. Realize nova consulta.");
	}
	
	//$vo = $_SESSION["vo"];
	$vo = getObjetoSessao("vo");
	$isvocontratoempenho = $vo != null && $vo instanceof voContratoEmpenho;
	//var_dump($vo);
	
	$msgErro = "";
	$nmFuncao = "";
	
    try{
    	$titulo = $vo->getTituloJSP();
    }catch (Exception $exs){
    	$titulo = constantes::$nomeSistema;
    }
    setCabecalhoPorNivel($titulo,1);
    
    $funcao = @$_POST["funcao"];
    
    $forcarBotaoFechar = getAtributoHTMLGETouPOST("forcarFechar");
    
    if(!isAtributoValido($funcao)){
    	$funcao = @$_GET["funcao"];
    }
    //echo "funcao $funcao";
    $isInclusao = $funcao == constantes::$CD_FUNCAO_INCLUIR;
    $isExclusao = $funcao == constantes::$CD_FUNCAO_EXCLUIR;
    $isExclusaoVarios = $funcao == constantes::$CD_FUNCAO_EXCLUIR_VARIOS;
    $isAlteracao = $funcao == constantes::$CD_FUNCAO_ALTERAR;
    if(!isAtributoValido($funcao)){
    	throw new excecaoAtributoInvalido("FUNÇÃO NÃO DETERMINADA!");
    }    
    
    $dbprocesso = new $class();
    $nmFuncao = $funcao;
    //session_destroy();    
    //var_dump($vo);    
    if($isInclusao){
        $nmFuncao = "INCLUIR";        
        /*$metodo = 'incluir';
        $parametros = array($vo, false); 
        $resultado = call_user_func_array(array( $classe, $metodo), $parametros);*/                
        $vo = $dbprocesso->incluir($vo);
                
    }else if($isExclusao){
        $nmFuncao = "EXCLUIR";
        $resultado = $dbprocesso->excluir($vo);
        
    }else if($isExclusaoVarios){
        	$nmFuncao = "EXCLUIR-VÁRIOS";
        	$chaves = @$_GET ["chaves"];
        	//$resultado = $dbprocesso->excluir($vo);        	
        	//throw new excecaoMetodoNaoImplementado($chaves);
        	$dbprocesso->excluirVarios($vo, $chaves);
        	//$vo = null;
        	//removeObjetoSessao("vo");
    }else if($isAlteracao){
        $nmFuncao = "ALTERAR";
        //$resultado = $dbprocesso->alterarContratoPorCima($vo);
        $resultado = $dbprocesso->alterar($vo);
    }else {
    	//chama um metodo especifico passado
    	//caso nao seja nenhuma das funcoes basicas acima    	
    	if (method_exists($dbprocesso,$funcao)) {
    		$argumentos = array($vo);
    		
    		if(existeObjetoSessao($vo::$ID_ARRAY_PARAMETROS_COMPLEMENTARES)){
    		    $arrayParamComplementar = getObjetoSessao($vo::$ID_ARRAY_PARAMETROS_COMPLEMENTARES);
    		    if(!isColecaoVazia($arrayParamComplementar)){
    		        $argumentos = array_merge($argumentos, $arrayParamComplementar);
    		    }
    		}
    		
    		$retorno_temp = call_user_func_array(array($dbprocesso,$funcao),$argumentos);
    		if($retorno_temp){
    			$vo = $retorno_temp;
    			//varDumpAdmin($vo);
    		}
    	}else{
    		throw new excecaoMetodoNaoImplementado("$funcao");
    	}
    }
        
    $classMensagem = "campomensagemverde";
    if(isAtributoValido($nmFuncao)){
    	$nmFuncaoDesc = " '" . getTextoHTMLSublinhado($nmFuncao) . "'";
    }
    
    $msg = "OPERACÃO$nmFuncaoDesc REALIZADA COM SUCESSO";
    
    $isVoEntidadeRetorno = $vo instanceof voentidade;
    if(!$isExclusaoVarios){
        if($isVoEntidadeRetorno){
            if(isAtributoValido($vo->getMensagemRetornoTelaSucesso())){
                $msgComplementar = $vo->getMensagemRetornoTelaSucesso();
                $msg .= "<br>" . $msgComplementar;
            }            
            putObjetoSessao($vo->getNmTabela(), $vo);
        }else{
            $msg .= "<br>Não há mensagem de retorno da operação.";
        }           
    }
    
}catch(Exception $e) {
    $msgErro = "Codigo.Erro:".$e->getCode();
    $msgErro .= "<br>Messagem:".$e->getMessage();
    $classMensagem = "campomensagemvermelho";
    $msg = "OPERACÃO$nmFuncaoDesc FALHOU.<br>$msgErro";
    
    if($vo != null && $isVoEntidadeRetorno && $vo->getMensagemRetornoTelaSucesso() != ""){
    	$msgComplementar = $vo->getMensagemRetornoTelaSucesso();
    	$msg .= "<br>" . $msgComplementar;
    }    
    
   /* $nmDiv = $pArray[0];
    $conteudoDiv = $pArray[1];
    $titulo = $pArray[2];
    $visivel = $pArray[3];
    $class = $pArray[4];
    $corTexto = $pArray[5];
    $semTagDIVFinal = $pArray[6];  */  
    
    $trace = $e->getTraceAsString();
    $msgexc = "<br>TRACE COMPLETO: " . organizarLogTrace($trace);    
    
    $arraytrace = array("div_trace", $msgexc, "Log.Trace", false);
    $msgtrace = getDivHtmlExpansivelArray($arraytrace);
    $msg .= "<br>$msgtrace";
}

//var_dump($vo);
?>
<!DOCTYPE html>
<HEAD>
<?=setTituloPaginaPorNivel($titulo,1)?>

<SCRIPT language="JavaScript" type="text/javascript" src="../lib/js/biblioteca_funcoes_principal.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="../lib/js/biblioteca_funcoes_text.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="../lib/js/tooltip.js"></SCRIPT>

<SCRIPT language="JavaScript" type="text/javascript">

function cancela() {	
}

function voltartela() {	
	//history.back().back();
    //window.location.history.go(-2);
    //history.go(-2);
    history.back();
	//location.href="index.php";
}

var g_ISLUPA = Boolean(<?=isLupa()?>);
var g_isVOContratoEmpenho = Boolean(<?=$isvocontratoempenho?>);

function validarTela() {
	if(g_ISLUPA){
		var textoconfirm = "Deseja FECHAR esta tela?";
		if(g_isVOContratoEmpenho){
			textoconfirm = "Deseja encerrar o cadastro de empenho?";
		}
		var isfechar_tela = confirm(textoconfirm);
		if(isfechar_tela){
			window.close();
		}	
	}
}

</SCRIPT>

</HEAD>
<BODY class="paginadados" onload="">
<?php
$retornosubmit = $vo->getSubmitTelaRetornoConfirmar();
echo "<FORM name='frm_principal' method='post' action='$retornosubmit'>"; 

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
                    <TH class="<?=$classMensagem?>"><?=$msg?></TH>			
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
	                    	<?php
	                    	if(isAtributoValido($forcarBotaoFechar) && getAtributoComoBooleano($forcarBotaoFechar)){
	                    	    echo "<TD class='botaofuncao'><button id='fechar' onClick='window.close();' class='botaofuncaop' type='button' accesskey='f'>Fechar</button></TD>";
	                    	}else{
	                    	    echo "<TD class='botaofuncao'><button id='cancelar' onClick='validarTela();' class='botaofuncaop' type='submit' accesskey='o'>OK</button></TD>";
	                    	    if(isLupa()){
	                    	      echo "<TD class='botaofuncao'><button id='voltar' onClick='voltartela();' class='botaofuncaop' type='button' accesskey='v'>Repetir</button></TD>";
	                    	    }
	                    	}
	                    	?>								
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
