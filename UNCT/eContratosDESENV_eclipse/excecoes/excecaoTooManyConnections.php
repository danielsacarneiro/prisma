<?php
/**
 * Define uma classe de exceção
 */
class excecaoTooManyConnections extends excecaoGenerica
{
    // Redefine a exceção de forma que a mensagem não seja opcional
    public function __construct($message = "", Exception $previous = null, $vo=null, $exibirtrace = true, $dbconexaoopcional=null) {
        
        $code = excecaoGenerica::$CD_EXCECAO_LIMITE_CONEXAO_ABERTA_EXCEDIDO;
        $str = "LIMITE CONEXÕES ABERTAS EXCECIDO.";
        $str = strtoupper(getTextoHTMLDestacado("<BR><BR>$str", "white"));
        if($vo != null){
            $str .= "<BR>|Num.Conexoes ATIVAS VO: " . $vo->dbprocesso->getQTDConexoesAbertas();
        }
        
        if($dbconexaoopcional != null){
            $str .= "<BR>|" . get_class($dbconexaoopcional);
            $str .= "<BR>|Num.Conexoes ATIVAS CONEXAO: " . $dbconexaoopcional->getQTDConexoesAbertas();
        }
        
        if($message != null && $message != ""){
            $str.= "<br>" . $message;
        }
                
        $str = $this->getFile() . " $str";
        
        // garante que tudo está corretamente inicializado
        parent::__construct($str, $code , $previous, $vo, $exibirtrace);
    }
    
}