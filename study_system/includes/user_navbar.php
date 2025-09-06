<!-- user_navbar.html -->
 <style>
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
<nav class="navbar navbar-expand-lg navbar-custom">
  <div class="container-fluid">
    <a class="navbar-brand" href="../user/dashboard.php">Uni Book</a>

    <button class="navbar-toggler text-light" type="button" data-bs-toggle="collapse" data-bs-target="#userNavbar">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse justify-content-end" id="userNavbar">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link active" href="../user/dashboard.php">Dashboard</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="../user/subject_details.php">Subjects</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="../user/view_notes.php">Notes</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="../user/lecturer_details.php">Lectures</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="../user/view_papers.php">Past Papers</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="../user/logout.php">Logout</a>
        </li>
        
      </ul>
    </div>
  </div>
</nav>
