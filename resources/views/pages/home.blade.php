@extends('layouts.app')
@section('title', 'Sableroom')
@section('meta_description', 'Sableroom keeps Education Forecasting on one screen so a education team in Doha can see jobs, stock, and cash together.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Doha · Education</p>
<h1>Education Forecasting</h1>
<p>Sableroom keeps Education Forecasting on one screen so a education team in Doha can see jobs, stock, and cash together.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Sableroom</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Sableroom keeps</h2>
<p class="lede">These six books are the operating record for Education Forecasting. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Education Forecasting</h3><p>Learner code, Course, Session date, Owner</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Education Forecasting</h3><p>Learner, Guardian, Attendance, Learner note</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Sableroom</h3><p>Reference, Chase on, Late fee, Due</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Doha</h3><p>Phone, Hired, Hours this week, Active</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Education Forecasting</h3><p>Ships from, Tax number, Currency, Last cost</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Sableroom</h3><p>Location, Closed, Severity, Witness</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Sableroom Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@education-forecasting.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@education-forecasting.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
