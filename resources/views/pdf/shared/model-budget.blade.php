<x-pdf.app>
    <div class="flex justify-between">
        <div>
            <h3 class="text-xl font-bold">Budget #{{ $budgetId }}</h3>
            <h5>Proposal #{{ $proposal_id }}: {{ $proposal_title }}</h5>
        </div>

        <div class="flex flex-col gap-0 text-xs text-right">
            <span class="font-bold">{{ $partner_name }}</span>
            <span>{{ $partner_email }}</span>
            <span>{{ $partner_node }}</span>
            <span>{{ $partner_country }}</span>
            <span>{{ $partner_phone }}</span>
            <span class="text-black/75">{{ $printed_at }}</span>
        </div>
    </div>

    <table class="w-full mt-10">
        <thead class="bg-gray-200 rounded-lg text-xs">
            <tr>
                <x-pdf.data.th text="ITEM" />
                <x-pdf.data.th text="PRICE" class="text-right" />
                <x-pdf.data.th text="QTY" class="text-right" />
                <x-pdf.data.th text="TAX" class="text-right" />
                <x-pdf.data.th text="TAX TYPE" />
                <x-pdf.data.th text="TOTAL" class="text-right" />
            </tr>
        </thead>
        <tbody>
            @foreach ($items as $item)
                <x-pdf.data.tr>
                    <x-pdf.data.td text="{{ $item['name'] }}" />
                    <x-pdf.data.td class="text-right" text="{{ $item['unit_price'] }}" />
                    <x-pdf.data.td class="text-right" text="{{ $item['quantity'] }}" />
                    <x-pdf.data.td class="text-right" text="{{ $item['tax'] }}" />
                    <x-pdf.data.td text="{{ $item['tax_method'] }}" />
                    <x-pdf.data.td class="text-right" text="{{ $item['total'] }}" />
                </x-pdf.data.tr>
            @endforeach
            <x-pdf.data.tr>
                <x-pdf.data.td colspan="5" class="text-right" text="GROSS TOTAL" />
                <x-pdf.data.td class="text-right" text="{{ $gross_total }}" />
            </x-pdf.data.tr>
            <x-pdf.data.tr>
                <x-pdf.data.td colspan="5" class="text-right" text="TAX TOTAL" />
                <x-pdf.data.td class="text-right" text="{{ $tax_total }}" />
            </x-pdf.data.tr>
            <x-pdf.data.tr>
                <x-pdf.data.td colspan="5" class="text-right" text="NET TOTAL" />
                <x-pdf.data.td class="text-right" text="{{ $net_total }}" />
            </x-pdf.data.tr>
        </tbody>
    </table>

    <div class="mt-10 w-full">
        <div class="text-lg text-xs font-bold">Notes</div>
        <div class="text-justify text-black/75">
            {!! nl2br($notes) !!}
        </div>
    </div>
</x-pdf.app>
