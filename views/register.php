<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog | Inscription</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <style>
        /* Google icon multi-colors */
        .google-icon span:nth-child(1) {
            color: #4285F4;
            /* Blue */
        }

        .google-icon span:nth-child(2) {
            color: #34A853;
            /* Green */
        }

        .google-icon span:nth-child(3) {
            color: #FBBC05;
            /* Yellow */
        }

        .google-icon span:nth-child(4) {
            color: #EA4335;
            /* Red */
        }

        #socialMessage {
            display: none;
        }
    </style>
</head>

<?php session_start(); ?>
<body class="min-h-screen flex items-center justify-center bg-gray-100">

    <div class="max-w-4xl w-full bg-white shadow-lg rounded-lg overflow-hidden flex flex-row-reverse">
        <!-- Section image -->
        <div class="w-1/2 hidden md:block">
            <img src="../uploads/salade8.jpg" alt="Nature" class="w-full h-full object-cover">
        </div>

        <!-- Section formulaire -->
        <div class="w-full md:w-1/2 p-8">
            <h2 class="text-2xl font-bold text-center mb-6 text-gray-800">Inscrivez-vous</h2>

            <?php if (isset($_SESSION['register_error'])): ?>
                <div class="mb-4 text-red-600"><?php echo $_SESSION['register_error']; unset($_SESSION['register_error']); ?></div>
            <?php endif; ?>
            <?php if (isset($_SESSION['register_success'])): ?>
                <div class="mb-4 text-green-600"><?php echo $_SESSION['register_success']; unset($_SESSION['register_success']); ?></div>
            <?php endif; ?>

            <form method="POST" action="../views/home.php" class="space-y-4">
                <div>
                    <label for="txtnom" class="block text-sm font-medium text-gray-700">Nom</label>
                    <input type="text" name="txtnom" id="txtnom" required
                        class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400">
                </div>

                <div>
                    <label for="txtemail" class="block text-sm font-medium text-gray-700">Email</label>
                    <input type="email" name="txtemail" id="txtemail" required
                        class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400">
                </div>

                <div class="relative">
                    <label for="txtpassword" class="block text-sm font-medium text-gray-700">Mot de passe</label>
                    <input type="password" name="txtpassword" id="txtpassword" required
                        class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400">
                </div>

                <div class="relative">
                    <label for="txt_confirm_password" class="block text-sm font-medium text-gray-700">Confirmez le mot de passe</label>
                    <input type="password" name="txt_confirm_password" id="txt_confirm_password" required
                        class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400">
                </div>

                <div class="flex items-center space-x-2">
                    <input type="checkbox" checked required id="lagacy" class="text-blue-600 focus:ring-blue-400">
                    <label for="lagacy" class="text-sm text-gray-600">J'accepte tous <a href="#" class="text-blue-600 hover:underline">les termes et conditions</a></label>
                </div>

                <button type="submit" name="register" onclick="return verifPasswd()"
                    class="w-full bg-green-600 text-white  py-3 rounded-lg hover:bg-green-700 transition flex items-center justify-center">
                    <i class="fas fa-user-plus mr-2"></i> S'inscrire
                </button>
            </form>
            <div class="flex items-center my-6">
                <div class="flex-grow border-t border-gray-300"></div>
                <span class="mx-4 text-gray-500">ou</span>
                <div class="flex-grow border-t border-gray-300"></div>
            </div>

            <!-- Inscription avec autres méthodes -->
            <div class=" space-y-4">

                <button onclick="showSocialMessage()" class="w-full border-2 border-blue-600 text-blue-600 py-3 rounded-lg hover:bg-blue-600 hover:text-white transition flex items-center justify-center">
                    <i class="fab fa-facebook-f text-lg"></i>
                    <span class="ml-3">Inscrivez-vous avec Facebook</span>
                </button>
                <button onclick="showSocialMessage()" class="w-full border-2 border-red-600 text-red-600 py-3 rounded-lg hover:bg-red-600 hover:text-white transition flex items-center justify-center">
                    <div class="google-icon text-lg flex space-x-1">
                        <span>G</span><span>o</span><span>o</span><span>gle</span>
                    </div>
                    <span class="ml-3">Inscrivez-vous avec Google</span>
                </button>
                <button onclick="showSocialMessage()" class="w-full border-2 border-black text-black py-3 rounded-lg hover:bg-black hover:text-white transition flex items-center justify-center">
                    <i class="fab fa-apple text-lg"></i>
                    <span class="ml-3">Inscrivez-vous avec Apple</span>
                </button>
            </div>

            <!-- Lien vers la connexion -->
            <div class="mt-6 text-center text-gray-600">
                <p>Vous avez déjà un compte ? <a href="login.php" class="text-blue-600 hover:underline">Se Connecter</a><br><a href="../views/skip.php" class="underline text-blue-800 items-center">Skip</a></p>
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
            }, 3000);
        }
        function verifPasswd() {
            var m1 = document.getElementById('txtpassword');
            var m2 = document.getElementById('txt_confirm_password');
            if (m1.value !== m2.value) {
                alert("Les mots de passe ne correspondent pas.");
                return false;
            }
            return true;
        }
    </script>
</body>

</html>