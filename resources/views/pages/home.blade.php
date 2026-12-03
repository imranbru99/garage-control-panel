@extends('layouts.app')
@section('title', 'Fieldbarn')
@section('meta_description', 'Oslo is where Fieldbarn put Garage Control Panel. The desk covers the sale, the work, the stock, and the staff rota.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Oslo · Automotive</p>
<h1>Garage Control Panel</h1>
<p>Oslo is where Fieldbarn put Garage Control Panel. The desk covers the sale, the work, the stock, and the staff rota.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Fieldbarn</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Fieldbarn keeps</h2>
<p class="lede">These six books are the operating record for Garage Control Panel. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Garage Control Panel</h3><p>Job card, Plate, Due, Quantity</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Garage Control Panel</h3><p>Account, Contact, Due, Handler</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Fieldbarn</h3><p>Currency, Approved, Issued, Due</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Oslo</h3><p>Station, Emergency contact, Language, Shift</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Garage Control Panel</h3><p>Supplier SKU, Pack quantity, Preferred, Supplier contact</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Fieldbarn</h3><p>Location, Follow up, Closed, Witness</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Fieldbarn Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@garage-control-panel.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@garage-control-panel.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
