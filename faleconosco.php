<?php
echo "<h2>Fale Conosco</h2>";
echo "<p>Entre em contato</p>";
echo "<p>83 99845-4451</p>";
?>

<form action="?pg=enviar-form" method="post" class="form-contato">
    <label>Nome:</label>
    <input type="text" name="Nome" placeholder="Seu nome" required> <br>

    <label>E-mail:</label>
    <input type="email" name="Email" placeholder="Seu email" required> <br>

    <label>Telefone:</label>
    <input type="tel" name="Telefone" placeholder="(83) 9XXXX-XXXX" required> <br>

    <label>Mensagem:</label>
    <textarea name="mensagem" placeholder="Escreva sua mensagem aqui..." required></textarea> <br>

    <input type="submit" value="Enviar">
</form>

<style>
    .form-contato {
        max-width: 500px;
        margin: 20px auto;
        padding: 20px;
        background-color: #fff0f0;
        border-radius: 10px;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }

    .form-contato label {
        display: block;
        margin-bottom: 5px;
        font-weight: bold;
    }

    .form-contato input,
    .form-contato textarea {
        width: 100%;
        padding: 10px;
        margin-bottom: 15px;
        border: 1px solid #ffcccc;
        border-radius: 5px;
        font-size: 1rem;
    }

    .form-contato input[type="submit"] {
        background-color: #ff0000;
        color: white;
        font-weight: bold;
        cursor: pointer;
        border: none;
        transition: background 0.3s;
    }

    .form-contato input[type="submit"]:hover {
        background-color: #ff4d4d;
    }
</style>
