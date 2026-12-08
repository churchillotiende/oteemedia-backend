<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Approval Workflow">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="View Approval Workflow" />
        </x-slot>
        <x-slot:actions>
            <x-action.back-link href="{{ route('approval-workflows.index') }}" />
        </x-slot>
    </x-layouts.page-header>

    <main class="row">
        <x-card.base>
            <div class="row">
                <div class="col-md-12">
                    <div class="row">
                        <div class="col-4 col-md-4 py-2">
                            Type
                        </div>
                        <div class="col-8 col-md-8 py-2">
                            @if ($approvalWorkflow->type == 'purchase_order')
                                Purchase Order
                            @elseif($approvalWorkflow->type == 'requisition')
                                Requisition
                            @endif
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-4 col-md-4 py-2">
                            Stages
                        </div>
                        <div class="col-8 col-md-8 py-2">
                            {{ $approvalWorkflow->stages }}
                        </div>
                    </div>
                </div>
            </div>
        </x-card.base>
        <div class="py-2"></div>
        @if ($approvalWorkflow->notes)
            <x-card.base>
                <div class="row">
                    <div class="col-md-12">
                        <div class="row">
                            <div class="col-4 col-md-4 py-2">
                                Notes
                            </div>
                            <div class="col-8 col-md-8 py-2">
                                {{ $approvalWorkflow->notes }}
                            </div>
                        </div>
                    </div>
                </div>
            </x-card.base>
        @endif
        <div class="py-2"></div>

        <x-card.base>
            <h4>Approvers</h4>
            <x-data.table>
                <x-slot:thead>
                    <th>#</th>
                    <th>Approver </th>
                    <th>Stage </th>
                </x-slot>
                <x-slot:tbody>
                    @forelse ($approvalWorkflow->items as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->user->first_name }} {{ $item->user->surname }}</td>
                            <td>{{ $item['approval_stage'] }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3">
                                No approvers were found for this type.
                            </td>
                        </tr>
                    @endforelse

                </x-slot:tbody>
            </x-data.table>
        </x-card.base>
    </main>
</x-layouts.page>
