<?php
$tache_a_modifier = null;
$tab_taches = [];

/* Vérifier l'existence du fichier JSON */
if (!file_exists("taches.json")) {
    file_put_contents("taches.json", json_encode([]));
}

/* Lecture du fichier JSON */
$content = file_get_contents("taches.json");
$tab_taches = json_decode($content, true);

/* Ajout ou modification */
if (isset($_POST['enreg'])) {

    $tache = [
        'titre' => $_POST['titre'],
        'description' => $_POST['description'],
        'etat' => $_POST['etat']
    ];

    if (isset($_GET['indiceM'])) {
        $tab_taches[$_GET['indiceM']] = $tache;
    } else {
        $tab_taches[] = $tache;
    }

    file_put_contents("taches.json", json_encode($tab_taches, JSON_PRETTY_PRINT));

    /* REDIRECTION SANS ERREUR */
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

/* Suppression */
if (isset($_GET['indice'])) {
    array_splice($tab_taches, $_GET['indice'], 1);
    file_put_contents("taches.json", json_encode($tab_taches, JSON_PRETTY_PRINT));

    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

/* Pré-remplissage pour modification */
if (isset($_GET['indiceM'])) {
    $tache_a_modifier = $tab_taches[$_GET['indiceM']];
}
?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des tâches</title>
    <link rel="stylesheet" href="bootstrap.css">
    <style>
        /* S'assurer que les boutons restent sur la même ligne */
        .btn-group a {
            display: inline-block;
        }
    </style>
</head>

<body>
<h1 class="text-center text-primary">Gestion des Tâches</h1>

<div class="container">
    <div class="row">

        <!-- FORMULAIRE -->
        <div class="col-md-4">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <?= $tache_a_modifier ? "Modifier une tâche" : "Ajouter une tâche" ?>
                </div>
                <div class="card-body">
                    <form method="post">
                        <div>
                            <label>Titre</label>
                            <input class="form-control" name="titre" required
                                   value="<?= $tache_a_modifier['titre'] ?? '' ?>">
                        </div>

                        <div>
                            <label>Description</label>
                            <textarea class="form-control" name="description" required><?= $tache_a_modifier['description'] ?? '' ?></textarea>
                        </div>

                        <div>
                            <label>État</label>
                            <select class="form-control" name="etat">
                                <?php
                                $etats = ["En attente", "En cours", "Terminée"];
                                foreach ($etats as $e) {
                                    $selected = ($tache_a_modifier && $tache_a_modifier['etat'] == $e) ? "selected" : "";
                                    echo "<option $selected>$e</option>";
                                }
                                ?>
                            </select>
                        </div>

                        <button class="btn btn-primary mt-2" name="enreg">Enregistrer</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- TABLEAU -->
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white">Liste des tâches</div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <tr>
                            <th>#</th>
                            <th>Titre</th>
                            <th>Description</th>
                            <th>État</th>
                            <th>Actions</th>
                        </tr>

                        <?php if (count($tab_taches) == 0) { ?>
                            <tr>
                                <td colspan="5" class="text-center">Aucune tâche enregistrée</td>
                            </tr>
                        <?php } ?>

                        <?php foreach ($tab_taches as $i => $t) { ?>
                            <tr>
                                <td><?= $i + 1 ?></td>
                                <td><?= $t['titre'] ?></td>
                                <td><?= $t['description'] ?></td>
                                <td><?= $t['etat'] ?></td>
                                <td>
                                    <!-- Boutons sur la même ligne -->
                                    <div class="btn-group" role="group">
                                        <a href="?indiceM=<?= $i ?>" class="btn btn-warning btn-sm">Modifier</a>
                                        <a href="?indice=<?= $i ?>" class="btn btn-danger btn-sm"
                                           onclick="return confirm('Supprimer cette tâche ?')">Supprimer</a>
                                    </div>
                                </td>
                            </tr>
                        <?php } ?>

                    </table>
                </div>
            </div>
        </div>

    </div>
</div>

</body>
</html>
