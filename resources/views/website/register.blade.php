@extends('website.layout')
@section('content')
<section class="slice bg-gradient-primary pb-50">
        <div class="container pt-lg">
            <div class="row">
      
            <div class="col-12 col-md-5 col-lg-6 order-md-2 text-center">
                    <!-- Image -->
                    <figure class="w-100">
                        <img alt="Image placeholder" src="{{url('public/images/shulesoft_pattern.svg')}}" class="img-fluid mw-md-120" style="opacity:0.8">
                    </figure>
                </div>
                <div class="col-12 col-md-7 col-lg-6 order-md-1 pr-md-5">
                    <!-- Heading -->
                    <h3 class="display-6 text-center text-md-left mb-3 text-white">
                    <span class="display-4 font-weight-light"> Apply to become a ShuleSoft Associate</span>
                         
                    </h3>
                   
                </div>
      
               
            </div>
        </div>
    </section>
    <section class="slice slice-lg">
        <div class="container">
            <div class="py-6">
                <div class="row row-grid justify-content-between align-items-center">
                    <div class="col-lg-5 order-lg-2">
                       
                    <form>
  <div class="form-row">
    <div class="form-group col-md-6">
      <label >First Name</label>
      <input type="text" class="form-control"  placeholder="first name">
    </div>
    <div class="form-group col-md-6">
      <label>Last Name</label>
      <input type="text" class="form-control"  placeholder="last name">
    </div>
  </div>
  <div class="form-row">
    <div class="form-group col-md-6">
      <label >Phone Number</label>
      <input type="text" class="form-control"  placeholder="phone number">
    </div>
    <div class="form-group col-md-6">
      <label>Email</label>
      <input type="text" class="form-control"  placeholder="email">
    </div>
  </div>
 
  
  <div class="form-row">
    <div class="form-group col-md-6">
      <label for="inputCity">City</label>
      <input type="text" class="form-control" id="inputCity">
    </div>
    <div class="form-group col-md-6">
      <label for="inputState">Country</label>
      <select id="inputState" class="form-control">
        <option selected>Choose...</option>
        <option>...</option>
      </select>
    </div>
    
  </div>
  
  <div class="form-row">
    <div class="form-group col-md-6">
      <label >Interests</label>
      <input type="text" class="form-control"  placeholder="interests">
    </div>
    <div class="form-group col-md-6">
      <label>How did you hear about us</label>
      <input type="text" class="form-control"  placeholder="about">
    </div>
  </div>
  <button type="submit" class="btn btn-primary">Submit</button>
</form> 
                      
                    </div>
                    <div class="col-lg-6 order-lg-1">
                        <div class="card mb-0 mr-lg-5">
           
                            <div class="card-body p-2">
                                <img alt="Image placeholder" src="{{url('public/images/happy.svg')}}" class="img-fluid shadow rounded">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
           
        </div>
    </section>
    
    @endsection