<!DOCTYPE html>
<html lang="en">
<head>
    <title>Employee</title>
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
                    <h4 class="text-blue h4">Employee Table</h4>

                    <!-- ADD EMPLOYEE BUTTON -->
                    <button type="button" class="btn btn-primary waves-effect waves-light"
                            data-bs-toggle="modal" data-bs-target="#addEmployeeModal">
                        <i class="fi fi-rr-plus me-1"></i> Add Employee
                    </button>
                </div>

                <div class="pb-20">
                    <table class="table stripe hover nowrap" id="employeeTable" width="100%">
                        <thead>
                        <tr>
                            <th>Employee ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Department</th>
                            <th>Designation</th>
                            <th>Profile Photo</th>
                            <th>Action</th>
                        </tr>
                        </thead>

                        <tbody>
                        <!-- Data load by AJAX -->
                        </tbody>

                    </table>
                </div>
            </div>
        </div>
        <!-- ADD EMPLOYEE MODAL -->
        <div class="modal fade" id="addEmployeeModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header py-3">
                        <h5 class="modal-title">Add Employee</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <form id="employeeForm" enctype="multipart/form-data">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Name</label>
                                <input type="text" class="form-control" id="fullName" name="name">
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Email</label>
                                    <input type="email" class="form-control" id="email" name="email">
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Phone</label>
                                    <input type="text" class="form-control" id="phone" name="phone">
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Department</label>
                                    <select class="form-select" id="department" name="department">
                                        <option selected disabled>Select Department</option>
                                        <option>HR</option>
                                        <option>Development</option>
                                        <option>Sales</option>
                                        <option>Marketing</option>
                                    </select>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Designation</label>
                                    <input type="text" class="form-control" id="designation" name="designation">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Profile Photo (Single)</label>
                                <input type="file" class="form-control" id="photo" name="photo" accept="image/*">
                            </div>

                            <div class="text-end">
                                <button type="button" class="btn btn-success" id="saveEmployee">Submit</button>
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
<script src="{{URL::asset('public/frontend/assets/js/employee.js')}}?v=>{{time()}}"></script>

</body>
</html>
