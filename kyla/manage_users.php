<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login_admin.php");
    exit();
}

include 'db_connect.php';

// Handle Add User
if (isset($_POST['action']) && $_POST['action'] === 'add') {
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $role = $_POST['role'];

    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO users (full_name, email, password_hash, role, created_at) VALUES (?, ?, ?, ?, NOW())");
    $stmt->bind_param("ssss", $full_name, $email, $password_hash, $role);
    $stmt->execute();
    $stmt->close();

    header("Location: manage_users.php");
    exit();
}

// Handle Edit User
if (isset($_POST['action']) && $_POST['action'] === 'edit') {
    $user_id = intval($_POST['user_id']);
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $role = $_POST['role'];

    if (!empty($_POST['password'])) {
        $password_hash = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE users SET full_name = ?, email = ?, password_hash = ?, role = ? WHERE user_id = ?");
        $stmt->bind_param("ssssi", $full_name, $email, $password_hash, $role, $user_id);
    } else {
        $stmt = $conn->prepare("UPDATE users SET full_name = ?, email = ?, role = ? WHERE user_id = ?");
        $stmt->bind_param("sssi", $full_name, $email, $role, $user_id);
    }
    $stmt->execute();
    $stmt->close();

    header("Location: manage_users.php");
    exit();
}

// Handle Delete User
if (isset($_GET['delete'])) {
    $user_id = intval($_GET['delete']);
    if ($user_id !== intval($_SESSION['admin_id'])) { // Prevent deleting self (optional)
        $stmt = $conn->prepare("DELETE FROM users WHERE user_id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $stmt->close();
    }

    header("Location: manage_users.php");
    exit();
}

// Fetch all users
$result = $conn->query("SELECT user_id, full_name, email, role, created_at FROM users ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Manage Users - Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
    <style>
        /* Background and font styling same as Manage Add-ons */
        body {
            background: url('bg.jpg') no-repeat center center fixed;
            background-size: cover;
            font-family: Georgia, serif;
            color: #3e2e1e;
        }

        /* Sidebar leaves space on left */
        .content {
            margin-left: 240px;
            padding: 30px;
            background: rgba(255, 248, 240, 0.95);
            min-height: 100vh;
        }

        h2 {
            margin-bottom: 30px;
            color: #5a3e1e;
        }

        /* Buttons styled to fit color scheme */
        .btn-success {
            background-color: #b6a37f;
            border: none;
            color: #3e2e1e;
        }
        .btn-success:hover {
            background-color: #8b6b45;
            color: white;
        }

        .btn-primary {
            background-color: #b6a37f;
            border: none;
            color: #3e2e1e;
        }
        .btn-primary:hover {
            background-color: #8b6b45;
            color: white;
        }

        .btn-danger {
            background-color: #e4d7be;
            color: #3e2e1e;
            border: none;
        }
        .btn-danger:hover {
            background-color: #cbbf9a;
            color: #3e2e1e;
        }

        /* Table style adjustments */
        table.table {
            color: #3e2e1e;
        }
        thead.table-dark {
            background-color: #5a3e1e !important;
            color: #f7f0e8 !important;
        }

        /* Modal button styles */
        .modal .btn-success {
            background-color: #b6a37f;
            color: #3e2e1e;
            border: none;
        }
        .modal .btn-success:hover {
            background-color: #8b6b45;
            color: white;
        }
        .modal .btn-primary {
            background-color: #b6a37f;
            color: #3e2e1e;
            border: none;
        }
        .modal .btn-primary:hover {
            background-color: #8b6b45;
            color: white;
        }
        .modal .btn-secondary {
            background-color: #e4d7be;
            color: #3e2e1e;
            border: none;
        }
        .modal .btn-secondary:hover {
            background-color: #cbbf9a;
            color: #3e2e1e;
        }
    </style>
</head>
<body>

<?php include 'admin_sidebar.php'; ?>

<div class="content">
    <h2>Manage Users</h2>

    <!-- Add User Button -->
    <button class="btn btn-success mb-3" data-bs-toggle="modal" data-bs-target="#addUserModal">
        <i class="bi bi-person-plus-fill"></i> Add New User
    </button>

    <table class="table table-bordered table-striped align-middle">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Full Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Created At</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($user = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= $user['user_id'] ?></td>
                    <td><?= htmlspecialchars($user['full_name']) ?></td>
                    <td><?= htmlspecialchars($user['email']) ?></td>
                    <td><?= htmlspecialchars($user['role']) ?></td>
                    <td><?= $user['created_at'] ?></td>
                    <td>
                        <button 
                            class="btn btn-primary btn-sm editBtn"
                            data-id="<?= $user['user_id'] ?>"
                            data-name="<?= htmlspecialchars($user['full_name'], ENT_QUOTES) ?>"
                            data-email="<?= htmlspecialchars($user['email'], ENT_QUOTES) ?>"
                            data-role="<?= $user['role'] ?>"
                        ><i class="bi bi-pencil-fill"></i> Edit</button>
                        <a href="manage_users.php?delete=<?= $user['user_id'] ?>" 
                           class="btn btn-danger btn-sm" 
                           onclick="return confirm('Delete this user?');">
                            <i class="bi bi-trash-fill"></i> Delete
                        </a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<!-- Add User Modal -->
<div class="modal fade" id="addUserModal" tabindex="-1" aria-labelledby="addUserLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form method="POST" class="modal-content" novalidate>
      <input type="hidden" name="action" value="add">
      <div class="modal-header">
        <h5 class="modal-title" id="addUserLabel">Add New User</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
          <div class="mb-3">
              <label for="full_name" class="form-label">Full Name</label>
              <input type="text" class="form-control" name="full_name" id="full_name" required>
          </div>
          <div class="mb-3">
              <label for="email" class="form-label">Email</label>
              <input type="email" class="form-control" name="email" id="email" required>
          </div>
          <div class="mb-3">
              <label for="password" class="form-label">Password</label>
              <input type="password" class="form-control" name="password" id="password" required>
          </div>
          <div class="mb-3">
              <label for="role" class="form-label">Role</label>
              <select class="form-select" name="role" id="role" required>
                  <option value="client" selected>Client</option>
                  <option value="admin">Admin</option>
              </select>
          </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-success">Add User</button>
      </div>
    </form>
  </div>
</div>

<!-- Edit User Modal -->
<div class="modal fade" id="editUserModal" tabindex="-1" aria-labelledby="editUserLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form method="POST" class="modal-content" novalidate>
      <input type="hidden" name="action" value="edit">
      <input type="hidden" name="user_id" id="edit_user_id">
      <div class="modal-header">
        <h5 class="modal-title" id="editUserLabel">Edit User</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
          <div class="mb-3">
              <label for="edit_full_name" class="form-label">Full Name</label>
              <input type="text" class="form-control" name="full_name" id="edit_full_name" required>
          </div>
          <div class="mb-3">
              <label for="edit_email" class="form-label">Email</label>
              <input type="email" class="form-control" name="email" id="edit_email" required>
          </div>
          <div class="mb-3">
              <label for="edit_password" class="form-label">New Password <small class="text-muted">(leave blank to keep current)</small></label>
              <input type="password" class="form-control" name="password" id="edit_password" placeholder="Leave blank to keep current password">
          </div>
          <div class="mb-3">
              <label for="edit_role" class="form-label">Role</label>
              <select class="form-select" name="role" id="edit_role" required>
                  <option value="client">Client</option>
                  <option value="admin">Admin</option>
              </select>
          </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-primary">Update User</button>
      </div>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Fill Edit Modal on Edit button click
    document.querySelectorAll('.editBtn').forEach(btn => {
        btn.addEventListener('click', () => {
            const id = btn.dataset.id;
            const name = btn.dataset.name;
            const email = btn.dataset.email;
            const role = btn.dataset.role;

            document.getElementById('edit_user_id').value = id;
            document.getElementById('edit_full_name').value = name;
            document.getElementById('edit_email').value = email;
            document.getElementById('edit_role').value = role;
            document.getElementById('edit_password').value = '';

            const editUserModal = new bootstrap.Modal(document.getElementById('editUserModal'));
            editUserModal.show();
        });
    });
</script>

</body>
</html>
