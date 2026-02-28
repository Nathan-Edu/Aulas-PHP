<?php
if (isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"] == "POST") {

    $nome = isset($_POST['nome']) ? htmlspecialchars(trim($_POST['nome'])) : '';
    $email = isset($_POST['email']) ? htmlspecialchars(trim($_POST['email'])) : '';
    $curso = isset($_POST['curso']) ? htmlspecialchars(trim($_POST['curso'])) : '';
    $depoimento = isset($_POST['depoimento']) ? htmlspecialchars(trim($_POST['depoimento'])) : '';

    echo "<!DOCTYPE html>";
    echo "<html lang='pt-br'>";
    echo "<head>";
    echo "<meta charset='UTF-8'>";
    echo "<title>Depoimento Recebido</title>";
    echo "<link rel='stylesheet' href='style.css'>";
    echo "</head>";
    echo "<body>";

    echo "<div class='formulario-container'>";
    echo "<h2>Depoimento Recebido </h2>";
    echo "<p><strong>Nome:</strong> $nome</p>";
    echo "<p><strong>Email:</strong> $email</p>";
    echo "<p><strong>Curso:</strong> $curso</p>";
    echo "<p><strong>Depoimento:</strong><br>$depoimento</p>";
    echo "<br><a href='pagina.php'><button>Voltar</button></a>";
    echo "</div>";

    echo "</body>";
    echo "</html>";

} else {
    echo "Acesso inválido.";
}
?>