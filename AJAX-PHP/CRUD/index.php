<!DOCTYPE html>
<html lang="en">

<head>
  <title>CRUD</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
</head>

<body>
  <div class="container">
    <h1 class="text-primary text-center">AJAX CRUD OPERATION</h1>
    <div class="d-flex justify-content-end">
      <button type="button" class="btn btn-warning" data-toggle="modal" data-target="#myModal">
        Open modal
      </button>
    </div>
    <h2 class="text-secondary">All records</h2>
    <div id="record_content">
    </div>


    <form id="insertform">
      <div class="modal" id="myModal">
        <div class="modal-dialog">
          <div class="modal-content">

            <!-- Modal Header -->
            <div class="modal-header">
              <h4 class="modal-title">AJAX CRUD OPERATION</h4>
              <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>

            <!-- Modal body -->
            <div class="modal-body">
              <div class="form-group">
                <label>Firstname:</label>
                <span id="fnameErr" class="text-danger"></span>
                <input type="text" name="" id="firstname" class="form-control" placeholder="First Name">
              </div>
              <div class="form-group">
                <label>Lastname:</label>
                <span id="lnameErr" class="text-danger"></span>
                <input type="text" name="" id="lastname" class="form-control" placeholder="last Name">
              </div>
              <div class="form-group">
                <label>Email Id:</label>
                <span id="emailErr" class="text-danger"></span>
                <input type="text" name="" id="email" class="form-control" placeholder="Email ">
              </div>
              <div class="form-group">
                <label>Mobile:</label>
                <span id="mobileErr" class="text-danger"></span>
                <input type="text" name="" id="mobile" class="form-control" placeholder="Mobile number">
              </div>
            </div>

            <!-- Modal footer -->
            <div class="modal-footer">
              <!-- <button type="submit" class="btn btn-success" data-dismiss="modal" onclick="addRecord()" >Save</button> -->
              <button type="submit" class="btn btn-success">Save</button>
              <button type="reset" class="btn btn-danger" data-dismiss="modal">Close</button>
            </div>
          </div>
        </div>
      </div>
    </form>

    <!-- ///////// Update Model ////////// -->

    <form id="updateform">
      <div class="modal" id="update_user_model">
        <div class="modal-dialog">
          <div class="modal-content">

            <!-- Modal Header -->
            <div class="modal-header">
              <h4 class="modal-title">UPDATE AJAX CRUD OPERATION</h4>
              <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>

            <!-- Modal body -->
            <div class="modal-body">
              <div class="form-group">
                <label>Firstname:</label>
                <span id="ufnameErr" class="text-danger"></span>
                <input type="text" name="" id="update_firstname" class="form-control" placeholder="First Name">
              </div>
              <div class="form-group">
                <label>Lastname:</label>
                <span id="ulnameErr" class="text-danger"></span>
                <input type="text" name="" id="update_lastname" class="form-control" placeholder="last Name">
              </div>
              <div class="form-group">
                <label>Email Id:</label>
                <span id="uemailErr" class="text-danger"></span>
                <input type="text" name="" id="update_email" class="form-control" placeholder="Email ">
              </div>
              <div class="form-group">
                <label>Mobile:</label>
                <span id="umobileErr" class="text-danger"></span>
                <input type="text" name="" id="update_mobile" class="form-control" placeholder="Mobile number">
              </div>
            </div>

            <!-- Modal footer -->
            <div class="modal-footer">
              <!-- <button type="button" class="btn btn-success" data-dismiss="modal" onclick="updateUserDetail()">Update</button> -->
              <button type="submit" class="btn btn-success">Update</button>
              <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
              <input type="hidden" id="hidden_user_id" name="">
            </div>

          </div>
        </div>
      </div>
    </form>
  </div>


  <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="script.js"></script>


  <script>
    $(document).ready(function() {
      readrecords();
    })

    //read data
    function readrecords() {
      let readrecord = 'readrecord';
      $.ajax({
        url: 'backend1.php',
        type: 'post',
        data: {
          readrecord: readrecord
        },

        success: function(data, status) {
          $('#record_content').html(data);
        }
      })
    }

    //add data
    function addRecord() {
      var firstname = $('#firstname').val();
      var lastname = $('#lastname').val();
      var email = $('#email').val();
      var mobile = $('#mobile').val();

      $.ajax({
        url: 'backend1.php',
        type: 'post',
        data: {
          action: 'insert',
          firstname: firstname,
          lastname: lastname,
          email: email,
          mobile: mobile
        },
        success: function(data, status) {

          var res = JSON.parse(data);

          //if error ganerate
          if (res.status === 'error') {
            //clear old errors
            $('#emailErr,#mobileErr').text('');

            //print errors using for in loop (for objects)
            for (let key in res.message) {
              $('#' + key + 'Err').text(res.message[key]);
            }
            return;
          }

          //for success
          alert(res.message);

          $('#myModal').modal('hide');
          $('#insertform')[0].reset();
          readrecords();
        }
      })
    }



    //delete data
    function DeleteUser(deleteid) {
      let conf = confirm('are you sure ?');
      if (conf == true) {
        $.ajax({
          url: 'backend1.php',
          type: 'post',
          data: {
            deleteid: deleteid
          },

          success: function(data, status) {
            readrecords();
          }
        })
      }
    }

    function GetUserDetail(id) {
      $('#hidden_user_id').val(id);
      $.post('backend1.php', {
        id: id
      }, function(data, status) {
        var user = JSON.parse(data);
        $('#update_firstname').val(user.firstname);
        $('#update_lastname').val(user.lastname);
        $('#update_email').val(user.email);
        $('#update_mobile').val(user.mobile);
      });
      $('#update_user_model').modal('show');
    }

    function updateUserDetail() {
      var firstnameupd = $('#update_firstname').val();
      var lastnameupd = $('#update_lastname').val();
      var emailupd = $('#update_email').val();
      var mobileupd = $('#update_mobile').val();
      var hidden_user_idupd = $('#hidden_user_id').val();

      $.post('backend1.php', {
        action: 'update',
        firstnameupd: firstnameupd,
        lastnameupd: lastnameupd,
        emailupd: emailupd,
        mobileupd: mobileupd,
        hidden_user_idupd: hidden_user_idupd
      }, function(data, status) {
        $('#update_user_model').modal('hide');
        readrecords();
      });
    }
  </script>
</body>

</html>