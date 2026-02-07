<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <title>Document</title>
</head>
<body>
     <div class="container">
        <div class="card">
            <h2 class="card-header text-center b-3">Register Form</h2>

            <div class="card-body">
                <form action="{{ route('registerSave') }}" method="post" enctype="multipart/form-data" > 
                    @csrf
                    <div class="mb-3">
                        <label for="formGroupExampleInput" class="form-label">Name</label>
                        <input type="text" name="name" value='' class="form-control" id="formGroupExampleInput" placeholder="Enter Full Name">    
                    </div>                
                    <div class="mb-3">
                        <label for="formGroupExampleInput2" class="form-label">Email</label>
                        <input type="email" name="email" value='' class="form-control" id="formGroupExampleInput2" placeholder="Enter Email">      
                    </div>             
                    <div class="mb-3">
                        <label for="formGroupExampleInput2" class="form-label">Password</label>
                        <input type="password" name="password" value='' class="form-control" id="formGroupExampleInput2" placeholder="Enter Password">
                    </div>

                    <div class="mb-3">
                        <label for="formGroupExampleInput2" class="form-label">Confirm Password</label>
                        <input type="password" name="password_confirmation" value='' class="form-control" id="formGroupExampleInput2" placeholder="Confirm Password">
                    </div>
                    <div class="mb-3">
                      <button type="submit" class="btn btn-primary">Register</button>
                      &nbsp; &nbsp;
                      <a href="/" class="btn btn-secondary">Back</a>
                    </div>
                
                </form>
            </div>
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>