@extends('layouts.app')
@section('title', 'Cleardock')
@section('meta_description', 'Cleardock in Bangkok: For wholesale in Bangkok, Cleardock uses Route Planner Wholesale instead of a notebook, a spreadsheet, and a separate till.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Bangkok · Wholesale</p>
<h1>Route Planner Wholesale</h1>
<p>Cleardock in Bangkok: For wholesale in Bangkok, Cleardock uses Route Planner Wholesale instead of a notebook, a spreadsheet, and a separate till.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Cleardock</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Cleardock keeps</h2>
<p class="lede">These six books are the operating record for Route Planner Wholesale. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Route Planner Wholesale</h3><p>Order number, Account, Location, Quantity</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Route Planner Wholesale</h3><p>Account, Contact, Location, Window start</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Cleardock</h3><p>Reference, Chase on, Approved, Money note</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Bangkok</h3><p>Phone, Hired, Station, Emergency contact</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Route Planner Wholesale</h3><p>Supplier contact, Quality ok, Ships from, Pack quantity</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Cleardock</h3><p>Owner, Follow up, Closed, What happened</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Cleardock Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@route-planner-wholesale.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@route-planner-wholesale.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
