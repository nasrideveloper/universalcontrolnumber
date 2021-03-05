@extends('website.layout')
@section('content')
<?php
function form_error($errors, $tag) {
    if ($errors != null && $errors->has($tag)) {
        return '<span class="label text-danger">'.$errors->first($tag).'</span>';
    }
}
?>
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

                    <form action="#" method="post">
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label >Name</label>
                                <input type="text" name="name" required="" class="form-control" value="{{old('name')}}"  placeholder="Full name">
                                <span class="control-label">
                                <?php echo form_error($errors, 'name'); ?>
                            </span>
                            </div>
                            
                            <div class="form-group col-md-6">
                                <label>Your Field</label>
                                <select id="inputState" name="field_of_study" class="form-control" required="">
                                    <option selected>Choose...</option>
                                    <?php
                                    $field_of_studys = DB::select('select distinct field_of_study from admin.applicants where field_of_study is not null');
                                    foreach ($field_of_studys as $field_of_study) {
                                        ?>
                                    <option <?= old('field_of_study')==$field_of_study->field_of_study ? 'selected':'' ?>  value="<?= $field_of_study->field_of_study ?>"><?= $field_of_study->field_of_study ?></option>
                                    <?php }
                                    ?>

                                </select>
                                 <span class="control-label">
                                <?php echo form_error($errors, 'field_of_study'); ?>
                            </span>
                            </div>
                           
                        </div>
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label >Phone Number</label>
                                <input type="text" name="phone"  value="{{old('phone')}}"  class="form-control" required=""  placeholder="phone number">
                                <span class="control-label">
                                    <?php echo form_error($errors, 'phone'); ?>
                                </span>
                            </div>
                            <div class="form-group col-md-6">
                                <label>Email</label>
                                <input type="email" name="email"  value="{{old('email')}}"  required="" class="form-control"  placeholder="email">
                                <span class="control-label">
                                    <?php echo form_error($errors, 'email'); ?>
                                </span>
                            </div>

                        </div>


                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="inputCity">City</label>
                                <input type="text" name="current_location"  value="{{old('current_location')}}"  required="" class="form-control" id="inputCity">
                            </div>
                            <div class="form-group col-md-6">
                                <label for="inputState">Country</label>
                                <select id="inputState" name="country_id" class="form-control">
                                    <option selected>Choose...</option>
                                    <?php
                                    $countries = DB::table('constant.refer_countries')->get();
                                    foreach ($countries as $country) {
                                        ?>
                                        <option <?= old('country_id')==$country->id? 'selected':'' ?> value="<?= $country->id ?>"><?= $country->country ?></option>
                                    <?php }
                                    ?>

                                </select>
                            </div>
                            <span class="control-label">
                                <?php echo form_error($errors, 'country_id'); ?>
                            </span>

                        </div>

                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label >Your best Type</label>
                                <select id="inputState" name="applicant_type" class="form-control">
                                    <option selected>Choose...</option>
                                    <?php
                                    $types = DB::select('select distinct applicant_type from admin.applicants where applicant_type is not null');
                                    foreach ($types as $type) {
                                        ?>
                                        <option  <?= old('applicant_type')==$type->applicant_type? 'selected':'' ?> value="<?= $type->applicant_type ?>"><?= $type->applicant_type ?></option>
                                    <?php }
                                    ?>

                                </select>
                                <span class="control-label">
                                    <?php echo form_error($errors, 'applicant_type'); ?>
                                </span>
                            </div>
                            <div class="form-group col-md-6">
                                <label>How did you hear about us</label>
                                <select id="inputState" name="source" class="form-control">
                                    <option selected>Choose...</option>
                                    <?php
                                    $sources = DB::select('select distinct source from admin.applicants where source is not null');
                                    foreach ($sources as $source) {
                                        ?>
                                        <option  <?= old('source')==$source->source? 'selected':'' ?> value="<?= $source->source ?>"><?= $source->source ?></option>
                                    <?php }
                                    ?>

                                </select>
                                <span class="control-label">
                                    <?php echo form_error($errors, 'source'); ?>
                                </span>
                            </div>
                        </div>
                        <?= csrf_field() ?>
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