<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>create student Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script>import swal from 'sweetalert';
    </script>
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>

    <style>
        .notify {
            position: fixed;
            top: -60px;
            left: 50%;
            transform: translateX(-50%);
            min-width: 280px;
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
    </style>
</head>

<body>

    <div id="notify" class="notify"></div>
    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li style="color: red">{{ $error }}</li>
            @endforeach
        </ul>
    @endif
    <div id="toast-container" style="position: fixed; top: 20px; right: 20px; z-index: 9999;"></div>
    <form id="studentForm" action="/student/store" method="post" novalidate>
        @csrf
        <div class="container mt-5">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2>Create Student</h2>
                <a href="/records" class="btn btn-secondary">← Back</a>
            </div>
            <input type="hidden" id="student_id" name="id">

            <div class="mb-4">
                <label>Name</label>
                <input type="text" id="student_name" name="student_name" class="form-control" maxlength="20">
                <div class="text-danger error-name"></div>
                @if($errors->has('name'))
                    <div class="error text-danger">{{ $errors->first('name') }}</div>
                @endif
                {{-- <div class="invalid-feedback">Please enter a name (max 50 chars).</div> --}}
            </div>

            <div class="mb-4">
                <label for="student_class" class="form-label">Class</label>
                <select id="student_class" name="student_class"
                    class="form-select @error('student_class') is-invalid @enderror">
                    <option value="" selected disabled>Choose a class...</option>
                    <option value="8th">8th</option>
                    <option value="9th">9th</option>
                    <option value="10th">10th</option>
                    <option value="11th">11th</option>
                    <option value="12th">12th</option>
                    <!-- Add more options as needed -->
                </select>

                {{-- Manual error handling div --}}
                <div class="text-danger error-class"></div>

                {{-- Laravel Validation Error Handling --}}
                @error('student_class')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label for="student_subject" class="form-label">Subject</label>
                <select id="student_subject" name="student_subject"
                    class="form-select @error('student_subject') is-invalid @enderror">
                    <option value="" selected disabled>Choose a subject</option>
                    <option value="English">English</option>
                    <option value="Gujarati">Gujarati</option>
                    <option value="Hindi">Hindi</option>
                    <option value="Maths">Maths</option>
                    <option value="Science">Science</option>
                    <option value="Social Science">Social Science</option>
                    <option value="Computer">Computer</option>

                </select>

                {{-- Manual error handling div --}}
                <div class="text-danger error-subject"></div>

                {{-- Laravel Validation Error Handling --}}
                @error('student_subject')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label>Marks</label>
                <input type="text" id="student_marks" min="0" max="100" name="student_marks" class="form-control"
                    maxlength="3">
                <div class="text-danger error-marks"></div>
                @if($errors->has('marks'))
                    <div class="error text-danger">{{ $errors->first('marks') }}</div>
                @endif
                {{-- <div class="invalid-feedback">Please enter valid marks (0-100).</div> --}}
            </div>

            <div>
                <input type="submit" class="btn btn-primary" value="Submit">
            </div>
    </form>

    </div>




    <script src="{{ asset('js/create.js') }}"></script>
</body>

</html>
