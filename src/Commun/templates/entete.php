<?php
// Variables reçues de Template::afficher() : $titre, $contenu, $contexte
$connecte = $contexte['connecte'] ?? false;
$nom = $contexte['nom'] ?? '';
$peutGererRoles = $contexte['peutGererRoles'] ?? false;
$peutModerer = $contexte['peutModerer'] ?? false;
?>
<header>
    <table>
        <tr>
            <td>
            	<a href="index.php?module=idee" ><img src="../ressource/img/gptlogo.png" alt="logo" height="50" class="logo" ></a>
            </td>
            <td>
            	<a href="index.php?module=idee" >Accueil</a>
            </td>
            <td>
        		<a href="index.php?module=idee&amp;route=recherche" >Trouver Une Idée</a>
            </td>
            <td>
            	<a href="favorie.php">Mes Favories</a>
            </td>
            <td>
            	<a href="index.php?module=idee&route=ideeCree">Mes Propositions</a>
            </td>
            <td>
            	<a href="index.php?module=compte&amp;route=formulaire_connexion">Se connecter/profile[actuel login]</a>
            </td>
            <td>
            	<a href="index.php?module=compte&amp;route=formulaire_connexion">Se connecter/profile</a>
            </td>
        </tr>
    </table>
</header>
