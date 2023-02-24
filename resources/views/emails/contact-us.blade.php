@extends('beautymail::templates.ark')

@section('content')

    @include('beautymail::templates.ark.heading', [
		'heading' => 'Message from Contact us Page ShuleSoft',
		'level' => 'h1'
	])

    @include('beautymail::templates.ark.contentStart')

    <p>Dear <b>Admin,</b><br></p>
    <p>You have a new message from ShuleSoft Contact us page:</p>

    @include('beautymail::templates.ark.contentEnd')

    @include('beautymail::templates.ark.contentStart')

    <h4 class="secondary"><strong>Message from: </strong></h4>
    <p>{{$allData['name']}}</p>
    <h4 class="secondary"><strong>Email: </strong></h4>
    <p>{{$allData['email']}}</p>
       <h4 class="secondary"><strong>Phone: </strong></h4>
    <p>{{$allData['phone']}}</p>
    <h4 class="secondary"><strong>Message : </strong></h4>
    <p>{{$allData['message']}}</p>
    <p>Regards,</p><br>
    <p>ShuleSoft Support Team<br>
        Block 11, Bima Road Mikocheni B<br>
        https://www.shulesoft.co.tz/
    <h3><a href="https://www.shulesoft.africa"><img class="logo_retina" src="{{base_path('public/images/ShuleSoft-TM.png')}}" alt="ShuleSoft School Manamgement System" width="130" height="44"></a></h3>
    </p>

    @include('beautymail::templates.ark.contentEnd')

@stop