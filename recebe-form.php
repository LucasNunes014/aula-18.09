<?php
// o isset() verifica se uma variável existe
// $_GET Guarda os dados qiando enviagos por GET
// Dentro dos [] colocas o NAME de um input para obter seu valor
// esse IF verifica se o campo nome foi enviado por GET
if (isset($_POST['nome'])) {
    echo "<h1> Campos Enviados por GET:</h1>";
    echo "Nome: " . $_POST['nome'] . "<br>";
    // Podemos colocar o valor que veio por GET em outra variavel
    $ano = $_POST['ano_nascimento'];
    // Date ("Y") retorna o ano atual do SERVIDOR
    $idade = date("Y") - $ano;
    echo "<P>Nasceu em : $ano e tem $idade anos.</P>";
} else {
    echo "<p style='color: red;' >Não veio nada por GET!</p>";
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
} else {
    echo "<p style='color: red;'>Não veio nada por POST!</P>";
}

?>
<pre>
<?php
//olhe o resultado na página e descreva aqui o que aaconteceu...
print_r($_SERVER);
?>
</pre>