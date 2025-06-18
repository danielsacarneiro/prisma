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
		//$voDoc = $pArray[4];
		
		/*if($pastaDestino == null){
			$pastaDestino = caminho_documentos . "SemDestino/";
		}*/
		
		//var_dump($arquivo);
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
				
				//a pasta original do arquivo upload eh 'C:\xampp\tmp'
				//echoo($pastaDestino);
				//throw new excecaoSistemaEmManutencao();
				
				$retorno = move_uploaded_file ( $nomeTemporario, $nmArquivoCompletoFinal);
				//$retorno = true;
				//chmod ($nmArquivoCompletoFinal, 0750);
				//chgrp($nmArquivoCompletoFinal, "SFSEDE\G_S013_030");
				//chown($nmArquivoCompletoFinal, getLoginUsuarioLogado());
				
				/*$arquivo->nome = $nmArquivoCompletoFinal;
				$arquivo->tipo = $tipo;
				$arquivo->tamanho = number_format ( $arquivo ["size"] / 1024, 2 ) . "KB";*/
				
			}catch(Exception $excecaoGeral){
				throw new excecaoFalhaUpload("Erro ao mover arquivo para a pasta definitiva|" . $excecaoGeral->getMessage());
			}
		}else{
			throw new excecaoFalhaUpload("Upload inválido|" . $excecaoGeral->getMessage());
		}
		return $retorno;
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

function isUpLoadValido($idArquivo=null){
	return getArquivoUpLoadValidoArray($idArquivo)[0];	
}

function getArquivoUpLoadValidoArray($idArquivo=null, $levantaExcecao = true){
	//var_dump($idArquivo);
	try{
		if(!isAtributoValido($idArquivo)){
			$idArquivo = voDocumento::$ID_REQ_FILE_UPLOAD;
		}
		$arquivo = $_FILES[$idArquivo];
		
		$tamMaxMB = 10; //em bytes
		$tamMaxBytes = 10485760; //em bytes
		$tam = filesize($arquivo[voDocumento::$ID_FILE_UPLOAD_TEMP]);
		if($tam === false || $tam <= 0){
			throw new excecaoFalhaUpload("Erro na validação do tamanho do arquivo. Contate o suporte.");
		}
		
		if($tam > $tamMaxBytes){	
			throw new excecaoFalhaUpload("Tamanho MÁXIMO de $tamMaxMB MB excedido. Comprima o arquivo e tente novamente.");
		}	
		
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
function lerConteudoArquivoLocal(string $caminhoDoArquivo): string|false
{
    // Verifica se o arquivo existe e é legível
    if (!file_exists($caminhoDoArquivo)) {
        error_log("Erro: O arquivo não existe no caminho especificado: {$caminhoDoArquivo}");
        return false;
    }
    
    if (!is_readable($caminhoDoArquivo)) {
        error_log("Erro: Não há permissão de leitura para o arquivo: {$caminhoDoArquivo}");
        return false;
    }
    
    // Tenta ler o conteúdo do arquivo
    $conteudo = file_get_contents($caminhoDoArquivo);
    
    // Verifica se houve algum erro durante a leitura
    if ($conteudo === false) {
        error_log("Erro: Falha ao ler o conteúdo do arquivo: {$caminhoDoArquivo}");
        return false;
    }
    
    return $conteudo;
}


/**
 * Baixa o conteúdo de uma URL e o retorna como uma string.
 * Ideal para arquivos remotos via HTTP/HTTPS.
 *
 * @param string $url O endereço completo do arquivo (URL).
 * @return string|false O conteúdo do arquivo como string em caso de sucesso, ou false em caso de falha.
 */
function lerConteudoConteudoArquivoWeb(string $url): string|false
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



?>