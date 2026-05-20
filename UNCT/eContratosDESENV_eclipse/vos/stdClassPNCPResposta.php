<?php
include_once(caminho_lib."voentidade.php");
include_once (caminho_util."bibliotecaFuncoesPrincipal.php");

class stdClassPNCPResposta extends stdClassSEI{    
    public $timestamp;
    public $status;
    public $error;    
    public $message;
    public $path;
        
    static function getStdClassDeString($string, $levantarExcecao=true){        
        // Tenta decodificar o JSON para um stdClass
        $ret = json_decode($string);        
        // Validação básica para garantir que é um objeto válido
        if (json_last_error() !== JSON_ERROR_NONE) {
            // Caso a string venha com chaves/valores sem aspas no futuro,
            // aqui você poderia tratar ou lançar uma exceção.
            if($levantarExcecao){
                throw new excecaoGenerica("Erro ao decodificar JSON: " . json_last_error_msg());
            }else{
                return null;
            }
        }        
        return new stdClassPNCPResposta($ret);
    }    
}
?>