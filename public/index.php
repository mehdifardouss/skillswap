<?php
session_start();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SkillSwap | Apprendre, partager, évoluer</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['DM Sans', 'sans-serif'],
                        serif: ['Playfair Display', 'serif']
                    },
                    colors: {
                        accent: '#A78BFA',
                        dark: '#090B16'
                    }
                }
            }
        }
    </script>
</head>

<body class="bg-dark text-white font-sans">

    <!-- NAVBAR -->
    <header class="absolute top-0 left-0 w-full z-50 border-b border-white/10">
        <div class="max-w-7xl mx-auto px-6 py-6 flex items-center justify-between">

            <a href="index.php" class="text-2xl font-extrabold tracking-tight">
                Skill<span class="text-accent">Swap.</span>
            </a>

            <nav class="hidden md:flex items-center gap-10 text-sm text-gray-300">
                <a href="index.php" class="text-white hover:text-accent transition">Accueil</a>
                <a href="../ateliers/index.php" class="hover:text-accent transition">Ateliers</a>
                <a href="statistics.php" class="hover:text-accent transition">Statistiques</a>
            </nav>

            <div class="flex items-center gap-5">
                <a href="../auth/login.php" class="hidden sm:block text-sm hover:text-accent transition">
                    Connexion
                </a>

                <a href="../auth/register.php"
                   class="bg-accent text-dark px-5 py-3 rounded-full text-sm font-bold hover:bg-white transition">
                    Rejoindre →
                </a>
            </div>
            <a href="../auth/logout.php" class="logout-button"><?php if ($_SESSION['role'] == 'admin'): ?>
        <p class="bg-red">Bonjour Admin <?= $_SESSION['nom'] ?></p>
    <?php endif; ?>
    Déconnexion 
</a>

        </div>
    </header>


    <!-- HERO -->
    <main>

        <section class="relative min-h-screen flex items-center overflow-hidden">

            <div class="absolute inset-0">
                <img src="../src/images/skill.jpg"
                     alt="Communauté SkillSwap"
                     class="w-full h-full object-cover opacity-30">

                <div class="absolute inset-0 bg-gradient-to-r from-dark via-dark/90 to-dark/40"></div>
                <div class="absolute inset-0 bg-gradient-to-t from-dark via-transparent to-dark/40"></div>
            </div>
    <?php if ($_SESSION['role'] == 'admin'): ?>
        <p class="bg-red">Bonjour Admin <?= $_SESSION['nom'] ?></p>
    <?php endif; ?>


            <div class="relative max-w-7xl mx-auto px-6 w-full pt-32 pb-24">

                <div class="max-w-3xl">

                    <div class="flex items-center gap-3 mb-8">
                        <span class="w-10 h-px bg-accent"></span>
                        <span class="text-accent tracking-[0.3em] text-xs font-bold">
                            LA COMMUNAUTÉ DU SAVOIR
                        </span>
                    </div>

                    <h1 class="font-serif text-5xl sm:text-6xl md:text-8xl leading-tight">
                        Apprenez.<br>
                        Partagez.<br>
                        <span class="text-accent italic">Évoluez ensemble.</span>
                    </h1>

                    <p class="text-gray-300 text-lg leading-8 mt-8 max-w-xl">
                        Découvrez des ateliers, développez vos compétences
                        et partagez votre savoir avec une communauté passionnée.
                    </p>

                    <div class="flex flex-wrap gap-4 mt-10">

                        <a href="../ateliers/index.php"
                           class="bg-accent text-dark px-8 py-4 rounded-full font-bold hover:bg-white transition">
                            Explorer les ateliers →
                        </a>

                        <a href="../auth/register.php"
                           class="border border-white/30 px-8 py-4 rounded-full font-semibold hover:bg-white hover:text-dark transition">
                            Devenir membre
                        </a>

                    </div>

                    <div class="mt-14 flex items-center gap-3 text-sm text-gray-400">
                        <span class="w-2 h-2 rounded-full bg-green-400"></span>
                        Une compétence partagée est une compétence qui grandit.
                    </div>

                </div>

            </div>

            <div class="absolute bottom-8 left-6 right-6 max-w-7xl mx-auto flex justify-between text-xs tracking-widest text-gray-500">
                <span>APPRENDRE AUTREMENT</span>
                <span>SKILLSWAP © 2026</span>
            </div>

        </section>


        <!-- INTRODUCTION -->
        <section class="py-28 px-6">

            <div class="max-w-7xl mx-auto grid md:grid-cols-2 gap-16 items-center">

                <div>
                    <span class="text-accent text-xs font-bold tracking-[0.3em]">
                        NOTRE PHILOSOPHIE
                    </span>

                    <h2 class="font-serif text-4xl md:text-6xl leading-tight mt-6">
                        Le savoir prend de la valeur quand il est
                        <span class="text-accent italic">partagé.</span>
                    </h2>
                </div>

                <div>
                    <p class="text-gray-400 text-lg leading-9">
                        SkillSwap connecte les personnes qui souhaitent apprendre
                        avec celles qui veulent transmettre leurs connaissances.
                        Chacun possède une compétence qui peut inspirer quelqu'un.
                    </p>

                    <a href="../ateliers/index.php"
                       class="inline-block mt-8 text-accent font-semibold hover:text-white transition">
                        Découvrir notre communauté →
                    </a>
                </div>

            </div>

        </section>


        <!-- FEATURES -->
        <section class="py-24 bg-[#0E1020] px-6">

            <div class="max-w-7xl mx-auto">

                <div class="flex flex-col md:flex-row justify-between md:items-end gap-6 mb-14">

                    <div>
                        <span class="text-accent text-xs font-bold tracking-[0.3em]">
                            POURQUOI SKILLSWAP ?
                        </span>

                        <h2 class="font-serif text-4xl md:text-5xl mt-5">
                            Bien plus qu'un atelier.
                        </h2>
                    </div>

                    <a href="../ateliers/index.php"
                       class="text-accent hover:text-white transition">
                        Voir les ateliers →
                    </a>

                </div>


                <div class="grid md:grid-cols-3 gap-6">

                    <article class="group border border-white/10 p-9 rounded-2xl hover:border-accent/60 hover:bg-white/[0.03] transition">
                        <span class="text-gray-500 text-sm">01 / DÉCOUVRIR</span>
                        <div class="text-4xl text-accent mt-10">✳</div>

                        <h3 class="text-2xl font-bold mt-7">Découvrez</h3>

                        <p class="text-gray-400 leading-7 mt-4">
                            Explorez des ateliers dans différents domaines
                            et trouvez votre prochaine passion.
                        </p>
                    </article>


                    <article class="group border border-accent/40 bg-accent/[0.08] p-9 rounded-2xl hover:bg-accent/[0.13] transition">
                        <span class="text-accent text-sm">02 / APPRENDRE</span>
                        <div class="text-4xl text-accent mt-10">↗</div>

                        <h3 class="text-2xl font-bold mt-7">Apprenez</h3>

                        <p class="text-gray-300 leading-7 mt-4">
                            Développez vos compétences grâce à des personnes
                            qui aiment partager leur expérience.
                        </p>
                    </article>


                    <article class="group border border-white/10 p-9 rounded-2xl hover:border-accent/60 hover:bg-white/[0.03] transition">
                        <span class="text-gray-500 text-sm">03 / TRANSMETTRE</span>
                        <div class="text-4xl text-accent mt-10">✦</div>

                        <h3 class="text-2xl font-bold mt-7">Enseignez</h3>

                        <p class="text-gray-400 leading-7 mt-4">
                            Organisez vos propres ateliers et transmettez
                            ce que vous savez faire.
                        </p>
                    </article>

                </div>

            </div>

        </section>


        <!-- CALL TO ACTION -->
        <section class="py-28 px-6">

            <div class="max-w-7xl mx-auto rounded-3xl bg-gradient-to-br from-[#252044] to-[#111426] border border-white/10 p-10 md:p-16 flex flex-col md:flex-row justify-between items-start md:items-center gap-10">

                <div>
                    <span class="text-accent text-xs font-bold tracking-[0.3em]">
                        C'EST À VOUS DE JOUER
                    </span>

                    <h2 class="font-serif text-4xl md:text-6xl mt-5 leading-tight">
                        Votre prochain savoir-faire
                        <span class="text-accent italic">commence ici.</span>
                    </h2>
                </div>

                <a href="../auth/register.php"
                   class="shrink-0 bg-accent text-dark px-8 py-4 rounded-full font-bold hover:bg-white transition">
                    Rejoindre SkillSwap →
                </a>

            </div>

        </section>

    </main>


    <!-- FOOTER -->
    <footer class="border-t border-white/10 py-10 px-6">

        <div class="max-w-7xl mx-auto flex flex-col md:flex-row justify-between items-center gap-5">

            <a href="index.php" class="text-2xl font-extrabold">
                Skill<span class="text-accent">Swap.</span>
            </a>

            <p class="text-gray-500 text-sm">
                Apprendre · Partager · Évoluer
            </p>

            <span class="text-gray-600 text-xs">
                © 2026 SkillSwap. Tous droits réservés.
            </span>

        </div>

    </footer>

</body>
</html>
```