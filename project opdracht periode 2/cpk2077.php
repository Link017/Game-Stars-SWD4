<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <meta name="description" content="">
    <meta name="keywords" content="">
    <meta name="author" content="Max Slotboom">

    <title>GameStars Review Pagina Cyberpunk 2077</title>
    <link rel="stylesheet" type="text/css" href="css/style.css">
    <link rel="icon" href="images/GameStarsNieuwLogo.png" type="image/x-icon">
</head>
<body>
    <header>
        <article>
            <img class="img" src="images/GameStarsNieuwLogoTekst.png" alt="Website Logo">
        </article>
            <nav>
                <a>Home</a>
                <a href="games.html">Games</a>
                <a href="merch.html">Merch</a>
                <a>Contact</a>
            </nav>
        <article class="extra">
            <input type="text" placeholder="Search...">
            <a><img alt="Burger menu"></a>
            <a><img alt="Dark Mode"></a>
        </article>
    </header>
    <main>
        <?php
        $gameOne = 'Cyberpunk 2077';
        $gameTwo = 'Deep Rock Galactic';

        $currentGame = $gameOne;
        
        switch($currentGame){
            case $gameOne:
                echo "<section style=\"color: #E53935;text-align:center\"><h1>Review: Cyberpunk 2077</h1></section>
                <hr></hr>";
        
                $img = 'Cyberpunk2077.png';
                echo "<section id='mainImageReview'><img src=images/$img></section>";
        
                echo "Cyberpunk 2077 is een Action-Adventure RPG ontwikkeled door Poolse studio CD Projekt RED. <br>
                Het spel is oorspronkelijk uitgebracht op 10 december 2020. <br>
                De groote DLC die het verhaal verder uitbreid, Phantom Liberty, is uitgebracht op 25 september 2023.
                <br><br><br>
                <h2>REVIEW SCORE: 9/10</h2><br>
                <b>Pros:</b><br>-TBA
                <br><br><br>
                <b>Cons:</b><br>-TBA";
                break;

            case $gameTwo:
                echo "<section style=\"color: #E53935;text-align:center\"><h1>Review: Deep Rock Galactic</h1></section>
                <hr></hr>";
        
                $img = 'DeepRockGalactic.png';
                echo "<section id='mainImageReview'><img src=images/$img></section>";
        
                echo "Deep Rock Galactic is een First Person Co-op Horde Shooter ontwikkeled door Deense studio Ghostship Games. <br>
                Het spel is oorspronkelijk uitgebracht op 13 mei 2020.
                <br><br><br>
                <h2>REVIEW SCORE: 10/10</h2><br>
                <b>Pros:</b><br>-TBA
                <br><br><br>
                <b>Cons:</b><br>-TBA";
                break;
            default:
                echo "<h1>Error 404 Page not found</h1>";
        }
        ?>
    </main>
    <footer>
    </footer>
</body>
</html>