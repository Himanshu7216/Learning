$(document).ready(function () {


    function showNotification(message, type) {
        let notify = $("#notify");

        notify.removeClass("success error").addClass(type);
        notify.text(message);
        notify.addClass("show");

        setTimeout(() => {
            notify.removeClass("show");
        }, 2000);
    }

    //show errors
    function showError(selector, message) {
        $(selector).text(message);
    }
    //clear error
    function clearError(selector) {
        $(selector).text("");
    }

let editData = localStorage.getItem("editStudent");

if (editData) {
    let student = JSON.parse(editData);
        $("input[type='submit']").val("Update Student");

    $("#student_id").val(student.id);
    $("#student_name").val(student.name);
    $("#student_class").val(student.class);
    $("#student_subject").val(student.subject);
    $("#student_marks").val(student.marks);

    $("h2").text("Update Student");

    // Clear after use
    localStorage.removeItem("editStudent");
}

    //validations
    function validateName() {
        let name = $("#student_name").val().trim();

        if (name === "") {
            showError(".error-name", "Name is required");
            return false;
        } else if (name.length > 255) {
            showError(".error-name", "Max 255 characters allowed");
            return false;
        } else {
            clearError(".error-name");
            return true;
        }
    }

    function validateClass() {
        let studentClass = $("#student_class").val();

        if (!studentClass) {
            showError(".error-class", "Class is required");
            return false;
        } else {
            clearError(".error-class");
            return true;
        }
    }

    function validateSubject() {
        let subject = $("#student_subject").val();

        if (!subject) {
            showError(".error-subject", "Subject is required");
            return false;
        } else {
            clearError(".error-subject");
            return true;
        }
    }

    function validateMarks() {
        let marks = $("#student_marks").val().trim();

        if (marks === "") {
            showError(".error-marks", "Marks are required");
            return false;
        } else if (!/^\d+$/.test(marks)) {
            showError(".error-marks", "Only numbers allowed");
            return false;
        } else if (marks < 0 || marks > 100) {
            showError(".error-marks", "Marks must be between 0 and 100");
            return false;
        } else {
            clearError(".error-marks");
            return true;
        }
    }

    //  Blur Events (Runtime Validation)

    $("#student_name").blur(validateName);
    $("#student_class").blur(validateClass);
    $("#student_subject").blur(validateSubject);
    $("#student_marks").blur(validateMarks);

    // Keypress Restriction
    $("#student_name").keypress(function (e) {
        let char = String.fromCharCode(e.which);
        if (!/^[a-zA-Z\s]+$/.test(char)) {
            e.preventDefault();
        }
    });

    $("#student_marks").keypress(function (e) {
        let char = String.fromCharCode(e.which);
        if (!/^\d+$/.test(char)) {
            e.preventDefault();
        }
    });

    //  Form Submit
    $("#studentForm").on("submit", function (e) {
        e.preventDefault();

        // Validate ALL fields at once
        let isValid = true;

        if (!validateName()) isValid = false;
        if (!validateClass()) isValid = false;
        if (!validateSubject()) isValid = false;
        if (!validateMarks()) isValid = false;

        if (!isValid) {
            // showNotification("Please fill all Fields", "error");
            swal({
                    title: 'Warning' ,
                    text: 'Please fill all Fields',
                    icon: "warning",
                    timer: 2000,
                    buttons: false
                });
            e.preventDefault();
            return;
        }

        //  AJAX Request
        $.ajax({
            url: $(this).attr("action"),
            method: "POST",
            data: $(this).serialize(),
            success: function (response) {
                // showNotification(response.message, "success");
                swal({
                    title: response.status ,
                    text: response.message,
                    icon: "success",
                    timer: 2000,
                    buttons: false
                });
                $("#studentForm")[0].reset();
                $(".text-danger").text("");
            },
            error: function (xhr) {
                if (xhr.status === 422) {
                    let errors = xhr.responseJSON.errors;
                    $(".text-danger").text("");
                    $.each(errors, function (key, value) {
                        if (key === "student_name") {
                            showError(".error-name", value[0]);
                        }

                        if (key === "student_class") {
                            showError(".error-class", value[0]);
                        }

                        if (key === "student_subject") {
                            showError(".error-subject", value[0]);
                        }

                        if (key === "student_marks") {
                            showError(".error-marks", value[0]);
                        }
                    });

                    showNotification(
                        xhr.responseJSON.message || "Validation error",
                        "error",
                    );
                } else {
                    // showNotification("Something went wrong!", "error");
                    swal({
                    title: response.status ,
                    text: response.message,
                    icon: "error",
                    timer: 2000,
                    buttons: false
                });
                }
            },
        });
    });
});
