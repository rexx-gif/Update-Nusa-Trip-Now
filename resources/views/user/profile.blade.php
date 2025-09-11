<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil & Riwayat Pesanan Saya</title>
    <link rel="stylesheet" href="{{ asset('css/profile.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* === VARIABLES & RESET === */
        :root {
            --primary: #FF7B00;
            --primary-dark: #E06D00;
            --primary-light: #FFE0C2;
            --dark: #1A1A1A;
            --dark-light: #2D2D2D;
            --gray: #6B7280;
            --gray-light: #F3F4F6;
            --white: #FFFFFF;
            --success: #10B981;
            --warning: #F59E0B;
            --info: #3B82F6;
            --error: #EF4444;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #0F0F0F;
            color: #E5E5E5;
            line-height: 1.6;
        }

        /* === LAYOUT === */
        .page-container {
            padding: 2rem 0;
            min-height: 100vh;
        }

        .container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 1.5rem;
        }

        .page-header {
            margin-bottom: 2.5rem;
            position: relative;
        }

        .page-header h1 {
            font-size: 2rem;
            font-weight: 700;
            color: var(--white);
            position: relative;
            display: inline-block;
        }

        .page-header h1::after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 0;
            width: 60%;
            height: 4px;
            background: var(--primary);
            border-radius: 2px;
        }

        .profile-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 2rem;
        }

        @media (min-width: 768px) {
            .profile-grid {
                grid-template-columns: 1fr 3fr;
            }
        }

        /* === SIDEBAR === */
        .profile-sidebar .sidebar-content {
            background: linear-gradient(to bottom, var(--dark), var(--dark-light));
            padding: 2rem;
            border-radius: 1rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.4);
            text-align: center;
            border: 1px solid #333;
        }

        .avatar {
            margin: 0 auto 1.5rem;
            height: 6rem;
            width: 6rem;
            border-radius: 50%;
            background: var(--dark-light);
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 3px solid var(--primary);
        }

        .avatar-icon {
            height: 70%;
            width: 70%;
            color: var(--primary);
        }

        .user-name {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--white);
            margin-bottom: 0.25rem;
        }

        .user-email {
            font-size: 0.9rem;
            color: var(--gray);
            margin-bottom: 2rem;
        }

        .profile-actions {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        /* === BUTTONS === */
        .btn {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            gap: 0.5rem;
            width: 100%;
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 0.5rem;
            font-size: 0.9rem;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-primary {
            background: var(--primary);
            color: var(--dark);
        }

        .btn-primary:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(255, 123, 0, 0.3);
        }

        .btn-secondary {
            background: transparent;
            color: var(--gray);
            border: 1px solid #444;
        }

        .btn-secondary:hover {
            background: rgba(255, 123, 0, 0.1);
            color: var(--primary);
            border-color: var(--primary);
        }

        .border-teal-500 {
            background: transparent;
            color: var(--primary);
            border: 1px solid var(--primary);
        }

        .border-teal-500:hover {
            background: var(--primary);
            color: var(--dark);
        }

        /* === CONTENT CARD === */
        .profile-content .content-card {
            background: linear-gradient(to bottom, var(--dark), var(--dark-light));
            padding: 2rem;
            border-radius: 1rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.4);
            border: 1px solid #333;
        }

        .content-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--white);
            margin-bottom: 1.5rem;
            padding-bottom: 0.75rem;
            border-bottom: 2px solid var(--primary);
            display: inline-block;
        }

        /* === TABLE === */
        .table-wrapper {
            overflow-x: auto;
            border: 1px solid #333;
            border-radius: 0.75rem;
            background: var(--dark);
        }

        .history-table {
            width: 100%;
            border-collapse: collapse;
        }

        .history-table thead {
            background: rgba(255, 123, 0, 0.1);
        }

        .history-table th, .history-table td {
            padding: 1rem 1.5rem;
            text-align: left;
        }

        .history-table th {
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--primary);
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .history-table tbody tr {
            border-bottom: 1px solid #333;
        }

        .history-table tbody tr:last-child {
            border-bottom: none;
        }

        .history-table tbody tr:hover {
            background: rgba(255, 123, 0, 0.05);
        }

        .tour-name {
            font-weight: 600;
            color: var(--white);
        }

        .tour-location {
            font-size: 0.85rem;
            color: var(--gray);
            margin-top: 0.25rem;
        }

        /* === STATUS BADGE === */
        .status-badge {
            display: inline-flex;
            align-items: center;
            padding: 0.35rem 0.85rem;
            font-size: 0.8rem;
            font-weight: 600;
            border-radius: 50px;
        }

        .status-paid { background-color: rgba(16, 185, 129, 0.2); color: #10B981; }
        .status-pending { background-color: rgba(245, 158, 11, 0.2); color: #F59E0B; }
        .status-waiting { background-color: rgba(59, 130, 246, 0.2); color: #3B82F6; }
        .status-cancelled { background-color: rgba(239, 68, 68, 0.2); color: #EF4444; }

        .rejection-reason {
            margin-top: 8px;
            padding: 8px;
            background: rgba(239, 68, 68, 0.1);
            border-radius: 4px;
            font-size: 0.85rem;
            color: #EF4444;
            border-left: 3px solid #EF4444;
        }

        /* === ACTION LINK === */
        .action-link {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            padding: 0.5rem 1rem;
            background: rgba(255, 123, 0, 0.1);
            color: var(--primary);
            font-weight: 600;
            text-decoration: none;
            border-radius: 0.375rem;
            transition: all 0.2s ease;
        }

        .action-link:hover {
            background: var(--primary);
            color: var(--dark);
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(255, 123, 0, 0.3);
        }

        .action-link-secondary {
            background: transparent;
            color: var(--gray);
            border: 1px solid #444;
        }

        .action-link-secondary:hover {
            background: rgba(255, 123, 0, 0.1);
            color: var(--primary);
            border-color: var(--primary);
        }

        /* === EMPTY STATE === */
        .empty-state {
            text-align: center;
            padding: 3rem 1.5rem;
        }

        .empty-state-icon {
            margin: 0 auto 1.5rem;
            height: 4rem;
            width: 4rem;
            color: var(--primary);
        }

        .empty-state-title {
            font-weight: 700;
            color: var(--white);
            margin-bottom: 0.5rem;
        }

        .empty-state-text {
            color: var(--gray);
            max-width: 400px;
            margin: 0 auto;
        }

        /* === PAGINATION === */
        .pagination-wrapper {
            margin-top: 2rem;
            display: flex;
            justify-content: center;
        }

        .pagination {
            display: flex;
            gap: 0.5rem;
        }

        .pagination-item {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 2.5rem;
            height: 2.5rem;
            border-radius: 0.375rem;
            background: var(--dark);
            color: var(--gray);
            font-weight: 600;
            text-decoration: none;
            border: 1px solid #333;
            transition: all 0.2s ease;
        }

        .pagination-item:hover, .pagination-item.active {
            background: var(--primary);
            color: var(--dark);
            border-color: var(--primary);
        }

        /* === RESPONSIVE DESIGN === */
        @media (max-width: 768px) {
            .page-header h1 {
                font-size: 1.75rem;
            }
            
            .profile-sidebar .sidebar-content,
            .profile-content .content-card {
                padding: 1.5rem;
            }
            
            .history-table th, 
            .history-table td {
                padding: 0.75rem 1rem;
            }
        }

        @media (max-width: 640px) {
            .history-table thead {
                display: none;
            }
            
            .history-table, 
            .history-table tbody, 
            .history-table tr, 
            .history-table td {
                display: block;
                width: 100%;
            }
            
            .history-table tr {
                margin-bottom: 1.25rem;
                padding: 1rem;
                border: 1px solid #333;
                border-radius: 0.5rem;
                background: var(--dark-light);
            }
            
            .history-table td {
                display: flex;
                justify-content: space-between;
                padding: 0.75rem 0.5rem;
                position: relative;
                text-align: right;
                border-bottom: 1px solid #333;
            }
            
            .history-table td:last-child {
                border-bottom: none;
            }
            
            .history-table td::before {
                content: attr(data-label);
                position: absolute;
                left: 0.5rem;
                font-weight: 600;
                text-align: left;
                color: var(--primary);
            }
            
            .status-container {
                display: flex;
                flex-direction: column;
                align-items: flex-end;
            }
        }
    </style>
</head>
<body>

    <main class="page-container">
        <div class="container">
            <header class="page-header">
                <h1>Profil & Riwayat Pesanan Saya</h1>
            </header>

            <div class="profile-grid">
                <aside class="profile-sidebar">
                    <div class="sidebar-content">
                        <div class="avatar">
                            <svg class="avatar-icon" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M24 20.993V24H0v-2.996A14.977 14.977 0 0112.004 15c4.904 0 9.26 2.354 11.996 5.993zM16.002 8.999a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                        </div>
                        <h2 class="user-name">{{ $user->name }}</h2>
                        <p class="user-email">{{ $user->email }}</p>

                        <div class="profile-actions">
                            <a href="{{ route('home') }}" class="btn border-teal-500"><i class="fas fa-arrow-left mr-2"></i>Back To Menu</a>
                             <a href="{{ route('profile.edit') }}" class="btn btn-primary"><i class="fas fa-user-edit mr-2"></i>Edit Profil</a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="btn btn-secondary" onclick="event.preventDefault(); this.closest('form').submit();">
                                    <i class="fas fa-sign-out-alt mr-2"></i>{{ __('Log Out') }}
                                </button>
                            </form>
                        </div>
                    </div>
                </aside>

                <section class="profile-content">
                    <div class="content-card">
                        <h3 class="content-title">Riwayat Pesanan</h3>
                        
                        <div class="table-wrapper">
                            <table class="history-table">
                                <thead>
                                    <tr>
                                        <th>Paket Wisata</th>
                                        <th>Tanggal</th>
                                        <th>Total Harga</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($bookings as $booking)
                                        <tr>
                                            <td data-label="Paket Wisata">
                                                <div class="tour-name">{{ $booking->tour->name }}</div>
                                                <div class="tour-location">{{ $booking->tour->location }}</div>
                                            </td>
                                            <td data-label="Tanggal">
                                                {{ \Carbon\Carbon::parse($booking->booking_date)->isoFormat('D MMMM YYYY') }}
                                            </td>
                                            <td data-label="Total Harga">
                                                Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                                            </td>
                                            <td data-label="Status">
                                                @php
                                                    $statusClass = '';
                                                    $statusText = '';
                                                    switch ($booking->status) {
                                                        case 'paid':
                                                        case 'completed':
                                                            $statusClass = 'status-paid';
                                                            $statusText = 'Lunas';
                                                            break;
                                                        case 'pending_confirmation':
                                                            $statusClass = 'status-pending';
                                                            $statusText = 'Menunggu Konfirmasi';
                                                            break;
                                                        case 'waiting_payment':
                                                            $statusClass = 'status-waiting';
                                                            $statusText = 'Menunggu Pembayaran';
                                                            break;
                                                        default:
                                                            $statusClass = 'status-cancelled';
                                                            $statusText = 'Dibatalkan';
                                                    }
                                                @endphp
                                                <div class="status-container">
                                                    <span class="status-badge {{ $statusClass }}">
                                                        {{ $statusText }}
                                                    </span>
                                                    @if(($booking->status == 'cancelled' || $booking->status == 'rejected') && $booking->rejection_reason)
                                                        <div class="rejection-reason" style="margin-top: 8px; padding: 8px; background: #fee2e2; border-radius: 4px; font-size: 0.85rem; color: #991b1b;">
                                                            <strong>Alasan Penolakan:</strong><br>
                                                            {{ $booking->rejection_reason }}
                                                        </div>
                                                    @endif
                                                </div>
                                            </td>
                                            <td data-label="Aksi">
                                                @if($booking->status == 'waiting_payment')
                                                    <a href="{{ route('payment.show', $booking) }}" class="action-link"><i class="fas fa-credit-card mr-1"></i>Bayar</a>
                                                @elseif($booking->status == 'paid' || $booking->status == 'completed')
                                                    <a href="{{ route('booking.print', $booking) }}" class="action-link" target="_blank">
                                                        <i class="fas fa-print mr-1"></i>Print Ticket
                                                    </a>
                                                @else
                                                    <a href="{{ route('tours.show', $booking->tour) }}" class="action-link action-link-secondary"><i class="fas fa-eye mr-1"></i>Lihat</a>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5">
                                                <div class="empty-state">
                                                    <svg class="empty-state-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                                        <path vector-effect="non-scaling-stroke" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 13h6m-3-3v6m-9 1V7a2 2 0 012-2h6l2 2h6a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2z" />
                                                    </svg>
                                                    <h3 class="empty-state-title">Belum Ada Pesanan</h3>
                                                    <p class="empty-state-text">Mulai jelajahi dan pesan paket wisata impian Anda.</p>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        
                        <div class="pagination-wrapper">
                            {{ $bookings->links() }}
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </main>

</body>
</html>