<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="../../../css/home-style.css" />
    <link rel="stylesheet" href="../../../css/bg-style.css" />
    <link rel="stylesheet" href="../../../css/product-details.css" />

    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css"
      integrity="sha512-z3gLpd7yknf1YoNbCzqRKc4qyor8gaKU1qmn+CShxbuBusANI9QpRohGBreCFkKxLhei6S9CQXFEbbKuqLg0DA=="
      crossorigin="anonymous"
      referrerpolicy="no-referrer"
    />
    <link rel="stylesheet" href="https://unpkg.com/boxicons@latest/css/boxicons.min.css" />
    <title>Product Details</title>
  </head>
  <body>
  <header>
      <a href="../../dashboard" class="logo"><img src="../../../img/icon.png" alt="Logo" /></a>

      <ul class="navmenu">
        <li><a href="../../dashboard">Home</a></li>
        <li>
          <a href="#" class="nav-category">Categories</a>
          <div class="category-info">
            <a href="../../dashboard">
              <h3>Web Development</h3>
            </a>
            <p>Web Development adalah bidang yang berkaitan dengan pembuatan dan pemeliharaan situs web. Pekerjaan dalam kategori ini mencakup pengembangan situs web, pembuatan aplikasi web, desain antarmuka pengguna, dan lainnya.</p>

            <a href="../../graphic-design">
              <h3>Graphic Design</h3>
            </a>
            <p>Graphic Design adalah disiplin yang berkaitan dengan menciptakan elemen-elemen visual untuk komunikasi visual. Pekerjaan dalam kategori ini mencakup desain logo, desain poster, desain grafis untuk situs web, dan lainnya.</p>

            <a href="../../mobile-development">
              <h3>Mobile Development</h3>
            </a>
            <p>
              Mobile Development adalah bidang yang berkaitan dengan pembuatan aplikasi mobile untuk perangkat seperti smartphone dan tablet. Pekerjaan dalam kategori ini mencakup pengembangan aplikasi Android, iOS, desain antarmuka
              pengguna mobile, dan lainnya.
            </p>
            <a href="../../data-analyst">
              <h3>Data Analyst</h3>
            </a>
            <p>Data Analyst adalah profesi yang berkaitan dengan menganalisis data untuk menghasilkan wawasan bisnis. Pekerjaan dalam kategori ini mencakup pengumpulan data, analisis statistik, pelaporan data, dan lainnya.</p>
          </div>
        </li>
        <li><a href="#">Article</a></li>
      </ul>

      <input type="text" class="search-box" />
      <div class="nav-icon">
        <i class="bx bx-user">
          <a href="#"></a>
        </i>
      </div>
    </header>

    <!-- Modal Project -->
    <div id="myModal" class="modal">
      <div class="modal-content">
        <span class="close" id="closeModal"></span>
        <h2>Projek Anda</h2>
        <?php if (!empty($projectData)) : ?>
            <p>
                Title Projek  : <?= $projectData['productName'] ?><br>
                Penjual Jasa  : <?= $projectData['namaToko'] ?><br>
                Harga Projek  : Rp. <?= number_format($projectData['price'], 0, ',', '.') ?><br>
                Status Projek : <?= $projectData['status'] ?>
            </p>
        <?php else : ?>
            <p>Data proyek tidak ditemukan.</p>
        <?php endif; ?>
      </div>
    </div>

    <br /><br />

    <!-- Tombol Chat  -->
    <a href="#" class = "btn-chat">
      <i class = "bx bx-chat"></i>
    </a>

    <br /><br />

    <div id="overlay">
      <div id="popup">
        <?php
        $username = session('username');
        $userID = session('userID');
        
        $sellerModel = new \App\Models\SellerModel();
        $sellerData = $sellerModel->getSellerByUserID($userID);
        
        echo '<h1>' . $username . '</h1>';
        if ($sellerData) {
          echo '<button class="second-btn"><a href="/seller-dashboard">Mode Seller</a></button>';
        } else {
            echo '<button class="second-btn"><a href="/open-jasa">Open Jasa</a></button>';
        }
        ?>
        <button class= "second-btn"><a href="../../../edit-user">
         Ubah Profil
        </a></button>
        <button class= "second-btn"><a href="../../../log-out">
         Keluar
        </a></button>
    </div>
    </div>

    <!-- Main dashboard -->
    <main class="dashboard">
      <div class="group-gambar-pembelian">

        <div class="group-gambar">
          <div class="gambar-utama">
            <img src="../../../img/products/<?= $product['image'] ?>" class="gambar-utama">
        </div>
        <div class="seller">
          <img src="../../../img/seller/<?= $seller['image'] ?>" alt="profile-picture" class="profile-picture">
          <p><?php echo $seller['namaToko']; ?></p>
          <img src="../../../img/image-2-n6D.png" alt="" class="bintang">
          <p>4.9</p>
        </div>
      </div>
      
      <div class="pembelian">
        <div class="judul">
          <?php echo $product['productName']; ?>
        </div>
        <div class="harga">
          Rp<?php echo number_format($product['price'], 0, ',', '.'); ?>
        </div>
        <?php if ($projectCount < 1) : ?>
        <form id="formPesan" action="../pesan/<?= $seller['SellerID'];?>/<?=$product['ProductID'];?>" method="post">
          <button class="tombol-beli" type="submit">Request to Order</button>
        </form>
        <?php else : ?>
          <button class="tombol-beli" onclick="showAlert()">Request to Order</button>
        <?php endif; ?>
        <?php
            $successMessage = session()->getFlashdata('success');
            if ($successMessage) {
              echo "<script type='text/javascript'>alert('$successMessage');</script>";
            }
            ?>
      </div>
    </div>
      
      <div class="deskripsi">
        <div class="judul">
          Deskripsi
        </div>
        <div class="text">
          <?php echo $product['description']; ?>
        </div>
      </div>

      <div class="reviews">
        <div class="wrap-atas">
          <div class="judul-rating">
            <div class="judul">
              Reviews
            </div>
          </div>
          <div class="nextprev">
            <button id="prevButton">
              <img src="../../../img/image-5.png" alt="Prev" class="rotated " />
            </button>
            <button id="nextButton">
              <img src="../../../img/image-5.png" alt="Next" />
            </button>
          </div>
        </div>

        <?php foreach($reviews as $review):?>
        <div class="rating-box">
        <?php if (!empty($review['image'])): ?>
            <div class="img-user">
                <img src="../../../img/user/<?= $review['image'] ?>" class="img-profile">
            </div>
        <?php else: ?>
            <div class="img-user">
                <img src="../../../img/user/dummy.png" class="img-profile">
            </div>
        <?php endif; ?>
          <div class="wrap">
            <div class="nama-user">
              <?= $review['username']; ?>
            </div>
            <div class="rating">
              <img src="../../../img/image-2-n6D.png" alt="" class="bintang">
              <?= $review['rating']; ?>
            </div>
            <div class="rating-user">
              <?= $review['review']; ?>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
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

    <!-- <div id="myModal" class="modal">
      <div class="modal-content">
        <span class="close">&times;</span>
        <h2>Request Order</h2>

        <form id="addRequest" class="content-request" action="" method="post">
          <div class="form-group">
            <label for="request" class="request-field">
              <h3>Request</h3>
              <p>Bagikan detail, tambahkan persyaratan, atau ajukan pertanyaan untuk memastikan layanan ini sesuai dengan harapan Anda</p>
            </label>
            <textarea class="input-title" name="request" id="request" cols="30" rows="10" required placeholder="Saya ingin membuat..."></textarea>
          </div>
          <button type="submit">Submit</button>
        </form>
      </div>
    </div> -->

    <script>
      document.addEventListener("DOMContentLoaded", function () {
        const reviewsCount = document.querySelector(".reviews");
        let currentCompletedIndex = 0;
        let reviewsToShow = 2;
    
        function updateReview() {
          const reviewBox = reviewsCount.querySelectorAll(".rating-box");
          reviewBox.forEach((item) => (item.style.display = "none"));
    
          for (let i = currentCompletedIndex; i < currentCompletedIndex + reviewsToShow; i++) {
            if (reviewBox[i]) {
              reviewBox[i].style.display = "flex";
            }
          }
    
          const prevButton = document.getElementById("prevButton");
          const nextButton = document.getElementById("nextButton");
    
          prevButton.style.display = currentCompletedIndex === 0 ? "none" : "block";
          nextButton.style.display = currentCompletedIndex + reviewsToShow >= reviewsCount.childElementCount ? "none" : "block";
        }
    
        function prevCompletedButtonClick() {
          currentCompletedIndex = Math.max(currentCompletedIndex - reviewsToShow, 0);
          updateReview();
        }
    
        function nextCompletedButtonClick() {
          currentCompletedIndex = Math.min(currentCompletedIndex + reviewsToShow, reviewsCount.childElementCount - reviewsToShow);
          updateReview();
        }
    
        document.getElementById("prevButton").addEventListener("click", prevCompletedButtonClick);
        document.getElementById("nextButton").addEventListener("click", nextCompletedButtonClick);
    
        updateReview();
      });

      function showAlert() {
          alert("Kamu sudah memiliki projek yang on progress!");
      }

      // document.addEventListener("DOMContentLoaded", function () {
      //   const modal = document.getElementById("myModal");
      //   const addServiceBtn = document.querySelector(".tombol-beli");
      //   const closeModalBtn = document.querySelector(".close");

      //   addServiceBtn.addEventListener("click", function () {
      //     modal.style.display = "flex";
      //   });

      //   closeModalBtn.addEventListener("click", function () {
      //     modal.style.display = "none";
      //   });

      //   const addRequest = document.getElementById("addRequest");
      //   addRequest.addEventListener("submit", function (event) {
      //     event.preventDefault();
      //     modal.style.display = "none";
      //   });
      // });

      document.querySelector(".nav-icon .bx-task").addEventListener("click", function() {
        var projectId = 4; // Ganti dengan id proyek yang sesuai
        fetch('/project/view-modal/' + projectId)
            .then(response => response.text())
            .then(data => {
                document.body.insertAdjacentHTML('beforeend', data);
                var modal = document.getElementById("myModal");
                modal.style.display = "block";
            });
      });

      document.getElementById("closeModal").addEventListener("click", function() {
        var modal = document.getElementById("myModal");
        modal.style.display = "none";
      });

      document.getElementById("myModal").addEventListener("click", function(event) {
        if (event.target === this) {
          var modal = document.getElementById("myModal");
          modal.style.display = "none";
        }
      });
    </script>
    <script>
      function togglePopup() {
        var overlay = document.getElementById("overlay");
        overlay.style.display = overlay.style.display === "flex" ? "none" : "flex";
      }
      document.querySelector(".nav-icon .bx-user").addEventListener("click", togglePopup);

      function closePopup() {
        document.getElementById("overlay").style.display = "none";
      }
      document.getElementById("close").addEventListener("click", closePopup);

      document.getElementById("overlay").addEventListener("click", function (event) {
        if (event.target === this) {
          closePopup();
        }
      });
    </script>
    <script src="../script/main-item.js"></script>
  </body>
</html>
