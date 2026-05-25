<?php include_once 'html_head.php' ?>
<?php include_once 'header.php' ?>
    <div class="pt-16 max-w-12xl mx-auto flex">
        <?php include_once 'sidebar.php' ?>
        <main class="flex-1 p-4">
            <a href="./students.php" class="py-1 px-3 bg-blue-500 text-white rounded-full text-sm">Back</a>
            <h1 class="text-center mb-4 text-2xl font-bold">Add Student</h1>
            <div class="max-w-4xl mx-auto bg-white shadow-lg rounded-lg overflow-hidden">
                <form class="py-4 px-6" action="./controllers/insert_student.php" method="POST">
                    <div class="grid grid-cols-2 gap-4">
                        <div class="mb-4">
                            <label class="block text-gray-700 font-bold mb-2" for="name">
                                Student ID
                            </label>
                            <input
                                class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                                id="studentID" name="studentID" type="text" placeholder="Enter your ID number">
                            
                        </div>
                        <div class="mb-4">
                            <label class="block text-gray-700 font-bold mb-2" for="name">
                                Last Name
                            </label>
                            <input
                                class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                                id="name" name="lastname" type="text" placeholder="Enter your last name">
                            
                        </div>
                        <div class="mb-4">
                            <label class="block text-gray-700 font-bold mb-2" for="name">
                                First Name
                            </label>
                            <input
                                class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                                id="name" name="firstname" type="text" placeholder="Enter your first name">
                        </div>
                        <div class="mb-4">
                            <label class="block text-gray-700 font-bold mb-2" for="name">
                               Middle Name
                            </label>
                            <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="name" name="middlename" type="text" placeholder="Enter your middle name">
                                
                        </div>
                        
                    </div>
                        <div class="mb-4">
                            <label class="block text-gray-700 font-bold mb-2" for="name">
                                Course
                            </label>
                            <select
                                class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                                id="service" name="course">
                                <option value="">Select course</option>
                                <option value="Bachelor of Science in Information System">Bachelor of Science in Information System</option>
                                <option value="Bachelor of Science in Information Technology">Bachelor of Science in Information Technology</option>
                                <option value="Bachelor of Science in Biology">Bachelor of Science in Biology</option>
                                <option value="Bachelor of Science in Mathematics">Bachelor of Science in Mathematics</option>
                            </select>
                        </div>
                    <div class="grid grid-cols-2 gap-4"> 
                        <div class="mb-4">
                            <label class="block text-gray-700 font-bold mb-2" for="email">
                                Email
                            </label>
                            <input
                                class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                                id="email" name="email" type="email" placeholder="Enter your email">
                        </div> 
                        <div class="mb-4">
                            <label class="block text-gray-700 font-bold mb-2" for="name">
                                Address
                            </label>
                            <input
                                class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                                id="name" name="address" type="text" placeholder="Enter your address">
                        </div>
                    </div>
                    <button
                            class="bg-gray-900 w-full text-white py-2 px-4 rounded hover:bg-gray-800 focus:outline-none focus:shadow-outline"
                            name="create_student"
                            type="submit">
                            Create Student
                    </button>
                </form>
            </div>
        </main>
<?php include_once 'footer.php'; ?>







