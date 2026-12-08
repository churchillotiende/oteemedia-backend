<x-layouts.page>
    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Payroll">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Currency Conversion" />
        </x-slot>
    </x-layouts.page-header>
    <div class = "container-fluid">
        <div class="col-md-12 col-sm-6">
            <form action="{{ route('all/employee/search') }}" method="POST">
                @csrf

                <!-- Section 1: Maximum Allowable Deductions -->
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group form-focus select-focus">
                            <div class="row  d-flex flex-nowrap">
                                <div class = "col-md-6">Month</div>
                                <select class="select" wire:model = "month">
                                    <option value="">-- Select --</option>
                                    <option value="September">September</option>
                                    <option value="September">October</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group form-focus select-focus">
                            <div class="row  d-flex flex-nowrap">
                                <div class = "col-md-6">Year</div>
                                <select class="select floating" wire:model = "year">
                                    <option value="2023">2023</option>
                                    <option value="2024">2024</option>

                                </select>
                            </div>
                        </div>
                        <div class="form-group form-focus select-focus">
                            <div class="row  d-flex flex-nowrap">
                                <div class = "col-md-6">Currency From</div>
                                <select class="select floating" name = "from_currency" wire:model.defer = "currency_from">
                                    <option value="USD">US Dollar</option>
                                    <option value="KES">Kenyan Shillings</option>

                                </select>
                            </div>
                        </div>
                        <div class="form-group form-focus select-focus">
                            <div class="row  d-flex flex-nowrap">
                                <div class = "col-md-6">Currency To</div>
                                <select class="select floating" name = "currency_to" wire:model.defer = "currency_to">
                                    <option value="KES">Kenyan Shillings</option>
                                    <option value="USD">US Dollar</option>

                                </select>
                            </div>
                        </div>
                        <div class="form-group form-focus select-focus">
                            <div class="row  d-flex flex-nowrap">
                                <div class = "col-md-6">Exchange Rate</div>
                                <input name = "exchange_rate" wire:model.lazy = "exchange_rate" style="width:100%; border: 1px solid lightgray;" />
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="row">
                                <div class="col-md-6">
                                    <button type="submit" wire:click.prevent = "store()" class="btn btn-secondary btn-block">Update</button>
                                </div>
                                <div class="col-md-6">
                                    <button type="submit" class="btn border border btn-block" style = "color:#000">Cancel</button>
                                </div>

                            </div>
                        </div>
                    </div>

                </div>
                <div class="form-group">
                    <div class="row col-md-8">
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-sm btn-success btn-block"> Refresh </button>
                        </div>
                        <div class="col-md-2">
                            <button type="reset" class="btn border btn-sm btn-block"> + New </button>
                        </div>
                        <div class="col-md-2">
                            <button style="color:#fff" class="btn btn-warning btn-sm btn-block"> Delete </button>
                        </div>
                    </div>

                </div>
                <div class="row col-md-9 d-flex flex-nowrap">
                    <div class="col-md-3">
                        <h5>Default Currency</h5>
                    </div>
                    <div class="col-md-3">
                        <select class="select floating">
                            <option value="">Kenyan Shillings</option>
                            <option value="1">US Dollar</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        Update
                    </div>
                </div>
            </form>

        </div>

    </div>
    </div>
    </div>

</x-layouts.page>
