<?php
include_once("../../config_lib.php");
include_once(caminho_util."bibliotecaHTML.php");
include_once(caminho_util."constantes.class.php");
include_once(caminho_util. "select.php");
include_once(caminho_vos . "dbpessoa.php");
include_once(caminho_filtros . "filtroManterPessoa.php");

try{
//inicia os parametros
inicio();

$vo = new vopessoa();
$titulo = "CONSULTAR " . $vo->getTituloJSP();
setCabecalho($titulo);

$filtro  = new filtroManterPessoa(true);
$filtro->voPrincipal = $vo;
$filtro = filtroManter::verificaFiltroSessao($filtro);
	
$nome = $filtro->nome;
$doc = $filtro->doc;
$cdHistorico = $filtro->cdHistorico;
$cdOrdenacao = $filtro->cdOrdenacao;
$isHistorico = ("S" == $cdHistorico); 

$isFuncaoListar = $vo->getArrayAtributosFiltroListarVOEntidade($filtro);

$dbprocesso = new dbpessoa();
$colecao = $dbprocesso->consultarTelaConsulta($filtro);

$paginacao = $filtro->paginacao;
if($filtro->temValorDefaultSetado){
	;
}

$qtdRegistrosPorPag = $filtro->qtdRegistrosPorPag;
$numTotalRegistros = $filtro->numTotalRegistros;
?>

<!DOCTYPE html>
<HTML>
<HEAD>

<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_principal.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_text.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_datahora.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_cnpfcnpj.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_radiobutton.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_checkbox.js"></SCRIPT>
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

//Transfere dados selecionados para a janela principal
function selecionar() {
	if (!isRadioButtonConsultaSelecionado("document.frm_principal.rdb_consulta"))
		return;
		
	if (window.opener != null) {
		array = retornarValorRadioButtonSelecionadoComoArray("document.frm_principal.rdb_consulta", "<?=CAMPO_SEPARADOR?>");

		cd = array[0];
		nome = array[1];
		doc = array[3];
		mail = array[4];
				
		window.opener.transferirDadosPessoa(cd, nome, doc, mail);
		window.close();
	}
}

function reativar(){    
    if (!isRadioButtonConsultaSelecionado("document.frm_principal.rdb_consulta")){
            return;
    }  

    var confirmacao = confirm("Deseja realmente reativar o termo selecionado?");
    if(!confirmacao){
        return false;
    }  

  	var nmvo = "<?=get_class($vo)?>";
	var chave = document.frm_principal.rdb_consulta.value;
    var url = "../reativacao.php?vo="+nmvo+"&chave=" + chave;
	
    abrirJanelaAuxiliar(url, true, false, false);    
}

function iniciar(){
	<?php
	submitFormFuncaoListarJS($isFuncaoListar);
	?>
}
</SCRIPT>
<?=setTituloPagina($vo->getTituloJSP())?>
</HEAD>
<BODY class="paginadados" onload="iniciar();">
	  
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
                <TH class="campoformulario" nowrap>Código:</TH>
                <TD class="campoformulario" width="1%"><INPUT type="text" id="<?=vopessoa::$nmAtrCd?>" name="<?=vopessoa::$nmAtrCd?>"  value="<?php if($filtro->cd != null) echo complementarCharAEsquerda($filtro->cd, "0", TAMANHO_CODIGOS);?>"  class="camponaoobrigatorio" size="7" ></TD>
                <TH class="campoformulario" nowrap width="1%">Nome:</TH>
                <TD class="campoformulario" ><INPUT type="text" id="<?=vopessoa::$nmAtrNome?>" name="<?=vopessoa::$nmAtrNome?>"  value="<?php echo($nome);?>"  class="camponaoobrigatorio" size="50" ></TD>
            </TR>            
            <TR>
                <TH class="campoformulario" width="1%" nowrap>CNPJ/CPF:</TH>
                <TD class="campoformulario" ><INPUT type="text" id="<?=vopessoa::$nmAtrDoc?>" name="<?=vopessoa::$nmAtrDoc?>" onkeyup="formatarCampoCNPFouCNPJ(this, event);" value="<?php echo($doc);?>" class="camponaoobrigatorio" size="20" maxlength="18"></TD>
                <TH class="campoformulario" nowrap>Vínculo:</TH>
                <TD class="campoformulario" colspan="1">
                     <?php
                    include_once("biblioteca_htmlPessoa.php");
                    include_once(caminho_vos . "vopessoavinculo.php");
                    echo getComboPessoaVinculo(vopessoavinculo::$nmAtrCd, vopessoavinculo::$nmAtrCd, $filtro->cdvinculo, "camponaoobrigatorio", "");
                    
                    include_once(caminho_util. "dominioSimNao.php");
                    $comboSimNao = new select(dominioSimNao::getColecao());
                    echo "&nbsp;&nbsp;Atribuição de PAAP?: ";
                    echo $comboSimNao->getHtmlCombo(vopessoavinculo::$nmAtrInAtribuicaoPAAP,vopessoavinculo::$nmAtrInAtribuicaoPAAP, $filtro->inAtribuicaoPAAP, true, "camponaoobrigatorio", false,"");
                    
                    $nmCampoCaracter = filtroManterPessoa::$ID_REQ_InCaracteristicas ."[]";
                                $pArrayCaracter = array(
                                		$nmCampoCaracter,
                                    		$filtro->inCaracteristicas,
                                    		filtroManterPessoa::getColecaoInCaracteristicas(),
                                    		1,
                                    		true,
                                    		"",
                                    		true,
                                    		"",
                                    		false,
                                    		"", //filtroManterDemanda::$NmAtrInOR_AND_Fase,
                                    		"", //$filtro->inOR_AND_Fase,
                                    		false,
                                    		true,
                                    		true
                                    );
                      echo dominio::getHtmlChecksBoxArray($pArrayCaracter); 
                      
                      $idCampoCaracteristicasPessoa = vopessoa::$nmAtrInCaracteristicas;
                      $nmCampoCaracteristicasPessoaHtml = $idCampoCaracteristicasPessoa . "[]";
                      $arrayParamCaracteristicas = array($nmCampoCaracteristicasPessoaHtml, $filtro->inCaracPessoa, dominioPessoaCaracteristicas::getColecao(), 1, true, "", true, " ");                      
                      $arrayParamCaracteristicas[12] = true;
                      
                      echo dominio::getHtmlChecksBoxArray($arrayParamCaracteristicas);
                      
                    ?>
            </TR> 
			<TR>
                <TH class="campoformulario" nowrap>Email:</TH>
                <TD class="campoformulario" width="1%"><INPUT type="text" id="<?=vopessoa::$nmAtrEmail?>" name="<?=vopessoa::$nmAtrEmail?>"  value="<?=$filtro->email;?>"  class="camponaoobrigatorio" size="40" ></TD>
                <TH class="campoformulario" nowrap width="1%">Email.SEI:</TH>
                <TD class="campoformulario" ><INPUT type="text" id="<?=vopessoa::$nmAtrEmailSEI?>" name="<?=vopessoa::$nmAtrEmailSEI?>"  value="<?php echo($filtro->emailSEI);?>"  class="camponaoobrigatorio" size="40" ></TD>
            </TR>                                   
            <TR>
                <TH class="campoformulario" nowrap>Órgão.Gestor:</TH>
                <TD class="campoformulario" colspan="3">
                    Código: <INPUT type="text" id="<?=vogestor::$nmAtrCd?>" name="<?=vogestor::$nmAtrCd?>"  value="<?php if($filtro->cdGestor != null) 
                    	echo complementarCharAEsquerda($filtro->cdGestor, "0", TAMANHO_CODIGOS);?>"  onKeyUp='validarCampoNumericoPositivo(this);' class="camponaoobrigatorio" size="7" >
                    Descrição: <INPUT type="text" id="<?=vogestor::$nmAtrDescricao?>" name="<?=vogestor::$nmAtrDescricao?>"  value="<?php echo($filtro->dsGestor);?>"  class="camponaoobrigatorio" size="40" >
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
                  <?php 
                  if($isHistorico){
                  	?>
                  	<TH class="headertabeladados" width="1%">Sq.Hist</TH>
                  <?php 
                  }
                  ?>                  
                    <TH class="headertabeladados" width="1%">Código</TH>
                    <TH class="headertabeladados" width="20%">Nome</TH>
                    <TH class="headertabeladados">Doc.</TH>
                    <TH class="headertabeladados">Vínculo</TH>
                    <TH class="headertabeladados">Gestor</TH>
                    <TH class="headertabeladados">Fiscal</TH>
                    <TH class="headertabeladados" width="30%">Endereço</TH>
                    <TH class="headertabeladados" width="35%">Email</TH>
                    <TH class="headertabeladados" width="15%">Telefone</TH>
                </TR>
                <?php								
                if (is_array($colecao))
                        $tamanho = sizeof($colecao);
                else 
                        $tamanho = 0;
                
				$colspan=8;
				if($isHistorico){
					$colspan++;
				}
                        
                $domVinculo = new dominioVinculoPessoa();
                for ($i=0;$i<$tamanho;$i++) {
                	$registro = $colecao[$i];
                        $voAtual = new vopessoa();
                        $voAtual->getDadosBanco($registro);
                                                                
                        $vinculo = $colecao[$i][vopessoavinculo::$nmAtrCd];
                        $vinculo = $domVinculo->getDescricao($vinculo);
                                               
                        $docFormatado = documentoPessoa::getNumeroDocFormatado($voAtual->doc);
                        
                ?>
                <TR class="dados" <?=getJSLinhaSelecionarRegistro($voAtual)?>>                
                    <TD class="tabeladados">
                    <?=getHTMLRadioButtonConsulta("rdb_consulta", "rdb_consulta", $voAtual);?>					
                    </TD>
                  <?php                  
                  if($isHistorico){                  	
                  	?>
                  	<TD class="tabeladados"><?php echo complementarCharAEsquerda($colecao[$i][$voAtual::$nmAtrSqHist], "0", TAMANHO_CODIGOS);?></TD>
                  <?php 
                  }
                  ?>                    
                    <TD class="tabeladados"><?php echo complementarCharAEsquerda($colecao[$i][vopessoa::$nmAtrCd], "0", TAMANHO_CODIGOS);?></TD>
                    <TD class="tabeladados"><?php echo $colecao[$i][vopessoa::$nmAtrNome];?></TD>
                    <TD class="tabeladados" nowrap><?php echo $docFormatado;?></TD>
                    <TD class="tabeladados"><?php echo $vinculo;?></TD>
                    <TD class="tabeladados"><?php echo dominioSimNao::getDescricao($registro[filtroManterPessoa::$IN_GESTOR]);?></TD>
                    <TD class="tabeladados"><?php echo dominioSimNao::getDescricao($registro[filtroManterPessoa::$IN_FISCAL]);?></TD>
                    <TD class="tabeladados"><?php echo $voAtual->endereco;?></TD>
                    <TD class="tabeladados"><?php echo $colecao[$i][vopessoa::$nmAtrEmail];?></TD>
                    <TD class="tabeladados"><?php echo $colecao[$i][vopessoa::$nmAtrTel]?></TD>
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
	                   	    if($filtro->isHistorico()){
	                   	    	echo getBotaoValidacaoAcesso("bttReativar", "Reativar", null, false, false, true, false, "onClick='javascript:reativar();' accesskey='r'");
	                   	    }
	                   	    ?>
	                   	    </TD>
	                   	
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
<?php 
}catch(Exception $ex){
	tratarExcecaoHTML($ex, $vo);
}
?>