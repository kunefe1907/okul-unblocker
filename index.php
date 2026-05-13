<?php
// Basit PHP Web Proxy - Okul Unblocker
if (isset($_GET['url'])) {
    $url = $_GET['url'];
    if (!preg_match("~^https?://~i", $url)) {
        $url = "http://" . $url;
    }
    
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_USERAGENT, "Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36");
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $contentType = curl_getinfo($ch, CURLINFO_CONTENT_TYPE);
    curl_close($ch);
    
    if ($httpCode >= 400) {
        http_response_code($httpCode);
    }
    
    if (strpos($contentType, "text/html") !== false || empty($contentType)) {
        // Basit link düzeltme (göreceli linkler)
        $baseUrl = rtrim($url, '/');
        $response = preg_replace('~href=["\']((?!https?://|/)[^"\']*)["\']~i', 'href="?url=' . $baseUrl . '/$1"', $response);
        $response = preg_replace('~src=["\']((?!https?://|/)[^"\']*)["\']~i', 'src="?url=' . $baseUrl . '/$1"', $response);
    }
    
    if ($contentType) {
        header("Content-Type: " . $contentType);
    }
    echo $response;
} else {
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Okul Unblocker</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            padding: 50px;
            background: linear-gradient(135deg, #0f0f0f, #1a1a2e);
            color: #00ff88;
            margin: 0;
        }
        h1 { font-size: 2.5em; margin-bottom: 20px; }
        input {
            width: 65%;
            padding: 18px;
            font-size: 18px;
            border: 2px solid #00ff88;
            border-radius: 10px;
            background: #222;
            color: #fff;
        }
        button {
            padding: 18px 40px;
            font-size: 18px;
            background: #00ff88;
            color: #000;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            margin-left: 10px;
        }
        button:hover { background: #00cc6a; }
        .container { max-width: 800px; margin: 0 auto; }
        footer { margin-top: 50px; font-size: 0.9em; opacity: 0.7; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🚀 Okul Unblocker</h1>
        <p>Bloklanmış sitelere eriş</p>
        <form method="GET">
            <input type="text" name="url" placeholder="youtube.com veya https://www.google.com" autofocus>
            <button type="submit">Git →</button>
        </form>
        <p><strong>Örnek:</strong> youtube.com, roblox.com, discord.com, chatgpt.com</p>
    </div>
    <footer>
        Basit PHP Proxy • Okul için yapılmıştır • Sorumluluk sana ait
    </footer>
</body>
</html>
<?php } ?>