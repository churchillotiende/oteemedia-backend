<x-layouts.page>
    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Payroll">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Bank Settings" />
        </x-slot>
    </x-layouts.page-header>
    <div class="row align-lists-center">
        <div class="col">
            <h3 class="page-title">Currency Conversion</h3>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.html">Dashboard</a></li>
                <li class="breadcrumb-item active">Currency Conversion</li>
            </ul>
        </div>

    </div>
    </div>
    <!-- /Page Header -->

    <!-- Search Filter -->
    <div class="col-md-12 col-sm-6">
        <form action="{{ route('all/employee/search') }}" method="POST">
            @csrf

            <!-- Section 1: Maximum Allowable Deductions -->
            <div class="row">
                <div class="col-md-6">

                    <div class="form-group form-focus select-focus">
                        <div class="row  d-flex flex-nowrap">
                            <div class = "col-md-6">Amount</div>
                            <select class="select floating" name="amount" wire:model.defer = "amount">
                                <option value="100">100</option>
                                <option value="200">200</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group form-focus select-focus">
                        <div class="row  d-flex flex-nowrap">
                            <div class = "col-md-6">Month</div>
                            <select class="select floating">
                                <option value="">September</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group form-focus select-focus">
                        <div class="row  d-flex flex-nowrap">
                            <div class = "col-md-6">Year</div>
                            <select class="select floating">
                                <option value="">2023</option>

                            </select>
                        </div>
                    </div>
                    <div class="form-group form-focus select-focus">
                        <div class="row  d-flex flex-nowrap">
                            <div class = "col-md-6">Currency From</div>
                            <select class="select floating" name = "from_currency" wire:model.defer = "from_currency">
                                <option value="">US Dollar</option>

                            </select>
                        </div>
                    </div>
                    <div class="form-group form-focus select-focus">
                        <div class="row  d-flex flex-nowrap">
                            <div class = "col-md-6">Currency To</div>
                            <select class="select floating" name = "currency_to" wire:model.defer = "currency_to">
                                <option value="">Kenyan Shillings</option>

                            </select>
                        </div>
                    </div>
                    <div class="form-group form-focus select-focus">
                        <div class="row  d-flex flex-nowrap">
                            <div class = "col-md-6">Exchange Rate</div>
                            <input style="width:100%; border: 1px solid lightgray;" />
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="row">
                            <div class="col-md-6">
                                <button type="submit" class="btn btn-secondary btn-block">Update</button>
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
    <!-- /Page Wrapper -->
    @section('script')
        <script>
            $("input:checkbox").on('click', function() {
                var $box = $(this);
                if ($box.is(":checked")) {
                    var group = "input:checkbox[class='" + $box.attr("class") + "']";
                    $(group).prop("checked", false);
                    $box.prop("checked", true);
                } else {
                    $box.prop("checked", false);
                }
            });
        </script>

        <script>
            $(document).ready(function() {
                $('.select2s-hidden-accessible').select2({
                    closeOnSelect: false
                });
            });
        </script>

        <script>
            // select auto id and email
            $('#name').on('change', function() {
                $('#employee_id').val($(this).find(':selected').data('employee_id'));
                $('#email').val($(this).find(':selected').data('email'));
            });
        </script>
    @endsection

</x-layouts.page>
