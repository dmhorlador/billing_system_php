<?php
require_once 'config.php';
check_permission('admin');

$conn = getDBConnection();

// Handle barangay/street actions
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {

    if ($_POST['action'] == 'add') {
        $area_id = intval($_POST['area_id']);
        $barangay_name = sanitize_input($_POST['barangay_name']);

        $stmt = $conn->prepare("INSERT INTO barangays (area_id, barangay_name) VALUES (?, ?)");
        $stmt->bind_param("is", $area_id, $barangay_name);

        if ($stmt->execute()) {
            log_activity($_SESSION['user_id'], 'ADD_BARANGAY', 'barangays', $stmt->insert_id, "Added barangay/street: $barangay_name");
            $success = "Barangay/Street added successfully!";
        } else {
            $error = ($conn->errno == 1062)
                ? "Error adding: \"$barangay_name\" already exists under the selected area."
                : "Error adding barangay/street: " . $conn->error;
        }
        $stmt->close();
    }

    elseif ($_POST['action'] == 'edit') {
        $barangay_id = intval($_POST['barangay_id']);
        $area_id = intval($_POST['area_id']);
        $barangay_name = sanitize_input($_POST['barangay_name']);

        $stmt = $conn->prepare("UPDATE barangays SET area_id = ?, barangay_name = ? WHERE barangay_id = ?");
        $stmt->bind_param("isi", $area_id, $barangay_name, $barangay_id);

        if ($stmt->execute()) {
            log_activity($_SESSION['user_id'], 'EDIT_BARANGAY', 'barangays', $barangay_id, "Updated barangay/street: $barangay_name");
            $success = "Barangay/Street updated successfully!";
        } else {
            $error = ($conn->errno == 1062)
                ? "Error updating: \"$barangay_name\" already exists under the selected area."
                : "Error updating barangay/street: " . $conn->error;
        }
        $stmt->close();
    }

    elseif ($_POST['action'] == 'delete') {
        $barangay_id = intval($_POST['barangay_id']);

        // Check if barangay/street is being used
        $check = $conn->query("SELECT COUNT(*) as count FROM customers WHERE barangay_id = $barangay_id");
        $count = $check->fetch_assoc()['count'];

        if ($count > 0) {
            $error = "Cannot delete: $count customer(s) are assigned to this barangay/street!";
        } else {
            $stmt = $conn->prepare("DELETE FROM barangays WHERE barangay_id = ?");
            $stmt->bind_param("i", $barangay_id);

            if ($stmt->execute()) {
                log_activity($_SESSION['user_id'], 'DELETE_BARANGAY', 'barangays', $barangay_id, "Deleted barangay/street");
                $success = "Barangay/Street deleted successfully!";
            } else {
                $error = "Error deleting barangay/street: " . $conn->error;
            }
            $stmt->close();
        }
    }
}

// Get all areas (for dropdowns + filter)
$all_areas = $conn->query("SELECT * FROM areas ORDER BY area_name");

// Optional filter by area
$filter_area_id = isset($_GET['area_id']) ? intval($_GET['area_id']) : 0;

// Get barangays/streets (with area name + customer count)
$sql = "SELECT b.*, a.area_name,
    (SELECT COUNT(*) FROM customers WHERE barangay_id = b.barangay_id) as customer_count
    FROM barangays b
    JOIN areas a ON b.area_id = a.area_id";
if ($filter_area_id > 0) $sql .= " WHERE b.area_id = " . $filter_area_id;
$sql .= " ORDER BY a.area_name, b.barangay_name";
$barangays = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Barangays/Streets - NOVALINK Billing System</title>
    <link rel="shortcut icon" type="x-icon" href="images/logo.jpg">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <div class="container">
        <?php include 'includes/sidebar.php'; ?>

        <main class="main-content">
            <div class="page-header">
                <div>
                    <h1>Manage Barangays/Streets</h1>
                    <p>Add, edit, or remove barangays/streets under each Area/Municipality</p>
                </div>
                <button onclick="openAddModal()" class="btn btn-primary">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="10"/>
                        <line x1="12" y1="8" x2="12" y2="16"/>
                        <line x1="8" y1="12" x2="16" y2="12"/>
                    </svg>
                    Add New Barangay/Street
                </button>
            </div>

            <?php if (isset($success)): ?>
            <div class="alert alert-success">
                <svg width="20" height="20" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"/>
                </svg>
                <?php echo $success; ?>
            </div>
            <?php endif; ?>

            <?php if (isset($error)): ?>
            <div class="alert alert-error">
                <svg width="20" height="20" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"/>
                </svg>
                <?php echo $error; ?>
            </div>
            <?php endif; ?>

            <div class="table-container">
                <div class="table-header">
                    <h2>Barangays/Streets (<?php echo $barangays->num_rows; ?>)</h2>
                    <form method="GET" action="" class="filter-group" style="margin:0;">
                        <select name="area_id" onchange="this.form.submit()">
                            <option value="0">All Areas</option>
                            <?php $all_areas->data_seek(0); while ($a = $all_areas->fetch_assoc()): ?>
                            <option value="<?php echo $a['area_id']; ?>" <?php echo $filter_area_id == $a['area_id'] ? 'selected' : ''; ?>><?php echo htmlspecialchars($a['area_name']); ?></option>
                            <?php endwhile; ?>
                        </select>
                    </form>
                </div>

                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Area/Municipality</th>
                            <th>Barangay/Street</th>
                            <th>Customers</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($barangays->num_rows > 0): ?>
                            <?php while ($b = $barangays->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $b['barangay_id']; ?></td>
                                <td><?php echo htmlspecialchars($b['area_name']); ?></td>
                                <td><strong><?php echo htmlspecialchars($b['barangay_name']); ?></strong></td>
                                <td>
                                    <?php if ($b['customer_count'] > 0): ?>
                                        <span class="badge badge-info"><?php echo $b['customer_count']; ?> customers</span>
                                    <?php else: ?>
                                        <span class="badge badge-secondary">0 customers</span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo date('M d, Y', strtotime($b['created_at'])); ?></td>
                                <td>
                                    <button onclick='openEditModal(<?php echo json_encode($b); ?>)' class="btn btn-sm btn-primary">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                                            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                                        </svg>
                                        Edit
                                    </button>
                                    <?php if ($b['customer_count'] == 0): ?>
                                    <button onclick="deleteBarangay(<?php echo $b['barangay_id']; ?>, '<?php echo htmlspecialchars($b['barangay_name']); ?>')" class="btn btn-sm btn-danger">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <polyline points="3 6 5 6 21 6"/>
                                            <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                                        </svg>
                                        Delete
                                    </button>
                                    <?php else: ?>
                                    <button class="btn btn-sm btn-secondary" disabled title="Cannot delete barangay/street with customers">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                                            <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                                        </svg>
                                        Locked
                                    </button>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center">No barangays/streets found. Click "Add New Barangay/Street" to create one.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>

    <!-- Add Barangay/Street Modal -->
    <div id="addModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Add New Barangay/Street</h2>
                <button type="button" class="modal-close" onclick="closeAddModal()">&times;</button>
            </div>
            <form method="POST" action="">
                <div class="modal-body">
                    <input type="hidden" name="action" value="add">

                    <div class="form-group">
                        <label for="area_id">Area/Municipality *</label>
                        <select id="area_id" name="area_id" required>
                            <option value="">Select Area</option>
                            <?php $all_areas->data_seek(0); while ($a = $all_areas->fetch_assoc()): ?>
                            <option value="<?php echo $a['area_id']; ?>" <?php echo $filter_area_id == $a['area_id'] ? 'selected' : ''; ?>><?php echo htmlspecialchars($a['area_name']); ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="barangay_name">Barangay/Street Name *</label>
                        <input type="text" id="barangay_name" name="barangay_name" required placeholder="e.g., Purok 1 or Rizal Street">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" onclick="closeAddModal()" class="btn btn-secondary">Cancel</button>
                    <button type="submit" class="btn btn-primary">Add Barangay/Street</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Barangay/Street Modal -->
    <div id="editModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Edit Barangay/Street</h2>
                <button type="button" class="modal-close" onclick="closeEditModal()">&times;</button>
            </div>
            <form method="POST" action="">
                <div class="modal-body">
                    <input type="hidden" name="action" value="edit">
                    <input type="hidden" id="edit_barangay_id" name="barangay_id">

                    <div class="form-group">
                        <label for="edit_area_id">Area/Municipality *</label>
                        <select id="edit_area_id" name="area_id" required>
                            <option value="">Select Area</option>
                            <?php $all_areas->data_seek(0); while ($a = $all_areas->fetch_assoc()): ?>
                            <option value="<?php echo $a['area_id']; ?>"><?php echo htmlspecialchars($a['area_name']); ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="edit_barangay_name">Barangay/Street Name *</label>
                        <input type="text" id="edit_barangay_name" name="barangay_name" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" onclick="closeEditModal()" class="btn btn-secondary">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Barangay/Street</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Delete Form (hidden) -->
    <form id="deleteForm" method="POST" class="d-none">
        <input type="hidden" name="action" value="delete">
        <input type="hidden" id="delete_barangay_id" name="barangay_id">
    </form>

    <script src="js/script.js"></script>
    <script>
        function openAddModal() {
            document.getElementById('addModal').style.display = 'block';
        }

        function closeAddModal() {
            document.getElementById('addModal').style.display = 'none';
        }

        function openEditModal(barangay) {
            document.getElementById('edit_barangay_id').value = barangay.barangay_id;
            document.getElementById('edit_area_id').value = barangay.area_id;
            document.getElementById('edit_barangay_name').value = barangay.barangay_name;
            document.getElementById('editModal').style.display = 'block';
        }

        function closeEditModal() {
            document.getElementById('editModal').style.display = 'none';
        }

        function deleteBarangay(id, name) {
            if (confirm(`Are you sure you want to delete "${name}"?\n\nThis action cannot be undone.`)) {
                document.getElementById('delete_barangay_id').value = id;
                document.getElementById('deleteForm').submit();
            }
        }

        // Close modals when clicking outside
        window.onclick = function(event) {
            const addModal = document.getElementById('addModal');
            const editModal = document.getElementById('editModal');
            if (event.target == addModal) {
                closeAddModal();
            }
            if (event.target == editModal) {
                closeEditModal();
            }
        }
    </script>
<?php include "includes/footer.php"; ?>
</body>
</html>
<?php $conn->close(); ?>
