<?php
$pdo = new PDO("mysql:host=localhost;dbname=dados", "root", "");
$stmt = $pdo->prepare("SELECT * FROM inscritos");
$stmt->execute();
$dados = $stmt->fetchAll();
foreach ($dados as $inscritos) {
    echo $inscritos['id'] . " - " . $inscritos['nome'] . "<br>";
    
}

[
  'id' => 3,
  'nome' => 'Iasmin Dembinski',
  'email' => 'iasmin',
  'senha' => '1234'
]

?>