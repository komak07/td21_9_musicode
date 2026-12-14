<?php include "../model/BDDmodel.php" ?>
<!DOCTYPE html>
<html lang="en">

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
            <a class="inline-flex items-center gap-3 text-[22.7px] leading-8 font-semibold tracking-[0.6px] text-slate-800" href="#">
                <!--<img class="block size-10" src="../public/assets/logo.svg" width="40" height="40" alt="">-->
                <span>Musicode</span>
            </a>
            <nav class="flex flex-wrap items-center gap-x-4 gap-y-2" aria-label="Navigation principale">
                <a class="text-[13.6px] text-slate-800 underline underline-offset-4" href="#" aria-current="page">Catalogue</a>
                <a class="text-[13.6px] text-slate-800 underline-offset-4 hover:underline" href="#">Connexion</a>
                <a class="text-[13.6px] text-slate-800 underline-offset-4 hover:underline" href="#">Inscription</a>
                <button type="button" class="cursor-pointer rounded-sm border border-slate-200 bg-white/60 px-3 py-1 text-[13.6px] leading-5 text-slate-800 shadow-sm hover:bg-white/85">Déconnexion</button>
            </nav>
        </div>
    </header>

    <div class="mx-auto flex max-w-[1120px] flex-col gap-12 px-4 pt-8 pb-16 min-h-screen"> <!-- la div importante qui prend tout le contenu, OLALA JSUIS TROP CHAUD ! -->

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
            <?php foreach(get_musiques() as $musique){ ?>

                <article class="flex flex-col gap-2 rounded-2xl border border-slate-200 bg-white p-5 shadow-md">
                <h2 class="text-[19px] leading-7 font-semibold"><a class="text-slate-900 hover:text-sky-700" href="#"><?= $musique['nom_mus']?></a></h2>
                <p class="text-[13.6px] text-slate-500"><?= $musique['aut_mus']," . ", $musique['alb_mus']?></p>
                <p class="pt-2 text-xs text-slate-400">Durée : <?= intdiv($musique['dur_mus'],60)?> '' <?= $musique['dur_mus']%60?>''</p>
                <div class="mt-auto flex items-center justify-between gap-2 pt-3">
                    <a href="ficheMusique.php?id_mus<?$musique['id_mus']?>" class="text-[13.7px] text-sky-600 hover:underline">Voir la fiche</a>
                    <span class="text-xs text-slate-400">Connectez-vous pour ajouter</span>
                </div>
            </article>

            <?php } ?>
            <!--<article class="flex flex-col gap-2 rounded-2xl border border-slate-200 bg-white p-5 shadow-md">
                <h2 class="text-[19px] leading-7 font-semibold"><a class="text-slate-900 hover:text-sky-700" href="#">Bohemian Rhapsody</a></h2>
                <p class="text-[13.6px] text-slate-500">Queen · Album : A Night at the Opera</p>
                <p class="pt-2 text-xs text-slate-400">Durée : 05''54''</p>
                <div class="mt-auto flex items-center justify-between gap-2 pt-3">
                    <a href="#" class="text-[13.7px] text-sky-600 hover:underline">Voir la fiche</a>
                    <span class="text-xs text-slate-400">Connectez-vous pour ajouter</span>
                </div>
            </article>

            <article class="flex flex-col gap-2 rounded-2xl border border-slate-200 bg-white p-5 shadow-md">
                <h2 class="text-[19px] leading-7 font-semibold"><a class="text-slate-900 hover:text-sky-700" href="#">Imagine</a></h2>
                <p class="text-[13.6px] text-slate-500">John Lennon · Album : Imagine</p>
                <p class="pt-2 text-xs text-slate-400">Durée : 03''03''</p>
                <div class="mt-auto flex items-center justify-between gap-2 pt-3">
                    <a href="#" class="text-[13.7px] text-sky-600 hover:underline">Voir la fiche</a>
                    <span class="text-xs text-slate-400">Connectez-vous pour ajouter</span>
                </div>
            </article>

            <article class="flex flex-col gap-2 rounded-2xl border border-slate-200 bg-white p-5 shadow-md">
                <h2 class="text-[19px] leading-7 font-semibold"><a class="text-slate-900 hover:text-sky-700" href="#">Stairway to Heaven</a></h2>
                <p class="text-[13.6px] text-slate-500">Led Zeppelin · Album : Led Zeppelin IV</p>
                <p class="pt-2 text-xs text-slate-400">Durée : 08''02''</p>
                <div class="mt-auto flex items-center justify-between gap-2 pt-3">
                    <a href="#" class="text-[13.7px] text-sky-600 hover:underline">Voir la fiche</a>
                    <span class="text-xs text-slate-400">Connectez-vous pour ajouter</span>
                </div>
            </article>-->
        </div>

    </div>

    <footer class="border-t border-slate-200 bg-white px-4 pt-[21px] pb-5 text-center text-[13.7px] text-slate-500">
        <p>© 2026 Musicode · IUT Laval - R3.01 Développement web 2026-2027.</p>
    </footer>
</body>

</html>