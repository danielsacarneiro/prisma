<?php
include_once(caminho_lib."voentidade.php");
include_once (caminho_util."bibliotecaFuncoesPrincipal.php");


class stdClassPublicacaoTCE extends stdClassManterSistemasExternos{
    static $nmSTD = "stdClassPublicacaoTCE";
    
    public $isUJInativa = false;
    
    function __construct($ret){
        parent::__construct($ret);
        $this->funcao = constantes::$CD_FUNCAO_PUBLICAR_TCE;
    }
    
}

class stdClassConsultaProcessoContratacaoTCE extends stdClassPublicacaoTCE{
    static $nmSTD = "stdClassConsultaProcessoContratacaoTCE";
    
    public ?int $id = null;    
    public ?int $estagioId=null;
    public ?string $unidadeJurisdicionada=null;
    //a '?' permite a inicializacao como null de um atributo tipado
    public ?string $unidadeOrcamentaria = null;
    public ?bool $orgaoDemandanteDiferente = null;
    public ?string $orgaoDemandante = null;
    public ?int $regramentoId=null;
    public ?int $modalidadeId= null;
    public ?string $numero= null;
    public ?int $ano = null;
    public ?string $numeroModalidade= null;
    public ?int $anoModalidade= null;
    public ?string $processoAdministrativo= null;
    public ?bool $srp= null;
    public ?string $comissaoContratacao= null;
    public ?array $agenteContratacao= null;
    public ?string $objetoConformeEdital= null;
    public ?int $naturezaId= null;
    public ?int $classificacaoId = null;
    public ?string $dataPublicacao= null;
    public ?string $dataSessaoAbertura= null;
    public ?array $fontePublicacao= null;
    public ?string $linkOrigem= null;
    public ?int $regimeExecucaoId = null;
    public ?int $criterioJulgamentoId= null;
    public ?int $fundamentacaoLegalId = null;
    public ?string $formaAgrupamento= null;
    public ?bool $orcamentoSigiloso = null;
    public ?string $justificativaSigilo = null;
    public ?bool $concessaoME_EPP = null;
    public ?bool $receita = null;
    public ?float $valorGlobal= null;
    public ?array $licitantes= null;
    
    public ?string $dataCadastro= null;
    public ?string $usuarioCadastro= null;
    public ?string $dataUltimaAtualizacao= null;
    public ?string $usuarioUltimaAtualizacao= null;
    
    public ?array $erros = null;
    public ?stdClassConsultaResultadoContratacaoTCE $stdClassResultadoContratacao= null;
    
    function __construct($ret) {
        parent::__construct($ret);
        $array = $this->licitantes;
        foreach ($array as $arraylote){
            $retorno[] = new stdClassLicitantesContratacaoTCE($arraylote);
        }
        $this->licitantes = $retorno;
    }
    
}

class stdClassLicitantesContratacaoTCE extends stdClassManterSistemasExternos{
    static $nmSTD = "stdClassLicitantesContratacaoTCE";
        
    public $statusHabilitacaoId;
    public $tipoLicitanteId;
    public $cnpj;
    public $cpf; 
    
    function getNumDoc() {
        $retorno = $this->cnpj;
        if(!isAtributoValido($retorno)){
            $retorno = $this->cpf;
        }
        return $retorno;
    }    
}


class stdClassConsultaResultadoContratacaoTCE extends stdClassPublicacaoTCE{  
    static $nmSTD = "stdClassConsultaResultadoContratacaoTCE";
    
    public $id;
    public $processoLicitatorioId;
    public $dataResultado;
    public $valorTotal;
    public ?array $lotes=null;
    public $usuarioCadastro;
    public $dataCadastro;
    public $usuarioUltimaAtualizacao;
    public $dataUltimaAtualizacao;
    public $erros;  
    
    function __construct($ret) {
        parent::__construct($ret);
        $array = $this->lotes;
        foreach ($array as $arraylote){
            $retorno[] = new stdClassLoteResultadoContratacaoTCE($arraylote);
        }
        $this->lotes = $retorno;
    }
    
    function getArrayJSONContratacao() {
        $codigoUnidadeCompradora = "1010";
        $tipoInstrumentoConvocatorioId = "1";
        $modalidadeId = "6";
        $modoDisputaId = "1";
        $numeroCompra = "0001";
        $anoCompra = 2023;
        $numeroProcesso = "1/2023";
        $objetoCompra = "Descrição do objeto da contratação";
        $informacaoComplementar = "";
        $srp = false;
        $dataAberturaProposta = "2022-07-21T08:00:00";
        $dataEncerramentoProposta = "2022-07-21T17:00:00";
        $amparoLegalId = "1";
        $linkSistemaOrigem = "url do sistema de origem para envio de proposta / lance";
        $linkProcessoEletronico = "url para página do sistema de controle de processos eletrônicos com os dados do processo desta contratação";
        $justificativaPresencial = "texto de justificativa pela escolha da modalidade presencial";        
        
        $colecaoAtributos = voentidade::getAtributosNaoEstaticos($this);
        //varDumpAdmin($ret);
        foreach ($colecaoAtributos as $idatributo){
            $retorno[$idatributo] = $this->$idatributo;
        }
        return $retorno;
    }    
}

class stdClassLoteResultadoContratacaoTCE extends stdClassManterSistemasExternos{
    public $id;
    public $numero;
    public $descricao;
    public $valorTotal;
    public ?array $itens = null;
    
    function __construct($ret) {
        parent::__construct($ret);
        $array = $this->itens;
        foreach ($array as $arrayitens){
            $retorno[] = new stdClassItemResultadoContratacaoTCE($arrayitens);
        }
        $this->itens = $retorno;
    }
    
}

class stdClassItemResultadoContratacaoTCE extends stdClassManterSistemasExternos{
    public $id;
    public $numero;
    public $tipoBeneficio;
    public $materialServico;
    public $fonteReferencia;
    public $dataReferencia;
    public $codigoReferencia;
    public $descricaoItem;
    public $unidadeMedida;
    public $quantidade;
    public $valorUnitario;
    public $valorTotal;
    public $bdi;
    public $indiceAtualizacao;
    public $situacao;
    public $tipoPessoa;
    public $niFornecedor;
    public $quantidadeHomologada;
    public $valorUnitarioHomologado;
    public $valorTotalHomologado;
    public $bdiHomologado;
    public $percentualHomologado;    
}

?>