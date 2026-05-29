
<header>

<button class="toggle-button" onclick="toggleSidebar()">☰</button>
<?php 
include 'menu.php';
?>
<img src="../img/loguito.jpeg" alt="">
<h2>Garritas amigas</h2>

<?php

session_start();


echo "<h1 class='usuario-profile'>Bienvenido, " . $_SESSION['nombre_usuario'] . " </h1>";
            ?>
     
</header>

