<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js" integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y" crossorigin="anonymous"></script>
    
    <title>Fútbol</title>
</head>
<body>
    <div class="container">
    <?php 
        require RAIZ.'/vistas/menu.php';
     ?>
    <h1>LIGA DE FÚTBOL ies AUGUSTÓBRIGA</h1>
    <h2>Jugadores</h2>
    <h3>Equipo:<?php echo (isset($equipo)?$equipo->getNombre():''); ?></h3>
    <h4>Estadísitica de Equipo</h4>
    <table class="table">
        <tr>
            <td>Jugados</td>
            <td>Ganados</td>
            <td>Perdidos</td>
            <td>Empatados</td>
            <td>Goles a favor</td>
            <td>Goles en contra</td>
        </tr>
        <?php 
        if(isset($estadistica)){
            echo '<tr>';
            echo '<td>'.$estadistica['jugados'].'</td>';
            echo '<td>'.$estadistica['ganados'].'</td>';
            echo '<td>'.$estadistica['jugados'] - $estadistica['ganados'] - $estadistica['empatados'].'</td>';
            echo '<td>'.$estadistica['empatados'].'</td>';
            echo '<td>'.$estadistica['golesFavor'].'</td>';
            echo '<td>'.$estadistica['golesContra'].'</td>';
            echo '</tr>';
        }
         ?>
    </table>
    <?php 
        require RAIZ.'/vistas/pie.php';
     ?>
    </div>
</body>
</html>