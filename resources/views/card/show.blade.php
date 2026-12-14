
@extends('layouts.app')

@section('title','การ์ดถึง ' . $to)

@section('content')

<style>
body {
    background: #f3f1eb;
}

.newyear-card {
    max-width: 480px;
    margin: 50px auto;
    padding: 45px 30px;
    background: #fffefa;
    border: 1px solid #e5dfd2;
    box-shadow: 0 15px 40px rgba(0,0,0,0.06);
    text-align: center;
    border-radius: 8px;
    color: #244333;
}

.newyear-card .year {
    font-family: Georgia, serif;
    font-size: 75px;
    color: #244333;
    margin: 20px 0;
}

.newyear-card .subtitle {
    color: #b69b60;
    letter-spacing: 4px;
    font-size: 12px;
}

.newyear-card h1 {
    font-size: 30px;
    margin: 25px 0;
}

.newyear-card .wish {
    background: #f7f5ef;
    padding: 25px 15px;
    line-height: 2;
    color: #666;
    border-left: 3px solid #b69b60;
    margin: 25px 0;
}

.newyear-card .from {
    color: #8d825f;
    margin: 25px 0;
}

.newyear-card a {
    display: inline-block;
    padding: 12px 25px;
    background: #244333;
    color: white;
    text-decoration: none;
    border-radius: 4px;
    transition: 0.3s;
}

.newyear-card a:hover {
    background: #b69b60;
}

.newyear-card .footer {
    margin-top: 35px;
    font-size: 10px;
    letter-spacing: 3px;
    color: #aaa28f;
}
</style>

<div class="newyear-card">

    <div class="subtitle">A SPECIAL GREETING</div>

    <div class="year">2027</div>

    <div class="subtitle">HAPPY NEW YEAR</div>

    <h1>ถึง {{ $to }}</h1>

    <div class="wish">
        {{ $wish }}
    </div>

    <div class="from">
        WITH BEST WISHES<br>
        <strong>{{ $from }}</strong>
    </div>

    <a href="{{ route('card.index') }}">
        Create New Card →
    </a>

    <div class="footer">
        A NEW YEAR · A NEW BEGINNING
    </div>

</div>

@endsection
