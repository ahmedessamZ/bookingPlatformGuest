<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link href="https://fonts.googleapis.com/css?family=Lato:300" rel="stylesheet">
</head>

<body style="font-family: 'Lato', sans-serif; background-color: #f4f4f4;">
<div style="margin: 0 auto;">

    <div style=" padding: 0px 24px 27px 57px; clear: both;">
        <div style="text-align:left;">
            <img src="{{ asset('assets/frontend/icons/Booking-L.png') }}" style="height: 120px;  margin:27px auto 0px auto">
        </div>
        <div style="width: 100%; display: block">

            <h2 style="white-space: pre-line; line-height: 1.8; color:#2c373a;margin: 0px auto 40px auto;">
            </h2>
            <p style="color:#2c373a;">
            </p>
            <p style="color:#2c373a;">
                <a href="{{ $experience->url }}">{{ $experience->title_en }}</a>
            </p>
            <p style="color:#2c373a">
                {{ $experience->description_en }}
            </p>

        </div>

        <h2 style="display: block; text-align: left; font-size: 15px; font-weight: normal; color: #2c373a">
            {{ date('Y') }} {{ config('app.name') }}</h2>
    </div>
</div>
</body>
</html>
