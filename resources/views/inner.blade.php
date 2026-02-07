<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

    <title>Inner Page</title>
</head>
<body>
    <h1>Welcome inner page, {{ Auth::user()->name }}</h1>
    <div class="container">
        <div class="row">
            <div class="col-6">
            <a href="{{ route('dashboard') }}" class="btn btn-primary mt-3 p-2">Back to Dashboard</a>
            <a href="{{ route('logout') }}" class="btn btn-danger mt-3 p-2" >Logout</a> 
            </div>   
        </div><br>
        <div class="col-6">
            @if(auth()->check())
                {{ auth()->user()->name }}
            @endif
        </div>

    </div>
</body>
</html>