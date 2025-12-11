<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: auth.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title></title>

    <link rel="stylesheet" href="styles/Base/root.css">
    <link rel="stylesheet" href="styles/Base/fonts.css">

    <link rel="stylesheet" href="styles/Base/body.css">
    <link rel="stylesheet" href="styles/Base/res-body.css">

    <link rel="stylesheet" href="styles/NavMenu/menu.css">
    <link rel="stylesheet" href="styles/NavMenu/res-menu.css">

    <link rel="stylesheet" href="styles/Main/sidebar.css">
    <link rel="stylesheet" href="styles/Main/res-sidebar.css">

    <link rel="stylesheet" href="styles/Main/task.css">
    <link rel="stylesheet" href="styles/Main/task-res.css">

    <script src="main.js"></script>

</head>
<body>

    <div class="container">
        <!--===========================-->
            <div class="main">
                <!--======-->
                <div class="main-header">
                    <nav class="main-nav">
                        <div class="wrapper">
                            
                            <div class="logo"><a href="#">Daily Task Tracker</a></div>
                            <input type="radio" name="slider" id="menu-btn">
                            <input type="radio" name="slider" id="close-btn">
                            
        
                            <ul class="nav-links">
                    
                                <label for="close-btn" class="btn close-btn"><i class="fas fa-times"></i></label>
                                <li><a href="#" id="nav-li-1"><img src="pictures/icon/home.png" alt="" id="nav-icon-home">پیشخوان</a></li>
                                <li><a href="#" id="nav-li-2"><img src="pictures/icon/about.png" alt="" id="nav-icon-about">لیست</a></li>
                                <li><a href="#" id="nav-li-3"><img src="pictures/icon/resume.png" alt="" id="nav-icon-resume">شبکه</a></li>
                                <li><a href="#" id="nav-li-4"><img src="pictures/icon/project.png" alt="" id="nav-icon-project">تنظیمات</a></li>
                    
                                <li><img src="" alt=""><a href="#" id="nav-li-5">درباره ما</a></li>
                                <li><img src="" alt=""><a href="#" id="nav-li-6">بازخورد</a></li>
                                <li><img src="" alt=""><a href="#" id="nav-li-7">قوانین</a></li>

                            </ul>
                            <label for="menu-btn" class="btn menu-btn"><i class="fas fa-bars"></i></label>
                    </div>
                    </nav>

                    <div class="nav-account">
                        <img src="pictures/menu/user-profile.png" alt="">
                        
                        <?php
                        $username = $_SESSION['username'] ?? 'Guest';
                        ?>
                        <h6>خوش آمدید <?php echo htmlspecialchars($username); ?></h6>


                        <!-- logout function -->
                        <?php if (!isset($_SESSION["user_id"])): ?>

                        <h2>Login</h2>
                        <input id="loginUser" placeholder="Username">
                        <input id="loginPass" placeholder="Password" type="password">
                        <button onclick="login()">Login</button>

                        <h2>Register</h2>
                        <input id="regUser" placeholder="Username">
                        <input id="regPass" placeholder="Password" type="password">
                        <button onclick="register()">Register</button>

                        <?php else: ?>
                        <button id="logoutBTN" onclick="logout()">خروج از حساب</button>
                        <?php endif; ?>

                    </div>

                </div>


                <!--===============================================================================================-->
                <div class="main-canvas">
                    <div class="taskSubject">
                        <h2>ایجاد وظیفه جدید</h2>
                        <b>در باکس های زیر با وارد کردن اطلاعات وظیفه های جدید را ایجاد کنید.</b> 
                    </div>

                    <input type="text" id="taskTitle" placeholder="موضوع وظیفه ( تسک )">
                    <textarea id="taskDescription" placeholder="توضیحات"></textarea>
                    <button onclick="createTask()" id="saveBtn">ذخیره و انتشار</button>

                    <div id="taskList"></div>
                    
                </div>
                <!--===============================================================================================-->
            </div>
        <!--===========================-->
            <div class="sidebar">

                <div class="sidebar-profile">
                    <img src="pictures/sidebar/user-profile.png" alt="Profile Picture">
                    <div id="sidebar-profile-res">
                        <h2>Daily Task Tracker</h2>
                        <h4>Efficiently organize and monitor all your daily tasks</h4>
                    </div>
                </div>

                <div class="sidebar-btn">

                    <a href="">
                        <?xml version="1.0" encoding="utf-8"?>
                        <svg width="800px" height="800px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M13 21H6C4.11438 21 3.17157 21 2.58579 20.4142C2 19.8284 2 18.8856 2 17C2 15.1144 2 14.1716 2.58579 13.5858C3.17157 13 4.11438 13 6 13H18C19.8856 13 20.8284 13 21.4142 13.5858C22 14.1716 22 15.1144 22 17C22 18.8856 22 19.8284 21.4142 20.4142C20.8284 21 19.8856 21 18 21H17" stroke-width="1.5" stroke-linecap="round"/>
                        <path d="M11 2H18C19.8856 2 20.8284 2 21.4142 2.58579C22 3.17157 22 4.11438 22 6C22 7.88562 22 8.82843 21.4142 9.41421C20.8284 10 19.8856 10 18 10H6C4.11438 10 3.17157 10 2.58579 9.41421C2 8.82843 2 7.88562 2 6C2 4.11438 2 3.17157 2.58579 2.58579C3.17157 2 4.11438 2 6 2H7" stroke-width="1.5" stroke-linecap="round"/>
                        <path d="M11 6H18" stroke-width="1.5" stroke-linecap="round"/>
                        <path d="M6 6H8" stroke-width="1.5" stroke-linecap="round"/>
                        <path d="M11 17H18" stroke-width="1.5" stroke-linecap="round"/>
                        <path d="M6 17H8" stroke-width="1.5" stroke-linecap="round"/>
                    </svg><span>پیشخوان</span></a>

                    <a href="">
                        <?xml version="1.0" encoding="utf-8"?>
                        <svg width="800px" height="800px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M2 12.0002C2 7.28611 2 4.92909 3.46447 3.46462C4.70529 2.2238 6.58687 2.03431 10 2.00537M22 12.0002C22 7.28611 22 4.92909 20.5355 3.46462C19.2947 2.2238 17.4131 2.03431 14 2.00537" stroke-width="1.5" stroke-linecap="round"/>
                        <path d="M10 22C7.19974 22 5.79961 22 4.73005 21.455C3.78924 20.9757 3.02433 20.2108 2.54497 19.27C2 18.2004 2 16.8003 2 14C2 11.1997 2 9.79961 2.54497 8.73005C3.02433 7.78924 3.78924 7.02433 4.73005 6.54497C5.79961 6 7.19974 6 10 6H14C16.8003 6 18.2004 6 19.27 6.54497C20.2108 7.02433 20.9757 7.78924 21.455 8.73005C22 9.79961 22 11.1997 22 14C22 16.8003 22 18.2004 21.455 19.27C20.9757 20.2108 20.2108 20.9757 19.27 21.455C18.2004 22 16.8003 22 14 22" stroke-width="1.5" stroke-linecap="round"/>
                        <path d="M12 11L12 17M12 17L14.5 14.5M12 17L9.5 14.5" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg><span>تسک های دریافتی</span></a>

                    <a href="">
                        <?xml version="1.0" encoding="utf-8"?>
                        <svg width="800px" height="800px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M16.2116 8.84823C16.5061 8.55696 16.5087 8.0821 16.2174 7.78758C15.9262 7.49307 15.4513 7.49044 15.1568 7.78171L16.2116 8.84823ZM10.6626 14.336L16.2116 8.84823L15.1568 7.78171L9.60787 13.2695L10.6626 14.336Z" fill="none" stroke="none"/>
                        <path d="M18.6357 15.6701C17.4255 19.3008 16.8204 21.1161 15.933 21.6319C15.0889 22.1227 14.0463 22.1227 13.2022 21.6319C12.3148 21.1161 11.7097 19.3008 10.4995 15.6701C10.3052 15.0872 10.208 14.7957 10.0449 14.5521C9.88687 14.316 9.68404 14.1131 9.44793 13.9551C9.2043 13.792 8.91282 13.6948 8.32987 13.5005C4.69923 12.2903 2.88392 11.6852 2.36806 10.7978C1.87731 9.95369 1.87731 8.91112 2.36806 8.06698C2.88392 7.17964 4.69923 6.57453 8.32987 5.36432M20.0257 11.5L20.3521 10.5208C21.8516 6.02242 22.6013 3.77322 21.414 2.58595C20.2268 1.39869 17.9776 2.14842 13.4792 3.64788L12.4228 4" stroke-width="1.5" stroke-linecap="round"/>
                    </svg><span>تسک های ارسالی</span></a>

                    <a href="">
                        <?xml version="1.0" encoding="utf-8"?>
                        <svg width="800px" height="800px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="12" cy="12" r="3" stroke-width="1.5"/>
                        <path d="M3.66122 10.6392C4.13377 10.9361 4.43782 11.4419 4.43782 11.9999C4.43781 12.558 4.13376 13.0638 3.66122 13.3607C3.33966 13.5627 3.13248 13.7242 2.98508 13.9163C2.66217 14.3372 2.51966 14.869 2.5889 15.3949C2.64082 15.7893 2.87379 16.1928 3.33973 16.9999C3.80568 17.8069 4.03865 18.2104 4.35426 18.4526C4.77508 18.7755 5.30694 18.918 5.83284 18.8488C6.07287 18.8172 6.31628 18.7185 6.65196 18.5411C7.14544 18.2803 7.73558 18.2699 8.21895 18.549C8.70227 18.8281 8.98827 19.3443 9.00912 19.902C9.02332 20.2815 9.05958 20.5417 9.15224 20.7654C9.35523 21.2554 9.74458 21.6448 10.2346 21.8478C10.6022 22 11.0681 22 12 22C12.9319 22 13.3978 22 13.7654 21.8478C14.2554 21.6448 14.6448 21.2554 14.8478 20.7654C14.9404 20.5417 14.9767 20.2815 14.9909 19.9021C15.0117 19.3443 15.2977 18.8281 15.7811 18.549C16.2644 18.27 16.8545 18.2804 17.3479 18.5412C17.6837 18.7186 17.9271 18.8173 18.1671 18.8489C18.693 18.9182 19.2249 18.7756 19.6457 18.4527C19.9613 18.2106 20.1943 17.807 20.6603 17C20.8677 16.6407 21.029 16.3614 21.1486 16.1272M20.3387 13.3608C19.8662 13.0639 19.5622 12.5581 19.5621 12.0001C19.5621 11.442 19.8662 10.9361 20.3387 10.6392C20.6603 10.4372 20.8674 10.2757 21.0148 10.0836C21.3377 9.66278 21.4802 9.13092 21.411 8.60502C21.3591 8.2106 21.1261 7.80708 20.6601 7.00005C20.1942 6.19301 19.9612 5.7895 19.6456 5.54732C19.2248 5.22441 18.6929 5.0819 18.167 5.15113C17.927 5.18274 17.6836 5.2814 17.3479 5.45883C16.8544 5.71964 16.2643 5.73004 15.781 5.45096C15.2977 5.1719 15.0117 4.6557 14.9909 4.09803C14.9767 3.71852 14.9404 3.45835 14.8478 3.23463C14.6448 2.74458 14.2554 2.35523 13.7654 2.15224C13.3978 2 12.9319 2 12 2C11.0681 2 10.6022 2 10.2346 2.15224C9.74458 2.35523 9.35523 2.74458 9.15224 3.23463C9.05958 3.45833 9.02332 3.71848 9.00912 4.09794C8.98826 4.65566 8.70225 5.17191 8.21891 5.45096C7.73557 5.73002 7.14548 5.71959 6.65205 5.4588C6.31633 5.28136 6.0729 5.18269 5.83285 5.15108C5.30695 5.08185 4.77509 5.22436 4.35427 5.54727C4.03866 5.78945 3.80569 6.19297 3.33974 7C3.13231 7.35929 2.97105 7.63859 2.85138 7.87273" stroke-width="1.5" stroke-linecap="round"/>
                    </svg><span>تنظیمات</span></a>

                </div>

                <div class="sidebar-qr"><img src="pictures/sidebar/qr.png" alt=""></div>

                <div class="sidebar-link">
                    <div>
                        <b>Copyright by <span><a href="https://github.com/XenwebDeveloper" title="Enter to Xenweb Company Website { RezaGhadimi }">Xenweb</a></span> ©</b>
                    </div>
                    <div>
                        <a href="https://t.me/xenweb"><button id="sidebar-btn-1">Telegram</button></a>
                        <a href="https://github.com/XenwebDeveloper"><button id="sidebar-btn-2">Github</button></a>
                    </div>
                </div>

            </div>
        <!--===========================-->
    </div>

<script>
    // nav menu button a glow in nav bg
    const links = document.querySelectorAll('a');

    links.forEach(link => {
    link.addEventListener('mouseenter', e => {
        const rect = e.target.getBoundingClientRect();
        const x = rect.width / 2;
        const y = rect.height / 2;
        e.target.style.setProperty('--glow-x', `${x}px`);
        e.target.style.setProperty('--glow-y', `${y}px`);
        e.target.classList.add('active-glow');
    });

    link.addEventListener('mouseleave', e => {
        e.target.classList.remove('active-glow');
    });
    });

</script>

</body>
</html>