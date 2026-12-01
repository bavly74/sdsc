<div class="sidebar app-aside" id="sidebar">
    <div class="sidebar-container perfect-scrollbar">
        <nav>
            <div class="navbar-title"
                style="background: #004e66;padding-bottom: 20px !important;color: #fff;font-size: 20px;">
                <span>Main Navigation</span>
            </div>
            <ul class="main-navigation-menu" style="margin-top: 0;">
                <li>
                    <a href="{{ route('student.dashboard') }}">
                        <div class="item-content">
                            <div class="item-media">
                                <i class="ti-home"></i>
                            </div>
                            <div class="item-inner">
                                <span class="title"> Home </span>
                            </div>
                        </div>
                    </a>
                </li>

                <li>
                    <a href="javascript:void(0)">
                        <div class="item-content">
                            <div class="item-media">
                                <i class="fa fa-gear" aria-hidden="true"></i>
                            </div>
                            <div class="item-inner" style="padding-left: 9px;">
                                <span class="title">الصفحة الشخصية<i class="icon-arrow"></i></span>
                            </div>
                        </div>
                    </a>

                    <ul class="sub-menu">


                        <li>
                            <a href="{{route('student.profile')}}">
                                عرض 
                            </a>
                        </li>


                    </ul>

            
                </li>

              




            </ul>
        </nav>
    </div>
</div>