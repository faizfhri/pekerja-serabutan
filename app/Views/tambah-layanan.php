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
        <a href="/seller-dashboard">
            <span class="close">&times;</span>

        </a>
        <h2>Tambahkan Jasa Anda</h2>

        <form id="addServiceForm" class="content-service" action="/seller-dashboard/addService" method="post" enctype="multipart/form-data">
          <div class="form-group">
              <label for="productName" class="service-name">
                  <h3>Judul</h3>
                  <p>Judul Anda adalah bagian paling penting untuk memasukkan kata kunci yang kemungkinan besar akan digunakan pembeli untuk mencari layanan seperti milik Anda.</p>
              </label>
              <textarea class="input-title" name="productName" id="productName" cols="30" rows="10" required placeholder="Saya akan membuat..."></textarea>
          </div>

          <div class="form-group">
              <label for="productCategory" class="service-category">
                  <h3>Kategori</h3>
                  <p>Pilih kategori yang paling sesuai untuk Jasa Anda.</p>
              </label>
              <select name="productCategory" id="productCategory">
                  <option value="1">Web Development</option>
                  <option value="2">Graphic Design</option>
                  <option value="3">Data Analyst</option>
                  <option value="4">Mobile Development</option>
              </select>
          </div>

          <div class="form-group">
              <label for="productPrice" class="service-category">
                  <h3>Harga</h3>
                  <p>Pilih budget minimum untuk jasa anda.</p>
              </label>
              <select name="productPrice" id="productPrice">
                  <option value="200000">Mulai dari Rp. 200.000</option>
                  <option value="500000">Mulai dari Rp. 500.000</option>
                  <option value="1000000">Mulai dari Rp. 1.000.000</option>
                  <option value="5000000">Mulai dari Rp. 5.000.000</option>
              </select>
          </div>

          <div class="form-group">
              <label for="productName" class="service-name">
                  <h3>Deskripsi</h3>
                  <p>Berikan deskripsi lebih mengenai layanan yang anda tawarkan</p>
              </label>
              <textarea class="input-title" name="productDesc" id="productDesc" cols="30" rows="10" required placeholder="..."></textarea>
          </div>

          <div class="form-group">
              <label for="productImage" class="service-name">
                  <h3>Upload Image</h3>
                  <p>Upload foto jasa kamu</p>
              </label>
              <input type="file" name="image" id="image" required>
          </div>

          <button type="submit">Submit</button>
      </form>
      </div>
    </div>
  
</body>
</html>