<?php session_start(); ?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <style>
        /* Multi-colored Google icon */
        .google-icon span:nth-child(1) {
            color: #4285F4; /* Blue */
        }
        .google-icon span:nth-child(2) {
            color: #34A853; /* Green */
        }
        .google-icon span:nth-child(3) {
            color: #FBBC05; /* Yellow */
        }
        .google-icon span:nth-child(4) {
            color: #EA4335; /* Red */
        }
    </style>
</head>

<body class="min-h-screen flex items-center justify-center bg-gray-100">

    <div class="max-w-4xl w-full bg-white shadow-lg rounded-lg overflow-hidden flex">
        <!-- Section image -->
        <div class="w-1/2 hidden md:block">
            <img src="../uploads/salade7.jpg" alt="Nourriture" class="w-full h-full object-cover">
        </div>

        <!-- Section formulaire -->
        <div class="w-full md:w-1/2 p-8">
            <h2 class="text-2xl font-bold text-center mb-6 text-gray-800">Connexion</h2>

            <!-- Connexion avec les réseaux sociaux -->
            <div class="space-y-4">
                <button onclick="showSocialMessage()" class="w-full border-2 border-blue-600 text-blue-600 py-3 rounded-lg hover:bg-blue-600 hover:text-white transition flex items-center justify-center">
                    <i class="fab fa-facebook-f text-lg"></i>
                    <span class="ml-3">Continuer avec Facebook</span>
                </button>
                <button onclick="showSocialMessage()" class="w-full border-2 border-red-600 text-red-600 py-3 rounded-lg hover:bg-red-600 hover:text-white transition flex items-center justify-center">
                    <div class="google-icon text-lg flex space-x-1">
                        <span>G</span><span>o</span><span>o</span><span>gle</span>
                    </div>
                    <span class="ml-3">Continuer avec Google</span>
                </button>
                <button onclick="showSocialMessage()" class="w-full border-2 border-black text-black py-3 rounded-lg hover:bg-black hover:text-white transition flex items-center justify-center">
                    <i class="fab fa-apple text-lg"></i>
                    <span class="ml-3">Continuer avec Apple</span>
                </button>
            </div>

            <!-- Séparateur -->
            <div class="flex items-center my-6">
                <div class="flex-grow border-t border-gray-300"></div>
                <span class="mx-4 text-gray-500">ou</span>
                <div class="flex-grow border-t border-gray-300"></div>
            </div>

            <!-- Affichage des messages d'erreur/succès -->
            <?php if (isset($_SESSION['error_message'])): ?>
                <div class="mb-4 text-red-600"><?php echo $_SESSION['error_message']; unset($_SESSION['error_message']); ?></div>
            <?php endif; ?>

            <!-- Formulaire de connexion -->
            <form method="POST" action="../views/home.php" class="space-y-4">
                <div class="relative">
                    <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                    <input type="email" id="email" name="logemail" required class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400 pl-10">
                    <i class="fas fa-envelope absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-500"></i>
                </div>

                <div class="relative">
                    <label for="password" class="block text-sm font-medium text-gray-700">Mot de passe</label>
                    <input type="password" id="password" name="logpassword" required class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400 pl-10">
                    <i class="fas fa-lock absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-500"></i>
                </div>
                <button type="submit" name="login"
                    class="w-full bg-green-600 text-white py-3 rounded-lg hover:bg-green-700 transition flex items-center justify-center">
                    <i class="fas fa-sign-in-alt mr-2"></i> Se connecter
                </button>
            </form>

            <!-- Lien vers la création de compte -->
            <div class="mt-6 text-center text-gray-600">
                <p>Pas encore de compte ? <a href="../views/register.php" class="text-blue-600 hover:underline">Créer un compte</a></p>
            </div>
        </div>
    </div>

    <!-- Message temporaire -->
    <div id="socialMessage" class="fixed bottom-4 right-4 bg-red-100 text-red-600 py-2 px-4 rounded-lg shadow-lg">
        Service non pris en charge
    </div>

    <script>
        // Affiche le message temporaire "Service non pris en charge"
        function showSocialMessage() {
            const message = document.getElementById('socialMessage');
            message.style.display = 'block';

            // Cache le message après 3 secondes
            setTimeout(() => {
                message.style.display = 'none';
            }, 2000);
        }
    </script>
</body>

</html>