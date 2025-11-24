var designationModule = (function () {

    var designationTable = "";

    // 1. Load DataTable
    function tableDesignation() {
        designationTable = $('#designationTable').DataTable({
            "processing": true,
            "serverSide": false,
            "responsive": true,
            "ajax": {
                url: base_url + "/designation-list",
                type: "GET",
            },
            "language": {
                "paginate": {
                    "previous": "Prev",
                    "next": "Next",
                    "first": "First",
                    "last": "Last"
                }
            },
            "columns": [
                { data: 'id', orderable: false },
                { data: 'designation', orderable: false },
                { data: 'action', orderable: false },
            ]
        });
    }

    // 2. Add Designation
    function addDesignation() {
        $("#savedesignation").on("click", function () {
            saveDesignation();
        });
    }

    // 3. Save Designation
    function saveDesignation() {

        var designation = $("#designation").val();

        if (designation.trim() === "") {
            swal("Warning!", "Designation field is required!", "warning");
            return;
        }

        let formData = new FormData();
        formData.append("designation", designation);
        formData.append("_token", $('meta[name="csrf-token"]').attr('content'));

        $.ajax({
            url: base_url + "/designation-save",
            type: "POST",
            data: formData,
            contentType: false,
            processData: false,
            dataType: "json",

            success: function (res) {
                if (res.status === 1) {
                    swal("Success!", res.msg, "success").then(() => {
                        $("#designationForm")[0].reset();
                        $("#addDesignationModal").modal('hide');
                        designationTable.ajax.reload();
                    });
                } else {
                    swal("Error!", res.msg, "error");
                }
            },

            error: function () {
                swal("Error!", "Something went wrong!", "error");
            }
        });
    }

    // 4. Edit Designation
    function editDesignation() {
        $("body").on("click", ".edit-designation", function () {

            var id = $(this).data("id");

            $.ajax({
                url: base_url + "/designation-edit",
                type: "POST",
                data: {
                    id: id,
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                dataType: "json",

                success: function (res) {

                    if (res.status === 1) {
                        $("#addDesignationModal").modal("show");

                        $("#designation").val(res.data.designation);

                        $("#savedesignation")
                            .attr("data-id", id)
                            .off("click")
                            .on("click", function () {
                                updateDesignation(id);
                            });

                    } else {
                        swal("Error!", res.msg, "error");
                    }
                }
            });

        });
    }

    // 5. Update Designation
    function updateDesignation(id) {

        var designation = $("#designation").val();

        if (designation.trim() === "") {
            swal("Warning!", "Designation field is required!", "warning");
            return;
        }

        $.ajax({
            url: base_url + "/designation-update",
            type: "POST",
            data: {
                id: id,
                designation: designation,
                _token: $('meta[name="csrf-token"]').attr('content'),
            },
            dataType: "json",

            success: function (res) {
                if (res.status === 1) {

                    swal("Updated!", res.msg, "success").then(() => {
                        $("#designationForm")[0].reset();
                        $("#addDesignationModal").modal("hide");
                        designationTable.ajax.reload();
                    });

                } else {
                    swal("Error!", res.msg, "error");
                }
            }
        });
    }

    return {
        init: function () {
            tableDesignation();
            addDesignation();
            editDesignation();
        }
    };

}());

$(document).ready(function () {
    designationModule.init();
});
