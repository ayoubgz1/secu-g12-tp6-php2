<?php
 


?>

<html>

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>TP 6</title>
    <link rel="stylesheet" href="style.css" />
  </head>

    <body>
         <div class="main">
          <!-- formulaire pour ajouter une personne -->
     <form action="addPerson.php" method="post">
       <div class="inputs">
        <label for="nom">Nom:</label>
        <input type="text" id="nom" name="nom" required />

        <label for="prenom">Prenom:</label>
        <input type="text" id="prenom" name="prenom" required />

        <label for="points">Points:</label>
        <input type="number" id="points" name="points" required min="0" max="20" />

        <div class="continer">
        <div class="buttons">

          <button class="ajouterBtn btn" >Ajouter</button>
          <!-- rediriger vers index.php -->
          <button class="supprimerBtn btn" onclick="window.location.href='index.php'">Annuler</button>
        </div>
        </div>
      </div>
     </form>
</div>

    </body>

</html>