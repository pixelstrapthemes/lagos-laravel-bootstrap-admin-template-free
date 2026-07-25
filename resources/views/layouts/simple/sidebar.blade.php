        <!-- Page Sidebar Start-->
        <div class="sidebar-wrapper" data-layout="stroke-svg">
            <div>
                <div class="logo-wrapper"><a href="{{ route('admin.dashboard') }}">
                        <img class="img-fluid" src="{{ asset($settings['general']['light_logo']) }}" alt="looginpage">
                    </a>
                    <div class="back-btn"><i class="fa fa-angle-left"></i></div>
                    <div class="toggle-sidebar">
                        <svg class="stroke-icon sidebar-toggle status_toggle middle">
                            <use href="{{ asset('assets/svg/icon-sprite.svg#toggle-icon') }}"></use>
                        </svg>
                        <svg class="fill-icon sidebar-toggle status_toggle middle">
                            <use href="{{ asset('assets/svg/icon-sprite.svg#fill-toggle-icon') }}"></use>
                        </svg>
                    </div>
                </div>
                <div class="logo-icon-wrapper"><a href="{{ route('admin.dashboard') }}"><img class="img-fluid"
                            src="{{ asset('assets/images/logo/logo-icon.png') }}" alt=""></a></div>
                <nav class="sidebar-main">
                    <div class="left-arrow" id="left-arrow"><i data-feather="arrow-left"></i></div>
                    <div id="sidebar-menu">
                        <ul class="sidebar-links" id="simple-bar">
                            <li class="back-btn"><a href="{{ route('admin.dashboard') }}"><img class="img-fluid"
                                        src="{{ asset('assets/images/logo/logo-icon.png') }}" alt=""></a>
                                <div class="mobile-back text-end"><span>Back</span><i class="fa fa-angle-right ps-2"
                                        aria-hidden="true"></i></div>
                            </li>
                            <li class="pin-title sidebar-main-title">
                                <div>
                                    <h6>Pinned</h6>
                                </div>
                            </li>
                            <li class="sidebar-main-title">
                                <div>
                                    <h6 class="lan-1">General</h6>
                                </div>
                            </li>
                            <li class="sidebar-list"><i class="fa fa-thumb-tack"></i><a
                                    class="sidebar-link sidebar-title" href="javascript:void(0)">
                                    <svg class="stroke-icon">
                                        <use href="{{ asset('assets/svg/icon-sprite.svg#stroke-home') }}"></use>
                                    </svg>
                                    <svg class="fill-icon">
                                        <use href="{{ asset('assets/svg/icon-sprite.svg#fill-home') }}"></use>
                                    </svg><span class="lan-3">Dashboard </span></a>
                                <ul class="sidebar-submenu">
                                    <li><a class="menu-link lan-4" href="{{ route('admin.dashboard') }}">Default</a></li>
                                    
                                </ul>
                            </li>
                            <li class="sidebar-list"><i class="fa fa-thumb-tack"></i><a
                                    class="sidebar-link sidebar-title" href="javascript:void(0)">
                                    <svg class="stroke-icon">
                                        <use href="{{ asset('assets/svg/icon-sprite.svg#stroke-layout') }}"></use>
                                    </svg>
                                    <svg class="fill-icon">
                                        <use href="{{ asset('assets/svg/icon-sprite.svg#fill-layout') }}"></use>
                                    </svg><span class="lan-7">Laravel Example</span></a>
                                <ul class="sidebar-submenu">
                                    @can('role.index')
                                    <li><a class="menu-link" href="{{ route('admin.role.index') }}">Roles</a></li>
                                    @endcan
                                    @can('user.index')
                                    <li><a class="menu-link" href="{{ route('admin.user.index') }}">Users</a></li>
                                    @endcan
                                    <li><a class="menu-link" href="{{ route('admin.blog.index') }}">Blogs</a></li>
                                    <li><a class="menu-link" href="{{ route('admin.category.index') }}">Categories</a></li>
                                    <li><a class="menu-link" href="{{ route('admin.tag.index') }}">Tags</a></li>
                                    <li><a class="menu-link" href="{{ route('admin.page.index') }}">Pages</a></li>
                                </ul>
                            </li>
                         
                            <li class="sidebar-list"><i class="fa fa-thumb-tack"></i><a
                                    class="sidebar-link sidebar-title" href="javascript:void(0)">
                                    <svg class="stroke-icon">
                                        <use href="{{ asset('assets/svg/icon-sprite.svg#stroke-layout') }}"></use>
                                    </svg>
                                    <svg class="fill-icon">
                                        <use href="{{ asset('assets/svg/icon-sprite.svg#fill-layout') }}"></use>
                                    </svg><span class="lan-7">Page layout</span></a>
                                <ul class="sidebar-submenu">
                                    <li><a class="menu-link" href="{{ route('admin.box_layout') }}">Boxed</a></li>
                                    <li><a class="menu-link" href="{{ route('admin.rtl_layout') }}">RTL</a></li>
                                    <li><a class="menu-link" href="{{ route('admin.dark_layout') }}">Dark Layout</a></li>
                                    
                                </ul>
                            </li>
                                    <li class="sidebar-main-title">
                                <div>
                                    <h6>Forms & Table</h6>
                                </div>
                            </li>
                            <li class="sidebar-list"><i class="fa fa-thumb-tack"></i><a
                                    class="sidebar-link sidebar-title" href="javascript:void(0)">
                                    <svg class="stroke-icon">
                                        <use href="{{ asset('assets/svg/icon-sprite.svg#stroke-form') }}"></use>
                                    </svg>
                                    <svg class="fill-icon">
                                        <use href="{{ asset('assets/svg/icon-sprite.svg#fill-form') }}"> </use>
                                    </svg><span>Forms</span></a>
                                <ul class="sidebar-submenu">
                                    <li><a class="submenu-title" href="javascript:void(0)">Form Controls<span
                                                class="sub-arrow"><i class="fa fa-angle-right"></i></span></a>
                                        <ul class="nav-sub-childmenu submenu-content">
                                            <li><a class="menu-link" href="{{ route('admin.form_validation') }}">Form Validation</a>
                                            </li>
                                            <li><a class="menu-link" href="{{ route('admin.base_input') }}">Base Inputs</a></li>
                                            <li><a class="menu-link" href="{{ route('admin.radio_checkbox_control') }}">Checkbox &
                                                    Radio</a>
                                            </li>
                                            <li><a class="menu-link" href="{{ route('admin.input_group') }}">Input Groups</a></li>
                                            
                                        </ul>
                                    </li>
                                </ul>
                            </li>
                            <li class="sidebar-list"><i class="fa fa-thumb-tack"></i><a
                                    class="sidebar-link sidebar-title" href="javascript:void(0)">
                                    <svg class="stroke-icon">
                                        <use href="{{ asset('assets/svg/icon-sprite.svg#stroke-table') }}"></use>
                                    </svg>
                                    <svg class="fill-icon">
                                        <use href="{{ asset('assets/svg/icon-sprite.svg#fill-table') }}"></use>
                                    </svg><span>Tables</span></a>
                                <ul class="sidebar-submenu">
                                    <li><a class="submenu-title" href="javascript:void(0)">Bootstrap Tables<span
                                                class="sub-arrow"><i class="fa fa-angle-right"></i></span></a>
                                        <ul class="nav-sub-childmenu submenu-content">
                                            <li><a class="menu-link" href="{{ route('admin.bootstrap_basic_table') }}">Basic Tables</a>
                                            </li>
                                            <li><a class="menu-link" href="{{ route('admin.table_components') }}">Table components</a>
                                            </li>
                                        </ul>
                                    </li>
                                    <li><a class="submenu-title" href="javascript:void(0)">Data Tables<span
                                                class="sub-arrow"><i class="fa fa-angle-right"></i></span></a>
                                        <ul class="nav-sub-childmenu submenu-content">
                                            <li><a class="menu-link" href="{{ route('admin.datatable_basic_init') }}">Basic Init</a>
                                            </li>
                                        </ul>
                                    </li>
                                  
                                </ul>
                            </li>
                            <li class="sidebar-main-title">
                                <div>
                                    <h6>Components</h6>
                                </div>
                            </li>
                            <li class="sidebar-list"><i class="fa fa-thumb-tack"></i><a
                                    class="sidebar-link sidebar-title" href="javascript:void(0)">
                                    <svg class="stroke-icon">
                                        <use href="{{ asset('assets/svg/icon-sprite.svg#stroke-ui-kits') }}"></use>
                                    </svg>
                                    <svg class="fill-icon">
                                        <use href="{{ asset('assets/svg/icon-sprite.svg#fill-ui-kits') }}"></use>
                                    </svg><span>Ui Kits</span></a>
                                <ul class="sidebar-submenu">
                                    <li><a class="menu-link" href="{{ route('admin.typography') }}">Typography</a></li>
                                    <li><a class="menu-link" href="{{ route('admin.avatars') }}">Avatars</a></li>
                                    <li><a class="menu-link" href="{{ route('admin.helper_classes') }}">helper classes</a></li>
                                    <li><a class="menu-link" href="{{ route('admin.grid') }}">Grid</a></li>
                                    <li><a class="menu-link" href="{{ route('admin.tag_pills') }}">Tag & pills</a></li>
                                    <li><a class="menu-link" href="{{ route('admin.progress_bar') }}">Progress</a></li>
                                    <li><a class="menu-link" href="{{ route('admin.modal') }}">Modal</a></li>
                                    <li><a class="menu-link" href="{{ route('admin.alert') }}">Alert</a></li>
                                    <li><a class="menu-link" href="{{ route('admin.popover') }}">Popover</a></li>
                                    <li><a class="menu-link" href="{{ route('admin.tooltip') }}">Tooltip</a></li>
                                    <li><a class="menu-link" href="{{ route('admin.dropdown') }}">Dropdown</a></li>
                                    <li><a class="menu-link" href="{{ route('admin.according') }}">Accordion</a></li>
                                    <li><a class="menu-link" href="{{ route('admin.tabs') }}">Tabs</a></li>
                                    <li><a class="menu-link" href="{{ route('admin.list') }}">Lists</a></li>
                                </ul>
                            </li>
                            <li class="sidebar-list"><i class="fa fa-thumb-tack"></i><a
                                    class="sidebar-link sidebar-title" href="javascript:void(0)">
                                    <svg class="stroke-icon">
                                        <use href="{{ asset('assets/svg/icon-sprite.svg#stroke-bonus-kit') }}"></use>
                                    </svg>
                                    <svg class="fill-icon">
                                        <use href="{{ asset('assets/svg/icon-sprite.svg#fill-bonus-kit') }}"></use>
                                    </svg><span>Bonus Ui</span></a>
                                <ul class="sidebar-submenu">

                                    <li><a class="menu-link" href="{{ route('admin.pagination') }}">Pagination</a></li>
                                    <li><a class="menu-link" href="{{ route('admin.breadcrumb') }}">Breadcrumb</a></li>

                                    <li><a class="menu-link" href="{{ route('admin.basic_card') }}">Basic Card</a></li>
                                    <li><a class="menu-link" href="{{ route('admin.creative_card') }}">Creative Card</a></li>
                                </ul>
                            </li>
                            <li class="sidebar-list"><i class="fa fa-thumb-tack"></i><a
                                    class="sidebar-link sidebar-title" href="javascript:void(0)">
                                    <svg class="stroke-icon">
                                        <use href="{{ asset('assets/svg/icon-sprite.svg#stroke-animation') }}"></use>
                                    </svg>
                                    <svg class="fill-icon">
                                        <use href="{{ asset('assets/svg/icon-sprite.svg#fill-animation') }}"></use>
                                    </svg><span>Animation</span></a>
                                <ul class="sidebar-submenu">
                                    <li><a class="menu-link" href="{{ route('admin.animate') }}">Animate</a></li>
                                </ul>
                            </li>
                            <li class="sidebar-list"><i class="fa fa-thumb-tack"></i><a
                                    class="sidebar-link sidebar-title" href="javascript:void(0)">
                                    <svg class="stroke-icon">
                                        <use href="{{ asset('assets/svg/icon-sprite.svg#stroke-icons') }}"></use>
                                    </svg>
                                    <svg class="fill-icon">
                                        <use href="{{ asset('assets/svg/icon-sprite.svg#fill-icons') }}"></use>
                                    </svg><span>Icons</span></a>
                                <ul class="sidebar-submenu">
                                    <li><a class="menu-link" href="{{ route('admin.flag_icon') }}">Flag icon</a></li>
                                    <li><a class="menu-link" href="{{ route('admin.font_awesome') }}">Fontawesome Icon</a></li>
                                    <li><a class="menu-link" href="{{ route('admin.ico_icon') }}">Ico Icon</a></li>
                                    <li><a class="menu-link" href="{{ route('admin.themify_icon') }}">Themify Icon</a></li>
                                    <li><a class="menu-link" href="{{ route('admin.feather_icon') }}">Feather icon</a></li>
                                    <li><a class="menu-link" href="{{ route('admin.whether_icon') }}">Whether Icon</a></li>
                                </ul>
                            </li>
                            <li class="sidebar-list"><i class="fa fa-thumb-tack"></i><a
                                    class="sidebar-link sidebar-title" href="javascript:void(0)">
                                    <svg class="stroke-icon">
                                        <use href="{{ asset('assets/svg/icon-sprite.svg#stroke-button') }}"></use>
                                    </svg>
                                    <svg class="fill-icon">
                                        <use href="{{ asset('assets/svg/icon-sprite.svg#fill-button') }}"></use>
                                    </svg><span>Buttons</span></a>
                                <ul class="sidebar-submenu">
                                    <li><a class="menu-link" href="{{ route('admin.buttons') }}">Default Style</a></li>
                                    <li><a class="menu-link" href="{{ route('admin.buttons_flat') }}">Flat Style</a></li>
                                    <li><a class="menu-link" href="{{ route('admin.buttons_edge') }}">Edge Style</a></li>
                                    <li><a class="menu-link" href="{{ route('admin.raised_button') }}">Raised Style</a></li>
                                    <li><a class="menu-link" href="{{ route('admin.button_group') }}">Button Group</a></li>
                                </ul>
                            </li>
                            <li class="sidebar-main-title">
                                <div>
                                    <h6>Pages</h6>
                                </div>
                            </li>
                            <li class="sidebar-list"><i class="fa fa-thumb-tack"></i><a
                                    class="sidebar-link sidebar-title link-nav menu-link"
                                    href="{{ route('admin.sample_page') }}">
                                    <svg class="stroke-icon">
                                        <use href="{{ asset('assets/svg/icon-sprite.svg#stroke-sample-page') }}">
                                        </use>
                                    </svg>
                                    <svg class="fill-icon">
                                        <use href="{{ asset('assets/svg/icon-sprite.svg#fill-sample-page') }}"></use>
                                    </svg><span>Sample page</span></a></li>
                            <li class="mega-menu sidebar-list"><i class="fa fa-thumb-tack"></i><a
                                    class="sidebar-link sidebar-title" href="javascript:void(0)">
                                    <svg class="stroke-icon">
                                        <use href="{{ asset('assets/svg/icon-sprite.svg#stroke-others') }}"></use>
                                    </svg>
                                    <svg class="fill-icon">
                                        <use href="{{ asset('assets/svg/icon-sprite.svg#fill-others') }}"></use>
                                    </svg><span>Others</span></a>
                                <div class="mega-menu-container menu-content">
                                    <div class="container-fluid">
                                        <div class="row">
                                            <div class="col mega-box">
                                                <div class="link-section">
                                                    <div class="submenu-title">
                                                        <h5>Error Page</h5>
                                                    </div>
                                                    <ul class="submenu-content opensubmegamenu">
                                                        <li><a class="menu-link" href="{{ route('admin.error_404') }}">Error 404</a>
                                                        </li>
                                                        
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                            <div class="col mega-box">
                                                <div class="link-section">
                                                    <div class="submenu-title">
                                                        <h5> Authentication</h5>
                                                    </div>
                                                    <ul class="submenu-content opensubmegamenu">
                                                        <li><a class="menu-link" href="{{ route('admin.login') }}" target="_blank">Login
                                                                Simple</a></li>
                                                   
                                                        <li><a class="menu-link" href="{{ route('admin.sign_up') }}"
                                                                target="_blank">Register Simple</a>
                                                        </li>
                                                        <li><a class="menu-link" href="{{ route('admin.forget_password') }}">Forget
                                                                Password</a></li>
                                                        <li><a class="menu-link" href="{{ route('admin.reset_password') }}">Reset
                                                                Password</a></li>
                                                       
                                                    </ul>
                                                </div>
                                            </div>
                                           
                                        </div>
                                    </div>
                                </div>
                            </li>
                                 
                        </ul>
                    </div>
                    <div class="right-arrow" id="right-arrow"><i data-feather="arrow-right"></i></div>
                </nav>
            </div>
        </div>
        <!-- Page Sidebar Ends-->