<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Payment Vouchers">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Payment Vouchers" />
        </x-slot>        

    </x-layouts.page-header>
@if ($payments)
    <x-card.base>        
        <x-data.table>
            <x-slot:thead>
                <th>#</th>
                <th>Ref No</th>
                <th>Receipt</th>
                <th>Total Amount</th>
                <th>Withheld Amount</th>
                <th>Amount Paid</th>
                <th>Date</th>                
            </x-slot>
            <x-slot:tbody>
                @forelse ($payments as $payment)
                    <tr>
                        <td>                            
                            <a wire:click="exportPdf({{ $payment->id }})">
                                <i class="fas fa-file-pdf" style="font-size: 12px; margin-left: 5px; color: red;"></i>
                            </a>
                        </td>
                        <td>{{ $payment->reference_number }}</td>
                        <td>{{ $payment->receipt_no }}</td>
                        <td>{{ $payment->amount }}</td>
                        <td>{{ $payment->withholding_tax }}</td>
                        <td>{{ $payment->amount_paid }}</td>
                        <td>{{ $payment->payment_date }}</td>                       
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">
                            No Payment Vouchers
                        </td>
                    </tr>
                @endforelse
            </x-slot:tbody>
        </x-data.table>
    </x-card.base>
@endif

</x-layouts.page>
