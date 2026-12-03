@extends('layouts.app')
@section('title', 'Beaconfield')
@section('meta_description', 'Addis Ababa is where Beaconfield put Professional Document Templates. The desk covers the sale, the work, the stock, and the staff rota.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Addis Ababa · Professional services</p>
<h1>Professional Document Templates</h1>
<p>Addis Ababa is where Beaconfield put Professional Document Templates. The desk covers the sale, the work, the stock, and the staff rota.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Beaconfield</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Beaconfield keeps</h2>
<p class="lede">These six books are the operating record for Professional Document Templates. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Professional Document Templates</h3><p>Matter, Opened, Hours, Owner</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Professional Document Templates</h3><p>Account, Contact, Owner, Quantity</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Beaconfield</h3><p>Payer, Due, Net, Paid</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Addis Ababa</h3><p>Role title, Hourly rate, Hired, Hours this week</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Professional Document Templates</h3><p>Item, Pack quantity, Next delivery, Preferred</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Beaconfield</h3><p>Owner, Severity, Witness, Visible to the team</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Beaconfield Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@professional-document-templates.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@professional-document-templates.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
