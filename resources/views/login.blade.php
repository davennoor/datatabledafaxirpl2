<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">    
<title>Login</title>
</head>
<body>
    @include('template.nav')
    <h1 style="color: navy">Ini Login</h1>
    <div class="container mt-5">
        <form action="{{ route('postlogin') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="inputemail" class="form-label">Email</label>
                <input type="email" class="form-control" name="email" id="inputemail" placeholder="Isi Email" required>
            </div>
            <div class="mb-3">
                <label for="inputpassword" class="form-label">Password</label>
                <input type="number" name="password" class="form-control" id="inputpassword" placeholder="Isi Email" required>
                {{-- @if (Session::has('info'))                   
                   <div><span style="color: red">{{ Session::get('info') }}</span></div>                   
                @endif --}}
            </div>
            <button class="btn btn-primary">Login</button>
        </form>
    </div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>
</html>