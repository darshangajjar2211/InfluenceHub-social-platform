<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'InfluenceHub - #1 Influencer Marketplace')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        indigo: {
                            500: '#6366f1',
                            600: '#4f46e5',
                        },
                        pink: {
                            500: '#ec4899',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="{{ isset($isDashboard) && $isDashboard ? 'bg-slate-50 text-slate-800 flex h-screen overflow-hidden' : 'bg-slate-50 font-inter text-slate-800 antialiased selection:bg-indigo-500 selection:text-white' }}">

    <!-- Navbar -->
    @if(!isset($hideHeader) || !$hideHeader)
        @include('website.layouts.header')
    @endif

    @yield('content')

    @if(!isset($hideFooter) || !$hideFooter)
        @include('website.layouts.footer')
    @endif

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @if(session('error'))
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Access Denied',
            text: '{{ session('error') }}',
            confirmButtonColor: '#4f46e5',
            backdrop: `rgba(0,0,0,0.4)`
        });
    </script>
    @endif
    
    <!-- Hand Gesture Tracking Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/@mediapipe/camera_utils/camera_utils.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/@mediapipe/control_utils/control_utils.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/@mediapipe/drawing_utils/drawing_utils.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/@mediapipe/hands/hands.js" crossorigin="anonymous"></script>
    <script src="{{ asset('js/hand_gesture.js') }}"></script>
</body>
</html>
