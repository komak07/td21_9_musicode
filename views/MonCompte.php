<?php
$errNom = !empty($erreur) && str_contains(mb_strtolower($erreur), 'nom');
$errMdp = !empty($erreur) && str_contains(mb_strtolower($erreur), 'mots de passe');
$nomAffiche = $_POST['nom'] ?? get_util($_SESSION['mail'])['nom_util'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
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
                <span>Musicode</span>
            </a>
            <nav class="flex flex-wrap items-center gap-x-4 gap-y-2" aria-label="Navigation principale">
                <a class="text-[13.6px] text-slate-800 underline-offset-4 hover:underline"
                    href="?page=catalogue">Catalogue</a>
                <a class="text-[13.6px] text-slate-800 underline-offset-4 hover:underline" href="?page=bibliotheque"
                    aria-current="page">Ma bibliothèque</a>
                <a class="text-[13.6px] text-slate-800 underline underline-offset-4 hover:underline" href="#">Mon
                    compte</a>
                <form method="post" action="?page=deconnexion">
                    <button type="submit"
                        class="cursor-pointer rounded-sm border border-slate-200 bg-white/60 px-3 py-1 text-[13.6px] leading-5 text-slate-800 shadow-sm hover:bg-white/85">Déconnexion</button>
                </form>
            </nav>
        </div>
    </header>

    <div class="mx-auto flex max-w-[1120px] flex-col gap-12 px-4 pt-8 pb-16 min-h-screen">
        <!-- la div importante qui prend tout le contenu -->
        <?php if (!empty($erreur)): ?>
            <div class="rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-[15px] leading-6 text-rose-800 drop-shadow-sm"
                role="alert">
                <?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>
        <section
            class="mx-auto flex w-full max-w-[512px] flex-col gap-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-lg sm:p-8">
            <h1 class="text-[28.2px] leading-9 font-semibold text-slate-900">Mon compte</h1>
            <form method="post" action="?page=mon_compte" class="flex flex-col gap-5">
                <div class="flex flex-col gap-2">
                    <label for="demo-acc-name" class="text-[13.6px] text-slate-700">Nom d’affichage</label>
                    <input type="text" id="demo-acc-name" name="nom"
                        value="<?= get_util($_SESSION['mail'])['nom_util'] ?>"
                        class="h-[42px] w-full rounded-lg border border-slate-300 bg-white px-4 py-2 text-[15.4px] text-slate-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600">
                </div>
                <div class="grid gap-5 sm:grid-cols-2">
                    <div class="flex flex-col gap-2">
                        <label for="demo-acc-pw" class="text-[13.6px] text-slate-700">Nouveau mot de passe</label>
                        <input type="password" id="demo-acc-pw" name="pwd"
                            class="h-[42px] w-full rounded-lg border <?= !empty($errMdp) ? 'border-rose-700' : 'border-slate-300' ?> bg-white px-4 py-2 text-[15.4px] text-slate-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600">
                        <p class="-mt-1 text-xs text-slate-500">Laissez vide pour conserver l’actuel.</p>
                        
                    </div>
                    <div class="flex flex-col gap-2">
                        <label for="demo-acc-pw2" class="text-[13.6px] text-slate-700">Confirmation</label>
                        <input type="password" id="demo-acc-pw2" name="pwd_confirm"
                            class="h-[42px] w-full rounded-lg border <?= !empty($errMdp) ? 'border-rose-700' : 'border-slate-300' ?> bg-white px-4 py-2 text-[15.4px] text-slate-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600">
                        
                    </div>
                </div>
                <?php if ($errMdp): ?>
                            <p class="-mt-3 text-[12.5px] leading-4 text-rose-700">
                                <?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?>
                            </p>
                        <?php endif; ?>
                <button type="submit"
                    class="w-full cursor-pointer rounded-lg bg-linear-to-r from-purple-400 to-pink-400 py-2 text-[15.5px] leading-6 font-medium text-white hover:brightness-105">Mettre
                    à jour</button>
            </form>
        </section>

    </div>

    <footer class="border-t border-slate-200 bg-white px-4 pt-[21px] pb-5 text-center text-[13.7px] text-slate-500">
        <p>© 2026 Musicode · IUT Laval - R3.01 Développement web 2026-2027.</p>
    </footer>
</body>

</html>