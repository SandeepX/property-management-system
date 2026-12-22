<!-- Meta tags -->
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<meta name="description" content="Incognito property management admin dashboard">
<meta name="keywords" content="Incognito, property management, real estate, admin dashboard">

<meta name="csrf-token" content="{{ csrf_token() }}">
<!-- /meta tags -->

<title> @yield('title')</title>

<!-- Site favicon -->
<link rel="shortcut icon" href="{{asset('backend/assets/images/favicon.ico')}}" type="image/x-icon">
<!-- /site favicon -->

<!-- Font Icon Styles -->
<link rel="stylesheet" href="{{asset('backend/node_modules/flag-icon-css/css/flag-icon.min.css')}}">
<link rel="stylesheet" href="{{asset('backend/vendors/gaxon-icon/styles.css')}}">
<!-- /font icon Styles -->

<!-- Perfect Scrollbar stylesheet -->
<link rel="stylesheet" href="{{asset('backend/node_modules/perfect-scrollbar/css/perfect-scrollbar.css')}}">
<!-- /perfect scrollbar stylesheet -->

<!-- Load Styles -->
@vite('resources/css/admin.css')
<!-- /load styles -->

<!-- multiple select CSS -->
<link rel="stylesheet" href="{{ asset('backend/assets/css/custom/select2.min.css') }}" >

<!-- Summernote CSS -->
<link href="{{asset('backend/node_modules/summernote/dist/summernote-bs4.css')}}" rel="stylesheet">

<!--custom css-->
@vite('resources/css/admin-custom.css')

<!--font-awesome-->
<link href="{{asset('common/css/font-awesome-4.7.0/css/font-awesome.min.css')}}" rel="stylesheet">

<!-- Load Styles -->    <!-- Data table stylesheet -->
@vite('resources/css/admin-datatables.css')

<link href="https://cdn.datatables.net/select/1.3.0/css/select.dataTables.min.css" rel="stylesheet">
<!-- /data table stylesheet -->


<link href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700,800&display=swap" rel="stylesheet">
<!--drag and drop-->{{--
<link rel="stylesheet" href="{{asset('backend/node_modules/dropzone/dist/min/dropzone.min.css')}}">
--}}

@livewireStyles
