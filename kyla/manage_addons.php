<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login_admin.php");
    exit();
}

include 'db_connect.php';

// Handle Add
if (isset($_POST['action']) && $_POST['action'] === 'add') {
    $addon_name = trim($_POST['addon_name']);
    $price_per_unit = floatval($_POST['price_per_unit']);
    $unit = trim($_POST['unit']);
    $quantity = intval($_POST['quantity']);

    $stmt = $conn->prepare("INSERT INTO addons (addon_name, price_per_unit, unit, quantity, created_at) VALUES (?, ?, ?, ?, NOW())");
    $stmt->bind_param("sdsi", $addon_name, $price_per_unit, $unit, $quantity);
    $stmt->execute();
    $stmt->close();

    header("Location: manage_addons.php");
    exit();
}

// Handle Edit
if (isset($_POST['action']) && $_POST['action'] === 'edit') {
    $addon_id = intval($_POST['addon_id']);
    $addon_name = trim($_POST['addon_name']);
    $price_per_unit = floatval($_POST['price_per_unit']);
    $unit = trim($_POST['unit']);
        $quantity = intval($_POST['quantity']);

    $stmt = $conn->prepare("UPDATE addons SET addon_name = ?, price_per_unit = ?, unit = ?, quantity = ? WHERE addon_id = ?");
    $stmt->bind_param("sdsii", $addon_name, $price_per_unit, $unit, $quantity, $addon_id);
    $stmt->execute();
    $stmt->close();

    header("Location: manage_addons.php");
    exit();
}

// Handle Delete
if (isset($_GET['delete'])) {
    $addon_id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM addons WHERE addon_id = ?");
    $stmt->bind_param("i", $addon_id);
    $stmt->execute();
    $stmt->close();

    header("Location: manage_addons.php");
    exit();
}

// Fetch all addons
$result = $conn->query("SELECT * FROM addons ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Manage Add-ons - Gonzaga Riverview Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <style>
        /* Background and font styling same as Manage Bookings */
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
    <h2>Manage Add-ons</h2>

    <!-- Add Add-on Button -->
    <button class="btn btn-success mb-3" data-bs-toggle="modal" data-bs-target="#addModal">Add New Add-on</button>

    <table class="table table-bordered table-striped align-middle">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Add-on Name</th>
                <th>Price per Unit</th>
                <th>Unit</th>
                <th>Quantity</th>
                <th>Created At</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($addon = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= $addon['addon_id'] ?></td>
                    <td><?= htmlspecialchars($addon['addon_name']) ?></td>
                    <td>₱<?= number_format($addon['price_per_unit'], 2) ?></td>
                    <td><?= htmlspecialchars($addon['unit']) ?></td>
                    <td><?= $addon['quantity'] ?></td>
                    <td><?= $addon['created_at'] ?></td>
                    <td>
                        <button 
                            class="btn btn-primary btn-sm editBtn"
                            data-id="<?= $addon['addon_id'] ?>"
                            data-name="<?= htmlspecialchars($addon['addon_name'], ENT_QUOTES) ?>"
                            data-price="<?= $addon['price_per_unit'] ?>"
                            data-unit="<?= htmlspecialchars($addon['unit'], ENT_QUOTES) ?>"
                            data-quantity="<?= $addon['quantity'] ?>"
                        >Edit</button>
                        <a href="manage_addons.php?delete=<?= $addon['addon_id'] ?>" 
                           class="btn btn-danger btn-sm" 
                           onclick="return confirm('Delete this add-on?');">Delete</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<!-- Add Modal -->
<div class="modal fade" id="addModal" tabindex="-1" aria-labelledby="addModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form method="POST" class="modal-content">
      <input type="hidden" name="action" value="add">
      <div class="modal-header">
        <h5 class="modal-title" id="addModalLabel">Add New Add-on</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
          <div class="mb-3">
              <label for="addon_name" class="form-label">Add-on Name</label>
              <input type="text" class="form-control" name="addon_name" id="addon_name" required>
          </div>
          <div class="mb-3">
              <label for="price_per_unit" class="form-label">Price per Unit (₱)</label>
              <input type="number" step="0.01" min="0" class="form-control" name="price_per_unit" id="price_per_unit" required>
          </div>
          <div class="mb-3">
              <label for="unit" class="form-label">Unit (e.g., pcs, hours)</label>
              <input type="text" class="form-control" name="unit" id="unit" required>
          </div>
          <div class="mb-3">
              <label for="quantity" class="form-label">Quantity</label>
              <input type="number" min="0" class="form-control" name="quantity" id="quantity" required>
          </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-success">Add Add-on</button>
      </div>
    </form>
  </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form method="POST" class="modal-content">
      <input type="hidden" name="action" value="edit">
      <input type="hidden" name="addon_id" id="edit_addon_id">
      <div class="modal-header">
        <h5 class="modal-title" id="editModalLabel">Edit Add-on</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
          <div class="mb-3">
              <label for="edit_addon_name" class="form-label">Add-on Name</label>
              <input type="text" class="form-control" name="addon_name" id="edit_addon_name" required>
          </div>
          <div class="mb-3">
              <label for="edit_price_per_unit" class="form-label">Price per Unit (₱)</label>
              <input type="number" step="0.01" min="0" class="form-control" name="price_per_unit" id="edit_price_per_unit" required>
          </div>
          <div class="mb-3">
              <label for="edit_unit" class="form-label">Unit (e.g., pcs, hours)</label>
              <input type="text" class="form-control" name="unit" id="edit_unit" required>
          </div>
          <div class="mb-3">
              <label for="edit_quantity" class="form-label">Quantity</label>
              <input type="number" min="0" class="form-control" name="quantity" id="edit_quantity" required>
          </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-primary">Update Add-on</button>
      </div>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Fill Edit Modal with addon data on Edit button click
    document.querySelectorAll('.editBtn').forEach(btn => {
        btn.addEventListener('click', () => {
            const id = btn.dataset.id;
            const name = btn.dataset.name;
            const price = btn.dataset.price;
            const unit = btn.dataset.unit;
            const quantity = btn.dataset.quantity;

            document.getElementById('edit_addon_id').value = id;
            document.getElementById('edit_addon_name').value = name;
            document.getElementById('edit_price_per_unit').value = price;
            document.getElementById('edit_unit').value = unit;
            document.getElementById('edit_quantity').value = quantity;

            const editModal = new bootstrap.Modal(document.getElementById('editModal'));
            editModal.show();
        });
    });
</script>

</body>
</html>
