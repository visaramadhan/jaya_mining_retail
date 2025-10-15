<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Data Customer</title>
</head>
<body>
    <table border="1">
        <thead>
            <tr>
                <th>Nama Customer</th>
                <th>Alamat</th>
                <th>Tanggal Lahir</th>
                <th>Tipe Identitas</th>
                <th>No Identitas</th>
                <th>Email</th>
                <th>No HP</th>
                <th>Perusahaan</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($customer as $c)
                <tr>
                    <td> {{$c->nama_customer}} </td>
                    <td> {{$c->alamat_customer}} </td>
                    <td> {{$c->tgl_lahir}} </td>
                    <td> {{$c->tipe_identitas}} </td>
                    <td> &nbsp;{{$c->no_identitas}} </td>
                    <td> {{$c->email_customer}} </td>
                    <td> &nbsp;{{$c->no_hp_customer}} </td>
                    <td> {{$c->nama_perusahaan}} </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
