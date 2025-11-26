  <!--Start topbar header-->
  <header class="topbar-nav">
      <nav class="navbar navbar-expand fixed-top">
          <ul class="navbar-nav mr-auto align-items-center">



          </ul>

          <ul class="navbar-nav align-items-center right-nav-link">

              <p id="clock" class="text-white text fs-4 mt-3" data-aos="fade-up" data-aos-delay="400"></p>

              <script>
                  function updateClock() {
                      const now = new Date();

                      // ambil jam menit detik
                      let hours = String(now.getHours()).padStart(2, '0');
                      let minutes = String(now.getMinutes()).padStart(2, '0');
                      let seconds = String(now.getSeconds()).padStart(2, '0');

                      // ambil tanggal bulan tahun
                      let day = String(now.getDate()).padStart(2, '0');
                      let month = now.toLocaleString('id-ID', {
                          month: 'long'
                      }); // contoh: Januari, Februari
                      let year = now.getFullYear();

                      // gabungkan
                      let dateString = day + " " + month + " " + year;
                      let timeString = hours + ":" + minutes + ":" + seconds;

                      document.getElementById('clock').innerText = dateString + " | " + timeString;
                  }

                  setInterval(updateClock, 1000);
                  updateClock();
              </script>


              <li class="nav-item dropdown">
                  <a class="nav-link dropdown-toggle dropdown-toggle-nocaret" href="#" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                      <span class="user-profile">
                          <img src="../../templates_admin/assets/images/icon user.png" width="50" height="50" class="rounded-circle" alt="user avatar">
                      </span>
                  </a>
                  <ul class="dropdown-menu dropdown-menu-right">
                      <!-- User Info -->
                      <li class="dropdown-item user-details">
                          <div class="media">
                              <div class="avatar">
                                  <img class="align-self-start mr-3 rounded-circle" src="../../templates_admin/assets/images/logosmk.jpg" alt="user avatar" width="50" height="50">
                              </div>
                              <div class="media-body">
                                  <h6 class="mt-2 mb-0">
                                      <?php echo isset($_SESSION['name']) ? $_SESSION['name'] : 'Mutia'; ?>
                                  </h6>
                                  <p class="mb-0 text-muted" style="font-size: 0.85rem;">
                                      <?php echo isset($_SESSION['email']) ? $_SESSION['email'] : 'mutiarizki@gmail.com'; ?>
                                  </p>
                              </div>
                          </div>
                      </li>

                      <li class="dropdown-divider"></li>

                      <!-- Logout -->
                      <li>
                          <a class="dropdown-item" href="../../actions/auth/logout.php">
                              <i class="zmdi zmdi-power"></i> Logout
                          </a>
                      </li>
                  </ul>
              </li>

          </ul>
      </nav>
      <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
      <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
      <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

  </header>
  <!--End topbar header-->

  <div class="clearfix"></div>

  <div class="content-wrapper">