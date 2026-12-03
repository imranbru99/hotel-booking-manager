@extends('layouts.app')
@section('title', 'Hotel Booking Manager')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<h1>Six books</h1>
<p>Northmill\'s Hotel Booking Manager is the hospitality record: a customer, a job, a price, and the person who did the work.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Hotel Booking Manager</h3><p>Folio, Room, Checked in, Owner</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Hotel Booking Manager</h3><p>Guest, Folio, Nights, Owner</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Northmill</h3><p>Money record, Issued, Method, Money state</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Sydney</h3><p>Person, Hourly rate, Phone, Hired</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Hotel Booking Manager</h3><p>Supplier, Pack quantity, Last cost, Contract until</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Northmill</h3><p>Entry, Owner, Follow up, Cost impact</p></div></a></div>
</div></section>
@endsection
