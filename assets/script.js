document.addEventListener("DOMContentLoaded", () => {
  const modal = document.getElementById("addModal");
  const open = document.getElementById("openAddModal");
  const close = document.getElementById("closeAddModal");
  const cancel = document.getElementById("cancelModal");
  const form = document.getElementById("userForm");
  const userList = document.getElementById("userList");
  const modalTitle = document.getElementById("modalTitle");
  const passwordInput = document.getElementById("password");

  let editMode = false;
  let editUserId = null;
  let originalData = {};

  // Load users from DB
  loadUsers();

  async function loadUsers() {
    const res = await fetch("fetch_users.php");
    const data = await res.json();
    renderUsers(data);
  }

  // Open modal for Add User
  open.onclick = () => {
    editMode = false;
    modalTitle.textContent = "Add User";
    form.reset();
    passwordInput.required = true;
    modal.style.display = "block";
  };

  // Close modal
  [close, cancel].forEach(btn => btn.onclick = () => modal.style.display = "none");
  window.onclick = (e) => { if (e.target === modal) modal.style.display = "none"; };

  // Form submit
  form.addEventListener("submit", async (e) => {
    e.preventDefault();

    // --- Redirect "Users" button to index.php ---
document.querySelector('btn.students').addEventListener('click', () => {
    window.location.href = 'students.html';
});


    const name = document.getElementById("name").value.trim();
    const email = document.getElementById("email").value.trim();
    const password = document.getElementById("password").value;

    if (!name || !email || password.length < 6) {
      alert("Please fill all fields and ensure password is at least 6 characters.");
      return;
    }

    if (editMode) {
      // Check if no changes were made
      if (name === originalData.name && email === originalData.email && password === "") {
        alert("You didn't make any changes.");
        return;
      }

      const res = await fetch("edit_user.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ id: editUserId, name, email, password }),
      });

      const result = await res.json();
      if (result.error) alert(result.error);
    } else {
      const res = await fetch("add_user.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ name, email, password }),
      });
      const result = await res.json();
      if (result.error) alert(result.error);
    }

    modal.style.display = "none";
    form.reset();
    loadUsers();
  });

  // Render table
  function renderUsers(users) {
    if (!users.length) {
      userList.innerHTML = `<tr><td colspan="5" style="text-align:center;">No users yet.</td></tr>`;
      return;
    }

    userList.innerHTML = users.map(
      (u) => `
      <tr>
        <td>${u.id}</td>
        <td>${u.name}</td>
        <td>${u.email}</td>
        <td>${new Date(u.created_at).toLocaleString()}</td>
        <td>
          <button class="btn edit" onclick="editUser(${u.id}, '${u.name}', '${u.email}')">Edit</button>
          <button class="btn delete" onclick="deleteUser(${u.id})">Delete</button>
        </td>
      </tr>`
    ).join("");
  }

  // Global edit/delete functions
  window.editUser = (id, name, email) => {
    editMode = true;
    editUserId = id;
    originalData = { name, email };

    modalTitle.textContent = "Edit User";
    document.getElementById("name").value = name;
    document.getElementById("email").value = email;
    passwordInput.value = "";
    passwordInput.required = false;
    modal.style.display = "block";
  };

  window.deleteUser = async (id) => {
    if (!confirm("Are you sure you want to delete this user?")) return;
    const res = await fetch("delete_user.php", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({ id }),
    });
    const result = await res.json();
    if (result.error) alert(result.error);
    loadUsers();
  };
});

document.querySelector(".logout").addEventListener("click", () => {
  fetch("logout.php")
    .then(() => {
      window.location.href = "login.html"; // redirect after logout
    });
});
    
