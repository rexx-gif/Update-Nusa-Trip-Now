<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tiket Booking - {{ $booking->tour->name }}</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');

        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc;
            margin: 0;
            padding: 20px;
            color: #1a202c;
        }

        .ticket-container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .ticket-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }

        .ticket-header h1 {
            margin: 0;
            font-size: 2rem;
            font-weight: 700;
        }

        .ticket-header p {
            margin: 10px 0 0 0;
            opacity: 0.9;
        }

        .ticket-body {
            padding: 30px;
        }

        .booking-info {
            display: grid;
            grid-template-columns: 1:1;
            gap: 20px;
            margin-bottom: 30px;
        }

        .info-section {
            background: #f8fafc;
            padding: 20px;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
        }

        .info-section h3 {
            margin: 0 0 15px 0;
            color: #2d3748;
            font-size: 1.1rem;
            font-weight: 600;
        }

        .info-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            padding-bottom: 8px;
            border-bottom: 1px solid #e2e8f0;
        }

        .info-item:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }

        .info-label {
            font-weight: 500;
            color: #4a5568;
        }

        .info-value {
            font-weight: 600;
            color: #2d3748;
        }

        .tour-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .qr-code {
            text-align: center;
            margin: 30px 0;
            padding: 20px;
            background: #f8fafc;
            border-radius: 8px;
        }

        .qr-placeholder {
            width: 150px;
            height: 150px;
            background: #e2e8f0;
            margin: 0 auto 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            font-size: 3rem;
            color: #a0aec0;
        }

        .booking-code {
            font-size: 1.2rem;
            font-weight: 700;
            color: #2d3748;
            letter-spacing: 2px;
        }

        .ticket-footer {
            background: #f8fafc;
            padding: 20px 30px;
            border-top: 1px solid #e2e8f0;
            text-align: center;
        }

        .footer-text {
            margin: 0;
            color: #718096;
            font-size: 0.9rem;
        }

        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
        }

        .status-paid {
            background: #c6f6d5;
            color: #22543d;
        }

        .status-completed {
            background: #bee3f8;
            color: #2a4365;
        }

        @media print {
            body {
                background: white;
                padding: 0;
            }

            .ticket-container {
                box-shadow: none;
                border: 1px solid #e2e8f0;
            }

            .no-print {
                display: none;
            }
        }

        @media (max-width: 768px) {
            .ticket-header {
                padding: 20px;
            }

            .ticket-header h1 {
                font-size: 1.5rem;
            }

            .ticket-body {
                padding: 20px;
            }

            .booking-info {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="ticket-container">
        <div class="ticket-header">
            <h1><i class="fas fa-ticket-alt mr-2"></i>Tiket Booking</h1>
            <p>NusaTripNow - Platform Wisata Terpercaya</p>
        </div>

        <div class="ticket-body">
            @if($booking->tour->image)
                <img src="{{ asset('storage/' . $booking->tour->image) }}" alt="{{ $booking->tour->name }}" class="tour-image">
            @endif

            <div class="booking-info">
                <div class="info-section">
                    <h3><i class="fas fa-map-marked-alt mr-2"></i>Detail Paket Wisata</h3>
                    <div class="info-item">
                        <span class="info-label">Nama Paket</span>
                        <span class="info-value">{{ $booking->tour->name }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Lokasi</span>
                        <span class="info-value">{{ $booking->tour->location }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Provinsi</span>
                        <span class="info-value">{{ $booking->tour->province->name }}</span>
                    </div>
                </div>

                <div class="info-section">
                    <h3><i class="fas fa-calendar-alt mr-2"></i>Detail Booking</h3>
                    <div class="info-item">
                        <span class="info-label">Tanggal Keberangkatan</span>
                        <span class="info-value">{{ \Carbon\Carbon::parse($booking->booking_date)->isoFormat('D MMMM YYYY') }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Jumlah Tiket</span>
                        <span class="info-value">{{ $booking->quantity }} orang</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Status</span>
                        <span class="info-value">
                            @php
                                $statusClass = '';
                                $statusText = '';
                                switch ($booking->status) {
                                    case 'paid':
                                        $statusClass = 'status-paid';
                                        $statusText = 'Lunas';
                                        break;
                                    case 'completed':
                                        $statusClass = 'status-completed';
                                        $statusText = 'Selesai';
                                        break;
                                    default:
                                        $statusText = 'Unknown';
                                }
                            @endphp
                            <span class="status-badge {{ $statusClass }}">{{ $statusText }}</span>
                        </span>
                    </div>
                </div>

                @if($booking->hotel)
                <div class="info-section">
                    <h3><i class="fas fa-hotel mr-2"></i>Detail Penginapan</h3>
                    <div class="info-item">
                        <span class="info-label">Nama Hotel</span>
                        <span class="info-value">{{ $booking->hotel->name }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Lokasi Hotel</span>
                        <span class="info-value">{{ $booking->hotel->city ? $booking->hotel->city . ', ' : '' }}{{ $booking->tour->province->name }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Durasi Menginap</span>
                        <span class="info-value">{{ $booking->nights }} malam</span>
                    </div>
                </div>
                @endif

                <div class="info-section">
                    <h3><i class="fas fa-money-bill-wave mr-2"></i>Rincian Pembayaran</h3>
                    <div class="info-item">
                        <span class="info-label">Harga Wisata ({{ $booking->quantity }} orang)</span>
                        <span class="info-value">Rp {{ number_format($booking->tour->price * $booking->quantity, 0, ',', '.') }}</span>
                    </div>
                    @if($booking->hotel)
                    <div class="info-item">
                        <span class="info-label">Hotel ({{ $booking->nights }} malam)</span>
                        <span class="info-value">Rp {{ number_format($booking->hotel->price * $booking->nights * $booking->quantity, 0, ',', '.') }}</span>
                    </div>
                    @endif
                    <div class="info-item">
                        <span class="info-label"><strong>Total Pembayaran</strong></span>
                        <span class="info-value"><strong>Rp {{ number_format($booking->total_price, 0, ',', '.') }}</strong></span>
                    </div>
                </div>
            </div>

            <div class="qr-code">
                <div class="qr-placeholder">
                    <i class="fas fa-qrcode"></i>
                </div>
                <div class="booking-code">{{ $booking->id }}</div>
                <p style="margin: 10px 0 0 0; color: #718096; font-size: 0.9rem;">Kode Booking</p>
            </div>
        </div>

        <div class="ticket-footer">
            <p class="footer-text">
                <i class="fas fa-info-circle mr-1"></i>
                Harap tunjukkan tiket ini saat check-in. Simpan tiket ini sebagai bukti booking resmi.
            </p>
            <p class="footer-text" style="margin-top: 8px;">
                Dicetak pada: {{ now()->isoFormat('D MMMM YYYY, HH:mm') }}
            </p>
        </div>
    </div>

    <div class="no-print" style="text-align: center; margin-top: 20px;">
        <button onclick="window.print()" style="background: #667eea; color: white; border: none; padding: 12px 24px; border-radius: 6px; cursor: pointer; font-weight: 600;">
            <i class="fas fa-print mr-2"></i>Print Tiket
        </button>
        <button onclick="window.close()" style="background: #e2e8f0; color: #4a5568; border: none; padding: 12px 24px; border-radius: 6px; cursor: pointer; font-weight: 600; margin-left: 10px;">
            <i class="fas fa-times mr-2"></i>Tutup
        </button>
    </div>

    <script>
        // Auto print when page loads (optional)
        // window.onload = function() {
        //     window.print();
        // };
    </script>
</body>
</html>
