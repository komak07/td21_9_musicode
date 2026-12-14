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
            <a class="inline-flex items-center gap-3 text-[22.7px] leading-8 font-semibold tracking-[0.6px] text-slate-800"
                href="#">
                <!--<img class="block size-10" src="../public/assets/logo.svg" width="40" height="40" alt="">-->
                <span>Musicode</span>
            </a>
            <nav class="flex flex-wrap items-center gap-x-4 gap-y-2" aria-label="Navigation principale">
                <a class="text-[13.6px] text-slate-800 underline-offset-4 hover:underline" href=".?page=catalogue"
                    aria-current="page">Catalogue</a>
                <a class="text-[13.6px] text-slate-800 underline underline-offset-4" href="">Connexion</a>
                <a class="text-[13.6px] text-slate-800 underline-offset-4 hover:underline"
                    href="?page=inscription">Inscription</a>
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
            class="mx-auto flex w-full max-w-[448px] flex-col gap-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-lg sm:p-8">
            <h1 class="text-[28.2px] leading-9 font-semibold text-slate-900">Connexion</h1>

            <form method="post" action="index.php?page=connexion" class="flex flex-col gap-5">
                <div class="flex flex-col gap-2">
                    <label for="demo-login-email" class="text-[13.6px] text-slate-700">Adresse e-mail</label>
                    <input type="email" id="demo-login-email" autocomplete="off" name="mail_util" required
                        class="h-[42px] w-full rounded-lg border <?= !empty($erreur) ? 'border-rose-700' : 'border-slate-300' ?> bg-white px-4 py-2 text-[15.4px] text-slate-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600">
                </div>
                <div class="flex flex-col gap-2">
                    <label for="demo-login-pw" class="text-[13.6px] text-slate-700">Mot de passe</label>
                    <input type="password" id="demo-login-pw" autocomplete="off" name="mdp_util" required
                        class="h-[42px] w-full rounded-lg border <?= !empty($erreur) ? 'border-rose-700' : 'border-slate-300' ?> bg-white px-4 py-2 text-[15.4px] text-slate-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600">
                    <?php if (!empty($erreur)): ?>
                        <p class="text-[12.5px] leading-4 text-rose-700">
                            <?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?>
                        </p>
                    <?php endif; ?>
                </div>
                <button type="submit"
                    class="w-full cursor-pointer rounded-lg bg-linear-to-r from-sky-400 to-indigo-400 py-2 text-[15.5px] leading-6 font-medium text-white hover:brightness-105">Se
                    connecter</button>
            </form>
            <p class="text-[13.9px] text-slate-500">Pas encore de compte ? <a href="?page=inscription"
                    class="text-sky-600 hover:underline">Créer un compte</a>.</p>
        </section>
    </div>
    <footer class="border-t border-slate-200 bg-white px-4 pt-[21px] pb-5 text-center text-[13.7px] text-slate-500">
        <p>© 2026 Musicode · IUT Laval - R3.01 Développement web 2026-2027.</p>
    </footer>
</body>


</html>