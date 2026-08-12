<?php
/**
 * Define uma classe de exceção
 */
class excecaoErroPublicacaoSistemasExternos extends excecaoGenerica
{
    
    static $CD_STATUS_SEM_RESPOSTA = -1;
    static $CD_STATUS_SUCESSO = 200;
    static $CD_STATUS_SUCESSO_CRIACAO = 201;
    static $CD_STATUS_CONSULTA_VAZIA = 204;
    static $CD_STATUS_UNAUTHORIZED = 401;
    static $CD_STATUS_ACESSO_NEGADO = 403;
    static $CD_STATUS_NOT_FOUND = 404;
    static $CD_STATUS_ERRO_NAO_PROCESSADO = 422;
    static $CD_STATUS_ERRO_REGISTRO_EXISTENTE = 500;
    
    static $CD_ERRO_ATRIBUTO_INVALIDO = 1;
    static $CD_ERRO_CONFORMIDADE_ITEM = 2;
    static $CD_ERRO_CONFORMIDADE_GERAL = "A";
    static $CD_ERRO_TIMEOUT = "B";
    static $CD_ERRO_CONTRATACAO_NAOENCONTRADA = "C";
    static $CD_ERRO_CONTRATACAO_OUTRA_UJ = "D";
    
    var $messagePNCP;
    var $retornoBooleanPNCP;
    var $statusPCNP;
    var $erroPNCP;
    var $erroTratado;
    
    // Redefine a exceção de forma que a mensagem não seja opcional
    public function __construct(String $funcao, $message = null, Exception $previous = null, $voentidade=null) {
        // código
        // garante que tudo está corretamente inicializado
        $messagetemp = "Erro de publicação no '$funcao'.";
        if(isAtributoValido($message)){
            $conector = "<br>";
        }
        $messagetemp .= $conector . $message;
        
        parent::__construct($messagetemp, excecaoGenerica::$CD_EXCECAO_ERRO_PUBLICACAO_PNCP, $previous, $voentidade);
    }
    
    static function getColecaoStatusSucesso(){
        return array(
            static::$CD_STATUS_SUCESSO,
            static::$CD_STATUS_SUCESSO_CRIACAO,
            static::$CD_STATUS_CONSULTA_VAZIA
        );
    }
    
    static function isErro($status){
        return !in_array($status, static::getColecaoStatusSucesso());
    }
    
    function temErroTratado(){
        //Não há conformidade entre a modalidade da contratação e o critério de julgamento do item nº 1
        $msgaux = $this->messagePNCP;
        $msg = $this->erroTratado;
        
        $array = explode(" ", $msg);
        $str1 = trim($array[0]);
        $array = explode("{", $array[2]);
        $str2 = $array[0];
        $str2 = removerCaracteresEspeciaisMais($str2);
        $retorno = $str1 == "Atributo" && $str2 == "inválido";
        
        $isConformidadeItem = existeStr1NaStr2PHP("Não há conformidade entre a modalidade da contratação e o critério de julgamento do item", $msg);
        $isConformidadeGeral = existeStr1NaStr2PHP("Não há conformidade", $msg);
        if($retorno){
            return static::$CD_ERRO_ATRIBUTO_INVALIDO;
        }elseif($isConformidadeItem){
            return static::$CD_ERRO_CONFORMIDADE_ITEM;
        }elseif($isConformidadeGeral){
            return static::$CD_ERRO_CONFORMIDADE_GERAL;
        }else{
            $isTimeOut = existeStr1NaStr2PHP("imeout", $msg);
            if($isTimeOut){
                return static::$CD_ERRO_TIMEOUT;
            }elseif(existeStr1NaStr2PHP("Processo Contratação não pertence a Unidade Jurisdicionada informada", $msgaux)){
                return static::$CD_ERRO_CONTRATACAO_OUTRA_UJ;
            }elseif(existeStr1NaStr2PHP("Processo Contratação não existe", $msgaux)){
                return static::$CD_ERRO_CONTRATACAO_NAOENCONTRADA;
            }
        }
        return false;
    }
    
    function getNuItemErroConformidade(){
        $msg = $this->erroTratado;
        $array = explode(" ", $msg);
        $atributo = removerCaracteresEspeciaisMais($array[sizeof($array)-1]);
        return $atributo;
    }
    
    function getNmAtributoInvalido(){
        $msg = $this->erroTratado;
        $array = explode(" ", $msg);
        $atributo = removerCaracteresEspeciaisMais($array[1]);
        return $atributo;
    }
    
    function isTermoInexistente(){
        $str = "Instrumento Jurídico não existe";
        //varDumpAdmin($this);
        return existeStr1NaStr2PHP($str, $this->messagePNCP);
    }
    
    function isErroInternoServidor(){
        $str = "HTTP/1.1 500 Internal Server Error";
        varDumpAdmin("MESSAGEM ERRO");
        varDumpAdmin($this->messagePNCP);
        //return existeStr1NaStr2PHP($str, $this->messagePNCP);
        return $str == $this->messagePNCP;
    }
    
    
}