@extends('beautymail::templates.ark')

@section('content')

    @include('beautymail::templates.ark.heading', [
		'heading' => 'Message from Demo Request Page ShuleSoft',
		'level' => 'h1'
	])

    @include('beautymail::templates.ark.contentStart')

    <p>Dear <b>Admin,</b><br></p>
    <p>You have a new message from ShuleSoft Demo Request page:</p>

    @include('beautymail::templates.ark.contentEnd')

    @include('beautymail::templates.ark.contentStart')

    <h4 class="secondary"><strong>Message from: </strong></h4>
    <p>{{$allData['name']}} | {{$allData['school_name']}} | {{$allData['school_name']}}</p>
    <h4 class="secondary"><strong>Email: </strong></h4>
    <p>{{$allData['email']}}</p>
    <h4 class="secondary"><strong>Address: </strong></h4>
    <p>{{$allData['address']}}</p>
    <h4 class="secondary"><strong>Message : </strong></h4>
    <p>{{$allData['message']}}</p>
    <p>Regards,</p>
    <p>ShuleSoft Support Team<br>
        Block 11, Bima Road Mikocheni B<br>
        https://www.shulesoft.co.tz/
    <h3><a href="https://www.shulesoft.africa"><img class="logo_retina" src="{{base_path('public/images/ShuleSoft-TM.png')}}" alt="ShuleSoft School Management System" width="130" height="44"></a></h3>
    </p>

    @include('beautymail::templates.ark.contentEnd')

@stop