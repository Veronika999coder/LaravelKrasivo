<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
	<title>KRASIVO-Контакты</title>
  <link rel="icon" tupe="image/x-icon" href="images/dom.png">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-KK94CHFLLe+nY2dmCWGMq91rCGa5gtU4mk92HdvYe+M/SXH301p5ILy+dN9+nJOZ" crossorigin="anonymous">
  <!-- <title>Document</title> документ супер -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Libre+Franklin:wght@300&display=swap" rel="stylesheet">
  <link href="/css/styles.css" rel="stylesheet">
</head>
<body><style>
    body {
      background-color: rgb(197, 238, 14);
      }
  </style>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ENjdO4Dr2bkBIFxQpeoTz1HIcje39Wm4jDKdf19U8gI4ddQ3GYNS7NTKfAdVQSZe" crossorigin="anonymous"></script>
  
    <nav class="navbar navbar-dark bg-success fixed-top">
      <div class="container">
        <a class="navbar-brand p-0" href="/">
          <!---->
          <img src="../images/D.KraSivo (2).png" alt="Logo" width="170">
        Декорирование и ремонт премиум качества</a><a class="link-dark" href="tel:+375257801320">+375257801320</a> 
        <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasDarkNavbar" aria-controls="offcanvasDarkNavbar" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="offcanvas offcanvas-end text-bg-success" tabindex="-1" id="offcanvasDarkNavbar" aria-labelledby="offcanvasDarkNavbarLabel">
          <div class="offcanvas-header">
            <h5 class="offcanvas-title" id="offcanvasDarkNavbarLabel">Студия дизайна KraSivo</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
          </div>
          <div class="offcanvas-body">
            <ul class="navbar-nav justify-content-end flex-grow-1 pe-3">
              <li class="nav-item">
                <a class="link-dark" href="/"target="_blank">ГЛАВНАЯ</a>
              </li>
              <li class="nav-item">
                <a class="link-dark" href="/portfolio"target="_blank">ПОРТФОЛИО</a>
              </li>
              <li class="nav-item">
                <a class="link-dark" href="/uslugi"target="_blank">УСЛУГИ</a>
              </li>  
              <li class="nav-item">
                <a class="link-dark" href="/about"target="_blank">О НАС</a>
              </li>
            </ul>
            <div class="alert" role="alert">
  <h1>Время работы: 8:00-20:00</h1>
</div>
<div class="alert" role="alert"><h5>Где нас найти - 
Адрес: г.Минск Логойский Тракт, 33-72</h5>
</div>
            <form class="d-flex mt-3" role="search">
              <input class="form-control me-2" type="search" placeholder="Оставить отзыв" aria-label="Search">
              <a button class="btn btn-warning" href="../review"target="_blank">Отзыв</a></button>
            </form>
          </div>
        </div>
      </div>
    </nav>
    <style>
    div {
     border: 1px solid rgb(59, 71, 5); /* Параметры рамки */
     padding: 5px; /* Поля вокруг текста */
     padding-top: 5px;
     margin-bottom: 5px; /* Отступ снизу */
     margin-top: 5px;
    }
    #left { text-align: left; }
    #right { text-align: right; }
    #center { text-align: center; }
    .content {
     width: 50%; /* Ширина слоя */
    }

     /* social links */
     .social-icons {
      display: flex;
      justify-content: center;
      list-style: none;
      margin-top: 0.25rem;
      margin-bottom: 1rem;
      padding-left: 0;
    }

    .social-icons li {
      margin-left: 0.25rem;
      margin-right: 0.25rem;
    }

    .social-icons a {
      position: relative;
      background-color: #eee;
      display: block;
      -webkit-user-select: none;
      -moz-user-select: none;
      -ms-user-select: none;
      user-select: none;
      transition: background-color .3s ease-in-out;
      width: 2.5rem;
      height: 2.5rem;
      border-radius: .25rem;
    }

    .social-icons a:hover {
      background-color: #e0e0e0;
    }

    .social-icons a::before {
      content: "";
      position: absolute;
      width: 1.2rem;
      height: 1.2rem;
      left: .65rem;
      top: .65rem;
      background: transparent no-repeat center center;
      background-size: 100% 100%;
    }

    .social-icon-fb {
      background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 320 512'%3E%3Cpath fill='%234267B2' d='M279.14 288l14.22-92.66h-88.91v-60.13c0-25.35 12.42-50.06 52.24-50.06h40.42V6.26S260.43 0 225.36 0c-73.22 0-121.08 44.38-121.08 124.72v70.62H22.89V288h81.39v224h100.17V288z'/%3E%3C/svg%3E");
    }

    .social-icons .social-icon-vk::before {
      background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 576 512'%3E%3Cpath fill='%232787f5' d='M545 117.7c3.7-12.5 0-21.7-17.8-21.7h-58.9c-15 0-21.9 7.9-25.6 16.7 0 0-30 73.1-72.4 120.5-13.7 13.7-20 18.1-27.5 18.1-3.7 0-9.4-4.4-9.4-16.9V117.7c0-15-4.2-21.7-16.6-21.7h-92.6c-9.4 0-15 7-15 13.5 0 14.2 21.2 17.5 23.4 57.5v86.8c0 19-3.4 22.5-10.9 22.5-20 0-68.6-73.4-97.4-157.4-5.8-16.3-11.5-22.9-26.6-22.9H38.8c-16.8 0-20.2 7.9-20.2 16.7 0 15.6 20 93.1 93.1 195.5C160.4 378.1 229 416 291.4 416c37.5 0 42.1-8.4 42.1-22.9 0-66.8-3.4-73.1 15.4-73.1 8.7 0 23.7 4.4 58.7 38.1 40 40 46.6 57.9 69 57.9h58.9c16.8 0 25.3-8.4 20.4-25-11.2-34.9-86.9-106.7-90.3-111.5-8.7-11.2-6.2-16.2 0-26.2.1-.1 72-101.3 79.4-135.6z'/%3E%3C/svg%3E");
    }

    .social-icons .social-icon-telegram::before {
      background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 448 512'%3E%3Cpath fill='%2327a7e7' d='M446.7 98.6l-67.6 318.8c-5.1 22.5-18.4 28.1-37.3 17.5l-103-75.9-49.7 47.8c-5.5 5.5-10.1 10.1-20.7 10.1l7.4-104.9 190.9-172.5c8.3-7.4-1.8-11.5-12.9-4.1L117.8 284 16.2 252.2c-22.1-6.9-22.5-22.1 4.6-32.7L418.2 66.4c18.4-6.9 34.5 4.1 28.5 32.2z'/%3E%3C/svg%3E");
    }

  </style> 

<div class="">
  <div id="container text-center"><div class="content">Выравнивание по центру</div></div><br>
  <!-- <div id="center"><div class="content">Студия дизайна KRASIVO</div></div> -->
  <!-- <div id="container text-center"><div class="content">Мы создаём и воплощаем стильные и
    функциональные  проектыв сфере дизайна интерьера,
    которые соответствуют всем поставленным задачам 
    - модные и современные,классические и "вне времени".
    Всегда совершенствуем своих дизайнеров 
    и находим самые лучшие решения
    для наших заказчиков.</div></div> -->
    <div class="container text-center">
    <div class="name111" style="position: relative;"><h1>Студия дизайна KraSivo</h1>     
        <h1>Контакты</h1></div>
        <div style="text-align:center;"> Присоединяйтесь к (Соц сети):
       <ul class="social-icons">
       <li><a class="social-icon-fb" href="https://www.facebook.com/irka.dobronravova.7" title="Facebook" target="_blank" rel="noopener"></a></li>
       <li><a class="social-icon-vk" href="https://vk.com/id132404233" title="В Контакте" target="_blank" rel="noopener"></a></li>
       <li><a class="social-icon-telegram" href="https://t.me/+375257701320" title="Telegram" target="_blank" rel="noopener"></a></li>
       </ul>
       <p>Где нас найти</p>
       <p>Адрес: Минск ул. Логойский Тракт, 33-72</p>
       <div style="position:relative;overflow:hidden;"><a href="https://yandex.by/maps/157/minsk/?utm_medium=mapframe&utm_source=maps" style="color:#eee;font-size:12px;position:absolute;top:0px;">Минск</a><a href="https://yandex.by/maps/157/minsk/house/Zk4YcAZnTkMHQFtpfXV0dXprYQ==/?ll=27.617760%2C53.954685&utm_medium=mapframe&utm_source=maps&z=16" style="color:#eee;font-size:12px;position:absolute;top:14px;">Логойский тракт, 33 на карте Минска — Яндекс Карты</a><iframe src="https://yandex.by/map-widget/v1/?ll=27.617760%2C53.954685&mode=whatshere&whatshere%5Bpoint%5D=27.617760%2C53.954685&whatshere%5Bzoom%5D=17&z=16" width="560" height="400" frameborder="1" allowfullscreen="true" style="position:relative;"></iframe></div>
      <div class="container text-center">
      <p>Будем рады видеть вас у нас в мастерской!</p></div>
   </div>
</body>
<div class="container text-center">
<footer>
  <p>© VJ</p>
</footer></div>
</html>