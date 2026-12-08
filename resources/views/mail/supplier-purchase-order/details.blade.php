{{-- blade-formatter-disable --}}
<x-mail::message>
# Purchase Order #{{$purchaseOrder->id}}

<x-mail::table>
|  #  | Item | Quantity | Unit Price | Sub Total |
| --- | :--- | -------: | ---------: | --------: |
@foreach ($purchaseOrder->items as $item)
| {{$loop->iteration}} | {{$item->item}} | {{$item->quantity}} | {{$item->rate}} | {{$item->amount}} |
@endforeach
| | | | Sub Total | {{$purchaseOrder->subtotal}} |
| | | | Tax | {{$purchaseOrder->tax_amount}} |
| | | | Total Amount | {{$purchaseOrder->total_amount}} |
</x-mail::table>


Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
