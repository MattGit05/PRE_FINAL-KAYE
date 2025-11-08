<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD Application Design (PHP/MySQL Backend)</title>
    <!-- Load Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        /* Custom Styles to ensure design match and use Inter font */
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f4f4f4;
        }
        .app-header {
            background-color: #2c3e50; /* Darker than pure black, closer to the image */
        }
        .modal {
            transition: opacity 0.3s ease, visibility 0.3s ease;
            z-index: 50; /* Ensure modals are on top */
        }
        .modal-content {
            transform: scale(0.9);
            transition: transform 0.3s ease;
        }
        .modal.open .modal-content {
            transform: scale(1);
        }
        /* Utility to hide the confirmation modal initially */
        #confirmationModal {
            visibility: hidden;
            opacity: 0;
            z-index: 60; 
        }
        #confirmationModal.open {
            visibility: visible;
            opacity: 1;
        }
    </style>
</head>
<body class="p-4 sm:p-8 flex justify-center min-h-screen">

    <div class="container bg-white w-full max-w-4xl shadow-xl rounded-lg overflow-hidden">

        <!-- Header Section -->
        <header class="app-header text-white p-6 text-center">
            <h1 class="text-2xl sm:text-3xl font-normal tracking-wide">CRUD APPLICATION USING PHP AND MYSQL</h1>
        </header>

        <!-- Control Bar Section -->
        <div class="control-bar p-4 sm:px-6 flex flex-col sm:flex-row justify-between items-start sm:items-center border-b border-gray-100 space-y-3 sm:space-y-0">
            <h2 class="text-xl font-bold text-gray-700">All Students</h2>
            <div class="user-controls flex items-center space-x-2 sm:space-x-3">
                <span class="text-gray-600 text-sm hidden md:inline">Welcome, <strong class="font-semibold">GT Test Org!</strong></span>
                <button id="openModalBtn" class="btn bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-md shadow-md transition duration-150">Create</button>
                <button class="btn bg-cyan-500 hover:bg-cyan-600 text-white font-semibold py-2 px-4 rounded-md shadow-md transition duration-150">Users</button>
                <button class="btn bg-pink-600 hover:bg-pink-700 text-white font-semibold py-2 px-3 rounded-md transition duration-150 text-sm">Logout</button>
            </div>
        </div>

        <!-- Data Table Section -->
        <div class="data-table-container p-4 sm:p-6 overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead>
                    <tr class="text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                        <th class="py-3 px-2 w-1/12">ID</th>
                        <th class="py-3 px-2 w-5/12">Name</th>
                        <th class="py-3 px-2 w-2/12">Age</th>
                        <th class="py-3 px-2 w-3/12">Action</th>
                    </tr>
                </thead>
                <tbody id="studentTableBody" class="bg-white divide-y divide-gray-100">
                    <tr id="loadingRow"><td colspan="4" class="text-center py-4 text-gray-500">Loading student data...</td></tr>
                </tbody>
            </table>
            <p id="emptyMessage" class="mt-4 text-center text-gray-500 italic hidden">Click 'Create' to add the first student record.</p>
        </div>

    </div>

    <!-- Create Student Modal Structure -->
    <div id="createStudentModal" class="modal fixed inset-0 bg-gray-900 bg-opacity-75 flex items-center justify-center p-4 hidden">
        <div class="modal-content bg-white p-6 rounded-xl shadow-2xl w-full max-w-md transform transition duration-300">
            <div class="flex justify-between items-center border-b pb-3 mb-4">
                <h3 class="text-xl font-bold text-gray-800">Create New Student</h3>
                <button data-close-modal="createStudentModal" class="text-gray-400 hover:text-gray-600 text-2xl leading-none">&times;</button>
            </div>
            
            <form id="createForm" class="space-y-4">
                <div>
                    <label for="createStudentName" class="block text-sm font-medium text-gray-700">Name</label>
                    <input type="text" id="createStudentName" required class="mt-1 block w-full border border-gray-300 rounded-lg shadow-sm p-3 focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div>
                    <label for="createStudentAge" class="block text-sm font-medium text-gray-700">Age</label>
                    <input type="number" id="createStudentAge" required min="1" max="99" class="mt-1 block w-full border border-gray-300 rounded-lg shadow-sm p-3 focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div class="flex justify-end pt-2 space-x-3">
                    <button type="button" data-close-modal="createStudentModal" class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold py-2 px-4 rounded-md transition duration-150">Cancel</button>
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-md transition duration-150">Save Student</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Student Modal Structure -->
    <div id="editStudentModal" class="modal fixed inset-0 bg-gray-900 bg-opacity-75 flex items-center justify-center p-4 hidden">
        <div class="modal-content bg-white p-6 rounded-xl shadow-2xl w-full max-w-md transform transition duration-300">
            <div class="flex justify-between items-center border-b pb-3 mb-4">
                <h3 class="text-xl font-bold text-gray-800">Edit Student Record</h3>
                <button data-close-modal="editStudentModal" class="text-gray-400 hover:text-gray-600 text-2xl leading-none">&times;</button>
            </div>
            
            <form id="editForm" class="space-y-4">
                <input type="hidden" id="editStudentDocId"> <!-- This holds the student ID (Primary Key in MySQL) -->
                <div>
                    <label for="editStudentName" class="block text-sm font-medium text-gray-700">Name</label>
                    <input type="text" id="editStudentName" required class="mt-1 block w-full border border-gray-300 rounded-lg shadow-sm p-3 focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div>
                    <label for="editStudentAge" class="block text-sm font-medium text-gray-700">Age</label>
                    <input type="number" id="editStudentAge" required min="1" max="99" class="mt-1 block w-full border border-gray-300 rounded-lg shadow-sm p-3 focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div class="flex justify-end pt-2 space-x-3">
                    <button type="button" data-close-modal="editStudentModal" class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold py-2 px-4 rounded-md transition duration-150">Cancel</button>
                    <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-semibold py-2 px-4 rounded-md transition duration-150">Update Record</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Generic Confirmation/Message Modal Structure -->
    <div id="confirmationModal" class="modal fixed inset-0 bg-gray-900 bg-opacity-75 flex items-center justify-center p-4">
        <div class="modal-content bg-white p-6 rounded-xl shadow-2xl w-full max-w-xs transform transition duration-300">
            <p id="confirmMessage" class="text-center text-gray-700 mb-6"></p>
            <div id="confirmButtons" class="flex justify-center space-x-4">
                <button id="confirmCancelBtn" class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold py-2 px-4 rounded-md transition duration-150">Cancel</button>
                <button id="confirmOkBtn" class="bg-red-600 hover:bg-red-700 text-white font-semibold py-2 px-4 rounded-md transition duration-150">Delete</button>
            </div>
            <div id="messageOkButton" class="hidden">
                <button id="messageOkBtn" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-md transition duration-150">OK</button>
            </div>
        </div>
    </div>

    <script>
        // --- API CONFIGURATION ---
        const API_URL = 'create_student.php'; // Path to your PHP backend file

        // --- API CALL FUNCTIONS (Replacing Simulation) ---

        /**
         * Fetches all students (GET request handled by api.php's 'read' action).
         */
        const fetchStudents = async () => {
            const response = await fetch(API_URL);
            if (!response.ok) {
                // If response is not 200-299, throw error
                throw new Error(`HTTP error! Status: ${response.status}`);
            }
            // The PHP script returns the array of students directly for a GET
            return await response.json();
        };

        /**
         * Creates a new student (POST request with 'create' action).
         */
        const createStudentApi = async (name, age) => {
            const response = await fetch(API_URL, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                // Send data as JSON body, including the action
                body: JSON.stringify({ action: 'create', name, age })
            });
            if (!response.ok) {
                throw new Error(`HTTP error! Status: ${response.status}`);
            }
            return await response.json();
        };

        /**
         * Updates an existing student (POST request with 'update' action).
         */
        const updateStudentApi = async (id, name, age) => {
            const response = await fetch(API_URL, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ action: 'update', id, name, age })
            });
            if (!response.ok) {
                throw new Error(`HTTP error! Status: ${response.status}`);
            }
            return await response.json();
        };

        /**
         * Deletes a student (POST request with 'delete' action).
         */
        const deleteStudentApi = async (id) => {
            const response = await fetch(API_URL, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ action: 'delete', id })
            });
            if (!response.ok) {
                throw new Error(`HTTP error! Status: ${response.status}`);
            }
            return await response.json();
        };

        // --- DOM CONTENT LOADED ---
        document.addEventListener('DOMContentLoaded', async () => {
            // --- General Elements ---
            const studentTableBody = document.getElementById('studentTableBody');
            const loadingRow = document.getElementById('loadingRow');
            const emptyMessage = document.getElementById('emptyMessage');

            // --- Modals & Forms ---
            const createModal = document.getElementById('createStudentModal');
            const editModal = document.getElementById('editStudentModal');
            const confirmModal = document.getElementById('confirmationModal');
            const createForm = document.getElementById('createForm');
            const editForm = document.getElementById('editForm');
            let currentEditingDocId = null; 

            // --- Confirmation Modal Buttons/Elements ---
            const confirmMessage = document.getElementById('confirmMessage');
            const confirmButtons = document.getElementById('confirmButtons');
            const confirmOkBtn = document.getElementById('confirmOkBtn');
            const confirmCancelBtn = document.getElementById('confirmCancelBtn');
            const messageOkButton = document.getElementById('messageOkButton');
            const messageOkBtn = document.getElementById('messageOkBtn');
            let confirmationCallback = null; 

            // --- UTILITY FUNCTIONS ---

            const openModal = (modalElement) => {
                modalElement.classList.remove('hidden');
                setTimeout(() => modalElement.classList.add('open'), 10);
            };

            const closeModal = (modalElement) => {
                modalElement.classList.add('hidden');
                modalElement.classList.remove('open');
                if (modalElement === createModal) createForm.reset();
            };

            const hideConfirmationModal = () => {
                confirmModal.classList.remove('open');
                confirmModal.style.visibility = 'hidden';
                confirmOkBtn.removeEventListener('click', confirmationCallback);
                confirmationCallback = null;
            };

            const showMessage = (message, isConfirmation = false, okCallback = null) => {
                confirmMessage.textContent = message;
                
                confirmButtons.classList.toggle('hidden', !isConfirmation);
                messageOkButton.classList.toggle('hidden', isConfirmation);

                confirmModal.style.visibility = 'visible';
                confirmModal.classList.add('open');

                if (isConfirmation) {
                    confirmOkBtn.className = 'bg-red-600 hover:bg-red-700 text-white font-semibold py-2 px-4 rounded-md transition duration-150';
                    confirmationCallback = () => {
                        hideConfirmationModal();
                        if (okCallback) okCallback();
                    };
                    confirmOkBtn.addEventListener('click', confirmationCallback, { once: true });
                } else {
                    messageOkBtn.onclick = hideConfirmationModal;
                }
            };

            // --- DATA & RENDERING ---

            function getActionButtonsHTML(docId) {
                return `
                    <div class="flex space-x-2" data-doc-id="${docId}">
                        <button class="btn edit-btn bg-yellow-400 hover:bg-yellow-500 text-gray-800 font-semibold py-1 px-3 rounded-md transition duration-150 text-xs">Edit</button>
                        <button class="btn delete-btn bg-red-600 hover:bg-red-700 text-white font-semibold py-1 px-3 rounded-md transition duration-150 text-xs">Delete</button>
                    </div>
                `;
            }
            
            function renderStudents(students) {
                // Clear the table body
                studentTableBody.innerHTML = '';
                
                if (students.length === 0) {
                    emptyMessage.classList.remove('hidden');
                } else {
                    emptyMessage.classList.add('hidden');
                    
                    students.forEach(student => {
                        const newRow = studentTableBody.insertRow();
                        newRow.classList.add('hover:bg-gray-50', 'transition', 'duration-150');
                        
                        // Store the student ID for actions
                        newRow.dataset.docId = student.id; 

                        // ID (MySQL Primary Key)
                        newRow.insertCell().textContent = student.id;
                        // Name
                        newRow.insertCell().textContent = student.name;
                        // Age
                        newRow.insertCell().textContent = student.age;

                        // Action Cell
                        const actionCell = newRow.insertCell();
                        actionCell.innerHTML = getActionButtonsHTML(student.id);
                    });
                }
            }

            // Function to load students from the API
            async function loadStudents() {
                // Clear the table and show loading indicator
                studentTableBody.innerHTML = '<tr id="loadingRow"><td colspan="4" class="text-center py-4 text-gray-500">Refreshing data...</td></tr>';
                emptyMessage.classList.add('hidden');

                try {
                    const students = await fetchStudents(); 
                    renderStudents(students);
                } catch (error) {
                    console.error("Error loading students:", error);
                    studentTableBody.innerHTML = `<tr id="loadingRow"><td colspan="4" class="text-center py-4 text-red-500">Error loading data. Check console for PHP/DB issues.</td></tr>`;
                }
            }

            // --- UI ELEMENT LISTENERS ---

            document.getElementById('openModalBtn').addEventListener('click', () => openModal(createModal));

            document.querySelectorAll('[data-close-modal]').forEach(btn => {
                btn.addEventListener('click', (e) => {
                    const modalId = e.target.dataset.closeModal;
                    const modalElement = document.getElementById(modalId);
                    if (modalElement) closeModal(modalElement);
                });
            });

            [createModal, editModal].forEach(m => {
                m.addEventListener('click', (e) => {
                    if (e.target === m) closeModal(m);
                });
            });

            confirmCancelBtn.addEventListener('click', hideConfirmationModal);


            // --- CREATE HANDLER (POST to PHP) ---
            createForm.addEventListener('submit', async (e) => {
                e.preventDefault();

                const nameInput = document.getElementById('createStudentName');
                const ageInput = document.getElementById('createStudentAge');

                const name = nameInput.value.trim();
                const age = parseInt(ageInput.value, 10);

                if (name && !isNaN(age) && age > 0) {
                    closeModal(createModal);
                    try {
                        const result = await createStudentApi(name, age);
                        if (result.success) {
                            showMessage(`Student '${name}' saved successfully! (ID: ${result.id})`, false);
                            loadStudents(); // Refresh table
                        } else {
                            throw new Error(result.message || "Failed to save student.");
                        }
                    } catch (e) {
                        console.error("Error adding student: ", e);
                        showMessage("Failed to save student. Check console and API response.", false);
                    }
                } else {
                    showMessage("Please enter valid name and age.", false);
                }
            });

            // --- EDIT HANDLER (Populate and Submit Update - POST to PHP) ---
            
            const openEditModal = (docId, name, age) => {
                currentEditingDocId = docId;
                
                document.getElementById('editStudentDocId').value = docId;
                document.getElementById('editStudentName').value = name;
                document.getElementById('editStudentAge').value = age;

                openModal(editModal);
            };

            editForm.addEventListener('submit', async (e) => {
                e.preventDefault();

                const id = document.getElementById('editStudentDocId').value;
                const updatedName = document.getElementById('editStudentName').value.trim();
                const updatedAge = parseInt(document.getElementById('editStudentAge').value, 10);

                if (updatedName && !isNaN(updatedAge) && updatedAge > 0 && id) {
                    closeModal(editModal);

                    try {
                        const result = await updateStudentApi(id, updatedName, updatedAge);
                        if (result.success) {
                            showMessage(`Record for ID ${id} updated!`, false);
                            loadStudents(); // Refresh table
                        } else {
                            throw new Error(result.message || "Failed to update student.");
                        }
                    } catch (e) {
                        console.error("Error updating student: ", e);
                        showMessage("Failed to update student. Check console and API response.", false);
                    } finally {
                        currentEditingDocId = null;
                    }
                } else {
                    showMessage("Please ensure name and age are valid.", false);
                }
            });


            // --- TABLE ACTION HANDLER (Delegation - POST to PHP) ---
            studentTableBody.addEventListener('click', (event) => {
                const target = event.target;
                const row = target.closest('tr');
                const id = row?.dataset.docId; 
                
                if (!id) return; 

                const studentName = row.cells[1].textContent;

                if (target.classList.contains('delete-btn')) {
                    // DELETE functionality
                    showMessage(`Are you sure you want to delete student ID ${id} (${studentName})?`, true, async () => {
                        try {
                            const result = await deleteStudentApi(id);
                             if (result.success) {
                                showMessage(`Student record for ${studentName} was deleted.`, false);
                                loadStudents(); // Refresh table
                            } else {
                                throw new Error(result.message || "Failed to delete student.");
                            }
                        } catch (e) {
                            console.error("Error deleting student: ", e);
                            showMessage("Failed to delete student. Check console and API response.", false);
                        }
                    });
                } else if (target.classList.contains('edit-btn')) {
                    // EDIT functionality: get current cell data
                    const studentAge = row.cells[2].textContent;
                    openEditModal(id, studentName, studentAge);
                }
            });

            // Load initial data on startup
            loadStudents();
        });
    </script>
</body>
</html>