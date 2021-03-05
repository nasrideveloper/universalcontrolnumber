@extends('website.layout')
@section('content')
<style>

</style>
<section class="slice bg-gradient-primary">
    <div class="container pt-lg">
        <div class="row">
            <div class="col-lg-5">
                <h1 class="text-white">ShuleSoft Digital Learning</h1>
                <p class="lead text-white mt-4">Helping schools deliver teachings Live to students at home via ShuleSoft, Collect Revenue if you wish and Embrace Privacy of your school information</p>
                <a href="<?= url('join-now') ?>" class="btn btn-secondary btn-circle btn-icon btn-translate--hover mt-4 scroll-me">
                    <span class="btn-inner--icon"></span>
                    <span class="btn-inner--text">Join ShuleSoft Now</span>
                </a>
            </div>
        </div>
    </div>
</section>

<!--<section class="slice slice-lg pt-lg-5">
    <div class="container">
        <div class="row row-grid mt--200">
              <div class="col-lg-1">
              <div class="card bg-dark opacity-container text-white overflow-hidden shadow border-0">
                    <a href="#" data-fancybox data-type="iframe" data-src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3153.565017836055!2d-122.41879278507707!3d37.77679637975909!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x8085809c6c8f4459%3A0xb10ed6d9b5050fa5!2sTwitter+HQ!5e0!3m2!1sen!2sro!4v1524131359924">
                        <div class="card-img-bg" style="background-image: url('template/assets/img/prv/city-1.jpg');"></div>
                        <span class="mask bg-gradient-primary opacity-9 opacity-8--hover"></span>
                        <div class="card-body px-5 py-5">
                            <div style="min-height: 250px;">
                                <h2 class="h2 text-white font-weight-bold mb-4">Northern Zone</h2>
                                <h5 class="text-white mt-4 mb-2">E: sales@shulesoft.com</h5>
                                <h5 class="text-white">T: +255 655 406 004</h5>
                            </div>
                            <span class="text-white text-uppercase font-weight-bold">
                                See on map
                                <i class="far fa-angle-right ml-2"></i>
                            </span>
                        </div>
                    </a>
                </div>
            </div>

            <div class="col-lg-10">
                <div class="card bg-dark opacity-container text-white overflow-hidden shadow border-0">
                    <a href="#" data-fancybox data-type="iframe" data-src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3962.1248008242837!2d39.23938731523973!3d-6.754631667928523!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x185c4dd73e664507%3A0x5cae8928cd294366!2sShuleSoft+-School+Management+System!5e0!3m2!1sen!2stz!4v1538596341141">
                        <div class="card-img-bg" style="background-image: url('template/assets/img/prv/ShuleSoft.jpg');"></div>
                        <span class="mask bg-gradient-dark opacity-9 opacity-8--hover"></span>
                        <div class="card-body px-5 py-5">
                            <div style="min-height: 250px;">
                                <h2 class="h2 text-white font-weight-bold mb-4">Dar es Salaam</h2>
                                <h5 class="text-white mt-4 mb-2">E: sales@shulesoft.com</h5>
                                <h5 class="text-white">T: +255 655 406 004</h5>
                            </div>
                            <span class="text-white text-uppercase font-weight-bold">
                                See on map
                                <i class="far fa-angle-right ml-2"></i>
                            </span>
                        </div>
                    </a>
                </div>
            </div>
        </div>
        <div class="col-lg-1">
        </div>
    </div>
</section>-->

<script>
    function submitMessage() {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });



        if ($('#name').val() == '' || $('#message').val() == '' || $('#email').val() == '') {
            $('#warning_alert').addClass('show');
            $('#warning_alert').removeAttr('hidden');
        } else {

            Swal(':-)', 'Loading...', 'info');

            $.ajax({
                type: 'POST',
                url: 'contact-us',
                data: $('#contact-form').serialize(),
                success: function (data) {
                    $('#success_alert').addClass('show');
                    $('#success_alert').removeAttr('hidden');
                    $('#contact-form').trigger("reset");
                    Swal(':-)', 'Your message has been sent, will get back to you as soon as we receive it!', 'success')
                },
                error: function (data) {

                    $('#error_alert').removeAttr('hidden');
                    $('#error_alert').addClass('show');
                    Swal(':-(', 'Sorry, something went wrong, your message couldn\'t be sent, please try again later!', 'warning')
                }
            })

        }


    }
</script>
<main>

    <!-- Spotlight -->
<!--    <section class="slice slice-lg bg-gradient-primary">
        <div class="container pt-lg">
            <div class="row">
                <div class="col-lg-8">
                    <h2 class="display-4 text-white">Digital Learning</h2>
                    <h5 class="mb-4 text-white">Here are 9 Major Reasons Why you need to embrace ShuleSoft at your school at this season</h5>
                   

                </div>
            </div>
        </div>
        <a href="#sct-faq" class="tongue tongue-bottom tongue-white scroll-me">
            <i class="far fa-angle-down"></i>
        </a>
    </section>-->

    <section class="slice slice-lg" id="sct-faq">
        <div class="container">
            <div class="row row-grid">
                <div class="col-lg-3">
                    <div class="card" data-toggle="sticky" data-sticky-offset="100">
                        <div class="card-header py-3">
                            <span class="h6">About Live Studies</span>
                        </div>
                        <div class="list-group list-group-flush">
                            <!--                            <a href="#section_1" data-scroll-to data-scroll-to-offset="100" class="list-group-item list-group-item-action d-flex justify-content-between">
                                                            <div>
                                                                <i class="far fa-desktop mr-2"></i>
                                                                <span>Introduction</span>
                                                            </div>
                                                            <div>
                                                                <i class="far fa-angle-right"></i>
                                                            </div>
                                                        </a>
                                                        <a href="#section_2" data-scroll-to data-scroll-to-offset="100" class="list-group-item list-group-item-action d-flex justify-content-between">
                                                            <div>
                                                                <i class="far fa-lock-alt mr-2"></i>
                                                                <span>How to Access</span>
                                                            </div>
                                                            <div>
                                                                <i class="far fa-angle-right"></i>
                                                            </div>
                                                        </a>
                                                        <a href="#section_3" data-scroll-to data-scroll-to-offset="100" class="list-group-item list-group-item-action d-flex justify-content-between">
                                                            <div>
                                                                <i class="far fa-user-secret mr-2"></i>
                                                                <span>How to Support this</span>
                                                            </div>
                                                            <div>
                                                                <i class="far fa-angle-right"></i>
                                                            </div>
                                                        </a>-->
                            <!--<a href="#section_4" data-scroll-to data-scroll-to-offset="100" class="list-group-item list-group-item-action d-flex justify-content-between">
                                <div>
                                    <i class="far fa-credit-card-blank mr-2"></i>
                                    <span>Pricing</span>
                                </div>
                                <div>
                                    <i class="far fa-angle-right"></i>
                                </div>
                            </a>-->
                            <!--                            <a href="#section_5" data-scroll-to data-scroll-to-offset="100" class="list-group-item list-group-item-action d-flex justify-content-between">
                                                            <div>
                                                                <i class="far fa-at mr-2"></i>
                                                                <span>Our Partners</span>
                                                            </div>
                                                            <div>
                                                                <i class="far fa-angle-right"></i>
                                                            </div>
                                                        </a>-->
                        </div>
                    </div>
                </div>
                <div class="col-lg-8 ml-lg-auto" id="section_1">
                    <div class="mb-md">
                        <h4 class="mb-4" >There are 9 major Features that help schools to deliver digital learning direct to students at home via ShuleSoft.</h4>
                        <div class="py-4 border-bottom">
                            <h5 class="mb-3">1. Live Studies</h5>
                            <p class=" mb-0">This allows schools to stream live videos to students based on their classes. Students can easily login with their ShuleSoft username and password and engage their teachers online with questions and reviews. <br/>
All videos streamed remains in the platform as recorded videos, thus allowing students to review them at any time. All videos are arranged in the form of syllabus topics, creating a room for students to clearly understand the course.</p>
                        </div>
                        <div class="py-4 border-bottom">
                            <h5 class="mb-3">2. Class Notes</h5>
                            <p class=" mb-0">Like live videos, class notes allow teachers to upload scanned class notes in the form of syllabus topics. Students can easily read notes online notes and participate by asking questions concerning the topic, where teachers are able to review and assist students.<br/>
Students are not able to download these notes unless the school decides to enable such an option. which further increase school privacy on their materials</p>
                        </div>
                        <div class="py-4 border-bottom">
                            <h5 class="mb-3">3. Online Exams</h5>
                            <p class=" mb-0">With online exams, teachers can easily prepare exams online, allocate time to accomplish such an exam, and schedule it for students to be able to perform. 
Students can easily perform exams online and ShuleSoft will monitor time automatically to close the session where time is due. ShuleSoft will further generate all necessary reports like grading, ranking, report cards etc
</p>
                        </div>
                        <div class="py-4 border-bottom">
                            <h5 class="mb-3">4. Online Discussion Forum</h5>
                            <p class=" mb-0">This allows students to ask different questions and get a response from other students. Teachers can also add questions and let student provide answers but the subject teacher only will be allowed to mark a correct answer
</p>
                        </div>
                        <div class="py-4 border-bottom">
                            <h5 class="mb-3">5. Home packages management</h5>
                            <p class=" mb-0">Teachers can easily upload different home packages and students/parents can be able to view or download, work on them and submit back to the system
A teacher can easily track who submitted and who does not and mostly, teachers can mark those assignments and all marks will be recorded in the system for further reporting purposes.
</p>
                        </div>

                        <div class="py-4 border-bottom">
                            <h5 class="mb-3">6. Accounts Management</h5>
                            <p class=" mb-0">This helps schools to set a special fees that parents may pay to enable students to study online via ShuleSoft. Parents can pay via Mobile Payments simply and money will be collected to school bank account instantly</p>
                        </div>

                        <div class="py-4 border-bottom">
                            <h5 class="mb-3">7. SMS and Emails communication</h5>
                            <p class=" mb-0">ShuleSoft provide FREE SMS and Emails module that will enable school to send SMS to parents, teachers and staff. ShuleSoft also provide automatic SMS feature to remind parents about different events like routine, school calender, student performance, etc. Parents can also reply SMS and admin will view replied SMS in the SMS inbox </p>
                        </div>

                        <div class="py-4 border-bottom">
                            <h5 class="mb-3">8. File hosting and Sharing</h5>
                            <p class=" mb-0">This allow schools to store different files and share files with staff members. School can decide to share different kind of files based on their needs including books, notes, lectures, assignment etc</p>
                        </div>

                        <div class="py-4 border-bottom">
                            <h5 class="mb-3">9. Private Messaging </h5>
                            <p class=" mb-0">This feature allows private message sharing among people who are using the system. Students can submit assignments privately with teachers, parents can easily engage teachers and sharing of private information becomes easy and effective</p>
                        </div>


                        <div class="mb-md" id="section_5">
                            <br/>
                            <br/>
                            <h4 class="mb-4" >Wishing to Join: No initial costs, just pay as you go </h4>
                            <div class="py-4 border-bottom">
                                <h5 class="mb-3"><a href="<?= url('join-now') ?>" class="btn btn-warning">Click here to Start using ShuleSoft</a></h5>
                                <p class=" mb-0"> Having any further question, call us or write an email to us
                                <ul>
                                    <li>Office : +255655406004 or +255754406004</li>
                                    <li>Email : sales@shulesoft.com</li>
                                </ul></p>
                            </div>

                            <div class="text-right py-4">
                                <a href="#section_1" data-scroll-to data-scroll-to-offset="100" class="text-dark text-sm font-weight-bold">Back to top<i class="far fa-long-arrow-alt-up ml-2"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
    </section>



</main>

@endsection