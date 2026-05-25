<?php
include_once "connection.php";

if(isset($_GET["edit_student"])){

    $id = $_GET["edit_student"];

    $sql = "SELECT * FROM student WHERE studentID = '$id'";
    $result = mysqli_query($conn,$sql);

    $row = mysqli_fetch_assoc($result);
}
?>

<?php include_once 'html_head.php' ?>
<?php include_once 'header.php' ?>

<div class="pt-16 max-w-12xl mx-auto flex">

    <?php include_once 'sidebar.php' ?>

    <main class="flex-1 p-6 bg-gray-50 min-h-screen">

        <a href="./students.php"
           class="py-1 px-3 bg-blue-500 text-white rounded-full text-sm">
            Back
        </a>

        <h1 class="text-center mb-6 text-2xl font-bold text-gray-700">
            Edit Student
        </h1>

        <div class="max-w-4xl mx-auto bg-white shadow-md rounded-xl overflow-hidden">

            <form class="py-6 px-8" action="./controllers/update_student.php" method="POST">

                
                <input type="hidden" name="id" value="<?= $row['studentID']; ?>">

                
                <div class="mt-4">
                    <label class="text-gray-600 text-sm">Student ID</label>

                    <input type="text" 
                        name="studentID"
                        value="<?= $row['studentID']; ?>"
                        class="w-full border rounded-lg p-2 mt-1 focus:ring-2 focus:ring-sky-200">
                </div>

                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-4">

                    <div>
                        <label class="text-gray-600 text-sm">Last Name</label>

                        <input type="text" 
                            name="lastname"
                            value="<?= $row['lastname']; ?>"
                            class="w-full border rounded-lg p-2 mt-1 focus:ring-2 focus:ring-sky-200">
                    </div>

                    <div>
                        <label class="text-gray-600 text-sm">First Name</label>

                        <input type="text" 
                            name="firstname"
                            value="<?= $row['firstname']; ?>"
                            class="w-full border rounded-lg p-2 mt-1 focus:ring-2 focus:ring-sky-200">
                    </div>

                    <div>
                        <label class="text-gray-600 text-sm">Middle Name</label>

                        <input type="text" 
                            name="middlename"
                            value="<?= $row['middlename']; ?>"
                            class="w-full border rounded-lg p-2 mt-1 focus:ring-2 focus:ring-sky-200">
                    </div>

                </div>

                
                <div class="mt-4">

                    <label class="text-gray-600 text-sm">Course</label>

                    <select name="course"
                        class="w-full border rounded-lg p-2 mt-1">

                        <option <?= $row['course'] == "" ? "selected" : "" ?>>
                            Select course
                        </option>

                        <option <?= $row['course'] == "Bachelor of Science in Information System" ? "selected" : "" ?>>
                            Bachelor of Science in Information System
                        </option>

                        <option <?= $row['course'] == "Bachelor of Science in Information Technology" ? "selected" : "" ?>>
                            Bachelor of Science in Information Technology
                        </option>

                        <option <?= $row['course'] == "Bachelor of Science in Biology" ? "selected" : "" ?>>
                            Bachelor of Science in Biology
                        </option>

                        <option <?= $row['course'] == "Bachelor of Science in Mathematics" ? "selected" : "" ?>>
                            Bachelor of Science in Mathematics
                        </option>

                    </select>

                </div>

                
                <div class="mt-4">

                    <label class="text-gray-600 text-sm">Email</label>

                    <input type="email" 
                        name="email"
                        value="<?= $row['email']; ?>"
                        class="w-full border rounded-lg p-2 mt-1">

                </div>

                
                <div class="mt-4">

                    <label class="text-gray-600 text-sm">Address</label>

                    <input type="text" 
                        name="address"
                        value="<?= $row['address']; ?>"
                        class="w-full border rounded-lg p-2 mt-1">

                </div>

                
                <button type="submit" 
                    name="update_student"
                    class="mt-6 w-full bg-gray-900 text-white py-2 rounded-lg hover:bg-gray-800">

                    Update Student

                </button>

            </form>

        </div>

    </main>

</div>

<?php include_once 'footer.php'; ?>