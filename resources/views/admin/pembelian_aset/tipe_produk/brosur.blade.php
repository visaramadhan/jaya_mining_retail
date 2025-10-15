<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Brosur</title>
    <style>
        @page {
            margin: 0px;
        }
        body {
            margin: 0;
            padding: 0;
        }
        img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: contain;
        }
    </style>
</head>
<body>
    @for($i = 1; $i <= count($images); $i++)
        <img src="{{ public_path('storage/brosur_produk/' . 'brosur_' . $i . '.jpg') }}" />
    @endfor
</body>
</html>
