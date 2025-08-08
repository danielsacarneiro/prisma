<?php
include_once caminho_funcoes . '../vendor/autoload.php'; // Se você instalou via Composer

use GuzzleHttp\Client;
use WebSocket\Client as WebSocketClient;
use GuzzleHttp\Exception\RequestException;

// --- 1. CONFIGURAÇÃO DO QLIK SENSE ---
// Substitua as variáveis com as suas configurações
$qlikServerHost = 'infonegocio.sefaz.pe.gov.br';
$qlikAppId = 'Econti'; // Ex: '1b89a74c-474c-474c-474c-0c474c474c47'
$qlikUserDirectory = 'Trabalho'; // O diretório de usuário configurado
$qlikUserId = '.\sci.suad'; // O ID do usuário que vai acessar
$qlikXrfkey = '@Administrativa23'; // Chave de segurança para o proxy
$qlikEnginePort = '4747'; // Porta padrão para a Engine API via proxy

// --- 2. CONFIGURAÇÃO DO MYSQL ---
$dsn = 'mysql:host=localhost;dbname=sua_base_de_dados;charset=utf8';
$username = 'seu_usuario';
$password = 'sua_senha';

// --- FUNÇÃO PARA OBTER O TICKET DE AUTENTICAÇÃO ---
function getQlikTicket($host, $xrfkey, $userDirectory, $userId) {
    try {
        $client = new Client();
        $ticketUrl = "https://{$host}/qps/ticket?xrfkey={$xrfkey}";
        
        $response = $client->post($ticketUrl, [
                'headers' => [
                        'Content-Type' => 'application/json',
                        'X-Qlik-Xrfkey' => $xrfkey,
                ],
                'json' => [
                        'UserDirectory' => $userDirectory,
                        'UserId' => $userId,
                        'Attributes' => [],
                ],
                // IMPORTANTE: Em produção, o certificado deve ser válido e 'verify' deve ser true ou omitido.
                'verify' => false
        ]);
        
        $body = json_decode($response->getBody()->getContents(), true);
        return $body['Ticket'] ?? null;
    } catch (RequestException $e) {
        die("Erro ao obter ticket do Qlik Sense: " . $e->getMessage());
    }
}

// --- FUNÇÃO PARA ENVIAR DADOS USANDO O TICKET ---
function sendDataToQlik($host, $port, $appId, $ticket, $tableName, $data, $xrfkey) {
    // URL do WebSocket que passa pelo proxy do Qlik Sense
    $websocketUrl = "wss://{$host}:{$port}/app/{$appId}?qlikTicket={$ticket}&xrfkey={$xrfkey}";
    
    try {
        // Conecta ao servidor Qlik Sense via WebSocket usando o ticket
        $client = new WebSocketClient($websocketUrl, ['headers' => ['X-Qlik-Xrfkey' => $xrfkey], 'verify' => false]);
        
        // Remove a tabela antiga para evitar duplicação
        $client->send(json_encode(['jsonrpc' => '2.0', 'id' => 1, 'method' => 'RemoveTable', 'params' => ['TableName' => $tableName]]));
        $client->receive();
        
        // Envia os novos dados
        $client->send(json_encode([
                'jsonrpc' => '2.0',
                'id' => 2,
                'method' => 'AddTable',
                'params' => [
                        'TableName' => $tableName,
                        'Data' => $data
                ]
        ]));
        $client->receive();
        
        // Recarrega o aplicativo para que a nova tabela seja visível
        $client->send(json_encode(['jsonrpc' => '2.0', 'id' => 3, 'method' => 'DoReload', 'params' => ['Mode' => 0, 'Partial' => false]]));
        $response = json_decode($client->receive(), true);
        
        $client->close();
        
        return $response['result']['qSuccess'] ?? false;
        
    } catch (\Exception $e) {
        echo "Erro ao comunicar com o Qlik Sense: " . $e->getMessage();
        return false;
    }
}

// --- LÓGICA PRINCIPAL DO SCRIPT ---
try {
    /*$pdo = new PDO($dsn, $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $sql = "
        SELECT
            YEAR(data_contrato) AS Ano,
            COUNT(*) AS Total_Contratos
        FROM contratos
        WHERE YEAR(data_contrato) IN (2024, 2025)
        GROUP BY YEAR(data_contrato)
        ORDER BY Ano ASC
    ";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $resultados = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $dadosParaQlik = [['Ano', 'Total_Contratos']];
    foreach ($resultados as $row) {
        $dadosParaQlik[] = [intval($row['Ano']), intval($row['Total_Contratos'])];
    }*/
    
    $dadosParaQlik[] = array("Ano"=>2024, "Total_Contratos" => 500);
    $dadosParaQlik[] = array("Ano"=>2025, "Total_Contratos" => 800);
    
    $tableName = 'ContratosAnuais';
    
    // Etapa 1: Obter o ticket de autenticação
    $qlikTicket = getQlikTicket($qlikServerHost, $qlikXrfkey, $qlikUserDirectory, $qlikUserId);
    
    if ($qlikTicket) {
        // Etapa 2: Enviar os dados usando o ticket obtido
        $success = sendDataToQlik($qlikServerHost, $qlikEnginePort, $qlikAppId, $qlikTicket, $tableName, $dadosParaQlik, $qlikXrfkey);
        
        if ($success) {
            echo "Dados de contratos de 2024 e 2025 enviados com sucesso para o Qlik Sense! A recarga foi bem-sucedida.";
        } else {
            echo "Falha no envio dos dados.";
        }
    } else {
        echo "Falha ao obter o ticket de autenticação. Não foi possível enviar os dados.";
    }
    
} catch (PDOException $e) {
    die("Erro no banco de dados: " . $e->getMessage());
}

?>