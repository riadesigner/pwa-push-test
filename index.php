<?php

define("BASEPATH",__file__);
require_once('config.php');
require_once('common.php');

/**
 * --------------------------
 * 
 *           ROUTER
 * 
 * --------------------------
 */

$routes = [
    '/' => function () {
        require_once 'tpl/header.php';
        echo "<h2>Главная страница</h2>";  
        render_index_page();      
    },

    '/user-reg' => function () {        
        global $CFG;
        $pushConfig = require './config/push.php';
        $publicKey = $pushConfig['publicKey'];    
        require_once 'tpl/header.php'; 
        echo "<h2>Регистрация / Обновление пользователя</h2>";  
        
        ?>
                
        <script src="/js/push.js"></script>
        <script>
            console.log('user reg page...');
            registerPush("<?= $publicKey ?>");
        </script>                

      <?php

    },   
    
    '/send-push' => function () {
        global $CFG;
        require_once 'tpl/header.php';
        echo "<h2>Отправка уведомления</h2>";
        require_once './api/send-push.php';
        ?>
    ...
        <?php
        exit();
    },     

    '/order' => function () {
        global $CFG;
        require_once 'tpl/header.php';
        echo "<h2>Заказ со столика</h2>";
        ?>
    ...
        <?php
    }, 
    
    // POST
    '/api-save-subscription' => function () {                
        require_once './api/save-subscription.php';        
        exit; //
    },

];

// ---------------------- private -------------------------------

// Получаем URI
$requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$requestUri = rtrim($requestUri, '/');
if ($requestUri === '') {
    $requestUri = '/';
}

$matched = false;

foreach ($routes as $pattern => $handler) {
    // Если маршрут — это точное совпадение
    if ($pattern[0] !== '#') {
        if ($requestUri === $pattern) {
            $handler();
            $matched = true;
            break;
        }
    } else {
        // Если маршрут — это регулярное выражение
        if (preg_match($pattern, $requestUri, $matches)) {
            array_shift($matches); // Удаляем полное совпадение
            $handler(...$matches); // Передаём параметры в функцию
            $matched = true;
            break;
        }
    }
}

if (!$matched) {
    // http_response_code(404);
    echo "Страница не найдена";
}

// --------------------------- SERVICES ---------------------------------





/**
 *  -----------------
 *  RENDER INDEX PAGE
 *  -----------------
 */


function render_index_page(){
    ?>
    
    <pre>

        
        1. Главная
        2. Регистрация пользователя
        3. Push
        4. Страница с заказом

    </pre>

    <?php
}


require_once 'tpl/footer.php';


?>





