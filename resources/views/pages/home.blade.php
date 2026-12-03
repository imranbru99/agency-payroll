@extends('layouts.app')
@section('title', 'Summitfield')
@section('meta_description', 'Agency Payroll at Summitfield is how a Paris office opens the day: who is booked, what is owed, and what is running low.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Paris · Professional services</p>
<h1>Agency Payroll</h1>
<p>Agency Payroll at Summitfield is how a Paris office opens the day: who is booked, what is owed, and what is running low.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Summitfield</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Summitfield keeps</h2>
<p class="lede">These six books are the operating record for Agency Payroll. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Agency Payroll</h3><p>Pay period, Worker, Deductions, Billable</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Agency Payroll</h3><p>Account, Contact, Owner, Priority</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Summitfield</h3><p>Payer, Issued, Tax, Money state</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Paris</h3><p>Role title, Shift, Hours this week, Badge</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Agency Payroll</h3><p>Item, Pack quantity, Last cost, Lead days</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Summitfield</h3><p>Owner, Location, Witness, File reference</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Summitfield Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@agency-payroll.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@agency-payroll.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
