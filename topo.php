<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Camisa10</title>
    <style>
        /* Reset básico */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #f9f9f9;
        }

        header {
            background: linear-gradient(135deg, #ff4d4d, #ff0000);
            height: 150px;
            display: flex;
            align-items: center;
            justify-content: space-between; /* logo à esquerda, título à direita */
            padding: 0 30px;
            border-bottom: 4px solid #990000;
        }

        header img {
            height: 100px; /* ajusta conforme necessário */
        }

        header h1 {
            color: white;
            font-size: 2.5rem;
            text-shadow: 2px 2px 5px rgba(0,0,0,0.3);
            letter-spacing: 2px;
        }

        main {
            padding: 20px;
            text-align: center;
        }
    </style>
</head>
<body>
    <header>
        <!-- Título via PHP -->
        <?php
            echo "<h1>Camisa10</h1>";
        ?>
    </header>

    <main>
        <p>Bem-vindo ao site Camisa10! Aqui você encontra os melhores artigos esportivos.</p>
    </main>
</body>
</html>
