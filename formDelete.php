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
        <form action="deletePerson.php" method="post">
            <div class="inputs">
                <label for="id">id:</label>
                <input type="text" id="id" name="id" required />

                <div class="continer">
                    <div class="buttons">
                        <!-- rediriger vers index.php -->
                        <button class="ajouterBtn btn" onclick="window.location.href='index.php'">Annuler</button>
                        <button class="supprimerBtn btn">Supprimer</button>
                    </div>
                </div>
            </div>
        </form>
    </div>

</body>

</html>