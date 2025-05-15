<?php
include_once("config_lib.php");
include_once(caminho_util."bibliotecaHTML.php");
include_once(caminho_util."bibliotecaSEI.php");
include_once(caminho_util."bibliotecaPNCP.php");
include_once(caminho_util."constantes.class.php");

try{	
	//inicia os parametros
	inicio();

	$titulo = "MENU de Funções";
	setCabecalho($titulo);
	
	include_once(caminho_util. "dominioTabelas.php");
	
	//$objWS = getObjetoComunicacaoSEI();	

	$SEI = "1500000387.000421/2024-23";
	
	$vo = new vocontrato();
	$vo->anoContrato = 2022;
	$vo->cdContrato = 16;
	$vo->tipo = 'C';
	$vo->cdEspecie = "TA";
	$vo->sqEspecie = 2;
	
	
	/*$vodoc = new voDocumento();
	$vodoc->ano = 2024;
	$vodoc->cdSetor = 2;
	$vodoc->tp = "CT";
	$vodoc->sq = 33;
	
	echo "este doc " . $vodoc->getNmArquivoUploadSEI($vo, "NOME DA EMPRESA");*/
	//echo "concluiu? " . concluirProcessoSEI($objWS, $SEI);
	
	//4 - inclui documento gerado em processo existente	
	//incluirDocumento($objWS, $SEI, "teste");
	
	//varDumpAdmin(executarComandoManual($objWS, "listarSeries"));	
	//varDumpAdmin(executarComandoManual($objWS, "listarTiposConferencia"));
	//varDumpAdmin(executarComandoManual($objWS, "listarUnidades"));
	//varDumpAdmin(executarComandoManual($objWS, "listarTiposProcedimento"));
	
	//$ret = executarComandoManual($objWS, "listarUsuarios");
	
	/*$ret = $objWS->listarUsuarios(
			constantes::$ID_SISTEMA_SEI_ECONTI
			, constantes::$ID_SERVICO_SEI
			, dominioTabelas::getColecaoUnidades()[dominioTabelas::$CD_UNID_GEAC_APOST]
			);
	
	varDumpAdmin($ret);*/
	
	/*echooAdmin ("total " . voContratoQTDCentralIT::getSaldoPorFonteRecurso(null, null, false));
	echooAdmin ("PROFISCO " . voContratoQTDCentralIT::getSaldoPorFonteRecurso(dominioCaracteristicasContratoConsumo::$CD_SALDO_PROFISCO, null, false));
	echooAdmin ("PROFISCO MEIO " . voContratoQTDCentralIT::getSaldoPorFonteRecurso(dominioCaracteristicasContratoConsumo::$CD_SALDO_PROFISCO, dominioAreaSEFAZ::$IN_AREA_MEIO, false));
	echooAdmin ("PROFISCO FIM " . voContratoQTDCentralIT::getSaldoPorFonteRecurso(dominioCaracteristicasContratoConsumo::$CD_SALDO_PROFISCO, dominioAreaSEFAZ::$IN_AREA_FIM, false));
	

	echooAdmin ("<BR>TESOURO " . voContratoQTDCentralIT::getSaldoPorFonteRecurso(dominioCaracteristicasContratoConsumo::$CD_SALDO_TESOURO, null, false));
	echooAdmin ("TESOURO MEIO " . voContratoQTDCentralIT::getSaldoPorFonteRecurso(dominioCaracteristicasContratoConsumo::$CD_SALDO_TESOURO, dominioAreaSEFAZ::$IN_AREA_MEIO, false));
	echooAdmin ("TESOURO FIM " . voContratoQTDCentralIT::getSaldoPorFonteRecurso(dominioCaracteristicasContratoConsumo::$CD_SALDO_TESOURO, dominioAreaSEFAZ::$IN_AREA_FIM, false));*/
	
	//echooAdmin(getSQLDataContratoEventoTermoNaoNumerado());
	
		
	/*Entrada
	SiglaSistema Valor informado no cadastro do sistema realizado no SEI
	IdentificacaoServico Valor informado no cadastro do serviço realizado no SEI
	IdUnidade Valor informado no cadastro do serviço realizado no SEI
	IdUsuario Opcional. Filtra determinado usuário.*/	
	
	//echo getTokenAcesso();	
	//testeRequisicaoPNPC();

	$vocontrato = new vocontrato();
	$vocontrato->anoContrato = 2023;
	$vocontrato->cdContrato = 7;
	$vocontrato->tipo = 'U';
	
	//varDumpAdmin(getTokenAcesso());
	
	//$vodemanda = getVODemandaProrrogPorContrato($vocontrato, true);
	
		
	?>

<!DOCTYPE html>
<html>
<head>
<title>Confirmação Personalizada</title>
<style>
  #dialogo {
    position: fixed;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    background-color: white;
    padding: 20px;
    border: 1px solid black;
    box-shadow: 2px 2px 5px rgba(0, 0, 0, 0.3);
    display: none;
  }
</style>
</head>
<body>

<button onclick="mostrarDialogo()">Mostrar Confirmação</button>

<div id="dialogo">
  <p>Você tem certeza?</p>
  <button id="botaoSim">Sim, continuar</button>
  <button id="botaoNao">Não, cancelar</button>
</div>

<script>
  const dialogo = document.getElementById("dialogo");
  const botaoSim = document.getElementById("botaoSim");
  const botaoNao = document.getElementById("botaoNao");

  function mostrarDialogo() {
    dialogo.style.display = "block";

    botaoSim.onclick = function() {
      alert("Sim clicado!");
      dialogo.style.display = "none";
    };

    botaoNao.onclick = function() {
      alert("Não clicado!");
      dialogo.style.display = "none";
    };
  }
</script>

</body>
</html>

<HTML>
<HEAD>

<link rel="stylesheet" href="estilo.css"/>
<script type="text/javascript" src="jquery-1.4.2.js"></script>

<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>tooltip.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_principal.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_treemenu.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_select.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_text.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_oficio.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_datahora.js"></SCRIPT>

<SCRIPT language="javascript">

function inicio(){
	getDiasBissextoAMAisIntervaloDatas();
}

function getDiasBissextoAMAisIntervaloDatas(){
	var datainicio = "28/02/2023";
	var datafim = "01/03/2028";
	
	var anoinicio = getAnoData(datainicio);
	var anofim = getAnoData(datafim);

	var dif = anofim - anoinicio;
	var qtdAnosBissextos = parseInt(dif/4);

	//se as datas inicio ou fim forem dia 29/02, nao devem contar como bissexto, posto que ja serao contabilizadas na qtd de dias entre as datas

	//presume que os anos inicio e fim sao bissextos pra depois remover caso contrario, dai a soma de +1
	qtdAnosBissextos = qtdAnosBissextos + 1;
	var retorno = qtdAnosBissextos;

	if(!isAnoBissexto(anoinicio) || (isAnoBissexto(anoinicio) && isDataMaior("28/02/"+anoinicio, datainicio, true))){
		alert("removeu ano inicio");
		retorno--;
	}
	if(!isAnoBissexto(anofim) || (isAnoBissexto(anofim) && !isDataMaior("29/02/"+anofim, datafim, true))){
		alert("removeu ano fim");
		retorno--;
	}

	if(retorno < 0){
		retorno = 0;
	}
		
	alert(retorno);
	return retorno;
}

async function executarAcaoComConfirmacao() {
	  const resultado = await meuConfirmPersonalizado("Você tem certeza que deseja continuar?");

	  if (resultado) {
	    alert("Usuário confirmou!");
	    // Aqui você executa a ação se o usuário confirmar
	  } else {
	    alert("Usuário cancelou!");
	    // Aqui você lida com o cancelamento
	  }

	  alert("Esta linha só será executada após o popup ser fechado.");
	}

	// Chamada da função de exemplo
executarAcaoComConfirmacao();

alert("Esta linha será executada imediatamente, antes do popup ser fechado.");

</SCRIPT>
</HEAD>


<BODY CLASS="paginadados" onload=''>
	<FORM name="frm_principal" method="post">
		<INPUT type="hidden" id="id_contexto_sessao" name="id_contexto_sessao" value=""> 
		<INPUT type="hidden" id="evento" name="evento" value=""> 
			<TABLE id="table_conteiner" class="conteiner" cellpadding="0" cellspacing="0">
    			<TBODY>
        			<?php 
        			echo cabecalho;	
        			?>
        			<TR>
            			<TD class="conteinerconteudodados">
            			 <DIV id="div_conteudodados" class="conteudodados">
							<TABLE id="table_conteudodados" class="conteudodados" cellpadding="0" cellspacing="0">
	            <?php	           
	            echo getInputText("asd", "asd", "daniel", null, 20, null, "onBlur=copiarTextoParaAreaTransferencia('asdasassdsasddsa','teste');");
	            $conteudo = getInputText("teste", "teste", "daniel");
	            //echo getInputHidden("teste", "teste", "daniel");
	            $array = array('qq', $conteudo, null, true);
	            /*$nmDiv = $pArray[0];
	            $conteudoDiv = $pArray[1];
	            $titulo = $pArray[2];
	            $visivel = $pArray[3];
	            $class = $pArray[4];
	            $corTexto = $pArray[5];
	            $semTagDIVFinal = $pArray[6];*/
	             
	            echo getDivHtmlExpansivelArray($array);
	            
	            //getInputHidden($idText, $nmText, $value=null, $complementoHTML = null) {
	            
	            $vocontratoconsulta = new vocontrato();
	            $vocontratoconsulta->anoContrato = $filtro->anoContrato;
	            $vocontratoconsulta->cdContrato = $filtro->cdContrato;
	            $vocontratoconsulta->tipo = $filtro->tipoContrato;
	            	            	           	             
	            $arrayComplementoHTML = array (
	            		" ",
	            		" ",
	            		" ",
	            		" multiple ",
	            		" ",
	            );
	            
	            $pNmCampoCdContrato = vocontrato::$nmAtrCdContrato;
	            $pNmCampoAnoContrato = vocontrato::$nmAtrAnoContrato;
	            $pNmCampoTipoContrato = vocontrato::$nmAtrTipoContrato;
	            
	            $arrayNmCamposFormularioContrato[0] = $pNmCampoCdContrato;
	            $arrayNmCamposFormularioContrato[1] = $pNmCampoAnoContrato;
	            $arrayNmCamposFormularioContrato[2] = $pNmCampoTipoContrato;
	            
	            $pArray = array($vocontratoconsulta,
	            		constantes::$CD_CLASS_CAMPO_NAO_OBRIGATORIO,
	            		NULL,
	            		NULL,
	            		false,
	            		FALSE,
	            		FALSE,
	            		FALSE,
	            		$arrayComplementoHTML,
	            		$arrayNmCamposFormularioContrato,	            		
	            		true
	            );
	             
	            getContratoHTMLArray($pArray);	            	 
	            
	            $idCdORgaoInterveniente = voContratoInfo::$nmAtrCdOrgaoInterveniente;	            
	            $arrayParamOrgao[] = $idCdORgaoInterveniente;
	            $arrayParamOrgao[] = $idCdORgaoInterveniente;
	            $arrayParamOrgao[] = $filtro->cdOrgaoInterveniente;
	            $arrayParamOrgao[5] = true;
	            echo " Interveniente: ".getComponenteHTMLOrgao($arrayParamOrgao) . "&nbsp";	            
	            ?>

                    				                				
            				</TABLE>
            				<?=$tam?>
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
	echo $ex->getTrace() . "<br>";
	echo $ex->getMessage();
	//tratarExcecaoHTML($ex, null, "funcoes/mensagemErro.php");
}
?>
