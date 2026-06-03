</main>
    <footer class="bg-green-900 text-white text-center py-4 text-sm mt-auto border-t-4 border-nuGold">
        <p>&copy; <?= date('Y'); ?> Himpunan Teknik Informatika - Berbasis Aswaja</p>
    </footer>
    <script>
        const btn = document.getElementById('menu-btn');
        const menu = document.getElementById('mobile-menu');
        btn.addEventListener('click', () => {
            menu.classList.toggle('hidden');
        });
    </script>
</body>
</html>