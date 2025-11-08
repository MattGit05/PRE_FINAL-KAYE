document.addEventListener('DOMContentLoaded', () => {
            // --- General Elements ---
            const studentTableBody = document.getElementById('studentTableBody');
            const emptyMessage = document.getElementById('emptyMessage');
            let studentIdCounter = 101; // Starting ID

            // --- Modals ---
            const createModal = document.getElementById('createStudentModal');
            const editModal = document.getElementById('editStudentModal');
            const confirmModal = document.getElementById('confirmationModal');

            // --- Forms ---
            const createForm = document.getElementById('createForm');
            const editForm = document.getElementById('editForm');
            let currentEditingRow = null; // To hold the <tr> element being edited

            // --- Confirmation Modal Buttons/Elements ---
            const confirmMessage = document.getElementById('confirmMessage');
            const confirmButtons = document.getElementById('confirmButtons');
            const confirmOkBtn = document.getElementById('confirmOkBtn');
            const confirmCancelBtn = document.getElementById('confirmCancelBtn');
            const messageOkButton = document.getElementById('messageOkButton');
            const messageOkBtn = document.getElementById('messageOkBtn');
            let confirmationCallback = null; // Function to execute on confirmation

            // --- UTILITY FUNCTIONS ---

            const openModal = (modalElement) => {
                modalElement.classList.remove('hidden');
                setTimeout(() => modalElement.classList.add('open'), 10); // Slight delay for transition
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

            // Replacement for alert() and confirm()
            const showMessage = (message, isConfirmation = false, okCallback = null) => {
                confirmMessage.textContent = message;
                confirmOkBtn.textContent = isConfirmation ? 'Delete' : 'OK'; // Default for confirmation
                
                if (isConfirmation) {
                    confirmButtons.classList.remove('hidden');
                    messageOkButton.classList.add('hidden');
                    confirmOkBtn.className = 'bg-red-600 hover:bg-red-700 text-white font-semibold py-2 px-4 rounded-md transition duration-150';
                } else {
                    confirmButtons.classList.add('hidden');
                    messageOkButton.classList.remove('hidden');
                    messageOkBtn.className = 'w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-md transition duration-150';
                }

                confirmModal.style.visibility = 'visible';
                confirmModal.classList.add('open');

                if (isConfirmation) {
                    // Setup callback for confirmation
                    confirmationCallback = () => {
                        hideConfirmationModal();
                        if (okCallback) okCallback();
                    };
                    confirmOkBtn.addEventListener('click', confirmationCallback, { once: true });
                } else {
                    // Setup handler for simple message
                    messageOkBtn.onclick = hideConfirmationModal;
                }
            };

            // --- UI ELEMENT LISTENERS ---

            // Open Create Modal
            document.getElementById('openModalBtn').addEventListener('click', () => openModal(createModal));

            // Close Modal handlers (using data-attribute for generalization)
            document.querySelectorAll('[data-close-modal]').forEach(btn => {
                btn.addEventListener('click', (e) => {
                    const modalId = e.target.dataset.closeModal;
                    const modalElement = document.getElementById(modalId);
                    if (modalElement) closeModal(modalElement);
                });
            });

            // Close modal when clicking outside the content
            [createModal, editModal].forEach(m => {
                m.addEventListener('click', (e) => {
                    if (e.target === m) closeModal(m);
                });
            });

            // Confirmation Modal cancel listener
            confirmCancelBtn.addEventListener('click', hideConfirmationModal);


            // --- DATA MANIPULATION FUNCTIONS ---

            // Function to create the action buttons HTML
            function getActionButtonsHTML() {
                return `
                    <div class="flex space-x-2">
                        <button class="btn edit-btn bg-yellow-400 hover:bg-yellow-500 text-gray-800 font-semibold py-1 px-3 rounded-md transition duration-150 text-xs">Edit</button>
                        <button class="btn delete-btn bg-red-600 hover:bg-red-700 text-white font-semibold py-1 px-3 rounded-md transition duration-150 text-xs">Delete</button>
                    </div>
                `;
            }

            // Function to insert a new row
            function addStudentRow(id, name, age) {
                if (emptyMessage) emptyMessage.classList.add('hidden');

                const newRow = studentTableBody.insertRow();
                newRow.classList.add('hover:bg-gray-50', 'transition', 'duration-150');

                // Store data attributes for easy retrieval during editing
                newRow.dataset.id = id;
                newRow.dataset.name = name;
                newRow.dataset.age = age;

                // ID
                newRow.insertCell().textContent = id;
                // Name
                newRow.insertCell().textContent = name;
                // Age
                newRow.insertCell().textContent = age;

                // Action Cell
                const actionCell = newRow.insertCell();
                actionCell.innerHTML = getActionButtonsHTML();
            }

            // --- CREATE HANDLER ---
            createForm.addEventListener('submit', (e) => {
                e.preventDefault();

                const nameInput = document.getElementById('createStudentName');
                const ageInput = document.getElementById('createStudentAge');

                const name = nameInput.value.trim();
                const age = parseInt(ageInput.value, 10);

                if (name && !isNaN(age) && age > 0) {
                    addStudentRow(studentIdCounter, name, age);
                    studentIdCounter++; // Increment ID for next student
                    closeModal(createModal);
                    showMessage(`Student '${name}' added successfully!`, false);
                } else {
                    showMessage("Please enter valid name and age.", false);
                }
            });

            // --- EDIT HANDLER (Populate and Submit) ---
            
            // Function to populate and open Edit Modal
            const openEditModal = (row) => {
                currentEditingRow = row;
                
                // Get data from row's data attributes
                const id = row.dataset.id;
                const name = row.dataset.name;
                const age = row.dataset.age;

                // Populate the edit form fields
                document.getElementById('editStudentId').value = id;
                document.getElementById('editStudentName').value = name;
                document.getElementById('editStudentAge').value = age;

                openModal(editModal);
            };

            // Edit Form Submission
            editForm.addEventListener('submit', (e) => {
                e.preventDefault();

                const updatedName = document.getElementById('editStudentName').value.trim();
                const updatedAge = parseInt(document.getElementById('editStudentAge').value, 10);

                if (updatedName && !isNaN(updatedAge) && updatedAge > 0 && currentEditingRow) {
                    // 1. Update the display cells
                    currentEditingRow.cells[1].textContent = updatedName;
                    currentEditingRow.cells[2].textContent = updatedAge;
                    
                    // 2. Update the data attributes on the row
                    currentEditingRow.dataset.name = updatedName;
                    currentEditingRow.dataset.age = updatedAge;

                    closeModal(editModal);
                    showMessage(`Record for ID ${currentEditingRow.dataset.id} updated!`, false);
                    currentEditingRow = null;
                } else {
                    showMessage("Please ensure name and age are valid.", false);
                }
            });


            // --- TABLE ACTION HANDLER (Delegation) ---
            studentTableBody.addEventListener('click', (event) => {
                const target = event.target;
                const row = target.closest('tr');

                if (!row) return;

                const studentId = row.dataset.id;
                const studentName = row.dataset.name;

                if (target.classList.contains('delete-btn')) {
                    // DELETE functionality using custom confirmation modal
                    showMessage(`Are you sure you want to delete student ID ${studentId} (${studentName})? This action cannot be undone.`, true, () => {
                        // Action to perform on 'Delete' click
                        row.remove();
                        // Check if the table is empty after deletion
                        if (studentTableBody.rows.length === 0 && emptyMessage) {
                            emptyMessage.classList.remove('hidden');
                        }
                        showMessage(`Student record for ${studentName} was deleted.`, false);
                    });
                } else if (target.classList.contains('edit-btn')) {
                    // EDIT functionality using custom modal
                    openEditModal(row);
                }
            });

        });