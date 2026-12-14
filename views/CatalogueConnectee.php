<?php
$listeMusiques = $musiques ?? [];
$ficheMusique = $ficheMusique ?? null;
$message = $message ?? '';
$erreur = $erreur ?? '';
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Musicode</title>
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
            <a class="inline-flex items-center gap-3 text-[22.7px] leading-8 font-semibold tracking-[0.6px] text-slate-800"
                href="?page=catalogue">
                <!--<img class="block size-10" src="../public/assets/logo.svg" width="40" height="40" alt="">-->
                <span>Musicode</span>
            </a>
            <nav class="flex flex-wrap items-center gap-x-4 gap-y-2" aria-label="Navigation principale">
                <a class="text-[13.6px] text-slate-800 underline underline-offset-4" href="?page=catalogue"
                    aria-current="page">Catalogue</a>
                <a class="text-[13.6px] text-slate-800 underline-offset-4 hover:underline" href="?page=bibliotheque">Ma
                    bibliothèque</a>
                <a class="text-[13.6px] text-slate-800 underline-offset-4 hover:underline" href="?page=mon_compte">Mon
                    compte</a>
                <a href="?page=deconnexion"
                    class="inline-block cursor-pointer rounded-sm border border-slate-200 bg-white/60 px-3 py-1 text-[13.6px] leading-5 text-slate-800 shadow-sm hover:bg-white/85">
                    Déconnexion
                </a>
            </nav>
        </div>
    </header>

    <div class="mx-auto flex max-w-[1120px] flex-col gap-12 px-4 pt-8 pb-16 min-h-screen">
        <?php if (!empty($message)): ?>
            <div class="rounded-lg border border-sky-200 bg-sky-50 px-4 py-3 text-sm text-sky-900" role="status">
                <?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($erreur)): ?>
            <div class="rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-900" role="alert">
                <?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <div class="flex flex-col gap-1">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div class="flex flex-col gap-1">
                    <h1 class="text-[28px] leading-9 font-semibold text-slate-900">Catalogue des musiques</h1>
                    <p class="text-[15px] leading-6 text-slate-500">Découvrez les morceaux disponibles et ajoutez-les à votre bibliothèque.</p>
                </div>
                <a href="?page=ajoutMusique" class="inline-flex items-center gap-2 rounded-lg bg-sky-600 px-4 py-2 text-[13.8px] font-medium text-white shadow-sm hover:bg-sky-700">
                    <span class="text-lg leading-[18px]" aria-hidden="true">＋</span> Nouvelle musique
                </a>
            </div>
        </div>

        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            <?php foreach ($listeMusiques as $musique): ?>
                <article class="flex flex-col gap-2 rounded-2xl border border-slate-200 bg-white p-5 shadow-md">
                    <h2 class="text-[19px] leading-7 font-semibold">
                        <a class="text-slate-900 hover:text-sky-700"
                            href="?page=catalogue&fiche=<?= urlencode((string) $musique['id_mus']) ?>">
                            <?= htmlspecialchars((string) $musique['nom_mus'], ENT_QUOTES, 'UTF-8') ?>
                        </a>
                    </h2>
                    <p class="text-[13.6px] text-slate-500">
                        <?= htmlspecialchars((string) $musique['aut_mus'], ENT_QUOTES, 'UTF-8') ?>
                        <?php if (!empty($musique['alb_mus'])): ?>
                            · Album : <?= htmlspecialchars((string) $musique['alb_mus'], ENT_QUOTES, 'UTF-8') ?>
                        <?php endif; ?>
                    </p>
                    <p class="pt-2 text-xs text-slate-400">Durée :
                        <?= sprintf("%02d'%02d\"", intdiv((int) $musique['dur_mus'], 60), (int) $musique['dur_mus'] % 60) ?>
                    </p>
                    <div class="mt-auto flex items-center justify-between gap-2 pt-3">
                        <a href="?page=catalogue&fiche=<?= urlencode((string) $musique['id_mus']) ?>"
                            class="text-[13.7px] text-sky-600 hover:underline">Voir la fiche</a>
                        <form method="post" action="?page=catalogue">
                            <input type="hidden" name="action" value="add_bibliotheque">
                            <input type="hidden" name="id_mus"
                                value="<?= htmlspecialchars((string) $musique['id_mus'], ENT_QUOTES, 'UTF-8') ?>">
                            <button type="submit"
                                class="cursor-pointer rounded-lg border border-sky-200 bg-sky-50 px-3 py-1 text-xs font-medium text-sky-700 hover:bg-sky-100">
                                + Ajouter à ma bibliothèque
                            </button>
                        </form>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

        <?php if ($ficheMusique !== null): ?>
            <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4 backdrop-blur-xs">
                <div class="flex w-full max-w-[820px] flex-col gap-4 rounded-2xl bg-white p-6 shadow-2xl">
                    <div class="rounded-lg border border-dashed border-slate-300 p-6">
                        <div class="mx-auto flex max-w-[768px] flex-col gap-4">
                            <a href="?page=catalogue" class="self-start text-[13.6px] text-slate-500 hover:text-slate-800">
                                ← Retour au catalogue
                            </a>
                            <article class="flex flex-col gap-2 rounded-3xl border border-slate-200 bg-white p-6 shadow-lg sm:p-8">
                                <h1 class="text-[28px] leading-9 font-semibold text-slate-900 sm:text-[34px] sm:leading-10">
                                    <?= htmlspecialchars((string) $ficheMusique['nom_mus'], ENT_QUOTES, 'UTF-8') ?>
                                </h1>
                                <p class="text-[17px] leading-7 text-slate-600">
                                    Par <?= htmlspecialchars((string) $ficheMusique['aut_mus'], ENT_QUOTES, 'UTF-8') ?>
                                </p>
                                <?php if (!empty($ficheMusique['alb_mus'])): ?>
                                    <p class="pt-4 text-[13.7px] text-slate-500">
                                        Album : <?= htmlspecialchars((string) $ficheMusique['alb_mus'], ENT_QUOTES, 'UTF-8') ?>
                                    </p>
                                <?php endif; ?>
                                <p class="pt-2 text-sm text-slate-500">
                                    Durée : <?= sprintf("%02d'%02d\"", intdiv((int) $ficheMusique['dur_mus'], 60), (int) $ficheMusique['dur_mus'] % 60) ?>
                                </p>
                                <div class="pt-9">
                                    <form method="post" action="?page=catalogue">
                                        <input type="hidden" name="action" value="add_bibliotheque">
                                        <input type="hidden" name="id_mus"
                                            value="<?= htmlspecialchars((string) $ficheMusique['id_mus'], ENT_QUOTES, 'UTF-8') ?>">
                                        <button type="submit"
                                            class="cursor-pointer rounded-lg bg-linear-to-r from-sky-400 to-indigo-400 px-5 py-2 text-[15.4px] leading-6 font-medium text-white hover:brightness-105">
                                            Ajouter à ma bibliothèque
                                        </button>
                                    </form>
                                </div>
                            </article>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <footer class="border-t border-slate-200 bg-white px-4 pt-[21px] pb-5 text-center text-[13.7px] text-slate-500">
        <p>© 2026 Musicode · IUT Laval - R3.01 Développement web 2026-2027.</p>
    </footer>
</body>

</html>