<!-- app/views/connexion/login.php -->
<?php include __DIR__ . '/../partials/flash.php'; ?>
<?php $titre = "Connexion - MediTrace";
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

    .role-card {
        transition: all 0.2s ease;
        cursor: pointer;
    }

    .role-card.selected {
        border-color: #0d6b4e;
        background: #f0fdf4;
    }

    .role-card.selected .role-icon {
        background: #0d6b4e;
    }

    .role-card.selected .role-icon i {
        color: white;
    }

    .role-card.selected .role-name {
        color: #0d6b4e;
        font-weight: 600;
    }
</style>

<div class="flex min-h-screen">
    <!-- Section gauche - Formulaire (40%) -->
    <div class="w-full lg:w-2/5 flex items-center justify-center px-6 py-12 overflow-y-auto">
        <div class="max-w-md w-full">
            <!-- Logo -->
            <div class="text-center mb-8">
                <div class="flex justify-center mb-4">
                    <div class="w-16 h-16 bg-gradient-to-br from-green-500 to-green-700 rounded-2xl flex items-center justify-center shadow-lg">
                        <i class="fas fa-hospital-user text-white text-2xl"></i>
                    </div>
                </div>
                <h1 class="text-2xl font-bold text-gray-800">Medi<span class="text-green-700">Trace</span></h1>
                <p class="text-gray-500 text-sm mt-2">Connectez-vous à votre espace</p>
            </div>

            <!-- Sélection du rôle -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-3">Je suis :</label>
                <div class="grid grid-cols-2 gap-3">
                    <!-- Patient -->
                    <div class="role-card border border-gray-200 rounded-xl p-3 text-center" data-role="patient">
                        <div class="role-icon w-10 h-10 bg-gray-100 rounded-xl flex items-center justify-center mx-auto mb-2 transition">
                            <i class="fas fa-user-injured text-green-700 text-lg"></i>
                        </div>
                        <span class="role-name text-sm text-gray-700 transition">Patient</span>
                    </div>

                    <!-- Médecin -->
                    <div class="role-card border border-gray-200 rounded-xl p-3 text-center" data-role="medecin">
                        <div class="role-icon w-10 h-10 bg-gray-100 rounded-xl flex items-center justify-center mx-auto mb-2 transition">
                            <i class="fas fa-user-md text-green-700 text-lg"></i>
                        </div>
                        <span class="role-name text-sm text-gray-700 transition">Médecin</span>
                    </div>

                    <!-- Infirmier -->
                    <div class="role-card border border-gray-200 rounded-xl p-3 text-center" data-role="infirmier">
                        <div class="role-icon w-10 h-10 bg-gray-100 rounded-xl flex items-center justify-center mx-auto mb-2 transition">
                            <i class="fas fa-syringe text-green-700 text-lg"></i>
                        </div>
                        <span class="role-name text-sm text-gray-700 transition">Infirmier</span>
                    </div>

                    <!-- Administrateur -->
                    <div class="role-card border border-gray-200 rounded-xl p-3 text-center" data-role="administrateur">
                        <div class="role-icon w-10 h-10 bg-gray-100 rounded-xl flex items-center justify-center mx-auto mb-2 transition">
                            <i class="fas fa-shield-alt text-green-700 text-lg"></i>
                        </div>
                        <span class="role-name text-sm text-gray-700 transition">Administrateur</span>
                    </div>
                </div>
            </div>

            <!-- Formulaire -->
            <form id="loginForm" method="POST" action="index.php?p=connexion/login" class="space-y-6">
                <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrf_token ?? '') ?>">
                <input type="hidden" id="selectedRole" name="role" value="patient">

                <!-- Email -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-envelope mr-2 text-gray-400"></i>Adresse email
                    </label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        required
                        class="w-full px-4 py-3 border border-gray-200 rounded-xl bg-white input-focus transition"
                        placeholder="exemple@hopital.com">
                </div>

                <!-- Mot de passe -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-lock mr-2 text-gray-400"></i>Mot de passe
                    </label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        required
                        class="w-full px-4 py-3 border border-gray-200 rounded-xl bg-white input-focus transition"
                        placeholder="••••••••">
                </div>

                <!-- Options -->
                <div class="flex items-center justify-between">
                    <label class="flex items-center gap-2">
                        <input type="checkbox" class="w-4 h-4 rounded border-gray-300 text-green-600 focus:ring-green-500/20">
                        <span class="text-sm text-gray-600">Se souvenir de moi</span>
                    </label>
                    <a href="#" class="text-sm text-green-700 hover:underline">Mot de passe oublié ?</a>
                </div>

                <!-- Bouton connexion -->
                <button type="submit" class="w-full py-3 bg-gradient-to-r from-green-600 to-green-700 text-white rounded-xl font-medium hover:from-green-700 hover:to-green-800 transition shadow-md">
                    <i class="fas fa-sign-in-alt mr-2"></i>Se connecter
                </button>
            </form>

            <!-- Message alerte rôle -->
            <div id="roleAlert" class="hidden mt-4 p-3 bg-yellow-50 border border-yellow-200 rounded-xl text-yellow-700 text-sm text-center">
                <i class="fas fa-exclamation-triangle mr-2"></i>Veuillez sélectionner votre rôle
            </div>

            <!-- Liens -->
            <div class="text-center mt-6">
                <p class="text-sm text-gray-500">
                    Pas encore de compte ?
                    <a href="index.php?p=connexion/inscription" class="text-green-700 font-semibold hover:underline">
                        <i class="fas fa-user-plus mr-1"></i>Créer un compte patient
                    </a>
                </p>
            </div>

            <div class="text-center mt-4">
                <a href="index.php?p=connexion/seed" class="text-xs text-gray-400 hover:text-green-600 transition">
                    <i class="fas fa-database mr-1"></i>Initialiser comptes démo
                </a>
            </div>
        </div>
    </div>

    <!-- Section droite - Image Hôpital (60%) - AGRANDIE -->
    <div class="hidden lg:block lg:w-4/5 relative">
        <img
            src="https://i.pinimg.com/736x/48/d7/19/48d7196dcdb9c8a4382103f83a4a5353.jpg"
            alt="Hôpital moderne"
            class="absolute inset-0 w-full h-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-black/20"></div>

        <div class="absolute bottom-10 left-0 right-0 text-center px-6">
            <div class="flex justify-center mb-4">
                <div class="w-16 h-16 bg-white/20 backdrop-blur rounded-2xl flex items-center justify-center">
                    <i class="fas fa-hospital-user text-white text-3xl"></i>
                </div>
            </div>
            <h3 class="text-2xl font-bold text-white mb-2">MediTrace</h3>
            <p class="text-white/80 text-sm">Gestion hospitalière claire, dynamique et fiable</p>
        </div>
    </div>
</div>

<script>
    // Sélection de la carte rôle
    const roleCards = document.querySelectorAll('.role-card');
    const selectedRoleInput = document.getElementById('selectedRole');
    const roleAlert = document.getElementById('roleAlert');
    const loginForm = document.getElementById('loginForm');

    // Pré-sélection visuelle "patient"
    roleCards.forEach(c => {
        if (c.getAttribute('data-role') === selectedRoleInput.value) {
            c.classList.add('selected');
        }
    });

    roleCards.forEach(card => {
        card.addEventListener('click', function() {
            roleCards.forEach(c => c.classList.remove('selected'));
            this.classList.add('selected');
            selectedRoleInput.value = this.getAttribute('data-role');
            if (roleAlert) roleAlert.classList.add('hidden');
        });
    });

    // Validation du rôle
    loginForm.addEventListener('submit', function(e) {
        if (!selectedRoleInput.value) {
            e.preventDefault();
            if (roleAlert) roleAlert.classList.remove('hidden');
        }
    });
</script>

<?php
$contenu = ob_get_clean();
require __DIR__ . '/../layouts/main.php';
?>