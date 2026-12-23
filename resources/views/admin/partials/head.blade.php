<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<meta name="description" content="Incognito property management admin dashboard">
<meta name="keywords" content="Incognito, property management, real estate, admin dashboard">

<meta name="csrf-token" content="{{ csrf_token() }}">

<title> @yield('title')</title>

<link rel="shortcut icon" href="{{asset('backend/assets/images/favicon.ico')}}" type="image/x-icon">

<link rel="stylesheet" href="{{asset('backend/node_modules/flag-icon-css/css/flag-icon.min.css')}}">
<link rel="stylesheet" href="{{asset('backend/vendors/gaxon-icon/styles.css')}}">

<link rel="stylesheet" href="{{asset('backend/node_modules/perfect-scrollbar/css/perfect-scrollbar.css')}}">

@vite('resources/css/admin.css')

<link rel="stylesheet" href="{{ asset('backend/assets/css/custom/select2.min.css') }}" >

<link href="{{asset('backend/node_modules/summernote/dist/summernote-bs4.css')}}" rel="stylesheet">

@vite('resources/css/admin-custom.css')

<link href="{{asset('common/css/font-awesome-4.7.0/css/font-awesome.min.css')}}" rel="stylesheet">

@vite('resources/css/admin-datatables.css')

<link href="https://cdn.datatables.net/select/1.3.0/css/select.dataTables.min.css" rel="stylesheet">


<link href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700,800&display=swap" rel="stylesheet">

@livewireStyles
