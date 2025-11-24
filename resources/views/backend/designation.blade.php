<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Designation</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    @include('backend.layouts.stylesheets')
</head>

<body>
<div class="page-layout">
    @include('backend.layouts.header')
    @include('backend.layouts.sidebar')
    <main class="app-wrapper">

        <div class="min-height-200px">
            <div class="card-box mb-30">
                <div class="pd-20 d-flex justify-content-between align-items-center">
                    <h4 class="text-blue h4">Designation Table</h4>

                    <!-- ADD EMPLOYEE BUTTON -->
                    <button type="button" class="btn btn-primary waves-effect waves-light"
                            data-bs-toggle="modal" data-bs-target="#addDesignationModal">
                        <i class="fi fi-rr-plus me-1"></i> Add Designation
                    </button>
                </div>

                <div class="pb-20">
                    <table class="table stripe hover nowrap" id="designationTable" width="100%">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Designation</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
        <!-- ADD EMPLOYEE MODAL -->
        <div class="modal fade" id="addDesignationModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header py-3">
                        <h5 class="modal-title">Add Designation</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <form id="designationForm" enctype="multipart/form-data">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Designation</label>
                                <input type="text" class="form-control" id="designation" name="designation">
                            </div>
                            <div class="text-end">
                                <button type="button" class="btn btn-success" id="savedesignation">Submit</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

    </main>

    @include('backend.layouts.footer')

</div>

@include('backend.layouts.script')
<script src="{{URL::asset('public/frontend/assets/js/designation.js')}}"></script>

</body>
</html>
