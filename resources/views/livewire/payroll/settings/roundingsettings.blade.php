@extends('layouts.master')
@section('content')
@section('style')
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.6.3/css/all.css">
    <!-- checkbox style -->
    <link rel="stylesheet" href="{{ URL::to('assets/css/checkbox-style.css') }}">
@endsection
<!-- Page Wrapper -->
<div class="page-wrapper">
    <!-- Page Content -->
    <div class="content container-fluid">
        <!-- Page Header -->
        <div class="page-header">
            <div class="row align-lists-center">
                <div class="col">
                    <h3 class="page-title">Rounding</h3>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.html">Dashboard</a></li>
                        <li class="breadcrumb-item active">Rounding</li>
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
                        <h4>Decimal Places</h4>
                        <h4>Round off to <input value = "2" style = "width:5%" /> decimal places </h4>
                        <div class="form-group">
                            <div class="row  d-flex flex-nowrap">
                                <div class="col-md-5">
                                    <h4>Value</h4>
                                </div>
                                <div class="col-md-5">
                                    <h4>Type Of Rounding</h4>
                                </div>

                            </div>
                        </div>
                        <div class="form-group form-focus select-focus">
                            <div class="row  d-flex flex-nowrap">
                                <div class = "col-md-6">Basic Pay</div>
                                <select class="select floating">
                                    <option value="">Rounding Off</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group form-focus select-focus">
                            <div class="row  d-flex flex-nowrap">
                                <div class = "col-md-6">Gross Pay</div>
                                <select class="select floating">
                                    <option value="">Rounding Off</option>

                                </select>
                            </div>
                        </div>
                        <div class="form-group form-focus select-focus">
                            <div class="row  d-flex flex-nowrap">
                                <div class = "col-md-6">Taxable Income</div>
                                <select class="select floating">
                                    <option value="">Rounding Off</option>

                                </select>
                            </div>
                        </div>
                        <div class="form-group form-focus select-focus">
                            <div class="row  d-flex flex-nowrap">
                                <div class = "col-md-6">Paye</div>
                                <select class="select floating">
                                    <option value="">Rounding Off</option>

                                </select>
                            </div>
                        </div>
                        <div class="form-group form-focus select-focus">
                            <div class="row  d-flex flex-nowrap">
                                <div class = "col-md-6">Net Pay</div>
                                <select class="select floating">
                                    <option value="">Rounding Off</option>

                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="row">
                                <div class="col-md-6">
                                    <button type="submit" class="btn btn-secondary btn-block">Update</button>
                                </div>

                            </div>
                        </div>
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

@endsection
