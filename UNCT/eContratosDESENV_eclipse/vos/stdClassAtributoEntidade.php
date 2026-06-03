<?php
include_once (caminho_util."bibliotecaFuncoesPrincipal.php");

class stdClassAtributoEntidade extends stdClass{
    
    /** deve ter o formato
     * $pArrayNmAtributos[voDemandaTramitacao::$nmAtrInCaracteristicas] = array("inCaracteristicas", dominioTpDadosSQL::$CD_TP_DADO_STRING, $incarac);
     */
    
    //ESTRUTURA SEI Andamento    
    public $nmAtributoEstatico;
    public $nmPropriedade = "";
    public $vlPropriedade = "";
    public $tpDado = "";
    public $isChave = false;
    public $qtdDigitos = null;
    
    /**
     *
     * @param string $nmAtributoEstatico
     * @param string $nmPropriedade VARIAVEL QUE CONTEM O VALOR DO ATRIBUTO
     * @param boolean $isChave
     * @param array $array
     */
    function __construct($nmAtributoEstatico, $nmPropriedade, $isChave, $array=null) {        
        $this->nmAtributoEstatico = $nmAtributoEstatico;
        $this->nmPropriedade = $nmPropriedade;
        $this->isChave = $isChave;
        if(isAtributoValido($array)){
            $this->tpDado = $array[0];
            $this->qtdDigitos = $array[1];
        }
    }
}

?>