<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400&display=swap" rel="stylesheet" />
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css"
      integrity="sha512-z3gLpd7yknf1YoNbCzqRKc4qyor8gaKU1qmn+CShxbuBusANI9QpRohGBreCFkKxLhei6S9CQXFEbbKuqLg0DA=="
      crossorigin="anonymous"
      referrerpolicy="no-referrer"
    />
    <link rel="stylesheet" href="https://unpkg.com/boxicons@latest/css/boxicons.min.css" />
    <link rel="stylesheet" href="../css/bg-style.css" />
    <link rel="stylesheet" href="../css/home-style.css" />
    <title>Document</title>
  </head>
  <body>
    <header>
      <a href="#" class="logo"><img src="../img/icon.png" alt="Logo" /></a>

      <ul class="navmenu">
        <li><a href="#">Home</a></li>
        <li>
          <a href="#" class="nav-category">Categories</a>
          <div class="category-info">
            <a href="../dashboard">
              <h3>Web Development</h3>
            </a>
            <p>Web Development adalah bidang yang berkaitan dengan pembuatan dan pemeliharaan situs web. Pekerjaan dalam kategori ini mencakup pengembangan situs web, pembuatan aplikasi web, desain antarmuka pengguna, dan lainnya.</p>

            <a href="../graphic-design">
              <h3>Graphic Design</h3>
            </a>
            <p>Graphic Design adalah disiplin yang berkaitan dengan menciptakan elemen-elemen visual untuk komunikasi visual. Pekerjaan dalam kategori ini mencakup desain logo, desain poster, desain grafis untuk situs web, dan lainnya.</p>

            <a href="../mobile-development">
              <h3>Mobile Development</h3>
            </a>
            <p>
              Mobile Development adalah bidang yang berkaitan dengan pembuatan aplikasi mobile untuk perangkat seperti smartphone dan tablet. Pekerjaan dalam kategori ini mencakup pengembangan aplikasi Android, iOS, desain antarmuka
              pengguna mobile, dan lainnya.
            </p>
            <a href="../data-analyst">
              <h3>Data Analyst</h3>
            </a>
            <p>Data Analyst adalah profesi yang berkaitan dengan menganalisis data untuk menghasilkan wawasan bisnis. Pekerjaan dalam kategori ini mencakup pengumpulan data, analisis statistik, pelaporan data, dan lainnya.</p>
          </div>
        </li>
        <li><a href="#">Article</a></li>
      </ul>

      <input type="text" class="search-box" />
      <div class="nav-icon">
        <a href="/chat">

          <i class="bx bx-chat">
          </i>
        </a>
        <i class="bx bx-task">
          <a href="#"></a>
        </i>
        <i class="bx bx-user">
          <a href="#"></a>
        </i>
      </div>
    </header>

    <!-- Modal Project -->
    <!-- Modal Project -->
    <div id="myModal" class="modal">
        <div class="modal-content">
            <span class="close" id="closeModal"></span>
            <h2>Projek Anda</h2>
            <?php if (!empty($projectData) && $projectData['status'] != "Completed") : ?>
                <p>
                    Title Projek  : <?= $projectData['productName'] ?><br>
                    Penjual Jasa  : <?= $projectData['namaToko'] ?><br>
                    Harga Projek  : Rp. <?= number_format($projectData['price'], 0, ',', '.') ?><br>
                    Status Projek : <?= $projectData['status'] ?>
                </p><br>
                <?php if($projectData['status'] == "Waiting For Approval") : ?>
                  <button id="accept"><a href="accept/<?= $projectData['ProjectID']; ?>">Accept</a></button>
                  <button id="refuse"><a href="refuse/<?= $projectData['ProjectID']; ?>">Refuse</a></button>
                <?php endif; ?>
            <?php else : ?>
                <p>Data proyek tidak ditemukan.</p>
            <?php endif; ?>
        </div>
    </div>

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
        <button class= "second-btn"><a href="edit-user">
         Ubah Profil
        </a></button>
        <button class= "second-btn"><a href="log-out">
         Keluar
        </a></button>
    </div>
    </div>
    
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
        <button class= "second-btn"><a href="log-out">
         Keluar
        </a></button>
    </div>
    </div>
    <section class="title-category" id="category-name">
      <div class="center-text">
        <h2>Web <span>Development</span></h2>
      </div>
      <div class="pagination">
        <button id="prevPageTop">Previous</button>
        <button id="nextPageTop">Next</button>
      </div>

      <?php
      ?>
      <div class="products">
      <?php foreach ($products as $product) : 
          $sellerID = $product['SellerID'];
          $sellerData = $sellerModel->find($sellerID);

          if ($sellerData) {
              $seller = $sellerData['namaToko'];
          } else {
              $seller = 'Unknown Seller';
          }  
      ?>
          
          <div class="row">
            <a href="product/<?= $product['SellerID'] ?>/<?= $product['ProductID']?>">
            <img src="../img/products/<?= $product['image'] ?>" alt="<?= $product['image'] ?>">
              <h3><?= $product['productName']; ?></h3>
                <div class="product-text">
                  <h5>PRO</h5>
                  </div>
                  <div class="price">
                    <h4>Rating : </h4>
                    <h4>By : <?=$seller?></h4>
                    <p>Start from IDR. <?= number_format($product['price'], 0, ',', '.'); ?></p>
                </div>
            </a>
          </div>
        <?php endforeach; ?>
      </div>


      </div>
      <div class="pagination">
        <button id="prevPageBottom">Previous</button>
        <button id="nextPageBottom">Next</button>
      </div>
    </section>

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
            <p><a href="#">Web Development</a></p>
            <p><a href="#">Graphic Design</a></p>
            <p><a href="#">Mobile Development</a></p>
            <p><a href="#">Data Analyst</a></p>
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
      // Add this script to your existing script or create a new one
      document.querySelector(".nav-icon .bx-task").addEventListener("click", function() {
        var projectId = 3; // Ganti dengan id proyek yang sesuai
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
