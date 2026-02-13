<!DOCTYPE html>
<html>
<head>
    <title>SeaPearl Admin</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            margin: 0;
            background-color: #f4f6f9;
        }

        /* Layout wrapper */
        .wrapper {
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */
.sidebar {
    width: 250px;
    background: #f2f2f2;
    border-right: 1px solid #e0e0e0;
    transition: all 0.3s ease;
}

.sidebar.collapsed {
    width: 90px;
}

/* Sidebar menu */
.sidebar .nav {
    padding-top: 20px;
}

.sidebar .nav-link {
    display: flex;
    align-items: center;
    padding: 12px 20px;
    color: #333;
    font-weight: 500;
    transition: all 0.3s ease;
}

.sidebar .nav-link i {
    font-size: 18px;
    min-width: 30px;
    text-align: center;
}

.sidebar .nav-link:hover {
    background: rgba(0,123,255,0.08);
}

.sidebar .nav-link.active {
    background: rgba(0,123,255,0.1);
    color: #0d6efd;
    border-left: 3px solid #0d6efd;
}

/* Hide text when collapsed */
.sidebar.collapsed .nav-link span {
    display: none;
}


.icon-box {
    width: 45px;
    height: 45px;
    border-radius: 10px;
    display: flex;
    justify-content: center;
    align-items: center;
    color: white;
    font-size: 20px;
}

/* Custom purple (Bootstrap doesn't have it) */
.bg-purple {
    background: #8e44ad;
}

/* Active background */
.sidebar-item.active {
    background: rgba(0,123,255,0.08);
    border-left: 3px solid #0d6efd;
}


        /* Main Content */
        .content {
            flex: 1;
            transition: all 0.3s ease;
        }

        /* Dashboard Card */
        .dashboard-card {
            border-radius: 12px;
            padding: 22px;
            color: white;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        }

        .card-title-small {
            font-size: 14px;
            opacity: 0.8;
        }

        .card-value {
            font-size: 24px;
            font-weight: bold;
        }
        /* HEADER */
    .top-header {
        height: 70px;
        background: linear-gradient(to right, #1f1f1f, #2b2b2b);
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0 30px;
        color: white;
    }

    /* LEFT SECTION */
    .header-left {
        display: flex;
        align-items: center;
        gap: 20px;
    }

    .logo {
        font-family: serif;
        font-weight: 500;
        margin: 0;
    }

    .header-divider {
        width: 1px;
        height: 40px;
        background: rgba(255,255,255,0.2);
    }

    .menu-icon {
        font-size: 22px;
        cursor: pointer;
    }

    /* RIGHT SECTION */
    .header-right {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .welcome-text small {
        display: block;
        font-size: 12px;
        opacity: 0.8;
    }

    .admin-name {
        font-weight: 500;
    }

    .profile-circle {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        background: #cccccc;
    }
    /* HAMBURGER BUTTON */
    .yoo-sidebarheader-toggle {
        width: 30px;
        cursor: pointer;
        display: flex;
        flex-direction: column;
        gap: 5px;
    }

    .yoo-sidebarheader-toggle div {
        height: 3px;
        background-color: white;
        border-radius: 2px;
        transition: all 0.3s ease;
    }

    /* Animation when active */
    .yoo-sidebarheader-toggle.active .yoo-button-bar1 {
        transform: rotate(45deg) translate(5px, 5px);
    }

    .yoo-sidebarheader-toggle.active .yoo-button-bar2 {
        opacity: 0;
    }

    .yoo-sidebarheader-toggle.active .yoo-button-bar3 {
        transform: rotate(-45deg) translate(6px, -6px);
    }
    .sidebar {
    width: 250px;
    transition: all 0.3s ease;
    }
    .sidebar.collapsed {
        width: 90px;
    }

    .sidebar.collapsed .nav-link span {
        display: none;
    }


    </style>
</head>
<body>

<!-- TOP HEADER -->
<header class="top-header">

    <!-- LEFT SIDE -->
    <div class="header-left">
        <h4 class="logo">SeaPearl</h4>

        <div class="header-divider"></div>

        <div class="yoo-sidebarheader-toggle" id="sidebarToggle">
            <div class="yoo-button-bar1"></div>
            <div class="yoo-button-bar2"></div>
            <div class="yoo-button-bar3"></div>
        </div>

    </div>

    <!-- RIGHT SIDE -->
    <div class="header-right">
        <div class="welcome-text">
            <small>Welcome</small>
            <div class="admin-name">Seapearl Admin</div>
        </div>

        <div class="profile-circle"></div>
    </div>

</header>


<div class="wrapper">

    <div class="sidebar">

    <ul class="nav flex-column">

        <li class="nav-item">
            <a class="nav-link active" href="{{ route('dashboard') }}">
                <i class="bi bi-speedometer2"></i>
                <span>Dashboard</span>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="#">
                <i class="bi bi-house"></i>
                <span>Rooms</span>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="#">
                <i class="bi bi-calendar-check"></i>
                <span>Bookings</span>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="#">
                <i class="bi bi-file-text"></i>
                <span>Blogs</span>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="#">
                <i class="bi bi-people"></i>
                <span>Users</span>
            </a>
        </li>

    </ul>

</div>



    <!-- MAIN CONTENT -->
    <div class="content">

        <!-- Proper container for alignment -->
        <div class="container py-4">
            @yield('content')
        </div>

    </div>

</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

@yield('scripts')

<script>
document.getElementById("sidebarToggle").addEventListener("click", function () {
    document.querySelector(".sidebar").classList.toggle("collapsed");
});
</script>


</body>
</html>
