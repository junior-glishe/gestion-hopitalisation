<!-- app/views/connexion/inscription.php -->
<?php include __DIR__ . '/../partials/flash.php'; ?>
<?php $titre = "Inscription - MediTrace";
ob_start(); ?>

<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Inter', sans-serif;
    }

    .input-focus:focus {
        outline: none;
        border-color: #0d6b4e;
        box-shadow: 0 0 0 3px rgba(13, 107, 78, 0.1);
    }
</style>

<div class="flex min-h-screen">
    <!-- Section gauche - Formulaire (40%) -->
    <div class="w-full lg:w-2/5 flex items-center justify-center px-6 py-12 overflow-y-auto">
        <div class="max-w-lg w-full">
            <!-- Logo -->
            <div class="text-center mb-6">
                <div class="flex justify-center mb-4">
                    <div class="w-16 h-16 bg-gradient-to-br from-green-500 to-green-700 rounded-2xl flex items-center justify-center shadow-lg">
                        <i class="fas fa-hospital-user text-white text-2xl"></i>
                    </div>
                </div>
                <h1 class="text-2xl font-bold text-gray-800">Créer un compte <span class="text-green-700">patient</span></h1>
                <p class="text-gray-500 text-sm mt-2">Inscrivez-vous pour accéder à vos services médicaux</p>
            </div>

            <!-- Formulaire -->
            <form method="POST" action="index.php?p=connexion/inscription" class="space-y-4">
                <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrf_token ?? '') ?>">

                <div class="grid md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            <i class="fas fa-user mr-1 text-gray-400"></i>Nom *
                        </label>
                        <input type="text" name="nom" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl bg-white input-focus transition" placeholder="Miette" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            <i class="fas fa-user mr-1 text-gray-400"></i>Prénom *
                        </label>
                        <input type="text" name="prenom" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl bg-white input-focus transition" placeholder="Junior" required>
                    </div>
                </div>

                <div class="grid md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            <i class="fas fa-calendar-alt mr-1 text-gray-400"></i>Date naissance
                        </label>
                        <input type="date" name="date_naissance" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl bg-white input-focus transition">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            <i class="fas fa-venus-mars mr-1 text-gray-400"></i>Sexe
                        </label>
                        <select name="sexe" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl bg-white input-focus transition">
                            <option value="M">Masculin</option>
                            <option value="F">Féminin</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        <i class="fas fa-envelope mr-1 text-gray-400"></i>Email *
                    </label>
                    <input type="email" name="email" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl bg-white input-focus transition" placeholder="junior@email.com" required>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        <i class="fas fa-phone mr-1 text-gray-400"></i>Téléphone
                    </label>
                    <input type="tel" name="telephone" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl bg-white input-focus transition" placeholder="01 23 45 67 89">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        <i class="fas fa-home mr-1 text-gray-400"></i>Adresse
                    </label>
                    <input type="text" name="adresse" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl bg-white input-focus transition" placeholder="123 rue de Cotonou">
                </div>

                <div class="grid md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            <i class="fas fa-lock mr-1 text-gray-400"></i>Mot de passe *
                        </label>
                        <input type="password" name="mot_de_passe" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl bg-white input-focus transition" placeholder="••••••••" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            <i class="fas fa-check-circle mr-1 text-gray-400"></i>Confirmer *
                        </label>
                        <input type="password" name="confirm_password" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl bg-white input-focus transition" placeholder="••••••••" required>
                    </div>
                </div>

                <button type="submit" class="w-full py-3 bg-gradient-to-r from-green-600 to-green-700 text-white rounded-xl font-medium hover:from-green-700 hover:to-green-800 transition shadow-md mt-4">
                    <i class="fas fa-user-plus mr-2"></i>Créer mon compte
                </button>
            </form>

            <!-- Lien connexion -->
            <div class="text-center mt-6">
                <p class="text-sm text-gray-500">
                    Déjà inscrit ?
                    <a href="index.php?p=connexion/login" class="text-green-700 font-semibold hover:underline">
                        <i class="fas fa-sign-in-alt mr-1"></i>Se connecter
                    </a>
                </p>
            </div>
        </div>
    </div>

    <!-- Section droite - Image (60%) - AGRANDIE -->
    <div class="hidden lg:block lg:w-4/5 relative">
        <img
            src="https://i.pinimg.com/736x/48/d7/19/48d7196dcdb9c8a4382103f83a4a5353.jpg"
            alt="Médecin et patient"
            class="absolute inset-0 w-full h-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-black/20"></div>

        <div class="absolute bottom-10 left-0 right-0 text-center px-6">
            <div class="flex justify-center mb-4">
                <div class="w-16 h-16 bg-white/20 backdrop-blur rounded-2xl flex items-center justify-center">
                    <i class="fas fa-hospital-user text-white text-3xl"></i>
                </div>
            </div>
            <h3 class="text-2xl font-bold text-white mb-2">Prenez soin de votre santé</h3>
            <p class="text-white/80 text-sm">Accédez à vos résultats, ordonnances et rendez-vous en ligne</p>
        </div>
    </div>
</div>

<?php
$contenu = ob_get_clean();
require __DIR__ . '/../layouts/main.php';
?>