<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="/css/login.css">
</head>
<body>
    <div class="container">
        <div class="left-side">
            <div class="overlay"></div>
            <p class="left-text">Get Your Jobs NOW!</p>
        </div>
        <div class="right-side">
            <img src="/img/icon.png" alt="" class="icon-img">
            <h1>LOGIN</h1>
            <?php if(session()->get('msg')) : ?>
                <p style="color: red; font-size: small;"><?= session()->get('msg') ?></p>
            <?php endif; ?>
            <form action="login" method="post" id="form">
                <div class="input-email">
                    <p>Email</p>
                    <input type="text" name="email">
                </div>
                <div class="input-password">
                    <p>Password</p>
                    <input type="password" name="password" id="pw">
                    <img src="/img/invisible.png" alt="" class="hidepw" class="hidepw" onclick="togglePassword()">
                </div>
                <div class="input-confirm-password">
                    <p>Confirm Password</p>
                    <input type="password" id="cpw">
                </div>
                <script src="/script/cpw.js"></script>
                <button type="submit">LOGIN</button>
            </form>
            <P>Don't Have an Account?</P>
            <a href="register">Register</a>
        </div>
    </div>
    <script>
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