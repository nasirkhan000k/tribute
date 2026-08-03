<!DOCTYPE html>
<html lang="hi">

<head>

<meta charset="UTF-8">

<style>

body{
    margin:0;
    padding:0;
    font-family: DejaVu Sans, sans-serif;
}

.certificate{
    position:relative;
    width:1123px;
    height:794px;
}

.bg{
    position:absolute;
    top:0;
    left:0;
    width:1123px;
    height:794px;
}

.name{
    position:absolute;
    top:470px;
    left:0;
    width:100%;
    text-align:center;
    font-size:42px;
    font-weight:bold;
    color:#4d2a16;
}

.location{
    position:absolute;
    top:525px;
    left:0;
    width:100%;
    text-align:center;
    font-size:24px;
    color:#333;
}

.date{
    position:absolute;
    left:90px;
    bottom:55px;
    font-size:20px;
    color:#222;
}

</style>

</head>

<body>

<div class="certificate">

    <img class="bg" src="{{ public_path('images/certificate-template.jpg') }}">

    <div class="name">
        {{ $tribute->name }}
    </div>

    <div class="location">
        {{ $tribute->location }}
    </div>

    <div class="date">
        {{ \Carbon\Carbon::parse($tribute->created_at)->format('d-m-Y') }}
    </div>

</div>

</body>
</html>