<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ma bibliothèque - Musicode</title>
    <!-- Tailwind CSS v4 via CDN -->
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4.1.11"></script>
    <style type="text/tailwindcss">
        @theme {
            --font-sans: "Inter", ui-sans-serif, system-ui, sans-serif;
        }
    </style>
</head>

<body>
    <header>
        <!--<div class="overflow-hidden rounded-lg border border-dashed border-slate-300">-->
            <header class="bg-linear-to-r from-sky-300 to-indigo-400 py-4 drop-shadow-sm">
                <div class="mx-auto flex max-w-[1152px] flex-wrap items-center justify-between gap-x-6 gap-y-3 px-4">
                    <a class="inline-flex items-center gap-3 text-[22.7px] leading-8 font-semibold tracking-[0.6px] text-slate-800"
                        href="?page=catalogue">
                        <span>Musicode</span>
                    </a>
                    <nav class="flex flex-wrap items-center gap-x-4 gap-y-2" aria-label="Navigation principale">
                        <a class="text-[13.6px] text-slate-800 underline-offset-4 hover:underline"
                            href="?page=catalogue">Catalogue</a>
                        <a class="text-[13.6px] text-slate-800 underline underline-offset-4 hover:underline"
                            href="?page=bibliotheque" aria-current="page">Ma bibliothèque</a>
                        <a class="text-[13.6px] text-slate-800 underline-offset-4 hover:underline"
                            href="?page=mon_compte">Mon compte</a>
                        <form method="post" action="?page=deconnexion">
                            <button type="submit"
                                class="cursor-pointer rounded-sm border border-slate-200 bg-white/60 px-3 py-1 text-[13.6px] leading-5 text-slate-800 shadow-sm hover:bg-white/85">Déconnexion</button>
                        </form>
                    </nav>
                </div>
            </header>
        <!--</div>-->
    </header>

    <!-- CORPS DE PAGE -->
    <div class="mx-auto flex max-w-[1120px] flex-col gap-12 px-4 pt-8 pb-16 min-h-screen">
        <main>
            <!-- bandeau validation -->
            <?php if (!empty($message)): ?>
                <div class="rounded-lg border border-sky-200 bg-sky-50 px-4 py-3 text-[15px] leading-6 text-sky-900 drop-shadow-sm"
                    role="status"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></div>
                <br>
            <?php endif; ?>

            <?php if (!empty($erreur)): ?>
                <div class="rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-[15px] leading-6 text-rose-900 drop-shadow-sm"
                    role="alert"><?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?></div>
                <br>
            <?php endif; ?>

            <!-- TITRE de page -->
            <div class="flex flex-col gap-1">
                <h1 class="text-[28px] leading-9 font-semibold text-slate-900">Ma bibliothèque</h1>
                <p class="text-[15px] leading-6 text-slate-500">Gérez vos morceaux préférés et ajustez vos notes.</p>
            </div>
            <br>

            <!-- GRILLE de travail -->
            <?php if (empty($musics) && empty($erreur)): ?>
                <p class="text-[15px] text-slate-500">Votre bibliothèque est vide pour le moment.</p>
            <?php else: ?>
                <div class="grid gap-6 sm:grid-cols-2">
                    <?php foreach ($musics as $music): ?>
                        <?php $ratingInputId = 'rating-' . htmlspecialchars((string) $music['id'], ENT_QUOTES, 'UTF-8'); ?>
                        <article class="flex flex-col gap-1 rounded-2xl border border-slate-200 bg-white p-6 shadow-md">
                            <h2 class="text-[19px] leading-7 font-semibold">
                                <a class="text-slate-900 hover:text-sky-700" href="#">
                                    <?= htmlspecialchars((string) $music['title'], ENT_QUOTES, 'UTF-8') ?>
                                </a>
                            </h2>
                            <p class="text-[13.6px] text-slate-500">
                                <?= htmlspecialchars((string) $music['author'], ENT_QUOTES, 'UTF-8') ?> · Album :
                                <?= htmlspecialchars((string) $music['album'], ENT_QUOTES, 'UTF-8') ?>
                            </p>
                            <p class="pt-2 text-xs text-slate-400">
                                Durée : <?= htmlspecialchars((string) sprintf("%02d'%02d\"", intdiv((int) $music['duration'], 60), (int) $music['duration'] % 60), ENT_QUOTES, 'UTF-8') ?>
                            </p>

                            <form method="post" class="flex flex-wrap items-center gap-3 pt-3">
                                <input type="hidden" name="action" value="update">
                                <input type="hidden" name="id_mus" value="<?= htmlspecialchars((string) $music['id'], ENT_QUOTES, 'UTF-8') ?>">
                                <label for="<?= $ratingInputId ?>" class="text-[13.6px] text-slate-600">Note</label>
                                <input type="number" id="<?= $ratingInputId ?>" name="rating" min="0" max="5" step="1"
                                    value="<?= htmlspecialchars((string) ($music['note'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                                    class="w-16 rounded-lg border border-slate-300 bg-white px-2 py-1 text-center text-base leading-6 text-slate-900">
                                <button type="submit"
                                    class="cursor-pointer rounded-lg border border-purple-200 bg-purple-100 px-3 py-1 text-[13.7px] leading-5 text-purple-700 hover:brightness-95">Mettre
                                    à jour</button>
                            </form>

                            <form method="post" class="pt-3" onsubmit="return confirm('Retirer cette musique de votre bibliothèque ?');">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id_mus" value="<?= htmlspecialchars((string) $music['id'], ENT_QUOTES, 'UTF-8') ?>">
                                <button type="submit"
                                    class="cursor-pointer rounded-lg border border-rose-200 bg-rose-100 px-3 py-1 text-[13.7px] leading-5 text-rose-700 hover:brightness-95">Retirer
                                    de ma bibliothèque</button>
                            </form>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </main>
    </div>

    <footer>
        <!--<div class="overflow-hidden rounded-lg border border-dashed border-slate-300">-->
            <footer
                class="border-t border-slate-200 bg-white px-4 pt-[21px] pb-5 text-center text-[13.7px] text-slate-500">
                <p>© 2026 Musicode · IUT Laval - R3.01 Développement web 2026-2027.</p>
            </footer>
        <!--</div>-->
    </footer>
</body>

</html>