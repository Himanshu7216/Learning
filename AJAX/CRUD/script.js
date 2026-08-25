  $(document).ready(function(){

    //input form validation
    $('#insertform').submit(function(e){
      e.preventDefault();
      var fname  = $("#firstname").val().trim();
      var lname  = $("#lastname").val().trim();
      var email  = $("#email").val().trim();
      var mobile = $("#mobile").val().trim();

      var isValid = true;

      $("#fnameErr, #lnameErr, #emailErr, #mobileErr").text("");

      // Firstname
      if (fname === "") {
        $("#fnameErr").text("First name is required");
        isValid = false;
      } else if(fname.length <= 2){
        $('#fnameErr').text("First name must be at least 2 characters");
        isValid = false;
      }

      // Lastname
      if (lname === "") {
        $("#lnameErr").text("last name is required");
        isValid = false;
      } else if(lname.length <= 4){
        $('#lnameErr').text("last name must be at least 4 characters");
        isValid = false;
      }

      // Email
      let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
      if (email === "") {
        $("#emailErr").text("Email is required");
        isValid = false;
      }else if (!emailPattern.test(email)) {
        $("#emailErr").text("Enter valid email");
        isValid = false;
      }

      // Mobile
      let mobilePattern = /^[0-9]{10}$/;

      if (mobile === "") {
        $("#mobileErr").text("Mobile number is required");
        isValid = false;
      }else if (!mobilePattern.test(mobile)) {
        $("#mobileErr").text("Please Enter 10 digit mobile number");
        isValid=false;
      }


      if (isValid) {
        addRecord();
      }
      
    })












    //update form validation
  $('#updateform').submit(function(e){
        e.preventDefault();
        var updateFirstname  = $("#update_firstname").val().trim();
        var updateLastname  = $("#update_lastname").val().trim();
        var updateEmail  = $("#update_email").val().trim();
        var updateMobile = $("#update_mobile").val().trim();

        var isValid = true;

        $("#ufnameErr, #ulnameErr, #uemailErr, #umobileErr").text("");

        // Firstname
        if (updateFirstname === "") {
          $("#ufnameErr").text("First name is required");
          isValid = false;
        } else if(updateFirstname.length <= 2){
          $('#ufnameErr').text("First name must be at least 2 characters");
          isValid = false;
        }

        // Lastname
        if (updateLastname === "") {
          $("#ulnameErr").text("last name is required");
          isValid = false;
        } else if(updateLastname.length <= 4){
          $('#ulnameErr').text("last name must be at least 4 characters");
          isValid = false;
        }

        // Email
        let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (updateEmail === "") {
          $("#uemailErr").text("Email is required");
          isValid = false;
        }else if (!emailPattern.test(updateEmail)) {
          $("#uemailErr").text("Enter valid email");
          isValid = false;
        }

        // Mobile
        let mobilePattern = /^[0-9]{10}$/;

        if (updateMobile === "") {
          $("#umobileErr").text("Mobile number is required");
          isValid = false;
        }else if (!mobilePattern.test(updateMobile)) {
          $("#umobileErr").text("Please Enter 10 digit mobile number");
          isValid=false;
        }


        if (isValid) {
          
          updateUserDetail();
           $("#update_user_model").modal("hide");
          setTimeout(() => { $("#updateform")[0].reset(); }, 300);
        }




    })










  }) 


    