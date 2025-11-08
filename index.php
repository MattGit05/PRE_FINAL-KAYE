<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>User Management</title>
  <link rel="stylesheet" href="assets/style.css" />
</head>
<body>
  <div class="user-page">
    <div class="header-bar">
      <h1>USER MANAGEMENT</h1>
      <div class="right-actions">
        <span>Welcome, GT Test Org!</span>
        <button class="btn add" id="openAddModal">Add User</button>
        <button class="btn students"><a href="students.html">Students</a></button>
        <button class="btn logout">Logout</button>
      </div>
    </div>

    <div class="content">
      <h2>All Users</h2>
      <table class="user-table" id="userTable">
        <thead>
          <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Created At</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody id="userList">
          <tr><td colspan="5" style="text-align:center;">Loading users...</td></tr>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Add/Edit User Modal -->
  <div id="addModal" class="modal">
    <div class="modal-content">
      <span class="close" id="closeAddModal">&times;</span>
      <h3 id="modalTitle">Add User</h3>
      <form id="userForm">
        <input type="hidden" id="editId" />

        <label>Name</label>
        <input type="text" id="name" required />

        <label>Email</label>
        <input type="email" id="email" required />

        <label>Password</label>
        <input type="password" id="password" minlength="6" required />

        <div class="modal-actions">
          <button type="submit" class="btn add" id="saveBtn">Save</button>
          <button type="button" class="btn cancel" id="cancelModal">Cancel</button>
        </div>
      </form>
    </div>
  </div>

  <script src="assets/script.js"></script>
</body>
</html>
