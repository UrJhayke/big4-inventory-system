<!DOCTYPE html>
<html>
<head>
    <title>Products Report</title>

    <style>

        body{
            font-family: Arial, sans-serif;
            padding: 20px;
        }

        h1{
            margin-bottom: 20px;
        }

        table{
            width: 100%;
            border-collapse: collapse;
        }

        table, th, td{
            border: 1px solid #ccc;
        }

        th{
            background: #f2f2f2;
            padding: 12px;
            text-align: left;
        }

        td{
            padding: 10px;
        }

    </style>
</head>

<body>

    <h1>Products Report</h1>

    <table>

        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Category</th>
                <th>Stock</th>
                <th>Price</th>
            </tr>
        </thead>

        <tbody>

            @foreach($products as $product)

                <tr>
                    <td>{{ $product->id }}</td>

                    <td>{{ $product->name }}</td>

                    <td>
                        {{ $product->category->name ?? 'No Category' }}
                    </td>

                    <td>
                        {{ $product->stock_level ?? 0 }}
                    </td>

                    <td>
                        ₱{{ number_format($product->price, 2) }}
                    </td>
                </tr>

            @endforeach

        </tbody>

    </table>

</body>
</html>