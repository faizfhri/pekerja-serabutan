<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="../css/bg-style.css" />
  <link rel="stylesheet" href="../css/seller-dashboard.css" />
  <link rel="stylesheet" href="../css/home-style.css" />
</head>
<body>
<div id="myModal" class="modal">
      <div class="modal-content">
        <a href="/dashboard">
            <span class="close">&times;</span>

        </a>
        <h2>Buka Toko Jasa</h2>

        <form id="addServiceForm" class="content-service" action="/catalog/openJasa" method="post" enctype="multipart/form-data">
          <div class="form-group">
              <label for="image" class="service-name">
                  <h3>Foto Profil Toko</h3>
              </label>
              <input type="file" name="image" id="image" required>
          </div>

          <div class="form-group">
              <label for="namaToko" class="service-category">
                  <h3>Nama Toko</h3>
              </label>
              <input type="text" name="namaToko" id="namaToko" required>
          </div>

          <button type="submit">Submit</button>
      </form>
      </div>
    </div>
  
</body>
</html>
