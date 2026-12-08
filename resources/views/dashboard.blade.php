@extends('layouts.app')

@section('title', 'Dashboard')

@push('styles')
<style>
    .dash-head {
        display: flex;
        flex-wrap: wrap;
        align-items: flex-end;
        justify-content: space-between;
        gap: 1rem;
        margin-bottom: 2rem;
    }

    .dash-head h1 {
        margin: 0 0 .35rem;
        font-size: clamp(1.75rem, 4vw, 2.4rem);
        letter-spacing: -.03em;
    }

    .dash-head p {
        margin: 0;
        color: var(--muted);
        font-size: .95rem;
    }

    .dash-date {
        padding: .55rem .9rem;
        border: 1px solid var(--border);
        border-radius: 10px;
        background: var(--surface);
        color: var(--muted);
        font-size: .82rem;
        font-weight: 600;
    }

    .stat-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1rem;
        margin-bottom: 1rem;
    }

    .stat-card {
        position: relative;
        overflow: hidden;
        padding: 1.25rem 1.35rem;
        border: 1px solid var(--border);
        border-radius: var(--radius);
        background: var(--surface);
    }

    .stat-card::after {
        content: "";
        position: absolute;
        top: 0;
        right: 0;
        width: 70px;
        height: 70px;
        border-radius: 0 0 0 70px;
        background: #fef2f2;
    }

    .stat-label {
        margin: 0 0 .6rem;
        color: var(--muted);
        font-size: .78rem;
        font-weight: 600;
        letter-spacing: .04em;
        text-transform: uppercase;
    }

    .stat-value {
        margin: 0;
        font-size: 1.7rem;
        font-weight: 700;
        letter-spacing: -.02em;
    }

    .stat-trend {
        display: inline-flex;
        align-items: center;
        gap: .3rem;
        margin-top: .55rem;
        font-size: .78rem;
        font-weight: 600;
    }

    .stat-trend.up { color: #16a34a; }
    .stat-trend.down { color: #dc2626; }
    .stat-trend span { color: var(--muted); font-weight: 400; }

    .dash-grid {
        display: grid;
        grid-template-columns: minmax(0, 2fr) minmax(260px, 1fr);
        gap: 1rem;
        margin-bottom: 1rem;
    }

    .panel {
        padding: 1.25rem 1.35rem;
        border: 1px solid var(--border);
        border-radius: var(--radius);
        background: var(--surface);
    }

    .panel + .panel { margin-top: 1rem; }

    .panel-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        margin-bottom: 1rem;
    }

    .panel-head h2 {
        margin: 0;
        font-size: .98rem;
        letter-spacing: -.01em;
    }

    .panel-head a {
        color: var(--primary);
        font-size: .82rem;
        font-weight: 600;
    }

    .panel-head a:hover { text-decoration: underline; }

    .table-wrap { overflow-x: auto; }

    table {
        width: 100%;
        border-collapse: collapse;
        font-size: .88rem;
        white-space: nowrap;
    }

    th {
        padding: .55rem .65rem;
        border-bottom: 1px solid var(--border);
        color: var(--muted);
        font-size: .72rem;
        font-weight: 600;
        letter-spacing: .05em;
        text-align: left;
        text-transform: uppercase;
    }

    td {
        padding: .7rem .65rem;
        border-bottom: 1px solid #f1f5f9;
    }

    tbody tr:last-child td { border-bottom: 0; }
    tbody tr:hover { background: #f8fafc; }

    .customer {
        display: flex;
        align-items: center;
        gap: .55rem;
        font-weight: 500;
    }

    .avatar {
        display: grid;
        place-items: center;
        width: 28px;
        height: 28px;
        border-radius: 50%;
        background: #fee2e2;
        color: var(--primary-dark);
        font-size: .7rem;
        font-weight: 700;
    }

    .status {
        display: inline-block;
        padding: .18rem .55rem;
        border-radius: 999px;
        font-size: .72rem;
        font-weight: 600;
    }

    .status.paid { background: #dcfce7; color: #15803d; }
    .status.pending { background: #fef9c3; color: #a16207; }
    .status.failed { background: #fee2e2; color: #b91c1c; }

    .action-list {
        display: grid;
        gap: .55rem;
    }

    .action {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: .75rem;
        padding: .7rem .8rem;
        border: 1px solid var(--border);
        border-radius: 10px;
        font-size: .86rem;
        font-weight: 500;
        transition: .15s ease;
    }

    .action:hover {
        border-color: #cbd5e1;
        background: #f8fafc;
    }

    .action-arrow { color: var(--muted); }

    .status-list {
        display: grid;
        gap: .75rem;
        margin-top: 1.25rem;
    }

    .status-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        font-size: .86rem;
    }

    .status-row span:last-child {
        color: var(--muted);
        font-size: .8rem;
    }

    .dot {
        display: inline-block;
        width: 7px;
        height: 7px;
        margin-right: .45rem;
        border-radius: 50%;
        background: #16a34a;
        vertical-align: middle;
    }

    .chart {
        display: flex;
        align-items: flex-end;
        gap: .55rem;
        height: 170px;
        padding-top: 1rem;
    }

    .bar-col {
        display: flex;
        flex: 1;
        flex-direction: column;
        align-items: center;
        justify-content: flex-end;
        gap: .45rem;
        height: 100%;
        font-size: .72rem;
        color: var(--muted);
    }

    .bar {
        width: 100%;
        max-width: 42px;
        border-radius: 7px 7px 3px 3px;
        background: linear-gradient(180deg, var(--primary), #f87171);
        transition: opacity .15s ease;
    }

    .bar-col:hover .bar { opacity: .8; }

    @media (max-width: 900px) {
        .dash-grid { grid-template-columns: 1fr; }
    }
</style>
@endpush

@section('content')
    @php
        $orders = [
            ['id' => '#ORD-1042', 'name' => 'Ayesha Khan', 'initials' => 'AK', 'status' => 'paid', 'amount' => '$249.00'],
            ['id' => '#ORD-1041', 'name' => 'Marco Silva', 'initials' => 'MS', 'status' => 'pending', 'amount' => '$89.50'],
            ['id' => '#ORD-1040', 'name' => 'Priya Sharma', 'initials' => 'PS', 'status' => 'paid', 'amount' => '$420.00'],
            ['id' => '#ORD-1039', 'name' => 'Daniel Okafor', 'initials' => 'DO', 'status' => 'failed', 'amount' => '$64.99'],
            ['id' => '#ORD-1038', 'name' => 'Sofia Rossi', 'initials' => 'SR', 'status' => 'paid', 'amount' => '$175.00'],
        ];

        $bars = [
            ['day' => 'Mon', 'value' => 45],
            ['day' => 'Tue', 'value' => 68],
            ['day' => 'Wed', 'value' => 52],
            ['day' => 'Thu', 'value' => 81],
            ['day' => 'Fri', 'value' => 64],
            ['day' => 'Sat', 'value' => 92],
            ['day' => 'Sun', 'value' => 73],
        ];
    @endphp

    <div class="dash-head">
        <div>
            <h1>Dashboard</h1>
            <p>Welcome back, {{ optional(auth()->user())->name ?? 'Admin' }}. Here is what is happening today.</p>
        </div>
        <div class="dash-date">{{ now()->format('D, M j, Y') }}</div>
    </div>

    <div class="stat-grid">
        <div class="stat-card">
            <p class="stat-label">Total Users</p>
            <p class="stat-value">2,481</p>
            <div class="stat-trend up">&#9650; 12.4% <span>vs last month</span></div>
        </div>

        <div class="stat-card">
            <p class="stat-label">Revenue</p>
            <p class="stat-value">$18,420</p>
            <div class="stat-trend up">&#9650; 8.1% <span>vs last month</span></div>
        </div>

        <div class="stat-card">
            <p class="stat-label">Orders</p>
            <p class="stat-value">384</p>
            <div class="stat-trend up">&#9650; 5.7% <span>vs last month</span></div>
        </div>

        <div class="stat-card">
            <p class="stat-label">Conversion</p>
            <p class="stat-value">3.24%</p>
            <div class="stat-trend down">&#9660; 0.4% <span>vs last month</span></div>
        </div>
    </div>

    <div class="dash-grid">
        <section class="panel">
            <div class="panel-head">
                <h2>Recent orders</h2>
                <a href="#">View all</a>
            </div>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Order</th>
                            <th>Customer</th>
                            <th>Status</th>
                            <th>Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($orders as $order)
                            <tr>
                                <td>{{ $order['id'] }}</td>
                                <td>
                                    <span class="customer">
                                        <span class="avatar">{{ $order['initials'] }}</span>
                                        {{ $order['name'] }}
                                    </span>
                                </td>
                                <td>
                                    <span class="status {{ $order['status'] }}">
                                        {{ ucfirst($order['status']) }}
                                    </span>
                                </td>
                                <td>{{ $order['amount'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        <aside>
            <section class="panel">
                <div class="panel-head">
                    <h2>Quick actions</h2>
                </div>

                <div class="action-list">
                    <a href="#" class="action">
                        <span>Add new user</span>
                        <span class="action-arrow">&rarr;</span>
                    </a>
                    <a href="#" class="action">
                        <span>Create an order</span>
                        <span class="action-arrow">&rarr;</span>
                    </a>
                    <a href="#" class="action">
                        <span>Export report</span>
                        <span class="action-arrow">&rarr;</span>
                    </a>
                    <a href="#" class="action">
                        <span>Settings</span>
                        <span class="action-arrow">&rarr;</span>
                    </a>
                </div>

                <div class="status-list">
                    <div class="status-row">
                        <span><span class="dot"></span>Database</span>
                        <span>SQLite</span>
                    </div>
                    <div class="status-row">
                        <span><span class="dot"></span>Application</span>
                        <span>Healthy</span>
                    </div>
                    <div class="status-row">
                        <span><span class="dot"></span>Queue</span>
                        <span>Idle</span>
                    </div>
                </div>
            </section>
        </aside>
    </div>

    <section class="panel">
        <div class="panel-head">
            <h2>Weekly activity</h2>
            <a href="#">Last 7 days</a>
        </div>

        <div class="chart">
            @foreach ($bars as $bar)
                <div class="bar-col">
                    <div class="bar" style="height: {{ $bar['value'] }}%"></div>
                    <span>{{ $bar['day'] }}</span>
                </div>
            @endforeach
        </div>
    </section>
@endsection
