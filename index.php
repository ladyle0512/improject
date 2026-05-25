<?php include_once 'html_head.php' ?>
<?php include_once 'header.php' ?>


<div id="overlay"
     class="fixed inset-0 bg-black bg-opacity-30 hidden z-40"
     onclick="closeSidebar()"></div>

<div class="pt-16 flex">

    
    <?php include_once 'sidebar.php' ?>

    
    <main class="flex-1 min-h-screen bg-gradient-to-br from-sky-50 via-white to-indigo-50 flex items-center justify-center p-8">

    <div class="text-center">

        
        <div class="flex justify-center mb-8">
            <img src="NMSCST Logo.jpg" class="h-40 w-auto drop-shadow-lg">
        </div>

        
        <h1 class="text-4xl md:text-5xl font-extrabold text-gray-800 tracking-wide uppercase">
            FINAL PROJECT FOR INFORMATION MANAGEMENT
        </h1>

    </div>

</main>

</div>

<?php include_once 'footer.php'; ?>


<script>
function toggleSidebar() {
    const sidebar = document.getElementById("sidebar");
    const overlay = document.getElementById("overlay");

    sidebar.classList.toggle("-translate-x-full");
    overlay.classList.toggle("hidden");
}

function closeSidebar() {
    const sidebar = document.getElementById("sidebar");
    const overlay = document.getElementById("overlay");

    sidebar.classList.add("-translate-x-full");
    overlay.classList.add("hidden");
}
</script>

</body>
</html>