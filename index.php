<?php
$servername = getenv('DB_HOST');
$username = getenv('DB_USER');
$password = getenv('DB_PASS');
$database = getenv('DB_NAME');

$link = new mysqli($servername, $username, $password, $database);

if ($link->connect_errno) {
    die("Erro: " . $link->connect_error);
}

$valor = rand(1, 999);
$host = gethostname();

$query = "INSERT INTO dados (AlunoID, Nome, Sobrenome, Endereco, Cidade, Host)
VALUES ('$valor', 'TESTE', 'TESTE', 'TESTE', 'TESTE', '$host')";

$link->query($query);

$result = $link->query("SELECT * FROM dados ORDER BY id DESC LIMIT 5");

echo "<h2>Últimos registros</h2><ul>";
while ($r = $result->fetch_assoc()) {
    echo "<li>ID {$r['id']} | Nome {$r['Nome']} | Host {$r['Host']}</li>";
}
echo "</ul>";

$link->close();
?>