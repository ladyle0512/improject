<script>
    
    const sidebar = document.getElementById("sidebar");
    const overlay = document.getElementById("overlay");

    function toggleSidebar() {
        sidebar.classList.toggle("-translate-x-full");
        overlay.classList.toggle("hidden");

        document.body.style.overflow =
            sidebar.classList.contains("-translate-x-full") ? "" : "hidden";
    }

    function closeSidebar() {
        sidebar.classList.add("-translate-x-full");
        overlay.classList.add("hidden");
        document.body.style.overflow = "";
    }

    // Notification animation (SAFE CHECK)
    const notificationIcon = document.querySelector('.material-icons-outlined');

    if (notificationIcon) {
        setInterval(() => {
            notificationIcon.classList.add('scale-110');
            setTimeout(() => notificationIcon.classList.remove('scale-110'), 200);
        }, 5000);
    }
</script>