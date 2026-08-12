<?php
include_once("../../config_lib.php");
include_once(caminho_util."bibliotecaHTML.php");
include_once(caminho_util."constantes.class.php");
include_once(caminho_util. "select.php");
include_once(caminho_filtros . "filtroManterUsuario.php");

//inicia os parametros
inicio();
$vo = new voUsuarioInfo();
$dbprocesso = $vo->dbprocesso;

$titulo = "CONSULTAR " . $vo::getTituloJSP();
setCabecalho($titulo);

$filtro  = new filtroManterUsuario();
filtroManter::verificaFiltroSessaoReferencia($filtro);
	
$isHistorico = $filtro->isHistorico(); 

$colecao = $dbprocesso->consultarTelaConsulta($vo, $filtro);

$paginacao = $filtro->paginacao;
if($filtro->temValorDefaultSetado){
	;
}

$qtdRegistrosPorPag = $filtro->qtdRegistrosPorPag;
$numTotalRegistros = $filtro->numTotalRegistros;

$idCampoCarac = voUsuarioInfo::$nmAtrInCaracteristicas;
$nmCampoCarac = $idCampoCarac ."[]";
?>

<!DOCTYPE html>
<HTML>
<HEAD>

<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_principal.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_datahora.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_cnpfcnpj.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_radiobutton.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>tooltip.js"></SCRIPT>

<SCRIPT language="JavaScript" type="text/javascript">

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
	var funcao;
    if(isExcluir == null || !isExcluir)
        funcao = "<?=constantes::$CD_FUNCAO_DETALHAR?>";
    else
        funcao = "<?=constantes::$CD_FUNCAO_EXCLUIR?>";
    
    if (!isRadioButtonConsultaSelecionado("document.frm_principal.rdb_consulta"))
            return;
    	
	var chave = document.frm_principal.rdb_consulta.value;	
	location.href="<?=getLinkManter("detalhar.php")?>&chave=" + chave + "&funcao=" + funcao;
}

function excluir() {
    detalhar(true);
}

function incluir() {
	location.href="<?=getLinkManter("manter.php", constantes::$CD_FUNCAO_INCLUIR)?>";
}

function alterar() {
    if (!isRadioButtonConsultaSelecionado("document.frm_principal.rdb_consulta"))
            return;
        
    <?php
    if($isHistorico){
    	echo "exibirMensagem('Registro de historico nao permite alteracao.');return";
    }?>
    
	var chave = document.frm_principal.rdb_consulta.value;	
	location.href="<?=getLinkManter("manter.php",constantes::$CD_FUNCAO_ALTERAR)?>&chave=" + chave;
}

function selecionar() {
	if (!isRadioButtonConsultaSelecionado("document.frm_principal.rdb_consulta"))
		return;
		
	if (window.opener != null) {
		array = retornarValorRadioButtonSelecionadoComoArray("document.frm_principal.rdb_consulta", "<?=CAMPO_SEPARADOR?>");
				
		var id = array[0];
		var nome = array[1];
		var cdSetorVinculo = array[2];
		var mail = array[3];
		
		window.opener.transferirDadosUsuario(id, nome, mail);
		window.close();
	}
}

</SCRIPT>
<?=setTituloPagina($vo->getTituloJSP())?>
</HEAD>
<BODY class="paginadados" onload="">
	  
<FORM name="frm_principal" method="post" action="index.php?consultar=S">
<?php
inserirInputsFormConsultar($numTotalRegistros);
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
                <TH class="campoformulario" nowrap>ID:</TH>
                <TD class="campoformulario" width="1%"><INPUT type="text" id="<?=voUsuarioInfo::$nmAtrID?>" name="<?=voUsuarioInfo::$nmAtrID?>"  value="<?php if($filtro->id != null) echo complementarCharAEsquerda($filtro->id, "0", TAMANHO_CODIGOS);?>"  class="camponaoobrigatorio" size="7" ></TD>
                <TH class="campoformulario" nowrap width="1%">Nome:</TH>
                <TD class="campoformulario" ><INPUT type="text" id="<?=voUsuarioInfo::$nmAtrName?>" name="<?=voUsuarioInfo::$nmAtrName?>"  value="<?php echo($filtro->name);?>"  class="camponaoobrigatorio" size="50" ></TD>
            </TR>            
            <TR>
                <TH class="campoformulario" nowrap>Setor:</TH>
                <TD class="campoformulario" colspan="3">
                     <?php
                    $comboSetor = new select(dominioSetor::getColecao());
                    $idSetor = voUsuarioInfo::$nmAtrSetor;
                    $arraySetor = array($idSetor,$idSetor."[]", $filtro->cdSetor, true, false, "camponaoobrigatorio", false, "", null, false, constantes::$CD_SIM);
                    echo $comboSetor->getHtmlComboArray($arraySetor);
                    
                    $comboSetor = new select(dominioSetor::getColecao());
                    $idSetorVinculo = voUsuarioInfo::$nmAtrCdSetorVinculo;
                    $arraySetor = array($idSetorVinculo,$idSetorVinculo, $filtro->cdSetorVinculo, true, true, "camponaoobrigatorio", false, "", null, false, constantes::$CD_NAO);
                    echo "vínculo:" . $comboSetor->getHtmlComboArray($arraySetor);                    
                    ?>
            </TR>
		<TR>
	            <TH class="campoformulario" nowrap width="1%">Características:</TH>
	            <TD class="campoformulario" colspan=3>
	            <?php 
	            $arrayParamCarac = array($nmCampoCarac, $filtro->inCaracteristicas, null, 1, false, "$jsOnClickAdicional", false, " ");
	            //$arrayParamCarac[12] = true;
	            echo dominioUsuarioCaracteristicas::getHtmlChecksBoxArray($arrayParamCarac);
	             ?>
	            </TD>            
        </TR>
		<TR>
	           <TH class="campoformulario" nowrap width="1%">Geral:</TH>
	            <TD class="campoformulario" colspan=3>
	            <?php
            	include_once(caminho_util. "dominioSimNao.php");
            	$comboSimNao = new select(dominioSimNao::getColecao());
            	//varDumpAdmin($vo);
            	echo "Desativado?: " . $comboSimNao->getHtmlCombo(voUsuarioInfo::$nmAtrInDesativado,voUsuarioInfo::$nmAtrInDesativado, $filtro->inDesativado, true, "camponaoobrigatorio", false,
	            			"");
	            ?>
			    </TD>
		</TR>            
       <?php
       echo getComponenteConsultaFiltro($vo->temTabHistorico, $filtro);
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
                    <TH class="headertabeladados" width="1%">ID</TH>
                    <TH class="headertabeladados">Nome</TH>
                    <TH class="headertabeladados">Vínculo</TH>
                    <TH class="headertabeladados">Carac.</TH>
                    <TH class="headertabeladados"><b>Exceção</b>.Fila</TH>
                    <TH class="headertabeladados" width="1%" nowrap>Login</TH>
                    <TH class="headertabeladados" width="1%" nowrap>Email</TH>
                    <TH class="headertabeladados" width="1%" nowrap>Desativado</TH>
                </TR>
                <?php								
                if (is_array($colecao))
                        $tamanho = sizeof($colecao);
                else 
                        $tamanho = 0;
                $colspan=7;
                if($isHistorico){
                	$colspan++;
                }
                        
                for ($i=0;$i<$tamanho;$i++) {
                        $voAtual = new voUsuarioInfo();
                        $voAtual->getDadosBanco($colecao[$i]);      
                        
                        $dsCarac = dominioUsuarioCaracteristicas::getDescricaoColecaoChave($voAtual->inCaracteristicas, false);
                        $dsFila = dominioFilaUsuarioDistribuicao::getDescricaoColecaoChave($voAtual->idFilaDistribuicao, false);
                        
                        $nmDivFila = "div".$voAtual->getValorChaveHTML();
                        $dsFila = truncarStringHTMLComDivExpansivel($nmDivFila, $dsFila, 15);                        
                        
                        echo getHTMLTRAbreConsulta($voAtual);
                ?>
                    <TD class="tabeladados">
                    <?=getHTMLRadioButtonConsulta("rdb_consulta", "rdb_consulta", $voAtual);?>					
                    </TD>
                    <TD class="tabeladados"><?php echo complementarCharAEsquerda($colecao[$i][voUsuarioInfo::$nmAtrID], "0", TAMANHO_CODIGOS);?></TD>
                    <TD class="tabeladados"><?php echo $voAtual->name;?></TD>
                    <TD class="tabeladados"><?php echo dominioSetor::getDescricao($voAtual->cdSetorVinculo, true);?></TD>
                    <TD class="tabeladados"><?=$dsCarac;?></TD>
                    <TD class="tabeladados"><?=$dsFila;?></TD>
                    <TD class="tabeladados" width="1%" nowrap><?php echo $colecao[$i][voUsuarioInfo::$nmAtrLogin];?></TD>
                    <TD class="tabeladados" width="1%" nowrap><?php echo $colecao[$i][voUsuarioInfo::$nmAtrEmail];?></TD>
                    <TD class="tabeladados" width="1%" nowrap><?php echo dominioSimNao::getDescricao($colecao[$i][voUsuarioInfo::$nmAtrInDesativado]);?></TD>
                </TR>					
                <?php
				}				
                ?>
                <TR>
                    <TD class="tabeladadosalinhadocentro" colspan=12><?=$paginacao->criarLinkPaginacaoGET()?></TD>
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
                            <TD class="botaofuncao">
                            <?php
                            $arrayBotoesARemover = array(
                            		constantes::$CD_FUNCAO_INCLUIR,
                            		constantes::$CD_FUNCAO_EXCLUIR,
                            		
                            );
                            
                            echo getBotoesRodapeComRestricao($arrayBotoesARemover, true);                            
                            ?></TD>                            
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
