<?php
include_once(caminho_lib."voentidade.php");
include_once (caminho_util."bibliotecaFuncoesPrincipal.php");

class stdClassArray extends stdClass{
    
    // ...............................................................
    // Funcoes ( Propriedades e mÃ©todos da classe )
                
    /**
     * Converte dois arrays em um objeto stdClass.
     * * @param array $valores Os valores que serão atribuídos.
     * @param array $nomes Os nomes dos atributos (chaves).
     * @return stdClass
     * @throws Exception Caso os arrays tenham tamanhos diferentes.
     */
    function __construct($valores=null)
    {
        $nomes = voentidade::getAtributosNaoEstaticos($this);
        $iscolecaovazia = isColecaoVazia($valores);
        
        // 1. Validar se os arrays podem ser combinados
        if (!$iscolecaovazia && count($valores) !== count($nomes)) {
            throw new Exception("Erro: O número de valores não coincide com o número de nomes de atributos.");
        }
        
        // 2. Combinar os arrays: $nomes tornam-se as chaves e $valores tornam-se os valores        
        foreach ($nomes as $indice => $nomeAtributo) {
            // Atribui o valor correspondente ao nome do atributo
            // Usamos {} para garantir que nomes com espaços ou acentos funcionem
            $valor = null;
            if(!$iscolecaovazia){
                $valor = $valores[$indice];
            }            
            $this->$nomeAtributo = $valor;
        }        
    }
    
}
?>