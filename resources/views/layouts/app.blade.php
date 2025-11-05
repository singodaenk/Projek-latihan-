<!DOCTYPE html>
<html>
<head>
    <title>Portofolio - @yield('title')</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #ecf0f1;
            color: #333;
        }
    </style>
</head>
<body>
    <header style="background-color: #34495e; color: white; padding: 10px 0;">
        <h2 style="text-align:center; margin: 0;">My Web Rosyid kuy</h2>
    </header>
    
    @include('layouts.header')
    
    <div style="padding: 20px;">
        @yield('content')
    </div>
    
    @include('layouts.footer')
</body>
</html>