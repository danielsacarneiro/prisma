<?php
include_once(caminho_lib."voentidade.php");
include_once (caminho_util."bibliotecaFuncoesPrincipal.php");

class stdClassManterSistemasExternos extends stdClassSEI{
    
    public $cnpj;
    public ?int $ano = null;
    public $sequencial;
    public ?int $cdEndPoint = null;
    public $sqTermo;
    
    public ?string $funcao = null;
    public ?string $token = null;
    public ?array $registro = null;
    public ?array $json = null;
    
    public ?stdClassArquivoSistemasExternos $stdClassArquivo = null;
        
    function __construct($ret) {
        /*$colecaoAtributos = voentidade::getAtributosNaoEstaticos($this);
        foreach ($colecaoAtributos as $idatributo){
            $valor = $ret[$idatributo];
            if($valor != null){
                $this->$idatributo = $valor;
            }
        }*/
        
        $this->preencher($ret);
    }
    
    function getArrayJSON() {
        $colecaoAtributos = voentidade::getAtributosNaoEstaticos($this);
        //varDumpAdmin($ret);
        foreach ($colecaoAtributos as $idatributo){
            if(!in_array($idatributo, static::getColecaoAtributosForaJSON())){
                $retorno[$idatributo] = $this->$idatributo;
            }
        }
        return $retorno;
    }
    
    static function getColecaoAtributosForaJSON(){
        return array("registro", "funcao", "json", "token", "cdEndPoint", "cnpj", "ano", "sqTermo", "sequencial", "stdClassArquivo", "isUJInativa");
    }
    
    /**
     * Preenche os atributos da classe a partir de um JSON ou Array
     * @param array|object $dados
     */
    /*public function preencher($dados) {
        // Converte para array se for um objeto stdClass
        $dadosArray = (array) $dados;
        
        foreach ($dadosArray as $chave => $valor) {
            // Verifica se o atributo existe na classe antes de atribuir
            if (property_exists($this, $chave)) {
                $this->$chave = $valor;
            }
        }
    }*/
    
    public function preencher($dados) {
        // Converte para array se for um objeto stdClass
        $dadosArray = (array) $dados;
        
        foreach ($dadosArray as $chave => $valor) {
            // Verifica se o atributo existe na classe
            if (property_exists($this, $chave)) {
                $reflector = new ReflectionProperty($this, $chave);
                
                // Verifica se a propriedade NÃO é privada porque dá erro de execucao caso contrario
                /*if ($permiteAtribPrivado || !$reflector->isPrivate()) {
                    $this->$chave = $valor;
                }*/
                
                // Modifica o valor diretamente via Reflection, ignorando totalmente o bloqueio de visibilidade
                $reflector->setValue($this, $valor);
            }
        }
    }    
}

class stdClassArquivoSistemasExternos extends stdClassSEI{
    public ?string $idAtribTituloDocumento = null;
    public ?string $idAtribTipoDocumento = null;
    public ?string $idAtribArquivo = null;
    public ?string $idAtribDadosJSON = null;
    
    function __construct() {
        parent::__construct(null);
    }
}

?>