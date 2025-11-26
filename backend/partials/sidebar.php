<?php
// Ambil nama folder dari file yang sedang dibuka
$current_dir = basename(dirname($_SERVER['PHP_SELF']));
?>

<body class="bg-theme bg-theme1">

    <div id="wrapper">

        <div id="sidebar-wrapper">
            <!-- Logo Segilima -->
            <div class="brand-logo mb-5 mt-2" style="border-bottom: 0px;">
                <a href="l">
                    <img src="../../templates_admin/assets/images/logosmk.png"
                        class="logo-pentagon"
                        alt="logo icon">
                </a>
            </div>

            <nav class="sidebar-nav">
                <ul class="sidebar-menu">

                    <style>
                        /* Styling Logo Segilima */
                        .logo-pentagon {
                            width: 100px;
                            height: 100px;
                            object-fit: cover;
                            clip-path: polygon(50% 0%, 100% 38%, 82% 100%, 18% 100%, 0% 38%);
                            border: 3px solid white;
                            /* opsional: bingkai */
                            background: #fff;
                            /* biar lebih rapi */
                            display: block;
                            margin: 0 auto;
                            /* biar center */
                        }

                        /* Styling menu */
                        .sidebar-menu li a {
                            color: white;
                            display: block;
                            padding: 10px 15px;
                        }

                        .sidebar-menu li.active a {
                            background: rgba(15, 15, 15, 1);
                            border-radius: 0.375rem;
                        }

                        .sidebar-menu li a i {
                            vertical-align: middle;
                            margin-right: 5px;
                        }

                        /* Scrollbar tipis */
                        #sidebar-wrapper {
                            overflow-y: auto;
                            max-height: 100vh;
                        }

                        #sidebar-wrapper::-webkit-scrollbar {
                            width: 5px;
                        }

                        #sidebar-wrapper::-webkit-scrollbar-thumb {
                            background-color: rgba(255, 255, 255, 0.3);
                            border-radius: 3px;
                        }

                        #sidebar-wrapper::-webkit-scrollbar-thumb:hover {
                            background-color: rgba(255, 255, 255, 0.5);
                        }
                    </style>

                    <li class="<?= ($current_dir == 'dashboard') ? 'active' : '' ?>">
                        <a href="../dashboard/index.php">
                            <i class="zmdi zmdi-view-dashboard"></i> <span>Dashboard</span>
                        </a>
                    </li>

                    <li class="<?= ($current_dir == 'about') ? 'active' : '' ?>">
                        <a href="../about/index.php">
                            <i class="zmdi zmdi-info-outline"></i> <span>About</span>
                        </a>
                    </li>

                    <li class="<?= ($current_dir == 'achievement') ? 'active' : '' ?>">
                        <a href="../achievement/index.php">
                            <i class="zmdi zmdi-star"></i> <span>Achievement</span>
                        </a>
                    </li>

                    <li class="<?= ($current_dir == 'announcement') ? 'active' : '' ?>">
                        <a href="../announcement/index.php">
                            <i class="zmdi zmdi-notifications"></i> <span>Announcement</span>
                        </a>
                    </li>

                    <li class="<?= ($current_dir == 'blog') ? 'active' : '' ?>">
                        <a href="../blog/index.php">
                            <i class="zmdi zmdi-edit"></i> <span>Blog</span>
                        </a>
                    </li>

                    <li class="<?= ($current_dir == 'contact') ? 'active' : '' ?>">
                        <a href="../contact/index.php">
                            <i class="zmdi zmdi-email"></i> <span>Contact</span>
                        </a>
                    </li>

                    <li class="<?= ($current_dir == 'cooperation') ? 'active' : '' ?>">
                        <a href="../cooperation/index.php">
                            <i class="zmdi zmdi-comment-text"></i> <span>Cooperation</span>
                        </a>
                    </li>

                    <li class="<?= ($current_dir == 'gallerie') ? 'active' : '' ?>">
                        <a href="../gallerie/index.php">
                            <i class="zmdi zmdi-collection-image"></i> <span>Gallerie</span>
                        </a>
                    </li>

                    <li class="<?= ($current_dir == 'headmaster') ? 'active' : '' ?>">
                        <a href="../headmaster/index.php">
                            <i class="zmdi zmdi-badge-check"></i> <span>Headmaster</span>
                        </a>
                    </li>

                    <li class="<?= ($current_dir == 'major') ? 'active' : '' ?>">
                        <a href="../major/index.php">
                            <i class="zmdi zmdi-graduation-cap"></i> <span>Major</span>
                        </a>
                    </li>

                    <li class="<?= ($current_dir == 'message') ? 'active' : '' ?>">
                        <a href="../message/index.php">
                            <i class="zmdi zmdi-email"></i> <span>Message</span>
                        </a>
                    </li>

                    <li class="<?= ($current_dir == 'social_media') ? 'active' : '' ?>">
                        <a href="../social_media/index.php">
                            <i class="zmdi zmdi-globe"></i> <span>Social Media</span>
                        </a>
                    </li>

                    <li class="<?= ($current_dir == 'teacher') ? 'active' : '' ?>">
                        <a href="../teacher/index.php">
                            <i class="zmdi zmdi-account"></i> <span>Teacher</span>
                        </a>
                    </li>

                    <li class="<?= ($current_dir == 'testimonial') ? 'active' : '' ?>">
                        <a href="../testimonial/index.php">
                            <i class="zmdi zmdi-comment-text"></i> <span>Testimonial</span>
                        </a>
                    </li>

                    <li class="<?= ($current_dir == 'user') ? 'active' : '' ?>">
                        <a href="../user/index.php">
                            <i class="zmdi zmdi-account"></i> <span>User</span>
                        </a>
                    </li>

                    <li class="<?= ($current_dir == 'visi_mission') ? 'active' : '' ?>">
                        <a href="../visi_mission/index.php">
                            <i class="zmdi zmdi-flag"></i> <span>Visi & Misi</span>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>