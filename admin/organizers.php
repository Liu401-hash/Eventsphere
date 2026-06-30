<?php
include '../includes/auth.php';
include '../includes/db.php';

if ($_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

if (isset($_POST['update_organizer'])) {
    $user_id = $_POST['user_id'];
    $status = $_POST['status'];

    mysqli_query($conn, "UPDATE users SET status='$status' WHERE id='$user_id' AND role='organizer'");

    header("Location: organizers.php");
    exit();
}

$organizers = mysqli_query($conn, "SELECT * FROM users WHERE role='organizer' ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Organizers</title>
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
                <h5 class="mb-0 fw-bold">Manage Organizers</h5>
                <small class="text-muted">View and control event organizers</small>
            </div>

            <div>
                Welcome, <?php echo $_SESSION['full_name']; ?>
            </div>
        </div>

        <div class="container-fluid p-4">

            <div class="alert alert-info">
                To add a new organizer, go to <b>Manage Users</b> and change user role to <b>Organizer</b>.
            </div>

            <div class="card shadow border-0 rounded-4">
                <div class="card-body">

                    <h4>All Organizers</h4>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle">

                            <thead>
                            <tr>
                                <th>ID</th>
                                <th>Organizer Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Status</th>
                                <th>Joined</th>
                                <th>Action</th>
                            </tr>
                            </thead>

                            <tbody>

                            <?php while($row = mysqli_fetch_assoc($organizers)) { ?>

                                <tr>
                                    <td><?php echo $row['id']; ?></td>
                                    <td><?php echo $row['full_name']; ?></td>
                                    <td><?php echo $row['email']; ?></td>
                                    <td><?php echo $row['phone']; ?></td>

                                    <form method="POST">
                                        <input type="hidden" name="user_id" value="<?php echo $row['id']; ?>">

                                        <td>
                                            <select name="status" class="form-control form-control-sm">
                                                <option value="active" <?php if($row['status'] == 'active') echo 'selected'; ?>>Active</option>
                                                <option value="inactive" <?php if($row['status'] == 'inactive') echo 'selected'; ?>>Inactive</option>
                                            </select>
                                        </td>

                                        <td><?php echo date('d M Y', strtotime($row['created_at'])); ?></td>

                                        <td>
                                            <button name="update_organizer" class="btn btn-sm btn-success">
                                                Update
                                            </button>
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