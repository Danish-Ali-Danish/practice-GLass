@extends('layouts.master')
@section('content')
<div class="container-fluid">
    <style>
        .custom-width {
            width: 130%;
        }
    </style>
    <!-- General Info -->
    <form id="projectForm">
        @csrf
        <div class="row g-3">
            <div class="col-12">
                <div class="card mb-3 shadow-sm ">
                    <div class="card-header">General Information</div>
                    <div class="d-flex justify-content-between">
                        <div class="card-body row g-3">
                            <div class="col-md-3">
                                <label class="form-label">WORKORDER NO :</label>
                                <input type="text" class="form-control" id="workOrderNo" />
                                <small class="text-danger d-none" id="errorWorkOrderNo"></small>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">CUSTOMER NAME</label>
                                <input type="text" class="form-control" id="customerName" />
                                <small class="text-danger d-none" id="errorCustomerName"></small>
                            </div>

                            <div class="col-md-3">
                                <label class="form-label">Date</label>
                                <input type="date" class="form-control" id="date" required />
                                <small class="text-danger d-none" id="errorDate"></small>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">CUSTOMER MOB NO :</label>
                                <input type="number" class="form-control" id="customerMobNo" required />
                                <small class="text-danger d-none" id="errorCustomerMobNo"></small>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">WORK ORDER TYPE :</label>
                                <input type="text" class="form-control" id="workOrderType" required />
                                <small class="text-danger d-none" id="errorWorkOrderType"></small>
                            </div>

                            <div class="col-md-3">
                                <label class="form-label">CUSTOMER REF :</label>
                                <input type="text" class="form-control" id="customerRef" required />
                                <small class="text-danger d-none" id="errorCustomerRef"></small>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label ">GLASS SPECIFICATION</label>

                                <textarea class="form-control custom-width " id="glassSpecification"
                                    rows="2"></textarea>
                            </div>
                        </div>
                        <div class="card-body row ">
                            <div class="col-md-12 gap-2">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="myCheckbox" value="option1">
                                    <label class="form-check-label" for="myCheckbox">
                                       CUTTING
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="myCheckbox" value="option1">
                                    <label class="form-check-label" for="myCheckbox">
                                        GRINDING & SEAMING
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="myCheckbox" value="option1">
                                    <label class="form-check-label" for="myCheckbox">
                                        POLISHING & BEVELING
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="myCheckbox" value="option1">
                                    <label class="form-check-label" for="myCheckbox">
                                       DRILLING & SANDBLASTING
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="myCheckbox" value="option1">
                                    <label class="form-check-label" for="myCheckbox">
                                       TEMPERING & BENDING
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="myCheckbox" value="option1">
                                    <label class="form-check-label" for="myCheckbox">
                                        LAMINATION
                                    </label>
                                </div>
                                 <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="myCheckbox" value="option1">
                                    <label class="form-check-label" for="myCheckbox">
                                       SMART FILM
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="myCheckbox" value="option1">
                                    <label class="form-check-label" for="myCheckbox">
                                       PACKING
                                    </label>
                                </div>

                            </div>
                        </div>
                    </div>



                </div>
            </div>
    </form>

    <!-- Item Form -->
    <form id="itemForm" class="mb-3">
        <div class="row g-3">
            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-header">Add Items</div>
                    <div class="card-body row g-3">

                        <div class="col-md-3 position-relative">
                            <label>Item Code</label>
                            <input type="text" class="form-control" id="itemCodeInput"
                                placeholder="Search Item Code...">
                            <div class="dropdown-menu search-dropdown"></div>
                            <small class="text-danger d-none" id="errorItemCode"></small>
                        </div>

                        <div class="col-md-4 position-relative">
                            <label>Description</label>
                            <input type="text" class="form-control" id="itemDescInput"
                                placeholder="Search Description...">
                            <div class="dropdown-menu search-dropdown"></div>
                            <small class="text-danger d-none" id="errorItemDesc"></small>
                        </div>

                        <div class="col-md-2">
                            <label>UOM</label>
                            <input type="text" class="form-control" id="itemUom" readonly>
                        </div>

                        <div class="col-md-2">
                            <label>Quantity</label>
                            <input type="number" class="form-control" id="itemQty">
                            <small class="text-danger d-none" id="errorItemQty"></small>
                        </div>

                        <div class="col-md-1 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100" id="addItemBtn">Add Item</button>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </form>

    <!-- Items Table -->
    <div class="row g-3">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header">Items List</div>
                <div class="card-body">
                    <table class="table datatables" id="itemsTable">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Item Code</th>
                                <th>Description</th>
                                <th>UOM</th>
                                <th>Quantity</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <button class="btn btn-success mt-3" id="saveReqBtn">Save Requisition</button>

</div>
@endsection