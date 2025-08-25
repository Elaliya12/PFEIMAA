<!DOCTYPE html>
<html>
<head>
    <title>{{ $sujet }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background-color: #f4f4f4;
            padding: 10px;
            text-align: center;
        }
        .content {
            padding: 20px;
        }
        .footer {
            text-align: center;
            font-size: 12px;
            color: #777;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>{{ $sujet }}</h1>
        </div>
        <div class="content">
            <p>{{ $contenu }}</p> <!-- Changé de $message à $contenu -->
        </div>
        <div class="footer">
            <p>Cordialement,<br>Votre encadrant</p>
        </div>
    </div>
</body>
</html>