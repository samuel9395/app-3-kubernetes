<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MyApp PHP 1.0</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            padding: 40px;
            max-width: 500px;
            width: 100%;
            text-align: center;
        }
        
        h1 {
            color: #333;
            margin-bottom: 30px;
            font-size: 2.2em;
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .info-card {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 25px;
            margin: 15px 0;
            border-left: 4px solid #667eea;
        }
        
        .info-item {
            margin: 15px 0;
            padding: 10px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }
        
        .label {
            font-weight: bold;
            color: #667eea;
            display: block;
            margin-bottom: 5px;
            font-size: 0.9em;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .value {
            color: #333;
            font-size: 1.1em;
            word-break: break-all;
        }
        
        .timestamp {
            background: #e8f4fd;
            border-left-color: #2196f3;
        }
        
        .footer {
            margin-top: 25px;
            color: #666;
            font-size: 0.9em;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🚀 MyApp PHP 1.0</h1>
        
        <div class="info-card">
            <?php
            // Configuração de timezone
            date_default_timezone_set('America/Sao_Paulo');
            
            // Coleta de informações do servidor
            $hostname = gethostname();
            $clientIp = $_SERVER['REMOTE_ADDR'] ?? 'Não identificado';
            $serverIp = $_SERVER['SERVER_ADDR'] ?? 'Não disponível';
            $timestamp = date('Y-m-d H:i:s');
            $phpVersion = phpversion();
            $serverSoftware = $_SERVER['SERVER_SOFTWARE'] ?? 'Não disponível';
            ?>
            
            <div class="info-item">
                <span class="label">Hostname do Servidor</span>
                <span class="value"><?php echo htmlspecialchars($hostname); ?></span>
            </div>
            
            <div class="info-item">
                <span class="label">Seu IP</span>
                <span class="value"><?php echo htmlspecialchars($clientIp); ?></span>
            </div>
            
            <div class="info-item">
                <span class="label">IP do Servidor</span>
                <span class="value"><?php echo htmlspecialchars($serverIp); ?></span>
            </div>
            
            <div class="info-item timestamp">
                <span class="label">Data e Hora</span>
                <span class="value"><?php echo htmlspecialchars($timestamp); ?></span>
            </div>
            
            <div class="info-item">
                <span class="label">Versão do PHP</span>
                <span class="value"><?php echo htmlspecialchars($phpVersion); ?></span>
            </div>
        </div>
        
        <div class="footer">
            🔧 Ambiente de Desenvolvimento | MyApp PHP 1.0
        </div>
    </div>
</body>
</html>
