<!DOCTYPE html>
<html>
    <head>
        <title>
            Beyond_The_Drink
        </title>
    </head>
    <body>
        <div class="header">
        <button type = "button">
            Navigation
        </button>
        <button type = "button">
            Recette❤️
        </button>
        <label> Recette : </label>
        <textarea></textarea>
        <button>
            🔍
        </button>
        <button>
            Zone de connexion
        </button>
        </div>

        <div class="content">
            <label>Aliment Courant</label>
            <?php 
            include ('Donnees.inc.php');
                $aliment = $_GET['aliment'] ?? 'Aliment';
                $parent = $_GET['parent'] ?? '';

                $souscategorie = $Hierarchie[$aliment]['sous-categorie'];
                $supercategorie = $Hierarchie[$aliment]['super-categorie'];

                 ?>

            <label>Sous-categories</label>
            <?php 
                foreach($souscategorie as $categorie){
                    echo "<a href = \"?aliment=".$categorie."&parent=".$aliment."\">".$categorie."<\/a><br>";
                }
            ?>
        </div>
    </body>
</html>