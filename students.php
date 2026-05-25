<?php
    include_once 'connection.php';

    $sql = "SELECT * FROM student";
    $result = mysqli_query($conn,$sql);
    $students = [];

    while($row = mysqli_fetch_assoc($result)){
        array_push($students, $row);
    }
?>

<?php include_once 'html_head.php' ?>
<?php include_once 'header.php' ?>


<button onclick="toggleSidebar()" class="fixed top-4 left-4 z-50 text-2xl bg-white p-2 rounded shadow">
    ☰
</button>


<div id="overlay"
     class="fixed inset-0 bg-black bg-opacity-40 hidden z-40"
     onclick="toggleSidebar()">
</div>

<div class="pt-16 max-w-12xl mx-auto flex">

    
    <main class="flex-1 p-4">

        <div class="mb-4 flex justify-between items-center">
            <h1 class="text-2xl font-bold">Students List</h1>

            <a href="create_student.php"
               class="py-2 px-3 bg-blue-500 text-sm rounded-sm text-white hover:bg-blue-600 transition">
                Add Student
            </a>
        </div>

        <div class="p-6 bg-white rounded-2xl shadow-md hover:shadow-xl transition-all duration-300">

            <div class="mb-4">
                <h2 class="text-lg font-semibold text-gray-700">Student Records</h2>
                <p class="text-sm text-gray-400">Manage all registered students</p>
            </div>

            <table id="myTable" class="w-full text-sm text-gray-700">

                <thead>
                    <tr class="bg-sky-100 text-gray-600 text-xs uppercase tracking-wider">
                        <th class="p-3 text-left">Student ID</th>
                        <th class="p-3 text-left">Last Name</th>
                        <th class="p-3 text-left">First Name</th>
                        <th class="p-3 text-left">Middle Name</th>
                        <th class="p-3 text-left">Course</th>
                        <th class="p-3 text-left">Email</th>
                        <th class="p-3 text-left">Address</th>
                        <th class="p-3 text-center">Action</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach($students as $student): ?>
                        <tr class="border-b border-gray-100 hover:bg-sky-50 transition">

                            <td class="p-3"><?= $student['studentID']; ?></td>
                            <td class="p-3"><?= $student['lastname']; ?></td>
                            <td class="p-3"><?= $student['firstname']; ?></td>
                            <td class="p-3"><?= $student['middlename']; ?></td>
                            <td class="p-3"><?= $student['course']; ?></td>
                            <td class="p-3"><?= $student['email']; ?></td>
                            <td class="p-3"><?= $student['address']; ?></td>

                            <td class="p-3">
                                <div class="flex justify-center gap-2">

                                    <a href="./edit_student.php?edit_student=<?= $student['studentID']; ?>"
                                       class="px-3 py-1 text-xs rounded-full bg-indigo-500 text-white hover:bg-indigo-600 transition">
                                        Edit
                                    </a>

                                    <form action="./controllers/delete_student.php" method="POST">
                                        <input type="hidden" name="id" value="<?= $student['studentID']; ?>">

                                        <button type="submit"
                                                class="px-3 py-1 text-xs rounded-full bg-red-500 text-white hover:bg-red-600 transition">
                                            Delete
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>
                    <?php endforeach ?>
                </tbody>

            </table>
        </div>

    </main>

    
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

</div>

<?php include_once 'footer.php'; ?>


<script>
let table;

$(document).ready(function () {
    table = $('#myTable').DataTable();
});


function toggleSidebar() {
    const sidebar = document.getElementById("sidebar");
    const overlay = document.getElementById("overlay");

    sidebar.classList.remove("-translate-x-full");
    overlay.classList.remove("hidden");
}


function closeSidebar() {
    const sidebar = document.getElementById("sidebar");
    const overlay = document.getElementById("overlay");

    sidebar.classList.add("-translate-x-full");
    overlay.classList.add("hidden");
}


function searchTable() {
    let value = document.getElementById("studentSearch").value;
    table.search(value).draw();
}


function resetSearch() {
    document.getElementById("studentSearch").value = "";
    table.search("").draw();
}
</script>