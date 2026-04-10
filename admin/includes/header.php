

<style>
    .navbar.navbar-light.bg-custom {
    background-color: #ED8B00;
    border-top: 50px solid #0D2F4C;
     }
</style>


<nav class="main-header navbar navbar-expand navbar-light bg-custom">
  <!-- Left navbar links -->
  <ul class="navbar-nav">
    <li class="nav-item">
      <a class="nav-link" data-widget="pushmenu" href="#"><i class="fas fa-bars"></i></a>
    </li>
    <li class="nav-item d-none d-sm-inline-block">
      <a href="index.php" class="nav-link">Home</a>
    </li>
    <!--<li class="nav-item d-none d-sm-inline-block">
        <a href="#" class="nav-link">Contact</a>
      </li>-->
  </ul>
  <!-- Right navbar links -->
  <ul class="navbar-nav ml-auto">
    <li class="nav-item">
      <a href="#" class="nav-link">
        <?php echo $_SESSION['username']; ?>
      </a>
    </li>
  </ul>
</nav>
<!-- /.navbar -->