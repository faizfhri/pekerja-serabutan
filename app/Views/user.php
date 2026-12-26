<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="/css/register.css">
</head>
<body>
    <form action="register" method="post" id="form">
    <div class="container">
        <div class="left-side">
            <img src="/img/user/<?= $user['image'] ?>" alt="" class="profil-img">
            <div class="input-name">
                <p>Full Name</p>
                <input type="text" readonly name="username" value="<?= $user['username'] ?>">
            </div>
            <div class="input-phone">
                <p>Phone Number</p>
                <input type="text" readonly name="phone" value="<?= $user['phone'] ?>">
            </div>
            <div class="input-country">
                <p>Country</p>
                <input type="text" readonly name="country" value="<?= $user['country'] ?>">
            </div>
            <div class="input-birth-date">
                <p>Birth Day</p>
                <input type="date" readonly name="birth" value="<?= $user['birth'] ?>">
            </div>
        </div>
        <div class="right-side">
            <img src="/img/icon.png" alt="" class="icon-img">
            <h1>Your Account</h1>
            <div class="input-email" style="margin-bottom: 5px;">
                <p>Email</p>
                <input type="text" readonly name="email" value="<?= $user['email'] ?>">
            </div>
            <script src="/script/cpw.js"></script>
        </div>
    </div>
    </form>
</body>
</html>