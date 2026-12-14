<?php
require_once 'model/AjoutMusiqueModel.php';

$erreur = null;
$message = null;


?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Musicode - Ajouter une musique</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4.1.11"></script>
    <style type="text/tailwindcss">
        @theme {
            --font-sans: "Inter", ui-sans-serif, system-ui, sans-serif;
        }
    </style>
</head>

<body>
    <header class="bg-linear-to-r from-sky-300 to-indigo-400 py-4 drop-shadow-sm">
        <div class="mx-auto flex max-w-[1152px] flex-wrap items-center justify-between gap-x-6 gap-y-3 px-4">
            <a class="inline-flex items-center gap-3 text-[22.7px] leading-8 font-semibold tracking-[0.6px] text-slate-800" href="?page=catalogue">
                <span>Musicode</span>
            </a>
            <nav class="flex flex-wrap items-center gap-x-4 gap-y-2" aria-label="Navigation principale">
                <a class="text-[13.6px] text-slate-800 underline underline-offset-4" href="?page=catalogue">Catalogue</a>
                <a class="text-[13.6px] text-slate-800 underline-offset-4 hover:underline" href="?page=bibliotheque">Ma bibliothèque</a>
                <a class="text-[13.6px] text-slate-800 underline-offset-4 hover:underline" href="?page=mon_compte">Mon compte</a>
                <a href="?page=deconnexion" class="cursor-pointer rounded-sm border border-slate-200 bg-white/60 px-3 py-1 text-[13.6px] leading-5 text-slate-800 shadow-sm hover:bg-white/85">Déconnexion</a>
            </nav>
        </div>
    </header>

    <div class="mx-auto flex max-w-[1120px] flex-col gap-12 px-4 pt-8 pb-16 min-h-screen">
        <a href="?page=catalogue" class="self-start text-[13.6px] text-slate-500 hover:text-slate-800">← Retour au catalogue</a>

        <div class="flex flex-col gap-1">
            <h1 class="text-[28px] leading-9 font-semibold text-slate-900">Ajouter une musique</h1>
            <p class="text-[15px] leading-6 text-slate-500">Complétez les informations ci-dessous pour publier un nouveau morceau dans le catalogue.</p>
        </div>

        <?php if (!empty($erreur)): ?>
            <div class="max-w-[768px] rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-[15px] leading-6 text-rose-800 drop-shadow-sm" role="alert">
                <?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="" class="flex max-w-[768px] flex-col gap-6 pt-2">
            <div class="flex flex-col gap-2">
                <label for="demo-title" class="text-[13.6px] font-medium text-slate-700">Titre *</label>
                <input type="text" id="demo-title" name="titre" maxlength="50" required
                       value="<?= htmlspecialchars($_POST['titre'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                       class="h-[42px] w-full rounded-lg border border-slate-300 bg-white px-4 py-2 text-[15.4px] text-slate-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600">
            </div>

            <div class="flex flex-col gap-2">
                <label for="demo-artist" class="text-[13.6px] font-medium text-slate-700">Artiste *</label>
                <input type="text" id="demo-artist" name="artiste" maxlength="50" required
                       value="<?= htmlspecialchars($_POST['artiste'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                       class="h-[42px] w-full rounded-lg border border-slate-300 bg-white px-4 py-2 text-[15.4px] text-slate-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600">
            </div>

            <div class="flex flex-col gap-2">
                <label for="demo-album" class="text-[13.6px] font-medium text-slate-700">Album</label>
                <input type="text" id="demo-album" name="album" maxlength="50" placeholder="Optionnel"
                       value="<?= htmlspecialchars($_POST['album'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                       class="h-[42px] w-full rounded-lg border border-slate-300 bg-white px-4 py-2 text-[15.4px] text-slate-900 placeholder:text-gray-400 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600">
            </div>

            <fieldset>
                <legend class="mb-3 text-[13.6px] font-medium text-slate-700">Durée *</legend>
                <div class="flex items-start gap-3">
                    <div class="flex w-24 flex-col gap-1">
                        <input type="number" name="minutes" value="<?= htmlspecialchars((string) ($_POST['minutes'] ?? '3'), ENT_QUOTES, 'UTF-8') ?>" min="0" max="999" aria-label="Minutes" class="h-[42px] w-full rounded-lg border border-slate-300 bg-white px-4 py-2 text-base text-slate-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600">
                        <span class="text-xs text-slate-400">Minutes</span>
                    </div>
                    <span class="pt-[7px] text-lg leading-7 text-slate-400" aria-hidden="true">:</span>
                    <div class="flex w-24 flex-col gap-1">
                        <input type="number" name="seconds" value="<?= htmlspecialchars((string) ($_POST['seconds'] ?? '0'), ENT_QUOTES, 'UTF-8') ?>" min="0" max="59" aria-label="Secondes" class="h-[42px] w-full rounded-lg border border-slate-300 bg-white px-4 py-2 text-base text-slate-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600">
                        <span class="text-xs text-slate-400">Secondes</span>
                    </div>
                </div>
            </fieldset>

            <div class="pt-4">
                <button type="submit" class="cursor-pointer rounded-lg bg-sky-600 px-5 py-2 text-[15.3px] leading-6 text-white shadow-sm hover:bg-sky-700">Enregistrer la musique</button>
            </div>
        </form>
    </div>

    <footer class="border-t border-slate-200 bg-white px-4 pt-[21px] pb-5 text-center text-[13.7px] text-slate-500">
        <p>© 2026 Musicode · IUT Laval - R3.01 Développement web 2026-2027.</p>
    </footer>
</body>

</html>