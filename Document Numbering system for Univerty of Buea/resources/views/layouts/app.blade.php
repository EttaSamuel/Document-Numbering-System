<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>University of Buea Document Management System</title>
     @vite('resources/css/app.css')
</head>
<body class="bg-gray-100">
    <nav class="bg-white p-4 shadow">
        <div class="container mx-auto">
            <a href="{{ url('/')}}" class="text-lg font-semibold text-gray-800">Home</a>
            <a href="{{ url ('/documents')}}" class="ml-4 text-lg text-gray-600">Documents</a>
        </div>
    </nav>
    <div class="container mx-auto mt-6">
        @yield('content')
    </div>
    
</body>
</html>