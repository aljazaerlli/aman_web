<div class="page-wrap">
                <div class="app-sidebar colored">
                    <div class="sidebar-header">
                        <a class="header-brand" href="index.html">
                            <span class="text">Amantherapy</span>
                        </a>
                        <button type="button" class="nav-toggle"><i data-toggle="expanded" class="ik ik-toggle-right toggle-icon"></i></button>
                        <button id="sidebarClose" class="nav-close"><i class="ik ik-x"></i></button>
                    </div>
                    
                    <div class="sidebar-content">
                        <div class="nav-container">
                            <nav id="main-menu-navigation" class="navigation-main">
                                <div class="nav-lavel">Navigation</div>
                                <div class="nav-item">
                                    <a href="{{ url('/dashboard') }}"><i class="ik ik-bar-chart-2"></i><span>Dashboard</span></a>
                                </div>
                                @auth('admin')
                                <div class="nav-item has-sub">
                                    <a href="javascript:void(0)"><i class="ik ik-layers"></i><span>experts</span> </a>
                                    <div class="submenu-content">
                                        <a href="{{ route('Expert.create') }}" class="menu-item active">add experts</a>
                                        <a href="{{ route('Expert.index') }}" class="menu-item active">view experts</a>
                                    </div>
                                </div>
                                
                                <div class="nav-item has-sub">
                                    <a href="javascript:void(0)"><i class="ik ik-layers"></i><span>Experts</span> </a>
                                    <div class="submenu-content">
                                        <a href="{{ route('Expert.create') }}" class="menu-item active">add experts</a>
                                        <a href="{{ route('Expert.index') }}" class="menu-item active">view experts</a>
                                    </div>
                                </div>

                                <div class="nav-item has-sub">
                                    <a href="javascript:void(0)"><i class="ik ik-layers"></i><span>Admin</span> </a>
                                    <div class="submenu-content">
                                        <a href="{{ route('admin.create') }}" class="menu-item active">add admin</a>
                                        <a href="{{ route('admin.index') }}" class="menu-item active">view admin</a>
                                    </div>
                                </div>
                               
                                <div class="nav-lavel">Patients</div>
                                <div class="nav-item has-sub active ">
                                    <a href="#"><i class="ik ik-edit"></i><span>Patients</span></a>
                                    <div class="submenu-content">
                                        <a href="{{ route('patient') }}" class="menu-item active">Bookings</a>
                                        <a href="{{ route('all.bookings')}}"class="menu-item active">All Timem bookings</a>
                                    </div>
                                </div>
                               
                                @endauth
                                @auth('expert')
                                <div class="nav-item has-sub">
                                    <a href="javascript:void(0)"><i class="ik ik-layers"></i><span>Appoinments</span> </a>
                                    <div class="submenu-content">
                                        <a href="{{ route('Appointment.create') }}" class="menu-item active">Create appointment</a>
                                        <a href="{{ route('Appointment.index') }}" class="menu-item active">Check appointments</a>
                                    </div>
                                </div>
                                <div class="nav-item has-sub">
                                    <a href="javascript:void(0)"><i class="ik ik-layers"></i><span>My patients</span> </a>
                                    <div class="submenu-content">
                                        <a href="{{ route('patient_booking') }}" class="menu-item active">Patient bookings</a>
                                        
                                    </div>
                                </div>
                               
                                @endauth
                                
                                <div class="nav-item has-sub">
                                    <a href="#"><i class="ik ik-gitlab"></i><span>appoinments view</span> 
                                    <div class="submenu-content">
                                        <a href="ui/modals.html" class="menu-item">all time appoinment</a>
                                    
                                    </div>
                                </div>
                              
                              
                            </nav>
                        </div>
                    </div>
                </div>