<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
<link href="https://cdn.datatables.net/2.3.7/css/dataTables.dataTables.css" rel="stylesheet"> 
<script src="https://code.jquery.com/jquery-3.7.1.js"></script>  
<script src="https://cdn.datatables.net/2.3.7/js/dataTables.js"></script>
<title>Home</title>
</head>
<body>
    @include('template.nav')
        @if (Session::has('info'))                   
            <div><span style="color: red">{{ Session::get('info') }}</span></div>                   
        @endif
    <div class="container mt-5">
    <div class="text-start mb-3">
    <a href="{{ route('tampiltambahproduk') }}" class="btn-success p-3">Tambah</a>
    <table id="example" class="table table-bordered text-center" style="width:100%">
        <thead>
            <tr>
                <th class="text-center">No</th>
                <th class="text-center">Foto</th>
                <th class="text-center">Name</th>
                <th class="text-center">Harga</th>
                <th class="text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($data as $item)
            <tr>
                <td class="align-middle">{{ $loop->iteration }}</td>
                <td class="align-middle"><img style="width: 100px; height: 100px" src="{{asset('storage/' . $item->foto) }}"></td>
                <td class="align-middle">{{ $item->name }}</td>
                <td class="align-middle">Rp.{{ $item->harga }}</td>
                <td>
                    <a class="btn btn-primary align-middle" href="{{ route('edit',$item->id) }}">Edit</a>
                    <a class="btn btn-danger align-middle" href="{{ route('hapus',$item->id ) }}" onclick="return confirm('Yakin Ingin Hapus?')">Hapus</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
</div>

<script>
new DataTable('#example');
</script>
</body>
</html>