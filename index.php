<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Caesar Cipher</title>
    <link href="https://fonts.googleapis.com/css2?family=Share+Tech+Mono&display=swap" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #232526 0%, #414345 100%);
            min-height: 100vh;
            margin: 0;
            font-family: 'Share Tech Mono', monospace;
            color: #e0e0e0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 0;
        }
        .container {
            background: rgba(30, 34, 40, 0.95);
            border-radius: 18px;
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.37);
            border: 1px solid rgba(255,255,255,0.08);
            padding: 40px 32px 32px 32px;
            max-width: 400px;
            width: 100%;
            margin: 32px 0;
            animation: fadeIn 1.2s cubic-bezier(.39,.575,.565,1) both;
        }
        @keyframes fadeIn {
            0% { opacity: 0; transform: translateY(-30px) scale(0.98); }
            100% { opacity: 1; transform: translateY(0) scale(1); }
        }
        h1 {
            text-align: center;
            letter-spacing: 2px;
            color: #00ffe7;
            text-shadow: 0 0 8px #00ffe7, 0 0 2px #0ff;
            margin-bottom: 28px;
            font-size: 2.2rem;
        }
        form {
            display: flex;
            flex-direction: column;
            gap: 18px;
        }
        label {
            font-size: 1.1rem;
            color: #b0b8c1;
            margin-bottom: 4px;
        }
        input[type="text"], input[type="number"] {
            padding: 12px 14px;
            border-radius: 8px;
            border: 1px solid #222b36;
            background: #181c22;
            color: #00ffe7;
            font-size: 1rem;
            outline: none;
            transition: border 0.2s, box-shadow 0.2s;
            box-shadow: 0 2px 8px 0 rgba(0,255,231,0.04);
        }
        input[type="text"]:focus, input[type="number"]:focus {
            border: 1.5px solid #00ffe7;
            box-shadow: 0 0 8px #00ffe744;
        }
        .button-group {
            display: flex;
            gap: 16px;
            justify-content: center;
            margin-top: 10px;
        }
        input[type="submit"] {
            background: linear-gradient(90deg, #00ffe7 0%, #007cf0 100%);
            color: #181c22;
            border: none;
            border-radius: 8px;
            padding: 12px 28px;
            font-size: 1.1rem;
            font-family: 'Share Tech Mono', monospace;
            font-weight: bold;
            cursor: pointer;
            box-shadow: 0 2px 8px 0 #00ffe722;
            transition: background 0.2s, transform 0.15s, box-shadow 0.2s;
            letter-spacing: 1px;
        }
        input[type="submit"]:hover {
            background: linear-gradient(90deg, #007cf0 0%, #00ffe7 100%);
            color: #00ffe7;
            transform: translateY(-2px) scale(1.04);
            box-shadow: 0 4px 16px 0 #00ffe744;
        }
        .output {
            margin-top: 28px;
            background: #181c22;
            border-radius: 8px;
            padding: 18px 16px;
            color: #00ffe7;
            font-size: 1.1rem;
            word-break: break-all;
            box-shadow: 0 2px 8px 0 #00ffe722;
            border: 1px solid #00ffe733;
            animation: fadeIn 1.2s cubic-bezier(.39,.575,.565,1) both;
        }
        @media (max-width: 500px) {
            .container {
                padding: 18px 6vw 18px 6vw;
                max-width: 98vw;
            }
            h1 {
                font-size: 1.3rem;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1><span style="color:#007cf0;">&#128274;</span> Caesar Cipher</h1>
        <form method="post" autocomplete="off">
            <div>
                <label for="text">Text</label>
                <input type="text" id="text" name="text" required placeholder="Enter your message...">
            </div>
            <div>
                <label for="shift">Shift</label>
                <input type="number" id="shift" name="shift" required placeholder="e.g. 3">
            </div>
            <div class="button-group">
                <input type="submit" name="encrypt" value="Encrypt">
                <input type="submit" name="decrypt" value="Decrypt">
            </div>
        </form>
        <?php
        // Database connection settings
        $db_host = 'localhost';
        $db_user = 'root';
        $db_pass = '';
        $db_name = 'caesar_cipher_db';

        function caesarCipher($str, $shift) {
            $result = '';
            $shift = $shift % 26;
            for ($i = 0; $i < strlen($str); $i++) {
                $char = $str[$i];
                if (ctype_alpha($char)) {
                    $ascii = ord($char);
                    $base = ctype_upper($char) ? 65 : 97;
                    $result .= chr((($ascii - $base + $shift + 26) % 26) + $base);
                } else {
                    $result .= $char;
                }
            }
            return $result;
        }

        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $text = $_POST["text"];
            $shift = intval($_POST["shift"]);
            $action = isset($_POST["encrypt"]) ? 'encrypt' : (isset($_POST["decrypt"]) ? 'decrypt' : '');
            $output = '';
            if ($action === 'encrypt') {
                $output = caesarCipher($text, $shift);
            } elseif ($action === 'decrypt') {
                $output = caesarCipher($text, -$shift);
            }

            // Store in database if action is valid
            // Only store ENCRYPTION results
            if ($action === 'encrypt' && $output !== '') {
                $conn = new mysqli($db_host, $db_user, $db_pass, $db_name);
                if (!$conn->connect_error) {
                    $stmt = $conn->prepare("INSERT INTO cipher_logs (shift, result_text) VALUES (?, ?)");
                    $stmt->bind_param("is", $shift, $output);
                    $stmt->execute();
                    $stmt->close();
                    $conn->close();
                } else {
                    echo '<div class="output">Database connection failed: ' . htmlspecialchars($conn->connect_error) . '</div>';
                }
            }

            echo '<div class="output">';
            if ($action === 'encrypt') {
                echo "<strong>Encrypted Text:</strong> " . htmlspecialchars($output);
            } elseif ($action === 'decrypt') {
                echo "<strong>Decrypted Text :</strong> " . htmlspecialchars($output);
            }
            echo '</div>';
        }
        ?>
    </div>
</body>
</html>
