<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Division Output Report</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; }

        .title { font-size: 16px; font-weight: bold; text-align: center; margin: 0 0 10px; }

        table.info { border-collapse: collapse; margin-bottom: 12px; }
        table.info td { border: none; padding: 1px 6px 1px 0; }
        table.info td.label { font-weight: bold; width: 80px; }

        table.data { width: 100%; border-collapse: collapse; }
        table.data th, table.data td { border: 1px solid #999; padding: 3px 5px; }
        table.data thead th { background: #e5e7eb; }
        table.data thead { display: table-header-group; } /* repeat header on each page */
        table.data tr { page-break-inside: avoid; }
        .num { text-align: right; }
        table.data tfoot td { font-weight: bold; background: #f3f4f6; }
    </style>
</head>
<body>
    <div class="title">DIVISION OUTPUT REPORT</div>

    <table class="info">
        <tr>
            <td class="label">Printed</td>
            <td>: {{ now()->format('Y-m-d H:i') }}</td>
        </tr>
        @foreach ($filters as $label => $value)
            <tr>
                <td class="label">{{ $label }}</td>
                <td>: {{ filled($value) ? $value : 'All' }}</td>
            </tr>
        @endforeach
    </table>

    <table class="data">
        <thead>
            <tr>
                @foreach ($columns as $heading)
                    <th>{{ $heading }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @foreach ($data as $row)
                <tr>
                    @foreach (array_keys($columns) as $field)
                        @if ($field === 'out_qty_pcs')
                            <td class="num">{{ number_format((float) $row->{$field}) }}</td>
                        @else
                            <td>{{ $row->{$field} }}</td>
                        @endif
                    @endforeach
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="{{ count($columns) - 1 }}">TOTAL</td>
                <td class="num">{{ number_format($data->sum(fn ($r) => (float) $r->out_qty_pcs)) }}</td>
            </tr>
        </tfoot>
    </table>
</body>
</html>