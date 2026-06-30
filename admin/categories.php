<?php
include '../includes/auth.php';
include '../includes/db.php';

if ($_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

/* Add Category */
if (isset($_POST['add_category'])) {
    $category_name = mysqli_real_escape_string($conn, $_POST['category_name']);

    mysqli_query($conn, "INSERT INTO categories(category_name) VALUES('$category_name')");

    header("Location: categories.php");
    exit();
}

/* Update Category */
if (isset($_POST['update_category'])) {
    $id = $_POST['category_id'];
    $category_name = mysqli_real_escape_string($conn, $_POST['category_name']);
    $status = $_POST['status'];

    mysqli_query($conn, "UPDATE categories SET category_name='$category_name', status='$status' WHERE id='$id'");

    header("Location: categories.php");
    exit();
}

/* Delete Category */
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];

    mysqli_query($conn, "DELETE FROM categories WHERE id='$id'");

    header("Location: categories.php");
    exit();
}

$edit_data = null;

if (isset($_GET['edit'])) {
    $edit_id = $_GET['edit'];
    $edit_result = mysqli_query($conn, "SELECT * FROM categories WHERE id='$edit_id'");
    $edit_data = mysqli_fetch_assoc($edit_result);
}

$categories = mysqli_query($conn, "SELECT * FROM categories ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Categories</title>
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
                <h5 class="mb-0 fw-bold">Manage Categories</h5>
            </div>

            <div>
                Welcome, <?php echo $_SESSION['full_name']; ?>
            </div>
        </div>

        <div class="container-fluid p-4">

            <div class="card shadow border-0 rounded-4 mb-4">
                <div class="card-body">

                    <h4>
                        <?php echo $edit_data ? 'Edit Category' : 'Add New Category'; ?>
                    </h4>

                    <form method="POST">

                        <?php if ($edit_data) { ?>
                            <input type="hidden" name="category_id" value="<?php echo $edit_data['id']; ?>">
                        <?php } ?>

                        <div class="row">

                            <div class="col-md-5">
                                <input type="text"
                                       name="category_name"
                                       class="form-control"
                                       placeholder="Enter Category Name"
                                       value="<?php echo $edit_data ? $edit_data['category_name'] : ''; ?>"
                                       required>
                            </div>

                            <?php if ($edit_data) { ?>
                                <div class="col-md-3">
                                    <select name="status" class="form-control">
                                        <option value="active" <?php if($edit_data['status'] == 'active') echo 'selected'; ?>>
                                            Active
                                        </option>
                                        <option value="inactive" <?php if($edit_data['status'] == 'inactive') echo 'selected'; ?>>
                                            Inactive
                                        </option>
                                    </select>
                                </div>
                            <?php } ?>

                            <div class="col-md-4">
                                <?php if ($edit_data) { ?>
                                    <button class="btn btn-success w-100" name="update_category">
                                        Update Category
                                    </button>
                                <?php } else { ?>
                                    <button class="btn btn-primary w-100" name="add_category">
                                        Add Category
                                    </button>
                                <?php } ?>
                            </div>

                        </div>

                    </form>

                </div>
            </div>

            <div class="card shadow border-0 rounded-4">
                <div class="card-body">

                    <h4>All Categories</h4>

                    <table class="table table-hover align-middle">

                        <thead>
                        <tr>
                            <th>ID</th>
                            <th>Category Name</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                        </thead>

                        <tbody>

                        <?php while($row = mysqli_fetch_assoc($categories)) { ?>

                            <tr>
                                <td><?php echo $row['id']; ?></td>

                                <td><?php echo $row['category_name']; ?></td>

                                <td>
                                    <?php if ($row['status'] == 'active') { ?>
                                        <span class="badge bg-success">active</span>
                                    <?php } else { ?>
                                        <span class="badge bg-secondary">inactive</span>
                                    <?php } ?>
                                </td>

                                <td>
                                    <a href="categories.php?edit=<?php echo $row['id']; ?>"
                                       class="btn btn-sm btn-warning">
                                        Edit
                                    </a>

                                    <a href="categories.php?delete=<?php echo $row['id']; ?>"
                                       class="btn btn-sm btn-danger"
                                       onclick="return confirm('Are you sure you want to delete this category?');">
                                        Delete
                                    </a>
                                </td>
                            </tr>

                        <?php } ?>

                        </tbody>

                    </table>

                </div>
            </div>

        </div>

    </div>

</div>

</body>
</html>