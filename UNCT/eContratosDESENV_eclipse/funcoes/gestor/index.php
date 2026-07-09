<?php
include_once("../../config_lib.php");
include_once(caminho_util."bibliotecaHTML.php");
include_once(caminho_util."constantes.class.php");
include_once(caminho_util. "select.php");
include_once(caminho_vos . "dbgestor.php");
include_once(caminho_filtros . "filtroManterGestor.php");

//inicia os parametros
inicio();
$vo = new vogestor();

$titulo = "CONSULTAR ÓRGÃOS GESTORES";
setCabecalho($titulo);
	
$filtro  = new filtroManterGestor();
$filtro->inNaoTrazerNenhum = constantes::$CD_SIM;
$filtro = filtroManter::verificaFiltroSessao($filtro);

$nome = $filtro->descricao;
$cdHistorico = $filtro->cdHistorico;
$cdOrdenacao = $filtro->cdOrdenacao;
$isHistorico = ("S" == $cdHistorico); 

$isFuncaoListar = $vo->getArrayAtributosFiltroListarVOEntidade($filtro);
//varDumpAdmin($isFuncaoListar);

$dbprocesso = new dbgestor();
$voGestor = new vogestor();
$colecao = $dbprocesso->consultarTelaConsulta($filtro);

if($filtro->temValorDefaultSetado){
	;
}

$paginacao = $filtro->paginacao;
$qtdRegistrosPorPag = $filtro->qtdRegistrosPorPag;
$numTotalRegistros = $filtro->numTotalRegistros;
?>

<!DOCTYPE html>
<HTML>
<HEAD>

<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_principal.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_text.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_radiobutton.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_checkbox.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>tooltip.js"></SCRIPT>

<SCRIPT language="JavaScript" type="text/javascript">

//Transfere dados selecionados para a janela principal
function selecionar() {
	if (!isRadioButtonConsultaSelecionado("document.frm_principal.rdb_consulta"))
		return;
		
	if (window.opener != null) {
		array = retornarValorRadioButtonSelecionadoComoArray("document.frm_principal.rdb_consulta", "*");
		
		var cdGestor = array[0];
		var dsGestor = array[1];
		var inLicitante = array[2];
		var sigla = array[3];
		if(!isAtributoValido(sigla)){
			exibirMensagem("Campo sigla não pode ser vazio!");
			return false;
		}
		//alert(inLicitante + cdGestor);
		window.opener.transferirDadosOrgaoGestor(cdGestor, sigla, inLicitante);
		window.close();
	}
}

// Verifica se o formulario esta valido para alteracao, exclusao ou detalhamento
function isFormularioValido() {
	if (!isRadioButtonConsultaSelecionado("document.frm_principal.rdb_consulta"))
		return false;		
	return true;
}

function limparFormulario() {	
	for(i=0;i<frm_principal.length;i++){
		frm_principal.elements[i].value='';
	}	
}

function detalhar(isExcluir) {

	if(!isRadioButtonConsultaSelecionado("rdb_consulta"))
		return;
	
    if(isExcluir == null || !isExcluir)
        funcao = "<?=constantes::$CD_FUNCAO_DETALHAR?>";
    else
        funcao = "<?=constantes::$CD_FUNCAO_EXCLUIR?>";
    	
    //var chave = retornarValoresCheckBoxesSelecionadosComoArray("rdb_consulta")[0];
    var chave = document.frm_principal.rdb_consulta.value;	
	/*var lupa = document.frm_principal.lupa.value;
	location.href="detalhar.php?funcao=" + funcao + "&chave=" + chave + "&lupa="+ lupa;*/
	location.href="<?=getLinkManter("detalhar.php")?>&chave=" + chave + "&funcao=" + funcao;
}

function excluir() {
	detalhar(true);
}

function excluirVarios() {

	if(!isCheckBoxConsultaSelecionado("rdb_consulta"))
		return;
	
	var funcao = "<?=constantes::$CD_FUNCAO_EXCLUIR_VARIOS?>";	
	var chave = retornarValoresCheckBoxesSelecionadosComoString("rdb_consulta", true);

	//alert("Implementar Funcao." + chave);
	if(confirm("<?=voMensageria::$MSG_CONFIRMACAO_EXCLUSAO_VARIOS?>")){
		//consultar vai como S porque, para excluir varios, eh preciso ter consultado antes
		location.href="confirmar.php?funcao=" + funcao + "&chave=" + chave;
	}	
}

function incluir() {
	location.href="<?=getLinkManter("manter.php", constantes::$CD_FUNCAO_INCLUIR)?>";
	//location.href="manter.php?funcao=<?=constantes::$CD_FUNCAO_INCLUIR?>";
}

function alterar() {
	if(!isRadioButtonConsultaSelecionado("rdb_consulta", false))
        return;

	if(!isRadioButtonConsultaSelecionado("rdb_consulta", false))
        return;
        
    <?php
    if($isHistorico){
    	echo "exibirMensagem('Registro de historico nao permite alteracao.');return";
    }
    ?>
    var chave = document.frm_principal.rdb_consulta.value;
    //alert(chave);
    location.href="<?=getLinkManter("manter.php",constantes::$CD_FUNCAO_ALTERAR)?>&chave=" + chave;
}

function iniciar(){
	<?php
	submitFormFuncaoListarJS($isFuncaoListar);
	?>
}

</SCRIPT>
<?=setTituloPagina(vogestor::getTituloJSP())?>
</HEAD>
<BODY class="paginadados" onload="iniciar()">
	  
<FORM name="frm_principal" method="post" action="index.php?consultar=S">
<?php
inserirInputsFormConsultar($numTotalRegistros, $isFuncaoListar);
?>
<TABLE id="table_conteiner" class="conteiner" cellpadding="0" cellspacing="0">
    <TBODY>
		<TR>
		<TD class="conteinerfiltro">
        <?=cabecalho?>
		</TD>
		</TR>
<TR>
    <TD class="conteinerfiltro">
    <DIV id="div_filtro" class="div_filtro">
    <TABLE id="table_filtro" class="filtro" cellpadding="0" cellspacing="0">
        <TBODY>
			<TR>
                <TH class="campoformulario" width="1%" nowrap>Cd.Descrição:</TH>
                <TD class="campoformulario"  colspan=3>
                <INPUT type="text" id="<?=vogestor::$nmAtrCd?>" name="<?=vogestor::$nmAtrCd?>" value="<?php echo(complementarCharAEsquerda($filtro->cd, "0", TAMANHO_CODIGOS));?>"  
                	onkeyup='validarCampoNumerico(this, event, false);' class="camponaoobrigatorio" size="5">
                <INPUT type="text" id="<?=vogestor::$nmAtrDescricao?>" name="<?=vogestor::$nmAtrDescricao?>"  value="<?php echo($nome);?>"  class="camponaoobrigatorio" size="50" >
                |Sigla: <INPUT type="text" id="<?=vogestor::$nmAtrSigla?>" name="<?=vogestor::$nmAtrSigla?>"  value="<?php echo($filtro->sigla);?>" class="camponaoobrigatorio" size="9">
                </TD>
            </TR>
            <?php
            
            $idCdORgaoPAI = vogestor::$nmAtrCdPai;
            $arrayCdORgaoPAI = array($idCdORgaoPAI,$idCdORgaoPAI, $filtro->cdPai, true);
            $arrayCdORgaoPAI[6]=false;
            $arrayCdORgaoPAI[7]=$descricaoPai ;
            $arrayCdORgaoPAI[8]=true;            
            $arrayCdORgaoPAI[9]=true;
            $arrayCdORgaoPAI[10]=false;
            ?>
            <TR>
                <TH class="campoformulario" width="1%" nowrap>Órgão Superior:</TH>
                <TD class="campoformulario"  colspan=3>                
                <?=getComponenteHTMLOrgao($arrayCdORgaoPAI)?>
                </TD>
            </TR>
            
			<TR>
	            <TH class="campoformulario" nowrap width="1%">Características:</TH>
	            <TD class="campoformulario" colspan=3>
	            <?php
	            $nmCampoCaracteristicasHtml = vogestor::$nmAtrInCaracteristicas . "[]";
	            $arrayParamCarac = array($nmCampoCaracteristicasHtml, $filtro->inCaracteristicas, dominioCaracteristicasGestor::getColecao(), 1, false, $javaScript, false, " ");
	            $arrayParamCarac[12] = true;
	            echo dominioCaracteristicasGestor::getHtmlChecksBoxArray($arrayParamCarac);
	          	?>
				</TD>
	        </TR>            
        <?php         
        //echo getComponenteConsultaFiltro($voGestor->temTabHistorico, $filtro);
        
        $pArrayFiltroConsulta = array(
        		$filtro,
        		$voGestor->temTabHistorico,
        );
        
        //echo getComponenteConsultaFiltro($voContrato->temTabHistorico, $filtro, true, $colecao);
        echo getComponenteConsultaPaginacaoArray($pArrayFiltroConsulta);
        
        ?>
       </TBODY>
  </TABLE>
		</DIV>
  </TD>
</TR>
<TR>
       <TD class="conteinertabeladados">
        <DIV id="div_tabeladados" class="tabeladados">
         <TABLE id="table_tabeladados" class="tabeladados" cellpadding="0" cellspacing="0">						
             <TBODY>
                <TR>
                  <TH class="headertabeladados" width="1%">&nbsp;&nbsp;X</TH>
                    <TH class="headertabeladados" width="1%">Código</TH>
                    <TH class="headertabeladados" width="1%">Sigla</TH>
                    <TH class="headertabeladados" width="98%">Descrição</TH>
                    <TH class="headertabeladados" width="5%" nowrap>Superior</TH>
                    <TH class="headertabeladados" width="1%" nowrap>telefone</TH>
                    <TH class="headertabeladados" width="1%" nowrap>Carac.</TH>
                </TR>
                <?php								
                if (is_array($colecao))
                        $tamanho = sizeof($colecao);
                else 
                        $tamanho = 0;			
                
                $voSessao = getObjetoSessao($voGestor->getNmTabela());
                            
                for ($i=0;$i<$tamanho;$i++) {
                	$registro = $colecao[$i];
                        $voAtual = new vogestor();
                        $voAtual->getDadosBanco($registro);
                    
                        $sqHist = "";
                        if($isHistorico)
                            $sqHist = $colecao[$i][vogestor::$nmAtrSqHist];
                          
                                           
                        $chave = $colecao[$i][vogestor::$nmAtrCd]
                                . "*"
								. $colecao[$i][vogestor::$nmAtrDescricao]
								. "*"
                                . $cdHistorico
                                . "*"
                                . $sqHist
                                ;
                        
                        $isSelecionado = $voAtual->isIgualChavePrimaria($voSessao);
                        //$isSelecionado = $voSessao->cd == $voAtual->cd;
                        if($isSelecionado)
                        	$checked = "checked";
                        else
                        	$checked = "";
                        
                        $sigla = $registro[vogestor::$nmAtrSigla];
                       $descricao =  $registro[vogestor::$nmAtrDescricao];
                       echo getHTMLTRAbreConsulta($voAtual);                                        
                ?>
                    <TD class="tabeladados">
                    <?=getHTMLRadioButtonConsulta("rdb_consulta", "rdb_consulta", $voAtual);?>					
                    </TD>
                    <TD class="tabeladados"><?php echo complementarCharAEsquerda($colecao[$i][vogestor::$nmAtrCd], "0", TAMANHO_CODIGOS);?></TD>
                    <TD class="tabeladados" nowrap><?=$sigla?></TD>
                    <TD class="tabeladados"><?=$descricao?></TD>                    
                    <TD class="tabeladados" nowrap><?=$registro[filtroManterGestor::$NmColDescricaoOrgaoPai]?></TD>
                    <TD class="tabeladados"><?=$voAtual->telefone?></TD>
                    <TD class="tabeladados"><?=dominioCaracteristicasOrgao::getDescricaoColecaoChave($voAtual->inCaracteristicas);?></TD>
                </TR>					
                <?php
				}				
                ?>
                <TR>
                    <TD class="tabeladadosalinhadocentro" colspan=13><?=$paginacao->criarLinkPaginacaoGET()?></TD>
                </TR>				
                <TR>
                    <TD class="totalizadortabeladadosalinhadodireita" colspan=12>Total de registro(s) na página: <?=$i?></TD>
                </TR>
                <TR>
                    <TD class="totalizadortabeladadosalinhadodireita" colspan=12>Total de registro(s): <?=$numTotalRegistros?></TD>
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
	                   		<?=getBotoesRodape();?>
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
