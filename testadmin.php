<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        .sidenav {
  position: fixed;
  top: 0;
  left: 0;
  height: 100vh;
  width: 220px; /* expanded */
  background: #111827;
  transition: width 0.3s ease;
  overflow: hidden;
}

.sidenav ul {
  list-style: none;
  padding: 0;
  margin: 0;
}

.sidenav ul li {
  padding: 15px;
}

.sidenav ul li a {
  display: flex;
  align-items: center;
  color: #fff;
  text-decoration: none;
}

.sidenav ul li a i {
  font-size: 1.5rem;
  margin-right: 12px;
}

/* collapsed state */
.sidenav.collapsed {
  width: 70px;
}

.sidenav.collapsed .text {
  display: none; /* hide labels */
}

#toggleSide {
  margin: 10px;
  padding: 6px 12px;
}

    </style>
</head>
<body>
    <div class="sidenav" id="sidebar">
    <div class="logo"></div>
    <hr style="color: aliceblue;">
    <h4 class="brand"><span class="text">Scenario Light and Sound Rental</span></h4>
    <hr style="color: aliceblue;">
    <ul>
        <li><a href="admin-dashboard.php" class="active">
            <i class="bi bi-bar-chart-fill icons"></i><span class="text">DASHBOARD</span>
        </a></li>

        <li><a href="admin-reservation.php" class="sidebar-button">
            <i class="bi bi-book icons"></i><span class="text">RESERVATIONS</span>
        </a></li>

        <li><a href="admin-datentime.php" class="sidebar-button">
            <i class="bi bi-calendar-week icons"></i><span class="text">DATE AND TIME</span>
        </a></li>

        <li><a href="admin-services.php" class="sidebar-button">
            <i class="bi bi-boxes icons"></i><span class="text">SERVICES</span>
        </a></li>

        <li><a href="admin-inquiries.php" class="sidebar-button">
            <i class="bi bi-question-square icons"></i><span class="text">INQUIRIES</span>
        </a></li>
    </ul>
</div>

<!-- Toggle button -->
<button id="toggleSide">☰</button>

</body>
<script>
    const sidebar = document.getElementById("sidebar");
const toggleBtn = document.getElementById("toggleSide");

toggleBtn.addEventListener("click", () => {
  sidebar.classList.toggle("collapsed");
});

</script>
</html>