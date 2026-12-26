<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat Page</title>
    <link rel="stylesheet" href="/css/chat.css">
</head>
<body>
    <div class="container">

        <div class="panel-container">
            <?php foreach($chat as $panel) : ?>
                <?php 
                $chatid = $panel->chatid;
                $posS = strpos($chatid, 'S');
                $posR = strpos($chatid, 'R');
                $sender = substr($chatid, $posS + 1, $posR - $posS - 1);
                ?>
                <a href="/chat/<?= $sender ?>">
                    <div class="chat">
                        <img src="/img/user/<?= $panel->image?>" class="profil" alt="">
                        <div class="content">
                            <div class="username"><?= $panel->username ?></div>
                            <div class="new-msg"><?= $panel->message ?></div>
        
                        </div>
                    </div>

                </a>
            <?php endforeach; ?>
        </div>
        <div class="chat-container">
        <?php if (isset($receivername['username'])) : ?>
            <div class="navbar">
                <a href="/user/<?= $receivername['userid'] ?>">
            
                <img src="/img/user/<?= $receivername['image']?>" style="display: inline;" class="profil" alt="">
            </a>
                <div class="username-receiver" style="display: inline;"><?=$receivername['username']?></div>
            </div>
            <?php endif ?>
            <div class="messages">
                <?php if (isset($massege)) : ?>
                <?php foreach($massege as $row) : ?>
                    <?php if (substr($row->chatid, 1, strpos($row->chatid, 'R') - 1)==session()->get('userID')) : ?>
                <div class="message sender">
                    <p class="username"><?= $row->username ?></p>
                    <div class="bubble">
                        <?= $row->message ?>
                    </div>
                </div>
                <?php else : ?>
                <div class="message receiver">
                    <p class="username"><?= $row->username ?></p>
                    <div class="bubble">
                        <?= $row->message ?>
                    </div>
                </div>
                <?php endif; ?>
                <?php endforeach; ?>
            </div>
            <div class="message-input">
                <form action="/send/<?= $receiver?>" method="post">
                    <input type="text" placeholder="Type your message..." name="message">
                    <button type="submit">Send</button>

                </form>
            </div>
            <?php else : ?>
                <div class="kosong">Pilih Ruang Chat</div>
            <?php endif ?>
        </div>
    </div>
    <script>
        window.onload = function() {
            let messages = document.querySelector('.messages');
            messages.scrollTop = messages.scrollHeight;
        };
    </script>
</body>
</html>