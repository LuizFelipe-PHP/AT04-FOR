<?php
// Laços de repetição FOR e FOREACH - Adaptado pras 3 questões

echo "<h3>1. 5 Caixas de Texto</h3>";
for ($i = 1; $i <= 5; $i++){
    print 'Caixa '. $i. ': <input type="text" name="texto'. $i. '"> <br><br>';
}

echo "<h3>2. Lista de Equipamentos de Informática</h3>";
$equipamentos = ['Mouse', 'Teclado', 'Monitor', 'Gabinete', 'Nobreak APC', 'Switch', 'Roteador', 'SSD'];

foreach ($equipamentos as $item){ 
    print 'Equipamento: '. $item. '<br>';
}

echo "<h3>3. Nomes de 7 Alunos e Notas</h3>";
$alunos = [
    'João' => 8.5,
    'Maria' => 9.0,
    'Pedro' => 7.0,
    'Ana' => 10.0,
    'Carlos' => 6.5,
    'Beatriz' => 8.0,
    'Lucas' => 5.5
]; 

foreach ($alunos as $nome => $nota){ 
    print 'Aluno: '. $nome. ' - Nota: '. $nota. '<br>';
}
?>