<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>User Report</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 12px;
            margin: 10px 15px;
        }
        h1 {
            text-align: center;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            word-wrap: break-word;
            font-size: 11px;
        }
        th, td {
            border: 1px solid #333;
            padding: 6px 4px;
            text-align: left;
            vertical-align: top;
        }
        th {
            background-color: #f2f2f2;
            font-weight: bold;
        }

        /* Column widths */
        th:nth-child(1), td:nth-child(1) { width: 5%; }
        th:nth-child(2), td:nth-child(2) { width: 18%; }
        th:nth-child(3), td:nth-child(3) { width: 20%; }
        th:nth-child(4), td:nth-child(4) { width: 10%; }
        th:nth-child(5), td:nth-child(5) { width: 10%; }
        th:nth-child(6), td:nth-child(6) { width: 12%; }
        th:nth-child(7), td:nth-child(7) { width: 15%; }
        th:nth-child(8), td:nth-child(8) { width: 10%; }

        .category-organic {
            background-color: #d3ffce;
        }

        .category-inorganic {
            background-color: #ffc9c9;
        }

        .total-users {
            color: #00ccff;
            font-weight: bold;
        }

        .active-users {
            color: #37b24d;
            font-weight: bold;
        }

        .inactive-users {
            color: #f03e3e;
            font-weight: bold;
        }

        .organic-users {
            color: #2b8a3e;
            font-weight: bold;
        }

        .inorganic-users {
            color: #c92a2a;
            font-weight: bold;
        }
    
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 11px;
        }
    </style>
</head>
<body>
    <h1>User Report</h1>
    <p><strong>Generated:</strong> {{ now()->format('F d, Y H:i A') }}</p>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Full Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Status</th>
                <th>Category</th>
                <th>Created By</th>
                <th>Created At</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($users as $user)
                <tr class="{{ $user->category === 'Organic' ? 'category-organic' : 'category-inorganic' }}">
                    <td>{{ $user->id }}</td>
                    <td>{{ $user->full_name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->role }}</td>
                    <td>{{ $user->status_text }}</td>
                    <td>{{ $user->category }}</td>
                    <td>{{ $user->created_by_email }}</td>
                    <td>{{ $user->created_at ? $user->created_at->format('F d, Y H:i A') : '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <span class="total-users">
            Total Users: {{ $summary['total_users'] }} 
        </span>
        <br>
        <span class="active-users">
            Active Users: {{ $summary['active_users'] }} 
        </span>
         <br>
        <span class="inactive-users">
             Inactive Users: {{ $summary['inactive_users'] }} 
        </span>
        <br>
        <span class="organic-users">
             Organic Users: {{ $summary['organic_users'] }} 
        </span>
         <br>
         <span class="inorganic-users">
             Inorganic Users: {{ $summary['inorganic_users'] }}
        </span>
    </div> 
</body>
</html>