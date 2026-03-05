
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>web & pwa push test</title>
    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#2c3e50">    
    <style>
        body{
            font:.8rem arial;
            background:#222222;
            color:#aaaaaa;
        }
        a{color:#aaaaaa;}
        small{
            color:gray;
        }
        small i{
            color:red;
        }
        .top-menu {list-style: none;}
        .top-menu li{display: inline-block;margin:0 0 0 2%;}        
        
        .site-content{
            background:#444444;
            max-width:1000px;
            margin:0 auto;
            padding:20px;
            box-shadow:0 0 20px rgba(0,0,0,.3);
            border-radius:20px;
        }
    </style>
</head>
<body>

    <ul class="top-menu">
        <li><a href="/">1. Главная</a></li>
        <li><a href="/user-reg">2.  Регистрация</a></li>
        <li><a href="/send-push">3.  Send push</a></li>
        <li><a href="/order">4. Заказы</a></li>
    </ul>

    <div class="site-content">
