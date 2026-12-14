
@extends('layouts.app')

@section('title','สร้างการ์ดอวยพร')

@section('content')

<style>
body {
    background: #f3f1eb;
}

.form-card {
    max-width: 480px;
    margin: 40px auto;
    padding: 40px 30px;
    background: #fffefa;
    border: 1px solid #e5dfd2;
    box-shadow: 0 15px 40px rgba(0,0,0,0.06);
    border-radius: 8px;
    color: #244333;
}

.form-card .subtitle {
    font-size: 11px;
    letter-spacing: 3px;
    color: #b69b60;
}

.form-card h1 {
    font-family: Georgia, serif;
    font-size: 42px;
    line-height: 1.3;
    margin: 25px 0 10px;
}

.form-card h1 span {
    color: #b69b60;
}

.form-card p {
    color: #888;
    font-size: 14px;
    margin-bottom: 25px;
}

.form-card label {
    display: block;
    margin: 18px 0 8px;
    font-size: 13px;
    color: #52685a;
}

.form-card input,
.form-card textarea {
    width: 100%;
    box-sizing: border-box;
    padding: 13px;
    border: 1px solid #e5e2d9;
    border-radius: 4px;
    background: #faf9f5;
    font-size: 14px;
    outline: none;
}

.form-card input:focus,
.form-card textarea:focus {
    border-color: #b69b60;
    background: white;
}

.form-card textarea {
    height: 110px;
    resize: vertical;
}

.form-card button {
    width: 100%;
    padding: 15px;
    margin-top: 25px;
    background: #244333;
    color: white;
    border: none;
    border-radius: 4px;
    font-size: 14px;
    cursor: pointer;
    transition: 0.3s;
}

.form-card button:hover {
    background: #b69b60;
}

.form-card .footer {
    text-align: center;
    font-size: 10px;
    letter-spacing: 2px;
    color: #aaa28f;
    margin-top: 30px;
}

@media (max-width: 520px) {
    .form-card {
        margin: 20px 12px;
        padding: 30px 22px;
    }
}
</style>

<div class="form-card">

    <div class="subtitle">NEW YEAR COLLECTION · 2027</div>

    <h1>Create a<br><span>Special Card.</span></h1>

    <p>ส่งต่อความสุขและความรู้สึกดี ๆ ให้คนสำคัญ</p>

    <form action="{{ route('card.index') }}" method="get">

        <label>TO / ส่งถึง</label>
        <input type="text" name="to"
            placeholder="ชื่อผู้รับ..." required>

        <label>FROM / จาก</label>
        <input type="text" name="from"
            placeholder="ชื่อผู้ส่ง..." required>

        <label>YOUR MESSAGE / คำอวยพร</label>
        <textarea name="wish"
            placeholder="เขียนคำอวยพรของคุณ..."
            required></textarea>

        <button type="submit">
            Create Your Card →
        </button>

    </form>

    <div class="footer">
        MAKE THIS YEAR MEMORABLE · 2027
    </div>

</div>

@endsection
