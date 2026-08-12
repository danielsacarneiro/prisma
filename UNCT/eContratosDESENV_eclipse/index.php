<?php
include_once("config_lib.php");
include_once(caminho_util."bibliotecaHTML.php");
include_once(caminho_util."constantes.class.php");

try{
    //inicia os parametros
    inicio();
    
    class dominioIcones extends dominio {
        static $ID_ICONE = "ID_ICONE";
        
        static $tabela = "fa-table-columns";
        static $pasta = "fa-folder-open";
        static $prancheta = "fa-clipboard-list";
        static $carta = "fa-envelope";
        static $usuarios = "fa-users";
        static $engrenagem = "fa-gear";
        static $camadas = "fa-layer-group";
        static $calendario = "fa-calendar-days";
        static $caixas = "fa-boxes-stacked";
        static $cubuca = "fa-concierge-bell";
        static $caneta_papel = "fa-pen-to-square";
        static $arquivo = "fa-file-lines";
        static $contrato = "fa-file-contract";
        static $check = "fa-clipboard-check";
        
        static $assinatura = "fa-file-signature";
        static $maos = "fa-handshake";
        static $balao = "fa-comment-dots";
        static $atendimento = "fa-headset";
        static $olho = "fa-eye";
        static $martelo = "fa-gavel";
        static $administrador = "fa-user-shield";
        
        static function getColecao() {
            $colecaoIcones[static::$tabela] = "fa-table-columns";
            $colecaoIcones[static::$pasta] = "fa-folder-open";
            $colecaoIcones[static::$prancheta] = "fa-clipboard-list";
            $colecaoIcones[static::$carta] = "fa-envelope";
            $colecaoIcones[static::$usuarios] = "fa-users";
            $colecaoIcones[static::$engrenagem] = "fa-gear";
            $colecaoIcones[static::$camadas] = "fa-layer-group";
            $colecaoIcones[static::$calendario] = "fa-calendar-days";
            $colecaoIcones[static::$caixas] = "fa-boxes-stacked";
            $colecaoIcones[static::$cubuca] = "fa-concierge-bell";
            $colecaoIcones[static::$caneta_papel] = "fa-pen-to-square";
            $colecaoIcones[static::$arquivo] = "fa-file-lines";
            $colecaoIcones[static::$contrato] = "fa-file-contract";
            $colecaoIcones[static::$check] = "fa-clipboard-check";
            
            $colecaoIcones[static::$assinatura] = "fa-file-signature";
            $colecaoIcones[static::$maos] = "fa-handshake";
            $colecaoIcones[static::$balao] = "fa-comment-dots";
            $colecaoIcones[static::$atendimento] = "fa-headset";
            $colecaoIcones[static::$olho] = "fa-eye";
            $colecaoIcones[static::$martelo] = "fa-gavel";
            $colecaoIcones[static::$administrador] = "fa-user-shield";
            
            return $colecaoIcones;
        }
    }
    
    class dominioFuncao extends dominio {
        static $CD_DOCUMENTO = 1;
        static $CD_ORGAO = 2;
        static $CD_PESSOA = 3;
        static $CD_REGISTRO = 4;
        static $CD_MENSAGERIA = 5;
        static $CD_USUARIOS = 6;
        
        static $CD_CONTRATO = 8;
        static $CD_CONTRATO_GERAL = 9;
        static $CD_CONTRATO_CONSOLIDADO = 10;
        static $CD_CONTRATO_EVENTO = 11;
        static $CD_CONTRATO_EVENTO_ITENS = 12;
        static $CD_CONTRATO_SISTEMA_EXTERNO = 13;
        static $CD_CONTRATO_CONSUMO = 14;
        
        static $CD_DEMANDA = 15;
        static $CD_PAAP = 16;
        static $CD_PENALIDADE = 17;
        static $CD_PL = 18;
        static $CD_ARP = 19;
        static $CD_ARP_ITENS = 20;
        
        static $CD_COMPRAS = 21;
        static $CD_PAINEL = 22;
        
        static $CD_EMAIL = 23;
        
        static $CD_SULOG_PATRIMONIO = 24;
        static $DS_SULOG_PATRIMONIO = "Patrimônio";
        
        // DESCRICOES
        static $DS_DOCUMENTO = "Documentos";
        static $DS_ORGAO = "Órgâos";
        static $DS_PESSOA = "Pessoas";
        static $DS_REGISTRO = "Registros";
        static $DS_MENSAGERIA = "Mensageria";
        static $DS_USUARIOS = "Usuários";
        
        static $DS_CONTRATO = "Contratos";
        static $DS_CONTRATO_GERAL = "Geral";
        static $DS_CONTRATO_CONSOLIDADO = "Consolidação";
        static $DS_CONTRATO_EVENTO = "Eventos";
        static $DS_CONTRATO_EVENTO_ITENS = "Itens";
        static $DS_CONTRATO_SISTEMA_EXTERNO = "S.Externos";
        static $DS_CONTRATO_CONSUMO = "Consumo";
        
        static $DS_DEMANDA = "Demandas";
        static $DS_PAAP = "PAAP";
        static $DS_PENALIDADE = "Penalidades";
        static $DS_PL = "Proc.Licitatório";
        static $DS_ARP = "ARP";
        static $DS_ARP_ITENS = "ARP.Itens";
        
        static $DS_COMPRAS = "Compras";
        static $DS_PAINEL = "Painel";
        
        static $DS_EMAIL = "Alertas-E-mail";
        
        static function getColecao() {
            return array(
                    voDocumento::getNomeClasse()=> static::$DS_DOCUMENTO ,
                    voorgao::getNomeClasse()=> static::$DS_ORGAO ,
                    vopessoa::getNomeClasse() => static::$DS_PESSOA ,
                    voRegistroLivro::getNomeClasse()=> static::$DS_REGISTRO ,
                    voMensageria::getNomeClasse()=> static::$DS_MENSAGERIA ,
                    
                    vocontrato::getNomeClasse() => static::$DS_CONTRATO ,
                    voContratoInfo::getNomeClasse()=> static::$DS_CONTRATO_GERAL ,
                    static::$CD_CONTRATO_CONSOLIDADO=> static::$DS_CONTRATO_CONSOLIDADO ,
                    voContratoEvento::getNomeClasse()=> static::$DS_CONTRATO_EVENTO ,
                    voContratoEventoItem::getNomeClasse() => static::$DS_CONTRATO_EVENTO_ITENS ,
                    voContratoLicon::getNomeClasse() => static::$DS_CONTRATO_SISTEMA_EXTERNO ,
                    voContratoConsumoItem::getNomeClasse() => static::$DS_CONTRATO_CONSUMO ,
                    
                    voDemanda::getNomeClasse()=> static::$DS_DEMANDA ,
                    voPA::getNomeClasse()=> static::$DS_PAAP ,
                    voPenalidadePA::getNomeClasse() => static::$DS_PENALIDADE ,
                    voARP::getNomeClasse() => static::$DS_ARP ,
                    voARPItem::getNomeClasse() => static::$DS_ARP_ITENS ,
                    voProcLicitatorio::getNomeClasse() => static::$DS_PL ,
                    voSolicCompra::getNomeClasse() => static::$DS_COMPRAS ,
                    
                    voUsuarioInfo::getNomeClasse()=> static::$DS_USUARIOS ,
                    voFilaDistribuicao::getNomeClasse()=> "Fila",
                    voPesquisaUsuario::getNomeClasse()=> "Pesq.Satisfação",
                    voContratoEmpenho::getNomeClasse()=> "Empenhos",
                    voDemandaTramitacao::getNomeClasse()=> "Tramitações",
                    voMensageriaRegistro::getNomeClasse()=> "Msg.Registros",
                    static::$CD_PAINEL=> static::$DS_PAINEL ,
                    static::$CD_EMAIL=> static::$DS_EMAIL ,
                    static::$CD_SULOG_PATRIMONIO => static::$DS_SULOG_PATRIMONIO,
            );
        }
        
        /**
         * CONFIGURACAO MENU
         * @return string[][]|NULL[][][]|string[][][]
         */
        static function getColecaoBotoes() {
            $link = "http://sf013800/SULOG/patrimonio/login.php";
            $link = getLinkJanelaAuxiliar($link, true, static::getDescricao(static::$CD_SULOG_PATRIMONIO));            
            $colecaoSulog[static::$CD_SULOG_PATRIMONIO] = array(dominioIcones::$ID_ICONE => dominioIcones::$pasta, dominioMenu::$LINK => $link) ;
            
            $colecaoTabelas[voDocumento::getNomeClasse()] = array(dominioIcones::$ID_ICONE => dominioIcones::$pasta) ;
            $colecaoTabelas[voorgao::getNomeClasse()] = array(dominioIcones::$ID_ICONE => dominioIcones::$tabela) ;
            $colecaoTabelas[vopessoa::getNomeClasse()] = array(dominioIcones::$ID_ICONE => dominioIcones::$usuarios) ;
            $colecaoTabelas[voRegistroLivro::getNomeClasse()] = array(dominioIcones::$ID_ICONE => dominioIcones::$prancheta) ;
            $colecaoTabelas[voMensageria::getNomeClasse()] = array(dominioIcones::$ID_ICONE => dominioIcones::$carta) ;
            
            $colecaoContratos[vocontrato::getNomeClasse()] = array(dominioIcones::$ID_ICONE => dominioIcones::$maos) ;
            $colecaoContratos[voContratoInfo::getNomeClasse()] = array(dominioIcones::$ID_ICONE => dominioIcones::$tabela) ;
            $colecaoContratos[static::$CD_CONTRATO_CONSOLIDADO] = array(dominioIcones::$ID_ICONE => dominioIcones::$camadas, dominioMenu::$LINK => caminho_funcoesHTML . "contrato_consolidacao") ;
             
            $colecaoContratos[voContratoEvento::getNomeClasse()] = array(dominioIcones::$ID_ICONE => dominioIcones::$calendario) ;
            $colecaoContratos[voContratoEventoItem::getNomeClasse()] = array(dominioIcones::$ID_ICONE => dominioIcones::$caixas) ;
            $colecaoContratos[voContratoLicon::getNomeClasse() ] = array(dominioIcones::$ID_ICONE => dominioIcones::$balao) ;
            $colecaoContratos[voContratoConsumoItem::getNomeClasse()] = array(dominioIcones::$ID_ICONE => dominioIcones::$check) ;
            
            $colecaoDemandas[voDemanda::getNomeClasse()] = array(dominioIcones::$ID_ICONE => dominioIcones::$engrenagem) ;
            $colecaoDemandas[voPA::getNomeClasse()] = array(dominioIcones::$ID_ICONE => dominioIcones::$olho) ;
            $colecaoDemandas[voPenalidadePA::getNomeClasse()] = array(dominioIcones::$ID_ICONE => dominioIcones::$caneta_papel) ;
            $colecaoDemandas[voProcLicitatorio::getNomeClasse()] = array(dominioIcones::$ID_ICONE => dominioIcones::$martelo) ;
            $colecaoDemandas[voARP::getNomeClasse()] = array(dominioIcones::$ID_ICONE => dominioIcones::$check) ;
            $colecaoDemandas[voARPItem::getNomeClasse()] = array(dominioIcones::$ID_ICONE => dominioIcones::$caixas) ;
            $colecaoDemandas[voSolicCompra::getNomeClasse()] = array(dominioIcones::$ID_ICONE => dominioIcones::$check) ;
            
            if(isUsuarioAvancado()){
                $colecaoGeral[voUsuarioInfo::getNomeClasse()] = array(dominioIcones::$ID_ICONE => dominioIcones::$usuarios) ;
            }
            
            $link = "agendamento.php?".constantes::$ID_REQ_IN_ENVIAR_EMAIL ."=N";
            $link = getLinkJanelaAuxiliar($link, true, static::getDescricao(static::$CD_PAINEL));
            $colecaoGeral[static::$CD_PAINEL] = array(dominioIcones::$ID_ICONE => dominioIcones::$calendario, dominioMenu::$LINK => $link) ;
            
            if(isUsuarioExcelentissimo()){
                $link = "agendamento.php?".constantes::$ID_REQ_IN_ENVIAR_EMAIL ."=S";
                $link = getLinkJanelaAuxiliar($link, true, static::getDescricao(static::$CD_EMAIL));
                $colecaoGeral[static::$CD_EMAIL] = array(dominioIcones::$ID_ICONE => dominioIcones::$carta, dominioMenu::$LINK => $link) ;
            }
            
            return array(
                    dominioMenu::$CD_SESSAO_TABELAS => $colecaoTabelas,
                    dominioMenu::$CD_SESSAO_CONTRATOS => $colecaoContratos,
                    dominioMenu::$CD_SESSAO_DEMANDAS  => $colecaoDemandas,
                    dominioMenu::$CD_SESSAO_GERAL => $colecaoGeral,
                    dominioMenu::$CD_SESSAO_SULOG => $colecaoSulog,
            );
        }
    }
    
    class dominioMenu extends dominio {
        static $ID_ICONE = "ID_ICONE";
        static $ID_SESSAO = "SESSAO";
        static $ID_BOTAO = "BOTAO";
        static $LINK = "LINK";
        
        static $CD_SESSAO_TABELAS = 1;
        static $DS_SESSAO_TABELAS = "Tabelas";
        
        static $CD_SESSAO_CONTRATOS = 2;
        static $DS_SESSAO_CONTRATOS = "Contratos";
        
        static $CD_SESSAO_DEMANDAS = 3;
        static $DS_SESSAO_DEMANDAS = "Demandas";
        
        static $CD_SESSAO_GERAL = 5;
        static $DS_SESSAO_GERAL = "Administração";
        
        static $CD_SESSAO_SULOG = 6;
        static $DS_SESSAO_SULOG = "SULOG";
        
        static function getColecao() {
            return array(
                    static::$CD_SESSAO_TABELAS => static::$DS_SESSAO_TABELAS,
                    static::$CD_SESSAO_CONTRATOS => static::$DS_SESSAO_CONTRATOS,
                    static::$CD_SESSAO_DEMANDAS => static::$DS_SESSAO_DEMANDAS,
                    static::$CD_SESSAO_GERAL => static::$DS_SESSAO_GERAL,
                    static::$CD_SESSAO_SULOG => static::$DS_SESSAO_SULOG,
            );
        }
        
        static function getColecaoBotoesTopo() {
            return array(
                    static::$CD_SESSAO_TABELAS => array(dominioIcones::$ID_ICONE => dominioIcones::$tabela),
                    static::$CD_SESSAO_CONTRATOS => array(dominioIcones::$ID_ICONE => dominioIcones::$maos),
                    static::$CD_SESSAO_DEMANDAS  => array(dominioIcones::$ID_ICONE => dominioIcones::$engrenagem),
                    static::$CD_SESSAO_GERAL => array(dominioIcones::$ID_ICONE => dominioIcones::$administrador),
                    static::$CD_SESSAO_SULOG => array(dominioIcones::$ID_ICONE => dominioIcones::$pasta),
            );
        }
        
        static function getIdMenuLateral($cddessao){
            return static::$ID_SESSAO . "*" . $cddessao;
        }
        
        static function getIdBotaoCima($cddessao){
            return static::$ID_BOTAO . "*" . $cddessao;
        }
        
    }
    
    $titulo = "MENU de Funções";
    ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>  
<?php 
$pastaCSS = caminho_css;
$pastaCSS = subirNivelPasta ( $pastaCSS, $qtdNiveisAcimaEmSeEncontraPagina );

	$htmlcss .= "\n<LINK href='" . $pastaCSS . "econti3_all.css' rel='stylesheet' type='text/css'>\n";
	$htmlcss .= "\n<LINK href='" . $pastaCSS . "econti3_bootstrap.css' rel='stylesheet' type='text/css'>\n";
	$htmlcss .= "\n<LINK href='" . $pastaCSS . "econti3_bundle.css' rel='stylesheet' type='text/css'>\n";	
	//echo $htmlcss;
?>
  <!-- Bootstrap 5 CSS 
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">  
  <!-- Font Awesome Free  -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">    
    <!-- Bootstrap 5 JS 
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  -->
  
  <style>
    /* Barra superior com branding */
    .top-bar {
      background-color: #003366;
      color: #fff;
      padding: 0.75rem 1rem;
    }
    .top-bar .logo-text {
      font-size: 1.3rem;
      font-weight: bold;
    }
    .top-bar .subtitle-text {
      font-size: 0.9rem;
    }

    /* Barra de botÃµes principais */
    .main-menu {
      background-color: #f8f9fa;
      padding: 0.5rem 1rem;
      border-bottom: 1px solid #dee2e6;
    }
    .main-menu .btn-menu {
      min-width: 120px;
      margin: 0.5rem;
      font-size: 0.9rem;
      font-weight: 600;
    }

    /* Ãrea principal */
    .content-area {
      padding: 1rem;
    }
    .content-area .section-title {
      font-size: 1.2rem;
      font-weight: bold;
      margin-bottom: 1rem;
      color: #333;
    }

    /* BotÃµes grandes com Ã­cones destacados */
    .big-button,.med-button {
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      width: 100%;
      height: 150px; /* altura fixa para manter uniformidade */
      margin-bottom: 1rem;
      padding: 1rem;
      background-color: #fff;
      border: 1px solid #dee2e6;
      border-radius: 0.5rem;
      text-decoration: none;
      color: #333;
      transition: background-color 0.3s, transform 0.3s;
    }
    .big-button:hover {
      background-color: #e2e6ea;
      transform: scale(1.02);
    }
    .big-button i {
      font-size: 3rem; /* Ã­cone grande */
      margin-bottom: 0.5rem;
      color: #003366;
    }
    .big-button span {
      font-size: 1rem;
      font-weight: 500;
    }
    
    /* botao medio */
      .med-button {
      width: 50%;
    }
    

    /* Menu lateral */
    .side-menu {
      background-color: #f8f9fa;
      border: 1px solid #dee2e6;
      border-radius: 0.25rem;
      padding: 1rem;
    }
    .side-menu .menu-title {
      font-size: 1rem;
      font-weight: bold;
      margin-bottom: 1rem;
    }
    .side-menu .list-group-item {
      border: none;
      border-radius: 0.25rem;
      margin-bottom: 0.5rem;
      transition: background-color 0.3s;
      cursor: pointer;
    }
    .side-menu .list-group-item:hover {
      background-color: #e2e6ea;
    }
    
    /* RodapÃ© */
    .footer {
      background-color: #003366;
      color: #fff;
      padding: 0.75rem;
      text-align: center;
      margin-top: 1rem;
    }
    
 .botaomenuselecionado{ 
	  background-color: #003366 !important;    				
	}

 .btn.btn-primary.btn-menu:active {
	  background-color: #003366;    				
	}
  </style>
</head>
<?php 
echo setTituloPagina($titulo);
ECHO setCabecalho($titulo);
?>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_principal.js"></SCRIPT>
<body>
<?php

function getListaMenuLateral($titulo, $arrayBotoes, $colecaoIcones){
	$html = "<div class='menu-title'>$titulo</div>
	<ul class='list-group'>";
	
	//varDumpAdmin($arrayBotoes);
	foreach ($arrayBotoes as $cd => $array){
		$descricao = dominioFuncao::getDescricao($cd);
		//varDumpAdmin($descricao);
		$icone = $array[dominioIcones::$ID_ICONE];
		$link = getLinkBotao($cd, $array);
		//varDumpAdmin($link);
		$html .= getBotaoLateral(array($descricao, $link, $icone, $colecaoIcones)); 
	}	

	$html .= "</ul>
	</div>
	";	
	return $html;
}

/**
 * 
 * @param array $array
 * @return string
 */
function getCamadaLateral($array){
	$conteudo = $array[0];
	$id = $array[1];
	if(isAtributoValido($id)){
		$id = "id='$id'";
	}
	
	$html = "\n<!-- LATERAL TOTAL -->
			<div $id class='col-lg-3 col-md-4 col-sm-12'>";
	$html .= $conteudo;
	$html .= "\n<!-- FIM LATERAL TOTAL -->";	
	return $html;	
}

/**
 * 
 * @return string
 */
function getMenuLateral($array){
	$titulo=$array[0];
	$id=$array[1];
	$name=$array[2];
	$arrayBotoes=$array[3];
	$colecaoIcones=$array[4];

	//varDumpAdmin($arrayBotoes);
	
	if(isAtributoValido($id)){
		$id = "id='$id'";
	}
	if(isAtributoValido($name)){
		$name = "name='$name'";
	}	
	
	$html = "\n<!-- Menu lateral complementar --> 
	<div $id $name class='side-menu'>";
	$html .= getListaMenuLateral($titulo, $arrayBotoes, $colecaoIcones);
	$html .= "</div>";
	$html .= "\n<!-- FIM Menu lateral complementar -->";
	
	return $html;
}

function getBotaoCima($array){
	$cdsessao=$array[0];
	$icone=$array[1];
	$class=$array[2];
	$name=$array[3];
	$id=$array[4];
		
	if(isAtributoValido($name)){
		$tagtemp .= " name=$name ";
	}
	if(isAtributoValido($id)){
		$tagtemp .= " id=$id ";
	}	
	
	if(!isAtributoValido($class)){
		$class="btn btn-primary btn-menu botaomenuselecionado";
	}
	$titulo = dominioMenu::getDescricao($cdsessao);
	//$icone = dominioMenu::getColecaoBotoesTopo()[$cdsessao][dominioIcones::$ID_ICONE];
	$html =
	"<button $tagtemp class='$class' onClick=\"selecionaSecao('$cdsessao');\"><i class='fa-solid $icone'></i> $titulo</button>
	" ;
	return $html;
}

/**
 * 
 * @param array $array
 * @return string
 */
function getBotaoLateral($array){
	$titulo=$array[0];
	$link=$array[1];
	$icone=$array[2];
	$colecaoIcones=$array[3];
	$class = $array[4];	
	
	if(!isAtributoValido($class)){
		$class = 'list-group-item';
	}
	
	$classlink = $class; 
			
	$imgIcone = $colecaoIcones[$icone];
	$iscamposeparador = $titulo == constantes::$CD_CAMPO_SEPARADOR;
	$conteudobotao = "
	<li class='$classlink'>
	<i class='fa-solid $imgIcone me-2'></i> $titulo
	</li>
	";
	
	if($iscamposeparador){
		$conteudobotao = "
		<i $classtemp></i>
		";		
	}
		
	if(!isAtributoValido($link)){
		$link = '#';
	}
	
	$html = "
	<a href='$link' class='$class'>$conteudobotao</a>
	"
	;
	return $html;
}

function getBotaoGrande($array){
	$titulo=$array[0];
	$link=$array[1];
	$icone=$array[2];
	$colecaoIcones=$array[3];
	$class = $array[4];
	$cdsessao = $array[5];
	
	if(!isAtributoValido($class)){
		$class="big-button";
	}
	
	if(!isAtributoValido($link)){
		$link = "#";
	}else{
	    if(isAtributoValido($cdsessao)){
	        //varDumpAdmin($link);
	        $strlinkjs = ");";
	        $islinkjs = existeStr1NaStr2($strlinkjs, $link);
	        if(!$islinkjs){
    	        $nmcookie = constantes::$COOKIE_MENU;	        
    	        $link .= "/index.php?$nmcookie=$cdsessao";
	        }
	        //varDumpAdmin($link);
	    }
	}
				
	$imgIcone = $colecaoIcones[$icone];
	$html =
	"<div class='col-md-4 mb-3'>
          <a href='$link' class='$class' $js>
           <i class='fa-solid $imgIcone'></i>
           <span>$titulo</span>
          </a>
     </div>      		
	" ;
	return $html;
}

function getLinkBotao($cd, $array){
	$vo = getVOPorNomeClasse($cd);
	if($vo != null){
		$link = getURLConsultaVO($vo);
	}else {
		$link = $array[dominioMenu::$LINK];
	}
	return $link;
}

function getLinhaBotao($arrayBotoes, $colecaoIcones, $cdsessao = null){
	$html ="
        <div class='row'>";	
	foreach ($arrayBotoes as $cd => $array){
		$descricao = dominioFuncao::getDescricao($cd);
		$icone = $array[dominioIcones::$ID_ICONE];
		
		$link = getLinkBotao($cd, $array);
		
		$html .= getBotaoGrande(array($descricao,$link, $icone, $colecaoIcones, null, $cdsessao));
	}	
	$html .="</div>";
	return $html;
}

function getSecao($array){
	$cdsessao=$array[0];
	$colecaoIcones=$array[1];
	$colecaoMenuComplementar=$array[2];
	
	$titulo = dominioMenu::getDescricao($cdsessao);	
	$arrayBotoes = dominioFuncao::getColecaoBotoes();
	$arrayBotoes = $arrayBotoes[$cdsessao];
	 
	$html ="<div id=$cdsessao name=$cdsessao class='col-lg-9 col-md-8 col-sm-12 mb-3'>
		<div class='section-title'>".strtoupper($titulo)."</div>";
	$html .= getLinhaBotao($arrayBotoes, $colecaoIcones, $cdsessao);
			
	$html .="</div>";
	
	if($colecaoMenuComplementar != null){
		$conteudo = getMenuLateral(array("Complementar",null, null,$colecaoMenuComplementar, $colecaoIcones));
		$html .= getCamadaLateral(array($conteudo,dominioMenu::getIdMenuLateral($cdsessao)));
	}	
	return $html;
}

?>
  <!-- Barra de botoes principais -->
  <div class="main-menu d-flex flex-wrap align-items-center">    
    <?php
    $colecaoMenuCima = dominioMenu::getColecaoBotoesTopo();
    $colecaoIcones = dominioIcones::getColecao(); 
    
    foreach ($colecaoMenuCima as $cd => $array){
    	$icone = $array[dominioIcones::$ID_ICONE];    	
    	//varDumpAdmin($icone);
    	$arraybotaocima = array($cd, $icone);
    	$arraybotaocima[3] = dominioMenu::$ID_BOTAO;
    	$arraybotaocima[4] = dominioMenu::getIdBotaoCima($cd);
    	echo getBotaoCima($arraybotaocima);
	}
    ?>    
  </div>

  <!-- Ãrea principal -->
  <div class="container-fluid content-area">
    <div class="row">
    <?php
    function getLinkJanelaAuxiliar($link, $comopcaoconfirmar=false, $textoComplemento=null){
        if(isAtributoValido($textoComplemento)){
            $textoComplemento = " $textoComplemento";
            $textoComplemento = strtoupper($textoComplemento);
        }
    	$linktemp = "abrirJanelaAuxiliar(\"$link\",true,false,false);";
    	if($comopcaoconfirmar){
    	    $retorno =  "javascript:var confirmatela=confirm( \"Confirma Operação".$textoComplemento."?\" );if(confirmatela){$linktemp}";
    	}else{
    		$retorno = "javascript:$linktemp";
    	}
    	return $retorno;
    }    
        
    $colecaoMenuLateral["Valores Plano Integridade"] = array(dominioIcones::$ID_ICONE => dominioIcones::$engrenagem
            , dominioMenu::$LINK => getLinkJanelaAuxiliar(caminho_funcoesHTML . "contrato/valores.PlanoIntegridade.php", true, "Integridade")) ;
    
    if(isUsuarioChefia()){
    	$colecaoMenuLateral["CRIAR Publicação"] = array(dominioIcones::$ID_ICONE => dominioIcones::$balao
    	, dominioMenu::$LINK => "javascript:abrirJanelaAuxiliar(\"".caminho_funcoesHTML . "contrato/apublicar.php\",true,false,false);");
	}	    
    $colecaoMenuLateral["Atualizar Publicação"] = array(dominioIcones::$ID_ICONE => dominioIcones::$engrenagem
    		, dominioMenu::$LINK => "javascript:abrirJanelaAuxiliar(\"".caminho_funcoesHTML . "contrato/atualizarPublicacao.php\",true,false,false);");
    
    $colecaoMenuLateral[voContratoEmpenho::getNomeClasse()] = array(dominioIcones::$ID_ICONE => dominioIcones::$assinatura);    
    $colecaoMenuLateral["Contratos a vencer|Ano"] = array(dominioIcones::$ID_ICONE => dominioIcones::$prancheta);
    
    $colecaoMenuLateralDemanda["Receber Demandas"] = array(dominioIcones::$ID_ICONE => dominioIcones::$engrenagem
            , dominioMenu::$LINK => "javascript:abrirJanelaAuxiliar(\"".caminho_funcoesHTML . "demanda/receberDemanda.php\",true,false,false);");    
    $colecaoMenuLateralDemanda["Monitorar SEI/Demandas"] = array(dominioIcones::$ID_ICONE => dominioIcones::$engrenagem
            , dominioMenu::$LINK => "javascript:abrirJanelaAuxiliar(\"".caminho_funcoesHTML . "demanda/monitorarSEI.php\",true,false,false);");
    
    $colecaoMenuLateralDemanda[constantes::$CD_CAMPO_SEPARADOR] = array(dominioIcones::$ID_ICONE => "");
    if(isUsuarioAdmin()){
        $colecaoMenuLateralDemanda[voDemandaTramitacao::getNomeClasse()] = array(dominioIcones::$ID_ICONE => dominioIcones::$engrenagem);
        $colecaoMenuLateralTabelas[voMensageriaRegistro::getNomeClasse()] = array(dominioIcones::$ID_ICONE => dominioIcones::$carta);
        $colecaoMenuLateralDemanda[constantes::$CD_CAMPO_SEPARADOR] = array(dominioIcones::$ID_ICONE => "");
        
        $nmatribFuncao = constantes::$ID_REQ_CD_FUNCAO;
        $CDfUNCAO = voDemanda::$NM_FUNCAO_TRAMITAR_APOST;
        $PARAMETROS = "$nmatribFuncao=$CDfUNCAO";
        $colecaoMenuLateralDemanda["Tramitar Apostilamento"] = array(dominioIcones::$ID_ICONE => dominioIcones::$engrenagem
                , dominioMenu::$LINK => "javascript:abrirJanelaAuxiliar(\"".caminho_funcoesHTML . "demanda/receberDemanda.php?$PARAMETROS\",true,false,false);");
        $colecaoMenuLateralDemanda[constantes::$CD_CAMPO_SEPARADOR] = array(dominioIcones::$ID_ICONE => "");
    }
    
    $colecaoMenuLateralDemanda["Demanda por Usuário"] = array(dominioIcones::$ID_ICONE => dominioIcones::$usuarios
            , dominioMenu::$LINK => "javascript:abrirJanelaAuxiliar(\"".caminho_funcoesHTML."demanda_gestao/detalharDemandaUsuario.php\",true,false,false);");    
    
    $colecaoMenuLateralDemanda["Metas"] = array(dominioIcones::$ID_ICONE => dominioIcones::$maos);
    $colecaoMenuLateralDemanda['Penalidades e-Fisco'] = array(dominioIcones::$ID_ICONE => dominioIcones::$olho
    		, dominioMenu::$LINK => "javascript:abrirJanelaAuxiliar(\"http://efisco.sefaz.pe.gov.br/sfi_fin_gbp/PREmitirFornecedorPenalidade\",true,false,false);");
    $colecaoMenuLateralDemanda['Decreto Penalidade'] = array(dominioIcones::$ID_ICONE => dominioIcones::$martelo
    		, dominioMenu::$LINK => "javascript:abrirJanelaAuxiliar(\"http://legis.alepe.pe.gov.br/texto.aspx?id=15904&tipo=\",true,false,false);");
<<<<<<< HEAD

    $colecaoMenuAdm[voFilaDistribuicao::getNomeClasse()] = array(dominioIcones::$ID_ICONE => dominioIcones::$caixas);        
    
    if(isUsuarioExcelentissimo()){			
			$colecaoMenuAdm[voPesquisaUsuario::getNomeClasse()] = array(dominioIcones::$ID_ICONE => dominioIcones::$caixas);
			
			$link = "teste.php?";
			$link = getLinkJanelaAuxiliar($link, true, "TESTE");
			$colecaoMenuAdm["Página TESTE"] = array(dominioIcones::$ID_ICONE => dominioIcones::$administrador, dominioMenu::$LINK => $link) ;
	}    
	    
	
    $colecaoMenuAdm[constantes::$CD_CAMPO_SEPARADOR] = array(dominioIcones::$ID_ICONE => "");
    $nmfuncaoCertidoes = "Link.Certidoes-CND";    
    $vodocumento = new voDocumento(array(2026, dominioSetor::$CD_SETOR_GEAC,dominioTpDocumento::$CD_TP_DOC_OUTROS, 22));
	
    
	$dbdoc = new dbDocumento();

try{
	$vodocumento = $dbdoc->consultarPorChaveVO($vodocumento);	
	    $colecaoMenuAdm[$nmfuncaoCertidoes] = array(dominioIcones::$ID_ICONE => dominioIcones::$check
            , dominioMenu::$LINK => "javascript:abrirJanelaAuxiliar(\"".$vodocumento->getEnderecoVirtual()."\",true,false,false);") ;    

}catch( Throwable  $ex){
	;
}
           
    
	$nmfuncaoVideoRemessa = "Achar.IdRemessa.Contratacao";
    $colecaoMenuAdm[$nmfuncaoVideoRemessa] = array(dominioIcones::$ID_ICONE => dominioIcones::$engrenagem
            , dominioMenu::$LINK => getLinkJanelaAuxiliar(caminho_documentosHTML . "Videos/Buscar.Id.Contratacao-remessaTCE.mp4", true, $nmfuncaoVideoRemessa)) ;
    $colecaoMenuAdm[constantes::$CD_CAMPO_SEPARADOR] = array(dominioIcones::$ID_ICONE => "");
    
    $colecaoMenuAdm['Estrutura-SEFAZ'] = array(dominioIcones::$ID_ICONE => dominioIcones::$tabela
            , dominioMenu::$LINK => "javascript:abrirJanelaAuxiliar(\"https://www.sefaz.pe.gov.br/Institucional/Secretaria/PublishingImages/Organograma%20Geral%20SEFAZ-PE-2025.jpg\",true,false,false);");
    
    $colecaoMenuAdm['Orientações GEAC'] = array(dominioIcones::$ID_ICONE => dominioIcones::$check
    	, dominioMenu::$LINK => "javascript:abrirJanelaAuxiliar(\"https://drive.google.com/file/d/17jRd3Yf82ye4CKPdbxjxQZQviMojV2Rq/view?usp=sharing\",true,false,false);");
    $colecaoMenuAdm['Manual Econti'] = array(dominioIcones::$ID_ICONE => dominioIcones::$check
    		, dominioMenu::$LINK => "javascript:abrirJanelaAuxiliar(\"https://drive.google.com/file/d/17huw7UuA4A3U5V6EIYUelDWGKXJA1BE-/view?usp=sharing\",true,false,false);");
    $colecaoMenuAdm['Manual PEINTEGRADO'] = array(dominioIcones::$ID_ICONE => dominioIcones::$check
    		, dominioMenu::$LINK => "javascript:abrirJanelaAuxiliar(\"https://drive.google.com/file/d/14RsY1lx7kaPACTiNWVlVpOJUCYJH9j44/view?usp=drive_link%27\",true,false,false);");
    

try{
    $vodocumento = new voDocumento(array(2026, dominioSetor::$CD_SETOR_GEAC,dominioTpDocumento::$CD_TP_DOC_OUTROS, 1));
    $vodocumento = $dbdoc->consultarPorChaveVO($vodocumento);
    $colecaoMenuAdm['Manual 2 PEINTEGRADO'] = array(dominioIcones::$ID_ICONE => dominioIcones::$check
            , dominioMenu::$LINK => "javascript:abrirJanelaAuxiliar(\"".$vodocumento->getEnderecoVirtual()."\",true,false,false);") ;    
}catch( Throwable  $ex){
	;
}

    

    $colecaoMenuAdm['Boletins SCGE'] = array(dominioIcones::$ID_ICONE => dominioIcones::$martelo
    		, dominioMenu::$LINK => getLinkJanelaAuxiliar("http://www.scge.pe.gov.br/?page_id=781"));
    $colecaoMenuAdm['SCGEOrienta'] = array(dominioIcones::$ID_ICONE => dominioIcones::$martelo
    		, dominioMenu::$LINK => getLinkJanelaAuxiliar("https://www.scgeorienta.pe.gov.br/scgeorienta/login.jsf"));

    $colecaoMenuAdm['Menu.Antigo'] = array(dominioIcones::$ID_ICONE => dominioIcones::$engrenagem 
    		, dominioMenu::$LINK => getLinkJanelaAuxiliar("/wordpress/UNCT/eContratosDESENV_eclipse/index_novo.php"));
       
    
	
	echo getSecao(array(dominioMenu::$CD_SESSAO_TABELAS, $colecaoIcones, $colecaoMenuLateralTabelas));   
    echo getSecao(array(dominioMenu::$CD_SESSAO_CONTRATOS, $colecaoIcones,$colecaoMenuLateral));
    echo getSecao(array(dominioMenu::$CD_SESSAO_DEMANDAS, $colecaoIcones, $colecaoMenuLateralDemanda));
    echo getSecao(array(dominioMenu::$CD_SESSAO_GERAL, $colecaoIcones, $colecaoMenuAdm));   
    echo getSecao(array(dominioMenu::$CD_SESSAO_SULOG, $colecaoIcones, $colecaoMenuLateralSULOG));
        
    
    $idcookiemenu = constantes::$COOKIE_MENU;
    echo getInputHidden($idcookiemenu, $idcookiemenu);        
    ?>      
    </div>
  </div>
  <!-- Rodape -->
  <div class="footer">
    <small><?=getImagem("logo_bola.png", 30) . " ". constantes::$nomeSistema . " ® 2017"?></small>
  </div>
<SCRIPT language="javascript">
<?php
$vousuarioinfo = vo_user;
$id_user = $vousuarioinfo->id;

if(!isAtributoValido($id_user)){
    $vousuarioinfo = getVOUsuarioInfoLogado(false);
    if($vousuarioinfo != null){
        $id_user = $vousuarioinfo->id;
    }
}

//$vousuarioinfo = new voUsuarioInfo();
$dia10 = getDiaDataHTML(getDataHoje());
$isDaMultiplo10 = $dia10 % 10 ==0;
/*$isCookieAlertaDesativado = getAtributoComoBooleano(getCookie(voMensageria::$COOKIE_ALERTA_CONTRATO_EMERGENCIAL));
$exibirAlertaContratoEmergencial = !$isCookieAlertaDesativado &&*/  
if(isAtributoValido($id_user)){
    $countAlerta = 0;
    if($isDaMultiplo10 && $id_user ==1
            || isUsuarioPorCaracteristica(dominioUsuarioCaracteristicas::$CD_AUTORIDADE_ASSINANTE, $vousuarioinfo->inCaracteristicas)
            || (isUsuarioPorCaracteristica(dominioUsuarioCaracteristicas::$CD_CHEFE, $vousuarioinfo->inCaracteristicas) &&
                    $vousuarioinfo->cdSetorVinculo == dominioSetor::$CD_SETOR_DILC)){        
                        $array = getMensagemContratosEmergenciaisAVencer($countAlerta);
                        $msgAlerta = $array[0];
                        $msgAlerta = getMsgHTMLErro("Esta mensagem se repetirá a cada 10 dias") . "<br><br>$msgAlerta";
                        $array[0] = $msgAlerta;
                        $colecaoAlerta = $array[1];
    }elseif($vousuarioinfo->cdSetorVinculo == dominioSetor::$CD_SETOR_GEAC){
        //$id_user = 1;    
        $array = getMensagemPorPrazoSemAtividadeArray($countAlerta, array(null, array(dominioSetor::$CD_SETOR_DILC,dominioSetor::$CD_SETOR_SUAD), true, $id_user, true));        
        $msgAlerta = $array[0];
        $colecaoAlerta = $array[1];
    }
    
    if(!isColecaoVazia($colecaoAlerta)){
        putObjetoSessao(constantes::$ID_REQ_ID_ALERTA_INICIAL, $array);
        $funcao = "abrirJanelaAuxiliar(\"alertainicial.php\",true,false,false, false, false);";
        echoo($funcao, true);
    }
}

$nmVariavelJS = "_varColecaoNmSessao";
echo getColecaoComoVariavelJS(array_keys(dominioMenu::getColecao()), $nmVariavelJS);
?>

function getIdMenuLateral(idSessao){
	return "<?=dominioMenu::getIdMenuLateral(null)?>"+idSessao;
}

function setClassBotaoClicado(idSessao){
	var name = "<?=dominioMenu::$ID_BOTAO?>";
	var botoesMenu = document.getElementsByName(name);
	var i=0;
	var tam = botoesMenu.length;
	var namecomparar = name + "*" + idSessao;
	//alert(tam);
	for(i=0;i<tam;i++){
		var botao = botoesMenu[i];		
		if(botao.id == namecomparar){
			//alert("igual");
			botao.classList.add('botaomenuselecionado');
			//alert(botao.classList);
		}else{
			botao.classList.remove('botaomenuselecionado');
		}
	}
}

function selecionaSecao(idSessao){
	setClassBotaoClicado(idSessao);

	var colecao = <?=$nmVariavelJS?>;
	var i=0;
	for (i=0;i<colecao.length;i++){
		var nm = colecao[i]; 
		var pCampoDiv = document.getElementById(nm);
						
		var esconder = idSessao != nm;
		esconderDiv(pCampoDiv, null, esconder);

		var idmenulateral = getIdMenuLateral(nm);
		//alert(idmenulateral);
		var menulateral = document.getElementById(idmenulateral);
		if(menulateral  != null){
			esconderDiv(menulateral, null, esconder);
		}
	}

	var campocookie = getElementByIdValido("<?=constantes::$COOKIE_MENU?>");
	if(campocookie != null){
		campocookie.value = idSessao;
	}
	//alert(campocookie.value);
}
  
try{
	var sessaoativa = "<?=getCookie(constantes::$COOKIE_MENU)?>";
	if(!isAtributoValido(sessaoativa)){
		sessaoativa = "<?=dominioMenu::$CD_SESSAO_DEMANDAS?>"; 
	} 
	//selecionaSecao("<?=dominioMenu::$CD_SESSAO_DEMANDAS?>");
	selecionaSecao(sessaoativa);
}catch(exfim){
	tratarExcecao(exfim);
}

</SCRIPT>
  
</body>
</html>
<?php 
}catch(Throwable $ex){
=======
    /*$colecaoMenuLateralDemanda['Penalidades e-Fisco (CNPJ)'] = array(dominioIcones::$ID_ICONE => dominioIcones::$olho);
    $colecaoMenuLateralDemanda['Penalidades Portal da Transparência'] = array(dominioIcones::$ID_ICONE => dominioIcones::$olho);*/

    /*$colecaoMenuLateralDemanda['EXTERNO: Penalidades e-Fisco', 'http://efisco.sefaz.pe.gov.br/sfi_fin_gbp/PREmitirFornecedorPenalidade', '')));
    $colecaoMenuLateralDemanda['EXTERNO: Penalidades e-Fisco (Por empresa)', 'https://efisco.sefaz.pe.gov.br/sfi_fin_gbp/PRManterFornecedorOcorrencia', '')));
    $colecaoMenuLateralDemanda['EXTERNO: Penalidades Portal da Transparência', 'http://www.portaltransparencia.gov.br/sancoes/ceis?ordenarPor=nome&direcao=asc', '')));*/

    $colecaoMenuAdm[voFilaDistribuicao::getNomeClasse()] = array(dominioIcones::$ID_ICONE => dominioIcones::$caixas);
    
    $colecaoMenuAdm[voPesquisaUsuario::getNomeClasse()] = array(dominioIcones::$ID_ICONE => dominioIcones::$caixas);
    
    if(isUsuarioExcelentissimo()){			
			$link = "teste.php?";
			$link = getLinkJanelaAuxiliar($link, true, "TESTE");
			$colecaoMenuAdm["Página TESTE"] = array(dominioIcones::$ID_ICONE => dominioIcones::$administrador, dominioMenu::$LINK => $link) ;
	}    
	    
	
    $colecaoMenuAdm[constantes::$CD_CAMPO_SEPARADOR] = array(dominioIcones::$ID_ICONE => "");
    $nmfuncaoCertidoes = "Link.Certidoes-CND";    
    $vodocumento = new voDocumento(array(2026, dominioSetor::$CD_SETOR_GEAC,dominioTpDocumento::$CD_TP_DOC_OUTROS, 22));
    $dbdoc = new dbDocumento();
    $vodocumento = $dbdoc->consultarPorChaveVO($vodocumento);
    $colecaoMenuAdm[$nmfuncaoCertidoes] = array(dominioIcones::$ID_ICONE => dominioIcones::$check
            , dominioMenu::$LINK => "javascript:abrirJanelaAuxiliar(\"".$vodocumento->getEnderecoVirtual()."\",true,false,false);") ;    
    
    
    $nmfuncaoVideoRemessa = "Achar.IdRemessa.Contratacao";
    $colecaoMenuAdm[$nmfuncaoVideoRemessa] = array(dominioIcones::$ID_ICONE => dominioIcones::$engrenagem
            , dominioMenu::$LINK => getLinkJanelaAuxiliar(caminho_documentosHTML . "Videos/Buscar.Id.Contratacao-remessaTCE.mp4", true, $nmfuncaoVideoRemessa)) ;
    $nmfuncaoVideoRemessa = "Indicar.Revisao.Demanda";
    $colecaoMenuAdm[$nmfuncaoVideoRemessa] = array(dominioIcones::$ID_ICONE => dominioIcones::$engrenagem
            , dominioMenu::$LINK => getLinkJanelaAuxiliar(caminho_documentosHTML . "Videos/$nmfuncaoVideoRemessa.mp4", true, $nmfuncaoVideoRemessa)) ;
    
    
    $colecaoMenuAdm[constantes::$CD_CAMPO_SEPARADOR] = array(dominioIcones::$ID_ICONE => "");
    
    $colecaoMenuAdm['Estrutura-SEFAZ'] = array(dominioIcones::$ID_ICONE => dominioIcones::$tabela
            , dominioMenu::$LINK => "javascript:abrirJanelaAuxiliar(\"https://www.sefaz.pe.gov.br/Institucional/Secretaria/PublishingImages/Organograma%20Geral%20SEFAZ-PE-2025.jpg\",true,false,false);");
    
    $colecaoMenuAdm['Orientações GEAC'] = array(dominioIcones::$ID_ICONE => dominioIcones::$check
    	, dominioMenu::$LINK => "javascript:abrirJanelaAuxiliar(\"https://drive.google.com/file/d/17jRd3Yf82ye4CKPdbxjxQZQviMojV2Rq/view?usp=sharing\",true,false,false);");
    $colecaoMenuAdm['Manual Econti'] = array(dominioIcones::$ID_ICONE => dominioIcones::$check
    		, dominioMenu::$LINK => "javascript:abrirJanelaAuxiliar(\"https://drive.google.com/file/d/17huw7UuA4A3U5V6EIYUelDWGKXJA1BE-/view?usp=sharing\",true,false,false);");
    $colecaoMenuAdm['Manual PEINTEGRADO'] = array(dominioIcones::$ID_ICONE => dominioIcones::$check
    		, dominioMenu::$LINK => "javascript:abrirJanelaAuxiliar(\"https://drive.google.com/file/d/14RsY1lx7kaPACTiNWVlVpOJUCYJH9j44/view?usp=drive_link%27\",true,false,false);");
    
    $vodocumento = new voDocumento(array(2026, dominioSetor::$CD_SETOR_GEAC,dominioTpDocumento::$CD_TP_DOC_OUTROS, 1));
    $vodocumento = $dbdoc->consultarPorChaveVO($vodocumento);
    $colecaoMenuAdm['Manual 2 PEINTEGRADO'] = array(dominioIcones::$ID_ICONE => dominioIcones::$check
            , dominioMenu::$LINK => "javascript:abrirJanelaAuxiliar(\"".$vodocumento->getEnderecoVirtual()."\",true,false,false);") ;    
    
    $colecaoMenuAdm['Boletins SCGE'] = array(dominioIcones::$ID_ICONE => dominioIcones::$martelo
    		, dominioMenu::$LINK => getLinkJanelaAuxiliar("http://www.scge.pe.gov.br/?page_id=781"));
    $colecaoMenuAdm['SCGEOrienta'] = array(dominioIcones::$ID_ICONE => dominioIcones::$martelo
    		, dominioMenu::$LINK => getLinkJanelaAuxiliar("https://www.scgeorienta.pe.gov.br/scgeorienta/login.jsf"));

    $colecaoMenuAdm['Menu.Antigo'] = array(dominioIcones::$ID_ICONE => dominioIcones::$engrenagem 
    		, dominioMenu::$LINK => getLinkJanelaAuxiliar("/wordpress/UNCT/eContratosDESENV_eclipse/index_novo.php"));
       
    
    //$colecaoMenuLateralSULOG["Patrimônio"] = array(dominioIcones::$ID_ICONE => dominioIcones::$prancheta);    
    
    echo getSecao(array(dominioMenu::$CD_SESSAO_TABELAS, $colecaoIcones, $colecaoMenuLateralTabelas));   
    echo getSecao(array(dominioMenu::$CD_SESSAO_CONTRATOS, $colecaoIcones,$colecaoMenuLateral));
    echo getSecao(array(dominioMenu::$CD_SESSAO_DEMANDAS, $colecaoIcones, $colecaoMenuLateralDemanda));
    echo getSecao(array(dominioMenu::$CD_SESSAO_GERAL, $colecaoIcones, $colecaoMenuAdm));   
    echo getSecao(array(dominioMenu::$CD_SESSAO_SULOG, $colecaoIcones, $colecaoMenuLateralSULOG));
        
    
    $idcookiemenu = constantes::$COOKIE_MENU;
    echo getInputHidden($idcookiemenu, $idcookiemenu);        
    ?>      
    </div>
  </div>
  <!-- Rodape -->
  <div class="footer">
    <small><?=getImagem("logo_bola.png", 30) . " ". constantes::$nomeSistema . " ® 2017"?></small>
  </div>
<SCRIPT language="javascript">
<?php
$vousuarioinfo = vo_user;
$id_user = $vousuarioinfo->id;

if(!isAtributoValido($id_user)){
    $vousuarioinfo = getVOUsuarioInfoLogado(false);
    if($vousuarioinfo != null){
        $id_user = $vousuarioinfo->id;
    }
}

//$vousuarioinfo = new voUsuarioInfo();
$dia10 = getDiaDataHTML(getDataHoje());
$isDaMultiplo10 = $dia10 % 10 ==0;
/*$isCookieAlertaDesativado = getAtributoComoBooleano(getCookie(voMensageria::$COOKIE_ALERTA_CONTRATO_EMERGENCIAL));
$exibirAlertaContratoEmergencial = !$isCookieAlertaDesativado &&*/  
if(isAtributoValido($id_user)){
    $countAlerta = 0;
    if($isDaMultiplo10 && $id_user ==1
            || isUsuarioPorCaracteristica(dominioUsuarioCaracteristicas::$CD_AUTORIDADE_ASSINANTE, $vousuarioinfo->inCaracteristicas)
            || (isUsuarioPorCaracteristica(dominioUsuarioCaracteristicas::$CD_CHEFE, $vousuarioinfo->inCaracteristicas) &&
                    $vousuarioinfo->cdSetorVinculo == dominioSetor::$CD_SETOR_DILC)){        
                        $array = getMensagemContratosEmergenciaisAVencer($countAlerta);
                        $msgAlerta = $array[0];
                        $msgAlerta = getMsgHTMLErro("Esta mensagem se repetirá a cada 10 dias") . "<br><br>$msgAlerta";
                        $array[0] = $msgAlerta;
                        $colecaoAlerta = $array[1];
    }elseif($vousuarioinfo->cdSetorVinculo == dominioSetor::$CD_SETOR_GEAC){
        //$id_user = 1;    
        $array = getMensagemPorPrazoSemAtividadeArray($countAlerta, array(null, array(dominioSetor::$CD_SETOR_DILC,dominioSetor::$CD_SETOR_SUAD), true, $id_user, true));        
        $msgAlerta = $array[0];
        $colecaoAlerta = $array[1];
    }
    
    if(!isColecaoVazia($colecaoAlerta)){
        putObjetoSessao(constantes::$ID_REQ_ID_ALERTA_INICIAL, $array);
        $funcao = "abrirJanelaAuxiliar(\"alertainicial.php\",true,false,false, false, false);";
        echoo($funcao, true);
    }
}

$nmVariavelJS = "_varColecaoNmSessao";
echo getColecaoComoVariavelJS(array_keys(dominioMenu::getColecao()), $nmVariavelJS);
?>

function getIdMenuLateral(idSessao){
	return "<?=dominioMenu::getIdMenuLateral(null)?>"+idSessao;
}

function setClassBotaoClicado(idSessao){
	var name = "<?=dominioMenu::$ID_BOTAO?>";
	var botoesMenu = document.getElementsByName(name);
	var i=0;
	var tam = botoesMenu.length;
	var namecomparar = name + "*" + idSessao;
	//alert(tam);
	for(i=0;i<tam;i++){
		var botao = botoesMenu[i];		
		if(botao.id == namecomparar){
			//alert("igual");
			botao.classList.add('botaomenuselecionado');
			//alert(botao.classList);
		}else{
			botao.classList.remove('botaomenuselecionado');
		}
	}
}

function selecionaSecao(idSessao){
	setClassBotaoClicado(idSessao);

	var colecao = <?=$nmVariavelJS?>;
	var i=0;
	for (i=0;i<colecao.length;i++){
		var nm = colecao[i]; 
		var pCampoDiv = document.getElementById(nm);
						
		var esconder = idSessao != nm;
		esconderDiv(pCampoDiv, null, esconder);

		var idmenulateral = getIdMenuLateral(nm);
		//alert(idmenulateral);
		var menulateral = document.getElementById(idmenulateral);
		if(menulateral  != null){
			esconderDiv(menulateral, null, esconder);
		}
	}

	var campocookie = getElementByIdValido("<?=constantes::$COOKIE_MENU?>");
	if(campocookie != null){
		campocookie.value = idSessao;
	}
	//alert(campocookie.value);
}
  
try{
	var sessaoativa = "<?=getCookie(constantes::$COOKIE_MENU)?>";
	if(!isAtributoValido(sessaoativa)){
		sessaoativa = "<?=dominioMenu::$CD_SESSAO_DEMANDAS?>"; 
	} 
	//selecionaSecao("<?=dominioMenu::$CD_SESSAO_DEMANDAS?>");
	selecionaSecao(sessaoativa);
}catch(exfim){
	tratarExcecao(exfim);
}

</SCRIPT>
  
</body>
</html>
<?php 
}catch(Exception $ex){
>>>>>>> refs/remotes/econti/principal
	tratarExcecaoHTML($ex, null, "funcoes/mensagemErro.php");
}
?>