<!DOCTYPE html>
<html lang="en">
{{-- {{dd($data)}} --}}
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Student Records</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/jquery.validation/1.19.5/jquery.validate.min.js"></script>
    <script>import swal from 'sweetalert';
</script>
<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
    <style>
        .btn-import {
            background-color: #007bff;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }

        .btn-import:hover {
            background-color: #0056b3;
        }

        #fileName {
            margin-top: 10px;
            font-style: italic;
            color: #555;
        }
.pagination {
    display: flex;
    justify-content: center;
}

.pagination li {
    list-style: none; /* removes bullet dots */
}
.notify {
    position: fixed;
    top: -60px;
    left: 50%;
    transform: translateX(-50%);
    min-width: 250px;
    padding: 12px 20px;
    border-radius: 6px;
    text-align: center;
    color: #fff;
    font-weight: 500;
    z-index: 9999;
    transition: top 0.4s ease;
}

.notify.show {
    top: 20px;
}

.notify.success {
    background: #28a745;
}

.notify.error {
    background: #dc3545;
}
td .btn {
    min-width: 70px;
}

td .btn-warning {
    color: #fff;
}
    </style>
</head>

<body>
    <div id="notify" class="notify"></div>
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif --}}

    <div class="container mt-5">
        <div class="mt-3 d-flex flex-wrap justify-content-between align-items-center gap-2">

            <div class="search-box position-relative">
                <input type="text" id="search" class="form-control search-input"
                    placeholder="Search by name or class...">
            </div>

            <div class="d-flex gap-2 flex-wrap align-items-center">
                <form action="/import" method="POST" enctype="multipart/form-data" id="import_file">
                    @csrf
                    <input type="file" name="file" id="fileInput" hidden />
                    <button type="submit" id="importBtn" class="btn btn-secondary">Import</button>
                </form>

                <form action="/export" method="POST" enctype="multipart/form-data" id="export_file">
                    @csrf
                    {{-- <input type="hidden" name="file" value="{{ $data }}"> --}}
                    <input type="hidden" name="search" id="exportSearch">
                    <button type="submit" class="btn btn-secondary m-1">export</button>
                </form>


                <form action="{{ route('page.download') }}" method="post">
                    @csrf
                    {{-- <input type="hidden" name="record" value="{{ $data }}"> --}}
                    <input type="hidden" name="record" id="pdfData">
                    {{-- <input type="hidden" name="record" value='@json($data->items())'> --}}
                    <button type="submit" class="btn btn-primary m-1">Download</button>
                </form>
            </div>



            {{-- show marksheet --}}
            {{-- <form action="/download_marksheet" method="post" id="create_repost">
                @csrf
                <input type="hidden" name="record" value="{{ $data }}">
                <button type="submit" class="btn btn-success m-1">show marksheet</button>
            </form> --}}

            <div class=" p-3 d-flex justify-content-end">
                <a href="/create_student" class="btn btn-success">Create New Record</a>
            </div>

        </div>
        <table class="table table-bordered">
            <thead class="table-light">
                <tr>
                    <th scope="col"  class="text-center">Name</th>
                    <th scope="col"  class="text-center">Class</th>
                    <th scope="col"  class="text-center">Subject</th>
                    <th scope="col"  class="text-center">Marks</th>
                    <th scope="col" class="text-center">Created At</th>
                    <th scope="col"  class="text-center">Action</th>
                </tr>
            </thead>
            <tbody id="studentTable">
                @foreach ($data as $student)
            {{-- {{ dd($student->created_at) }} --}}
                    <tr>
                        <td class="text-center">{{ $student->name }}</td>
                        <td class="text-center">{{ $student->class }}</td>
                        <td class="text-center">{{ $student->subject }}</td>
                        <td class="text-center">{{ $student->marks }}</td>
                        <td class="text-center">{{ format_date('d-M-Y',$student->created_at) }}</td>

                    </tr>
                @endforeach

        </table>

<div id="paginationLinks"></div>
    </div>
</body>


<script src="{{ asset('js/records.js') }}"></script>

</html>
