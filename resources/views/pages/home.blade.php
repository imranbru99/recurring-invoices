@extends('layouts.app')

@section('title', 'Repeatbill')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Porto</p>
        <h1>Repeatbill</h1>
        <p>Repeatbill is an invoice that returns: the client, the cadence, and the next date.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Recurring</a>
        </div>
        <ul><li><strong>Client</strong> — stored on each Recurring Invoices record.</li><li><strong>Cadence</strong> — stored on each Recurring Invoices record.</li><li><strong>Amount</strong> — stored on each Recurring Invoices record.</li><li><strong>Next</strong> — stored on each Recurring Invoices record.</li></ul>
    </div>
</section>
@endsection
