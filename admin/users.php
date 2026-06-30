<?php
include '../includes/auth.php';
include '../includes/db.php';

if ($_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

/* Update User */
if (isset($_POST['update_user'])) {
    $user_id = $_POST['user_id'];
    $role = $_POST['role'];
    $status = $_POST['status'];

    mysqli_query($conn, "UPDATE users SET role='$role', status='$status' WHERE id='$user_id'");

    header("Location: users.php");
    exit();
}

/* Delete User */
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];

    if ($id != $_SESSION['user_id']) {
        mysqli_query($conn, "DELETE FROM users WHERE id='$id'");
    }

    header("Location: users.php");
    exit();
}

/* Search */
$search = "";

if (isset($_GET['search'])) {
    $search = mysqli_real_escape_string($conn, $_GET['search']);

    $users = mysqli_query($conn, "SELECT * FROM users 
        WHERE full_name LIKE '%$search%' 
        OR email LIKE '%$search%'
        OR role LIKE '%$search%'
        ORDER BY id DESC");
} else {
    $users = mysqli_query($conn, "SELECT * FROM users ORDER BY id DESC");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Users</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<div class="admin-layout">

    <?php include '../includes/admin_sidebar.php'; ?>

    <div class="admin-content">

        <div class="admin-topbar d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-0 fw-bold">Manage Users</h5>
                <small class="text-muted">Control user roles and account status</small>
            </div>

            <div>
                Welcome, <?php echo $_SESSION['full_name']; ?>
            </div>
        </div>

        <div class="container-fluid p-4">

            <div class="card shadow border-0 rounded-4 mb-4">
                <div class="card-body">

                    <form method="GET" class="row g-2">
                        <div class="col-md-10">
                            <input type="text"
                                   name="search"
                                   class="form-control"
                                   placeholder="Search by name, email or role"
                                   value="<?php echo $search; ?>">
                        </div>

                        <div class="col-md-2">
                            <button class="btn btn-primary w-100">
                                Search
                            </button>
                        </div>
                    </form>

                </div>
            </div>

            <div class="card shadow border-0 rounded-4">
                <div class="card-body">

                    <h4>All Users</h4>

                    <div class="table-responsive">

                        <table class="table table-hover align-middle">

                            <thead>
                            <tr>
                                <th>ID</th>
                                <th>Full Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Role</th>
                                <th>Status</th>
                                <th>Joined</th>
                                <th>Action</th>
                            </tr>
                            </thead>

                            <tbody>

                            <?php while($row = mysqli_fetch_assoc($users)) { ?>

                                <tr>
                                    <td><?php echo $row['id']; ?></td>

                                    <td><?php echo $row['full_name']; ?></td>

                                    <td><?php echo $row['email']; ?></td>

                                    <td><?php echo $row['phone']; ?></td>

                                    <form method="POST">

                                        <input type="hidden" name="user_id" value="<?php echo $row['id']; ?>">

                                        <td>
                                            <select name="role" class="form-control form-control-sm">
                                                <option value="admin" <?php if($row['role'] == 'admin') echo 'selected'; ?>>Admin</option>
                                                <option value="organizer" <?php if($row['role'] == 'organizer') echo 'selected'; ?>>Organizer</option>
                                                <option value="customer" <?php if($row['role'] == 'customer') echo 'selected'; ?>>Customer</option>
                                                <option value="staff" <?php if($row['role'] == 'staff') echo 'selected'; ?>>Staff</option>
                                            </select>
                                        </td>

                                        <td>
                                            <select name="status" class="form-control form-control-sm">
                                                <option value="active" <?php if($row['status'] == 'active') echo 'selected'; ?>>Active</option>
                                                <option value="inactive" <?php if($row['status'] == 'inactive') echo 'selected'; ?>>Inactive</option>
                                            </select>
                                        </td>

                                        <td><?php echo date('d M Y', strtotime($row['created_at'])); ?></td>

                                        <td>
                                            <button name="update_user" class="btn btn-sm btn-success">
                                                Update
                                            </button>

                                            <?php if ($row['id'] != $_SESSION['user_id']) { ?>
                                                <a href="users.php?delete=<?php echo $row['id']; ?>"
                                                   class="btn btn-sm btn-danger"
                                                   onclick="return confirm('Are you sure you want to delete this user?');">
                                                    Delete
                                                </a>
                                            <?php } ?>
                                        </td>

                                    </form>
                                </tr>

                            <?php } ?>

                            </tbody>

                        </table>

                    </div>

                </div>
            </div>

        </div>

    </div>

</div>

</body>
</html>