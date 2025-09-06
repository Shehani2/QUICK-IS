<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Navbar Example</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    /* Custom navbar style */
    .navbar-custom {
      background-color: #3B060A;
      padding: 20px 40px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.2);
    }

    .navbar-brand {
      font-size: 2rem;
      font-weight: bold;
      color: #c8c3adff !important;
      animation: glow 2s infinite alternate;
      text-shadow: 1px 1px 5px #000;
    }

    @keyframes glow {
      0% { text-shadow: 0 0 10px #F1C40F, 0 0 20px #F1C40F; }
      100% { text-shadow: 0 0 20px #F39C12, 0 0 30px #F39C12; }
    }

    .navbar-nav .nav-link {
      color: #ECF0F1 !important;
      font-size: 1.1rem;
      margin-left: 15px;
    }

    .navbar-nav .nav-link:hover {
      color: #F39C12 !important;
    }

    .dropdown-menu {
      background-color: #34495E;
    }

    .dropdown-item {
      color: #ECF0F1;
    }

    .dropdown-item:hover {
      background-color: #2C3E50;
      color: #F39C12;
    }

  </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-custom">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Uni Book</a>

    <button class="navbar-toggler text-light" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse justify-content-end" id="navbarNavDropdown">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link active" href="#">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#">Departments</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#">Subjects</a>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
            More
          </a>
          <ul class="dropdown-menu dropdown-menu-end">
            <li><a class="dropdown-item" href="#">About Us</a></li>
            <li><a class="dropdown-item" href="#">Contact</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item" href="#">Logout</a></li>
          </ul>
        </li>
      </ul>
    </div>
  </div>
</nav>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

