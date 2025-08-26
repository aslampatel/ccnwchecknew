<table class="table">
    <thead class="capt-table-head">
        <tr>
            <th>ID</th>
            <th>Status</th>
            <th>Due date</th>
            <th>Amount</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        @forelse($vendorInvoices as $vendorInvoice)
        <tr>
            <td>{{ $vendorInvoice->invoice_slug }}</td>
            <td>{{ $vendorInvoice->status }}</td>
            <td>{{ $vendorInvoice->due_date }}</td>
            <td>${{ $vendorInvoice->amount }}</td>
            <td><button class="btn btn-default">-- TBC --</button></td>
        </tr>
        @empty
            <tr>
                <td colspan="9">
                    No invoices yet.
                </td>
            </tr>
        @endforelse
    </tbody>
</table>
