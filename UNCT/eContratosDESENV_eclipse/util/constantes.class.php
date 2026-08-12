<?php
include_once 'normativos.php';

  class constantes {      
      static $NUM_DECIMAL_TOLERANCIA = 0.01;
      static $NM_FUNCAO_EXECUTAR_OPERACAO = "executarOperacao";
      
    static $SQ_TERMO_URGENTE_A_VERIFICAR = 99;
  	static $IN_USAR_MENU_NOVO = true;
  	
  	//static $CD_CODIFICACAO_PADRAO_ECONTI = 'ISO-8859-1';
  	static $CD_CODIFICACAO_PADRAO_ECONTI = 'utf-8';
  	static $URL_PAGINA_INICIAL_SISTEMA = "/wordpress/UNCT/eContratosDESENV_eclipse/index.php";
  	static $NM_IMAGEM_LOGO_SISTEMA= "logo_bola.png";
  	static $NM_IMAGEM_LOGO_SISTEMA_LARANJA= "logo_bola.laranja.png";
  	static $NM_IMAGEM_LOGO_SISTEMA_VERDE = "logo_bola_verde.png";
  	static $NM_IMAGEM_LOGO_SISTEMA_VERMELHO = "logo_bola_vermelho.png";
  	
  	//static $SERVIDOR_strWSDL = 'http://10.8.201.70/sei/controlador_ws.php?servico=sei';
  	static $IP_SERVIDOR_ACESSO_SEI = '200.238.74.179';
  	//static $IP_SERVIDOR_ACESSO_SEI = '200.238.105.7'; //sei treinamento  	
  	static $ID_SERVICO_SEI = 'publicacao';
  	static $ID_SISTEMA_SEI_ECONTI = 'e-Conti';
  	static $SERVIDOR_ACESSO_SEI = 'sei.pe.gov.br'; 
  	//static $SERVIDOR_ACESSO_SEI = '200.238.74.179';
  	
  	static $SERVIDOR_ACESSO_SEI_TREINAMENTO = 'sei4treina.pe.gov.br';
  	
  	static $CD_USU_VISITANTE = 0;
  	
  	static $DS_MULTIPLOS_REGISTROS = "Múltiplos Registros";
  	
  	static $NM_AUTORIDADE_PUBLICACAO = "Carlos Eduardo Araujo Pereira-Gerente Geral Administrativo";
  	//static $NM_AUTORIDADE_PUBLICACAO = "Fábio Henrique Soares de Oliveira-Secretário Executivo de Coordenação Institucional";  	
  	 
  	static $FLAG_IMPRESSAO_LOG_ATIVADO = true;
  	static $FLAG_LOG_JOB_ATIVADO = false;
  	STATIC $DATA_INVALIDA_CONVERTIDA_DE_STRING = "31/12/1969";
  	static $NM_SERVIDOR = 'sf013800'; // lembrar de alterar tambem em 'C:\xampp\htdocs\wordpress\wp-config.php'
  	
	static $nomeSistema = "e-CONTi 3.0";
	static $TAMANHO_MAXIMO_NM_ARQUIVO = 40;	
	
	static $NUM_MARGEM_ERRO = 0.1;
	
	static $ANO_INICIO = "2016";
	static $ID_REQ_DT_HOJE = "dt_hoje_framework";
	static $DATA_INICIO = "01/01/1900";
	static $DATA_FIM = "01/01/2099";
	static $NUM_MEDIA_DIAS_POR_MES = 30.5;
	static $NUM_MEDIAFINANCEIRO_DIAS_POR_MES = 30;
	
	static $qts_dias_ALERTA_VERMELHO = 20;
	static $qts_dias_ALERTA_AMARELO = 45;
	static $qts_dias_ALERTA_DEMANDA_CONTRATO_AVENCER = 3;
    
    static $CD_TIPO_CONTRATO  = "C";
    static $CD_TIPO_CONVENIO  = "V";
    static $CD_TIPO_PROFISCO  = "P";

    static $DS_TIPO_CONTRATO  = "C-SAFI";
    static $DS_TIPO_CONVENIO  = "CV-SAFI";
    static $DS_TIPO_PROFISCO  = "C-PROFISCO";
    
    static $CD_FUNCAO_EXCLUIR = "E";
    static $CD_FUNCAO_EXCLUIR_VARIOS = "excluirVarios";
    static $CD_FUNCAO_HISTORICO = "H";
    static $CD_FUNCAO_INCLUIR = "I";
    static $CD_FUNCAO_ALTERAR = "A";
    static $CD_FUNCAO_DETALHAR = "D";    
    static $CD_FUNCAO_PUBLICAR_PNCP = "PNCP";
    static $CD_FUNCAO_PUBLICAR_TCE = "TCE";
    static $CD_FUNCAO_PUBLICAR_PEI = "PEI";
    static $CD_FUNCAO_LISTAR= "L";
    static $CD_FUNCAO_SELECIONAR = "S";
    static $CD_FUNCAO_TODAS = "T";
    static $ID_REQ_CD_FUNCAO = "funcao";
    
    static $DS_SIM  = "Sim";
    static $DS_NAO  = "Não";
    static $DS_OPCAO_TODOS = "Todos";
    static $DS_OPCAO_NENHUM = "Nenhum";
    static $DS_OPCAO_TEM = "Tem?";
    static $DS_OPCAO_EXCETO = "Exceto";
    static $DS_OPCAO_NAO_INFORMADO = "*Não informado*";
    static $DS_NAOINFORMADO = "NAO.INFORMADO";
    
    static $DS_OPCAO_NAO_SEAPLICA = "*Não se aplica*";
    static $DS_OPCAO_SELECIONE = "--Selec.--";
     
    static $CD_SIM  = "S";
    static $CD_NAO  = "N"; 
    static $CD_OPCAO_TODOS  = "op_todos";
    static $CD_OPCAO_VAZIO = "op_vazio";
    static $CD_OPCAO_NENHUM = "op_nenhum";
    static $CD_OPCAO_TEM = "op_tem";
    static $CD_OPCAO_NENHUM_INTEIRO = -1;
    static $CD_OPCAO_EXCETO = "op_exceto";
    static $CD_OPCAO_NAO_SEAPLICA = "00";
    static $CD_OPCAO_CONSULTA_IGUAL = "=";
    static $CD_OPCAO_CONSULTA_DIFERENTE = "<>";
    static $CD_OPCAO_SEM_COR = "SEM_COR";
    
    static $CD_ORDEM_CRESCENTE = "ASC";
    static $CD_ORDEM_DECRESCENTE = "DESC";
    
    static $CD_OPCAO_OR = "OR";
    static $CD_OPCAO_AND = "AND";
    static $DS_OPCAO_OR = "OU";
    static $DS_OPCAO_AND = "E";
        
    static $CD_CLASS_CAMPO_OBRIGATORIO = "campoobrigatorio";
    static $CD_CLASS_CAMPO_NAO_OBRIGATORIO = "camponaoobrigatorio";
    static $CD_CLASS_CAMPO_READONLY = "camporeadonly";
    static $CD_CLASS_CAMPO_OBRIGATORIO_DIREITA = "campoobrigatorioalinhadodireita";
    static $CD_CLASS_CAMPO_NAO_OBRIGATORIO_DIREITA = "camponaoobrigatorioalinhadodireita";
    static $CD_CLASS_CAMPO_READONLY_DIREITA = "camporeadonlyalinhadodireita";
    
    static $CD_NOVA_LINHA = "\n";
    
    static $TAMANHO_CODIGOS = 5;
    static $TAMANHO_CODIGOS_SAFI = 3;
    static $CD_CAMPO_SEPARADOR_AUXILIAR = "@";
    static $CD_CAMPO_SEPARADOR = "*";
    static $CD_CAMPO_SEPARADOR_FILTRO = "SEPARADOR*FILTRO*SEPARADOR";
    static $CD_CAMPO_SUBSTITUICAO = "[[*]]";
    static $CD_CAMPO_SEPARADOR_CHAVES = "[[**]]";
    static $CD_CAMPO_SEPARADOR_ROBO_RPA = "[**]";
    static $DS_CAMPO_NAO_ENCONTRADO= "NÃO.ENCONTRADO";
    static $CD_CAMPO_NULO = "null";
    static $CD_CAMPO_NAO_NULO = "not null";
    static $ID_REQ_SESSAO_VO = "vo";
    static $ID_REQ_CD_LUPA = "lupa";
    static $ID_REQ_MSG_GENERICA = "ID_REQ_MSG_GENERICA";
    static $ID_REQ_CD_CONSULTAR = "consultar";
    
    static $ID_REQ_MULTISELECAO = "multiSelecao";
    static $ID_REQ_IN_ENVIAR_EMAIL = "ENVIAR_EMAIL";
    static $ID_REQ_GETPARAM_GET = "ID_REQ_GETPARAM_GET";

    static $CD_COLUNA_CHAVE  = "COLUNA_CD";
    static $CD_COLUNA_VALOR = "COLUNA_VALOR";
    static $CD_COLUNA_HTML_TD = "CD_COLUNA_HTML_TD";
    
    static $CD_COLUNA_TP_DADO = "COLUNA_TP_DADO";
    static $CD_COLUNA_OPERACAO_VALOR_REFERENCIA = "COLUNA_OPERACAO_VALOR_REFERENCIA";
    static $CD_COLUNA_VL_REFERENCIA = "COLUNA_VL_REFERENCIA";
    static $CD_COLUNA_TP_VALIDACAO = "CD_COLUNA_TP_VALIDACAO";
    static $CD_COLUNA_NM_CLASSE_DOMINIO = "CD_COLUNA_NM_CLASSE_DOMINIO";
    static $CD_ALERTA_TP_VALIDACAO_MAIORQUE = "MAIORQUE";
    static $CD_ALERTA_TP_VALIDACAO_MENORQUE = "MENORQUE";
    static $CD_ALERTA_TP_VALIDACAO_IGUAL = "IGUAL";
    static $CD_COLUNA_CONTRATO = "CONTRATO";
    
    //constantes que comporao o $CD_COLUNA_TP_DADO
    static $CD_TP_DADO_DATA = "DATA";
    static $CD_TP_DADO_DOMINIO= "DOMINIO";
    
    static $CD_MODELO_TEXTO = "[XXX MODELO - ALTERAR XXX]";
    static $CD_MODELO = "MODELO";
    
    static $TAMANHO_CARACTERES_PRT = 18;
    static $TAMANHO_CARACTERES_SEI = 22;
    
    static $TAMANHO_CAMPO_VALOR = 15;
    static $TAMANHO_CAMPO_DATA = 10;
    
    //os dados do usuario batch estao no banco wordpress
    static $CD_USUARIO_BATCH = 26;
    static $NM_USUARIO_BATCH = "USU.AUT";
    static $NM_USUARIO_ROBO = "USU.ROBÔ";
    
    static $VL_GLOBAL_ENVIO_PGE = 2000000;
    static $VL_GLOBAL_ENVIO_PGE_DISPENSA_INEX = 300000;    
    static $VL_GLOBAL_ENVIO_SAD = 3000000;    
    static $VL_GLOBAL_ENVIO_SAD_IMOVEL = 120000;
    
    static $DS_BANCO = "*BANCO*";
    static $NM_FUNCAO_JS_COPIADADOS_TERMO_ANTERIOR = "copiarDadosTermoAnterior";
    static $ID_REQ_CHECK_RESPONSABILIDADE = 'checkResponsabilidade';
    
    static $ID_REQ_COLECAO_EXPORTAR_PLANILHA = "ID_REQ_COLECAO_EXPORTAR_PLANILHA";
    static $CD_TEXTO_MARCADO = "CD_TEXTO_MARCADO";
    static $ID_REQ_PERMITE_BOTAO_GERAL_LUPA = "ID_REQ_PERMITE_BOTAO_GERAL_LUPA";
    static $ID_REQ_VO_ID = "ID_REQ_VO_ID";
    
    static $ID_REQ_ID_ALERTA_INICIAL = "ID_REQ_ID_ALERTA_INICIAL";
    
    static $NM_BOTAO_MANUTENCAO = "Alterar*";
    
    static $IN_TAGHTML_CAMPO_OBRIGATORIO = "required";
    
    static $ANO_PADRAO_DEMANDA_LICON = 2021;
    static $CD_PADRAO_DEMANDA_LICON = 221;
    static $CD_PADRAO_DEMANDA_LICON_DESATIVACAO = 99;
    static $NUM_DIAS_PRAZO_PGE_CONVALIDACAO = 30;
    static $ID_INPUT_AREA_TRANSFERENCIA = "ID_INPUT_AREA_TRANSFERENCIA";
    static $ID_DIV_AREA_TRANSFERENCIA = "ID_DIV_AREA_TRANSFERENCIA";
    static $TEXTO_DESPACHO_PADRAO = "Por competência.";
    static $TAM_NUM_INCIDENTE_PADRAO = 8;
    static $MSG_REFRESH_BIBLIO = "Atualize as bibliotecas do sistema teclando CTRL + F5 ";
    
    static $CD_CLASS_COLUNA_DEMANDA_PRIORITARIA = "tabeladadosdestacadonegrito";  
    
    static $CD_DATA_INVALIDA_SQL = "'0000-00-00'";
    
    
    static $NM_PLANILHA_MODELO_ITENS = "modelo.planilha.itens.xlsx";
    static $NM_PLANILHA_MODELO_CONSUMO = "modelo.planilha.consumo.xlsx";
    static $ID_REQ_FILE_IMPORTACAO_ITEM = "ID_REQ_FILE_IMPORTACAO_ITEM";
    static $ID_REQ_ValoresItemBanco = "ID_REQ_ValoresItemBanco";
    
    static $DS_SEM_CUSTO_PUBLICACAO = "Sem impacto financeiro";    
    
    static $COOKIE_MENU = "COOKIE_MENU";
    
    
    static function isClassCampoObrigatorio($class){
    	return $class == static::$CD_CLASS_CAMPO_OBRIGATORIO || $class == static::$CD_CLASS_CAMPO_OBRIGATORIO_DIREITA;     	
    }
    
    static function getURLServidor(){
        return "http://".static::$NM_SERVIDOR."/wordpress/UNCT/eContratosDESENV_eclipse";
    }
    
    static function getEnderecoServidorFuncoes(){
    	return static::getURLServidor() . "/funcoes/";
    }
    
    static function getMSGPadraoDespachoDemandaDirecionadaApoio(){
    	$texto = "ao apoio";
    	$texto = strtoupper($texto); 
    	$texto = str_replace(" ", "", $texto);
    	return $texto;
    }
    
    static function getMSGPadraoDespachoDemandaDirecionadaResponsavel(){
    	$texto = "ao analista";
    	$texto = strtoupper($texto);
    	$texto = str_replace(" ", "", $texto);
    	return $texto;
    }
    
    static function getURLIndiceReajusteIBGE($periodoInicio, $periodoFim){
        $URL_API_INDICE_IBGE = "https://servicodados.ibge.gov.br/api/v3/agregados/1737/periodos/{$periodoInicio}|{$periodoFim}/variaveis/2266?localidades=N1[all]";
        return $URL_API_INDICE_IBGE;
    }
    
    static function getURLIndiceReajusteBCB($data_inicio_bcb, $data_fim_bcb, $indice=433){
        $url = "https://api.bcb.gov.br/dados/serie/bcdata.sgs.$indice/dados?formato=json&dataInicial={$data_inicio_bcb}&dataFinal={$data_fim_bcb}";        
        return $url;
    }    
    
    
}
?>