<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login {{ $title ?? config('app.name') }}</title>
    @include('components.layouts.style')
    @include('components.layouts.script')
    @php
        $x = App\Models\Setting::where('id', 1)->first();
        if ($x) {
            $background = 'storage/' . $x->logo_login;
        } else {
            $background = '';
        }
    @endphp

    <style>
        body {
            background-image: url({{ $background }});
            background-size: cover;
            background-position: center center;
            background-attachment: fixed;
            height: 100%;
        }
    </style>
</head>

<body class="hold-transition login-page">
    <div class="login-box">
        {{ $slot }}
    </div>
    <script>
        document.addEventListener("swal", event => {
            Swal.fire({
                icon: event.detail[0].icon,
                title: event.detail[0].title,
                text: event.detail[0].text,
            });
        });
    </script>
</body>

</html>
