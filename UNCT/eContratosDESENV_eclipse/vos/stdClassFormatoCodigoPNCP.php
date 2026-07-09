<?php
include_once(caminho_lib."voentidade.php");
include_once (caminho_util."bibliotecaFuncoesPrincipal.php");

class stdClassFormatoCodigoPNCP extends stdClassArray{
    public $cnpj;
    public $categoria;
    public $ano;
    public $numero;
    
    public static function getSTDClassDeCodigo($codigo){
        $std = new stdClassFormatoCodigoPNCP(null);
        $array = getArrayDadosPorNumeroPNCP($codigo);
        $std->cnpj = $array[0];
        $std->categoria = $array[1];
        $std->numero = $array[2];
        $std->ano = $array[3];
        return $std;
    }
}
?>