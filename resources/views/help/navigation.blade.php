<link rel="stylesheet" href="{{url('template/assets/vendor/jquery-scrollbar/css/jquery-scrollbar.css')}}">
<link type="text/css" href="{{url('template/assets/vendor/highlight/css/highlight.min.css')}}" rel="stylesheet">
<link type="text/css" href="{{url('template/assets/css/docs.min.css')}}" rel="stylesheet">

<main class="main">
    <aside class="sidebar" id="docs-nav">
        <div class="sidebar-brand">
            <h1 class="font-weight-400"><a href="{{url('')}}"><span class="font-weight-700">ShuleSoft</span> School Management System</a></h1>
        </div>
        <div class="scrollbar-inner">
            <ul class="navigation pr-3">

                <li class="navigation-title">Getting started</li>


                <li class="navigation-item">
                    <a href="<?= url('help/homepage/landing') ?>" class="navigation-link"><i class="mdi mdi-home" data-icon="v"> </i>
                        <span class="hide-menu"> Dashboard <span class=""></span> </span></a>
                </li>

                <li class="navigation-item">
                    <a href="plugins.html" class="navigation-link">Plugins</a>
                </li>

                <li class="navigation-item">
                    <a href="gulp.html" class="navigation-link">Gulp</a>
                </li>

                <li class="navigation-item">
                    <a href="customization.html" class="navigation-link">Customization</a>
                </li>

                <li class="navigation-item">
                    <a href="update.html" class="navigation-link">Update</a>
                </li>


                <li class="navigation-title">New Menus</li>
                <li class="navigation-item">
                    <a href="<?= url('users') ?>" class="navigation-link"><i class="fa fa-users" data-icon="v"> </i>
                        <span class="hide-menu"> User <span class="fa arrow"></span> </span></a>
                    <ul class="nav nav-second-level">
                        <li class="navigation-item"> <a href="<?= url('help/users/student') ?>">
                                <i class=" fa-fw"></i><span class="hide-menu">Student <span class="fa arrow"></span></span></a>
                            <ul class="nav nav-second-level">
                                <li class="navigation-item"> <a href="<?= url('help/users/student/student_add') ?>"><i class=" fa-fw"></i><span class="hide-menu">How to add a student</span></a> </li>
                                <li class="navigation-item"> <a href="<?= url('help/users/student/student_view') ?>"><i class=" fa-fw"></i><span class="hide-menu">How to view a student</span></a> </li>
                                <li class="navigation-item"> <a href="<?= url('help/users/student/student_edit') ?>"><i class=" fa-fw"></i><span class="hide-menu">How to edit a student</span></a> </li>
                                <li class="navigation-item"> <a href="<?= url('help/users/student/student_delete') ?>"><i class=" fa-fw"></i><span class="hide-menu">How to delete a student</span></a> </li>
                            </ul>
                        </li>
                        <li class="navigation-item"> <a href="<?= url('help/users/parent') ?>">
                                <i class=" fa-fw"></i><span class="hide-menu">Parents <span class="fa arrow"></span></span></a>
                            <ul class="nav nav-second-level">
                                <li class="navigation-item"> <a href="<?= url('help/users/parent/parent_add') ?>"><i class=" fa-fw"></i><span class="hide-menu">How to add a parent</span></a> </li>
                                <li class="navigation-item"> <a href="<?= url('help/users/parent/parent_view') ?>"><i class=" fa-fw"></i><span class="hide-menu">How to view a parent</span></a> </li>
                                <li class="navigation-item"> <a href="<?= url('help/users/parent/parent_edit') ?>"><i class=" fa-fw"></i><span class="hide-menu">How to edit a parent</span></a> </li>
                                <li class="navigation-item"> <a href="<?= url('help/users/parent/parent_delete') ?>"><i class=" fa-fw"></i><span class="hide-menu">How to delete a parent</span></a> </li>
                            </ul>
                        </li>
                        <li class="navigation-item"> <a href="<?= url('help/users/teacher') ?>">
                                <i class=" fa-fw"></i><span class="hide-menu">Teachers <span class="fa arrow"></span></span></a>
                            <ul class="nav nav-second-level">
                                <li class="navigation-item"> <a href="<?= url('help/users/teacher/teacher_add') ?>"><i class=" fa-fw"></i><span class="hide-menu">How to add a teacher</span></a> </li>
                                <li class="navigation-item"> <a href="<?= url('help/users/teacher/teacher_view') ?>"><i class=" fa-fw"></i><span class="hide-menu">How to view a teacher</span></a> </li>
                                <li class="navigation-item"> <a href="<?= url('help/users/teacher/teacher_edit') ?>"><i class=" fa-fw"></i><span class="hide-menu">How to edit a teacher</span></a> </li>
                                <li class="navigation-item"> <a href="<?= url('help/users/teacher/teacher_delete') ?>"><i class=" fa-fw"></i><span class="hide-menu">How to delete a teacher</span></a> </li>
                            </ul>
                        </li>
                        <li class="navigation-item"> <a href="<?= url('help/users/staff') ?>">
                                <i class=" fa-fw"></i><span class="hide-menu">Staff <span class="fa arrow"></span></span></a>
                            <ul class="nav nav-second-level">
                                <li class="navigation-item"> <a href="<?= url('help/users/staff/staff_add') ?>"><i class=" fa-fw"></i><span class="hide-menu">How to add staff</span></a> </li>
                                <li class="navigation-item"> <a href="<?= url('help/users/staff/staff_view') ?>"><i class=" fa-fw"></i><span class="hide-menu">How to view staff</span></a> </li>
                                <li class="navigation-item"> <a href="<?= url('help/users/staff/staff_edit') ?>"><i class=" fa-fw"></i><span class="hide-menu">How to edit staff</span></a> </li>
                                <li class="navigation-item"> <a href="<?= url('help/users/staff/staff_delete') ?>"><i class=" fa-fw"></i><span class="hide-menu">How to delete staff</span></a> </li>
                            </ul>
                        </li>
                    </ul>
                </li>


                <li class="navigation-item">
                    <a href="<?= url('help/class') ?>" class="navigation-link"><i class="mdi mdi-sitemap" data-icon="v"> </i>
                        <span class="hide-menu"> Class <span class="fa arrow"></span> </span></a>
                    <ul class="nav nav-second-level">
                        <li class="navigation-item"> <a href="<?= url('help/class/add_class') ?>"><i class=" fa-fw"></i><span class="hide-menu">How to Define Class</span></a> </li>
                        <li class="navigation-item"> <a href="<?= url('help/class/view_class') ?>"><i class=" fa-fw"></i><span class="hide-menu">How To View Class</span></a> </li>
                        <li class="navigation-item"> <a href="<?= url('help/class/edit_class') ?>"><i class=" fa-fw"></i><span class="hide-menu">How To Edit Class</span></a> </li>
                        <li class="navigation-item"> <a href="<?= url('help/class/delete_class') ?>"><i class=" fa-fw"></i><span class="hide-menu">How To Delete Class</span></a> </li>
                    </ul>
                </li>

                <li class="navigation-item">
                    <a href="<?= url('section') ?>" class="navigation-link"><i class="fa fa-star" data-icon="v"></i>
                        <span class="hide-menu"> Section<span class="fa arrow"></span> </span></a>
                    <ul class="nav nav-second-level">
                        <li class="navigation-item"> <a href="<?= url('section/section_add') ?>"><i class=" fa-fw"></i><span class="hide-menu">How to Add Section</span></a> </li>
                        <li class="navigation-item"> <a href="<?= url('section/section_view') ?>"><i class=" fa-fw"></i><span class="hide-menu">How To View Section</span></a> </li>
                        <li class="navigation-item"> <a href="<?= url('section/section_edit') ?>"><i class=" fa-fw"></i><span class="hide-menu">How To Edit Section</span></a> </li>
                        <li class="navigation-item"> <a href="<?= url('section/section_delete') ?>"><i class=" fa-fw"></i><span class="hide-menu">How To Delete Section</span></a> </li>
                    </ul>
                </li>

                <li class="navigation-item">
                    <a href="<?= url('help/subject') ?>" class="navigation-link"><i class="fa fa-pencil-square-o" data-icon="v"></i>
                        <span class="hide-menu"> Subject <span class="fa arrow"></span> </span></a>
                    <ul class="nav nav-second-level">
                        <li class="navigation-item"> <a href="<?= url('help/subject') ?>">
                                <i class=" fa-fw"></i><span class="hide-menu">Subjects <span class="fa arrow"></span></span></a>
                            <ul class="nav nav-second-level">
                                <li class="navigation-item"> <a href="<?= url('help/subject/subject/subject_add') ?>"><i class=" fa-fw"></i><span class="hide-menu">How to add a Subject</span></a> </li>
                                <li class="navigation-item"> <a href="<?= url('help/subject/subject/subject_view') ?>"><i class=" fa-fw"></i><span class="hide-menu">How to view a Subject</span></a> </li>
                                <li class="navigation-item"> <a href="<?= url('help/subject/subject/subject_edit') ?>"><i class=" fa-fw"></i><span class="hide-menu">How to edit a Subject</span></a> </li>
                                <li class="navigation-item"> <a href="<?= url('help/subject/subject/subject_delete') ?>"><i class=" fa-fw"></i><span class="hide-menu">How to delete a Subject</span></a> </li>
                                <li class="navigation-item"> <a href="<?= url('help/subject/subject/allocate_subject') ?>"><i class=" fa-fw"></i><span class="hide-menu">How to Allocate Subject in specific class</span></a> </li>
                            </ul>
                        </li>
                        <li class="navigation-item"> <a href="<?= url('scheme') ?>">
                                <i class=" fa-fw"></i><span class="hide-menu">Scheme of Work <span class="fa arrow"></span></span></a>
                            <ul class="nav nav-second-level">
                                <li class="navigation-item"> <a href="<?= url('help/subject/scheme/scheme_add') ?>"><i class=" fa-fw"></i><span class="hide-menu">How to create scheme of work</span></a> </li>
                                <li class="navigation-item"> <a href="<?= url('help/subject/scheme/scheme_view') ?>"><i class=" fa-fw"></i><span class="hide-menu">How to view scheme of work</span></a> </li>
                            </ul>
                        </li>
                        <li class="navigation-item"> <a href="<?= url('help/subject_teacher') ?>">
                                <i class=" fa-fw"></i><span class="hide-menu">Subject Teacher <span class="fa arrow"></span></span></a>
                            <ul class="nav nav-second-level">
                                <li class="navigation-item"> <a href="<?= url('help/subject/subject_teacher/allocate_subject_teacher') ?>"><i class=" fa-fw"></i><span class="hide-menu">How to allocate subject teacher in respective subject</span></a> </li>
                                <li class="navigation-item"> <a href="<?= url('help/subject/subject_teacher/subject_teacher_view') ?>"><i class=" fa-fw"></i><span class="hide-menu">How to view subject teacher</span></a> </li>
                            </ul>
                        </li>
                        <li class="navigation-item"> <a href="<?= url('benchmark') ?>">
                                <i class=" fa-fw"></i><span class="hide-menu">Benchmark <span class="fa arrow"></span></span></a>
                            <ul class="nav nav-second-level">
                                <li class="navigation-item"> <a href="<?= url('help/subject/benchmark/benchmark_add') ?>"><i class=" fa-fw"></i><span class="hide-menu">How to add benchmark</span></a> </li>
                            <!-- <li class="navigation-item"> <a href="<?= url('help/subject/benchmark/benchmark_view') ?>"><i class=" fa-fw"></i><span class="hide-menu">How to view benchmark</span></a> </li> -->
                            <!-- <li class="navigation-item"> <a href="<?= url('help/subject/benchmark/benchmark_edit') ?>"><i class=" fa-fw"></i><span class="hide-menu">How to edit benchmark</span></a> </li> -->
                            <!-- <li class="navigation-item"> <a href="<?= url('help/subject/benchmark/benchmark_delete') ?>"><i class=" fa-fw"></i><span class="hide-menu">How to delete benchmark</span></a> </li> -->
                            </ul>
                        </li>
                    </ul>
                </li>
                <li class="navigation-title">Components</li>

                <li class="navigation-item">
                    <a href="alerts.html" class="navigation-link">Alerts</a>
                </li>

                <li class="navigation-item">
                    <a href="avatars.html" class="navigation-link">Avatars</a>
                </li>

                <li class="navigation-item">
                    <a href="badges.html" class="navigation-link">Badges</a>
                </li>

                <li class="navigation-item">
                    <a href="buttons.html" class="navigation-link">Buttons</a>
                </li>

                <li class="navigation-item">
                    <a href="cards.html" class="navigation-link">Cards</a>
                </li>

                <li class="navigation-item">
                    <a href="countdown.html" class="navigation-link">Countdown</a>
                </li>

                <li class="navigation-item">
                    <a href="count-to.html" class="navigation-link">Count to</a>
                </li>

                <li class="navigation-item">
                    <a href="dropdowns.html" class="navigation-link">Dropdowns</a>
                </li>

                <li class="navigation-item">
                    <a href="fancybox.html" class="navigation-link">Fancybox</a>
                </li>

                <li class="navigation-item">
                    <a href="forms.html" class="navigation-link">Forms</a>
                </li>

                <li class="navigation-item">
                    <a href="modal.html" class="navigation-link">Modal</a>
                </li>

                <li class="navigation-item">
                    <a href="navbar.html" class="navigation-link">Navbar</a>
                </li>

                <li class="navigation-item">
                    <a href="navs.html" class="navigation-link">Navs</a>
                </li>

                <li class="navigation-item">
                    <a href="pagination.html" class="navigation-link">Pagination</a>
                </li>

                <li class="navigation-item">
                    <a href="progress.html" class="navigation-link">Progress</a>
                </li>

                <li class="navigation-item">
                    <a href="tables.html" class="navigation-link">Tables</a>
                </li>

                <li class="navigation-item">
                    <a href="tooltips.html" class="navigation-link">Tooltips</a>
                </li>

                <li class="navigation-item">
                    <a href="tongues.html" class="navigation-link">Tongues</a>
                </li>


                <li class="navigation-title">Design elements</li>


                <li class="navigation-item">
                    <a href="colors.html" class="navigation-link">Colors</a>
                </li>

                <li class="navigation-item">
                    <a href="typography.html" class="navigation-link">Typography</a>
                </li>

                <li class="navigation-item">
                    <a href="icons.html" class="navigation-link">Icons</a>
                </li>


            </ul>
        </div>
    </aside>
    <section class="slice slice-lg bg-gradient-primary">
        <div class="container pt-lg">
            <div class="row">
                <div class="col-lg-8">
                    <h2 class="display-4 text-white">Training</h2>
                    <h5 class="mb-4 text-white">ShuleSoft How to?</h5>
                </div>
            </div>
        </div>
        <a href="#sct-faq" class="tongue tongue-bottom tongue-white scroll-me">
            <i class="far fa-angle-down"></i>
        </a>
    </section>

   @section('page-footer')
        <script src="{{url('template/assets/vendor/jquery-scrollbar/js/jquery-scrollbar.min.js')}}"></script>
        <script src="{{url('template/assets/vendor/jquery-scrollLock/jquery-scrollLock.min.js')}}"></script>
        <script src="{{url('template/assets/vendor/highlight/js/highlight.min.js')}}"></script>
        <script src="{{url('template/assets/vendor/clipboard-js/clipboard.min.js')}}"></script>
        <script src="{{url('template/assets/vendor/holderjs/holder.min.js')}}"></script>
        <!--Scroll for help page-->
        <script src="{{url('template/assets/js/docs.min.js')}}"></script>

       @endsection