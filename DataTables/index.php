<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DataTable Example</title>
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/dt/dt-1.10.22/datatables.min.css"/>
    <script type="text/javascript" src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/v/dt/dt-1.10.22/datatables.min.js"></script>

    <script src="https://cdn.datatables.net/2.3.8/js/dataTables.js"></script>
    <script src="https://cdn.datatables.net/buttons/3.2.6/js/dataTables.buttons.js"></script>
    <script src="https://cdn.datatables.net/buttons/3.2.6/js/dataTables.buttons.js"></script>
    <script src="https://cdn.datatables.net/buttons/3.2.6/js/buttons.dataTables.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/3.2.6/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/3.2.6/js/buttons.print.min.js"></script>
  <link rel="stylesheet" href="https://cdn.datatables.net/2.3.8/css/dataTables.dataTables.css">
  <link rel="stylesheet" href="https://cdn.datatables.net/buttons/3.2.6/css/buttons.dataTables.css">

    <style>
        tfoot input{
            width:100%;
            padding:3px;
            box-sizing:border-box;
        }
    </style>
</head>
<body>
    <h1 style="text-align: center;">Datatbale Example</h1>
    <table id="myTable" class="display" style="width:100%">
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>City</th>
                <th>Phone</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Himanshu</td>
                <td>hp@test.in</td>
                <td>Vadodara</td>
                <td>11111111111</td>
            </tr>
            <tr>
                <td>Paritra</td>
                <td>spari@test.in</td>
                <td>Jaipur</td>
                <td>22222222222</td>
            </tr>
            <tr>
                <td>Sujal</td>
                <td>sujalP@test.in</td>
                <td>Junagadh</td>
                <td>3333333333</td>
            </tr>
            <tr>
                <td>Himanshu</td>
                <td>hp@test.in</td>
                <td>Vadodara</td>
                <td>11111111111</td>
            </tr>
            <tr>
                <td>Paritra</td>
                <td>spari@test.in</td>
                <td>Jaipur</td>
                <td>22222222222</td>
            </tr>
            <tr>
                <td>Sujal</td>
                <td>sujalP@test.in</td>
                <td>Junagadh</td>
                <td>3333333333</td>
            </tr>
            <tr>
                <td>Himanshu</td>
                <td>hp@test.in</td>
                <td>Vadodara</td>
                <td>11111111111</td>
            </tr>
            <tr>
                <td>Paritra</td>
                <td>spari@test.in</td>
                <td>Jaipur</td>
                <td>22222222222</td>
            </tr>
            <tr>
                <td>Sujal</td>
                <td>sujalP@test.in</td>
                <td>Junagadh</td>
                <td>3333333333</td>
            </tr>
            <tr>
                <td>Himanshu</td>
                <td>hp@test.in</td>
                <td>Vadodara</td>
                <td>11111111111</td>
            </tr>
            <tr>
                <td>Paritra</td>
                <td>spari@test.in</td>
                <td>Jaipur</td>
                <td>22222222222</td>
            </tr>
            <tr>
                <td>Sujal</td>
                <td>sujalP@test.in</td>
                <td>Junagadh</td>
                <td>3333333333</td>
            </tr>
            <tr>
                <td>Himanshu</td>
                <td>hp@test.in</td>
                <td>Vadodara</td>
                <td>11111111111</td>
            </tr>
            <tr>
                <td>Paritra</td>
                <td>spari@test.in</td>
                <td>Jaipur</td>
                <td>22222222222</td>
            </tr>
            <tr>
                <td>Sujal</td>
                <td>sujalP@test.in</td>
                <td>Junagadh</td>
                <td>3333333333</td>
            </tr>
            <tr>
                <td>Himanshu</td>
                <td>hp@test.in</td>
                <td>Vadodara</td>
                <td>11111111111</td>
            </tr>
            <tr>
                <td>Paritra</td>
                <td>spari@test.in</td>
                <td>Jaipur</td>
                <td>22222222222</td>
            </tr>
            <tr>
                <td>Sujal</td>
                <td>sujalP@test.in</td>
                <td>Junagadh</td>
                <td>3333333333</td>
            </tr>
            <tr>
                <td>Himanshu</td>
                <td>hp@test.in</td>
                <td>Vadodara</td>
                <td>11111111111</td>
            </tr>
            <tr>
                <td>Paritra</td>
                <td>spari@test.in</td>
                <td>Jaipur</td>
                <td>22222222222</td>
            </tr>
            <tr>
                <td>Sujal</td>
                <td>sujalP@test.in</td>
                <td>Junagadh</td>
                <td>3333333333</td>
            </tr>
        </tbody>
        <!-- <tfoot>
            <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>City</th>
                <th>Phone</th>
            </tr>
        </thead>
        </tfoot> -->
    </table>

    <script>
        $(document).ready(function(){
            $('#myTable tfoot th').each(function (){
                var title = $(this).text();
                $(this).html('<input type="search" placeholder="Enter '+ title +'" />');
            });

            $('#myTable').dataTable({
                 "searching": true,         // searching enable/disable
                 "paging":true,            // pagination enable/disable
                 "pageLength":10,
                 "ordering":true,           // sorting for all columns
                 "order":[[0,'asc']],       // [index, asc/desc]
                 "columnDefs":[{
                     "targets":[0,1],       //target cloumn index
                     "orderable":true
                 },{
                    "targets":[3],
                    "visible":true,        //hide or show column
                    "searchable":true      // disable-enable search filter for targeted column
                 }],
                 layout: {
                        // Center the buttons at the top
                        // top: ['pageLength', 'buttons', 'search'],
                        // topStart: null,
                        // topEnd: null,
                        
                        // Center the buttons at the bottom
                        bottom: ['info', 'buttons', 'paging'],
                        bottomStart: null,
                        bottomEnd: null
                    },
                  buttons: ['copy', 'csv', 'excel', 'pdf', 'print'],
                //  layout: {
                //     topStart: {
                //         buttons: ['copy', 'csv', 'excel', 'pdf', 'print']
                //     }
                // }
                

            });
        });
    </script>
</body>
</html>
