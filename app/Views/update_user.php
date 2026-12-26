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
        <h2>Ubah Data Profil</h2>

        <form id="addServiceForm" class="content-service" action="/edit-user/save" method="post" enctype="multipart/form-data">
          <div class="form-group">
              <label for="image" class="service-name">
                  <h3>Foto Profil</h3>
              </label>
              <input type="file" name="image" id="image">
          </div>

          <div class="form-group">
              <label for="username" class="service-category">
                  <h3>Username</h3>
              </label>
              <input type="text" name="username" id="username" value="<?= $user['username'] ?>" required>
          </div>

          <div class="form-group">
              <label for="email" class="service-category">
                  <h3>Email</h3>
              </label>
              <input type="email" name="email" id="email" value="<?= $user['email'] ?>" required>
          </div>

          <div class="form-group">
              <label for="phone" class="service-category">
                  <h3>Nomor Telefon</h3>
              </label>
              <input type="text" name="phone" id="phone" value="<?= $user['phone'] ?>" required>
          </div>

          <div class="form-group">
              <label for="country" class="service-category">
                  <h3>Country</h3>
              </label>
              <input type="text" name="country" id="country" value="<?= $user['country'] ?>" required>
          </div>

          <div class="form-group">
              <label for="birth" class="service-category">
                  <h3>Tanggal Lahir</h3>
              </label>
              <input type="date" name="birth" id="birth" value="<?= $user['birth'] ?>" required>
          </div>

          <button type="submit">Submit</button>
      </form>
      </div>
    </div>
  
</body>
</html>