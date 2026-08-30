{{-- {{ print_r($data) }} --}}

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>10th Marksheet Template</title>
    <!-- Include Bootstrap CSS -->
    {{-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"> --}}
    <style>

        /* Inject local Bootstrap CSS */
        {!! file_get_contents(public_path('bootstrap-5.3.8-dist/css/bootstrap.min.css')) !!}

        /* Fixes for PDF rendering */
        body { background-color: white !important; -webkit-print-color-adjust: exact; }
        .card { border: 1px solid #dee2e6 !important; margin-bottom: 20px; }
        .table-dark { background-color: #212529 !important; color: white !important; }

        @media print {
            .no-print {
                display: none;
            }

            body {
                padding: 0;
            }

            .card {
                border: none;
            }
        }


    </style>
</head>

<body class="bg-light">
    @foreach ($data as $student)
        <div class="container mt-5">
            <div class="card shadow-lg">
                <div class="card-body">


                    <!-- Student Details -->
                    <div class="row mb-4 bg-light p-3 rounded">
                        <div class="col-md-6">
                            <p><strong>Name:</strong>{{ $student['name'] }}</p>

                        </div>
                        <div class="col-md-6 text-md-end">
                            <p><strong>Class:</strong> {{ $student['class'] }}</p>
                        </div>
                    </div>
                    @php
                        $total_marks = 0;
                        $max_marks = count($student['subjects']) * 100;
                    @endphp

                    <!-- Marks Table -->
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-hover">
                            <thead class="table-dark">
                                <tr>

                                    <th>Subject Name</th>
                                    <th>Total Marks</th>
                                    <th>Marks Obtained</th>
                                    <th>Subject Wise Grade</th>
                                </tr>
                            </thead>
                            <tbody>

                                @foreach ($student['subjects'] as $subjects)

                                    <tr>
                                        <td>{{$subjects['subject']}}</td>
                                        <td>100</td>
                                        <td>{{ $subjects['marks'] }}</td>
                                        <td>@if ($subjects['marks'] >= 75) A
                                        @elseif ($subjects['marks'] >= 60) B
                                            @elseif ($subjects['marks'] >= 50) C
                                            @else D
                                            @endif</td>
                                    </tr>

                                    @php
                                        $total_marks += $subjects['marks'];
                                    @endphp

                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr class="table-secondary fw-bold">
                                    <td colspan="2">Total</td>
                                    <td colspan="2">{{ $total_marks }} / {{$max_marks}}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
    @endforeach

                @php
                    $persantage = calculate_persantage($total_marks,$max_marks);
                @endphp
                <!-- Summary -->
                <div class="row mt-4">
                    <div class="col-md-6">
                        <p><strong>Percentage:</strong> {{ number_format($persantage, 2) }} %</p>
                        <p><strong>Result:</strong> @if($persantage >= 35)<span class="text-success fw-bold"> Pass</span>
                            @else <span class="text-danger fw-bold">Fail</span>
                            @endif
                        </p>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <p><strong>Grade :
                                @if($persantage >= 75) A
                                @elseif($persantage >= 60) B
                                @elseif($persantage >= 50) C
                                @else D
                                @endif
                            </strong></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
