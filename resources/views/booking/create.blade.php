<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pemesanan - {{ $tour->name }}</title>
    <link rel="stylesheet" href="{{ asset('css/payment-flow.css') }}">
    <style>
        .price-breakdown {
            margin-top: 1rem;
            padding: 1rem;
            background: #f7fafc;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
        }

        .price-breakdown h4 {
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: #2d3748;
        }

        .price-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 0.25rem;
            font-size: 0.9rem;
        }

        .price-row.total {
            border-top: 1px solid #cbd5e1;
            padding-top: 0.5rem;
            font-weight: 600;
            color: #2b6cb0;
        }
    </style>
</head>
<body style="background-image: linear-gradient(rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.4)), url('{{ Storage::url($tour->image) }}');">
    <div class="payment-container">
        <div class="timeline-container">
            <ol class="timeline">
                <li class="timeline-step active"><div class="step-circle">1</div><div class="step-label">Detail</div></li>
                <li class="timeline-step"><div class="step-circle">2</div><div class="step-label">Bayar</div></li>
                <li class="timeline-step"><div class="step-circle">3</div><div class="step-label">Selesai</div></li>
            </ol>
        </div>

        <div class="payment-body">
            <div class="content-section">
                <h2>{{ $tour->name }}</h2>
                <p>{{ $tour->location }}</p>
            </div>



            <form action="{{ route('booking.store', $tour) }}" method="POST" id="booking-form">
                @csrf
                <div class="form-grid">
                    <div class="form-group">
                        <label for="booking_date">Tanggal Berangkat</label>
                        <input type="date" name="booking_date" id="booking_date" min="{{ now()->toDateString() }}" value="{{ old('booking_date') }}" required>
                    </div>
                    <div class="form-group">
                        <label for="quantity">Jumlah Tiket</label>
                        <input type="number" name="quantity" id="quantity" value="{{ old('quantity', 1) }}" min="1" max="10" required>
                    </div>
                </div>



                <!-- Price Breakdown -->
                <div class="price-breakdown">
                    <h4>Rincian Harga</h4>
                    <div id="price-breakdown-content">
                        <div class="price-row">
                            <span>Harga wisata per orang</span>
                            <span>Rp {{ number_format($tour->price, 0, ',', '.') }}</span>
                        </div>
                        <div class="price-row">
                            <span>Jumlah orang</span>
                            <span id="person-count">1</span>
                        </div>
                        <div class="price-row total">
                            <span>Total Pembayaran</span>
                            <span id="total-price-display">Rp {{ number_format($tour->price, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>

                    <div class="button-group">
                        <a href="{{ route('tours.show', $tour) }}" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary">Lanjutkan Pembayaran</button>
                    </div>
                </form>
            </div>
        </div>

            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    const quantityInput = document.getElementById('quantity');
                    const personCountSpan = document.getElementById('person-count');
                    const totalPriceDisplay = document.getElementById('total-price-display');
                    const pricePerPerson = {{ $tour->price }};

                    function updatePriceBreakdown() {
                        let quantity = parseInt(quantityInput.value) || 1;
                        quantity = Math.max(1, Math.min(10, quantity));
                        quantityInput.value = quantity;
                        personCountSpan.textContent = quantity;

                        let totalPrice = pricePerPerson * quantity;
                        totalPriceDisplay.textContent = 'Rp ' + totalPrice.toLocaleString('id-ID');
                    }

                    quantityInput.addEventListener('input', updatePriceBreakdown);

                    // Initialize
                    updatePriceBreakdown();
                });
            </script>
</body>
</html>
