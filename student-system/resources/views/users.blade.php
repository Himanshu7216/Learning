<!DOCTYPE html>
<html>

<head>
    <title>Laravel 12 Yajra Datatables Tutorial</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- DataTables CSS -->
    <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">

    <!-- jQuery FIRST -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>

    <!-- Bootstrap 5 DataTables -->
    <script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
</head>

<body>

    <!-- USER MODAL -->

<div class="modal fade" id="userModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="modalHeading">Add User</h5>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal">
                </button>
            </div>

            <div class="modal-body">

                <input type="hidden" id="user_id">

                <div class="mb-3">
                    <label>Name</label>

                    <input type="text"
                           id="name"
                           class="form-control">
                </div>

                <div class="mb-3">
                    <label>Email</label>

                    <input type="email"
                           id="email"
                           class="form-control">
                </div>
                <div class="mb-3 password">
                    <label>Password</label>

                    <input type="text"
                           id="password"
                           class="form-control">
                </div>

            </div>

            <div class="modal-footer">

                <button class="btn btn-primary"
                        id="saveUser">
                    Save
                </button>

            </div>

        </div>
    </div>
</div>

<div class="container">
    <div class="card mt-5 ">
            <div class="mb-3">
                <button class="btn btn-success" id="addUserBtn">
                    Add User
                </button>
            </div>
            <h3 class="card-header p-3">Laravel 12 Yajra Datatables </h3>

            <div class="card-body">
                <table class="table table-bordered yajra-datatable">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>

</body>

<script>

$(document).ready(function () {

    let save_method = 'add';

    // =========================
    // DATATABLE
    // =========================

    var table = $('.yajra-datatable').DataTable({

        processing: true,
        serverSide: true,

        ajax: "{{ route('users.index') }}",

        columns: [
            { data: 'id', name: 'id' },
            { data: 'name', name: 'name' },
            { data: 'email', name: 'email' },
            { data: 'action', name: 'action', orderable: false, searchable: false },
        ]
    });

    // =========================
    // BOOTSTRAP MODAL INSTANCE
    // =========================

    var userModal = new bootstrap.Modal(document.getElementById('userModal'));

    // =========================
    // ADD USER
    // =========================

    $('#addUserBtn').click(function () {

        save_method = 'add';

        $('#modalHeading').text('Add User');

        $('#user_id').val('');
        $('#name').val('');
        $('#email').val('');
        $('#password').val('');

        userModal.show();
    });

    // =========================
    // EDIT USER
    // =========================

    $(document).on('click', '.edit', function () {

        save_method = 'update';
        $('.password').hide();

        $('#modalHeading').text('Edit User');


        $('#user_id').val($(this).data('id'));
        $('#name').val($(this).data('name'));
        $('#email').val($(this).data('email'));

        userModal.show();
    });

    // =========================
    // SAVE / UPDATE
    // =========================

    $('#saveUser').click(function () {

        let url = '';

        if (save_method == 'add') {

            url = "{{ route('store.user') }}";

        } else {

            url = "{{ route('update.user') }}";
        }

        $.ajax({
            url: url,
            type: "POST",

            data: {
                _token: "{{ csrf_token() }}",
                id: $('#user_id').val(),
                name: $('#name').val(),
                email: $('#email').val(),
                password: $('#password').val()
            },


            success: function (response) {
                userModal.hide();
                table.ajax.reload(null, false);
                alert(response.message);
            },

            error: function (xhr) {
                console.log(xhr.responseText);
                alert('Something went wrong');
            }

        });

    });

    // =========================
    // DELETE USER
    // =========================

    $(document).on('click', '.delete', function () {

        if (!confirm('Are you sure?')) {
            return;
        }

        let id = $(this).data('id');

        $.ajax({

            url: "{{ route('delete.user') }}",
            type: "POST",

            data: {
                _token: "{{ csrf_token() }}",
                id: id
            },

            success: function (response) {

                table.ajax.reload(null, false);

                alert(response.message);
            }
        });
    });
});

</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</html>
