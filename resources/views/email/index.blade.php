<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <h2 style="color: #2d3748;">Xác nhận đơn hàng</h2>
    <p>{{ $data['body'] }}</p>
   <h4 style="margin-top: 30px;">Chi tiết đơn hàng:</h4>

    <table style="width: 100%; border-collapse: collapse; border: 1px solid #ddd;">
        <thead style="background-color: #f2f2f2;">
            <tr>
                <th style="padding: 8px; border: 1px solid #ddd;">Ảnh</th>
                <th style="padding: 8px; border: 1px solid #ddd;">Tên sản phẩm</th>
                <th style="padding: 8px; border: 1px solid #ddd;">Giá</th>
                <th style="padding: 8px; border: 1px solid #ddd;">Số lượng</th>
                <th style="padding: 8px; border: 1px solid #ddd;">Tổng</th>
            </tr>
        </thead>
        <tbody>
            @php
                $total = 0;
                $tax = 2;
            @endphp
            @foreach ($data['cart'] as $item)
                @php
                    $subtotal = $item['price'] * $item['quantity'];
                    $total += $subtotal;
                @endphp
                <tr>
                    <td style="text-align: center;">
                        @if (!empty($item['image']))
                            <img src="{{ $message->embed(public_path('upload/products/' . $item['image'])) }}" width="60">
                        @else
                            Không có ảnh
                        @endif
                    </td>
                    <td style="padding: 8px; border: 1px solid #ddd;">{{ $item['name'] }}</td>
                    <td style="padding: 8px; border: 1px solid #ddd;">${{ number_format($item['price']) }}</td>
                    <td style="padding: 8px; border: 1px solid #ddd;">{{ $item['quantity'] }}</td>
                    <td style="padding: 8px; border: 1px solid #ddd;">${{ number_format($subtotal) }}</td>
                </tr>
            @endforeach

            <!-- Cart Sub Total -->
            <tr>
                <td colspan="4" style="text-align: right; padding: 8px; border: 1px solid #ddd;">Tạm tính:</td>
                <td style="padding: 8px; border: 1px solid #ddd;">${{ number_format($total) }}</td>
            </tr>

            <!-- Tax -->
            <tr>
                <td colspan="4" style="text-align: right; padding: 8px; border: 1px solid #ddd;">Thuế:</td>
                <td style="padding: 8px; border: 1px solid #ddd;">${{ number_format($tax) }}</td>
            </tr>

            <!-- Final Total -->
            <tr>
                <td colspan="4" style="text-align: right; padding: 8px; border: 1px solid #ddd;"><strong>Tổng tiền:</strong></td>
                <td style="padding: 8px; border: 1px solid #ddd;"><strong>${{ number_format($total + $tax) }}</strong></td>
            </tr>
        </tbody>
    </table>

</body>
</html>
