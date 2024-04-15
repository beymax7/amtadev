<footer class="bg-white rounded-lg shadow m-4 dark:bg-gray-800 absolute bottom-0 w-full">
    <div class="w-full mx-auto max-w-screen-xl p-4 md:flex md:items-center md:justify-between">

        
            <span id="copyright" class="ml-auto">
                © <span id="currentYear"></span> <a href="#" class="hover:underline">GAMEA™</a>. Abad Sergio Yujra Quispe.
            </span>
        
    </div>
</footer>

<script>
    // Obtener el elemento del año actual
    const currentYearElement = document.getElementById('currentYear');

    // Obtener el año actual
    const currentYear = new Date().getFullYear();

    // Establecer el año actual en el elemento HTML
    currentYearElement.textContent = currentYear;
</script>


