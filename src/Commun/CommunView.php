<?php
    class CommunView
{

    public function debutHtml(): void {

    echo '<!doctype html>
    <html lang="fr">
    <head>
        <meta charset="utf-8">
        <title>IdeePT</title>
        <link rel="stylesheet" href="../CSS/header.css" />  <!--ça serai bien que le css fonctionne avec un seul fichier ;)-->
        <link rel="stylesheet" href="../CSS/body.css" />
        <link rel="stylesheet" href="../CSS/recherche.css" />
        <link rel="stylesheet" href="../CSS/main.css" />
    </head>
    <body>
    <main>
    <header>
        <table>
            <tr>
                <td>
                    <a href\"index.php?module=Accueil\" ><img src=\"../ressource/img/gptlogo.png\" alt=\"logo\" height=\"50\" class=\"logo\" ></a>
                </td>
                <td>
                    <a href=\"index.php?module=Accueil\" >Accueil</a>
                </td>
                <td>
                    <a href=\"index.php?module=idee\" >Trouver Une Idée</a>
                </td>
                <td>
                    <a href=\"favorie.php\">Mes Favories</a>
                </td>
                <td>
                    <a href=\"mesPropositions.php\">Mes Propositions</a>
                </td>
                <td>
                    <a href=\"login.php\">Se connecter/profile[actuel login]</a>
                </td>
                <td>
                    <a href=\"profil.php\">Se connecter/profile</a>
                </td>
            </tr>
        </table>
    </header>';

}

    public function finHtml(): void {

        echo "
        </main>
        </body>
        </html>
        ";
    }

}