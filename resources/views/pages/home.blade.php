@extends('layouts.app')
@section('title', 'Northmill')
@section('meta_description', 'Northmill\'s Hotel Booking Manager is the hospitality record: a customer, a job, a price, and the person who did the work.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Sydney · Hospitality</p>
<h1>Hotel Booking Manager</h1>
<p>Northmill\'s Hotel Booking Manager is the hospitality record: a customer, a job, a price, and the person who did the work.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Northmill</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Northmill keeps</h2>
<p class="lede">These six books are the operating record for Hotel Booking Manager. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Hotel Booking Manager</h3><p>Folio, Room, Checked in, Owner</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Hotel Booking Manager</h3><p>Guest, Folio, Nights, Owner</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Northmill</h3><p>Money record, Issued, Method, Money state</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Sydney</h3><p>Person, Hourly rate, Phone, Hired</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Hotel Booking Manager</h3><p>Supplier, Pack quantity, Last cost, Contract until</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Northmill</h3><p>Entry, Owner, Follow up, Cost impact</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Northmill Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@hotel-booking-manager.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@hotel-booking-manager.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
