<!DOCTYPE html>
<head>
    <title>Jsi věštec/kyně?</title>
</head>
<body>


<?php
$num1 = rand(1,3);
$num2 = rand(1,6);
$num3 = rand(1,100);
if (isset($_GET["jmeno"])) {
    echo "<h1>Ahoj, naposledy tu byl " . $_GET["jmeno"] . "</h1>";
}
else{
     echo "<h1>Ahoj</h1>";
     }


if (isset($_GET["barva"])) {
    echo "<style> body { background-color: " . $_GET["barva"] . "; }</style>";
}
?>


<form>
    <label>Uhádni číslo od 1 do 3:</label>
    <input type="text" name="a1">


    <br>


    
    <label>Uhádni číslo od 1 do 6:</label>
    <input type="text" name="a2">


    <br>

    
    <label>Uhádni číslo od 1 do 100:</label>
    <input type="text" name="a3">

    <br>

    <button>Odeslat</button>
</form>
<?php 
$Body = 0;
if (isset($_GET["a1"]) and $_GET["a1"] == $num1) {$Body ++;}

if (isset($_GET["a2"]) and $_GET["a2"] == $num2) {$Body ++;}

if (isset($_GET["a3"]) and $_GET["a3"] == $num3) {$Body ++;}

echo "Máš ".$Body. " bodů. <br>" ;

if ($Body == 1) {echo "Věštec/kyně asi nebudeš. <br> <img src = 'Prophet0.jpg'";}
if ($Body == 2) {echo "Tak to se ti celkem povedlo, stále ale 1 špatná odpověď. <br> <img src = 'Prophet1.jpg'";}
if ($Body == 3) {echo "JAK SE TI TO POVEDLO?!?!? <br> <img src = 'Prophet2.jpg'";}

?>
</body>
</html>
