<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thống kê doanh thu</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
            background: #f9fafb;
        }

        h2 {
            margin-bottom: 15px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        th {
            background: #f3f4f6;
        }

        .ok {
            color: green;
            font-weight: bold;
        }

        .fail {
            color: red;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <h2>Thống kê doanh thu</h2>
    <p>Tổng doanh thu hệ thống: <strong>{{ number_format($total) }}</strong> VND</p>
    <p>Tổng quỹ thưởng: <strong>{{ number_format($bonusPool) }}</strong> VND</p>
    <p>Thưởng mỗi NPP đạt chuẩn: <strong>{{ number_format($bonusEach) }}</strong> VND</p>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Tên NPP</th>
                <th>Doanh thu cá nhân</th>
                <th>Danh hiệu</th>
                <th>Thưởng</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($users as $u)
                <tr>
                    <td>{{ $u['id'] }}</td>
                    <td>{{ $u['name'] }}</td>
                    <td>{{ number_format($u['total_price']) }} VND</td>
                    <td class="{{ $u['title'] == 'Đạt chuẩn' ? 'ok' : 'fail' }}">
                        {{ $u['title'] }}
                    </td>
                    <td>
                        {{ $u['title'] == 'Đạt chuẩn' ? number_format($bonusEach) . ' VND' : '-' }}
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>
