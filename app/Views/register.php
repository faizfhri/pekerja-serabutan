<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="/css/register.css">
</head>
<body>
    <form action="register" method="post" id="form" enctype="multipart/form-data">
    <div class="container">
        <div class="left-side">
            <img src="/img/unprofil.png" alt="" class="profil-img" id="imagePreview">
            <div class="input-profil">
                <p>Photo Profile</p>
                <input type="file" name="image" id="imageInput" accept="image/*" oninput="previewImage()">
            </div>
            <div class="input-name">
                <p>Full Name</p>
                <input type="text" name="username">
            </div>
            <div class="input-phone">
                <p>Phone Number</p>
                <input type="text" name="phone">
            </div>
            <div class="input-country">
                <p>Country</p>
                <input type="text" name="country">
            </div>
            <div class="input-birth-date">
                <p>Birth Day</p>
                <input type="date" name="birth">
            </div>
        </div>
        <div class="right-side">
            <img src="/img/icon.png" alt="" class="icon-img">
            <h1>Register Account</h1>
            <div class="input-email">
                <p>Email</p>
                <input type="text" name="email">
            </div>
            <div class="input-password">
                <p>Password</p>
                <input type="password" name="password" id="pw">
                <img src="/img/invisible.png" alt="" class="hidepw" id="hidepw"  class="hidepw" onclick="togglePassword()">
            </div>
            <div class="input-confirm-password">
                <p>Confirm Password</p>
                <input type="password" id="cpw">
            </div>
            <script src="/script/cpw.js"></script>
            <button type="submit">SIGN UP</button>
            <P>Already Have an Account?</P>
            <a href="/login">Login</a>
        </div>
    </div>
    </form>
    <script>
        function previewImage() {
            const input = document.getElementById('imageInput');
            const preview = document.getElementById('imagePreview');

            const file = input.files[0];

            if (file) {
                const reader = new FileReader();

                reader.onload = function (e) {
                    preview.src = e.target.result;
                };

                reader.readAsDataURL(file);
            } else {
                preview.src = "/img/unprofil.png"; // Gambar default jika tidak ada file yang dipilih
            }
        }
        function togglePassword() {
            var pwInput = document.getElementById('pw');
            var cpwInput = document.getElementById('cpw');
            var pwIcon = document.querySelector('.hidepw');

            if (pwInput.type === 'password') {
                pwInput.type = 'text';
                cpwInput.type = 'text';
                pwIcon.src = '/img/visible.png'; 
            } else {
                pwInput.type = 'password';
                cpwInput.type = 'password';
                pwIcon.src = '/img/invisible.png'; 
            }
        }
    </script>
</body>
</html>