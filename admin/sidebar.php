<aside id="sidebar-left" class="sidebar-left">

    <div class="sidebar-header">
        <div class="sidebar-toggle d-none d-md-flex" data-toggle-class="sidebar-left-collapsed" data-target="html" data-fire-event="sidebar-left-toggle">
            <i class="fas fa-bars" aria-label="Toggle sidebar"></i>
        </div>
    </div>

    <div class="nano">
        <div class="nano-content">
            <nav id="menu" class="nav-main" role="navigation">

                <ul class="nav nav-main">

                    <li class="nav-parent <?php
                    if ($page == 'home') {
                        echo ' nav-expanded nav-active';
                    }
                    ?>">
                        <a class="nav-link" href="#">
                            <i class="fa-solid fa-file-alt"></i>
                            <span>Home Page</span>
                        </a>
                        <ul class="nav nav-children">
                            <li>
                                <a class="nav-link" href="add_new_company">
                                   Add New Company
                                </a>
                            </li>
                             <li>
                                 <a class="nav-link" href="view_company">
                                   View Company
                                </a>
                            </li>
                             <li>
                                 <a class="nav-link" href="view_company_details">
                                   View Company Details
                                </a>
                            </li>
                             <li>
                                 <a class="nav-link" href="view_venture">
                                   View Venture Image
                                </a>
                            </li>

                        </ul>
                    </li>
                    
                </ul>
            </nav>

            <hr class="separator" />

            <div class="sidebar-widget widget-tasks">
                <div class="widget-header">
                    <h6>Develop By</h6>
                </div>
                <div class="widget-content">
                    <ul class="list-unstyled m-0">
                        <li><a href="https://octaveinfosys.com" target="_blank">Octave infosys</a></li>
                    </ul>
                </div>
            </div>

        </div>

        <script>
            // Maintain Scroll Position
            if (typeof localStorage !== 'undefined') {
                if (localStorage.getItem('sidebar-left-position') !== null) {
                    var initialPosition = localStorage.getItem('sidebar-left-position'),
                            sidebarLeft = document.querySelector('#sidebar-left .nano-content');

                    sidebarLeft.scrollTop = initialPosition;
                }
            }
        </script>

    </div>

</aside>