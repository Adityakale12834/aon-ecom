<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kommerce</title>
    <link rel="stylesheet" href="">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <style type="text/tailwindcss">
        @theme {
        --color-clifford: #da373d;
      }
    </style>
</head>

<body class="bg-gray-50 min-h-screen font-sans">
    <div id="first_block" class="flex min-h-full flex-col justify-center sm:px-6 lg:px-8">
        <div class="sm:mx-auto sm:w-full sm:max-w-md">
            <h2 class="mt-6 text-center text-3xl font-bold tracking-tight text-gray-900">Create your account</h2>
            <p class="mt-2 text-center text-sm text-gray-600">
                Or
                <a href="#" class="font-medium text-primary-600 hover:text-primary-500">sign in to your existing
                    account</a>
            </p>
        </div>

        <form id="signupForm" action="includes/formSignup.php" method="post">
            <div class="flex min-h-full flex-col justify-center sm:px-6 lg:px-8">
                <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md">
                    <div class="bg-white py-8 px-4 shadow sm:rounded-lg sm:px-10">
                        <form class="space-y-10 flex flex-col gap-10" action="#" method="POST">
                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700">Email address</label>
                                <div class="mt-1">
                                    <input id="email" name="email" type="email" autocomplete="email" required
                                        class="block w-full appearance-none rounded-md border border-gray-300 px-3 py-2 placeholder-gray-400 shadow-sm focus:border-primary-500 focus:outline-none focus:ring-primary-500 sm:text-sm">
                                </div>
                            </div>

                            <div class="py-3">
                                <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                                <div class="mt-1 relative">
                                    <input id="password" name="password" type="password" autocomplete="new-password"
                                        required
                                        class="block w-full appearance-none rounded-md border border-gray-300 px-3 py-2 placeholder-gray-400 shadow-sm focus:border-primary-500 focus:outline-none focus:ring-primary-500 sm:text-sm">
                                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center text-sm leading-5">
                                        <button type="button"
                                            class="text-gray-500 hover:text-gray-700 focus:outline-none">
                                            Show
                                        </button>
                                    </div>
                                </div>
                                <div class="mt-2 text-xs">
                                    <p id="length" class="text-gray-500">• At least 8 characters</p>
                                    <p id="uppercase" class="text-gray-500">• At least one uppercase letter</p>
                                    <p id="lowercase" class="text-gray-500">• At least one lowercase letter</p>
                                    <p id="number" class="text-gray-500">• At least one number</p>
                                    <p id="special" class="text-gray-500">• At least one special character</p>
                                </div>
                            </div>

                            <div class="py-2">
                                <label for="confirm-password" class="block text-sm font-medium text-gray-700">Confirm
                                    Password</label>
                                <div class="mt-1">
                                    <input id="confirm-password" name="confirm-password" type="password"
                                        autocomplete="new-password" required
                                        class="block w-full appearance-none rounded-md border border-gray-300 px-3 py-2 placeholder-gray-400 shadow-sm focus:border-primary-500 focus:outline-none focus:ring-primary-500 sm:text-sm">
                                </div>
                            </div>
                            <div class="py-2">
                                <label for="role" class="block text-sm font-medium text-gray-700">Role</label>
                                <div class="mt-1">
                                    <select id="role" name="role" required
                                        class="block w-full appearance-none rounded-md border border-gray-300 bg-white px-3 py-2 shadow-sm focus:border-primary-500 focus:outline-none focus:ring-primary-500 sm:text-sm">
                                        <option value="user">User</option>
                                        <option value="admin">Admin</option>
                                    </select>
                                </div>
                            </div>

                            <div class="flex items-center py-3">
                                <input id="terms" name="terms" type="checkbox"
                                    class="h-4 w-4 rounded border-gray-300 text-primary-600 focus:ring-primary-500">
                                <label for="terms" class="ml-2 block text-sm text-gray-700">
                                    I agree to the <a href="#"
                                        class="font-medium text-primary-600 hover:text-primary-500">Terms and
                                        Conditions</a>
                                </label>
                            </div>

                            <div>
                                <button type="submit" id="submit"
                                    class="flex w-full justify-center rounded-md border border-transparent bg-blue-400 py-2 px-4 text-sm font-medium text-white shadow-sm hover:bg-blue-500 hover:scale-105 ease-in-out focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 duration-200">
                                    Create account
                                </button>
                            </div>
                        </form>

                        <div>
                            <p class="text-sm text-gray-400 py-2 ">Already have a account, <a
                                    class="text-blue-500 text-md" href="signin.php">signin</a></p>
                        </div>

                        <!-- <div class="mt-6">
                    <div class="relative">
                        <div class="absolute inset-0 flex items-center">
                            <div class="w-full border-t border-gray-300"></div>
                        </div>
                        <div class="relative flex justify-center text-sm">
                            <span class="bg-white px-2 text-gray-500">Or continue with</span>
                        </div>
                    </div>

                    <div class="mt-6 grid grid-cols-3 gap-3">
                        <div>
                            <a href="#" class="inline-flex w-full justify-center rounded-md border border-gray-300 bg-white py-2 px-4 text-sm font-medium text-gray-500 shadow-sm hover:bg-gray-50">
                                <span class="sr-only">Sign in with Facebook</span>
                                <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                    <path fill-rule="evenodd" d="M20 10c0-5.523-4.477-10-10-10S0 4.477 0 10c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V10h2.54V7.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V10h2.773l-.443 2.89h-2.33v6.988C16.343 19.128 20 14.991 20 10z" clip-rule="evenodd" />
                                </svg>
                            </a>
                        </div>

                        <div>
                            <a href="#" class="inline-flex w-full justify-center rounded-md border border-gray-300 bg-white py-2 px-4 text-sm font-medium text-gray-500 shadow-sm hover:bg-gray-50">
                                <span class="sr-only">Sign in with Twitter</span>
                                <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                    <path d="M6.29 18.251c7.547 0 11.675-6.253 11.675-11.675 0-.178 0-.355-.012-.53A8.348 8.348 0 0020 3.92a8.19 8.19 0 01-2.357.646 4.118 4.118 0 001.804-2.27 8.224 8.224 0 01-2.605.996 4.107 4.107 0 00-6.993 3.743 11.65 11.65 0 01-8.457-4.287 4.106 4.106 0 001.27 5.477A4.073 4.073 0 01.8 7.713v.052a4.105 4.105 0 003.292 4.022 4.095 4.095 0 01-1.853.07 4.108 4.108 0 003.834 2.85A8.233 8.233 0 010 16.407a11.616 11.616 0 006.29 1.84" />
                                </svg>
                            </a>
                        </div>

                        <div>
                            <a href="#" class="inline-flex w-full justify-center rounded-md border border-gray-300 bg-white py-2 px-4 text-sm font-medium text-gray-500 shadow-sm hover:bg-gray-50">
                                <span class="sr-only">Sign in with GitHub</span>
                                <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                    <path fill-rule="evenodd" d="M10 0C4.477 0 0 4.484 0 10.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.531 1.032 1.531 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0110 4.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.203 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.942.359.31.678.921.678 1.856 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0020 10.017C20 4.484 15.522 0 10 0z" clip-rule="evenodd" />
                                </svg>
                            </a>
                        </div>
                    </div>
                </div> -->
                    </div>
                </div>
            </div>
        </form>

    </div>
    <script>

        function isValidPassword(password) {
            return {
                isLengthValid: password.length >= 8,
                hasUppercase: /[A-Z]/.test(password),
                hasLowercase: /[a-z]/.test(password),
                hasNumber: /[0-9]/.test(password),
                hasSpecialChar: /[!@#$%^&*(),.?":{}|<>]/.test(password)
            };
        }

        function isValidEmail(email) {
            return {
                notEmpty: email.length > 0,
                hasAt: /@/.test(email),
                validDomain: /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)
            };
        }

        document.getElementById('signupForm').addEventListener('submit', (e) => {
            const termsAccepted = document.getElementById('terms').checked;
            const password = document.getElementById('password').value;
            const confirm_password = document.getElementById('confirm-password').value;


            if (!termsAccepted) {
                e.preventDefault();
                alert('Please accept the terms and conditions');
            }

            const passwordValidation = isValidPassword(password);
            const allPasswordValid = Object.values(passwordValidation).every(Boolean);


            if (!allPasswordValid) {
                e.preventDefault();
                alert("Enter The valid Password");
            }
            if (password !== confirm_password) {
                e.preventDefault();
                alert('Passwords do not match');
            }
        });


        document.getElementById('password').addEventListener("input", (e) => {
            const password = e.target.value;

            const isLengthValid = password.length >= 8;
            const hasUppercase = /[A-Z]/.test(password);
            const hasLowercase = /[a-z]/.test(password);
            const hasNumber = /[0-9]/.test(password);
            const hasSpecialChar = /[!@#$%^&*(),.?":{}|<>]/.test(password);

            function updateClass(id, isValid) {
                const element = document.getElementById(id);
                if (isValid) {
                    element.classList.remove("text-red-500", "text-gray-500");
                    element.classList.add("text-green-500");
                } else {
                    element.classList.remove("text-green-500", "text-gray-500");
                    element.classList.add("text-red-500");
                }
            }

            updateClass("length", isLengthValid);
            updateClass("uppercase", hasUppercase);
            updateClass("lowercase", hasLowercase);
            updateClass("number", hasNumber);
            updateClass("special", hasSpecialChar);
        });

        document.querySelector('button[type="button"]').addEventListener('click', function () {
            const passwordInput = document.getElementById('password');
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            this.textContent = type === 'password' ? 'Show' : 'Hide';
        });
    </script>
</body>

</html>