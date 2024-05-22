<!DOCTYPE html>
<html lang="zxx">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta content="" name="description">
    <meta content="" name="keywords">
    <!-- Mobile Specific Metas -->
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <meta name="HandheldFriendly" content="true">
    <meta content="telephone=no" name="format-detection">
    <title>@yield('title')</title>
    <!-- Favicon -->
    <link rel="apple-touch-icon" sizes="180x180"
        href="{{ url('template/assets/img/backgrounds/apple-touch-icon.png') }}">
    <link rel="icon" type="image/png" sizes="32x32"
        href="{{ url('template/assets/img/backgrounds/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16"
        href="{{ url('template/assets/img/backgrounds/favicon-16x16.png') }}">
    <!-- Google Fonts -->
    <link
        href="https://fonts.googleapis.com/css?family=Montserrat:300,400,500,600,700,900%7CShare+Tech+Mono%7CSpace+Mono"
        rel="stylesheet">
    <!-- Custom CSS -->
    <link href="{{ asset('public/css/static/css/main.css') }}" rel="stylesheet" type="text/css">
    <!-- END Custom CSS -->
</head>

<body>
    <div class="full-bradiusalls">
        <span class="bradius2"></span>
        <span class="bradius3"></span>
        <span class="bradius4"></span>
        <span class="bradius5"></span>
        <span class="bradius6"></span>
        <span class="bradius7"></span>
        <span class="bradius8"></span>
        <span class="bradius9"></span>
        <span class="bradius10"></span>
        <span class="bradius11"></span>
        <span class="bradius12"></span>
        <span class="bradius13"></span>
        <span class="bradius14"></span>
        <span class="bradius15"></span>
        <span class="bradius16"></span>
        <span class="bradius17"></span>
        <span class="bradius18"></span>
        <span class="bradius19"></span>
        <span class="bradius20"></span>
    </div>
    <section class="error">
        <!-- Content -->
        <div class="error__content">
            <div class="error__message message">
                <h1 class="message__title">@yield('code')</h1>
                <p class="message__text">@yield('message')
                </p>
            </div>
            <div class="error__nav e-nav">
                <a href="{{ url('/') }}" class="e-nav__link"></a>
            </div>
        </div>
    </section>
</body>

</html>
