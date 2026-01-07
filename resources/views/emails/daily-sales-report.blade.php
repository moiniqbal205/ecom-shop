<p>Daily sales report for {{ $dateLabel }}</p>

@if (empty($rows))
  <p>No sales today.</p>
@else
  <table border="1" cellpadding="6" cellspacing="0">
    <thead>
      <tr>
        <th>Product</th>
        <th>Qty</th>
        <th>Total</th>
      </tr>
    </thead>
    <tbody>
      @foreach ($rows as $r)
        <tr>
          <td>{{ $r['name'] }}</td>
          <td>{{ $r['qty'] }}</td>
          <td>${{ number_format($r['total_cents'] / 100, 2) }}</td>
        </tr>
      @endforeach
    </tbody>
  </table>

  <p><strong>Grand total:</strong> ${{ number_format($grandTotalCents / 100, 2) }}</p>
@endif
