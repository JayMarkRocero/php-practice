<?php include 'db.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Saving System</title>
  <link rel="stylesheet" href="style.css">
  <!-- Bootstrap for mobile friendly -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-4">

  <h2 class="mb-4">💰 Saving System</h2>

  <!-- Add Form -->
  <form method="POST" action="">
    <div class="row mb-3">
      <div class="col">
        <input type="text" name="name" class="form-control" placeholder="Name" required>
      </div>
      <div class="col">
        <input type="number" step="0.01" name="contribution" class="form-control" placeholder="Amount" required>
      </div>
      <div class="col">
        <input type="date" name="date" class="form-control" required>
      </div>
      <div class="col">
        <button type="submit" name="add" class="btn btn-success w-100">Add</button>
      </div>
    </div>
  </form>

  <?php
  // Create
  if (isset($_POST['add'])) {
      $name = $_POST['name'];
      $contribution = $_POST['contribution'];
      $date = $_POST['date'];

      $sql = "INSERT INTO savings (name, contribution, date) VALUES ('$name', '$contribution', '$date')";
      $conn->query($sql);
  }

  // Delete
  if (isset($_GET['delete'])) {
      $id = $_GET['delete'];
      $conn->query("DELETE FROM savings WHERE id=$id");
  }

  // Update
  if (isset($_POST['update'])) {
      $id = $_POST['id'];
      $name = $_POST['name'];
      $contribution = $_POST['contribution'];
      $date = $_POST['date'];

      $conn->query("UPDATE savings SET name='$name', contribution='$contribution', date='$date' WHERE id=$id");
  }

  $result = $conn->query("SELECT * FROM savings ORDER BY date DESC");
  ?>

  <!-- Table -->
  <table class="table table-bordered table-striped">
    <thead>
      <tr>
        <th>Name</th>
        <th>Contribution</th>
        <th>Date</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
      <?php while($row = $result->fetch_assoc()): ?>
      <tr>
        <td><?= $row['name']; ?></td>
        <td>₱<?= number_format($row['contribution'], 2); ?></td>
        <td><?= $row['date']; ?></td>
        <td>
          <!-- Edit Button -->
          <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#edit<?= $row['id']; ?>">Edit</button>
          <a href="?delete=<?= $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this entry?');">Delete</a>
        </td>
      </tr>

      <!-- Edit Modal -->
      <div class="modal fade" id="edit<?= $row['id']; ?>" tabindex="-1">
        <div class="modal-dialog">
          <div class="modal-content">
            <form method="POST" action="">
              <div class="modal-header">
                <h5 class="modal-title">Edit Entry</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
              </div>
              <div class="modal-body">
                <input type="hidden" name="id" value="<?= $row['id']; ?>">
                <input type="text" name="name" value="<?= $row['name']; ?>" class="form-control mb-2" required>
                <input type="number" step="0.01" name="contribution" value="<?= $row['contribution']; ?>" class="form-control mb-2" required>
                <input type="date" name="date" value="<?= $row['date']; ?>" class="form-control mb-2" required>
              </div>
              <div class="modal-footer">
                <button type="submit" name="update" class="btn btn-success">Update</button>
              </div>
            </form>
          </div>
        </div>
      </div>

      <?php endwhile; ?>
    </tbody>
  </table>

  <!-- Links -->
  <a href="reports.php" class="btn btn-info">📊 Reports</a>
  <a href="export.php" class="btn btn-warning">📤 Export</a>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
