<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>@yield('title', 'البيضة الذكية')</title>
    <link rel="icon" href="images/fav.png" type="image/png" />
    <link rel="stylesheet" href="css/line-awesome.min.css" />
    <link rel="stylesheet" href="css/bootstrap.css" />
    <link rel="stylesheet" href="css/bootstrap-rtl.min.css" />
    <link rel="stylesheet" href="css/fonts.css" />
    <link rel="stylesheet" href="css/animate.css" />
    <link rel="stylesheet" href="css/style.css" />
    @stack('styles')
</head>
<body class="@yield('body_class')">
    <div class="preloader">
        <div class="progress">
            <div class="progress-bar"></div>
        </div>
    </div>

    @yield('header')

    @yield('content')

    <script>
        function togglePassword() {
            var x = document.getElementById("pass");
            var eyeSlash = document.getElementById("eye-slash");
            var eye = document.getElementById("eye");
            if (!x) { return; }
            if (x.type === "password") {
                x.type = "text";
                if (eyeSlash) eyeSlash.style.display = "none";
                if (eye) eye.style.display = "block";
            } else {
                x.type = "password";
                if (eyeSlash) eyeSlash.style.display = "block";
                if (eye) eye.style.display = "none";
            }
        }
        function togglePassword2() {
            var x = document.getElementById("pass-2");
            var eyeSlash = document.getElementById("eye-slash-2");
            var eye = document.getElementById("eye-2");
            if (!x) { return; }
            if (x.type === "password") {
                x.type = "text";
                if (eyeSlash) eyeSlash.style.display = "none";
                if (eye) eye.style.display = "block";
            } else {
                x.type = "password";
                if (eyeSlash) eyeSlash.style.display = "block";
                if (eye) eye.style.display = "none";
            }
        }
    </script>
    <script src="js/jquery-2.1.1.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/wow.min.js"></script>
    <script src="js/script.js"></script>
    @stack('scripts')
</body>
</html>
