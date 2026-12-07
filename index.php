<?php
  
  //declaration de tableau persons
  session_start();
  
  $persons = $_SESSION['persons'] ?? [] ;
  
  //afficher le tableau
  function PrintTable($persons){
   echo  "<tr class='table-header'><th>N</th><th>Nom</th><th>Prenom</th><th>Points</th><th>Select</th></tr>";
   
   if(is_array($persons)){ 
  //parcourir le tableau
   foreach($persons as $key => $value){
    echo "<tr>";
    echo "<td>$key</td>";
    echo "<td>{$value['nom']}</td>";
    echo "<td>{$value['prenom']}</td>";
    echo "<td>{$value['points']}</td>";
    echo "<td><input type='checkbox'></td>";
    echo "</tr>";
   }
  }
}
//calculer le total des points
  function totalPoints($persons){
    $total = 0;
   if(is_array($persons)){ 
    foreach($persons as $key => $value){
      $total += (int)$value['points'];
    }
    echo $total;
  }
}
//calculer le nombre des lignes
 function totalligne($persons){
  
   if(is_array($persons)){ 
 
  echo count($persons);
   }
}


?>



//html
<html lang="fr">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>TP 6</title>
    <link rel="stylesheet" href="style.css" />
  </head>
  <body>
    <div class="main">
    

      <table id="tableau">
     <?php PrintTable($persons);?>
      </table>


      <div class="continer">
        <div class="counter">
          <p><span id="totalLigne"><?php  totalligne($persons); ?></span> ligne(s)</p>
          <p id="totall">Total Point(s) = <span id="totalPoint"><?php  totalPoints($persons); ?></span></p>
        </div>

        <div class="buttons">
          <button class="consoleBtn btn" onclick="window.location.href='dataJson.php'">Console Tableau</button>
          <button class="supprimerBtn btn" onclick="window.location.href='formDelete.php'">Supprimer</button>
           <button class="ajouterBtn btn" onclick="window.location.href='formAdd.php'">Ajouter</button>
        </div>
      </div>
    </div>

  
  </body>
</html>
