@extends('website.layout')
@section('content')

<main>
   
    <section class="slice slice-lg mt-4">
        <div class="container">
            <div class="py-6">
            <div class="row">


<div class="col-sm-5">


    <div class="text-center">   
        <div class="col-sm-12">
            
                <h1 class="h3">Your school is already enrolled in our program, so we cannot proceed with your request.</h1>
                
                <p class="lead my-4">If you have more questions or need assistance, please     <a href="{{url('contact-us')}}" class="">Contact Us</a>. Thank you for your understanding.</p>
            </div>  </div>
     

    </div>
    <!-- /.row -->
<div class="col-sm-7">
<img alt="ShuleSoft school management system, Dar es Salaam, Tanzania, Africa Education Software" data-src="template/assets/img/svg/error.png" class="img-saturate lozad img-fluid" style="width: 300px;">
</div>
</div><!-- /col -->
            </div>
           
        </div>
    </section>

   

</main>

              



@endsection