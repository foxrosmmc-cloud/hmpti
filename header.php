<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HMTIF - Nahdlatul Ulama</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        nuGreen: '#006400',
                        nuGold: '#D4AF37',
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-50 flex flex-col min-h-screen">
    <nav class="bg-nuGreen text-white shadow-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <div class="flex items-center">
                    <span class="font-bold text-xl tracking-wider text-nuGold">HMTIF NU</span>
                </div>
                <div class="hidden md:flex space-x-4">
                    <a href="index.php" class="hover:bg-green-700 px-3 py-2 rounded-md text-sm font-medium">Home</a>
                    <a href="tentang.php" class="hover:bg-green-700 px-3 py-2 rounded-md text-sm font-medium">Tentang</a>
                    <a href="pendaftaran.php" class="hover:bg-green-700 px-3 py-2 rounded-md text-sm font-medium">Pendaftaran</a>
                    <a href="login.php" class="bg-nuGold text-black font-semibold px-3 py-2 rounded-md text-sm hover:bg-yellow-500">Admin</a>
                </div>
                <div class="md:hidden">
                    <button id="menu-btn" class="text-white hover:text-nuGold focus:outline-none">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
        <div id="mobile-menu" class="hidden md:hidden bg-green-900 px-2 pt-2 pb-3 space-y-1 sm:px-3">
            <a href="index.php" class="block hover:bg-green-700 px-3 py-2 rounded-md text-base font-medium">Home</a>
            <a href="tentang.php" class="block hover:bg-green-700 px-3 py-2 rounded-md text-base font-medium">Tentang</a>
            <a href="pendaftaran.php" class="block hover:bg-green-700 px-3 py-2 rounded-md text-base font-medium">Pendaftaran</a>
            <a href="login.php" class="block bg-nuGold text-black text-center font-semibold px-3 py-2 rounded-md text-base mt-2">Admin</a>
        </div>
    </nav>
    <main class="flex-grow container mx-auto px-4 py-8">