<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

    <title>Dashboard</title>
</head>
<body>
    <h3>Welcome dashboard, {{ Auth::user()->name }}</h3>
    <div class="container">
        <div class="row">
            <div class="col-6">
                <a href="{{ route('inner') }}" class="btn btn-primary mt-3 p-2">Go to Inner Page</a>
                <a href="{{ route('logout') }}" class="btn btn-danger mt-3 p-2" >Logout</a>    
            </div>
        </div>

    </div>
</body>
</html>