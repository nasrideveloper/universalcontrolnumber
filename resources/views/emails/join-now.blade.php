@extends('beautymail::templates.ark')

@section('content')

    @include('beautymail::templates.ark.heading', [
		'heading' => 'Message from Join ShuleSoft Page',
		'level' => 'h1'
	])

    @include('beautymail::templates.ark.contentStart')

    <p>Dear <b>Admin,</b><br></p>
    <p>You have a new message from Join ShuleSoft page:</p>

    @include('beautymail::templates.ark.contentEnd')

    @include('beautymail::templates.ark.contentStart')

    <h4 class="secondary"><strong>Message from: </strong></h4>
    <p>{{$allData['name']}} - ({{$allData['phone']}}) | {{$allData['school_name']}}</p>
    <h4 class="secondary"><strong>Email: </strong></h4>
    <p>{{$allData['email']}}</p>
    <h4 class="secondary"><strong>Address: </strong></h4>
    <p>{{$allData['address']}}</p>
    <h4 class="secondary"><strong>School Type : </strong></h4>
    <p>{{$allData['school_type']}}</p>
    <h4 class="secondary"><strong>School Level : </strong></h4>
    <p>{{$allData['school_level']}}</p>
    <h4 class="secondary"><strong>School Registration Number : </strong></h4>
    <p>{{$allData['registration_number']}}</p>
    <h4 class="secondary"><strong>Number of Students : </strong></h4>
    <p>{{$allData['students_number']}}</p>
    <p>Regards,</p>
    <p>ShuleSoft Support Team<br>
        Block 11, Bima Road Mikocheni B<br>
        https://www.shulesoft.co.tz/
    <h3><a href="https://www.shulesoft.africa"><img class="logo_retina" src="https://www.shulesoft.africa/images/ShuleSoft-TM.png" alt="ShuleSoft School Management System" width="130" height="44"></a></h3>
    </p>

    @include('beautymail::templates.ark.contentEnd')

@stop