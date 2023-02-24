@extends('website.layout')
@section('content')

<link href="https://demo.shulesoft.africa/public/assets/custom_gante.css" rel="stylesheet">
<link rel="stylesheet" href="https://demo.shulesoft.africa/public/assets/css/signature-pad.css">
<style>
    ul.timeline {
    list-style-type: none;
    position: relative;
}
ul.timeline:before {
    content: ' ';
    background: #d4d9df;
    display: inline-block;
    position: absolute;
    left: 29px;
    width: 2px;
    height: 100%;
    z-index: 400;
}
ul.timeline > li {
    margin: 20px 0;
    padding-left: 20px;
}
ul.timeline > li:before {
    content: ' ';
    background: white;
    display: inline-block;
    position: absolute;
    border-radius: 50%;
    border: 3px solid #22c0e8;
    left: 20px;
    width: 20px;
    height: 20px;
    z-index: 400;
}
</style>
<main>
   
       
 <section class="slice bg-gradient-primary pb-50">
    <div class="bg-overlay position-absolute"></div>
         <div class="container position-relative zindex-1 pt-3 pb-3">
          <div class="row  text-center align-content-center justify-content-between ">
           <div class="pt-5 position-absolute middle right-0 col-lg-6 col-xl-6 d-none d-lg-block">
            <!-- <img alt="ShuleSoft School Management System, Dar es Salaam, Tanzania, Africa Education Software" data-src="template/assets/img/svg/landing.svg" class="img-fluid lozad">
-             -->
            <div class="frame-laptop swiper-js-container">
                                <img alt="Image placeholder" src="template/assets/img/spotlight/macbook.svg" class="img-fluid">
                                <div class="frame-inner">
                                    <div class="swiper-container h-100">
                                         <div class="swiper-wrapper">
                                             <div class="swiper-slide">
                                                <div class="bg-img-holder top-0 right-0 col-12" data-bg-size="cover">
                                                    <img alt="Image placeholder" src="template/assets/img/backgrounds/webinar.png">
                                                </div>                                             </div>
                                           
                                           
                                        </div>
                                    </div>
                                </div>
                            </div>         </div>  
          <div class="col-12 col-md-7 pr-md-5 text-left align-self-center mt-4 "> 
             <h1 class="mb-4 text-white font-weight-bold  "><strong>Back to School ShuleSoft Training</strong></h1>
            <!-- <h1 class="mb-4 text-white font-weight-bold  "><strong>ShuleSoft Events</strong></h1> -->
              
             <p class="lead text-white" style="font-size: 20px;" ><i class="fa fa-calendar"></i> 11th - 14th January 2022</p>
            <div class="mt-5">
                          
                      
                          <a href="https://admin.shulesoft.africa/register" class="btn btn-white buttn btn-circle btn-translate--hover btn-icon  d-xl-inline-block scroll-me mr-6">
                          <span class="btn-inner--text">Register Now</span>
                          <span class="btn-inner--icon"> <i class="far fa-edit"></i></span>
                          </a>
                         
                      </div>
             
            
            </div>
          
          </div>
                                      
                            <!-- Column -->

                          

                </div>
            </div>
        </div>

   </section>

   <section class="slice  pb-50">
   <div class="container mt-5 mb-5">
	<div class="row">
		<div class="col-md-6">
			<h4>Training Event</h4>
			<ul class="timeline">
				<li>
					<a>User Management</a>
					<a  class="float-right">11 January, 2022</a>
					<p>how to add users,  Setting permissions , Student promotions etc</p>
				</li>
				<li>
					<a >Academic Management</a>
					<a  class="float-right">13 January, 2022</a>
					<p>setting exams, allocate exams & subjects,  routines, adding marks , publish results etc</p>
				</li>
				<li>
					<a>Account Management</a>
					<a class="float-right">14 January, 2022</a>
					<p>create invoices,  expenses management,  inventory and payroll</p>
				</li>
			</ul>
		</div>
	</div>
</div>
   </section>

 </main>
@endsection