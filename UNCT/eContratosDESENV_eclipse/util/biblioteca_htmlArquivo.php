<?php
include_once 'bibliotecaFuncoesPrincipal.php';
include_once caminho . 'vendor/autoload.php'; // Se você instalou via Composer

use Smalot\PdfParser\Parser;

Class arquivo{

	var $nome = "";
	var $nomeSemExtensao = "";
	var $isPasta = false;
	var $dir = "";
	var $pastaPai = null;

	// ...............................................................
	// Funcoes ( Propriedades e metodos da classe )
	function __construct($nome, $indice, $pastaPai) {
		$this->pastaPai = $pastaPai;
		$this->nome = $nome;
		$this->indice = $indice;
		$this->nomeObj = "obj".$indice;
		$indicePonto = getIndiceBarraOuPonto($nome);
		if($indicePonto != null)
			$this->nomeSemExtensao =  substr($nmPasta,0,$indicePonto);
	}

}

Class pasta{
	
	static $IN_NAO_FILTRAR = 1;
	static $IN_FILTRAR_TODOS= 2;
	static $IN_FILTRAR_APENAS_PAI = 2;
	static $IN_FILTRAR_APENAS_FILHO = 3;

	var $nome = "";
	var $colecaoItens = "";
	var $isPasta = true;
	var $filtro; 
	var $cdControleConsulta = false;
	var $pathinfo;
	var $dir = "";
	var $indice = "";
	var $numTotalRegistros = 0;
	var $isExibir = false;
	
	var $pastaPai = null;
	
	static $barra = "\\\\";
	// ...............................................................
	// Funcoes ( Propriedades e metodos da classe )

	function __construct($nmPasta, $filtro, $indice, $pastaPai) {
		$this->nomeAExibir = str_replace(".", "_", $nmPasta);
		$this->nome = $nmPasta;
		//$this->nomeObj = $this->nomeAExibir.$indice;
		$this->nomeObj = "obj".$indice;
		$this->indice = $indice;
		
		$this->filtro = $filtro;
		$this->cdControleConsulta = self::$IN_FILTRAR_TODOS;
		$this->pastaPai = $pastaPai;
	}
	
	function setDir($caminho){
		$this->dir = $caminho;
		$this->pathinfo = pathinfo($this->dir);		
	}
	
	/*function getPasta(){
		return $this->pathinfo["dirname"];
		//return $this->dir;
	}*/
}

function getEnderecoArquivoCorreto($endereco){
	$linkDoc = str_replace ( dominioTpDocumento::$ENDERECO_DRIVE, dominioTpDocumento::$ENDERECO_DRIVE_HTML, $endereco );
	return $linkDoc;
	
}
function getNomeArquivoCorreto($nome){
	$linkDoc = str_replace ( dominioTpDocumento::$ENDERECO_DRIVE, "", $nome );
	return $linkDoc;

}
function incluirArquivo($nmMenuPai, $item){

	$nmclass = "'treelink'";
	$linkParametrosComplementares = "'','',false,'','',".$nmclass.",'', true";

	$javaScript = "'". getEnderecoArquivoCorreto($item->dir). pasta::$barra . $item->nome . "'";
		
	$objArquivo = "new Link('" . getNomeArquivoCorreto($item->nome) . "', " . $javaScript . " , $linkParametrosComplementares)";	
	//$objArquivo = "new LinkArquivo('" . $item->nome . "', " . $javaScript . " , false, ".$nmclass.")";

	echo $nmMenuPai->nomeObj . ".adicionarItem(" . $objArquivo . ");\n";
}

function criaMenu($item, $isMenuRaiz){	
	$menuRaiz = "";
	if($isMenuRaiz)
		$menuRaiz = ",true";
	
	$nomeAexibir = $item->dir;
	if($item->indice == 1)
		$nomeAexibir = $item->nome;

	echo $item->nomeObj . " = new Tree( '" .getNomeArquivoCorreto($nomeAexibir). "'" . $menuRaiz . ");\n";
	
}

function montarColecaoItens($pastaMenuPai){
	$indice = $pastaMenuPai->indice;
	
	//$pasta = dirname(__FILE__).'/files/a*.*';
	
	$pasta = $pastaMenuPai->dir."\\\*";
	$dir = new GlobIterator($pasta);
	//echo "alert('".$pasta."');";
	
	//$dir = new FilesystemIterator($pastaMenuPai->dir);	
	//$filtro = $pastaMenuPai->filtro;
	//$filter = new RegexIterator($dir, '/.(php|dat)$/');
	//$filter = new RegexIterator($dir, '/2d/');	
	
	$strFiltro = $pastaMenuPai->filtro;
	
	//echo "alert('$strFiltro');";

	$i = 0;
	$retorno = "";
	// atribui o valor de $dir para $file em loop
	foreach($dir as $file){
		
		//echo "alert('".$i."');";
		// verifica se o valor de $file é diferente de '.' ou '..'
		// e é um diretório (isDir)
		if ($file->isDir() || $file->isFile()){
			
			//foreach(glob("$pasta*.txt") as $arquivo)
			
			$dname = $file->getFilename();
			//$dname = $file->getPathname();
			//echo "alert('".$dname."');";

			//verifica se deve filtrar o nome dos filhos
			//se cdControleConsulta = true, ele nao filtra, traz todos
			//pega apenas os arquivos que satisfazem o filtro
			$isTrazer = true;
			$inFilhos = pasta::$IN_NAO_FILTRAR;
			
			if($pastaMenuPai->cdControleConsulta != pasta::$IN_NAO_FILTRAR){
				$isTrazer = ($strFiltro == null) || existeStr1NaStr2ComSeparador($dname, $strFiltro);
				
				if($pastaMenuPai->cdControleConsulta == pasta::$IN_FILTRAR_APENAS_FILHO){
					$isTrazer = $file->isDir() || ($file->isFile() && $isTrazer);
					$inFilhos = pasta::$IN_FILTRAR_APENAS_FILHO;
				} else if($pastaMenuPai->cdControleConsulta == pasta::$IN_FILTRAR_APENAS_PAI){
					//$isTrazer = $file->isFile() || ($file->isDir() && $isTrazer);
					$isTrazer = ($file->isDir() && $isTrazer);
					$inFilhos = pasta::$IN_NAO_FILTRAR;
				}
			}			
			
			if($isTrazer){
				//echo "alert('entrou no for');";
				//$item->isPasta = $file->isDir();
				//echo "alert('".$dname."');\n";
				
				$enderecoPasta = $pastaMenuPai->dir; 
				if ($file->isDir()){
					$item = new pasta($dname,$strFiltro, ++$indice, $pastaMenuPai);					
					//se o item foi encontrado, eh pq seus filhos devem ser considerados
					//mesmo que eles nao satisfacam o filtro
					//isto permite trazer os arquivos que nao satisfacam o filtro, mas pertencam ao pai que satisfacam
					$item->cdControleConsulta = $inFilhos;
					$item->setDir($enderecoPasta.pasta::$barra.$item->nome);
					
					//seta o valor para dizer que tem uma pasta (dai o indicador ser vazio)
					//mas mantem os indicadores anteriores
					//$pastaMenuPai->strValidacao = $pastaMenuPai->strValidacao + "";
					
					//echo "alert('".$item->getPasta()."');\n";
					
					montarColecaoItens($item);
					
				}else{
					$item = new arquivo($dname, ++$indice, $pastaMenuPai);
					$item->dir=$enderecoPasta;
					//o asterisco serve para dizer que a pasta pai deve ser exibida, pois tem conteudo valido 
					//$pastaMenuPai->strValidacao = $pastaMenuPai->strValidacao + CAMPO_SEPARADOR;
					//marcarPastaParaExibir($pastaMenuPai);
					contaQtdArquivosEExibe($pastaMenuPai);
				}
				
				$pastaMenuPai->colecaoItens[$i] = $item;
				$i++;
			}
		}
		
	}

}

function marcarPastaParaExibir($pasta){
	$pasta->isExibir = true;
	
	$pastaPai = $pasta->pastaPai;
	//vai marcar o pai se ele for diferente de nulo e se ainda nao tiver sido marcado
	if($pastaPai != null && !$pastaPai->isExibir){
		marcarPastaParaExibir($pastaPai);
	}
}

function contaQtdArquivosEExibe($pasta){
	$pasta->isExibir = true;
	$pasta->numTotalRegistros++;
	
	$pastaPai = $pasta->pastaPai;
	//vai marcar o pai se ele for diferente de nulo e se ainda nao tiver sido marcado
	if($pastaPai != null){
		contaQtdArquivosEExibe($pastaPai);
	}
}

function geraArvoreMenu($pastaMenuPai){	
	montarColecaoItens($pastaMenuPai);
	geraArvoreEmDefinitivo($pastaMenuPai);
}

function geraArvoreEmDefinitivo($pastaMenuPai){
	
	$colecao = $pastaMenuPai->colecaoItens;
	if (is_array($colecao)){
		$tamanho = sizeof($colecao);
	}
	else {
		$tamanho = 0;
	}

	for ($i=0;$i<$tamanho;$i++) {
		$item = $colecao[$i];

		if($item->isPasta){
			if($item->isExibir){
				criaMenu($item, false);
				echo $pastaMenuPai->nomeObj . ".adicionarItem(" . $item->nomeObj . ");\n";
			}
			geraArvoreEmDefinitivo($item);				
		}
		else{
			incluirArquivo($pastaMenuPai, $item);
		}
	}

}

//Essa função gera um valor de String aleatório do tamanho recebendo por parametros
function randString($size){
	//String com valor possíveis do resultado, os caracteres pode ser adicionado ou retirados conforme sua necessidade
	$basic = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';

	$return= "";

	for($count= 0; $size > $count; $count++){
		//Gera um caracter aleatorio
		$return.= $basic[rand(0, strlen($basic) - 1)];
	}

	return $return;
}

function localizarArquivosPorPasta($enderecoPasta, $nmArquivo){
	$arquivos = array();
	
	$iterator = new FileSystemIterator($enderecoPasta);
	foreach ($iterator as $file) {	
		$filename = $file->getRealpath();	
		//if (strpos($filename, $termo) !== false) {
		if (existeStr1NaStr2($nmArquivo, $filename)) {
			$arquivos[] = $filename;
		}
	}
	
	return $arquivos;
}

function acharArquivos($dir, $strFiltro) {

	$pasta = $dir . "\\\*";
	$dir = new GlobIterator ( $pasta );
	
	$i = 0;
	// atribui o valor de $dir para $file em loop
	foreach ( $dir as $file ) {
	//foreach(glob("$dir*.pdf") as $file){
//		echo $dname = $file->getFilename ();
		
		if ($file->isDir ()) {
			$dname = $file->getFilename ();
			$pastaTemp = "$pasta\\$dname\\\*";
			$retorno = acharArquivos($pastaTemp, $strFiltro);
			// foreach(glob("$pasta*.txt") as $arquivo)
			//echo $dname = $file->getFilename ();
			//$i++;
		}else if($file->isFile ()){
			$dname = $file->getFilename ();
			if(existeStr1NaStr2($strFiltro, $dname)){
				$retorno = $file;				
			}
			
		}

	}
	
	return $retorno;
}

/*$url = $_SERVER["PHP_SELF"];
if(preg_match("class.Upload.php", "$url"))
{
	header("Location: ../index.php");
}*/

class Upload {
	var $tipo;
	var $nome;
	var $tamanho;
	
	function Upload() {
		// Criando objeto
	}
	
	function UploadArquivo($pArray) {
		$retorno = false;
		$arquivo = $pArray[0];
		$tipos = $pArray[1];
		$pastaDestino = $pArray[2];
		$idArquivo = $pArray[3];
		$ignorarSeArquivoExistir = getAtributoComoBooleano($pArray[4], null);
		//$voDoc = $pArray[4];
		
		/*if($pastaDestino == null){
			$pastaDestino = caminho_documentos . "SemDestino/";
		}*/
		
		//varDumpAdmin("teste");
		if ($arquivo != null && isUpLoadValido($idArquivo)) {
			$arquivoPermitido = false;
			$nomeOriginal = $arquivo["name"];
			$nomeFinal = $arquivo[voDocumento::$ID_REQ_NM_FILE_UPLOAD];
			$nomeTemporario = $arquivo ["tmp_name"];

			//$nomeFinal = md5 ( $nomeOriginal . date ( "dmYHis" ) );
			/*$arrayExtensao = explode(".", $nomeFinal);
			$tipo = strtolower($arrayExtensao[sizeof($arrayExtensao)-1]);*/
			$tipo = getExtensaoArquivo($nomeFinal);			
			$extensaoOriginal = getExtensaoArquivo($nomeOriginal);
			if ($extensaoOriginal != $tipo) {
				throw new excecaoFalhaUpload("A extensão do nome do arquivo é diferente daquela do arquivo selecionado: '$extensaoOriginal' x '$tipo'.". "<br>$nomeOriginal|$nomeFinal" );
			}
				
			$tamanho = $arquivo ["size"];
			for($i = 0; $i <= count ( $tipos ); $i ++) {
				if ($tipos [$i] == $tipo) {
					$arquivoPermitido = true;
					break;
				}
			}
			
			if (!$arquivoPermitido) {
				throw new excecaoFalhaUpload("Extensão de arquivo não permitido: '$tipo'.");
			}
			
			try{				
				/* VERIFICO A PASTA DESTINO, SE ELA NÃO EXISTIR, CRIO A PASTA */
				if(!file_exists($pastaDestino)) {
					mkdir($pastaDestino, 0777, true);
				}
				
				//echoo("antes de move: $nomeTemporario | $pastaDestino$nomeFinal");
				$nmArquivoCompletoFinal = $pastaDestino. $nomeFinal;
				if(file_exists($nmArquivoCompletoFinal)) {
					throw new excecaoFalhaUpload("Arquivo existente na pasta destino: '$nmArquivoCompletoFinal'.");
				}
				
				// Mude para uma lógica que aceita ambos (Upload Real ou Arquivo Simulado):
				if (is_uploaded_file($nomeTemporario)) {
				    $retorno = move_uploaded_file ( $nomeTemporario, $nmArquivoCompletoFinal);
				} else {
				    throw new excecaoGenerica("CAAAAAAALMA DOC");
				    // Se for o seu arquivo simulado local, copia normalmente
				    $retorno = copy ( $nomeTemporario, $nmArquivoCompletoFinal);
				}				
				
			}catch(Exception $excecaoGeral){
				throw new excecaoFalhaUpload("Erro ao mover arquivo para a pasta definitiva|" . $excecaoGeral->getMessage());
			}
		}else{
			throw new excecaoFalhaUpload("Upload arquivo inválido.");
		}
		return $retorno;
	}	
	
}

/**
 * criado pra simular envio de arquivo por formulario ou copia de arquivo local
 * @author daniel.ribeiro
 *
 */
class ObjetoArquivo {
    private array $dados;
    private bool $ehUploadReal;
    
    /**
     * Construtor privado para forçar o uso dos métodos estáticos de criação.
     */
    private function __construct(array $dados, bool $ehUploadReal) {
        $this->dados = $dados;
        $this->ehUploadReal = $ehUploadReal;
    }
    
    /**
     * Cria o objeto a partir de um caminho local existente no servidor (Ex: XAMPP).
     */
    public static function criarDeCaminhoLocal(string $caminhoCompleto): ?self {
        if (!file_exists($caminhoCompleto)) {
            return null; // Arquivo não encontrado
        }
        
        $dados = [
                'name'     => basename($caminhoCompleto),
                'type'     => mime_content_type($caminhoCompleto),
                'tmp_name' => $caminhoCompleto,
                'error'    => UPLOAD_ERR_OK,
                'size'     => filesize($caminhoCompleto)
        ];
        
        return new self($dados, false);
    }
    
    /**
     * Cria o objeto a partir do $_FILES de um formulário HTML.
     */
    public static function criarDeFormulario(string $idArquivo): ?self {
        if (!isset($_FILES[$idArquivo]) || $_FILES[$idArquivo]['error'] !== UPLOAD_ERR_OK) {
            return null; // Upload falhou ou não existe
        }
        
        return new self($_FILES[$idArquivo], true);
    }
    
    // Métodos Getters para expor as propriedades do arquivo
    public function getNome(): string { return $this->dados['name']; }
    public function getTipo(): string { return $this->dados['type']; }
    public function getCaminhoAtual(): string { return $this->dados['tmp_name']; }
    public function getTamanho(): int { return $this->dados['size']; }
    
    /**
     * Copia ou move o arquivo para o destino final no servidor de forma transparente.
     *
     * @param string $caminhoDestino Caminho completo final (ex: /var/www/uploads/doc.pdf)
     * @return bool Sucesso ou falha na operação
     */
    public function salvarEm(string $caminhoDestino): bool {
        // Garante que a pasta de destino exista
        $diretorio = dirname($caminhoDestino);
        if (!is_dir($diretorio)) {
            mkdir($diretorio, 0755, true);
        }
        
        // Se veio do formulário, usa a função de upload obrigatória do PHP
        if ($this->ehUploadReal) {
            return move_uploaded_file($this->getCaminhoAtual(), $caminhoDestino);
        }
        
        // Se veio de um caminho local (ex: PNCP/teste.pdf), faz a cópia comum
        return copy($this->getCaminhoAtual(), $caminhoDestino);
    }
}

function removeArquivo($enderecoArquivo) {	
	//var_dump($arquivo);
	if (isAtributoValido($enderecoArquivo)) {
			if(!file_exists($enderecoArquivo)) {
				throw new excecaoArquivoInexistente("Arquivo '$enderecoArquivo' inexistente.");				
			}
			
			$retorno = unlink($enderecoArquivo);
			if(!$retorno){
				throw new excecaoGenerica("Não foi possível deletar o arquivo '$enderecoArquivo'.");
			}		
	}else{
		throw new excecaoAtributoInvalido("Arquivo vazio.");
	}
	return $retorno;	
}

/*function copiarArquivo($arquivo_origem, $arquivo_destino){
	$retorno = false;
	if(file_exists($arquivo_destino)) {
			throw new excecaoFalhaUpload("Arquivo existente na pasta destino: '$arquivo_destino'.");
	}
	$retorno = copy($arquivo_origem, $arquivo_destino); 
	if ($retorno){
		echo "Arquivo copiado com Sucesso.";
	}else{
		echo "Erro ao copiar arquivo.";
	}	
	
	return $retorno;
}*/

function makeDir($path){
	return is_dir($path) || mkdir($path);
}

function isArquivoUpLoadSelecionado($idArquivo){
	$arquivo = $_FILES[$idArquivo];	
	return $arquivo != null && isAtributoValido($arquivo[voDocumento::$ID_FILE_UPLOAD_ORIGINAL]);
}

function isUpLoadValido($idArquivo=null, $levantaExcecao = true){
    $retorno = false;    
    try{
        $ref = getArquivoUpLoadValidoArray($idArquivo, $levantaExcecao)[0];    
    }catch (Exception $ex){        
        //throw new excecaoGenerica("CAAAAAAALMA '$levantaExcecao'");
        if($levantaExcecao){
            throw $ex;
        }
    }        
    if(!is_null($ref)){
        $retorno = $ref;
    }
    return $retorno;	
}

function getArquivoUpLoadValidoArray($idArquivo=null, $levantaExcecao = true){
	//var_dump($idArquivo);
	try{
		if(!isAtributoValido($idArquivo)){
			$idArquivo = voDocumento::$ID_REQ_FILE_UPLOAD;
		}
		
		// 1. Detecta se o arquivo estourou o limite máximo de POST do servidor (php.ini)
		if ($_SERVER['REQUEST_METHOD'] === 'POST' && empty($_POST) && empty($_FILES)) {
		    throw new Exception("O arquivo enviado é muito grande! Ele excede o limite máximo permitido pelo servidor.");
		}
		
		if (!isset($_FILES[$idArquivo])) {
		    throw new excecaoArquivoInexistente(dominioFalhaUpload::$DS_UPLOAD_ERR_NO_FILE);
		}
		
		$arquivo = $_FILES[$idArquivo];
		
		// Cenário A: O arquivo estourou o limite do servidor (php.ini)
		if ($arquivo['error'] === UPLOAD_ERR_INI_SIZE) {
		    throw new excecaoArquivoInexistente("Tamanho do arquivo está acima do limite permitido.");
		}
		
		/**
		 * PARA ALTERAR O TAMANHO MAXIMO, OBSERVAR ESSAS VARIAVES EM PHP.INI
		 * ; 1. O tamanho máximo permitido para UM único arquivo
            upload_max_filesize = 12M
            
            ; 2. O tamanho máximo permitido para o formulário INTEIRO (deve ser MAIOR ou IGUAL ao de cima)
            post_max_size = 12M
            
            ; 3. O limite de memória que o script pode gastar (deve ser MAIOR ou IGUAL ao post_max_size)
            memory_limit = 128M
		 */
		
		$tamMaxMB = 12; //em MB
		$limiteMaximoBytes = $tamMaxMB * 1024 * 1024; 
		// Cenário B: O arquivo passou do limite que VOCÊ definiu no sistema
		if ($arquivo['size'] > $limiteMaximoBytes) {
		    throw new excecaoArquivoInexistente("O arquivo excede o tamanho máximo permitido de $tamMaxMB MB. Comprima-o e tente novamente.");
		}
		
		// Cenário C: O usuário não selecionou nenhum arquivo
		if ($arquivo['error'] === UPLOAD_ERR_NO_FILE) {
		    throw new excecaoArquivoInexistente("Por favor, selecione um arquivo antes de enviar.");
		}
		
		
		/*$tamMaxBytes = 10485760; //em bytes
		$tam = filesize($arquivo[voDocumento::$ID_FILE_UPLOAD_TEMP]);		
		
		if($tam === false || $tam <= 0){
			throw new excecaoFalhaUpload("Erro na validação do tamanho do arquivo. Contate o suporte. TAM: $tam");
		}
		
		if($tam > $tamMaxBytes){	
			throw new excecaoFalhaUpload("Tamanho MÁXIMO de $tamMaxMB MB excedido. Comprima o arquivo e tente novamente.");
		}*/	
		
		$cdErro = $arquivo["error"];
		if(isAtributoValido($cdErro) && $cdErro != dominioFalhaUpload::$CD_UPLOAD_ERR_OK && $cdErro != dominioFalhaUpload::$CD_UPLOAD_ERR_NO_FILE){
			
			if($cdErro == dominioFalhaUpload::$CD_UPLOAD_ERR_INI_SIZE){
				$msg = "<br>Temporariamente, o documento deve ser transferido na forma antiga.";			
			}
			
			throw new excecaoFalhaUpload(dominioFalhaUpload::getDescricao($cdErro) . "|Código upload retornado: $cdErro.$msg");
		}
		
		$retorno[] = isAtributoValido($arquivo ["tmp_name"]) && isAtributoValido($arquivo ["name"]);
		$retorno[] = $arquivo;
		
	}catch(Exception $ex){
		if($levantaExcecao){
			throw $ex;
		}	
	}
		
	return $retorno; 
}

function  getExtensaoArquivo($nmArquivo){
	$arrayExtensao = explode(".", $nmArquivo);
	$tipo = strtolower($arrayExtensao[sizeof($arrayExtensao)-1]);
	return $tipo;
}

class FileFilter {

	private $diretorio;
	private $filtro;

	public function __construct($diretorio, $filtro) {

		$this->diretorio = $diretorio;
		$this->filtro = $filtro;

	}

	public function showFiles() {
		$pasta = str_replace(dominioTpDocumento::$ENDERECO_DRIVE, dominioTpDocumento::$ENDERECO_DRIVE_HTML, $this->diretorio);

		$dir = new DirectoryIterator($pasta);
		$filtro = $this->filtro;
		echoo($filtro);
		echo "pasta $dir" . $pasta;
		$filtro = new RegexIterator($dir, "/^". $this->filtro . "/");//  '/^test/'

		foreach ($filtro as $arquivo)  {
			var_dump($arquivo);
			;
		}

	}
}

/**
 * Lê um arquivo PDF enviado via formulário e tenta extrair seu conteúdo de texto.
 * Realiza validações básicas de upload e tipo de arquivo.
 *
 * @param array $arquivo_upload O array $_FILES para um único arquivo (ex: $_FILES['meu_pdf']).
 * @return string|false O conteúdo de texto do PDF ou false em caso de erro ou validação falha.
 */
function lerPdfDeUploadEExibirConteudoTexto(array $arquivo_upload){
    // --- 1. Validação Básica do Upload ---
    if (!isset($arquivo_upload['error']) || is_array($arquivo_upload['error'])) {
        $log .=  "Erro de upload: Parâmetros inválidos.\n";
        $valido = false;
    }
    
    switch ($arquivo_upload['error']) {
        case UPLOAD_ERR_OK: // Sem erro de upload
            break;
        case UPLOAD_ERR_NO_FILE:
            $log .=  "Erro de upload: Nenhum arquivo enviado.\n";
            $valido = false;
        case UPLOAD_ERR_INI_SIZE:
        case UPLOAD_ERR_FORM_SIZE:
            $log .=  "Erro de upload: Arquivo excedeu o tamanho máximo permitido.\n";
            $valido = false;
        default:
            $log .=  "Erro de upload desconhecido: " . $arquivo_upload['error'] . "\n";
            $valido = false;
    }
    
    // --- 2. Validação do Tipo de Arquivo (MIME Type) ---
    // É importante validar o tipo MIME para segurança.
    // mime_content_type() é mais confiável que $_FILES['type']
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime_type = $finfo->file($arquivo_upload['tmp_name']);
    
    if ($mime_type !== 'application/pdf') {
        $log .=  "Erro: O arquivo enviado não é um PDF. Tipo detectado: " . htmlspecialchars($mime_type) . "\n";
        $valido = false;
    }
    
    // --- 3. Processamento do PDF usando o caminho temporário ---
    $caminhoTemporarioPdf = $arquivo_upload['tmp_name'];
    
    try {
        $parser = new Parser();
        $pdf    = $parser->parseFile($caminhoTemporarioPdf);
        
        $text = $pdf->getText(); // Extrai todo o texto do PDF
        
        // Opcional: extrair metadados (para exibir no terminal ou log)
        $details = $pdf->getDetails();
        $text .=  "--- Metadados do PDF ---\n";
        foreach ($details as $key => $value) {
            $text .=  ucfirst(str_replace('_', ' ', $key)) . ": " . htmlspecialchars($value) . "\n";
        }
        $text .=  "------------------------\n\n";
        
        $valido = $text;
        
    } catch (\Exception $e) {
        $log .=  "Erro ao processar o PDF com Smalot/PdfParser: " . $e->getMessage() . "\n";
        $valido = false;
    }    
    
    //throw new excecaoGenerica($valido);
    
    return $valido;    
}

/**
 * Lê um arquivo PDF e tenta extrair seu conteúdo de texto.
 *
 * @param string $caminhoArquivoPdf O caminho completo para o arquivo PDF.
 * @return string|false O conteúdo de texto do PDF ou false em caso de erro.
 */
function lerPdfEExibirConteudoTexto(string $caminhoArquivoPdf){
    if (!file_exists($caminhoArquivoPdf)) {
        $log .=  "Erro: O arquivo PDF não foi encontrado no caminho: " . htmlspecialchars($caminhoArquivoPdf) . "\n";
        $valido = false;
    }
    
    try {
        //$parser = new \Smalot\PdfParser\Parser();
        $parser = new Parser();
        $pdf    = $parser->parseFile($caminhoArquivoPdf);
        
        $text = $pdf->getText(); // Extrai todo o texto do PDF
        
        // Opcional: extrair metadados (autor, título, etc.)
        $details = $pdf->getDetails();
        $text .=  "--- Metadados do PDF ---\n";
        foreach ($details as $key => $value) {
            $text .=  ucfirst(str_replace('_', ' ', $key)) . ": " . $value . "\n";
        }
        $text .=  "------------------------\n\n";
        
        $valido = $text;
        
    } catch (\Exception $e) {
        $log .=  "Erro ao processar o PDF: " . $e->getMessage() . "\n";
        $valido = false;
    }
    
    return $valido;
}

/**
* Lê o conteúdo de um arquivo e o retorna como uma string.
*
* @param string $caminhoDoArquivo O caminho completo ou relativo para o arquivo.
* @return string|false O conteúdo do arquivo como string em caso de sucesso, ou false em caso de falha.
* Retorna false se o arquivo não existir, não tiver permissão de leitura,
* ou houver qualquer outro erro na leitura.
*/
function lerConteudoArquivoLocal(string $caminhoDoArquivo){
    return lerConteudoArquivoLocalArray($caminhoDoArquivo)[0];
}
function lerConteudoArquivoLocalArray(string $caminhoDoArquivo): array {
    // Verifica se o arquivo existe e é legível
    if (!file_exists($caminhoDoArquivo)) {
        $log = "Erro: O arquivo não existe no caminho especificado: {$caminhoDoArquivo}";
        $conteudo= false;
    }
    
    if (!is_readable($caminhoDoArquivo)) {
        $log = "Erro: Não há permissão de leitura para o arquivo: {$caminhoDoArquivo}";
        $conteudo= false;
    }
    
    // Tenta ler o conteúdo do arquivo
    $conteudo = file_get_contents($caminhoDoArquivo);
    
    // Verifica se houve algum erro durante a leitura
    if ($conteudo === false) {
        $log = "Erro: Falha ao ler o conteúdo do arquivo: {$caminhoDoArquivo}";
        $conteudo= false;
    }
    
    return array($conteudo, $log);
}


/**
 * Baixa o conteúdo de uma URL e o retorna como uma string.
 * Ideal para arquivos remotos via HTTP/HTTPS.
 *
 * @param string $url O endereço completo do arquivo (URL).
 * @return string|false O conteúdo do arquivo como string em caso de sucesso, ou false em caso de falha.
 */
function lerConteudoArquivoWeb(string $url): string|false
{
    $ch = curl_init();
    
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true); // Retorna o conteúdo como string
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true); // Segue redirecionamentos
    curl_setopt($ch, CURLOPT_HEADER, 0);            // Não inclua cabeçalhos na saída
    
    // Opcional: Definir um timeout para a requisição de download
    curl_setopt($ch, CURLOPT_TIMEOUT, 60); // 60 segundos de timeout total
    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10); // 10 segundos para conectar
    
    $conteudo = curl_exec($ch);
    
    if (curl_errno($ch)) {
        $error_msg = curl_error($ch);
        error_log("Erro cURL ao baixar URL '{$url}': {$error_msg}");
        curl_close($ch);
        return false;
    }
    
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    if ($http_code !== 200) {
        error_log("Erro HTTP ao baixar URL '{$url}': Código {$http_code}. Conteúdo: " . substr($conteudo, 0, 200));
        curl_close($ch);
        return false;
    }
    
    curl_close($ch);
    return $conteudo;
}

/**
 * Extrai datas (DD/MM/AAAA), CNPJs, CPFs e valores financeiros (diferentes de zero) de um texto.
 *
 * @param string $text O texto a ser analisado.
 * @return array Um array associativo contendo as datas, CNPJs, CPFs e valores financeiros encontrados.
 */
function extrairDadosTexto(string $text): array
{
    $results = [
        'datas' => [],
        'cnpjs' => [],
        'cpfs' => [],
        'valores_financeiros' => [],
    ];

    // --- 1. Extrair Datas (Formato DD/MM/AAAA ou DD/MM/YY) ---
    // Padrão principal para DD/MM/AAAA
    preg_match_all('/\b(\d{1,2}\/\d{1,2}\/\d{4})\b/', $text, $matchesDatas4Digits);
    foreach ($matchesDatas4Digits[1] as $match) {
        $results['datas'][] = [
            'valor' => $match,
            'contexto' => 'Data DD/MM/AAAA'
        ];
    }

    // Padrão para DD/MM/YY
    preg_match_all('/\b(\d{1,2}\/\d{1,2}\/\d{2})\b/', $text, $matchesDatas2Digits);
    foreach ($matchesDatas2Digits[1] as $match) {
        // Opcional: Se quiser converter YY para AAAA aqui, pode fazer
        $results['datas'][] = [
            'valor' => $match,
            'contexto' => 'Data DD/MM/YY'
        ];
    }

    // Caso específico: "1207/07/2022" -> extrair "07/07/2022"
    preg_match_all('/\d{1,3}(\d{2}\/\d{2}\/\d{4})/', $text, $matchesEmbeddedDates);
    foreach ($matchesEmbeddedDates[1] as $match) {
        $results['datas'][] = [
            'valor' => $match,
            'contexto' => 'Data embutida'
        ];
    }

    // Remover duplicatas de datas e garantir formato DD/MM/AAAA final se necessário (opcional)
    $uniqueDates = [];
    foreach ($results['datas'] as $dateArr) {
        $dateValue = $dateArr['valor'];
        // Se a data está em DD/MM/YY, e você quer padronizar para AAAA
        if (preg_match('/^\d{1,2}\/\d{1,2}\/\d{2}$/', $dateValue)) {
            // Assume século 2000 para anos <= current year, ou 1900 para anos > current year (ajuste conforme necessidade)
            $parts = explode('/', $dateValue);
            $year = (int)$parts[2];
            $currentYearLastTwoDigits = (int)date('y'); // Ex: 25 para 2025
            if ($year <= $currentYearLastTwoDigits) {
                $year = 2000 + $year;
            } else {
                $year = 1900 + $year;
            }
            $dateValue = sprintf('%02d/%02d/%04d', (int)$parts[0], (int)$parts[1], $year);
        }
        $uniqueDates[$dateValue] = ['valor' => $dateValue, 'contexto' => 'Data Padronizada'];
    }
    $results['datas'] = array_values($uniqueDates);


    // --- 2. Extrair CNPJs ---
    preg_match_all('/\b(\d{2}\.\d{3}\.\d{3}\/\d{4}\-\d{2})\b/', $text, $matchesCnpjs);
    foreach ($matchesCnpjs[1] as $match) {
        $results['cnpjs'][] = [
            'valor' => $match,
            'contexto' => 'CNPJ'
        ];
    }

    // --- 3. Extrair CPFs ---
    preg_match_all('/\b(\d{3}\.\d{3}\.\d{3}\-\d{2})\b/', $text, $matchesCpfs);
    foreach ($matchesCpfs[1] as $match) {
        $results['cpfs'][] = [
            'valor' => $match,
            'contexto' => 'CPF'
        ];
    }

    // --- 4. Extrair Valores Financeiros (diferentes de zero) ---
    // Padrão para valores com ponto como separador de milhar e vírgula como decimal (XX.XXX,YY)
    // ou apenas com vírgula como decimal (XX,YY)
    preg_match_all('/\b(\d{1,3}(?:\.\d{3})*(?:,\d{2})?|\d+(?:,\d{2}))\b/', $text, $matchesValores);
    $foundValues = []; // Usar um array temporário para filtrar
    foreach ($matchesValores[1] as $match) {
        // Normalizar o valor para comparação numérica (substituir '.' por '' e ',' por '.')
        $normalizedValue = str_replace('.', '', $match); // Remove ponto de milhar
        $normalizedValue = str_replace(',', '.', $normalizedValue); // Troca vírgula por ponto decimal

        // Converte para float para comparação
        $floatValue = (float)$normalizedValue;

        // Verifica se é um valor financeiro potencial e se é diferente de zero
        // E tenta evitar CNPJs/CPFs que podem ser pegos pela regex de valor genérica
        if (
            $floatValue != 0.00 && // Diferente de zero
            (strpos($match, ',') !== false || strpos($match, '.') !== false) && // Deve ter separador de milhar/decimal
            !in_array($match, array_column($results['cnpjs'], 'valor')) && // Não é um CNPJ já encontrado
            !in_array($match, array_column($results['cpfs'], 'valor')) // Não é um CPF já encontrado
        ) {
            $foundValues[] = [
                'valor' => $match,
                'valor_numerico' => $floatValue, // Adiciona o valor numérico para referência
                'contexto' => 'Valor Monetário'
            ];
        }
    }
    // Remover duplicatas de valores
    $results['valores_financeiros'] = array_values(array_unique($foundValues, SORT_REGULAR));


    return $results;
}

function extrairDadosTextoExtra(string $text): array
{
    $results = [
            'datas' => [],
            'cnpjs' => [],
            'cpfs' => [],
            'valores_financeiros' => [],
            'numeros_empenho' => [], // <-- Nova chave para números de empenho
            'unidades_gestoras' => [], // <-- Nova chave para unidades gestoras
    ];
    
    // --- 1. Extrair Datas (Formato DD/MM/AAAA ou DD/MM/YY) ---
    // Padrão principal para DD/MM/AAAA
    preg_match_all('/\b(\d{1,2}\/\d{1,2}\/\d{4})\b/', $text, $matchesDatas4Digits);
    foreach ($matchesDatas4Digits[1] as $match) {
        $results['datas'][] = [
                'valor' => $match,
                'contexto' => 'Data DD/MM/AAAA'
        ];
    }
    
    // Padrão para DD/MM/YY
    preg_match_all('/\b(\d{1,2}\/\d{1,2}\/\d{2})\b/', $text, $matchesDatas2Digits);
    foreach ($matchesDatas2Digits[1] as $match) {
        $results['datas'][] = [
                'valor' => $match,
                'contexto' => 'Data DD/MM/YY'
        ];
    }
    
    // Caso específico: "1207/07/2022" -> extrair "07/07/2022"
    preg_match_all('/\d{1,3}(\d{2}\/\d{2}\/\d{4})/', $text, $matchesEmbeddedDates);
    foreach ($matchesEmbeddedDates[1] as $match) {
        $results['datas'][] = [
                'valor' => $match,
                'contexto' => 'Data embutida'
        ];
    }
    
    // Remover duplicatas de datas e garantir formato DD/MM/AAAA final se necessário (opcional)
    $uniqueDates = [];
    foreach ($results['datas'] as $dateArr) {
        $dateValue = $dateArr['valor'];
        // Se a data está em DD/MM/YY, e você quer padronizar para AAAA
        if (preg_match('/^\d{1,2}\/\d{1,2}\/\d{2}$/', $dateValue)) {
            $parts = explode('/', $dateValue);
            $year = (int)$parts[2];
            $currentYearLastTwoDigits = (int)date('y'); // Ex: 25 para 2025 (Jun 20, 2025)
            if ($year <= $currentYearLastTwoDigits) {
                $year = 2000 + $year;
            } else {
                $year = 1900 + $year;
            }
            $dateValue = sprintf('%02d/%02d/%04d', (int)$parts[0], (int)$parts[1], $year);
        }
        $uniqueDates[$dateValue] = ['valor' => $dateValue, 'contexto' => 'Data Padronizada'];
    }
    $results['datas'] = array_values($uniqueDates);
    
    
    // --- 2. Extrair CNPJs ---
    preg_match_all('/\b(\d{2}\.\d{3}\.\d{3}\/\d{4}\-\d{2})\b/', $text, $matchesCnpjs);
    foreach ($matchesCnpjs[1] as $match) {
        $results['cnpjs'][] = [
                'valor' => $match,
                'contexto' => 'CNPJ'
        ];
    }
    
    // --- 3. Extrair CPFs ---
    preg_match_all('/\b(\d{3}\.\d{3}\.\d{3}\-\d{2})\b/', $text, $matchesCpfs);
    foreach ($matchesCpfs[1] as $match) {
        $results['cpfs'][] = [
                'valor' => $match,
                'contexto' => 'CPF'
        ];
    }
    
    // --- 4. Extrair Valores Financeiros (diferentes de zero) ---
    // Padrão para valores com ponto como separador de milhar e vírgula como decimal (XX.XXX,YY)
    // ou apenas com vírgula como decimal (XX,YY)
    preg_match_all('/\b(\d{1,3}(?:\.\d{3})*(?:,\d{2})?|\d+(?:,\d{2}))\b/', $text, $matchesValores);
    $foundValues = []; // Usar um array temporário para filtrar
    foreach ($matchesValores[1] as $match) {
        // Normalizar o valor para comparação numérica (substituir '.' por '' e ',' por '.')
        $normalizedValue = str_replace('.', '', $match); // Remove ponto de milhar
        $normalizedValue = str_replace(',', '.', $normalizedValue); // Troca vírgula por ponto decimal
        
        // Converte para float para comparação
        $floatValue = (float)$normalizedValue;
        
        // Verifica se é um valor financeiro potencial e se é diferente de zero
        // E tenta evitar CNPJs/CPFs que podem ser pegos pela regex de valor genérica
        if (
                $floatValue != 0.00 && // Diferente de zero
                (strpos($match, ',') !== false || strpos($match, '.') !== false) && // Deve ter separador de milhar/decimal
                !in_array($match, array_column($results['cnpjs'], 'valor')) && // Não é um CNPJ já encontrado
                !in_array($match, array_column($results['cpfs'], 'valor')) // Não é um CPF já encontrado
                ) {
                    $foundValues[] = [
                            'valor' => $match,
                            'valor_numerico' => $floatValue, // Adiciona o valor numérico para referência
                            'contexto' => 'Valor Monetário'
                    ];
                }
    }
    // Remover duplicatas de valores
    $results['valores_financeiros'] = array_values(array_unique($foundValues, SORT_REGULAR));
    
    // --- 5. Extrair Números de Empenho (Formato AAAA NE XXXXXX) ---
    // Ex: 2025NE000006
    // Padrão: 4 dígitos (ano), seguido por "NE", seguido por 6 dígitos
    preg_match_all('/\b(\d{4}NE\d{6})\b/i', $text, $matchesEmpenhos); // `i` para case-insensitive (ne/NE)
    foreach ($matchesEmpenhos[1] as $match) {
        $results['numeros_empenho'][] = [
                'valor' => strtoupper($match), // Padroniza para maiúsculas (ex: 2025NE000006)
                'contexto' => 'Número de Empenho'
        ];
    }
    // Opcional: Remover duplicatas de números de empenho
    $results['numeros_empenho'] = array_values(array_unique($results['numeros_empenho'], SORT_REGULAR));
    
    
    // --- 6. Extrair Unidades Gestoras (Formato 6 dígitos numéricos, ex: 150101 ou 150110) ---
    // Padrão: 6 dígitos numéricos.
    // Cuidado para não pegar números aleatórios de 6 dígitos que não sejam UG.
    // Podemos refinar se houver um contexto específico (ex: "UG: 123456" ou lista de UGs válidas).
    // Por enquanto, usaremos um padrão que tenta ser genérico mas específico o suficiente.
    preg_match_all('/\b(\d{6})\b/', $text, $matchesUG);
    $foundUGs = [];
    foreach ($matchesUG[1] as $match) {
        // Você pode adicionar validações adicionais aqui se tiver uma lista de UGs válidas,
        // ou se souber que elas sempre aparecem após certas palavras-chave (ex: "UG ", "Unidade Gestora: ").
        // Por exemplo:
        // if (strpos($text, "UG " . $match) !== false || strpos($text, "Unidade Gestora " . $match) !== false) {
        $foundUGs[] = [
                'valor' => $match,
                'contexto' => 'Unidade Gestora'
        ];
        // }
    }
    // Opcional: Remover duplicatas de unidades gestoras
    $results['unidades_gestoras'] = array_values(array_unique($foundUGs, SORT_REGULAR));
    
    
    return $results;
}


/**
 * Extrai apenas valores monetários (no formato brasileiro, não nulos, e que, se iniciam com '0', são menores que 1) de um texto.
 * Permite desconsiderar CNPJs específicos fornecidos.
 *
 * @param string $text O texto a ser analisado.
 * @param array $cnpjsParaDesconsiderar Um array de strings com CNPJs a serem desconsiderados no retorno.
 * @return array Um array de arrays associativos, cada um representando um valor monetário encontrado.
 */
function extrairDadosTextoSemZero(string $text, array $cnpjsParaDesconsiderar = []): array
{
    $valores_financeiros_encontrados = [];
    
    // --- 1. Extrair CNPJs primeiro para poder desconsiderá-los ---
    preg_match_all('/\b(\d{2}\.\d{3}\.\d{3}\/\d{4}\-\d{2})\b/', $text, $matchesCnpjs);
    $cnpjsDoTexto = array_column($matchesCnpjs[1], 0);
    
    $todosCnpjsADesconsiderar = array_merge($cnpjsDoTexto, $cnpjsParaDesconsiderar);
    $todosCnpjsADesconsiderar = array_unique($todosCnpjsADesconsiderar);
    
    
    // --- 2. Extrair Valores Financeiros ---
    // Padrão mais estrito para valores monetários brasileiros (ponto para milhar, vírgula para decimal, com 2 casas decimais)
    // Ex: 1.234,56 ou 123,45
    preg_match_all('/\b(\d{1,3}(?:\.\d{3})*,\d{2})\b/', $text, $matchesValores);
    
    $foundValues = [];
    foreach ($matchesValores[1] as $match) {
        // Normalizar o valor para comparação numérica
        $normalizedValue = str_replace('.', '', $match);
        $normalizedValue = str_replace(',', '.', $normalizedValue);
        $floatValue = (float)$normalizedValue;
        
        $includeValue = false; // Flag para decidir se o valor deve ser incluído
        
        if (str_starts_with($match, '0')) {
            // Se o valor monetário inicia com '0', ele só é incluído se 0 < valor < 1
            if ($floatValue > 0 && $floatValue < 1) {
                $includeValue = true;
            }
            // Se for 0,00 ou outro valor inválido começando com zero, 'includeValue' permanece false
        } else {
            // Se o valor monetário NÃO inicia com '0', ele é incluído,
            // desde que seu valor numérico não seja zero (para garantir, embora a regex já ajude aqui)
            if ($floatValue != 0.00) {
                $includeValue = true;
            }
        }
        
        if ($includeValue) {
            $foundValues[] = [
                    'valor' => $match,
                    'valor_numerico' => $floatValue,
                    'contexto' => 'Valor Monetário'
            ];
        }
    }
    
    // --- 3. Filtrar valores financeiros que podem ser CNPJs a desconsiderar ---
    $filteredMonetaryValues = [];
    foreach ($foundValues as $val) {
        $isCnpjToExclude = false;
        if (in_array($val['valor'], $todosCnpjsADesconsiderar)) {
            $isCnpjToExclude = true;
        }
        
        if (!$isCnpjToExclude) {
            $filteredMonetaryValues[] = $val;
        }
    }
    
    $valores_financeiros_encontrados = array_values(array_unique($filteredMonetaryValues, SORT_REGULAR));
    
    return $valores_financeiros_encontrados;
}

function salvarPDFdeURL(string $url, string $caminhoPastaLocal, string $nomeArquivo): bool
{
    // Garante que o caminho da pasta local termina com uma barra
    $caminhoPastaLocal = rtrim($caminhoPastaLocal, '/') . '/';
    
    // Obtém o conteúdo do PDF da URL
    $conteudoPDF = @file_get_contents($url);
    
    // Verifica se o conteúdo foi obtido com sucesso
    if ($conteudoPDF === false) {
        // Se falhar, retorna falso indicando que não foi possível obter o PDF
        return false;
    }
    
    // Define o caminho completo do arquivo PDF
    $caminhoCompletoArquivo = $caminhoPastaLocal . $nomeArquivo . '.pdf';
    
    // Salva o conteúdo do PDF no arquivo local
    if (file_put_contents($caminhoCompletoArquivo, $conteudoPDF) === false) {
        // Se falhar ao salvar, retorna falso
        return false;
    }
    
    // Se tudo ocorreu bem, retorna verdadeiro
    return true;
}

function getCaminhoFisicoArquivo($caminhoAbsoluto, $nomeArquivo){
    return rtrim($caminhoAbsoluto, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $nomeArquivo;    
}

/**
 * Cria um arquivo com nome e conteúdo especificados.
 *
 * @param string $nomeArquivo O caminho/nome do arquivo (ex: 'pasta/arquivo.txt')
 * @param string $conteudo O conteúdo a ser gravado no arquivo
 * @return bool Retorna true se sucesso, false caso contrário
 */
function criarArquivo($caminhoAbsoluto, $nomeArquivo, $conteudo) {
    $retorno = false;
    // 1. Garante que o caminho não tenha barra sobrando no final e adiciona o nome do arquivo
    $caminhoFinal = getCaminhoFisicoArquivo($caminhoAbsoluto, $nomeArquivo);
    
    // 2. Cria o diretório se não existir (recursivo)
    if (!is_dir($caminhoAbsoluto)) {
        if (!mkdir($caminhoAbsoluto, 0777, true)) {
            $log .= "Erro: Falha ao criar diretório físico: $caminhoAbsoluto";
            $retorno= false;
        }
    }
    
    // 3. Tenta gravar o arquivo
    if (file_put_contents($caminhoFinal, $conteudo) !== false) {
        $log .= "Sucesso: Arquivo criado com êxito!<br>";
        $log .= "Caminho Físico: <strong>" . realpath($caminhoFinal) . "</strong>";
        $retorno = true;
    }
    
    $log .= "Erro: Sem permissão de escrita no caminho: $caminhoFinal";
    return array($retorno,$log);
}

/**
 * 
 * @param string $caminhoArquivo
 */
function existeArquivo($caminhoArquivo){
    //$caminhoArquivo = __DIR__ . '/pasta_especifica/arquivo.txt';
    $retorno = true;
    $log = "O arquivo existe!";
    if (!(file_exists($caminhoArquivo) && is_file($caminhoArquivo))) {
        $retorno = false;
        $log = "O arquivo não foi encontrado.";
    }   
    return $retorno;
}

/**
 * Deleta um arquivo se ele existir no diretório.
 *
 * @param string $nomeArquivo O caminho/nome do arquivo a ser removido
 * @return bool Retorna true se deletado, false se não existir ou falhar
 */
function deletarArquivo($nomeArquivo) {
    // Verifica se o arquivo existe e se é um arquivo válido
    if (file_exists($nomeArquivo) && is_file($nomeArquivo)) {
        return unlink($nomeArquivo);
    }
    return false;
}

function getChavePDFShift(){
    return "sk_a73f5ce68cf8f634a2ea55f7ed51e19bbf26e2d9";
}
/**
 * Converte uma URL HTML em um arquivo PDF usando a API PDFShift.
 *
 * @param string $urlAlvo A URL da página web que será convertida.
 * @param string $caminhoDestino O caminho local onde o arquivo .pdf será salvo.
 * @return array 
 */
function gerarPdfDeUrl(string $urlAlvo, string $caminhoDestino): array {
    // Insira sua chave sk_ aqui dentro das aspas
    $apiKey = getChavePDFShift();
    
    // ENDPOINT CORRETO (V3): Não altere esta URL
    $apiUrl = 'https://api.pdfshift.io/v3/convert/pdf';
    
    $dadosConfig = [
            'source' => $urlAlvo,
            'format' => 'A4',
            'margin' => '10mm',
            'sandbox' => false // Mude para true se quiser apenas testar sem gastar créditos
    ];
    
    $ch = curl_init($apiUrl);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($dadosConfig));
    
    // Ignora erros de SSL comuns em localhost (XAMPP/Wamp)
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
    
    // Envia os cabeçalhos exatamente como a API v3 exige
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'X-API-Key: ' . $apiKey
    ]);
    
    $resposta = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlErrorMsg = curl_error($ch);
    curl_close($ch);
    
    $retorno = false;
    // Código 200 significa sucesso absoluto
    if ($httpCode === 200 && !empty($resposta)) {
        $retorno = file_put_contents($caminhoDestino, $resposta) !== false;
    }else{
        // Painel de diagnóstico caso dê erro
        if ($httpCode === 0) {
            $log .= "Erro de conexão local (cURL): " . htmlspecialchars($curlErrorMsg);
        } else {
            $log .= "Erro retornado pelo PDFShift (Código HTTP $httpCode): <br>";
            $log .= "<pre>" . htmlspecialchars($resposta) . "</pre>";
        }
    }
    
    if($retorno === false){
        $log .= "<h3>Falha na ESCRITA do PDF</h3>";
    }
            
    return array($retorno, $log);
}

// ==========================================
// EXEMPLO DE USO PRÁTICO
// ==========================================
/*$urlParaConverter = 'https://example.com';
$arquivoGerado = __DIR__ . '/documento_final.pdf';

if (gerarPdfDeUrl($urlParaConverter, $arquivoGerado)) {
    echo "Sucesso! O arquivo foi salvo em: " . $arquivoGerado;
} else {
    echo "Erro ao gerar o PDF. Verifique sua chave de API ou a URL enviada.";
}*/


