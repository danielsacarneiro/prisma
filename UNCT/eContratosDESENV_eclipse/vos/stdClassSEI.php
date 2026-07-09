<?php
include_once(caminho_lib."voentidade.php");
include_once (caminho_util."bibliotecaFuncoesPrincipal.php");

class stdClassSEI extends stdClass{
    
    // ...............................................................
    // Funcoes ( Propriedades e mÃ©todos da classe )
                
    /**
     *
     * @param stdClass $ret
     */
    function __construct($ret) {
        //$colecaoAtributos = static::getColecaoAtributos();
        $colecaoAtributos = voentidade::getAtributosNaoEstaticos($this);
        //varDumpAdmin($colecaoAtributos);
        foreach ($colecaoAtributos as $idatributo){
            $this->$idatributo = $ret->$idatributo;
        }
    }
    
    /*static function getColecaoAtributos(){
        return voentidade::getAtributosEstaticos(static::class);
    }
    
    function getValorAtributo($nmAtributo){
        return $this->$nmAtributo;
    }
    
    function setValorAtributo($nmAtributo, $valor){
        return $this->$nmAtributo = $valor;
    }
    */
}
?>