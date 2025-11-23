<?php
// You can add login protection here later if needed
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Facebook Interface FULL</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --bg-color: #f0f2f5;
            --header-height: 56px;
            --blue: #1b74e4;
            --text-main: #050505;
            --text-secondary: #65676b;
            --hover-gray: #e4e6eb;
            --card-bg: #ffffff;
            --shadow: 0 1px 2px rgba(0, 0, 0, 0.2);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Helvetica, Arial, sans-serif; }
        body { background-color: var(--bg-color); overflow-x: hidden; }

        a { text-decoration: none; color: inherit; }

        .navbar {
            position: fixed; top: 0; width: 100%; height: var(--header-height);
            background-color: var(--card-bg);
            display: flex; justify-content: space-between;
            align-items: center; padding: 0 16px;
            box-shadow: 0 1px 2px rgba(0,0,0,0.1);
            z-index: 100;
        }

        .nav-left { display: flex; align-items: center; width: 300px; }
        .fb-logo { font-size: 40px; color: var(--blue); margin-right: 10px; cursor: pointer; }

        .search-box {
            background-color: #f0f2f5; border-radius: 50px; padding: 10px 16px;
            display: flex; align-items: center; color: var(--text-secondary); width: 240px;
        }

        .search-box input {
            border: none; background: transparent; outline: none;
            margin-left: 10px; font-size: 15px;
        }

        .nav-middle { display: flex; justify-content: center; flex: 1; }
        .nav-icon {
            width: 110px; height: 50px; display: flex;
            justify-content: center; align-items: center;
            font-size: 24px; color: var(--text-secondary);
            cursor: pointer; border-radius: 8px; margin: 0 2px;
        }
        .nav-icon:hover { background-color: #f2f2f2; }
        .nav-icon.active { color: var(--blue); border-bottom: 3px solid var(--blue); border-radius: 0; }

        .nav-right { display: flex; align-items: center; justify-content: flex-end; width: 300px; }
        .circle-icon {
            width: 40px; height: 40px; border-radius: 50%;
            background-color: #e4e6eb; display: flex;
            justify-content: center; align-items: center;
            margin-left: 8px; cursor: pointer; font-size: 18px;
        }

        #profileDropdown {
            display: none; position: absolute; top: 60px; right: 20px;
            background: #fff; width: 220px;
            border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.2);
            padding: 10px; z-index: 200;
        }

        .container { display: flex; padding-top: var(--header-height); justify-content: space-between; }

        .sidebar-left {
            width: 250px; padding: 10px 5px;
            height: calc(100vh - var(--header-height));
            overflow-y: auto; position: sticky; top: var(--header-height);
        }

        .sidebar-item {
            display: flex; align-items: center;
            padding: 12px 2px; border-radius: 8px;
            cursor: pointer; font-weight: 600;
            color: var(--text-main); font-size: 15px;
        }
        .sidebar-item:hover { background-color: var(--hover-gray); }

        .icon-placeholder {
            width: 36px; height: 36px; border-radius: 50%;
            margin-right: 12px; display: flex;
            justify-content: center; align-items: center;
            font-size: 20px;
        }

        .feed {
            flex: 1; max-width: 680px;
            padding: 20px 30px;
            display: flex; flex-direction: column; gap: 16px;
        }

        @media (max-width: 1100px) {
            .sidebar-left { display: none; }
            .container { justify-content: center; }
        }
        .bg{
            position: relative;
            top: 10.5cm;
            right: 12.7cm;
            width: 26cm;
            height: 19cm;

        }

    </style>
</head>

<body>

<header class="navbar">
    <div class="nav-left">
        <a href="dashboard.php"><i class="fab fa-facebook fb-logo"></i></a>

        <div class="search-box">
            <i class="fas fa-search"></i>
            <input type="text" placeholder="Search Facebook">
        </div>
    </div>

    <div class="nav-middle">
        <a href="dashboard.php" class="nav-icon active"><i class="fas fa-home"></i></a>
        <div class="nav-icon"><i class="fas fa-store"></i></div>
        <div class="nav-icon"><i class="fas fa-tv"></i></div>
        <div class="nav-icon"><i class="fas fa-users"></i></div>
        <div class="nav-icon"><i class="fas fa-gamepad"></i></div>
    </div>

    <div class="nav-right">
        <div class="circle-icon"><i class="fas fa-bars"></i></div>
        <div class="circle-icon"><i class="fab fa-facebook-messenger"></i></div>
        <div class="circle-icon"><i class="fas fa-bell"></i></div>

        <div class="circle-icon" id="profileMenuBtn">
            <img src="https://ui-avatars.com/api/?name=Leandre+Pro&background=random"
                 style="width:100%; height:100%; border-radius:1cm; cursor:pointer; position: absolute;" >

                 <img src="bg.png" class="bg">
        </div>
    </div>

    <div id="profileDropdown">
        <div style="display:flex; align-items:center; padding:10px; border-bottom:1px solid #ddd;">
            <img src="https://ui-avatars.com/api/?name=Leandre+IRASUBIZA&background=random"
                 style="width:45px; height:45px; border-radius:50%; margin-right:10px;">
            <div>
                <strong>Leandre Pro</strong><br>
                <a href="profile.php" style="color:#1877f2; font-size:13px;">See your profile</a>
            </div>
        </div>

        <div style="padding:10px; cursor:pointer;" onclick="window.location.href='signin.php'">
            <i class="fas fa-sign-out-alt" style="margin-right:8px;color:fff; background-color: green;"></i> Log Out
        </div>
    </div>
</header>


<aside class="sidebar-left">

    <a href="image.php" class="sidebar-item" style="text-decoration:none; color:inherit;">
        <img src="https://ui-avatars.com/api/?name=Leandre+Pro&background=000&color=fff"
             style="width:36px; height:36px; border-radius:50%; margin-right:12px;">
        Leandre Pro
    </a>

    <a href="dashboard.php" class="sidebar-item">
        <div class="icon-placeholder" style="color: blue;">
            <i class="fas fa-circle-notch"></i>
        </div>
        Meta AI
    </a>

    <a href="friends.php" class="sidebar-item">
        <div class="icon-placeholder" style="color:#1b74e4;">
            <i class="fas fa-user-friends"></i>
        </div>
        Friends
    </a>

    <a href="memories.php" class="sidebar-item">
        <div class="icon-placeholder" style="color:#1877f2;">
            <i class="fas fa-clock"></i>
        </div>
        Memories
    </a>

    <a href="saved.php" class="sidebar-item">
        <div class="icon-placeholder" style="color:#b13cff;">
            <i class="fas fa-bookmark"></i>
        </div>
        Saved
    </a>

    <a href="groups.php" class="sidebar-item">
        <div class="icon-placeholder" style="color:#1b74e4;">
            <i class="fas fa-users"></i>
        </div>
        Groups
    </a>

    <a href="reels.php" class="sidebar-item">
        <div class="icon-placeholder" style="color:#e95950;">
            <i class="fas fa-film"></i>
        </div>
        Reels
    </a>

    <a href="marketplace.php" class="sidebar-item">
        <div class="icon-placeholder" style="color:#1b74e4;">
            <i class="fas fa-store"></i>
        </div>
        Marketplace
    </a>

    <a href="feeds.php" class="sidebar-item">
        <div class="icon-placeholder" style="color:#1877f2;">
            <i class="fas fa-newspaper"></i>
        </div>
        Feeds
    </a>
    <a href="crud.php" class="sidebar-item">
        <div class="icon-placeholder" style="color:#1877f2;">
            <i class="fas fa-newspaper"></i>
        </div>
        CRUD
    </a>
     <a href="friend_request.php" class="sidebar-item">
        <div class="icon-placeholder" style="color:#1877f2;">
            <i class="fas fa-newspaper"></i>
        </div>
        Friends_request
    </a>

    <hr style="border:0; border-bottom:1px solid #ddd; margin:15px 0;">

    <div class="sidebar-item" onclick="window.location.href='signin.php'" style="cursor:pointer;">
        <div class="icon-placeholder" style="color:red;">
            <i class="fas fa-sign-out-alt"></i>
        </div>
        Log Out
    </div>



    </aside>

    <!-- MAIN FEED -->
    <section class="feed">
        <div style="background:white; padding:20px; border-radius:8px; box-shadow:var(--shadow);">

        </div>
    </section>

</div>


<script>
document.getElementById('profileMenuBtn').onclick = function() {
    let menu = document.getElementById('profileDropdown');
    menu.style.display = (menu.style.display === "block") ? "none" : "block";
};

document.addEventListener("click", function(event) {
    const menu = document.getElementById('profileDropdown');
    const btn = document.getElementById('profileMenuBtn');

    if (!btn.contains(event.target) && !menu.contains(event.target)) {
        menu.style.display = "none";
    }
});
</script>

</body>
</html>
