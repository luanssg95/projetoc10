<?php
$arquivo_json = "arquivo.json";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nome = $_POST['Nome'] ?? '';
    $email = $_POST['Email'] ?? '';
    $telefone = $_POST['Telefone'] ?? '';
    $mensagem = $_POST['mensagem'] ?? '';

    if (file_exists($arquivo_json)) {
        $json = file_get_contents($arquivo_json);
        $contatos = json_decode($json, true);
        if (!is_array($contatos)) $contatos = [];
    } else {
        $contatos = [];
    }

    $novo_contato = [
        "id" => count($contatos) + 1,
        "nome" => $nome,
        "email" => $email,
        "telefone" => $telefone,
        "mensagem" => $mensagem
    ];

    $contatos[] = $novo_contato;
    file_put_contents($arquivo_json, json_encode($contatos, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));

    echo "<h2>Obrigado pelo contato!</h2>";
    echo "<p><strong>Nome:</strong> $nome</p>";
    echo "<p><strong>Email:</strong> $email</p>";
    echo "<p><strong>Telefone:</strong> $telefone</p>";
    echo "<p><strong>Mensagem:</strong> $mensagem</p>";
   

} else {
    ?>
    <h2>Formulário de Contato</h2>
    <form method="post" action="">
        <label>Nome:</label><br>
        <input type="text" name="nome" required><br><br>

        <label>Email:</label><br>
        <input type="email" name="email" required><br><br>

        <label>Telefone:</label><br>
        <input type="tel" name="telefone" required><br><br>

        <label>Mensagem:</label><br>
        <textarea name="mensagem" required></textarea><br><br>

        <button type="submit">Enviar</button>
    </form>
    <?php
}
?>
