<?php 
  $income = session('income');
  $sellerName = session('nama_toko');
  $myProjects = session('myProjects');
  $onProgressProject = session('onProgressProject');
  $completedProject = session('completedProject');
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400&display=swap" rel="stylesheet" /> 
    
    <link rel="stylesheet" href="../css/bg-style.css" />
    <link rel="stylesheet" href="../css/seller-dashboard.css" />
    <link rel="stylesheet" href="../css/home-style.css" />

    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css"
      integrity="sha512-z3gLpd7yknf1YoNbCzqRKc4qyor8gaKU1qmn+CShxbuBusANI9QpRohGBreCFkKxLhei6S9CQXFEbbKuqLg0DA=="
      crossorigin="anonymous"
      referrerpolicy="no-referrer"
    />
    <link rel="stylesheet" href="https://unpkg.com/boxicons@latest/css/boxicons.min.css" />
    <title>Document</title>
  </head>
  <body>
    <header>
      <a href="#" class="logo"><img src="../img/icon.png" alt="Logo" /></a>

      <ul class="navmenu">
        <li><a href="#">Home</a></li>
        
        <li><a href="#">Article</a></li>
      </ul>

      <input type="text" class="search-box" />
      <div class="nav-icon">
        <a href="#"
          ><i class="bx bx-search"> <button type="submit"></button> </i
        ></a>
        <a href="/back-to-user-mode">Mode Customer</a>
      </div>
    </header>

    <br /><br />

    <!-- Main dashboard -->
    <main class="dashboard">
      <div class="info-total">
        <div class="title-welcome">
          <h2>Selamat datang di Dashboard <?= $sellerName?>!</h2>
        </div>
        <div class="total-list">
          <div class="total-projects-taken">
            <div class="title">
              <h4>Total Projek Diambil</h4>
              <img src="../img/image-1.png" alt="" />
            </div>
            <div class="amount">
              <h1>13</h1>
            </div>
          </div>
          <div class="total-projects-taken">
            <div class="title">
              <h4>Total Projek Selesai</h4>
              <img src="../img/image-3.png" alt="" />
            </div>
            <div class="amount">
              <h1>11</h1>
            </div>
          </div>
          <div class="total-projects-taken">
            <div class="title">
              <h4>Rata - rata Ulasan</h4>
              <img src="../img/image-2-n6D.png" alt="" />
            </div>
            <div class="amount">
            <h1><?= $salesData['averageRating'] ?? '0' ?></h1>

            </div>
          </div>
          <div class="total-projects-taken">
            <div class="title">
              <h4>Total Pendapatan</h4>
              <img src="../img/image-2-9zh.png" alt="" />
            </div>
            <div class="amount">
            
            <h2>
              Rp. 
              <?=$income?>,00
            </h2>
          </div>
          </div>
        </div>
      </div>

      <div class="tambah-layanan">
            <div class="add-gigs">
            <?php
              $successMessage = session()->getFlashdata('success');
              if ($successMessage) {
                  echo '<div class="alert alert-success">' . $successMessage . '</div>';
              }
            ?>
            <h3>Ingin cari cuan tambahan? Tawarkan jasa anda :D</h3>
            <div class="button">
              <a href="/tambah-layanan">
                  <button class="add-gigs-btn">
                    Tambahkan Layanan
                    <img src="../img/icons8-add-128.png" alt="" />
                </button>
                </a>
            </div>
          </div>
      </div>

      <div class="info-project">
        <div class="list-project-due">
          <div class="title-welcome">
            <h3>Projek Menunggu</h3>
            
          </div>
          
          <?php foreach ($myProjects as $project) : ?>
            <div class="project-completed-item">
              <div class="info-project-item">
                  <div class="title-project">
                      <h5><?= $project['productName'] ?></h5>
                  </div>
                    <p>
                        Klien: <?= $project['username'] ?><br />
                        Budget: Rp. <?= number_format($project['price'], 2, ',', '.') ?><br />
                        
                    </p>
                    <div class="btn">
                      
                      <form action="/approve-project/<?= $project['ProjectID'] ?>" method="post">
                        <button type="submit" name="approve">Setuju</button>
                      </form>
                      <form action="/reject-project/<?= $project['ProjectID'] ?>" method="post">
                        <button type="submit" name="reject">Tidak</button>
                      </form>
                    </div>
                </div>
            </div>
          <?php endforeach; ?>
        </div>

        <div class="list-project-due">
          <div class="title-welcome">
            <h3>Projek Sekarang</h3>
            <!-- <div class="nextprev">
            <button id="prevButton">
              <img src="../assets/image-5.png" alt="Prev" class="rotated" />
            </button>
            <button id="nextButton">
              <img src="../assets/image-5.png" alt="Next" />
            </button>
          </div> -->
          </div>
          
          <?php foreach ($onProgressProject as $project) : ?>
            <div class="project-completed-item">
              <div class="info-project-item">
                  <div class="title-project">
                      <h5><?= $project['productName'] ?></h5>
                  </div>
                    <p>
                        Klien: <?= $project['username'] ?><br />
                        Budget: Rp. <?= number_format($project['price'], 2, ',', '.') ?><br />
                        
                    </p>

                    <div class="btn">

                      <form action="/wait-approve-project/<?= $project['ProjectID'] ?>" method="post">
                        <button type="submit" name="approve">Selesai</button>
                      </form>
                    </div>
                </div>
            </div>
          <?php endforeach; ?>
        </div>

        <div class="list-project-due">
          <div class="title-welcome">
            <h3>Projek Selesai</h3>
            <!-- <div class="nextprev">
              <button id="prevButton">
                <img src="../assets/image-5.png" alt="Prev" class="rotated" />
              </button>
              <button id="nextButton">
                <img src="../assets/image-5.png" alt="Next" />
              </button>
            </div> -->
          </div>
          <?php foreach ($completedProject as $project) : ?>
            <div class="project-completed-item">
              <div class="info-project-item">
                  <div class="title-project">
                      <h5><?= $project['productName'] ?></h5>
                  </div>
                    <p>
                        Klien: <?= $project['username'] ?><br />
                        Budget: Rp. <?= number_format($project['price'], 2, ',', '.') ?><br />
                        
                    </p>
                </div>
            </div>
          <?php endforeach; ?>
          
         
            </div>
          </div>

      .
    </main>



    

    <!-- Contact -->
    <section class="contact">
      <div class="contact-info">
        <div class="first-info">
          <h2>Contact Us</h2>
          <p>If you have any questions or need assistance, feel free to reach out to our dedicated support team. We're here to help!</p>
          <p>Address: Jatinangor City</p>
          <p>Phone: 0812345678</p>
          <p>Email: serabutanTeams@gmail.com</p>
        </div>

        <div class="second-info">
          <h4>Quick Links</h4>
          <p><a href="#">About Us</a></p>
          <p><a href="#">FAQs</a></p>
          <p><a href="#">Terms of Service</a></p>
          <p><a href="#">Privacy Policy</a></p>
        </div>

        <div class="third-info">
          <h4>Product Categories</h4>
          <ul>
            <p><a href="#">Web Development</a></li>
            <p><a href="#">Graphic Design</a></li>
            <p><a href="#">Mobile Development</a></li>
            <p><a href="#">Data Analyst</a></li>
          </ul>
        </div>

        <div class="fourth-info">
          <h4>Stay Connected</h4>
          <p>Follow us on social media to stay updated with our latest products and promotions.</p>
          <div class="social-icon">
            <a href="#"><i class="bx bxl-facebook"></i></a>
            <a href="#"><i class="bx bxl-twitter"></i></a>
            <a href="#"><i class="bx bxl-instagram"></i></a>
            <a href="#"><i class="bx bxl-youtube"></i></a>
            <a href="#"><i class="bx bxl-linkedin"></i></a>
          </div>
        </div>
      </div>
    </section>

    <div class="end-text">
      <p>Copyright © @2023. All Rights Reserved.Designed By serabutanTeams</p>
    </div>
    <script>
      document.addEventListener("DOMContentLoaded", function () {
        const modal = document.getElementById("myModal");
        const addServiceBtn = document.querySelector(".add-gigs-btn");
        const closeModalBtn = document.querySelector(".close");

        addServiceBtn.addEventListener("click", function () {
          modal.style.display = "flex";
        });

        closeModalBtn.addEventListener("click", function () {
          modal.style.display = "none";
        });

        window.addEventListener("click", function (event) {
          if (event.target === modal) {
            modal.style.display = "none";
          }
        });

        const addServiceForm = document.getElementById("addServiceForm");
        addServiceForm.addEventListener("submit", function (event) {
          event.preventDefault();
          modal.style.display = "none";
        });
      });

      document.addEventListener("DOMContentLoaded", function () {
        const projectsCompleted = document.querySelector(".list-project-completed");
        let currentCompletedIndex = 0;
        let projectsToShow = 2;

        function updateCompletedProjects() {
          const completedItems = projectsCompleted.querySelectorAll(".project-completed-item");
          completedItems.forEach((item) => (item.style.display = "none"));

          for (let i = currentCompletedIndex; i < currentCompletedIndex + projectsToShow; i++) {
            if (completedItems[i]) {
              completedItems[i].style.display = "flex";
            }
          }

          const prevButton = document.getElementById("prevButton");
          const nextButton = document.getElementById("nextButton");

          prevButton.style.display = currentCompletedIndex === 0 ? "none" : "block";
          nextButton.style.display = currentCompletedIndex + projectsToShow >= projectsCompleted.childElementCount ? "none" : "block";
        }

        function prevCompletedButtonClick() {
          currentCompletedIndex = Math.max(currentCompletedIndex - projectsToShow, 0);
          updateCompletedProjects();
        }

        function nextCompletedButtonClick() {
          currentCompletedIndex = Math.min(currentCompletedIndex + projectsToShow, projectsCompleted.childElementCount - projectsToShow);
          updateCompletedProjects();
        }

        document.getElementById("prevButton").addEventListener("click", prevCompletedButtonClick);
        document.getElementById("nextButton").addEventListener("click", nextCompletedButtonClick);

        updateCompletedProjects();
      });
    </script>
  
    <script src="../script/main-item.js"></script>
    <script src="../js/tempnav.js"></script>
  </body>
</html>
