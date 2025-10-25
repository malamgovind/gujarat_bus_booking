<?php
session_start();

include 'db.php';
$sql = "SELECT * FROM feedback ORDER BY submitted_at DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Admin Panel</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="../admin/css/manage_feedback.css">
  <link rel="icon" href="../photo/GSRTC-LOGO.png" type="image/x-icon">
</head>

<body>

  <?php include 'header.php'; ?>
  <div class="container">
    <h1 style="text-align: center;
            margin-bottom: 25px;
            color: red;">💬 Manage Feedback</h1>

    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Name</th>
          <th>Phone</th>
          <th>City</th>
          <th>Message</th>
          <th>Submitted At</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($result && $result->num_rows > 0): ?>
          <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
              <td><?= htmlspecialchars($row['id']) ?></td>
              <td><?= htmlspecialchars($row['name']) ?></td>
              <td><?= htmlspecialchars($row['phone']) ?></td>
              <td><?= htmlspecialchars($row['city']) ?></td>
              <td class="message-cell"><?= nl2br(htmlspecialchars($row['message'])) ?></td>
              <td><?= htmlspecialchars($row['submitted_at']) ?></td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr>
            <td colspan="6" style="text-align:center;">No feedback submitted yet.</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>

    <a href="dashboard.php" class="back-link">← Back to Dashboard</a>

    <?php include 'footer.php'; ?>
  </div>

</body>

</html>