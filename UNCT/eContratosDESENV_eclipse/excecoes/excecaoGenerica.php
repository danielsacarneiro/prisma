<?php
/**
 * Define uma classe de exceção
 */
class excecaoGenerica extends Exception
{	
	static $ID_REQ_DADOS_SESSAO_EX= "ID_REQ_DADOS_SESSAO_EX";
	static $ID_REQ_SESSAO_EX= "ID_REQ_SESSAO_EX";
	static $MSG_SEM_LOG = "MSG_SEM_LOG";
	
	static $CD_EXCECAO_SUCESSO = 1;
	static $CD_EXCECAO_OBJETO_SESSAO_INEXISTENTE = 2;
	static $CD_EXCECAO_CLASS_NAO_ENCONTRADA = 3;
	static $CD_EXCECAO_NUM_PROC_LIC_INVALIDO = 4;
	static $CD_EXCECAO_SISTEMA_MANUTENCAO = 5;
	static $CD_EXCECAO_CHAVE_INEXISTENTE = 6;
	static $CD_EXCECAO_METODO_NAO_IMPLEMENTADO = 7;
	static $CD_EXCECAO_ATRIBUTO_INVALIDO = 8;
	static $CD_EXCECAO_ATRIBUTO_OBRIGATORIO = 9;
	static $CD_EXCECAO_FALHA_UPLOAD = 10;
	static $CD_EXCECAO_ERRO_SERVIDOR_EMAIL_SMTP= 11;
	static $CD_EXCECAO_ALTERACAO_ESPECIFICA_INVALIDA = 12;
	static $CD_EXCECAO_ALTERACAO_ESPECIFICA_SEM_DADOS = 13;
	static $CD_EXCECAO_SERVICO_SEI_INDISPONIVEL = 14;
	static $CD_EXCECAO_ARQUIVO_INEXISTENTE = 15;
	static $CD_EXCECAO_ERRO_SEI_NAORECONHECIDO = 16;
	static $CD_EXCECAO_ERRO_SEI_DOCUMENTO_RESTRITO = 17;
	static $CD_EXCECAO_ERRO_PUBLICACAO_PNCP = 18;
	static $CD_EXCECAO_ERRO_SEI = 19;
	static $CD_EXCECAO_LIMITE_CONEXAO_ABERTA_EXCEDIDO = 20;
	
	static $CD_EXCECAO_CHAVE_DUPLICADA = 1062;	
	static $CD_EXCECAO_CHAVE_CONSTRAINT_VIOLADA = -99968678;
	static $CD_EXCECAO_ERRO_SINTAXE = 1064;
	static $CD_EXCECAO_CHAVE_ESTRANGEIRA_INVALIDA = 1452;
	
	var $mensagemSozinha = "";
	var $msgAdicional;
	var $semAcumularLog;
	var $voentidade;
	
    // Redefine a exceção de forma que a mensagem não seja opcional
    /**
     * 
     * @param string $message
     * @param number $code
     * @param Exception $previous
     * @param voentidade $voentidade
     */
	public function __construct($message, $code = 0, Exception $previous = null, $voentidade=null, $exibirtrace = false, $exibirMsgRetornoVOEntidadeDetalhes=true) {
    	if($message == null || $message == ""){
    		$message = "Exceção Genérica.";
    	}
    	$msgExcecaoAnterior = "";
    	if($previous != null){
    		$msgExcecaoAnterior = "<br>".$previous->getMessage();
    	}
    	$message .= $msgExcecaoAnterior;
    	$this->mensagemSozinha = $message;
    	
    	$this->voentidade = $voentidade;
    	if($voentidade != null){
    	    $link_entidade = $voentidade->getTituloJSPComLinkPesquisa($exibirMsgRetornoVOEntidadeDetalhes);
    	    $message .= " |$link_entidade|";
    	}
    	
    	if($exibirtrace && $previous != null){
    	    $message .= "<br>|TRACE: " . organizarLogTrace($previous->getTraceAsString());
    	}
    	    
        // garante que tudo está corretamente inicializado
        parent::__construct(get_class($this). "->". $message, $code, $previous);
    }
    // personaliza a apresentação do objeto como string
    public function __toString() {
    	//$output = parent::__toString() . "||";
        return  __CLASS__ . ": [{$this->code}]: {$this->message}\n";
    }
    
    public function getMsgEconti($comDadosEntidade=false) {
        if($comDadosEntidade && $this->voentidade != null){
            $msg = $this->voentidade->getValorChaveHTML2(".", true) . $this->voentidade->getLinkPesquisa();
            $msg = " $msg";
        }
        return $this->mensagemSozinha . $msg;
    }
    
    function getMensagemTruncadaTelaConfirmar($str){
    	return strtoupper(getTextoHTMLDestacado("<BR><BR>$str", white));
    }
    
    function acrescentarMsgExcecao($str, $separador = "<br>"){
    	$this->message .= $separador . $str;
    }
    
    static function getMensagemIsolada($ex){
        if($ex instanceof excecaoGenerica){
            $retorno = $ex->getMsgEconti();
        }else{
            $retorno = $ex->getMessage();
        }
        return $retorno;
    }
        
}