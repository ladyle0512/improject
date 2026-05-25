<aside id="sidebar"
    class="fixed top-0 left-0 w-[260px] h-full bg-indigo-50
           transform -translate-x-full transition-transform duration-300
           z-50 overflow-y-auto p-5 border-r border-indigo-100 font-sans">

    <div class="mt-16"></div>

    <div class="bg-white rounded-2xl shadow-sm mb-6 p-4">

        <a href="./index.php"
           onclick="closeSidebar()"
           class="flex items-center gap-2 py-3 text-gray-600 hover:text-indigo-600 transition">
            <span class="material-icons-outlined">dashboard</span>
            Dashboard
        </a>

        <a href="./students.php"
           onclick="closeSidebar()"
           class="flex items-center gap-2 py-3 text-gray-600 hover:text-indigo-600 transition">
            <span class="material-icons-outlined">school</span>
            Students
        </a>

    </div>

</aside>