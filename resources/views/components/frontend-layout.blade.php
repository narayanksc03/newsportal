<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Newsportal</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    {{-- after creating frontend folder in public folder inside frontend create style.css  --}}
    <link rel="stylesheet" href="{{ asset('frontend/style.css') }}">
    {{-- download fontawasome from https://fontawesome.com/download and paste on the project/public/ folder --}}
    <link rel="stylesheet" href="{{ asset('fontawesome/css/all.min.css') }}">

</head>

<body >
    <x-frontend-header/>

    <main>
        {{"$slot"}}
    </main>


    <x-frontend-footer/>


</body>
</html>
