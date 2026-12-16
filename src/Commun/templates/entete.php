<?php
// Variables reçues de Template::afficher() : $titre, $contenu, $contexte
$connecte = $contexte['connecte'] ?? false;
$nom = $contexte['nom'] ?? '';
$estAdmin = $contexte['estAdmin'] ?? false;
?>
<header>
    <table>
        <tr>
            <td>
                <a href="index.php?module=Accueil"><img src="../ressource/img/gptlogo.png" alt="logo" height="50" class="logo"></a>
            </td>
            <td>
                <a href="index.php?module=Accueil">Accueil</a>
            </td>
            <td>
                <a href="index.php?module=idee&amp;route=recherche">Trouver une idée</a>
            </td>
            <?php if ($connecte): ?>
            <td class="nav-droite">
                <a href="index.php?module=compte&amp;route=<?= $estAdmin ? 'admin' : 'utilisateur' ?>"><?= e($nom) ?></a>
            </td>
            <td>
                <form action="index.php?module=compte&amp;route=deconnecter" method="post">
                    <input type="hidden" name="jeton" value="<?= e($_SESSION['jeton'] ?? '') ?>">
                    <button type="submit" class="lien-deconnexion">Se déconnecter</button>
                </form>
            </td>
            <?php else: ?>
            <td class="nav-droite">
                <a href="index.php?module=compte&amp;route=formulaire_connexion">Se connecter</a>
            </td>
            <td>
                <a href="index.php?module=compte&amp;route=formulaire_inscription">Créer un compte</a>
            </td>
            <?php endif; ?>
        </tr>
    </table>
</header>
