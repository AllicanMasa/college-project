<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE-edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
    integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A=="
    crossorigin="anonymous" referrerpolicy="no-referrer" />
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;700&display=swap');

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Poppins', sans-serif;
    }

    body {
      height: 100vh;
      background-color: #000;
      background-image: url('images/adminbackground.png');
      background-repeat: no-repeat;
      background-attachment: fixed;
      background-size: cover;
      background-position: center;
    }

    li {
      list-style: none;
    }

    a {
      text-decoration: none;
      color: #fff;
      font-size: 1rem;
      font-weight: 600;
    }

    a:hover {
      color: #7097da;
    }

    header {
      position: relative;
      padding: 0 2rem;
    }

    .navbar {
      width: 100%;
      height: 60px;
      max-width: 1200px;
      margin: 0 auto;
      display: flex;
      align-items: center;
      justify-content: space-between;
    }

    .navbar .logo a {
      font-size: 1.5rem;
      font-weight: 800;
    }

    .navbar .links {
      display: flex;
      gap: 2rem;
    }

    .navbar .toggle_btn {
      color: #fff;
      font-size: 1.5rem;
      cursor: pointer;
      display: none;
    }

    .logout {
      background-color: transparent;
      color: #fff;
      padding: 0.5rem 1rem;
      outline: none;
      border: 3px solid #fff;
      backdrop-filter: blur(20px);
      border-radius: 50px;
      font-size: 0.8rem;
      font-weight: 600;
      cursor: pointer;
      transition: scale 0.2 ease;
    }

    .logout:hover {
      scale: 1.05;
      color: #fff;
    }

    .logout:active {
      scale: 0.95;
    }

    .dropdown_menu {
      display: none;
      position: absolute;
      border-radius: 20px;
      right: 2rem;
      top: 60px;
      height: 0;
      width: 300px;
      background: rgba(255, 255, 255, 0.1);
      backdrop-filter: blur(15px);
      overflow: hidden;
      transition: height .2s cubic-bezier(0.175, 0.885, 0.32, 1.275);
      z-index: 2;
    }

    .dropdown_menu.open {
      height: 290px;
    }

    .dropdown_menu li {
      padding: 0.7rem;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .dropdown_menu .logout {
      width: 100%;
      display: flex;
      justify-content: center;
    }

    @media(max-width: 992px) {

      .navbar .links,
      .navbar .logout {
        display: none;
      }

      .navbar .toggle_btn {
        display: block;
      }

      .dropdown_menu {
        display: block;
      }

    }

    @media(max-width: 576px) {
      .dropdown_menu {
        left: 2rem;
        width: unset;
      }
    }
  </style>
</head>

<body>
  <header>
    <div class="navbar">
      <div class="logo"><a href="dashboard.php">Resort Management</a></div>
      <div class="links">
        <li><a href="dashboard.php">Home</a></li>
        <li><a href="adminreservation.php">Reservations</a></li>
        <li><a href="admininventory.php">Inventory</a></li>
        <li><a href="adminchangeprofile.php">Manage Profile</a></li>
      </div>
      <a href="adminlogout.php" class="logout">Logout</a>
      <div class="toggle_btn">
        <i class="fa-solid fa-bars" style="color: #fff;"></i>
      </div>
    </div>

    <div class="dropdown_menu">
      <li><a href="dashboard.php">Home</a></li>
      <li><a href="adminreservation.php">Reservations</a></li>
      <li><a href="admininventory.php">Inventory</a></li>
      <li><a href="adminchangeprofile.php">Manage Profile</a></li>
      <li><a href="adminlogout.php" class="logout">Logout</a></li>
    </div>
  </header>

  <script>
    const toggleBtn = document.querySelector('.toggle_btn')
    const toggleBtnIcon = document.querySelector('.toggle_btn i')
    const dropDownMenu = document.querySelector('.dropdown_menu')

    toggleBtn.onclick = function () {
      dropDownMenu.classList.toggle('open')
      const isOpen = dropDownMenu.classList.contains('open')

      toggleBtnIcon.classList = isOpen
        ? 'fa-solid fa-xmark'
        : 'fa-solid fa-bars'
    }

  </script>
</body>

</html>