<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body class="bodyrespuesta">
    <a href="index.php"><button>Inicio</button></a>
    <?php

if(isset($_POST['envio'])){
    $preguntas = array($_POST['pre1'],$_POST['pre2'],$_POST['pre3'],$_POST['pre3'],$_POST['pre5'],$_POST['pre6'],$_POST['pre7'],$_POST['pre8']);

    $A = 0;
    $B = 0;
    $C = 0;
    $D = 0;

    

    for ($i=0; $i < 8; $i++) { 
        if($preguntas[$i] == "A" ){
            $A += 1;
        }
        elseif ($preguntas[$i]=="B") {
            $B ++;
        }
        elseif ($preguntas[$i] == "C") {
            $C = $C + 1;
        }
        else {
            $D +=1;
        }
    }
    if ($A >= $B && $A >= $C && $A >= $D ) {
?>  <div class="tarjeta">
        <h3 class="h3respuesta">Mayoria de respuestas A</h3>
        <h4>Usted no discrimina a los enanos. De hecho usted no discrimina a ningun ser vivo de este planeta. Seguramente va a la iglesia y si se encuentra una billetera la devuelve sin sacar la plata.</h4>
    </div> 
        <?php
    }
    elseif ($B >= $A && $B>= $C && $B >= $D) {
        ?><div class="tarjeta">
            <h3 class="h3respuesta">Mayoria de respuestas B</h3>
            <h4>Usted discrimina moderadamente a los enanos: no los mataria, pero los haria sus esclavos. </h4>
        </div><?php
    }
    elseif ($C >= $A && $C >= $B && $C >= $D ) {
        ?><div class="tarjeta">
            <h3 class="h3respuesta">Mayoria de respuestas C</h3>
            <h4>Usted odia a los enanos. Podria decirse que usted es algo asi como "El hitler de los enanos". Seguramente usted use bigote y en el proximo mundial va a hinchar por alemania.</h4>
        </div>
        <?php
    }
    else {
        ?><div class="tarjeta">
            <h3 class="h3respuesta">Mayoria de respuestas D</h3>
            <h4>Usted es un enano. Tenga cuidado con los que respondan mayoria de "B" o "C".</h4>
        </div>
        <?php
    }
}     

?>
</body>
</html>