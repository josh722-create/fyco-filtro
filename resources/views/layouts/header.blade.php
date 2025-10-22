
 <link rel="stylesheet" href="{{ asset('css/header.css') }}">

 <header class="navbar">
    <div class="navbar-container">
      <!-- Logo -->
      <a href="http://fandcoilfield.com" class="logo">
        <img src="http://fandcoilfield.com/wp-content/uploads/2023/11/logotipo-post.png" alt="F&CO Logo">
      </a>

      <!-- Hamburger Icon -->
      <div class="menu-toggle" id="mobile-menu">
        <span class="bar"></span>
        <span class="bar"></span>
        <span class="bar"></span>
      </div>

      <!-- Navigation Links -->
      <ul class="nav-menu">
        <li><a href="http://fandcoilfield.com">HOME</a></li>
        <li><a href="https://fandcoilfield.com/us/" class="active">ABOUT US</a></li>
        <li><a href="https://fandcoilfield.com/services/">SERVICES</a></li>
        <li><a href="https://fandcoilfield.com/capital-sales/">CAPITAL SALES</a></li>
        <li><a href="https://fandcoilfield.com/customers/">CUSTOMERS</a></li>
        <li><a href="https://fandcoilfield.com/press/">PRESS</a></li>
        <li><a href="https://fandcoilfield.com/#contactanos">CONTACT</a></li>
      </ul>
    </div>
  </header>

  <script>
    // Toggle responsive menu
    const menu = document.getElementById('mobile-menu');
    const navMenu = document.querySelector('.nav-menu');
    menu.addEventListener('click', () => {
      menu.classList.toggle('active');
      navMenu.classList.toggle('active');
    });
  </script>

