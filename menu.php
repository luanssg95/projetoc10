<?php
    echo "<h2>Menu</h2>";
?>

<nav>
    <ul class="menu-vertical">
        <li><a href="?pg=principal">Início do site</a></li>
        <li><a href="?pg=quemsomos">Quem somos</a></li>
        <li><a href="?pg=clientes">Clientes</a></li>
        <li><a href="?pg=faleconosco">Fale conosco</a></li>
    </ul>
</nav>

<style>
    /* Estilo do menu vertical */
    .menu-vertical {
        list-style: none;
        padding: 0;
        width: 200px; /* largura do menu */
        background-color: #ff0000; /* cor de fundo */
        border-radius: 8px;
    }

    .menu-vertical li {
        margin: 0; /* sem espaçamento extra */
    }

    .menu-vertical li a {
        display: block; /* ocupa toda a largura do li */
        text-decoration: none;
        color: white;
        padding: 12px 20px;
        font-weight: bold;
        transition: background 0.3s;
    }

    .menu-vertical li a:hover {
        background-color: #ff4d4d; /* cor quando passa o mouse */
    }
</style>
