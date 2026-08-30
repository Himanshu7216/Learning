$(document).ready(function () {
    // Load initial data
    fetchData(1);

    //  Search
    $("#search").on("keyup", function () {
        fetchData(1);
    });

    //  Pagination click
    $(document).on("click", "#paginationLinks a", function (e) {
        e.preventDefault();

        let url = $(this).attr("href");

        if (url) {
            fetchData(url.split("page=")[1]);
        }
    });

    function fetchData(page) {
        let query = $("#search").val();

        $.ajax({
            url: "/records?page=" + page,
            type: "GET",
            data: { search: query },

            success: function (res) {
                let rows = "";

                if (res.data.length === 0) {
                    rows = `<tr><td colspan="4" class="text-center">No records found</td></tr>`;
                } else {
                    res.data.forEach(function (student) {
                        rows += `
                            <tr>
                                <td>${student.name}</td>
                                <td>${student.class}</td>
                                <td>${student.subject}</td>
                                <td>${student.marks}</td>
                                <td>${student.created_at_formatted}</td>
                                <td>
                                    <div class="d-flex justify-content-center gap-2">
                                        <button class="btn btn-sm btn-warning editBtn"
                                                        data-id="${student.id}"
                                                        data-name="${student.name}"
                                                        data-class="${student.class}"
                                                        data-subject="${student.subject}"
                                                        data-marks="${student.marks}">
                                                        Edit
                                                    </button>
                                                    <button class="btn btn-sm btn-danger deleteBtn"
                                            data-id="${student.id}">
                                            Delete
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        `;
                    });
                }

                $("#studentTable").html(rows);
                $("#paginationLinks").html(res.pagination);

                $("#pdfData").val(JSON.stringify(res.data));
            },
        });
    }

    // 🔍 Live Search
    // $('#search').on('keyup', function () {
    //     let query = $(this).val();

    //     $.ajax({
    //         url: "/records",
    //         type: "GET",
    //         data: { search: query },
    //         success: function (data) {

    //             let rows = '';

    //             if (data.length === 0) {
    //                 rows = `<tr><td colspan="4" class="text-center text-danger">No records found</td></tr>`;
    //             } else {
    //                 data.forEach(function (student) {
    //                     rows += `
    //                         <tr>
    //                             <td>${student.name}</td>
    //                             <td>${student.class}</td>
    //                             <td>${student.subject}</td>
    //                             <td>${student.marks}</td>
    //                         </tr>
    //                     `;
    //                 });
    //             }

    //             $('#studentTable').html(rows);
    //         }
    //     });
    // });

    // --- Import File Validation ---

    // Click button → open file picker
    $("#importBtn").on("click", function () {
        $("#fileInput").click();
    });

    // When file selected → submit form
    $("#fileInput").on("change", function () {
        $("#import_file").submit();
    });

    $("#import_file").submit(function (e) {
        e.preventDefault();
        const fileInput = $(this).find('input[name="file"]')[0];
        const file = fileInput.files[0];
        const allowedExtensions = /(\.csv|\.xlsx|\.xls)$/i;
        const maxSize = 2 * 1024 * 1024;

        if (!file) {
            e.preventDefault();
        }

        if (!allowedExtensions.exec(file.name)) {
            alert("Invalid file type. Please upload CSV or Excel.");
            fileInput.value = "";
            e.preventDefault();
        }

        if (file.size > maxSize) {
            alert("File size exceeds 2MB.");
            fileInput.value = "";
            e.preventDefault();
        }

        let formData = new FormData(this);

        $.ajax({
            url: "/import",
            type: "POST",
            data: formData,
            contentType: false,
            processData: false,

            success: function (res) {
                // showNotification(res.message, res.status);
                if (res.status == "success") {
                    swal({
                        title: "success",
                        text: res.message,
                        icon: "success",
                        timer: 3000,
                        buttons: false,
                    });
                    setTimeout(function () {
                        window.location.href = "records";
                    }, 3000);
                } else if (res.status == "error") {
                    swal({
                        title: "error",
                        text: res.message,
                        icon: "error",
                        timer: 2000,
                        buttons: false,
                    });
                }
            },

            error: function (xhr) {
                let msg = "Something went wrong";

                if (xhr.responseJSON && xhr.responseJSON.message) {
                    msg = xhr.responseJSON.message;
                }

                // showNotification(msg, "error");
                swal({
                    title: "error",
                    text: msg,
                    icon: "error",
                    timer: 3000,
                    buttons: false,
                });
            },
        });
    });
    $("#export_file").on("submit", function () {
        let searchValue = $("#search").val();
        $("#exportSearch").val(searchValue);
    });

    $(document).on("click", ".editBtn", function () {
        let student = {
            id: $(this).data("id"),
            name: $(this).data("name"),
            class: $(this).data("class"),
            subject: $(this).data("subject"),
            marks: $(this).data("marks"),
        };

        // Store in localStorage (simple way)
        localStorage.setItem("editStudent", JSON.stringify(student));

        window.location.href = "/create_student";
    });

    $(document).on("click", ".deleteBtn", function () {
        let id = $(this).data("id");

        swal({
            title: "Are you sure?",
            text: "This record will be permanently deleted!",
            icon: "warning",
            buttons: ["Cancel", "Yes, delete it!"],
            dangerMode: true,
        }).then((willDelete) => {
            if (willDelete) {
                $.ajax({
                    url: "/student/delete",
                    type: "POST",
                    data: {
                        id: id,
                        _token: $('meta[name="csrf-token"]').attr("content"),
                    },

                    success: function (res) {
                        swal({
                            title: "Deleted!",
                            text: res.message,
                            icon: "success",
                            timer: 2000,
                            buttons: false,
                        });

                        // Reload table without refresh
                        fetchData(1);
                    },

                    error: function () {
                        swal("Error", "Something went wrong", "error");
                    },
                });
            }
        });
    });

    function showNotification(message, type) {
        let notify = $("#notify");

        notify.removeClass("success error").addClass(type);
        notify.text(message);
        notify.addClass("show");

        setTimeout(() => {
            notify.removeClass("show");
        }, 2000);
    }
});
