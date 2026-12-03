@extends('layouts.app')
@section('title', 'Brightforge')
@section('meta_description', 'Oslo is where Brightforge put Energy Consumption Tracker. The desk covers the sale, the work, the stock, and the staff rota.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Oslo · Manufacturing</p>
<h1>Energy Consumption Tracker</h1>
<p>Oslo is where Brightforge put Energy Consumption Tracker. The desk covers the sale, the work, the stock, and the staff rota.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Brightforge</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Brightforge keeps</h2>
<p class="lede">These six books are the operating record for Energy Consumption Tracker. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Energy Consumption Tracker</h3><p>Work order, Batch, Good quantity, Owner</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Energy Consumption Tracker</h3><p>Account, Contact, City, Opened</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Brightforge</h3><p>Payer, Due, Net, Tax</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Oslo</h3><p>Role title, Hourly rate, Phone, Overtime ok</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Energy Consumption Tracker</h3><p>Item, Pack quantity, Next delivery, Preferred</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Brightforge</h3><p>Owner, What happened, Cost impact, Visible to the team</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Brightforge Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@energy-consumption-tracker.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@energy-consumption-tracker.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
