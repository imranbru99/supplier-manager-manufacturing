@extends('layouts.app')
@section('title', 'Velvethouse')
@section('meta_description', 'Supplier Manager Manufacturing at Velvethouse is how a Riyadh plant opens the day: who is booked, what is owed, and what is running low.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Riyadh · Manufacturing</p>
<h1>Supplier Manager Manufacturing</h1>
<p>Supplier Manager Manufacturing at Velvethouse is how a Riyadh plant opens the day: who is booked, what is owed, and what is running low.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Velvethouse</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Velvethouse keeps</h2>
<p class="lede">These six books are the operating record for Supplier Manager Manufacturing. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Supplier Manager Manufacturing</h3><p>Work order, Batch, Good quantity, Unit cost</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Supplier Manager Manufacturing</h3><p>Account, Contact, City, Credit ok</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Velvethouse</h3><p>Payer, Issued, Due, Net</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Riyadh</h3><p>Role title, Shift, Hourly rate, Active</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Supplier Manager Manufacturing</h3><p>Item, Supplier SKU, Last cost, Next delivery</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Velvethouse</h3><p>Witness, Cost impact, Happened, Time</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Velvethouse Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@supplier-manager-manufacturing.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@supplier-manager-manufacturing.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
